function t(key, fallback) {
    var dict = window._appLang || {};
    var val  = dict[key];
    return (val !== undefined && val !== '') ? val : ((fallback !== undefined && fallback !== '') ? fallback : key);
}

/**
 * Switches all visible page text to newLang without a page reload.
 * Reverse-maps current _appLang values → keys, then replaces text nodes + attrs.
 * Falls back to location.reload() only if the target pack is not available.
 * @param {string} newLang
 * @returns {void}
 */
function applyLang(newLang) {
    var newPack = window._langPacks && window._langPacks[newLang];
    if (!newPack) { location.reload(); return; }
    var cur = window._appLang || {};
    var reverseMap = {};
    Object.keys(cur).forEach(function (k) { if (cur[k]) reverseMap[cur[k]] = k; });
    var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
    var node;
    while ((node = walker.nextNode())) {
        var raw = node.textContent;
        var trimmed = raw.trim();
        if (trimmed && Object.prototype.hasOwnProperty.call(reverseMap, trimmed) && newPack[reverseMap[trimmed]]) {
            node.textContent = raw.replace(trimmed, newPack[reverseMap[trimmed]]);
        }
    }
    ['title', 'placeholder', 'data-bs-original-title'].forEach(function (attr) {
        document.querySelectorAll('[' + attr + ']').forEach(function (el) {
            var v = (el.getAttribute(attr) || '').trim();
            if (v && Object.prototype.hasOwnProperty.call(reverseMap, v) && newPack[reverseMap[v]]) {
                el.setAttribute(attr, newPack[reverseMap[v]]);
            }
        });
    });
    window._appLang = newPack;
    $('#apexLangBtn .apex-lang-label').text(newLang === 'ta' ? 'த' : 'En');
    $('.apex-lang-option').removeClass('active');
    $('.apex-lang-option[data-lang="' + newLang + '"]').addClass('active');
    document.documentElement.lang = newLang;
}

jQuery.fn.center = function () {
    this.css("position", "absolute");
    this.css("top", Math.max(0, (($(window).height() - $(this).outerHeight()) / 2) +
        $(window).scrollTop()) + "px");
    this.css("left", Math.max(0, (($(window).width() - $(this).outerWidth()) / 2) +
        $(window).scrollLeft()) + "px");
    return this;
}

function inputDelay(callback, ms) {
    var timer = 0;
    return function () {
        var context = this, args = arguments;
        clearTimeout(timer);
        timer = setTimeout(function () {
            callback.apply(context, args);
        }, ms || 0);
    };
}

/**
 * Show a loading spinner in a table body and empty its pagination container.
 * @param {string} tableSelector      CSS selector for the <table> element
 * @param {string} paginationSelector CSS selector for the pagination container (or null)
 * @returns {void}
 */
function showTabSpinner(tableSelector, paginationSelector) {
    var cols = $(tableSelector + ' thead tr:first th:visible').length || 6;
    var isResponsivePartyTable =
        (document.querySelector('.customers-page') && String(tableSelector).indexOf('CustomersTable') !== -1) ||
        (document.querySelector('.apex-vend-page') && String(tableSelector).indexOf('VendorsTable') !== -1);

    if (isResponsivePartyTable) {
        $(tableSelector + ' tbody').html(
            '<tr class="r2k-loading-row"><td colspan="' + cols + '" class="text-center py-4 r2k-loading-cell">' +
            '<div class="r2k-loading-inline"><span class="spinner-border spinner-border-sm text-primary me-2"></span>' +
            '<span class="text-muted r2k-text-85">Loading...</span></div>' +
            '</td></tr>'
        );
    } else {
        $(tableSelector + ' tbody').html(
            '<tr><td colspan="' + cols + '" class="text-center py-4">' +
            '<span class="spinner-border spinner-border-sm text-primary me-2"></span>' +
            '<span class="text-muted r2k-text-85">Loading...</span>' +
            '</td></tr>'
        );
    }
    if (paginationSelector) $(paginationSelector).empty();
}

// Modals in this list never show the processing overlay
var _noOverlayModals = ['viewTransModal', 'transAttachModal'];

function ajaxLoading(state) {
    if (state) {
        var modalOpen = _noOverlayModals.some(function (id) {
            return $('#' + id).hasClass('show');
        });
        if (modalOpen) return;
        AjaxLoading = 1;
    } else {
        AjaxLoading = 0;
    }
}

function alertPopup(msg, delay = 8000, colour = 'yellow') {
    if ($("#alert").length) {
        $("#alert").remove();
    }
    $("body").append('<div onclick="gumHoJa();" id="alert" style="z-index:100;color:black; border-radius:3px; background-color:' + colour + '; padding:25px 50px; height:55px; line-height:10px; text-align:center; vertical-align:middle; border: 0 solid black; font-size: 12pt;"> <span id="spanText">' + msg + '</span></div>');
    // $("#alert").css({'z-index':100, 'position': 'absolute', 'left':15, 'bottom':15, 'box-shadow': '10px 10px 5px #888888' }); //#337ab7
    $("#alert").center();
    $("#alert").css({ 'z-index': 100, 'box-shadow': '10px 10px 5px #888888' }); //#337ab7
    $("#alert").fadeOut(delay);

    if (colour == "red") {
        // $("#alert").center();
        $("#alert").css({ 'box-shadow': '10px 10px 5px grey' });
    }

}

function gumHoJa() {
    $("#alert").remove();
}

/**
 * @param {*} v
 * @returns {string}
 */
function _esc(v) {
    return $('<span>').text(String(v === null || v === undefined ? '' : v)).html();
}

/**
 * Formats an ISO date string (YYYY-MM-DD or YYYY-MM-DD HH:mm:ss) using the
 * user's configured list date format (_transListDateFormat).
 * Supported tokens: d j m n Y y F M
 * @param {*} val
 * @returns {string}
 */
function _fmtDate(val) {
    if (!val) return '—';
    var str = String(val);
    var p = str.split(/[-T ]/);
    if (p.length < 3 || p[0].length !== 4) return str;
    var yr = parseInt(p[0], 10), mo = parseInt(p[1], 10) - 1, dy = parseInt(p[2], 10);
    if (isNaN(yr) || mo < 0 || mo > 11 || isNaN(dy)) return str;
    var months     = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var monthsFull = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var fmt = (typeof _transListDateFormat !== 'undefined' && _transListDateFormat) ? _transListDateFormat : 'd M Y';
    var tok = {
        d: String(dy).padStart(2, '0'), j: String(dy),
        m: String(mo + 1).padStart(2, '0'), n: String(mo + 1),
        Y: String(yr), y: String(yr).slice(-2),
        F: monthsFull[mo], M: months[mo]
    };
    return fmt.replace(/[djmnYyFM]/g, function(t) { return tok[t] !== undefined ? tok[t] : t; });
}

/**
 * Initialises a standard from/to flatpickr date range pair for report pages.
 * Uses altInput with the user's configured list date format (_transListDateFormat).
 * @param {string} fromSel  CSS selector for the from display input
 * @param {string} toSel    CSS selector for the to display input
 * @param {string} initFrom Default from date (YYYY-MM-DD) or ''
 * @param {string} initTo   Default to date (YYYY-MM-DD) or ''
 * @param {Function} onFrom onChange callback(dates, dateStr) for from picker
 * @param {Function} onTo   onChange callback(dates, dateStr) for to picker
 * @returns {{ fpFrom: Object, fpTo: Object }}
 */
function _initRptDatePickers(fromSel, toSel, initFrom, initTo, onFrom, onTo) {
    var fmt = (typeof _transListDateFormat !== 'undefined' && _transListDateFormat) ? _transListDateFormat : 'd M Y';
    return {
        fpFrom: flatpickr(fromSel, {
            dateFormat: 'Y-m-d', altInput: true, altFormat: fmt,
            defaultDate: initFrom || undefined,
            onChange: onFrom
        }),
        fpTo: flatpickr(toSel, {
            dateFormat: 'Y-m-d', altInput: true, altFormat: fmt,
            defaultDate: initTo || undefined,
            onChange: onTo
        })
    };
}

/**
 * Builds Bootstrap pagination HTML for a list page.
 * Returns '' when total fits on one page.
 * @param {number} total  Total record count
 * @param {number} page   Current page (1-based)
 * @param {number} limit  Records per page
 * @returns {string}
 */
function _buildPagination(total, page, limit) {
    var totalPages = Math.ceil(total / limit);
    if (totalPages <= 1) return '';
    var from  = (page - 1) * limit + 1;
    var to    = Math.min(page * limit, total);
    var html  = '<div class="col-auto text-muted small">Showing ' + from + '–' + to + ' of ' + total + '</div>';
    html += '<nav class="col-auto"><ul class="pagination pagination-sm mb-0 gap-1">';
    html += '<li class="page-item' + (page <= 1 ? ' disabled' : '') + '"><a class="page-link" href="#" data-page="' + (page - 1) + '">&laquo;</a></li>';
    var start = Math.max(1, page - 2);
    var end   = Math.min(totalPages, start + 4);
    start     = Math.max(1, end - 4);
    for (var p = start; p <= end; p++) {
        html += '<li class="page-item' + (p === page ? ' active' : '') + '"><a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
    }
    html += '<li class="page-item' + (page >= totalPages ? ' disabled' : '') + '"><a class="page-link" href="#" data-page="' + (page + 1) + '">&raquo;</a></li>';
    html += '</ul></nav>';
    return html;
}

/**
 * Fires a report export request to a NestJS endpoint.
 * Handles Print (opens new window with HtmlData) and file download (Pdf/Excel/CSV blob).
 * payload must already contain a Type field: 'Print' | 'Pdf' | 'Excel' | 'CSV'.
 * @param {string} endpoint  Full export endpoint URL
 * @param {Object} payload   Request body including Type
 * @param {string} filename  Download filename without extension
 * @returns {void}
 */
function _rptExport(endpoint, payload, filename) {
    if (payload.Type === 'Print') {
        $.ajax({
            url: endpoint, method: 'POST', contentType: 'application/json',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: JSON.stringify(payload), dataType: 'json',
            success: function (resp) {
                if (!resp || resp.Error || !resp.HtmlData) {
                    showToastNotification((resp && resp.Message) ? resp.Message : 'Export failed.', 'error');
                    return;
                }
                var win = window.open('', '_blank');
                win.document.open(); win.document.write(resp.HtmlData); win.document.close();
            },
            error: function () { showToastNotification('Export failed. Please try again.', 'error'); }
        });
    } else {
        var ext = payload.Type === 'Excel' ? 'xlsx' : (payload.Type === 'Pdf' ? 'pdf' : 'csv');
        $.ajax({
            url: endpoint, method: 'POST', contentType: 'application/json',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: JSON.stringify(payload), xhrFields: { responseType: 'blob' },
            success: function (blob) {
                var url = URL.createObjectURL(blob);
                var $a  = $('<a>').attr({ href: url, download: filename + '.' + ext }).appendTo('body');
                $a[0].click();
                setTimeout(function () { URL.revokeObjectURL(url); $a.remove(); }, 3000);
            },
            error: function () { showToastNotification('Export failed. Please try again.', 'error'); }
        });
    }
}

/**
 * Returns a full-width table loading row with a spinner for report tables.
 * @param {number} colspan  Number of columns the cell should span
 * @returns {string}
 */
function _rptLoadingRow(colspan) {
    return '<tr><td colspan="' + colspan + '" class="rpt-loading-cell">'
         + '<div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading\u2026</div>'
         + '</td></tr>';
}

/**
 * Returns a full-width table error row for report tables.
 * @param {number} colspan  Number of columns the cell should span
 * @param {string} msg      Error message to display
 * @returns {string}
 */
