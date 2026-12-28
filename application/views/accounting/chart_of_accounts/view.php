<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <!-- ── Stats Strip ──────────────────────────────────────────── -->
                <div class="apex-stats-strip" data-no-toggle="1">
                    <a href="javascript:void(0);" class="apex-stat-item coa-type-filter active" data-type="All" style="--stat-color:#7c3aed">
                        <div class="apex-stat-icon" style="background:#ede9ff"><i class="ph ph-table" style="color:#7c3aed"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Total Accounts</div>
                            <div class="apex-stat-bottom"><span class="apex-stat-count coa-s-total">0</span></div>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="apex-stat-item coa-type-filter" data-type="Asset" style="--stat-color:#3b82f6">
                        <div class="apex-stat-icon" style="background:#eff6ff"><i class="ph ph-buildings" style="color:#3b82f6"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Assets</div>
                            <div class="apex-stat-bottom"><span class="apex-stat-count coa-s-asset">0</span></div>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="apex-stat-item coa-type-filter" data-type="Liability" style="--stat-color:#ef4444">
                        <div class="apex-stat-icon" style="background:#fef2f2"><i class="ph ph-minus-circle" style="color:#ef4444"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Liabilities</div>
                            <div class="apex-stat-bottom"><span class="apex-stat-count coa-s-liability">0</span></div>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="apex-stat-item coa-type-filter" data-type="Income" style="--stat-color:#10b981">
                        <div class="apex-stat-icon" style="background:#dcfce7"><i class="ph ph-trend-up" style="color:#10b981"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Income</div>
                            <div class="apex-stat-bottom"><span class="apex-stat-count coa-s-income">0</span></div>
                        </div>
                    </a>
                    <a href="javascript:void(0);" class="apex-stat-item coa-type-filter" data-type="Expense" style="--stat-color:#f59e0b">
                        <div class="apex-stat-icon" style="background:#fef3c7"><i class="ph ph-trend-down" style="color:#f59e0b"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Expenses</div>
                            <div class="apex-stat-bottom"><span class="apex-stat-count coa-s-expense">0</span></div>
                        </div>
                    </a>
                </div>

                <!-- Filter Row -->
                <div class="apex-filter-row">
                    <div class="r2k-search-wrap">
                        <i class="ph ph-magnifying-glass r2k-si"></i>
                        <input type="text" id="coaSearch" placeholder="Search code or name...">
                        <i class="ph ph-x r2k-clear d-none" id="coaSearchClear"></i>
                    </div>
                    <div class="apex-filter-spacer"></div>
                    <a href="javascript:void(0);" class="apex-filter-btn" id="coaRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                    <button class="btn btn-primary btn-sm" id="btnNewLedger"
                            data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'New Account'; ?>">
                        <i class="ph ph-plus me-1"></i><?php echo 'New'; ?>
                    </button>
                </div>

                <div class="container-xxl flex-grow-1">
                    <div class="card apex-main-card">

                        <!-- Tabs Row -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs" role="tablist" data-trans-path="/accounting/chartofaccounts">
                                <li class="nav-item"><a class="nav-link active coa-tab" data-type="All"      data-status="All"      data-url-tab="all"      href="javascript:void(0);">All      <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Asset"     data-status="Asset"    data-url-tab="asset"    href="javascript:void(0);">Asset    <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Liability" data-status="Liability" data-url-tab="liability" href="javascript:void(0);">Liability <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Income"    data-status="Income"   data-url-tab="income"   href="javascript:void(0);">Income   <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Expense"   data-status="Expense"  data-url-tab="expense"  href="javascript:void(0);">Expense  <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Customer"  data-status="Customer" data-url-tab="customer" href="javascript:void(0);">Customer <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Vendor"    data-status="Vendor"   data-url-tab="vendor"   href="javascript:void(0);">Vendor   <span class="trans-tab-count d-none"></span></a></li>
                                <li class="nav-item"><a class="nav-link coa-tab"        data-type="Bank"      data-status="Bank"     data-url-tab="bank"     href="javascript:void(0);">Bank/Cash <span class="trans-tab-count d-none"></span></a></li>
                            </ul>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover MainviewTable mb-0" id="coaTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:44px;">#</th>
                                        <th style="width:130px;">Code</th>
                                        <th>Account Name</th>
                                        <th style="width:110px;">Type</th>
                                        <th>Parent Account</th>
                                        <th class="text-end" style="width:140px;">Current Balance</th>
                                        <th class="text-center" style="width:90px;">Status</th>
                                        <th class="th-act text-center" style="width:80px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="coaTableBody">
                                </tbody>
                            </table>
                        </div>
                        <div class="apex-pag-sticky coaPagination r2k-pag-full-view" id="coaPagination"></div>

                    </div>
                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ── Ledger Modal ─────────────────────────────────────────────────────── -->
