// -- Invoices list — module-specific JS --------------------------------------
// Shared utilities (loadTransactionList, debounce, initTooltips) are in common.js
// Date helpers (getDateRange, formatDate) are in /js/common/datefilter.js

// ── Select-all (Pattern 3) state ────────────────────────────────────────────
var _invSelectAllMode = false;
var _invTotalRecords  = 0;
var _invPageCount     = 0;
var _invReqSeq        = 0;

/** @returns {void} */
function _invUpdateSelectAllBanner() {
    updateTransSelectAllBanner(_invSelectAllMode, _invTotalRecords, _invPageCount, 'inv', 'invoices');
}
/** @returns {void} */
function _invClearSelectAll() {
    _invSelectAllMode = false;
    clearTransSelectAllDom('inv');
}
/** @returns {void} */
function deleteMultipleInvoices() {
    deleteMultipleTrans(103, _invSelectAllMode, _invClearSelectAll, function () {
        getInvoicesDetails(PageNo, RowLimit, Filter);
    });
}

/**
 * @param {string} name
 * @returns {string}
 */
function _invPartyInitials(name) {
    if (!name) return '?';
    var parts = name.trim().split(/\s+/);
    return parts.length >= 2
        ? (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
        : name.slice(0, 2).toUpperCase();
}

/**
 * @param {*} s
 * @returns {string}
 */
function _invEsc(s) {
    return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}


/**
 * @param {Array}  rows
 * @param {number} offset
 * @returns {string}
 */
function _buildInvHtml(rows, offset) {
    if (!rows || !rows.length) {
        return '<tr class="r2k-empty-row"><td colspan="9">' +
            '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
            '<div class="r2k-empty-icon icon-primary"><i class="ph ph-receipt"></i></div>' +
            '<div class="r2k-empty-title">No invoices created yet</div>' +
            '<div class="r2k-empty-sub">Create your first invoice to start billing customers and tracking sales.</div>' +
            '<a href="/invoices/create" class="btn btn-primary px-4"><i class="ph ph-plus me-1"></i> Create Invoice</a>' +
            '</div></div></td></tr>';
    }

    var showSerial = (typeof JwtData !== 'undefined') && JwtData.GenSettings && JwtData.GenSettings.SerialNoDisplay == 1;
    var cur        = (typeof JwtData !== 'undefined') && JwtData.GenSettings ? (JwtData.GenSettings.CurrenySymbol || '₹') : '₹';
    var dec        = (typeof JwtData !== 'undefined') && JwtData.GenSettings ? (parseInt(JwtData.GenSettings.DecimalPoints, 10) || 2) : 2;
    var invModUID  = 103;
    var html       = '';

    $.each(rows, function (i, r) {
        var serial      = offset + i + 1;
        var status      = r.Status || 'Draft';
        var isDraft     = status === 'Draft';
        var isCancelled = status === 'Cancelled';

        var netAmt     = parseFloat(r.NetAmount  || 0);
        var paidAmt    = parseFloat(r.PaidAmount || 0);
        var pendingAmt = Math.max(0, Math.round((netAmt - paidAmt) * 100) / 100);
        var showPending = !isDraft && pendingAmt > 0 && !isCancelled && status !== 'Paid' && status !== 'Rejected';

        /* Payment status badge */
        var payBadge = '';
        if (!isDraft) {
            if (paidAmt <= 0) {
                payBadge = '<span class="badge bg-label-warning" style="font-size:var(--r2k-text-xs);">Pending</span>';
            } else if (pendingAmt <= 0.01) {
                payBadge = '<span class="badge bg-label-success" style="font-size:var(--r2k-text-xs);">Paid</span>';
            } else {
                payBadge = '<span class="badge bg-label-info" style="font-size:var(--r2k-text-xs);">Partially Paid</span>';
            }
        }

        var transDateFmt   = r.TransDate ? formatDateDisplay(r.TransDate) : '';
        var upd = r2kFormatDateTime(r.UpdatedOn || '');
        var updatedBy      = r.UpdatedBy || '—';

        var partyName  = r.PartyName    || '';
        var mobile     = r.MobileNumber || '';
        var cc         = r.CountryCode  || '';
        var email      = r.EmailAddress || '';
        var area       = r.PartyArea    || '';
        var waNum      = mobile ? (cc || '91').replace(/[^0-9]/g, '') + mobile.replace(/[^0-9]/g, '') : '';
        var initials   = _invPartyInitials(partyName);
        var hasAttach  = parseInt(r.AttachmentCount || 0, 10) > 0;
        var createdBy  = r.CreatedBy || '';

        /* Payment mode */
        var payCount     = parseInt(r.PaymentCount || 0, 10);
        var payModes     = payCount > 0 && r.PaymentModes ? r.PaymentModes.split(',') : [];
        var firstMode    = payModes.length ? payModes[0].trim() : '';
        var extraCnt     = Math.max(0, payCount - 1);
        var payBankName  = _invEsc((r.PayBankName || '').trim());
        var payAccNum    = _invEsc((r.PayAccountNumber || '').trim());
        var isCashOnly   = payCount > 0 && !payBankName;
        var isCnMode     = firstMode === 'Credit Note';
        var hasPayAttach = parseInt(r.PaymentAttachmentCount || 0, 10) > 0;

        /* Dependency flags for cancel/delete */
        var advIn  = parseInt(r.HasAdvanceIn     || 0, 10);
        var advOut = parseInt(r.HasAdvanceOut    || 0, 10);
        var oaIn   = parseInt(r.HasOnAccountIn   || 0, 10);
        var cnIn   = parseInt(r.HasCreditNoteIn  || 0, 10);
        var srIn   = parseInt(r.HasSalesReturn   || 0, 10);

        html += '<tr>';

        /* Checkbox */
        html += '<td style="width:36px"><div class="form-check mb-0">' +
            '<input class="form-check-input table-chkbox invCheck" type="checkbox" value="' + parseInt(r.TransUID, 10) + '">' +
            '</div></td>';

        /* Serial */
        html += '<td class="' + (showSerial ? '' : 'd-none') + ' table-serialno" style="width:44px">' +
            '<span class="text-muted" style="font-size:var(--r2k-text-78);">' + serial + '</span></td>';

        /* Bill Number */
        html += '<td>';
        if (isDraft || !r.UniqueNumber) {
            html += '<span class="trans-doc-draft"><i class="ph ph-note-pencil me-1" style="font-size:var(--r2k-text-md);"></i>Draft</span>';
            if (transDateFmt) { html += '<div class="text-muted" style="font-size:var(--r2k-text-sm);">' + _invEsc(transDateFmt) + '</div>'; }
        } else {
            html += '<a href="javascript:void(0)" class="trans-doc-number viewTransaction"' +
                ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                ' data-module="' + invModUID + '"' +
                ' data-type="invoice"' +
                ' data-number="' + _invEsc(r.UniqueNumber) + '"' +
                ' data-date="' + _invEsc(r.TransDate || '') + '"' +
                ' data-status="' + _invEsc(status) + '">' +
                _invEsc(r.UniqueNumber) + '</a>';
            html += '<div class="d-flex align-items-center gap-2 mt-1">';
            html += '<div class="text-muted" style="font-size:var(--r2k-text-sm);">' + _invEsc(transDateFmt) + '</div>';
            if (hasAttach) {
                html += '<button type="button" class="btn btn-link p-0 transAttachBtn"' +
                    ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                    ' data-num="' + _invEsc(r.UniqueNumber || '') + '"' +
                    ' data-url="/transactions/getAttachments"' +
                    ' data-module-uid="' + invModUID + '"' +
                    ' title="' + parseInt(r.AttachmentCount, 10) + ' attachment(s)"' +
                    ' style="line-height:1;color:#0d6efd;">' +
                    '<i class="ph ph-paperclip"></i></button>';
            }
            html += '</div>';
            if (createdBy) {
                html += '<div style="font-size:var(--r2k-text-xs);color:#bbb;">by ' + _invEsc(createdBy) + '</div>';
            }
        }
        html += '</td>';

        /* Amount */
        html += '<td>';
        if (isDraft && netAmt === 0) {
            html += '<span class="text-muted">—</span>';
        } else {
            html += '<div class="trans-amount-main">' + _invEsc(cur + ' ' + netAmt.toFixed(dec)) + '</div>';
            if (showPending) {
                html += '<div style="font-size:var(--r2k-text-xs);color:#d33;font-weight:500;">Bal ' + _invEsc(cur + ' ' + pendingAmt.toFixed(dec)) + '</div>';
            }
        }
        html += '</td>';

        /* Payment Status */
        html += '<td>' + payBadge;
        if (showPending) {
            var daysPending = Math.floor((Date.now() - new Date(r.TransDate).getTime()) / 86400000);
            html += '<div style="font-size:var(--r2k-text-xs);color:#e67e22;font-weight:600;margin-top:3px;"><i class="ph ph-clock-countdown" style="font-size:var(--r2k-text-sm);"></i> since ' + daysPending + ' day' + (daysPending !== 1 ? 's' : '') + '</div>';
            if (r.ValidityDate) {
                html += '<div style="font-size:var(--r2k-text-xs);color:#6c757d;margin-top:1px;">Due: ' + _invEsc(formatDateDisplay(r.ValidityDate)) + '</div>';
            }
        }
        html += '</td>';

        /* Payment Mode */
        html += '<td>';
        if (payCount > 0 && firstMode) {
            var modeBadge = isCnMode ? 'bg-label-success' : 'bg-label-primary';
            var modeIcon  = isCnMode ? 'ph ph-receipt'       : 'ph ph-credit-card';
            html += '<div class="pay-mode-cell' + (payCount > 1 ? ' pay-mode-clickable' : '') + '"' +
                (payCount > 1 ? ' data-trans-uid="' + parseInt(r.TransUID, 10) + '" data-trans-num="' + _invEsc(r.UniqueNumber || '') + '" style="cursor:pointer;"' : '') + '>';
            html += '<div class="d-flex align-items-center gap-1 flex-wrap">';
            html += '<span class="badge ' + modeBadge + '" style="font-size:var(--r2k-text-xs);"><i class="' + modeIcon + ' me-1"></i>' + _invEsc(firstMode) + '</span>';
            if (extraCnt > 0) {
                html += '<span class="badge bg-label-secondary" style="font-size:var(--r2k-text-xs);">+' + extraCnt + '</span>';
            }
            if (hasPayAttach) {
                html += '<button type="button" class="btn btn-link p-0 transPayAttachBtn"' +
                    ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                    ' data-num="' + _invEsc(r.UniqueNumber || '') + '"' +
                    ' data-url="' + global_services_url + 'api/invoices/getPaymentAttachments"' +
                    ' title="' + parseInt(r.PaymentAttachmentCount, 10) + ' payment attachment(s)"' +
                    ' style="line-height:1;color:#0d6efd;"><i class="ph ph-paperclip"></i></button>';
            }
            html += '</div>';
            if (!isCashOnly && (payBankName || payAccNum)) {
                html += '<div style="font-size:var(--r2k-text-xs);color:#6c757d;margin-top:3px;line-height:1.4;">';
                if (payBankName) { html += '<div><i class="ph ph-buildings me-1" style="font-size:var(--r2k-text-70);"></i>' + payBankName + '</div>'; }
                if (payAccNum)   { html += '<div style="font-family:monospace;letter-spacing:.03em;">' + payAccNum + '</div>'; }
                html += '</div>';
            }
            html += '</div>';
        } else {
            html += '<span class="text-muted" style="font-size:var(--r2k-text-78);">—</span>';
        }
        html += '</td>';

        /* Customer */
        html += '<td class="inv-party-td"><div class="d-flex align-items-center gap-2">';
        html += '<div class="trans-party-avatar" style="background:var(--r2k-avatar-bg);color:var(--r2k-avatar-fg);width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:600;flex-shrink:0;">' + _invEsc(initials) + '</div>';
        html += '<div><div class="trans-party-name">' + _invEsc(partyName) + '</div>';
        if (area)   { html += '<div style="font-size:var(--r2k-text-70);color:#888;margin-top:1px;"><i class="ph ph-map-pin" style="font-size:var(--r2k-text-sm);"></i> ' + _invEsc(area) + '</div>'; }
        if (mobile) { html += '<div class="trans-party-mobile" style="font-size:var(--r2k-text-sm);color:#666;margin-top:1px;">' + (cc ? _invEsc(cc) + ' ' : '') + _invEsc(mobile) + '</div>'; }
        html += '</div></div>';
        if (mobile || email) {
            html += '<div class="inv-contact-icons">';
            if (mobile) {
                html += '<a href="javascript:void(0)" class="wa inv-wa-link"' +
                    ' data-wa-url="https://wa.me/' + waNum + '"' +
                    ' data-bs-toggle="tooltip" data-bs-trigger="hover" title="WhatsApp">' +
                    '<i class="ph ph-whatsapp-logo"></i></a>';
                html += '<button class="comm-send-single sms d-none"' +
                    ' data-commtype="SMS" data-recipienttype="Customer"' +
                    ' data-uid="' + parseInt(r.PartyUID, 10) + '"' +
                    ' data-name="' + _invEsc(partyName) + '"' +
                    ' data-mobile="' + _invEsc(mobile) + '"' +
                    ' data-email="' + _invEsc(email) + '"' +
                    ' data-module-uid="' + invModUID + '"' +
                    ' data-bs-toggle="tooltip" data-bs-trigger="hover" title="Send SMS">' +
                    '<i class="ph ph-chat-dots"></i></button>';
            }
            if (email) {
                html += '<button class="comm-send-single em"' +
                    ' data-commtype="Email" data-recipienttype="Customer"' +
                    ' data-uid="' + parseInt(r.PartyUID, 10) + '"' +
                    ' data-trans-uid="' + parseInt(r.TransUID, 10) + '"' +
                    ' data-name="' + _invEsc(partyName) + '"' +
                    ' data-mobile="' + _invEsc(mobile) + '"' +
                    ' data-email="' + _invEsc(email) + '"' +
                    ' data-module-uid="' + invModUID + '"' +
                    ' data-bs-toggle="tooltip" data-bs-trigger="hover" title="Send Email">' +
                    '<i class="ph ph-envelope"></i></button>';
            }
            html += '</div>';
        }
        html += '</td>';

        /* Last Updated */
        html += '<td><div class="r2k-col-date">' + _invEsc(upd.formatted) + '</div>';
        if (upd.ago) { html += '<div class="r2k-col-date-ago">' + _invEsc(upd.ago) + '</div>'; }
        html += '<div class="text-muted r2k-col-date-by">by ' + _invEsc(updatedBy) + '</div></td>';

        /* Actions */
        html += '<td style="width:110px"><div class="d-flex align-items-center justify-content-center gap-1">';

        if (showPending) {
            html += '<button type="button" class="btn inv-pay-quick-btn invReceivePayment"' +
                ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                ' data-num="' + _invEsc(r.UniqueNumber || '') + '"' +
                ' data-date="' + _invEsc(transDateFmt) + '"' +
                ' data-party="' + _invEsc(partyName) + '"' +
                ' data-party-uid="' + parseInt(r.PartyUID, 10) + '"' +
                ' data-total="' + netAmt + '"' +
                ' data-paid="' + paidAmt + '"' +
                ' data-pending="' + pendingAmt + '"' +
                ' data-bs-toggle="tooltip" data-bs-trigger="hover"' +
                ' title="Record Payment — ' + _invEsc(cur + ' ' + pendingAmt.toFixed(dec)) + ' pending">' +
                _invEsc(cur) + '</button>';
        }

        html += '<a class="btn btn-icon btn-sm text-warning inv-row-action" href="/invoices/' + _invEsc(r.TransToken || '') + '/edit"' +
            ' data-bs-toggle="tooltip" data-bs-trigger="hover" title="Edit"><i class="ph ph-note-pencil"></i></a>';

        html += '<div class="dropdown"><button class="trans-actions-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">' +
            '<i class="ph ph-dots-three-vertical fs-5"></i></button>' +
            '<ul class="dropdown-menu dropdown-menu-end r2k-action-menu">';

        if (showPending) {
            html += '<li><button class="dropdown-item invReceivePayment"' +
                ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                ' data-num="' + _invEsc(r.UniqueNumber || '') + '"' +
                ' data-date="' + _invEsc(transDateFmt) + '"' +
                ' data-party="' + _invEsc(partyName) + '"' +
                ' data-party-uid="' + parseInt(r.PartyUID, 10) + '"' +
                ' data-total="' + netAmt + '"' +
                ' data-paid="' + paidAmt + '"' +
                ' data-pending="' + pendingAmt + '">' +
                '<i class="ph ph-hand-coins me-2 text-success"></i>Receive Payment</button></li>';
            html += '<li><hr class="dropdown-divider my-1"></li>';
        }

        if (!isDraft) {
            html += '<li><button class="dropdown-item a4PrintTransaction" data-uid="' + parseInt(r.TransUID, 10) + '" data-module="' + invModUID + '"><i class="ph ph-printer me-2 text-primary"></i>Print / Download</button></li>';
            html += '<li><button class="dropdown-item downloadPdfTransaction" data-uid="' + parseInt(r.TransUID, 10) + '" data-module="' + invModUID + '"><i class="ph ph-download me-2 text-primary"></i>Download PDF</button></li>';
            html += '<li><button class="dropdown-item thermalPrintTransaction" data-uid="' + parseInt(r.TransUID, 10) + '" data-module="' + invModUID + '"><i class="ph ph-receipt me-2 text-dark"></i>Thermal Print</button></li>';
        }

        if (!isDraft && (mobile || email)) {
            html += '<li><hr class="dropdown-divider my-1"></li>';
            if (mobile) {
                html += '<li><a class="dropdown-item inv-wa-link" href="javascript:void(0)" data-wa-url="https://wa.me/' + waNum + '" style="color:#25d366;"><i class="ph ph-whatsapp-logo me-2"></i>Share via WhatsApp</a></li>';
                html += '<li class="d-none"><button class="dropdown-item comm-send-single" data-commtype="SMS" data-recipienttype="Customer"' +
                    ' data-uid="' + parseInt(r.PartyUID, 10) + '" data-name="' + _invEsc(partyName) + '"' +
                    ' data-mobile="' + _invEsc(mobile) + '" data-email="' + _invEsc(email) + '"' +
                    ' data-module-uid="' + invModUID + '" style="color:#0097a7;"><i class="ph ph-chat-dots me-2"></i>Send SMS</button></li>';
            }
            if (email) {
                html += '<li><button class="dropdown-item comm-send-single" data-commtype="Email" data-recipienttype="Customer"' +
                    ' data-uid="' + parseInt(r.PartyUID, 10) + '" data-trans-uid="' + parseInt(r.TransUID, 10) + '"' +
                    ' data-name="' + _invEsc(partyName) + '" data-mobile="' + _invEsc(mobile) + '" data-email="' + _invEsc(email) + '"' +
                    ' data-module-uid="' + invModUID + '" style="color:#1565c0;"><i class="ph ph-envelope me-2"></i>Send Email</button></li>';
                if (showPending) {
                    html += '<li><button class="dropdown-item inv-send-reminder"' +
                        ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                        ' data-email="' + _invEsc(email) + '"' +
                        ' data-name="' + _invEsc(partyName) + '">' +
                        '<i class="ph ph-bell-ringing me-2 text-primary"></i>Send Reminder</button></li>';
                }
            }
        }

        if (!isCancelled) {
            if (!isDraft) { html += '<li><hr class="dropdown-divider my-1"></li>'; }
            html += '<li><button class="dropdown-item text-warning cancelInvoice"' +
                ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                ' data-num="' + _invEsc(r.UniqueNumber || 'Draft') + '"' +
                ' data-paid="' + paidAmt + '"' +
                ' data-advance-in="' + advIn + '"' +
                ' data-advance-out="' + advOut + '"' +
                ' data-onaccount-in="' + oaIn + '"' +
                ' data-creditnote-in="' + cnIn + '"' +
                ' data-sales-return="' + srIn + '">' +
                '<i class="ph ph-x-circle me-2"></i>Cancel Invoice</button></li>';
            html += '<li><button class="dropdown-item text-danger deleteInvoice"' +
                ' data-uid="' + parseInt(r.TransUID, 10) + '"' +
                ' data-num="' + _invEsc(r.UniqueNumber || 'Draft') + '"' +
                ' data-advance-in="' + advIn + '"' +
                ' data-advance-out="' + advOut + '"' +
                ' data-onaccount-in="' + oaIn + '"' +
                ' data-creditnote-in="' + cnIn + '"' +
                ' data-sales-return="' + srIn + '">' +
                '<i class="ph ph-trash me-2"></i>Delete</button></li>';
        }

        html += '</ul></div></div></td>';
        html += '</tr>';
    });

    return html;
}

// -- Send Reminder (manual) --------------------------------------------------
$(document).on('click', '.inv-send-reminder', function () {
    var transUID = parseInt($(this).data('uid'), 10);
    var email    = String($(this).data('email') || '');
    var name     = String($(this).data('name')  || '');
    if (typeof openSendReminderModal === 'function') {
        openSendReminderModal(transUID, email, name);
    }
});

// -- WhatsApp link handler ---------------------------------------------------
$(document).on('click', '.inv-wa-link', function (e) {
    e.preventDefault();
    var url = $(this).data('wa-url');
    if (url) window.open(url, '_blank');
});

// -- Register smart PDF attach alert when comm modal opens in Email tab -------
$(document).on('comm:switchedToEmail', function (e, moduleUID, recordUID) {
    if (moduleUID !== 103 || !recordUID) return;
    if (typeof _setupCommPdfAlert !== 'function') return;

    var rowData   = (typeof _commRowData !== 'undefined') ? _commRowData : null;
    var docNumber = rowData ? (rowData.docNumber || '') : '';
    var filename  = (docNumber || 'invoice').replace(/[^A-Za-z0-9_.\-]/g, '_') + '.pdf';

    _setupCommPdfAlert(docNumber, function (onSuccess) {
        $.ajax({
            url    : global_services_url + 'api/invoices/getInvoicePdfBase64',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: JwtData.Org.OrgUID, TransUID: recordUID, PaperSize: 'A4' },
            success: function (resp) {
                if (resp.Error || !resp.Base64) { onSuccess(null); return; }
                try {
                    var binary = atob(resp.Base64);
                    var bytes  = new Uint8Array(binary.length);
                    for (var i = 0; i < binary.length; i++) { bytes[i] = binary.charCodeAt(i); }
                    var blob = new Blob([bytes], { type: 'application/pdf' });
                    onSuccess(new File([blob], resp.Filename || filename, { type: 'application/pdf' }));
                } catch (ex) {
                    onSuccess(null);
                }
            },
            error: function () { onSuccess(null); }
        });
    });
});