function _rptErrorRow(colspan, msg) {
    return '<tr><td colspan="' + colspan + '" class="rpt-loading-cell text-danger">'
         + _esc(msg || 'Request failed. Please try again.')
         + '</td></tr>';
}

/**
 * Formats a number as a currency string using the org's currency symbol
 * and decimal places from genSettings.
 * @param {number|string} n
 * @returns {string}
 */
function _fmt(n) {
    var sym = (typeof genSettings !== 'undefined' && genSettings.CurrencySymbol) ? genSettings.CurrencySymbol : '\u20b9';
    var dec = (typeof genSettings !== 'undefined' && genSettings.DecimalPlaces != null) ? parseInt(genSettings.DecimalPlaces, 10) : 2;
    var v = parseFloat(n) || 0;
    return sym + ' ' + v.toLocaleString('en-IN', { minimumFractionDigits: dec, maximumFractionDigits: dec });
}

/**
 * Formats a quantity number, trimming trailing zeros.
 * Uses genSettings.DecimalPlaces as default when dec is not supplied.
 * @param {number|string} n
 * @param {number} [dec]  Optional decimal places override
 * @returns {string}
 */
function _fmtQty(n, dec) {
    var v = parseFloat(n);
    if (isNaN(v)) return '0';
    var d = dec != null ? dec : ((typeof genSettings !== 'undefined' && genSettings.DecimalPlaces != null) ? parseInt(genSettings.DecimalPlaces, 10) : 2);
    return v.toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: d });
}

/**
 * Updates the browser URL bar to reflect the active tab and optional search
 * without creating a new history entry. Works on any list page that has
 * data-trans-path on .trans-status-tabs and data-url-tab on each tab anchor.
 * @param {string} status - data-status value of the active tab (e.g. 'All', 'Groups')
 * @param {string} search - Current search text (pass '' to omit from URL)
 * @returns {void}
 */
function _pushTabUrl(status, search) {
    var $container = $('.trans-status-tabs[data-trans-path]');
    var $tab       = $container.find('[data-status="' + status + '"]');
    var slug       = $tab.data('url-tab')          || 'all';
    var basePath   = $container.data('trans-path') || window.location.pathname;
    var params     = new URLSearchParams();
    params.set('tab', slug);
    if (search) { params.set('search', search); }
    var qs = params.toString();
    history.replaceState(null, '', basePath + (qs ? '?' + qs : ''));
}

jQuery.fn.center = function () {
    this.css("position", "absolute");
    this.css("top", Math.max(0, (($(window).height() - $(this).outerHeight()) / 2) +
        $(window).scrollTop()) + "px");
    this.css("left", Math.max(0, (($(window).width() - $(this).outerWidth()) / 2) +
        $(window).scrollLeft()) + "px");
    return this;
}

function blankControls() {
    // to clear all text boxes
    $('input[type=text]').each(function () { $(this).val(''); });

    // to clear all number boxes
    $('input[type=number]').each(function () { $(this).val(''); });

    // To Set 1st element in all dropdowns
    $("select").prop('selectedIndex', 0);

    // For labels with class blank
    $("label.blank").text('');

    // For TextArea
    $("textarea").val('');

    // For images
    $('img').attr("src", "");

    // to clear all file inputs
    $('input[type=file]').each(function () { $(this).val(''); });
}

// ── Bootstrap Tooltip dispose-during-animation crash fix (global, all pages) ──
//
// Root cause (this Bootstrap version):
//   hide() registers a transitionend listener on this.tip via _queueCallback.
//   If dispose() is called while the CSS fade is in progress it sets
//   this._element = null. The queued complete() callback still fires
//   (Bootstrap uses a setTimeout fallback via triggerTransitionEnd) and crashes
//   on _this36._element.removeAttribute('aria-describedby') → null dereference.
//
// Fix: three guards layered from outermost to innermost.
if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {

    // Guard 1 — _cleanTipClass: bail when _config already null (covers the
    // original race that was patched before; kept for completeness).
    var _bsOrigCleanTipClass = bootstrap.Tooltip.prototype._cleanTipClass;
    bootstrap.Tooltip.prototype._cleanTipClass = function () {
        if (!this._config) return;
        _bsOrigCleanTipClass.call(this);
    };

    // Guard 2 — hide(): skip if already disposed (prevents starting a new
    // transition on an instance whose _element is already null).
    var _bsOrigHide = bootstrap.Tooltip.prototype.hide;
    bootstrap.Tooltip.prototype.hide = function () {
        if (!this._element) return;
        _bsOrigHide.call(this);
    };

    // Guard 3 — _queueCallback(): wraps EVERY transition-end callback queued
    // by this Tooltip instance. If the instance was disposed (dispose() nulls
    // _element) before the animation completes, the callback is a no-op.
    // This is the actual fix for the crash at tooltip.js:324.
    var _bsOrigQCB = bootstrap.Tooltip.prototype._queueCallback;
    if (_bsOrigQCB) {
        bootstrap.Tooltip.prototype._queueCallback = function (callback, element, isAnimated) {
            var instance = this;
            _bsOrigQCB.call(this, function () {
                if (!instance._element) return;
                callback();
            }, element, isAnimated);
        };
    }
}

$(document).ready(function () {

    const BLUR_ID = 'modal-blur-layer';

    initializeTooltips();

    // MutationObserver: auto-dispose when trigger leaves DOM (prevents stuck tooltips
    // after AJAX re-renders rows), auto-init when new trigger elements arrive.
    (new MutationObserver(function (mutations) {
        for (var i = 0; i < mutations.length; i++) {
            var m = mutations[i];
            // Removed nodes — dispose their tooltip instances
            for (var j = 0; j < m.removedNodes.length; j++) {
                var rn = m.removedNodes[j];
                if (rn.nodeType !== 1) continue;
                var remove = [];
                if (rn.getAttribute && rn.getAttribute('data-bs-toggle') === 'tooltip') remove.push(rn);
                if (rn.querySelectorAll) {
                    rn.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (c) { remove.push(c); });
                }
                remove.forEach(function (el) {
                    var t = bootstrap.Tooltip.getInstance(el);
                    if (t) { try { t.dispose(); } catch (e) {} }
                });
            }
            // Added nodes — initialize tooltips on them
            for (var k = 0; k < m.addedNodes.length; k++) {
                var an = m.addedNodes[k];
                if (an.nodeType !== 1) continue;
                var add = [];
                if (an.getAttribute && an.getAttribute('data-bs-toggle') === 'tooltip') add.push(an);
                if (an.querySelectorAll) {
                    an.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (c) { add.push(c); });
                }
                add.forEach(function (el) {
                    var _t = bootstrap.Tooltip.getInstance(el);
                    if (_t) { try { _t.dispose(); } catch (e) {} }
                    new bootstrap.Tooltip(el, { container: 'body', trigger: 'hover' });
                });
            }
        }
    })).observe(document.body, { childList: true, subtree: true });

    // Safety net: before any AJAX call, forcibly remove any tooltip div still showing
    // in body (covers edge cases where dispose() didn't clean up in time).
    $(document).ajaxSend(function () {
        document.querySelectorAll('body > .tooltip.show').forEach(function (tip) { tip.remove(); });
    });

    // Global 401 handler — session expired mid-session
    $(document).ajaxError(function (event, xhr) {
        if (xhr.status !== 401) return;
        var resp;
        try {
            resp = JSON.parse(xhr.responseText || '{}');
            if (!resp.SessionExpired) return;
        } catch (e) { return; }
        ajaxLoading(0);
        Swal.fire({
            icon: 'warning',
            title: 'Session Expired',
            html: 'Your session has expired due to inactivity.<br><br>Please sign in again to continue.',
            confirmButtonText: 'Sign In',
            allowOutsideClick: false,
            allowEscapeKey: false,
            preConfirm: function () {
                showUIBlock('Redirecting to login…');
            },
        }).then(function (result) {
            if (!result.isConfirmed) return;
            window.location.href = global_base_url + 'login';
        });
    });

    // Global 402 handler — subscription expired mid-session
    $(document).ajaxError(function (event, xhr) {
        if (xhr.status !== 402) return;
        var resp;
        try {
            resp = JSON.parse(xhr.responseText || '{}');
            if (!resp.SubscriptionExpired) return;
        } catch (e) { return; }
        ajaxLoading(0);
        /* RenewUrl comes from CI3 middleware (in-session expiry); SidToken from NestJS filter (JWT expiry). */
        var renewUrl = resp.RenewUrl
            || (resp.SidToken ? global_base_url + 'subscription/renew?sid=' + resp.SidToken : global_base_url + 'subscription/renew');
        var _renewTarget = renewUrl;
        Swal.fire({
            icon: 'warning',
            title: 'Subscription Expired',
            html: 'Your organisation\'s subscription has ended.<br><br>To continue enjoying uninterrupted access to your business data and operations, please renew your plan.',
            confirmButtonText: 'Renew Subscription',
            allowOutsideClick: false,
            allowEscapeKey: false,
            preConfirm: function () {
                showUIBlock('Redirecting to renewal page…');
            },
        }).then(function (result) {
            if (!result.isConfirmed) return;
            var sep = _renewTarget.indexOf('?') === -1 ? '?' : '&';
            window.location.href = _renewTarget + sep + 'reason=expired';
        });
    });

    $("input[type=number]").click(function () {
        $(this).select();
    });

    ///////// Avoiding ', " and \ in text input
    $('input[type=text]').keypress(function (event) {
        if (event.which == 39 || event.which == 34 || event.which == 92) {
            event.preventDefault();
            $(this).val($(this).val() + '');
        }
    });

    $('#AutoGeneratePartNoBtn').click(function (e) {
        e.preventDefault();
        $('#' + $(this).data('field')).val(generateTimestampRandomNumber(8));
    });

    $('#exportPagesModal').on('hidden.bs.modal', function () {
        exportModule = '';
        expActionType = '';
    });

    $('#btnPageSettings').click(function (e) {
        e.preventDefault();
        $('#pageSettingsModal').modal('show');
    });

    $('#UpdatePageSettingsForm').submit(function (e) {
        e.preventDefault();
        let checkResp = checkPageSettingsSortOrder();
        if (checkResp) {
            return false;
        }
        var formData = $('#UpdatePageSettingsForm').serializeArray();
        updatePageSettings(formData);
    });

    $('#SettingsMenuBarBtn').on('click', function(e) {
        e.preventDefault();
        window.location.href = $(this).attr('href');
    });

    $('#SettingsBackMenuBarBtn').on('click', function(e) {
        e.preventDefault();
        $('#SettingsMenuBar').addClass('d-none');
        $('#ModulesMenuBar').removeClass('d-none');
    });

    // Bug 2 fix: reset ModulesMenuBar scroll when sidebar collapses to icon-only
    // so items scrolled off-screen reappear as icons in the collapsed view.
    var _layoutMenu = document.getElementById('layout-menu');
    if (_layoutMenu) {
        _layoutMenu.addEventListener('mouseleave', function () {
            if (document.documentElement.classList.contains('layout-menu-collapsed')) {
                var modBar = document.getElementById('ModulesMenuBar');
                if (modBar) modBar.scrollTop = 0;
            }
        });
    }

    document.addEventListener('show.bs.modal', function (event) {
        const openedModal = event.target;
        const visibleModals = document.querySelectorAll('.modal.show');
        if (visibleModals.length > 0) {
            const lastModal = visibleModals[visibleModals.length - 1];
            lastModal.querySelector('.modal-content')?.classList.add('modal-blur');
        }
    });

    document.addEventListener('hidden.bs.modal', function (event) {
        const closedModal = event.target;
        const allModals = document.querySelectorAll('.modal');
        allModals.forEach(modal => {
            modal.querySelector('.modal-content')?.classList.remove('modal-blur');
        });
        const stillOpen = document.querySelectorAll('.modal.show');
        if (stillOpen.length > 1) {
            const secondTop = stillOpen[stillOpen.length - 2];
            secondTop.querySelector('.modal-content')?.classList.add('modal-blur');
        }
    });

    $(document).on('click', function(e) {
        var $filterBoxes = $('.mp-filterbox');
        var $toggleIcons  = $('.filter-toggle, .ph-funnel');
        if (!$filterBoxes.is(e.target) && $filterBoxes.has(e.target).length === 0 &&
            !$toggleIcons.is(e.target) && $toggleIcons.has(e.target).length === 0) {
            $filterBoxes.hide();
        }
    });

    $(document).on('click', '.filter-toggle', function(e) {
        e.stopPropagation();
        var target = $(this).data('target');
        if (!target) return;
        var $target = $(target);
        $('.mp-filterbox').not($target).hide();
        if ($target.is(':visible')) { $target.hide(); return; }
        var rect = this.getBoundingClientRect();
        $target.css({ top: (rect.bottom + 4) + 'px', left: rect.left + 'px' }).show();
    });

    $(document).on('click', '.mp-filterbox', function(e) {
        e.stopPropagation();
    });

    $(document).on('keydown', function(e) {
        if (e.key === "Escape") {
            $('.mp-filterbox').hide();
        }
    });

    ApexHeader.init();

    // ── Quick Create: toggle, outside-click close, tooltip ───────────────────
    (function () {
        var qcEl = document.getElementById('apexQuickCreateBtn');
        if (!qcEl) return;

        // Tooltip — no conflict now (no data-bs-toggle="dropdown" on the button)
        if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
            new bootstrap.Tooltip(qcEl, { placement: 'bottom', title: 'Quick Create', trigger: 'hover' });
        }

        // Toggle open/close on button click
        $(document).on('click', '#apexQuickCreateBtn', function (e) {
            e.stopPropagation();
            $(this).closest('.apex-qc-wrap').toggleClass('open');
        });

        // Close on outside click (same pattern as filterbox)
        $(document).on('click.apexQcClose', function (e) {
            if (!$(e.target).closest('.apex-qc-wrap').length) {
                $('.apex-qc-wrap').removeClass('open');
            }
        });

        // Close on Escape
        $(document).on('keydown.apexQcEsc', function (e) {
            if (e.key === 'Escape') $('.apex-qc-wrap').removeClass('open');
        });
    }());

    // ── Quick Create: smart same-page modal open ──────────────────────────────
    // When a Quick Create link carries data-qc-page and the user is already on
    // that page, call window._qcPageCreate() (defined by the page) instead of
    // navigating.  If the page returns false (wrong tab), fall back to navigation.
    $(document).on('click', '.apex-qc-item[data-qc-page]', function (e) {
        var $link   = $(this);
        var qcPage  = $link.data('qc-page');
        var curPage = window.location.pathname.replace(_appBasePath, '').replace(/^\/+/, '').split('/')[0].toLowerCase();
        if (curPage !== qcPage) return;                         // different page — navigate normally
        if (typeof window._qcPageCreate !== 'function') return; // page didn't register a handler
        e.preventDefault();
        $('.apex-qc-wrap').removeClass('open');
        if (!window._qcPageCreate()) {
            window.location.href = $link.attr('href');
        }
    });

    // ── Same-controller menu link interceptor ──────────────────────────────────
    // When a menu link points to the same base path as the current page but with
    // a different ?tab= query, prevent a full page reload and fire a custom event
    // instead. Pages that support client-side tab switching listen for this event.
    $(document).on('click', '#layout-menu a.menu-link', function (e) {
        var href = $.trim($(this).attr('href') || '');
        if (!href || /^javascript/i.test(href) || href === '#') return;
        var qIdx = href.indexOf('?');
        if (qIdx === -1) return; // no query string — let normal navigation happen
        var hrefPath = href.substring(0, qIdx).replace(/^\/+/, '');
        var hrefQuery = href.substring(qIdx);
        var currPath  = window.location.pathname.replace(_appBasePath, '').replace(/^\/+/, '');
        if (hrefPath !== currPath) return; // different page — let navigate
        e.preventDefault();
        history.pushState(null, '', '/' + hrefPath + hrefQuery);
        var m = hrefQuery.match(/[?&]tab=([^&]+)/i);
        if (m) $(document).trigger('samePageTabSwitch', [m[1].toLowerCase()]);
    });

    // Single-image click — opens gallery with one image
    $(document).on('click', '.preview-image', function() {
        var src  = $(this).data('src');
        var name = $(this).data('name') || $(this).attr('alt') || 'Image';
        if (src) openImageGallery([{ url: src, name: name }], 0);
    });

    // Keyboard navigation for gallery
    $(document).on('keydown', function(e) {
        if (!$('#imagePreviewModal').hasClass('show')) return;
        if (e.key === 'ArrowLeft')  imgGalleryNav(-1);
        if (e.key === 'ArrowRight') imgGalleryNav(1);
    });

    $('#imagePreviewModal').on('hidden.bs.modal', function () {
        $('#imagePreviewTarget').attr('src', '');
        $('#imgPreviewTitle').text('Image Preview');
        $('#imgPreviewCounter').text('');
        window._imgGallery = null;
    });

    $('#pdfPreviewModal').on('hidden.bs.modal', function () {
        document.getElementById('pdfPreviewFrame').src = '';
        if (window._pdfPreviewBlobUrl) {
            URL.revokeObjectURL(window._pdfPreviewBlobUrl);
            window._pdfPreviewBlobUrl = null;
        }
    });

});

