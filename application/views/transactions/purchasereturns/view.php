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
                    'All'       => ['prStatusFilterTrigger', 'prCreatedByFilter', 'prPartyFilterTrigger'],
                    'PRPending' => ['prCreatedByFilter', 'prPartyFilterTrigger'],
                    'Paid'      => ['prCreatedByFilter', 'prPartyFilterTrigger'],
                    'Cancelled' => ['prCreatedByFilter', 'prPartyFilterTrigger'],
                    'Draft'     => ['prCreatedByFilter', 'prPartyFilterTrigger'],
                ];
                $visibleFilters = $tabFilterMap[$initTab] ?? $tabFilterMap['All'];
                $cur = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                ?>

                        <!-- ── Filter Row ─────────────────────────────────── -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap<?php echo $initSearch ? ' is-expanded r2k-search-active' : ''; ?>">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="searchTransactionData" placeholder="Return # or vendor..." value="<?php echo htmlspecialchars($initSearch); ?>">
                                <i class="ph ph-x r2k-clear<?php echo $initSearch ? '' : ' d-none'; ?>"></i>
                            </div>
                            <?php $this->load->view('common/transactions/filter_bar', [
                                'FilterBarConfig' => [
                                    'paymentStatus' => true,
                                    'paymentMode'   => false,
                                    'party'         => false,
                                    'lastUpdated'   => false,
                                    'PaymentTypes'  => $PaymentTypes ?? [],
                                    'OrgUsers'      => $OrgUsers     ?? [],
                                ],
                            ]); ?>
                            <?php if (count($OrgUsers ?? []) > 1): ?>
                            <a href="javascript:void(0);" id="prCreatedByFilter" class="apex-filter-btn<?php echo in_array('prCreatedByFilter', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by User"><i class="ph ph-user me-1"></i>Updated By</a>
                            <?php endif; ?>
                            <a href="javascript:void(0);" id="prStatusFilterTrigger" class="apex-filter-btn<?php echo in_array('prStatusFilterTrigger', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by Status"><i class="ph ph-funnel me-1"></i>Status</a>
                            <a href="javascript:void(0);" id="prPartyFilterTrigger" class="apex-filter-btn<?php echo in_array('prPartyFilterTrigger', $visibleFilters) ? '' : ' d-none'; ?>" title="Filter by Vendor"><i class="ph ph-storefront me-1"></i>Vendor</a>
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
                            <a href="<?= site_url('purchasereturns/create') ?>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Purchase Return'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <?php endif; ?>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)):
                        $stats      = $SummaryStats ?? [];
                        $cntAll     = array_sum(array_column($stats, 'count'));
                        $cntPending = ($stats['Approved']['count']  ?? 0) + ($stats['Partial']['count']  ?? 0);
                        $cntPaid    = $stats['Paid']['count']  ?? 0;
                        $cntDraft   = $stats['Draft']['count'] ?? 0;
                        $amtAll     = array_sum(array_column($stats, 'amount'));
                        $amtPending = ($stats['Approved']['amount'] ?? 0) + ($stats['Partial']['amount'] ?? 0);
                        $statsItems = [
                            ['label' => 'All Returns',    'status' => 'All',       'icon' => 'ph ph-arrow-u-up-right', 'iconBg' => '#fff7ed', 'iconColor' => '#f97316', 'count' => $cntAll,     'amount' => $amtAll],
                            ['label' => 'Pending Refund', 'status' => 'PRPending', 'icon' => 'ph ph-clock',            'iconBg' => '#fff1f2', 'iconColor' => '#f43f5e', 'count' => $cntPending, 'amount' => $amtPending],
                            ['label' => 'Settled',        'status' => 'Paid',      'icon' => 'ph ph-check-circle',     'iconBg' => '#dcfce7', 'iconColor' => '#16a34a', 'count' => $cntPaid,    'amount' => 0],
                            ['label' => 'Drafts',         'status' => 'Draft',     'icon' => 'ph ph-note-pencil',      'iconBg' => '#f1f5f9', 'iconColor' => '#64748b', 'count' => $cntDraft,   'amount' => 0],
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
                            <ul class="nav trans-status-tabs" id="prStatusTabs" role="tablist" data-trans-path="/purchasereturns">
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'All' ? ' active' : ''; ?> pr-status-tab" data-status="All" data-url-tab="all" href="javascript:void(0);">All <span class="trans-tab-count ms-1<?php echo ($initTab !== 'All' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'All' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'PRPending' ? ' active' : ''; ?> pr-status-tab" data-status="PRPending" data-url-tab="pending" href="javascript:void(0);">Pending <span class="trans-tab-count ms-1<?php echo ($initTab !== 'PRPending' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'PRPending' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Paid' ? ' active' : ''; ?> pr-status-tab" data-status="Paid" data-url-tab="settled" href="javascript:void(0);">Settled <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Paid' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Paid' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Cancelled' ? ' active' : ''; ?> pr-status-tab" data-status="Cancelled" data-url-tab="cancelled" href="javascript:void(0);">Cancelled <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Cancelled' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Cancelled' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Draft' ? ' active' : ''; ?> pr-status-tab" data-status="Draft" data-url-tab="drafts" href="javascript:void(0);">Drafts <span class="trans-tab-count ms-1<?php echo ($initTab !== 'Draft' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Draft' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                            </ul>
                            <?php $this->load->view('common/transactions/filter_notice'); ?>
                        </div>

                        <!-- Select-all banner -->
                        <div id="prSelectAllBanner" class="r2k-select-all-banner d-none">
                            <span id="prSelectAllMsg"></span>
                            <a href="javascript:void(0);" id="prSelectAllLink" class="ms-2"></a>
                            <a href="javascript:void(0);" id="prSelectAllClear" class="ms-2 d-none">Clear selection</a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="prTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input table-chkbox prHeaderCheck" type="checkbox">
                                            </div>
                                        </th>
                                        <th class="<?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Number" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                            Return # <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Number"></i>
                                        </th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Amount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                            Amount <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Amount"></i>
                                        </th>
                                        <th>Refund Status</th>
                                        <th>Status</th>
                                        <th>Vendor</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Date" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                            Return Date <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Date"></i>
                                        </th>
                                        <th>Last Updated</th>
                                        <th class="text-center" style="width:110px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="prTbody">
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center prPagination apex-pag-sticky r2k-pag-hidden" id="prPagination">
                        </div>

                    </div>


                    <?php $this->load->view('common/transactions/print_modals'); ?>

                </div>
            </div>

            <?php $this->load->view('common/imagepreview_modal'); ?>

            <?php
            $rpAccentColor = '#6610f2'; $rpAccentBg = '#f0ebff';
            $rpPartyIcon   = 'ph-storefront'; $rpDocLabel = 'Purchase Return';
            $rpTotalIcon   = 'ph-arrow-u-up-left';
            $rpNumId       = 'rpInvNum'; $rpDateId   = 'rpInvDate';
            $rpBtnLabel    = 'Record Refund';
            $this->load->view('common/transactions/payment_modal');
            ?>

            <!-- Apply Debit to Purchase Modal -->
            <div class="modal fade" id="applyDebitModal" tabindex="-1" aria-hidden="true" aria-labelledby="applyDebitModalLabel">
                <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
                    <div class="modal-content">
                        <div class="modal-header py-3" style="background:#fff3e0;border-bottom:1px solid #ffe0b2;">
                            <div>
                                <h6 class="modal-title fw-semibold mb-0" style="color:#e65100;" id="applyDebitModalLabel">
                                    <i class="ph ph-credit-card me-2"></i>Apply Debit to Purchase
                                </h6>
                                <div class="text-muted" style="font-size:var(--r2k-text-78);margin-top:2px;">
                                    Purchase Return: <strong id="adPrNum">—</strong>
                                </div>
                            </div>
                            <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-3">
                            <input type="hidden" id="adPurchaseReturnUID">

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="p-2 rounded text-center" style="background:#e8f5e9;border:1px solid #c8e6c9;">
                                        <div class="text-muted" style="font-size:var(--r2k-text-70);">Vendor</div>
                                        <div class="fw-semibold text-truncate" style="font-size:var(--r2k-text-82);" id="adPartyName">—</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-2 rounded text-center" style="background:#fff3e0;border:1px solid #ffe0b2;">
                                        <div class="text-muted" style="font-size:var(--r2k-text-70);">Available Debit</div>
                                        <div class="fw-semibold" style="font-size:var(--r2k-text-88);color:#e65100;" id="adDebitBalance">—</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" style="font-size:var(--r2k-text-82);font-weight:500;">Select Purchase <span class="text-danger">*</span></label>
                                <select id="adPurchaseUID" class="form-select form-select-sm">
                                    <option value="">— Select Purchase —</option>
                                </select>
                            </div>

                            <div id="adPurchaseInfo" class="d-none mb-3">
                                <div class="row g-2">
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#f3e5f5;border:1px solid #e1bee7;">
                                            <div class="text-muted" style="font-size:var(--r2k-text-xs);">Purchase Total</div>
                                            <div class="fw-semibold" style="font-size:var(--r2k-text-82);" id="adPurchTotal">—</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#e8eaf6;border:1px solid #c5cae9;">
                                            <div class="text-muted" style="font-size:var(--r2k-text-xs);">Paid</div>
                                            <div class="fw-semibold" style="font-size:var(--r2k-text-82);" id="adPurchPaid">—</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="p-2 rounded text-center" style="background:#fff3e0;border:1px solid #ffe0b2;">
                                            <div class="text-muted" style="font-size:var(--r2k-text-xs);">Pending</div>
                                            <div class="fw-semibold" style="font-size:var(--r2k-text-82);color:#e65100;" id="adPurchBalance">—</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" style="font-size:var(--r2k-text-82);font-weight:500;">Amount to Apply <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text" id="adCurrencySymbol">₹</span>
                                    <input type="number" class="form-control" id="adAmount" min="0.01" step="any" placeholder="0.00">
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label" style="font-size:var(--r2k-text-82);font-weight:500;">Notes</label>
                                <input type="text" class="form-control form-control-sm" id="adNotes" placeholder="Optional note">
                            </div>
                        </div>
                        <div class="modal-footer py-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-sm btn-warning" id="btnSubmitApplyDebit">
                                <i class="ph ph-check me-1"></i>Apply Debit
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<?php if (count($OrgUsers ?? []) > 1): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'prCreatedByFilterBox',
        'triggerId'  => 'prCreatedByFilter',
        'checkClass' => 'pr-user-chk',
        'OrgUsers'   => $OrgUsers ?? [],
    ],
]); ?>
<?php endif; ?>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'prStatusFilterBox',
        'triggerId'  => 'prStatusFilterTrigger',
        'title'      => 'Status',
        'icon'       => 'ph ph-funnel',
        'filterKey'  => 'Status',
        'checkClass' => 'pr-status-chk',
        'items'      => [
            ['value' => 'PRPending',  'label' => 'Pending Refund'],
            ['value' => 'Paid',       'label' => 'Settled'],
            ['value' => 'Cancelled',  'label' => 'Cancelled'],
            ['value' => 'Draft',      'label' => 'Draft'],
        ],
    ],
]); ?>

