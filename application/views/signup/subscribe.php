<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── Root ─────────────────────────────────────────────────────────── */
.sub-root {
    min-height: 100vh;
    background: #040b18;
    font-family: 'Public Sans', sans-serif;
    color: #e2e8f0;
    display: flex;
    flex-direction: column;
}

/* ── Top bar ──────────────────────────────────────────────────────── */
.sub-topbar {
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

.sub-logo {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.sub-logo img { height: 32px; width: auto; }
.sub-logo span {
    font-size: 0.95rem;
    font-weight: 700;
    color: #e2e8f0;
    letter-spacing: 0.02em;
}

.sub-org-pill {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(105, 108, 255, 0.1);
    border: 1px solid rgba(105, 108, 255, 0.2);
    border-radius: 100px;
    padding: 0.35rem 0.85rem;
    font-size:var(--r2k-text-78);
    color: rgba(160, 165, 255, 0.9);
}
.sub-org-pill i { font-size:var(--r2k-text-85); }

.sub-logout-link {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size:var(--r2k-text-78);
    color: rgba(220, 100, 100, 0.75);
    text-decoration: none;
    border: 1px solid rgba(220, 100, 100, 0.25);
    border-radius: 100px;
    padding: 0.35rem 0.85rem;
    transition: color 0.2s, border-color 0.2s, background 0.2s;
}
.sub-logout-link:hover {
    color: rgba(240, 120, 120, 1);
    border-color: rgba(220, 100, 100, 0.55);
    background: rgba(220, 100, 100, 0.08);
}

/* ── Page body ────────────────────────────────────────────────────── */
.sub-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2.5rem 1.5rem 4rem;
}

.sub-heading-wrap {
    text-align: center;
    max-width: 540px;
    margin-bottom: 2.75rem;
}

.sub-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    background: rgba(105, 108, 255, 0.12);
    border: 1px solid rgba(105, 108, 255, 0.25);
    color: rgba(140, 143, 255, 1);
    font-size:var(--r2k-text-sm);
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    padding: 0.3rem 0.8rem;
    border-radius: 100px;
    margin-bottom: 1rem;
}

.sub-heading-wrap h1 {
    font-size: 1.95rem;
    font-weight: 800;
    color: #f0f4f8;
    line-height: 1.2;
    margin-bottom: 0.6rem;
    letter-spacing: -0.01em;
}

.sub-heading-wrap p {
    font-size:var(--r2k-text-90);
    color: rgba(160, 190, 215, 0.6);
    line-height: 1.7;
}

/* ── Main layout ──────────────────────────────────────────────────── */
.sub-layout {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 1.75rem;
    width: 100%;
    max-width: 980px;
    align-items: start;
}

/* ── Plan cards ───────────────────────────────────────────────────── */
.sub-plans-wrap h2 {
    font-size:var(--r2k-text-75);
    font-weight: 700;
    color: rgba(160, 190, 215, 0.45);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 1rem;
}

.sub-plan-card {
    background: rgba(14, 25, 48, 0.9);
    border: 1px solid rgba(105, 108, 255, 0.14);
    border-radius: 14px;
    padding: 1.35rem 1.5rem;
    margin-bottom: 0.85rem;
    cursor: pointer;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: start;
    gap: 1.1rem;
    position: relative;
    overflow: hidden;
}

.sub-plan-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(105,108,255,0.04) 0%, transparent 60%);
    opacity: 0;
    transition: opacity 0.25s;
    pointer-events: none;
}

.sub-plan-card:hover {
    border-color: rgba(105, 108, 255, 0.35);
    background: rgba(14, 25, 58, 0.95);
}
.sub-plan-card:hover::before { opacity: 1; }

.sub-plan-card.selected {
    border-color: rgba(105, 108, 255, 0.7);
    background: rgba(14, 25, 58, 0.98);
    box-shadow: 0 0 0 1px rgba(105,108,255,0.3), 0 8px 32px rgba(105,108,255,0.15);
}
.sub-plan-card.selected::before { opacity: 1; }

