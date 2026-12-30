<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>
                <?php
                $cur = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                $dec = (int)($JwtData->GenSettings->DecimalPlaces ?? 2);

                $cntPending = 0; $amtPending = 0;
                $cntReceived = 0; $amtReceived = 0;
                $cntCancelled = 0; $cntAll = 0; $amtAll = 0;

                $categories   = $Categories   ?? [];
                $paymentTypes = $PaymentTypes ?? [];
                $bankAccounts = $BankAccounts ?? [];
                ?>

                        <!-- Filter Row -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="searchIncomeData" placeholder="Income # or category...">
                            </div>
                            <a href="javascript:void(0);" id="incCatFilterBtn" class="apex-filter-btn" title="Filter by Category"><i class="ph ph-squares-four me-1"></i>Category</a>
                            <a href="javascript:void(0);" id="incStatusFilterBtn" class="apex-filter-btn" title="Filter by Status"><i class="ph ph-arrows-left-right me-1"></i>Status</a>
                            <a href="javascript:void(0);" id="incModeFilterBtn" class="apex-filter-btn" title="Filter by Mode"><i class="ph ph-credit-card me-1"></i>Mode</a>
                            <?php if (count($OrgUsers ?? []) > 1): ?>
                            <a href="javascript:void(0);" id="incUserFilterBtn" class="apex-filter-btn" title="Filter by User"><i class="ph ph-user me-1"></i>Updated By</a>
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
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="incManageCatBtn">
                                <i class="ph ph-squares-four me-1"></i>Categories
                            </button>
                            <?php if (($RoleModuleActions['create'] ?? 1) != 0): ?>
                            <button type="button" class="btn btn-primary" id="addIncomeBtn">
                                <i class="ph ph-plus me-1"></i>Add Income
                            </button>
                            <?php endif; ?>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)): ?>
                        <div class="apex-stats-strip">
                            <a href="javascript:void(0);" class="apex-stat-item active" data-status="All" data-stat-filter="All" style="--stat-color:#14b8a6">
                                <div class="apex-stat-icon" style="background:#f0fdfa"><i class="ph ph-trend-up" style="color:#14b8a6"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">All Income</div>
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
                            <a href="javascript:void(0);" class="apex-stat-item" data-status="Received" data-stat-filter="Received" style="--stat-color:#16a34a">
                                <div class="apex-stat-icon" style="background:#dcfce7"><i class="ph ph-check-circle" style="color:#16a34a"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Received</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo number_format($cntReceived); ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal((float)$amtReceived); ?></span>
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
                            <ul class="nav trans-status-tabs gap-1" id="incStatusTabs" role="tablist">
                                <li class="nav-item"><a class="nav-link active inc-status-tab" data-status="All"       href="javascript:void(0);">All       <span class="inc-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link inc-status-tab"        data-status="Pending"   href="javascript:void(0);">Pending   <span class="inc-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link inc-status-tab"        data-status="Received"  href="javascript:void(0);">Received  <span class="inc-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link inc-status-tab"        data-status="Cancelled" href="javascript:void(0);">Cancelled <span class="inc-tab-count trans-tab-count ms-1 d-none"></span></a></li>
                            </ul>
                        </div>

                        <!-- Select-all banner -->
                        <div id="incSelectAllBanner" class="r2k-select-all-banner d-none">
                            <span id="incSelectAllMsg"></span>
                            <a href="javascript:void(0);" id="incSelectAllLink" class="ms-2"></a>
                            <a href="javascript:void(0);" id="incSelectAllClear" class="ms-2 d-none">Clear selection</a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="incTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px"><div class="form-check mb-0"><input class="form-check-input table-chkbox incHeaderCheck" type="checkbox"></div></th>
                                        <th class="<?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Number" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Income # <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Number"></i></th>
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

                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center incPagination apex-pag-sticky r2k-pag-hidden" id="incPagination">
                        </div>
                    </div>


                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════════════════════
     Income Add / Edit Modal
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="incomeModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 modal-header-center-sticky trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon" style="background:#d1fae5;">
                        <i class="ph ph-trend-up modal-doc-icon-inner" style="color:#059669;"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="incModalTitle">Add Income</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="incSaveBtn">
                        <i class="ph ph-check me-1"></i>Save
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Close
                    </button>
                </div>
            </div>

            <!-- Hidden state -->
            <input type="hidden" id="imUID" value="0">

            <!-- Body -->
            <div class="modal-body p-3">
                <div class="row g-3">

                    <!-- ── Left Column ──────────────────────────────────── -->
                    <div class="col-lg-8" id="imFormColumn">

                        <!-- Basic Details -->
                        <div class="card mb-3">
                            <div class="card-header py-2">
                                <h5 class="mb-0">Basic Details</h5>
                            </div>
                            <div class="card-body">

                                <!-- Amount -->
                                <div id="imAmountAddWrap" class="mb-3">
                                    <label class="form-label fw-semibold">Income Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><?php echo $cur; ?></span>
                                        <input type="number" class="form-control form-control-lg" id="imAmount"
                                               min="0.01" step="any" placeholder="0.00">
                                    </div>
                                </div>
                                <div id="imAmountEditWrap" class="mb-3" style="display:none;">
                                    <label class="form-label fw-semibold r2k-text-md" style="color:#6b7280">Income Amount</label>
                                    <div id="imAmountDisplay" class="fw-bold" style="font-size:1.6rem;color:#111827;letter-spacing:-.5px;"></div>
                                </div>

                                <!-- Date + Category -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Date</label>
                                        <input type="text" class="form-control" id="imDate" placeholder="Select date" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            Category
                                            <button type="button" class="btn btn-link p-0 ms-1 text-primary" id="imAddCategoryBtn"
                                                    style="font-size:var(--r2k-text-sm);vertical-align:baseline;" title="Add new category">
                                                <i class="ph ph-plus-circle"></i> New
                                            </button>
                                        </label>
                                        <select class="form-select" id="imCategory">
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
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Notes</label>
                                    <textarea class="form-control" id="imNotes" rows="3"
                                              placeholder="Notes or description..."></textarea>
                                </div>

                                <!-- Cost Center (optional) -->
                                <div class="mb-0">
                                    <label class="form-label fw-semibold">Cost Center <span class="fw-normal text-muted">(Optional)</span></label>
                                    <select class="form-select form-select-sm" id="imCostCenter">
                                        <option value="">— None —</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                        <!-- Attachments -->
                        <div class="card mb-0">
                            <div class="card-header modal-header-center-sticky p-2 mb-3 d-flex align-items-center justify-content-between">
                                <h5 class="modal-title d-flex align-items-center gap-2 mb-0 r2k-text-90">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="ph ph-paperclip r2k-text-lg" style="color:#6366f1"></i>
                                        Attach Files
                                    </span>
                                </h5>
                                <span id="transAttachBadge" class="badge rounded-pill d-none"
                                      style="background:#ede9fe;color:#6366f1;font-size:var(--r2k-text-sm);font-weight:600;"></span>
                            </div>
                            <div class="card-body px-3 pt-0 pb-3">
                                <div id="transAttachZone" class="prod-attach-zone" onclick="_attachZoneTrigger('Transaction', event)">
                                    <div id="transAttachEmpty" class="prod-attach-empty">
                                        <i class="ph ph-upload-simple r2k-text-kpi-val" id="transAttachIcon" style="color:#9ca3af;display:block;margin-bottom:3px"></i>
                                        <div class="r2k-text-md" id="transAttachLabel" style="font-weight:600;color:#6b7280">Drag &amp; drop files here</div>
                                    </div>
                                </div>
                                <span class="r2k-text-sm" id="transAttachHint" style="color:#9ca3af"></span>
                                <div id="transAttachList" class="prod-attach-list mt-2" style="display:none;"></div>
                                <input type="file" id="transAttachInput" multiple style="display:none;">
                                <input type="hidden" id="RemovedAttachIDs" name="RemovedAttachIDs" value="">
                            </div>
                        </div>

                    </div>

                    <!-- ── Right Column ─────────────────────────────────── -->
                    <div class="col-lg-4" id="imPaymentColumn">

                        <!-- Payment -->
                        <div class="card mb-0">
                            <div class="card-header py-2">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h5 class="mb-0">Payment</h5>
                                    <button type="button" id="imMarkReceivedBtn"
                                            class="btn btn-sm btn-outline-secondary" style="min-width:140px;">
                                        <i class="ph ph-credit-card me-1"></i>Mark as Received
                                    </button>
                                </div>
                            </div>

                            <div id="imPaymentSection" style="display:none;">
                                <div class="card-body">

                                    <!-- Payment Date -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold r2k-text-85">Payment Date</label>
                                        <input type="text" class="form-control" id="imPmtDate" placeholder="Select date" readonly>
                                    </div>

                                    <!-- Payment Type pills -->
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold r2k-text-85">Payment Type</label>
                                        <div class="d-flex flex-wrap gap-2" id="imPmtTypePills">
                                            <?php if (!empty($paymentTypes)): ?>
                                                <?php foreach ($paymentTypes as $pt): ?>
                                                    <button type="button" class="btn btn-sm inc-pmt-pill btn-outline-secondary"
                                                            data-uid="<?php echo (int)$pt->PaymentTypeUID; ?>"
                                                            data-name="<?php echo htmlspecialchars($pt->PaymentTypeName); ?>">
                                                        <?php echo htmlspecialchars($pt->PaymentTypeName); ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <?php foreach (['UPI','Cash','Card','Net Banking','Cheque','EMI'] as $i => $pn): ?>
                                                    <button type="button" class="btn btn-sm inc-pmt-pill btn-outline-secondary"
                                                            data-uid="<?php echo $i + 1; ?>"
                                                            data-name="<?php echo $pn; ?>">
                                                        <?php echo $pn; ?>
                                                    </button>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </div>
                                        <input type="hidden" id="imPmtTypeUID" value="">
                                    </div>

                                    <!-- Bank Account -->
                                    <div class="mb-3" id="imBankSection">
                                        <label class="form-label fw-semibold r2k-text-85">Bank / Account</label>
                                        <select class="form-select" id="imBankUID">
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
                                        <textarea class="form-control" id="imPmtNotes" rows="2"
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

