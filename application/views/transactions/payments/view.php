<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>
                        <?php
                        $cur   = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                        $stats = $BalanceStats ?? (object)['CashIn' => 0, 'CashOut' => 0, 'BankIn' => 0, 'BankOut' => 0];

                        $cashIn  = (float)($stats->CashIn  ?? 0);
                        $cashOut = (float)($stats->CashOut ?? 0);
                        $bankIn  = (float)($stats->BankIn  ?? 0);
                        $bankOut = (float)($stats->BankOut ?? 0);

                        function allPmtFmt(float $val, string $sym): string {
                            return $sym . ' ' . smartDecimal((float)$val);
                        }
                        ?>

                        <!-- Filter Row -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="allPmtSearch" placeholder="Party, ref, amount…" value="<?php echo htmlspecialchars($InitSearch ?? ''); ?>">
                            </div>
                            <a href="javascript:void(0);" id="allPmtModeFilter" class="apex-filter-btn" title="Filter by Payment Mode"><i class="ph ph-credit-card me-1"></i>Pay Mode</a>
                            <a href="javascript:void(0);" id="allPmtDocTypeFilter" class="apex-filter-btn" title="Filter by Document Type"><i class="ph ph-file me-1"></i>Doc Type</a>
                            <a href="javascript:void(0);" id="allPmtPartyTypeFilter" class="apex-filter-btn" title="Filter by Party Type"><i class="ph ph-users me-1"></i>Party Type</a>
                            <?php if (count($OrgUsers ?? []) > 1): ?>
                            <a href="javascript:void(0);" id="allPmtCreatedByFilter" class="apex-filter-btn" title="Filter by Created By"><i class="ph ph-user me-1"></i>Created By</a>
                            <?php endif; ?>
                            <?php $this->load->view('common/transactions/date_filter_btn'); ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" id="allPmtRefresh" class="apex-filter-btn pageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Page Refresh'; ?>"><i class="ph ph-arrows-clockwise"></i></a>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)): ?>
                        <div class="apex-stats-strip mb-3" style="border-radius:.5rem;border:0;box-shadow:0 1px 4px rgba(0,0,0,.07);">
                            <!-- Current Balance -->
                            <div class="d-flex align-items-center gap-3 px-4 border-end" style="flex:1;min-width:0;padding-top:14px;padding-bottom:14px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#f0f4ff;">
                                    <i class="ph ph-wallet" style="color:#4f46e5;font-size:1.05rem;"></i>
                                </div>
                                <div style="min-width:0;">
                                    <div class="text-muted" style="font-size:.69rem;text-transform:uppercase;letter-spacing:.05em;">Current Balance</div>
                                    <div class="fw-bold" style="font-size:.95rem;color:#4f46e5;" id="statNetBalance"><?php echo allPmtFmt(($cashIn+$bankIn)-($cashOut+$bankOut),$cur); ?></div>
                                </div>
                                <div class="ms-auto text-end flex-shrink-0" style="font-size:.73rem;">
                                    <div class="text-muted mb-1"><i class="ph ph-money me-1 text-success"></i>Cash&nbsp;<span class="fw-semibold text-body" id="statCashBalance"><?php echo allPmtFmt($cashIn-$cashOut,$cur); ?></span></div>
                                    <div class="text-muted"><i class="ph ph-bank me-1 text-primary"></i>Bank&nbsp;<span class="fw-semibold text-body" id="statBankBalance"><?php echo allPmtFmt($bankIn-$bankOut,$cur); ?></span></div>
                                </div>
                            </div>
                            <!-- Money In -->
                            <div class="d-flex align-items-center gap-3 px-4 border-end" style="flex:1;min-width:0;padding-top:14px;padding-bottom:14px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#dcfce7;">
                                    <i class="ph ph-sign-in text-success" style="font-size:1.05rem;"></i>
                                </div>
                                <div style="min-width:0;">
                                    <div class="text-muted" style="font-size:.69rem;text-transform:uppercase;letter-spacing:.05em;"><i class="ph ph-arrow-up text-success"></i>&nbsp;Money In</div>
                                    <div class="fw-bold text-success" style="font-size:.95rem;" id="statTotalIn"><?php echo allPmtFmt($cashIn+$bankIn,$cur); ?></div>
                                </div>
                                <div class="ms-auto text-end flex-shrink-0" style="font-size:.73rem;">
                                    <div class="text-muted mb-1"><i class="ph ph-money me-1 text-success"></i>Cash&nbsp;<span class="fw-semibold text-success" id="statCashIn"><?php echo allPmtFmt($cashIn,$cur); ?></span></div>
                                    <div class="text-muted"><i class="ph ph-bank me-1 text-primary"></i>Bank&nbsp;<span class="fw-semibold text-success" id="statBankIn"><?php echo allPmtFmt($bankIn,$cur); ?></span></div>
                                </div>
                            </div>
                            <!-- Money Out -->
                            <div class="d-flex align-items-center gap-3 px-4" style="flex:1;min-width:0;padding-top:14px;padding-bottom:14px;">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px;background:#fee2e2;">
                                    <i class="ph ph-sign-out text-danger" style="font-size:1.05rem;"></i>
                                </div>
                                <div style="min-width:0;">
                                    <div class="text-muted" style="font-size:.69rem;text-transform:uppercase;letter-spacing:.05em;"><i class="ph ph-arrow-down text-danger"></i>&nbsp;Money Out</div>
                                    <div class="fw-bold text-danger" style="font-size:.95rem;" id="statTotalOut"><?php echo allPmtFmt($cashOut+$bankOut,$cur); ?></div>
                                </div>
                                <div class="ms-auto text-end flex-shrink-0" style="font-size:.73rem;">
                                    <div class="text-muted mb-1"><i class="ph ph-money me-1 text-success"></i>Cash&nbsp;<span class="fw-semibold text-danger" id="statCashOut"><?php echo allPmtFmt($cashOut,$cur); ?></span></div>
                                    <div class="text-muted"><i class="ph ph-bank me-1 text-primary"></i>Bank&nbsp;<span class="fw-semibold text-danger" id="statBankOut"><?php echo allPmtFmt($bankOut,$cur); ?></span></div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                <div class="container-xxl flex-grow-1">
                    <!-- ── Main Card ── -->
                    <div class="card border-0 shadow-sm apex-main-card">

                        <!-- Tabs Row -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs" data-trans-path="/payments" id="allPmtStatusTabs">
                                <li class="nav-item"><a class="nav-link allpmt-status-tab<?php echo ($InitTab ?? '') === '' ? ' active' : ''; ?>" data-status="" data-url-tab="all" href="javascript:void(0);">All       <span class="trans-tab-count ms-1 d-none" id="allPmtTabCountActive"></span></a></li>
                                <li class="nav-item"><a class="nav-link allpmt-dir-pill"          data-dir="In"           href="javascript:void(0);"><i class="ph ph-arrow-up text-success"></i> In <span class="trans-tab-count ms-1 d-none" id="allPmtTabCountIn"></span></a></li>
                                <li class="nav-item"><a class="nav-link allpmt-dir-pill"          data-dir="Out"          href="javascript:void(0);"><i class="ph ph-arrow-down text-danger"></i> Out <span class="trans-tab-count ms-1 d-none" id="allPmtTabCountOut"></span></a></li>
                                <li class="nav-item"><a class="nav-link allpmt-status-tab<?php echo ($InitTab ?? '') === 'Cancelled' ? ' active' : ''; ?>" data-status="Cancelled" data-url-tab="cancelled" href="javascript:void(0);">Cancelled <span class="trans-tab-count ms-1 d-none" id="allPmtTabCountCancelled"></span></a></li>
                            </ul>
                            <?php $this->load->view('common/transactions/filter_notice'); ?>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable last-col-sticky mb-0" id="allPaymentsTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th class="ps-3 col-sortable cursor-pointer user-select-none" style="width:160px;" data-sort="Date" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Date / Ref No <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Date"></i></th>
                                        <th class="col-sortable cursor-pointer user-select-none" style="width:70px;" data-sort="Type" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Type <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Type"></i></th>
                                        <th class="col-sortable cursor-pointer user-select-none" style="width:140px;" data-sort="Amount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Amount <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Amount"></i></th>
                                        <th style="width:160px;">Mode / Bank</th>
                                        <th class="col-sortable cursor-pointer user-select-none" style="width:200px;" data-sort="Party" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Party <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Party"></i></th>
                                        <th style="width:140px;">Linked Doc</th>
                                        <th style="width:150px;">Created By</th>
                                        <th style="width:70px;" class="text-center pe-3 pmt-sticky-col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="allPaymentsTableBody">
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center apex-pag-sticky r2k-pag-hidden" id="allPmtPagination">
                        </div>

                    </div><!-- /.card -->


                </div>
                <?php $this->load->view('common/footer_desc'); ?>
            </div>
        </div>

        <?php $this->load->view('common/transactions/print_modals'); ?>
        <?php $this->load->view('common/modals/send_communication'); ?>

    </div>
