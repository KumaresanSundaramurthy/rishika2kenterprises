<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Upstashservice — Serverless Redis cache via Upstash REST API.
 *
 * Wraps every operation in a try/catch; if Upstash is unreachable or
 * misconfigured the application falls back to the primary database
 * transparently — no crash, no user impact.
 *
 * Environment variables required:
 *   UPSTASH_REDIS_REST_URL    — e.g. https://xxxx.upstash.io
 *   UPSTASH_REDIS_REST_TOKEN  — Bearer token from Upstash dashboard
 *
 * Optional:
 *   UPSTASH_LOGGING_ENABLED   — set to "true" to write error logs
 *   UPSTASH_FAILURE_COOLDOWN_SECS — optional seconds to skip optional cache calls
 *   UPSTASH_NOTIFY_CONNECTION_ERRORS — set to "true" to alert on network failures
 */
class Upstashservice {

    private $url;
    private $token;
    private $enabled;
    private $logging;

    // Shared per PHP-FPM worker: prevents one intermittent Upstash timeout from
    // repeating on every optional cache read while the network call is unavailable.
    private static $networkCooldownUntil = 0;
    private static $failureCooldownSecs = 0;

    // TTL constants (seconds) — matches spec
    const TTL_CUSTOMER  = 1800;   // 30 min
    const TTL_VENDOR    = 1800;   // 30 min
    const TTL_PRODUCT   = 3600;   // 1 hour
    const TTL_CATEGORY  = 86400;  // 24 hours
    const TTL_BRAND     = 86400;  // 24 hours

    public function __construct() {
        $this->url     = rtrim((string)(getenv('UPSTASH_REDIS_REST_URL')   ?: ''), '/');
        $this->token   = (string)(getenv('UPSTASH_REDIS_REST_TOKEN') ?: '');
        $this->enabled = !empty($this->url) && !empty($this->token);
        $this->logging = (getenv('UPSTASH_LOGGING_ENABLED') === 'true');

        if (self::$failureCooldownSecs === 0) {
            self::$failureCooldownSecs = max(15, (int)(getenv('UPSTASH_FAILURE_COOLDOWN_SECS') ?: 120));
        }
    }

    // ── Public API ────────────────────────────────────────────────────────────

    private function isCoolingDown(): bool
    {
        return self::$networkCooldownUntil > time();
    }

    private function startCoolDown(): void
    {
        self::$networkCooldownUntil = time() + self::$failureCooldownSecs;
    }

    private function clearCoolDown(): void
    {
        self::$networkCooldownUntil = 0;
    }

    private function shouldAlertNetworkError(): bool
    {
        return getenv('UPSTASH_NOTIFY_CONNECTION_ERRORS') === 'true';
    }