<!-- Income Category Manager Modal -->
<div class="modal fade" id="incCatManagerModal" tabindex="-1" aria-hidden="true"
     style="backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);">
    <div class="modal-dialog modal-dialog-scrollable" style="max-width:640px;">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-doc-icon" style="background:#dcfce7;">
                        <i class="ph ph-squares-four modal-doc-icon-inner" style="color:#059669;"></i>
                    </div>
                    <h5 class="modal-title mb-0">Manage Categories</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="incAddNewCatFromMgr">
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
                        <input type="text" id="incCatMgrSearch" class="form-control" placeholder="Search categories...">
                        <button type="button" id="incCatMgrSearchClear" class="btn btn-outline-secondary d-none" title="Clear search">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
                <ul class="list-group list-group-flush" id="incCatMgrList" style="min-height:150px;max-height:380px;overflow-y:auto;">
                    <li class="list-group-item text-center py-4">
                        <span class="spinner-border spinner-border-sm text-success"></span>
                    </li>
                </ul>
                <div class="d-flex justify-content-center py-2 px-2" id="incCatMgrPagination" style="background:#f8f9fb;border-top:1px solid #e9eaec;"></div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('transactions/indirectincome/partials/_add_category_modal'); ?>

<?php
$rpAccentColor = '#059669'; $rpAccentBg = '#d1fae5';
$rpPartyIcon   = 'ph-trend-up'; $rpDocLabel = 'Income';
$rpTotalIcon   = 'ph-trend-up'; $rpBtnLabel = 'Mark as Received';
$this->load->view('common/transactions/payment_modal');
?>

<?php $this->load->view('common/transactions/footer'); ?>

<!-- ══════════════════════════════════════════════════════════════════════════
     Income Detail View Modal
══════════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="incDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">

            <div class="modal-header border-bottom px-3 py-2" id="incDetailHeader" style="background:#f0fdf4;">
                <div class="d-flex align-items-center gap-3 flex-grow-1">
                    <div class="modal-doc-icon" style="background:#dcfce7;">
                        <i class="ph ph-trend-up modal-doc-icon-inner" style="color:#059669;"></i>
                    </div>
                    <div>
                        <div class="fw-semibold r2k-text-md" id="incDetailNum" style="color:#111;letter-spacing:.2px"></div>
                        <div class="r2k-text-sm" style="color:#6b7280" id="incDetailDate"></div>
                    </div>
                    <span class="trans-badge ms-1" id="incDetailBadge"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0" id="incDetailBody">
                <div class="d-flex justify-content-center align-items-center py-5">
                    <div class="spinner-border spinner-border-sm text-success"></div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ── Status Filter Box ─────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'incStatusFilterBox',
        'triggerId'  => 'incStatusFilterBtn',
        'title'      => 'Status',
        'icon'       => 'ph ph-check-circle',
        'filterKey'  => 'StatusList',
        'checkClass' => 'inc-sf-chk',
        'items'      => [
            ['value' => 'Pending',   'label' => 'Pending'],
            ['value' => 'Partial',   'label' => 'Partial'],
            ['value' => 'Received',  'label' => 'Received'],
            ['value' => 'Cancelled', 'label' => 'Cancelled'],
        ],
    ],
]); ?>

<!-- ── Mode Filter Box ───────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'incModeFilterBox',
        'triggerId'  => 'incModeFilterBtn',
        'title'      => 'Payment Mode',
        'icon'       => 'ph ph-credit-card',
        'filterKey'  => 'PaymentTypeUIDs',
        'checkClass' => 'inc-mf-chk',
        'items'      => array_map(function($t) {
            return ['value' => (string)$t->PaymentTypeUID, 'label' => $t->PaymentTypeName];
        }, $paymentTypes ?? []),
    ],
]); ?>

<!-- ── User Filter Box ───────────────────────────────────────────────────── -->
<?php if (count($OrgUsers ?? []) > 1): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'incUserFilterBox',
        'triggerId'  => 'incUserFilterBtn',
        'checkClass' => 'inc-uf-chk',
        'title'      => 'Updated By',
        'OrgUsers'   => $OrgUsers ?? [],
    ],
]); ?>
<?php endif; ?>

<!-- ── Category Filter Box ──────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', ['ColFilterConfig' => [
    'id'         => 'incCatFilterBox',
    'triggerId'  => 'incCatFilterBtn',
    'title'      => 'Category',
    'icon'       => 'ph ph-squares-four',
    'filterKey'  => 'CategoryUIDs',
    'checkClass' => 'inc-cf-chk',
    'items'      => array_map(function($c) {
        return ['value' => (string)(int)$c->CategoryUID, 'label' => $c->CategoryName];
    }, $categories ?? []),
]]); ?>

<script src="/js/core/pagination.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/transactions/indirectincome.js"></script>

