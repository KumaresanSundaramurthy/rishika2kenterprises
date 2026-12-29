<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php $this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>
                <div class="container-xxl flex-grow-1">

                    <div class="card apex-main-card msg-tpl-card">
                        <div class="d-flex msg-tpl-master-detail">

                            <!-- Left: Transaction module nav -->
                            <div class="msg-tpl-module-nav">
                                <div class="msg-tpl-nav-header">Transactions</div>
                                <div id="MsgTplModuleList">
                                    <div class="p-4 text-center"><span class="spinner-border spinner-border-sm text-primary"></span></div>
                                </div>
                            </div>

                            <!-- Right: Channel cards + topbar -->
                            <div class="msg-tpl-channel-side flex-grow-1 d-flex flex-column">
                                <div class="msg-tpl-channel-topbar">
                                    <h6 class="msg-tpl-channel-title mb-0" id="MsgTplChannelTitle">&mdash;</h6>
                                    <button class="btn btn-primary btn-sm px-3" id="btnAddMsgTemplate">
                                        <i class="ph ph-plus me-1"></i><?php echo 'Add Template'; ?>
                                    </button>
                                </div>
                                <div class="msg-tpl-channel-body" id="MsgTplChannelArea">
                                    <div class="msg-tpl-placeholder">
                                        <i class="ph ph-chat-text msg-tpl-placeholder-icon"></i>
                                        <p class="msg-tpl-placeholder-text">Select a transaction type to view templates</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!-- / Content wrapper -->

            <!-- ============================================================
                 Message Template Modal
            ============================================================ -->
            <div class="modal fade" id="msgTemplateModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable msg-tpl-dialog">
                    <div class="modal-content h-100 d-flex flex-column">

                        <!-- Header: matches customer form trans-theme pattern -->
                        <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                            <div class="d-flex align-items-center gap-3">
                                <div class="modal-doc-icon bg-primary bg-opacity-10">
                                    <i class="ph ph-chat-text text-primary modal-doc-icon-inner"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title mb-0" id="msgTemplateModalTitle">Message Template</h5>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-primary" id="btnSaveMsgTemplate">
                                    <i class="ph ph-floppy-disk me-1"></i><?php echo 'Save'; ?>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                                    <i class="ph ph-x me-1"></i><?php echo 'Close'; ?>
                                </button>
                            </div>
                        </div>

                        <!-- Body: two-panel layout -->
                        <div class="modal-body p-0 flex-grow-1 d-flex msg-tpl-body">

                            <!-- Left: Form -->
                            <div class="msg-tpl-form-panel overflow-y-auto p-4">
                                <input type="hidden" id="msgTemplateUID" value="0">

                                <!-- Section: Template Settings -->
                                <div class="card-header modal-header-center-sticky p-1 mb-3">
                                    <h5 class="modal-title mb-0">Template Settings</h5>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label class="form-label">Transaction Type <span class="text-danger">*</span></label>
                                        <select class="form-select" id="msgModuleUID">
                                            <option value="">&mdash; Select &mdash;</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Channel <span class="text-danger">*</span></label>
                                        <select class="form-select" id="msgChannel">
                                            <option value="WhatsApp">WhatsApp</option>
                                            <option value="SMS" hidden>SMS</option>
                                            <option value="Email">Email</option>
                                        </select>
                                    </div>
                                    <div class="col-12 d-none" id="msgSubjectWrap">
                                        <label class="form-label">Email Subject</label>
                                        <input type="text" class="form-control" id="msgSubject"
                                               placeholder="e.g. Payment Receipt - {{DOC_NUMBER}}" maxlength="255">
                                    </div>
                                </div>

                                <!-- Section: Template Body -->
                                <div class="card-header modal-header-center-sticky p-1 mb-3">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <h5 class="modal-title mb-0">Template Body</h5>
                                        <div class="d-flex align-items-center gap-2">
                                            <!-- Body Style + Theme Color (Email only) -->
                                            <div id="msgBodyStyleRow" class="d-none d-flex align-items-center gap-2">
                                                <select class="form-select form-select-sm msg-body-style-select" id="msgBodyStyle">
                                                    <option value="Plain">Plain</option>
                                                    <option value="Themed">Themed</option>
                                                </select>
                                                <div id="msgThemeColorWrap" class="d-none d-flex align-items-center gap-1">
                                                    <button class="msg-theme-swatch active" type="button" data-theme="navy" title="Navy Blue"></button>
                                                    <button class="msg-theme-swatch" type="button" data-theme="green" title="Forest Green"></button>
                                                    <button class="msg-theme-swatch" type="button" data-theme="purple" title="Royal Purple"></button>
                                                    <button class="msg-theme-swatch" type="button" data-theme="crimson" title="Deep Crimson"></button>
                                                    <button class="msg-theme-swatch" type="button" data-theme="slate" title="Dark Slate"></button>
                                                </div>
                                                <input type="hidden" id="msgThemeColor" value="navy">
                                            </div>
                                            <!-- Insert Token dropdown -->
                                            <div class="dropdown">
                                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                                        id="msgTokenDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ph ph-braces me-1"></i>Insert Token
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end msg-tpl-token-menu" id="msgTokenList"
                                                    aria-labelledby="msgTokenDropdownBtn"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12">
                                        <div id="msgBodyEditorWrap">
                                            <div id="msgBodyEditor" class="msg-tpl-quill-editor"></div>
                                            <input type="hidden" id="msgBody">
                                        </div>
                                        <div id="msgBodyTextareaWrap" class="d-none">
                                            <textarea class="form-control font-monospace msg-tpl-textarea" id="msgBodyPlain"
                                                rows="10" placeholder="Type your message here. Click a token below to insert it."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Live Preview -->
                            <div class="msg-tpl-preview-panel overflow-y-auto p-4">
                                <div class="card-header modal-header-center-sticky p-1 mb-3 d-flex align-items-center justify-content-between">
                                    <h5 class="modal-title mb-0"><i class="ph ph-eye me-1"></i>Live Preview</h5>
                                    <span id="msgPreviewChannelBadge" class="msg-preview-channel-badge d-none"></span>
                                </div>
                                <div id="msgPreviewBox" class="msg-tpl-preview-box">
                                    <span class="text-muted fst-italic">Preview will appear here as you type...</span>
                                </div>
                                <div class="mt-3 p-3 msg-tpl-note-box">
                                    <strong>Note:</strong> <code>*bold*</code> formatting works in WhatsApp. Tokens shown with sample data in preview.
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- / Message Template Modal -->

            <!-- ============================================================
                 Template Preview Modal
            ============================================================ -->
            <div class="modal fade" id="msgTplPreviewModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                            <div class="d-flex align-items-center gap-3">
                                <div class="modal-doc-icon bg-primary bg-opacity-10">
                                    <i class="ph ph-eye text-primary modal-doc-icon-inner"></i>
                                </div>
                                <h5 class="modal-title mb-0" id="msgTplPreviewTitle">Template Preview</h5>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                                <i class="ph ph-x me-1"></i><?php echo 'Close'; ?>
                            </button>
                        </div>
                        <div class="modal-body p-0" id="msgTplPreviewBody"></div>
                    </div>
                </div>
            </div>
            <!-- / Template Preview Modal -->

            <?php $this->load->view('common/footer_desc'); ?>

        </div>

    </div>