/* Radio dot */
.sub-plan-radio {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid rgba(105, 108, 255, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: border-color 0.2s;
}
.sub-plan-radio::after {
    content: '';
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #696cff;
    opacity: 0;
    transition: opacity 0.2s;
}
.sub-plan-card.selected .sub-plan-radio {
    border-color: #696cff;
}
.sub-plan-card.selected .sub-plan-radio::after { opacity: 1; }

.sub-plan-info {}
.sub-plan-name {
    font-size: 1rem;
    font-weight: 700;
    color: #d4e4f7;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.sub-plan-badge {
    font-size:var(--r2k-text-65);
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 0.2rem 0.55rem;
    border-radius: 100px;
    background: rgba(105, 108, 255, 0.15);
    border: 1px solid rgba(105, 108, 255, 0.3);
    color: #9a9dff;
}
.sub-plan-badge.free {
    background: rgba(34, 197, 94, 0.12);
    border-color: rgba(34, 197, 94, 0.3);
    color: #4ade80;
}

.sub-plan-cycle {
    font-size: 0.76rem;
    color: rgba(160, 190, 215, 0.45);
    text-transform: uppercase;
    letter-spacing: 0.06em;
}

.sub-plan-price-col { text-align: right; flex-shrink: 0; }
.sub-plan-price {
    font-size: 1.5rem;
    font-weight: 800;
    color: #f0f4f8;
    line-height: 1;
    letter-spacing: -0.02em;
}
.sub-plan-price sup {
    font-size:var(--r2k-text-85);
    font-weight: 600;
    color: rgba(160, 190, 215, 0.65);
    vertical-align: super;
    letter-spacing: 0;
}
.sub-plan-price.free-price { color: #4ade80; font-size: 1.15rem; }
.sub-plan-duration {
    font-size:var(--r2k-text-sm);
    color: rgba(160, 190, 215, 0.4);
    margin-top: 0.2rem;
}

.sub-plan-features {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem 0.8rem;
    margin-top: 0.55rem;
}
.sub-plan-features span {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size:var(--r2k-text-sm);
    color: rgba(160, 190, 215, 0.55);
    letter-spacing: 0.02em;
}
.sub-plan-features span i { font-size:var(--r2k-text-82); color: rgba(105, 108, 255, 0.6); }

/* ── Payment panel ────────────────────────────────────────────────── */
.sub-pay-panel {
    background: rgba(14, 25, 48, 0.92);
    border: 1px solid rgba(105, 108, 255, 0.18);
    border-radius: 16px;
    padding: 1.75rem 1.5rem;
    position: sticky;
    top: 80px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.45);
}

.sub-pay-panel h2 {
    font-size:var(--r2k-text-75);
    font-weight: 700;
    color: rgba(160, 190, 215, 0.45);
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 1.25rem;
}

/* Selected plan summary */
.sub-summary-plan {
    background: rgba(105, 108, 255, 0.08);
    border: 1px solid rgba(105, 108, 255, 0.18);
    border-radius: 10px;
    padding: 1rem 1.1rem;
    margin-bottom: 1.5rem;
}

.sub-summary-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #d4e4f7;
    margin-bottom: 0.2rem;
}

.sub-summary-cycle {
    font-size:var(--r2k-text-75);
    color: rgba(160, 190, 215, 0.45);
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 0.9rem;
}

.sub-summary-amount {
    display: flex;
    align-items: baseline;
    gap: 0.25rem;
}
.sub-summary-amount .currency { font-size: 1rem; color: rgba(105, 108, 255, 0.8); font-weight: 600; }
.sub-summary-amount .amount   { font-size: 2.2rem; font-weight: 800; color: #f0f4f8; line-height: 1; letter-spacing: -0.03em; }
.sub-summary-amount .period   { font-size:var(--r2k-text-md); color: rgba(160, 190, 215, 0.45); }

/* Divider */
.sub-divider {
    border: none;
    border-top: 1px solid rgba(105, 108, 255, 0.1);
    margin: 1.25rem 0;
}

/* Trust row */
.sub-trust-row {
    display: flex;
    align-items: center;
    gap: 0.45rem;
    font-size:var(--r2k-text-75);
    color: rgba(160, 190, 215, 0.4);
    margin-bottom: 1.25rem;
}
.sub-trust-row i { font-size:var(--r2k-text-85); color: rgba(105, 108, 255, 0.5); }

/* Pay button */
.sub-pay-btn {
    width: 100%;
    padding: 0.9rem 1.5rem;
    background: linear-gradient(135deg, #696cff 0%, #5254cc 100%);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    letter-spacing: 0.01em;
    box-shadow: 0 4px 24px rgba(105, 108, 255, 0.35);
    margin-bottom: 0.85rem;
}
.sub-pay-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #7b7fff 0%, #696cff 100%);
    box-shadow: 0 6px 30px rgba(105, 108, 255, 0.5);
    transform: translateY(-1px);
}
.sub-pay-btn:disabled { opacity: 0.55; cursor: not-allowed; transform: none; box-shadow: none; }

.sub-pay-btn.free-btn {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    box-shadow: 0 4px 24px rgba(34, 197, 94, 0.3);
}
.sub-pay-btn.free-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #34d870 0%, #22c55e 100%);
    box-shadow: 0 6px 30px rgba(34, 197, 94, 0.45);
}

