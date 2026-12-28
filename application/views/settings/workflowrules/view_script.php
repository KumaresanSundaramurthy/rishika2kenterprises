<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
/* ═══════════════════════════════════════════════════════════════════
   Workflow Rules — view_script.php
   All interaction logic for the workflow rules settings page.
═══════════════════════════════════════════════════════════════════ */

/* ── Static reference data ──────────────────────────────────────── */

/** @type {Array<{value:string, label:string, icon:string}>} */
var WFR_MODULES = [
    { value: 'invoice',         label: 'Invoice',           icon: 'ph ph-invoice' },
    { value: 'sales-return',    label: 'Sales Return',      icon: 'ph ph-arrow-counter-clockwise' },
    { value: 'purchase',        label: 'Purchase Order',    icon: 'ph ph-shopping-cart' },
    { value: 'purchase-return', label: 'Purchase Return',   icon: 'ph ph-arrow-clockwise' },
    { value: 'payments',        label: 'Payment Sent',      icon: 'ph ph-arrow-circle-up-right' },
    { value: 'receipts',        label: 'Receipt',           icon: 'ph ph-arrow-circle-down-left' },
    { value: 'delivery-challan',label: 'Delivery Challan',  icon: 'ph ph-truck' },
    { value: 'quotation',       label: 'Quotation',         icon: 'ph ph-files' },
];

/** @type {Object.<string, Array<string>>} */
var WFR_MODULE_EVENTS = {
    'invoice':          ['created', 'cancelled', 'payment_received'],
    'sales-return':     ['created', 'cancelled'],
    'purchase':         ['created', 'cancelled'],
    'purchase-return':  ['created', 'cancelled'],
    'payments':         ['created', 'cancelled'],
    'receipts':         ['created', 'cancelled'],
    'delivery-challan': ['created', 'cancelled'],
    'quotation':        ['created', 'cancelled'],
};

/** @type {Object.<string, {label:string, desc:string, icon:string}>} */
var WFR_EVENT_INFO = {
    'created':          { label: 'Created',          desc: 'Fires when a new record is successfully saved.',           icon: 'ph ph-plus-circle' },
    'cancelled':        { label: 'Cancelled',         desc: 'Fires when a record is cancelled.',                       icon: 'ph ph-x-circle' },
    'payment_received': { label: 'Payment Received',  desc: 'Fires when a payment is recorded against an invoice.',    icon: 'ph ph-currency-inr' },
};

/** @type {Array<{value:string, label:string, type:'number'|'text'}>} */
var WFR_COND_FIELDS = [
    { value: 'GrandTotal',    label: 'Grand Total',      type: 'number' },
    { value: 'TaxAmount',     label: 'Tax Amount',       type: 'number' },
    { value: 'SubTotal',      label: 'Sub Total',        type: 'number' },
    { value: 'TotalItems',    label: 'Total Items',      type: 'number' },
    { value: 'CustomerName',  label: 'Customer Name',    type: 'text' },
    { value: 'CustomerType',  label: 'Customer Type',    type: 'text' },
    { value: 'VendorName',    label: 'Vendor Name',      type: 'text' },
];

/** @type {Object.<string, Array<{v:string, l:string}>>} */
var WFR_OPERATORS = {
    number: [
        { v: '=',  l: '= Equals'       },
        { v: '!=', l: '≠ Not Equals'   },
        { v: '>',  l: '> Greater than' },
        { v: '>=', l: '≥ At least'     },
        { v: '<',  l: '< Less than'    },
        { v: '<=', l: '≤ At most'      },
    ],
    text: [
        { v: '=',        l: 'Equals'       },
        { v: '!=',       l: 'Not Equals'   },
        { v: 'contains', l: 'Contains'     },
    ],
};

/** @type {Array<{value:string, label:string, icon:string, comingSoon:boolean}>} */
var WFR_ACTION_TYPES = [
    { value: 'email',        label: 'Email Alert',           icon: 'ph ph-envelope-simple', comingSoon: false },
    { value: 'notification', label: 'In-App Notification',   icon: 'ph ph-bell',            comingSoon: false },
    { value: 'webhook',      label: 'Webhook (HTTP POST)',    icon: 'ph ph-globe',           comingSoon: false },
    { value: 'whatsapp',     label: 'WhatsApp',               icon: 'ph ph-whatsapp-logo',   comingSoon: true  },
];

/* ── Placeholder tokens per module (single source of truth) ─────────── */
var WFR_TOKENS_COMMON = [
    { key: '{{OrgName}}',    label: 'Organisation Name' },
    { key: '{{OrgEmail}}',   label: 'Organisation Email' },
    { key: '{{OrgPhone}}',   label: 'Organisation Phone' },
    { key: '{{BranchName}}', label: 'Branch Name' },
    { key: '{{Date}}',       label: 'Current Date' },
];

/** @type {Object.<string, Array<{key:string, label:string}>>} */
var WFR_TOKENS = {
    'invoice': [
        { key: '{{InvoiceNo}}',      label: 'Invoice No' },
        { key: '{{InvoiceDate}}',    label: 'Invoice Date' },
        { key: '{{GrandTotal}}',     label: 'Grand Total' },
        { key: '{{SubTotal}}',       label: 'Sub Total' },
        { key: '{{TaxAmount}}',      label: 'Tax Amount' },
        { key: '{{CustomerName}}',   label: 'Customer Name' },
        { key: '{{CustomerEmail}}',  label: 'Customer Email' },
        { key: '{{CustomerMobile}}', label: 'Customer Mobile' },
        { key: '{{SalesmanName}}',   label: 'Salesman Name' },
    ],
    'sales-return': [
        { key: '{{ReturnNo}}',       label: 'Return No' },
        { key: '{{ReturnDate}}',     label: 'Return Date' },
        { key: '{{GrandTotal}}',     label: 'Grand Total' },
        { key: '{{CustomerName}}',   label: 'Customer Name' },
        { key: '{{CustomerEmail}}',  label: 'Customer Email' },
    ],
    'purchase': [
        { key: '{{PurchaseNo}}',     label: 'Purchase No' },
        { key: '{{PurchaseDate}}',   label: 'Purchase Date' },
        { key: '{{GrandTotal}}',     label: 'Grand Total' },
        { key: '{{VendorName}}',     label: 'Vendor Name' },
        { key: '{{VendorEmail}}',    label: 'Vendor Email' },
    ],
    'purchase-return': [
        { key: '{{ReturnNo}}',       label: 'Return No' },
        { key: '{{ReturnDate}}',     label: 'Return Date' },
        { key: '{{GrandTotal}}',     label: 'Grand Total' },
        { key: '{{VendorName}}',     label: 'Vendor Name' },
    ],
    'payments': [
        { key: '{{PaymentNo}}',      label: 'Payment No' },
        { key: '{{PaymentDate}}',    label: 'Payment Date' },
        { key: '{{Amount}}',         label: 'Amount' },
        { key: '{{VendorName}}',     label: 'Vendor Name' },
    ],
    'receipts': [
        { key: '{{ReceiptNo}}',      label: 'Receipt No' },
        { key: '{{ReceiptDate}}',    label: 'Receipt Date' },
        { key: '{{Amount}}',         label: 'Amount' },
        { key: '{{CustomerName}}',   label: 'Customer Name' },
        { key: '{{CustomerEmail}}',  label: 'Customer Email' },
    ],
    'delivery-challan': [
        { key: '{{ChallanNo}}',      label: 'Challan No' },
        { key: '{{ChallanDate}}',    label: 'Challan Date' },
        { key: '{{CustomerName}}',   label: 'Customer Name' },
        { key: '{{CustomerEmail}}',  label: 'Customer Email' },
    ],
    'quotation': [
        { key: '{{QuotationNo}}',    label: 'Quotation No' },
        { key: '{{QuotationDate}}',  label: 'Quotation Date' },
        { key: '{{GrandTotal}}',     label: 'Grand Total' },
        { key: '{{CustomerName}}',   label: 'Customer Name' },
        { key: '{{CustomerEmail}}',  label: 'Customer Email' },
    ],
};

