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
                    'All'       => ['pfPartyFilterTrigger'],
                    'Sent'      => ['pfPartyFilterTrigger'],
                    'Converted' => ['pfPartyFilterTrigger'],
                    'Expired'   => ['pfPartyFilterTrigger'],
                    'Cancelled' => ['pfPartyFilterTrigger'],
                    'Draft'     => ['pfPartyFilterTrigger'],
                ];
                $visibleFilters = $tabFilterMap[$initTab] ?? $tabFilterMap['All'];
                $cur = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                ?>

                        <!-- ── Filter Row ─────────────────────────────────── -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap<?php echo $initSearch ? ' is-expanded r2k-search-active' : ''; ?>">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="searchTransactionData" placeholder="PF # or customer..." value="<?php echo htmlspecialchars($initSearch); ?>">
                                <i class="ph ph-x r2k-clear<?php echo $initSearch ? '' : ' d-none'; ?>"></i>
                            </div>
                            <a href="javascript:void(0);" id="pfPartyFilterTrigger" class="apex-filter-btn" title="Filter by Customer">
                                <i class="ph ph-storefront me-1"></i>Customer
                            </a>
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
                            <a href="<?= site_url('proforma/create') ?>" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Pro Forma'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <?php endif; ?>
                        </div>

                        <?php if (($JwtData->GenSettings->ShowStats ?? 1) && ($JwtData->TransSettings->ShowTransactionStats ?? 1)):
                        $stats        = $SummaryStats ?? [];
                        $cntAll       = array_sum(array_column(array_filter($stats, fn($k) => !in_array($k, ['Draft','Cancelled','Expired']), ARRAY_FILTER_USE_KEY), 'count'));
                        $amtAll       = array_sum(array_column(array_filter($stats, fn($k) => !in_array($k, ['Draft','Cancelled','Expired']), ARRAY_FILTER_USE_KEY), 'amount'));
                        $cntSent      = $stats['Sent']['count']      ?? 0;
                        $amtSent      = $stats['Sent']['amount']     ?? 0;
                        $cntConverted = $stats['Converted']['count'] ?? 0;
                        $cntDraft     = $stats['Draft']['count']     ?? 0;
                        $statsItems = [
                            ['label' => 'All Pro Formas', 'status' => 'All',       'icon' => 'ph ph-file',              'iconBg' => '#f5f3ff', 'iconColor' => '#8b5cf6', 'count' => $cntAll,       'amount' => $amtAll],
                            ['label' => 'Sent',           'status' => 'Sent',      'icon' => 'ph ph-paper-plane-tilt',  'iconBg' => '#eef2ff', 'iconColor' => '#696cff', 'count' => $cntSent,      'amount' => $amtSent],
                            ['label' => 'Converted',      'status' => 'Converted', 'icon' => 'ph ph-arrows-left-right', 'iconBg' => '#dcfce7', 'iconColor' => '#16a34a', 'count' => $cntConverted, 'amount' => 0],
                            ['label' => 'Drafts',         'status' => 'Draft',     'icon' => 'ph ph-note-pencil',       'iconBg' => '#f1f5f9', 'iconColor' => '#64748b', 'count' => $cntDraft,     'amount' => 0],
                        ]; ?>
                        <div class="apex-stats-strip">
                            <?php foreach ($statsItems as $stat): ?>
                            <div class="apex-stat-item <?php echo $stat['status'] === $initTab ? 'active' : ''; ?>" data-status="<?php echo $stat['status']; ?>" data-stat-filter="<?php echo $stat['status']; ?>" style="--stat-color:<?php echo $stat['iconColor']; ?>">
                                <div class="apex-stat-icon" style="background:<?php echo $stat['iconBg']; ?>;"><i class="<?php echo $stat['icon']; ?>" style="color:<?php echo $stat['iconColor']; ?>;"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label"><?php echo $stat['label']; ?></div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count"><?php echo $stat['count']; ?></span>
                                        <span class="apex-stat-amount"><?php echo $cur . ' ' . smartDecimal((float)$stat['amount']); ?></span>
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
                            <ul class="nav trans-status-tabs" id="pfStatusTabs" role="tablist" data-trans-path="/proforma">
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'All' ? ' active' : ''; ?> pf-status-tab" data-status="All" data-url-tab="all" href="javascript:void(0);">All <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'All' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'All' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Sent' ? ' active' : ''; ?> pf-status-tab" data-status="Sent" data-url-tab="sent" href="javascript:void(0);">Sent <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'Sent' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Sent' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Converted' ? ' active' : ''; ?> pf-status-tab" data-status="Converted" data-url-tab="converted" href="javascript:void(0);">Converted <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'Converted' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Converted' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Expired' ? ' active' : ''; ?> pf-status-tab" data-status="Expired" data-url-tab="expired" href="javascript:void(0);">Expired <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'Expired' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Expired' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Cancelled' ? ' active' : ''; ?> pf-status-tab" data-status="Cancelled" data-url-tab="cancelled" href="javascript:void(0);">Cancelled <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'Cancelled' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Cancelled' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                                <li class="nav-item"><a class="nav-link<?php echo $initTab === 'Draft' ? ' active' : ''; ?> pf-status-tab" data-status="Draft" data-url-tab="drafts" href="javascript:void(0);">Drafts <span class="pf-tab-count trans-tab-count ms-1<?php echo ($initTab !== 'Draft' || $ModAllCount == 0) ? ' d-none' : ''; ?>"><?php echo ($initTab === 'Draft' && $ModAllCount > 0) ? $ModAllCount : ''; ?></span></a></li>
                            </ul>
                            <?php $this->load->view('common/transactions/filter_notice'); ?>
                        </div>

                        <!-- Select-all banner -->
                        <div id="pfSelectAllBanner" class="r2k-select-all-banner d-none">
                            <span id="pfSelectAllMsg"></span>
                            <a href="javascript:void(0);" id="pfSelectAllLink" class="ms-2"></a>
                            <a href="javascript:void(0);" id="pfSelectAllClear" class="ms-2 d-none">Clear selection</a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="pfTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px"><div class="form-check mb-0"><input class="form-check-input table-chkbox pfHeaderCheck" type="checkbox"></div></th>
                                        <th class="<?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Number" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Pro Forma # <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Number"></i></th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Amount" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Amount <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Amount"></i></th>
                                        <th>Status</th>
                                        <th>Customer</th>
                                        <th class="col-sortable cursor-pointer user-select-none" data-sort="Date" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Valid Until <i class="ph ph-arrows-down-up ms-1 sort-icon" data-col="Date"></i></th>
                                        <th>Last Updated</th>
                                        <th class="text-center" style="width:50px">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="pfTbody">
                                </tbody>
                            </table>
                        </div>

                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center pfPagination apex-pag-sticky r2k-pag-hidden" id="pfPagination">
                        </div>
                    </div>

                    <?php $this->load->view('common/transactions/print_modals'); ?>


                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<?php $this->load->view('common/filter_panels/col_party_filter_box', [
    'ColPartyFilterConfig' => [
        'id'    => 'pfPartyFilterBox',
        'title' => 'Filter by Customer',
        'icon'  => 'ph ph-user',
    ],
]); ?>

