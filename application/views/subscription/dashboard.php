<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header'); ?>

                <div class="container-xxl flex-grow-1 container-p-y pt-2">

<link rel="stylesheet" href="/assets/css/subscription-styles.css">


                    <!-- Current Plan Card -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="sdb-plan-card">
                                <div class="sdb-plan-band" id="planBand"></div>
                                <div class="sdb-plan-body">

                                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="sdb-plan-icon" id="planIcon">
                                                <i class="ph ph-crown"></i>
                                            </div>
                                            <div>
                                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                                    <span class="sdb-plan-name" id="planName">
                                                        <span class="sdb-skeleton" style="width:130px;">&nbsp;</span>
                                                    </span>
                                                    <span class="sdb-status-pill" id="statusPill" style="display:none;"></span>
                                                </div>
                                                <div class="sdb-plan-sub" id="planSub">
                                                    <span class="sdb-skeleton" style="width:190px;">&nbsp;</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="sdb-action-row" style="margin-top:0;padding-top:0;border-top:none;">
                                            <button class="btn btn-outline-secondary d-none" id="btnRenewPlan">
                                                <i class="ph ph-arrows-clockwise me-1"></i>Renew
                                            </button>
                                            <button class="btn btn-warning d-none" id="btnResumePayment">
                                                <i class="ph ph-credit-card me-1"></i>Resume Payment
                                            </button>
                                            <button class="btn btn-outline-primary" id="btnChangePlan">
                                                <i class="ph ph-trend-up me-1" id="icoChangePlan"></i><span id="lblChangePlan">Upgrade Plan</span>
                                            </button>
                                            <a href="<?= site_url('subscription/plans') ?>" class="btn btn-primary">
                                                <i class="ph ph-list-checks me-1"></i>Browse Plans
                                            </a>
                                        </div>
                                    </div>

                                    <div class="sdb-metric-row">
                                        <div class="sdb-metric">
                                            <div class="sdb-metric-label">Start Date</div>
                                            <div class="sdb-metric-value" id="metricStart">—</div>
                                        </div>
                                        <div class="sdb-metric">
                                            <div class="sdb-metric-label">End Date</div>
                                            <div class="sdb-metric-value" id="metricEnd">—</div>
                                        </div>
                                        <div class="sdb-metric">
                                            <div class="sdb-metric-label">Days Remaining</div>
                                            <div class="sdb-metric-value" id="metricDays">—</div>
                                        </div>
                                        <div class="sdb-metric">
                                            <div class="sdb-metric-label">Plan Duration</div>
                                            <div class="sdb-metric-value" id="metricDuration">—</div>
                                        </div>
                                    </div>

                                    <div class="d-none mt-3" id="pendingUpgradeAlert">
                                        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:rgba(255,193,7,.12);border:1px solid rgba(255,193,7,.35);">
                                            <i class="ph ph-warning text-warning fs-5"></i>
                                            <span class="text-warning fw-semibold" style="font-size:var(--r2k-text-md);" id="pendingUpgradeMsg">You have a pending upgrade payment. Complete it to activate your new plan.</span>
                                        </div>
                                    </div>

                                    <div class="sdb-progress-wrap d-none" id="progressWrap">
                                        <div class="sdb-progress-labels">
                                            <span>Plan usage</span>
                                            <span id="progressLabel"></span>
                                        </div>
                                        <div class="sdb-progress-track">
                                            <div class="sdb-progress-fill" id="progressFill"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Billing History -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="sdb-billing-card">
                                <div class="sdb-billing-header">
                                    <h6>Billing History</h6>
                                </div>
                                <div id="billingHistoryWrap">
                                    <div class="text-center py-4">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /container -->
            </div>

            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- Renew / Reactivate Plan Modal -->