/* ── State ──────────────────────────────────────────────────────── */
var _wfrCurrentStep    = 1;
var _wfrDeleteUID      = 0;
var _wfrCondCounter    = 0;
var _wfrActCounter     = 0;
var _wfrApiBase        = global_services_url + 'api/settings/workflowrules';
var _wfrIsEdit         = false;
var _wfrFrozenTrigger  = '';
var _wfrCustomerTypes  = null;  // lazy-loaded once
var _wfrOrgUsers       = null;  // lazy-loaded once
var _wfrQuillMap       = {};    // rowId → Quill instance for email body editors

/* ════════════════════════════════════════════════════════════════
   Bootstrap
════════════════════════════════════════════════════════════════ */
$(function () {
    wfrInit();
});

/**
 * Wire up all events and load initial data.
 * @returns {void}
 */
function wfrInit() {
    wfrPopulateModuleDropdown();
    wfrLoadRules();

    /* toolbar */
    $('#wfrNewBtn, #wfrRefreshBtn').on('click', function () {
        if ($(this).is('#wfrRefreshBtn')) { wfrLoadRules(); return; }
        wfrOpenModal(0);
    });

    /* step nav */
    $('#wfrNextBtn').on('click', wfrOnNext);
    $('#wfrBackBtn').on('click', wfrOnBack);
    $('#wfrSaveBtn').on('click', wfrSave);

    /* module change → update trigger panel when already on step 2 */
    $('#wfrModule').on('change', function () {
        if (_wfrCurrentStep === 2) { wfrBuildTriggerGrid($(this).val()); }
    });

    /* conditions */
    $('#wfrAddCond').on('click', function () { wfrAddCondRow(null); });
    $(document).on('click', '.wfr-cond-remove', function () { $(this).closest('.wfr-cond-row').remove(); });

    /* condition field change → repopulate operators + rebuild value input */
    $(document).on('change', '.wfr-cond-field', function () {
        var row       = $(this).closest('.wfr-cond-row');
        var fieldName = $(this).val();
        var fieldMeta = WFR_COND_FIELDS.find(function (f) { return f.value === fieldName; });
        wfrFillOperators(row.find('.wfr-cond-op'), fieldMeta ? fieldMeta.type : 'text');
        wfrRebuildCondValue(row, fieldName, '');
    });

    /* AND/OR logic toggle */
    $(document).on('click', '.wfr-logic-btn', function () {
        $('.wfr-logic-btn').removeClass('active');
        $(this).addClass('active');
        $('#wfrCondLogic').val($(this).data('logic'));
    });

    /* actions */
    $('#wfrAddAction').on('click', function () { wfrAddActionRow(null); });
    $(document).on('click', '.wfr-action-remove', function () {
        var $row = $(this).closest('.wfr-action-row');
        var rId  = $row.attr('id').replace('wfrAct', '');
        if (_wfrQuillMap[rId]) { delete _wfrQuillMap[rId]; }
        $row.remove();
    });
    $(document).on('change', '.wfr-action-type', function () {
        var row = $(this).closest('.wfr-action-row');
        wfrBuildActionConfig(row, $(this).val(), null);
    });

    /* email body preview */
    $(document).on('click', '.wfr-email-preview-btn', function () {
        var rowId      = $(this).data('rowid');
        var quill      = _wfrQuillMap[rowId];
        var bodyStyle  = $('#wfrBodyStyle_'  + rowId).val() || 'Plain';
        var themeColor = $('#wfrThemeColor_' + rowId).val() || 'navy';
        var orgName    = (JwtData.Org && JwtData.Org.OrgName) || 'Your Organisation';
        var module     = $('#wfrModule').val() || $('#wfrModuleFrozen').data('module') || '';
        var html = quill && quill.root.innerHTML.trim() !== '<p><br></p>'
            ? quill.root.innerHTML
            : '<p class="text-muted"><em>No content yet.</em></p>';
        html = html.replace(/\{\{(\w+)\}\}/g, '<mark class="wfr-preview-token">{{$1}}</mark>');

        var out;
        if (bodyStyle === 'Themed') {
            out = '<div class="wfr-branded-bg">' +
                '<div class="wfr-branded-card">' +
                '<div class="wfr-branded-header" data-theme="' + wfrEsc(themeColor) + '">' +
                '<div class="wfr-branded-org" data-theme="' + wfrEsc(themeColor) + '">' + $('<span>').text(orgName).html() + '</div>' +
                '<p class="wfr-branded-module">' + $('<span>').text(module).html() + '</p>' +
                '</div>' +
                '<div class="wfr-branded-body">' + html + '</div>' +
                '<div class="wfr-branded-footer"><p class="wfr-branded-footer-text">This is an automated message from ' + $('<span>').text(orgName).html() + '.</p></div>' +
                '</div></div>';
        } else {
            out = '<div class="wfr-email-preview">' + html + '</div>';
        }

        $('#wfrEmailPreviewBody').html(out);
        $('#wfrEmailPreviewModal').modal('show');
    });

    /* blur main modal content while preview is open */
    $('#wfrEmailPreviewModal').on('show.bs.modal', function () {
        $('#wfrModal .modal-content').addClass('wfr-modal-blur');
    }).on('hidden.bs.modal', function () {
        $('#wfrModal .modal-content').removeClass('wfr-modal-blur');
    });

    /* body style toggle — show/hide theme swatches */
    $(document).on('change', '.wfr-body-style-select', function () {
        var rId = $(this).attr('id').replace('wfrBodyStyle_', '');
        $('#wfrThemeWrap_' + rId).toggleClass('d-none', $(this).val() !== 'Themed');
    });

    /* theme swatch click — scoped to its own row */
    $(document).on('click', '.wfr-theme-swatch', function () {
        var rId = $(this).data('rowid');
        $('#wfrThemeWrap_' + rId).find('.wfr-theme-swatch').removeClass('active');
        $(this).addClass('active');
        $('#wfrThemeColor_' + rId).val($(this).data('theme'));
    });

    /* stepper nav — click bubble/label to jump to a step */
    $(document).on('click', '.wfr-step-item', function () {
        var target = parseInt($(this).data('step'), 10);
        if (target === _wfrCurrentStep) { return; }
        /* edit mode: jump freely; new mode: only jump back to done steps */
        if (_wfrIsEdit || $(this).hasClass('wfr-step-done')) {
            wfrStepTo(target);
        }
    });

    /* token insert — works for both plain inputs and Quill body editors */
    $(document).on('click', '.wfr-token-item', function () {
        var token    = $(this).data('token');
        var quillRow = $(this).data('quillrow');

        if (quillRow) {
            var quill = _wfrQuillMap[quillRow];
            if (quill) {
                var range = quill.getSelection(true);
                quill.insertText(range ? range.index : quill.getLength(), token);
            }
            return;
        }

        var inputSel = $(this).data('target');
        var $inp     = $(inputSel);
        if (!$inp.length) { return; }
        var el    = $inp[0];
        var start = el.selectionStart || $inp.val().length;
        var end   = el.selectionEnd   || start;
        var val   = $inp.val();
        $inp.val(val.substring(0, start) + token + val.substring(end));
        el.setSelectionRange(start + token.length, start + token.length);
        $inp.focus();
    });

    /* recipient pill remove */
    $(document).on('click', '.wfr-pill-remove', function () {
        $(this).closest('.wfr-recipient-pill').remove();
    });

    /* add transaction-customer recipient */
    $(document).on('click', '.wfr-add-txn-cust', function () {
        var $pills = $(this).closest('.wfr-action-config').find('.wfr-recipients');
        if ($pills.find('[data-rtype="transaction_customer"]').length) { return; }
        $pills.append(wfrRecipientPill('transaction_customer', null, 'Transaction Customer'));
    });

    /* add org-user recipient from select */
    $(document).on('change', '.wfr-add-user-select', function () {
        var uid   = $(this).val();
        var name  = $(this).find('option:selected').text();
        if (!uid) { return; }
        var $pills = $(this).closest('.wfr-action-config').find('.wfr-recipients');
        if ($pills.find('[data-rtype="user"][data-uid="' + uid + '"]').length) {
            $(this).val('');
            return;
        }
        $pills.append(wfrRecipientPill('user', uid, name));
        $(this).val('');
    });

    /* add custom-email recipient */
    $(document).on('click', '.wfr-add-email-btn', function () {
        var $inp   = $(this).siblings('.wfr-add-email-input');
        var email  = $.trim($inp.val());
        if (!email) { return; }
        var $pills = $(this).closest('.wfr-action-config').find('.wfr-recipients');
        $pills.append(wfrRecipientPill('email', null, email));
        $inp.val('');
    });

    /* delete confirm */
    $('#wfrDeleteConfirm').on('click', wfrConfirmDelete);
}