</div>

<?php $this->load->view('common/footer'); ?>



<script>
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';

$(function() {
    'use strict';

    var msgTplLoaded      = false;
    var msgTokens         = {};
    var msgModules        = {};
    var quillEditor       = null;
    var _pendingEditBody  = null;
    var _groupedTemplates = {};
    var _activeModuleUID  = null;

    $('#msgTemplateModal').on('shown.bs.modal', function() {
        if (!quillEditor) {
            quillEditor = new Quill('#msgBodyEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold','italic','underline','strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link'],
                        ['clean']
                    ]
                }
            });
            quillEditor.on('text-change', function() {
                $('#msgBody').val(quillEditor.root.innerHTML);
                updateMsgPreview();
            });
        }
        if (_pendingEditBody !== null) {
            quillEditor.root.innerHTML = _pendingEditBody;
            $('#msgBody').val(_pendingEditBody);
            _pendingEditBody = null;
            updateMsgPreview();
        }
    });

    function getMsgBody() {
        return $('#msgChannel').val() === 'Email' ? (quillEditor ? quillEditor.root.innerHTML : '') : $('#msgBodyPlain').val();
    }

    function setMsgBody(ch, val) {
        if (ch === 'Email') {
            if (quillEditor) {
                quillEditor.root.innerHTML = val || '';
                $('#msgBody').val(val || '');
            } else {
                _pendingEditBody = val || '';
            }
        } else {
            $('#msgBodyPlain').val(val || '');
        }
    }

    function switchBodyEditor(ch) {
        if (ch === 'Email') {
            $('#msgBodyEditorWrap').removeClass('d-none');
            $('#msgBodyTextareaWrap').addClass('d-none');
        } else {
            $('#msgBodyEditorWrap').addClass('d-none');
            $('#msgBodyTextareaWrap').removeClass('d-none');
        }
    }

    /**
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) { return $('<s>').text(String(str)).html(); }

    /**
     * Wraps {{TOKEN}} placeholders in a highlight span.
     * @param {string} text
     * @returns {string}
     */
    function _mtHighlightTokens(text) {
        return text.replace(/\{\{([A-Za-z_]+)\}\}/g, function(match) {
            return '<span class="mt-tpl-token">' + match + '</span>';
        });
    }

    /**
     * Renders the left-panel module navigation list.
     * @returns {void}
     */
    function _renderModuleList() {
        var chKeys = ['Email', 'WhatsApp']; /* SMS hidden — not subscribed */
        var html   = '';

        $.each(msgModules, function(uid, name) {
            var rows        = _groupedTemplates[uid] || {};
            var configured  = 0;
            $.each(chKeys, function(i, ch) { if (rows[ch]) configured++; });

            var dots = '';
            $.each(chKeys, function(i, ch) {
                dots += '<span class="msg-tpl-dot ' + (rows[ch] ? 'msg-tpl-dot-on' : 'msg-tpl-dot-off') + '"></span>';
            });

            html += '<div class="msg-tpl-mod-item' + (String(uid) === String(_activeModuleUID) ? ' active' : '') + '" data-uid="' + uid + '">'
                  + '<div class="msg-tpl-mod-icon"><i class="ph ph-arrows-left-right"></i></div>'
                  + '<div class="msg-tpl-mod-info">'
                  + '<div class="msg-tpl-mod-name">' + _esc(name) + '</div>'
                  + '<div class="msg-tpl-mod-meta">' + dots + '<span class="msg-tpl-mod-count">' + configured + '/3</span></div>'
                  + '</div>'
                  + '</div>';
        });

        $('#MsgTplModuleList').html(html || '<div class="p-4 text-muted text-center small">No modules found</div>');
    }

    /**
     * Selects a module, highlights it in the nav, and renders its channel cards.
     * @param {string|number} uid
     * @returns {void}
     */
    function _selectModule(uid) {
        _activeModuleUID = String(uid);
        $('#MsgTplModuleList .msg-tpl-mod-item').removeClass('active');
        $('#MsgTplModuleList .msg-tpl-mod-item[data-uid="' + uid + '"]').addClass('active');
        $('#MsgTplChannelTitle').text(msgModules[uid] || ('Module ' + uid));
        _renderChannelCards(uid);
    }

    /**
     * Renders 3 channel cards (Email / WhatsApp / SMS) for the given module UID.
     * @param {string|number} uid
     * @returns {void}
     */
    function _renderChannelCards(uid) {
        var channels = [
            { key: 'Email',    icon: 'ph-envelope',     cls: 'mt-tpl-ch-email',    label: 'Email' },
            { key: 'WhatsApp', icon: 'ph-whatsapp-logo', cls: 'mt-tpl-ch-whatsapp', label: 'WhatsApp' },
            { key: 'SMS',      icon: 'ph-chat-dots',     cls: 'mt-tpl-ch-sms',      label: 'SMS' },
        ];
        var rows       = _groupedTemplates[uid] || {};
        var moduleName = msgModules[uid] || '';

        var html = '<div class="msg-tpl-cards-grid">';

        $.each(channels, function(i, ch) {
            var row = rows[ch.key] || null;

            if (row) {
                var bodyText = row.Body || '';
                if (ch.key === 'Email') {
                    bodyText = bodyText.replace(/<(br\s*\/?>|\/?(p|div|li|h[1-6])[^>]*)>/gi, '\n').replace(/<[^>]+>/g, '');
                }
                bodyText = bodyText.trim();
                if (bodyText.length > 160) {
                    var cut = bodyText.substring(0, 160);
                    if ((cut.match(/\{\{/g) || []).length > (cut.match(/\}\}/g) || []).length) {
                        cut = cut.substring(0, cut.lastIndexOf('{{'));
                    }
                    bodyText = cut.replace(/\s+$/, '') + '…';
                }

                var subjectHtml = (ch.key === 'Email' && row.Subject)
                    ? '<div class="msg-tpl-card-subject"><i class="ph ph-at me-1"></i>' + _esc(row.Subject) + '</div>'
                    : '';
                var dateHtml = row.UpdatedOn
                    ? '<div class="msg-tpl-card-date"><i class="ph ph-clock me-1"></i>' + _esc(row.UpdatedOn) + ' &middot; by ' + _esc(row.UpdatedByName || '—') + '</div>'
                    : '';

                html += '<div class="msg-tpl-card msg-tpl-card-set">'
                      + '<div class="msg-tpl-card-top">'
                      + '<div class="mt-tpl-ch-badge ' + ch.cls + '"><i class="ph ' + ch.icon + '"></i>' + ch.label + '</div>'
                      + '<div class="d-flex gap-1">'
                      + '<a href="javascript:void(0);" class="btn btn-icon btn-sm text-primary PreviewMsgTemplate" data-module-uid="' + uid + '" data-channel="' + ch.key + '" title="Preview"><i class="ph ph-eye"></i></a>'
                      + '<a href="javascript:void(0);" class="btn btn-icon btn-sm text-warning EditMsgTemplate" data-uid="' + parseInt(row.TemplateUID, 10) + '" title="Edit"><i class="ph ph-note-pencil"></i></a>'
                      + '</div>'
                      + '</div>'
                      + subjectHtml
                      + '<div class="msg-tpl-card-preview">' + _mtHighlightTokens(_esc(bodyText)) + '</div>'
                      + dateHtml
                      + '</div>';
            } else {
                html += '<div class="msg-tpl-card msg-tpl-card-empty">'
                      + '<div class="msg-tpl-card-top">'
                      + '<div class="mt-tpl-ch-badge ' + ch.cls + '"><i class="ph ' + ch.icon + '"></i>' + ch.label + '</div>'
                      + '</div>'
                      + '<div class="msg-tpl-card-no-tpl">'
                      + '<i class="ph ph-file-dashed msg-tpl-no-icon"></i>'
                      + '<p class="msg-tpl-no-text">Not configured</p>'
                      + '<a href="javascript:void(0);" class="btn btn-sm btn-outline-primary AddMsgTemplate"'
                      + ' data-module-uid="' + parseInt(uid, 10) + '"'
                      + ' data-module-name="' + _esc(moduleName) + '"'
                      + ' data-channel="' + ch.key + '">'
                      + '<i class="ph ph-plus me-1"></i>Set up</a>'
                      + '</div>'
                      + '</div>';
            }
        });

        html += '</div>';
        $('#MsgTplChannelArea').html(html);
    }

    function loadMsgTemplates() {
        $('#MsgTplModuleList').html('<div class="p-4 text-center"><span class="spinner-border spinner-border-sm text-primary"></span></div>');
        ajaxLoading(0);
        $.ajax({
            url: global_services_url + 'api/settings/getMsgTemplateList', method: 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function(resp) {
                ajaxLoading(1);
                if (!resp.Error) {
                    msgTokens    = resp.Tokens  || {};
                    msgModules   = resp.Modules || {};
                    msgTplLoaded = true;

                    /* Build grouped lookup: { moduleUID: { Email: row, WhatsApp: row, SMS: row } } */
                    _groupedTemplates = {};
                    $.each(resp.Templates || resp.Data || [], function(i, row) {
                        var uid = String(row.ModuleUID);
                        if (!_groupedTemplates[uid]) _groupedTemplates[uid] = {};
                        _groupedTemplates[uid][row.Channel] = row;
                    });

                    buildModuleOptions();
                    _renderModuleList();

                    /* Keep previously selected module; default to first */
                    var selectUID = _activeModuleUID || Object.keys(msgModules)[0];
                    if (selectUID) _selectModule(selectUID);
                }
            }, error: function() { ajaxLoading(1); }
        });
    }

    function buildModuleOptions() {
        var html = '<option value="">— Select Transaction Type —</option>';
        $.each(msgModules, function(uid, name) {
            html += '<option value="' + uid + '">' + name + '</option>';
        });
        $('#msgModuleUID').html(html);
    }

    /**
     * @param {string} channel
     * @returns {void}
     */
    function buildTokenBadges(channel) {
        var html = '';
        $.each(msgTokens, function(token, desc) {
            html += '<li><a class="dropdown-item msg-token-badge" href="javascript:void(0);" data-token="' + token + '">'
                  + '<span class="msg-tpl-token-code">' + token + '</span>'
                  + '<span class="msg-tpl-token-desc">' + _esc(desc) + '</span>'
                  + '</a></li>';
        });
        $('#msgTokenList').html(html || '<li><span class="dropdown-item text-muted">No tokens available</span></li>');
    }

    $(document).on('click', '.msg-token-badge', function() {
        var token = $(this).data('token');
        var ch    = $('#msgChannel').val();
        if (ch === 'Email' && quillEditor) {
            var range = quillEditor.getSelection(true);
            quillEditor.insertText(range ? range.index : quillEditor.getLength(), token);
            updateMsgPreview();
        } else {
            var ta    = $('#msgBodyPlain')[0];
            var start = ta.selectionStart;
            var end   = ta.selectionEnd;
            ta.value  = ta.value.substring(0, start) + token + ta.value.substring(end);
            ta.selectionStart = ta.selectionEnd = start + token.length;
            $(ta).focus();
            updateMsgPreview();
        }
    });

    function updateMsgPreview() {
        var body       = getMsgBody();
        var channel    = $('#msgChannel').val();
        var bodyStyle  = $('#msgBodyStyle').val()  || 'Plain';
        var themeColor = $('#msgThemeColor').val() || 'navy';
        var orgName    = (JwtData.Org && JwtData.Org.OrgName)   || 'Your Organization';
        var orgMobile  = (JwtData.Org && JwtData.Org.OrgMobile) || '9789612478';
        var orgEmail   = (JwtData.Org && JwtData.Org.OrgEmail)  || 'info@yourdomain.com';

        /* Update channel badge */
        var chBadgeCls = { Email: 'msg-preview-ch-email', WhatsApp: 'msg-preview-ch-whatsapp', SMS: 'msg-preview-ch-sms' };
        var chBadgeLbl = { Email: '<i class="ph ph-envelope me-1"></i>Email', WhatsApp: '<i class="ph ph-whatsapp-logo me-1"></i>WhatsApp', SMS: '<i class="ph ph-chat-dots me-1"></i>SMS' };
        $('#msgPreviewChannelBadge').removeClass('d-none msg-preview-ch-email msg-preview-ch-whatsapp msg-preview-ch-sms')
            .addClass(chBadgeCls[channel] || 'msg-preview-ch-email')
            .html(chBadgeLbl[channel] || channel);

        var samples = {
            '{{PARTY_NAME}}'     : 'John Anderson',
            '{{DOC_NUMBER}}'     : 'INV-0042',
            '{{DOC_DATE}}'       : '01 May 2026',
            '{{DOC_TYPE}}'       : 'Invoice',
            '{{AMOUNT}}'         : '1,200.00',
            '{{CURRENCY}}'       : '₹',
            '{{RECEIPT_NUMBER}}' : 'PREC-3259',
            '{{PAYMENT_MODE}}'   : 'UPI',
            '{{PAYMENT_STATUS}}' : 'Paid',
            '{{RECEIPT_LINK}}'   : window.location.origin + '/app/flow/doc/aB3xK9mNpQ',
            '{{ORG_NAME}}'       : orgName,
            '{{ORG_PHONE}}'      : orgMobile,
            '{{ORG_EMAIL}}'      : orgEmail,
            '{{ORG_ADDRESS}}'    : 'Chennai, Tamil Nadu',
            '{{ORG_GSTIN}}'      : '33AABCR1234F1Z5',
            '{{VALID_UNTIL}}'    : '15 May 2026',
            '{{BALANCE_AMOUNT}}' : '₹ 500.00',
            '{{CompanyName}}'    : orgName,
            '{{CompanyMobile}}'  : orgMobile,
            '{{CompanyEmail}}'   : orgEmail,
            '{{AmountInWords}}'  : 'One Thousand Two Hundred only',
            '{{AMOUNT_WORDS}}'   : 'One Thousand Two Hundred only',
        };
        var preview = body;
        $.each(samples, function(k, v) { preview = preview.split(k).join(v); });

        if (channel === 'Email') {
            var subj = $('#msgSubject').val();
            $.each(samples, function(k, v) { subj = subj.split(k).join(v); });
            var moduleName = msgModules[$('#msgModuleUID').val()] || '';
            if (bodyStyle === 'Themed') {
                $('#msgPreviewBox').html(
                    '<div class="msg-tpl-prev-subj"><strong>Subject:</strong> ' + $('<span>').text(subj).html() + '</div>'
                    + '<div class="mtpv-branded-bg">'
                    + '<div class="mtpv-branded-card">'
                    + '<div class="mtpv-branded-header" data-theme="' + themeColor + '">'
                    + '<div class="mtpv-branded-org" data-theme="' + themeColor + '">' + $('<span>').text(orgName).html() + '</div>'
                    + '<p class="mtpv-branded-module">' + $('<span>').text(moduleName).html() + '</p>'
                    + '</div>'
                    + '<div class="mtpv-branded-body">' + preview + '</div>'
                    + '<div class="mtpv-branded-footer"><p class="mtpv-branded-footer-text">This is an automated message from ' + $('<span>').text(orgName).html() + '.</p></div>'
                    + '</div></div>'
                );
            } else {
                $('#msgPreviewBox').html(
                    '<div class="msg-tpl-prev-subj"><strong>Subject:</strong> ' + $('<span>').text(subj).html() + '</div>'
                    + '<div class="msg-tpl-prev-body">' + preview + '</div>'
                );
            }
        } else {
            $('#msgPreviewBox').html('<div class="msg-tpl-prev-plain">' + $('<span>').text(preview).html() + '</div>');
        }
    }

    $('#msgBodyPlain, #msgSubject').on('input', updateMsgPreview);

    $('#msgChannel').on('change', function() {
        var ch = $(this).val();
        $('#msgSubjectWrap').toggleClass('d-none', ch !== 'Email');
        $('#msgBodyStyleRow').toggleClass('d-none', ch !== 'Email');
        if (ch !== 'Email') {
            /* Reset style/theme when switching away from Email */
            $('#msgBodyStyle').val('Plain');
            $('#msgThemeColorWrap').addClass('d-none');
        }
        switchBodyEditor(ch);
        buildTokenBadges(ch);
        updateMsgPreview();
    });

    /* Body Style toggle — show/hide theme swatches */
    $('#msgBodyStyle').on('change', function() {
        var isThemed = $(this).val() === 'Themed';
        $('#msgThemeColorWrap').toggleClass('d-none', !isThemed);
        updateMsgPreview();
    });

    /* Theme swatch click */
    $(document).on('click', '.msg-theme-swatch', function() {
        $('.msg-theme-swatch').removeClass('active');
        $(this).addClass('active');
        $('#msgThemeColor').val($(this).data('theme'));
        updateMsgPreview();
    });

    $(document).on('click', '.msg-tpl-mod-item', function() {
        _selectModule($(this).data('uid'));
    });

    /* ── Sample data for preview (American names / values) ──────────── */
    var _previewSamples = {
        '{{PARTY_NAME}}'     : 'John Anderson',
        '{{DOC_NUMBER}}'     : 'INV-0042',
        '{{DOC_DATE}}'       : 'Jun 02, 2026',
        '{{DOC_TYPE}}'       : 'Invoice',
        '{{AMOUNT}}'         : '$ 1,200.00',
        '{{CURRENCY}}'       : '$',
        '{{RECEIPT_NUMBER}}' : 'PREC-3259',
        '{{PAYMENT_MODE}}'   : 'Bank Transfer',
        '{{PAYMENT_STATUS}}' : 'Paid',
        '{{RECEIPT_LINK}}'   : window.location.origin + '/app/flow/doc/aB3xK9mNpQ',
        '{{ORG_NAME}}'       : 'Apex Trading Co.',
        '{{ORG_PHONE}}'      : '+1 (555) 123-4567',
        '{{ORG_EMAIL}}'      : 'info@apextrading.com',
        '{{ORG_ADDRESS}}'    : 'Los Angeles, California',
        '{{ORG_GSTIN}}'      : '33AABCR1234F1Z5',
        '{{VALID_UNTIL}}'    : 'Jun 15, 2026',
        '{{BALANCE_AMOUNT}}' : '$ 500.00',
    };

    /**
     * Replaces all {{TOKEN}} placeholders with preview sample values.
     * @param {string} text
     * @param {Object=} overrides - Additional or override token mappings applied on top of _previewSamples
     * @returns {string}
     */
    function _applyPreviewSamples(text, overrides) {
        var samples = overrides ? $.extend({}, _previewSamples, overrides) : _previewSamples;
        $.each(samples, function(k, v) { text = text.split(k).join(v); });
        return text;
    }

    /**
     * Opens the preview modal for a channel card.
     * @param {string|number} moduleUID
     * @param {string}        channel   'Email' | 'WhatsApp' | 'SMS'
     * @returns {void}
     */
    function _openTplPreview(moduleUID, channel) {
        var rows = _groupedTemplates[moduleUID] || {};
        var row  = rows[channel];
        if (!row) return;

        var moduleName = msgModules[moduleUID] || '';
        var html       = '';
        var chIcons    = { Email: 'ph-envelope', WhatsApp: 'ph-whatsapp-logo', SMS: 'ph-chat-dots' };

        /* Dynamic org values + extra token mappings not in _previewSamples */
        var orgName   = (JwtData.Org && JwtData.Org.OrgName)   || 'Your Organization';
        var orgMobile = (JwtData.Org && JwtData.Org.OrgMobile) || '+91 98765 43210';
        var orgEmail  = (JwtData.Org && JwtData.Org.OrgEmail)  || '';
        var _orgOverrides = {
            '{{CompanyName}}'   : orgName,
            '{{CompanyMobile}}' : orgMobile,
            '{{CompanyEmail}}'  : orgEmail,
            '{{ORG_NAME}}'      : orgName,
            '{{ORG_PHONE}}'     : orgMobile,
            '{{ORG_EMAIL}}'     : orgEmail,
            '{{AmountInWords}}' : 'One Thousand Two Hundred only',
            '{{AMOUNT_WORDS}}'  : 'One Thousand Two Hundred only',
        };

        if (channel === 'Email') {
            var subject    = _applyPreviewSamples(row.Subject || '(no subject)', _orgOverrides);
            var body       = _applyPreviewSamples(row.Body    || '', _orgOverrides);
            var fromStr    = _esc(orgName) + (orgEmail ? ' &lt;' + _esc(orgEmail) + '&gt;' : '');
            var bodyStyle  = row.BodyStyle  || 'Plain';
            var themeColor = row.ThemeColor || 'navy';

            var emailBodyHtml;
            if (bodyStyle === 'Themed') {
                emailBodyHtml = '<div class="mtpv-branded-bg">'
                    + '<div class="mtpv-branded-card">'
                    + '<div class="mtpv-branded-header" data-theme="' + themeColor + '">'
                    + '<div class="mtpv-branded-org" data-theme="' + themeColor + '">' + _esc(orgName) + '</div>'
                    + '<p class="mtpv-branded-module">' + _esc(moduleName) + '</p>'
                    + '</div>'
                    + '<div class="mtpv-branded-body">' + body + '</div>'
                    + '<div class="mtpv-branded-footer">'
                    + '<p class="mtpv-branded-footer-text">This is an automated message from ' + _esc(orgName) + '. Please do not reply to this email.</p>'
                    + '</div>'
                    + '</div>'
                    + '</div>';
            } else {
                emailBodyHtml = '<div class="mtpv-email-body">' + body + '</div>';
            }

            html = '<div class="mtpv-email-wrap">'
                 + '<div class="mtpv-email-meta">'
                 + '<div class="mtpv-email-row"><span class="mtpv-email-lbl">From:</span> ' + fromStr + '</div>'
                 + '<div class="mtpv-email-row"><span class="mtpv-email-lbl">To:</span> John Anderson &lt;john.anderson@example.com&gt;</div>'
                 + '<div class="mtpv-email-row"><span class="mtpv-email-lbl">Subject:</span> <strong>' + _esc(subject) + '</strong></div>'
                 + '</div>'
                 + emailBodyHtml
                 + '</div>';
        } else if (channel === 'WhatsApp') {
            var body = _applyPreviewSamples(row.Body || '', _orgOverrides);
            html = '<div class="mtpv-wa-wrap">'
                 + '<div class="mtpv-wa-topbar"><i class="ph ph-whatsapp-logo me-1"></i>WhatsApp · John Anderson</div>'
                 + '<div class="mtpv-wa-screen">'
                 + '<div class="mtpv-wa-bubble">'
                 + '<div class="mtpv-wa-text">' + _esc(body).replace(/\n/g, '<br>') + '</div>'
                 + '<div class="mtpv-wa-time">10:42 AM <i class="ph ph-checks"></i></div>'
                 + '</div>'
                 + '</div>'
                 + '</div>';
        } else {
            var body = _applyPreviewSamples(row.Body || '', _orgOverrides);
            html = '<div class="mtpv-sms-wrap">'
                 + '<div class="mtpv-sms-label">SMS Message</div>'
                 + '<div class="mtpv-sms-bubble">'
                 + '<div class="mtpv-sms-text">' + _esc(body).replace(/\n/g, '<br>') + '</div>'
                 + '</div>'
                 + '<div class="mtpv-sms-time"><i class="ph ph-clock me-1"></i>Delivered · 10:42 AM</div>'
                 + '</div>';
        }

        $('#msgTplPreviewTitle').html('<i class="ph ' + (chIcons[channel] || 'ph-eye') + ' me-2"></i>' + _esc(moduleName) + ' &mdash; ' + channel);
        $('#msgTplPreviewBody').html(html);
        $('#msgTplPreviewModal').modal('show');
    }

    /* Scroll preview modal to top each time it opens */
    $('#msgTplPreviewModal').on('shown.bs.modal', function() {
        $(this).find('.modal-body').scrollTop(0);
    });

    $(document).on('click', '.PreviewMsgTemplate', function() {
        _openTplPreview($(this).data('module-uid'), $(this).data('channel'));
    });

    $(document).on('click', '#btnAddMsgTemplate', function() {
        resetMsgForm();
        $('#msgTemplateModalTitle').text('Add Message Template');
        $('#msgTemplateModal').modal('show');
    });

    $(document).on('click', '.AddMsgTemplate', function() {
        resetMsgForm();
        $('#msgModuleUID').val($(this).data('module-uid'));
        var ch = $(this).data('channel');
        $('#msgChannel').val(ch).trigger('change');
        $('#msgTemplateModalTitle').text('Add Template — ' + $(this).data('module-name') + ' / ' + ch);
        $('#msgTemplateModal').modal('show');
    });

    $(document).on('click', '.EditMsgTemplate', function() {
        var uid = $(this).data('uid');
        resetMsgForm();
        $('#msgTemplateModalTitle').text('Edit Template');
        $('#msgModuleUID, #msgChannel, #msgSubject').prop('disabled', true);
        $('#msgBodyPlain').prop('disabled', true);
        $('#btnSaveMsgTemplate').prop('disabled', true);
        $('#msgTemplateModal').modal('show');
        ajaxLoading(0);
        $.ajax({
            url   : global_services_url + 'api/settings/getMsgTemplateDetail',
            method: 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data  : { TemplateUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function(resp) {
                ajaxLoading(1);
                /* Keep Transaction Type + Channel locked; only unlock body/subject/save */
                $('#msgSubject').prop('disabled', false);
                $('#msgBodyPlain').prop('disabled', false);
                $('#btnSaveMsgTemplate').prop('disabled', false);
                if (resp.Error) {
                    $('#msgModuleUID, #msgChannel').prop('disabled', false);
                    Swal.fire({ icon: 'error', text: resp.Message });
                    $('#msgTemplateModal').modal('hide');
                    return;
                }
                var d = resp.Data;
                $('#msgTemplateUID').val(d.TemplateUID);
                $('#msgModuleUID').val(d.ModuleUID);
                $('#msgChannel').val(d.Channel).trigger('change');
                $('#msgSubject').val(d.Subject || '');
                /* Populate BodyStyle + ThemeColor */
                var editStyle  = d.BodyStyle  || 'Plain';
                var editTheme  = d.ThemeColor || 'navy';
                $('#msgBodyStyle').val(editStyle);
                $('#msgThemeColor').val(editTheme);
                $('.msg-theme-swatch').removeClass('active');
                $('.msg-theme-swatch[data-theme="' + editTheme + '"]').addClass('active');
                $('#msgThemeColorWrap').toggleClass('d-none', editStyle !== 'Themed');
                $('#msgTemplateModalTitle').text('Edit Template — ' + (d.ModuleName || '') + ' / ' + d.Channel);
                if (d.Channel === 'Email') {
                    setMsgBody('Email', d.Body || '');
                } else {
                    $('#msgBodyPlain').val(d.Body || '');
                }
                updateMsgPreview();
            },
            error: function() {
                ajaxLoading(1);
                $('#msgModuleUID, #msgChannel, #msgSubject').prop('disabled', false);
                $('#msgBodyPlain').prop('disabled', false);
                $('#btnSaveMsgTemplate').prop('disabled', false);
                Swal.fire({ icon: 'error', text: 'Failed to load template.' });
                $('#msgTemplateModal').modal('hide');
            }
        });
    });

    function resetMsgForm() {
        _pendingEditBody = null;
        $('#msgTemplateUID').val(0);
        /* Re-enable dropdowns locked during edit */
        $('#msgModuleUID, #msgChannel').prop('disabled', false);
        $('#msgModuleUID').val('');
        $('#msgSubject').val('');
        $('#msgBodyPlain').val('');
        if (quillEditor) quillEditor.root.innerHTML = '';
        $('#msgBody').val('');
        /* Reset Body Style / Theme */
        $('#msgBodyStyle').val('Plain');
        $('#msgThemeColor').val('navy');
        $('#msgThemeColorWrap').addClass('d-none');
        $('.msg-theme-swatch').removeClass('active');
        $('.msg-theme-swatch[data-theme="navy"]').addClass('active');
        $('#msgBodyStyleRow').addClass('d-none');
        $('#msgPreviewChannelBadge').addClass('d-none');
        $('#msgPreviewBox').html('<span class="text-muted fst-italic">Preview will appear here as you type...</span>');
        $('#msgChannel').val('WhatsApp').trigger('change');
    }

    $('#btnSaveMsgTemplate').on('click', function() {
        var body = getMsgBody();
        if (!body.trim() || body === '<p><br></p>') {
            showToastNotification('Template body is required.', 'error');
            return;
        }
        var $btn = $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        $.ajax({
            url: global_services_url + 'api/settings/saveMsgTemplate', method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: {
                TemplateUID : $('#msgTemplateUID').val(),
                ModuleUID   : $('#msgModuleUID').val(),
                Channel     : $('#msgChannel').val(),
                Subject     : $('#msgSubject').val(),
                Body        : body,
                BodyStyle   : $('#msgBodyStyle').val()  || 'Plain',
                ThemeColor  : $('#msgThemeColor').val() || 'navy',
                orgId       : parseInt(JwtData.Org.OrgUID, 10),
                userId      : parseInt(JwtData.User.UserUID, 10),
            },
            success: function(resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-floppy-disk me-1"></i>Save Template');
                if (!resp.Error) {
                    $('#msgTemplateModal').modal('hide');
                    showToastNotification(resp.Message, 'success');
                    loadMsgTemplates();
                } else {
                    showToastNotification(resp.Message, 'error');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="ph ph-floppy-disk me-1"></i>Save Template');
                showToastNotification('Server error.', 'error');
            }
        });
    });

    $(document).on('click', '.DeleteMsgTemplate', function() {
        var uid   = $(this).data('uid');
        var label = $(this).data('label');
        Swal.fire({
            title: 'Delete Template?',
            text : 'Delete "' + label + '" template?',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33'
        }).then(function(r) {
            if (!r.isConfirmed) return;
            ajaxLoading(0);
            $.ajax({
                url: global_services_url + 'api/settings/deleteMsgTemplate', method: 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data: { TemplateUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
                success: function(resp) {
                    ajaxLoading(1);
                    if (!resp.Error) {
                        loadMsgTemplates();
                        Swal.fire({ icon:'success', text: resp.Message, timer:1500, showConfirmButton:false });
                    } else {
                        Swal.fire({ icon:'error', text: resp.Message });
                    }
                }, error: function() { ajaxLoading(1); }
            });
        });
    });

    loadMsgTemplates();

});
</script>
