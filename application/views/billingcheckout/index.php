<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="/assets/css/signup-flow.css">


<?php
$sessionExpiresAt = (int)($sessionExpiresAt ?? 0);
$_flowLabel = ['signup' => 'Account Activation', 'renewal' => 'Subscription Renewal', 'upgrade' => 'Plan Upgrade'];
$_f         = $flow ?? 'signup';
$_total     = (float)($totalPrice ?? 0);
$_taxable   = (float)($taxableAmount ?? 0);
$_tax       = (float)($taxAmount ?? 0);
$_planName  = htmlspecialchars($plan->PlanName ?? '');
$_cycle     = htmlspecialchars($plan->BillingCycle ?? '');
$_days      = (int)($plan->DurationDays ?? 0);
$_planUID   = (int)($plan->SectorPlanUID ?? 0);
$_taxRate   = (int)($plan->TaxRate ?? 18);
$_backUrl   = htmlspecialchars($backUrl ?? '/subscribe', ENT_QUOTES, 'UTF-8');
?>

<div class="spay-root">

    <!-- Top bar -->
    <div class="spay-topbar">
        <div class="spay-logo">
            <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="Logo">
            <span><?php echo htmlspecialchars(getSiteConfiguration()->ShortName ?? 'App'); ?></span>
        </div>
        <div class="spay-org-pill">
            <i class="ph ph-buildings"></i>
            <?php echo htmlspecialchars($orgName ?? ''); ?>
        </div>
        <div class="spay-topbar-right">
            <?php if ($sessionExpiresAt > 0): ?>
            <div class="spay-session-timer" id="srSessionTimer">
                <i class="ph ph-clock spay-timer-icon" id="srTimerIcon"></i>
                <div class="spay-timer-body">
                    <span class="spay-timer-label">Session expires in</span>
                    <span class="spay-timer-count" id="srTimerDisplay">--:--:--</span>
                </div>
            </div>
            <?php endif; ?>
            <a href="<?= site_url('logout') ?>" class="spay-logout-link"><i class="ph ph-sign-out"></i> Sign out</a>
        </div>
    </div>

    <!-- Body -->
    <div class="spay-body">

        <div class="spay-card">

            <!-- Main content -->
            <div id="spayMain">
                <div class="spay-plan-header">
                    <div>
                        <div class="spay-eyebrow">
                            <i class="ph ph-receipt"></i>
                            <?php echo $_flowLabel[$_f] ?? 'Payment'; ?>
                        </div>
                        <div class="spay-card-title"><?php echo $_planName; ?></div>
                        <div class="spay-plan-meta"><?php echo $_cycle; ?> &middot; <?php echo $_days; ?> days</div>
                    </div>
                    <a href="<?= site_url('billing/checkout/abandon') ?>?t=<?php echo urlencode($token ?? ''); ?>" class="spay-change-link spay-abandon-link">
                        <i class="ph ph-arrow-left"></i> Change Plan
                    </a>
                </div>

                <div class="spay-summary">
                    <div class="spay-row">
                        <span class="spay-row-label">Subscription fee</span>
                        <span class="spay-row-value">&#8377;<?php echo number_format($_taxable, 2); ?></span>
                    </div>
                    <div class="spay-row">
                        <span class="spay-row-label">GST <?php echo $_taxRate; ?>%</span>
                        <span class="spay-row-value">&#8377;<?php echo number_format($_tax, 2); ?></span>
                    </div>
                    <hr class="spay-divider">
                    <div class="spay-total-row">
                        <span class="spay-total-label">Total Payable</span>
                        <span class="spay-total-amount"><sup>&#8377;</sup><?php echo number_format($_total, 0); ?></span>
                    </div>
                </div>

                <div class="spay-trust">
                    <i class="ph ph-lock"></i>
                    Payments are secured &amp; encrypted via Razorpay
                </div>

                <div class="spay-alert" id="spayAlert">
                    <i class="ph ph-warning-circle r2k-text-md" style="flex-shrink:0;margin-top:1px"></i>
                    <span id="spayAlertText"></span>
                </div>

                <button type="button" class="spay-btn" id="spayPayBtn" onclick="spayConfirmAndPay()">
                    <i class="ph ph-credit-card" id="spayPayIcon"></i>
                    <span id="spayPayLabel">Confirm &amp; Pay &#8377;<?php echo number_format($_total, 0); ?></span>
                    <span id="spayPaySpinner" style="display:none;"><span class="spay-spinner"></span></span>
                </button>

                <a href="<?= site_url('billing/checkout/abandon') ?>?t=<?php echo urlencode($token ?? ''); ?>" class="spay-return-link spay-abandon-link">
                    Return later &amp; pay when ready
                </a>
            </div>

            <!-- Success screen -->
            <div class="spay-success" id="spaySuccess">
                <div class="spay-success-icon"><i class="ph ph-check"></i></div>
                <div class="spay-success-title">You're all set!</div>
                <p class="spay-success-msg">Your subscription is now active. Welcome aboard.</p>
                <button type="button" class="spay-continue-btn" onclick="spayContinue()">
                    Continue <i class="ph ph-arrow-right"></i>
                </button>
            </div>

        </div>
    </div>
