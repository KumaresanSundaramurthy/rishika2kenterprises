<?php defined('BASEPATH') OR exit('No direct script access allowed');

$orgName          = htmlspecialchars($org->Name ?? 'Your Organisation', ENT_QUOTES, 'UTF-8');
$sessionExpiresAt = (int)($sessionExpiresAt ?? 0);
$currentPlanUID = $subscription->SectorPlanUID ?? null;
$currentStatus  = $subscription->Status        ?? null;
$currentMaxUsers     = (int)($subscription->MaxUsers     ?? 0);
$currentMaxBranches  = (int)($subscription->MaxBranches  ?? 0);
$currentDurationDays = (int)($subscription->DurationDays ?? 0);

/* Split plans by billing cycle */
$monthly = [];
$yearly  = [];
foreach ($plans as $p) {
    if ($p->BillingCycle === 'Yearly') $yearly[]  = $p;
    else                               $monthly[] = $p;
}

/* Calculate max yearly saving vs paying monthly for a year.
   Sort copies by price so mismatched test plans don't skew the pairing. */
$yearlySavingPct = 0;
if (!empty($monthly) && !empty($yearly)) {
    $sortedM = $monthly; $sortedY = $yearly;
    usort($sortedM, fn($a, $b) => (float)$a->Price <=> (float)$b->Price);
    usort($sortedY, fn($a, $b) => (float)$a->Price <=> (float)$b->Price);
    $maxSaving = 0;
    $count = min(count($sortedM), count($sortedY));
    for ($i = 0; $i < $count; $i++) {
        $mPrice = (float)$sortedM[$i]->Price;
        $yPrice = (float)$sortedY[$i]->Price;
        if ($mPrice > 0 && $yPrice > 0) {
            $annualIfMonthly = $mPrice * 12;
            $saving = ($annualIfMonthly - $yPrice) / $annualIfMonthly * 100;
            if ($saving > $maxSaving) $maxSaving = $saving;
        }
    }
    $yearlySavingPct = $maxSaving > 0 ? (int)floor($maxSaving) : 0;
}

/* Default to the billing cycle the org was on; fall back to Monthly */
$defaultCycle = (($subscription->BillingCycle ?? 'Monthly') === 'Yearly') ? 'Yearly' : 'Monthly';
?>
<link rel="stylesheet" href="/assets/css/signup-flow.css">