/* Alert */
.sub-alert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 8px;
    color: rgba(252, 165, 165, 0.9);
    font-size:var(--r2k-text-82);
    padding: 0.65rem 0.85rem;
    margin-bottom: 0.85rem;
    display: none;
    align-items: flex-start;
    gap: 0.5rem;
    line-height: 1.45;
}
.sub-alert.show { display: flex; }

/* Spinner */
.sub-spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.25); border-top-color: #fff; border-radius: 50%; animation: sub-spin 0.6s linear infinite; }
@keyframes sub-spin { to { transform: rotate(360deg); } }

/* ── Responsive ───────────────────────────────────────────────────── */
@media (max-width: 760px) {
    .sub-layout {
        grid-template-columns: 1fr;
    }
    .sub-pay-panel {
        position: static;
        order: -1;
    }
    .sub-body { padding: 1.75rem 1rem 3rem; }
    .sub-topbar { padding: 1rem 1.25rem; }
    .sub-heading-wrap h1 { font-size: 1.55rem; }
}
</style>


<div class="sub-root">

    <!-- Top bar -->
    <div class="sub-topbar">
        <div class="sub-logo">
            <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="Logo">
            <span><?php echo htmlspecialchars(getSiteConfiguration()->ShortName ?? 'App'); ?></span>
        </div>
        <div class="sub-org-pill">
            <i class="bx bx-buildings"></i>
            <?php echo htmlspecialchars($orgName ?? ''); ?>
        </div>
        <a href="<?= site_url('logout') ?>" class="sub-logout-link"><i class="bx bx-log-out"></i> Sign out</a>
    </div>

    <!-- Body -->
    <div class="sub-body">

        <?php
        $_flowLabel = ['signup' => 'Activate Your Account', 'renewal' => 'Renew Subscription', 'upgrade' => 'Upgrade Plan'];
        $_flowHead  = ['signup' => 'Choose the right plan for you', 'renewal' => 'Renew your subscription', 'upgrade' => 'Upgrade your plan'];
        $_flowSub   = [
            'signup'  => 'Your account is ready. Select a plan below to unlock your workspace and get started.',
            'renewal' => 'Your subscription has expired. Select a plan below to reactivate your account.',
            'upgrade' => 'You\'re currently on an active plan. Upgrade anytime to unlock more features.',
        ];
        $_f = $flow ?? 'signup';
        ?>
        <div class="sub-heading-wrap">
            <div class="sub-eyebrow"><i class="bx bx-crown"></i> <?php echo $_flowLabel[$_f] ?? 'Activate Your Account'; ?></div>
            <h1><?php echo $_flowHead[$_f] ?? 'Choose the right plan for you'; ?></h1>
            <p><?php echo $_flowSub[$_f] ?? ''; ?></p>
        </div>

        <div class="sub-layout">

            <!-- Left: Plan cards (loaded via AJAX) -->
            <div class="sub-plans-wrap">
                <h2>Available Plans</h2>
                <div id="subPlansList">
                    <div id="subPlansLoader" style="text-align:center;padding:2.5rem 0;color:#94a3b8;">
                        <i class="bx bx-loader-alt bx-spin" style="font-size:1.6rem;"></i>
                        <div style="margin-top:.5rem;font-size:.83rem;">Loading plans…</div>
                    </div>
                </div>
            </div>

            <!-- Right: Payment panel -->
            <div class="sub-pay-panel">

                <!-- Main content -->
                <div id="subPayMain">
                    <h2>Your Selection</h2>

                    <!-- Selected plan summary -->
                    <div class="sub-summary-plan">
                        <div class="sub-summary-name" id="subSummaryName">
                            <?php echo htmlspecialchars($sub->PlanName ?? 'Select a plan'); ?>
                        </div>
                        <div class="sub-summary-cycle" id="subSummaryCycle">
                            <?php echo htmlspecialchars($sub->BillingCycle ?? ''); ?>
                        </div>
                        <div class="sub-summary-amount" id="subSummaryAmount">
                            <?php if ((float)($sub->Price ?? 0) > 0): ?>
                            <span class="currency">&#8377;</span>
                            <span class="amount"><?php echo number_format((float)$sub->Price, 0); ?></span>
                            <span class="period">/ <?php echo strtolower($sub->BillingCycle ?? 'plan'); ?></span>
                            <?php else: ?>
                            <span class="amount" style="color:#4ade80;font-size:1.5rem;">Free</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Alert -->
                    <div class="sub-alert" id="subAlert">
                        <i class="bx bx-error-circle" style="flex-shrink:0;margin-top:1px;font-size:1rem;"></i>
                        <span id="subAlertText"></span>
                    </div>

                    <hr class="sub-divider">

                    <div class="sub-trust-row">
                        <i class="bx bx-lock-alt"></i>
                        Secure &amp; encrypted payment via Razorpay
                    </div>

                    <?php $_isFreeDefault = ((float)($sub->Price ?? 0) <= 0); ?>
                    <button type="button" class="sub-pay-btn<?php echo $_isFreeDefault ? ' free-btn' : ''; ?>"
                            id="subPayBtn">
                        <i class="bx <?php echo $_isFreeDefault ? 'bx-gift' : 'bx-right-arrow-alt'; ?>" id="subPayIcon"></i>
                        <span id="subPayLabel">
                            <?php if (!$_isFreeDefault): ?>
                            Proceed to Pay &#8377;<?php echo number_format((float)$sub->Price, 0); ?>
                            <?php else: ?>
                            Activate Free Plan
                            <?php endif; ?>
                        </span>
                        <span id="subPaySpinner" style="display:none;"><span class="sub-spinner"></span></span>
                    </button>

                    <a href="<?= site_url('logout') ?>" style="display:block;text-align:center;font-size:var(--r2k-text-78);color:rgba(160,190,215,.35);text-decoration:none;transition:color .2s;"
                       onmouseover="this.style.color='rgba(160,190,215,.7)'" onmouseout="this.style.color='rgba(160,190,215,.35)'">
                        Return later &amp; pay when ready
                    </a>
                </div>

            </div><!-- /pay panel -->
        </div><!-- /layout -->
    </div><!-- /body -->
