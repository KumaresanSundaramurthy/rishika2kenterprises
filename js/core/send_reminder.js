/**
 * js/core/send_reminder.js
 * Shared "Send Reminder" modal logic.
 * Exposes: window.openSendReminderModal(transUID, customerEmail, customerName)
 */
(function () {
    'use strict';

    var _apiBase   = global_services_url + 'api/reminders';
    var _headers   = { Authorization: 'Bearer ' + JwtToken };
    var _templates = null;   // null = not yet loaded; [] = loaded (may be empty)
    var _quill     = null;   // Quill instance, created once on first modal open

    /* ── Quill lifecycle ─────────────────────────────────────────────────── */

    /**
     * @returns {void}
     */
    function _initQuill() {
        if (_quill) return;
        _quill = new Quill('#srmMailBody', {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ header: [1, 2, 3, false] }],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['link'],
                    ['clean']
                ]
            }
        });
    }

    /* ── Template list ────────────────────────────────────────────────────── */

    /**
     * @param {function} cb - Callback receiving the templates array
     * @returns {void}
     */
    function _loadTemplates(cb) {
        if (_templates !== null) { cb(_templates); return; }
        $.ajax({
            url: _apiBase, method: 'GET', global: false,
            headers: _headers,
            success: function (res) {
                _templates = (res.rules || []).filter(function (r) { return r.Type === 'Manual'; });
                cb(_templates);
            },
            error: function () {
                _templates = [];
                cb([]);
            }
        });
    }

    /**
     * @param {Array} templates - Array of manual reminder rule objects
     * @returns {void}
     */
    function _populateDropdown(templates) {
        var $sel = $('#srmTemplateSelect').empty().append('<option value="">— Select a template —</option>');
        if (templates.length === 0) {
            $sel.append('<option value="" disabled>No templates found — create one in Settings → Reminders.</option>');
        } else {
            $.each(templates, function (_, t) {
                $sel.append($('<option>').val(t.ReminderRuleUID).text(t.RuleName));
            });
        }
    }

    /* ── Preview (token replacement on server) ────────────────────────────── */

    /**
     * @param {number} ruleUID - Selected ReminderRuleUID
     * @returns {void}
     */
    function _loadPreview(ruleUID) {
        var transUID = parseInt($('#srmTransUID').val(), 10);
        if (!ruleUID || !transUID) return;

        $('#srmRuleUID').val(ruleUID);
        $('#srmTemplateSpinner').removeClass('d-none');
        $('#srmSubject').val('');
        if (_quill) _quill.root.innerHTML = '';

        $.ajax({
            url: _apiBase + '/preview',
            method: 'GET', global: false,
            headers: _headers,
            data: { ruleUID: ruleUID, transUID: transUID },
            success: function (res) {
                $('#srmSubject').val(res.MailSubject || '');
                $('#srmCC').val(res.MailCC  || '');
                $('#srmBCC').val(res.MailBCC || '');
                $('#srmToName').val(res.ToName || '');

                /* Merge server's customer email with any extra emails the user typed */
                _setToField($.trim(res.ToEmail || ''));

                if (_quill) _quill.root.innerHTML = res.MailBody || '';
            },
            error: function () {
                showToastNotification('Failed to load template preview.', 'error');
            },
            complete: function () {
                $('#srmTemplateSpinner').addClass('d-none');
            }
        });
    }

    /* ── To field helpers ─────────────────────────────────────────────────── */

    /**
     * @param {string} email - Customer's primary email
     * @returns {void}
     */
    function _setToField(email) {
        $('#srmPrefillEmail').val(email);
        var current = $.trim($('#srmToEmail').val());
        if (!current) {
            $('#srmToEmail').val(email);
            return;
        }
        /* Preserve any extra emails the user has already typed */
        var parts   = current.split(',').map(function (s) { return $.trim(s); }).filter(Boolean);
        var lcEmail = email.toLowerCase();
        if (parts.map(function (p) { return p.toLowerCase(); }).indexOf(lcEmail) === -1) {
            parts.unshift(email);
            $('#srmToEmail').val(parts.join(', '));
        }
    }

    /**
     * Re-add the pre-filled customer email if the user removed it from the To field.
     * @returns {void}
     */
    function _guardPrefill() {
        var prefill = $.trim($('#srmPrefillEmail').val());
        if (!prefill) return;
        var current = $.trim($('#srmToEmail').val());
        var parts   = current.split(',').map(function (s) { return $.trim(s); }).filter(Boolean);
        if (parts.map(function (p) { return p.toLowerCase(); }).indexOf(prefill.toLowerCase()) === -1) {
            parts.unshift(prefill);
            $('#srmToEmail').val(parts.join(', '));
        }
    }

    /* ── Public API ───────────────────────────────────────────────────────── */

    /**
     * Open the Send Reminder modal for a specific invoice.
     * @param {number} transUID - Invoice TransUID
     * @param {string} customerEmail - Customer's primary email (pre-filled, cannot be removed)
     * @param {string} customerName - Customer display name (shown in modal subtitle)
     * @returns {void}
     */
    window.openSendReminderModal = function (transUID, customerEmail, customerName) {
        /* Reset state */
        $('#srmTransUID').val(transUID || 0);
        $('#srmRuleUID').val('0');
        $('#srmPrefillEmail').val(customerEmail || '');
        $('#srmToName').val(customerName || '');

        /* Reset form fields */
        $('#srmTemplateSelect').val('');
        $('#srmToEmail').val(customerEmail || '');
        $('#srmCC').val('');
        $('#srmBCC').val('');
        $('#srmSubject').val('');
        $('.srm-invoice-label').text(customerName ? 'To: ' + customerName : '');
        if (_quill) _quill.root.innerHTML = '';

        new bootstrap.Modal(document.getElementById('invSendReminderModal')).show();

        /* Load template list (cached after first call) */
        _loadTemplates(_populateDropdown);
    };

    /* ── Event handlers ───────────────────────────────────────────────────── */

    /* Init Quill once — on first modal open */
    $('#invSendReminderModal').on('shown.bs.modal', _initQuill);

    /* Template dropdown change → load token-replaced preview from server */
    $('#invSendReminderModal').on('change', '#srmTemplateSelect', function () {
        var ruleUID = parseInt($(this).val(), 10);
        if (ruleUID) _loadPreview(ruleUID);
    });

    /* Guard: re-add customer email if user deleted it from the To field */
    $('#invSendReminderModal').on('blur', '#srmToEmail', _guardPrefill);

    /* Send */
    $('#srmSendBtn').on('click', function () {
        var transUID = parseInt($('#srmTransUID').val(), 10);
        var ruleUID  = parseInt($('#srmRuleUID').val(), 10);
        var subject  = $.trim($('#srmSubject').val());

        if (!ruleUID)  { showToastNotification('Please select a reminder template.', 'error'); return; }
        if (!subject)  { $('#srmSubject').focus(); return; }

        _guardPrefill();

        var toEmail = $.trim($('#srmToEmail').val());
        if (!toEmail) { showToastNotification('Recipient email is required.', 'error'); return; }

        var body = _quill ? _quill.root.innerHTML : '';

        var payload = {
            ReminderRuleUID: ruleUID,
            TransUID:        transUID,
            ToEmail:         toEmail,
            ToName:          $.trim($('#srmToName').val()),
            MailSubject:     subject,
            MailBody:        body,
            MailFrom:        '',
            MailCC:          $.trim($('#srmCC').val()),
            MailBCC:         $.trim($('#srmBCC').val())
        };

        var $btn = $('#srmSendBtn');
        $btn.prop('disabled', true).html('<i class="ph ph-circle-notch ph-spin me-1"></i> Sending…');

        $.ajax({
            url: _apiBase + '/send-manual',
            method: 'POST', global: false,
            headers: _headers,
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function () {
                bootstrap.Modal.getInstance(document.getElementById('invSendReminderModal'))?.hide();
                showToastNotification('Reminder sent successfully.', 'success');
            },
            error: function () {
                showToastNotification('Failed to send reminder.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-paper-plane-tilt me-1"></i> Send');
            }
        });
    });

}());