<div class="modal fade" id="renewPlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <!-- Step 1: Plan selection -->
            <div id="renewStep1">
                <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                    <div class="d-flex align-items-center gap-3">
                        <div class="modal-doc-icon bg-primary bg-opacity-10">
                            <i class="ph ph-arrows-clockwise text-primary modal-doc-icon-inner"></i>
                        </div>
                        <h5 class="modal-title mb-0">Select a Plan</h5>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Cancel
                    </button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" style="font-size:var(--r2k-text-md);">Choose a plan to renew. You can keep your current plan or select a different one.</p>
                    <div id="renewPlanCards" class="row g-3">
                        <div class="col-12 text-center py-3">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Confirmation -->
            <div id="renewStep2" style="display:none;">
                <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                    <div class="d-flex align-items-center gap-3">
                        <div class="modal-doc-icon bg-success bg-opacity-10">
                            <i class="ph ph-check-circle text-success modal-doc-icon-inner"></i>
                        </div>
                        <h5 class="modal-title mb-0">Confirm Renewal</h5>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-primary" id="btnConfirmRenew">
                            <span class="spinner-border spinner-border-sm d-none me-1" id="spinRenew"></span>
                            <i class="ph ph-check me-1"></i>Confirm &amp; Pay
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnRenewBack">
                            <i class="ph ph-arrow-left me-1"></i>Back
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                            <i class="ph ph-x me-1"></i>Cancel
                        </button>
                    </div>
                </div>
                <div class="modal-body p-3">
                    <div class="srn-confirm-card">
                        <div class="srn-confirm-header">
                            <div>
                                <div class="srn-confirm-plan-name" id="inpRenewPlanName"></div>
                                <div class="srn-confirm-plan-sub">
                                    <i class="ph ph-calendar-blank me-1"></i>Expires on <strong id="inpRenewEndDate"></strong>
                                </div>
                            </div>
                            <div class="srn-confirm-plan-icon"><i class="ph ph-crown"></i></div>
                        </div>
                        <div class="srn-confirm-breakdown">
                            <div class="srn-confirm-row">
                                <span>Taxable Amount</span>
                                <span id="inpRenewAmount">—</span>
                            </div>
                            <div class="srn-confirm-row">
                                <span>GST (<span id="lblRenewTaxRate">18</span>%)</span>
                                <span id="inpRenewTax">—</span>
                            </div>
                            <div class="srn-confirm-divider"></div>
                            <div class="srn-confirm-total-row">
                                <span>Total Payable</span>
                                <span id="inpRenewTotal">—</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-none" id="renewUpgradeInfo">
                        <div class="d-flex align-items-start gap-2 px-3 py-2 rounded-3" style="background:rgba(105,108,255,.08);border:1px solid rgba(105,108,255,.3);">
                            <i class="ph ph-trend-up fs-5 mt-1" style="color:#696cff;flex-shrink:0;"></i>
                            <div>
                                <div class="fw-semibold" style="font-size:var(--r2k-text-md);color:#696cff;">Plan Upgrade</div>
                                <div style="font-size:var(--r2k-text-md);color:var(--bs-secondary-color,#6c757d);">You are upgrading to a higher plan. Additional modules and features will be unlocked once the payment is confirmed.</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 d-none" id="renewDowngradeWarn">
                        <div class="d-flex align-items-start gap-2 px-3 py-2 rounded-3" style="background:rgba(234,88,12,.08);border:1px solid rgba(234,88,12,.3);">
                            <i class="ph ph-warning fs-5 mt-1" style="color:#ea580c;flex-shrink:0;"></i>
                            <div>
                                <div class="fw-semibold" style="font-size:var(--r2k-text-md);color:#ea580c;">Downgrade Warning</div>
                                <div style="font-size:var(--r2k-text-md);color:var(--bs-secondary-color,#6c757d);">Some modules or features available in your current plan may be disabled after switching to this plan. Please review your module access before confirming.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Change Plan Modal -->
<div class="modal fade" id="changePlanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10" id="icoChangePlanModal">
                        <i class="ph ph-trend-up text-primary modal-doc-icon-inner"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="changePlanModalTitle">Upgrade Plan</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="btnConfirmPlanChange">
                        <span class="spinner-border spinner-border-sm d-none me-1" id="spinPlanChange"></span>
                        <i class="ph ph-check me-1"></i>Confirm
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Cancel
                    </button>
                </div>
            </div>

            <div class="modal-body">
                <form id="frmChangePlan">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Plan <span class="text-danger">*</span></label>
                        <select class="form-select" id="selPlanChange" required>
                            <option value="">-- Loading plans... --</option>
                        </select>
                    </div>

                    <!-- Full plan price (always shown) -->
                    <div class="row g-2 mb-3">
                        <div class="col">
                            <label class="form-label fw-semibold">Amount</label>
                            <input type="text" class="form-control sdb-readonly-field" id="inpPlanAmount" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label fw-semibold">Tax</label>
                            <input type="text" class="form-control sdb-readonly-field" id="inpPlanTax" readonly>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Gross Total</label>
                        <input type="text" class="form-control sdb-gross-total-field" id="inpPlanTotal" readonly>
                    </div>

                    <!-- Pro-ration breakdown (shown only when upgrading an active plan) -->
                    <div class="d-none mt-3" id="proratedBreakdownWrap">
                        <div class="sdb-prorate-box">
                            <div class="sdb-prorate-row">
                                <span>Days remaining in current plan</span>
                                <span id="lblDaysRemaining">—</span>
                            </div>
                            <div class="sdb-prorate-row">
                                <span>Unused plan credit</span>
                                <span class="text-success" id="lblPlanCredit">—</span>
                            </div>
                            <div class="sdb-prorate-divider"></div>
                            <div class="sdb-prorate-row">
                                <span class="fw-semibold">Deduction</span>
                                <span class="fw-semibold text-danger" id="lblPlanDeduction">—</span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label fw-semibold">Amount to Pay</label>
                            <input type="text" class="form-control sdb-final-amount-field" id="inpFinalAmount" readonly>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