/* ════════════════════════════════════════════════════════════════
   Load & render rules
════════════════════════════════════════════════════════════════ */

/**
 * AJAX-load all workflow rules for this org and render the table.
 * @returns {void}
 */
function wfrLoadRules() {
    ajaxLoading(0);
    $('#wfrBody').html(
        '<tr><td colspan="7" class="text-center py-4">' +
        '<span class="spinner-border spinner-border-sm text-primary me-2"></span>Loading rules...</td></tr>'
    );

    $.ajax({
        url: _wfrApiBase + '?orgId=' + JwtData.Org.OrgUID,
        method: 'GET',
        dataType: 'json',
        global: false,
        success: function (resp) {
            if (!resp || resp.Error) {
                wfrRenderEmpty();
                return;
            }
            wfrRenderRules(resp.Rules || []);
        },
        error: function () {
            wfrRenderEmpty();
        },
    });
}

/**
 * Render the rules table from an array of rule objects.
 * @param {Array<Object>} rules
 * @returns {void}
 */
/**
 * Render action-type badges for a comma-separated ActionTypes string.
 * @param {string} typesStr  e.g. "email,notification"
 * @returns {string}
 */
function wfrActionBadges(typesStr) {
    if (!typesStr) { return '<span class="text-muted small">—</span>'; }
    var map = {
        'email':        { label: 'Email',    cls: 'bg-label-primary'   },
        'notification': { label: 'Notif',    cls: 'bg-label-warning'   },
        'webhook':      { label: 'Webhook',  cls: 'bg-label-secondary' },
        'whatsapp':     { label: 'WhatsApp', cls: 'bg-label-success'   },
    };
    return typesStr.split(',').map(function (t) {
        var info = map[$.trim(t)] || { label: $.trim(t), cls: 'bg-label-secondary' };
        return '<span class="badge ' + info.cls + '">' + info.label + '</span>';
    }).join(' ');
}

function wfrRenderRules(rules) {
    if (!rules.length) { wfrRenderEmpty(); return; }

    var html = '';
    $.each(rules, function (i, r) {
        var isOn      = r.IsActive == 1;
        var modLabel  = wfrModuleLabel(r.ModuleName);
        var evtLabel  = wfrEventLabel(r.TriggerEvent);
        var condCount = r.ConditionCount || 0;

        html +=
            '<tr data-uid="' + r.WorkflowRuleUID + '">' +
            '<td>' +
                '<div class="form-check form-switch mb-0">' +
                    '<input class="form-check-input wfr-toggle" type="checkbox" role="switch"' +
                    (isOn ? ' checked' : '') + ' data-uid="' + r.WorkflowRuleUID + '">' +
                '</div>' +
            '</td>' +
            '<td>' +
                '<div class="fw-semibold text-truncate wfr-rule-name">' + wfrEsc(r.RuleName) + '</div>' +
                (r.Description ? '<div class="text-muted small text-truncate wfr-rule-name">' + wfrEsc(r.Description) + '</div>' : '') +
            '</td>' +
            '<td><span class="badge bg-label-primary">' + wfrEsc(modLabel) + '</span></td>' +
            '<td><span class="badge bg-label-warning">' + wfrEsc(evtLabel) + '</span></td>' +
            '<td class="text-center">' + (condCount ? '<span class="badge bg-label-secondary">' + condCount + '</span>' : '<span class="text-muted small">—</span>') + '</td>' +
            '<td class="text-center">' + wfrActionBadges(r.ActionTypes || '') + '</td>' +
            '<td class="text-center">' +
                '<div class="d-flex gap-1 justify-content-center">' +
                    '<button class="btn btn-icon btn-sm text-warning wfr-edit-btn" data-uid="' + r.WorkflowRuleUID + '" title="Edit"><i class="ph ph-note-pencil"></i></button>' +
                    (!r.IsSystem ? '<button class="btn btn-icon btn-sm text-danger wfr-del-btn" data-uid="' + r.WorkflowRuleUID + '" data-name="' + wfrEsc(r.RuleName) + '" title="Delete"><i class="ph ph-trash"></i></button>' : '') +
                '</div>' +
            '</td>' +
            '</tr>';
    });

    $('#wfrBody').html(html);

    /* bind row events */
    $(document).off('click.wfr').on('click.wfr', '.wfr-edit-btn', function () {
        wfrOpenModal($(this).data('uid'));
    }).on('click.wfr', '.wfr-del-btn', function () {
        wfrAskDelete($(this).data('uid'), $(this).data('name'));
    }).on('change.wfr', '.wfr-toggle', function () {
        wfrToggleStatus($(this).data('uid'), $(this).is(':checked'));
    });

}

/**
 * Render the empty state row in the table.
 * @returns {void}
 */
function wfrRenderEmpty() {
    $('#wfrBody').html(
        '<tr><td colspan="7">' +
        '<div class="wfr-empty-state">' +
        '<i class="ph ph-lightning wfr-empty-icon"></i>' +
        '<div class="wfr-empty-text">No workflow rules yet</div>' +
        '<div class="wfr-empty-hint">Click <strong>New Rule</strong> to create your first automation.</div>' +
        '</div></td></tr>'
    );
}