// ── PDF Preview Modal ─────────────────────────────────────────────────────────
window._pdfPreviewBlobUrl = null;

/**
 * @param {string} url     - CDN/blob URL of the PDF
 * @param {string} name    - filename shown in the header
 * @param {boolean} isBlob - true if url is a blob: URL (will be revoked on close)
 * @returns {void}
 */
function openPdfPreview(url, name, isBlob) {
    var frame = document.getElementById('pdfPreviewFrame');
    var title = document.getElementById('pdfPreviewTitle');
    if (title) title.textContent = name || 'PDF Preview';
    if (frame) frame.src = url;
    window._pdfPreviewBlobUrl = isBlob ? url : null;
    var modal = document.getElementById('pdfPreviewModal');
    if (!modal) { window.open(url, '_blank', 'noopener'); return; }
    modal.style.zIndex = '2000';
    bootstrap.Modal.getOrCreateInstance(modal, { backdrop: false, keyboard: true }).show();
}

// ── Common Image Gallery ──────────────────────────────────────────────────────
// images: [{url, name}]  startIndex: 0-based
window._imgGallery = null;

function openImageGallery(images, startIndex) {
    if (!images || !images.length) return;
    window._imgGallery = { images: images, idx: startIndex || 0 };
    _imgGalleryRender();
    var modal = document.getElementById('imagePreviewModal');
    if (!modal) return;
    // Force above any open modal (Bootstrap default z-index is 1055)
    modal.style.zIndex = '2000';
    bootstrap.Modal.getOrCreateInstance(modal, { backdrop: false, keyboard: true }).show();
}

function _imgGalleryRender() {
    var g = window._imgGallery;
    if (!g) return;
    var img  = g.images[g.idx];
    var total = g.images.length;
    $('#imagePreviewTarget').attr('src', img.url).attr('alt', img.name || '');
    $('#imgPreviewTitle').text(img.name || 'Image');
    $('#imgPreviewCounter').text(total > 1 ? (g.idx + 1) + ' / ' + total : '');
    $('#imgPreviewPrev').toggle(total > 1 && g.idx > 0);
    $('#imgPreviewNext').toggle(total > 1 && g.idx < total - 1);
}

function imgGalleryNav(dir) {
    var g = window._imgGallery;
    if (!g) return;
    var next = g.idx + dir;
    if (next < 0 || next >= g.images.length) return;
    g.idx = next;
    _imgGalleryRender();
}

// ── Global list-image click → open gallery (products, categories, customers, vendors, …)
$(document).on('click', 'img[data-images]', function(e) {
    e.stopPropagation();
    var raw = $(this).data('images');
    try {
        var imgs = typeof raw === 'string' ? JSON.parse(raw) : raw;
        if (imgs && imgs.length) { openImageGallery(imgs, 0); return; }
    } catch(err) {}
    var src = this.src || $(this).attr('src');
    if (src) openImageGallery([{ url: src, name: '' }], 0);
});

function exportURLDynamic(Url) {
    if (Url.length > 7000) {
        Swal.fire({
            icon: "error",
            title: t('swal_oops', 'Oops...'),
            text: t('swal_too_many_selected', 'Too many items selected. Please select fewer items.'),
        });
    } else {
        window.location.href = Url;
    }
}

function myAlert(arg) {
    // alert("FFF");
    $("#dialog").text(arg);
    $("#dialog").dialog({
        title: "PJ",
        modal: true,
        dialogClass: "alert",
        buttons: [
            {
                text: "OK",
                click: function () {
                    $(this).dialog("close");
                }
            }
        ]
    });
}

// Function to Change the Default Date Format
function dateFormat(dt) {
    var mnth = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    return (dt.getDate() <= 9 ? "0" + dt.getDate() : dt.getDate()) + "-" + mnth[dt.getMonth()] + "-" + dt.getFullYear();
}


/* Email Validation*/
function validateEmail(sEmail) {
    var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    if (filter.test(sEmail)) {
        return true;
    }
    else {
        return false;
    }
}
/* END - Email Validation*/

/*--------------- Date validation------------*/
function testDate(dt) {
    var result = isDate(document.getElementById(dt).value);
    return result;
}

//function isDate(txtDate) {
function isDate(currVal) {

    if (currVal == '') return false;

    //Declare Regex  
    var rxDatePattern = /^(\d{1,2})(\/|-)([a-zA-Z]{3})(\/|-)(\d{4})$/;

    var dtArray = currVal.match(rxDatePattern); // is format OK?

    if (dtArray == null) return false;

    var dtDay = parseInt(dtArray[1]);
    var dtMonth = dtArray[3];
    var dtYear = parseInt(dtArray[4]);

    // need to change to lowerCase because switch is
    // case sensitive
    switch (dtMonth.toLowerCase()) {
        case 'jan':
            dtMonth = '01';
            break;
        case 'feb':
            dtMonth = '02';
            break;
        case 'mar':
            dtMonth = '03';
            break;
        case 'apr':
            dtMonth = '04';
            break;
        case 'may':
            dtMonth = '05';
            break;
        case 'jun':
            dtMonth = '06';
            break;
        case 'jul':
            dtMonth = '07';
            break;
        case 'aug':
            dtMonth = '08';
            break;
        case 'sep':
            dtMonth = '09';
            break;
        case 'oct':
            dtMonth = '10';
            break;
        case 'nov':
            dtMonth = '11';
            break;
        case 'dec':
            dtMonth = '12';
            break;
    }

    // // convert date to number
    // dtMonth = parseInt(dtMonth);

    // if (isNaN(dtMonth)) return false;
    // else if (dtMonth < 1 || dtMonth > 12) return false;
    // else if (dtDay < 1 || dtDay > 31) return false;
    // else if ((dtMonth == 4 || dtMonth == 6 || dtMonth == 9 || dtMonth == 11) && dtDay == 31) return false;
    // else if (dtMonth == 2) {
    //     var isleap = (dtYear % 4 == 0 && (dtYear % 100 != 0 || dtYear % 400 == 0));
    //     if (dtDay > 29 || (dtDay == 29 && !isleap)) return false;
    // }
    // return true;
    // convert date to number
    dtMonth = parseInt(dtMonth);

    if (isNaN(dtMonth)) return false;
    else if (dtMonth < 1 || dtMonth > 12) return false;
    else if (dtDay < 1 || dtDay > 31) return false;
    else if ((dtMonth == 4 || dtMonth == 6 || dtMonth == 9 || dtMonth == 11) && dtDay == 31) return false;
    else if (dtMonth == 2) {
        // var isleap = (dtYear % 4 == 0 && (dtYear % 100 != 0 || dtYear % 400 == 0));
        var isleap = false;
        if (dtYear % 4 == 0) {
            isleap = true;
        }
        // if (dtDay > 29 || (dtDay == 29 && !isleap)) return false;
        if (dtDay > 29 || (dtDay == 29 && isleap == true)) return false;
    }
    return true;
}
/*---------------END Date validation------------*/