/**
 * @param {number}   [pageNo]
 * @param {number}   [rowLimit]
 * @param {Object}   [filter]
 * @param {Function} [afterLoad]
 * @returns {void}
 */
function getInvoicesDetails(pageNo, rowLimit, filter, afterLoad) {
    pageNo   = pageNo   || PageNo;
    rowLimit = rowLimit || RowLimit;
    filter   = filter   || Filter;

    var reqSeq = ++_invReqSeq;

    $('#invTbody').html(
        '<tr><td colspan="9" class="text-center py-4">' +
        '<span class="spinner-border spinner-border-sm text-primary" role="status"></span>' +
        '</td></tr>'
    );
    $('#invPagination').addClass('r2k-pag-hidden').empty();
    $('.inv-status-tab .trans-tab-count').text('').addClass('d-none');

    ajaxLoading(0);
    $.ajax({
        url    : global_services_url + 'api/transactions/getPageDetails/103/' + pageNo,
        method : 'GET',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : {
            orgId    : parseInt(JwtData.Org.OrgUID, 10),
            branchId : parseInt(JwtData.Org.BranchUID, 10) || 1,
            RowLimit : rowLimit,
            PageNo   : pageNo,
            Filter   : filter,
        },
        success: function (resp) {
            if (reqSeq !== _invReqSeq) return;
            ajaxLoading(1);
            if (resp.Error) {
                $('#invTbody').html('');
                $('#invPagination').html('<div class="alert alert-danger m-2"><strong>' + (resp.Message || 'Failed to load invoices.') + '</strong></div>').removeClass('r2k-pag-hidden');
                return;
            }

            var rows   = resp.Data       || [];
            var total  = parseInt(resp.TotalCount || 0, 10);
            var pg     = parseInt(resp.PageNo     || pageNo,   10);
            var rl     = parseInt(resp.RowLimit   || rowLimit, 10);
            var offset = (pg - 1) * rl;

            $('#invTbody').html(_buildInvHtml(rows, offset));

            var $activeBadge = $('.inv-status-tab.active .trans-tab-count');
            if (total > 0) { $activeBadge.text(total).removeClass('d-none'); }
            else           { $activeBadge.text('').addClass('d-none'); }

            var pagHtml = generatePagination(total, pg, rl);
            if (pagHtml) { $('#invPagination').html(pagHtml).removeClass('r2k-pag-hidden'); }
            else         { $('#invPagination').addClass('r2k-pag-hidden').empty(); }

            if (resp.SummaryStats && typeof updateSummaryStats === 'function') { updateSummaryStats(resp.SummaryStats); }

            _invTotalRecords = total;
            _invPageCount    = $('#invTbody .invCheck').length;
            _invUpdateSelectAllBanner();
            initTooltips();
            $(window).trigger('scroll');
            if (typeof afterLoad === 'function') afterLoad(resp);
        },
        error: function () {
            if (reqSeq !== _invReqSeq) return;
            ajaxLoading(1);
            $('#invPagination').html('<div class="alert alert-danger m-2">Failed to load invoices.</div>').removeClass('r2k-pag-hidden');
        },
    });
}

// ── Payment Details Panel ──────────────────────────────────────────────────
initTransPaymentPanel('text-primary', '#696cff');

