<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="/assets/css/signup-flow.css">


<?php
$_flowLabel = ['signup' => 'Account Activation', 'renewal' => 'Subscription Renewal', 'upgrade' => 'Plan Upgrade'];
$_f = $flow ?? 'signup';
$_total    = (float)($totalPrice ?? 0);
$_taxable  = (float)($taxableAmount ?? 0);
$_tax      = (float)($taxAmount ?? 0);
$_planName = htmlspecialchars($sub->PlanName ?? '');
$_cycle    = htmlspecialchars($sub->BillingCycle ?? '');
$_days     = (int)($sub->DurationDays ?? 0);
$_sectorPlanUID = (int)($sub->SectorPlanUID ?? 0);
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
        <a href="<?= site_url('logout') ?>" class="spay-logout-link"><i class="ph ph-sign-out"></i> Sign out</a>
    </div>

    <!-- Body -->
    <div class="spay-body">

        <!-- Back link -->
        <div class="spay-back">
            <a href="<?= site_url('subscribe') ?>"><i class="ph ph-arrow-left"></i> Change Plan</a>
        </div>

        <!-- Payment card -->
        <div class="spay-card">

            <!-- Main content -->
            <div id="spayMain">
                <div class="spay-card-eyebrow"><?php echo $_flowLabel[$_f] ?? 'Payment'; ?></div>
                <div class="spay-card-title"><?php echo $_planName; ?></div>
                <div class="spay-plan-meta"><?php echo $_cycle; ?> &middot; <?php echo $_days; ?> days</div>

                <div class="spay-summary">
                    <div class="spay-row">
                        <span class="spay-row-label">Subscription fee</span>
                        <span class="spay-row-value">&#8377;<?php echo number_format($_taxable, 2); ?></span>
                    </div>
                    <div class="spay-row">
                        <span class="spay-row-label">GST 18%</span>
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

                <a href="<?= site_url('subscribe') ?>" style="display:block;text-align:center;font-size:var(--r2k-text-md);color:rgba(160,190,215,.35);text-decoration:none;transition:color .2s;"
                   onmouseover="this.style.color='rgba(160,190,215,.7)'" onmouseout="this.style.color='rgba(160,190,215,.35)'">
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

        </div><!-- /card -->
    </div><!-- /body -->
</div>

<script>
(function () {
    var _sectorPlanUID = <?php echo $_sectorPlanUID; ?>;
    var _redirectUrl   = null;

    /* ── Alert helpers ──────────────────────────────────────────── */
    /** @param {string} msg @returns {void} */
    function spayShowAlert(msg) {
        document.getElementById('spayAlertText').textContent = msg;
        document.getElementById('spayAlert').classList.add('show');
    }
    function spayHideAlert() {
        document.getElementById('spayAlert').classList.remove('show');
    }

    /** @param {boolean} loading @returns {void} */
    function spaySetLoading(loading) {
        var btn     = document.getElementById('spayPayBtn');
        var label   = document.getElementById('spayPayLabel');
        var spinner = document.getElementById('spayPaySpinner');
        var icon    = document.getElementById('spayPayIcon');
        btn.disabled          = loading;
        label.style.display   = loading ? 'none' : '';
        icon.style.display    = loading ? 'none' : '';
        spinner.style.display = loading ? '' : 'none';
    }

    /* ── Confirm & Pay ──────────────────────────────────────────── */
    /** @returns {void} */
    window.spayConfirmAndPay = function () {
        spayHideAlert();
        spaySetLoading(true);

        fetch('/subscribe/createOrder', {
            method:  'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body:    'sector_plan_uid=' + encodeURIComponent(_sectorPlanUID),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.Error) {
                spaySetLoading(false);
                spayShowAlert(data.Message || 'Unable to initiate payment. Please try again.');
                return;
            }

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
                    _spayVerifyPayment(response, data.order_id);
                }
            };

            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function (resp) {
                spaySetLoading(false);
                spayShowAlert(resp.error.description || 'Payment failed. Please try again.');
            });
            rzp.open();
        })
        .catch(function () {
            spaySetLoading(false);
            spayShowAlert('A network error occurred. Please check your connection and try again.');
        });
    };

    /**
     * @param {object} response
     * @param {string} orderId
     * @returns {void}
     */
    function _spayVerifyPayment(response, orderId) {
        var body = new URLSearchParams({
            sector_plan_uid:     _sectorPlanUID,
            razorpay_order_id:   orderId,
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_signature:  response.razorpay_signature,
        });

        fetch('/subscribe/confirmPayment', {
            method:  'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body:    body.toString(),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            spaySetLoading(false);
            if (data.Error) {
                spayShowAlert(data.Message || 'Payment verification failed. Please contact support.');
                return;
            }
            _redirectUrl = data.Redirect || '/dashboard';
            document.getElementById('spayMain').style.display    = 'none';
            document.getElementById('spaySuccess').classList.add('show');
        })
        .catch(function () {
            spaySetLoading(false);
            spayShowAlert('Verification failed. Contact support with payment ID: ' + (response.razorpay_payment_id || ''));
        });
    }

    /** @returns {void} */
    window.spayContinue = function () {
        showUIBlock('Taking you to your workspace…');
        window.location.href = _redirectUrl || '/dashboard';
    };
}());
</script>

<!-- Razorpay SDK -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
