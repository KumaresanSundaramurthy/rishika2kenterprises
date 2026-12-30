<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="/assets/css/signup-flow.css">



<div class="sub-root">

    <!-- Top bar -->
    <div class="sub-topbar">
        <div class="sub-logo">
            <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="Logo">
            <span><?php echo htmlspecialchars(getSiteConfiguration()->ShortName ?? 'App'); ?></span>
        </div>
        <div class="sub-org-pill">
            <i class="ph ph-buildings"></i>
            <?php echo htmlspecialchars($orgName ?? ''); ?>
        </div>
        <div class="sub-topbar-right">
            <?php if (($sessionExpiresAt ?? 0) > 0): ?>
            <div class="sub-session-timer" id="srSessionTimer">
                <i class="ph ph-clock sub-timer-icon" id="srTimerIcon"></i>
                <div class="sub-timer-body">
                    <span class="sub-timer-label">Session expires in</span>
                    <span class="sub-timer-count" id="srTimerDisplay">--:--:--</span>
                </div>
            </div>
            <?php endif; ?>
            <a href="<?= site_url('logout') ?>" class="sub-logout-link"><i class="ph ph-sign-out"></i> Sign out</a>
        </div>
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
            <div class="sub-eyebrow"><i class="ph ph-crown"></i> <?php echo $_flowLabel[$_f] ?? 'Activate Your Account'; ?></div>
            <h1><?php echo $_flowHead[$_f] ?? 'Choose the right plan for you'; ?></h1>
            <p><?php echo $_flowSub[$_f] ?? ''; ?></p>
        </div>

        <div class="sub-layout">

            <!-- Left: Plan cards (loaded via AJAX) -->
            <div class="sub-plans-wrap">
                <h2>Available Plans</h2>
                <div id="subPlansList">
                    <div id="subPlansLoader" style="text-align:center;padding:2.5rem 0;color:#94a3b8;">
                        <i class="ph ph-spinner-gap ph-spin" style="font-size:1.6rem;"></i>
                        <div class="r2k-text-md" style="margin-top:.5rem">Loading plans…</div>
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
                        <i class="ph ph-warning-circle r2k-text-md" style="flex-shrink:0;margin-top:1px"></i>
                        <span id="subAlertText"></span>
                    </div>

                    <hr class="sub-divider">

                    <div class="sub-trust-row">
                        <i class="ph ph-lock"></i>
                        Secure &amp; encrypted payment via Razorpay
                    </div>

                    <?php $_isFreeDefault = ((float)($sub->Price ?? 0) <= 0); ?>
                    <button type="button" class="sub-pay-btn<?php echo $_isFreeDefault ? ' free-btn' : ''; ?>"
                            id="subPayBtn">
                        <i class="<?php echo $_isFreeDefault ? 'ph ph-gift' : 'ph ph-arrow-right'; ?>" id="subPayIcon"></i>
                        <span id="subPayLabel">
                            <?php if (!$_isFreeDefault): ?>
                            Proceed to Pay &#8377;<?php echo number_format((float)$sub->Price, 0); ?>
                            <?php else: ?>
                            Activate Free Plan
                            <?php endif; ?>
                        </span>
                        <span id="subPaySpinner" style="display:none;"><span class="sub-spinner"></span></span>
                    </button>

                    <a href="<?= site_url('logout') ?>" style="display:block;text-align:center;font-size:var(--r2k-text-md);color:rgba(160,190,215,.35);text-decoration:none;transition:color .2s;"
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
    /* Prevent browser from restoring scroll position on page reload when ?plan= is in the URL.
       Must run synchronously (before any callbacks) so it fires before browser scroll restoration. */
    if (window.location.search.indexOf('plan=') !== -1 && 'scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    var JwtToken            = '<?php echo htmlspecialchars($jwtToken ?? '', ENT_QUOTES); ?>';
    var global_services_url = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
    var _subFlow       = '<?php echo $flow ?? ''; ?>';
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
            $('#subPayIcon').attr('class', 'ph ph-gift');
        } else {
            $('#subPayBtn').removeClass('free-btn').off('click').on('click', window.subGoToPayment);
            $('#subPayIcon').attr('class', 'ph ph-arrow-right');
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
                /* Signup flow: upgrade the 2h JWT to 12h before entering the app. */
                window.location.href = (_subFlow === 'signup')
                    ? '<?= site_url("signuppayment/done") ?>'
                    : (data.Redirect || '<?= site_url("dashboard") ?>');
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
     * Read the `?plan=` query param from the current URL.
     * @returns {number} sectorPlanUID or 0
     */
    function _planFromUrl() {
        var params = new URLSearchParams(window.location.search);
        return parseInt(params.get('plan') || '0', 10) || 0;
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
            if (maxUsers > 0)    features += '<span><i class="ph ph-user"></i> Up to ' + maxUsers + ' ' + (maxUsers === 1 ? 'user' : 'users') + '</span>';
            if (maxBranches > 0) features += '<span><i class="ph ph-buildings"></i> Up to ' + maxBranches + ' ' + (maxBranches === 1 ? 'branch' : 'branches') + '</span>';
            if (days > 0)        features += '<span><i class="ph ph-clock"></i> ' + dLabel + '</span>';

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
        $('#subPlansList').html(html || '<div class="r2k-text-85" style="color:#94a3b8;padding:1rem 0">No plans available. Please contact support.</div>');

        /* If we returned from billing checkout via "Change Plan", scroll to the previously selected card. */
        var scrollTo = _planFromUrl();
        if (scrollTo > 0) {
            var $target = $('.sub-plan-card[data-uid="' + scrollTo + '"]');
            if ($target.length) {
                /* Also visually select the card so the right plan is highlighted. */
                subSelectPlan(scrollTo, $target[0]);
                /* Wait for paint + any CSS transitions, then scroll. */
                setTimeout(function () {
                    $target[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 300);
            }
        }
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
                    $('#subPlansList').html('<div class="r2k-text-85" style="color:#ef4444;padding:1rem 0">Could not load plans. Please refresh the page.</div>');
                    return;
                }
                _renderPlans(data.Data);
            },
            error: function () {
                $('#subPlansList').html('<div class="r2k-text-85" style="color:#ef4444;padding:1rem 0">Could not load plans. Please refresh the page.</div>');
            }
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
                $icon.attr('class', 'ph ph-clock-countdown sub-timer-icon');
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

    var _sessionExpiresAt = <?php echo (int)($sessionExpiresAt ?? 0); ?>;

    $(function () {
        _loadPlans();
        if (_sessionExpiresAt > 0) { _startSessionCountdown(); }
    });
}());
</script>

