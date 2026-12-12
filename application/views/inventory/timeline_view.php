<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal basic-form-page transactionPage layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => $PageTitle,
                    'pageDescription' => $PageDescription ?? '',
                ]); ?>
                <div class="container-xxl flex-grow-1">

                    <?php
                        $cur           = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                        $dec           = (int)($JwtData->GenSettings->DecimalPoints ?? 2);
                        $defaultFilter = $DefaultFilter ?? ['DateFrom' => date('Y-m-01'), 'DateTo' => date('Y-m-t')];
                        $categories    = $Categories ?? [];
                    ?>

                    <!-- ── Main Card ──────────────────────────────────────── -->
                    <div class="card">

                        <!-- ── Action Row: filter buttons left, actions right ── -->
                        <div class="apex-filter-row">
                            <button type="button" id="tlItemFilterBtn" class="apex-filter-btn">
                                <i class="ph ph-package me-1"></i>Items
                            </button>
                            <button type="button" id="tlSourceFilterBtn" class="apex-filter-btn">
                                <i class="ph ph-arrows-left-right me-1"></i>Source
                            </button>
                            <button type="button" id="tlCategoryFilterBtn" class="apex-filter-btn">
                                <i class="ph ph-squares-four me-1"></i>Category
                            </button>
                            <select id="tlMovementFilter" class="form-select form-select-sm tl-movement-select">
                                <option value="">All Movements</option>
                                <option value="IN">Stock In only</option>
                                <option value="OUT">Stock Out only</option>
                            </select>
                            <?php $this->load->view('common/transactions/date_filter_btn'); ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"
                                        data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false"
                                        title="Export">
                                    <i class="ph ph-export me-1"></i>Export
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end r2k-export-menu" style="min-width:260px;font-size:var(--r2k-text-82);">
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExportTimeline('Print')">
                                            <i class="ph ph-printer me-2 text-secondary"></i>Print Preview
                                            <small class="text-muted ms-1">(Preview before printing)</small>
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExportTimeline('CSV')">
                                            <i class="ph ph-file me-2 text-success"></i>CSV
                                            <small class="text-muted ms-1">(Comma Separated, opens in any spreadsheet)</small>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExportTimeline('Excel')">
                                            <i class="ph ph-file-arrow-up me-2 text-success"></i>Excel
                                            <small class="text-muted ms-1">(Microsoft Excel .xlsx format)</small>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="invExportTimeline('Pdf')">
                                            <i class="ph ph-file-pdf me-2 text-danger"></i>PDF
                                            <small class="text-muted ms-1">(Fixed layout, best for sharing)</small>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <a href="<?= site_url('inventory') ?>" class="btn btn-sm btn-outline-secondary">
                                <i class="ph ph-arrow-left me-1"></i>Inventory
                            </a>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table table-hover mb-0" id="tlTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="white-space:nowrap;">
                                            <span class="tl-sortable" data-sort="ItemName" style="cursor:pointer;">Item <i class="ph-arrows-down-up tl-sort-icon" style="font-size:var(--r2k-text-md);opacity:.5;"></i></span>
                                        </th>
                                        <th style="text-align:right;white-space:nowrap;">Stock In</th>
                                        <th style="text-align:right;white-space:nowrap;">Stock Out</th>
                                        <th style="text-align:right;white-space:nowrap;">
                                            <span class="tl-sortable" data-sort="Price" style="cursor:pointer;">Price <i class="ph-arrows-down-up tl-sort-icon" style="font-size:var(--r2k-text-md);opacity:.5;"></i></span>
                                        </th>
                                        <th style="white-space:nowrap;">Source</th>
                                        <th style="white-space:nowrap;">
                                            <span class="tl-sortable" data-sort="Category" style="cursor:pointer;">Category <i class="ph-arrows-down-up tl-sort-icon" style="font-size:var(--r2k-text-md);opacity:.5;"></i></span>
                                        </th>
                                        <th style="min-width:140px;">Remarks</th>
                                        <th style="white-space:nowrap;">Date / Updated By</th>
                                        <th style="width:80px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tlTableBody">
                                </tbody>
                            </table>
                        </div>

                        <hr class="my-0">
                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center tlPagination apex-pag-sticky r2k-pag-hidden" id="tlPagination">
                        </div>

                    </div><!-- /card -->

                </div>
            </div>
            <?php $this->load->view('common/footer'); ?>
        </div>

    </div>
