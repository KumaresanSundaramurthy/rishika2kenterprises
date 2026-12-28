<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>

                <div class="container-xxl flex-grow-1">

                    <!-- ── Workflow Rules List ──────────────────────────────── -->
                    <div class="card apex-main-card">
                        <div class="card-header d-flex align-items-center justify-content-end py-3">
                            <div class="d-flex align-items-center gap-2">
                                <a href="javascript:void(0);" id="wfrRefreshBtn" class="apex-filter-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh">
                                    <i class="ph ph-arrows-clockwise"></i>
                                </a>
                                <button class="btn btn-outline-primary btn-sm px-3" id="wfrNewBtn" type="button">
                                    <i class="ph ph-plus me-1"></i> New Rule
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0" id="wfrTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th class="wfr-col-toggle">Active</th>
                                        <th class="wfr-col-rule">Rule Name</th>
                                        <th class="wfr-col-module">Module</th>
                                        <th class="wfr-col-event">Trigger Event</th>
                                        <th class="wfr-col-count text-center">Conditions</th>
                                        <th class="wfr-col-actions text-center">Actions</th>
                                        <th class="wfr-col-manage text-center">Manage</th>
                                    </tr>
                                </thead>
                                <tbody id="wfrBody" class="r2k-tbody table-border-bottom-0">
                                    <tr id="wfrLoading">
                                        <td colspan="7" class="text-center py-4">
                                            <span class="spinner-border spinner-border-sm text-primary me-2"></span>
                                            Loading rules...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     Create / Edit Modal (4-step wizard)
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="wfrModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content h-100 d-flex flex-column">

            <!-- Modal header -->
            <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-warning bg-opacity-10">
                        <i class="ph ph-lightning text-warning modal-doc-icon-inner"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="wfrModalTitle">New Workflow Rule</h5>
                        <div class="text-muted wfr-modal-step-hint" id="wfrStepHint">Step 1 of 4 — Rule Information</div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="ph ph-x me-1"></i> Close
                </button>
            </div>

            <!-- Step indicator -->
            <div class="wfr-stepper-wrap px-4 pt-3 pb-2">
                <div class="wfr-stepper">
                    <div class="wfr-step-item wfr-step-active" data-step="1">
                        <div class="wfr-step-bubble">1</div>
                        <div class="wfr-step-lbl">Rule Info</div>
                    </div>
                    <div class="wfr-step-line"></div>
                    <div class="wfr-step-item" data-step="2">
                        <div class="wfr-step-bubble">2</div>
                        <div class="wfr-step-lbl">Trigger</div>
                    </div>
                    <div class="wfr-step-line"></div>
                    <div class="wfr-step-item" data-step="3">
                        <div class="wfr-step-bubble">3</div>
                        <div class="wfr-step-lbl">Conditions</div>
                    </div>
                    <div class="wfr-step-line"></div>
                    <div class="wfr-step-item" data-step="4">
                        <div class="wfr-step-bubble">4</div>
                        <div class="wfr-step-lbl">Actions</div>
                    </div>
                </div>
            </div>

            <!-- Modal body: step panels -->
            <div class="modal-body p-0 flex-grow-1 overflow-auto">
                <input type="hidden" id="wfrEditUID" value="0">

                <!-- ── Step 1: Rule Info ───────────────────────────────── -->
                <div class="wfr-step-panel p-4" id="wfrPanel1">
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Rule Information</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="wfrName">Rule Name <span class="text-danger">*</span></label>
                        <input type="text" id="wfrName" class="form-control" placeholder="e.g. High Value Invoice Alert" maxlength="100">
                        <div class="invalid-feedback">Rule name is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="wfrDesc">Description</label>
                        <textarea id="wfrDesc" class="form-control" rows="2" placeholder="Optional — describe what this rule does" maxlength="500"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="wfrModule">Module <span class="text-danger">*</span></label>
                        <select id="wfrModule" class="form-select">
                            <option value="">— Select Module —</option>
                        </select>
                        <div class="invalid-feedback">Please select a module.</div>
                        <div class="form-text">The rule will fire for transactions in this module only.</div>
                    </div>
                </div>

                <!-- ── Step 2: Trigger Event ───────────────────────────── -->
                <div class="wfr-step-panel p-4 d-none" id="wfrPanel2">
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Trigger Event</h5>
                    </div>
                    <p class="text-muted small mb-3">Select the event that will fire this rule.</p>

                    <div id="wfrTriggerGrid" class="wfr-trigger-grid">
                        <!-- populated by JS per module -->
                    </div>
                    <div class="text-danger small mt-2 d-none" id="wfrTriggerError">Please select a trigger event.</div>
                </div>

                <!-- ── Step 3: Conditions ──────────────────────────────── -->
                <div class="wfr-step-panel p-4 d-none" id="wfrPanel3">
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">
                            Conditions
                            <span class="badge bg-label-secondary ms-2 wfr-optional-badge">Optional</span>
                        </h5>
                    </div>
                    <p class="text-muted small mb-3">Rule fires only when conditions are met. Leave empty to always fire.</p>

                    <!-- AND / OR logic toggle -->
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="text-muted small fw-semibold">Match</span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-primary wfr-logic-btn active" data-logic="AND">ALL (AND)</button>
                            <button type="button" class="btn btn-outline-primary wfr-logic-btn" data-logic="OR">ANY (OR)</button>
                        </div>
                        <span class="text-muted small">of the following conditions</span>
                    </div>
                    <input type="hidden" id="wfrCondLogic" value="AND">

                    <div id="wfrCondRows" class="wfr-cond-rows mb-2">
                        <!-- condition rows injected by JS -->
                    </div>

                    <button type="button" class="btn btn-outline-secondary btn-sm" id="wfrAddCond">
                        <i class="ph ph-plus me-1"></i> Add Condition
                    </button>
                </div>

                <!-- ── Step 4: Actions ─────────────────────────────────── -->
                <div class="wfr-step-panel p-4 d-none" id="wfrPanel4">
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Actions <span class="text-danger">*</span></h5>
                    </div>
                    <p class="text-muted small mb-3">Define what happens when this rule fires. At least one action is required.</p>

                    <div id="wfrActionRows" class="wfr-action-rows mb-2">
                        <!-- action rows injected by JS -->
                    </div>

                    <div class="text-danger small mb-2 d-none" id="wfrActionError">At least one action is required.</div>

                    <button type="button" class="btn btn-outline-secondary btn-sm" id="wfrAddAction">
                        <i class="ph ph-plus me-1"></i> Add Action
                    </button>
                </div>

            </div><!-- /modal-body -->

            <!-- Modal footer: Back / Next / Save -->
            <div class="modal-footer border-top justify-content-between py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm wfr-invisible" id="wfrBackBtn">
                    <i class="ph ph-arrow-left me-1"></i> Back
                </button>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm px-4" id="wfrNextBtn">
                        Next <i class="ph ph-arrow-right ms-1"></i>
                    </button>
                    <button type="button" class="btn btn-success btn-sm px-4 d-none" id="wfrSaveBtn">
                        <i class="ph ph-floppy-disk me-1"></i> Save Rule
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     Delete Confirm Modal
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="wfrDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered wfr-delete-dialog">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-danger">
                    <i class="ph ph-trash me-2"></i>Delete Rule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="mb-0 small">Delete <strong id="wfrDeleteName"></strong>? This cannot be undone — all conditions and actions in this rule will also be removed.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm" id="wfrDeleteConfirm">Delete Rule</button>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     Email Body Preview Modal
