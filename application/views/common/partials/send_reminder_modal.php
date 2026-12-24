<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!-- Send Reminder Modal — shared between invoice list + detail view -->
<div class="modal fade" id="invSendReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content h-100 d-flex flex-column">

            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10">
                        <i class="ph ph-bell-ringing text-primary modal-doc-icon-inner"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0">Send Reminder</h5>
                        <div class="text-muted srm-invoice-label"></div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="srmSendBtn">
                        <i class="ph ph-paper-plane-tilt me-1"></i> Send
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i> Close
                    </button>
                </div>
            </div>

            <div class="modal-body p-0 flex-grow-1 overflow-auto">
                <input type="hidden" id="srmTransUID" value="0">
                <input type="hidden" id="srmRuleUID" value="0">
                <input type="hidden" id="srmPrefillEmail" value="">
                <input type="hidden" id="srmToName" value="">

                <div class="p-4">

                    <!-- Section: Template -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Select Template</h5>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="srmTemplateSelect">Reminder Template</label>
                        <select id="srmTemplateSelect" class="form-select">
                            <option value="">— Select a template —</option>
                        </select>
                        <div id="srmTemplateSpinner" class="text-muted mt-2 d-none small">
                            <i class="ph ph-circle-notch ph-spin me-1"></i> Loading preview…
                        </div>
                    </div>

                    <!-- Section: Recipients -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Recipients</h5>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="srmToEmail">To</label>
                        <input type="text" id="srmToEmail" class="form-control"
                            placeholder="recipient@example.com">
                        <div class="form-text">Customer's email is pre-filled. Add more addresses separated by commas — the customer's email cannot be removed.</div>
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label" for="srmCC">CC</label>
                            <input type="text" id="srmCC" class="form-control"
                                placeholder="email1@example.com, email2@example.com">
                            <div class="form-text">Comma-separated.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="srmBCC">BCC</label>
                            <input type="text" id="srmBCC" class="form-control"
                                placeholder="email1@example.com, email2@example.com">
                            <div class="form-text">Comma-separated.</div>
                        </div>
                    </div>

                    <!-- Section: Email Content -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Email Content</h5>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="srmSubject">Subject</label>
                        <input type="text" id="srmSubject" class="form-control"
                            placeholder="Select a template above to populate" maxlength="500">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Body</label>
                        <div id="srmMailBody"></div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
