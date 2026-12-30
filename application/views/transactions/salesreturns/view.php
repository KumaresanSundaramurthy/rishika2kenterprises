<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">

            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>
                <?php
                $initTab    = $InitTab    ?? 'All';
                $initSearch = $InitSearch ?? '';
                $tabFilterMap = [
                    'All'       => ['srPayStatusFilter', 'srPayModeFilter', 'srCreatedByFilter', 'srPartyFilterTrigger'],
                    'SRPending' => ['srPayStatusFilter', 'srPayModeFilter', 'srCreatedByFilter', 'srPartyFilterTrigger'],
                    'Paid'      => ['srPayModeFilter', 'srCreatedByFilter', 'srPartyFilterTrigger'],
                    'Cancelled' => ['srCreatedByFilter', 'srPartyFilterTrigger'],
                    'Draft'     => ['srCreatedByFilter', 'srPartyFilterTrigger'],
                ];
                $visibleFilters = $tabFilterMap[$initTab] ?? $tabFilterMap['All'];
                $cur = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                ?>

                        <!-- ── Filter Row ─────────────────────────────────── -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap<?php echo $initSearch ? ' is-expanded r2k-search-active' : ''; ?>">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="searchTransactionData" placeholder="Return # or customer..." value="<?php echo htmlspecialchars($initSearch); ?>">
                                <i class="ph ph-x r2k-clear<?php echo $initSearch ? '' : ' d-none'; ?>"></i>
                            </div>
                            <a href="javascript:void(0);" id="srPayStatusFilter" class="apex-filter-btn<?php echo in_array('srPayStatusFilter', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by Payment Status"><i class="ph ph-wallet me-1"></i>Pay Status</a>
                            <a href="javascript:void(0);" id="srPayModeFilter" class="apex-filter-btn<?php echo in_array('srPayModeFilter', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by Payment Mode"><i class="ph ph-credit-card me-1"></i>Pay Mode</a>
                            <?php if (count($OrgUsers ?? []) > 1): ?>
                            <a href="javascript:void(0);" id="srCreatedByFilter" class="apex-filter-btn<?php echo in_array('srCreatedByFilter', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by User"><i class="ph ph-user me-1"></i>Updated By</a>
                            <?php endif; ?>
                            <a href="javascript:void(0);" id="srPartyFilterTrigger" class="apex-filter-btn<?php echo in_array('srPartyFilterTrigger', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by Customer"><i class="ph ph-storefront me-1"></i>Customer</a>
                            <?php $this->load->view('common/transactions/date_filter_btn'); ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-filter-btn pageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Page Refresh'; ?>"><i class="ph ph-arrows-clockwise"></i></a>
                            <?php if (($RoleModuleActions['delete'] ?? 1) != 0): ?>
                            <div class="btn-group d-none" id="ActionsDD-Div">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ph ph-sliders"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end r2k-export-menu r2k-actions-menu">
                                    <li class="d-none" id="DeleteOption"><a class="dropdown-item text-danger" href="javascript:void(0);" id="btnDelete"><i class="ph ph-trash me-2"></i><?php echo 'Delete'; ?></a></li>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <?php if (($RoleModuleActions['export'] ?? 1) != 0): ?>
                            <?php $this->load->view('common/partials/export_btn'); ?>
                            <?php endif; ?>
                            <?php if (($RoleModuleActions['create'] ?? 1) != 0): ?>
                            <a href="<?= site_url('salesreturns/create') ?>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Sales Return'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <?php endif; ?>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)):
                        $stats       = $SummaryStats ?? [];
                        $activeStatuses = ['Approved', 'Partial', 'Paid'];
                        $cntAll     = array_sum(array_map(fn($s) => $stats[$s]['count']  ?? 0, $activeStatuses));
                        $amtAll     = array_sum(array_map(fn($s) => $stats[$s]['amount'] ?? 0, $activeStatuses));
                        $cntPending = ($stats['Approved']['count']  ?? 0) + ($stats['Partial']['count']  ?? 0);
                        $amtPending = ($stats['Approved']['amount'] ?? 0) + ($stats['Partial']['amount'] ?? 0);
                        $cntPaid    = $stats['Paid']['count']  ?? 0;
                        $amtPaid    = $stats['Paid']['amount'] ?? 0;
                        $cntDraft   = $stats['Draft']['count'] ?? 0;
                        $statsItems = [
                            ['label' => 'All Returns', 'status' => 'All',       'icon' => 'ph ph-arrow-u-up-left',  'iconBg' => '#fff1f2', 'iconColor' => '#f43f5e', 'count' => $cntAll,     'amount' => $amtAll],
                            ['label' => 'Pending',     'status' => 'SRPending', 'icon' => 'ph ph-clock-countdown',  'iconBg' => '#fff7ed', 'iconColor' => '#f97316', 'count' => $cntPending, 'amount' => $amtPending],
                            ['label' => 'Paid',        'status' => 'Paid',      'icon' => 'ph ph-check-circle',     'iconBg' => '#dcfce7', 'iconColor' => '#16a34a', 'count' => $cntPaid,    'amount' => $amtPaid],
                            ['label' => 'Drafts',      'status' => 'Draft',     'icon' => 'ph ph-note-pencil',      'iconBg' => '#f1f5f9', 'iconColor' => '#64748b', 'count' => $cntDraft,   'amount' => 0],
                        ]; ?>
                        <div class="apex-stats-strip">
                            <?php foreach ($statsItems as $stat): ?>
                            <div class="apex-stat-item <?php echo $stat['status'] === $initTab ? 'active' : ''; ?>" data-status="<?php echo $stat['status']; ?>" data-stat-filter="<?php echo $stat['status']; ?>" style="--stat-color:<?php echo $stat['iconColor']; ?>">
                                <div class="apex-stat-icon" style="background:<?php echo $stat['iconBg']; ?>;"><i class="<?php echo $stat['icon']; ?>" style="color:<?php echo $stat['iconColor']; ?>;"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label"><?php echo $stat['label']; ?></div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo $stat['count']; ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal($stat['amount']); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                <div class="container-xxl flex-grow-1">
                    <!-- ── Main Card ── -->
                    <div class="card apex-main-card">

                        <!-- ── Tabs Row ──────────────────────────────────── -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs" id="srStatusTabs" role="tablist" data-trans-path="/salesreturns">
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'All' ? ' active' : ''; ?> sr-status-tab" data-status="All" data-url-tab="all" href="javascript:void(0);">All <span class="trans-tab-count ms-1<?php echo ($initTab !== 'All' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'All' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'SRPending' ? ' active' : ''; ?> sr-status-tab" data-status="SRPending" data-url-tab="pending" href="javascript:void(0);">Pending <span class="trans-tab-count ms-1<?php echo ($initTab !== 'SRPending' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'SRPending' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Paid' ? ' active' : ''; ?> sr-status-tab" data-status="Paid" data-url-tab="paid" href="javascript:void(0);">Paid <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Paid' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Paid' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Cancelled' ? ' active' : ''; ?> sr-status-tab" data-status="Cancelled" data-url-tab="cancelled" href="javascript:void(0);">Cancelled <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Cancelled' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Cancelled' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Draft' ? ' active' : ''; ?> sr-status-tab" data-status="Draft" data-url-tab="drafts" href="javascript:void(0);">Drafts <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Draft' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Draft' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                            </ul>
                            <?php $this->load->view('common/transactions/filter_notice'); ?>
                        </div>

                        <!-- Select-all banner -->
                        <div id="srSelectAllBanner" class="r2k-select-all-banner d-none">
                            <span id="srSelectAllMsg"></span>
                            <a href="javascript:void(0);" id="srSelectAllLink" class="ms-2"></a>
                            <a href="javascript:void(0);" id="srSelectAllClear" class="ms-2 d-none">Clear selection</a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="srTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input table-chkbox srHeaderCheck" type="checkbox">
                                            </div>
                                        </th>
                                        <th class="<?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Number" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                            # Bill / Return <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Number"></i>
                                        </th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Amount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                            Amount <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Amount"></i>
                                        </th>
                                        <th>Payment Status</th>
                                        <th>Payment Mode</th>
                                        <th>Customer</th>
                                        <th>Last Updated</th>
                                        <th class="text-center" style="width:50px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="srTbody" class="r2k-tbody table-border-bottom-0">
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center srPagination apex-pag-sticky r2k-pag-hidden" id="srPagination">
                        </div>

                    </div>


                    <?php $this->load->view('common/transactions/print_modals'); ?>

                </div>
            </div>

            <?php $this->load->view('common/imagepreview_modal'); ?>

            <?php
            $rpAccentColor = '#198754'; $rpAccentBg = '#e8f5e9';
            $rpPartyIcon   = 'ph-user';  $rpDocLabel  = 'Sales Return';
            $rpTotalIcon   = 'ph-arrow-u-up-left';
            $rpNumId       = 'rpInvNum'; $rpDateId    = 'rpInvDate';
            $rpBtnLabel    = 'Refund Payment';
            $this->load->view('common/transactions/payment_modal');
            ?>

            <!-- Apply Credit to Invoice Modal -->
            <div class="modal fade" id="applyCreditModal" tabindex="-1" aria-hidden="true" aria-labelledby="applyCreditModalLabel">
                <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
                    <div class="modal-content">
                        <div class="modal-header py-3" style="background:#e3f2fd;border-bottom:1px solid #bbdefb;">
                            <div>
                                <h6 class="modal-title fw-semibold mb-0" style="color:#1565c0;" id="applyCreditModalLabel">
                                    <i class="ph ph-credit-card me-2"></i>Apply Credit to Invoice
                                </h6>
                                <div class="text-muted r2k-text-md" style="margin-top:2px">
                                    Sales Return: <strong id="acSrNum">—</strong>
                                </div>
                            </div>
                            <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3">
                            <input type="hidden" id="acSalesReturnUID">

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2 rounded text-center" style="background:#e8f5e9;border:1px solid #c8e6c9;">
                                        <div class="text-muted r2k-text-sm">Customer</div>
                                        <div class="fw-semibold text-truncate r2k-text-md" id="acPartyName">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded text-center" style="background:#fff3e0;border:1px solid #ffe0b2;">
                                        <div class="text-muted r2k-text-sm">Available Credit</div>
                                        <div class="fw-semibold r2k-text-88" style="color:#e65100" id="acCreditBalance">—</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label r2k-text-md" style="font-weight:500">Select Invoice <span class="text-danger">*</span></label>
                                <select id="acInvoiceUID" class="form-select form-select-sm">
                                    <option value="">— Select Invoice —</option>
                                </select>
                            </div>

                            <div id="acInvoiceInfo" class="d-none mb-3">
                                <div class="row g-2">
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#f3e5f5;border:1px solid #e1bee7;">
                                            <div class="text-muted r2k-text-xs">Invoice Total</div>
                                            <div class="fw-semibold r2k-text-md" id="acInvTotal">—</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#e8eaf6;border:1px solid #c5cae9;">
                                            <div class="text-muted r2k-text-xs">Paid</div>
                                            <div class="fw-semibold r2k-text-md" id="acInvPaid">—</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#e3f2fd;border:1px solid #bbdefb;">
                                            <div class="text-muted r2k-text-xs">Pending</div>
                                            <div class="fw-semibold r2k-text-md" style="color:#1565c0" id="acInvBalance">—</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label r2k-text-md" style="font-weight:500">Amount to Apply <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text" id="acCurrencySymbol">₹</span>
                                    <input type="number" class="form-control" id="acAmount" min="0.01" step="any" placeholder="0.00">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label r2k-text-md" style="font-weight:500">Notes</label>
                                <input type="text" class="form-control form-control-sm" id="acNotes" placeholder="Optional note">
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-sm btn-primary" id="btnSubmitApplyCredit">
                                <i class="ph ph-check me-1"></i>Apply Credit
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <?php $this->load->view('common/modals/send_communication'); ?>

            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'srPayStatusFilterBox',
        'triggerId'  => 'srPayStatusFilter',
        'title'      => 'Payment Status',
        'icon'       => 'ph ph-wallet',
        'filterKey'  => 'PaymentStatus',
        'checkClass' => 'sr-pay-status-chk',
        'items'      => [
            ['value' => 'Pending',        'label' => 'Pending',        'icon' => 'ph ph-clock-countdown',    'color' => '#e65100'],
            ['value' => 'Partially Paid', 'label' => 'Partially Paid', 'icon' => 'ph ph-circle-half',       'color' => '#0d47a1'],
            ['value' => 'Paid',           'label' => 'Paid',           'icon' => 'ph ph-check-circle', 'color' => '#2e7d32'],
        ],
    ],
]); ?>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'srPayModeFilterBox',
        'triggerId'  => 'srPayModeFilter',
        'title'      => 'Payment Mode',
        'icon'       => 'ph ph-credit-card',
        'filterKey'  => 'PaymentMode',
        'checkClass' => 'sr-pay-mode-chk',
        'items'      => [],
    ],
]); ?>