══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="wfrEmailPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10">
                        <i class="ph ph-eye text-primary modal-doc-icon-inner"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0">Email Body Preview</h5>
                        <div class="text-muted wfr-modal-step-hint">Tokens highlighted in amber will be replaced with real values when sent</div>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="ph ph-x me-1"></i> Close
                </button>
            </div>
            <div class="modal-body px-4 py-3">
                <div id="wfrEmailPreviewBody" class="wfr-email-preview"></div>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     Page-scoped styles
══════════════════════════════════════════════════════════ -->
<style>
/* ── Table column widths ── */
.wfr-col-toggle  { width: 68px; }
.wfr-col-rule    { width: 220px; }
.wfr-rule-name   { max-width: 200px; }
.wfr-col-module  { width: 140px; }
.wfr-col-event   { width: 150px; }
.wfr-col-count   { width: 100px; }
.wfr-col-actions { width: 220px; }
.wfr-col-manage  { width: 90px; }

/* ── Stepper ── */
.wfr-stepper-wrap { background: var(--bs-body-bg, #fff); border-bottom: 1px solid var(--bs-border-color, #e9ecef); }
.wfr-stepper {
    display: flex;
    align-items: center;
    gap: 0;
}
.wfr-step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}
.wfr-step-bubble {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .8rem;
    font-weight: 700;
    background: var(--bs-border-color, #e9ecef);
    color: var(--bs-secondary-color, #6c757d);
    border: 2px solid var(--bs-border-color, #e9ecef);
    transition: background .2s, color .2s, border-color .2s;
}
.wfr-step-lbl {
    font-size: .7rem;
    font-weight: 600;
    color: var(--bs-secondary-color, #6c757d);
    white-space: nowrap;
    transition: color .2s;
}
.wfr-step-line {
    flex: 1;
    height: 2px;
    background: var(--bs-border-color, #e9ecef);
    margin: 0 4px;
    margin-bottom: 18px; /* align with bubble center */
    transition: background .2s;
}

/* Active step */
.wfr-step-item.wfr-step-active .wfr-step-bubble {
    background: #696cff;
    color: #fff;
    border-color: #696cff;
}
.wfr-step-item.wfr-step-active .wfr-step-lbl { color: #696cff; }

/* Completed step */
.wfr-step-item.wfr-step-done .wfr-step-bubble {
    background: #10b981;
    color: #fff;
    border-color: #10b981;
}
.wfr-step-item.wfr-step-done .wfr-step-lbl { color: #10b981; }

/* Completed connector */
.wfr-step-line.wfr-line-done { background: #10b981; }

/* Clickable steps — done steps always, all steps in edit mode */
.wfr-step-item.wfr-step-done,
.wfr-stepper--edit .wfr-step-item { cursor: pointer; user-select: none; }
.wfr-step-item.wfr-step-done:hover .wfr-step-bubble,
.wfr-stepper--edit .wfr-step-item:hover .wfr-step-bubble { opacity: .82; }

/* ── Step sub-hint ── */
.wfr-modal-step-hint {
    font-size: .72rem;
    margin-top: 2px;
}

/* ── Back btn visibility ── */
.wfr-invisible { visibility: hidden; }

/* ── Trigger event cards ── */
.wfr-trigger-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 12px;
}
.wfr-trigger-card {
    display: block;
    cursor: pointer;
}
.wfr-trigger-card input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}
.wfr-trigger-inner {
    display: flex;
    flex-direction: column;
    gap: 6px;
    padding: 16px;
    border-radius: 10px;
    border: 2px solid var(--bs-border-color, #e9ecef);
    background: var(--bs-body-bg, #fff);
    transition: border-color .15s, background .15s, box-shadow .15s;
}
.wfr-trigger-card:hover .wfr-trigger-inner {
    border-color: #696cff;
    background: rgba(105, 108, 255, .04);
}
.wfr-trigger-card.wfr-selected .wfr-trigger-inner {
    border-color: #696cff;
    background: rgba(105, 108, 255, .08);
    box-shadow: 0 0 0 3px rgba(105, 108, 255, .15);
}
.wfr-trigger-icon {
    font-size: 1.5rem;
    color: #696cff;
}
.wfr-trigger-label {
    font-weight: 700;
    font-size: .88rem;
}
.wfr-trigger-desc {
    font-size: .74rem;
    color: var(--bs-secondary-color, #6c757d);
    line-height: 1.4;
}

/* ── Condition rows ── */
.wfr-cond-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 8px;
    background: var(--bs-tertiary-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #e9ecef);
    margin-bottom: 8px;
}
.wfr-cond-field { width: 180px; flex-shrink: 0; }
.wfr-cond-op    { width: 110px; flex-shrink: 0; }
.wfr-cond-val   { flex: 1; min-width: 80px; }

/* ── Action rows ── */
.wfr-action-row {
    border: 1.5px solid var(--bs-border-color, #e9ecef);
    border-radius: 10px;
    padding: 14px 16px;
    margin-bottom: 12px;
    background: var(--bs-body-bg, #fff);
}
.wfr-action-row-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
    gap: 10px;
}
.wfr-action-type-select { width: 230px; }
.wfr-action-config { padding-top: 4px; }
.wfr-action-config .row { margin-bottom: 0; }
.wfr-config-label {
    font-size: .78rem;
    font-weight: 600;
    color: var(--bs-secondary-color, #6c757d);
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: .4px;
}
.wfr-action-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: .72rem;
    font-weight: 700;
    background: rgba(105, 108, 255, .1);
    color: #696cff;
    margin-bottom: 10px;
}

/* ── Empty state ── */
.wfr-empty-state {
    text-align: center;
    padding: 48px 20px;
}
.wfr-empty-icon {
    font-size: 2.5rem;
    color: var(--bs-secondary-color, #adb5bd);
    margin-bottom: 12px;
    display: block;
}
.wfr-empty-text {
    font-size: .9rem;
    color: var(--bs-secondary-color, #6c757d);
    margin-bottom: 4px;
}
.wfr-empty-hint {
    font-size: .78rem;
    color: var(--bs-tertiary-color, #adb5bd);
}

/* ── Status badge ── */
.wfr-status-dot {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: .78rem;
    font-weight: 600;
}
.wfr-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
}
.wfr-dot-on  { background: #10b981; }
.wfr-dot-off { background: #adb5bd; }

/* ── Optional badge ── */
.wfr-optional-badge {
    font-size: .65rem;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 20px;
    background: rgba(108, 117, 125, .12);
    color: #6c757d;
    vertical-align: middle;
}

/* ── Delete dialog ── */
.wfr-delete-dialog { max-width: 400px; }

/* ── Frozen trigger card (edit mode — non-interactive) ── */
.wfr-frozen-unselected .wfr-trigger-inner { opacity: .4; pointer-events: none; }
.wfr-frozen-selected .wfr-trigger-inner {
    border-color: #696cff;
    background: rgba(105,108,255,.08);
    box-shadow: 0 0 0 3px rgba(105,108,255,.15);
    pointer-events: none;
}
.wfr-freeze-notice {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: .78rem;
    color: var(--bs-secondary-color, #6c757d);
    background: var(--bs-tertiary-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #e9ecef);
    border-radius: 6px;
    padding: 6px 12px;
    margin-top: 10px;
}

/* ── Frozen module field ── */
.wfr-module-frozen {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 7px 12px;
    background: var(--bs-tertiary-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #dee2e6);
    border-radius: 6px;
    font-size: .9rem;
}
.wfr-lock-icon { color: var(--bs-secondary-color, #6c757d); }

/* ── Recipient pills ── */
.wfr-recipients { display: flex; flex-wrap: wrap; gap: 6px; min-height: 32px; padding: 4px 0; }
.wfr-recipient-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 8px 3px 8px;
    border-radius: 20px;
    font-size: .78rem;
    font-weight: 600;
}
.wfr-pill-txn   { background: rgba(105,108,255,.12); color: #696cff; }
.wfr-pill-user  { background: rgba(16,185,129,.12);  color: #10b981; }
.wfr-pill-email { background: rgba(255,171,0,.12);   color: #cc8800; }
.wfr-pill-remove { cursor: pointer; opacity: .6; margin-left: 2px; }
.wfr-pill-remove:hover { opacity: 1; }
.wfr-recipient-panel { min-width: 290px; }

/* ── Token button ── */
.wfr-token-btn { font-size: .78rem; white-space: nowrap; }
.wfr-token-menu { max-height: 220px; overflow-y: auto; font-size: .82rem; }
.wfr-token-menu .dropdown-item { font-family: monospace; padding: 4px 14px; }

/* ── Quill body editor — auto-height, grows with content ── */
.wfr-quill-editor .ql-editor { min-height: 140px; font-size: .88rem; }

/* ── Body style selector + theme swatches ── */
.wfr-body-style-select { min-width: 90px; }
.wfr-theme-swatch { width: 20px; height: 20px; border-radius: 50%; border: 2px solid transparent; cursor: pointer; padding: 0; transition: transform .15s, border-color .15s; flex-shrink: 0; }
.wfr-theme-swatch.active { border-color: var(--bs-primary); transform: scale(1.25); }
.wfr-theme-swatch:hover:not(.active) { transform: scale(1.1); }
.wfr-theme-swatch[data-theme="navy"]    { background: linear-gradient(135deg,#0a1628,#1a2d4f); }
.wfr-theme-swatch[data-theme="green"]   { background: linear-gradient(135deg,#0a2010,#1a4f20); }
.wfr-theme-swatch[data-theme="purple"]  { background: linear-gradient(135deg,#1a0a28,#2d1a4f); }
.wfr-theme-swatch[data-theme="crimson"] { background: linear-gradient(135deg,#280a0a,#4f1a1a); }
.wfr-theme-swatch[data-theme="slate"]   { background: linear-gradient(135deg,#2d3748,#4a5568); }

/* ── Branded email preview (matches sent email template) ── */
.wfr-branded-bg { background: #f1f5f9; padding: 20px 16px; border-radius: 8px; }
.wfr-branded-card { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 14px rgba(0,0,0,.08); }
.wfr-branded-header { background: linear-gradient(135deg,#0a1628,#1a2d4f); padding: 22px 28px; }
.wfr-branded-header[data-theme="green"]   { background: linear-gradient(135deg,#0a2010,#1a4f20); }
.wfr-branded-header[data-theme="purple"]  { background: linear-gradient(135deg,#1a0a28,#2d1a4f); }
.wfr-branded-header[data-theme="crimson"] { background: linear-gradient(135deg,#280a0a,#4f1a1a); }
.wfr-branded-header[data-theme="slate"]   { background: linear-gradient(135deg,#2d3748,#4a5568); }
.wfr-branded-org { font-size: 1rem; font-weight: 800; color: #f59e0b; }
.wfr-branded-org[data-theme="green"]   { color: #4ade80; }
.wfr-branded-org[data-theme="purple"]  { color: #c084fc; }
.wfr-branded-org[data-theme="crimson"] { color: #f87171; }
.wfr-branded-org[data-theme="slate"]   { color: #e2e8f0; }
.wfr-branded-module { margin: 4px 0 0; font-size: 0.625rem; color: rgba(255,255,255,.5); letter-spacing: 2px; text-transform: uppercase; }
.wfr-branded-body { padding: 28px; font-size: 0.84375rem; color: #374151; line-height: 1.8; }
.wfr-branded-footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 12px 28px; text-align: center; }
.wfr-branded-footer-text { margin: 0; font-size: 0.6875rem; color: #94a3b8; }

/* ── Email body preview modal ── */
.wfr-email-preview { font-size: .9rem; line-height: 1.7; color: var(--bs-body-color); }
.wfr-email-preview p { margin-bottom: .6rem; }
.wfr-preview-token { background: #fff3cd; color: #856404; border-radius: 3px; padding: 1px 4px; font-family: monospace; font-size: .82em; font-style: normal; }

/* ── Workflow modal blur when preview is open ── */
.wfr-modal-blur { filter: blur(3px); transition: filter .2s ease; pointer-events: none; }
[data-bs-theme="dark"] .wfr-quill-editor .ql-toolbar,
[data-bs-theme="dark"] .wfr-quill-editor .ql-container { border-color: var(--bs-border-color); background: var(--bs-body-bg); color: var(--bs-body-color); }
[data-bs-theme="dark"] .wfr-quill-editor .ql-toolbar .ql-stroke { stroke: var(--bs-body-color); }
[data-bs-theme="dark"] .wfr-quill-editor .ql-toolbar .ql-fill   { fill: var(--bs-body-color); }
[data-bs-theme="dark"] .wfr-quill-editor .ql-toolbar .ql-picker-label { color: var(--bs-body-color); }

/* Dark mode */
[data-bs-theme="dark"] .wfr-stepper-wrap   { background: var(--bs-body-bg); border-bottom-color: var(--bs-border-color); }
[data-bs-theme="dark"] .wfr-cond-row       { background: var(--bs-tertiary-bg); border-color: var(--bs-border-color); }
[data-bs-theme="dark"] .wfr-action-row     { background: var(--bs-body-bg); border-color: var(--bs-border-color); }
[data-bs-theme="dark"] .wfr-trigger-inner  { background: var(--bs-body-bg); border-color: var(--bs-border-color); }
[data-bs-theme="dark"] .wfr-module-frozen  { background: var(--bs-tertiary-bg); border-color: var(--bs-border-color); }
[data-bs-theme="dark"] .wfr-freeze-notice  { background: var(--bs-tertiary-bg); border-color: var(--bs-border-color); }
</style>