<script>
var _pageActions = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;
const ModuleId     = 115;
const ModuleTable  = '#incTable';
const ModulePag    = '.incPagination';
const ModuleHeader = '.incHeaderCheck';
const ModuleRow    = '.incCheck';

/* Cost Centers — lazy-load on first modal open */
var _incCostCentersLoaded = false;

/**
 * @returns {void}
 */
function _loadIncCostCenters() {
    if (_incCostCentersLoaded) return;
    var cacheKey = UpstashService.orgKey('cost-centers');
    UpstashService.get(cacheKey).then(function (cached) {
        if (Array.isArray(cached) && cached.length) {
            _fillIncCostCenterSelect(cached);
        } else {
            $.ajax({
                url    : global_services_url + 'api/cost-centers/getList',
                method : 'GET',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
                success: function (resp) {
                    if (!resp.Error && Array.isArray(resp.Data)) _fillIncCostCenterSelect(resp.Data);
                }
            });
        }
    }).catch(function () {
        $.ajax({
            url    : global_services_url + 'api/cost-centers/getList',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            success: function (resp) {
                if (!resp.Error && Array.isArray(resp.Data)) _fillIncCostCenterSelect(resp.Data);
            }
        });
    });
}

/**
 * @param {Array} list
 * @returns {void}
 */
function _fillIncCostCenterSelect(list) {
    if (_incCostCentersLoaded) return;
    _incCostCentersLoaded = true;
    var $sel = $('#imCostCenter');
    var cur  = $sel.val();
    $sel.find('option:not(:first)').remove();
    list.forEach(function (cc) {
        $sel.append(new Option(cc.Name, cc.CostCenterUID));
    });
    if (cur) $sel.val(cur);
}

/**
 * @param {number} uid
 * @param {string} name
 * @returns {void}
 */
function _setIncCostCenter(uid, name) {
    if (!uid) { $('#imCostCenter').val(''); return; }
    if (_incCostCentersLoaded) {
        $('#imCostCenter').val(uid);
        return;
    }
    /* options not yet loaded — ensure the saved option exists so it can be selected after load */
    var $sel = $('#imCostCenter');
    if (!$sel.find('option[value="' + uid + '"]').length) {
        $sel.append(new Option(name || 'Cost Center ' + uid, uid));
    }
    $sel.val(uid);
    _loadIncCostCenters();
}