</div>

<?php
$pdtTheme       = 'in';
$pdtPartyLabel  = 'Party';
$pdtLinkedLabel = 'Linked Document';
$this->load->view('common/transactions/payment_modal');
?>

<?php $this->load->view('common/footer'); ?>

<!-- ── Column filter boxes ──────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'allPmtModeFilterBox',
        'triggerId'  => 'allPmtModeFilter',
        'title'      => 'Payment Mode',
        'icon'       => 'ph ph-credit-card',
        'filterKey'  => 'PaymentMode',
        'checkClass' => 'allpmt-mode-chk',
        'items'      => [],
    ],
]); ?>

<?php if (count($OrgUsers ?? []) > 1): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'allPmtCreatedByFilterBox',
        'triggerId'  => 'allPmtCreatedByFilter',
        'checkClass' => 'allpmt-user-chk',
        'OrgUsers'   => $OrgUsers ?? [],
    ],
]); ?>
<?php endif; ?>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'allPmtDocTypeFilterBox',
        'triggerId'  => 'allPmtDocTypeFilter',
        'title'      => 'Document Type',
        'icon'       => 'ph ph-file-text',
        'filterKey'  => 'DocTypeModuleUIDs',
        'checkClass' => 'allpmt-doctype-chk',
        'items'      => [
            ['value' => '103', 'label' => 'Invoice'],
            ['value' => '105', 'label' => 'Purchase'],
            ['value' => '106', 'label' => 'Sales Return'],
            ['value' => '108', 'label' => 'Purchase Return'],
            ['value' => '114', 'label' => 'Expense'],
            ['value' => '115', 'label' => 'Income'],
            ['value' => '110', 'label' => 'Standalone'],
        ],
    ],
]); ?>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'allPmtPartyTypeFilterBox',
        'triggerId'  => 'allPmtPartyTypeFilter',
        'title'      => 'Party Type',
        'icon'       => 'ph ph-users-three',
        'filterKey'  => 'PartyTypes',
        'checkClass' => 'allpmt-partytype-chk',
        'items'      => [
            ['value' => 'C', 'label' => 'Customer'],
            ['value' => 'S', 'label' => 'Vendor'],
        ],
    ],
]); ?>