<?php if (count($OrgUsers ?? []) > 1): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'srCreatedByFilterBox',
        'triggerId'  => 'srCreatedByFilter',
        'checkClass' => 'sr-user-chk',
        'OrgUsers'   => $OrgUsers ?? [],
    ],
]); ?>
<?php endif; ?>

<?php $this->load->view('common/filter_panels/col_party_filter_box', [
    'ColPartyFilterConfig' => [
        'id'    => 'srPartyFilterBox',
        'title' => 'Filter by Customer',
        'icon'  => 'ph ph-user',
    ],
]); ?>

<?php $this->load->view('common/transactions/footer'); ?>

<script src="/js/common/communication.js"></script>
<script src="/js/common/party_filter.js"></script>
<script src="/js/transactions/attachments.js"></script>
<script src="/js/core/viewmodal.js"></script>
<script src="/js/core/a4_print.js"></script>
<script src="/js/transactions/filter_bar.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/core/pagination.js"></script>
<script src="/js/transactions/salesreturns.js"></script>

<script>

const ModuleId     = 106;
const ModuleTable  = '#srTable';

var _srInitTab    = <?php echo json_encode($InitTab    ?? 'All'); ?>;
var _srInitSearch = <?php echo json_encode($InitSearch ?? ''); ?>;
var _initPage     = <?php echo (int)($InitPage ?? 1); ?>;
var _pageActions  = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;