<div class="sr-root">

    <!-- Session countdown timer — fixed top-left -->
    <?php if ($sessionExpiresAt > 0): ?>
    <div class="sr-session-timer" id="srSessionTimer">
        <i class="ph ph-clock sr-timer-icon" id="srTimerIcon"></i>
        <div class="sr-timer-body">
            <span class="sr-timer-label">Session expires in</span>
            <span class="sr-timer-count" id="srTimerDisplay">2:00:00</span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Back to Login — fixed top-right -->
    <button type="button" class="sr-back" id="srBackBtn">
        <i class="ph ph-arrow-left r2k-text-88"></i> Back to Login
    </button>

    <!-- Header -->
    <div class="sr-header">
        <div class="sr-org-identity">
            <?php $orgLogo = $org->Logo ?? ''; if (!empty($orgLogo)): ?>
                <img src="<?php echo htmlspecialchars($orgLogo, ENT_QUOTES); ?>"
                     alt="<?php echo $orgName; ?> logo"
                     class="sr-org-logo">
            <?php endif; ?>
            <h1 class="sr-org-name"><?php echo $orgName; ?></h1>
        </div>
    </div>

    <!-- Persistent subscription expired warning banner -->
    <div class="sr-warn-banner">
        <i class="ph ph-warning-circle sr-warn-banner-icon"></i>
        <div class="sr-warn-banner-body">
            <div class="sr-warn-banner-title">Your subscription has expired</div>
            <div class="sr-warn-banner-msg">Access to <strong><?php echo $orgName; ?></strong>'s business data and operations has been paused. Choose a plan below to restore full access instantly.</div>
        </div>
    </div>

    <!-- Cycle toggle -->
    <?php if (!empty($monthly) && !empty($yearly)): ?>
    <div class="sr-toggle-wrap">
        <button class="sr-toggle-btn <?php echo $defaultCycle === 'Monthly' ? 'active' : ''; ?>" id="srToggleMonthly" onclick="switchCycle('Monthly')">Monthly</button>
        <button class="sr-toggle-btn <?php echo $defaultCycle === 'Yearly'  ? 'active' : ''; ?>" id="srToggleYearly" onclick="switchCycle('Yearly')">
            Yearly
            <?php if ($yearlySavingPct > 0): ?>
                <span class="sr-save-badge">SAVE ~<?php echo $yearlySavingPct; ?>%</span>
            <?php endif; ?>
        </button>
    </div>
    <?php endif; ?>

    <!-- Plan cards -->
    <div class="sr-plans-grid">

        <?php
        /* Determine which SectorPlanUID is the current one for badge logic */
        $allPlans = array_merge($monthly ?: [], $yearly ?: []);
        $currentSectorPlanUID = (int)($subscription->SectorPlanUID ?? 0);

        /* Find price rank + plan code of current plan */
        $currentPrice    = 0;
        $currentPlanCode = '';
        foreach ($allPlans as $p) {
            if ((int)$p->SectorPlanUID === $currentSectorPlanUID) {
                $currentPrice    = (float)$p->Price;
                $currentPlanCode = strtolower(trim($p->PlanCode ?? ''));
                break;
            }
        }
        /* Trial = PlanCode is 'trial' OR price is 0 */
        $wasTrial = ($currentPlanCode === 'trial' || $currentPrice == 0);

        /* Assign tiers by position within each billing cycle */
        $tierNames    = ['basic', 'pro', 'ent'];
        $tierBtnClass = ['tier-basic', 'tier-pro', 'tier-ent'];
        $cycleCounters = ['Monthly' => 0, 'Yearly' => 0];

        /* Render both cycles; JS toggles visibility */
        foreach ($allPlans as $p):
            $billingCycle = $p->BillingCycle;
            $tierIdx     = $cycleCounters[$billingCycle] ?? 0;
            $tier        = $tierNames[min($tierIdx, 2)];
            $tierBtn     = $tierBtnClass[min($tierIdx, 2)];
            $cycleCounters[$billingCycle]++;

            /* Strip " — Monthly" / " — Yearly" suffix — cycle is shown on the toggle */
            $displayName = trim(preg_replace('/\s*[—\-]+\s*(Monthly|Yearly)\s*$/i', '', $p->PlanName));

            $isCurrent   = ((int)$p->SectorPlanUID === $currentSectorPlanUID);
            $isUpgrade   = (!$isCurrent && (float)$p->Price > $currentPrice && $currentPrice > 0);
            $isDowngrade = (!$isCurrent && (float)$p->Price < $currentPrice && $currentPrice > 0);
            $cycle       = $billingCycle === 'Yearly' ? '/yr' : '/mo';
            $cardClass   = 'sr-plan-card' . ($isCurrent ? ' is-current' : '');

            $taxableAmt  = !empty($p->TaxableAmount) ? (float)$p->TaxableAmount : round((float)$p->Price * 100 / 118, 2);
            $taxAmt      = !empty($p->TaxAmount)     ? (float)$p->TaxAmount     : round((float)$p->Price * 18  / 118, 2);
            $btnLabel    = $isCurrent ? 'Renew — ₹' . number_format((float)$p->Price, 0, '.', ',') : 'Select — ₹' . number_format((float)$p->Price, 0, '.', ',');
        ?>
        <div class="<?php echo $cardClass; ?>"
             data-tier="<?php echo $tier; ?>"
             data-cycle="<?php echo htmlspecialchars($billingCycle, ENT_QUOTES); ?>"
             data-plan-uid="<?php echo (int)$p->SectorPlanUID; ?>"
             data-price="<?php echo number_format((float)$p->Price, 2, '.', ''); ?>"
             data-plan-name="<?php echo htmlspecialchars($displayName, ENT_QUOTES); ?>">

            <div class="sr-card-top">
                <div>
                    <p class="sr-plan-name"><?php echo htmlspecialchars($displayName, ENT_QUOTES); ?></p>
                    <div class="sr-plan-accent-line"></div>
                </div>
                <div class="sr-card-badges">
                    <?php
                    /* Enterprise always carries the Popular badge */
                    if ($tier === 'ent'): ?>
                        <span class="sr-badge sr-badge-popular">&#9733; Popular</span>
                    <?php endif;

                    /* Status badge — applies to every tier including Enterprise */
                    if ($wasTrial):
                        if ($isCurrent): ?>
                            <span class="sr-badge sr-badge-trial">Trial</span>
                        <?php endif;
                    else:
                        if ($isCurrent): ?>
                            <span class="sr-badge sr-badge-previous">Previous Plan</span>
                        <?php elseif ($isUpgrade): ?>
                            <span class="sr-badge sr-badge-upgrade">Upgrade</span>
                        <?php elseif ($isDowngrade): ?>
                            <span class="sr-badge sr-badge-downgrade">Downgrade</span>
                        <?php endif;
                    endif; ?>
                </div>
            </div>

            <div class="sr-price-block">
                <div class="sr-price-row">
                    <span class="sr-price-sym">₹</span>
                    <span class="sr-price-amt"><?php echo number_format((float)$p->Price, 0, '.', ','); ?></span>
                    <span class="sr-price-cycle"><?php echo $cycle; ?></span>
                </div>
                <?php if ((float)$p->Price > 0): ?>
                <p class="sr-price-gst">₹<?php echo number_format($taxableAmt, 2); ?> + ₹<?php echo number_format($taxAmt, 2); ?> GST (18%)</p>
                <?php else: ?>
                <p class="sr-price-gst">Free — no billing required</p>
                <?php endif; ?>
            </div>

            <?php
            $userVal    = (int)$p->MaxUsers    === 0 ? '∞'  : (string)(int)$p->MaxUsers;
            $branchVal  = (int)$p->MaxBranches === 0 ? '∞'  : (string)(int)$p->MaxBranches;
            $daysVal    = (string)(int)$p->DurationDays;
            ?>
            <div class="sr-stats-row">
                <div class="sr-stat-tile">
                    <i class="ph ph-user sr-stat-icon"></i>
                    <span class="sr-stat-val"><?php echo $userVal; ?></span>
                    <span class="sr-stat-lbl">Users</span>
                </div>
                <div class="sr-stat-tile">
                    <i class="ph ph-storefront sr-stat-icon"></i>
                    <span class="sr-stat-val"><?php echo $branchVal; ?></span>
                    <span class="sr-stat-lbl">Branches</span>
                </div>
                <div class="sr-stat-tile">
                    <i class="ph ph-calendar-check sr-stat-icon"></i>
                    <span class="sr-stat-val"><?php echo $daysVal; ?></span>
                    <span class="sr-stat-lbl">Days</span>
                </div>
            </div>

            <?php $upgradeType = $isCurrent ? 'renew' : ($isDowngrade ? 'downgrade' : 'upgrade'); ?>
            <button class="sr-pay-btn <?php echo $tierBtn; ?>"
                    data-plan-uid="<?php echo (int)$p->SectorPlanUID; ?>"
                    data-plan-name="<?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?>"
                    data-plan-price="<?php echo number_format((float)$p->Price, 2, '.', ''); ?>"
                    data-cycle="<?php echo htmlspecialchars($billingCycle, ENT_QUOTES); ?>"
                    data-taxable="<?php echo number_format($taxableAmt, 2, '.', ''); ?>"
                    data-tax="<?php echo number_format($taxAmt, 2, '.', ''); ?>"
                    data-max-users="<?php echo (int)$p->MaxUsers; ?>"
                    data-max-branches="<?php echo (int)$p->MaxBranches; ?>"
                    data-duration-days="<?php echo (int)$p->DurationDays; ?>"
                    data-upgrade-type="<?php echo $upgradeType; ?>">
                <span class="sr-btn-text"><?php echo $btnLabel; ?></span>
                <span class="sr-spinner"></span>
            </button>

            <?php if ($isCurrent): ?>
            <div class="sr-prev-plan-strip">
                <i class="ph ph-clock-counter-clockwise"></i> Your Previous Plan
            </div>
            <?php endif; ?>

        </div>
        <?php endforeach; ?>

    </div>


