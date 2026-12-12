<?php defined('BASEPATH') or exit('No direct script access allowed');

$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => $PageTitle       ?? 'Inventory',
                    'pageDescription' => $PageDescription ?? '',
                ]); ?>
                <?php
                $stats    = $Stats ?? null;
                $cur      = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                                $showSno  = $JwtData->GenSettings->SerialNoDisplay == 1;

                $posCount   = (int)($stats->positiveCount  ?? 0);
                $posQty     = (float)($stats->positiveQty   ?? 0);
                $lowCount   = (int)($stats->lowStockCount  ?? 0);
                $lowQty     = (float)($stats->lowStockQty   ?? 0);
                $saleVal    = (float)($stats->saleValue     ?? 0);
                $purchVal   = (float)($stats->purchaseValue ?? 0);

                $categories = $Categories ?? [];

                function invFmt($val, $sym) {
                    return $sym . ' ' . smartDecimal((float)$val);
                }
                ?>

                <!-- ── Stats Strip (outside container; visibility via StatsDefaultOpen → apex-stats-strip) ── -->
                <div class="apex-stats-strip" id="invStatsSection">
                    <div class="apex-stat-item" style="cursor:default;pointer-events:none;--stat-color:#16a34a">
                        <div class="apex-stat-icon" style="background:#dcfce7"><i class="ph ph-check-circle" style="color:#16a34a"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Positive Stock</div>
                            <div class="apex-stat-bottom">
                                <span class="apex-stat-count" id="statPositiveCount"><?php echo number_format($posCount); ?> Items</span>
                                <span class="apex-stat-amount" id="statPositiveQty"><?php echo smartDecimal($posQty); ?> Qty</span>
                            </div>
                        </div>
                    </div>
                    <div class="apex-stat-item" style="cursor:default;pointer-events:none;--stat-color:#d97706">
                        <div class="apex-stat-icon" style="background:#fef3c7"><i class="ph ph-warning-circle" style="color:#d97706"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Low / Out of Stock</div>
                            <div class="apex-stat-bottom">
                                <span class="apex-stat-count" id="statLowCount"><?php echo number_format($lowCount); ?> Items</span>
                                <span class="apex-stat-amount" id="statLowQty"><?php echo smartDecimal($lowQty); ?> Qty</span>
                            </div>
                        </div>
                    </div>
                    <div class="apex-stat-item" style="cursor:default;pointer-events:none;--stat-color:#1d4ed8">
                        <div class="apex-stat-icon" style="background:#dbeafe"><i class="ph ph-trend-up" style="color:#1d4ed8"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Stock Value (Sale)</div>
                            <div class="apex-stat-bottom">
                                <span class="apex-stat-count" id="statSaleValue"><?php echo invFmt($saleVal, $cur); ?></span>
                                <span class="apex-stat-amount">at selling price</span>
                            </div>
                        </div>
                    </div>
                    <div class="apex-stat-item" style="cursor:default;pointer-events:none;--stat-color:#be185d">
                        <div class="apex-stat-icon" style="background:#fce7f3"><i class="ph ph-wallet" style="color:#be185d"></i></div>
                        <div class="apex-stat-body">
                            <div class="apex-stat-label">Stock Value (Purchase)</div>
                            <div class="apex-stat-bottom">
                                <span class="apex-stat-count" id="statPurchaseValue"><?php echo invFmt($purchVal, $cur); ?></span>
                                <span class="apex-stat-amount">at purchase price</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-xxl flex-grow-1 container-p-y">

                    <!-- ── Main Card ──────────────────────────────────────── -->
                    <div class="card">

                        <!-- Filter Row -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="invSearchInput" placeholder="Item name or part #...">
                            </div>
                            <a href="javascript:void(0);" id="invItemFilterBtn" class="apex-filter-btn" title="Filter by Item">
                                <i class="ph ph-package me-1" id="invItemFilterIcon"></i>Item
                            </a>
                            <a href="javascript:void(0);" id="invCategoryFilterBtn" class="apex-filter-btn" title="Filter by Category">
                                <i class="ph ph-squares-four me-1" id="invCatFilterIcon"></i>Category
                            </a>
                            <a href="javascript:void(0);" id="invStatusFilterBtn" class="apex-filter-btn" title="Filter by Status">
                                <i class="ph ph-arrows-left-right me-1" id="invStatusFilterIcon"></i>Status
                            </a>
                            <?php if (!empty($ShowUserFilter)): ?>
                            <a href="javascript:void(0);" id="invUpdatedByFilterBtn" class="apex-filter-btn" title="Filter by Updated By">
                                <i class="ph ph-user me-1" id="invUpdatedByFilterIcon"></i>Updated By
                            </a>
                            <?php endif; ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                            <div class="dropdown">
                                <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                        data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false"
                                        title="Export">
                                    <i class="ph ph-export me-1"></i>Export
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end r2k-export-menu" style="min-width:260px;font-size:var(--r2k-text-82);">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExport('Print')">
                                            <i class="ph ph-printer me-2 text-secondary"></i>Print Preview
                                            <small class="text-muted ms-1">(Preview before printing)</small>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExport('CSV')">
                                            <i class="ph ph-file me-2 text-success"></i>CSV
                                            <small class="text-muted ms-1">(Comma Separated, opens in any spreadsheet)</small>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExport('Excel')">
                                            <i class="ph ph-file-arrow-up me-2 text-success"></i>Excel
                                            <small class="text-muted ms-1">(Microsoft Excel .xlsx format)</small>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExport('Pdf')">
                                            <i class="ph ph-file-pdf me-2 text-danger"></i>PDF
                                            <small class="text-muted ms-1">(Fixed layout, best for sharing)</small>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <a href="<?= site_url('inventory/timeline') ?>" class="btn btn-sm btn-outline-primary"><i class="ph ph-clock-counter-clockwise me-1"></i>Timeline</a>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="invBulkStockOutBtn" style="display:none;"><i class="ph ph-minus-circle me-1"></i>Bulk Stock Out</button>
                            <button type="button" class="btn btn-sm btn-outline-success" id="invBulkStockInBtn" style="display:none;"><i class="ph ph-plus-circle me-1"></i>Bulk Stock In</button>
                        </div>

                        <!-- Tabs Row -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs gap-1" id="invStatusTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active inv-status-tab" data-status="" href="javascript:void(0);">
                                        All <span class="inv-tab-count trans-tab-count ms-1">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link inv-status-tab" data-status="Positive" href="javascript:void(0);">
                                        <i class="ph ph-check-circle me-1 text-success"></i>In Stock <span class="inv-tab-count trans-tab-count ms-1 d-none"></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link inv-status-tab" data-status="LowStock" href="javascript:void(0);">
                                        <i class="ph ph-warning-circle me-1 text-warning"></i>Low Stock <span class="inv-tab-count trans-tab-count ms-1 d-none"></span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link inv-status-tab" data-status="OutOfStock" href="javascript:void(0);">
                                        <i class="ph ph-x-circle me-1 text-danger"></i>Out of Stock <span class="inv-tab-count trans-tab-count ms-1 d-none"></span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover mb-0" id="invTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th class="<?php echo $showSno ? '' : 'd-none'; ?> table-serialno" style="width:44px">S.No</th>
                                        <th class="inv-sort-th cursor-pointer user-select-none text-nowrap" data-sort="ItemName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Item <i class="ph-arrows-down-up inv-sort-icon ms-1" data-col="ItemName"></i></th>
                                        <th class="inv-sort-th cursor-pointer user-select-none text-nowrap" data-sort="CategoryName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Category <i class="ph-arrows-down-up inv-sort-icon ms-1" data-col="CategoryName"></i></th>
                                        <th class="inv-sort-th cursor-pointer user-select-none text-nowrap" data-sort="Qty" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Qty <i class="ph-arrows-down-up inv-sort-icon ms-1" data-col="Qty"></i></th>
                                        <th class="text-nowrap">Status</th>
                                        <th class="inv-sort-th cursor-pointer user-select-none text-nowrap" data-sort="PurchasePrice" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Purchase Price <i class="ph-arrows-down-up inv-sort-icon ms-1" data-col="PurchasePrice"></i></th>
                                        <th class="inv-sort-th cursor-pointer user-select-none text-nowrap" data-sort="SellingPrice" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">Sale Price <i class="ph-arrows-down-up inv-sort-icon ms-1" data-col="SellingPrice"></i></th>
                                        <th style="white-space:nowrap;">Last Updated</th>
                                        <th style="width:130px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="invTableBody">
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <hr class="my-0">
                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center invPagination apex-pag-sticky r2k-pag-hidden" id="invPagination">
                        </div>

                    </div><!-- /card -->

                </div>
            </div>
            <?php $this->load->view('common/footer'); ?>
        </div>

    </div>