<?php $this->load->view('common/filter_panels/col_party_filter_box', [
    'ColPartyFilterConfig' => [
        'id'    => 'prPartyFilterBox',
        'title' => 'Filter by Vendor',
        'icon'  => 'ph ph-storefront',
    ],
]); ?>

<?php $this->load->view('common/transactions/footer'); ?>

<script src="/js/common/party_filter.js"></script>
<script src="/js/transactions/attachments.js"></script>
<script src="/js/core/viewmodal.js"></script>
<script src="/js/core/a4_print.js"></script>
<script src="/js/transactions/filter_bar.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/core/pagination.js"></script>
<script src="/js/transactions/purchasereturns.js"></script>

<script>

const ModuleId     = 108;
const ModuleTable  = '#prTable';
const ModulePag    = '.prPagination';
const ModuleHeader = '.prHeaderCheck';
const ModuleRow    = '.prCheck';

var _prInitTab    = <?php echo json_encode($InitTab    ?? 'All'); ?>;
var _prInitSearch = <?php echo json_encode($InitSearch ?? ''); ?>;
var _initPage     = <?php echo (int)($InitPage ?? 1); ?>;
var _pageActions  = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;

$(function () {
    'use strict';

    _checkPendingToast('_prPendingToast');
    PageNo = _initPage;
    Filter['Status'] = _prInitTab;
    if (_prInitSearch) { Filter.Name = _prInitSearch; }
    getPurchaseReturnsDetails(_initPage);
    initExport({ moduleUID: 108, getFilters: function () {
        return $.extend({}, Filter,
            tfb               ? tfb.getState()               : {},
            prCreatedByFilter ? prCreatedByFilter.getState() : {},
            prPartyFilter     ? prPartyFilter.getState()     : {}
        );
    } });

    // ── Filter bar ──────────────────────────────────────────────────────
    var tfb = (typeof TransFilterBar !== 'undefined')
        ? new TransFilterBar({ onChange: function () { PageNo = 1; getPurchaseReturnsDetails(); } })
        : null;

    var prStatusFilter = new TransColFilter({
        boxId       : 'prStatusFilterBox',
        triggerId   : 'prStatusFilterTrigger',
        filterKey   : 'Status',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = prStatusFilter.getState()['Status'] || [];
            Filter.Status = (vals.length === 1) ? vals[0] : 'All';
            $('.pr-status-tab').removeClass('active');
            $('.pr-status-tab[data-status="' + Filter.Status + '"]').addClass('active');
            $('.apex-stat-item').removeClass('active');
            $('.apex-stat-item[data-stat-filter="' + Filter.Status + '"]').addClass('active');
            PageNo = 1;
            getPurchaseReturnsDetails();
        }
    });

    var prCreatedByFilter = (document.getElementById('prCreatedByFilterBox'))
        ? new TransColFilter({
            boxId       : 'prCreatedByFilterBox',
            triggerId   : 'prCreatedByFilter',
            filterKey   : 'UpdatedByUIDs',
            activeClass : 'has-filter',
            onApply     : function () { PageNo = 1; getPurchaseReturnsDetails(); }
        })
        : null;

    var prPartyFilter = new TransPartyColFilter({
        boxId     : 'prPartyFilterBox',
        triggerId : 'prPartyFilterTrigger',
        partyType : 'vendor',
        filterKey : 'PartyUID',
        onApply   : function () { PageNo = 1; getPurchaseReturnsDetails(); }
    });

    var _origGetPurchaseReturnsDetails = getPurchaseReturnsDetails;
    getPurchaseReturnsDetails = function (pageNo, rowLimit, filter, afterLoad) {
        var f = $.extend({}, filter || Filter,
            tfb               ? tfb.getState()               : {},
            prCreatedByFilter ? prCreatedByFilter.getState() : {},
            prPartyFilter     ? prPartyFilter.getState()     : {}
        );
        _origGetPurchaseReturnsDetails(pageNo, rowLimit, f, afterLoad);
    };

    // ── Create / Edit — inject returnTab + returnPage ──────────────────
    $(document).on('click', 'a[href="<?= site_url('purchasereturns/create') ?>"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = global_base_url + 'purchasereturns/create?' + params.toString();
    });
    $(document).on('click', 'a[href^="/purchasereturns/edit/"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = $(this).attr('href') + '?' + params.toString();
    });

    var _prTabFilterMap = <?= json_encode($tabFilterMap); ?>;
    var _allPrFilterEls = <?= json_encode(array_values(array_unique(array_merge(...array_values($tabFilterMap))))); ?>;

    function _resetPrFilters() {
        var $wrap = $('#searchTransactionData').closest('.r2k-search-wrap');
        $('#searchTransactionData').val('');
        $wrap.find('.r2k-clear').addClass('d-none');
        $wrap.removeClass('is-expanded r2k-search-active');
        Filter.Name = '';
        if (prStatusFilter)    { prStatusFilter.reset(); }
        if (prCreatedByFilter) { prCreatedByFilter.reset(); }
        if (prPartyFilter)     { prPartyFilter.reset(); }
        if (tfb)               { tfb.reset(); }
        $('.trans-col-filterbox, .tpcf-box').hide();
    }

    _applyTabFilters(_prInitTab, _prTabFilterMap, _allPrFilterEls);

    $(document).on('click', '[data-stat-filter]', function () {
        var status = $(this).data('stat-filter') || 'All';
        _resetPrFilters();
        $('.apex-stat-item').removeClass('active'); $(this).addClass('active');
        $('.pr-status-tab').removeClass('active');
        $('.pr-status-tab[data-status="' + status + '"]').addClass('active');
        _applyTabFilters(status, _prTabFilterMap, _allPrFilterEls);
        Filter.Status = status; PageNo = 1;
        _updateTransTabUrl(status, '');
        getPurchaseReturnsDetails();
    });

    $(document).on('click', '.pr-status-tab', function (e) {
        e.preventDefault();
        SelectedUIDs = []; _prClearSelectAll(); MultipleDeleteOption();
        _resetPrFilters();
        $('.pr-status-tab').removeClass('active'); $(this).addClass('active');
        $('.apex-stat-item').removeClass('active');
        var status = $(this).data('status') || 'All';
        $('.apex-stat-item[data-stat-filter="' + status + '"]').addClass('active');
        _applyTabFilters(status, _prTabFilterMap, _allPrFilterEls);
        Filter.Status = status; PageNo = 1;
        _updateTransTabUrl(status, '');
        getPurchaseReturnsDetails();
    });

    $(document).on('click', '.pageRefresh', function (e) { e.preventDefault(); PageNo = 1; getPurchaseReturnsDetails(); });

    $('#searchTransactionData').on('input', function () {
        var curTab = $('.pr-status-tab.active').data('status') || 'All';
        _updateTransTabUrl(curTab, $.trim($(this).val()));
    });
    $('#searchTransactionData').on('input', debounce(function () {
        Filter.Name = $.trim($(this).val()); PageNo = 1; getPurchaseReturnsDetails();
    }, 1500));

    $(document).on('r2k:datechange', function (e, dr) {
        Filter.DateFrom = dr.from; Filter.DateTo = dr.to;
        PageNo = 1; getPurchaseReturnsDetails();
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
        getPurchaseReturnsDetails();
    });

    $(document).on('click', '.prPagination .r2k-pag-btn', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'));
        if (pg && pg !== PageNo) { PageNo = pg; _prClearSelectAll(); getPurchaseReturnsDetails(); }
    });

    // ── Cancel Purchase Return ──────────────────────────────────────────────────
    var _prCancelSetting = '<?php echo addslashes($JwtData->TransSettings->PurchaseReturnCancelAction ?? 'ask'); ?>';

    var _prCancelActionMeta = {
        recover : {
            label: 'Recover from Vendor',
            desc : 'The cash refunded to us will be recorded as <strong>due to the vendor</strong>. Their balance will reflect what they need to recover. Physical recovery must be arranged separately.'
        },
        writeoff: {
            label: 'Write Off',
            desc : 'The cash refunded is <strong>accepted as a business loss</strong>. No recovery will be attempted. The PR is cancelled and the payment records are marked as written off.'
        }
    };

    function _buildPRPaymentActionHtml(defaultAction) {
        var isAsk = (defaultAction === 'ask');
        var html  = '';
        if (isAsk) {
            html += '<div class="mt-3 text-start">';
            html += '<label class="form-label fw-semibold small mb-1">Select action for the received refund:</label>';
            html += '<select class="form-select form-select-sm" id="swalPRCancelAction">';
            html += '<option value="">— Choose an action —</option>';
            $.each(_prCancelActionMeta, function (val, m) {
                html += '<option value="' + val + '">' + m.label + '</option>';
            });
            html += '</select>';
            html += '<div id="swalPRCancelDesc" class="text-muted small mt-2 p-2 rounded" style="background:#f8f9fa;min-height:36px;"></div>';
            html += '</div>';
        } else {
            var meta = _prCancelActionMeta[defaultAction] || {};
            html += '<div class="mt-3 text-start" id="swalPRPresetWrap">';
            html += '<div class="p-2 rounded small" style="background:#f0f4ff;border-left:3px solid #696cff;">';
            html += meta.desc || '';
            html += '</div>';
            html += '<a href="javascript:void(0)" class="small text-primary mt-2 d-inline-block" id="swalPRChangeAction">&#9998; Click here to change</a>';
            html += '</div>';
            html += '<div class="mt-2 text-start d-none" id="swalPRChangeWrap">';
            html += '<label class="form-label fw-semibold small mb-1">Select a different action:</label>';
            html += '<select class="form-select form-select-sm" id="swalPRCancelAction">';
            $.each(_prCancelActionMeta, function (val, m) {
                html += '<option value="' + val + '"' + (val === defaultAction ? ' selected' : '') + '>' + m.label + '</option>';
            });
            html += '</select>';
            html += '<div id="swalPRCancelDesc" class="text-muted small mt-2 p-2 rounded" style="background:#f8f9fa;">' + meta.desc + '</div>';
            html += '</div>';
        }
        return html;
    }

    $(document).on('click', '.pr-status-update', function () {
        var uid    = $(this).data('uid');
        var status = $(this).data('status');
        var num    = $(this).data('num') || '';

        if (status !== 'Cancelled') {
            ajaxLoading(1);
            $.ajax({
                url    : global_services_url + 'api/purchasereturns/updatePurchaseReturnStatus',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : {
                    orgId   : parseInt(JwtData.Org.OrgUID, 10),
                    userId  : parseInt(JwtData.User.UserUID, 10),
                    branchId: parseInt(JwtData.Org.BranchUID, 10) || 1,
                    TransUID: uid,
                    Status  : status,
                },
                success: function (resp) {
                    ajaxLoading(0);
                    hideUIBlock();
                    if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                    showToastNotification(resp.Message || 'Status updated.', 'success');
                    getPurchaseReturnsDetails();
                },
                error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Try again.' }); }
            });
            return;
        }

        var deps = {
            HasRefunds  : parseFloat($(this).data('refund')) > 0,
            RefundAmount: parseFloat($(this).data('refund')) || 0
        };
        _showPRCancelDialog(uid, num, deps);
    });

    function _showPRCancelDialog(uid, num, deps) {
        var sym     = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? "₹"); ?>';
        var safeNum = num ? '<strong>' + $('<span>').text(num).html() + '</strong>' : 'this purchase return';
        var html    = 'Cancel ' + safeNum + '? This cannot be undone.';

        if (deps.HasRefunds) {
            var fmtAmt = parseFloat(deps.RefundAmount).toLocaleString('en-IN', { minimumFractionDigits: 2 });
            html += '<div class="mt-3 p-2 rounded text-start" style="background:#fff3cd;border-left:3px solid #ffc107;">'
                  + '<div class="small fw-semibold mb-1">Refund Already Received</div>'
                  + '<div class="small text-muted">Amount <strong>' + sym + fmtAmt + '</strong> was received from the vendor.</div>'
                  + '</div>';
            html += _buildPRPaymentActionHtml(_prCancelSetting);
        }

        Swal.fire({
            title             : 'Cancel Purchase Return?',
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
                $(document).on('change', '#swalPRCancelAction', function () {
                    var val  = $(this).val();
                    var desc = val && _prCancelActionMeta[val] ? _prCancelActionMeta[val].desc : '';
                    $('#swalPRCancelDesc').html(desc);
                });
                $(document).on('click', '#swalPRChangeAction', function () {
                    $('#swalPRPresetWrap').addClass('d-none');
                    $('#swalPRChangeWrap').removeClass('d-none');
                });
            },
            willClose: function () {
                $(document).off('change', '#swalPRCancelAction');
                $(document).off('click', '#swalPRChangeAction');
            },
            preConfirm: function () {
                if (!deps.HasRefunds) return '';
                if (_prCancelSetting !== 'ask') return _prCancelSetting;
                var chosen = $('#swalPRCancelAction').val();
                if (!chosen) {
                    Swal.showValidationMessage('Please select an action for the received refund.');
                    return false;
                }
                return chosen;
            }
        }).then(function (r) {
            if (!r.isConfirmed) return;
            ajaxLoading(1);
            $.ajax({
                url    : global_services_url + 'api/purchasereturns/updatePurchaseReturnStatus',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : {
                    orgId              : parseInt(JwtData.Org.OrgUID, 10),
                    userId             : parseInt(JwtData.User.UserUID, 10),
                    branchId           : parseInt(JwtData.Org.BranchUID, 10) || 1,
                    TransUID           : uid,
                    Status             : 'Cancelled',
                    CancelPaymentAction: r.value || '',
                },
                success: function (resp) {
                    ajaxLoading(0);
                    hideUIBlock();
                    if (resp.Error) {
                        Swal.fire({ icon: 'error', title: 'Cannot Cancel', html: resp.Message, confirmButtonColor: '#dc3545' });
                    } else {
                        showToastNotification('Purchase Return cancelled successfully.', 'success');
                        getPurchaseReturnsDetails();
                    }
                },
                error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Try again.' }); }
            });
        });
    }

    function _actionPostData(extra) {
        Filter.Status = $('.pr-status-tab.active').data('status') || 'All';
        return $.extend({ RowLimit: RowLimit, PageNo: PageNo, Filter: Filter, [CsrfName]: CsrfToken }, extra);
    }

    $(document).on('click', '.deletePurchaseReturn', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({ title: 'Delete Purchase Return?', html: num ? 'Delete <strong>' + num + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#d33' })
            .then(function (r) {
                if (!r.isConfirmed) return;
                ajaxLoading(1);
                $.ajax({
                    url    : global_services_url + 'api/purchasereturns/deletePurchaseReturn',
                    method : 'POST',
                    headers: { Authorization: 'Bearer ' + JwtToken },
                    data   : {
                        orgId   : parseInt(JwtData.Org.OrgUID, 10),
                        userId  : parseInt(JwtData.User.UserUID, 10),
                        branchId: parseInt(JwtData.Org.BranchUID, 10) || 1,
                        TransUID: uid,
                    },
                    success: function (resp) {
                        ajaxLoading(0);
                        hideUIBlock();
                        if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                        showToastNotification(resp.Message || 'Deleted.', 'success');
                        getPurchaseReturnsDetails();
                    },
                    error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Please try again.' }); }
                });
            });
    });


    // ── Record Refund (Purchase Return) ────────────────────────────
    $(document).on('click', '.prReceivePayment', function (e) {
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
        _prUpdateSelectAllBanner();
    });

    $(document).on('change', ModuleRow, function () {
        onClickOfCheckbox(this, ModuleTable, ModuleHeader, ModuleRow);
        _prUpdateSelectAllBanner();
        MultipleDeleteOption();
    });

    $(document).on('click', '#prSelectAllLink', function (e) {
        e.preventDefault();
        _prSelectAllMode = true;
        _prUpdateSelectAllBanner();
    });

    $(document).on('click', '#prSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ModuleTable, ModuleRow);
        $(ModuleHeader).prop('checked', false).prop('indeterminate', false);
        _prClearSelectAll();
        MultipleDeleteOption();
    });

    // ── Bulk delete ───────────────────────────────────────────────────────
    $('#btnDelete').on('click', function () {
        var count = _prSelectAllMode ? _prTotalRecords : SelectedUIDs.length;
        Swal.fire({
            title: 'Delete ' + count + ' purchase return' + (count === 1 ? '' : 's') + '?',
            text : 'This cannot be undone.',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            deleteMultiplePurchaseReturns();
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

        if (!transUID)       { Swal.fire({ icon: 'warning', text: 'Invalid purchase return.' }); return; }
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
        fd.append('orgId',   parseInt(JwtData.Org.OrgUID, 10));
        fd.append('userId',  parseInt(JwtData.User.UserUID, 10));
        fd.append('branchId', parseInt(JwtData.Org.BranchUID, 10) || 1);
        (_attachState && _attachState['Payment'] ? (_attachState['Payment'].newFiles || []) : []).forEach(function (f) { fd.append('PaymentFiles[]', f, f.name); });

        $.ajax({
            url    : global_services_url + 'api/purchasereturns/recordPayment',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: fd, processData: false, contentType: false,
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Record Refund');
                if (resp.Error) {
                    showToastNotification(resp.Message, 'error');
                } else {
                    bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
                    getPurchaseReturnsDetails();
                    showToastNotification(resp.Message, 'success');
                }
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Record Refund');
                showToastNotification('Request failed. Try again.', 'error');
            }
        });
    });

}());