</div>

<!-- ── Item Filter Box (dynamic — populated from Upstash cache via JS) ──────────── -->
<div id="tlItemFilterBox"
     class="card mp-filterbox trans-col-filterbox"
     data-trigger-id="tlItemFilterBtn"
     data-chk-class="tl-item-chk"
     style="z-index:9999;display:none;position:fixed;width:280px;">
    <div class="catg-filter-header">
        <span class="catg-filter-title"><i class="ph ph-package me-1"></i>Items</span>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="catg-filter-close-btn tcf-close-btn" title="Close">&times;</button>
        </div>
    </div>
    <div class="catg-filter-search-wrap">
        <div class="catg-search-inner">
            <input type="text" class="form-control form-control-sm tcf-search-input" placeholder="Search items...">
            <button type="button" class="catg-search-clear" title="Clear" style="display:none;">
                <i class="ph ph-x"></i>
            </button>
        </div>
    </div>
    <div class="catg-select-all-wrap">
        <input type="checkbox" class="form-check-input tcf-select-all" id="tlItemFilterBoxSelectAll">
        <label class="small fw-semibold mb-0" for="tlItemFilterBoxSelectAll">Select All</label>
    </div>
    <div class="catg-list" style="max-height:220px;overflow-y:auto;" id="tlItemList">
        <div class="text-center py-3 text-muted" style="font-size:var(--r2k-text-md);">Loading items…</div>
    </div>
    <div class="catg-filter-footer">
        <button type="button" class="btn btn-primary btn-sm tcf-apply-btn">
            <i class="ph ph-check me-1"></i>Apply
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm tcf-reset-btn">
            <i class="ph ph-arrow-counter-clockwise me-1"></i>Reset
        </button>
    </div>
</div>

<!-- ── Source Filter Box ──────────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'tlSourceFilterBox',
        'triggerId'  => 'tlSourceFilterBtn',
        'title'      => 'Source',
        'icon'       => 'ph ph-arrows-left-right',
        'filterKey'  => 'ModuleUID',
        'checkClass' => 'tl-src-chk',
        'items'      => [
            ['value' => '103', 'label' => 'Invoice'],
            ['value' => '105', 'label' => 'Purchase'],
            ['value' => '106', 'label' => 'Sales Return'],
            ['value' => '107', 'label' => 'Credit Note'],
            ['value' => '108', 'label' => 'Purchase Return'],
            ['value' => '118', 'label' => 'Manual Adj.'],
        ],
    ],
]); ?>

<!-- ── Category Filter Box ───────────────────────────────────────────────────── -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'tlCategoryFilterBox',
        'triggerId'  => 'tlCategoryFilterBtn',
        'title'      => 'Category',
        'icon'       => 'ph ph-squares-four',
        'filterKey'  => 'CategoryUID',
        'checkClass' => 'tl-cat-chk',
        'items'      => array_map(function($cat) {
            return ['value' => (string)$cat->CategoryUID, 'label' => $cat->CategoryName];
        }, $categories),
    ],
]); ?>

