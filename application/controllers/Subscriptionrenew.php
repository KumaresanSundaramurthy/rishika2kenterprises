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

        $orgResp   = services_get('api/billing/orgByUID?orgUID='              . $orgUID, services_server_headers());
        $subResp   = services_get('api/billing/orgSubscription?orgUID='       . $orgUID, services_server_headers());
        $plansResp = services_get('api/billing/billingAvailablePlans?orgUID=' . $orgUID, services_server_headers());

        $org = ($orgResp && empty($orgResp->Error) && !empty($orgResp->Data)) ? $orgResp->Data : null;

        $this->load->view('login/header', ['pageTitle' => 'Renew Subscription']);
        $this->load->view('subscription/renew', [
            'org'              => $org,
            'subscription'     => ($subResp && empty($subResp->Error) && !empty($subResp->Data)) ? $subResp->Data : null,
            'plans'            => ($plansResp && empty($plansResp->Error) && !empty($plansResp->Data)) ? $plansResp->Data : [],
            'sessionExpiresAt' => $sessionExpiresAt,
            'jwtToken'         => $jwtToken,
        ]);
        $this->load->view('login/footer');
    }

}
