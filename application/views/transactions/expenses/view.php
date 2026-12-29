<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>
                <?php
                $cur          = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                $cntAll       = 0;
                $amtAll       = 0;
                $cntPending   = 0;
                $amtPending   = 0;
                $cntPaid      = 0;
                $amtPaid      = 0;
                $cntCancelled = 0;

                $categories   = $Categories   ?? [];
                $paymentTypes = $PaymentTypes ?? [];
                $bankAccounts = $BankAccounts ?? [];
                $dec          = (int)($JwtData->GenSettings->DecimalPoints ?? 2);
                ?>

                        <?php $showUserBtn = is_array($OrgUsers ?? null) && count($OrgUsers) > 1; ?>

                        <!-- Filter Row -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="searchExpenseData" placeholder="Expense # or category...">
                            </div>
                            <a href="javascript:void(0);" id="expCatFilterBtn" class="apex-filter-btn" title="Filter by Category"><i class="ph ph-squares-four me-1"></i>Category</a>
                            <a href="javascript:void(0);" id="expStatusFilterBtn" class="apex-filter-btn" title="Filter by Status"><i class="ph ph-arrows-left-right me-1"></i>Status</a>
                            <a href="javascript:void(0);" id="expModeFilterBtn" class="apex-filter-btn" title="Filter by Mode"><i class="ph ph-credit-card me-1"></i> Payment Mode</a>
                            <?php if (count($OrgUsers ?? []) > 1): ?>
                            <a href="javascript:void(0);" id="expUserFilterBtn" class="apex-filter-btn" title="Filter by User">
                                <i class="ph ph-user me-1"></i>Updated By</a>
                            <?php endif; ?>
                            <?php $this->load->view('common/transactions/date_filter_btn'); ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                            <?php if (($RoleModuleActions['delete'] ?? 1) != 0): ?>
                            <div class="btn-group d-none" id="ActionsDD-Div">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ph ph-sliders"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end r2k-export-menu r2k-actions-menu">
                                    <li class="d-none" id="DeleteOption"><a class="dropdown-item text-danger" href="javascript:void(0);" id="btnDelete"><i class="ph ph-trash me-2"></i>Delete</a></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="expManageCatBtn">
                                <i class="ph ph-squares-four me-1"></i>Categories
                            </button>
                            <?php if (($RoleModuleActions['create'] ?? 1) != 0): ?>
                            <a href="<?= site_url('expenses/create') ?>" class="btn btn-primary">
                                <i class="ph ph-plus me-1"></i>Add Expense
                            </a>
                            <?php endif; ?>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)): ?>
                        <div class="apex-stats-strip">
                            <a href="javascript:void(0);" class="apex-stat-item active" data-status="All" data-stat-filter="All" style="--stat-color:#a855f7">
                                <div class="apex-stat-icon" style="background:#fdf4ff"><i class="ph ph-receipt" style="color:#a855f7"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">All Expenses</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo number_format($cntAll); ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal((float)$amtAll); ?></span>
                                    </div>
                                </div>
                            </a>
                            <a href="javascript:void(0);" class="apex-stat-item" data-status="Pending" data-stat-filter="Pending" style="--stat-color:#f97316">
                                <div class="apex-stat-icon" style="background:#fff7ed"><i class="ph ph-clock" style="color:#f97316"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Pending</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo number_format($cntPending); ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal((float)$amtPending); ?></span>
                                    </div>
                                </div>
                            </a>
                            <a href="javascript:void(0);" class="apex-stat-item" data-status="Paid" data-stat-filter="Paid" style="--stat-color:#16a34a">
                                <div class="apex-stat-icon" style="background:#dcfce7"><i class="ph ph-check-circle" style="color:#16a34a"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Paid</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo number_format($cntPaid); ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal((float)$amtPaid); ?></span>
                                    </div>
                                </div>
                            </a>
                            <a href="javascript:void(0);" class="apex-stat-item" data-status="Cancelled" data-stat-filter="Cancelled" style="--stat-color:#64748b">
                                <div class="apex-stat-icon" style="background:#f1f5f9"><i class="ph ph-x-circle" style="color:#64748b"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Cancelled</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo number_format($cntCancelled); ?></span>
                                        <span class="apex-stat-amount">&nbsp;</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php endif; ?>

                <div class="container-xxl flex-grow-1">
                    <!-- ── Main Card ── -->
                    <div class="card apex-main-card">

                        <!-- Tabs Row -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs gap-1" id="expStatusTabs" role="tablist">
                                <li class="nav-item"><a class="nav-link active exp-status-tab" data-status="All"       href="javascript:void(0);">All       <span class="exp-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link exp-status-tab"        data-status="Pending"   href="javascript:void(0);">Pending   <span class="exp-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link exp-status-tab"        data-status="Paid"      href="javascript:void(0);">Paid      <span class="exp-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link exp-status-tab"        data-status="Cancelled" href="javascript:void(0);">Cancelled <span class="exp-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                            </ul>
                        </div>

                        <!-- Select-all banner -->
                        <div id="expSelectAllBanner" class="r2k-select-all-banner d-none">
                            <span id="expSelectAllMsg"></span>
                            <a href="javascript:void(0);" id="expSelectAllLink" class="ms-2"></a>
                            <a href="javascript:void(0);" id="expSelectAllClear" class="ms-2 d-none">Clear selection</a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="expTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px"><div class="form-check mb-0"><input class="form-check-input table-chkbox expHeaderCheck" type="checkbox"></div></th>
                                        <th class="<?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Number" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Expense # <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Number"></i></th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Amount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Amount <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Amount"></i></th>
                                        <th>Category / Notes</th>
                                        <th>Status</th>
                                        <th>Mode</th>
                                        <th>Last Updated</th>
                                        <th class="text-center" style="width:50px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0">
                                </tbody>
                            </table>
                        </div>

                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center expPagination apex-pag-sticky r2k-pag-hidden" id="expPagination">
                        </div>
                    </div>


                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     Expense Add / Edit Modal
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade modal-select2-search" id="expenseModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 modal-header-center-sticky trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon" style="background:#fef3c7;">
                        <i class="ph ph-receipt modal-doc-icon-inner" style="color:#d97706;"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="expModalTitle">Add Expense</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="expSaveBtn">
                        <i class="ph ph-check me-1"></i>Save
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Close
                    </button>
                </div>
            </div>

            <!-- Hidden state -->
            <input type="hidden" id="emUID" value="0">

            <!-- Body -->
            <div class="modal-body p-3">
                <div class="row g-3">

                    <!-- ── Left Column ──────────────────────────────────── -->
                    <div class="col-lg-8" id="emFormColumn">

                        <!-- Basic Details -->
                        <div class="card mb-3">
                            <div class="card-header py-2">
                                <h6 class="mb-0">Basic Details</h6>
                            </div>
                            <div class="card-body">

                                <!-- Amount -->
                                <div id="emAmountAddWrap" class="mb-3">
                                    <label class="form-label fw-semibold">Expense Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><?php echo $cur; ?></span>
                                        <input type="number" class="form-control form-control-lg" id="emAmount" placeholder="0">
                                    </div>
                                </div>
                                <div id="emAmountEditWrap" class="mb-3" style="display:none;">
                                    <label class="form-label fw-semibold r2k-text-82" style="color:#6b7280">Expense Amount</label>
                                    <div id="emAmountDisplay" class="fw-bold" style="font-size:1.6rem;color:#111827;letter-spacing:-.5px;"></div>
                                </div>

                                <!-- Date + Category -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Expense Date</label>
                                        <input type="date" class="form-control" id="emDate">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Category
                                            <button type="button" class="btn btn-link p-0 ms-1 text-primary" id="emAddCategoryBtn"
                                                    style="font-size:var(--r2k-text-75);vertical-align:baseline;" title="Add new category">
                                                <i class="ph ph-plus-circle"></i> New
                                            </button>
                                        </label>
                                        <select class="form-select" id="emCategory">
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo (int)$cat->CategoryUID; ?>">
                                                    <?php echo htmlspecialchars($cat->CategoryName); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="mb-0">
                                    <label class="form-label fw-semibold">Notes</label>
                                    <textarea class="form-control" id="emNotes" rows="3" placeholder="Notes or description..."></textarea>
                                </div>

                            </div>
                        </div>

                        <!-- Attachments -->
                        <div class="card mb-0">
                            <div class="card-body p-3">
                                <h6 class="mb-2 fw-semibold">
                                    <i class="ph ph-paperclip me-1 text-muted"></i>Attach Files
                                    <small class="text-muted fw-normal ms-1">(Max 3, 3 MB each)</small>
                                </h6>
                                <div class="dropzone needsclick p-3 dz-clickable w-100" id="expAttachDropzone">
                                    <div class="dz-message needsclick text-center">
                                        <i class="upload-icon mb-3"></i>
                                        <p class="h5 needsclick mb-2">Drag and drop files here</p>
                                        <p class="h4 text-body-secondary fw-normal mb-0">or click to browse (max 3 MB per file)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ── Right Column ─────────────────────────────────── -->
                    <div class="col-lg-4" id="emPaymentColumn">

                        <!-- Payment -->
                        <div class="card mb-0">
                            <div class="card-header py-2">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Payment</h6>
                                    <button type="button" id="emMarkPaidBtn"
                                            class="btn btn-sm btn-outline-secondary" style="min-width:130px;">
                                        <i class="ph ph-credit-card me-1"></i>Mark as Paid
                                    </button>
                                </div>
                            </div>

                            <div id="emPaymentSection" style="display:none;">
                                <div class="card-body">

                                    <!-- Payment Date -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold r2k-text-85">Payment Date</label>
                                        <input type="date" class="form-control" id="emPmtDate">
                                    </div>

                                    <!-- Payment Type pills -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold r2k-text-85">Payment Type</label>
                                        <div class="d-flex flex-wrap gap-2" id="emPmtTypePills">
                                            <?php if (!empty($paymentTypes)): ?>
                                                <?php foreach ($paymentTypes as $pt): ?>
                                                    <button type="button" class="btn btn-sm pmt-pill btn-outline-secondary"
                                                            data-uid="<?php echo (int)$pt->PaymentTypeUID; ?>"
                                                            data-name="<?php echo htmlspecialchars($pt->PaymentTypeName); ?>">
                                                        <?php echo htmlspecialchars($pt->PaymentTypeName); ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <?php foreach (['UPI','Cash','Card','Net Banking','Cheque','EMI'] as $i => $pn): ?>
                                                    <button type="button" class="btn btn-sm pmt-pill btn-outline-secondary"
                                                            data-uid="<?php echo $i + 1; ?>"
                                                            data-name="<?php echo $pn; ?>">
                                                        <?php echo $pn; ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <input type="hidden" id="emPmtTypeUID" value="">
                                    </div>

                                    <!-- Bank Account (hidden for Cash) -->
                                    <div class="mb-3" id="emBankSection">
                                        <label class="form-label fw-semibold r2k-text-85">Bank / Account</label>
                                        <select class="form-select" id="emBankUID">
                                            <option value="">None / Not Applicable</option>
                                            <?php foreach ($bankAccounts as $ba): ?>
                                                <option value="<?php echo (int)$ba->BankAccountUID; ?>">
                                                    <?php echo htmlspecialchars($ba->AccountName); ?>
                                                    <?php echo !empty($ba->BankName) ? ' — ' . htmlspecialchars($ba->BankName) : ''; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Payment Notes -->
                                    <div class="mb-0">
                                        <label class="form-label fw-semibold r2k-text-85">Payment Notes</label>
                                        <textarea class="form-control" id="emPmtNotes" rows="2"
                                                  placeholder="Reference, cheque no., UTR..."></textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div><!-- /row -->
            </div><!-- /modal-body -->

        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     Expense Detail View Modal
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="expDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 modal-header-center-sticky trans-theme">
                <div class="d-flex align-items-center gap-3 flex-wrap flex-grow-1 me-2">
                    <div class="modal-doc-icon" style="background:#fef3c7;">
                        <i class="ph ph-receipt modal-doc-icon-inner" style="color:#d97706;"></i>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-bold r2k-text-90" id="edDocNumber"></span>
                        <span class="text-muted r2k-text-82" id="edDocDate"></span>
                        <span class="fw-semibold r2k-text-90" id="edDocAmount"></span>
                        <span id="edDocBadge"></span>
                        <span class="text-muted r2k-text-md" id="edDocPmt"></span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="edBody">
                <div class="text-center py-5"><span class="spinner-border text-warning"></span></div>
            </div>
        </div>
    </div>
