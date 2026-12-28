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

<style>
/* ── Master-detail layout ───────────────────────────────────────────── */
.msg-tpl-master-detail { min-height: 520px; }

/* Left nav panel */
.msg-tpl-module-nav { width: 230px; flex-shrink: 0; border-right: 1px solid var(--bs-border-color); display: flex; flex-direction: column; }
.msg-tpl-nav-header { padding: 10px 16px; font-size: var(--r2k-text-78); font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--bs-secondary-color); border-bottom: 1px solid var(--bs-border-color); }
.msg-tpl-mod-item { display: flex; align-items: center; gap: 11px; padding: 10px 16px; cursor: pointer; border-left: 3px solid transparent; transition: background .15s, border-color .15s; }
.msg-tpl-mod-item:hover { background: var(--bs-tertiary-bg); }
.msg-tpl-mod-item.active { background: rgba(var(--bs-primary-rgb), .06); border-left-color: var(--bs-primary); }
.msg-tpl-mod-icon { width: 32px; height: 32px; border-radius: 8px; background: var(--bs-secondary-bg); display: flex; align-items: center; justify-content: center; font-size: .95rem; flex-shrink: 0; color: var(--bs-secondary-color); }
.msg-tpl-mod-item.active .msg-tpl-mod-icon { background: rgba(var(--bs-primary-rgb), .12); color: var(--bs-primary); }
.msg-tpl-mod-name { font-size: var(--r2k-text-85); font-weight: 500; line-height: 1.3; }
.msg-tpl-mod-meta { display: flex; align-items: center; gap: 3px; margin-top: 3px; }
.msg-tpl-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
.msg-tpl-dot-on { background: #22c55e; }
.msg-tpl-dot-off { background: var(--bs-border-color); }
.msg-tpl-mod-count { font-size: var(--r2k-text-78); color: var(--bs-secondary-color); margin-left: 3px; }

/* Right channel area */
.msg-tpl-channel-side { overflow: hidden; min-width: 0; }
.msg-tpl-channel-topbar { display: flex; align-items: center; justify-content: space-between; padding: 10px 20px; border-bottom: 1px solid var(--bs-border-color); }
.msg-tpl-channel-title { font-weight: 600; font-size: .95rem; }
.msg-tpl-channel-body { padding: 20px; overflow-y: auto; }

/* Placeholder (no module selected yet) */
.msg-tpl-placeholder { display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 300px; gap: 10px; color: var(--bs-secondary-color); }
.msg-tpl-placeholder-icon { font-size: 2.8rem; }
.msg-tpl-placeholder-text { font-size: var(--r2k-text-85); margin: 0; }

/* 3-column channel cards grid */
.msg-tpl-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }

