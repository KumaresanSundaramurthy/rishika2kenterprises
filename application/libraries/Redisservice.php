<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RedisService — key-building utility + thin cache wrapper over Upstashservice.
 *
 * All ERP cache reads/writes go through Upstash (HTTP). TCP Redis is no longer used.
 * This class is kept for two reasons:
 *   1. Key-building helpers (orgKey, userKey, globalKey, envKey) used across 20+ controllers.
 *   2. getCache/setCache/deleteCache provide a uniform result shape {Error, Value, Key}.
 *
 * Key naming convention:
 *   {OrgToken}-{type}-{uid}   — user-scoped  (menus, submenus, modules, settings, userinfo)
 *   {OrgToken}-{type}         — org-scoped   (role-menus-N, org-info, org-users …)
 *   r2k-{type}                — global       (global-modules, global-attach-cfg …)
 *   {S|}-{key}                — env-scoped   (login-otp-*, sub_pay_*, rnt_* …)
 */
class RedisService {

    // Old flat key names → new semantic prefix (resolved with UserUID at read-time)
    private static $keyAliases = [
        'Redis_UserMainModule'  => 'menus',
        'Redis_UserSubModule'   => 'submenus',
        'Redis_UserModuleInfo'  => 'modules',
        'Redis_UserGenSettings' => 'settings',
        'Redis_UserInfo'        => 'userinfo',
    ];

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
     *
     * @param  string $type
     * @param  string $token
     * @return string
     */
    public function orgKey(string $type, string $token = ''): string {
        $prefix = $this->buildOrgPrefix($token);
        return ($prefix !== '') ? "{$prefix}-{$type}" : $type;
    }

    /**
     * Build a global key — shared across all orgs on the same server.
     * Format: r2k-{type}. Mirrors NestJS UpstashService.globalKey().
     *
     * @param  string $type
     * @return string
     */
    public function globalKey(string $type): string {
        return 'r2k-' . $type;
    }

    /**
     * Build a plain env-scoped key (no org prefix, no user scope).
     * Format: {S|}-{key} — isolates local (S) from production keys.
     *
     * @param  string $key
     * @return string
     */
    public function envKey(string $key): string {
        $flag = $this->envFlag();
        return $flag !== '' ? $flag . '-' . $key : $key;
    }

    // ─── Core cache methods — delegate to Upstash ────────────────────────────