/* ── Processing overlay: simulated progress bar ─────────────────────── */
var _gpoHideTimer = null;

/**
 * Simulated progress bar controller (Method 3).
 * Eases 0 → ~85 % while request is in-flight; jumps to 100 % on complete.
 */
var _gpoSim = (function () {
    var _timer   = null;
    var _current = 0;
    var _stopped = true;

    /**
     * @param {number} pct
     * @returns {void}
     */
    function _setBar(pct) {
        var bar = document.getElementById('gpoProgressBar');
        var lbl = document.getElementById('gpoProgressPct');
        if (bar) bar.style.width = pct.toFixed(1) + '%';
        if (lbl) lbl.textContent  = Math.round(pct) + '%';
    }

    return {
        /**
         * Start simulated ease-out animation.
         * @param {number} [fromPct]
         * @returns {void}
         */
        start: function (fromPct) {
            _stopped = false;
            _current = fromPct || 0;
            _setBar(_current);
            clearInterval(_timer);
            _timer = setInterval(function () {
                if (_stopped) return;
                _current += (85 - _current) * 0.06;
                if (_current >= 84.9) _current = 84.9;
                _setBar(_current);
            }, 50);
        },
        /**
         * Jump bar to 100 % and stop the interval.
         * @returns {void}
         */
        complete: function () {
            _stopped = true;
            clearInterval(_timer);
            _setBar(100);
        },
        /**
         * Reset bar to 0 % without animating.
         * @returns {void}
         */
        reset: function () {
            _stopped = true;
            clearInterval(_timer);
            _current = 0;
            _setBar(0);
        },
        /**
         * Directly set bar to an arbitrary percentage (used by XHR upload phase).
         * @param {number} pct
         * @returns {void}
         */
        setBar: _setBar
    };
}());

window._r2kSimpleOverlay = true;

/**
 * @param {string} [text] - Optional overlay message; defaults to "Processing… Please wait…"
 * @returns {void}
 */
function showUIBlock(text) {
    clearTimeout(_gpoHideTimer);

    if (!document.getElementById('globalProcOverlay')) {
        var d = document.createElement('div');
        d.id = 'globalProcOverlay';
        var ringHtml = ''
            + '<div class="gpo-ring-outer">'
                + '<div class="gpo-ring-inner">'
                    + '<img class="gpo-logo" src="/images/logo/favicon_io/android-chrome-512x512-1.png">'
                + '</div>'
            + '</div>';
        if (window._r2kSimpleOverlay) {
            d.classList.add('gpo-wait-only');
            d.innerHTML = ''
                + '<div class="gpo-wrap">'
                    + ringHtml
                    + '<div class="gpo-wait-text" id="gpoWaitText">Processing&hellip; Please wait&hellip;</div>'
                    + '<div class="gpo-dots"><span></span><span></span><span></span></div>'
                + '</div>';
        } else {
            d.innerHTML = ''
                + '<div class="gpo-wrap">'
                    + ringHtml
                    + '<div class="gpo-progress-wrap">'
                        + '<div class="gpo-progress-track">'
                            + '<div class="gpo-progress-bar" id="gpoProgressBar"></div>'
                        + '</div>'
                        + '<span class="gpo-progress-pct" id="gpoProgressPct">0%</span>'
                    + '</div>'
                    + '<div class="gpo-wait-text" id="gpoWaitText">Please wait&hellip;</div>'
                    + '<div class="gpo-dots"><span></span><span></span><span></span></div>'
                + '</div>';
        }
        document.body.appendChild(d);
    }

    if (text) {
        var textEl = document.getElementById('gpoWaitText');
        if (textEl) textEl.textContent = text;
    }

    _gpoSim.reset();
    if (!window._gpoUsingManualProgress) {
        _gpoSim.start(0);
    }

    document.getElementById('globalProcOverlay').classList.add('proc-on');
}

/** @returns {void} */
function hideUIBlock() {
    _gpoSim.complete();
    clearTimeout(_gpoHideTimer);
    _gpoHideTimer = setTimeout(function () {
        var overlay = document.getElementById('globalProcOverlay');
        if (overlay) overlay.classList.remove('proc-on');
        _gpoSim.reset();
    }, 300);
}

window._r2kRedirecting = false;

window._gpoUsingManualProgress = false;

var _r2kActionRequests = 0;

function _isR2kDataRequest(settings) {
    return String(settings && settings.type || 'GET').toUpperCase() === 'GET';
}

// Data requests already render their own table/loading state.  The full-page
// processing overlay is reserved for actions and uploads.
jQuery(document).ajaxSend(function (event, jqXHR, settings) {
    if (_isR2kDataRequest(settings) || settings.global === false) return;
    _r2kActionRequests++;
    if (window.AjaxLoading == 1 && !window._gpoUsingManualProgress) {
        showUIBlock();
    }
}).ajaxComplete(function (event, jqXHR, settings) {
    if (_isR2kDataRequest(settings) || settings.global === false) return;
    _r2kActionRequests = Math.max(0, _r2kActionRequests - 1);
    if (_r2kActionRequests === 0 && !window._r2kRedirecting) hideUIBlock();
}).ajaxStop(function () {
    if (!window._r2kRedirecting) hideUIBlock();
});

/**
 * Check whether a FormData object contains at least one non-empty File entry.
 *
 * @param {FormData} formData
 * @returns {boolean}
 */
function _gpoHasFiles(formData) {
    if (!(formData instanceof FormData)) return false;
    var found = false;
    formData.forEach(function (val) {
        if (val instanceof File && val.size > 0) found = true;
    });
    return found;
}

/**
 * AJAX wrapper that auto-detects file uploads and applies the appropriate
 * progress method:
 *   - No files → Method 3 (simulated) via standard $.ajax
 *   - With files → Hybrid (Method 1 real XHR upload % → Method 3 simulated server %)
 *
 * Caller must append CsrfName/CsrfToken to formData before calling.
 *
 * @param {FormData} formData
 * @param {{ url: string, method?: string, success?: function, error?: function }} opts
 * @returns {void}
 */
function r2kAjaxWithProgress(formData, opts) {
    var hasFiles = _gpoHasFiles(formData);

    if (!hasFiles) {
        ajaxLoading(1);
        $.ajax({
            url        : opts.url,
            method     : opts.method || 'POST',
            data       : formData,
            processData: false,
            contentType: false,
            success: function (resp) {
                ajaxLoading(0);
                if (opts.success) opts.success(resp);
            },
            error: function () {
                ajaxLoading(0);
                if (opts.error) opts.error();
            }
        });
        return;
    }

    // Has files — native XHR for real upload % (Phase 1) + simulated server % (Phase 2)
    window._gpoUsingManualProgress = true;
    showUIBlock();

    var xhr = new XMLHttpRequest();

    xhr.upload.addEventListener('progress', function (e) {
        if (!e.lengthComputable) return;
        _gpoSim.setBar((e.loaded / e.total) * 60);
    });

    xhr.upload.addEventListener('load', function () {
        _gpoSim.start(60);
    });

    xhr.addEventListener('load', function () {
        window._gpoUsingManualProgress = false;
        hideUIBlock();
        var resp = null;
        try { resp = JSON.parse(xhr.responseText); } catch (e) { resp = null; }
        if (xhr.status >= 200 && xhr.status < 300 && opts.success) {
            opts.success(resp);
        } else if (opts.error) {
            opts.error();
        }
    });

    xhr.addEventListener('error', function () {
        window._gpoUsingManualProgress = false;
        hideUIBlock();
        if (opts.error) opts.error();
    });

    xhr.open(opts.method || 'POST', opts.url);
    xhr.send(formData);
}

function showOneDropzoneImgDetails(dropzoneInstance, imageUrl, fileName, fileSize) {

    // Create a mock file
    const mockFile = {
        name: fileName,
        size: fileSize,
        type: 'image/jpeg',
        accepted: true,
        isStored: true
    };

    // Add the mock file to the dropzone preview area
    dropzoneInstance.emit("addedfile", mockFile);
    dropzoneInstance.emit("thumbnail", mockFile, imageUrl);
    dropzoneInstance.emit("complete", mockFile);

    // Add the mock file to Dropzone's internal files array
    dropzoneInstance.files.push(mockFile);

}


function inlineMessageAlert(FieldName, Type, Message, IsLoading = false, ShowCloseBtn = false) {

    let HtmlData = '<div class="alert alert-' + Type + ' alert-dismissible fade show" role="alert">';
    if (IsLoading) {
        HtmlData += '<div class="spinner-border spinner-border-sm me-3" role="status" aria-hidden="true"></div>';
    }
    HtmlData += '<strong>' + Message + '</strong>';
    if (ShowCloseBtn) {
        HtmlData += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
    }
    HtmlData += '</div>';

    $(FieldName).html(HtmlData);

}

function changeHandler(val) {
    if (Number(val.value) > 100) {
        let str = val.value;
        let mark = str.slice(0, -1);
        val.value = mark;
    }
}

function handleOnlyNumbers(input) {
    // Remove any character that's not 0-9
    input.value = input.value.replace(/[^0-9]/g, '');
}

function pasteOnlyNumbers(event) {
    const pastedData = (event.clipboardData || window.clipboardData).getData('text');

    // If the pasted data contains non-digit characters, block the paste
    if (!/^\d+$/.test(pastedData)) {
        event.preventDefault();
    }
}

function dropOnlyNumbers(event) {
    const data = event.dataTransfer.getData('text');
    if (!/^\d+$/.test(data)) {
        event.preventDefault();
    }
}

function handleDotOnly(event) {
    const key = event.key;
    const value = event.target.value;

    // Allow control/navigation keys
    if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'].includes(key) || event.ctrlKey || event.metaKey) {
        return true;
    }

    // Allow digits
    if (/^[0-9]$/.test(key)) return true;

    // Allow dot if not already present
    if (key === '.' && !value.includes('.')) return true;

    return false; // Block everything else
}

function handlePricePaste(event, maxLength, decimalPlaces) {
    const data = (event.clipboardData || window.clipboardData).getData('text');
    if (!/^\d*\.?\d*$/.test(data)) {
        event.preventDefault();
        return;
    }

    // Temporarily create an input to validate the pasted value
    const temp = document.createElement('input');
    temp.value = data;
    validatePriceInput(temp, maxLength, decimalPlaces);

    if (temp.value !== data) {
        event.preventDefault();
    }
}

function handlePriceDrop(event, maxLength, decimalPlaces) {
    const data = event.dataTransfer.getData('text');
    if (!/^\d*\.?\d*$/.test(data)) {
        event.preventDefault();
        return;
    }

    const temp = document.createElement('input');
    temp.value = data;
    validatePriceInput(temp, maxLength, decimalPlaces);

    if (temp.value !== data) {
        event.preventDefault();
    }
}

