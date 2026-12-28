<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.js"></script>
<script>
(function () {
    var _apiBase         = global_services_url + 'api/reminders';
    var _headers         = { Authorization: 'Bearer ' + JwtToken };
    var _rules           = {};   // keyed by ReminderRuleUID
    var _pendingEditUID  = 0;
    var _pendingDeleteUID = 0;
    var _pendingType     = 'invoice_due_date';   // type being created/edited
    var _defaultFrom     = <?php echo json_encode($JwtData->User->EmailAddress ?? ''); ?>;

    /**
     * @param {number} offset - Signed day offset
     * @returns {string}
     */
    function scheduleText(offset) {
        offset = parseInt(offset, 10);
        if (offset === 0)  return 'On the due date';
        if (offset < 0)    return Math.abs(offset) + ' day(s) before due date';
        return offset + ' day(s) after due date';
    }

    /**
     * Build a row for the Manual Reminders table.
     * @param {Object} rule - Rule object from API
     * @returns {string}
     */
    function buildManualRow(rule) {
        var desc;
        if (rule.MailSubject) {
            desc = '<span class="rmd-manual-desc">' + $('<span>').text(rule.MailSubject).html() + '</span>';
        } else {
            desc = '<span class="text-muted fst-italic rmd-manual-desc-empty">No email template configured — click Edit to set up.</span>';
        }
        return '<tr data-uid="' + rule.ReminderRuleUID + '">'
            + '<td class="fw-medium">' + $('<span>').text(rule.RuleName).html() + '</td>'
            + '<td>' + desc + '</td>'
            + '<td class="text-center">'
            +   '<button class="btn btn-icon btn-sm text-warning rmd-edit-btn" title="Edit" data-uid="' + rule.ReminderRuleUID + '">'
            +   '<i class="ph ph-note-pencil"></i></button>'
            +   '<button class="btn btn-sm btn-icon text-danger rmd-delete-btn" title="Delete" data-uid="' + rule.ReminderRuleUID + '" data-name="' + $('<span>').text(rule.RuleName).html() + '">'
            +   '<i class="ph ph-trash"></i></button>'
            + '</td>'
            + '</tr>';
    }

    /**
     * Build a row for the Automated Reminders table.
     * @param {Object} rule - Rule object from API
     * @returns {string}
     */
    function buildAutoRow(rule) {
        var enabled  = Number(rule.IsEnabled) === 1;
        var chkId    = 'rmdToggle_' + rule.ReminderRuleUID;
        var schedule = scheduleText(rule.DayOffset);
        var subject  = rule.MailSubject
            ? $('<span>').text(rule.MailSubject).html()
            : '<span class="text-muted fst-italic">No subject set</span>';
        return '<tr data-uid="' + rule.ReminderRuleUID + '">'
            + '<td>' + $('<span>').text(rule.RuleName).html() + '</td>'
            + '<td class="text-muted">' + schedule + '</td>'
            + '<td class="text-muted">' + subject + '</td>'
            + '<td>'
            +   '<div class="form-check form-switch mb-0">'
            +   '<input class="form-check-input rmd-toggle" type="checkbox" id="' + chkId + '" data-uid="' + rule.ReminderRuleUID + '"' + (enabled ? ' checked' : '') + '>'
            +   '<label class="form-check-label ms-1" for="' + chkId + '">' + (enabled ? 'Active' : 'Off') + '</label>'
            +   '</div>'
            + '</td>'
            + '<td class="text-center">'
            +   '<div class="d-flex align-items-center justify-content-center gap-1">'
            +   '<button class="btn btn-icon btn-sm text-warning rmd-edit-btn" title="Edit" data-uid="' + rule.ReminderRuleUID + '">'
            +   '<i class="ph ph-note-pencil"></i></button>'
            +   '<button class="btn btn-sm btn-icon text-danger rmd-delete-btn" title="Delete" data-uid="' + rule.ReminderRuleUID + '" data-name="' + $('<span>').text(rule.RuleName).html() + '">'
            +   '<i class="ph ph-trash"></i></button>'
            +   '</div>'
            + '</td>'
            + '</tr>';
    }

    /** Load and render Manual Reminders section only */
    function loadManualRules() {
        $('#manualBody').html('<tr><td colspan="3" class="text-center py-4 text-muted"><i class="ph ph-circle-notch ph-spin me-1"></i> Loading…</td></tr>');
        $.ajax({
            url: _apiBase, method: 'GET', global: false,
            headers: _headers,
            success: function (res) {
                var rules = (res.rules || []).filter(function (r) { return r.Type === 'Manual'; });
                $.each(rules, function (_, rule) { _rules[rule.ReminderRuleUID] = rule; });
                if (rules.length === 0) {
                    $('#manualBody').html(
                        '<tr class="r2k-empty-row"><td colspan="3">' +
                        '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
                        '<div class="r2k-empty-icon icon-primary"><i class="ph ph-envelope-simple"></i></div>' +
                        '<div class="r2k-empty-title">No manual templates yet</div>' +
                        '<div class="r2k-empty-sub">Create a template to send reminders on demand from an invoice.</div>' +
                        '<button class="btn btn-primary px-4" id="btnManualEmptyAdd"><i class="ph ph-plus me-1"></i> New Template</button>' +
                        '</div></div></td></tr>'
                    );
                } else {
                    var html = '';
                    $.each(rules, function (_, rule) { html += buildManualRow(rule); });
                    $('#manualBody').html(html);
                }
            },
            error: function () {
                $('#manualBody').html('<tr><td colspan="3" class="text-center py-3 text-danger">Failed to load reminders.</td></tr>');
            }
        });
    }

    /** Load and render Automated Reminders section only */
    function loadAutoRules() {
        $('#autoBody').html('<tr><td colspan="5" class="text-center py-4 text-muted"><i class="ph ph-circle-notch ph-spin me-1"></i> Loading…</td></tr>');
        $.ajax({
            url: _apiBase, method: 'GET', global: false,
            headers: _headers,
            success: function (res) {
                var rules = (res.rules || []).filter(function (r) { return r.Type === 'Automatic'; });
                $.each(rules, function (_, rule) { _rules[rule.ReminderRuleUID] = rule; });
                if (rules.length === 0) {
                    $('#autoBody').html(
                        '<tr class="r2k-empty-row"><td colspan="5">' +
                        '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
                        '<div class="r2k-empty-icon icon-primary"><i class="ph ph-bell-ringing"></i></div>' +
                        '<div class="r2k-empty-title">No automated rules yet</div>' +
                        '<div class="r2k-empty-sub">Add a rule to automatically email customers when an invoice is due or overdue.</div>' +
                        '<button class="btn btn-primary px-4" id="btnAutoEmptyAdd"><i class="ph ph-plus me-1"></i> New Rule</button>' +
                        '</div></div></td></tr>'
                    );
                } else {
                    var html = '';
                    $.each(rules, function (_, rule) { html += buildAutoRow(rule); });
                    $('#autoBody').html(html);
                }
            },
            error: function () {
                $('#autoBody').html('<tr><td colspan="5" class="text-center py-3 text-danger">Failed to load reminders.</td></tr>');
            }
        });
    }

    /* ── Summernote lifecycle ─────────────────────────────────────────────── */

    function initSummernote() {
        $('#rmdMailBody').summernote({
            height: 230,
            focus: false,
            toolbar: [
                ['style',  ['bold', 'italic', 'underline', 'clear']],
                ['para',   ['ul', 'ol', 'paragraph']],
                ['table',  ['table']],
                ['view',   ['codeview', 'fullscreen']]
            ],
            placeholder: 'Write your email body here. Use the Insert Placeholder button above to add dynamic tokens.'
        });
    }

    function destroySummernote() {
        if ($('#rmdMailBody').hasClass('note-editor-initialized')) {
            $('#rmdMailBody').summernote('destroy');
            $('#rmdMailBody').removeClass('note-editor-initialized');
        }
    }

    /* ── Modal open helpers ───────────────────────────────────────────────── */

    /**
     * @param {number} uid - 0 for new, >0 for edit
     * @param {string} type - 'manual' or 'invoice_due_date'
     * @returns {void}
     */
    function openModal(uid, type) {
        _pendingEditUID = uid;
        _pendingType    = type || 'invoice_due_date';

        /* Show/hide schedule section based on type */
        if (_pendingType === 'manual') {
            $('#rmdScheduleSection').hide();
        } else {
            $('#rmdScheduleSection').show();
        }

        if (uid > 0) {
            var rule   = _rules[uid] || {};
            var offset = parseInt(rule.DayOffset || 0, 10);
            var days, dir;
            if (offset === 0)       { days = 0; dir = 'on'; }
            else if (offset < 0)    { days = Math.abs(offset); dir = 'before'; }
            else                    { days = offset; dir = 'after'; }
            var typeLabel = (rule.Type === 'Manual') ? 'Edit Template' : 'Edit Rule';
            $('#rmdModalTitle').text(typeLabel);
            $('#rmdEditUID').val(uid);
            $('#rmdName').val(rule.RuleName || '');
            $('#rmdDays').val(days);
            $('#rmdDirection').val(dir);
            $('#rmdFrom').val(rule.MailFrom || _defaultFrom || '');
            $('#rmdCC').val(rule.MailCC || '');
            $('#rmdBCC').val(rule.MailBCC || '');
            $('#rmdSubject').val(rule.MailSubject || '');
        } else {
            var newLabel = (_pendingType === 'manual') ? 'New Template' : 'New Rule';
            $('#rmdModalTitle').text(newLabel);
            $('#rmdEditUID').val('0');
            $('#rmdName').val('');
            $('#rmdDays').val('0');
            $('#rmdDirection').val('on');
            $('#rmdFrom').val(_defaultFrom || '');
            $('#rmdCC').val('');
            $('#rmdBCC').val('');
            $('#rmdSubject').val('');
        }
        new bootstrap.Modal(document.getElementById('rmdModal')).show();
    }

    /* Fill Summernote body after modal is fully visible */
    $('#rmdModal').on('shown.bs.modal', function () {
        if (!$('#rmdMailBody').hasClass('note-editor-initialized')) {
            initSummernote();
            $('#rmdMailBody').addClass('note-editor-initialized');
        }
        var body = '';
        if (_pendingEditUID > 0 && _rules[_pendingEditUID]) {
            body = _rules[_pendingEditUID].MailBody || '';
        }
        $('#rmdMailBody').summernote('code', body);
    });

    /* Destroy Summernote when modal closes */
    $('#rmdModal').on('hidden.bs.modal', function () {
        destroySummernote();
        _pendingEditUID = 0;
    });

    /* ── Insert Placeholder ───────────────────────────────────────────────── */

    $('#rmdModal').on('click', '.rmd-placeholder', function (e) {
        e.preventDefault();
        var token = $(this).data('token');
        $('#rmdMailBody').summernote('focus');
        $('#rmdMailBody').summernote('editor.insertText', token);
    });

    /* ── Button handlers ──────────────────────────────────────────────────── */

    $('#manualAddBtn').on('click', function () { openModal(0, 'manual'); });
    $('#autoAddBtn').on('click',   function () { openModal(0, 'invoice_due_date'); });

    /* Empty-state add buttons (delegated, available after render) */
    $('#manualBody').on('click', '#btnManualEmptyAdd', function () { openModal(0, 'manual'); });
    $('#autoBody').on('click',   '#btnAutoEmptyAdd',   function () { openModal(0, 'invoice_due_date'); });

    /* Edit — resolve type from stored rule */
    $(document).on('click', '.rmd-edit-btn', function () {
        var uid  = parseInt($(this).data('uid'), 10);
        var rule = _rules[uid] || {};
        var type = (rule.Type === 'Manual') ? 'manual' : 'invoice_due_date';
        openModal(uid, type);
    });

    /* Save (create or update) */
    $('#rmdSaveBtn').on('click', function () {
        var uid   = parseInt($('#rmdEditUID').val(), 10);
        var name  = $.trim($('#rmdName').val());
        var days  = parseInt($('#rmdDays').val(), 10) || 0;
        var dir   = $('#rmdDirection').val();

        if (!name) { $('#rmdName').focus(); return; }

        var isManual = (_pendingType === 'manual');
        var offset   = isManual ? 0 : (dir === 'before' ? -days : (dir === 'after' ? days : 0));

        /* Base fields shared by both create and update */
        var payload = {
            RuleName:    name,
            MailFrom:    $.trim($('#rmdFrom').val()),
            MailCC:      $.trim($('#rmdCC').val()),
            MailBCC:     $.trim($('#rmdBCC').val()),
            MailSubject: $.trim($('#rmdSubject').val()),
            MailBody:    $('#rmdMailBody').summernote('code')
        };

        var url    = uid > 0 ? _apiBase + '/' + uid : _apiBase;
        var method = uid > 0 ? 'PUT' : 'POST';

        /* On create, include TriggerType and DayOffset; on update, neither is changeable */
        if (method === 'POST') {
            payload.TriggerType = _pendingType;
            payload.DayOffset   = offset;
        } else {
            /* For automated rules, allow schedule change on update */
            if (!isManual) { payload.DayOffset = offset; }
        }

        ajaxLoading(1);
        $.ajax({
            url: url, method: method, global: false,
            headers: _headers,
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function () {
                bootstrap.Modal.getInstance(document.getElementById('rmdModal'))?.hide();
                showToastNotification('Reminder saved.');
                if (_pendingType === 'manual') { loadManualRules(); } else { loadAutoRules(); }
            },
            error: function () { showToastNotification('Failed to save reminder.', 'error'); },
            complete: function () { ajaxLoading(0); }
        });
    });

    /* Toggle enable/disable — automated rules only */
    $('#autoBody').on('change', '.rmd-toggle', function () {
        var $el     = $(this);
        var uid     = $el.data('uid');
        var enabled = $el.is(':checked');
        var $label  = $el.siblings('label');
        $label.text(enabled ? 'Active' : 'Off');

        $.ajax({
            url: _apiBase + '/' + uid, method: 'PUT', global: false,
            headers: _headers,
            contentType: 'application/json',
            data: JSON.stringify({ IsEnabled: enabled }),
            error: function () {
                $el.prop('checked', !enabled);
                $label.text(!enabled ? 'Active' : 'Off');
                showToastNotification('Could not update status.', 'error');
            }
        });
    });

    /* Open delete confirm modal */
    $(document).on('click', '.rmd-delete-btn', function () {
        _pendingDeleteUID = parseInt($(this).data('uid'), 10);
        $('#rmdDeleteName').text($(this).data('name'));
        new bootstrap.Modal(document.getElementById('rmdDeleteModal')).show();
    });

    /* Confirm delete */
    $('#rmdDeleteConfirm').on('click', function () {
        if (!_pendingDeleteUID) return;
        var deletedType = (_rules[_pendingDeleteUID] || {}).Type || 'Automatic';
        ajaxLoading(1);
        $.ajax({
            url: _apiBase + '/' + _pendingDeleteUID, method: 'DELETE', global: false,
            headers: _headers,
            success: function () {
                bootstrap.Modal.getInstance(document.getElementById('rmdDeleteModal'))?.hide();
                showToastNotification('Reminder deleted.');
                delete _rules[_pendingDeleteUID];
                if (deletedType === 'Manual') { loadManualRules(); } else { loadAutoRules(); }
            },
            error: function () { showToastNotification('Failed to delete reminder.', 'error'); },
            complete: function () { ajaxLoading(0); _pendingDeleteUID = 0; }
        });
    });

    $('#manualRefreshBtn').on('click', loadManualRules);
    $('#autoRefreshBtn').on('click', loadAutoRules);

    // Initial load
    loadManualRules();
    loadAutoRules();
}());
</script>