/* ════════════════════════════════════════════════════════════════
   Open modal (create or edit)
════════════════════════════════════════════════════════════════ */

/**
 * Open the create/edit modal. uid=0 for new rule, uid>0 to edit existing.
 * @param {number} uid
 * @returns {void}
 */
function wfrOpenModal(uid) {
    _wfrCondCounter   = 0;
    _wfrActCounter    = 0;
    _wfrIsEdit        = uid > 0;
    _wfrFrozenTrigger = '';

    /* reset form */
    $('#wfrEditUID').val(uid);
    $('#wfrName').val('').removeClass('is-invalid');
    $('#wfrDesc').val('');
    $('#wfrModule').val('').removeClass('is-invalid');
    $('#wfrCondRows').empty();
    $('#wfrActionRows').empty();
    $('#wfrActionError').addClass('d-none');
    $('#wfrTriggerError').addClass('d-none');
    $('#wfrCondLogic').val('AND');
    $('.wfr-logic-btn').removeClass('active');
    $('.wfr-logic-btn[data-logic="AND"]').addClass('active');

    /* restore module field to interactive state for new rules */
    $('#wfrModule').show().prop('disabled', false).removeClass('is-invalid');
    $('#wfrModuleFrozen').remove();

    /* toggle stepper free-nav class — in edit mode all steps are clickable */
    if (_wfrIsEdit) { $('.wfr-stepper').addClass('wfr-stepper--edit'); }
    else            { $('.wfr-stepper').removeClass('wfr-stepper--edit'); }

    if (uid === 0) {
        $('#wfrModalTitle').text('New Workflow Rule');
        wfrStepTo(1);
        $('#wfrModal').modal('show');
    } else {
        $('#wfrModalTitle').text('Edit Workflow Rule');
        wfrStepTo(1);
        $('#wfrModal').modal('show');
        wfrLoadRuleForEdit(uid);
    }
}

/**
 * Load a single rule's details for editing.
 * @param {number} uid
 * @returns {void}
 */
function wfrLoadRuleForEdit(uid) {
    $.ajax({
        url: _wfrApiBase + '?orgId=' + JwtData.Org.OrgUID + '&uid=' + uid,
        method: 'GET',
        dataType: 'json',
        global: false,
        success: function (resp) {
            if (!resp || resp.Error || !resp.Rule) { return; }
            var r = resp.Rule;
            $('#wfrName').val(r.RuleName);
            $('#wfrDesc').val(r.Description || '');

            /* freeze module — replace select with a read-only display */
            var moduleLabel = wfrModuleLabel(r.ModuleName);
            $('#wfrModule').val(r.ModuleName).hide();
            $('#wfrModuleFrozen').remove();
            $('#wfrModule').after(
                '<div id="wfrModuleFrozen" class="wfr-module-frozen" data-module="' + wfrEsc(r.ModuleName) + '">' +
                    '<i class="ph ph-lock wfr-lock-icon"></i>' +
                    '<span>' + wfrEsc(moduleLabel) + '</span>' +
                '</div>'
            );

            /* store frozen trigger — build grid in frozen mode */
            _wfrFrozenTrigger = r.TriggerEvent;
            wfrBuildTriggerGrid(r.ModuleName);

            /* restore conditions */
            if (r.ConditionLogic) {
                $('#wfrCondLogic').val(r.ConditionLogic);
                $('.wfr-logic-btn').removeClass('active');
                $('.wfr-logic-btn[data-logic="' + r.ConditionLogic + '"]').addClass('active');
            }
            $.each(r.Conditions || [], function (i, c) { wfrAddCondRow(c); });

            /* restore actions */
            $.each(r.Actions || [], function (i, a) { wfrAddActionRow(a); });

            wfrStepTo(1);
        },
    });
}

/* ════════════════════════════════════════════════════════════════
   Step navigation
════════════════════════════════════════════════════════════════ */

/**
 * Navigate to a specific step number.
 * @param {number} n  1–4
 * @returns {void}
 */
function wfrStepTo(n) {
    _wfrCurrentStep = n;

    /* update panels */
    $('.wfr-step-panel').addClass('d-none');
    $('#wfrPanel' + n).removeClass('d-none');

    /* update stepper indicators */
    $('.wfr-step-item').each(function () {
        var s = parseInt($(this).data('step'), 10);
        $(this).removeClass('wfr-step-active wfr-step-done');
        if (s < n)      { $(this).addClass('wfr-step-done'); }
        else if (s === n) { $(this).addClass('wfr-step-active'); }

        /* checkmark icon for completed steps */
        var $bubble = $(this).find('.wfr-step-bubble');
        if (s < n) { $bubble.html('<i class="ph ph-check" style="font-size:.8rem;"></i>'); }
        else       { $bubble.text(s); }
    });

    /* update step-line colours */
    $('.wfr-step-line').each(function () {
        var prev = $(this).prevAll('.wfr-step-item').first();
        var ps   = parseInt(prev.data('step'), 10);
        if (ps < n) { $(this).addClass('wfr-line-done'); }
        else        { $(this).removeClass('wfr-line-done'); }
    });

    /* update hint */
    var hints = { 1: 'Rule Information', 2: 'Trigger Event', 3: 'Conditions (optional)', 4: 'Actions' };
    $('#wfrStepHint').text('Step ' + n + ' of 4 — ' + hints[n]);

    /* Back button: invisible on step 1, visible otherwise */
    if (n === 1) { $('#wfrBackBtn').addClass('wfr-invisible'); }
    else         { $('#wfrBackBtn').removeClass('wfr-invisible'); }

    /* Next/Save button swap */
    if (n === 4) {
        $('#wfrNextBtn').addClass('d-none');
        $('#wfrSaveBtn').removeClass('d-none');
    } else {
        $('#wfrNextBtn').removeClass('d-none');
        $('#wfrSaveBtn').addClass('d-none');
    }

    /* Populate trigger grid when arriving at step 2 */
    if (n === 2) { wfrBuildTriggerGrid($('#wfrModule').val()); }
}

/**
 * Handle "Next" button click — validate then advance.
 * @returns {void}
 */
function wfrOnNext() {
    if (!wfrValidateStep(_wfrCurrentStep)) { return; }
    wfrStepTo(_wfrCurrentStep + 1);
}

/**
 * Handle "Back" button click.
 * @returns {void}
 */
function wfrOnBack() {
    wfrStepTo(_wfrCurrentStep - 1);
}

/* ════════════════════════════════════════════════════════════════
   Step validation
════════════════════════════════════════════════════════════════ */

/**
 * Validate the given step's required fields.
 * @param {number} step
 * @returns {boolean}
 */
function wfrValidateStep(step) {
    if (step === 1) {
        var ok = true;
        if (!$.trim($('#wfrName').val())) {
            $('#wfrName').addClass('is-invalid');
            ok = false;
        } else {
            $('#wfrName').removeClass('is-invalid');
        }
        if (!$('#wfrModule').val()) {
            $('#wfrModule').addClass('is-invalid');
            ok = false;
        } else {
            $('#wfrModule').removeClass('is-invalid');
        }
        return ok;
    }

    if (step === 2) {
        /* edit mode: trigger is frozen — always valid */
        if (_wfrIsEdit) { return true; }
        if (!$('input[name="wfrTrigger"]:checked').length) {
            $('#wfrTriggerError').removeClass('d-none');
            return false;
        }
        $('#wfrTriggerError').addClass('d-none');
        return true;
    }

    /* step 3 (conditions) is optional — always passes */
    if (step === 3) { return true; }

    return true;
}