function showProcessing(label) { showUIBlock(label); }
function hideProcessing()       { hideUIBlock(); }

function updateSummaryStats(stats) {
    if (!document.querySelector('.apex-stats-strip')) return;
    var cur = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? "₹"); ?>';
    function fmt(v) { return cur + ' ' + smartDecimal(parseFloat(v)); }
    function cnt(s) { return stats[s] ? parseInt(stats[s].count  || 0) : 0; }
    function amt(s) { return stats[s] ? parseFloat(stats[s].amount || 0) : 0; }

    // All = active only (excludes Draft, Cancelled, Rejected)
    var cntAll = cnt('Approved') + cnt('Partial') + cnt('Paid');
    var amtAll = amt('Approved') + amt('Partial') + amt('Paid');

    var cntPending = cnt('Approved') + cnt('Partial');
    var amtPending = amt('Approved') + amt('Partial');

    var cntPaid = cnt('Paid'), amtPaid = amt('Paid');
    var cntDraft = cnt('Draft'), amtDraft = amt('Draft');

    $('.apex-stat-item[data-stat-filter="All"]       .apex-stat-count').text(cntAll.toLocaleString());
    $('.apex-stat-item[data-stat-filter="All"]       .apex-stat-amount').text(fmt(amtAll));
    $('.apex-stat-item[data-stat-filter="SRPending"] .apex-stat-count').text(cntPending.toLocaleString());
    $('.apex-stat-item[data-stat-filter="SRPending"] .apex-stat-amount').text(fmt(amtPending));
    $('.apex-stat-item[data-stat-filter="Paid"]      .apex-stat-count').text(cntPaid.toLocaleString());
    $('.apex-stat-item[data-stat-filter="Draft"]     .apex-stat-count').text(cntDraft.toLocaleString());
}
const ModulePag    = '.srPagination';
const ModuleHeader = '.srHeaderCheck';
const ModuleRow    = '.srCheck';