</div>

<!-- Plan change confirmation modal -->
<div class="sr-modal-overlay" id="srPlanModal" hidden>
    <div class="sr-modal-box" id="srModalBox">
        <div class="sr-modal-hero" id="srModalHero"></div>
        <h3 class="sr-modal-title" id="srModalTitle"></h3>
        <p class="sr-modal-lead" id="srModalLead"></p>
        <ul class="sr-modal-list" id="srModalList"></ul>
        <p class="sr-modal-note" id="srModalNote" hidden></p>
        <div class="sr-modal-actions" id="srModalActions"></div>
    </div>
</div>

<!-- Full-page payment processing overlay -->
<div class="sr-pay-overlay" id="srPayOverlay">
    <div class="sr-pay-logo-wrap">
        <div class="sr-ring-spin"></div>
        <img src="https://pub-bb40942a33344637936ade1f3800ff8b.r2.dev/Global/favicon_io/android-chrome-512x512-1.png"
             class="sr-pay-logo-img" alt="Logo">
    </div>
    <p class="sr-pay-overlay-msg" id="srOverlayMsg">Preparing checkout</p>
    <p class="sr-pay-overlay-stage" id="srOverlayStage">Loading confirmation page…</p>
    <p class="sr-pay-overlay-sub">Do not close or refresh this page</p>