// ── Apply Debit to Purchase ──────────────────────────────────────
(function () {
    'use strict';
    var _adCur     = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';
    var _adDec     = 9;
    var _adBalance = 0;
    var _adSelect2 = null;

    $(document).on('click', '.prApplyDebit', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var $el     = $(this);
        var prUID   = $el.data('uid')     || 0;
        var num     = $el.data('num')     || '—';
        var party   = $el.data('party')   || '—';
        var balance = parseFloat($el.data('balance')) || 0;

        _adBalance = balance;
        $('#adPurchaseReturnUID').val(prUID);
        $('#adPrNum').text(num);
        $('#adPartyName').text(party);
        $('#adDebitBalance').text(_adCur + ' ' + balance.toFixed(_adDec));
        $('#adCurrencySymbol').text(_adCur);
        $('#adAmount').val(balance.toFixed(_adDec)).attr('max', balance);
        $('#adNotes').val('');
        $('#adPurchaseInfo').addClass('d-none');

        var $sel = $('#adPurchaseUID').empty().append('<option value="">— Loading… —</option>');
        if (_adSelect2) { try { _adSelect2.destroy(); } catch(ex){} _adSelect2 = null; }

        $.ajax({
            url    : global_services_url + 'api/purchasereturns/getPendingPurchases',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                orgId             : parseInt(JwtData.Org.OrgUID, 10),
                branchId          : parseInt(JwtData.Org.BranchUID, 10) || 1,
                PurchaseReturnUID : prUID,
            },
            success: function (resp) {
                $sel.empty().append('<option value="">— Select Purchase —</option>');
                if (!resp.Error && resp.Purchases && resp.Purchases.length) {
                    $.each(resp.Purchases, function (i, p) {
                        var bal = parseFloat(p.BalanceAmount) || 0;
                        $sel.append('<option value="' + p.TransUID
                            + '" data-total="'   + p.NetAmount
                            + '" data-paid="'    + p.PaidAmount
                            + '" data-balance="' + bal + '">'
                            + _esc(p.UniqueNumber) + ' — ' + _adCur + ' ' + bal.toFixed(_adDec) + ' pending'
                            + '</option>');
                    });
                } else {
                    $sel.append('<option value="" disabled>No pending purchases found</option>');
                }
                if (typeof $.fn.select2 !== 'undefined') {
                    _adSelect2 = $sel.select2({ dropdownParent: $('#applyDebitModal'), placeholder: '— Select Purchase —' });
                }
            }
        });

        bootstrap.Modal.getOrCreateInstance(document.getElementById('applyDebitModal')).show();
    });

    $(document).on('change', '#adPurchaseUID', function () {
        var $opt    = $(this).find('option:selected');
        var pUID    = parseInt($(this).val(), 10) || 0;
        if (!pUID) { $('#adPurchaseInfo').addClass('d-none'); return; }
        var total   = parseFloat($opt.data('total'))   || 0;
        var paid    = parseFloat($opt.data('paid'))    || 0;
        var balance = parseFloat($opt.data('balance')) || 0;
        $('#adPurchTotal').text(_adCur + ' ' + total.toFixed(_adDec));
        $('#adPurchPaid').text(_adCur + ' ' + paid.toFixed(_adDec));
        $('#adPurchBalance').text(_adCur + ' ' + balance.toFixed(_adDec));
        $('#adPurchaseInfo').removeClass('d-none');
        var maxApply = Math.min(_adBalance, balance);
        $('#adAmount').val(maxApply.toFixed(_adDec)).attr('max', maxApply);
    });

    $('#btnSubmitApplyDebit').on('click', function () {
        var prUID      = parseInt($('#adPurchaseReturnUID').val(), 10) || 0;
        var purchaseUID = parseInt($('#adPurchaseUID').val(), 10) || 0;
        var amount     = parseFloat($('#adAmount').val()) || 0;
        var notes      = $.trim($('#adNotes').val());

        if (!prUID)       { Swal.fire({ icon: 'warning', text: 'Invalid purchase return.' }); return; }
        if (!purchaseUID) { Swal.fire({ icon: 'warning', text: 'Please select a purchase.' }); return; }
        if (amount <= 0)  { Swal.fire({ icon: 'warning', text: 'Enter a valid amount.' }); return; }

        var $btn = $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Applying…');
        $.ajax({
            url    : global_services_url + 'api/purchasereturns/applyDebit',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                orgId            : parseInt(JwtData.Org.OrgUID, 10),
                userId           : parseInt(JwtData.User.UserUID, 10),
                branchId         : parseInt(JwtData.Org.BranchUID, 10) || 1,
                PurchaseReturnUID: prUID,
                PurchaseUID      : purchaseUID,
                Amount           : amount,
                Notes            : notes,
            },
            success: function (resp) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Apply Debit');
                if (resp.Error) {
                    Swal.fire({ icon: 'error', text: resp.Message });
                } else {
                    bootstrap.Modal.getInstance(document.getElementById('applyDebitModal')).hide();
                    getPurchaseReturnsDetails();
                    showToastNotification(resp.Message, 'success');
                }
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i> Apply Debit');
                showToastNotification('Request failed. Try again.', 'error');
            }
        });
    });

    $('#applyDebitModal').on('hidden.bs.modal', function () {
        if (_adSelect2) { try { _adSelect2.destroy(); } catch(ex){} _adSelect2 = null; }
        $('#adPurchaseUID').empty().append('<option value="">— Select Purchase —</option>');
        $('#adPurchaseInfo').addClass('d-none');
    });

}());
</script>
