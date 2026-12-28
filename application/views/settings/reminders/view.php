<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs5.min.css">

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>

                <div class="container-xxl flex-grow-1">

                    <!-- ── Manual Reminders ──────────────────────────────── -->
                    <div class="card apex-main-card rmd-card-manual mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rmd-section-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="ph ph-envelope-simple"></i>
                                </div>
                                <div>
                                    <div class="rmd-section-title">Manual Reminders</div>
                                    <div class="text-muted rmd-section-desc">Email templates you can send on demand from an invoice's details page.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="javascript:void(0);" id="manualRefreshBtn" class="apex-filter-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                                <button class="btn btn-outline-primary btn-sm px-3" id="manualAddBtn" type="button">
                                    <i class="ph ph-plus me-1"></i> New Template
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0" id="manualTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:35%;">Name</th>
                                        <th>Description</th>
                                        <th class="text-center" style="width:90px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="manualBody" class="r2k-tbody table-border-bottom-0">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- ── Automated Reminders ───────────────────────────── -->
                    <div class="card apex-main-card rmd-card-auto">
                        <div class="card-header d-flex align-items-center justify-content-between py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rmd-section-icon bg-warning bg-opacity-10 text-warning">
                                    <i class="ph ph-bell-ringing"></i>
                                </div>
                                <div>
                                    <div class="rmd-section-title">Automated Reminders</div>
                                    <div class="text-muted rmd-section-desc">Rules that automatically email customers when an invoice is due or overdue.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="javascript:void(0);" id="autoRefreshBtn" class="apex-filter-btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                                <button class="btn btn-outline-primary btn-sm px-3" id="autoAddBtn" type="button">
                                    <i class="ph ph-plus me-1"></i> New Rule
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0" id="autoTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:30%;">Name</th>
                                        <th>Schedule</th>
                                        <th>Subject</th>
                                        <th style="width:110px;">Status</th>
                                        <th class="text-center" style="width:90px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="autoBody" class="r2k-tbody table-border-bottom-0">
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

<!-- Edit / Create Reminder Modal -->
<div class="modal fade" id="rmdModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content h-100 d-flex flex-column">

            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10">
                        <i class="ph ph-bell text-primary modal-doc-icon-inner"></i>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" id="rmdModalTitle">New Reminder</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="rmdSaveBtn">
                        <i class="ph ph-floppy-disk me-1"></i> Save
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i> Close
                    </button>
                </div>
            </div>

            <div class="modal-body p-0 flex-grow-1 overflow-auto">
                <input type="hidden" id="rmdEditUID" value="0">

                <div class="p-4">

                    <!-- Section: Reminder Settings -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Reminder Settings</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="rmdName">Reminder Name</label>
                        <input type="text" id="rmdName" class="form-control" placeholder="e.g. Payment Reminder" maxlength="100">
                    </div>

                    <!-- Schedule row — hidden for manual type -->
                    <div id="rmdScheduleSection" class="mb-3">
                        <label class="form-label" for="rmdDays">Remind me</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="number" id="rmdDays" class="form-control rmd-days-input" min="0" max="365" value="0">
                            <span class="text-muted flex-shrink-0">day(s)</span>
                            <select id="rmdDirection" class="form-select rmd-direction-select">
                                <option value="before">Before</option>
                                <option value="on">On</option>
                                <option value="after">After</option>
                            </select>
                            <span class="text-muted flex-shrink-0">due date</span>
                        </div>
                    </div>

                    <!-- Section: Recipients -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Recipients</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="rmdFrom">From (Reply-To)</label>
                        <input type="email" id="rmdFrom" class="form-control"
                            placeholder="e.g. accounts@yourcompany.com">
                        <div class="form-text">Replies from customers will come to this address. Leave blank to use the super admin email.</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="rmdCC">CC</label>
                            <input type="text" id="rmdCC" class="form-control"
                                placeholder="email1@example.com, email2@example.com">
                            <div class="form-text">Comma-separated email addresses.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="rmdBCC">BCC</label>
                            <input type="text" id="rmdBCC" class="form-control"
                                placeholder="email1@example.com, email2@example.com">
                            <div class="form-text">Comma-separated email addresses.</div>
                        </div>
                    </div>

                    <!-- Section: Email Template -->
                    <div class="card-header modal-header-center-sticky p-1 mb-3">
                        <h5 class="modal-title mb-0">Email Template</h5>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="rmdSubject">Email Subject</label>
                        <input type="text" id="rmdSubject" class="form-control"
                            placeholder="e.g. Payment Reminder: Invoice {{InvoiceNo}} due on {{DueDate}}" maxlength="500">
                    </div>

                    <div class="mb-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="form-label mb-0" for="rmdMailBody">Email Body</label>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ph ph-code me-1"></i> Insert Placeholder
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><h6 class="dropdown-header">Customer</h6></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{CustomerName}}">Customer Name</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header">Invoice</h6></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{InvoiceNo}}">Invoice Number</a></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{InvoiceDate}}">Invoice Date</a></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{DueDate}}">Due Date</a></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{DueAmount}}">Due Amount</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header">Company</h6></li>
                                    <li><a class="dropdown-item rmd-placeholder" href="#" data-token="{{CompanyName}}">Company Name</a></li>
                                </ul>
                            </div>
                        </div>
                        <div id="rmdMailBody"></div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Delete Confirm Modal -->
<div class="modal fade" id="rmdDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-rmd-delete">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-danger"><i class="ph ph-trash me-2"></i>Delete Reminder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="mb-0 small">Delete <strong id="rmdDeleteName"></strong>? This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm" id="rmdDeleteConfirm">Delete</button>
            </div>
        </div>
    </div>
</div>
