<?php defined('BASEPATH') OR exit('No direct script access allowed');

use Predis\Client;

/**
 * RedisService — single, centralized Redis client for the entire application.
 *
 * Both Cacheservice and Redis_cache are thin wrappers around this class.
 * Key naming convention:
 *   session:{token}       — JWT payload data
 *   active_session:{uid}  — single-session enforcement token
 *   menus:{uid}           — role main menus          (was Redis_UserMainModule)
 *   submenus:{uid}        — role sub menus           (was Redis_UserSubModule)
 *   modules:{uid}         — org module info          (was Redis_UserModuleInfo)
 *   settings:{uid}        — org general settings     (was Redis_UserGenSettings)
 *   userinfo:{uid}        — user row                 (was Redis_UserInfo)
 *   <anything else>       — stored as-is (model/org-level keys)
 */
class RedisService {

    /** @var Client */
    private $client;

    private $connected = false;

    // Old flat key names → new semantic prefix (resolved with UserUID at read-time)
    private static $keyAliases = [
        'Redis_UserMainModule'  => 'menus',
        'Redis_UserSubModule'   => 'submenus',
        'Redis_UserModuleInfo'  => 'modules',
        'Redis_UserGenSettings' => 'settings',
        'Redis_UserInfo'        => 'userinfo',
    ];

    public function __construct() {
        $this->connect();
    }

    public function __destruct() {
        if ($this->connected && $this->client) {
            try { $this->client->disconnect(); } catch (Exception $e) {}
        }
    }

    // ─── Connection ──────────────────────────────────────────────────────────

    private function connect(): void {
        // Suppress PHP-level warnings (stream_socket_client, getaddrinfo, etc.) that
        // would otherwise leak the Redis host/port into the browser output before the
        // exception is even thrown. Full details still go to the log below.
        set_error_handler(static function (): bool { return true; });
        try {
            $scheme = getenv('REDIS_PROTOCOL') ?: 'redis';
            $params = [
                'scheme'   => $scheme,
                'host'     => getenv('REDIS_HOST'),
                'port'     => (int)(getenv('REDIS_PORT') ?: 6379),
                'database' => (int)(getenv('REDIS_DATABASE') ?: 0),
            ];
            if (getenv('REDIS_USERNAME')) $params['username'] = getenv('REDIS_USERNAME');
            if (getenv('REDIS_PASSWORD')) $params['password'] = getenv('REDIS_PASSWORD');

            $this->client    = new Client($params);
            $this->client->ping();
            $this->connected = true;
            $this->log('INFO', 'Connection established');
        } catch (Exception $e) {
            notifyError('Redisservice::connect', $e);
            $this->connected = false;
            $this->log('ERROR', 'Connection failed: ' . $e->getMessage());
        } finally {
            restore_error_handler();
        }
    }

    /**
     * Returns true when an exception indicates a network/host connection failure
     * (as opposed to a normal cache miss or Redis command error).
     */
    private function _isConnectionError(Exception $e): bool {
        if ($e instanceof \Predis\Connection\ConnectionException) return true;
        $msg = $e->getMessage();
        return strpos($msg, 'getaddrinfo')           !== false
            || strpos($msg, 'php_network_getaddresses') !== false
            || strpos($msg, 'Connection refused')    !== false
            || strpos($msg, 'Connection timed out')  !== false
            || strpos($msg, 'No route to host')      !== false;
    }

    public function isConnected() {
        return $this->connected;
    }

    // ─── Key resolution ──────────────────────────────────────────────────────

    /* '' for production (clean keys, no env segment); 'S' for dev/staging. */
    private function envFlag(): string {
        $env = defined('ENVIRONMENT') ? ENVIRONMENT : (getenv('CI_ENV') ?: 'production');
        return ($env === 'production') ? '' : 'S';
    }

    /**
     * Build the org-level key prefix: {OrgToken} (production) or {OrgToken}-S (dev).
     * Auto-resolves OrgToken from JWT when not supplied explicitly.
     * Returns '' when token is unavailable (callers fall back to bare key names).
     */
    private function buildOrgPrefix(string $token = ''): string {
        if (empty($token)) {
            try {
                $CI      = &get_instance();
                $jwtData = isset($CI->pageData) ? ($CI->pageData['JwtData'] ?? null) : null;
                $token   = $jwtData->Org->OrgToken ?? '';
            } catch (Exception $e) {}
        }
        if (empty($token)) return '';
        $flag = $this->envFlag();
        return $flag !== '' ? strtolower($token) . '-' . $flag : strtolower($token);
    }

    /**
     * Translates legacy flat key names to new user-scoped keys when a valid
     * authenticated session is present. Unknown keys are returned unchanged.
     */
    private function resolveKey($key) {
        if (!isset(self::$keyAliases[$key])) {
            return $key;
        }
        $prefix = self::$keyAliases[$key];
        $uid    = 'global';
        try {
            $CI  = &get_instance();
            $uid = $CI->pageData['JwtData']->User->UserUID ?? 'global';
        } catch (Exception $e) {}
        return $this->userScopedKey($prefix, $uid);
    }