/* ════════════════════════════════════════════════════════════════
   Module dropdown
════════════════════════════════════════════════════════════════ */

/**
 * Fill the module select on step 1.
 * @returns {void}
 */
function wfrPopulateModuleDropdown() {
    var $sel = $('#wfrModule');
    $.each(WFR_MODULES, function (i, m) {
        $sel.append($('<option>').val(m.value).text(m.label));
    });
}

/* ════════════════════════════════════════════════════════════════
   Trigger grid (step 2)
════════════════════════════════════════════════════════════════ */

/**
 * Build trigger event cards for the selected module.
 * @param {string} module
 * @returns {void}
 */
function wfrBuildTriggerGrid(module) {
    var $grid  = $('#wfrTriggerGrid');
    var events = WFR_MODULE_EVENTS[module] || [];
    $grid.empty().next('.wfr-freeze-notice').remove();

    if (!module || !events.length) {
        $grid.html('<p class="text-muted small">Select a module on the previous step first.</p>');
        return;
    }

    if (_wfrIsEdit) {
        /* frozen mode — display only, no radio interaction */
        $.each(events, function (i, ev) {
            var info       = WFR_EVENT_INFO[ev] || { label: ev, desc: '', icon: 'ph ph-bolt' };
            var isSelected = (ev === _wfrFrozenTrigger);
            var card =
                '<div class="wfr-trigger-card ' + (isSelected ? 'wfr-selected wfr-frozen-selected' : 'wfr-frozen-unselected') + '">' +
                    '<div class="wfr-trigger-inner">' +
                        '<i class="' + info.icon + ' wfr-trigger-icon"></i>' +
                        '<div class="wfr-trigger-label">' + wfrEsc(info.label) + '</div>' +
                        '<div class="wfr-trigger-desc">' + wfrEsc(info.desc) + '</div>' +
                    '</div>' +
                '</div>';
            $grid.append(card);
        });
        $grid.after(
            '<div class="wfr-freeze-notice">' +
                '<i class="ph ph-lock"></i>' +
                'Trigger event cannot be changed after a rule is created.' +
            '</div>'
        );
        return;
    }

    /* interactive mode (new rule) */
    $.each(events, function (i, ev) {
        var info = WFR_EVENT_INFO[ev] || { label: ev, desc: '', icon: 'ph ph-bolt' };
        var card =
            '<label class="wfr-trigger-card">' +
                '<input type="radio" name="wfrTrigger" value="' + ev + '">' +
                '<div class="wfr-trigger-inner">' +
                    '<i class="' + info.icon + ' wfr-trigger-icon"></i>' +
                    '<div class="wfr-trigger-label">' + wfrEsc(info.label) + '</div>' +
                    '<div class="wfr-trigger-desc">' + wfrEsc(info.desc) + '</div>' +
                '</div>' +
            '</label>';
        $grid.append(card);
    });

    $grid.find('.wfr-trigger-card').on('click', function () {
        $grid.find('.wfr-trigger-card').removeClass('wfr-selected');
        $(this).addClass('wfr-selected');
        $('#wfrTriggerError').addClass('d-none');
    });
}

/* ════════════════════════════════════════════════════════════════
   Condition rows (step 3)
════════════════════════════════════════════════════════════════ */

/**
 * Add a condition row, optionally pre-filling from an existing condition object.
 * @param {Object|null} cond  {FieldName, Operator, FieldValue}
 * @returns {void}
 */
function wfrAddCondRow(cond) {
    _wfrCondCounter++;
    var id  = 'wfrCond' + _wfrCondCounter;
    var row = $('<div class="wfr-cond-row" id="' + id + '"></div>');

    /* field select */
    var $field = $('<select class="form-select form-select-sm wfr-cond-field"></select>');
    $.each(WFR_COND_FIELDS, function (i, f) {
        $field.append($('<option>').val(f.value).text(f.label));
    });
    if (cond && cond.FieldName) { $field.val(cond.FieldName); }

    /* operator select */
    var $op   = $('<select class="form-select form-select-sm wfr-cond-op"></select>');
    var ftype = WFR_COND_FIELDS.find(function (f) { return f.value === $field.val(); });
    wfrFillOperators($op, ftype ? ftype.type : 'text');
    if (cond && cond.Operator) { $op.val(cond.Operator); }

    /* value input — smart: dropdown for CustomerType, plain input otherwise */
    var $val = wfrBuildCondValueEl($field.val(), cond ? (cond.FieldValue || '') : '');

    /* remove button */
    var $rem = $('<button class="btn btn-sm btn-outline-danger wfr-cond-remove" type="button"><i class="ph ph-trash"></i></button>');

    row.append($field, $op, $val, $rem);
    $('#wfrCondRows').append(row);
}

/**
 * Populate an operator select based on field type.
 * @param {jQuery} $sel
 * @param {'number'|'text'} type
 * @returns {void}
 */
function wfrFillOperators($sel, type) {
    var ops = WFR_OPERATORS[type] || WFR_OPERATORS.text;
    $sel.empty();
    $.each(ops, function (i, o) {
        $sel.append($('<option>').val(o.v).text(o.l));
    });
}

/**
 * Build the value input element for a condition row.
 * Returns a <select> for CustomerType, plain <input> for everything else.
 * @param {string} fieldName
 * @param {string} currentVal
 * @returns {jQuery}
 */
function wfrBuildCondValueEl(fieldName, currentVal) {
    if (fieldName === 'CustomerType') {
        var $sel = $('<select class="form-select form-select-sm wfr-cond-val"><option value="">— Loading types... —</option></select>');
        wfrLoadCustomerTypes(function (types) {
            $sel.empty().append($('<option>').val('').text('— Select Customer Type —'));
            $.each(types, function (i, t) {
                $sel.append($('<option>').val(t.TypeName).text(t.TypeName));
            });
            if (currentVal) { $sel.val(currentVal); }
        });
        return $sel;
    }
    var $inp = $('<input type="text" class="form-control form-control-sm wfr-cond-val" placeholder="Value">');
    if (currentVal) { $inp.val(currentVal); }
    return $inp;
}

/**
 * Replace the value element in a condition row when the field dropdown changes.
 * @param {jQuery} $row
 * @param {string} fieldName
 * @param {string} currentVal
 * @returns {void}
 */
function wfrRebuildCondValue($row, fieldName, currentVal) {
    var $old = $row.find('.wfr-cond-val');
    var $new = wfrBuildCondValueEl(fieldName, currentVal);
    $old.replaceWith($new);
}

/**
 * Lazy-load customer types from the API; cache in _wfrCustomerTypes.
 * @param {function(Array)} cb
 * @returns {void}
 */
function wfrLoadCustomerTypes(cb) {
    if (_wfrCustomerTypes !== null) { cb(_wfrCustomerTypes); return; }
    $.ajax({
        url: global_services_url + 'api/customers/getCustomerTypes',
        method: 'GET',
        dataType: 'json',
        global: false,
        success: function (resp) {
            _wfrCustomerTypes = (resp && resp.CustomerTypes) ? resp.CustomerTypes : [];
            cb(_wfrCustomerTypes);
        },
        error: function () {
            _wfrCustomerTypes = [];
            cb([]);
        },
    });
}