function validatePriceInput(input, maxLength, decimalLength) {
    let val = input.value;

    // Remove all characters except digits and one dot
    val = val.replace(/[^0-9.]/g, '');

    // Remove multiple dots — keep only the first
    const firstDot = val.indexOf('.');
    if (firstDot !== -1 && val.lastIndexOf('.') !== firstDot) {
        const beforeDot = val.slice(0, firstDot);
        const afterDot  = val.slice(firstDot + 1).replace(/\./g, '');
        val = beforeDot + '.' + afterDot;
    }

    const hasDot    = val.indexOf('.') !== -1;
    const parts     = val.split('.');
    let integerPart = parts[0] || '';
    // null  = no dot typed; '' = dot typed but no digits yet; 'NNN' = decimal digits
    let decimalPart = parts.length > 1 ? parts[1] : null;

    // Remove leading zeros unless just '0'
    if (integerPart.length > 1) {
        integerPart = integerPart.replace(/^0+/, '');
        if (integerPart === '') integerPart = '0';
    }

    // Limit integer part (maxLength = max integer digits allowed)
    const maxIntLen = Math.max(1, maxLength);
    integerPart = integerPart.slice(0, maxIntLen);

    let showDot = hasDot;

    if (decimalPart !== null && decimalPart.length > decimalLength) {
        // Exceeds decimal limit → round to decimalLength places, then strip trailing zeros
        const fullNum  = parseFloat(integerPart + '.' + decimalPart);
        const rounded  = isNaN(fullNum) ? '0.' + '0'.repeat(decimalLength) : fullNum.toFixed(decimalLength);
        const rParts   = rounded.split('.');
        integerPart    = rParts[0];
        decimalPart    = (rParts[1] || '').replace(/0+$/, '');
        showDot        = decimalPart.length > 0;
    }

    // Compose final value
    if (decimalPart) {
        input.value = integerPart + '.' + decimalPart;
    } else if (showDot) {
        input.value = integerPart + '.';
    } else {
        input.value = integerPart;
    }
}

function validateDiscountInput(input, maxLength, decimalLength, forcedValue = null) {

    let val = forcedValue !== null ? forcedValue : input.value;

    // Remove all characters except digits and one dot
    val = val.replace(/[^0-9.]/g, '');

    // Remove multiple dots
    const firstDot = val.indexOf('.');
    if (firstDot !== -1 && val.lastIndexOf('.') !== firstDot) {
        const beforeDot = val.slice(0, firstDot);
        const afterDot = val.slice(firstDot + 1).replace(/\./g, '');
        val = beforeDot + '.' + afterDot;
    }

    const type = $('#DiscountOption').find('option:selected').val();
    if (type == 1) {
        if (Number(val) > 100) {
            let str = val;
            let mark = str.slice(0, -1);
            val = mark;
        }
    }

    // Split into integer and decimal parts
    const parts = val.split('.');
    let integerPart = parts[0];
    let decimalPart = parts[1] || '';

    // Remove leading zeros unless it's just '0'
    if (integerPart.length > 1) {
        integerPart = integerPart.replace(/^0+/, '');
        if (integerPart === '') integerPart = '0';
    }

    // Limit integer part to allowed length
    const maxIntLen = maxLength - decimalLength - 1;
    integerPart = integerPart.slice(0, maxIntLen);

    // Limit decimal part
    decimalPart = decimalPart.slice(0, decimalLength);

    // Compose final value
    if (val.endsWith('.') && decimalPart === '') {
        input.value = integerPart + '.';
    } else if (decimalPart) {
        input.value = `${integerPart}.${decimalPart}`;
    } else {
        input.value = integerPart;
    }

}

function handleDiscountPaste(event, maxLength, decimalLength) {
    event.preventDefault();
    const pastedData = (event.clipboardData || window.clipboardData).getData('text');
    validateDiscountInput(event.target, maxLength, decimalLength, pastedData);
}

function handleDiscountDrop(event, maxLength, decimalLength) {
    event.preventDefault();
    const droppedData = event.dataTransfer.getData('text');
    validateDiscountInput(event.target, maxLength, decimalLength, droppedData);
}

function generateTimestampRandomNumber(length) {
    return Date.now().toString().slice(-length) + Math.floor(1000 + Math.random() * 9000);
}

function QuillEditor(EditorName, PlaceHolder) {
    quill = new Quill(EditorName, {
        placeholder: PlaceHolder,
        modules: {
            toolbar: [
                [{ 'size': ['small', false, 'large', 'huge'] }],  // font sizes
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],

                ['bold', 'italic', 'underline', 'strike'],        // toggled buttons
                // ['blockquote', 'code-block'],

                [{ 'header': 1 }, { 'header': 2 }],               // custom button values
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'script': 'sub' }, { 'script': 'super' }],      // superscript/subscript
                [{ 'indent': '-1' }, { 'indent': '+1' }],          // outdent/indent
                // [{ 'direction': 'rtl' }],                         // text direction

                // [{ 'color': [] }, { 'background': [] }],          // text and background color
                // [{ 'font': [] }],
                // [{ 'align': [] }],

                // ['clean'],                                        // remove formatting

                // ['link', 'image', 'video'],                       // insert media
                // ['formula']                                       // insert formula (KaTeX)
            ],
            // clipboard: true,
            // keyboard: true,
            // history: {
            //     delay: 1000,
            //     maxStack: 50,
            //     userOnly: true
            // }
        },
        theme: 'snow'
    });
}

function appendToQuill(content, isHtml = false) {
    const index = quill.getLength() - 1;
    if (isHtml) {
        quill.clipboard.dangerouslyPasteHTML(index, content);
    } else {
        quill.insertText(index, content);
    }
}

/**
 * @param {Array<{name: string, value: string}>} formData
 * @returns {void}
 */
function resetUserPassword(formData) {
    var oldPw = '', newPw = '', confPw = '';
    $.each(formData, function (_, f) {
        if      (f.name === 'OldPassword')    oldPw  = f.value;
        else if (f.name === 'NewPassword')     newPw  = f.value;
        else if (f.name === 'ConfirmPassword') confPw = f.value;
    });

    $('#ResetPasswordSubBtn').prop('disabled', true);

    $.ajax({
        url        : global_services_url + 'api/auth/password/change',
        method     : 'POST',
        contentType: 'application/json',
        data       : JSON.stringify({ oldPassword: oldPw, newPassword: newPw, confirmPassword: confPw }),
        dataType   : 'json',
        xhrFields  : { withCredentials: true }
    }).done(function () {
        $('#ChangePasswordModal').modal('hide');
        window.location.replace(global_base_url + 'logout');
    }).fail(function (xhr) {
        $('#ResetPasswordSubBtn').prop('disabled', false);
        var err = xhr.responseJSON;
        var msg = err && err.message ? (Array.isArray(err.message) ? err.message.join(', ') : err.message) : 'Something went wrong. Please try again.';
        showToastNotification(msg, 'error');
    });
}

function fileSelect(id) {
    $('#image-error').addClass('d-none');

    var fileType = id.target.files[0].type;
    var allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!allowedTypes.includes(fileType)) {
        $('#image-error').removeClass('d-none');
        $('#image-error').text('Please upload only image.');
    } else {
        var fSizeMB = id.target.files[0].size / Math.pow(1024, 2);
        if (fSizeMB <= 1) {
            var tmppath = URL.createObjectURL(id.target.files[0]);
            $('#uploadedAvatar').attr("src", tmppath);
            imageChange = 1;
        } else {
            $('#image-error').removeClass('d-none');
            $('#image-error').text('Upload Max of 1 MB');
        }
    }
}

function _resolveDropdownParent($el, modalSelector) {
    // Explicit selector wins
    if (modalSelector) return $(modalSelector);
    // Auto-detect: use .modal-content (NOT .modal) as dropdownParent.
    // .modal-content is position:relative so Select2 positions correctly.
    // Using .modal caused Bootstrap._adjustDialog() to fire on each dropdown
    // open/close (recalculating scrollbar padding), producing the zoom in/out.
    var $content = $el.closest('.modal-content');
    return $content.length ? $content : null;
}

function loadSelect2Field(fieldSelector, placeholder, modalSelector = null) {

    const $el = $(fieldSelector);
    if (!$el.length) return;

    const options = {
        placeholder: placeholder,
        allowClear: true,
        width: '100%'
    };
    var parent = _resolveDropdownParent($el, modalSelector);
    if (parent) options.dropdownParent = parent;

    if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
    $el.select2(options);

}

function loadCountrySelect2Field(fieldSelector, placeholder, modalSelector = null) {

    const $el = $(fieldSelector);
    if (!$el.length) return;

    const options = {
        placeholder: placeholder,
        width: '100%'
    };
    var parent = _resolveDropdownParent($el, modalSelector);
    if (parent) options.dropdownParent = parent;

    if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
    $el.select2(options);

}

function initializeSelect2Tags(fieldSelector, placeholder, modalSelector = null) {

    const $el = $(fieldSelector);
    if (!$el.length) return;

    const options = {
        tags: "true",
        placeholder: placeholder,
        width: '100%'
    };
    var parent = _resolveDropdownParent($el, modalSelector);
    if (parent) options.dropdownParent = parent;

    if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
    $el.select2(options);

}

/* ── Select2: copy placeholder + auto-focus search field on open ── */
$(document).on('select2:open', function(e) {
    var opts        = $(e.target).data('select2').options.options;
    var placeholder = (opts && opts.placeholder) ? opts.placeholder : '';
    if (typeof placeholder === 'object') placeholder = placeholder.text || '';
    setTimeout(function() {
        var $search = $('.select2-container--open .select2-search--dropdown .select2-search__field');
        if (placeholder) $search.attr('placeholder', placeholder);
        // Use native focus() — avoids triggering jQuery's event chain which
        // Bootstrap 5's FocusTrap intercepts, causing the focus in/out flicker
        // inside modals when trigger('focus') was used.
        if ($search.length) $search[0].focus({ preventScroll: true });
    }, 0);
});

function initializeFlatPickr(FieldName, IsModal) {
    var altFmt = (typeof _transFormDateFormat !== 'undefined') ? _transFormDateFormat : 'd-m-Y';
    var el = document.querySelector(FieldName);
    if (!el) return;
    // Destroy any existing instance so re-init always reflects the current altFormat
    if (el._flatpickr) el._flatpickr.destroy();
    var opts = {
        dateFormat:  'Y-m-d',
        altInput:    true,
        altFormat:   altFmt,
        allowInput:  false,
        static:      !!IsModal,
        position:    IsModal ? 'below left' : 'auto',
    };
    flatpickr(el, opts);
}

function updatePageSettings(formdata) {
    $('#updatePageSettingsBtn').removeAttr('disabled');
    $.ajax({
        url: global_base_url + 'globally/updatePageSettings',
        method: 'POST',
        data: formdata,
        cache: false,
        success: function (response) {
            $('#updatePageSettingsBtn').removeAttr('disabled');
            if (response.Error) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: response.Message,
                });
            } else {
                Swal.fire(response.Message, "", "success");
                $('#pageSettingsModal').modal('hide');
                setTimeout(function () {
                    window.location.reload();
                }, 1000);
            }
        }
    });

}

function CopyAllDatatoSelectItems(PageItemIds) {
    SelectedUIDs = [...PageItemIds];
}

function removeAllDatatoSelectItems() {
    SelectedUIDs = [];
}

function validatePageSettingsMinValue(input) {
    const min = parseInt(input.min) || 1000;
    const value = parseInt(input.value);
    if ((isNaN(value) || value < min)) {
        input.value = min;
    }
}