</div>

<script>
(function () {
    var global_services_url = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
    var JwtToken = '<?php echo $JwtToken ?? ''; ?>';
    var _sectorPlanUID = <?php echo (int)$_planUID; ?>;
    var _payToken      = '<?php echo htmlspecialchars($token ?? '', ENT_QUOTES, 'UTF-8'); ?>';
    var _orgId         = <?php echo (int)($jwtData->Org->OrgUID ?? 0); ?>;
    var _userId        = <?php echo (int)($jwtData->User->UserUID ?? 0); ?>;

    $(document).on('click', '.spay-abandon-link', function (e) {
        e.preventDefault();
        if ($(this).hasClass('spay-link-disabled')) return;
        showUIBlock('Redirecting…');
        window.location.href = $(this).attr('href');
    });

    /** @param {string} msg @returns {void} */
    function spayShowAlert(msg) {
        $('#spayAlertText').text(msg);
        $('#spayAlert').addClass('show');
    }

    /** @returns {void} */
    function spayHideAlert() {
        $('#spayAlert').removeClass('show');
    }

    /** @param {boolean} loading @returns {void} */
    function spaySetLoading(loading) {
        $('#spayPayBtn').prop('disabled', loading);
        $('#spayPayLabel').toggle(!loading);
        $('#spayPayIcon').toggle(!loading);
        $('#spayPaySpinner').toggle(loading);
        $('.spay-change-link, .spay-logout-link').toggleClass('spay-link-disabled', loading);
    }

    /** @returns {void} */
    window.spayConfirmAndPay = function () {
        spayHideAlert();
        spaySetLoading(true);
        showUIBlock('Preparing your payment…');
        ajaxLoading(0);
        $.ajax({
            url:     global_services_url + 'api/billing/createSubscriptionOrder',
            method:  'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify({ orgId: _orgId, userId: _userId, sectorPlanUID: _sectorPlanUID }),
            success: function (data) {
                if (data.Error) {
                    spaySetLoading(false);
                    hideUIBlock();
                    spayShowAlert(data.Message || 'Unable to initiate payment. Please try again.');
                    return;
                }

                /* Hide overlay so Razorpay modal is visible */
                hideUIBlock();

                var options = {
                    key:         data.key_id,
                    amount:      data.amount,
                    currency:    data.currency || 'INR',
                    name:        data.name,
                    description: data.description,
                    order_id:    data.order_id,
                    prefill:     data.prefill || {},
                    theme:       { color: '#696cff' },
                    modal: {
                        ondismiss: function () {
                            spaySetLoading(false);
                            spayShowAlert('Payment was cancelled. Click Confirm & Pay to try again.');
                        }
                    },
                    handler: function (response) {
                        spayHideAlert();
                        showUIBlock('Verifying your payment…');
                        _spayVerifyPayment(response, data.order_id);
                    }
                };

                var rzp = new Razorpay(options);
                rzp.on('payment.failed', function (resp) {
                    spaySetLoading(false);
                    spayShowAlert(resp.error.description || 'Payment failed. Please try again.');
                });
                rzp.open();
            },
            error: function (jqXHR) {
                spaySetLoading(false);
                hideUIBlock();
                var msg = (jqXHR.responseJSON && jqXHR.responseJSON.Message)
                    ? jqXHR.responseJSON.Message
                    : 'A network error occurred. Please check your connection and try again.';
                spayShowAlert(msg);
            },
            complete: function () { ajaxLoading(1); }
        });
    };

    /**
     * @param {object} response
     * @param {string} orderId
     * @returns {void}
     */
    function _spayVerifyPayment(response, orderId) {
        ajaxLoading(0);
        $.ajax({
            url:     global_services_url + 'api/billing/confirmSubscriptionPayment',
            method:  'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            contentType: 'application/json',
            dataType: 'json',
            data: JSON.stringify({
                orgId:              _orgId,
                userId:             _userId,
                sectorPlanUID:      _sectorPlanUID,
                token:              _payToken,
                razorpayOrderId:    orderId,
                razorpayPaymentId:  response.razorpay_payment_id,
                razorpaySignature:  response.razorpay_signature
            }),
            success: function (data) {
                spaySetLoading(false);
                if (data.Error) {
                    hideUIBlock();
                    spayShowAlert(data.Message || 'Payment verification failed. Please contact support.');
                    return;
                }
                showUIBlock('All done! Redirecting you to your workspace…');
                window._r2kRedirecting = true;
                /* Redirect through billingcheckout/done so CI3 can re-issue a fresh JWT cookie.
                   The old JWT was clamped to grace-end and is now expired; a direct dashboard
                   redirect would loop the user back to the renew page. */
                window.location.href = '<?= site_url("billingcheckout/done") ?>?t=' + encodeURIComponent(_payToken);
            },
            error: function (jqXHR) {
                spaySetLoading(false);
                hideUIBlock();
                var msg = (jqXHR.responseJSON && jqXHR.responseJSON.Message)
                    ? jqXHR.responseJSON.Message
                    : 'Verification failed. Contact support with payment ID: ' + (response.razorpay_payment_id || '');
                spayShowAlert(msg);
            },
            complete: function () { ajaxLoading(1); }
        });
    }

    /**
     * Countdown timer for the JWT session.
     * Transitions: teal → amber at 30 min → red at 10 min → expired + logout.
     * @returns {void}
     */
    function _startSessionCountdown() {
        var $timer   = $('#srSessionTimer');
        var $display = $('#srTimerDisplay');
        var $icon    = $('#srTimerIcon');
        var _iv;

        function _tick() {
            var remaining = _sessionExpiresAt - Math.floor(Date.now() / 1000);

            if (remaining <= 0) {
                clearInterval(_iv);
                $timer.removeClass('state-warn state-urgent').addClass('state-expired');
                $icon.attr('class', 'ph ph-clock-countdown spay-timer-icon');
                $display.text('Expired');
                setTimeout(function () {
                    showUIBlock('Session expired. Redirecting to login…');
                    setTimeout(function () {
                        window.location.href = '<?= base_url('logout') ?>';
                    }, 1800);
                }, 800);
                return;
            }

            var h = Math.floor(remaining / 3600);
            var m = Math.floor((remaining % 3600) / 60);
            var s = remaining % 60;
            $display.text(
                (h > 0 ? String(h) + ':' : '') +
                String(m).padStart(h > 0 ? 2 : 1, '0') + ':' +
                String(s).padStart(2, '0')
            );

            if (remaining <= 600) {
                $timer.removeClass('state-warn').addClass('state-urgent');
            } else if (remaining <= 1800) {
                $timer.removeClass('state-urgent').addClass('state-warn');
            }
        }

        _tick();
        _iv = setInterval(_tick, 1000);
    }

    var _sessionExpiresAt = <?php echo $sessionExpiresAt; ?>;
    if (_sessionExpiresAt > 0) { _startSessionCountdown(); }

}());
</script>

<!-- Razorpay SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