</div>


<script>
var _jwtToken            = <?php echo json_encode($jwtToken ?? ''); ?>;
var _sessionExpiresAt    = <?php echo $sessionExpiresAt; ?>;
var _svcUrl              = '<?= rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/' ?>';
var _activeCycle         = 'Monthly';
var _defaultCycle        = <?php echo json_encode($defaultCycle); ?>;
var _currentMaxUsers     = <?php echo json_encode($currentMaxUsers); ?>;
var _currentMaxBranches  = <?php echo json_encode($currentMaxBranches); ?>;
var _currentDurationDays = <?php echo json_encode($currentDurationDays); ?>;
var _pendingPlanUID      = 0;
var _pendingBtn          = null;

/**
 * @param {string} cycle
 * @returns {void}
 */
function switchCycle(cycle) {
    _activeCycle = cycle;
    $('.sr-plan-card').each(function() {
        $(this).toggle($(this).data('cycle') === cycle);
    });
    /* cards use display:flex internally — restore flex after toggle() sets display:block */
    $('.sr-plan-card[data-cycle="' + cycle + '"]').css('display', 'flex');
    $('#srToggleMonthly').toggleClass('active', cycle === 'Monthly');
    $('#srToggleYearly').toggleClass('active',  cycle === 'Yearly');
}

/**
 * Show the full-page processing overlay.
 * @param {string} msg
 * @param {string} stage
 * @returns {void}
 */
function _showOverlay(msg, stage) {
    $('#srOverlayMsg').text(msg);
    $('#srOverlayStage').text(stage);
    $('#srPayOverlay').addClass('show');
}

/**
 * @returns {void}
 */
function _hideOverlay() {
    $('#srPayOverlay').removeClass('show');
}

/**
 * Format a plan limit value (0 = Unlimited).
 * @param {number} val
 * @returns {string}
 */
function _fmtLimit(val) {
    return val === 0 ? 'Unlimited' : String(val);
}

/**
 * Close and reset the plan change modal.
 * @returns {void}
 */
function _closeModal() {
    $('#srPlanModal').prop('hidden', true);
    _pendingPlanUID = 0;
    _pendingBtn     = null;
}

/**
 * Show the upgrade or downgrade confirmation modal before redirecting.
 * @param {jQuery} $btn
 * @returns {void}
 */