function checkPageSettingsSortOrder() {
    let hasDuplicates = false;
    let message = '';

    const sections = [
        { checkboxName: 'MainPageFld', inputName: 'MainPageFldSort' },
        { checkboxName: 'PrintPageFld', inputName: 'PrintPageFldSort' },
        { checkboxName: 'ExpCsvFld', inputName: 'ExpCsvFldSort' },
        { checkboxName: 'ExpXlFld', inputName: 'ExpXlFldSort' },
        { checkboxName: 'ExpPdfFld', inputName: 'ExpPdfFldSort' }
    ];

    sections.forEach(function (section) {
        const usedSortValues = new Set();
        const duplicateValues = [];

        // Select all checkboxes in this section
        $(`input[name^="${section.checkboxName}"]`).each(function () {
            const $checkbox = $(this);
            const nameMatch = $checkbox.attr('name').match(/\[(\d+)\]/); // Extract UID

            if ($checkbox.is(':checked') && nameMatch) {
                const uid = nameMatch[1];
                const $sortInput = $(`input[name="${section.inputName}[${uid}]"]`);

                if ($sortInput.length) {
                    const val = $sortInput.val().trim();

                    if (usedSortValues.has(val)) {
                        duplicateValues.push(val);
                        hasDuplicates = true;
                    } else {
                        usedSortValues.add(val);
                    }
                }
            }
        });

        if (duplicateValues.length > 0) {
            message += `Duplicate sort values in ${section.checkboxName.replace(/Fld/, '')}: ${duplicateValues.join(', ')}\n`;
        }
    });

    if (hasDuplicates) {
        Swal.fire({
            icon: "error",
            title: t('swal_oops', 'Oops...'),
            text: 'Form submission blocked due to duplicate sort values:\n\n' + message,
        });
    }
    return hasDuplicates;
}

function reinitDropzoneOne(selector) {
    var el = document.querySelector(selector || '#DropzoneOneBasic');
    if (!el) return;
    if (myOneDropzone) {
        try { myOneDropzone.destroy(); } catch (e) {}
        myOneDropzone = null;
    }
    Dropzone.instances = Dropzone.instances.filter(function (d) { return d.element !== el; });
    el.classList.remove('dz-started', 'dropzone');
    myOneDropzone = new Dropzone(el, {
        url: '#',
        autoProcessQueue: false,
        previewTemplate: `
            <div class="dz-preview dz-file-preview" style="display:inline-flex;flex-direction:column;align-items:center;width:150px;padding:10px;border:1px solid #e4e4e7;border-radius:8px;background:#fff;margin:8px auto;box-shadow:0 1px 3px rgba(0,0,0,.06);">
                <div class="dz-image" style="width:120px;height:90px;border-radius:6px;overflow:hidden;margin-bottom:6px;border:1px solid #f0f0f0;flex-shrink:0;">
                    <img data-dz-thumbnail style="width:100%;height:100%;object-fit:cover;display:block;" />
                </div>
                <div class="dz-filename r2k-text-sm" style="font-weight:600;color:#374151;width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-bottom:2px;text-align:center">
                    <span data-dz-name></span>
                </div>
                <div class="dz-size r2k-text-sm" style="color:#9ca3af;margin-bottom:6px;text-align:center">
                    <span data-dz-size></span>
                </div>
                <div class="dz-error-message r2k-text-xs" style="color:#ef4444;text-align:center;margin-bottom:4px"><span data-dz-errormessage></span></div>
                <a class="dz-remove r2k-text-sm" href="javascript:void(0);" data-dz-remove style="color:#6b7280;text-decoration:underline;cursor:pointer">Remove file</a>
            </div>`,
        parallelUploads: 1,
        maxFilesize: 1,
        acceptedFiles: '.jpg,.jpeg,.png',
        addRemoveLinks: true,
        maxFiles: 1,
        init: function () {
            this.on('addedfile', function (file) {
                if (this.files.length > 1) this.removeFile(this.files[1]);
            });
            this.on('error', function (file) {
                if (file.size > this.options.maxFilesize * 1024 * 1024) {
                    Swal.fire({ icon: 'error', title: t('swal_file_too_large', 'File Too Large'), text: t('swal_max_1mb', 'Maximum allowed size is 1 MB.') });
                    this.removeFile(file);
                }
            });
            this.on('removedfile', function (file) {
                if (file.isStored) hasRemovedStoredImage = true;
            });
            this.on('maxfilesexceeded', function (file) {
                this.removeFile(file);
                Swal.fire({ icon: 'error', title: t('swal_oops', 'Oops...'), text: t('swal_one_image_only', 'Only one image is allowed.') });
            });
        }
    });
    el.addEventListener('click', function (e) {
        if (myOneDropzone && myOneDropzone.files.length >= 1) {
            e.preventDefault();
            e.stopPropagation();
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Only one image is allowed.' });
        }
    });
}

function commonSetDropzoneImageOne(ImageUrl) {
    myOneDropzone.removeAllFiles(true);
    fetch(ImageUrl)
        .then(res => {
            const contentLength = res.headers.get('Content-Length');
            return res.blob().then(blob => {
                const fileName = decodeURIComponent(ImageUrl.substring(ImageUrl.lastIndexOf('/') + 1));
                const file = new File([blob], fileName, {
                    type: blob.type,
                    lastModified: new Date()
                });

                // Manually patch the size if Dropzone doesn’t read it right
                file.size = contentLength ? parseInt(contentLength) : blob.size;
                file.isStored = true;

                // Add to Dropzone
                myOneDropzone.emit("addedfile", file);
                myOneDropzone.emit("thumbnail", file, ImageUrl);
                myOneDropzone.emit("complete", file);
                myOneDropzone.files.push(file);
            });
        });

}

function commonSetDropzoneImageTwo(ImageUrl) {
    myTwoDropzone.removeAllFiles(true);
    fetch(ImageUrl)
        .then(res => {
            const contentLength = res.headers.get('Content-Length');
            return res.blob().then(blob => {
                const fileName = decodeURIComponent(ImageUrl.substring(ImageUrl.lastIndexOf('/') + 1));
                const file = new File([blob], fileName, {
                    type: blob.type,
                    lastModified: new Date()
                });

                // Manually patch the size if Dropzone doesn’t read it right
                file.size = contentLength ? parseInt(contentLength) : blob.size;
                file.isStored = true;

                // Add to Dropzone
                myTwoDropzone.emit("addedfile", file);
                myTwoDropzone.emit("thumbnail", file, ImageUrl);
                myTwoDropzone.emit("complete", file);
                myTwoDropzone.files.push(file);
            });
        });

}

function baseSelectFunctionality(PageSelcType) {
    if (PageSelcType == 'AllPage') {
        CopyAllDatatoSelectItems(ModuleUIDs);
    }
    selectTableRecords(ModuleTable, ModuleRow);
    headerCheckboxTrueFalse(ModuleUIDs, ModuleHeader);
    $('#selectPagesModal').modal('hide');
}

function baseUnSelectFunctionality(PageSelcType) {
    if (PageSelcType == 'AllPage') {
        removeAllDatatoSelectItems(ModuleUIDs);
    }
    unSelectTableRecords(ModuleTable, ModuleRow);
    headerCheckboxTrueFalse(ModuleUIDs, ModuleHeader);
    $('#unSelectPagesModal').modal('hide');
}

function smartDecimal(number, maxDecimals = 9, digReq = false) {
    number = parseFloat(number);
    if (isNaN(number)) return '0';

    var formatted = number.toFixed(maxDecimals);

    if (digReq) return formatted;

    return formatted.replace(/\.?0+$/, '');
}

/**
 * Format a price for dropdown display.
 * Min 2 decimal places; if the value has 3+ significant decimals, show exactly 3 (rounded).
 * Examples: 240 → "240.00", 240.1 → "240.10", 240.131 → "240.131", 240.1398625 → "240.140"
 * @param {number|string} n
 * @returns {string}
 */
function fmtDropdownPrice(n) {
    var v   = parseFloat(n) || 0;
    var str = v.toString();
    var dot = str.indexOf('.');
    var sig = dot === -1 ? 0 : str.length - dot - 1;
    return sig >= 3 ? v.toFixed(3) : v.toFixed(2);
}

function hasValue(val) {
    return val !== null && val !== '' && val !== undefined;
}

function getScrollableOnSubmitForm($this) {
    
    var form = $this;

    // If form is invalid, reveal hidden containers, scroll to first invalid field and show native message
    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {

        // find first invalid element (fallback to required-empty if :invalid not present)
        var $firstInvalid = $(form).find(':invalid').first();
        if (!$firstInvalid.length) {
            $firstInvalid = $(form).find('[required]').filter(function(){
                var val = $(this).val();
                if ($(this).is(':checkbox') || $(this).is(':radio')) {
                    return !$(form).find('[name="'+$(this).attr('name')+'"]:checked').length;
                }
                return (val === null || val === undefined || (typeof val === 'string' && val.trim() === ''));
            }).first();
        }

        if ($firstInvalid.length) {
            // open Bootstrap collapses and tabs that may hide the field
            $firstInvalid.parents().each(function(){
                var $p = $(this);

                if ($p.hasClass('collapse') && !$p.hasClass('show')) {
                    try { $p.collapse('show'); } catch(e) { $p.addClass('show'); }
                }

                if ($p.hasClass('tab-pane')) {
                    var id = $p.attr('id');
                    if (id) {
                        var $tabTrigger = $('a[data-toggle="tab"][href="#'+id+'"], a[data-bs-toggle="tab"][href="#'+id+'"]');
                        if ($tabTrigger.length) {
                            try { $tabTrigger.first().tab('show'); } catch (e) { $tabTrigger.first().trigger('click'); }
                        }
                    }
                }
            });

            // allow UI to open, then scroll & focus & show native validity message
            setTimeout(function(){
                var el = $firstInvalid[0];
                try {
                    el.scrollIntoView({behavior: 'smooth', block: 'center', inline: 'nearest'});
                } catch(_) {
                    $('html,body').animate({scrollTop: $firstInvalid.offset().top - 100}, 300);
                }
                el.focus();
                if (typeof el.reportValidity === 'function') {
                    el.reportValidity(); // shows "Please fill out this field"
                } else if (typeof form.reportValidity === 'function') {
                    form.reportValidity();
                }
            }, 250);
        }

        return false;
    }

}

function showAlertMessageSwal(icon, title, textMsg, okButton = true, timer = 0) {
    const swalOptions = {
        icon: icon,
        title: title,
        text: textMsg,
    };
    if (timer) {
        swalOptions.timer = typeof timer === 'number' ? timer : 1500;
    }
    if(okButton) {
        swalOptions.showConfirmButton = true;
    }
    Swal.fire(swalOptions);
}

// Add this function in your customers.js or common validation file
function validateMobileNumber(mobileValue, countryCode = '91') {
    if (!mobileValue || mobileValue.trim() === '') {
        return { isValid: true, message: '' };
    }
    
    // Remove all non-digit characters
    const cleanMobile = mobileValue.replace(/\D/g, '');
    
    // Remove leading zeros
    const normalizedMobile = cleanMobile.replace(/^0+/, '');
    
    // Country specific validation rules
    const countryRules = {
        '91': { // India
            regex: /^[6-9]\d{9}$/,
            message: 'Invalid Indian mobile number. Must be 10 digits starting with 6-9.'
        },
        '1': { // USA/Canada
            regex: /^\d{10}$/,
            message: 'Invalid US/Canada mobile number. Must be 10 digits.'
        },
        '44': { // UK
            regex: /^\d{10,11}$/,
            message: 'Invalid UK mobile number. Must be 10-11 digits.'
        },
        '61': { // Australia
            regex: /^\d{9}$/,
            message: 'Invalid Australian mobile number. Must be 9 digits.'
        },
        '971': { // UAE
            regex: /^\d{9}$/,
            message: 'Invalid UAE mobile number. Must be 9 digits.'
        }
    };
    
    // Get rule for country or use default
    const rule = countryRules[countryCode] || { 
        regex: /^\d{5,15}$/,
        message: 'Invalid mobile number for selected country. Must be 5-15 digits.'
    };
    
    const isValid = rule.regex.test(normalizedMobile);
    
    return {
        isValid: isValid,
        message: isValid ? '' : rule.message
    };
}