    /**
     * Build a user-scoped key: {OrgToken}-{type}-{uid} (prod) or {OrgToken}-S-{type}-{uid} (dev).
     * Falls back to {type}-{uid} when the org prefix is unavailable.
     */
    private function userScopedKey(string $type, $uid, string $token = ''): string {
        $prefix = $this->buildOrgPrefix($token);
        return ($prefix !== '') ? "{$prefix}-{$type}-{$uid}" : "{$type}-{$uid}";
    }

    /**
     * Build an org-level key: {OrgToken}-{type} (prod) or {OrgToken}-S-{type} (dev).
     * Falls back to {type} when the org prefix is unavailable.
     */
    public function orgKey(string $type, string $token = ''): string {
        $prefix = $this->buildOrgPrefix($token);
        return ($prefix !== '') ? "{$prefix}-{$type}" : $type;
    }

    /**
     * Build a global key — shared across all orgs/clients on the same server.
     * Format: r2k-{type}
     * NEVER write to global keys from code — read only. Manual update via portal.
     * Mirrors JS UpstashService.globalKey().
     */
    public function globalKey(string $type): string {
        return 'r2k-' . $type;
    }

    /**
     * Build a plain env-scoped key (no org prefix, no user scope).
     * Format: {S|P}-{key}
     * Use for keys that are not org-specific but must be isolated
     * between local (S) and production (P) environments — e.g. session
     * enforcement tokens, rate-limit counters, one-time tokens.
     */
    public function envKey(string $key): string {
        $flag = $this->envFlag();
        return $flag !== '' ? $flag . '-' . $key : $key;
    }

    // ─── Core cache methods ──────────────────────────────────────────────────