function showPlanModal($btn) {
    var type         = $btn.data('upgrade-type');
    var planName     = $btn.data('plan-name');
    var newUsers     = parseInt($btn.data('max-users'),     10) || 0;
    var newBranches  = parseInt($btn.data('max-branches'),  10) || 0;
    var newDuration  = parseInt($btn.data('duration-days'), 10) || 0;

    _pendingPlanUID = parseInt($btn.data('plan-uid'), 10);
    _pendingBtn     = $btn;

    var $hero    = $('#srModalHero');
    var $title   = $('#srModalTitle');
    var $lead    = $('#srModalLead');
    var $list    = $('#srModalList');
    var $note    = $('#srModalNote');
    var $actions = $('#srModalActions');

    $list.empty();
    $actions.empty();
    $note.prop('hidden', true);

    if (type === 'downgrade') {
        /* ── Downgrade modal ───────────────────────────── */
        $hero.attr('class', 'sr-modal-hero sr-modal-hero--warn').html('<i class="ph ph-warning"></i>');
        $title.text('Downgrading Your Plan');
        $lead.text('You are switching to a plan with lower limits. Some features and data may become restricted.');

        var items = [
            {
                icon : 'ph ph-storefront',
                label: 'Branches',
                from : _fmtLimit(_currentMaxBranches),
                to   : _fmtLimit(newBranches),
                note : 'Extra branches may become inaccessible.'
            },
            {
                icon : 'ph ph-user',
                label: 'Users',
                from : _fmtLimit(_currentMaxUsers),
                to   : _fmtLimit(newUsers),
                note : 'Extra team members may lose access.'
            },
            {
                icon : 'ph ph-calendar-check',
                label: 'Duration',
                from : _currentDurationDays + ' days',
                to   : newDuration + ' days',
                note : ''
            },
            {
                icon : 'ph ph-lock-open',
                label: 'Modules',
                from : null,
                to   : null,
                note : 'Some features on your current plan may be disabled.'
            }
        ];

        $.each(items, function(_, item) {
            var arrowHtml = item.from !== null
                ? '<b>' + item.from + '</b><span class="sr-ml-arrow">→</span><b>' + item.to + '</b>'
                : '';
            var noteHtml = item.note ? ' <span style="color:rgba(148,163,184,0.55)">' + item.note + '</span>' : '';
            $list.append(
                '<li>' +
                    '<i class="sr-ml-icon ' + item.icon + '"></i>' +
                    '<span class="sr-ml-text">' +
                        '<b>' + item.label + ':</b> ' + arrowHtml + noteHtml +
                    '</span>' +
                '</li>'
            );
        });

        $note.text('No data is permanently deleted — access is restored if you upgrade again.').prop('hidden', false);

        $actions.attr('class', 'sr-modal-actions');
        $actions.append(
            $('<button class="sr-modal-btn-close" id="srModalBtnClose">Close</button>'),
            $('<button class="sr-modal-btn-proceed" id="srModalBtnProceed">Continue to Checkout →</button>')
        );

    } else {
        /* ── Upgrade modal (also covers free→paid first-time renewal) ── */
        $hero.attr('class', 'sr-modal-hero sr-modal-hero--up').html('<i class="ph ph-rocket-launch"></i>');
        $title.text('Upgrading to ' + planName);
        $lead.text('Great choice! Here\'s what you\'ll get with your new plan:');

        var gainItems = [
            { icon: 'ph ph-storefront',    text: 'Up to <b>' + _fmtLimit(newBranches) + '</b> branches' },
            { icon: 'ph ph-user',          text: 'Up to <b>' + _fmtLimit(newUsers)   + '</b> users' },
            { icon: 'ph ph-calendar-check', text: '<b>' + newDuration + ' days</b> of access' },
            { icon: 'ph ph-shield-check',  text: 'All modules unlocked for this plan' }
        ];

        $.each(gainItems, function(_, item) {
            $list.append(
                '<li>' +
                    '<i class="sr-ml-icon ' + item.icon + '" style="color:#a78bfa"></i>' +
                    '<span class="sr-ml-text">' + item.text + '</span>' +
                '</li>'
            );
        });

        $actions.attr('class', 'sr-modal-actions sr-modal-actions--single');
        $actions.append(
            $('<button class="sr-modal-btn-proceed" id="srModalBtnProceed">Continue to Checkout →</button>'),
            $('<p class="sr-modal-esc-hint">Press Esc to cancel</p>')
        );
    }

    $('#srPlanModal').prop('hidden', false);
}

/**
 * POST to prepareCheckout, then redirect to billing/checkout.
 * @param {number} sectorPlanUID
 * @param {jQuery} $btn  — the clicked button, disabled during request
 * @returns {void}
 */