<?php $this->load->view('common/transactions/footer'); ?>

<script src="/js/common/party_filter.js"></script>
<script src="/js/core/viewmodal.js"></script>
<script src="/js/core/a4_print.js"></script>
<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/core/pagination.js"></script>
<script src="/js/transactions/proformainvoices.js"></script>

<script>

const ModuleId     = 113;
const ModuleTable  = '#pfTable';
const ModulePag    = '.pfPagination';
const ModuleHeader = '.pfHeaderCheck';
const ModuleRow    = '.pfCheck';

var _pfInitTab    = <?php echo json_encode($InitTab    ?? 'All'); ?>;
var _pfInitSearch = <?php echo json_encode($InitSearch ?? ''); ?>;

var _pfTabFilterMap = <?= json_encode($tabFilterMap); ?>;
var _allPfFilterEls = <?= json_encode(array_values(array_unique(array_merge(...array_values($tabFilterMap))))); ?>;

var _initPage = <?php echo (int)($InitPage ?? 1); ?>;
var _pageActions = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;

$(function () {
    'use strict';

    _checkPendingToast('_pfPendingToast');
    PageNo = _initPage;
    Filter['Status'] = _pfInitTab;
    if (_pfInitSearch) { Filter.Name = _pfInitSearch; }
    initExport({ moduleUID: 113, getFilters: function () {
        return $.extend({}, Filter,
            pfPartyFilter ? pfPartyFilter.getState() : {}
        );
    } });
    _applyTabFilters(_pfInitTab, _pfTabFilterMap, _allPfFilterEls);

    var pfPartyFilter = new TransPartyColFilter({
        boxId     : 'pfPartyFilterBox',
        triggerId : 'pfPartyFilterTrigger',
        partyType : 'customer',
        filterKey : 'PartyUID',
        onApply   : function () { PageNo = 1; getProFormaInvoicesDetails(); }
    });

    var _origGetProFormaInvoicesDetails = getProFormaInvoicesDetails;
    getProFormaInvoicesDetails = function (pageNo, rowLimit, filter, afterLoad) {
        var f = $.extend({}, filter || Filter,
            pfPartyFilter ? pfPartyFilter.getState() : {}
        );
        _origGetProFormaInvoicesDetails(pageNo, rowLimit, f, afterLoad);
    };

    getProFormaInvoicesDetails();

    function _resetPfFilters() {
        var $wrap = $('#searchTransactionData').closest('.r2k-search-wrap');
        $('#searchTransactionData').val('');
        $wrap.find('.r2k-clear').addClass('d-none');
        $wrap.removeClass('is-expanded r2k-search-active');
        Filter.Name = '';
        if (pfPartyFilter) { pfPartyFilter.reset(); }
        $('.trans-col-filterbox, .tpcf-box').hide();
    }

    $(document).on('click', '[data-stat-filter]', function () {
        var status = $(this).data('stat-filter') || 'All';
        _resetPfFilters();
        $('.apex-stat-item').removeClass('active');
        $(this).addClass('active');
        $('.pf-status-tab').removeClass('active');
        $('.pf-status-tab[data-status="' + status + '"]').addClass('active');
        _applyTabFilters(status, _pfTabFilterMap, _allPfFilterEls);
        Filter.Status = status; PageNo = 1;
        _updateTransTabUrl(status, '');
        getProFormaInvoicesDetails();
    });

    $(document).on('click', '.pf-status-tab', function (e) {
        e.preventDefault();
        SelectedUIDs = []; _pfClearSelectAll(); MultipleDeleteOption();
        _resetPfFilters();
        $('.pf-status-tab').removeClass('active');
        $(this).addClass('active');
        $('.apex-stat-item').removeClass('active');
        var status = $(this).data('status') || 'All';
        $('.apex-stat-item[data-stat-filter="' + status + '"]').addClass('active');
        _applyTabFilters(status, _pfTabFilterMap, _allPfFilterEls);
        Filter.Status = status; PageNo = 1;
        _updateTransTabUrl(status, '');
        getProFormaInvoicesDetails();
    });

    $(document).on('click', '.pageRefresh', function (e) { e.preventDefault(); PageNo = 1; getProFormaInvoicesDetails(); });

    $('#searchTransactionData').on('input', function () {
        var curTab = $('.pf-status-tab.active').data('status') || 'All';
        _updateTransTabUrl(curTab, $.trim($(this).val()));
    });
    $('#searchTransactionData').on('input', debounce(function () {
        Filter.Name = $.trim($(this).val()); PageNo = 1; getProFormaInvoicesDetails();
    }, 1500));

    $(document).on('r2k:datechange', function (e, dr) {
        Filter.DateFrom = dr.from; Filter.DateTo = dr.to;
        PageNo = 1; getProFormaInvoicesDetails();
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
        getProFormaInvoicesDetails();
    });

    $(document).on('click', '.pfPagination .r2k-pag-btn:not(.disabled):not(.active)', function (e) {
        e.preventDefault();
        var page = parseInt($(this).data('page'), 10);
        if (page) { PageNo = page; _pfClearSelectAll(); getProFormaInvoicesDetails(); }
    });

    function _actionPostData(extra) {
        Filter.Status = $('.pf-status-tab.active').data('status') || 'All';
        return $.extend({ RowLimit: RowLimit, PageNo: PageNo, Filter: Filter, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 }, extra);
    }

    function _renderListResponse() {
        getProFormaInvoicesDetails();
    }

    // ── Inline status update ─────────────────────────────────
    $(document).on('click', '.pf-status-update', function () {
        var $btn = $(this), uid = $btn.data('uid'), status = $btn.data('status'), num = $btn.data('num') || '';
        var confirmMap = {
            'Sent'      : { title: 'Send Pro Forma?',    html: num ? 'Mark <strong>' + $('<span>').text(num).html() + '</strong> as sent?' : 'Mark this Pro Forma as sent?',       color: '#7c3aed', text: 'Yes, Send It' },
            'Expired'   : { title: 'Mark as Expired?',   html: num ? 'Mark <strong>' + $('<span>').text(num).html() + '</strong> as expired?' : 'Mark as expired?',                color: '#d97706', text: 'Yes, Expire It' },
            'Cancelled' : { title: 'Cancel Pro Forma?',  html: num ? 'Cancel <strong>' + $('<span>').text(num).html() + '</strong>? This cannot be undone.' : 'Cannot be undone.', color: '#d33',    text: 'Yes, Cancel' },
            'Reactivate': { title: 'Reactivate?',        html: 'Reactivate this Pro Forma Invoice?',                                                                               color: '#0d6efd', text: 'Yes, Reactivate' },
        };
        var cfg = confirmMap[status] || confirmMap['Reactivate'];
        if (cfg && !$btn.data('_confirmed')) {
            Swal.fire({ title: cfg.title, html: cfg.html, icon: 'warning', showCancelButton: true,
                confirmButtonColor: cfg.color, cancelButtonColor: '#6c757d',
                confirmButtonText: cfg.text, cancelButtonText: 'No, Keep It'
            }).then(function (r) { if (!r.isConfirmed) return; $btn.data('_confirmed', true).trigger('click'); });
            return;
        }
        $btn.removeData('_confirmed');
        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/proforma/updateProFormaStatus',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : _actionPostData({ TransUID: uid, Status: status }),
            success: function (resp) {
                ajaxLoading(0);
                hideUIBlock();
                if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                showToastNotification(resp.Message, 'success');
                _renderListResponse(resp);
            },
            error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Please try again.' }); }
        });
    });

    // ── Convert to Invoice ───────────────────────────────────
    $(document).on('click', '.convertPFToInvoice', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Convert to Invoice?',
            html : num ? 'Convert <strong>' + num + '</strong> to a Tax Invoice?' : 'Convert this Pro Forma to a Tax Invoice?',
            icon : 'question', showCancelButton: true,
            confirmButtonColor: '#198754', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Convert', cancelButtonText: 'Cancel'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url    : global_services_url + 'api/proforma/convertProFormaToInvoice',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { TransUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
                success: function (resp) {
                    if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                    window.location.href = resp.RedirectURL;
                }
            });
        });
    });

    // ── Duplicate ────────────────────────────────────────────
    $(document).on('click', '.duplicateProForma', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Duplicate Pro Forma?', html: num ? 'Create a copy of <strong>' + num + '</strong>?' : 'Duplicate this Pro Forma?',
            icon: 'question', showCancelButton: true,
            confirmButtonColor: '#7c3aed', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Duplicate', cancelButtonText: 'Cancel'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url    : global_services_url + 'api/proforma/duplicateProFormaInvoice',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { TransUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) || 1 },
                success: function (resp) {
                    if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                    Swal.fire({ icon: 'success', text: resp.Message, timer: 2000, showConfirmButton: false })
                        .then(function () { if (resp.EditURL) window.location.href = resp.EditURL; else getProFormaInvoicesDetails(); });
                }
            });
        });
    });

    // ── Delete ───────────────────────────────────────────────
    $(document).on('click', '.deleteProForma', function () {
        var uid = $(this).data('uid'), num = $(this).data('num') || '';
        Swal.fire({
            title: 'Delete Pro Forma?',
            html: num ? 'Delete <strong>' + num + '</strong>? This cannot be undone.' : 'This cannot be undone.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            ajaxLoading(1);
            $.ajax({
                url    : global_services_url + 'api/proforma/deleteProFormaInvoice',
                method : 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : _actionPostData({ TransUID: uid }),
                success: function (resp) {
                    ajaxLoading(0);
                    hideUIBlock();
                    if (resp.Error) { Swal.fire({ icon: 'error', text: resp.Message }); return; }
                    showToastNotification(resp.Message, 'success');
                    getProFormaInvoicesDetails();
                },
                error: function () { ajaxLoading(0); hideUIBlock(); Swal.fire({ icon: 'error', text: 'Request failed. Please try again.' }); }
            });
        });
    });

    // ── Create / Edit — inject returnTab + returnPage ──────────────────
    $(document).on('click', 'a[href="<?= site_url('proforma/create') ?>"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = global_base_url + 'proforma/create?' + params.toString();
    });
    $(document).on('click', 'a[href*="/proforma/"][href*="/edit"]', function (e) {
        e.preventDefault();
        var params = new URLSearchParams();
        params.set('returnTab', Filter.Status || 'All');
        if (PageNo > 1) params.set('returnPage', PageNo);
        window.location.href = $(this).attr('href') + '?' + params.toString();
    });

    // ── Checkbox / select-all wiring ─────────────────────────────────────
    basePageHeaderFunc(ModuleHeader, ModuleTable, ModuleRow);

    $(ModuleHeader).on('click', function () {
        _pfUpdateSelectAllBanner();
    });

    $(document).on('change', ModuleRow, function () {
        onClickOfCheckbox(this, ModuleTable, ModuleHeader, ModuleRow);
        _pfUpdateSelectAllBanner();
        MultipleDeleteOption();
    });

    $(document).on('click', '#pfSelectAllLink', function (e) {
        e.preventDefault();
        _pfSelectAllMode = true;
        _pfUpdateSelectAllBanner();
    });

    $(document).on('click', '#pfSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ModuleTable, ModuleRow);
        $(ModuleHeader).prop('checked', false).prop('indeterminate', false);
        _pfClearSelectAll();
        MultipleDeleteOption();
    });

    // ── Bulk delete ───────────────────────────────────────────────────────
    $('#btnDelete').on('click', function () {
        var count = _pfSelectAllMode ? _pfTotalRecords : SelectedUIDs.length;
        Swal.fire({
            title: 'Delete ' + count + ' proforma invoice' + (count === 1 ? '' : 's') + '?',
            text : 'This cannot be undone.',
            icon : 'warning', showCancelButton: true,
            confirmButtonText: 'Delete', confirmButtonColor: '#d33',
        }).then(function (r) {
            if (!r.isConfirmed) return;
            deleteMultipleProformaInvoices();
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

function _buildPFDetailHtml(resp) {
    window._pfLastPrintData = resp;
    return _buildTransDetailHtml(resp, {
        partyLabel  : 'Customer',
        typeIcon    : 'ph-file',
        typeColor   : '#7c3aed',
        typeBg      : '#ede9fe',
        hasPayments : false,
        validLabel  : 'Valid Until',
    });
}
</script>