$(function () {
    'use strict';

    _checkPendingToast('_srPendingToast');
    PageNo = _initPage;
    Filter['Status'] = _srInitTab;
    if (_srInitSearch) { Filter.Name = _srInitSearch; }
    initExport({ moduleUID: 106, getFilters: function () {
        return $.extend({}, Filter,
            payStatusFilter   ? payStatusFilter.getState()   : {},
            payModeFilter     ? payModeFilter.getState()     : {},
            srCreatedByFilter ? srCreatedByFilter.getState() : {},
            srPartyFilter     ? srPartyFilter.getState()     : {}
        );
    } });

    // ── Column-level Payment Status filter ──────────────────────────────
    var payStatusFilter = new TransColFilter({
        boxId       : 'srPayStatusFilterBox',
        triggerId   : 'srPayStatusFilter',
        filterKey   : 'PaymentStatus',
        activeClass : 'has-filter',
        onApply     : function () { PageNo = 1; getSalesReturnsDetails(); }
    });

    var payModeFilter = new TransColFilter({
        boxId       : 'srPayModeFilterBox',
        triggerId   : 'srPayModeFilter',
        filterKey   : 'PaymentMode',
        activeClass : 'has-filter',
        onApply     : function () { PageNo = 1; getSalesReturnsDetails(); }
    });

    // Lazy-load payment modes on first click (Upstash → AJAX)
    var _payModeFilterPromise = null;
    $(document).on('click', '#srPayModeFilter', function () {
        if (_payModeFilterPromise) return;
        _payModeFilterPromise = loadCachedFilterData('payment-types', '/payments/getPaymentTypes').then(function (types) {
            payModeFilter.setItems(types.map(function (t) { return { value: t.Name, label: t.Name }; }));
        }).catch(function () { _payModeFilterPromise = null; });
    });

    var srCreatedByFilter = (document.getElementById('srCreatedByFilterBox'))
        ? new TransColFilter({
            boxId       : 'srCreatedByFilterBox',
            triggerId   : 'srCreatedByFilter',
            filterKey   : 'UpdatedByUIDs',
            activeClass : 'has-filter',
            onApply     : function () { PageNo = 1; getSalesReturnsDetails(); }
        })
        : null;

    var srPartyFilter = new TransPartyColFilter({
        boxId     : 'srPartyFilterBox',
        triggerId : 'srPartyFilterTrigger',
        partyType : 'customer',
        filterKey : 'PartyUID',
        onApply   : function () { PageNo = 1; getSalesReturnsDetails(); }
    });

    var _origGetSalesReturnsDetails = getSalesReturnsDetails;
    getSalesReturnsDetails = function (pageNo, rowLimit, filter, afterLoad) {
        var f = $.extend({}, filter || Filter,
            payStatusFilter   ? payStatusFilter.getState()   : {},
            payModeFilter     ? payModeFilter.getState()     : {},
            srCreatedByFilter ? srCreatedByFilter.getState() : {},
            srPartyFilter     ? srPartyFilter.getState()     : {}
        );
        _origGetSalesReturnsDetails(pageNo, rowLimit, f, afterLoad);
    };

    // Initial page load — fetch from services (PHP no longer pre-renders the list)
    getSalesReturnsDetails();

    // ── Create / Edit — inject returnTab + returnPage ──────────────────
    $(document).on('click', 'a[href="<?= site_url('salesreturns/create') ?>"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = global_base_url + 'salesreturns/create?' + params.toString();
    });
    $(document).on('click', 'a[href^="/salesreturns/edit/"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = $(this).attr('href') + '?' + params.toString();
    });

    var _srTabFilterMap = <?= json_encode($tabFilterMap); ?>;
    var _allSrFilterEls = <?= json_encode(array_values(array_unique(array_merge(...array_values($tabFilterMap))))); ?>;

    function _resetSrFilters() {
        var $wrap = $('#searchTransactionData').closest('.r2k-search-wrap');
        $('#searchTransactionData').val('');
        $wrap.find('.r2k-clear').addClass('d-none');
        $wrap.removeClass('is-expanded r2k-search-active');
        Filter.Name = '';
        if (payStatusFilter)   { payStatusFilter.reset(); }
        if (payModeFilter)     { payModeFilter.reset(); }
        if (srCreatedByFilter) { srCreatedByFilter.reset(); }
        if (srPartyFilter)     { srPartyFilter.reset(); }
        $('.trans-col-filterbox, .tpcf-box').hide();
    }

    _applyTabFilters(_srInitTab, _srTabFilterMap, _allSrFilterEls);

    $(document).on('click', '[data-stat-filter]', function () {
        var status = $(this).data('stat-filter') || 'All';
        _resetSrFilters();
        $('.apex-stat-item').removeClass('active');
        $(this).addClass('active');
        $('.sr-status-tab').removeClass('active');
        $('.sr-status-tab[data-status="' + status + '"]').addClass('active');
        _applyTabFilters(status, _srTabFilterMap, _allSrFilterEls);
        Filter.Status = status;
        PageNo = 1;
        _updateTransTabUrl(status, '');
        getSalesReturnsDetails();
    });

    $(document).on('click', '.sr-status-tab', function (e) {
        e.preventDefault();
        SelectedUIDs = []; _srClearSelectAll(); MultipleDeleteOption();
        _resetSrFilters();
        $('.sr-status-tab').removeClass('active');
        $(this).addClass('active');
        $('.apex-stat-item').removeClass('active');
        var status = $(this).data('status') || 'All';
        $('.apex-stat-item[data-stat-filter="' + status + '"]').addClass('active');
        _applyTabFilters(status, _srTabFilterMap, _allSrFilterEls);
        Filter.Status = status;
        PageNo = 1;
        _updateTransTabUrl(status, '');
        getSalesReturnsDetails();
    });

    $(document).on('click', '.pageRefresh', function (e) { e.preventDefault(); PageNo = 1; getSalesReturnsDetails(); });

    $('#searchTransactionData').on('input', function () {
        var curTab = $('.sr-status-tab.active').data('status') || 'All';
        _updateTransTabUrl(curTab, $.trim($(this).val()));
    });
    $('#searchTransactionData').on('input', debounce(function () {
        Filter.Name = $.trim($(this).val()); PageNo = 1; getSalesReturnsDetails();
    }, 1500));

    $(document).on('r2k:datechange', function (e, dr) {
        Filter.DateFrom = dr.from; Filter.DateTo = dr.to;
        PageNo = 1; getSalesReturnsDetails();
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
        getSalesReturnsDetails();
    });

    $(document).on('click', '.srPagination .r2k-pag-btn:not(.disabled):not(.active)', function (e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'), 10);
        if (page) { PageNo = page; _srClearSelectAll(); getSalesReturnsDetails(); }
    });

    // ── Cancel Sales Return ─────────────────────────────────────────────────────
    var _srCancelSetting = '<?php echo addslashes($JwtData->TransSettings->SalesReturnCancelAction ?? 'ask'); ?>';

    var _srCancelActionMeta = {
        recover : {
            label: 'Recover from Customer',
            desc : 'The refunded amount will be recorded as <strong>due from the customer</strong>. Their balance will reflect what they need to return. Physical recovery must be arranged separately.'
        },
        writeoff: {
            label: 'Write Off',
            desc : 'The refunded amount is <strong>accepted as a business loss</strong>. No recovery will be attempted. The SR is cancelled and the payment records are marked as written off.'
        }
    };

    function _buildSRPaymentActionHtml(defaultAction) {
        var isAsk = (defaultAction === 'ask');
        var html  = '';

        if (isAsk) {
            html += '<div class="mt-3 text-start">';
            html += '<label class="form-label fw-semibold small mb-1">Select action for the paid-out refund:</label>';
            html += '<select class="form-select form-select-sm" id="swalSRCancelAction">';
            html += '<option value="">— Choose an action —</option>';
            $.each(_srCancelActionMeta, function (val, m) {
                html += '<option value="' + val + '">' + m.label + '</option>';
            });
            html += '</select>';
            html += '<div id="swalSRCancelDesc" class="text-muted small mt-2 p-2 rounded" style="background:#f8f9fa;min-height:36px;"></div>';
            html += '</div>';
        } else {
            var meta = _srCancelActionMeta[defaultAction] || {};
            html += '<div class="mt-3 text-start" id="swalSRPresetWrap">';
            html += '<div class="p-2 rounded small" style="background:#f0f4ff;border-left:3px solid #696cff;">';
            html += meta.desc || '';
            html += '</div>';
            html += '<a href="javascript:void(0)" class="small text-primary mt-2 d-inline-block" id="swalSRChangeAction">&#9998; Click here to change</a>';
            html += '</div>';
            html += '<div class="mt-2 text-start d-none" id="swalSRChangeWrap">';
            html += '<label class="form-label fw-semibold small mb-1">Select a different action:</label>';
            html += '<select class="form-select form-select-sm" id="swalSRCancelAction">';
            $.each(_srCancelActionMeta, function (val, m) {
                html += '<option value="' + val + '"' + (val === defaultAction ? ' selected' : '') + '>' + m.label + '</option>';
            });
            html += '</select>';
            html += '<div id="swalSRCancelDesc" class="text-muted small mt-2 p-2 rounded" style="background:#f8f9fa;">' + meta.desc + '</div>';
            html += '</div>';
        }
        return html;
    }

    $(document).on('click', '.sr-status-update', function () {
        var uid    = $(this).data('uid');
        var status = $(this).data('status');
        var num    = $(this).data('num') || '';

        if (status !== 'Cancelled') {
            ajaxLoading(1);
            $.ajax({
                url    : global_services_url + 'api/salesreturns/updateSalesReturnStatus',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { TransUID: uid, Status: status, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
                success: function (resp) {
                    ajaxLoading(0);
                    hideUIBlock();
                    if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                    showToastNotification(resp.Message || 'Status updated.', 'success');
                    getSalesReturnsDetails();
                },
                error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Try again.' }); }
            });
            return;
        }

        // Dependencies pre-loaded at page load — read from data attributes
        var deps = {
            HasCreditApplied : parseInt($(this).data('credit-applied')) === 1,
            HasRefunds       : parseFloat($(this).data('refund')) > 0,
            RefundAmount     : parseFloat($(this).data('refund')) || 0
        };

        if (deps.HasCreditApplied) {
            Swal.fire({
                icon             : 'error',
                title            : 'Cannot Cancel',
                html             : 'This Sales Return has already been applied to one or more invoices.<br><br>'
                                 + '<span class="text-muted small">Please reverse the credit allocations before cancelling.</span>',
                confirmButtonColor: '#dc3545'
            });
            return;
        }
        _showSRCancelDialog(uid, num, deps);
    });

    function _showSRCancelDialog(uid, num, deps) {
        var sym      = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? "₹"); ?>';
        var safeNum  = num ? '<strong>' + $('<span>').text(num).html() + '</strong>' : 'this sales return';
        var html     = 'Cancel ' + safeNum + '? This cannot be undone.';

        if (deps.HasRefunds) {
            var fmtAmt = parseFloat(deps.RefundAmount).toLocaleString('en-IN', { minimumFractionDigits: 2 });
            html += '<div class="mt-3 p-2 rounded text-start" style="background:#fff3cd;border-left:3px solid #ffc107;">'
                  + '<div class="small fw-semibold mb-1">Refund Already Paid</div>'
                  + '<div class="small text-muted">Amount <strong>' + sym + fmtAmt + '</strong> was refunded to the customer.</div>'
                  + '</div>';
            html += _buildSRPaymentActionHtml(_srCancelSetting);
        }

        Swal.fire({
            title             : 'Cancel Sales Return?',
            html              : html,
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonText : 'Yes, Cancel It',
            confirmButtonColor: '#fd7e14',
            cancelButtonText  : 'No, Keep It',
            didOpen: function () {
                var $icon = $(Swal.getIcon());
                $icon.css({ width: '3em', height: '3em', borderWidth: '2px' });
                $icon.find('.swal2-icon-content').css({ fontSize: '1.5em' });
                $(document).on('change', '#swalSRCancelAction', function () {
                    var val  = $(this).val();
                    var desc = val && _srCancelActionMeta[val] ? _srCancelActionMeta[val].desc : '';
                    $('#swalSRCancelDesc').html(desc);
                });
                $(document).on('click', '#swalSRChangeAction', function () {
                    $('#swalSRPresetWrap').addClass('d-none');
                    $('#swalSRChangeWrap').removeClass('d-none');
                });
            },
            willClose: function () {
                $(document).off('change', '#swalSRCancelAction');
                $(document).off('click', '#swalSRChangeAction');
            },
            preConfirm: function () {
                if (!deps.HasRefunds) return '';
                if (_srCancelSetting !== 'ask') return _srCancelSetting;
                var chosen = $('#swalSRCancelAction').val();
                if (!chosen) {
                    Swal.showValidationMessage('Please select an action for the paid-out refund.');
                    return false;
                }
                return chosen;
            }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            ajaxLoading(1);
            $.ajax({
                url    : global_services_url + 'api/salesreturns/updateSalesReturnStatus',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { TransUID: uid, Status: 'Cancelled', CancelPaymentAction: r.value || '', orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
                success: function (resp) {
                    ajaxLoading(0);
                    hideUIBlock();
                    if (resp.Error) {
                        Swal.fire({ icon: 'error', title: 'Cannot Cancel', html: resp.Message, confirmButtonColor: '#dc3545' });
                    } else {
                        var msg = 'Sales Return cancelled successfully.';
                        if (resp.CustomerBalance !== undefined) {
                            var bal = parseFloat(resp.CustomerBalance).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            var typ = resp.CustomerBalanceType === 'Debit' ? 'Debit <small>(receivable)</small>' : 'Advance <small>(credit)</small>';
                            msg += '<br><small class="text-muted mt-1 d-block">Customer Balance: <strong>' + sym + bal + '</strong> ' + typ + '</small>';
                        }
                        showToastNotification(msg, 'success');
                        getSalesReturnsDetails();
                    }
                },
                error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Try again.' }); }
            });
        });
    }

    function _actionPostData(extra) {
        Filter.Status = $('.sr-status-tab.active').data('status') || 'All';
        return $.extend({ RowLimit: RowLimit, PageNo: PageNo, Filter: Filter, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 }, extra);
    }

    function _renderListResponse() {
        getSalesReturnsDetails();
    }

    $(document).on('click', '.deleteSalesReturn', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({ title: 'Delete Sales Return?', html: num ? 'Delete <strong>' + num + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#d33' })
            .then(function (r) {
                if (!r.isConfirmed) return;
                ajaxLoading(1);
                $.ajax({ url: global_services_url + 'api/salesreturns/deleteSalesReturn', method: 'POST', headers: { Authorization: 'Bearer ' + JwtToken }, data: _actionPostData({ TransUID: uid }),
                    success: function (resp) {
                        ajaxLoading(0);
                        hideUIBlock();
                        if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                        showToastNotification(resp.Message || 'Deleted.', 'success');
                        getSalesReturnsDetails();
                    },
                    error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Try again.' }); }
                });
            });
    });


    // ── Refund Payment (Sales Return) ──────────────────────
    $(document).on('click', '.srReceivePayment', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $el     = $(this);
        var uid     = $el.data('uid')     || 0;
        var num     = $el.data('num')     || '';
        var date    = $el.data('date')    || '';
        var party   = $el.data('party')   || '';
        var total   = parseFloat($el.data('total'))   || 0;
        var paid    = parseFloat($el.data('paid'))    || 0;
        var pending = parseFloat($el.data('pending')) || 0;
        var _cur    = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';
        var _vDec   = 9;

        $('#rpTransUID').val(uid);
        $('#rpInvNum').text(num || '—');
        $('#rpInvDate').text(date || '—');
        $('#rpPartyName').text(party || '—');
        $('#rpTotalCard').text(_cur + ' ' + total.toFixed(_vDec));
        $('#rpPaidCard').text(_cur + ' ' + paid.toFixed(_vDec));
        $('#rpBalanceCard').text(_cur + ' ' + pending.toFixed(_vDec));
        $('#rpAmount').val(pending.toFixed(_vDec)).attr('max', pending);
        $('#rpCurrencySymbol').text(_cur);
        $('#rpReferenceNo').val('');
        $('#rpNotes').val('');
        $('#rpBankAccount').val('');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('recordPaymentModal')).show();
    });

    // ── Checkbox / select-all wiring ─────────────────────────────────────
    basePageHeaderFunc(ModuleHeader, ModuleTable, ModuleRow);

    $(ModuleHeader).on('click', function () {
        _srUpdateSelectAllBanner();
    });

    $(document).on('change', ModuleRow, function () {
        onClickOfCheckbox(this, ModuleTable, ModuleHeader, ModuleRow);
        _srUpdateSelectAllBanner();
        MultipleDeleteOption();
    });

    $(document).on('click', '#srSelectAllLink', function (e) {
        e.preventDefault();
        _srSelectAllMode = true;
        _srUpdateSelectAllBanner();
    });

    $(document).on('click', '#srSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ModuleTable, ModuleRow);
        $(ModuleHeader).prop('checked', false).prop('indeterminate', false);
        _srClearSelectAll();
        MultipleDeleteOption();
    });

    // ── Bulk delete ───────────────────────────────────────────────────────
    $('#btnDelete').on('click', function () {
        var count = _srSelectAllMode ? _srTotalRecords : SelectedUIDs.length;
        Swal.fire({
            title: 'Delete ' + count + ' sales return' + (count === 1 ? '' : 's') + '?',
            text : 'This cannot be undone.',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            deleteMultipleSalesReturns();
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

// ── Detail HTML builder ─────────────────────────────────────────
function _buildSrDetailHtml(resp) {
    window._srLastPrintData = resp;
    return _buildTransDetailHtml(resp, {
        partyLabel  : 'Customer',
        typeIcon    : 'ph-arrow-u-up-left',
        typeColor   : '#198754',
        typeBg      : '#e8f5e9',
        hasPayments : true,
    });
}

// ── Payment Modal Init & Submit ──────────────────────────────────
(function () {
    'use strict';

    var _payTypes  = <?php echo json_encode(array_map(function($t) {
        return ['PaymentTypeUID' => (int)$t->PaymentTypeUID, 'Name' => (string)$t->Name, 'IsCash' => (int)$t->IsCash];
    }, $PaymentTypes ?? [])); ?>;
    var _bankAccts = <?php echo json_encode(array_values(array_map(function($b) {
        return ['BankAccountUID' => (int)$b->BankAccountUID, 'BankName' => (string)$b->BankName, 'AccountName' => (string)$b->AccountName, 'IsDefault' => (int)$b->IsDefault];
    }, array_filter($BankAccounts ?? [], function($b) { return !(int)$b->IsCash; })))); ?>;
    var _fpInstance = null;
    var _currency   = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';

    (function () {
        var $sel = $('#rpBankAccount').empty().append('<option value="">— Select bank account —</option>');
        $.each(_bankAccts, function (i, b) {
            $sel.append('<option value="' + b.BankAccountUID + '">' + _esc(b.BankName) + ' — ' + _esc(b.AccountName) + '</option>');
        });
    }());

    function renderPaymentTypes() {
        var $wrap = $('#rpPaymentTypes').empty();
        $.each(_payTypes, function (i, t) {
            var active = (i === 0) ? ' active' : '';
            if (i === 0) { $('#rpPaymentTypeUID').val(t.PaymentTypeUID); $('#rpIsCash').val(t.IsCash); }
            $wrap.append('<button type="button" class="rp-type-pill btn btn-sm btn-outline-secondary' + active + '" data-uid="' + t.PaymentTypeUID + '" data-iscash="' + t.IsCash + '">' + _esc(t.Name) + '</button>');
        });
        toggleBankRow();
    }

    function toggleBankRow() {
        var isCash = parseInt($('#rpIsCash').val(), 10);
        $('#rpBankRow').toggleClass('d-none', !!isCash);
        if (!isCash && !$('#rpBankAccount').val()) {
            var def = $.grep(_bankAccts, function(b) { return b.IsDefault === 1; });
            if (def.length) { $('#rpBankAccount').val(def[0].BankAccountUID); }
        }
    }

    $('#recordPaymentModal').on('shown.bs.modal', function () {
        if (!_fpInstance) {
            _fpInstance = flatpickr('#rpPaymentDate', {
                dateFormat: 'Y-m-d', altInput: true, altFormat: _transFormDateFormat,
                maxDate: 'today', disableMobile: true, defaultDate: 'today',
                static: true, position: 'below left',
            });
        } else {
            _fpInstance.setDate(new Date(), false);
        }
        renderPaymentTypes();
    });

    $(document).on('click', '.rp-type-pill', function () {
        $('.rp-type-pill').removeClass('active btn-primary').addClass('btn-outline-secondary');
        $(this).addClass('active btn-primary').removeClass('btn-outline-secondary');
        $('#rpPaymentTypeUID').val($(this).data('uid'));
        $('#rpIsCash').val($(this).data('iscash'));
        toggleBankRow();
    });

    $('#btnSubmitPayment').on('click', function () {
        var transUID       = parseInt($('#rpTransUID').val(), 10);
        var paymentTypeUID = parseInt($('#rpPaymentTypeUID').val(), 10);
        var amount         = parseFloat($('#rpAmount').val()) || 0;
        var paymentDate    = $('#rpPaymentDate').val() || new Date().toISOString().split('T')[0];
        var bankAccountUID = parseInt($('#rpBankAccount').val(), 10) || 0;
        var referenceNo    = $.trim($('#rpReferenceNo').val());
        var notes          = $.trim($('#rpNotes').val());

        if (!transUID)       { Swal.fire({ icon: 'warning', text: 'Invalid sales return.' }); return; }
        if (!paymentTypeUID) { Swal.fire({ icon: 'warning', text: 'Please select a payment type.' }); return; }
        if (amount <= 0)     { Swal.fire({ icon: 'warning', text: 'Enter a valid amount.' }); return; }
        var isCash = parseInt($('#rpIsCash').val(), 10);
        if (!isCash && !bankAccountUID) { Swal.fire({ icon: 'warning', text: 'Please select a bank account.' }); return; }

        var $btn = $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving…');
        var fd = new FormData();
        fd.append('TransUID',       transUID);
        fd.append('PaymentTypeUID', paymentTypeUID);
        fd.append('Amount',         amount);
        fd.append('PaymentDate',    paymentDate);
        fd.append('BankAccountUID', bankAccountUID || '');
        fd.append('ReferenceNo',    referenceNo);
        fd.append('Notes',          notes);
        fd.append('orgId',    parseInt(JwtData.Org.OrgUID, 10));
        fd.append('userId',   parseInt(JwtData.User.UserUID, 10));
        fd.append('branchId', parseInt(JwtData.Org.BranchUID, 10) || 1);
        (_attachState && _attachState['Payment'] ? (_attachState['Payment'].newFiles || []) : []).forEach(function (f) { fd.append('PaymentFiles[]', f, f.name); });

        $.ajax({
            url: global_services_url + 'api/salesreturns/recordPayment', method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: fd, processData: false, contentType: false,
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Refund Payment');
                if (resp.Error) {
                    showToastNotification(resp.Message, 'error');
                } else {
                    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
                    getSalesReturnsDetails();
                    showToastNotification(resp.Message, 'success');
                }
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Refund Payment');
                showToastNotification('Request failed. Try again.', 'error');
            }
        });
    });

}());

// ── Apply Credit to Invoice ──────────────────────────────────────
(function () {
    'use strict';
    var _acCur     = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';
    var _acDec     = 9;
    var _acBalance = 0;
    var _acSelect2 = null;

    $(document).on('click', '.srApplyCredit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $el     = $(this);
        var srUID   = $el.data('uid')     || 0;
        var num     = $el.data('num')     || '—';
        var party   = $el.data('party')   || '—';
        var balance = parseFloat($el.data('balance')) || 0;

        _acBalance = balance;
        $('#acSalesReturnUID').val(srUID);
        $('#acSrNum').text(num);
        $('#acPartyName').text(party);
        $('#acCreditBalance').text(_acCur + ' ' + balance.toFixed(_acDec));
        $('#acCurrencySymbol').text(_acCur);
        $('#acAmount').val(balance.toFixed(_acDec)).attr('max', balance);
        $('#acNotes').val('');
        $('#acInvoiceInfo').addClass('d-none');

        var $sel = $('#acInvoiceUID').empty().append('<option value="">— Loading… —</option>');
        if (_acSelect2) { try { _acSelect2.destroy(); } catch(ex){} _acSelect2 = null; }

        $.ajax({
            url    : global_services_url + 'api/salesreturns/getPendingInvoices',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { SalesReturnUID: srUID, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
            success: function (resp) {
                $sel.empty().append('<option value="">— Select Invoice —</option>');
                if (!resp.Error && resp.Invoices && resp.Invoices.length) {
                    $.each(resp.Invoices, function (i, inv) {
                        var bal = parseFloat(inv.BalanceAmount) || 0;
                        $sel.append('<option value="' + inv.TransUID
                            + '" data-total="'   + inv.NetAmount
                            + '" data-paid="'    + inv.PaidAmount
                            + '" data-balance="' + bal + '">'
                            + _esc(inv.UniqueNumber) + ' — ' + _acCur + ' ' + bal.toFixed(_acDec) + ' pending'
                            + '</option>');
                    });
                } else {
                    $sel.append('<option value="" disabled>No pending invoices found</option>');
                }
                if (typeof $.fn.select2 !== 'undefined') {
                    _acSelect2 = $sel.select2({ dropdownParent: $('#applyCreditModal'), placeholder: '— Select Invoice —' });
                }
            }
        });

        bootstrap.Modal.getOrCreateInstance(document.getElementById('applyCreditModal')).show();
    });

    $(document).on('change', '#acInvoiceUID', function () {
        var $opt    = $(this).find('option:selected');
        var invUID  = parseInt($(this).val(), 10) || 0;
        if (!invUID) { $('#acInvoiceInfo').addClass('d-none'); return; }
        var total   = parseFloat($opt.data('total'))   || 0;
        var paid    = parseFloat($opt.data('paid'))    || 0;
        var balance = parseFloat($opt.data('balance')) || 0;
        $('#acInvTotal').text(_acCur + ' ' + total.toFixed(_acDec));
        $('#acInvPaid').text(_acCur + ' ' + paid.toFixed(_acDec));
        $('#acInvBalance').text(_acCur + ' ' + balance.toFixed(_acDec));
        $('#acInvoiceInfo').removeClass('d-none');
        var maxApply = Math.min(_acBalance, balance);
        $('#acAmount').val(maxApply.toFixed(_acDec)).attr('max', maxApply);
    });

    $('#btnSubmitApplyCredit').on('click', function () {
        var srUID      = parseInt($('#acSalesReturnUID').val(), 10) || 0;
        var invoiceUID = parseInt($('#acInvoiceUID').val(), 10) || 0;
        var amount     = parseFloat($('#acAmount').val()) || 0;
        var notes      = $.trim($('#acNotes').val());

        if (!srUID)      { Swal.fire({ icon: 'warning', text: 'Invalid sales return.' }); return; }
        if (!invoiceUID) { Swal.fire({ icon: 'warning', text: 'Please select an invoice.' }); return; }
        if (amount <= 0) { Swal.fire({ icon: 'warning', text: 'Enter a valid amount.' }); return; }

        var $btn = $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Applying…');
        $.ajax({
            url    : global_services_url + 'api/salesreturns/applyCredit',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { SalesReturnUID: srUID, InvoiceUID: invoiceUID, Amount: amount, Notes: notes, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Apply Credit');
                if (resp.Error) {
                    Swal.fire({ icon: 'error', text: resp.Message });
                } else {
                    bootstrap.Modal.getInstance(document.getElementById('applyCreditModal')).hide();
                    getSalesReturnsDetails();
                    showToastNotification(resp.Message, 'success');
                }
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Apply Credit');
                showToastNotification('Request failed. Try again.', 'error');
            }
        });
    });

    $('#applyCreditModal').on('hidden.bs.modal', function () {
        if (_acSelect2) { try { _acSelect2.destroy(); } catch(ex){} _acSelect2 = null; }
        $('#acInvoiceUID').empty().append('<option value="">— Select Invoice —</option>');
        $('#acInvoiceInfo').addClass('d-none');
    });

}());
</script>