<!-- ── Edit Inventory Remarks Modal ──────────────────────────────────────────── -->
<div class="modal fade" id="tlEditAdjModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top" style="max-width:480px;">
        <div class="modal-content" style="overflow:hidden;">
            <div class="vtm-banner" style="--vtm-color:#0284c7;--vtm-bg:#e0f2fe;--vtm-icon-bg:rgba(2,132,199,.13);">
                <div class="vtm-banner-inner">
                    <div class="vtm-banner-left">
                        <div class="vtm-banner-icon">
                            <i class="ph ph-note-pencil"></i>
                        </div>
                        <div>
                            <div class="vtm-doc-number">Edit Inventory</div>
                            <div class="vtm-doc-meta" id="tlEditAdjProductName"></div>
                        </div>
                    </div>
                    <div class="vtm-banner-right">
                        <button type="button" class="btn btn-primary btn-sm" id="tlEditAdjSaveBtn">
                            <i class="ph ph-floppy-disk me-1"></i>Save Changes
                        </button>
                        <button type="button" class="vtm-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-body px-4 pt-3 pb-4">
                <input type="hidden" id="tlEditLedgerUID">
                <div class="mb-3">
                    <label class="form-label fw-medium" style="font-size:var(--r2k-text-85);">Quantity</label>
                    <input type="text" class="form-control" id="tlEditAdjQtyDisplay" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-medium" style="font-size:var(--r2k-text-85);">Remarks</label>
                    <textarea class="form-control" id="tlEditAdjNotes" rows="2"
                              placeholder="Optional remarks" style="resize:none;"></textarea>
                </div>
                <div class="mb-1">
                    <label class="form-label fw-medium" style="font-size:var(--r2k-text-85);">Record Time</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="tlEditAdjDateDisplay" disabled>
                        <span class="input-group-text"><i class="ph ph-calendar-blank"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Shared transaction view modal ─────────────────────────────────────────── -->
<?php $this->load->view('common/transactions/print_modals'); ?>

<script src="/js/common/pagecheckbox.js"></script>
<script src="/js/core/col_filter.js"></script>
<script src="/js/core/viewmodal.js"></script>
<script src="/js/common/datefilter.js"></script>
<script src="/js/core/time_ago.js"></script>
<script src="/js/inventory/inventory.js"></script>
<script src="/js/inventory/inventory_timeline.js"></script>

<script>
var TlCurrency        = <?php echo json_encode($cur); ?>;
var TlDecimals        = <?php echo (int)$dec; ?>;
var TlDefaultDateFrom = <?php echo json_encode($defaultFilter['DateFrom']); ?>;
var TlDefaultDateTo   = <?php echo json_encode($defaultFilter['DateTo']); ?>;
var r2kSavedDateRange = '<?php echo addslashes($SavedDateRange ?? 'this_month'); ?>';
var r2kSavedDateLabel = '<?php echo addslashes($SavedDateLabel ?? 'This Month'); ?>';
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>

<script>
var tlItemFilter = new TransColFilter({
    boxId: 'tlItemFilterBox', triggerId: 'tlItemFilterBtn',
    filterKey: 'ProductUID', activeClass: 'has-filter',
    onApply: function () {
        var vals = tlItemFilter.getState()['ProductUID'] || [];
        if (vals.length) _tlFilter['ProductUID'] = vals.map(Number);
        else delete _tlFilter['ProductUID'];
        tlLoadPage(1);
    }
});

var tlSourceFilter = new TransColFilter({
    boxId: 'tlSourceFilterBox', triggerId: 'tlSourceFilterBtn',
    filterKey: 'ModuleUID', activeClass: 'has-filter',
    onApply: function () {
        var vals = tlSourceFilter.getState()['ModuleUID'] || [];
        if (vals.length) _tlFilter['ModuleUID'] = vals.map(Number);
        else delete _tlFilter['ModuleUID'];
        tlLoadPage(1);
    }
});

var tlCategoryFilter = new TransColFilter({
    boxId: 'tlCategoryFilterBox', triggerId: 'tlCategoryFilterBtn',
    filterKey: 'CategoryUID', activeClass: 'has-filter',
    onApply: function () {
        var vals = tlCategoryFilter.getState()['CategoryUID'] || [];
        if (vals.length) _tlFilter['CategoryUID'] = vals.map(Number);
        else delete _tlFilter['CategoryUID'];
        tlLoadPage(1);
    }
});
</script>