/**
 * Lazy-load org users from the API; cache in _wfrOrgUsers.
 * @param {function(Array)} cb
 * @returns {void}
 */
function wfrLoadOrgUsers(cb) {
    if (_wfrOrgUsers !== null) { cb(_wfrOrgUsers); return; }
    $.ajax({
        url: global_services_url + 'api/users/getOrgUsers?orgId=' + JwtData.Org.OrgUID,
        method: 'GET',
        dataType: 'json',
        global: false,
        success: function (resp) {
            _wfrOrgUsers = (resp && resp.Users) ? resp.Users : [];
            cb(_wfrOrgUsers);
        },
        error: function () {
            _wfrOrgUsers = [];
            cb([]);
        },
    });
}

/**
 * Build a token-insert dropdown button for a plain text input.
 * @param {string} inputSel  jQuery selector for the target input
 * @param {string} module    Current module name
 * @returns {string}
 */
function wfrTokenDropdownHtml(inputSel, module) {
    var tokens = (WFR_TOKENS[module] || []).concat(WFR_TOKENS_COMMON);
    if (!tokens.length) { return ''; }
    var items = '';
    $.each(tokens, function (i, t) {
        items += '<li><a class="dropdown-item wfr-token-item" href="javascript:void(0);"' +
            ' data-target="' + wfrEsc(inputSel) + '" data-token="' + wfrEsc(t.key) + '">' +
            wfrEsc(t.key) + ' <span class="text-muted" style="font-family:sans-serif;font-size:.75rem;">— ' + wfrEsc(t.label) + '</span></a></li>';
    });
    return '<div class="dropdown">' +
        '<button class="btn btn-outline-secondary btn-sm wfr-token-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">{ } Token</button>' +
        '<ul class="dropdown-menu dropdown-menu-end wfr-token-menu">' + items + '</ul>' +
    '</div>';
}

/**
 * Build a token-insert dropdown for a Quill body editor.
 * @param {string} rowId   The action row's numeric id suffix
 * @param {string} module
 * @returns {string}
 */
function wfrQuillTokenDropdownHtml(rowId, module) {
    var tokens = (WFR_TOKENS[module] || []).concat(WFR_TOKENS_COMMON);
    if (!tokens.length) { return ''; }
    var items = '';
    $.each(tokens, function (i, t) {
        items += '<li><a class="dropdown-item wfr-token-item" href="javascript:void(0);"' +
            ' data-quillrow="' + wfrEsc(rowId) + '" data-token="' + wfrEsc(t.key) + '">' +
            wfrEsc(t.key) + ' <span class="text-muted" style="font-family:sans-serif;font-size:.75rem;">— ' + wfrEsc(t.label) + '</span></a></li>';
    });
    return '<div class="dropdown">' +
        '<button class="btn btn-outline-secondary btn-sm wfr-token-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">{ } Token</button>' +
        '<ul class="dropdown-menu dropdown-menu-end wfr-token-menu">' + items + '</ul>' +
    '</div>';
}

/* ════════════════════════════════════════════════════════════════
   Action rows (step 4)
════════════════════════════════════════════════════════════════ */

/**
 * Add an action row, optionally pre-filling from an existing action object.
 * @param {Object|null} action  {ActionType, ActionConfig}
 * @returns {void}
 */
function wfrAddActionRow(action) {
    _wfrActCounter++;
    var id  = 'wfrAct' + _wfrActCounter;
    var row = $('<div class="wfr-action-row" id="' + id + '"></div>');

    /* header: type select + remove button */
    var $header = $('<div class="wfr-action-row-header"></div>');
    var $left   = $('<div class="d-flex align-items-center gap-2"></div>');
    var $typeLbl = $('<span class="text-muted small fw-semibold">Action:</span>');
    var $type   = $('<select class="form-select form-select-sm wfr-action-type"></select>');
    $.each(WFR_ACTION_TYPES, function (i, t) {
        var $opt = $('<option>').val(t.value).text(t.label);
        if (t.comingSoon) { $opt.prop('disabled', true).text(t.label + ' (coming soon)'); }
        $type.append($opt);
    });
    if (action && action.ActionType) { $type.val(action.ActionType); }

    var $rem = $('<button class="btn btn-sm btn-outline-danger wfr-action-remove" type="button"><i class="ph ph-trash me-1"></i>Remove</button>');

    $left.append($typeLbl, $type);
    $header.append($left, $rem);

    /* config area */
    var $config = $('<div class="wfr-action-config"></div>');

    row.append($header, $config);
    $('#wfrActionRows').append(row);

    /* build config for initial type */
    var initType   = action ? action.ActionType : 'email';
    var initConfig = action ? (action.ActionConfig || {}) : {};
    wfrBuildActionConfig(row, initType, initConfig);
    $type.val(initType);
}

/**
 * Build a recipient pill element.
 * @param {'transaction_customer'|'user'|'email'} rtype
 * @param {string|null} uid
 * @param {string} label
 * @returns {jQuery}
 */
function wfrRecipientPill(rtype, uid, label) {
    var cls = { transaction_customer: 'wfr-pill-txn', user: 'wfr-pill-user', email: 'wfr-pill-email' }[rtype] || 'wfr-pill-txn';
    var icon = { transaction_customer: 'ph-user-circle', user: 'ph-identification-badge', email: 'ph-envelope-simple' }[rtype] || 'ph-user';
    var $pill = $('<span class="wfr-recipient-pill ' + cls + '"></span>')
        .attr('data-rtype', rtype)
        .attr('data-label', label);
    if (uid) { $pill.attr('data-uid', uid); }
    $pill.html('<i class="ph ' + icon + '"></i> ' + wfrEsc(label) + '<span class="wfr-pill-remove"><i class="ph ph-x"></i></span>');
    return $pill;
}

/**
 * Collect recipients from a .wfr-recipients container into an array.
 * @param {jQuery} $container
 * @returns {Array<Object>}
 */
function wfrCollectRecipients($container) {
    var result = [];
    $container.find('.wfr-recipient-pill').each(function () {
        var rtype = $(this).data('rtype');
        if (rtype === 'transaction_customer') {
            result.push({ type: 'transaction_customer' });
        } else if (rtype === 'user') {
            result.push({ type: 'user', uid: $(this).data('uid'), name: $(this).data('label') });
        } else if (rtype === 'email') {
            result.push({ type: 'email', address: $(this).data('label') });
        }
    });
    return result;
}

/**
 * Build the HTML for the recipient picker section.
 * @param {Array<Object>} recipients  Pre-existing recipients to restore
 * @returns {string}
 */
function wfrBuildRecipientPickerHtml(recipients) {
    var html =
        '<div class="wfr-config-label">TO (RECIPIENTS)</div>' +
        '<div class="wfr-recipients mb-2"></div>' +
        '<div class="dropdown">' +
            '<button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="ph ph-plus me-1"></i>Add Recipient</button>' +
            '<div class="dropdown-menu wfr-recipient-panel p-3">' +
                '<div class="mb-2 fw-semibold" style="font-size:.78rem;color:var(--bs-secondary-color);">RECIPIENT TYPE</div>' +
                '<button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2 wfr-add-txn-cust"><i class="ph ph-user-circle me-1"></i>Transaction Customer</button>' +
                '<div class="mb-2">' +
                    '<select class="form-select form-select-sm wfr-add-user-select"><option value="">— Select Staff Member —</option></select>' +
                '</div>' +
                '<div class="input-group input-group-sm">' +
                    '<input type="text" class="form-control wfr-add-email-input" placeholder="Custom email address...">' +
                    '<button class="btn btn-outline-secondary wfr-add-email-btn" type="button"><i class="ph ph-plus"></i></button>' +
                '</div>' +
            '</div>' +
        '</div>';
    return html;
}

