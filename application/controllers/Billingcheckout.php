<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Billing checkout — subscription payment page.
 * Reached from /subscribe via a Redis-backed token (24h TTL).
 * Payment AJAX (createOrder, confirmPayment) is handled directly by NestJS.
 *
 * Routes:
 *   GET  /billing/checkout?t={token}  → index()
 *   GET  /billing/checkout/abandon    → abandon()
 */
class Billingcheckout extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    /* ── Checkout page ────────────────────────────────────────────────── */
    public function index(): void {

        $jwtData = $this->pageData['JwtData'] ?? null;
        if (!$jwtData) {
            redirect('login', 'refresh');
            return;
        }

        $orgUID = (int)($jwtData->Org->OrgUID ?? 0);
        $token  = trim($this->input->get('t') ?: '');

        /* Token must be 32 lowercase hex chars */
        if (!$token || !preg_match('/^[0-9a-f]{32}$/', $token)) {
            notifyError('Billingcheckout::index', new Exception('Invalid token format — token=[' . $token . '] orgUID=' . $orgUID));
            redirect('subscribe', 'refresh');
            return;
        }

        /* Validate Redis payment intent */
        $redisKey = 'sub_pay_' . $orgUID . '_' . $token;
        $cached   = $this->redisservice->getCache($redisKey);

        if ($cached->Error || $cached->Value === null) {
            notifyError('Billingcheckout::index', new Exception('Redis miss — key=' . $redisKey . ' msg=' . ($cached->Message ?? 'null')));
            redirect('subscribe', 'refresh');
            return;
        }

        $payload       = $cached->Value;
        $sectorPlanUID = (int)($payload->sector_plan_uid ?? 0);
        $flow          = (string)($payload->flow ?? 'signup');
        $backUrl       = '/' . ltrim((string)($payload->back_url ?? 'subscribe'), '/');

        if ((int)($payload->org_uid ?? 0) !== $orgUID || $sectorPlanUID <= 0) {
            notifyError('Billingcheckout::index', new Exception('Payload mismatch — payload_org=' . ($payload->org_uid ?? 'null') . ' jwt_org=' . $orgUID . ' planUID=' . $sectorPlanUID));
            redirect('subscribe', 'refresh');
            return;
        }

        /* Guard: if subscription is already active, payment was completed by another session */
        $subResp = services_get('api/billing/orgSubscription?orgUID=' . $orgUID, services_server_headers());
        $subData = ($subResp && empty($subResp->Error) && !empty($subResp->Data)) ? $subResp->Data : null;
        if ($subData && ($subData->Status ?? '') === 'Active') {
            $this->redisservice->deleteCache($redisKey);
            /* Re-issue a fresh JWT so middleware sees Active status and doesn't redirect back */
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

        /* Fetch fresh plan details from DB */
        $planResp = services_get('api/billing/plan?sectorPlanUID=' . $sectorPlanUID, services_server_headers());
        $plan = ($planResp && empty($planResp->Error) && !empty($planResp->Data)) ? $planResp->Data : null;
        if (!$plan || (float)$plan->Price <= 0) {
            notifyError('Billingcheckout::index', new Exception('Plan not found or zero price — sectorPlanUID=' . $sectorPlanUID . ' orgUID=' . $orgUID));
            redirect('subscribe', 'refresh');
            return;
        }

        /* For signup: create/update the pending order so confirmPayment can reference it.
           Renewal and upgrade create a fresh order inside confirmPayment itself. */
        if ($flow === 'signup') {
            services_post('api/billing/createPendingOrder',
                ['orgUID' => $orgUID, 'sectorPlanUID' => $sectorPlanUID, 'userUID' => (int)($jwtData->User->UserUID ?? 0)], services_server_headers());
        }

        $pageTitle = match($flow) {
            'renewal' => 'Renew Your Subscription',
            'upgrade' => 'Upgrade Your Plan',
            default   => 'Complete Your Payment',
        };

        $this->load->view('login/header', ['pageTitle' => $pageTitle]);
        $this->load->view('billingcheckout/index', [
            'jwtData'          => $jwtData,
            'JwtToken'         => $this->pageData['JwtToken'] ?? '',
            'plan'             => $plan,
            'flow'             => $flow,
            'orgName'          => $jwtData->Org->OrgName ?? '',
            'orgEmail'         => $jwtData->User->EmailAddress ?? '',
            'totalPrice'       => (float)$plan->TotalAmount,
            'taxableAmount'    => (float)$plan->TaxableAmount,
            'taxAmount'        => (float)$plan->TaxAmount,
            'token'            => $token,
            'backUrl'          => $backUrl,
            'sessionExpiresAt' => (int)($this->pageData['JwtExp'] ?? 0),
        ]);
        $this->load->view('login/footer');
        
    }

    /* ── Done: re-issue a fresh JWT cookie after successful payment ───── */
    /* Called by JS after confirmSubscriptionPayment succeeds.
       billingcheckout has 24 h JWT leeway, so middleware decodes the expired token
       and sets JwtUserKey. This endpoint gets a fresh JWT from NestJS server-side
       and sets it as a cookie so the redirect to dashboard works. */
    public function done(): void {

        $jwtData    = $this->pageData['JwtData']    ?? null;
        $sessionKey = $this->pageData['JwtUserKey'] ?? '';

        if (!$jwtData || !$sessionKey) {
            redirect('login', 'refresh');
            return;
        }

        /* Clean up payment-intent token from Redis (NestJS also deletes it on confirmPayment) */
        $token  = trim($this->input->get('t') ?: '');
        $orgUID = (int)($jwtData->Org->OrgUID ?? 0);
        if ($token && $orgUID && preg_match('/^[0-9a-f]{32}$/', $token)) {
            $this->redisservice->deleteCache('sub_pay_' . $orgUID . '_' . $token);
        }

        $resp = services_post('api/billing/reissueJwt', ['sessionKey' => $sessionKey], services_server_headers());

        if ($resp && empty($resp->Error) && !empty($resp->token)) {
            $ttl = max(60, (int)($resp->ttlSeconds ?? 7200));
            set_cookie(getenv('JWT_COOKIE_NAME'), $resp->token, $ttl);
        }

        redirect('dashboard', 'refresh');
    }

    /* ── Abandon: delete Redis token and return to plan selection ────── */

    public function abandon(): void {
        $jwtData = $this->pageData['JwtData'] ?? null;
        if (!$jwtData) {
            redirect('login', 'refresh');
            return;
        }

        $orgUID        = (int)($jwtData->Org->OrgUID ?? 0);
        $token         = trim($this->input->get('t') ?: '');
        $backUrl       = 'subscribe';
        $sectorPlanUID = 0;

        if ($token && preg_match('/^[0-9a-f]{32}$/', $token)) {
            $redisKey = 'sub_pay_' . $orgUID . '_' . $token;
            $cached   = $this->redisservice->getCache($redisKey);
            if (!$cached->Error && $cached->Value !== null) {
                $backUrl       = ltrim((string)($cached->Value->back_url ?? 'subscribe'), '/');
                $sectorPlanUID = (int)($cached->Value->sector_plan_uid ?? 0);
                $this->redisservice->deleteCache($redisKey);
            }
        }

        /* Pass the previously selected plan UID so the subscribe page can scroll to it. */
        $query = $sectorPlanUID > 0 ? '?plan=' . $sectorPlanUID : '';
        redirect($backUrl . $query, 'refresh');
    }

}