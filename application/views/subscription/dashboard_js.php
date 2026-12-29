<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
$(function() {

    var _svcUrl          = '<?= rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/' ?>';
    var _jwtToken        = '<?= addslashes($this->pageData['JwtToken'] ?? '') ?>';
    var _orgUID          = <?= (int)($this->pageData['JwtData']->Org->OrgUID ?? 0) ?>;
    var _currentSub      = null;
    var _availablePlans  = [];
    var _selectedRenewPlan = null;

    /**
     * Build Authorization header for NestJS calls.
     * @returns {object}
     */
    function _authHeaders() {
        return { Authorization: 'Bearer ' + _jwtToken };
    }

    /**
     * Core formatter: applies a PHP-style format string to a Date object.
     * Character-by-character to avoid token collisions in already-formatted output.
     * Supports both date tokens (d, j, D, l, m, n, M, F, Y, y) and
     * time tokens (H, G, h, g, i, s, A, a).
     * @param {Date}   d    UTC Date object
     * @param {string} fmt  PHP-style format string
     * @returns {string}
     */
    function _applyFmt(d, fmt) {
        var pad        = function(n) { return String(n).padStart(2, '0'); };
        var months     = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var fullMonths = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        var dayNames   = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        var fullDays   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        var D  = d.getUTCDate(),    Mo = d.getUTCMonth();
        var Y  = d.getUTCFullYear(), W = d.getUTCDay();
        var Hr = d.getUTCHours(),   Mn = d.getUTCMinutes(), Sc = d.getUTCSeconds();
        var h12 = Hr % 12 || 12;
        var out = '';
        for (var i = 0; i < fmt.length; i++) {
            var c = fmt[i];
            if      (c === 'd') out += pad(D);
            else if (c === 'j') out += D;
            else if (c === 'D') out += dayNames[W];
            else if (c === 'l') out += fullDays[W];
            else if (c === 'm') out += pad(Mo + 1);
            else if (c === 'n') out += (Mo + 1);
            else if (c === 'M') out += months[Mo];
            else if (c === 'F') out += fullMonths[Mo];
            else if (c === 'Y') out += Y;
            else if (c === 'y') out += String(Y).slice(-2);
            else if (c === 'H') out += pad(Hr);
            else if (c === 'G') out += Hr;
            else if (c === 'h') out += pad(h12);
            else if (c === 'g') out += h12;
            else if (c === 'i') out += pad(Mn);
            else if (c === 's') out += pad(Sc);
            else if (c === 'A') out += (Hr >= 12 ? 'PM' : 'AM');
            else if (c === 'a') out += (Hr >= 12 ? 'pm' : 'am');
            else                out += c;
        }
        return out;
    }

    /**
     * Format an ISO date string (date only) using the org's ListDateFormat global.
     * @param {string} val  YYYY-MM-DD or ISO datetime — only the date part is used
     * @returns {string}
     */
    function _fmtDate(val) {
        if (!val) return '—';
        var str = String(val).trim();
        var d = new Date(str.slice(0, 10) + 'T00:00:00Z');
        if (isNaN(d.getTime())) return str;
        return _applyFmt(d, _transListDateFormat || 'd-m-Y');
    }

    /**
     * Format an ISO datetime string using the org's ListDateTimeFormat global
     * (e.g. "d-m-Y H:i" → "11-12-2026 14:30").
     * @param {string} val  ISO datetime (e.g. "2026-12-11 00:00:00" or "2026-12-11T00:00:00Z")
     * @returns {string}
     */
    function _fmtDateTime(val) {
        if (!val) return '—';
        var str = String(val).trim();
        var iso = str.length <= 10
            ? str + 'T00:00:00Z'
            : str.replace(' ', 'T') + (str.indexOf('Z') === -1 ? 'Z' : '');
        var d = new Date(iso);
        if (isNaN(d.getTime())) return str;
        return _applyFmt(d, _transListDateTimeFormat || 'd-m-Y H:i');
    }

    /**
     * HTML-escape a string.
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) {
        return String(str ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    /* ═══════════════════════════════════════════════════════════════
       DASHBOARD DATA LOAD — 3 parallel calls on page ready
    ═══════════════════════════════════════════════════════════════ */

    var _reqPlan   = $.ajax({ url: _svcUrl + 'api/subscription/myPlan',   headers: _authHeaders(), global: false });
    var _reqOrders = $.ajax({ url: _svcUrl + 'api/subscription/myOrders', headers: _authHeaders(), global: false });
    var _reqPlans  = $.ajax({ url: _svcUrl + 'api/subscription/myPlans',  headers: _authHeaders(), global: false });

    $.when(_reqPlan, _reqOrders, _reqPlans).then(
        function(planRes, ordersRes, plansRes) {
            var sub    = (planRes[0]   && !planRes[0].Error)   ? planRes[0].Data   : null;
            var orders = (ordersRes[0] && !ordersRes[0].Error) ? ordersRes[0].Data : [];
            var plans  = (plansRes[0]  && !plansRes[0].Error)  ? plansRes[0].Data  : [];

            _availablePlans = plans || [];
            _renderSubscriptionCard(sub, plans);
            _renderBillingHistory(orders);
            _checkPendingUpgrade(orders);
            _renderPlanOptions(plans, sub ? (sub.SectorPlanUID || 0) : 0);
            _filterUpgradePlans(sub, plans);
        },
        function() {
            _availablePlans = [];
            _renderSubscriptionCard(null, []);
            _renderBillingHistory([]);
            _renderPlanOptions([], 0);
        }
    );

    /* ── Render helpers ──────────────────────────────────────────── */

    /**
     * Render the current plan card from subscription data.
     * @param {object|null} sub    Subscription row from NestJS (null = no active plan)
     * @param {Array}       plans  Available plans list (used to detect if upgrade exists)
     * @returns {void}
     */
    function _renderSubscriptionCard(sub, plans) {
        _currentSub = sub;
        if (!sub) {
            $('#planName').text('No Active Plan');
            $('#planSub').text('Subscribe to a plan to get started.');
            $('#statusPill')
                .text('None')
                .css({ background: '#f1f5f9', color: '#475569' })
                .show();
            $('#btnChangePlan').removeClass('d-none');
            $('#lblChangePlan').text('Subscribe Now');
            $('#icoChangePlan').attr('class', 'ph ph-crown me-1');
            $('#changePlanModalTitle').text('Subscribe Now');
            $('#icoChangePlanModal i').attr('class', 'ph ph-crown text-primary modal-doc-icon-inner');
            return;
        }

        var status = String(sub.Status || 'Active');

        /* Status pill */
        var pillStyles = {
            'Active'    : { bg: '#dcfce7', color: '#15803d' },
            'Trial'     : { bg: '#dbeafe', color: '#1d4ed8' },
            'Expired'   : { bg: '#fee2e2', color: '#dc2626' },
            'Suspended' : { bg: '#ffedd5', color: '#c2410c' },
        };
        var pill = pillStyles[status] || { bg: '#f1f5f9', color: '#475569' };
        $('#statusPill').text(status).css({ background: pill.bg, color: pill.color }).show();

        /* Plan band gradient */
        var bandGrads = {
            'Active'    : 'linear-gradient(90deg,#22c55e,#16a34a)',
            'Trial'     : 'linear-gradient(90deg,#3b82f6,#2563eb)',
            'Expired'   : 'linear-gradient(90deg,#ef4444,#dc2626)',
            'Suspended' : 'linear-gradient(90deg,#f97316,#ea580c)',
        };
        $('#planBand').css('background', bandGrads[status] || bandGrads['Active']);

        /* Plan icon tint */
        var iconColors = { 'Active':'#22c55e','Trial':'#3b82f6','Expired':'#ef4444','Suspended':'#f97316' };
        var iconColor  = iconColors[status] || '#696cff';
        $('#planIcon').css('background', 'rgba(' + (status === 'Active' ? '34,197,94' : status === 'Trial' ? '59,130,246' : status === 'Expired' ? '239,68,68' : '249,115,22') + ',.12)');
        $('#planIcon i').css('color', iconColor);

        /* Plan name + sub-line */
        var cycle = sub.BillingCycle || '';
        $('#planName').text(sub.PlanName || 'Subscription');
        $('#planSub').text(cycle ? cycle + ' Plan' : 'Subscription Plan');

        /* Metrics — full datetime string for display, date-only slice for calculations */
        var startDate = String(sub.StartDate || '').slice(0, 10);
        var endDate   = String(sub.EndDate   || '').slice(0, 10);

        $('#metricStart').text(_fmtDateTime(sub.StartDate));
        $('#metricEnd').text(_fmtDateTime(sub.EndDate));

        /* Days remaining — use server DATEDIFF (timezone-safe); JS fallback normalises to UTC dates */
        var daysLeft = 0;
        var totalDays = 0;
        if (sub.DaysRemaining != null) {
            daysLeft = Math.max(0, parseInt(sub.DaysRemaining, 10));
        } else if (endDate) {
            var todayUtc = new Date(Date.UTC(new Date().getUTCFullYear(), new Date().getUTCMonth(), new Date().getUTCDate()));
            var endUtc   = new Date(endDate + 'T00:00:00Z');
            daysLeft = Math.max(0, Math.round((endUtc - todayUtc) / 86400000));
        }
        if (startDate && endDate) {
            var s = new Date(startDate + 'T00:00:00Z');
            var e = new Date(endDate + 'T00:00:00Z');
            totalDays = Math.max(1, Math.round((e - s) / 86400000));
        }

        var $metricDays = $('#metricDays').text(daysLeft === 0 ? 'Expired' : daysLeft + ' days');
        $metricDays.toggleClass('danger', daysLeft <= 7 && status !== 'Trial');

        /* Duration label */
        var durationLabel = cycle || (totalDays >= 360 ? 'Yearly' : totalDays >= 25 ? 'Monthly' : totalDays + ' days');
        $('#metricDuration').text(durationLabel);

        /* Progress bar */
        if (totalDays > 0 && startDate && endDate && status !== 'Expired') {
            var pct = Math.min(100, Math.round(((totalDays - daysLeft) / totalDays) * 100));
            var progressColor = pct >= 90 ? 'linear-gradient(90deg,#ef4444,#dc2626)'
                              : pct >= 70 ? 'linear-gradient(90deg,#f97316,#ea580c)'
                              : 'linear-gradient(90deg,#22c55e,#16a34a)';
            $('#progressFill').css({ width: pct + '%', background: progressColor });
            $('#progressLabel').text(pct + '% used');
            $('#progressWrap').removeClass('d-none');
        }

        /* Show renew button when expiring soon or expired — 10 days for monthly, 60 days for yearly */
        var _renewThreshold = totalDays >= 300 ? 60 : 10;
        if (status === 'Expired' || daysLeft <= _renewThreshold) {
            $('#btnRenewPlan').removeClass('d-none');
        }

        /* Context-aware label for the Change Plan button */
        var _btnLabel, _btnIcon, _showBtn = true;
        var _btnMode = 'upgrade';
        if (sub.IsInGrace == 1) {
            /* Grace period: subscription ended but not yet locked — only Renew makes sense */
            _showBtn = false;
        } else if (status === 'Expired' || status === 'Suspended') {
            _btnLabel = 'Reactivate Plan'; _btnIcon = 'ph-arrow-counter-clockwise'; _btnMode = 'reactivate';
        } else {
            /* Active and not in grace — show Upgrade if a higher-priced plan exists */
            var _curPrice = 0;
            $.each(plans || [], function(i, p) {
                if (p.SectorPlanUID == sub.SectorPlanUID) { _curPrice = parseFloat(p.Price || 0); return false; }
            });
            var _hasHigher = false;
            $.each(plans || [], function(i, p) {
                if (p.SectorPlanUID != sub.SectorPlanUID && parseFloat(p.Price || 0) > _curPrice) { _hasHigher = true; return false; }
            });
            if (_hasHigher) {
                _btnLabel = 'Upgrade Plan'; _btnIcon = 'ph-trend-up'; _btnMode = 'upgrade';
            } else {
                _showBtn = false;
            }
        }
        $('#btnChangePlan').toggleClass('d-none', !_showBtn).data('mode', _btnMode);
        if (_showBtn) {
            $('#lblChangePlan').text(_btnLabel);
            $('#icoChangePlan').attr('class', 'ph ' + _btnIcon + ' me-1');
            $('#changePlanModalTitle').text(_btnLabel);
            $('#icoChangePlanModal i').attr('class', 'ph ' + _btnIcon + ' text-primary modal-doc-icon-inner');
        }

    }

    /**
     * Render the billing history table.
     * @param {Array} orders  Array of order rows from NestJS
     * @returns {void}
     */
    function _renderBillingHistory(orders) {
        if (!orders || orders.length === 0) {
            $('#billingHistoryWrap').html(
                '<div class="sdb-empty-state">' +
                '<div class="sdb-empty-icon"><i class="ph ph-receipt"></i></div>' +
                '<div style="font-weight:600;margin-bottom:.3rem;">No billing history</div>' +
                '<div class="r2k-text-82" style="color:var(--bs-secondary-color,#888)">Your invoices will appear here once you have a subscription.</div>' +
                '</div>'
            );
            return;
        }

        var typePillClass = {
            'New'       : 'sdb-type-new',
            'Renewal'   : 'sdb-type-renewal',
            'Upgrade'   : 'sdb-type-upgrade',
            'Downgrade' : 'sdb-type-downgrade',
            'Manual'    : 'sdb-type-manual',
            'Trial'     : 'sdb-type-trial',
        };

        var rows = '';
        $.each(orders, function(i, o) {
            var typeClass = typePillClass[o.RenewalType] || 'sdb-type-manual';
            var paidBadge = o.Status === 'Paid'
                ? '<span class="r2k-text-70" style="font-weight:700;color:#15803d">&#10003; Paid</span>'
                : '<span class="r2k-text-70" style="font-weight:700;color:#c2410c">Pending</span>';

            var dlBtn    = '';
            var regenBtn = '';
            if (o.InvoiceUID) {
                dlBtn    = '<button class="btn btn-sm btn-outline-secondary btn-invoice-dl" data-invoice-uid="' + _esc(o.InvoiceUID) + '" data-invoice-number="' + _esc(o.InvoiceNumber || '') + '" title="Download PDF"><i class="ph ph-download-simple"></i></button>';
                regenBtn = '<button class="btn btn-sm btn-outline-secondary btn-invoice-regen" data-invoice-uid="' + _esc(o.InvoiceUID) + '" title="Regenerate PDF"><i class="ph ph-arrows-clockwise"></i></button>';
            }

            var amount = o.NetAmount != null ? '&#8377;&nbsp;' + Number(o.NetAmount).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '—';

            rows += '<tr>' +
                '<td>' + _fmtDate(o.OrderDate) + '</td>' +
                '<td>' + _esc(o.PlanName || '—') + '</td>' +
                '<td><span class="sdb-type-pill ' + typeClass + '">' + _esc(o.RenewalType || '—') + '</span></td>' +
                '<td>' + amount + '</td>' +
                '<td>' + paidBadge + '</td>' +
                '<td>' + (o.InvoiceNumber ? _esc(o.InvoiceNumber) : '—') + '</td>' +
                '<td>' + (o.InvoiceUID ? '<div style="display:flex;gap:6px;">' + dlBtn + regenBtn + '</div>' : '—') + '</td>' +
            '</tr>';
        });

        $('#billingHistoryWrap').html(
            '<div style="overflow-x:auto;">' +
            '<table class="sdb-table">' +
            '<thead><tr>' +
            '<th>Date</th><th>Plan</th><th>Type</th><th>Amount</th><th>Status</th><th>Invoice</th><th></th>' +
            '</tr></thead>' +
            '<tbody>' + rows + '</tbody>' +
            '</table>' +
            '</div>'
        );
    }

    /**
     * Populate the Change Plan select with available plans.
     * @param {Array}  plans       Array of available plan rows
     * @param {number} currentUID  Current SectorPlanUID to mark as selected
     * @returns {void}
     */
    function _renderPlanOptions(plans, currentUID) {
        var $sel = $('#selPlanChange').empty().append('<option value="">-- Select a plan --</option>');
        if (!plans || plans.length === 0) {
            $sel.append('<option value="" disabled>No plans available</option>');
            return;
        }
        $.each(plans, function(i, p) {
            var label      = _esc(p.PlanName || 'Plan') + ' (' + _esc(p.BillingCycle || '') + ')';
            var price      = p.Price != null ? p.Price : 0;
            var taxable    = p.TaxableAmount != null ? p.TaxableAmount : price;
            var taxAmount  = p.TaxAmount    != null ? p.TaxAmount    : 0;
            var total      = p.TotalAmount  != null ? p.TotalAmount  : price;
            var $opt = $('<option>', { value: p.SectorPlanUID, text: label })
                .data('price',    price)
                .data('taxable',  taxable)
                .data('tax',      taxAmount)
                .data('total',    total)
                .data('duration', p.DurationDays || 30)
                .data('taxrate',  p.TaxRate || 18)
                .prop('selected', p.SectorPlanUID == currentUID);
            $sel.append($opt);
        });
        /* Auto-fill amount, tax, gross total for initial selection */
        var $sel2 = $('#selPlanChange');
        var $init = $sel2.find(':selected');
        $('#inpPlanAmount').val($init.data('taxable') || 0);
        $('#inpPlanTax').val($init.data('tax') || 0);
        $('#inpPlanTotal').val($init.data('total') || 0);
    }

    /**
     * Remove lower/equal-priced options from the plan dropdown when in Upgrade Plan mode.
     * Must run after _renderPlanOptions() so the options exist in the DOM.
     * @param {object|null} sub    Current subscription row
     * @param {Array}       plans  Available plans list
     * @returns {void}
     */
    function _filterUpgradePlans(sub, plans) {
        if (!sub || sub.Status === 'Expired' || sub.Status === 'Suspended') return;
        var _curPrice = 0;
        $.each(plans || [], function(i, p) {
            if (p.SectorPlanUID == sub.SectorPlanUID) { _curPrice = parseFloat(p.Price || 0); return false; }
        });
        var _hasHigher = false;
        $.each(plans || [], function(i, p) {
            if (p.SectorPlanUID != sub.SectorPlanUID && parseFloat(p.Price || 0) > _curPrice) { _hasHigher = true; return false; }
        });
        if (!_hasHigher) return;
        $('#selPlanChange option[value!=""]').each(function() {
            if (parseFloat($(this).data('price') || 0) <= _curPrice) $(this).remove();
        });
        $('#selPlanChange').val('');
        $('#inpPlanAmount').val('');
        $('#inpPlanTax').val('');
        $('#inpPlanTotal').val('');
        $('#proratedBreakdownWrap').addClass('d-none');
    }

    /**
     * Check for a pending Upgrade order and show the Resume Payment button + alert banner.
     * Hides the Upgrade Plan button when a resume is available.
     * @param {Array} orders  Order history rows from NestJS
     * @returns {void}
     */
    function _checkPendingUpgrade(orders) {
        /* Don't resume a stale discounted order if the current plan has since expired.
           The user should go through the modal afresh to pay the correct full price. */
        var subStatus = _currentSub ? String(_currentSub.Status || '') : '';
        if (subStatus === 'Expired' || subStatus === 'Suspended' || !_currentSub) return;

        var pending = null;
        $.each(orders || [], function(i, o) {
            if (o.RenewalType === 'Upgrade' && o.Status === 'Pending') { pending = o; return false; }
        });
        if (!pending) return;
        var planName = pending.PlanName ? ' (' + _esc(pending.PlanName) + ')' : '';
        $('#pendingUpgradeMsg').text('You have a pending upgrade payment' + planName + '. Complete it to activate your new plan.');
        $('#pendingUpgradeAlert').removeClass('d-none');
        $('#btnResumePayment').removeClass('d-none').data('order-uid', pending.OrderUID);
        $('#btnChangePlan').addClass('d-none');
    }

    /**
     * Re-fetch the billing history from NestJS and re-render the table (no page reload).
     * @returns {void}
     */
    function _refreshOrders() {
        $.ajax({
            url     : _svcUrl + 'api/subscription/myOrders',
            headers : _authHeaders(),
            global  : false,
            success : function(res) {
                _renderBillingHistory((res && !res.Error) ? res.Data : []);
            }
        });
    }

    /* ═══════════════════════════════════════════════════════════════
       EXISTING EVENT HANDLERS (unchanged logic, vanilla JS converted)
    ═══════════════════════════════════════════════════════════════ */

    /* ── Invoice download — blob download requires XHR responseType ── */
    $(document).on('click', '.btn-invoice-dl', function() {
        var $btn       = $(this).prop('disabled', true);
        var invoiceUID = $btn.data('invoice-uid');
        var invoiceNum = $btn.data('invoice-number') || invoiceUID;
        var url        = _svcUrl + 'api/billing/invoice/download?invoiceUID=' + invoiceUID + '&orgUID=' + _orgUID;

        $.ajax({
            url         : url,
            method      : 'GET',
            headers     : _authHeaders(),
            global      : false,
            xhrFields   : { responseType: 'blob' },
            success: function(blob, status, xhr) {
                var link  = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'Invoice-' + invoiceNum + '.pdf';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(link.href);
            },
            error: function(xhr) {
                var msg = 'Could not download invoice.';
                try { msg = JSON.parse(xhr.responseText).Message || msg; } catch (e) {}
                showToastNotification(msg, 'error');
            },
            complete: function() { $btn.prop('disabled', false); }
        });
    });

    /* ── Invoice regenerate ── */
    $(document).on('click', '.btn-invoice-regen', function() {
        var $btn       = $(this).prop('disabled', true);
        var $icon      = $btn.find('i').removeClass('ph-arrows-clockwise').addClass('ph-spinner ph-spin');
        var invoiceUID = $btn.data('invoice-uid');

        $.ajax({
            url         : _svcUrl + 'api/billing/invoice/regenerate',
            method      : 'POST',
            contentType : 'application/json',
            headers     : _authHeaders(),
            global      : false,
            data        : JSON.stringify({ invoiceUID: invoiceUID, orgUID: _orgUID }),
            dataType    : 'json',
            success: function(res) {
                if (res.url) {
                    showToastNotification('Invoice regenerated. You can now download it.', 'success');
                    _refreshOrders();
                } else {
                    showToastNotification('Regeneration failed — invoice data not found.', 'error');
                }
            },
            error: function() {
                showToastNotification('Network error. Please try again.', 'error');
            },
            complete: function() {
                $icon.removeClass('ph-spinner ph-spin').addClass('ph-arrows-clockwise');
                $btn.prop('disabled', false);
            }
        });
    });

    /* ── Resume pending upgrade payment ── */
    $('#btnResumePayment').on('click', function() {
        var orderUID = $(this).data('order-uid');
        if (orderUID) window.location.href = '<?= site_url('subscription/payOrder') ?>/' + orderUID + '?from=' + btoa(window.location.href);
    });

    /* ── Change plan: show full plan price + pro-ration breakdown for active upgrades ── */
    $('#selPlanChange').on('change', function() {
        var $opt    = $(this).find(':selected');
        var planUID = $(this).val();

        if (!planUID) {
            $('#inpPlanAmount').val('');
            $('#inpPlanTax').val('');
            $('#inpPlanTotal').val('');
            $('#proratedBreakdownWrap').addClass('d-none');
            return;
        }

        /* Always show the full plan price first */
        var fullTaxable = parseFloat($opt.data('taxable') || 0);
        var fullTax     = parseFloat($opt.data('tax')     || 0);
        var fullTotal   = parseFloat($opt.data('total')   || 0);
        $('#inpPlanAmount').val(fullTaxable.toFixed(2));
        $('#inpPlanTax').val(fullTax.toFixed(2));
        $('#inpPlanTotal').val(fullTotal.toFixed(2));

        /* Show pro-ration breakdown only when upgrading an active / trial plan */
        var canProrate = _currentSub && _currentSub.Status !== 'Expired' && _currentSub.Status !== 'Suspended';
        var daysRemaining = canProrate ? Math.max(0, parseInt(_currentSub.DaysRemaining || 0, 10)) : 0;

        if (!canProrate || daysRemaining <= 0) {
            $('#proratedBreakdownWrap').addClass('d-none');
            return;
        }

        /* Credit = currentPrice / currentDuration × daysRemaining */
        var curDuration = Math.max(1, parseInt(_currentSub.DurationDays || 30, 10));
        var curTotal    = parseFloat(_currentSub.Price || 0);
        var credit      = Math.round((curTotal / curDuration) * daysRemaining * 100) / 100;
        var finalAmount = Math.max(0, Math.round((fullTotal - credit) * 100) / 100);

        /**
         * Format a number as Indian-locale currency string.
         * @param {number} n
         * @returns {string}
         */
        function _fmtAmt(n) {
            return '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        $('#lblDaysRemaining').text(daysRemaining + ' days');
        $('#lblPlanCredit').text(_fmtAmt(credit));
        $('#lblPlanDeduction').text('- ' + _fmtAmt(credit));
        $('#inpFinalAmount').val(finalAmount.toFixed(2));
        $('#proratedBreakdownWrap').removeClass('d-none');
    });

    /* ── Confirm: create pending upgrade order then redirect to Razorpay payment page ── */
    $('#btnConfirmPlanChange').on('click', function() {
        var planUID = parseInt($('#selPlanChange').val(), 10);
        if (!planUID) {
            showToastNotification('Please select a plan.', 'error');
            return;
        }
        var $btn = $(this).prop('disabled', true);
        $('#spinPlanChange').removeClass('d-none');
        $.ajax({
            url         : _svcUrl + 'api/subscription/createUpgradeOrder',
            method      : 'POST',
            contentType : 'application/json',
            headers     : _authHeaders(),
            data        : JSON.stringify({ sectorPlanUID: planUID }),
            dataType    : 'json',
            success: function(res) {
                if (!res.Error && res.OrderUID) {
                    window._r2kRedirecting = true;
                    window.location.href = '<?= site_url('subscription/payOrder') ?>/' + res.OrderUID + '?from=' + btoa(window.location.href);
                } else {
                    showToastNotification(res.Message || 'Failed to create upgrade order.', 'error');
                    $('#spinPlanChange').addClass('d-none');
                    $btn.prop('disabled', false);
                }
            },
            error: function() {
                showToastNotification('Network error. Please try again.', 'error');
                $('#spinPlanChange').addClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });

    /* ═══════════════════════════════════════════════════════════════
       RENEW PLAN MODAL — 2-step (plan cards → confirmation)
    ═══════════════════════════════════════════════════════════════ */

    /**
     * Show or hide the two modal steps.
     * @param {number} step  1 = plan selection, 2 = confirmation
     * @returns {void}
     */
    function _showRenewStep(step) {
        $('#renewStep1').toggle(step === 1);
        $('#renewStep2').toggle(step === 2);
    }

    /**
     * Compute the new plan end date client-side:
     * extend from currentEndDate if it's in the future, else start from today.
     * Mirrors calcPlanEndDate() in NestJS billing-fy.ts.
     * @param {string} currentEndDateStr  Current plan EndDate (YYYY-MM-DD or datetime)
     * @param {number} durationDays       New plan duration in days
     * @returns {string}  New end date as YYYY-MM-DD
     */
    function _calcRenewEndDate(currentEndDateStr, durationDays) {
        var today = new Date();
        today.setUTCHours(0, 0, 0, 0);
        var base = today;
        if (currentEndDateStr) {
            var end = new Date(String(currentEndDateStr).slice(0, 10) + 'T00:00:00Z');
            if (!isNaN(end.getTime()) && end > today) base = end;
        }
        var newEnd = new Date(base.getTime() + parseInt(durationDays, 10) * 86400000);
        return newEnd.toISOString().slice(0, 10);
    }

    /**
     * Render plan cards in Step 1 of the renew modal.
     * @param {Array}       plans  Available plan rows
     * @param {object|null} sub    Current subscription (used to badge the current plan)
     * @returns {void}
     */
    function _renderRenewPlanCards(plans, sub) {
        var $container = $('#renewPlanCards').empty();
        if (!plans || plans.length === 0) {
            $container.html('<div class="col-12 text-center text-muted py-3">No plans available.</div>');
            return;
        }
        $.each(plans, function(i, p) {
            var isCurrent = sub && p.SectorPlanUID == sub.SectorPlanUID;
            var curBadge  = isCurrent ? '<span class="srn-current-badge">Current</span>' : '';
            var total     = p.TotalAmount  != null ? p.TotalAmount  : (p.Price || 0);
            var totalFmt  = '&#8377;&nbsp;' + Number(total).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            var $col  = $('<div class="col-sm-6 col-md-4">');
            var $card = $('<div class="srn-plan-card' + (isCurrent ? ' srn-is-current' : '') + '">')
                .data('plan-uid',      p.SectorPlanUID)
                .data('plan-name',     p.PlanName || 'Plan')
                .data('billing-cycle', p.BillingCycle || '')
                .data('taxable',       p.TaxableAmount != null ? p.TaxableAmount : (p.Price || 0))
                .data('tax',           p.TaxAmount    != null ? p.TaxAmount    : 0)
                .data('total',         total)
                .data('duration',      p.DurationDays || 30)
                .data('taxrate',       p.TaxRate      != null ? p.TaxRate      : 18);
            $card.html(
                '<div class="srn-check-icon"><i class="ph ph-check"></i></div>' +
                '<div class="srn-plan-name">' + _esc(p.PlanName || 'Plan') + curBadge + '</div>' +
                '<div class="srn-plan-cycle">' + _esc(p.BillingCycle || '') + '</div>' +
                '<div class="srn-plan-price">' + totalFmt + '</div>'
            );
            $col.append($card);
            $container.append($col);
        });
    }

    /**
     * Populate the Step 2 confirmation fields for the chosen plan.
     * @param {object} plan  Plan data stored on the clicked card's jQuery data
     * @returns {void}
     */
    function _populateRenewStep2(plan) {
        var newEnd  = _calcRenewEndDate(
            _currentSub ? String(_currentSub.EndDate || '').slice(0, 10) : '',
            parseInt(plan.duration, 10)
        );
        var taxable = parseFloat(plan.taxable || 0);
        var tax     = parseFloat(plan.tax     || 0);
        var total   = parseFloat(plan.total   || 0);

        /**
         * @param {number} n
         * @returns {string}
         */
        function _fmtAmt(n) {
            return '₹ ' + Number(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        $('#inpRenewPlanName').text(plan.name + (plan.cycle ? ' — ' + plan.cycle : ''));
        $('#inpRenewEndDate').text(_fmtDate(newEnd));
        $('#inpRenewAmount').text(_fmtAmt(taxable));
        $('#inpRenewTax').text(_fmtAmt(tax));
        $('#inpRenewTotal').text(_fmtAmt(total));
        $('#lblRenewTaxRate').text(parseInt(plan.taxrate || 18, 10));

        /* Show upgrade info or downgrade warning based on price comparison with current plan.
           Same plan → both hidden. */
        var _curPlanTotal = 0;
        $.each(_availablePlans || [], function(i, p) {
            if (_currentSub && p.SectorPlanUID == _currentSub.SectorPlanUID) {
                _curPlanTotal = parseFloat(p.TotalAmount != null ? p.TotalAmount : (p.Price || 0));
                return false;
            }
        });
        var _selectedTotal = parseFloat(plan.total || 0);
        var _isUpgrade   = !!_currentSub && _selectedTotal > _curPlanTotal;
        var _isDowngrade = !!_currentSub && _selectedTotal < _curPlanTotal;
        $('#renewUpgradeInfo').toggleClass('d-none', !_isUpgrade);
        $('#renewDowngradeWarn').toggleClass('d-none', !_isDowngrade);
    }

    /**
     * Open the renew plan modal and render plan cards.
     * @returns {void}
     */
    function _openRenewModal() {
        _selectedRenewPlan = null;
        _showRenewStep(1);
        _renderRenewPlanCards(_availablePlans, _currentSub);
        $('#renewPlanModal').modal('show');
    }

    /* ── Renew button (shown when expiring soon or in grace) ── */
    $('#btnRenewPlan').on('click', function() { _openRenewModal(); });

    /* ── Change Plan button (Upgrade or Reactivate depending on mode) ── */
    $('#btnChangePlan').on('click', function() {
        var mode = $(this).data('mode') || 'upgrade';
        if (mode === 'reactivate') {
            _openRenewModal();
        } else {
            $('#changePlanModal').modal('show');
        }
    });

    /* ── Plan card selection in renew modal ── */
    $(document).on('click', '.srn-plan-card', function() {
        $('.srn-plan-card').removeClass('srn-selected');
        $(this).addClass('srn-selected');
        _selectedRenewPlan = {
            uid     : $(this).data('plan-uid'),
            name    : $(this).data('plan-name'),
            cycle   : $(this).data('billing-cycle'),
            taxable : $(this).data('taxable'),
            tax     : $(this).data('tax'),
            total   : $(this).data('total'),
            duration: $(this).data('duration'),
            taxrate : $(this).data('taxrate'),
        };
        _populateRenewStep2(_selectedRenewPlan);
        _showRenewStep(2);
    });

    /* ── Back to plan selection — clear current selection so user picks fresh ── */
    $('#btnRenewBack').on('click', function() {
        _selectedRenewPlan = null;
        $('.srn-plan-card').removeClass('srn-selected');
        _showRenewStep(1);
    });

    /* ── Confirm & Pay: create renewal order then redirect to payment page ── */
    $('#btnConfirmRenew').on('click', function() {
        if (!_selectedRenewPlan) return;
        var $btn = $(this).prop('disabled', true);
        $('#spinRenew').removeClass('d-none');
        $.ajax({
            url         : _svcUrl + 'api/subscription/createRenewalOrder',
            method      : 'POST',
            contentType : 'application/json',
            headers     : _authHeaders(),
            data        : JSON.stringify({ sectorPlanUID: parseInt(_selectedRenewPlan.uid, 10) }),
            dataType    : 'json',
            success: function(res) {
                if (!res.Error && res.OrderUID) {
                    window._r2kRedirecting = true;
                    window.location.href = '<?= site_url('subscription/payOrder') ?>/' + res.OrderUID + '?from=' + btoa(window.location.href);
                } else {
                    showToastNotification(res.Message || 'Failed to create renewal order.', 'error');
                    $('#spinRenew').addClass('d-none');
                    $btn.prop('disabled', false);
                }
            },
            error: function() {
                showToastNotification('Network error. Please try again.', 'error');
                $('#spinRenew').addClass('d-none');
                $btn.prop('disabled', false);
            }
        });
    });

    /* ── Reset renew modal state when closed ── */
    $('#renewPlanModal').on('hidden.bs.modal', function() {
        _selectedRenewPlan = null;
        _showRenewStep(1);
        $('#renewPlanCards').html(
            '<div class="col-12 text-center py-3">' +
            '<div class="spinner-border spinner-border-sm text-primary" role="status"></div>' +
            '</div>'
        );
    });

});
</script>