function validatePANNumber(panValue) {
    if (!panValue || panValue.trim() === '') {
        return { isValid: true, message: '' };
    }
    
    const cleanPAN = panValue.trim().toUpperCase();
    
    // PAN format: ABCDE1234F (5 letters, 4 digits, 1 letter)
    const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
    const isValid = panRegex.test(cleanPAN);
    
    return {
        isValid: isValid,
        message: isValid ? '' : 'Invalid PAN number. Format must be: ABCDE1234F (5 letters, 4 digits, 1 letter).'
    };
}

function validateGSTIN(gstinValue) {
    if (!gstinValue || gstinValue.trim() === '') {
        return { isValid: true, message: '' };
    }
    
    const cleanGSTIN = gstinValue.trim().toUpperCase();
    
    // Check length
    if (cleanGSTIN.length !== 15) {
        return {
            isValid: false,
            message: 'GSTIN must be exactly 15 characters long.'
        };
    }
    
    // GSTIN format: 22AAAAA0000A1Z5
    const gstinRegex = /^\d{2}[A-Z]{5}\d{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
    const isValid = gstinRegex.test(cleanGSTIN);
    
    if (!isValid) {
        return {
            isValid: false,
            message: 'Invalid GSTIN format. Must be: 22AAAAA0000A1Z5 (15 characters with valid state code and PAN).'
        };
    }
    
    // Validate state code (01-37)
    const stateCode = cleanGSTIN.substring(0, 2);
    const stateCodeInt = parseInt(stateCode, 10);
    if (stateCodeInt < 1 || stateCodeInt > 37) {
        return {
            isValid: false,
            message: 'Invalid state code in GSTIN. State code must be between 01 and 37.'
        };
    }
    
    // Validate PAN part (first 10 chars after state code)
    const panPart = cleanGSTIN.substring(2, 12);
    const panValidation = validatePANNumber(panPart);
    if (!panValidation.isValid) {
        return {
            isValid: false,
            message: 'Invalid PAN number in GSTIN. ' + panValidation.message
        };
    }
    
    return {
        isValid: true,
        message: ''
    };
}

// ── Toast Notification ───────────────────────────────────────────────────
// Usage: showToastNotification('Your message here', 'success' | 'error' | 'info')
function showToastNotification(message, type) {
    var _id    = 'r2k-toast-' + Date.now();
    var _color = type === 'success' ? '#198754' : (type === 'error' ? '#dc3545' : '#0d6efd');
    var _icon  = type === 'success' ? 'ph ph-check-circle' : (type === 'error' ? 'ph ph-x-circle' : 'ph ph-info');
    var _html  =
        '<div id="' + _id + '" class="r2k-toast-notify" style="border-left-color:' + _color + ';">' +
            '<i class="' + _icon + ' r2k-toast-icon" style="color:' + _color + ';"></i>' +
            '<span class="r2k-toast-msg">' + message + '</span>' +
            '<button class="r2k-toast-close" onclick="$(this).closest(\'.r2k-toast-notify\').remove()">&times;</button>' +
            '<div class="r2k-toast-bar" style="background:' + _color + ';"></div>' +
        '</div>';
    if (!$('#r2k-toast-wrap').length) {
        $('body').append('<div id="r2k-toast-wrap"></div>');
    }
    $('#r2k-toast-wrap').append(_html);
    var $el = $('#' + _id);
    setTimeout(function() { $el.addClass('r2k-toast-show'); }, 10);
    setTimeout(function() {
        $el.removeClass('r2k-toast-show');
        setTimeout(function() { $el.remove(); }, 350);
    }, 2500);
}

// Persistent variant — same design as showToastNotification but no auto-close.
// Pass filled=true for a solid coloured background (e.g. below-purchase warning).
// Close button is the only way to dismiss. Message supports HTML.
function showPersistentToast(message, type, filled) {
    var _id    = 'r2k-toast-' + Date.now();
    var _color = type === 'success' ? '#198754' : (type === 'error' ? '#dc3545' : '#0d6efd');
    var _icon  = type === 'success' ? 'ph ph-check-circle' : (type === 'error' ? 'ph ph-x-circle' : 'ph ph-info');
    var _cls   = 'r2k-toast-notify' + (filled ? ' r2k-toast-filled' : '');
    var _style = filled ? 'background:' + _color + ';' : 'border-left-color:' + _color + ';';
    var _iconStyle = filled ? '' : 'color:' + _color + ';';
    var _html  =
        '<div id="' + _id + '" class="' + _cls + '" style="' + _style + '">' +
            '<i class="' + _icon + ' r2k-toast-icon"' + (_iconStyle ? ' style="' + _iconStyle + '"' : '') + '></i>' +
            '<span class="r2k-toast-msg">' + message + '</span>' +
            '<button class="r2k-toast-close" onclick="$(this).closest(\'.r2k-toast-notify\').remove()">&times;</button>' +
        '</div>';
    if (!$('#r2k-toast-wrap').length) {
        $('body').append('<div id="r2k-toast-wrap"></div>');
    }
    $('#r2k-toast-wrap').append(_html);
    setTimeout(function() { $('#' + _id).addClass('r2k-toast-show'); }, 10);
}

// ── Copy Mobile Number ────────────────────────────────────────────────────
// Usage: add class="copy-mobile" and data-mobile="number" to any element.
// Tooltip text "Click to copy mobile number" is set via data-bs-title.
// Works globally across all pages.

function copyMobileNumber(mobile) {
    if (!mobile) return;
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(mobile).then(function () {
            showToastNotification(t('toast_mobile_copied', 'Mobile number copied!'), 'success');
        });
    } else {
        var $tmp = $('<input>').val(mobile).appendTo('body').select();
        document.execCommand('copy');
        $tmp.remove();
        showToastNotification('Mobile number copied!', 'success');
    }
}

// Click handler — works on dynamically rendered rows (AJAX pagination)
$(document).on('click', '.copy-mobile', function () {
    copyMobileNumber($(this).data('mobile'));
});

// Tooltip init for dynamically rendered .copy-mobile elements
$(document).on('mouseenter', '.copy-mobile', function () {
    if (!bootstrap.Tooltip.getInstance(this)) {
        new bootstrap.Tooltip(this, { trigger: 'hover' });
        $(this).tooltip('show');
    }
});


function initializeTooltips() {

    // Remove old tooltip instances (important for AJAX pages)
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {

        let existingTooltip = bootstrap.Tooltip.getInstance(element);

        if (existingTooltip) {
            existingTooltip.dispose();
        }

        new bootstrap.Tooltip(element, {
            container: 'body',
            trigger: 'hover'
        });

    });
}

/* ══════════════════════════════════════════════════════════════════
   ApexHeader — User dropdown + Quick Access modal (Ctrl+K)
   Encapsulates all apex page-header behaviour; loaded once via default.js.
   ══════════════════════════════════════════════════════════════════ */
var ApexHeader = (function ($) {
    'use strict';

    // Per-section color palette (cycles if there are more sections than entries)
    var _pal = [
        { c: '#696cff', bg: 'rgba(105,108,255,.10)' },
        { c: '#3b82f6', bg: 'rgba(59,130,246,.10)'  },
        { c: '#10b981', bg: 'rgba(16,185,129,.10)'  },
        { c: '#f97316', bg: 'rgba(249,115,22,.10)'  },
        { c: '#8b5cf6', bg: 'rgba(139,92,246,.10)'  },
        { c: '#f59e0b', bg: 'rgba(245,158,11,.10)'  },
        { c: '#14b8a6', bg: 'rgba(20,184,166,.10)'  },
        { c: '#ef4444', bg: 'rgba(239,68,68,.10)'   },
        { c: '#ec4899', bg: 'rgba(236,72,153,.10)'  },
        { c: '#0ea5e9', bg: 'rgba(14,165,233,.10)'  },
    ];

    function _setUserDropdown(open) {
        $('#apexUserDropdown').toggleClass('open', open);
        $('#apexUserBtn .apex-user-caret')
            .toggleClass('ph-caret-up',   open)
            .toggleClass('ph-caret-down', !open);
    }

    function _buildQAContent() {
        var data = (typeof window._APEX_QA_DATA !== 'undefined') ? window._APEX_QA_DATA : [];
        var $body = $('#apexQABody');
        if (!$body.length) return;
        if (!data || !data.length) {
            $body.html('<div class="r2k-qs-empty"><i class="ph ph-grid-four"></i><p>No modules available.</p></div>');
            return;
        }
        var html = '';
        for (var i = 0; i < data.length; i++) {
            var sec  = data[i];
            var pal  = _pal[i % _pal.length];
            var mods = sec.modules || [];
            if (!mods.length) continue;
            var secIcon = sec.icon || 'ph ph-grid-four';
            html += '<div class="r2k-qs-section" data-section-idx="' + i + '" style="--qs-clr:' + pal.c + ';--qs-clr-bg:' + pal.bg + ';">';
            html +=   '<div class="r2k-qs-section-head">';
            html +=     '<div class="r2k-qs-section-icon"><i class="' + _esc(secIcon) + '"></i></div>';
            html +=     '<div class="r2k-qs-section-name">' + _esc(sec.name) + '</div>';
            html +=     '<div class="r2k-qs-section-badge">' + mods.length + '</div>';
            html +=   '</div>';
            html +=   '<div class="r2k-qs-grid">';
            for (var j = 0; j < mods.length; j++) {
                var mod  = mods[j];
                var icon = mod.icon || 'ph ph-file';
                html += '<a href="' + _esc(mod.url) + '" class="r2k-qs-item" data-name="' + _esc(mod.name.toLowerCase()) + '">';
                html +=   '<div class="r2k-qs-item-icon"><i class="' + _esc(icon) + '"></i></div>';
                html +=   '<div class="r2k-qs-item-name">' + _esc(mod.name) + '</div>';
                html += '</a>';
            }
            html +=   '</div>';
            html += '</div>';
        }
        $body.html(html || '<div class="r2k-qs-empty"><i class="ph ph-magnifying-glass"></i><p>No modules found.</p></div>');
    }

    function _filterQA(q) {
        var term = (q || '').toLowerCase().trim();
        var $body = $('#apexQABody');
        if (!$body.length) return;

        if (!term) {
            $body.find('.r2k-qs-section').show();
            $body.find('.r2k-qs-item').show();
            $body.find('.r2k-qs-empty-search').remove();
            return;
        }

        var anyVisible = false;
        $body.find('.r2k-qs-section').each(function () {
            var $sec       = $(this);
            var secName    = $sec.find('.r2k-qs-section-name').text().toLowerCase();
            var secMatch   = secName.indexOf(term) !== -1;
            var anyItemVis = false;

            $sec.find('.r2k-qs-item').each(function () {
                var $item     = $(this);
                var itemMatch = $item.data('name').indexOf(term) !== -1;
                $item.toggle(secMatch || itemMatch);
                if (secMatch || itemMatch) anyItemVis = true;
            });

            $sec.toggle(anyItemVis);
            if (anyItemVis) anyVisible = true;
        });

        $body.find('.r2k-qs-empty-search').remove();
        if (!anyVisible) {
            $body.append('<div class="r2k-qs-empty r2k-qs-empty-search"><i class="ph ph-magnifying-glass"></i><p>No results for &ldquo;' + _esc(q) + '&rdquo;</p></div>');
        }
    }

    function _openQA() {
        $('#apexQuickAccessModal').addClass('open');
        setTimeout(function () {
            var el = document.getElementById('apexQuickSearchInput');
            if (el) el.focus();
        }, 60);
    }

    function _closeQA() {
        $('#apexQuickAccessModal').removeClass('open');
        var $inp = $('#apexQuickSearchInput');
        $inp.val('');
        _filterQA('');
    }

    function init() {
        if (!$('#apexUserBtn').length && !$('#apexHeaderSearch').length) return;

        // Build Quick Access content from pre-loaded PHP data
        _buildQAContent();

        // ── User dropdown ────────────────────────────────────────────────
        $(document).on('click', '#apexUserBtn', function (e) {
            e.stopPropagation();
            _setUserDropdown(!$('#apexUserDropdown').hasClass('open'));
        });
        $(document).on('click.apexUserClose', function (e) {
            if (!$(e.target).closest('#apexUserWrap').length) {
                _setUserDropdown(false);
            }
        });

        // ── Quick Access: open ───────────────────────────────────────────
        $(document).on('click', '#apexHeaderSearch', _openQA);
        $(document).on('keydown.apexQA', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                _openQA();
            }
            if (e.key === 'Escape' && $('#apexQuickAccessModal').hasClass('open')) {
                _closeQA();
            }
        });

        // ── Quick Access: real-time search ──────────────────────────────
        $(document).on('input', '#apexQuickSearchInput', function () {
            _filterQA($(this).val());
        });

        // ── Quick Access: close ──────────────────────────────────────────
        $(document).on('click', '#apexQuickAccessClose', _closeQA);
        $(document).on('click', '#apexQuickAccessModal', function (e) {
            if ($(e.target).is('#apexQuickAccessModal')) _closeQA();
        });
    }

    return {
        init            : init,
        openQuickAccess : _openQA,
        closeQuickAccess: _closeQA
    };

}(jQuery));