    /**
     * @param  string $key
     * @param  mixed  $value
     * @param  int    $ttl
     * @return object {Error, Message, Key, TTL}
     */
    public function setCache($key, $value, $ttl = 300): object {
        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);
        try {
            $CI = &get_instance();
            $ok = $CI->upstashservice->set($resolvedKey, $value, max(1, (int)$ttl));
            $result->Error   = !$ok;
            $result->Message = $ok ? 'Cached' : 'Upstash set failed';
        } catch (Exception $e) {
            notifyError('Redisservice::setCache', $e);
            $result->Error   = true;
            $result->Message = $e->getMessage();
        }
        $result->Key = $resolvedKey;
        $result->TTL = (int)$ttl;
        return $result;
    }

    /**
     * In-request memo avoids duplicate Upstash HTTP calls for the same key
     * within a single PHP request (e.g. menu_view + page_header both fetching 'menus').
     *
     * @param  string $key
     * @return object {Error, Message, Key, Value}
     */
    public function getCache($key): object {
        static $memo = [];

        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);

        if (array_key_exists($resolvedKey, $memo)) {
            $entry           = $memo[$resolvedKey];
            $result->Error   = $entry['miss'];
            $result->Message = $entry['miss'] ? 'Cache miss' : 'Cache hit';
            $result->Key     = $resolvedKey;
            $result->Value   = $entry['value'];
            return $result;
        }

        try {
            $CI    = &get_instance();
            $value = $CI->upstashservice->getCacheValue($resolvedKey);
            if ($value === null) {
                $memo[$resolvedKey] = ['miss' => true, 'value' => null];
                $result->Error   = true;
                $result->Message = 'Cache miss';
                $result->Value   = null;
            } else {
                $memo[$resolvedKey] = ['miss' => false, 'value' => $value];
                $result->Error   = false;
                $result->Message = 'Cache hit';
                $result->Value   = $value;
            }
        } catch (Exception $e) {
            notifyError('Redisservice::getCache', $e);
            $memo[$resolvedKey]        = ['miss' => true, 'value' => null];
            $result->Error             = true;
            $result->IsConnectionError = true;
            $result->Message           = 'Service temporarily unavailable';
            $result->Value             = null;
        }
        $result->Key = $resolvedKey;
        return $result;
    }

    /**
     * @param  string $key
     * @return object {Error, Message, Key, Deleted}
     */
    public function deleteCache($key): object {
        $result      = new stdClass();
        $resolvedKey = $this->resolveKey($key);
        try {
            $CI = &get_instance();
            $CI->upstashservice->del($resolvedKey);
            $result->Error   = false;
            $result->Message = 'Deleted';
            $result->Deleted = true;
        } catch (Exception $e) {
            notifyError('Redisservice::deleteCache', $e);
            $result->Error   = true;
            $result->Message = $e->getMessage();
            $result->Deleted = false;
        }
        $result->Key = $resolvedKey;
        return $result;
    }

    // ─── User-scoped helpers ─────────────────────────────────────────────────

    /**
     * Store user-scoped cache. $type is the semantic name:
     *   menus, submenus, modules, settings, userinfo
     *
     * @param  string $type
     * @param  mixed  $userUID
     * @param  mixed  $value
     * @param  int    $ttl
     * @param  string $token
     * @return object
     */
    public function setUserCache(string $type, $userUID, $value, int $ttl = 0, string $token = ''): object {
        $ttl = $ttl ?: (int)(getenv('LOGIN_EXPIRE_SECS') ?: 7200);
        $result = $this->setCache($this->userScopedKey($type, $userUID, $token), $value, $ttl);
        if (
            getenv('MENU_CACHE_DEBUG') === 'true'
            && in_array($type, ['menus', 'submenus'], true)
        ) {
            error_log(sprintf(
                '[MENU CACHE WRITE] type=%s uid=%s key=%s status=%s message=%s items=%d',
                $type,
                $userUID,
                $result->Key ?? '(unknown)',
                empty($result->Error) ? 'STORED' : 'FAILED',
                $result->Message ?? '(no message)',
                is_countable($value) ? count($value) : 0
            ));
        }
        return $result;
    }

    /**
     * Read user-scoped cache. Returns the VALUE directly (null on miss).
     * $userUID is auto-resolved from JwtData when 0.
     *
     * @param  string $type
     * @param  int    $userUID
     * @return mixed
     */
    public function getUserCache($type, $userUID = 0) {
        $debugMenuCache = (getenv('MENU_CACHE_DEBUG') === 'true')
            && in_array($type, ['menus', 'submenus'], true);
        if (!$userUID) {
            try {
                $CI      = &get_instance();
                $userUID = $CI->pageData['JwtData']->User->UserUID ?? 0;
            } catch (Exception $e) {}
        }
        if (!$userUID) {
            if ($debugMenuCache) {
                error_log('[MENU CACHE] type=' . $type . ' status=NO_USER_UID');
            }
            return null;
        }

        $key    = $this->userScopedKey($type, $userUID);
        $result = $this->getCache($key);
        if ($debugMenuCache) {
            $value  = $result->Value ?? null;
            $status = ($value === null) ? 'MISS' : (empty($value) ? 'EMPTY' : 'HIT');
            $count  = is_countable($value) ? count($value) : 0;
            error_log(sprintf(
                '[MENU CACHE] type=%s uid=%s key=%s status=%s items=%d',
                $type,
                $userUID,
                $key,
                $status,
                $count
            ));
        }
        return $result->Value;
    }

    /**
     * Delete one user-scoped cache type.
     *
     * @param  string $type
     * @param  mixed  $userUID
     * @return void
     */
    public function deleteUserCache($type, $userUID): void {
        $this->deleteCache($this->userScopedKey($type, $userUID));
    }

    /**
     * Delete ALL standard user-scoped keys for a given user at once.
     *
     * @param  mixed  $userUID
     * @param  string $token
     * @return void
     */
    public function deleteAllUserCache($userUID, string $token = ''): void {
        foreach (array_values(self::$keyAliases) as $type) {
            $this->deleteCache($this->userScopedKey($type, $userUID, $token));
        }
    }

}