</div>

<!-- Category Manager Modal -->
<div class="modal fade" id="expCatManagerModal" tabindex="-1" aria-hidden="true"
     style="backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);">
    <div class="modal-dialog modal-dialog-scrollable" style="max-width:640px;">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-doc-icon" style="background:#dcfce7;">
                        <i class="ph ph-squares-four modal-doc-icon-inner" style="color:#16a34a;"></i>
                    </div>
                    <h5 class="modal-title mb-0">Manage Categories</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="expAddNewCatFromMgr">
                        <i class="ph ph-plus me-1"></i>Add New
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Close
                    </button>
                </div>
            </div>
            <div class="modal-body p-0">
                <div class="px-3 pt-3 pb-2">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="ph ph-magnifying-glass"></i></span>
                        <input type="text" id="catMgrSearch" class="form-control" placeholder="Search categories...">
                        <button type="button" id="catMgrSearchClear" class="btn btn-outline-secondary d-none" title="Clear search">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
                <ul class="list-group list-group-flush" id="catMgrList" style="min-height:150px;max-height:380px;overflow-y:auto;">
                    <li class="list-group-item text-center py-4">
                        <span class="spinner-border spinner-border-sm text-success"></span>
                    </li>
                </ul>
                <div class="d-flex justify-content-center py-2 px-2" id="catMgrPagination" style="background:#f8f9fb;border-top:1px solid #e9eaec;"></div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('transactions/expenses/partials/_add_category_modal'); ?>

<?php
$rpAccentColor = '#d97706'; $rpAccentBg = '#fef3c7';
$rpPartyIcon   = 'ph-receipt'; $rpDocLabel = 'Expense';
$rpTotalIcon   = 'ph-receipt'; $rpBtnLabel = 'Mark as Paid';
$this->load->view('common/transactions/payment_modal');
?>

<?php $this->load->view('common/transactions/footer'); ?>

<?php $this->load->view('common/filter_panels/col_filter_box', ['ColFilterConfig' => [
    'id'         => 'expCatFilterBox',
    'triggerId'  => 'expCatFilterBtn',
    'title'      => 'Category',
    'icon'       => 'ph ph-squares-four',
    'filterKey'  => 'CategoryUIDs',
    'checkClass' => 'exp-cat-chk',
    'items'      => array_map(function($c) {
        return ['value' => (string)(int)$c->CategoryUID, 'label' => $c->CategoryName];
    }, $categories ?? []),
]]); ?>

<!-- ── Status Filter Box ─────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'expStatusFilterBox',
        'triggerId'  => 'expStatusFilterBtn',
        'title'      => 'Status',
        'icon'       => 'ph ph-check-circle',
        'filterKey'  => 'StatusList',
        'checkClass' => 'exp-sf-chk',
        'items'      => [
            ['value' => 'Pending',   'label' => 'Pending'],
            ['value' => 'Partial',   'label' => 'Partial'],
            ['value' => 'Paid',      'label' => 'Paid'],
            ['value' => 'Cancelled', 'label' => 'Cancelled'],
        ],
    ],
]); ?>