function prepareCheckout(sectorPlanUID, $btn) {
    _closeModal();
    $btn.prop('disabled', true);
    _showOverlay('Preparing checkout', 'Loading confirmation page…');

    ajaxLoading(0);
    $.ajax({
        url         : _svcUrl + 'api/renew/prepareCheckout',
        method      : 'POST',
        contentType : 'application/json',
        headers     : { Authorization: 'Bearer ' + _jwtToken },
        data        : JSON.stringify({ sector_plan_uid: sectorPlanUID }),
        dataType    : 'json',
        success : function(res) {
            if (res.Error) {
                _hideOverlay();
                $btn.prop('disabled', false);
                showToastNotification(res.Message || 'Could not prepare checkout. Please try again.', 'error');
                return;
            }
            window.location.href = res.Redirect;
        },
        error: function(xhr, status) {
            _hideOverlay();
            $btn.prop('disabled', false);
            showToastNotification('Connection failed (' + status + '). Please try again.', 'error');
        },
        complete: function() { ajaxLoading(1); }
    });
}

/**
 * Countdown timer for the JWT session (2 h TTL for expired-subscription users).
 * Transitions: teal → amber at 30 min → red at 10 min → expired.
 * On expiry: showUIBlock then redirect to logout.
 * @returns {void}
 */
function _startSessionCountdown() {
    var $timer   = $('#srSessionTimer');
    var $display = $('#srTimerDisplay');
    var $icon    = $('#srTimerIcon');
    var _iv;

    /**
     * @returns {void}
     */
    function _tick() {
        var remaining = _sessionExpiresAt - Math.floor(Date.now() / 1000);

        if (remaining <= 0) {
            clearInterval(_iv);
            $timer.removeClass('state-warn state-urgent').addClass('state-expired');
            $icon.attr('class', 'ph ph-clock-countdown sr-timer-icon');
            $display.text('Expired');
            setTimeout(function() {
                showUIBlock('Session expired due to inactivity. Redirecting to login…');
                setTimeout(function() {
                    window.location.href = '<?php echo base_url('logout'); ?>';
                }, 1800);
            }, 800);
            return;
        }

        var h = Math.floor(remaining / 3600);
        var m = Math.floor((remaining % 3600) / 60);
        var s = remaining % 60;
        $display.text(
            (h ? h + ':' : '') +
            String(m).padStart(h ? 2 : 1, '0') + ':' +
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

$(function() {

    switchCycle(_defaultCycle);
    if (_sessionExpiresAt > 0) { _startSessionCountdown(); }

    /* Plan button → show confirmation modal (or go direct if same plan) */
    $(document).on('click', '.sr-pay-btn', function() {
        var type = $(this).data('upgrade-type');
        if (type === 'renew') {
            /* Same plan renew — skip modal */
            prepareCheckout(parseInt($(this).data('plan-uid'), 10), $(this));
        } else {
            showPlanModal($(this));
        }
    });

    /* Modal: proceed button */
    $(document).on('click', '#srModalBtnProceed', function() {
        if (_pendingPlanUID && _pendingBtn) {
            prepareCheckout(_pendingPlanUID, _pendingBtn);
        }
    });

    /* Modal: close button (downgrade modal only) */
    $(document).on('click', '#srModalBtnClose', function() {
        _closeModal();
    });

    /* Modal: close on overlay backdrop click */
    $(document).on('click', '#srPlanModal', function(e) {
        if ($(e.target).is('#srPlanModal')) _closeModal();
    });

    /* ESC closes the modal */
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && !$('#srPlanModal').prop('hidden')) {
            _closeModal();
        }
    });
});

/* ── Back to Login — show overlay then redirect to logout ───── */
$('#srBackBtn').on('click', function() {
    $(this).prop('disabled', true);

    $('#srOverlayMsg').text('Please hold on…');
    $('#srOverlayStage').html('<span class="sr-ov-dots"><span></span><span></span><span></span></span>');
    $('#srPayOverlay .sr-pay-overlay-sub').text('You will be redirected to the login page');
    $('#srPayOverlay').addClass('show');

    setTimeout(function() {
        window.location.href = '<?php echo base_url('logout'); ?>';
    }, 800);
});
</script>