/* Individual channel card */
.msg-tpl-card { border: 1px solid var(--bs-border-color); border-radius: 10px; padding: 16px; display: flex; flex-direction: column; gap: 10px; background: var(--bs-body-bg); min-height: 200px; }
.msg-tpl-card-set { border-left: 3px solid #22c55e; }
.msg-tpl-card-empty { border: 1px dashed var(--bs-border-color); }
.msg-tpl-card-top { display: flex; align-items: center; justify-content: space-between; }
.msg-tpl-card-subject { font-size: var(--r2k-text-82); color: var(--bs-secondary-color); padding-bottom: 8px; border-bottom: 1px solid var(--bs-border-color); }
.msg-tpl-card-preview { font-size: var(--r2k-text-85); line-height: 1.6; flex: 1; white-space: pre-line; }
.msg-tpl-card-date { font-size: var(--r2k-text-78); color: var(--bs-secondary-color); margin-top: auto; }
.msg-tpl-card-no-tpl { display: flex; flex-direction: column; align-items: center; padding: 20px 0 10px; gap: 8px; flex: 1; justify-content: center; }
.msg-tpl-no-icon { font-size: 2rem; color: var(--bs-border-color); }
.msg-tpl-no-text { font-size: var(--r2k-text-85); color: var(--bs-secondary-color); margin: 0; }

/* ── Template Preview Modal ─────────────────────────────────────────── */
/* Email */
.mtpv-email-wrap { display: flex; flex-direction: column; }
.mtpv-email-meta { padding: 20px 24px; border-bottom: 1px solid var(--bs-border-color); background: var(--bs-body-bg); }
.mtpv-email-row { font-size: .84rem; color: var(--bs-secondary-color); margin-bottom: 5px; display: flex; gap: 8px; align-items: baseline; }
.mtpv-email-lbl { font-weight: 600; color: var(--bs-body-color); min-width: 56px; flex-shrink: 0; }
.mtpv-email-body { padding: 24px 28px; font-size: .9rem; line-height: 1.75; background: var(--bs-body-bg); }
/* WhatsApp */
.mtpv-wa-wrap { background: #e5ddd5; }
.mtpv-wa-topbar { background: #075e54; color: #fff; padding: 10px 16px; font-size: .85rem; font-weight: 600; }
.mtpv-wa-screen { padding: 20px 16px; min-height: 180px; }
.mtpv-wa-bubble { background: #dcf8c6; border-radius: 10px 0 10px 10px; padding: 10px 14px; max-width: 85%; margin-left: auto; box-shadow: 0 1px 3px rgba(0,0,0,.12); }
.mtpv-wa-text { font-size: .88rem; line-height: 1.6; white-space: pre-wrap; }
.mtpv-wa-time { font-size: .72rem; color: #667781; text-align: right; margin-top: 4px; }
/* SMS */
.mtpv-sms-wrap { padding: 24px; background: var(--bs-tertiary-bg, #f8f9fa); display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
.mtpv-sms-label { font-size: var(--r2k-text-78); font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: var(--bs-secondary-color); }
.mtpv-sms-bubble { background: var(--bs-secondary-bg); border-radius: 4px 18px 18px 18px; padding: 12px 16px; max-width: 85%; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
.mtpv-sms-text { font-size: .88rem; line-height: 1.6; white-space: pre-wrap; }
.mtpv-sms-time { font-size: .76rem; color: var(--bs-secondary-color); }
/* Branded email preview — matches actual sent email HTML template */
.mtpv-branded-bg { background: #f1f5f9; padding: 20px 16px; }
.mtpv-branded-card { max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 14px rgba(0,0,0,.08); }
.mtpv-branded-header { background: linear-gradient(135deg,#0a1628,#1a2d4f); padding: 22px 28px; }
.mtpv-branded-org { font-size: 1rem; font-weight: 800; color: #f59e0b; }
.mtpv-branded-module { margin: 4px 0 0; font-size: 0.625rem; color: #64748b; letter-spacing: 2px; text-transform: uppercase; }
.mtpv-branded-body { padding: 28px; font-size: 0.84375rem; color: #374151; line-height: 1.8; }
.mtpv-branded-footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 28px; text-align: center; }
.mtpv-branded-footer-text { margin: 0; font-size: 0.6875rem; color: #94a3b8; }

/* ── Message Template Modal layout ─────────────────────────────────── */
.msg-tpl-dialog { height: 92vh; max-height: 92vh; margin: 4vh auto; max-width: 1300px; width: 96vw; }
.msg-tpl-body { overflow: hidden; min-height: 0; }
.msg-tpl-form-panel { flex: 0 0 50%; border-right: 1px solid var(--bs-border-color); }
.msg-tpl-preview-panel { flex: 1 1 0; background: var(--bs-tertiary-bg, #f8f9fa); }
.msg-tpl-preview-box {
    background: var(--bs-body-bg, #fff);
    border: 1px solid var(--bs-border-color);
    border-radius: 8px;
    padding: 16px;
    min-height: 200px;
    font-size: var(--r2k-text-85);
    line-height: 1.6;
}
.msg-tpl-note-box { background: #fffde7; border-radius: 6px; font-size: .76rem; color: #666; }
.msg-tpl-tokens-lbl { font-size: var(--r2k-text-78); }
.msg-tpl-textarea { font-size: var(--r2k-text-82); resize: vertical; }
.msg-tpl-quill-editor { min-height: 280px; font-size: var(--r2k-text-85); }
/* Quill editor borders */
#msgBodyEditor { border: 1px solid var(--bs-border-color); border-top: none; border-radius: 0 0 6px 6px; background: var(--bs-body-bg, #fff); }
.ql-toolbar { border: 1px solid var(--bs-border-color) !important; border-radius: 6px 6px 0 0 !important; }
.ql-container { font-size: var(--r2k-text-85) !important; }
/* Preview subject/body sections built by JS */
.msg-tpl-prev-subj { font-size: var(--r2k-text-78); color: #888; margin-bottom: 8px; padding-bottom: 8px; border-bottom: 1px solid var(--bs-border-color); }
.msg-tpl-prev-body { font-size: var(--r2k-text-85); }
.msg-tpl-prev-plain { white-space: pre-wrap; font-size: var(--r2k-text-85); }
/* Token insert dropdown */
.msg-tpl-token-menu { max-height: 260px; overflow-y: auto; min-width: 300px; }
.msg-tpl-token-menu .dropdown-item { display: flex; align-items: baseline; gap: 8px; }
.msg-tpl-token-code { font-family: var(--bs-font-monospace, monospace); font-size: var(--r2k-text-82); color: var(--bs-primary); flex-shrink: 0; }
.msg-tpl-token-desc { font-size: var(--r2k-text-78); color: var(--bs-secondary-color, #888); }
/* ── Body Style / Theme ─────────────────────────────────────────────── */
.msg-body-style-select { min-width: 90px; }
.msg-theme-swatch { width: 22px; height: 22px; border-radius: 50%; border: 2px solid transparent; cursor: pointer; padding: 0; transition: transform .15s, border-color .15s; }
.msg-theme-swatch.active { border-color: var(--bs-primary); transform: scale(1.2); }
.msg-theme-swatch:hover:not(.active) { transform: scale(1.1); }
.msg-theme-swatch[data-theme="navy"]    { background: linear-gradient(135deg,#0a1628,#1a2d4f); }
.msg-theme-swatch[data-theme="green"]   { background: linear-gradient(135deg,#0a2010,#1a4f20); }
.msg-theme-swatch[data-theme="purple"]  { background: linear-gradient(135deg,#1a0a28,#2d1a4f); }
.msg-theme-swatch[data-theme="crimson"] { background: linear-gradient(135deg,#280a0a,#4f1a1a); }
.msg-theme-swatch[data-theme="slate"]   { background: linear-gradient(135deg,#2d3748,#4a5568); }
/* Themed header colour variants (data-theme on .mtpv-branded-header) */
.mtpv-branded-header[data-theme="green"]   { background: linear-gradient(135deg,#0a2010,#1a4f20); }
.mtpv-branded-header[data-theme="purple"]  { background: linear-gradient(135deg,#1a0a28,#2d1a4f); }
.mtpv-branded-header[data-theme="crimson"] { background: linear-gradient(135deg,#280a0a,#4f1a1a); }
.mtpv-branded-header[data-theme="slate"]   { background: linear-gradient(135deg,#2d3748,#4a5568); }
/* Accent colour for org name inside themed header */
.mtpv-branded-org[data-theme="green"]   { color: #4ade80; }
.mtpv-branded-org[data-theme="purple"]  { color: #c084fc; }
.mtpv-branded-org[data-theme="crimson"] { color: #f87171; }
.mtpv-branded-org[data-theme="slate"]   { color: #e2e8f0; }
/* ── Live Preview channel badge ─────────────────────────────────────── */
.msg-preview-channel-badge { font-size: var(--r2k-text-78); font-weight: 600; padding: 2px 10px; border-radius: 20px; letter-spacing: .3px; }
.msg-preview-ch-email    { background: rgba(13,110,253,.1);  color: #0d6efd; }
.msg-preview-ch-whatsapp { background: rgba(37,211,102,.1);  color: #25d366; }
.msg-preview-ch-sms      { background: rgba(108,117,125,.1); color: #6c757d; }
</style>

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