</div>

<!-- ── Category Filter Box ────────────────────────────────────────────────── -->
<div id="invCategoryFilterBox" class="card mp-filterbox trans-col-filterbox"
     data-trigger-id="invCategoryFilterBtn"
     data-filter-key="CategoryUID"
     data-chk-class="inv-category-checkbox"
     style="display:none;position:fixed;z-index:9999;width:250px;"></div>

<!-- ── Item Filter Box ─────────────────────────────────────────────────────── -->
<div id="invItemFilterBox" class="card mp-filterbox trans-col-filterbox"
     data-trigger-id="invItemFilterBtn"
     data-filter-key="ProductUID"
     data-chk-class="inv-item-checkbox"
     style="display:none;position:fixed;z-index:9999;width:260px;"></div>

<!-- ── Status Filter Box ──────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'invStatusFilterBox',
        'triggerId'  => 'invStatusFilterBtn',
        'title'      => 'Stock Status',
        'icon'       => 'ph ph-arrows-left-right',
        'filterKey'  => 'StockStatus',
        'checkClass' => 'inv-status-chk',
        'items'      => [
            ['value' => 'Positive',   'label' => 'In Stock'],
            ['value' => 'LowStock',   'label' => 'Low Stock'],
            ['value' => 'OutOfStock', 'label' => 'Out of Stock'],
        ],
    ],
]); ?>

