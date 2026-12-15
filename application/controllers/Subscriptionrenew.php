<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Subscription renewal page — JWT-protected.
 * Requires a valid session JWT (same as all other app pages).
 * The org is identified from the JWT, not from a URL token.
 * All AJAX (createOrder, confirmPayment, prepareCheckout) is handled by NestJS api/renew/*.
 */
class Subscriptionrenew extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    /* ── Renew page ──────────────────────────────────────────────────── */

    public function index(): void {
        $jwtData = $this->pageData['JwtData'] ?? null;
        $orgUID  = (int)($jwtData->Org->OrgUID ?? 0);

        if (!$orgUID) {
            $this->load->view('login/header', ['pageTitle' => 'Invalid Session']);
            $this->load->view('subscription/renew_error');
            $this->load->view('login/footer');
            return;
        }

        /* JWT expiry timestamp — drives the countdown timer on the page */
        $sessionExpiresAt = (int)($this->pageData['JwtExp'] ?? 0);
        $jwtToken         = $this->pageData['JwtToken'] ?? '';

        /* Guard: fetch subscription first — if already active, no need to load anything else */
        $subResp = services_get('api/billing/orgSubscription?orgUID=' . $orgUID, services_server_headers());
        $subData = ($subResp && empty($subResp->Error) && !empty($subResp->Data)) ? $subResp->Data : null;
        if ($subData && ($subData->Status ?? '') === 'Active') {
            /* Re-issue a fresh JWT so the middleware sees the new Active status and doesn't
               redirect back here — same flow as billingcheckout/done() after payment. */
            $sessionKey = $this->pageData['JwtUserKey'] ?? '';
            if ($sessionKey) {
                $resp = services_post('api/billing/reissueJwt', ['sessionKey' => $sessionKey], services_server_headers());
                if ($resp && empty($resp->Error) && !empty($resp->token)) {
                    $ttl = max(60, (int)($resp->ttlSeconds ?? 7200));
                    set_cookie(getenv('JWT_COOKIE_NAME'), $resp->token, $ttl);
                }
            }
            redirect('dashboard', 'refresh');
            return;
        }

        $orgResp   = services_get('api/billing/orgByUID?orgUID='              . $orgUID, services_server_headers());
        $plansResp = services_get('api/billing/billingAvailablePlans?orgUID=' . $orgUID, services_server_headers());

        $org = ($orgResp && empty($orgResp->Error) && !empty($orgResp->Data)) ? $orgResp->Data : null;

        $this->load->view('login/header', ['pageTitle' => 'Renew Subscription']);
        $this->load->view('subscription/renew', [
            'org'              => $org,
            'subscription'     => $subData,
            'plans'            => ($plansResp && empty($plansResp->Error) && !empty($plansResp->Data)) ? $plansResp->Data : [],
            'sessionExpiresAt' => $sessionExpiresAt,
            'jwtToken'         => $jwtToken,
        ]);
        $this->load->view('login/footer');
    }

}