</div>

<script>
(function () {
    var JwtToken            = '<?php echo htmlspecialchars($jwtToken ?? '', ENT_QUOTES); ?>';
    var global_services_url = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
    var _sectorPlanUID = <?php echo (int)($sub->SectorPlanUID ?? 0); ?>;
    var _planPrice     = <?php echo (float)($sub->Price ?? 0); ?>;
    var _orgName       = <?php echo json_encode($orgName); ?>;
    var _orgEmail      = <?php echo json_encode($orgEmail); ?>;
    var _flow          = <?php echo json_encode($flow ?? 'signup'); ?>;
    var _payLabels     = { signup: 'Pay & Activate', renewal: 'Pay & Renew', upgrade: 'Pay & Upgrade' };

    /* ── Alert helpers ──────────────────────────────────────────── */
    /** @param {string} msg @returns {void} */
    function subShowAlert(msg) {
        $('#subAlertText').text(msg);
        $('#subAlert').addClass('show');
    }

    /** @returns {void} */
    function subHideAlert() {
        $('#subAlert').removeClass('show');
    }

    /** @param {boolean} loading @returns {void} */
    function subSetLoading(loading) {
        $('#subPayBtn').prop('disabled', loading);
        $('#subPayLabel').toggle(!loading);
        $('#subPayIcon').toggle(!loading);
        $('#subPaySpinner').toggle(loading);
    }

    /* ── Plan selection ─────────────────────────────────────────── */
    /**
     * @param {number} planUID
     * @param {HTMLElement} cardEl
     * @returns {void}
     */
    window.subSelectPlan = function (planUID, cardEl) {
        if (planUID === _sectorPlanUID) return;

        subHideAlert();

        /* Optimistic UI: update everything immediately from card data-* attributes */
        $('.sub-plan-card').removeClass('selected');
        $(cardEl).addClass('selected');

        var $card     = $(cardEl);
        var cardName  = cardEl ? ($card.attr('data-name')  || '') : '';
        var cardPrice = cardEl ? parseFloat($card.attr('data-price') || '0') : 0;
        var cardCycle = cardEl ? ($card.attr('data-cycle') || '') : '';
        var cardFree  = cardEl ? ($card.attr('data-free') === '1') : (cardPrice <= 0);

        _sectorPlanUID = planUID;
        _planPrice     = cardPrice;

        $('#subSummaryName').text(cardName);
        $('#subSummaryCycle').text(cardCycle);

        if (!cardFree) {
            $('#subSummaryAmount').html(
                '<span class="currency">&#8377;</span>'
                + '<span class="amount">' + Math.round(cardPrice).toLocaleString('en-IN') + '</span>'
                + '<span class="period">/ ' + cardCycle.toLowerCase() + '</span>'
            );
        } else {
            $('#subSummaryAmount').html('<span class="amount" style="color:#4ade80;font-size:1.5rem;">Free</span>');
        }

        var baseLabel = _payLabels[_flow] || 'Pay';
        $('#subPayLabel').text(!cardFree
            ? baseLabel + ' ₹' + Math.round(cardPrice).toLocaleString('en-IN')
            : 'Activate Free Plan'
        );
        if (cardFree) {
            $('#subPayBtn').addClass('free-btn').off('click').on('click', window.subActivateFree);
            $('#subPayIcon').attr('class', 'bx bx-gift');
        } else {
            $('#subPayBtn').removeClass('free-btn').off('click').on('click', window.subGoToPayment);
            $('#subPayIcon').attr('class', 'bx bx-right-arrow-alt');
        }
    };

    /**
     * Activate the currently selected free plan.
     * Calls changePlan() so the DB, Redis JWT, order, invoice and payment are all
     * written before the redirect — skipping that step is what caused the Middleware
     * PendingPayment gate to bounce the user back here.
     * @returns {void}
     */
    window.subActivateFree = function () {
        var _redirecting = false;
        subHideAlert();
        showUIBlock('Activating your plan…');
        $.ajax({
            url:         global_services_url + 'api/subscribe/changePlan',
            method:      'POST',
            headers:     { Authorization: 'Bearer ' + JwtToken },
            contentType: 'application/json',
            data:        JSON.stringify({ sectorPlanUID: _sectorPlanUID }),
            dataType:    'json',
            success:  function (data) {
                if (data.Error) {
                    subShowAlert(data.Message || 'Could not activate plan. Please try again.');
                    return;
                }
                /* Tell the global ajaxStop handler (default.js) not to hide the overlay. */
                window._r2kRedirecting = true;
                showUIBlock('Plan activated! Taking you to your dashboard…');
                window.location.href = data.Redirect || '<?= site_url("dashboard") ?>';
            },
            error: function (jqXHR) {
                var msg = (jqXHR.responseJSON && jqXHR.responseJSON.Message)
                    ? jqXHR.responseJSON.Message
                    : 'A network error occurred. Please try again.';
                subShowAlert(msg);
            },
            complete: function () {
                if (!window._r2kRedirecting) hideUIBlock();
            }
        });
    };

    /* ── Go to payment confirmation page ───────────────────────── */
    /** @returns {void} */
    window.subGoToPayment = function () {
        subHideAlert();
        showUIBlock('Loading payment summary…');
        _subPreparePayment();
    };

    /** @returns {void} */
    function _subPreparePayment() {
        $.ajax({
            url:         global_services_url + 'api/subscribe/preparePayment',
            method:      'POST',
            headers:     { Authorization: 'Bearer ' + JwtToken },
            contentType: 'application/json',
            data:        JSON.stringify({ sectorPlanUID: _sectorPlanUID }),
            dataType:    'json',
            success:  function (data) {
                if (data.Error) {
                    hideUIBlock();
                    subShowAlert(data.Message || 'Could not prepare payment. Please try again.');
                    return;
                }
                window._r2kRedirecting = true;
                window.location.href = data.Redirect;
            },
            error: function (jqXHR) {
                hideUIBlock();
                var msg = (jqXHR.responseJSON && jqXHR.responseJSON.Message)
                    ? jqXHR.responseJSON.Message
                    : 'A network error occurred. Please try again.';
                subShowAlert(msg);
            }
        });
    }

    /* Wire initial click handler based on starting plan — no inline onclick needed */
    $('#subPayBtn').on('click', _planPrice <= 0 ? window.subActivateFree : window.subGoToPayment);

    /* ── Plan list AJAX load ────────────────────────────────────────── */

    /**
     * @param {string} s
     * @returns {string}
     */
    function _escHtml(s) {
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    /**
     * @param {Array} plans
     * @returns {void}
     */
    function _renderPlans(plans) {
        var popularIdx = plans.length > 2 ? Math.floor((plans.length - 1) / 2) : -1;
        var html = '';
        for (var i = 0; i < plans.length; i++) {
            var p           = plans[i];
            var uid         = parseInt(p.SectorPlanUID, 10);
            var isSelected  = uid === _sectorPlanUID;
            var isFree      = parseFloat(p.Price) <= 0;
            var isPopular   = (i === popularIdx);
            var days        = parseInt(p.DurationDays, 10) || 0;
            var dLabel      = days >= 365 ? Math.round(days / 365) + ' yr' : days + ' days';
            var maxUsers    = parseInt(p.MaxUsers, 10) || 0;
            var maxBranches = parseInt(p.MaxBranches, 10) || 0;
            var cycle       = _escHtml(p.BillingCycle || '');
            var planName    = _escHtml(p.PlanName || '');

            var badge = isPopular
                ? '<span class="sub-plan-badge">Popular</span>'
                : (isFree ? '<span class="sub-plan-badge free">Free</span>' : '');

            var features = '';
            if (maxUsers > 0)    features += '<span><i class="bx bx-user"></i> Up to ' + maxUsers + ' ' + (maxUsers === 1 ? 'user' : 'users') + '</span>';
            if (maxBranches > 0) features += '<span><i class="bx bx-building"></i> Up to ' + maxBranches + ' ' + (maxBranches === 1 ? 'branch' : 'branches') + '</span>';
            if (days > 0)        features += '<span><i class="bx bx-time"></i> ' + dLabel + '</span>';

            var priceCol = isFree
                ? '<div class="sub-plan-price free-price">Free</div>'
                : '<div class="sub-plan-price"><sup>&#8377;</sup>' + Math.round(parseFloat(p.Price)).toLocaleString('en-IN') + '</div>'
                  + '<div class="sub-plan-duration">/ ' + cycle.toLowerCase() + '</div>';

            html += '<div class="sub-plan-card' + (isSelected ? ' selected' : '') + '"'
                + ' onclick="subSelectPlan(' + uid + ', this)"'
                + ' data-uid="' + uid + '"'
                + ' data-name="' + planName + '"'
                + ' data-price="' + parseFloat(p.Price) + '"'
                + ' data-cycle="' + cycle + '"'
                + ' data-days="' + days + '"'
                + ' data-free="' + (isFree ? '1' : '0') + '">'
                + '<div class="sub-plan-radio" style="margin-top:3px;"></div>'
                + '<div class="sub-plan-info">'
                +   '<div class="sub-plan-name">' + planName + badge + '</div>'
                +   '<div class="sub-plan-cycle">' + cycle + '</div>'
                +   '<div class="sub-plan-features">' + features + '</div>'
                + '</div>'
                + '<div class="sub-plan-price-col">' + priceCol + '</div>'
                + '</div>';
        }
        $('#subPlansList').html(html || '<div style="color:#94a3b8;font-size:.85rem;padding:1rem 0;">No plans available. Please contact support.</div>');
    }

    /**
     * @returns {void}
     */
    function _loadPlans() {
        $.ajax({
            url:     global_services_url + 'api/subscribe/availablePlans',
            method:  'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            dataType: 'json',
            success: function (data) {
                if (data.Error || !data.Data || !data.Data.length) {
                    $('#subPlansList').html('<div style="color:#ef4444;font-size:.85rem;padding:1rem 0;">Could not load plans. Please refresh the page.</div>');
                    return;
                }
                _renderPlans(data.Data);
            },
            error: function () {
                $('#subPlansList').html('<div style="color:#ef4444;font-size:.85rem;padding:1rem 0;">Could not load plans. Please refresh the page.</div>');
            }
        });
    }

    $(function () { _loadPlans(); });
}());
</script>