<!-- ── Mode Filter Box ───────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'expModeFilterBox',
        'triggerId'  => 'expModeFilterBtn',
        'title'      => 'Payment Mode',
        'icon'       => 'ph ph-credit-card',
        'filterKey'  => 'PaymentTypeUIDs',
        'checkClass' => 'exp-mf-chk',
        'items'      => array_map(function($t) {
            return ['value' => (string)$t->PaymentTypeUID, 'label' => $t->PaymentTypeName];
        }, $paymentTypes ?? []),
    ],
]); ?>

<!-- Filter panels (body-level to avoid overflow clipping) -->
<?php if ($showUserBtn): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'expUserFilterBox',
        'triggerId'  => 'expUserFilterBtn',
        'checkClass' => 'exp-user-chk',
        'title'      => 'Updated By',
        'OrgUsers'   => $OrgUsers,
    ],
]); ?>
<?php endif; ?>

<script src="/js/core/pagination.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/transactions/expenses.js"></script>

<script>
var _pageActions = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;
const ModuleId     = 114;
const ModuleTable  = '#expTable';
const ModulePag    = '.expPagination';
const ModuleHeader = '.expHeaderCheck';
const ModuleRow    = '.expCheck';

$(function () {
    'use strict';

    var _pt = sessionStorage.getItem('pendingToast');
    if (_pt) {
        try { var _t = JSON.parse(_pt); showToastNotification(_t.message, _t.type); } catch (e) {}
        sessionStorage.removeItem('pendingToast');
    }

    Filter['Status'] = 'All';

    getExpensesDetails();

    // TODO: replace with Redis cache read once role-module-actions cache is implemented
    if (_pageActions && _pageActions.create === 0) {
        var _expTbody = document.querySelector('#expTable tbody');
        if (_expTbody) {
            new MutationObserver(function () {
                $('.addExpenseBtn').hide();
            }).observe(_expTbody, { childList: true });
        }
    }

    // ── Expense Category Filter (TransColFilter) ─────────────────────────────
    var _expCatData = <?php echo json_encode(array_map(function($c) {
        return ['uid' => (int)$c->CategoryUID, 'name' => $c->CategoryName];
    }, $categories)); ?>;

    var expCatColFilter = new TransColFilter({
        boxId     : 'expCatFilterBox',
        triggerId : 'expCatFilterBtn',
        filterKey : 'CategoryUIDs',
        onApply   : function () {
            var s = expCatColFilter.getState();
            if (s.CategoryUIDs && s.CategoryUIDs.length) Filter['CategoryUIDs'] = s.CategoryUIDs.map(function (v) { return parseInt(v, 10); });
            else delete Filter['CategoryUIDs'];
            PageNo = 1; getExpensesDetails();
        }
    });

    function _rebuildExpCatFilter() {
        var selected = $('.exp-cat-chk:checked').map(function () { return $(this).val(); }).get();
        var html = '';
        _expCatData.forEach(function (c) {
            var isChk = selected.indexOf(String(c.uid)) !== -1 ? ' checked' : '';
            html += '<label class="catg-list-item">' +
                '<input class="form-check-input exp-cat-chk" type="checkbox" value="' + c.uid + '"' + isChk + '>' +
                '<span>' + $('<span>').text(c.name).html() + '</span>' +
                '</label>';
        });
        if (!html) html = '<div class="text-muted text-center py-3 r2k-text-md">No categories</div>';
        $('#expCatFilterBox .catg-list').html(html);
    }
    // ────────────────────────────────────────────────────────────────────────

    // ── Status filter (TransColFilter) ───────────────────────────────────────
    var expStatusFilter = new TransColFilter({
        boxId       : 'expStatusFilterBox',
        triggerId   : 'expStatusFilterBtn',
        filterKey   : 'StatusList',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = expStatusFilter.getState()['StatusList'] || [];
            if (vals.length) Filter['StatusList'] = vals; else delete Filter['StatusList'];
            PageNo = 1; getExpensesDetails();
        }
    });

    // ── Payment Mode filter (TransColFilter) ─────────────────────────────────
    var expModeFilter = new TransColFilter({
        boxId       : 'expModeFilterBox',
        triggerId   : 'expModeFilterBtn',
        filterKey   : 'PaymentTypeUIDs',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = expModeFilter.getState()['PaymentTypeUIDs'] || [];
            if (vals.length) Filter['PaymentTypeUIDs'] = vals.map(function (v) { return parseInt(v, 10); }); else delete Filter['PaymentTypeUIDs'];
            PageNo = 1; getExpensesDetails();
        }
    });

    // Lazy-load payment types on first click (Upstash global → AJAX fallback)
    var _expModeFilterPromise = null;
    $(document).on('click', '#expModeFilterBtn', function () {
        if (_expModeFilterPromise) return;
        _expModeFilterPromise = loadCachedFilterData('payment-types', '/payments/getPaymentTypes')
            .then(function (types) {
                expModeFilter.setItems(types.map(function (t) {
                    return { value: String(t.PaymentTypeUID), label: t.Name };
                }));
            })
            .catch(function () { _expModeFilterPromise = null; });
    });

    // ── Updated By filter (TransColFilter) ───────────────────────────────────
    <?php if ($showUserBtn): ?>
    var expUserFilter = new TransColFilter({
        boxId       : 'expUserFilterBox',
        triggerId   : 'expUserFilterBtn',
        filterKey   : 'UpdatedByUIDs',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = expUserFilter.getState()['UpdatedByUIDs'] || [];
            if (vals.length) Filter['UpdatedByUIDs'] = vals.map(function (v) { return parseInt(v, 10); }); else delete Filter['UpdatedByUIDs'];
            PageNo = 1; getExpensesDetails();
        }
    });
    <?php endif; ?>

    var expCurSymbol    = '<?php echo addslashes($cur); ?>';
    var expDecPoints    = <?php echo (int)$dec; ?>;
    var expDropzone     = null;
    var _expIsEdit      = false;
    var _noBankTypes    = ['Cash'];
    var fpExpDate       = null;
    var fpExpPmtDate    = null;
    var _expPickersInit = false;

    function _syncSticky() {}

    // Init shared payment modal
    initRecordPaymentModal(
        <?php echo json_encode(array_map(function($t) {
            return ['PaymentTypeUID' => (int)$t->PaymentTypeUID, 'Name' => (string)$t->PaymentTypeName, 'IsCash' => (int)$t->IsCash];
        }, $paymentTypes)); ?>,
        <?php echo json_encode(array_values(array_map(function($b) {
            return ['BankAccountUID' => (int)$b->BankAccountUID, 'BankName' => (string)$b->BankName, 'AccountName' => (string)$b->AccountName, 'IsDefault' => (int)$b->IsDefault];
        }, $bankAccounts))); ?>,
        expCurSymbol
    );
    window.rpAfterSuccess = function (resp) {
        if (resp.SummaryStats) _updateStatCards(resp.SummaryStats);
        _syncSticky();
    };

    // ── List helpers ─────────────────────────────────────────
    window._updateStatCards = function (stats) {
        if (!$('.apex-stats-strip').length) return;
        var pending   = stats.Pending   || { count: 0, amount: 0 };
        var partial   = stats.Partial   || { count: 0, amount: 0 };
        var paid      = stats.Paid      || { count: 0, amount: 0 };
        var cancelled = stats.Cancelled || { count: 0, amount: 0 };
        var pendingCount  = pending.count  + partial.count;
        var pendingAmount = pending.amount + partial.amount;
        var allCount  = pendingCount + paid.count + cancelled.count;
        var allAmount = pendingAmount + paid.amount;

        $('[data-stat-filter="All"]       .apex-stat-count').text(allCount);
        $('[data-stat-filter="All"]       .apex-stat-amount').text(expCurSymbol + ' ' + _fmtNum(allAmount));
        $('[data-stat-filter="Pending"]   .apex-stat-count').text(pendingCount);
        $('[data-stat-filter="Pending"]   .apex-stat-amount').text(expCurSymbol + ' ' + _fmtNum(pendingAmount));
        $('[data-stat-filter="Paid"]      .apex-stat-count').text(paid.count);
        $('[data-stat-filter="Paid"]      .apex-stat-amount').text(expCurSymbol + ' ' + _fmtNum(paid.amount));
        $('[data-stat-filter="Cancelled"] .apex-stat-count').text(cancelled.count);
    };

    function _fmtNum(val) {
        return parseFloat(val || 0).toLocaleString('en-IN', { minimumFractionDigits: expDecPoints, maximumFractionDigits: expDecPoints });
    }

    function _svcParams(extra) {
        return $.extend({
            orgId    : parseInt(JwtData.Org.OrgUID, 10),
            userId   : parseInt(JwtData.User.UserUID, 10),
            branchId : parseInt(JwtData.Org.BranchUID, 10) || 1,
        }, extra);
    }

    function _postStatusUpdate(uid, status) {
        $.ajax({
            url    : global_services_url + 'api/expenses/updateExpenseStatus',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ ExpenseUID: uid, Status: status }),
            success: function (resp) {
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                showToastNotification(resp.Message, 'success');
                getExpensesDetails();
            },
            error: function () { showToastNotification('Failed to update status.', 'error'); }
        });
    }

    function _clearExpStatusFilter() {
        delete Filter['StatusList'];
        expStatusFilter.reset();
    }

    // ── Stat card click ──────────────────────────────────────
    $(document).on('click', '.apex-stat-item[data-stat-filter]', function () {
        var status = $(this).data('stat-filter') || 'All';
        $('.apex-stat-item').removeClass('active');
        $(this).addClass('active');
        $('.exp-status-tab').removeClass('active');
        $('.exp-status-tab[data-status="' + status + '"]').addClass('active');
        _clearExpStatusFilter();
        Filter.Status = status; PageNo = 1; getExpensesDetails();
    });

    // ── Status tab click ─────────────────────────────────────
    $(document).on('click', '.exp-status-tab', function (e) {
        e.preventDefault();
        SelectedUIDs = []; _expClearSelectAll(); MultipleDeleteOption();
        var status = $(this).data('status') || 'All';
        $('.exp-status-tab').removeClass('active');
        $(this).addClass('active');
        $('.apex-stat-item').removeClass('active');
        $('.apex-stat-item[data-stat-filter="' + status + '"]').addClass('active');
        _clearExpStatusFilter();
        Filter.Status = status; PageNo = 1; getExpensesDetails();
    });

    $(document).on('click', '.PageRefresh', function (e) {
        e.preventDefault(); PageNo = 1; getExpensesDetails();
    });

    $('#searchExpenseData').on('input', debounce(function () {
        Filter.Name = $.trim($(this).val()); PageNo = 1; getExpensesDetails();
    }, 1500));

    $(document).on('click', '.date-option', function () {
        var range = $(this).data('range') || '';
        if (range === 'custom') return;
        var dates = getDateRange(range);
        Filter.DateFrom = dates.from; Filter.DateTo = dates.to;
        var _lbl = $.trim($(this).clone().children('.df-date-preview').remove().end().text());
        if (_lbl) $('#dateFilterLabel').text(_lbl);
        $('.date-option').removeClass('active'); $(this).addClass('active');
        PageNo = 1; getExpensesDetails();
    });

    $(document).on('click', '.col-sortable', function () {
        var col = $(this).data('sort');
        var $th = $(this);
        if (Filter.SortBy !== col) {
            Filter.SortBy  = col;
            Filter.SortDir = 'ASC';
        } else if (Filter.SortDir === 'ASC') {
            Filter.SortDir = 'DESC';
        } else {
            delete Filter.SortBy;
            delete Filter.SortDir;
        }
        $('.col-sortable').each(function () {
            $(this).attr('data-bs-title', 'Click for ascending order');
            var tt = bootstrap.Tooltip.getInstance(this);
            if (tt) { tt.dispose(); new bootstrap.Tooltip(this); }
        });
        $('.sort-icon').removeClass('ph-arrow-up ph-arrow-down').addClass('ph-arrows-down-up');
        if (Filter.SortBy) {
            var icon    = Filter.SortDir === 'ASC' ? 'ph-arrow-up' : 'ph-arrow-down';
            var tipText = Filter.SortDir === 'ASC' ? 'Click for descending order' : 'Click to remove sorting';
            $('.sort-icon[data-col="' + col + '"]').removeClass('ph-arrows-down-up').addClass(icon);
            $th.attr('data-bs-title', tipText);
            var tt = bootstrap.Tooltip.getInstance($th[0]);
            if (tt) { tt.dispose(); new bootstrap.Tooltip($th[0]); }
        }
        PageNo = 1;
        getExpensesDetails();
    });

    $(document).on('click', '.expPagination .r2k-pag-btn', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'), 10);
        if (pg && pg !== PageNo) { PageNo = pg; _expClearSelectAll(); getExpensesDetails(); }
    });

    // ── Row actions ──────────────────────────────────────────
    // ── Payment history panel ────────────────────────────────────────────────
    var _expPayPanelUID = null;
    var $expPayPanel    = $('#payDetailPanel');
    var $expPayBody     = $('#payDetailBody');
    var $expPayTitle    = $('#payPanelTitle');

    function _openExpPayPanel($trigger) {
        var transUID = $trigger.data('trans-uid');
        var transNum = $trigger.data('trans-num') || '';

        var rect   = $trigger[0].getBoundingClientRect();
        var panelW = 290;
        var left   = rect.left;
        var top    = rect.bottom + 6;
        if (left + panelW + 16 > window.innerWidth) left = window.innerWidth - panelW - 16;

        $expPayTitle.text(transNum ? 'Payments — ' + transNum : 'Payments');
        $expPayBody.html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>');
        $expPayPanel.css({ top: top, left: left }).show();
        _expPayPanelUID = transUID;

        $.ajax({
            url    : global_services_url + 'api/expenses/getPaymentHistory',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ TransUID: transUID }),
            success: function (resp) {
                if (resp && !resp.Error && resp.Payments && resp.Payments.length) {
                    var html = '';
                    resp.Payments.forEach(function (p, i) {
                        if (i > 0) html += '<hr style="margin:8px 0;border-color:#f0f0f0;">';
                        var amt  = parseFloat(p.Amount || 0).toLocaleString('en-IN', { minimumFractionDigits: expDecPoints, maximumFractionDigits: expDecPoints });
                        var date = '';
                        if (p.CreatedOn) {
                            var d = new Date(p.CreatedOn.replace(' ', 'T'));
                            date  = ('0' + d.getDate()).slice(-2) + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + d.getFullYear();
                        }
                        html += '<div class="d-flex justify-content-between align-items-start gap-2">';
                        html += '  <div style="min-width:0;">';
                        html += '    <div class="r2k-text-82" style="font-weight:600;color:#d97706">' + expCurSymbol + ' ' + amt + '</div>';
                        html += '    <div class="r2k-text-75" style="color:#566a7f">' + (p.PaymentTypeName || '—') + '</div>';
                        if (date) html += '  <div class="r2k-text-sm" style="color:#aaa;margin-top:1px">' + date + '</div>';
                        html += '  </div>';
                        html += '</div>';
                    });
                    $expPayBody.html(html);
                } else {
                    $expPayBody.html('<p class="text-muted mb-0 r2k-text-md">No payments found.</p>');
                }
            },
            error: function () {
                $expPayBody.html('<p class="text-danger mb-0 r2k-text-md">Failed to load payments.</p>');
            }
        });
    }

    $(document).on('click', '.pay-mode-clickable', function (e) {
        if ($(e.target).closest('.transPayAttachBtn').length) return;
        e.stopPropagation();
        var transUID = $(this).data('trans-uid');
        if (_expPayPanelUID === transUID && $expPayPanel.is(':visible')) { $expPayPanel.hide(); _expPayPanelUID = null; return; }
        _openExpPayPanel($(this));
    });
    $(document).on('click', '#payPanelClose', function (e) { e.stopPropagation(); $expPayPanel.hide(); _expPayPanelUID = null; });
    $(document).on('click', function (e) {
        if ($expPayPanel.is(':visible') && !$(e.target).closest('#payDetailPanel, .pay-mode-clickable').length) {
            $expPayPanel.hide(); _expPayPanelUID = null;
        }
    });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { $expPayPanel.hide(); _expPayPanelUID = null; } });
    // ────────────────────────────────────────────────────────────────────────

    $(document).on('click', '.expMarkPaid', function () {
        var uid     = $(this).data('uid');
        var num     = $(this).data('num')     || '';
        var date    = $(this).data('date')    || '';
        var total   = parseFloat($(this).data('total'))   || 0;
        var paid    = parseFloat($(this).data('paid'))    || 0;
        var pending = parseFloat($(this).data('pending')) || total;
        window.rpOpenModal({
            transUID  : uid,
            submitUrl : global_services_url + 'api/expenses/recordPayment',
            docNum    : num,
            docDate   : date,
            total     : total,
            paid      : paid,
            pending   : pending,
        });
    });

    $(document).on('click', '.expCancel', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Cancel Expense?',
            html: num ? 'Cancel <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Yes, Cancel'
        }).then(function (r) { if (r.isConfirmed) _postStatusUpdate(uid, 'Cancelled'); });
    });

    $(document).on('click', '.expDelete', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Delete Expense?',
            html: num ? 'Delete <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url    : global_services_url + 'api/expenses/deleteExpense',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : _svcParams({ ExpenseUID: uid }),
                success: function (resp) {
                    if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                    showToastNotification(resp.Message || 'Expense deleted.', 'success');
                    getExpensesDetails();
                },
                error: function () { showToastNotification('Failed to delete expense.', 'error'); }
            });
        });
    });

    // ── View Detail (expense number click) ───────────────────
    $(document).on('click', '.expViewDetail', function () {
        var $el    = $(this);
        var uid    = $el.data('uid');
        var num    = $el.data('num')    || '';
        var date   = $el.data('date')   || '';
        var amount = $el.data('amount') || '';
        var status = $el.data('status') || '';
        var badge  = $el.data('badge')  || '';
        var icon   = $el.data('icon')   || 'ph ph-circle';
        var pmt    = $el.data('pmt')    || '';

        $('#edDocNumber').text(num);
        $('#edDocDate').text(date);
        $('#edDocAmount').text(amount);
        $('#edDocBadge').html('<span class="trans-badge ' + badge + '"><i class="' + icon + ' r2k-text-md"></i> ' + status + '</span>');
        $('#edDocPmt').text(pmt ? '· ' + pmt : '');

        $('#edBody').html('<div class="text-center py-5"><span class="spinner-border text-warning"></span></div>');
        new bootstrap.Modal($('#expDetailModal')[0]).show();

        $.ajax({
            url    : global_services_url + 'api/expenses/getExpenseDetail',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ ExpenseUID: uid }),
            success: function (resp) {
                if (resp.Error) {
                    $('#edBody').html('<div class="alert alert-danger m-3">' + resp.Message + '</div>');
                    return;
                }
                var d = resp.Data;

                function fmtDate(val) {
                    if (!val) return 'N/A';
                    var dt = new Date(val);
                    return isNaN(dt.getTime()) ? val : dt.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
                }
                function esc(v) { return $('<span>').text(v || '').html(); }

                var pmtHtml = '';
                if (d.PaymentTypeName) {
                    pmtHtml += '<div class="mb-2"><span class="badge bg-label-primary r2k-text-75" style="padding:3px 10px"><i class="ph ph-credit-card me-1"></i>' + esc(d.PaymentTypeName) + '</span></div>';
                }
                var pmtRows = [];
                if (d.PaymentDate)      pmtRows.push('<i class="ph ph-calendar me-1" style="color:#94a3b8;"></i>' + esc(fmtDate(d.PaymentDate)));
                if (d.BankName)         pmtRows.push('<i class="ph ph-bank me-1 r2k-text-70" style="color:#94a3b8"></i>' + esc(d.BankName));
                if (d.BankAccountName)  pmtRows.push('<span style="padding-left:14px;">' + esc(d.BankAccountName) + '</span>');
                if (d.AccountNumber)    pmtRows.push('<span class="font-monospace" style="padding-left:14px;letter-spacing:.05em">' + esc(d.AccountNumber) + '</span>');
                if (d.PaymentReference) pmtRows.push('<i class="ph ph-hash me-1" style="color:#94a3b8;"></i>Ref: <span style="font-weight:600;">' + esc(d.PaymentReference) + '</span>');
                if (pmtRows.length) pmtHtml += '<div class="r2k-text-78" style="color:#475569;line-height:2.1">' + pmtRows.join('<br>') + '</div>';

                var taxHtml = '';
                if (parseInt(d.TaxApplicable))  taxHtml += ' <span class="badge bg-label-info r2k-text-65">Tax ' + esc(d.TaxPercentage) + '%</span>';
                if (parseInt(d.TDSApplicable))  taxHtml += ' <span class="badge bg-label-warning r2k-text-65">TDS ' + esc(d.TDSPercentage) + '%</span>';

                var boxS = 'background:#f8fafc;border:1px solid #e9ecef;border-radius:8px;padding:12px 14px;height:100%;';
                var lb   = 'font-size:var(--r2k-text-65);font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-bottom:6px;';
                var valS = 'font-size:.93rem;font-weight:600;color:#1e293b;line-height:1.3;';

                function field(label, content, extraValStyle) {
                    return '<div class="col-sm-6"><div style="' + boxS + '">' +
                               '<div style="' + lb + '">' + label + '</div>' +
                               '<div style="' + valS + (extraValStyle || '') + '">' + content + '</div>' +
                           '</div></div>';
                }
                function field12(label, content) {
                    return '<div class="col-12"><div style="' + boxS + '">' +
                               '<div style="' + lb + '">' + label + '</div>' +
                               '<div class="r2k-text-88" style="color:#374151;line-height:1.6">' + content + '</div>' +
                           '</div></div>';
                }

                var html = '<div class="p-3"><div class="row g-2">';
                html += field('Expense Date', esc(fmtDate(d.ExpenseDate)));
                html += field('Amount', expCurSymbol + ' ' + parseFloat(d.Amount || 0).toFixed(expDecPoints) + taxHtml, 'font-size:1.05rem;');
                html += field('Category', d.CategoryName
                    ? '<span class="badge text-bg-light border r2k-text-78" style="font-weight:600;padding:5px 10px">' + esc(d.CategoryName) + '</span>'
                    : '<span class="text-muted r2k-text-85" style="font-weight:400">Not set</span>');
                html += field('Created On', esc(fmtDate(d.CreatedOn)));
                if (pmtHtml) {
                    html += '<div class="col-12"><div style="' + boxS + 'border-left:3px solid #6366f1;">' +
                                '<div style="' + lb + '">Payment Details</div>' + pmtHtml +
                            '</div></div>';
                } else {
                    html += field('Payment', '<span class="text-muted r2k-text-85" style="font-weight:400">No payment recorded</span>');
                }
                if (d.Notes)        html += field12('Notes', esc(d.Notes));
                if (d.PaymentNotes) html += field12('Payment Notes', esc(d.PaymentNotes));
                html += '<div class="col-12"><div class="r2k-text-75" style="color:#94a3b8;padding:8px 2px 0;border-top:1px solid #f1f5f9">' +
                            'Last updated' +
                            (d.UpdatedByName ? ' by <span style="color:#475569;font-weight:600;">' + esc(d.UpdatedByName) + '</span>' : '') +
                            (d.UpdatedOn ? ' &middot; ' + esc(fmtDate(d.UpdatedOn)) : '') +
                        '</div></div>';
                html += '</div></div>';
                $('#edBody').html(html);
            },
            error: function () {
                $('#edBody').html('<div class="alert alert-danger m-3">Failed to load expense details.</div>');
            }
        });
    });

    // ── Mark as Cancelled (from Paid dropdown) ───────────────
    $(document).on('click', '.expMarkCancelled', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Mark as Cancelled?',
            html: num ? 'Cancel <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Yes, Cancel'
        }).then(function (r) { if (r.isConfirmed) _postStatusUpdate(uid, 'Cancelled'); });
    });

    // ── Clone expense ────────────────────────────────────────
    $(document).on('click', '.expClone', function () {
        var uid = $(this).data('uid');
        $.ajax({
            url    : global_services_url + 'api/expenses/getExpenseDetail',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ ExpenseUID: uid }),
            success: function (resp) {
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                var d = resp.Data;
                _resetExpModal();
                initExpDropzone();
                $('#expModalTitle').text('Clone Expense');
                $('#emAmount').val(d.Amount || '');
                if (fpExpDate) fpExpDate.setDate(new Date().toISOString().slice(0, 10), false);
                else $('#emDate').val(new Date().toISOString().slice(0, 10));
                $('#emCategory').val(d.CategoryUID || '');
                if ($.fn.select2 && $('#emCategory').data('select2')) $('#emCategory').trigger('change');
                $('#emNotes').val(d.Notes || '');
                new bootstrap.Modal($('#expenseModal')[0]).show();
                setTimeout(function () { $('#emAmount').focus(); }, 400);
            }
        });
    });

    // ══════════════════════════════════════════════════════════
    // Modal — Dropzone init
    // ══════════════════════════════════════════════════════════
    function initExpDropzone() {
        var el = $('#expAttachDropzone')[0];
        if (!el) return;
        if (el.dropzone)  { try { el.dropzone.destroy();  } catch (e) {} }
        if (expDropzone)  { try { expDropzone.destroy();  } catch (e) {} expDropzone = null; }
        Dropzone.instances = Dropzone.instances.filter(function (d) { return d.element !== el; });
        $(el).removeClass('dz-started');

        expDropzone = new Dropzone(el, {
            url: '#',
            autoProcessQueue: false,
            parallelUploads: 3,
            maxFilesize: 3,
            maxFiles: 3,
            acceptedFiles: '.pdf,.png,.jpg,.jpeg',
            addRemoveLinks: true,
            previewTemplate: `
                <div class="dz-preview dz-file-preview">
                    <div class="dz-details">
                        <div class="dz-thumbnail">
                            <img data-dz-thumbnail>
                            <span class="dz-nopreview">No preview</span>
                            <div class="dz-success-mark"></div>
                            <div class="dz-error-mark"></div>
                            <div class="dz-error-message"><span data-dz-errormessage></span></div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
                            </div>
                        </div>
                        <div class="dz-filename" data-dz-name></div>
                        <div class="dz-size" data-dz-size></div>
                    </div>
                </div>`,
            init: function () {
                var dz = this;
                dz.on('addedfile', function (file) {
                    var totalSize = 0;
                    dz.files.forEach(function (f) { totalSize += f.size; });
                    if (totalSize > 9 * 1024 * 1024) {
                        dz.removeFile(file);
                        Swal.fire({ icon: 'error', title: 'File too large', text: 'Total upload size cannot exceed 9 MB (3 files × 3 MB).' });
                    }
                });
                dz.on('error', function (file, message) {
                    if (file.size > dz.options.maxFilesize * 1024 * 1024) {
                        Swal.fire({ icon: 'error', title: 'File too large', text: 'Each file must be 3 MB or smaller.' });
                        dz.removeFile(file);
                    }
                });
                dz.on('maxfilesexceeded', function (file) {
                    dz.removeFile(file);
                    Swal.fire({ icon: 'error', title: 'Limit Reached', text: 'Maximum 3 files allowed.' });
                });
            }
        });
    }

    // ══════════════════════════════════════════════════════════
    // Modal — Reset & Populate
    // ══════════════════════════════════════════════════════════
    function _todayStr() {
        return new Date().toISOString().slice(0, 10);
    }

    function _resetExpModal() {
        _expIsEdit = false;
        $('#emUID').val('0');
        $('#expModalTitle').text('Add Expense');
        // Add mode: show editable amount, show payment column
        $('#emAmountAddWrap').show();
        $('#emAmountEditWrap').hide();
        $('#emAmountDisplay').text('');
        $('#emFormColumn').removeClass('col-12').addClass('col-lg-8');
        $('#emPaymentColumn').show();
        $('#emAmount').val('');
        if (fpExpDate) fpExpDate.setDate(_todayStr(), false); else $('#emDate').val(_todayStr());
        $('#emCategory').val('');
        if ($.fn.select2 && $('#emCategory').data('select2')) $('#emCategory').trigger('change');
        $('#emNotes').val('');
        // Payment
        $('#emMarkPaidBtn').removeClass('btn-success').addClass('btn-outline-secondary')
            .html('<i class="ph ph-credit-card me-1"></i>Mark as Paid');
        $('#emPaymentSection').hide();
        if (fpExpPmtDate) fpExpPmtDate.setDate(_todayStr(), false); else $('#emPmtDate').val(_todayStr());
        $('#emPmtTypeUID').val('');
        $('.pmt-pill').removeClass('btn-primary').addClass('btn-outline-secondary');
        $('#emBankUID').val('');
        $('#emBankSection').show();
        $('#emPmtNotes').val('');
        // Dropzone
        if (expDropzone) expDropzone.removeAllFiles(true);
    }

    function _populateExpModal(d) {
        _expIsEdit = true;
        $('#emUID').val(d.ExpenseUID);
        $('#expModalTitle').text('Edit Expense' + (d.ExpenseNumber ? ' — ' + d.ExpenseNumber : ''));

        // Edit mode: show readonly amount display, hide payment column
        $('#emAmountAddWrap').hide();
        $('#emAmountEditWrap').show();
        var fmt = parseFloat(d.Amount || 0).toLocaleString('en-IN', {
            minimumFractionDigits: expDecPoints, maximumFractionDigits: expDecPoints
        });
        $('#emAmountDisplay').text(expCurSymbol + ' ' + fmt);
        $('#emAmount').val(d.Amount || ''); // kept for FormData submission
        $('#emFormColumn').removeClass('col-lg-8').addClass('col-12');
        $('#emPaymentColumn').hide();

        if (fpExpDate) fpExpDate.setDate(d.ExpenseDate || _todayStr(), false); else $('#emDate').val(d.ExpenseDate || _todayStr());
        $('#emCategory').val(d.CategoryUID || '');
        if ($.fn.select2 && $('#emCategory').data('select2')) $('#emCategory').trigger('change');
        $('#emNotes').val(d.Notes || '');
    }

    function _updateBankVisibility(pmtName) {
        if (_noBankTypes.indexOf(pmtName) !== -1) {
            $('#emBankSection').hide();
            $('#emBankUID').val('');
        } else {
            $('#emBankSection').show();
        }
    }

    function _ensureExpDatePickers() {
        if (_expPickersInit) return;
        var modalBody = $('#expenseModal')[0];
        fpExpDate    = flatpickr('#emDate',    { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd M Y', appendTo: modalBody, static: true });
        fpExpPmtDate = flatpickr('#emPmtDate', { dateFormat: 'Y-m-d', altInput: true, altFormat: 'd M Y', appendTo: modalBody, static: true });
        _expPickersInit = true;
    }

    $('#expenseModal').on('shown.bs.modal', function () {
        _ensureExpDatePickers();
    });

    // ══════════════════════════════════════════════════════════
    // Modal — Event handlers
    // ══════════════════════════════════════════════════════════

    // Open for Edit
    $(document).on('click', '.expEdit', function () {
        window.location.href = global_base_url + 'expenses/' + $(this).data('uid') + '/edit';
    });

    // Mark as Paid toggle
    $('#emMarkPaidBtn').on('click', function () {
        var isPaid = $(this).hasClass('btn-success');
        isPaid = !isPaid;
        if (isPaid) {
            $(this).removeClass('btn-outline-secondary').addClass('btn-success')
                   .html('<i class="ph ph-check me-1"></i>Paid');
            $('#emPaymentSection').slideDown(200);
        } else {
            $(this).removeClass('btn-success').addClass('btn-outline-secondary')
                   .html('<i class="ph ph-credit-card me-1"></i>Mark as Paid');
            $('#emPaymentSection').slideUp(200);
        }
    });

    // Payment type pills
    $(document).on('click', '.pmt-pill', function () {
        $('.pmt-pill').removeClass('btn-primary').addClass('btn-outline-secondary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-primary');
        $('#emPmtTypeUID').val($(this).data('uid'));
        _updateBankVisibility($(this).data('name') || '');
    });

    // Add Category (nested)
    var _expCatIsDirty      = false;
    var _expCatIsCreateMode = false;

    $('#emAddCategoryBtn').on('click', function () {
        $('#catModalUID').val('0');
        $('#newCategoryName').val('').removeClass('is-invalid');
        new bootstrap.Modal($('#addCategoryModal')[0]).show();
        _expCatIsCreateMode = true;
        _expCatIsDirty      = false;
        setTimeout(function () { $('#newCategoryName').focus(); }, 350);
    });

    $('#saveCategoryBtn').on('click', function () {
        var name = $.trim($('#newCategoryName').val());
        if (!name) { $('#newCategoryName').addClass('is-invalid'); return; }
        $('#newCategoryName').removeClass('is-invalid');
        var uid    = parseInt($('#catModalUID').val()) || 0;
        var isEdit = uid > 0;
        var $btn   = $(this).prop('disabled', true).html('<i class="ph ph-spinner-gap ph-spin me-1"></i>' + (isEdit ? 'Saving…' : 'Adding…'));

        $.ajax({
            url    : global_services_url + 'api/expenses/' + (isEdit ? 'updateCategory' : 'addCategory'),
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ CategoryUID: uid, CategoryName: name }),
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i><span id="catSaveBtnLabel">' + (isEdit ? 'Save' : 'Add') + '</span>');
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                var $sel = $('#emCategory');
                if (isEdit) {
                    $sel.find('option[value="' + uid + '"]').text(resp.CategoryName);
                    if ($.fn.select2 && $sel.data('select2')) $sel.trigger('change.select2');
                    _expCatData = _expCatData.map(function (c) { return c.uid === uid ? { uid: uid, name: resp.CategoryName } : c; });
                } else {
                    $sel.append(new Option(resp.CategoryName, resp.CategoryUID, true, true));
                    if ($.fn.select2 && $sel.data('select2')) $sel.trigger('change');
                    _expCatData.push({ uid: parseInt(resp.CategoryUID), name: resp.CategoryName });
                }
                _expCatData.sort(function (a, b) { return a.name.localeCompare(b.name); });
                _rebuildExpCatFilter();
                _expCatIsDirty      = false;
                _expCatIsCreateMode = false;
                bootstrap.Modal.getInstance($('#addCategoryModal')[0]).hide();
                var toastMsg = resp.Message || (isEdit ? 'Category updated.' : 'Category added.');
                var $mgr = $('#expCatManagerModal')[0];
                if ($mgr && bootstrap.Modal.getInstance($mgr)) {
                    _loadCatMgr(toastMsg);
                } else {
                    showToastNotification(toastMsg, 'success');
                }
            }
        });
    });

    // ── Category Manager ─────────────────────────────────────
    function _renderCatList(data) {
        if (!data || !data.length) {
            return '<li class="list-group-item text-center text-muted py-4">No categories found</li>';
        }
        var html = '';
        $.each(data, function (i, c) {
            var uid      = parseInt(c.CategoryUID, 10);
            var name     = $('<div>').text(c.CategoryName || '').html();
            var attr     = 'data-uid="' + uid + '" data-name="' + $('<div>').text(c.CategoryName || '').html().replace(/"/g, '&quot;') + '"';
            var isSystem = parseInt(c.IsSystem, 10) === 1;
            html += '<li class="list-group-item d-flex align-items-center justify-content-between px-3 py-2">';
            html +=   '<div class="d-flex align-items-center gap-2">';
            html +=     '<span class="fw-medium r2k-text-90">' + name + '</span>';
            if (isSystem) {
                html += '<span class="badge bg-label-secondary r2k-text-65">System</span>';
            }
            html +=   '</div>';
            html +=   '<div class="d-flex align-items-center gap-1">';
            if (!isSystem) {
                html +=   '<button type="button" class="btn btn-sm btn-outline-primary catEditBtn px-2 py-1" ' + attr + ' title="Edit"><i class="ph ph-note-pencil"></i></button>';
                html +=   '<button type="button" class="btn btn-sm btn-outline-danger catDeleteBtn px-2 py-1" ' + attr + ' title="Delete"><i class="ph ph-trash"></i></button>';
            } else {
                html +=   '<span class="text-muted px-2" title="System category — cannot be modified"><i class="ph ph-lock r2k-text-85"></i></span>';
            }
            html +=   '</div>';
            html += '</li>';
        });
        return html;
    }

    function _loadCatMgr(toastMsg) {
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/expenses/getCategoryList',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ PageNo: 1 }),
            success: function (resp) {
                ajaxLoading(1);
                if (resp.Error) {
                    $('#catMgrList').html('<li class="list-group-item text-danger py-3 text-center">' + (resp.Message || 'Failed to load.') + '</li>');
                    return;
                }
                $('#catMgrList').html(_renderCatList(resp.Data || []));
                _catMgrFilter();
                if (toastMsg) showToastNotification(toastMsg, 'success');
            },
            error: function () {
                ajaxLoading(1);
                $('#catMgrList').html('<li class="list-group-item text-danger py-3 text-center">Failed to load categories.</li>');
            }
        });
    }

    function _catMgrUpdateCount(visible, total) {
        var text = visible === 0
            ? 'No results found'
            : visible === total
                ? 'Showing 1–' + total + ' of ' + total + ' Results'
                : 'Showing ' + visible + ' of ' + total + ' Results';
        $('#catMgrPagination').html('<span class="r2k-text-82" style="color:#6b7280">' + text + '</span>');
    }

    function _catMgrFilter() {
        var term    = $.trim($('#catMgrSearch').val()).toLowerCase();
        var $items  = $('#catMgrList li.list-group-item');
        var visible = 0;
        $items.each(function () {
            var name = $(this).find('.fw-medium').text().toLowerCase();
            var show = !term || name.indexOf(term) !== -1;
            $(this).toggle(show);
            if (show) visible++;
        });
        _catMgrUpdateCount(visible, $items.length);
    }

    $('#expManageCatBtn').on('click', function () {
        $('#catMgrSearch').val('');
        $('#catMgrSearchClear').addClass('d-none');
        new bootstrap.Modal($('#expCatManagerModal')[0]).show();
        _loadCatMgr();
    });

    $('#expAddNewCatFromMgr').on('click', function () {
        $('#catModalTitle').text('Add Category');
        $('#catSaveBtnLabel').text('Add');
        $('#catModalUID').val('0');
        $('#newCategoryName').val('').removeClass('is-invalid');
        new bootstrap.Modal($('#addCategoryModal')[0]).show();
        _expCatIsCreateMode = true;
        _expCatIsDirty      = false;
        setTimeout(function () { $('#newCategoryName').focus(); }, 350);
    });

    $('#catMgrSearch').on('input', function () {
        $('#catMgrSearchClear').toggleClass('d-none', $(this).val() === '');
        _catMgrFilter();
    });

    $('#catMgrSearchClear').on('click', function () {
        $('#catMgrSearch').val('');
        $(this).addClass('d-none');
        _catMgrFilter();
    });

    $(document).on('click', '.catEditBtn', function () {
        $('#catModalTitle').text('Edit Category');
        $('#catSaveBtnLabel').text('Save');
        $('#catModalUID').val($(this).data('uid'));
        $('#newCategoryName').val($(this).data('name')).removeClass('is-invalid');
        new bootstrap.Modal($('#addCategoryModal')[0]).show();
        _expCatIsCreateMode = false;
        _expCatIsDirty      = false;
        setTimeout(function () { $('#newCategoryName').focus(); }, 350);
    });

    $(document).on('click', '.catDeleteBtn', function () {
        var uid  = parseInt($(this).data('uid'));
        var name = $(this).data('name');
        Swal.fire({
            title: 'Delete Category?',
            html: 'Delete <strong>' + $('<span>').text(name).html() + '</strong>? This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Delete'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url    : global_services_url + 'api/expenses/deleteCategory',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : _svcParams({ CategoryUID: uid }),
                success: function (resp) {
                    if (resp.Error) { showPersistentToast(resp.Message, 'error'); return; }
                    _expCatData = _expCatData.filter(function (c) { return c.uid !== uid; });
                    _rebuildExpCatFilter();
                    var $opt = $('#emCategory option[value="' + uid + '"]');
                    if ($opt.length) { $opt.remove(); if ($.fn.select2 && $('#emCategory').data('select2')) $('#emCategory').trigger('change'); }
                    _loadCatMgr(resp.Message || 'Category deleted.');
                }
            });
        });
    });

    // Save expense
    $('#expSaveBtn').on('click', function () {
        var amount = parseFloat($('#emAmount').val()) || 0;
        if (amount <= 0) {
            showToastNotification('Expense amount must be greater than 0.', 'error');
            if (!_expIsEdit) $('#emAmount').focus();
            return;
        }
        var isPaid = _expIsEdit ? 0 : ($('#emMarkPaidBtn').hasClass('btn-success') ? 1 : 0);
        if (!_expIsEdit && isPaid && !$('#emPmtTypeUID').val()) {
            showToastNotification('Please select a payment type.', 'error'); return;
        }

        var $btn = $(this).prop('disabled', true).html('<i class="ph ph-spinner-gap ph-spin me-1"></i>Saving…');
        var url  = global_services_url + 'api/expenses/' + (_expIsEdit ? 'updateExpense' : 'addExpense');

        var fd = new FormData();
        fd.append('orgId',    parseInt(JwtData.Org.OrgUID, 10));
        fd.append('userId',   parseInt(JwtData.User.UserUID, 10));
        fd.append('branchId', parseInt(JwtData.Org.BranchUID, 10) || 1);
        fd.append('ExpenseUID',     $('#emUID').val());
        fd.append('Amount',         amount);
        fd.append('ExpenseDate',    $('#emDate').val());
        fd.append('CategoryUID',    $('#emCategory').val());
        fd.append('Notes',          $('#emNotes').val());
        fd.append('IsPaid',         isPaid ? 1 : 0);
        fd.append('PaymentDate',    $('#emPmtDate').val());
        fd.append('PaymentTypeUID', $('#emPmtTypeUID').val());
        fd.append('BankAccountUID', $('#emBankUID').val());
        fd.append('PaymentNotes',   $('#emPmtNotes').val());

        if (expDropzone) {
            expDropzone.files.forEach(function (f) { fd.append('Attachments[]', f); });
        }

        $.ajax({
            url    : url,
            method : 'POST',
            data   : fd,
            headers: { Authorization: 'Bearer ' + JwtToken },
            processData: false,
            contentType: false,
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                bootstrap.Modal.getInstance($('#expenseModal')[0]).hide();
                showToastNotification(resp.Message, 'success');
                getExpensesDetails();
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                showToastNotification('An error occurred. Please try again.', 'error');
            }
        });
    });

    // Init Select2 on category (if library loaded)
    if ($.fn.select2) {
        $('#emCategory').select2({
            dropdownParent: $('#expenseModal'),
            placeholder: 'Select Category',
            allowClear: true,
            width: '100%',
        });
    }

    // ── Expense Category dirty-tracking ────────────────────────────────────
    $(document).on('input', '#newCategoryName', function () {
        if (_expCatIsCreateMode) _expCatIsDirty = true;
    });

    // ── Expense Category unsaved-changes guard ──────────────────────────────
    $(document).on('hide.bs.modal', '#addCategoryModal', function (e) {
        if (!_expCatIsDirty || !_expCatIsCreateMode) return;
        e.preventDefault();
        Swal.fire({
            title             : 'Unsaved Changes',
            text              : 'Your changes will be lost if you close now.',
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonText : 'Close Anyway',
            cancelButtonText  : 'Stay',
            confirmButtonColor: '#d33',
            cancelButtonColor : '#3085d6',
        }).then(function (result) {
            if (result.isConfirmed) {
                _expCatIsDirty      = false;
                _expCatIsCreateMode = false;
                bootstrap.Modal.getInstance($('#addCategoryModal')[0]).hide();
            }
        });
    });

    // ── Checkbox / select-all wiring ─────────────────────────────────────
    basePageHeaderFunc(ModuleHeader, ModuleTable, ModuleRow);

    $(ModuleHeader).on('click', function () {
        _expUpdateSelectAllBanner();
    });

    $(document).on('change', ModuleRow, function () {
        onClickOfCheckbox(this, ModuleTable, ModuleHeader, ModuleRow);
        _expUpdateSelectAllBanner();
        MultipleDeleteOption();
    });

    $(document).on('click', '#expSelectAllLink', function (e) {
        e.preventDefault();
        _expSelectAllMode = true;
        _expUpdateSelectAllBanner();
    });

    $(document).on('click', '#expSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ModuleTable, ModuleRow);
        $(ModuleHeader).prop('checked', false).prop('indeterminate', false);
        _expClearSelectAll();
        MultipleDeleteOption();
    });

    // ── Bulk delete ───────────────────────────────────────────────────────
    $('#btnDelete').on('click', function () {
        var count = _expSelectAllMode ? _expTotalRecords : SelectedUIDs.length;
        Swal.fire({
            title: 'Delete ' + count + ' expense' + (count === 1 ? '' : 's') + '?',
            text : 'This cannot be undone.',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            deleteMultipleExpenses();
        });
    });

    // ── syncDD: show/hide ActionsDD-Div when DeleteOption visibility changes ──
    (function syncDD() {
        var $div = $('#ActionsDD-Div');
        var $del = $('#DeleteOption');
        if (!$div.length || !$del.length) return;
        new MutationObserver(function () {
            $div.toggleClass('d-none', $del.hasClass('d-none'));
        }).observe($del[0], { attributes: true, attributeFilter: ['class'] });
    })();

});
</script>

<?php $this->load->view('common/transactions/print_modals'); ?>
<script src="/js/transactions/attachments.js"></script>
