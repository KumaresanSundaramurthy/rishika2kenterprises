<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


<?php
$_flowLabel = ['signup' => 'Account Activation', 'renewal' => 'Subscription Renewal', 'upgrade' => 'Plan Upgrade'];
$_f         = $flow ?? 'signup';
$_total     = (float)($totalPrice ?? 0);
$_taxable   = (float)($taxableAmount ?? 0);
$_tax       = (float)($taxAmount ?? 0);
$_planName  = htmlspecialchars($plan->PlanName ?? '');
$_cycle     = htmlspecialchars($plan->BillingCycle ?? '');
$_days      = (int)($plan->DurationDays ?? 0);
$_planUID   = (int)($plan->SectorPlanUID ?? 0);
$_token     = htmlspecialchars($token ?? '');
?>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* â”€â”€ Root â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-root {
    min-height: 100vh;
    background: #040b18;
    font-family: 'Public Sans', sans-serif;
    color: #e2e8f0;
    display: flex;
    flex-direction: column;
}

/* â”€â”€ Top bar â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 2rem;
    border-bottom: 1px solid rgba(105, 108, 255, 0.12);
    background: rgba(4, 11, 24, 0.85);
    backdrop-filter: blur(8px);
    position: sticky;
    top: 0;
    z-index: 10;
}
.spay-logo { display: flex; align-items: center; gap: 0.6rem; }
.spay-logo img { height: 32px; width: auto; }
.spay-logo span { font-size: 0.95rem; font-weight: 700; color: #e2e8f0; letter-spacing: 0.02em; }
.spay-org-pill {
    display: flex; align-items: center; gap: 0.5rem;
    background: rgba(105, 108, 255, 0.1);
    border: 1px solid rgba(105, 108, 255, 0.2);
    border-radius: 100px;
    padding: 0.35rem 0.85rem;
    font-size:var(--r2k-text-78);
    color: rgba(160, 165, 255, 0.9);
}
.spay-org-pill i { font-size:var(--r2k-text-85); }
.spay-logout-link {
    display: inline-flex; align-items: center; gap: 0.4rem;
    font-size:var(--r2k-text-78); color: rgba(220, 100, 100, 0.75);
    text-decoration: none;
    border: 1px solid rgba(220, 100, 100, 0.25); border-radius: 100px;
    padding: 0.35rem 0.85rem;
    transition: color 0.2s, border-color 0.2s, background 0.2s;
}
.spay-logout-link:hover { color: rgba(240, 120, 120, 1); border-color: rgba(220, 100, 100, 0.55); background: rgba(220, 100, 100, 0.08); }

/* â”€â”€ Body â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 3rem 1.5rem 5rem;
}

/* â”€â”€ Back link â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-back {
    align-self: flex-start;
    max-width: 480px;
    width: 100%;
    margin: 0 auto 1.75rem;
}
.spay-back a {
    display: inline-flex; align-items: center; gap: 0.4rem;
    font-size:var(--r2k-text-82); color: rgba(160, 190, 215, 0.5);
    text-decoration: none;
    transition: color 0.2s;
}
.spay-back a:hover { color: rgba(160, 190, 215, 0.9); }

/* â”€â”€ Card â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-card {
    width: 100%;
    max-width: 480px;
    background: rgba(14, 25, 48, 0.95);
    border: 1px solid rgba(105, 108, 255, 0.2);
    border-radius: 20px;
    padding: 2rem 2rem 1.75rem;
    box-shadow: 0 24px 72px rgba(0, 0, 0, 0.55);
}

.spay-eyebrow {
    display: inline-flex; align-items: center; gap: 0.4rem;
    font-size:var(--r2k-text-70); font-weight: 700; letter-spacing: 0.12em;
    text-transform: uppercase; color: rgba(140, 143, 255, 0.9);
    margin-bottom: 0.65rem;
}
.spay-eyebrow i { font-size:var(--r2k-text-md); }

.spay-card-title {
    font-size: 1.5rem; font-weight: 800; color: #f0f4f8;
    letter-spacing: -0.01em; margin-bottom: 0.3rem;
}
.spay-plan-meta {
    font-size:var(--r2k-text-md); color: rgba(160, 190, 215, 0.45);
    text-transform: uppercase; letter-spacing: 0.07em;
    margin-bottom: 2rem;
}

/* â”€â”€ Summary breakdown â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-summary {
    background: rgba(105, 108, 255, 0.05);
    border: 1px solid rgba(105, 108, 255, 0.14);
    border-radius: 12px;
    padding: 1.15rem 1.2rem;
    margin-bottom: 1.5rem;
}
.spay-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.4rem 0;
}
.spay-row-label { font-size:var(--r2k-text-85); color: rgba(160, 190, 215, 0.55); }
.spay-row-value { font-size:var(--r2k-text-85); color: rgba(200, 220, 240, 0.85); font-variant-numeric: tabular-nums; }
.spay-divider { border: none; border-top: 1px solid rgba(105, 108, 255, 0.12); margin: 0.6rem 0; }
.spay-total-row {
    display: flex; justify-content: space-between; align-items: baseline;
    padding-top: 0.2rem;
}
.spay-total-label { font-size:var(--r2k-text-90); font-weight: 700; color: rgba(200, 220, 240, 0.85); }
.spay-total-amount {
    font-size: 2rem; font-weight: 800; color: #f0f4f8;
    letter-spacing: -0.03em; line-height: 1;
}
.spay-total-amount sup {
    font-size: 1rem; font-weight: 600;
    color: rgba(160, 190, 215, 0.6);
    vertical-align: super; letter-spacing: 0;
}

/* â”€â”€ Trust row â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-trust {
    display: flex; align-items: center; gap: 0.45rem;
    font-size:var(--r2k-text-75); color: rgba(160, 190, 215, 0.38);
    margin-bottom: 1.35rem;
}
.spay-trust i { font-size:var(--r2k-text-88); color: rgba(105, 108, 255, 0.5); }

/* â”€â”€ Pay button â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-btn {
    width: 100%;
    padding: 0.95rem 1.5rem;
    background: linear-gradient(135deg, #696cff 0%, #5254cc 100%);
    border: none; border-radius: 12px;
    color: #fff; font-size: 1rem; font-weight: 700;
    cursor: pointer; font-family: inherit;
    transition: all 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 0.55rem;
    letter-spacing: 0.01em;
    box-shadow: 0 6px 28px rgba(105, 108, 255, 0.38);
    margin-bottom: 1rem;
}
.spay-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #7b7fff 0%, #696cff 100%);
    box-shadow: 0 8px 36px rgba(105, 108, 255, 0.55);
    transform: translateY(-1px);
}
.spay-btn:disabled { opacity: 0.55; cursor: not-allowed; transform: none; box-shadow: none; }

/* â”€â”€ Alert â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-alert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 8px; color: rgba(252, 165, 165, 0.9);
    font-size:var(--r2k-text-82); padding: 0.7rem 0.9rem;
    margin-bottom: 1rem;
    display: none; align-items: flex-start; gap: 0.5rem; line-height: 1.45;
}
.spay-alert.show { display: flex; }

/* â”€â”€ Success screen â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.spay-success {
    display: none;
    flex-direction: column; align-items: center;
    text-align: center; padding: 1.5rem 0;
}
.spay-success.show { display: flex; }
.spay-success-icon {
    width: 60px; height: 60px;
    background: rgba(34, 197, 94, 0.12);
    border: 1px solid rgba(34, 197, 94, 0.3);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.75rem; color: #4ade80; margin-bottom: 1.1rem;
}
.spay-success-title { font-size: 1.2rem; font-weight: 800; color: #f0f4f8; margin-bottom: 0.4rem; }
.spay-success-msg { font-size:var(--r2k-text-85); color: rgba(180, 200, 220, 0.6); line-height: 1.6; margin-bottom: 1.5rem; }
.spay-continue-btn {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.75rem 1.75rem;
    background: linear-gradient(135deg, #696cff 0%, #5254cc 100%);
    border-radius: 10px; color: #fff; font-size:var(--r2k-text-90); font-weight: 700;
    text-decoration: none; cursor: pointer; border: none; font-family: inherit;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(105, 108, 255, 0.35);
}
.spay-continue-btn:hover { background: linear-gradient(135deg, #7b7fff 0%, #696cff 100%); transform: translateY(-1px); }

/* Spinner */
.spay-spinner { display: inline-block; width: 18px; height: 18px; border: 2px solid rgba(255,255,255,0.25); border-top-color: #fff; border-radius: 50%; animation: spay-spin 0.6s linear infinite; flex-shrink: 0; }
@keyframes spay-spin { to { transform: rotate(360deg); } }

/* â”€â”€ Responsive â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
@media (max-width: 560px) {
    .spay-topbar { padding: 1rem 1.25rem; }
    .spay-body { padding: 2rem 1rem 4rem; }
    .spay-card { padding: 1.5rem 1.25rem 1.35rem; }
    .spay-card-title { font-size: 1.25rem; }
    .spay-total-amount { font-size: 1.65rem; }
}

</style>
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
                <div class="spay-eyebrow">
                    <i class="ph ph-receipt"></i>
                    <?php echo $_flowLabel[$_f] ?? 'Payment'; ?>
                </div>
                <div class="spay-card-title"><?php echo $_planName; ?></div>
                <div class="spay-plan-meta">
                    <?php echo $_cycle; ?> &middot; <?php echo $_days; ?> days
                </div>

                <!-- Order summary breakdown -->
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

                <a href="<?= site_url('subscribe') ?>"
                   style="display:block;text-align:center;font-size:var(--r2k-text-78);color:rgba(160,190,215,.35);text-decoration:none;transition:color .2s;"
                   onmouseover="this.style.color='rgba(160,190,215,.7)'"
                   onmouseout="this.style.color='rgba(160,190,215,.35)'">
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
    var _sectorPlanUID = <?php echo (int)$_planUID; ?>;
    var _redirectUrl   = null;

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
