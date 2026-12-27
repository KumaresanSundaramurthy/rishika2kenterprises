<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public $PageData = array();

    public function __construct() {
        parent::__construct();
        $this->load->library('upstashservice');
    }

    public function index() {
        redirect('dashboard');
    }

    public function login(): void {
        $this->load->helper('auth');
        if (is_authenticated()) {
            redirect('dashboard');
            return;
        }
        $this->load->view('login/view', [
            'OrgLogo'        => $this->_getDefaultOrgLogo(),
            'TwoStepEnabled' => true,
            'CdnBase'        => rtrim(getenv('CFLARE_R2_CDN'), '/'),
        ]);
    }

    public function verifyEmail(string $token = ''): void {
        $token   = trim($token ?: $this->input->get('token'));
        $status  = 'invalid';
        $message = 'This verification link is invalid. It may have already been used or the link is incorrect.';

        if (!empty($token)) {
            $httpCode = null;
            $resp     = services_post('api/auth/email/verify', ['token' => $token], [], 10, false, $httpCode);
            if ($resp && !empty($resp->status)) {
                $status  = $resp->status;
                $message = $resp->message ?? $message;
            }
        }

        $this->load->view('login/verify_email', [
            'status'  => $status,
            'message' => $message,
        ]);
    }

    public function doLoginForm(): void {

        try {

            $PostData = $this->input->post();
            if (empty(trim($PostData['UserName'] ?? ''))) {
                $this->session->set_flashdata('danger', 'Username is required.');
                redirect('login');
                return;
            }

            $httpCode = null;
            $rawBody  = null;
            $resp     = services_post('api/auth/login', [
                'identifier' => $PostData['UserName']     ?? '',
                'password'   => $PostData['UserPassword'] ?? '',
            ], [
                'X-Forwarded-For: ' . $this->input->ip_address(),
                'User-Agent: '      . $this->input->user_agent(),
            ], 10, false, $httpCode, $rawBody);

            if (!$rawBody) {
                throw new Exception('Authentication service is unavailable. Please try again.');
            }

            if ($httpCode !== 200) {
                $msg = !empty($resp->message)
                    ? (is_array($resp->message) ? implode(', ', $resp->message) : $resp->message)
                    : 'Invalid username or password.';
                $this->session->set_flashdata('danger', $msg);
                redirect('login');
                return;
            }

            $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

            /* JWT cookie — set from JSON body so a services/CI3 cookie-name mismatch never breaks login. */
            if (!empty($resp->token)) {
                setcookie(getenv('JWT_COOKIE_NAME'), $resp->token, [
                    'expires'  => time() + (int)(getenv('LOGIN_EXPIRE_SECS') ?: 43200),
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                    'secure'   => $isHttps,
                ]);
            }

            /* Trigger services to populate user-scoped menu/permission caches in Redis. */
            if (!empty($resp->token)) {
                services_post('api/auth/refresh', [], ['Authorization: Bearer ' . $resp->token], 10);
            }

            $nextStep = $resp->nextStep ?? 'DASHBOARD';

            /* 180-day password expiry — store changeToken in session; NestJS validates it on submit. */
            if ($nextStep === 'FORCE_PASSWORD_CHANGE' && !empty($resp->changeToken)) {
                $this->session->set_userdata('force_pw_token', $resp->changeToken);
                redirect('change-password/forced');
                return;
            }

            /* Remember me — reached only after the credentials validated successfully.
               Checked: store {username, obfuscated password} in a JS-readable cookie
               so the login page can prefill next time. A later successful login with
               a different password overwrites it automatically.
               Unchecked: clear any previously stored credentials. */
            $rememberCookie = 'r2k_remember';
            if (!empty($PostData['RememberMe'])) {
                $payload = json_encode([
                    'u' => (string)($PostData['UserName'] ?? ''),
                    'p' => $this->_rememberEncode((string)($PostData['UserPassword'] ?? '')),
                ]);
                setcookie($rememberCookie, base64_encode($payload), [
                    'expires'  => time() + 30 * 86400,
                    'path'     => '/',
                    'httponly' => false,
                    'samesite' => 'Lax',
                    'secure'   => $isHttps,
                ]);
            } else {
                setcookie($rememberCookie, '', [
                    'expires'  => time() - 3600,
                    'path'     => '/',
                    'httponly' => false,
                    'samesite' => 'Lax',
                    'secure'   => $isHttps,
                ]);
            }

            $intendedUrl   = $this->session->userdata('intended_url') ?? '';
            $this->session->unset_userdata('intended_url');
            $_paymentPages = ['subscribe', 'signuppayment'];

            if (in_array($nextStep, ['SUBSCRIBE', 'ONBOARDING'])) {
                redirect('subscribe');
            } elseif ($nextStep === 'RENEW') {
                redirect('subscription/renew?reason=expired');
            } elseif (!empty($intendedUrl) && !in_array(explode('/', $intendedUrl)[0], $_paymentPages)) {
                redirect($intendedUrl);
            } else {
                redirect('dashboard');
            }

        } catch (Exception $e) {
            notifyError('Login::doLoginForm', $e);
            $this->session->set_flashdata('danger', $e->getMessage());
            redirect('login');
        }

    }

    // OAuth cross-domain handoff: NestJS passes the token via URL; we set the cookie here
    public function accept(): void {
        $token = (string)($this->input->get('t', true) ?: '');
        $exp   = max(1, (int)($this->input->get('exp', true) ?: 43200));
        $next  = (string)($this->input->get('next', true) ?: 'dashboard');

        if (empty($token)) {
            redirect('login');
            return;
        }

        if (preg_match('/^https?:\/\//i', $next)) {
            $next = 'dashboard';
        }

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie((string)(getenv('JWT_COOKIE_NAME') ?: 'r2k-enterprises-portal'), $token, [
            'expires'  => time() + $exp,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => $isHttps,
        ]);

        /* Persist Google account info so the login page can show the account picker after logout. */
        $gn = trim((string)($this->input->get('gn', true) ?: ''));
        $ge = trim((string)($this->input->get('ge', true) ?: ''));
        $gp = trim((string)($this->input->get('gp', true) ?: ''));
        if ($gn !== '' && $ge !== '') {
            setcookie('r2k_gacct', json_encode(['name' => $gn, 'email' => $ge, 'picture' => $gp]), [
                'expires'  => time() + 365 * 24 * 3600,
                'path'     => '/',
                'httponly' => false,
                'samesite' => 'Lax',
                'secure'   => $isHttps,
            ]);
        }

        // Populate role menu/permissions cache in Redis (same as normal login)
        services_post('api/auth/refresh', [], ['Authorization: Bearer ' . $token], 10);

        redirect($next, 'refresh');
    }

    // ── Forgot / Reset password (public, unauthenticated) ────────────────────

    public function forgotPassword() {
        $this->load->helper('auth');
        if (is_authenticated()) { redirect('dashboard'); return; }
        $this->load->view('login/forgot_password', ['OrgLogo' => $this->_getDefaultOrgLogo()]);
    }

    public function showResetForm($token = null): void {
        $this->load->helper('auth');
        if (is_authenticated()) { redirect('dashboard'); return; }
        if (empty($token)) { redirect('forgot-password'); return; }

        $httpCode  = null;
        $tokenInfo = services_get('api/auth/password/reset/' . urlencode($token), services_server_headers(), 10, false, $httpCode);

        if (!$tokenInfo) {
            /* 410 = expired token; anything else (404, network error) = invalid */
            $this->session->set_flashdata('token_error', $httpCode === 410 ? 'expired' : 'invalid');
            redirect('forgot-password');
            return;
        }

        $this->PageData['token']        = $token;
        $this->PageData['remainingSecs'] = max(0, (int)($tokenInfo->remainingSeconds ?? 0));
        $this->PageData['OrgLogo']       = $this->_getDefaultOrgLogo();
        $this->load->view('login/reset_password', $this->PageData);
    }

    public function doForgotReset(): void {
        $token = trim((string)$this->input->post('ResetToken'));
        try {
            $this->load->helper('auth');
            if (is_authenticated()) { redirect('dashboard'); return; }

            $password = (string)$this->input->post('NewPassword');
            $confirm  = (string)$this->input->post('ConfirmPassword');

            if (empty($token) || empty($password) || empty($confirm)) {
                $this->session->set_flashdata('danger', 'All fields are required.');
                redirect('reset-password/' . $token, 'refresh');
                return;
            }

            if ($password !== $confirm) {
                $this->session->set_flashdata('danger', 'Passwords do not match.');
                redirect('reset-password/' . $token, 'refresh');
                return;
            }

            if (strlen($password) < 8) {
                $this->session->set_flashdata('danger', 'Password must be at least 8 characters.');
                redirect('reset-password/' . $token, 'refresh');
                return;
            }

            /* NestJS handles token validation, password history check, DB update,
               session revocation and the password-changed email. */
            $httpCode = null;
            $resp     = services_post('api/auth/password/reset', [
                'token'           => $token,
                'newPassword'     => $password,
                'confirmPassword' => $confirm,
            ], services_server_headers(), 10, false, $httpCode);

            if ($httpCode !== 200) {
                $msg = !empty($resp->message)
                    ? (is_array($resp->message) ? implode(', ', $resp->message) : $resp->message)
                    : 'Something went wrong. Please try again.';
                /* 410 = expired token — send back to forgot-password to request a fresh link */
                if ($httpCode === 410) {
                    $this->session->set_flashdata('token_error', 'expired');
                    redirect('forgot-password');
                    return;
                }
                $this->session->set_flashdata('danger', $msg);
                redirect('reset-password/' . $token, 'refresh');
                return;
            }

            $this->session->set_flashdata('success', 'Password updated successfully. You can now sign in.');
            redirect('login');

        } catch (Exception $e) {
            notifyError('Login::doForgotReset', $e);
            $this->session->set_flashdata('danger', 'Something went wrong. Please try again.');
            redirect(!empty($token) ? 'reset-password/' . $token : 'forgot-password', 'refresh');
        }
    }

    // ── Forced password change (expired after 180 days) ──────────────────────

    public function forcedPasswordChange(): void {
        $this->load->helper('auth');
        if (is_authenticated()) { redirect('dashboard'); return; }

        $changeToken = (string)($this->session->userdata('force_pw_token') ?? '');
        if (empty($changeToken)) {
            redirect('login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $httpCode = null;
            $resp = services_post('api/auth/password/forced-change', [
                'changeToken'     => $changeToken,
                'newPassword'     => (string)$this->input->post('NewPassword'),
                'confirmPassword' => (string)$this->input->post('ConfirmPassword'),
            ], services_server_headers(), 10, false, $httpCode);

            if ($httpCode !== 200) {
                $msg = !empty($resp->message)
                    ? (is_array($resp->message) ? implode(', ', $resp->message) : $resp->message)
                    : 'Something went wrong. Please try again.';
                $this->session->set_flashdata('danger', $msg);
                redirect('change-password/forced');
                return;
            }

            $this->session->unset_userdata('force_pw_token');
            $this->session->set_flashdata('success', 'Password updated. Please sign in with your new password.');
            redirect('login');
            return;
        }

        $this->PageData['pageTitle'] = 'Update Your Password';
        $this->load->view('login/header', ['pageTitle' => 'Change Password']);
        $this->load->view('login/forced_pw_change', $this->PageData);
        $this->load->view('login/footer');
    }

    /* Send a login OTP — proxies to NestJS and returns JSON. */
    public function sendOtp(): void {
        try {
            $loginToken = trim((string)($this->input->post('loginToken') ?: ''));
            if (empty($loginToken)) {
                $this->_jsonResponse(false, 'Session expired. Please start over.');
                return;
            }
            $httpCode = null;
            $resp     = services_post('api/auth/login/send-otp', [
                'loginToken' => $loginToken,
            ], services_server_headers(), 10, false, $httpCode);

            if ($httpCode !== 200) {
                $msg = !empty($resp->message)
                    ? (is_array($resp->message) ? implode(', ', $resp->message) : $resp->message)
                    : 'Failed to send OTP. Please try again.';
                $this->_jsonResponse(false, $msg, $httpCode === 429 ? 429 : 400);
                return;
            }
            $this->_jsonResponse(true, (string)($resp->message ?? 'OTP sent.'), 200, [
                'cooldown' => (int)($resp->cooldown ?? 60),
            ]);
        } catch (Exception $e) {
            notifyError('Login::sendOtp', $e);
            $this->_jsonResponse(false, 'Something went wrong. Please try again.');
        }
    }

    /* Verify a login OTP — proxies to NestJS, sets JWT cookie, returns JSON redirect instruction. */
    public function doOtpLogin(): void {
        try {
            $loginToken = trim((string)($this->input->post('loginToken') ?: ''));
            $otp        = trim((string)($this->input->post('otp') ?: ''));
            if (empty($loginToken) || empty($otp)) {
                $this->_jsonResponse(false, 'Missing OTP or session token.');
                return;
            }

            $httpCode = null;
            $rawBody  = null;
            $resp     = services_post('api/auth/login/verify-otp', [
                'loginToken' => $loginToken,
                'otp'        => $otp,
            ], services_server_headers(), 10, false, $httpCode, $rawBody);

            if (!$rawBody) {
                $this->_jsonResponse(false, 'Authentication service is unavailable. Please try again.');
                return;
            }

            if ($httpCode !== 200) {
                $msg = !empty($resp->message)
                    ? (is_array($resp->message) ? implode(', ', $resp->message) : $resp->message)
                    : 'Invalid or expired OTP.';
                $this->_jsonResponse(false, $msg);
                return;
            }

            $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

            if (!empty($resp->token)) {
                setcookie(getenv('JWT_COOKIE_NAME'), $resp->token, [
                    'expires'  => time() + (int)(getenv('LOGIN_EXPIRE_SECS') ?: 43200),
                    'path'     => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                    'secure'   => $isHttps,
                ]);
            }

            if (!empty($resp->token)) {
                services_post('api/auth/refresh', [], ['Authorization: Bearer ' . $resp->token], 10);
            }

            $nextStep    = $resp->nextStep ?? 'DASHBOARD';
            $redirectUrl = site_url('dashboard');
            $intendedUrl = $this->session->userdata('intended_url') ?? '';
            $this->session->unset_userdata('intended_url');
            $_paymentPages = ['subscribe', 'signuppayment'];

            if (in_array($nextStep, ['SUBSCRIBE', 'ONBOARDING'])) {
                $redirectUrl = site_url('subscribe');
            } elseif ($nextStep === 'RENEW') {
                $redirectUrl = site_url('subscription/renew?reason=expired');
            } elseif (!empty($intendedUrl) && !in_array(explode('/', $intendedUrl)[0], $_paymentPages)) {
                $redirectUrl = site_url($intendedUrl);
            }

            $this->_jsonResponse(true, 'Signed in.', 200, ['redirectUrl' => $redirectUrl]);
        } catch (Exception $e) {
            notifyError('Login::doOtpLogin', $e);
            $this->_jsonResponse(false, 'Something went wrong. Please try again.');
        }
    }

    /* @param bool   $ok  @param string $message  @param int    $status  @param array  $extra */
    private function _jsonResponse(bool $ok, string $message = '', int $status = 400, array $extra = []): void {
        $payload = array_merge(['ok' => $ok, 'message' => $message], $extra);
        $this->output->set_status_header($ok ? ($status === 200 ? 200 : $status) : $status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload))
            ->_display();
        exit;
    }

    /**
     * Reversible XOR + base64 obfuscation for the remember-me password.
     * This is NOT encryption — it only keeps the raw password out of the
     * cookie value. The login page JS mirrors this algorithm with the same
     * key (REMEMBER_KEY env, shared inline in the view) to decode it back
     * into the password field.
     *
     * @param string $plain
     * @returns string base64 of the XOR'd bytes
     */
    private function _rememberEncode(string $plain): string {
        $key  = (string)(getenv('REMEMBER_KEY') ?: 'R2K-RM-2026-Kx');
        $klen = strlen($key);
        $out  = '';
        for ($i = 0, $n = strlen($plain); $i < $n; $i++) {
            $out .= $plain[$i] ^ $key[$i % $klen];
        }
        return base64_encode($out);
    }

    /**
     * Clears the server-side pending-login session created by Step 1.
     * Called fire-and-forget when the user clicks "Not you?" in the two-step UI.
     */
    public function clearPendingSession(): void {
        $this->session->unset_userdata('login_pending_username');
        $this->session->unset_userdata('login_pending_uid');
        $this->session->unset_userdata('login_pending_expires');
        $this->output->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_output('{"ok":true}')
            ->_display();
        exit;
    }

    public function logout(): void {
        $jwtToken = get_cookie(getenv('JWT_COOKIE_NAME'));
        if (!empty($jwtToken)) {
            services_post('api/auth/logout', [], ['Authorization: Bearer ' . $jwtToken], 5);
        }
        delete_cookie(getenv('JWT_COOKIE_NAME'));
        $this->session->sess_destroy();
        redirect('login');
    }

    /* Checks Upstash first (TTL 1 h) to avoid a cold-start NestJS call on every page load. */
    private function _getDefaultOrgLogo(): string {
        try {
            $cached = $this->upstashservice->get('r2k-login-config');
            if ($cached !== null && !empty($cached['orgLogo'])) {
                return (string)$cached['orgLogo'];
            }
            $resp    = services_get('api/auth/login/config', [], 5);
            $orgLogo = $resp->orgLogo ?? '';
            if ($orgLogo) {
                $this->upstashservice->set('r2k-login-config', ['orgLogo' => $orgLogo], 3600);
            }
            return $orgLogo;
        } catch (Exception $e) {
            return '';
        }
    }

}