/**
 * Build/rebuild the config field area inside an action row based on selected type.
 * @param {jQuery} $row
 * @param {string} type
 * @param {Object|null} config  Existing config values to pre-fill
 * @returns {void}
 */
function wfrBuildActionConfig($row, type, config) {
    var $config = $row.find('.wfr-action-config');

    /* destroy any existing Quill instance for this row before rebuilding */
    var rowId = $row.attr('id').replace('wfrAct', '');
    if (_wfrQuillMap[rowId]) {
        delete _wfrQuillMap[rowId];
    }

    $config.empty();
    config = config || {};

    var module = $('#wfrModule').val() || $('#wfrModuleFrozen').data('module') || '';

    if (type === 'email') {
        var subjId = 'wfrEmailSubj_' + rowId;
        var bodyId = 'wfrEmailBody_' + rowId;
        $config.html(
            '<div class="wfr-action-badge"><i class="ph ph-envelope-simple me-1"></i> Email Alert</div>' +
            '<div class="row g-2">' +
                '<div class="col-12">' +
                    wfrBuildRecipientPickerHtml([]) +
                '</div>' +
                '<div class="col-12 mt-2">' +
                    '<div class="wfr-config-label">Subject</div>' +
                    '<input type="text" id="' + subjId + '" class="form-control form-control-sm wfr-cfg-email-subj" placeholder="e.g. Invoice {{InvoiceNo}} has been created" value="' + wfrEsc(config.subject || '') + '">' +
                '</div>' +
                '<div class="col-12 mt-2">' +
                    '<div class="d-flex align-items-center justify-content-between mb-1">' +
                        '<div class="d-flex align-items-center gap-2">' +
                            '<div class="wfr-config-label mb-0">Body</div>' +
                            '<select class="form-select form-select-sm wfr-body-style-select" id="wfrBodyStyle_' + rowId + '">' +
                                '<option value="Plain"'   + (config.bodyStyle !== 'Themed' ? ' selected' : '') + '>Plain</option>' +
                                '<option value="Themed"'  + (config.bodyStyle === 'Themed' ? ' selected' : '') + '>Themed</option>' +
                            '</select>' +
                            '<div id="wfrThemeWrap_' + rowId + '" class="d-flex align-items-center gap-1' + (config.bodyStyle === 'Themed' ? '' : ' d-none') + '">' +
                                '<button class="wfr-theme-swatch' + (!config.themeColor || config.themeColor === 'navy'    ? ' active' : '') + '" type="button" data-theme="navy"    data-rowid="' + rowId + '" title="Navy Blue"></button>'    +
                                '<button class="wfr-theme-swatch' + (config.themeColor === 'green'   ? ' active' : '') + '" type="button" data-theme="green"   data-rowid="' + rowId + '" title="Forest Green"></button>'  +
                                '<button class="wfr-theme-swatch' + (config.themeColor === 'purple'  ? ' active' : '') + '" type="button" data-theme="purple"  data-rowid="' + rowId + '" title="Royal Purple"></button>'  +
                                '<button class="wfr-theme-swatch' + (config.themeColor === 'crimson' ? ' active' : '') + '" type="button" data-theme="crimson" data-rowid="' + rowId + '" title="Deep Crimson"></button>' +
                                '<button class="wfr-theme-swatch' + (config.themeColor === 'slate'   ? ' active' : '') + '" type="button" data-theme="slate"   data-rowid="' + rowId + '" title="Dark Slate"></button>'   +
                            '</div>' +
                            '<input type="hidden" id="wfrThemeColor_' + rowId + '" value="' + wfrEsc(config.themeColor || 'navy') + '">' +
                        '</div>' +
                        '<div class="d-flex gap-2">' +
                            wfrQuillTokenDropdownHtml(rowId, module) +
                            '<button type="button" class="btn btn-outline-secondary btn-sm wfr-email-preview-btn" data-rowid="' + rowId + '" title="Preview email body"><i class="ph ph-eye"></i></button>' +
                        '</div>' +
                    '</div>' +
                    '<div id="' + bodyId + '" class="wfr-quill-editor"></div>' +
                '</div>' +
            '</div>'
        );

        /* init Quill body editor */
        var quill = new Quill('#' + bodyId, {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['link'],
                    ['clean'],
                ],
            },
        });
        _wfrQuillMap[rowId] = quill;
        if (config.body) {
            quill.root.innerHTML = config.body;
        }

        /* restore recipients and populate org users dropdown */
        var $pills    = $config.find('.wfr-recipients');
        var $userSel  = $config.find('.wfr-add-user-select');
        var recipients = Array.isArray(config.recipients) ? config.recipients : [];
        $.each(recipients, function (i, r) {
            if (r.type === 'transaction_customer') { $pills.append(wfrRecipientPill('transaction_customer', null, 'Transaction Customer')); }
            else if (r.type === 'user')            { $pills.append(wfrRecipientPill('user', r.uid, r.name || 'Staff')); }
            else if (r.type === 'email')           { $pills.append(wfrRecipientPill('email', null, r.address)); }
        });
        wfrLoadOrgUsers(function (users) {
            $.each(users, function (i, u) {
                $userSel.append($('<option>').val(u.UserUID).text(u.FullName || (u.FirstName + ' ' + u.LastName)));
            });
        });

    } else if (type === 'notification') {
        var titleId = 'wfrNotifTitle_' + _wfrActCounter;
        var msgId   = 'wfrNotifMsg_'   + _wfrActCounter;
        $config.html(
            '<div class="wfr-action-badge"><i class="ph ph-bell me-1"></i> In-App Notification</div>' +
            '<div class="row g-2">' +
                '<div class="col-12">' +
                    '<div class="wfr-config-label">Notification Title</div>' +
                    '<div class="input-group input-group-sm">' +
                        '<input type="text" id="' + titleId + '" class="form-control wfr-cfg-notif-title" placeholder="e.g. New Invoice Created" value="' + wfrEsc(config.title || '') + '">' +
                        wfrTokenDropdownHtml('#' + titleId, module) +
                    '</div>' +
                '</div>' +
                '<div class="col-12">' +
                    '<div class="wfr-config-label">Message</div>' +
                    '<div class="input-group input-group-sm">' +
                        '<input type="text" id="' + msgId + '" class="form-control wfr-cfg-notif-msg" placeholder="e.g. Invoice {{InvoiceNo}} for {{CustomerName}}" value="' + wfrEsc(config.message || '') + '">' +
                        wfrTokenDropdownHtml('#' + msgId, module) +
                    '</div>' +
                '</div>' +
            '</div>'
        );

    } else if (type === 'webhook') {
        var urlId = 'wfrWhUrl_' + _wfrActCounter;
        $config.html(
            '<div class="wfr-action-badge"><i class="ph ph-globe me-1"></i> Webhook</div>' +
            '<div class="row g-2">' +
                '<div class="col-md-9">' +
                    '<div class="wfr-config-label">Webhook URL</div>' +
                    '<div class="input-group input-group-sm">' +
                        '<input type="text" id="' + urlId + '" class="form-control wfr-cfg-wh-url" placeholder="https://hooks.example.com/trigger" value="' + wfrEsc(config.url || '') + '">' +
                        wfrTokenDropdownHtml('#' + urlId, module) +
                    '</div>' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<div class="wfr-config-label">Method</div>' +
                    '<select class="form-select form-select-sm wfr-cfg-wh-method">' +
                        '<option value="POST"' + (config.method === 'POST' || !config.method ? ' selected' : '') + '>POST</option>' +
                        '<option value="GET"'  + (config.method === 'GET'  ? ' selected' : '') + '>GET</option>' +
                    '</select>' +
                '</div>' +
            '</div>'
        );

    } else {
        $config.html('<div class="text-muted small"><i class="ph ph-clock me-1"></i>This action type is coming soon.</div>');
    }
}