// ── Auto-dropup for 3-dot actions menus ──────────────────────────────────
// When the dropdown would overflow the bottom of the viewport, flip it upward.
$(document).on('show.bs.dropdown', '.dropdown', function () {
    var $toggle = $(this).find('.trans-actions-btn');
    if (!$toggle.length) return;
    var $menu   = $(this).find('.dropdown-menu');
    var rect    = $toggle[0].getBoundingClientRect();
    var menuH   = $menu.outerHeight(true) || 260;
    var spaceBelow = window.innerHeight - rect.bottom;
    if (spaceBelow < menuH) {
        $(this).addClass('dropup');
    } else {
        $(this).removeClass('dropup');
    }
});

// ── r2k search bar — universal expand + clear icon ───────────────────────
// Expand on focus
$(document).on('focus', '.r2k-search-wrap input', function () {
    $(this).closest('.r2k-search-wrap').addClass('is-expanded');
});

// Shrink when blurred with empty value; keep expanded if text is present
$(document).on('blur', '.r2k-search-wrap input', function () {
    if (!$.trim($(this).val())) {
        $(this).closest('.r2k-search-wrap').removeClass('is-expanded');
    }
});

// Show/hide clear icon as user types; expand and highlight while typing
$(document).on('input', '.r2k-search-wrap input', function () {
    var hasVal = !!$.trim($(this).val());
    var $wrap  = $(this).closest('.r2k-search-wrap');
    $wrap.find('.r2k-clear').toggleClass('d-none', !hasVal);
    $wrap.toggleClass('is-expanded r2k-search-active', hasVal);
    if (!hasVal) $wrap.removeClass('r2k-search-active');
});

// Clear icon click:
//   - Pages that already have their own clear handler (icon has an id): only do
//     housekeeping (wipe value, hide icon, collapse) — the page's own click handler
//     already fires first and handles the data reload.
//   - Transaction list pages (icon has no id): no dedicated handler exists, so we
//     trigger 'input' here which fires each page's debounced search handler.
$(document).on('click', '.r2k-clear', function () {
    var $wrap    = $(this).closest('.r2k-search-wrap');
    var $input   = $wrap.find('input');
    var hasOwnId = !!$(this).attr('id'); // id means the page wires its own reload

    $input.val('');
    $wrap.find('.r2k-clear').addClass('d-none');
    $wrap.removeClass('is-expanded r2k-search-active');

    if (!hasOwnId) {
        // No page-specific clear handler — fire input to trigger the search reload
        $input.trigger('input');
    }
});

// ── Stats strip toggle ────────────────────────────────────────────────
$(function () {
    var $strip = $('.apex-stats-strip');
    if (!$strip.length) return;
    // Pages that opt out of the toggle keep stats always visible
    if ($strip.data('no-toggle')) return;

    var isOpen = (typeof R2K_STATS_DEFAULT_OPEN !== 'undefined') ? !!R2K_STATS_DEFAULT_OPEN : true;

    // Two-level wrap:
    //   .apex-stats-wrap  → position:relative anchor for the toggle buttons
    //     .apex-stats-outer → plain block div; THIS gets animated by jQuery
    //       .apex-stats-strip → always display:flex; never touched by jQuery
    // Animating a block div avoids the jQuery slideDown bug where it restores
    // display:flex elements as display:block, breaking the horizontal flex layout.
    $strip.wrap('<div class="apex-stats-outer"></div>');
    var $outer = $strip.parent('.apex-stats-outer');
    $outer.wrap('<div class="apex-stats-wrap"></div>');
    var $wrap = $outer.parent('.apex-stats-wrap');

    var $openBtn  = $('<button type="button" class="apex-stats-toggle" id="statsOpenToggle"  title="Show stats"><i class="ph ph-caret-down"></i></button>');
    var $closeBtn = $('<button type="button" class="apex-stats-toggle" id="statsCloseToggle" title="Hide stats"><i class="ph ph-caret-up"></i></button>');

    $('.apex-page-header').append($openBtn);
    $wrap.append($closeBtn);

    if (isOpen) {
        // Strip visible from server render — just wire the buttons
        $openBtn.hide();
        $closeBtn.show();
    } else {
        // Server-side CSS already hides the strip (no flash).
        // Restore strip to flex inline so it renders correctly inside the outer when later shown,
        // then hide the outer — both run synchronously before first paint.
        $strip.css('display', 'flex');
        $outer.hide();
        $openBtn.show();
        $closeBtn.hide();
    }

    // Animate the outer block wrapper — strip's display:flex is never changed
    $openBtn.on('click', function () {
        $openBtn.hide();
        $outer.slideDown(240, function () { $closeBtn.show(); });
    });

    $closeBtn.on('click', function () {
        $closeBtn.hide();
        $outer.slideUp(240, function () { $openBtn.show(); });
    });
});

// ── Language switcher dropdown ────────────────────────────────────────────────
$(function () {
    var $wrap = $('#apexLangWrap');
    var $btn  = $('#apexLangBtn');
    var $dd   = $('#apexLangDropdown');
    if (!$wrap.length) return;

    $btn.on('click', function (e) {
        e.stopPropagation();
        $wrap.toggleClass('open');
    });

    $(document).on('click.langdd', function (e) {
        if (!$wrap.is(e.target) && $wrap.has(e.target).length === 0) {
            $wrap.removeClass('open');
        }
    });

    $dd.on('click', '.apex-lang-option', function () {
        var lang = $(this).data('lang');
        $wrap.removeClass('open');
        if ($(this).hasClass('active')) return;

        applyLang(lang);
        showToastNotification(t('toast_lang_changed', 'Language has been changed successfully'), 'success');
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/users/updateLanguage',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { UILanguage: lang, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            complete: function () { ajaxLoading(1); }
        });
    });
});

// ── Branch Switcher (navbar) ─────────────────────────────────────────────────
$(document).on('click', '.nb-branch-item', function () {
    var uid  = parseInt($(this).data('branch-uid'), 10);
    var name = $(this).data('branch-name') || '';
    if (!uid || $(this).hasClass('active')) return;

    ajaxLoading(1);
    $.ajax({
        url    : global_services_url + 'api/branches/switchBranch',
        method : 'POST',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data  : { BranchUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
        success: function (res) {
            if (res.Error) {
                ajaxLoading(0);
                showToastNotification(res.Message || 'Failed to switch branch.', 'error');
                return;
            }
            showToastNotification(res.Message || ('Switched to ' + name), 'success');
            // Reload current page so all data reflects the new branch
            window.location.reload();
        },
        error: function () {
            ajaxLoading(0);
            showToastNotification('Failed to switch branch. Please try again.', 'error');
        }
    });
});

function loadCachedFilterData(cacheKey, fallbackUrl, useOrgKey) {

    function loadFromApi() {
        return $.getJSON(fallbackUrl).then(function (response) {
            if (response && !response.Error) {
                return response.Data || [];
            }

            return [];
        });
    }

    if (typeof UpstashService !== 'undefined' && UpstashService.isEnabled()) {
        return UpstashService
            .get(useOrgKey ? UpstashService.orgKey(cacheKey) : UpstashService.globalKey(cacheKey))
            .then(function (data) {
                if (Array.isArray(data) && data.length) {
                    return data;
                }

                return loadFromApi();
            })
            .catch(function () {
                return loadFromApi();
            });
    }

    return loadFromApi();
}

/* ── Unsaved-changes flag — read by the perms-update banner before auto-reload ─ */
window._hasUnsavedChanges = false;
$(document).on('input change', 'form input, form select, form textarea', function () {
    window._hasUnsavedChanges = true;
});
$(document).on('submit', 'form', function () {
    window._hasUnsavedChanges = false;
});

/* ── Tab Idle Reload ─────────────────────────────────────────────────────────
 * When the user returns to this tab after being away for more than 30 minutes,
 * reload the page so the server can redirect to /login if the session expired.
 * lastActiveTime is refreshed on any user interaction so genuine active sessions
 * are never disrupted mid-work.
 * ─────────────────────────────────────────────────────────────────────────── */
(function () {
    var IDLE_THRESHOLD_MS = 30 * 60 * 1000; /* 30 minutes */
    var lastActiveTime    = Date.now();

    /* Update timestamp on any meaningful user interaction */
    ['mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (evt) {
        document.addEventListener(evt, function () {
            lastActiveTime = Date.now();
        }, { passive: true, capture: true });
    });

    /* On tab return, check how long the user was away */
    document.addEventListener('visibilitychange', function () {
        if (document.hidden) return;
        var awayMs = Date.now() - lastActiveTime;
        if (awayMs >= IDLE_THRESHOLD_MS) {
            window.location.reload();
        }
    });
}());


/* â”€â”€ Login/auth alert dismissal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
 * Login-area pages do not load bootstrap.js, so the bootstrap
 * data-bs-dismiss="alert" behaviour would be dead there. This delegated
 * handler dismisses any .lr-alert-close alert with a short fade.
 * The step-1 login error container only hides (its ids are reused by the
 * login flow JS); plain flash alerts are removed from the DOM. */
$(function () {
    $(document).on('click', '.lr-alert-close', function () {
        var $alert = $(this).closest('.alert');
        if ($alert.closest('#lrStep1Error').length) {
            $('#lrStep1Error').fadeOut(140, function () {
                $('#lrStep1ErrorMsg').text('');
                $('#lrStep1ErrorSub').text('').hide();
                $('#lrResendWrap').hide();
                $('#lrRenewWrap').hide();
            });
            return;
        }
        $alert.fadeOut(140, function () { $(this).remove(); });
    });
});