<!-- ── Updated By Filter Box ──────────────────────────────────────────────── -->
<?php if (!empty($ShowUserFilter)): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'invUpdatedByFilterBox',
        'triggerId'  => 'invUpdatedByFilterBtn',
        'checkClass' => 'inv-updatedby-checkbox',
        'title'      => 'Updated By',
        'OrgUsers'   => $OrgUsers ?? [],
    ]
]); ?>
<?php endif; ?>

<!-- ── Modals ─────────────────────────────────────────────────────────────── -->
<?php
$this->load->view('inventory/partials/_stock_in_modal');
$this->load->view('inventory/partials/_stock_out_modal');
$this->load->view('inventory/partials/_timeline_modal');
?>

<!-- ── Description Modal ─────────────────────────────────────────────────── -->
<div class="modal fade" id="invDescModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-doc-icon" style="background:#fef9c3;">
                        <i class="ph ph-info modal-doc-icon-inner" style="color:#ca8a04;"></i>
                    </div>
                    <h6 class="modal-title mb-0" id="invDescModalTitle" style="font-size:var(--r2k-text-88);font-weight:600;"></h6>
                </div>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3 px-3" id="invDescModalBody" style="font-size:.84rem;line-height:1.65;color:#374151;max-height:340px;overflow-y:auto;"></div>
        </div>
    </div>
</div>

<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/common/productappend.js"></script>
<script src="/js/common/item_filter.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/core/time_ago.js"></script>
<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script src="/js/inventory/inventory.js"></script>

<script>
const InvCurrency   = <?php echo json_encode($cur); ?>;
const InvDecimals   = 2;
const InvShowSerial = <?php echo $showSno ? 'true' : 'false'; ?>;

// ── Status filter (TransColFilter) ───────────────────────────────────────────
var invStatusFilter = new TransColFilter({
    boxId       : 'invStatusFilterBox',
    triggerId   : 'invStatusFilterBtn',
    filterKey   : 'StockStatus',
    activeClass : 'has-filter',
    onApply     : function () {
        var vals = invStatusFilter.getState()['StockStatus'] || [];
        if (vals.length === 1) {
            _invFilter['StockStatus'] = vals[0];
        } else {
            delete _invFilter['StockStatus'];
        }
        invLoadPage(1);
    }
});

// ── Category filter (TransColFilter) ────────────────────────────────────────
var invCategoryColFilter = new TransColFilter({
    boxId        : 'invCategoryFilterBox',
    triggerId    : 'invCategoryFilterBtn',
    filterKey    : 'CategoryUID',
    onBeforeShow : function () {
        CategoryAppend.filterBox('#invCategoryFilterBox', _invCfbConfig, _invFilter.CategoryUID || []);
    }
});

// ── Item filter (TransColFilter) ──────────────────────────────────────────────
var invItemColFilter = new TransColFilter({
    boxId        : 'invItemFilterBox',
    triggerId    : 'invItemFilterBtn',
    filterKey    : 'ProductUID',
    onBeforeShow : function () {
        ItemFilter.filterBox('#invItemFilterBox', _invItemCfgConfig, _invFilter.ProductUID || []);
    }
});

<?php if (!empty($ShowUserFilter)): ?>
// ── Updated By filter (TransColFilter) ───────────────────────────────────────
var invUpdatedByFilter = new TransColFilter({
    boxId    : 'invUpdatedByFilterBox',
    triggerId: 'invUpdatedByFilterBtn',
    filterKey: 'UpdatedBy',
    onApply  : function() {
        var state = invUpdatedByFilter.getState();
        if (state.UpdatedBy && state.UpdatedBy.length) {
            _invFilter.UpdatedBy = state.UpdatedBy;
        } else {
            delete _invFilter.UpdatedBy;
        }
        invLoadPage(1);
    }
});
<?php endif; ?>

invLoadPage(1);
invRefreshStats();

// Stats are always visible on this page — remove toggle buttons
$(function () {
    $('#statsOpenToggle, #statsCloseToggle').remove();
    $('.apex-stats-outer').show();
});
</script>