<!-- ── Styles + Scripts ─────────────────────────────────────────────────── -->
<link rel="stylesheet" href="/assets/vendor/css/transactions.css">
<link rel="stylesheet" href="/css/transactions-theme.css">
<script>
window._pmtOrgName   = <?php echo json_encode($OrgName   ?? ''); ?>;
window._pmtOrgMobile = <?php echo json_encode($OrgMobile ?? ''); ?>;
window._pmtAppUrl    = <?php echo json_encode(rtrim(base_url(), '/')); ?>;
</script>
<script src="/js/common/datefilter.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script src="/js/transactions/payments_page.js"></script>
<script src="/js/transactions/attachments.js"></script>
<script src="/js/core/viewmodal.js"></script>
<script src="/js/core/a4_print.js"></script>
<script src="/js/core/thermal_print.js"></script>
<script src="/js/common/communication.js"></script>

<script>
// ── Date filter globals — must be defined before datefilter.js DOM-ready fires ──
var r2kSavedDateRange = '<?php echo addslashes($SavedDateRange ?? 'this_month'); ?>';
var r2kSavedDateLabel = '<?php echo addslashes($SavedDateLabel ?? 'This Month'); ?>';

$('#viewTransEditBtn').data('hide-edit', true);

// ── Bootstrap PaymentsPage ───────────────────────────────────────────────
var _allPmtPage;