<div class="modal fade" id="ledgerModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="vtm-banner" style="--vtm-color:#7c3aed;--vtm-bg:#ede9ff;--vtm-icon-bg:rgba(124,58,237,.12);">
                <div class="vtm-banner-inner">
                    <div class="vtm-banner-left">
                        <div class="vtm-banner-icon"><i class="ph ph-table"></i></div>
                        <div>
                            <div class="vtm-doc-number" id="ledgerModalTitle">New Account</div>
                            <div class="vtm-doc-meta" id="ledgerModalMeta">Fill in the ledger account details</div>
                        </div>
                    </div>
                    <div class="vtm-banner-right">
                        <button type="button" class="vtm-close-btn" data-bs-dismiss="modal"><i class="ph ph-x"></i></button>
                    </div>
                </div>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="ledgerUID" value="0">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ledger Code <span class="text-danger">*</span></label>
                        <input type="text" id="ledgerCode" class="form-control" placeholder="e.g. ACC-001" maxlength="50">
                        <div class="form-text" id="ledgerCodeNote"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Account Type <span class="text-danger">*</span></label>
                        <select id="ledgerType" class="form-select">
                            <option value="">— Select Type —</option>
                            <option value="Asset">Asset</option>
                            <option value="Liability">Liability</option>
                            <option value="Income">Income</option>
                            <option value="Expense">Expense</option>
                            <option value="Customer">Customer</option>
                            <option value="Vendor">Vendor</option>
                            <option value="Employee">Employee</option>
                            <option value="Bank">Bank</option>
                            <option value="Cash">Cash</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Account Name <span class="text-danger">*</span></label>
                        <input type="text" id="ledgerName" class="form-control" placeholder="e.g. Sales Revenue" maxlength="255">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Parent Account</label>
                        <select id="parentLedgerUID" class="form-select">
                            <option value="">— None (top-level) —</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Opening Balance</label>
                        <input type="number" id="openingBalance" class="form-control" value="0" min="0" step="any">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Balance Type</label>
                        <select id="openingBalanceType" class="form-select">
                            <option value="Debit">Debit</option>
                            <option value="Credit">Credit</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnSaveLedger">
                    <span class="spinner-border spinner-border-sm me-1 d-none" id="ledgerSpinner"></span>
                    <i class="ph ph-floppy-disk me-1" id="ledgerIcon"></i>Save
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>
<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script>
/* global $, global_base_url, global_services_url, JwtData, RowLimit, ajaxLoading, CsrfName, CsrfToken, currencySymbol, decimalPlaces, showToastNotification, showAlertMessageSwal, t, Swal */
(function () {
    'use strict';

    var _currentPage = 1;
    var _filter      = {};

    var _typeBadge = {
        Asset: 'bg-label-primary', Liability: 'bg-label-danger', Income: 'bg-label-success',
        Expense: 'bg-label-warning', Customer: 'bg-label-info', Vendor: 'bg-label-secondary',
        Employee: 'bg-label-secondary', Bank: 'bg-label-primary', Cash: 'bg-label-success'
    };

    /**
     * Builds table row HTML from raw ledger data.
     * @param {Array}  rows   - Array of ledger row objects from NestJS
     * @param {number} offset - Serial number offset
     * @returns {string} HTML string for tbody
     */
    function _buildRows(rows, offset) {
        if (!rows || !rows.length) {
            return '<tr class="r2k-empty-row"><td colspan="8">' +
                '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
                '<div class="r2k-empty-icon icon-info"><i class="ph ph-tree-structure"></i></div>' +
                '<div class="r2k-empty-title">No accounts yet</div>' +
                '<div class="r2k-empty-sub">Set up your chart of accounts to organise your financial reporting structure.</div>' +
                '<button class="btn btn-primary px-4" onclick="$(\'#btnNewLedger\').click()">' +
                '<i class="ph ph-plus me-1"></i> Create Account</button>' +
                '</div></div></td></tr>';
        }
        var html = '';
        $.each(rows, function (i, row) {
            var sn      = offset + i + 1;
            var uid     = row.LedgerUID || 0;
            var badge   = _typeBadge[row.LedgerType] || 'bg-label-secondary';
            var balCls  = (row.CurrentBalanceType || 'Debit') === 'Debit' ? 'text-success' : 'text-danger';
            var active  = parseInt(row.IsActive) !== 0;
            var isSys   = (row.LedgerCode || '').indexOf('SYS-') === 0;
            var cur     = (typeof currencySymbol !== 'undefined') ? currencySymbol : '₹';
            var bal     = parseFloat(row.CurrentBalance || 0).toFixed((typeof decimalPlaces !== 'undefined') ? parseInt(decimalPlaces, 10) : 2);

            html += '<tr data-uid="' + uid + '" data-code="' + _esc(row.LedgerCode) + '"' +
                ' data-name="' + _esc(row.LedgerName) + '" data-type="' + _esc(row.LedgerType) + '"' +
                ' data-parent="' + (row.ParentLedgerUID || 0) + '"' +
                ' data-opening="' + (parseFloat(row.OpeningBalance) || 0) + '"' +
                ' data-openingtype="' + _esc(row.OpeningBalanceType || 'Debit') + '">';
            html += '<td class="text-muted" style="font-size:var(--r2k-text-78);">' + sn + '</td>';
            html += '<td><code style="font-size:var(--r2k-text-78);color:#7c3aed;">' + _esc(row.LedgerCode || '') + '</code>';
            if (isSys) html += '<span class="badge bg-label-secondary ms-1" style="font-size:.62rem;">System</span>';
            html += '</td>';
            html += '<td><div class="fw-semibold" style="font-size:.84rem;">' + _esc(row.LedgerName || '') + '</div>';
            if (row.ParentLedgerName) html += '<div class="text-muted" style="font-size:var(--r2k-text-sm);"><i class="ph ph-arrow-bend-down-right me-1"></i>' + _esc(row.ParentLedgerName) + '</div>';
            html += '</td>';
            html += '<td><span class="badge ' + badge + '" style="font-size:var(--r2k-text-sm);">' + _esc(row.LedgerType || '') + '</span></td>';
            html += '<td class="text-muted" style="font-size:var(--r2k-text-md);">' + _esc(row.ParentLedgerName || '—') + '</td>';
            html += '<td class="text-end fw-semibold ' + balCls + '" style="font-size:.84rem;">' + cur + ' ' + bal +
                '<div class="text-muted" style="font-size:var(--r2k-text-xs);font-weight:400;">' + _esc(row.CurrentBalanceType || 'Debit') + '</div></td>';
            html += '<td class="text-center"><span class="badge ' + (active ? 'bg-label-success' : 'bg-label-danger') + '" style="font-size:var(--r2k-text-70);">' + (active ? 'Active' : 'Inactive') + '</span></td>';
            html += '<td class="text-center"><div class="d-flex align-items-center justify-content-center gap-1">';
            if (!isSys) {
                html += '<button class="btn btn-icon btn-sm text-warning coa-edit-btn" title="Edit"><i class="ph ph-note-pencil"></i></button>';
                html += '<div class="dropdown"><button class="trans-actions-btn" type="button" data-bs-toggle="dropdown"><i class="ph ph-dots-three-vertical fs-5"></i></button>';
                html += '<ul class="dropdown-menu dropdown-menu-end shadow-sm r2k-action-menu" style="font-size:var(--r2k-text-82);min-width:160px;">';
                html += '<li><button class="dropdown-item coa-toggle-btn" data-uid="' + uid + '" data-newstatus="' + (active ? 0 : 1) + '">';
                if (active) html += '<i class="ph ph-x-circle me-2 text-warning"></i>Deactivate';
                else html += '<i class="ph ph-check-circle me-2 text-success"></i>Activate';
                html += '</button></li><li><hr class="dropdown-divider my-1"></li>';
                html += '<li><button class="dropdown-item text-danger coa-delete-btn" data-uid="' + uid + '"><i class="ph ph-trash me-2"></i>Delete</button></li>';
                html += '</ul></div>';
            } else {
                html += '<span class="text-muted" style="font-size:var(--r2k-text-75);">—</span>';
            }
            html += '</div></td></tr>';
        });
        return html;
    }

    /**
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) {
        return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    /**
     * Updates stat strip counts and tab badge counts.
     * @param {object} s          - Stats object from NestJS (has Asset/Liability/Income/Expense counts)
     * @param {number} activeCount - TotalCount from the current filtered _load() response
     * @returns {void}
     */
    function _updateStats(s, activeCount) {
        if (s) {
            $('.coa-s-total').text(s.TotalCount        || 0);
            $('.coa-s-asset').text(s.AssetCount        || 0);
            $('.coa-s-liability').text(s.LiabilityCount || 0);
            $('.coa-s-income').text(s.IncomeCount      || 0);
            $('.coa-s-expense').text(s.ExpenseCount    || 0);
        }

        /* Stats object only carries counts for the top-strip types (All/Asset/Liability/Income/Expense).
           Customer, Vendor and Bank/Cash have no strip card, so their counts come from
           the filtered TotalCount returned by _load() — stored in activeCount. */
        var tabCounts = {
            All:       s ? (s.TotalCount        || 0) : 0,
            Asset:     s ? (s.AssetCount        || 0) : 0,
            Liability: s ? (s.LiabilityCount    || 0) : 0,
            Income:    s ? (s.IncomeCount       || 0) : 0,
            Expense:   s ? (s.ExpenseCount      || 0) : 0,
        };

        /* For the active tab, always use the actual query TotalCount */
        var activeType = $('.coa-tab.active').data('type') || 'All';
        tabCounts[activeType] = activeCount || 0;

        $('.coa-tab').each(function () {
            var $a     = $(this);
            var type   = $a.data('type');
            var count  = tabCounts[type];
            var $badge = $a.find('.trans-tab-count');
            if ($a.hasClass('active') && count > 0) {
                $badge.text(count).removeClass('d-none');
            } else {
                $badge.addClass('d-none');
            }
        });
    }

    /**
     * @returns {void}
     */
    function _loadParentLedgers() {
        $.ajax({
            url:      global_services_url + 'api/accounting/getChartOfAccountsPageData',
            method:   'GET',
            data:     { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            dataType: 'json',
            success:  function (r) {
                if (r.Error || !r.Data) return;
                var $sel = $('#parentLedgerUID');
                $sel.find('option:not([value=""])').remove();
                $.each(r.Data || [], function (i, p) {
                    $sel.append($('<option>').val(parseInt(p.LedgerUID, 10)).text(p.LedgerName + ' (' + p.LedgerType + ')'));
                });
            },
        });
    }

    /**
     * @param {number} page
     * @returns {void}
     */
    function _load(page) {
        _currentPage = Math.max(1, page || 1);
        ajaxLoading(0);
        $.ajax({
            url:      global_services_url + 'api/accounting/getChartOfAccountsPage/' + _currentPage,
            method:   'GET',
            data:     { orgId: parseInt(JwtData.Org.OrgUID, 10), RowLimit: RowLimit, Filter: JSON.stringify(_filter) },
            dataType: 'json',
            success:  function (r) {
                if (r.Error) { showToastNotification(r.Message || 'Failed to load.', 'error'); return; }
                var offset = (_currentPage - 1) * RowLimit;
                $('#coaTableBody').html(_buildRows(r.Data || [], offset));
                $('.coaPagination').html(generatePagination(r.TotalCount || 0, _currentPage, RowLimit));
                _updateStats(r.Stats || null, r.TotalCount || 0);
                /* Feed the shared floating pagination immediately (same hook as Customers) */
                if (window._r2kSyncFloatingPagination) window._r2kSyncFloatingPagination();
            },
            error:    function () { showToastNotification('Failed to load accounts.', 'error'); },
            complete: function () { ajaxLoading(0); },
        });
    }

    // Initial load
    $(function () { _load(1); _loadParentLedgers(); });

    // Stat strip + tabs
    $(document).on('click', '.coa-type-filter', function () {
        $('.coa-type-filter').removeClass('active');
        $(this).addClass('active');
        var t = $(this).data('type');
        $('.coa-tab').removeClass('active');
        $('.coa-tab[data-type="' + t + '"]').addClass('active');
        if (t === 'All') delete _filter.LedgerType; else _filter.LedgerType = t;
        _pushTabUrl(t, $.trim($('#coaSearch').val()));
        _load(1);
    });
    $(document).on('click', '.coa-tab', function (e) {
        e.preventDefault();
        $('.coa-tab').removeClass('active');
        $(this).addClass('active');
        var t = $(this).data('type');
        $('.coa-type-filter').removeClass('active');
        $('.coa-type-filter[data-type="' + t + '"]').addClass('active');
        if (t === 'All') delete _filter.LedgerType;
        else if (t === 'Bank') _filter.LedgerType = 'Bank';
        else _filter.LedgerType = t;
        _pushTabUrl(t, $.trim($('#coaSearch').val()));
        _load(1);
    });

    // Search
    var _st;
    $('#coaSearch').on('input', function () {
        clearTimeout(_st);
        var v = $.trim($(this).val());
        $('#coaSearchClear').toggleClass('d-none', !v);
        if (v) _filter.SearchAllData = v; else delete _filter.SearchAllData;
        var activeType = $('.coa-tab.active').data('type') || 'All';
        _pushTabUrl(activeType, v);
        _st = setTimeout(function () { _load(1); }, 400);
    });
    $('#coaSearchClear').on('click', function () { $('#coaSearch').val('').trigger('input'); });
    $('#coaRefresh').on('click', function () { _load(_currentPage); });

    // Pagination
    $(document).on('click', '.coaPagination .r2k-pag-btn:not(.disabled)', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'), 10); if (pg && pg !== _currentPage) _load(pg);
    });

    // ── New Account modal ────────────────────────────────────────────────────
    $('#btnNewLedger').on('click', function () {
        $('#ledgerUID').val(0);
        $('#ledgerCode').val('').prop('readonly', false);
        $('#ledgerCodeNote').text('');
        $('#ledgerName').val('');
        $('#ledgerType').val('');
        $('#parentLedgerUID').val('');
        $('#openingBalance').val('0');
        $('#openingBalanceType').val('Debit');
        $('#ledgerModalTitle').text('New Account');
        $('#ledgerModalMeta').text('Fill in the ledger account details');
        $('#ledgerModal').modal('show');
    });

    // ── Edit ─────────────────────────────────────────────────────────────────
    $(document).on('click', '.coa-edit-btn', function () {
        var $r = $(this).closest('tr');
        $('#ledgerUID').val($r.data('uid'));
        $('#ledgerCode').val($r.data('code')).prop('readonly', true);
        $('#ledgerCodeNote').text('Code cannot be changed after creation.');
        $('#ledgerName').val($r.data('name'));
        $('#ledgerType').val($r.data('type'));
        $('#parentLedgerUID').val($r.data('parent') || '');
        $('#openingBalance').val($r.data('opening') || 0);
        $('#openingBalanceType').val($r.data('openingtype') || 'Debit');
        $('#ledgerModalTitle').text('Edit Account');
        $('#ledgerModalMeta').text('Update ledger account details');
        $('#ledgerModal').modal('show');
    });

    // ── Save ─────────────────────────────────────────────────────────────────
    $('#btnSaveLedger').on('click', function () {
        var code = $.trim($('#ledgerCode').val());
        var name = $.trim($('#ledgerName').val());
        var type = $('#ledgerType').val();
        var uid  = parseInt($('#ledgerUID').val()) || 0;
        if (!name) { showToastNotification('Account name is required.', 'warning'); return; }
        if (!type) { showToastNotification('Account type is required.', 'warning'); return; }
        if (!uid && !code) { showToastNotification('Ledger code is required.', 'warning'); return; }

        var $btn = $(this).prop('disabled', true);
        $('#ledgerSpinner').removeClass('d-none'); $('#ledgerIcon').addClass('d-none');

        $.ajax({
            url:      global_services_url + 'api/accounting/saveLedger',
            method:   'POST',
            data:     {
                orgId:              parseInt(JwtData.Org.OrgUID, 10),
                userId:             parseInt(JwtData.User.UserUID, 10),
                LedgerUID:          uid,
                LedgerCode:         code,
                LedgerName:         name,
                LedgerType:         type,
                ParentLedgerUID:    $('#parentLedgerUID').val() || 0,
                OpeningBalance:     $('#openingBalance').val() || 0,
                OpeningBalanceType: $('#openingBalanceType').val(),
            },
            dataType: 'json',
            success: function (r) {
                $btn.prop('disabled', false);
                $('#ledgerSpinner').addClass('d-none'); $('#ledgerIcon').removeClass('d-none');
                if (!r.Error) {
                    $('#ledgerModal').modal('hide');
                    _load(1);
                    showToastNotification(r.Message, 'success');
                } else {
                    showToastNotification(r.Message, 'error');
                }
            },
            error: function () {
                $btn.prop('disabled', false);
                $('#ledgerSpinner').addClass('d-none'); $('#ledgerIcon').removeClass('d-none');
                showToastNotification('Request failed.', 'error');
            }
        });
    });

    // ── Toggle Status ─────────────────────────────────────────────────────────
    $(document).on('click', '.coa-toggle-btn', function () {
        var uid = $(this).data('uid'), status = parseInt($(this).data('newstatus'));
        var label = status ? 'Activate' : 'Deactivate';
        Swal.fire({ title: label + ' this account?', icon: 'question', showCancelButton: true,
            confirmButtonColor: status ? '#10b981' : '#f59e0b', confirmButtonText: 'Yes, ' + label })
        .then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url:      global_services_url + 'api/accounting/toggleLedgerStatus',
                method:   'POST',
                data:     { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), LedgerUID: uid, IsActive: status },
                dataType: 'json',
                success:  function (r) {
                    if (!r.Error) { _load(_currentPage); showToastNotification(r.Message, 'success'); }
                    else showToastNotification(r.Message, 'error');
                }
            });
        });
    });

    // ── Delete ────────────────────────────────────────────────────────────────
    $(document).on('click', '.coa-delete-btn', function () {
        var uid = $(this).data('uid');
        Swal.fire({ title: 'Delete this account?', text: 'Cannot delete accounts with journal entries.',
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Yes, delete' })
        .then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url:      global_services_url + 'api/accounting/deleteLedger',
                method:   'POST',
                data:     { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), LedgerUID: uid },
                dataType: 'json',
                success:  function (r) {
                    if (!r.Error) { _load(_currentPage); showToastNotification(r.Message, 'success'); }
                    else showToastNotification(r.Message, 'error');
                }
            });
        });
    });

}());
</script>
