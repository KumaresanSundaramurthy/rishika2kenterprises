<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header'); ?>

                <div class="container-xxl flex-grow-1 container-p-y pt-2">

<style>
.sdb-plan-card {
    border-radius: 16px;
    border: 1.5px solid var(--bs-border-color, #e8e8e8);
    background: var(--bs-card-bg, #fff);
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.sdb-plan-band { height: 5px; background: linear-gradient(90deg, #f97316, #ea580c); }
.sdb-plan-body { padding: 1.5rem 1.75rem 1.75rem; }
.sdb-plan-icon {
    width: 52px; height: 52px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(249,115,22,.12); flex-shrink: 0;
}
.sdb-plan-icon i { font-size: 1.5rem; color: #f97316; }
.sdb-plan-name { font-size: 1.15rem; font-weight: 800; line-height: 1.2; }
.sdb-status-pill {
    display: inline-flex; align-items: center;
    font-size: var(--r2k-text-70); font-weight: 700; letter-spacing: .05em; text-transform: uppercase;
    padding: .2rem .65rem; border-radius: 99px;
}
.sdb-plan-sub { font-size: var(--r2k-text-md); color: var(--bs-secondary-color, #6c757d); margin-top: .2rem; }
.sdb-metric-row { display: flex; flex-wrap: wrap; gap: .75rem; margin-top: 1.25rem; }
.sdb-metric {
    flex: 1 1 120px;
    background: var(--bs-body-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #e8e8e8);
    border-radius: 10px; padding: .7rem 1rem;
}
.sdb-metric-label { font-size: var(--r2k-text-70); text-transform: uppercase; letter-spacing: .07em; color: var(--bs-secondary-color, #888); font-weight: 600; margin-bottom: .2rem; }
.sdb-metric-value { font-size: .95rem; font-weight: 700; }
.sdb-metric-value.danger { color: #dc2626; }
.sdb-progress-wrap { margin-top: 1.25rem; }
.sdb-progress-labels { display: flex; justify-content: space-between; margin-bottom: .4rem; }
.sdb-progress-labels span { font-size: var(--r2k-text-75); color: var(--bs-secondary-color, #888); }
.sdb-progress-track { height: 8px; border-radius: 99px; background: var(--bs-border-color, #e8e8e8); overflow: hidden; }
.sdb-progress-fill { height: 100%; border-radius: 99px; background: linear-gradient(90deg, #22c55e, #16a34a); width: 0%; transition: width .6s ease; }
.sdb-action-row { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1.5px solid var(--bs-border-color, #e8e8e8); }
.sdb-action-row .btn { font-size: var(--r2k-text-md); padding: .4rem .9rem; }

.sdb-billing-card {
    border-radius: 16px;
    border: 1.5px solid var(--bs-border-color, #e8e8e8);
    background: var(--bs-card-bg, #fff);
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.06);
}
.sdb-billing-header {
    padding: 1rem 1.5rem;
    border-bottom: 1.5px solid var(--bs-border-color, #e8e8e8);
    display: flex; align-items: center; justify-content: space-between;
}
.sdb-billing-header h6 { font-size: var(--r2k-text-85); font-weight: 700; text-transform: uppercase; letter-spacing: .07em; color: var(--bs-secondary-color, #888); margin: 0; }
.sdb-table { width: 100%; border-collapse: collapse; }
.sdb-table th {
    font-size: var(--r2k-text-sm); text-transform: uppercase; letter-spacing: .06em;
    color: var(--bs-secondary-color, #888); font-weight: 600;
    padding: .6rem 1rem; border-bottom: 1.5px solid var(--bs-border-color, #e8e8e8);
    white-space: nowrap; background: var(--bs-body-bg, #fafafa);
}
.sdb-table td { padding: .75rem 1rem; font-size: .83rem; border-bottom: 1px solid var(--bs-border-color, #f0f0f0); vertical-align: middle; }
.sdb-table tr:last-child td { border-bottom: none; }
.sdb-table tr:hover td { background: var(--bs-body-bg, #fafafa); }
.sdb-type-pill { display: inline-block; font-size: var(--r2k-text-xs); font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: .15rem .5rem; border-radius: 99px; }
.sdb-type-new      { background: #dbeafe; color: #1d4ed8; }
.sdb-type-renewal  { background: #dcfce7; color: #15803d; }
.sdb-type-upgrade  { background: #ede9fe; color: #6d28d9; }
.sdb-type-downgrade{ background: #fef9c3; color: #854d0e; }
.sdb-type-manual   { background: #f1f5f9; color: #475569; }
.sdb-type-trial    { background: #f1f5f9; color: #475569; }
.sdb-empty-state { padding: 3.5rem 1.5rem; text-align: center; }
.sdb-empty-icon { width: 60px; height: 60px; border-radius: 16px; background: rgba(105,108,255,.08); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; }
.sdb-empty-icon i { font-size: 1.6rem; color: #696cff; }

/* Readonly display fields inside modals */
.sdb-readonly-field {
    background: var(--bs-tertiary-bg, #f8f9fa);
    color: var(--bs-secondary-color, #6c757d);
    cursor: default;
    border-color: var(--bs-border-color, #dee2e6);
}
.sdb-readonly-field:focus { box-shadow: none; border-color: var(--bs-border-color, #dee2e6); }
.sdb-gross-total-field {
    background: var(--bs-tertiary-bg, #f8f9fa);
    cursor: default;
    border-color: var(--bs-border-color, #dee2e6);
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--bs-body-color);
}
.sdb-gross-total-field:focus { box-shadow: none; border-color: var(--bs-border-color, #dee2e6); }
.sdb-prorate-box {
    background: var(--bs-body-bg, #f8f9fa);
    border: 1px solid var(--bs-border-color, #e8e8e8);
    border-radius: 10px;
    padding: .7rem 1rem;
    font-size: var(--r2k-text-md);
}
.sdb-prorate-row { display: flex; justify-content: space-between; align-items: center; padding: .2rem 0; color: var(--bs-secondary-color, #6c757d); }
.sdb-prorate-divider { border-top: 1px dashed var(--bs-border-color, #dee2e6); margin: .4rem 0; }
.sdb-final-amount-field {
    background: var(--bs-tertiary-bg, #f8f9fa);
    cursor: default;
    border-color: #696cff;
    font-size: 1.5rem;
    font-weight: 800;
    color: #696cff;
}
.sdb-final-amount-field:focus { box-shadow: none; border-color: #696cff; }

/* Renew modal — plan selection cards */
.srn-plan-card {
    border: 2px solid var(--bs-border-color, #dee2e6);
    border-radius: 12px; padding: 1rem 1.25rem; cursor: pointer;
    transition: border-color .15s, box-shadow .15s;
    background: var(--bs-card-bg, #fff); position: relative;
}
.srn-plan-card:hover { border-color: #696cff; box-shadow: 0 0 0 3px rgba(105,108,255,.1); }
.srn-plan-card.srn-selected { border-color: #696cff; background: rgba(105,108,255,.05); box-shadow: 0 0 0 3px rgba(105,108,255,.18); }
.srn-plan-card.srn-is-current { border-color: #22c55e; background: rgba(34,197,94,.04); }
.srn-plan-card.srn-is-current:hover { border-color: #696cff; background: rgba(105,108,255,.05); }
.srn-plan-name { font-weight: 800; font-size: 1rem; }
.srn-plan-cycle { font-size: var(--r2k-text-md); color: var(--bs-secondary-color, #888); margin-top: .15rem; }
.srn-plan-price { font-size: 1.1rem; font-weight: 700; color: #696cff; margin-top: .4rem; }
.srn-current-badge {
    font-size: .65rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
    color: #15803d; background: #dcfce7; padding: .15rem .5rem;
    border-radius: 99px; display: inline-block; margin-left: .4rem; vertical-align: middle;
}
.srn-check-icon {
    position: absolute; top: .75rem; right: .75rem;
    width: 22px; height: 22px; border-radius: 50%;
    background: #696cff; display: none;
    align-items: center; justify-content: center;
}
.srn-plan-card.srn-selected .srn-check-icon { display: flex; }
.srn-check-icon i { font-size: .8rem; color: #fff; }

/* Renew modal — Step 2 confirmation card */
.srn-confirm-card { border: 1.5px solid var(--bs-border-color,#dee2e6); border-radius: 12px; overflow: hidden; }
.srn-confirm-header {
    padding: 1rem 1.25rem;
    background: rgba(105,108,255,.06);
    border-bottom: 1.5px solid var(--bs-border-color,#dee2e6);
    display: flex; justify-content: space-between; align-items: center;
}
.srn-confirm-plan-name { font-weight: 800; font-size: 1.05rem; }
.srn-confirm-plan-sub { font-size: var(--r2k-text-md); color: var(--bs-secondary-color,#888); margin-top: .25rem; }
.srn-confirm-plan-icon { width: 44px; height: 44px; border-radius: 12px; background: rgba(105,108,255,.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.srn-confirm-plan-icon i { font-size: 1.3rem; color: #696cff; }
.srn-confirm-breakdown { padding: 1rem 1.25rem; }
.srn-confirm-row { display: flex; justify-content: space-between; align-items: center; padding: .3rem 0; font-size: var(--r2k-text-md); color: var(--bs-secondary-color,#6c757d); }
.srn-confirm-divider { border-top: 1px dashed var(--bs-border-color,#dee2e6); margin: .6rem 0; }
.srn-confirm-total-row { display: flex; justify-content: space-between; align-items: center; padding: .3rem 0; font-weight: 800; font-size: 1.15rem; color: #696cff; }

/* Skeleton shimmer */
.sdb-skeleton {
    background: linear-gradient(90deg, var(--bs-border-color,#e8e8e8) 25%, var(--bs-body-bg,#f4f4f4) 50%, var(--bs-border-color,#e8e8e8) 75%);
    background-size: 200% 100%;
    animation: sdb-shimmer 1.4s infinite;
    border-radius: 4px;
    display: inline-block;
    height: 14px;
}
@keyframes sdb-shimmer { to { background-position: -200% 0; } }
</style>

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