var allPmtPayModeFilter = new TransColFilter({
    boxId       : 'allPmtModeFilterBox',
    triggerId   : 'allPmtModeFilter',
    filterKey   : 'PaymentMode',
    activeClass : 'has-filter',
    onApply     : function () { _allPmtPage.loadData(1); }
});

// Lazy-load payment types on first click (Upstash global → AJAX fallback)
var _allPmtModeFilterPromise = null;
$(document).on('click', '#allPmtModeFilter', function () {
    if (_allPmtModeFilterPromise) return;
    _allPmtModeFilterPromise = loadCachedFilterData('payment-types', '/payments/getPaymentTypes')
        .then(function (types) {
            allPmtPayModeFilter.setItems(types.map(function (t) {
                return { value: t.Name, label: t.Name };
            }));
        })
        .catch(function () { _allPmtModeFilterPromise = null; });
});

var allPmtCreatedByFilter = (document.getElementById('allPmtCreatedByFilterBox'))
    ? new TransColFilter({
        boxId       : 'allPmtCreatedByFilterBox',
        triggerId   : 'allPmtCreatedByFilter',
        filterKey   : 'UpdatedByUIDs',
        activeClass : 'has-filter',
        onApply     : function () { _allPmtPage.loadData(1); }
    })
    : null;

var allPmtDocTypeFilter = new TransColFilter({
    boxId       : 'allPmtDocTypeFilterBox',
    triggerId   : 'allPmtDocTypeFilter',
    filterKey   : 'DocTypeModuleUIDs',
    activeClass : 'has-filter',
    onApply     : function () { _allPmtPage.loadData(1); }
});

var allPmtPartyTypeFilter = new TransColFilter({
    boxId       : 'allPmtPartyTypeFilterBox',
    triggerId   : 'allPmtPartyTypeFilter',
    filterKey   : 'PartyTypes',
    activeClass : 'has-filter',
    onApply     : function () { _allPmtPage.loadData(1); }
});

_allPmtPage = new PaymentsPage({
    sym             : '<?php echo addslashes($cur); ?>',
    dec             : <?php echo (int)($JwtData->GenSettings->DecimalPlaces ?? 2); ?>,
    limit           : <?php echo (int)($JwtData->GenSettings->RowLimit ?? 10); ?>,
    initStats       : {CashIn:0,CashOut:0,BankIn:0,BankOut:0},
    showStats       : <?php echo json_encode(($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)); ?>,
    payModeFilter   : allPmtPayModeFilter,
    createdByFilter : allPmtCreatedByFilter,
    docTypeFilter   : allPmtDocTypeFilter,
    partyTypeFilter : allPmtPartyTypeFilter,
});

// Seed date filter from controller-side saved preference
_allPmtPage._filter.DateFrom = '<?php echo addslashes($InitDateFrom ?? ''); ?>';
_allPmtPage._filter.DateTo   = '<?php echo addslashes($InitDateTo   ?? ''); ?>';

var _pmtInitTab    = <?php echo json_encode($InitTab    ?? ''); ?>;
var _pmtInitSearch = <?php echo json_encode($InitSearch ?? ''); ?>;

