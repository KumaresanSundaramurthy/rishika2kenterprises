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