/* ════════════════════════════════════════════════════════════════
   Collect & save
════════════════════════════════════════════════════════════════ */

/**
 * Collect all step data into a single payload object.
 * @returns {Object}
 */
function wfrCollectForm() {
    var conditions = [];
    $('#wfrCondRows .wfr-cond-row').each(function () {
        conditions.push({
            FieldName:  $(this).find('.wfr-cond-field').val(),
            Operator:   $(this).find('.wfr-cond-op').val(),
            FieldValue: $(this).find('.wfr-cond-val').val(),
        });
    });

    var actions = [];
    $('#wfrActionRows .wfr-action-row').each(function () {
        var type   = $(this).find('.wfr-action-type').val();
        var rId    = $(this).attr('id').replace('wfrAct', '');
        var config = {};
        if (type === 'email') {
            config.recipients = wfrCollectRecipients($(this).find('.wfr-recipients'));
            config.subject    = $(this).find('.wfr-cfg-email-subj').val();
            config.body       = (_wfrQuillMap[rId] ? _wfrQuillMap[rId].root.innerHTML : '');
            config.bodyStyle  = $('#wfrBodyStyle_'  + rId).val() || 'Plain';
            config.themeColor = $('#wfrThemeColor_' + rId).val() || 'navy';
        } else if (type === 'notification') {
            config.title   = $(this).find('.wfr-cfg-notif-title').val();
            config.message = $(this).find('.wfr-cfg-notif-msg').val();
        } else if (type === 'webhook') {
            config.url    = $(this).find('.wfr-cfg-wh-url').val();
            config.method = $(this).find('.wfr-cfg-wh-method').val();
        }
        actions.push({ ActionType: type, ActionConfig: config });
    });

    return {
        WorkflowRuleUID: parseInt($('#wfrEditUID').val(), 10) || 0,
        RuleName:        $.trim($('#wfrName').val()),
        Description:     $.trim($('#wfrDesc').val()),
        ModuleName:      $('#wfrModule').val() || $('#wfrModuleFrozen').data('module') || '',
        TriggerEvent:    _wfrIsEdit ? _wfrFrozenTrigger : ($('input[name="wfrTrigger"]:checked').val() || ''),
        ConditionLogic:  $('#wfrCondLogic').val(),
        Conditions:      conditions,
        Actions:         actions,
    };
}

/**
 * Validate the final step and POST the rule to the server.
 * @returns {void}
 */
function wfrSave() {
    if (!$('#wfrActionRows .wfr-action-row').length) {
        $('#wfrActionError').removeClass('d-none');
        return;
    }
    $('#wfrActionError').addClass('d-none');

    var payload = wfrCollectForm();
    payload.orgId  = JwtData.Org.OrgUID;
    payload.userId = JwtData.User.UserUID;
    ajaxLoading(1);

    $.ajax({
        url: _wfrApiBase,
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(payload),
        dataType: 'json',
        success: function (resp) {
            ajaxLoading(0);
            if (resp && !resp.Error) {
                $('#wfrModal').modal('hide');
                showToastNotification(payload.WorkflowRuleUID ? 'Rule updated.' : 'Rule created.');
                wfrLoadRules();
            } else {
                showToastNotification((resp && resp.Message) ? resp.Message : 'Failed to save rule.', 'error');
            }
        },
        error: function () {
            ajaxLoading(0);
            showToastNotification('Server error — please try again.', 'error');
        },
    });
}

/* ════════════════════════════════════════════════════════════════
   Delete
════════════════════════════════════════════════════════════════ */

/**
 * Open the delete confirm modal for a given rule.
 * @param {number} uid
 * @param {string} name
 * @returns {void}
 */
function wfrAskDelete(uid, name) {
    _wfrDeleteUID = uid;
    $('#wfrDeleteName').text(name);
    $('#wfrDeleteModal').modal('show');
}

/**
 * Confirm and execute the delete request.
 * @returns {void}
 */
function wfrConfirmDelete() {
    ajaxLoading(1);
    $.ajax({
        url: _wfrApiBase + '/delete',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ uid: _wfrDeleteUID, orgId: JwtData.Org.OrgUID, userId: JwtData.User.UserUID }),
        dataType: 'json',
        success: function (resp) {
            ajaxLoading(0);
            $('#wfrDeleteModal').modal('hide');
            if (resp && !resp.Error) {
                showToastNotification('Rule deleted.');
                wfrLoadRules();
            } else {
                showToastNotification((resp && resp.Message) ? resp.Message : 'Failed to delete rule.', 'error');
            }
        },
        error: function () {
            ajaxLoading(0);
            showToastNotification('Server error — please try again.', 'error');
        },
    });
}

/* ════════════════════════════════════════════════════════════════
   Toggle status
════════════════════════════════════════════════════════════════ */

/**
 * Toggle a rule's active/inactive status.
 * @param {number}  uid
 * @param {boolean} isActive
 * @returns {void}
 */
function wfrToggleStatus(uid, isActive) {
    $.ajax({
        url: _wfrApiBase + '/toggle',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ uid: uid, IsActive: isActive ? 1 : 0, orgId: JwtData.Org.OrgUID, userId: JwtData.User.UserUID }),
        dataType: 'json',
        success: function (resp) {
            if (!resp || resp.Error) {
                showToastNotification('Failed to update status.', 'error');
                /* revert toggle */
                $('.wfr-toggle[data-uid="' + uid + '"]').prop('checked', !isActive);
            }
        },
        error: function () {
            showToastNotification('Server error — please try again.', 'error');
            $('.wfr-toggle[data-uid="' + uid + '"]').prop('checked', !isActive);
        },
    });
}

/* ════════════════════════════════════════════════════════════════
   Helpers
════════════════════════════════════════════════════════════════ */

/**
 * Get the display label for a module value.
 * @param {string} val
 * @returns {string}
 */
function wfrModuleLabel(val) {
    var m = WFR_MODULES.find(function (x) { return x.value === val; });
    return m ? m.label : val;
}

/**
 * Get the display label for a trigger event value.
 * @param {string} val
 * @returns {string}
 */
function wfrEventLabel(val) {
    var e = WFR_EVENT_INFO[val];
    return e ? e.label : val;
}

/**
 * HTML-escape a string to prevent XSS in dynamically built HTML.
 * @param {string} str
 * @returns {string}
 */
function wfrEsc(str) {
    if (!str) { return ''; }
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
</script>