$(function () {
    'use strict';

    var sym = '<?php echo addslashes($cur); ?>';
    var dec = <?php echo (int)($JwtData->GenSettings->DecimalPlaces ?? 2); ?>;

    // Init payment modal
    initRecordPaymentModal(
        <?php echo json_encode($PaymentTypes ?? []); ?>,
        <?php echo json_encode($BankAccounts ?? []); ?>,
        '<?php echo addslashes($cur); ?>'
    );

    // ── Status tab (Active / Cancelled) ─────────────────────────────────────
    $(document).on('click', '.allpmt-status-tab', function (e) {
        e.preventDefault();
        $('#allPmtStatusTabs .trans-tab-count').text('').addClass('d-none');
        $('.allpmt-status-tab').removeClass('active');
        $(this).addClass('active');
        _pushTabUrl($(this).data('status'), $.trim($('#allPmtSearch').val()));
        $('.allpmt-dir-pill').removeClass('active').addClass('text-muted');
        _allPmtPage._dir = 'All';
        _allPmtPage._filter.Status = $(this).data('status') || '';
        _allPmtPage.loadData(1);
    });

    // ── Direction pill (All / In / Out) ─────────────────────────────────────
    $(document).on('click', '.allpmt-dir-pill', function (e) {
        e.preventDefault();
        $('#allPmtStatusTabs .trans-tab-count').text('').addClass('d-none');
        $('.allpmt-dir-pill').removeClass('active').addClass('text-muted');
        $(this).addClass('active').removeClass('text-muted');
        $('.allpmt-status-tab').removeClass('active');
        var dir      = $(this).data('dir');
        var basePath = $('.trans-status-tabs[data-trans-path]').data('trans-path') || window.location.pathname;
        var urlPrms  = new URLSearchParams();
        urlPrms.set('tab', 'all');
        urlPrms.set('dir', dir.toLowerCase());
        var srch = $.trim($('#allPmtSearch').val());
        if (srch) { urlPrms.set('search', srch); }
        history.replaceState(null, '', basePath + '?' + urlPrms.toString());
        _allPmtPage._filter.Status = '';
        _allPmtPage.setDir(dir);
    });

    // ── Pagination ───────────────────────────────────────────────────────────
    $(document).on('click', '#allPmtPagination .r2k-pag-btn', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'), 10);
        if (pg && !$(this).hasClass('disabled')) { _allPmtPage.loadData(pg); }
    });

    // ── Search ───────────────────────────────────────────────────────────────
    var _searchTimer;
    $('#allPmtSearch').on('input', function () {
        clearTimeout(_searchTimer);
        var v = $.trim($(this).val());
        _searchTimer = setTimeout(function () {
            _allPmtPage._filter.Search = v;
            _allPmtPage.loadData(1);
        }, 1500);
    });

    // ── Date filter ──────────────────────────────────────────────────────────
    $(document).on('r2k:datechange', function (e, dr) {
        _allPmtPage._filter.DateFrom = dr.from;
        _allPmtPage._filter.DateTo   = dr.to;
        _allPmtPage.loadData(1);
    });

    // ── Column sort ───────────────────────────────────────────────────────────
    $(document).on('click', '.col-sortable', function () {
        var col = $(this).data('sort');
        var $th = $(this);
        if (_allPmtPage._filter.SortBy !== col) {
            _allPmtPage._filter.SortBy  = col;
            _allPmtPage._filter.SortDir = 'ASC';
        } else if (_allPmtPage._filter.SortDir === 'ASC') {
            _allPmtPage._filter.SortDir = 'DESC';
        } else {
            delete _allPmtPage._filter.SortBy;
            delete _allPmtPage._filter.SortDir;
        }
        $('.col-sortable').each(function () {
            $(this).attr('data-bs-title', 'Click for ascending order');
            var tt = bootstrap.Tooltip.getInstance(this);
            if (tt) { tt.dispose(); new bootstrap.Tooltip(this); }
        });
        $('.sort-icon').removeClass('ph-arrow-up ph-arrow-down').addClass('ph-arrows-down-up');
        if (_allPmtPage._filter.SortBy) {
            var icon    = _allPmtPage._filter.SortDir === 'ASC' ? 'ph-arrow-up' : 'ph-arrow-down';
            var tipText = _allPmtPage._filter.SortDir === 'ASC' ? 'Click for descending order' : 'Click to remove sorting';
            $('.sort-icon[data-col="' + col + '"]').removeClass('ph-arrows-down-up').addClass(icon);
            $th.attr('data-bs-title', tipText);
            var tt2 = bootstrap.Tooltip.getInstance($th[0]);
            if (tt2) { tt2.dispose(); new bootstrap.Tooltip($th[0]); }
        }
        _allPmtPage.loadData(1);
    });

    // ── Refresh ───────────────────────────────────────────────────────────────
    $('#allPmtRefresh').on('click', function () {
        ajaxLoading(0);
        _allPmtPage.loadData(_allPmtPage._pageNo);
    });

    // ── View payment detail (reads from data-* on <tr>) ─────────────────────
    $(document).on('click', '.viewPaymentDetail', function () {
        var $row = $(this).closest('tr.pmt-row');
        var fmt  = function (v) {
            return sym + ' ' + parseFloat(v || 0).toLocaleString('en-IN', {
                minimumFractionDigits: dec, maximumFractionDigits: dec
            });
        };

        var dir = ($row.data('direction') || 'In');
        var $modal = $('#paymentDetailModal');
        $modal.attr('data-pdt-theme', dir === 'Out' ? 'out' : 'in');

        $('#pdUniqueNumber').text($row.data('unique-number') || '—');
        var dateStr = ($row.data('payment-date') || '').toString().slice(0, 10);
        if (dateStr) {
            var p = dateStr.split('-'), mo = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            dateStr = p[2] + ' ' + mo[parseInt(p[1], 10) - 1] + ' ' + p[0];
        }
        $('#pdDateLabel').text(dateStr || '—');
        $('#pdAmount').text(fmt($row.data('raw-amount')));

        var modeMap = { 'cash':'#e8f5e9|#2e7d32','upi':'#ede7f6|#4527a0','card':'#e3f2fd|#1565c0','net banking':'#fff8e1|#f57f17','cheque':'#fce4ec|#880e4f','emi':'#e0f7fa|#00695c','tds':'#f3e5f5|#6a1b9a','debit note':'#fff3e0|#e65100' };
        var modeKey = ($row.data('payment-type') || '').toLowerCase().trim();
        var mc = modeMap[modeKey] ? modeMap[modeKey].split('|') : ['#f0f0f0','#555'];
        $('#pdModeBadge').html('<span class="pmt-mode-badge" style="background:' + mc[0] + ';color:' + mc[1] + ';">' + ($row.data('payment-type') || '—') + '</span>');

        var mobile = $row.data('party-mobile') || '';
        $('#pdParty').text($row.data('party-name') || '—');
        $('#pdPartyMobile').text(mobile).toggle(!!mobile);
        $('#pdTransNumber').text($row.data('trans-number') || '—');

        var bankName = $row.data('bank-name') || '';
        if (bankName && !$row.data('is-cash')) {
            var acctName = $row.data('account-name') || '';
            $('#pdBankName').text(bankName + (acctName ? ' (' + acctName + ')' : ''));
            $('#pdAccountNumber').text($row.data('account-number') || '—');
            var ifsc = $row.data('ifsc') || '', branch = $row.data('branch') || '';
            $('#pdIfsc').text(ifsc);   $('#pdIfscWrap').toggle(!!ifsc);
            $('#pdBranch').text(branch); $('#pdBranchWrap').toggle(!!branch);
            $('#pdBankSection').show();
        } else {
            $('#pdBankSection').hide();
        }

        $('#pdReference').text($row.data('reference') || '—');
        $('#pdCreatedBy').text($row.data('created-by') || '—');
        var notes = $row.data('notes') || '';
        $('#pdNotes').text(notes);
        $('#pdNotesWrap').toggle(!!notes);

        $modal.modal('show');
    });

    // ── Cancel payment (In direction) ────────────────────────────────────────
    function _cnPaymentError() {
        Swal.fire({
            icon : 'error',
            title: 'Action Not Allowed',
            text : 'This payment is linked to a Credit Note. To remove it, cancel or delete the Credit Note from the Invoice\'s Credit Notes tab — that will automatically handle this payment.',
            confirmButtonColor: '#696cff',
        });
    }

    function _oaPaymentError() {
        Swal.fire({
            icon : 'error',
            title: 'Action Not Allowed',
            text : 'This payment is held as an on-account credit for the customer (from a cancelled invoice). It cannot be cancelled or deleted directly — apply it to a new invoice to use the credit.',
            confirmButtonColor: '#696cff',
        });
    }

    $(document).on('click', '.cancelPayment', function () {
        if ($(this).data('is-cn') == '1') { _cnPaymentError(); return; }
        if ($(this).data('is-oa') == '1') { _oaPaymentError(); return; }
        var paymentUID = $(this).data('payment-uid');
        var $row = $(this).closest('tr');
        Swal.fire({
            title: 'Cancel Payment?',
            text : 'This payment will be marked as cancelled and the linked document balance will be restored.',
            icon : 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Cancel it',
            confirmButtonColor: '#f59e0b',
        }).then(function (result) {
            if (result.isConfirmed) { _doPaymentAction(paymentUID, $row, 'cancel'); }
        });
    });

    // ── Cancel payment (Out direction) ───────────────────────────────────────
    $(document).on('click', '.cancelPaymentOut', function () {
        if ($(this).data('is-cn') == '1') { _cnPaymentError(); return; }
        if ($(this).data('is-oa') == '1') { _oaPaymentError(); return; }
        var paymentUID = $(this).data('payment-uid');
        var $row = $(this).closest('tr');
        Swal.fire({
            title: 'Cancel Payment?',
            text : 'This payment will be cancelled and the linked document balance restored.',
            icon : 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Cancel it',
            confirmButtonColor: '#f59e0b',
        }).then(function (result) {
            if (result.isConfirmed) { _doPaymentAction(paymentUID, $row, 'cancel'); }
        });
    });

    // ── Delete payment ───────────────────────────────────────────────────────
    $(document).on('click', '.deletePayment, .deletePaymentOut', function () {
        if ($(this).data('is-cn') == '1') { _cnPaymentError(); return; }
        if ($(this).data('is-oa') == '1') { _oaPaymentError(); return; }
        var paymentUID = $(this).data('payment-uid');
        var $row = $(this).closest('tr');
        Swal.fire({
            title: 'Delete Payment?',
            text : 'This will permanently remove the payment record.',
            icon : 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#d33',
        }).then(function (result) {
            if (result.isConfirmed) { _doPaymentAction(paymentUID, $row, 'delete'); }
        });
    });

    // ── A4 Print ─────────────────────────────────────────────────────────────
    var _a4Html = null;
    var _pmtA4BlobUrl = null;

    function _pmtA4ClearPreview() {
        if (_pmtA4BlobUrl) {
            URL.revokeObjectURL(_pmtA4BlobUrl);
            _pmtA4BlobUrl = null;
        }
    }

    function _pmtA4SetLoading(show) {
        if (show) {
            $('#a4PreviewStage').html(
                '<div class="d-flex justify-content-center align-items-center" style="height:200px;">' +
                '<div class="spinner-border text-secondary"></div></div>'
            );
        }
    }

    function _pmtA4ShowPreview() {
        if (!_a4Html) return;
        _pmtA4ClearPreview();
        var html = _a4Html;
        if (($('input[name="a4PaperSize"]:checked').val() || 'A4') === 'A5') {
            html = html.replace(/@page\s*\{[^}]*\}/, '@page{size:A5;margin:0;}');
        }
        _pmtA4BlobUrl = URL.createObjectURL(new Blob([html], { type: 'text/html; charset=utf-8' }));
        $('#a4PreviewStage').html(
            '<iframe id="a4PmtFrame" src="' + _pmtA4BlobUrl + '" ' +
            'style="width:100%;height:calc(100vh - 170px);border:none;display:block;background:#fff;" ' +
            'scrolling="yes"></iframe>'
        );
    }

    $(document).on('click', '.pmtA4Print', function () {
        var paymentUID = $(this).data('payment-uid');
        _a4Html = null;
        _a4Header = null;
        _pmtA4ClearPreview();
        $('#a4CopyOptions').hide();
        $('#a4ModalTitle').text('Payment Receipt');
        $('#a4PrintModal').modal('show');
        _pmtA4SetLoading(true);
        _pmtLoadPrintData(paymentUID, 'a4', function (resp) {
            if (!resp.PrintHtml) {
                $('#a4PrintModal').modal('hide');
                showToastNotification('No print template configured for Payments.', 'error');
                return;
            }
            _a4Html  = resp.PrintHtml;
            _a4Title = (resp.Payment && resp.Payment.UniqueNumber) || ('PMT-' + paymentUID);
            _a4DownloadUid       = paymentUID;
            _a4DownloadModuleUID = 0;
            $('#a4ModalTitle').text('Payment Receipt — ' + _a4Title);
            _pmtA4SetLoading(false);
            _pmtA4ShowPreview();
        });
    });

    $(document).on('change', '#a4PrintModal input[name="a4PaperSize"]', function () {
        if (_a4Html) _pmtA4ShowPreview();
    });

    $('#a4PrintModal').on('hidden.bs.modal', function () {
        _pmtA4ClearPreview();
        _a4Html = null;
    });

    // ── Download PDF ─────────────────────────────────────────────────────────
    $(document).on('click', '.pmtDownloadPdf', function () {
        var paymentUID = $(this).data('payment-uid');
        $.ajax({
            url      : global_services_url + 'api/payments/downloadPaymentPdf',
            method   : 'GET',
            headers  : { Authorization: 'Bearer ' + JwtToken },
            data     : { orgId: parseInt(JwtData.Org.OrgUID, 10), PaymentUID: paymentUID, PaperSize: 'A4' },
            xhrFields: { responseType: 'blob' },
            success  : function (blob, status, xhr) {
                var cd  = xhr.getResponseHeader('Content-Disposition') || '';
                var fn  = (/filename="?([^"]+)"?/.exec(cd) || [])[1] || 'receipt.pdf';
                var url = URL.createObjectURL(blob);
                $('<a>').attr({ href: url, download: fn }).appendTo('body').get(0).click();
                $('a[href="' + url + '"]').remove();
                URL.revokeObjectURL(url);
            },
            error: function () { showToastNotification('Failed to download PDF.', 'error'); }
        });
    });

    $('#a4PrintBtn').off('click.pmt').on('click.pmt', function () {
        if (!_a4Html) return;
        var $frame = $('#a4PreviewStage iframe:visible').first();
        if ($frame.length && $frame[0].contentWindow) $frame[0].contentWindow.print();
    });

    $('#a4DownloadBtn').off('click.pmt').on('click.pmt', function () {
        if (!_a4Html || !_a4DownloadUid) return;
        var size = $('input[name="a4PaperSize"]:checked').val() || 'A4';
        $.ajax({
            url      : global_services_url + 'api/payments/downloadPaymentPdf',
            method   : 'GET',
            headers  : { Authorization: 'Bearer ' + JwtToken },
            data     : { orgId: parseInt(JwtData.Org.OrgUID, 10), PaymentUID: _a4DownloadUid, PaperSize: size },
            xhrFields: { responseType: 'blob' },
            success  : function (blob, status, xhr) {
                var cd  = xhr.getResponseHeader('Content-Disposition') || '';
                var fn  = (/filename="?([^"]+)"?/.exec(cd) || [])[1] || 'receipt.pdf';
                var url = URL.createObjectURL(blob);
                $('<a>').attr({ href: url, download: fn }).appendTo('body').get(0).click();
                $('a[href="' + url + '"]').remove();
                URL.revokeObjectURL(url);
            },
            error: function () { showToastNotification('Failed to download PDF.', 'error'); }
        });
    });

    // ── WhatsApp link helper ─────────────────────────────────────────────────
    $(document).on('click', '.pmt-wa-link', function (e) {
        e.preventDefault();
        var url = $(this).data('wa-url');
        if (!url) return;
        var win = window.open('about:blank', '_blank');
        win.location.href = url;
    });

    // ── Init tab / search / dir state from URL ───────────────────────────────
    (function () {
        if (_pmtInitSearch) {
            _allPmtPage._filter.Search = _pmtInitSearch;
        }
        if (_pmtInitTab === 'Cancelled') {
            _allPmtPage._filter.Status = 'Cancelled';
        }
        var params = new URLSearchParams(window.location.search);
        var dir    = (params.get('dir') || '').toLowerCase();
        if (dir === 'out') {
            $('.allpmt-dir-pill[data-dir="Out"]').trigger('click');
            return; // setDir → loadData(1) already called above
        }
        if (dir === 'in') {
            $('.allpmt-dir-pill[data-dir="In"]').trigger('click');
            return;
        }
        _allPmtPage.loadData(1);
    }());

});

// ── Shared helper: cancel / delete a payment ─────────────────────────────
/**
 * @param {number} paymentUID
 * @param {jQuery} $row
 * @param {string} action  'cancel' | 'delete'
 * @returns {void}
 */
function _doPaymentAction(paymentUID, $row, action) {
    ajaxLoading(1);
    $.ajax({
        url    : global_services_url + 'api/payments/deletePayment',
        method : 'POST',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1, PaymentUID: paymentUID, Action: action },
        success: function (resp) {
            ajaxLoading(0);
            hideUIBlock();
            if (!resp.Error) {
                var msg = resp.Message;
                showToastNotification(msg, 'success');
                $row.fadeOut(300, function () { $(this).remove(); });
                _allPmtPage.loadData(1);
            } else {
                Swal.fire('Error', resp.Message, 'error');
            }
        },
        error: function () {
            ajaxLoading(0);
            hideUIBlock();
        }
    });
}
</script>