$(function () {
    'use strict';

    Filter['Status']   = 'All';
    Filter['DateFrom'] = '<?php echo $InitDateFrom ?? date('Y-m-01'); ?>';
    Filter['DateTo']   = '<?php echo $InitDateTo   ?? date('Y-m-t');  ?>';

    // TODO: replace with Redis cache read once role-module-actions cache is implemented
    if (_pageActions && _pageActions.create === 0) {
        var _incTbody = document.querySelector('#incTable tbody');
        if (_incTbody) {
            new MutationObserver(function () {
                $('#addIncomeBtn').hide();
            }).observe(_incTbody, { childList: true });
        }
    }

    var incCurSymbol    = '<?php echo addslashes($cur); ?>';
    var incDecPoints    = <?php echo (int)$dec; ?>;
    var _incIsEdit      = false;

    $('#imAmount').on('input', function () {
        var v = $(this).val();
        if (incDecPoints === 0) {
            $(this).val(v.replace(/\.\d*$/, ''));
        } else {
            var parts = v.split('.');
            if (parts[1] && parts[1].length > incDecPoints) {
                $(this).val(parts[0] + '.' + parts[1].slice(0, incDecPoints));
            }
        }
    });
    var _noBankTypes    = ['Cash'];
    var fpIncDate       = null;
    var fpIncPmtDate    = null;
    var _incPickersInit = false;

    function _syncSticky() {}

    // Init shared payment modal
    initRecordPaymentModal(
        <?php echo json_encode(array_map(function($t) {
            return ['PaymentTypeUID' => (int)$t->PaymentTypeUID, 'Name' => (string)$t->PaymentTypeName, 'IsCash' => (int)$t->IsCash];
        }, $paymentTypes)); ?>,
        <?php echo json_encode(array_values(array_map(function($b) {
            return ['BankAccountUID' => (int)$b->BankAccountUID, 'BankName' => (string)$b->BankName, 'AccountName' => (string)$b->AccountName, 'IsDefault' => (int)$b->IsDefault];
        }, $bankAccounts))); ?>,
        incCurSymbol
    );
    window.rpAfterSuccess = function () {
        getIncomeDetails(1, RowLimit, Filter);
    };

    // ── List helpers ─────────────────────────────────────────
    function _renderList() {
        getIncomeDetails(1, RowLimit, Filter);
    }

    function _updateStatCards(stats) {
        if (!document.querySelector('.apex-stats-strip')) return;
        var pending   = stats.Pending   || { count: 0, amount: 0 };
        var partial   = stats.Partial   || { count: 0, amount: 0 };
        var received  = stats.Received  || { count: 0, amount: 0 };
        var cancelled = stats.Cancelled || { count: 0, amount: 0 };
        var pendingCount  = pending.count  + partial.count;
        var pendingAmount = pending.amount + partial.amount;
        var allCount  = pendingCount + received.count + cancelled.count;
        var allAmount = pendingAmount + received.amount;

        $('[data-stat-filter="All"]      .apex-stat-count').text(allCount);
        $('[data-stat-filter="All"]      .apex-stat-amount').text(incCurSymbol + ' ' + _fmtNum(allAmount));
        $('[data-stat-filter="Pending"]  .apex-stat-count').text(pendingCount);
        $('[data-stat-filter="Pending"]  .apex-stat-amount').text(incCurSymbol + ' ' + _fmtNum(pendingAmount));
        $('[data-stat-filter="Received"] .apex-stat-count').text(received.count);
        $('[data-stat-filter="Received"] .apex-stat-amount').text(incCurSymbol + ' ' + _fmtNum(received.amount));
        $('[data-stat-filter="Cancelled"] .apex-stat-count').text(cancelled.count);
    }

    function _fmtNum(val) {
        return parseFloat(val || 0).toLocaleString('en-IN', { minimumFractionDigits: incDecPoints, maximumFractionDigits: incDecPoints });
    }

    window._updateStatCards = _updateStatCards;

    function _svcParams(extra) {
        return $.extend({
            orgId    : parseInt(JwtData.Org.OrgUID, 10),
            userId   : parseInt(JwtData.User.UserUID, 10),
            branchId : parseInt(JwtData.Org.BranchUID, 10) || 1,
        }, extra);
    }

    function _postStatusUpdate(uid, status) {
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/indirectincome/updateIncomeStatus',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ IncomeUID: uid, Status: status }),
            success: function (resp) {
                ajaxLoading(1);
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                getIncomeDetails(1, RowLimit, Filter);
                showToastNotification(resp.Message, 'success');
            },
            error: function () { ajaxLoading(1); showToastNotification('Failed to update status.', 'error'); }
        });
    }

    // ── Status filter (TransColFilter) ───────────────────────────────────────
    var incStatusFilter = new TransColFilter({
        boxId       : 'incStatusFilterBox',
        triggerId   : 'incStatusFilterBtn',
        filterKey   : 'StatusList',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = incStatusFilter.getState()['StatusList'] || [];
            if (vals.length) Filter['StatusList'] = vals; else delete Filter['StatusList'];
            PageNo = 1; getIncomeDetails();
        }
    });

    // ── Payment Mode filter (TransColFilter) ─────────────────────────────────
    var incModeFilter = new TransColFilter({
        boxId       : 'incModeFilterBox',
        triggerId   : 'incModeFilterBtn',
        filterKey   : 'PaymentTypeUIDs',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = incModeFilter.getState()['PaymentTypeUIDs'] || [];
            if (vals.length) Filter['PaymentTypeUIDs'] = vals.map(function (v) { return parseInt(v, 10); }); else delete Filter['PaymentTypeUIDs'];
            PageNo = 1; getIncomeDetails();
        }
    });

    // Lazy-load payment types on first click (Upstash global → AJAX fallback)
    var _incModeFilterPromise = null;
    $(document).on('click', '#incModeFilterBtn', function () {
        if (_incModeFilterPromise) return;
        _incModeFilterPromise = loadCachedFilterData('payment-types', '/payments/getPaymentTypes')
            .then(function (types) {
                incModeFilter.setItems(types.map(function (t) {
                    return { value: String(t.PaymentTypeUID), label: t.Name };
                }));
            })
            .catch(function () { _incModeFilterPromise = null; });
    });

    // ── Updated By filter (TransColFilter) ───────────────────────────────────
    <?php if (count($OrgUsers ?? []) > 1): ?>
    var incUserFilter = new TransColFilter({
        boxId       : 'incUserFilterBox',
        triggerId   : 'incUserFilterBtn',
        filterKey   : 'UpdatedByUIDs',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = incUserFilter.getState()['UpdatedByUIDs'] || [];
            if (vals.length) Filter['UpdatedByUIDs'] = vals.map(function (v) { return parseInt(v, 10); }); else delete Filter['UpdatedByUIDs'];
            PageNo = 1; getIncomeDetails();
        }
    });
    <?php endif; ?>

    // ── Income Category Filter (TransColFilter) ──────────────────────────────
    var incCatColFilter = new TransColFilter({
        boxId     : 'incCatFilterBox',
        triggerId : 'incCatFilterBtn',
        filterKey : 'CategoryUIDs',
        onApply   : function () {
            var s = incCatColFilter.getState();
            if (s.CategoryUIDs && s.CategoryUIDs.length) Filter['CategoryUIDs'] = s.CategoryUIDs.map(function (v) { return parseInt(v, 10); });
            else delete Filter['CategoryUIDs'];
            PageNo = 1; getIncomeDetails();
        }
    });

    function _rebuildIncCatFilterList() {
        var selected = $('.inc-cf-chk:checked').map(function () { return $(this).val(); }).get();
        var html = '';
        if (_incCatData.length) {
            _incCatData.forEach(function (c) {
                var isChk = selected.indexOf(String(c.uid)) !== -1 ? ' checked' : '';
                html += '<label class="catg-list-item">' +
                    '<input class="form-check-input inc-cf-chk" type="checkbox" value="' + c.uid + '"' + isChk + '>' +
                    '<span>' + $('<span>').text(c.name).html() + '</span>' +
                    '</label>';
            });
        } else {
            html = '<div class="text-muted text-center py-3 r2k-text-md">No categories found</div>';
        }
        $('#incCatFilterBox .catg-list').html(html);
    }
    // ────────────────────────────────────────────────────────────────────────

    function _clearIncStatusFilter() {
        delete Filter['StatusList'];
        incStatusFilter.reset();
    }

    // ── Stat card click ──────────────────────────────────────
    $(document).on('click', '.apex-stat-item[data-stat-filter]', function () {
        var status = $(this).data('stat-filter') || 'All';
        $('.apex-stat-item').removeClass('active');
        $(this).addClass('active');
        $('.inc-status-tab').removeClass('active');
        $('.inc-status-tab[data-status="' + status + '"]').addClass('active');
        _clearIncStatusFilter();
        Filter.Status = status; PageNo = 1; getIncomeDetails();
    });

    // ── Status tab click ─────────────────────────────────────
    $(document).on('click', '.inc-status-tab', function (e) {
        e.preventDefault();
        SelectedUIDs = []; _incClearSelectAll(); MultipleDeleteOption();
        var status = $(this).data('status') || 'All';
        $('.inc-status-tab').removeClass('active');
        $(this).addClass('active');
        $('.apex-stat-item').removeClass('active');
        $('.apex-stat-item[data-stat-filter="' + status + '"]').addClass('active');
        _clearIncStatusFilter();
        Filter.Status = status; PageNo = 1; getIncomeDetails();
    });

    $(document).on('click', '.PageRefresh', function (e) {
        e.preventDefault(); PageNo = 1; getIncomeDetails();
    });

    $('#searchIncomeData').on('input', debounce(function () {
        Filter.Name = $.trim($(this).val()); PageNo = 1; getIncomeDetails();
    }, 1500));

    $(document).on('r2k:datechange', function (e, dr) {
        Filter.DateFrom = dr.from || '';
        Filter.DateTo   = dr.to   || '';
        PageNo = 1; getIncomeDetails();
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
        getIncomeDetails();
    });

    $(document).on('click', '.incPagination .r2k-pag-btn', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'));
        if (pg) { PageNo = pg; _incClearSelectAll(); getIncomeDetails(); }
    });

    // ── Payment history panel ────────────────────────────────────────────────
    var _incPayPanelUID = null;
    var $incPayPanel    = $('#payDetailPanel');
    var $incPayBody     = $('#payDetailBody');
    var $incPayTitle    = $('#payPanelTitle');

    function _openIncPayPanel($trigger) {
        var transUID = $trigger.data('trans-uid');
        var transNum = $trigger.data('trans-num') || '';

        var rect   = $trigger[0].getBoundingClientRect();
        var panelW = 290;
        var left   = rect.left;
        var top    = rect.bottom + 6;
        if (left + panelW + 16 > window.innerWidth) left = window.innerWidth - panelW - 16;

        $incPayTitle.text(transNum ? 'Payments — ' + transNum : 'Payments');
        $incPayBody.html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-success"></span></div>');
        $incPayPanel.css({ top: top, left: left }).show();
        _incPayPanelUID = transUID;

        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/indirectincome/getPaymentHistory',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ TransUID: transUID }),
            success: function (resp) {
                if (resp && !resp.Error && resp.Payments && resp.Payments.length) {
                    var html = '';
                    resp.Payments.forEach(function (p, i) {
                        if (i > 0) html += '<hr style="margin:8px 0;border-color:#f0f0f0;">';
                        var amt  = parseFloat(p.Amount || 0).toLocaleString('en-IN', { minimumFractionDigits: incDecPoints, maximumFractionDigits: incDecPoints });
                        var date = '';
                        if (p.CreatedOn) {
                            var d = new Date(p.CreatedOn.replace(' ', 'T'));
                            date  = ('0' + d.getDate()).slice(-2) + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + d.getFullYear();
                        }
                        html += '<div class="d-flex justify-content-between align-items-start gap-2">';
                        html += '  <div style="min-width:0;">';
                        html += '    <div class="r2k-text-md" style="font-weight:600;color:#059669">' + incCurSymbol + ' ' + amt + '</div>';
                        html += '    <div class="r2k-text-sm" style="color:#566a7f">' + (p.PaymentTypeName || '—') + '</div>';
                        if (date) html += '  <div class="r2k-text-sm" style="color:#aaa;margin-top:1px">' + date + '</div>';
                        html += '  </div>';
                        html += '</div>';
                    });
                    $incPayBody.html(html);
                } else {
                    $incPayBody.html('<p class="text-muted mb-0 r2k-text-md">No payments found.</p>');
                }
            },
            error: function () {
                $incPayBody.html('<p class="text-danger mb-0 r2k-text-md">Failed to load payments.</p>');
            },
            complete: function() { ajaxLoading(1); }
        });
    }

    $(document).on('click', '.pay-mode-clickable', function (e) {
        if ($(e.target).closest('.transPayAttachBtn').length) return;
        e.stopPropagation();
        var transUID = $(this).data('trans-uid');
        if (_incPayPanelUID === transUID && $incPayPanel.is(':visible')) { $incPayPanel.hide(); _incPayPanelUID = null; return; }
        _openIncPayPanel($(this));
    });
    $(document).on('click', '#payPanelClose', function (e) { e.stopPropagation(); $incPayPanel.hide(); _incPayPanelUID = null; });
    $(document).on('click', function (e) {
        if ($incPayPanel.is(':visible') && !$(e.target).closest('#payDetailPanel, .pay-mode-clickable').length) {
            $incPayPanel.hide(); _incPayPanelUID = null;
        }
    });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { $incPayPanel.hide(); _incPayPanelUID = null; } });
    // ────────────────────────────────────────────────────────────────────────

    // ── Row actions ──────────────────────────────────────────
    $(document).on('click', '.incMarkReceived', function () {
        var uid     = $(this).data('uid');
        var num     = $(this).data('num')     || '';
        var date    = $(this).data('date')    || '';
        var total   = parseFloat($(this).data('total'))   || 0;
        var paid    = parseFloat($(this).data('paid'))    || 0;
        var pending = parseFloat($(this).data('pending')) || total;
        window.rpOpenModal({
            transUID  : uid,
            submitUrl : global_services_url + 'api/indirectincome/recordPayment',
            docNum    : num,
            docDate   : date,
            total     : total,
            paid      : paid,
            pending   : pending,
        });
    });

    $(document).on('click', '.incCancel', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Cancel Income?',
            html: num ? 'Cancel <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', confirmButtonText: 'Yes, Cancel'
        }).then(function (r) { if (r.isConfirmed) _postStatusUpdate(uid, 'Cancelled'); });
    });

    $(document).on('click', '.incDelete', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Delete Income?',
            html: num ? 'Delete <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            ajaxLoading(0);
            $.ajax({
                url    : global_services_url + 'api/indirectincome/deleteIncome',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : _svcParams({ IncomeUID: uid }),
                success: function (resp) {
                    ajaxLoading(1);
                    if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                    getIncomeDetails(1, RowLimit, Filter);
                    showToastNotification(resp.Message || 'Income deleted.', 'success');
                },
                error: function () { ajaxLoading(1); showToastNotification('Failed to delete income.', 'error'); }
            });
        });
    });

    // ══════════════════════════════════════════════════════════
    // Modal — Reset & Populate
    // ══════════════════════════════════════════════════════════
    function _todayStr() {
        return new Date().toISOString().slice(0, 10);
    }

    var _imIsDirty          = false;
    var _imIsCreateMode     = false;
    var _imCatSwapping      = false;
    var _incCatIsDirty      = false;
    var _incCatIsCreateMode = false;

    function _resetIncModal() {
        _imIsCreateMode = false;
        _imIsDirty      = false;
        _incIsEdit = false;
        $('#imUID').val('0');
        $('#incModalTitle').text('Add Income');
        $('#imAmountAddWrap').show();
        $('#imAmountEditWrap').hide();
        $('#imAmountDisplay').text('');
        $('#imFormColumn').removeClass('col-lg-12').addClass('col-lg-8');
        $('#imPaymentColumn').show();
        $('#imAmount').val('');
        if (fpIncDate) fpIncDate.setDate(_todayStr(), false); else $('#imDate').val(_todayStr());
        $('#imCategory').val('');
        if ($.fn.select2 && $('#imCategory').data('select2')) $('#imCategory').trigger('change');
        $('#imNotes').val('');
        $('#imCostCenter').val('');
        $('#imMarkReceivedBtn').removeClass('btn-outline-secondary').addClass('btn-success')
            .html('<i class="ph ph-check me-1"></i>Received');
        $('#imPaymentSection').show();
        if (fpIncPmtDate) fpIncPmtDate.setDate(_todayStr(), false); else $('#imPmtDate').val(_todayStr());
        $('#imPmtTypeUID').val('');
        $('.inc-pmt-pill').removeClass('btn-primary').addClass('btn-outline-secondary');
        $('#imBankUID').val('');
        $('#imBankSection').show();
        $('#imPmtNotes').val('');
        if (typeof _attachResetState === 'function') _attachResetState('Transaction');
    }

    function _populateIncModal(d) {
        _incIsEdit = true;
        $('#imUID').val(d.IncomeUID);
        $('#incModalTitle').text('Edit Income' + (d.IncomeNumber ? ' — ' + d.IncomeNumber : ''));
        $('#imAmountAddWrap').hide();
        $('#imAmountEditWrap').show();
        var fmt = parseFloat(d.Amount || 0).toLocaleString('en-IN', {
            minimumFractionDigits: incDecPoints, maximumFractionDigits: incDecPoints
        });
        $('#imAmountDisplay').text(incCurSymbol + ' ' + fmt);
        $('#imAmount').val(d.Amount || '');
        $('#imFormColumn').removeClass('col-lg-8').addClass('col-lg-12');
        $('#imPaymentColumn').hide();
        if (fpIncDate) fpIncDate.setDate(d.IncomeDate || _todayStr(), false); else $('#imDate').val(d.IncomeDate || _todayStr());
        $('#imCategory').val(d.CategoryUID || '');
        if ($.fn.select2 && $('#imCategory').data('select2')) $('#imCategory').trigger('change');
        $('#imNotes').val(d.Notes || '');
        _setIncCostCenter(d.CostCenterUID || 0, d.CostCenterName || '');
        if (typeof renderTransAttachmentsFromData === 'function') renderTransAttachmentsFromData(d.Attachments || []);
    }

    function _updateBankVisibility(pmtName) {
        if (_noBankTypes.indexOf(pmtName) !== -1) {
            $('#imBankSection').hide();
            $('#imBankUID').val('');
        } else {
            $('#imBankSection').show();
        }
    }

    function _ensureIncDatePickers() {
        if (_incPickersInit) return;
        fpIncDate    = flatpickr('#imDate',    { dateFormat: 'Y-m-d', altInput: true, altFormat: _transFormDateFormat, static: true, position: 'below left', allowInput: false });
        fpIncPmtDate = flatpickr('#imPmtDate', { dateFormat: 'Y-m-d', altInput: true, altFormat: _transFormDateFormat, static: true, position: 'below left', allowInput: false });
        _incPickersInit = true;
    }

    document.getElementById('incomeModal').addEventListener('shown.bs.modal', function () {
        _ensureIncDatePickers();
        _loadIncCostCenters();
    });

    // ── Open for Add ─────────────────────────────────────────
    $(document).on('click', '#addIncomeBtn', function () {
        _resetIncModal();
        new bootstrap.Modal(document.getElementById('incomeModal')).show();
        _imIsCreateMode = true;
        _imIsDirty      = false;
        setTimeout(function () { $('#imAmount').focus(); }, 400);
    });

    // ── Open for Edit ─────────────────────────────────────────
    $(document).on('click', '.incEdit', function () {
        var uid = $(this).data('uid');
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/indirectincome/getIncomeDetail',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ IncomeUID: uid }),
            success: function (resp) {
                ajaxLoading(1);
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                _resetIncModal();
                _populateIncModal(resp.Data);
                new bootstrap.Modal(document.getElementById('incomeModal')).show();
            },
            error: function () { ajaxLoading(1); showToastNotification('Failed to load income details.', 'error'); }
        });
    });

    // ── Mark as Received toggle ──────────────────────────────
    $('#imMarkReceivedBtn').on('click', function () {
        var isReceived = $(this).hasClass('btn-success');
        isReceived = !isReceived;
        if (isReceived) {
            $(this).removeClass('btn-outline-secondary').addClass('btn-success')
                   .html('<i class="ph ph-check me-1"></i>Received');
            $('#imPaymentSection').slideDown(200);
        } else {
            $(this).removeClass('btn-success').addClass('btn-outline-secondary')
                   .html('<i class="ph ph-credit-card me-1"></i>Mark as Received');
            $('#imPaymentSection').slideUp(200);
        }
    });

    // ── Payment type pills ───────────────────────────────────
    $(document).on('click', '.inc-pmt-pill', function () {
        $('.inc-pmt-pill').removeClass('btn-primary').addClass('btn-outline-secondary');
        $(this).removeClass('btn-outline-secondary').addClass('btn-primary');
        $('#imPmtTypeUID').val($(this).data('uid'));
        _updateBankVisibility($(this).data('name') || '');
    });

    // ── Add Category (nested) ────────────────────────────────
    $('#imAddCategoryBtn').on('click', function () {
        $('#incCatModalTitle').text('Add Category');
        $('#incCatSaveBtnLabel').text('Add');
        $('#incCatModalUID').val('0');
        $('#newIncomeCategoryName').val('').removeClass('is-invalid');
        $('#incCatSaveError').hide();
        var incModalEl = document.getElementById('incomeModal');
        var addCatEl   = document.getElementById('addIncomeCategoryModal');
        var incInst    = bootstrap.Modal.getInstance(incModalEl);
        incModalEl.addEventListener('hidden.bs.modal', function () {
            _imCatSwapping = false;
            _incCatIsCreateMode = true;
            _incCatIsDirty      = false;
            var catInst = new bootstrap.Modal(addCatEl);
            addCatEl.addEventListener('hidden.bs.modal', function () {
                new bootstrap.Modal(incModalEl).show();
            }, { once: true });
            catInst.show();
            setTimeout(function () { $('#newIncomeCategoryName').focus(); }, 350);
        }, { once: true });
        _imCatSwapping = true;
        if (incInst) incInst.hide();
    });

    var _incCatData = <?php echo json_encode(array_map(function($c) {
        return ['uid' => (int)$c->CategoryUID, 'name' => $c->CategoryName];
    }, $categories)); ?>;

    $('#saveIncomeCategoryBtn').on('click', function () {
        var name = $.trim($('#newIncomeCategoryName').val());
        if (!name) { $('#newIncomeCategoryName').addClass('is-invalid'); return; }
        $('#newIncomeCategoryName').removeClass('is-invalid');
        var uid    = parseInt($('#incCatModalUID').val()) || 0;
        var isEdit = uid > 0;
        var $btn   = $(this).prop('disabled', true).html('<i class="ph ph-spinner-gap ph-spin me-1"></i>' + (isEdit ? 'Saving…' : 'Adding…'));

        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/indirectincome/' + (isEdit ? 'updateCategory' : 'addCategory'),
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ CategoryUID: uid, CategoryName: name }),
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i><span id="incCatSaveBtnLabel">' + (isEdit ? 'Save' : 'Add') + '</span>');
                if (resp.Error) {
                    $('#incCatSaveError').text(resp.Message).show();
                    return;
                }
                $('#incCatSaveError').hide();
                var $sel = $('#imCategory');
                if (isEdit) {
                    $sel.find('option[value="' + uid + '"]').text(resp.CategoryName);
                    if ($.fn.select2 && $sel.data('select2')) $sel.trigger('change.select2');
                    _incCatData = _incCatData.map(function (c) { return c.uid === uid ? { uid: uid, name: resp.CategoryName } : c; });
                } else {
                    $sel.append(new Option(resp.CategoryName, resp.CategoryUID, true, true));
                    if ($.fn.select2 && $sel.data('select2')) $sel.trigger('change');
                    _incCatData.push({ uid: parseInt(resp.CategoryUID), name: resp.CategoryName });
                }
                _incCatData.sort(function (a, b) { return a.name.localeCompare(b.name); });
                if (typeof _rebuildIncCatFilterList === 'function') _rebuildIncCatFilterList();
                var $mgr = document.getElementById('incCatManagerModal');
                if ($mgr && bootstrap.Modal.getInstance($mgr)) _loadIncCatMgr(resp.Message || (isEdit ? 'Category updated.' : 'Category added.'));
                _incCatIsDirty      = false;
                _incCatIsCreateMode = false;
                bootstrap.Modal.getInstance(document.getElementById('addIncomeCategoryModal')).hide();
                showToastNotification(resp.Message || (isEdit ? 'Category updated.' : 'Category added.'), 'success');
            },
            complete: function() { ajaxLoading(1); }
        });
    });

    // ── Income Category Manager ──────────────────────────────
    function _renderIncCatList(list) {
        if (!list || !list.length) {
            return '<div class="text-center py-5 text-muted r2k-text-88">No categories found.</div>';
        }
        var html = '';
        list.forEach(function (cat) {
            var isSystem = parseInt(cat.IsSystem, 10) === 1;
            var eName = $('<span>').text(cat.CategoryName || '').html();
            var uid   = parseInt(cat.CategoryUID, 10);
            html += '<li class="list-group-item d-flex align-items-center justify-content-between px-3 py-2">';
            html += '<div class="d-flex align-items-center gap-2">';
            html += '<span class="fw-medium r2k-text-88">' + eName + '</span>';
            if (isSystem) {
                html += '<span class="badge bg-label-secondary r2k-text-xs">System</span>';
            }
            html += '</div>';
            html += '<div class="d-flex align-items-center gap-1">';
            if (!isSystem) {
                html += '<button class="btn btn-icon btn-sm text-primary incCatEditBtn" data-uid="' + uid + '" data-name="' + eName + '" title="Edit"><i class="ph ph-note-pencil r2k-text-md"></i></button>';
                html += '<button class="btn btn-icon btn-sm text-danger incCatDeleteBtn" data-uid="' + uid + '" data-name="' + eName + '" title="Delete"><i class="ph ph-trash r2k-text-md"></i></button>';
            } else {
                html += '<span class="text-muted px-2" title="System category — cannot be modified"><i class="ph ph-lock r2k-text-85"></i></span>';
            }
            html += '</div></li>';
        });
        return html;
    }

    function _incCatMgrUpdateCount(visible, total) {
        var text = visible === 0
            ? 'No results found'
            : visible === total
                ? 'Showing 1–' + total + ' of ' + total + ' Results'
                : 'Showing ' + visible + ' of ' + total + ' Results';
        $('#incCatMgrPagination').html('<span class="r2k-text-md" style="color:#6b7280">' + text + '</span>');
    }

    function _incCatMgrFilter() {
        var term    = $.trim($('#incCatMgrSearch').val()).toLowerCase();
        var $items  = $('#incCatMgrList li.list-group-item');
        var visible = 0;
        $items.each(function () {
            var name = $(this).find('.fw-medium').text().toLowerCase();
            var show = !term || name.indexOf(term) !== -1;
            $(this).toggle(show);
            if (show) visible++;
        });
        _incCatMgrUpdateCount(visible, $items.length);
    }

    function _loadIncCatMgr(toastMsg) {
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/indirectincome/getCategoryList',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _svcParams({ PageNo: 1 }),
            success: function (resp) {
                ajaxLoading(1);
                if (resp.Error) {
                    $('#incCatMgrList').html('<li class="list-group-item text-danger py-3 text-center">' + (resp.Message || 'Failed to load.') + '</li>');
                    return;
                }
                $('#incCatMgrList').html(_renderIncCatList(resp.Data || []));
                _incCatMgrFilter();
                if (toastMsg) showToastNotification(toastMsg, 'success');
            },
            error: function () {
                ajaxLoading(1);
                $('#incCatMgrList').html('<li class="list-group-item text-danger py-3 text-center">Failed to load categories.</li>');
            }
        });
    }

    $('#incManageCatBtn').on('click', function () {
        $('#incCatMgrSearch').val('');
        $('#incCatMgrSearchClear').addClass('d-none');
        new bootstrap.Modal(document.getElementById('incCatManagerModal')).show();
        _loadIncCatMgr();
    });

    $('#incAddNewCatFromMgr').on('click', function () {
        $('#incCatModalTitle').text('Add Category');
        $('#incCatSaveBtnLabel').text('Add');
        $('#incCatModalUID').val('0');
        $('#newIncomeCategoryName').val('').removeClass('is-invalid');
        $('#incCatSaveError').hide();
        new bootstrap.Modal(document.getElementById('addIncomeCategoryModal')).show();
        _incCatIsCreateMode = true;
        _incCatIsDirty      = false;
        setTimeout(function () { $('#newIncomeCategoryName').focus(); }, 350);
    });

    $('#incCatMgrSearch').on('input', function () {
        $('#incCatMgrSearchClear').toggleClass('d-none', $(this).val() === '');
        _incCatMgrFilter();
    });

    $('#incCatMgrSearchClear').on('click', function () {
        $('#incCatMgrSearch').val('');
        $(this).addClass('d-none');
        _incCatMgrFilter();
    });

    $(document).on('click', '.incCatEditBtn', function () {
        $('#incCatModalTitle').text('Edit Category');
        $('#incCatSaveBtnLabel').text('Save');
        $('#incCatModalUID').val($(this).data('uid'));
        $('#newIncomeCategoryName').val($(this).data('name')).removeClass('is-invalid');
        $('#incCatSaveError').hide();
        new bootstrap.Modal(document.getElementById('addIncomeCategoryModal')).show();
        _incCatIsCreateMode = false;
        _incCatIsDirty      = false;
        setTimeout(function () { $('#newIncomeCategoryName').focus(); }, 350);
    });

    $(document).on('click', '.incCatDeleteBtn', function () {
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
                url    : global_services_url + 'api/indirectincome/deleteCategory',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : _svcParams({ CategoryUID: uid }),
                success: function (resp) {
                    if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                    _incCatData = _incCatData.filter(function (c) { return c.uid !== uid; });
                    if (typeof _rebuildIncCatFilterList === 'function') _rebuildIncCatFilterList();
                    var $opt = $('#imCategory option[value="' + uid + '"]');
                    if ($opt.length) { $opt.remove(); if ($.fn.select2 && $('#imCategory').data('select2')) $('#imCategory').trigger('change'); }
                    _loadIncCatMgr(resp.Message || 'Category deleted.');

                }
            });
        });
    });

    // ── Save income ──────────────────────────────────────────
    $('#incSaveBtn').on('click', function () {
        var $btn = $(this);

        var amount = parseFloat($('#imAmount').val()) || 0;
        if (amount <= 0) {
            showToastNotification('Income amount must be greater than 0.', 'error');
            if (!_incIsEdit) $('#imAmount').focus();
            return;
        }
        var isReceived = _incIsEdit ? 0 : ($('#imMarkReceivedBtn').hasClass('btn-success') ? 1 : 0);
        if (!_incIsEdit && isReceived && !$('#imPmtTypeUID').val()) {
            showToastNotification('Please select a payment type.', 'error'); return;
        }

        $btn.prop('disabled', true).html('<i class="ph ph-spinner-gap ph-spin me-1"></i>Saving…');
        ajaxLoading(1);

        var fd = new FormData();
        fd.append('IncomeUID',       $('#imUID').val());
        fd.append('Amount',          amount);
        fd.append('IncomeDate',      $('#imDate').val());
        fd.append('CategoryUID',     $('#imCategory').val());
        fd.append('Notes',           $('#imNotes').val());
        fd.append('CostCenterUID',   parseInt($('#imCostCenter').val()) || 0);
        fd.append('IsReceived',      isReceived ? 1 : 0);
        fd.append('PaymentDate',     $('#imPmtDate').val());
        fd.append('PaymentTypeUID',  $('#imPmtTypeUID').val());
        fd.append('BankAccountUID',  $('#imBankUID').val());
        fd.append('PaymentNotes',    $('#imPmtNotes').val());
        fd.append('orgId',           parseInt(JwtData.Org.OrgUID, 10));
        fd.append('userId',          parseInt(JwtData.User.UserUID, 10));
        fd.append('branchId',        parseInt(JwtData.Org.BranchUID, 10) || 1);

        if (typeof collectTransAttachData === 'function') collectTransAttachData(fd);

        var url = _incIsEdit
            ? global_services_url + 'api/indirectincome/updateIncome'
            : global_services_url + 'api/indirectincome/addIncome';

        $.ajax({
            url: url, method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: fd, processData: false, contentType: false,
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                _imIsDirty      = false;
                _imIsCreateMode = false;
                bootstrap.Modal.getInstance(document.getElementById('incomeModal')).hide();
                getIncomeDetails(1, RowLimit, Filter);
                showToastNotification(resp.Message, 'success');
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                showToastNotification('An error occurred. Please try again.', 'error');
            },
            complete: function() { ajaxLoading(1); }
        });
    });

    // ── Select2 on category ──────────────────────────────────
    if ($.fn.select2) {
        $('#imCategory').select2({
            dropdownParent: $('#incomeModal'),
            placeholder: 'Select Category',
            allowClear: true,
            width: '100%',
        });
    }

    // ── Income Detail View Modal ──────────────────────────────
    var _incDetailBadgeMap = {
        'Pending':   'trans-badge-Pending',
        'Received':  'trans-badge-Paid',
        'Cancelled': 'trans-badge-Cancelled'
    };
    var _incDetailIconMap = {
        'Pending':   'ph ph-clock',
        'Received':  'ph ph-check-circle',
        'Cancelled': 'ph ph-x-circle'
    };

    function _buildIncDetailBody(d) {
        function fmtDate(val) {
            if (!val) return 'N/A';
            var dt = new Date(val);
            return isNaN(dt.getTime()) ? val : dt.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
        }
        function esc(s) { return $('<span>').text(s || '').html(); }

        var pmtHtml = '';
        if (d.PaymentTypeName) {
            pmtHtml += '<div class="mb-2"><span class="badge bg-label-success r2k-text-sm" style="padding:3px 10px"><i class="ph ph-credit-card me-1"></i>' + esc(d.PaymentTypeName) + '</span></div>';
        }
        var pmtRows = [];
        if (d.PaymentDate)      pmtRows.push('<i class="ph ph-calendar me-1" style="color:#94a3b8;"></i>' + esc(fmtDate(d.PaymentDate)));
        if (d.BankName)         pmtRows.push('<i class="ph ph-bank me-1 r2k-text-sm" style="color:#94a3b8"></i>' + esc(d.BankName));
        if (d.BankAccountName)  pmtRows.push('<span style="padding-left:14px;">' + esc(d.BankAccountName) + '</span>');
        if (d.AccountNumber)    pmtRows.push('<span class="font-monospace" style="padding-left:14px;letter-spacing:.05em">' + esc(d.AccountNumber) + '</span>');
        if (d.PaymentReference) pmtRows.push('<i class="ph ph-hash me-1" style="color:#94a3b8;"></i>Ref: <span style="font-weight:600;">' + esc(d.PaymentReference) + '</span>');
        if (pmtRows.length) pmtHtml += '<div class="r2k-text-md" style="color:#475569;line-height:2.1">' + pmtRows.join('<br>') + '</div>';

        var taxHtml = '';
        if (parseInt(d.TaxApplicable) && parseFloat(d.TaxAmount) > 0) {
            taxHtml += ' <span class="badge bg-label-info r2k-text-xs">Tax ' + esc(d.TaxPercentage) + '%</span>';
        }

        var boxS = 'background:#f8fafc;border:1px solid #e9ecef;border-radius:8px;padding:12px 14px;height:100%;';
        var lb   = 'font-size:var(--r2k-text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:#94a3b8;margin-bottom:6px;';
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
        html += field('Income Date', esc(fmtDate(d.IncomeDate)));
        html += field('Amount', incCurSymbol + ' ' + parseFloat(d.Amount || 0).toFixed(incDecPoints) + taxHtml, 'font-size:1.05rem;');
        html += field('Category', d.CategoryName
            ? '<span class="badge text-bg-light border r2k-text-md" style="font-weight:600;padding:5px 10px">' + esc(d.CategoryName) + '</span>'
            : '<span class="text-muted r2k-text-85" style="font-weight:400">Not set</span>');
        html += field('Created On', esc(fmtDate(d.CreatedOn)));
        if (pmtHtml) {
            html += '<div class="col-12"><div style="' + boxS + 'border-left:3px solid #059669;">' +
                        '<div style="' + lb + '">Payment Details</div>' + pmtHtml +
                    '</div></div>';
        } else {
            html += field('Payment', '<span class="text-muted r2k-text-85" style="font-weight:400">No payment recorded</span>');
        }
        if (d.Notes)        html += field12('Notes', esc(d.Notes));
        if (d.PaymentNotes) html += field12('Payment Notes', esc(d.PaymentNotes));
        html += '<div class="col-12"><div class="r2k-text-sm" style="color:#94a3b8;padding:8px 2px 0;border-top:1px solid #f1f5f9">' +
                    'Last updated' +
                    (d.UpdatedByName ? ' by <span style="color:#475569;font-weight:600;">' + esc(d.UpdatedByName) + '</span>' : '') +
                    (d.UpdatedOn ? ' &middot; ' + esc(fmtDate(d.UpdatedOn)) : '') +
                '</div></div>';
        html += '</div></div>';
        return html;
    }

    $(document).on('click', '.incViewDetail', function () {
        var uid = $(this).data('uid');
        var $modal = $('#incDetailModal');

        $('#incDetailNum').text('Loading…');
        $('#incDetailDate').text('');
        $('#incDetailBadge').attr('class', 'trans-badge ms-1').text('');
        $('#incDetailBody').html('<div class="d-flex justify-content-center align-items-center py-5"><div class="spinner-border spinner-border-sm text-success"></div></div>');

        new bootstrap.Modal($modal[0]).show();

        ajaxLoading(0);
        $.ajax({
            url: global_services_url + 'api/indirectincome/getIncomeDetail', method: 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: _svcParams({ IncomeUID: uid }),
            success: function (resp) {
                if (resp.Error) {
                    $('#incDetailBody').html('<div class="text-danger text-center py-4">' + resp.Message + '</div>');
                    return;
                }
                var d = resp.Data;
                var status = d.DocStatus || 'Pending';
                var badgeClass = _incDetailBadgeMap[status] || 'trans-badge-Draft';
                var icon = _incDetailIconMap[status] || 'ph ph-circle';

                $('#incDetailNum').text(d.IncomeNumber || '—');
                if (d.IncomeDate) {
                    var dt = new Date(d.IncomeDate);
                    $('#incDetailDate').text(dt.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }));
                }
                $('#incDetailBadge').attr('class', 'trans-badge ms-1 ' + badgeClass)
                    .html('<i class="' + icon + ' r2k-text-md"></i> ' + status);

                $('#incDetailBody').html(_buildIncDetailBody(d));
            },
            error: function () {
                $('#incDetailBody').html('<div class="text-danger text-center py-4">Failed to load income details.</div>');
            },
            complete: function() { ajaxLoading(1); }
        });
    });

    if (window.location.search.indexOf('action=create') !== -1 && (!_pageActions || _pageActions.create !== 0)) {
        $('#addIncomeBtn').trigger('click');
    }

    // ── Income modal dirty-tracking ─────────────────────────────────────────
    $(document).on('input change', '#imAmount, #imDate, #imCategory, #imNotes, #imPmtTypeUID, #imBankUID, #imPmtDate, #imPmtNotes, #imMarkReceivedBtn, .inc-pmt-pill', function () {
        if (_imIsCreateMode) _imIsDirty = true;
    });

    // ── Income modal unsaved-changes guard ──────────────────────────────────
    $(document).on('hide.bs.modal', '#incomeModal', function (e) {
        if (!_imIsDirty || !_imIsCreateMode || _imCatSwapping) return;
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
                _imIsDirty      = false;
                _imIsCreateMode = false;
                bootstrap.Modal.getInstance(document.getElementById('incomeModal')).hide();
            }
        });
    });

    // ── Income Category modal dirty-tracking ────────────────────────────────
    $(document).on('input', '#newIncomeCategoryName', function () {
        if (_incCatIsCreateMode) _incCatIsDirty = true;
    });

    // ── Income Category modal unsaved-changes guard ─────────────────────────
    $(document).on('hide.bs.modal', '#addIncomeCategoryModal', function (e) {
        if (!_incCatIsDirty || !_incCatIsCreateMode) return;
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
                _incCatIsDirty      = false;
                _incCatIsCreateMode = false;
                bootstrap.Modal.getInstance(document.getElementById('addIncomeCategoryModal')).hide();
            }
        });
    });

    // ── Checkbox / select-all wiring ─────────────────────────────────────
    basePageHeaderFunc(ModuleHeader, ModuleTable, ModuleRow);

    $(ModuleHeader).on('click', function () {
        _incUpdateSelectAllBanner();
    });

    $(document).on('change', ModuleRow, function () {
        onClickOfCheckbox(this, ModuleTable, ModuleHeader, ModuleRow);
        _incUpdateSelectAllBanner();
        MultipleDeleteOption();
    });

    $(document).on('click', '#incSelectAllLink', function (e) {
        e.preventDefault();
        _incSelectAllMode = true;
        _incUpdateSelectAllBanner();
    });

    $(document).on('click', '#incSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ModuleTable, ModuleRow);
        $(ModuleHeader).prop('checked', false).prop('indeterminate', false);
        _incClearSelectAll();
        MultipleDeleteOption();
    });

    // ── Bulk delete ───────────────────────────────────────────────────────
    $('#btnDelete').on('click', function () {
        var count = _incSelectAllMode ? _incTotalRecords : SelectedUIDs.length;
        Swal.fire({
            title: 'Delete ' + count + ' income record' + (count === 1 ? '' : 's') + '?',
            text : 'This cannot be undone.',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            deleteMultipleIncomes();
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

    getIncomeDetails(PageNo, RowLimit, Filter);

});
</script>

<?php $this->load->view('common/transactions/print_modals'); ?>
<?php $this->load->view('common/imagepreview_modal'); ?>
<?php $this->load->view('common/modals/attach_preview'); ?>
<script src="/js/transactions/attachments.js"></script>