    public function setCache($key, $value, $ttl = 300) {
        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);
        try {
            if (!$this->connected) $this->connect();
            $this->client->set($resolvedKey, json_encode($value));
            $this->client->expire($resolvedKey, (int)$ttl);
            $result->Error   = false;
            $result->Message = 'Cached';
            $result->Key     = $resolvedKey;
            $result->TTL     = (int)$ttl;
            $this->log('SET', "{$resolvedKey} ttl={$ttl}");
        } catch (Exception $e) {
            notifyError('Redisservice::setCache', $e);
            $result->Error   = true;
            $result->Message = $e->getMessage();
            $result->Key     = $resolvedKey;
            $result->TTL     = (int)$ttl;
            $this->log('ERROR', "SET {$resolvedKey}: " . $e->getMessage());
        }
        return $result;
    }

    public function getCache($key) {
        // In-request memo: avoids duplicate Upstash HTTP calls for the same key
        // within a single PHP request (e.g. menu_view + page_header both fetching 'menus').
        // Stores ['value'=>..., 'ttl'=>..., 'miss'=>bool] so TTL is preserved for write-back callers.
        static $memo = [];

        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);

        if (array_key_exists($resolvedKey, $memo)) {
            $entry           = $memo[$resolvedKey];
            $result->Error   = $entry['miss'];
            $result->Message = $entry['miss'] ? 'Cache miss' : 'Cache hit';
            $result->Key     = $resolvedKey;
            $result->Value   = $entry['value'];
            if (isset($entry['ttl'])) $result->TTL = $entry['ttl'];
            return $result;
        }

        try {
            if (!$this->connected) $this->connect();
            $raw = $this->client->get($resolvedKey);
            if ($raw === null) {
                $memo[$resolvedKey] = ['miss' => true, 'value' => null];
                $result->Error   = true;
                $result->Message = 'Cache miss';
                $result->Key     = $resolvedKey;
                $result->Value   = null;
                $this->log('MISS', "GET {$resolvedKey}");
            } else {
                $decoded = json_decode($raw);
                $value   = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $raw;
                $ttl     = (int)$this->client->ttl($resolvedKey);
                $memo[$resolvedKey] = ['miss' => false, 'value' => $value, 'ttl' => $ttl];
                $result->Error   = false;
                $result->Message = 'Cache hit';
                $result->Key     = $resolvedKey;
                $result->Value   = $value;
                $result->TTL     = $ttl;
                $this->log('HIT', "GET {$resolvedKey}");
            }
        } catch (Exception $e) {
            notifyError('Redisservice::getCache', $e);
            $isConn                    = $this->_isConnectionError($e);
            $result->Error             = true;
            $result->IsConnectionError = $isConn;
            $result->Message           = $isConn ? 'Service temporarily unavailable' : 'Cache error';
            $result->Key               = $resolvedKey;
            $result->Value             = null;
            $this->log('ERROR', "GET {$resolvedKey}: " . $e->getMessage()); // full detail in log only
        }
        return $result;
    }

    public function deleteCache($key) {
        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);
        try {
            if (!$this->connected) $this->connect();
            $deleted         = (int)$this->client->del($resolvedKey);
            $result->Error   = false;
            $result->Message = $deleted > 0 ? 'Deleted' : 'Key not found';
            $result->Key     = $resolvedKey;
            $result->Deleted = (bool)$deleted;
            $this->log('DEL', $resolvedKey);
        } catch (Exception $e) {
            notifyError('Redisservice::deleteCache', $e);
            $result->Error   = true;
            $result->Message = $e->getMessage();
            $result->Key     = $resolvedKey;
            $result->Deleted = false;
            $this->log('ERROR', "DEL {$resolvedKey}: " . $e->getMessage());
        }
        return $result;
    }

    public function cacheExists($key) {
        $resolvedKey = $this->resolveKey($key);
        try {
            if (!$this->connected) $this->connect();
            return (bool)$this->client->exists($resolvedKey);
        } catch (Exception $e) {
            notifyError('Redisservice::cacheExists', $e);
            return false;
        }
    }

    /**
     * Delete all keys matching a glob pattern using SCAN (production-safe).
     * Returns the count of deleted keys.
     */
    public function clearCacheByPattern($pattern) {
        $count  = 0;
        $cursor = null;
        try {
            if (!$this->connected) $this->connect();
            do {
                $result = $this->client->scan($cursor, ['match' => $pattern, 'count' => 100]);
                $cursor = $result[0];
                $keys   = $result[1];
                if (!empty($keys)) {
                    $this->client->del($keys);
                    $count += count($keys);
                }
            } while ($cursor !== '0');
            $this->log('SCAN', "pattern={$pattern} deleted={$count}");
        } catch (Exception $e) {
            notifyError('Redisservice::clearCacheByPattern', $e);
            $this->log('ERROR', "SCAN {$pattern}: " . $e->getMessage());
        }
        return $count;
    }

    // ─── User-scoped helpers (called with explicit UserUID) ──────────────────

    /**
     * Store user-scoped cache. $type is the semantic name:
     *   menus, submenus, modules, permissions, settings, userinfo
     */
    public function setUserCache(string $type, $userUID, $value, int $ttl = 0, string $token = ''): object {
        $ttl = $ttl ?: (int)(getenv('LOGIN_EXPIRE_SECS') ?: 7200);
        return $this->setCache($this->userScopedKey($type, $userUID, $token), $value, $ttl);
    }

    /**
     * Read user-scoped cache. Returns the VALUE directly (null on miss).
     * $userUID is auto-resolved from JwtData when 0.
     */
    public function getUserCache($type, $userUID = 0) {
        if (!$userUID) {
            try {
                $CI      = &get_instance();
                $userUID = $CI->pageData['JwtData']->User->UserUID ?? 0;
            } catch (Exception $e) {}
        }
        if (!$userUID) return null;
        return $this->getCache($this->userScopedKey($type, $userUID))->Value;
    }

    /** Delete one user-scoped cache type. */
    public function deleteUserCache($type, $userUID) {
        $this->deleteCache($this->userScopedKey($type, $userUID));
    }

    /** Delete ALL six standard user-scoped keys for a given user at once. */
    public function deleteAllUserCache($userUID, string $token = ''): void {
        foreach (array_values(self::$keyAliases) as $type) {
            $this->deleteCache($this->userScopedKey($type, $userUID, $token));
        }
    }


    // ─── Admin helpers ───────────────────────────────────────────────────────

    /** Flush the entire Redis database (use with caution). */
    public function flush() {
        $result = new stdClass();
        try {
            if (!$this->connected) $this->connect();
            $this->client->flushdb();
            $result->Error   = false;
            $result->Message = 'Database flushed';
            $this->log('FLUSH', 'flushdb called');
        } catch (Exception $e) {
            notifyError('Redisservice::flush', $e);
            $result->Error   = true;
            $result->Message = $e->getMessage();
            $this->log('ERROR', 'FLUSH: ' . $e->getMessage());
        }
        return $result;
    }

    // ─── Session helpers ─────────────────────────────────────────────────────

    /** Store JWT payload under session:{token} */
    public function storeSession($token, $data, $ttl = 0) {
        $ttl = $ttl ?: (int)(getenv('LOGIN_EXPIRE_SECS') ?: 7200);
        return $this->setCache("session:{$token}", $data, $ttl);
    }

    public function getSession($token) {
        return $this->getCache("session:{$token}");
    }

    public function removeSession($token) {
        return $this->deleteCache("session:{$token}");
    }

    // ─── Logging ─────────────────────────────────────────────────────────────

    private function log($level, $message) {
        if (!getenv('REDIS_LOGGING_ENABLED')) return;
        $line    = '[' . date('Y-m-d H:i:s') . '] [REDIS:' . $level . '] ' . $message . PHP_EOL;
        $logFile = APPPATH . 'logs/redis-' . date('Y-m-d') . '.log';
        @file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    }

}
