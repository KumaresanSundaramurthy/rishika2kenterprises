<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Server-side translation helper.
 *
 * t($key, $fallback) resolves $key from the active user's language pack —
 * application/language/{english|tamil}/app_lang.php, the same file shape the
 * footer_script view already compiles into window._langPacks. Resolution order:
 *
 *   1. the language pack entry (when the file & key exist)
 *   2. the provided $fallback
 *   3. the raw $key
 *
 * Missing language directories/files never fatal — pages fall back cleanly to
 * their English literals. The pack is loaded once per request.
 */
if (!function_exists('t')) {
    function t($key, $fallback = '')
    {
        static $lines = null;

        if ($lines === null) {
            $lines = [];
            $dir   = 'english';

            if (function_exists('get_instance')) {
                $CI = get_instance();
                $code = (isset($CI->pageData['JwtData']->User->UILanguage))
                    ? strtolower(trim((string)$CI->pageData['JwtData']->User->UILanguage))
                    : 'en';
                if ($code === 'ta') {
                    $dir = 'tamil';
                }
            }

            $lang = [];
            $file = APPPATH . 'language/' . $dir . '/app_lang.php';
            if (is_file($file)) {
                /* app_lang.php populates $lang (same contract as footer_script.php) */
                include $file;
            }
            if (is_array($lang)) {
                $lines = $lang;
            }
        }

        if (isset($lines[$key]) && $lines[$key] !== '') {
            return $lines[$key];
        }
        return ($fallback !== '' && $fallback !== null) ? $fallback : $key;
    }
}