    /**
     * Execute multiple commands in a single HTTP round trip via Upstash pipeline.
     * POST body: JSON array of command arrays, e.g. [["GET","k1"],["GET","k2"]]
     * Returns array of {"result":...,"error":...} objects, or [] on failure.
     *
     * @param  array $commands  Array of command arrays.
     * @return array
     */
    public function pipeline(array $commands): array {
        if (!$this->enabled || empty($commands) || $this->isCoolingDown()) return [];
        $pipelineUrl = rtrim($this->url, '/') . '/pipeline';
        $ch = curl_init($pipelineUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode(array_values($commands)),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_DNS_CACHE_TIMEOUT => 300,
            CURLOPT_TCP_KEEPALIVE  => 1,
            CURLOPT_NOSIGNAL       => 1,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $body    = curl_exec($ch);
        $status  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);
        if ($curlErr) {
            $this->startCoolDown();
            $this->log('PIPELINE', "cURL: {$curlErr}");
            return [];
        }
        if ($status !== 200) return [];

        $this->clearCoolDown();
        $decoded = json_decode($body, true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * GET a cached value.
     *
     * @param  string $key
     * @return mixed  Decoded PHP value on HIT, null on MISS or error.
     */
    public function get(string $key) {
        if (!$this->enabled || $this->isCoolingDown()) return null;
        try {
            $raw = $this->cmd(['GET', $key]);
            if ($raw === null) return null;
            $decoded = json_decode($raw, true);
            return ($decoded !== null) ? $decoded : $raw;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::get', $e);
            $this->log("GET [{$key}]", $e->getMessage());
            return null;
        } catch (Exception $e) {
            notifyError('Upstashservice::get', $e);
            $this->log("GET [{$key}]", $e->getMessage());
            return null;
        }
    }

    /**
     * GET a cache value and decode it as a PHP object (not associative array).
     * Used by Redisservice::getCache() so callers that access $data->PropertyName still work.
     * Returns the decoded stdClass on hit, null on miss or error.
     *
     * @param  string $key
     * @return mixed  stdClass|array|scalar|null
     */
    public function getCacheValue(string $key) {
        if (!$this->enabled || $this->isCoolingDown()) return null;
        try {
            $raw = $this->cmd(['GET', $key]);
            if ($raw === null) return null;
            $str = is_string($raw) ? $raw : json_encode($raw);
            $decoded = json_decode($str);
            return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $str;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::getCacheValue', $e);
            $this->log("GETCACHE [{$key}]", $e->getMessage());
            return null;
        } catch (Exception $e) {
            notifyError('Upstashservice::getCacheValue', $e);
            $this->log("GETCACHE [{$key}]", $e->getMessage());
            return null;
        }
    }

    /**
     * GET a session blob and return the same shape as redisservice->getCache():
     *   {Error:false, Value:stdClass}      on hit
     *   {Error:true,  IsConnectionError:false, Value:null}  on miss
     *   {Error:true,  IsConnectionError:true,  Value:null}  on network error
     *
     * @param  string $key
     * @return object
     */
    public function getSession(string $key): object {
        $r = new stdClass();
        $r->Error             = true;
        $r->IsConnectionError = false;
        $r->Value             = null;
        if (!$this->enabled) return $r;
        try {
            $raw = $this->cmd(['GET', $key]);
            if ($raw === null) return $r;
            $r->Error = false;
            $r->Value = json_decode(is_string($raw) ? $raw : json_encode($raw));
            return $r;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::getSession', $e);
            $this->log("GET-SESSION [{$key}]", $e->getMessage());
            $r->IsConnectionError = true;
            return $r;
        } catch (Exception $e) {
            notifyError('Upstashservice::getSession', $e);
            $this->log("GET-SESSION [{$key}]", $e->getMessage());
            $r->IsConnectionError = true;
            return $r;
        }
    }

    /**
     * SET a value with TTL.
     *
     * @param  string $key
     * @param  mixed  $value  Scalar or array/object — will be JSON-encoded.
     * @param  int    $ttl    Seconds until expiry (default 3600).
     * @return bool
     */
    public function set(string $key, $value, int $ttl = 3600): bool {
        if (!$this->enabled || $this->isCoolingDown()) return false;
        try {
            $payload = is_string($value)
                ? $value
                : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $cmd = ['SET', $key, $payload];
            if ($ttl > 0) { $cmd[] = 'EX'; $cmd[] = (string)$ttl; }
            return $this->cmd($cmd) === 'OK';
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::set', $e);
            $this->log("SET [{$key}]", $e->getMessage());
            return false;
        } catch (Exception $e) {
            notifyError('Upstashservice::set', $e);
            $this->log("SET [{$key}]", $e->getMessage());
            return false;
        }
    }

    /**
     * DELETE one or more keys (variadic).
     *
     * @param  string ...$keys
     * @return int  Number of keys actually deleted.
     */
    public function del(string ...$keys): int {
        if (!$this->enabled || empty($keys) || $this->isCoolingDown()) return 0;
        try {
            return (int)$this->cmd(array_merge(['DEL'], $keys));
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::del', $e);
            $this->log('DEL [' . implode(', ', $keys) . ']', $e->getMessage());
            return 0;
        } catch (Exception $e) {
            notifyError('Upstashservice::del', $e);
            $this->log('DEL [' . implode(', ', $keys) . ']', $e->getMessage());
            return 0;
        }
    }

    /**
     * DELETE keys supplied as an array — convenience wrapper around del().
     *
     * @param  string[] $keys
     * @return int
     */
    public function delMany(array $keys): int {
        if (empty($keys)) return 0;
        return $this->del(...$keys);
    }

    /**
     * Check whether this service is configured and active.
     */
    public function isEnabled(): bool {
        return $this->enabled;
    }

    // ── Hash (HSET) operations ────────────────────────────────────────────────

    /** HSET — store one field inside a Redis hash. Value is JSON-encoded. */
    public function hset(string $key, string $field, $value): bool {
        if (!$this->enabled || $this->isCoolingDown()) return false;
        try {
            $payload = is_string($value)
                ? $value
                : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            return $this->cmd(['HSET', $key, $field, $payload]) !== null;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::hset', $e);
            $this->log("HSET [{$key}:{$field}]", $e->getMessage());
            return false;
        } catch (Exception $e) {
            notifyError('Upstashservice::hset', $e);
            $this->log("HSET [{$key}:{$field}]", $e->getMessage());
            return false;
        }
    }

    /** HGET — retrieve one field from a Redis hash. Decodes JSON automatically. */
    public function hget(string $key, string $field) {
        if (!$this->enabled || $this->isCoolingDown()) return null;
        try {
            $raw = $this->cmd(['HGET', $key, $field]);
            if ($raw === null) return null;
            $decoded = json_decode($raw, true);
            return ($decoded !== null) ? $decoded : $raw;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::hget', $e);
            $this->log("HGET [{$key}:{$field}]", $e->getMessage());
            return null;
        } catch (Exception $e) {
            notifyError('Upstashservice::hget', $e);
            $this->log("HGET [{$key}:{$field}]", $e->getMessage());
            return null;
        }
    }

    /**
     * HGETALL — retrieve every field of a Redis hash.
     * Returns associative array: ['field' => decodedValue, ...]
     */
    public function hgetall(string $key): array {
        if (!$this->enabled || $this->isCoolingDown()) return [];
        try {
            $raw = $this->cmd(['HGETALL', $key]);
            if (!is_array($raw) || empty($raw)) return [];
            $result = [];
            for ($i = 0; $i + 1 < count($raw); $i += 2) {
                $field   = $raw[$i];
                $val     = $raw[$i + 1];
                $decoded = json_decode($val, true);
                $result[$field] = ($decoded !== null) ? $decoded : $val;
            }
            return $result;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::hgetall', $e);
            $this->log("HGETALL [{$key}]", $e->getMessage());
            return [];
        } catch (Exception $e) {
            notifyError('Upstashservice::hgetall', $e);
            $this->log("HGETALL [{$key}]", $e->getMessage());
            return [];
        }
    }

    /**
     * HMSET — bulk-store multiple fields in one command.
     * $data = ['field1' => value1, 'field2' => value2, ...]
     */
    public function hmset(string $key, array $data): bool {
        if (!$this->enabled || empty($data) || $this->isCoolingDown()) return false;
        try {
            $cmd = ['HSET', $key];
            foreach ($data as $field => $value) {
                $cmd[] = (string)$field;
                $cmd[] = is_string($value)
                    ? $value
                    : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
            return $this->cmd($cmd) !== null;
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::hmset', $e);
            $this->log("HMSET [{$key}]", $e->getMessage());
            return false;
        } catch (Exception $e) {
            notifyError('Upstashservice::hmset', $e);
            $this->log("HMSET [{$key}]", $e->getMessage());
            return false;
        }
    }

    /** HDEL — remove one or more fields from a hash. */
    public function hdel(string $key, string ...$fields): int {
        if (!$this->enabled || empty($fields) || $this->isCoolingDown()) return 0;
        try {
            return (int)$this->cmd(array_merge(['HDEL', $key], $fields));
        } catch (UpstashNetworkException $e) {
            if ($this->shouldAlertNetworkError()) notifyError('Upstashservice::hdel', $e);
            $this->log('HDEL [' . $key . ':' . implode(',', $fields) . ']', $e->getMessage());
            return 0;
        } catch (Exception $e) {
            notifyError('Upstashservice::hdel', $e);
            $this->log('HDEL [' . $key . ':' . implode(',', $fields) . ']', $e->getMessage());
            return 0;
        }
    }

    // ── Cache key helpers (static) ────────────────────────────────────────────

    public static function keyCustomer(int $id): string        { return "customer:{$id}"; }
    public static function keyVendor(int $id): string          { return "vendor:{$id}"; }
    public static function keyVendorProducts(int $id): string  { return "vendor:{$id}:products"; }
    public static function keyProduct(int $id): string         { return "product:{$id}"; }
    public static function keyProductsAll(): string            { return 'products:all'; }
    public static function keyCategory(int $id): string        { return "category:{$id}"; }
    public static function keyCategoriesAll(): string          { return 'categories:all'; }
    public static function keyBrand(int $id): string           { return "brand:{$id}"; }
    public static function keyBrandsAll(): string              { return 'brands:all'; }

    // ── Internal ──────────────────────────────────────────────────────────────

    /**
     * Execute a Redis command via Upstash REST API.
     * POST body: JSON array  e.g. ["SET","key","value","EX","3600"]
     * Response:  {"result": ..., "error": null}
     *
     * @throws UpstashNetworkException on a transient network failure
     * @throws Exception on a non-200 HTTP or Upstash command failure
     */
    private function cmd(array $command) {
        $ch = curl_init($this->url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($command),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->token,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_DNS_CACHE_TIMEOUT => 300,
            CURLOPT_TCP_KEEPALIVE  => 1,
            CURLOPT_NOSIGNAL       => 1,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        $body    = curl_exec($ch);
        $status  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            $this->startCoolDown();
            throw new UpstashNetworkException("cURL: {$curlErr}");
        }
        if ($status !== 200) {
            throw new Exception("HTTP {$status}");
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            throw new Exception("Invalid JSON response");
        }
        if (!empty($decoded['error'])) {
            throw new Exception("Upstash: " . $decoded['error']);
        }

        $this->clearCoolDown();
        return $decoded['result'] ?? null;
    }

    private function log(string $op, string $msg): void {
        if (!$this->logging) return;
        $line = date('Y-m-d H:i:s') . " [Upstash] {$op} failed — {$msg}" . PHP_EOL;
        @file_put_contents(
            APPPATH . 'logs/upstash-' . date('Y-m-d') . '.log',
            $line,
            FILE_APPEND | LOCK_EX
        );
    }
}

/** A transient Upstash connectivity failure. The cache caller must fall back safely. */
class UpstashNetworkException extends Exception {}
