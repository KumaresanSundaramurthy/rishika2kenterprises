<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php $this->load->view('common/header'); ?>
<link rel="stylesheet" href="<?php echo _assetV('/assets/css/mobile-responsive.css'); ?>">

<!-- Layout wrapper -->
<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <!-- Layout container -->
        <div class="layout-page">

            <!-- Content wrapper -->
            <div class="content-wrapper apex-content products-page">
                <?php $this->load->view('common/apex/page_header'); ?>

                <?php
                $cur = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
                ?>

                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap<?php echo !empty($InitSearch) ? ' is-expanded r2k-search-active' : ''; ?>">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <?php
                                $searchPlaceholderMap = ['item' => 'Search items...', 'group' => 'Search groups...', 'pricelist' => 'Search price lists...', 'category' => 'Search categories...', 'brand' => 'Search brands...', 'size' => 'Search sizes...'];
                                $searchPlaceholder = $searchPlaceholderMap[$ActiveTabData] ?? 'Search items...';
                                ?>
                                <input type="text" class="SearchDetails" id="SearchDetails" placeholder="<?php echo $searchPlaceholder; ?>" value="<?php echo htmlspecialchars($InitSearch ?? ''); ?>">
                                <i class="ph ph-x r2k-clear<?php echo !empty($InitSearch) ? '' : ' d-none'; ?>" id="clearSearch"></i>
                            </div>
                            <a href="javascript:void(0);" id="productTypeFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'item' ? '' : 'd-none'; ?>" title="Filter by Product Type"><i class="ph ph-cube me-1"></i>Type</a>
                            <a href="javascript:void(0);" id="statusFilter" class="apex-filter-btn <?php echo ($ActiveTabData == 'item' || $ActiveTabData == 'group') ? '' : 'd-none'; ?>" title="Filter by Status"><i class="ph ph-arrows-left-right me-1"></i>Status</a>
                            <a href="javascript:void(0);" id="taxFilter" class="apex-filter-btn <?php echo ($ActiveTabData == 'item' || $ActiveTabData == 'group') ? '' : 'd-none'; ?>" title="Filter by Tax"><i class="ph ph-receipt me-1"></i>Tax</a>
                            <a href="javascript:void(0);" id="categoryFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'item' ? '' : 'd-none'; ?>" title="Filter by Category"><i class="ph ph-stack me-1"></i>Category</a>
                            <a href="javascript:void(0);" id="plStatusFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'pricelist' ? '' : 'd-none'; ?>" title="Filter by Status"><i class="ph ph-arrows-left-right me-1"></i>Status</a>
                            <a href="javascript:void(0);" id="plAssignedToFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'pricelist' ? '' : 'd-none'; ?>" title="Filter by Assigned To"><i class="ph ph-users me-1"></i>Assigned To</a>
                            <a href="javascript:void(0);" id="plScopeFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'pricelist' ? '' : 'd-none'; ?>" title="Filter by Scope"><i class="ph ph-list-bullets me-1"></i>Scope</a>
                            <a href="javascript:void(0);" id="productCatgFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'category' ? '' : 'd-none'; ?>" title="Filter by Product"><i class="ph ph-package me-1"></i>Product</a>
                            <a href="javascript:void(0);" id="brandProductFilter" class="apex-filter-btn <?php echo $ActiveTabData == 'brand' ? '' : 'd-none'; ?>" title="Filter by Product"><i class="ph ph-package me-1"></i>Product</a>
                            <?php if (is_array($OrgUsers) && count($OrgUsers) > 1): ?>
                            <a href="javascript:void(0);" id="lastUpdatedFilter" class="apex-filter-btn" title="Filter by Last Updated"><i class="ph ph-user me-1"></i>Last Updated</a>
                            <?php endif; ?>
                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Page Refresh'; ?>"><i class="ph ph-arrows-clockwise"></i></a>
                            <a href="javascript:void(0);" class="apex-filter-btn <?php echo ($ActiveTabData == 'item' || $ActiveTabData == 'group') ? '' : 'd-none'; ?>" id="btnSyncProductsCache" title="Sync Items Cache"><i class="ph ph-cloud-arrow-up"></i></a>
                            <a href="javascript:void(0);" class="apex-filter-btn <?php echo $ActiveTabData == 'category' ? '' : 'd-none'; ?>" id="btnSyncCategoriesCache" title="Sync Categories Cache"><i class="ph ph-cloud-arrow-up"></i></a>
                            <a href="javascript:void(0);" class="apex-filter-btn <?php echo $ActiveTabData == 'pricelist' ? '' : 'd-none'; ?>" id="btnSyncPriceListCache" title="Sync Price List Cache"><i class="ph ph-cloud-arrow-up"></i></a>
                            <a href="javascript:void(0);" class="apex-filter-btn <?php echo $ActiveTabData == 'brand' ? '' : 'd-none'; ?>" id="btnSyncBrandsCache" title="Sync Brands Cache"><i class="ph ph-cloud-arrow-up"></i></a>
                            <a href="javascript:void(0);" class="apex-filter-btn <?php echo $ActiveTabData == 'size' ? '' : 'd-none'; ?>" id="btnSyncSizesCache" title="Sync Sizes Cache"><i class="ph ph-cloud-arrow-up"></i></a>
                            <?php if (($RoleModuleActions['delete'] ?? 1) != 0): ?>
                            <div class="btn-group d-none" id="ActionsDD-Div">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="<?php echo 'Actions'; ?>">
                                    <i class="ph ph-dots-three-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end r2k-export-menu r2k-actions-menu" aria-labelledby="actionsDropdown">
                                    <li class="d-none" id="DeleteOption">
                                        <a class="dropdown-item text-danger" href="javascript:void(0);" id="btnDelete"><i class="ph ph-trash me-2"></i><?php echo 'Delete'; ?></a>
                                    </li>
                                </ul>
                            </div>
                            <?php endif; ?>
                            <?php if (($RoleModuleActions['export'] ?? 1) != 0): ?>
                            <?php $this->load->view('common/partials/export_btn'); ?>
                            <?php endif; ?>
                            <?php if (($RoleModuleActions['create'] ?? 1) != 0): ?>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm addItem <?php echo $ActiveTabData == 'item' ? '' : 'd-none'; ?>" id="NewItem" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Item'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <?php endif; ?>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm <?php echo $ActiveTabData == 'group' ? '' : 'd-none'; ?>" id="NewComboItem" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Group'; ?>"><i class="ph ph-git-merge me-1"></i><?php echo 'New'; ?></a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm <?php echo $ActiveTabData == 'pricelist' ? '' : 'd-none'; ?>" id="NewPriceList" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Price List'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm addCategory <?php echo $ActiveTabData == 'category' ? '' : 'd-none'; ?>" id="NewCategory" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Category'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm addBrand <?php echo $ActiveTabData == 'brand' ? '' : 'd-none'; ?>" id="NewBrand" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Create Brand'; ?>"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm addSize <?php echo $ActiveTabData == 'size' ? '' : 'd-none'; ?>" id="NewSize" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Create Size"><i class="ph ph-plus me-1"></i><?php echo 'New'; ?></a>
                            <div class="products-mobile-filter-row">
                                <button type="button" id="productsMobileFilterBtn" class="products-mobile-filter-chip">
                                    <i class="ph ph-sliders-horizontal"></i> Filters
                                </button>
                            </div>
                        </div>

                        <?php if ((int)($JwtData->GenSettings->ShowStats ?? 1) === 1): ?>
                        <!-- ── Stats Strip ───────────────────────────────────────────── -->
                        <div class="apex-stats-strip<?php echo ($ActiveTabData == 'group' || $ActiveTabData == 'pricelist' || $ActiveTabData == 'size') ? ' d-none' : ''; ?>" id="ProductStatsRow">
                            <div class="apex-stat-item apex-stat-static" style="--stat-color:#059669;--stat-bg:#ecfdf5">
                                <div class="apex-stat-icon"><i class="ph ph-package"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Total Products</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count" id="statTotalProducts">0</span>
                                        <span class="apex-stat-amount">
                                            <span class="text-success" id="statActiveCount">0 Active</span>
                                            &nbsp;|&nbsp;
                                            <span class="text-danger" id="statInActiveCount">0 In-Active</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="apex-stat-item apex-stat-static" style="--stat-color:#0ea5e9;--stat-bg:#e0f2fe">
                                <div class="apex-stat-icon"><i class="ph ph-currency-inr"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Stock Value</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count" id="statStockValue"><?php echo $cur; ?> 0</span>
                                        <span class="apex-stat-amount">&nbsp;</span>
                                    </div>
                                </div>
                            </div>
                            <div class="apex-stat-item apex-stat-static" style="--stat-color:#8b5cf6;--stat-bg:#ede9fe">
                                <div class="apex-stat-icon"><i class="ph ph-calendar-plus"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Added</div>
                                    <div class="apex-stat-bottom gap-2">
                                        <span class="apex-stat-sub-label"><span class="fw-bold" id="statAddedMonth">0</span> Month</span>
                                        <span class="apex-stat-sub-label"><span class="fw-bold" id="statAddedFY">0</span> FY</span>
                                        <span class="apex-stat-sub-label"><span class="fw-bold" id="statUpdated7d">0</span> 7d</span>
                                    </div>
                                </div>
                            </div>
                            <div class="apex-stat-item apex-stat-static" style="--stat-color:#ef4444;--stat-bg:#fee2e2">
                                <div class="apex-stat-icon"><i class="ph ph-warning-circle"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Low Stock</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count" id="statLowStock">0</span>
                                        <span class="apex-stat-amount">&nbsp;</span>
                                    </div>
                                </div>
                            </div>
                            <div class="apex-stat-item apex-stat-static" style="--stat-color:#64748b;--stat-bg:#f1f5f9">
                                <div class="apex-stat-icon"><i class="ph ph-prohibit"></i></div>
                                <div class="apex-stat-body">
                                    <div class="apex-stat-label">Not For Sale</div>
                                    <div class="apex-stat-bottom">
                                        <span class="apex-stat-count" id="statNotForSale">0</span>
                                        <span class="apex-stat-amount">&nbsp;</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                <div class="container-xxl flex-grow-1">
                    <!-- ── Main Card ── -->
                    <div class="card apex-main-card">

                        <!-- Tabs Row -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs" role="tablist" data-trans-path="/products">
                                <?php if (empty($RoleTabs) || ($RoleTabs['items'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'item' ? 'active' : ''; ?> TabPane" data-id="Item" data-status="Item" data-url-tab="items" role="tab" data-bs-toggle="tab" data-bs-target="#NavItemPage" href="javascript:void(0);">
                                        <i class="ph ph-package me-1"></i> Items
                                        <span class="trans-tab-count d-none" id="productTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (empty($RoleTabs) || ($RoleTabs['groups'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'group' ? 'active' : ''; ?> TabPane" data-id="Groups" data-status="Groups" data-url-tab="groups" role="tab" data-bs-toggle="tab" data-bs-target="#NavGroupsPage" href="javascript:void(0);">
                                        <i class="ph ph-git-merge me-1"></i> Groups
                                        <span class="trans-tab-count d-none" id="groupTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (empty($RoleTabs) || ($RoleTabs['pricelists'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'pricelist' ? 'active' : ''; ?> TabPane" data-id="PriceLists" data-status="PriceLists" data-url-tab="pricelists" role="tab" data-bs-toggle="tab" data-bs-target="#NavPriceListPage" href="javascript:void(0);">
                                        <i class="ph ph-tag me-1"></i> Price Lists
                                        <span class="trans-tab-count d-none" id="priceListTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (empty($RoleTabs) || ($RoleTabs['categories'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'category' ? 'active' : ''; ?> TabPane" data-id="Categories" data-status="Categories" data-url-tab="categories" role="tab" data-bs-toggle="tab" data-bs-target="#NavCategoriesPage" href="javascript:void(0);">
                                        <i class="ph ph-stack me-1"></i> Categories
                                        <span class="trans-tab-count d-none" id="categoryTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (empty($RoleTabs) || ($RoleTabs['brands'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'brand' ? 'active' : ''; ?> TabPane" data-id="Brands" data-status="Brands" data-url-tab="brands" role="tab" data-bs-toggle="tab" data-bs-target="#NavBrandsPage" href="javascript:void(0);">
                                        <i class="ph ph-tag me-1"></i> Brands
                                        <span class="trans-tab-count d-none" id="brandTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php if (empty($RoleTabs) || ($RoleTabs['sizes'] ?? 0) == 1): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?php echo $ActiveTabData == 'size' ? 'active' : ''; ?> TabPane" data-id="Sizes" data-status="Sizes" data-url-tab="sizes" role="tab" data-bs-toggle="tab" data-bs-target="#NavSizesPage" href="javascript:void(0);">
                                        <i class="ph ph-ruler me-1"></i> Sizes
                                        <span class="trans-tab-count d-none" id="sizeTotalCount"></span>
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>

                        <div class="tab-content p-0">

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'item' ? 'show active' : ''; ?>" id="NavItemPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="prodListShowing">0–0</strong> of <strong id="prodListTotal">0</strong> items</span>
                                            <button type="button" class="products-sort-btn" id="prodCardSortBtn" title="Sort items by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <!-- Select-all banner -->
                                        <div id="prodSelectAllBanner" class="r2k-select-all-banner d-none">
                                            <span id="prodSelectAllMsg"></span>
                                            <a href="javascript:void(0);" id="prodSelectAllLink" class="ms-2"></a>
                                            <a href="javascript:void(0);" id="prodSelectAllClear" class="ms-2 d-none">Clear selection</a>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="ProductsTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox text-center align-middle">
                                                            <div class="form-check d-flex justify-content-center align-items-center mb-0">
                                                                <input class="form-check-input table-chkbox productsHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Item'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="StatusSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'Status'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="CategorySorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'Category'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th class="col-sortable cursor-pointer" data-filterkey="QtySorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order"><?php echo 'Qty'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></th>
                                                        <th class="col-sortable cursor-pointer" data-filterkey="MRPSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order"><?php echo 'MRP'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></th>
                                                        <th class="col-sortable cursor-pointer" data-filterkey="SellingPriceSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order"><?php echo 'Selling Price'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></th>
                                                        <th class="col-sortable cursor-pointer" data-filterkey="PurchasePriceSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order"><?php echo 'Purchase Price'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0"></tbody>
                                            </table>
                                        </div>
                                        <div class="row mx-0 px-3 mt-1 justify-content-between ProductsPagination apex-pag-sticky r2k-pag-hidden" id="ProductsPagination"></div>

                                    </div>

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'group' ? 'show active' : ''; ?>" id="NavGroupsPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="groupListShowing">0–0</strong> of <strong id="groupListTotal">0</strong> groups</span>
                                            <button type="button" class="products-sort-btn" id="groupCardSortBtn" title="Sort groups by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="GroupsTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox text-center align-middle">
                                                            <div class="form-check d-flex justify-content-center align-items-center mb-0">
                                                                <input class="form-check-input table-chkbox groupsHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortGroupName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Item'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="StatusSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'Status'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th><?php echo 'Unit'; ?></th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="MRPSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'MRP'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="SellingPriceSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'Selling Price'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0"></tbody>
                                            </table>
                                        </div>
                                        <div class="row mx-0 px-3 mt-1 justify-content-between GroupsPagination apex-pag-sticky r2k-pag-hidden" id="GroupsPagination"></div>

                                    </div>

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'pricelist' ? 'show active' : ''; ?>" id="NavPriceListPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="priceListListShowing">0–0</strong> of <strong id="priceListListTotal">0</strong> price lists</span>
                                            <button type="button" class="products-sort-btn" id="priceListCardSortBtn" title="Sort price lists by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="PriceListTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox text-center align-middle">
                                                            <div class="form-check d-flex justify-content-center align-items-center mb-0">
                                                                <input class="form-check-input table-chkbox priceListHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortPLName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Name'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th><?php echo 'Applies To'; ?></th>
                                                        <th><?php echo 'Discount Type'; ?></th>
                                                        <th><?php echo 'Valid From'; ?></th>
                                                        <th><?php echo 'Valid To'; ?></th>
                                                        <th class="col-sortable cursor-pointer position-relative" data-filterkey="StatusSorting" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <?php echo 'Status'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i>
                                                        </th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0" id="PriceListTableBody"></tbody>
                                            </table>
                                        </div>
                                        <div class="row mx-0 px-3 mt-1 justify-content-between PriceListPagination apex-pag-sticky r2k-pag-hidden" id="PriceListPagination"></div>

                                    </div>

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'category' ? 'show active' : ''; ?>" id="NavCategoriesPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="categoryListShowing">0–0</strong> of <strong id="categoryListTotal">0</strong> categories</span>
                                            <button type="button" class="products-sort-btn" id="categoryCardSortBtn" title="Sort categories by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="CategoriesTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input table-chkbox categoryHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortCatgName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Name'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th><?php echo 'Products'; ?></th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0"></tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mx-0 px-3 mt-1 CategoriesPagination apex-pag-sticky r2k-pag-hidden" id="CategoriesPagination"></div>

                                    </div>

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'brand' ? 'show active' : ''; ?>" id="NavBrandsPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="brandListShowing">0–0</strong> of <strong id="brandListTotal">0</strong> brands</span>
                                            <button type="button" class="products-sort-btn" id="brandCardSortBtn" title="Sort brands by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="BrandsTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input table-chkbox brandHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortBrandName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Name'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th><?php echo 'Products'; ?></th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0"></tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mx-0 px-3 mt-1 BrandsPagination apex-pag-sticky r2k-pag-hidden" id="BrandsPagination"></div>

                                    </div>

                                    <div class="tab-pane fade <?php echo $ActiveTabData == 'size' ? 'show active' : ''; ?>" id="NavSizesPage" role="tabpanel">

                                        <div class="products-list-head">
                                            <span class="products-list-info">Showing <strong id="sizeListShowing">0–0</strong> of <strong id="sizeListTotal">0</strong> sizes</span>
                                            <button type="button" class="products-sort-btn" id="sizeCardSortBtn" title="Sort sizes by name"><i class="ph ph-arrows-down-up"></i> Sort</button>
                                        </div>

                                        <div class="table-responsive text-nowrap h-100 tablecard">
                                            <table class="table trans-table table-hover" id="SizesTable">
                                                <thead class="r2k-thead">
                                                    <tr>
                                                        <th class="table-checkbox">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input table-chkbox sizeHeaderCheck" type="checkbox">
                                                            </div>
                                                        </th>
                                                        <th class="table-serialno <?php echo $JwtData->GenSettings->SerialNoDisplay == 1 ? '' : 'd-none'; ?>"><?php echo 'S.No'; ?></th>
                                                        <th class="name-sortable position-relative" id="sortSizeName" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Click for ascending order">
                                                            <span class="sort-label cursor-pointer"><?php echo 'Name'; ?> <i class="ph ph-arrows-down-up sort-icon ms-1"></i></span>
                                                        </th>
                                                        <th>Dimensions</th>
                                                        <th><?php echo 'Products'; ?></th>
                                                        <th><?php echo 'Last Updated'; ?></th>
                                                        <th class="text-center"><?php echo 'Actions'; ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody class="r2k-tbody table-border-bottom-0"></tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between mx-0 px-3 mt-1 SizesPagination apex-pag-sticky r2k-pag-hidden" id="SizesPagination"></div>

                                    </div>


                        </div>
                    </div>


                </div>
            </div>
            <!-- Content wrapper -->

            <?php $this->load->view('common/imagepreview_modal'); ?>
            <?php $this->load->view('common/modals/product_profile_modal'); ?>

            <?php $this->load->view('common/modals/product_form'); ?>
            <?php $this->load->view('common/modals/category_form'); ?>
            <?php $this->load->view('products/modals/combo'); ?>
            <?php $this->load->view('products/modals/category'); ?>
            <?php $this->load->view('products/modals/brand'); ?>
            <?php $this->load->view('products/modals/sizes'); ?>
            <?php $this->load->view('products/modals/barcodeprint'); ?>
            <?php $this->load->view('products/modals/pricelist'); ?>
            <?php $this->load->view('products/modals/brand_stock'); ?>

            <!-- Category Products Modal -->
            <div class="modal fade" id="catgProductsModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content overflow-hidden">
                        <button type="button" class="btn-close position-absolute catg-modal-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                        <div class="modal-body p-0">
                            <div id="catgProductsModalBody">
                                <div class="d-flex justify-content-center py-5"><div class="spinner-border text-primary"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php $this->load->view('common/footer_desc'); ?>

        </div>

    </div>
</div>

<!-- Mobile filter picker; each action opens the existing filter control in a touch sheet. -->
<div class="offcanvas offcanvas-bottom products-filter-offcanvas" tabindex="-1" id="productsMobileFilterCanvas" aria-labelledby="productsMobileFilterTitle">
    <div class="offcanvas-header">
        <span class="offcanvas-title" id="productsMobileFilterTitle"><i class="ph ph-sliders-horizontal me-2"></i>Filters</span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="products-filter-group" data-product-filter-tabs="Item">
            <div class="products-filter-section-title">Items</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="productTypeFilter"><i class="ph ph-cube"></i> Product Type</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="statusFilter"><i class="ph ph-arrows-left-right"></i> Status</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="taxFilter"><i class="ph ph-receipt"></i> Tax</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="categoryFilter"><i class="ph ph-stack"></i> Category</button>
        </div>
        <div class="products-filter-group" data-product-filter-tabs="Groups">
            <div class="products-filter-section-title">Groups</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="statusFilter"><i class="ph ph-arrows-left-right"></i> Status</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="taxFilter"><i class="ph ph-receipt"></i> Tax</button>
        </div>
        <div class="products-filter-group" data-product-filter-tabs="PriceLists">
            <div class="products-filter-section-title">Price Lists</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="plStatusFilter"><i class="ph ph-arrows-left-right"></i> Status</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="plAssignedToFilter"><i class="ph ph-users"></i> Assigned To</button>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="plScopeFilter"><i class="ph ph-list-bullets"></i> Scope</button>
        </div>
        <div class="products-filter-group" data-product-filter-tabs="Categories">
            <div class="products-filter-section-title">Categories</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="productCatgFilter"><i class="ph ph-package"></i> Product</button>
        </div>
        <div class="products-filter-group" data-product-filter-tabs="Brands">
            <div class="products-filter-section-title">Brands</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="brandProductFilter"><i class="ph ph-package"></i> Product</button>
        </div>
        <?php if (is_array($OrgUsers) && count($OrgUsers) > 1): ?>
        <div class="products-filter-group" data-product-filter-tabs="Item,Groups,PriceLists,Categories,Brands,Sizes">
            <div class="products-filter-section-title">Updated By</div>
            <button type="button" class="products-filter-btn-full" data-product-filter-trigger="lastUpdatedFilter"><i class="ph ph-user"></i> Last Updated</button>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'productTypeFilterBox',
        'triggerId'  => 'productTypeFilter',
        'title'      => 'Product Type',
        'icon'       => 'ph ph-cube',
        'filterKey'  => 'ProductType',
        'checkClass' => 'ptype-checkbox',
        'items'      => [
            ['value' => 'Product', 'label' => 'Product'],
            ['value' => 'Service', 'label' => 'Service'],
        ],
    ],
]); ?>
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'statusFilterBox',
        'triggerId'  => 'statusFilter',
        'title'      => 'Status',
        'icon'       => 'ph ph-arrows-left-right',
        'filterKey'  => 'StatusFilter',
        'checkClass' => 'status-checkbox',
        'items'      => [
            ['value' => '1', 'label' => 'Active'],
            ['value' => '0', 'label' => 'In-Active'],
        ],
    ],
]); ?>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'taxFilterBox',
        'triggerId'  => 'taxFilter',
        'title'      => 'Tax',
        'icon'       => 'ph ph-receipt',
        'filterKey'  => 'Tax',
        'checkClass' => 'tax-checkbox',
        'items'      => [],
    ],
]); ?>

<!-- Category filter box — content built dynamically by CategoryAppend.filterBox() -->
<div id="categoryFilterBox" class="card mp-filterbox trans-col-filterbox d-none"
     data-trigger-id="categoryFilter"
     data-filter-key="Category"
     data-chk-class="category-checkbox"></div>

<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'plStatusFilterBox',
        'triggerId'  => 'plStatusFilter',
        'title'      => 'Status',
        'icon'       => 'ph ph-arrows-left-right',
        'filterKey'  => 'StatusFilter',
        'checkClass' => 'pl-status-checkbox',
        'items'      => [
            ['value' => '1', 'label' => 'Active'],
            ['value' => '0', 'label' => 'In-Active'],
        ],
    ],
]); ?>
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'plAssignedToFilterBox',
        'triggerId'  => 'plAssignedToFilter',
        'title'      => 'Assigned To',
        'icon'       => 'ph ph-users',
        'filterKey'  => 'AssignedToFilter',
        'checkClass' => 'pl-assignedto-checkbox',
        'items'      => [
            ['value' => 'All',       'label' => 'All Customers'],
            ['value' => 'Groups',    'label' => 'Customer Groups'],
            ['value' => 'Customers', 'label' => 'Specific Customers'],
        ],
    ],
]); ?>
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'plScopeFilterBox',
        'triggerId'  => 'plScopeFilter',
        'title'      => 'Scope',
        'icon'       => 'ph ph-list-bullets',
        'filterKey'  => 'ScopeFilter',
        'checkClass' => 'pl-scope-checkbox',
        'items'      => [
            ['value' => 'All',      'label' => 'All Products'],
            ['value' => 'Specific', 'label' => 'Specific Products'],
        ],
    ],
]); ?>

<!-- Product filter for Categories tab — items lazy-loaded from Upstash on first click -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'productCatgFilterBox',
        'triggerId'  => 'productCatgFilter',
        'title'      => 'Product',
        'icon'       => 'ph ph-package',
        'filterKey'  => 'ProductFilter',
        'checkClass' => 'prod-catg-chk',
        'items'      => [],
    ],
]); ?>

<!-- Product filter for Brands tab — items lazy-loaded from Upstash on first click -->
<?php $this->load->view('common/filter_panels/col_filter_box', [
    'ColFilterConfig' => [
        'id'         => 'brandProductFilterBox',
        'triggerId'  => 'brandProductFilter',
        'title'      => 'Product',
        'icon'       => 'ph ph-package',
        'filterKey'  => 'ProductFilter',
        'checkClass' => 'brand-prod-chk',
        'items'      => [],
    ],
]); ?>

<?php if (is_array($OrgUsers) && count($OrgUsers) > 1): ?>
<?php $this->load->view('common/filter_panels/col_user_filter_box', [
    'ColUserFilterConfig' => [
        'id'         => 'lastUpdatedFilterBox',
        'triggerId'  => 'lastUpdatedFilter',
        'title'      => 'Last Updated',
        'checkClass' => 'last-upd-chk',
        'OrgUsers'   => $OrgUsers ?? [],
    ],
]); ?>
<?php endif; ?>

<?php $this->load->view('common/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="<?php echo _assetV('/js/common/address.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/bankdetails.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/gstin_fetch.js'); ?>"></script>
<link rel="stylesheet" href="<?php echo _assetV('/assets/vendor/css/attachments.css'); ?>">
<script src="<?php echo _assetV('/js/common/attachments.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/phone_cc_dropdown.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/customer_form.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/category_form.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/product_form.js'); ?>"></script>
<script src="<?php echo _assetV('/js/core/col_filter.js'); ?>"></script>
<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script src="<?php echo _assetV('/js/products/products.js'); ?>"></script>
<script src="<?php echo _assetV('/js/products/products_form_mobile.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/productappend.js'); ?>"></script>
<script src="<?php echo _assetV('/js/combinemodules/combo.js'); ?>"></script>
<script src="<?php echo _assetV('/js/common/pagecheckbox.js'); ?>"></script>
<script src="<?php echo _assetV('/js/products/barcodeprint.js'); ?>"></script>

<script>

var _pageActions = <?php echo json_encode($RoleModuleActions ?? (object)[]); ?>;
let ItemModuleId = 4;
const ProdTable = '#ProductsTable';
const ProdPag = '.ProductsPagination';
const ProdHeader = '.productsHeaderCheck';
const ProdRow = '.productsCheck';
const GroupTable = '#GroupsTable';
const GroupPag = '.GroupsPagination';
const GroupHeader = '.groupsHeaderCheck';
let CategoryModuleId = 5;
const CatgTable = '#CategoriesTable';
const CatgPag = '.CategoriesPagination';
const CatgHeader = '.categoryHeaderCheck';
const CatgRow = '.categoryCheck';
const BrandTable = '#BrandsTable';
const BrandPag = '.BrandsPagination';
const BrandHeader = '.brandHeaderCheck';
const BrandRow = '.brandCheck';
const SizeTable = '#SizesTable';
const SizePag = '.SizesPagination';
const SizeHeader = '.sizeHeaderCheck';
const SizeRow = '.sizeCheck';
const PLTable  = '#PriceListTable';
const PLPag    = '#PriceListPagination';
const PLHeader = '.priceListHeaderCheck';
const PLRow    = '.priceListCheck';
let ActiveTabId = '<?php echo $ActiveTabName; ?>';
let ActiveTabModuleId = 4;

/* Move the tab-specific create actions into the page header on
   mobile/tablet only; desktop keeps the original filter-row placement. */
(function () {
    var $page = $('.products-page');
    var $headerActions = $page.find('.apex-page-header-right');
    var $filterRow = $page.find('.apex-filter-row');
    var $newButtons = $('#NewItem, #NewComboItem, #NewPriceList, #NewCategory, #NewBrand, #NewSize');
    var $createAnchor = $newButtons.last().next();
    var mobileTabletQuery = window.matchMedia
        ? window.matchMedia('(max-width: 1024px)')
        : null;

    function syncProductCreatePlacement() {
        if (!$headerActions.length || !$newButtons.length || !$filterRow.length) return;
        var isMobileOrTablet = mobileTabletQuery
            ? mobileTabletQuery.matches
            : ($(window).width() <= 1024);

        if (isMobileOrTablet) {
            if (!$newButtons.first().parent().is($headerActions)) {
                $headerActions.prepend($newButtons);
            }
            return;
        }

        if ($newButtons.first().parent().is($filterRow)) return;
        if ($createAnchor.length && $createAnchor.parent().is($filterRow)) {
            $createAnchor.before($newButtons);
        } else {
            $filterRow.append($newButtons);
        }
    }

    syncProductCreatePlacement();
    if (mobileTabletQuery) {
        if (mobileTabletQuery.addEventListener) {
            mobileTabletQuery.addEventListener('change', syncProductCreatePlacement);
        } else if (mobileTabletQuery.addListener) {
            mobileTabletQuery.addListener(syncProductCreatePlacement);
        }
    } else {
        $(window).on('resize.productCreatePlacement', syncProductCreatePlacement);
    }
}());

var _productsListSummaryTargets = {
    Item:       ['#prodListShowing', '#prodListTotal'],
    Groups:     ['#groupListShowing', '#groupListTotal'],
    PriceLists: ['#priceListListShowing', '#priceListListTotal'],
    Categories: ['#categoryListShowing', '#categoryListTotal'],
    Brands:     ['#brandListShowing', '#brandListTotal'],
    Sizes:      ['#sizeListShowing', '#sizeListTotal']
};
function updateProductsListSummary(totalCount, pageNo, rowLimit, tabId) {
    var targets = _productsListSummaryTargets[tabId || ActiveTabId];
    if (!targets) return;
    var total = parseInt(totalCount, 10) || 0;
    var page = Math.max(1, parseInt(pageNo, 10) || 1);
    var limit = Math.max(1, parseInt(rowLimit, 10) || 10);
    var start = total ? ((page - 1) * limit) + 1 : 0;
    $(targets[0]).text(start + '–' + Math.min(page * limit, total));
    $(targets[1]).text(total);
}
if (typeof window.generatePagination === 'function') {
    var _productsBasePagination = window.generatePagination;
    window.generatePagination = function (totalCount, pageNo, rowLimit) {
        updateProductsListSummary(totalCount, pageNo, rowLimit);
        return _productsBasePagination.apply(this, arguments);
    };
}
var EnableStorage = <?php echo $JwtData->GenSettings->EnableStorage; ?>;
var CommonRowColumnDisp = 1;
let imgData;
var _prodInitSearch = <?php echo json_encode($InitSearch ?? ''); ?>;
let sortState = 0;
let catgSortState = 0;
let brandSortState = 0;
let sizeSortState = 0;
let groupSortState = 0;
let plNameSortState = 0;
var _catgListDirty = false;
var _brandListDirty = false;
var _sizeListDirty = false;
let colSortStates = {};
$(function() {
    'use strict';

    function placeProductsMobileSwitcher() {
        window.setTimeout(function () {
            var $page = $('.products-page');
            var $switcher = $page.find('.mts-wrap');
            var $filterRow = $page.find('.apex-filter-row');
            var $tabsRow = $page.find('.apex-tabs-row').first();
            if (!$switcher.length) return;
            if (window.matchMedia('(max-width: 767.98px)').matches && $filterRow.length) {
                $switcher.insertBefore($filterRow);
            } else if ($tabsRow.length) {
                $switcher.insertBefore($tabsRow);
            }
        }, 0);
    }
    placeProductsMobileSwitcher();
    $(window).on('resize.productsSwitcherPlacement', placeProductsMobileSwitcher);

    // Auto-show/hide Actions gear button when options become visible or hidden
    (function () {
        var $dd = $('#ActionsDD-Div');
        function syncDD() {
            $dd.toggleClass('d-none', $('#DeleteOption').hasClass('d-none'));
        }
        var el = document.getElementById('DeleteOption');
        if (el) new MutationObserver(syncDD).observe(el, { attributes: true, attributeFilter: ['class'] });
    })();

    // TODO: replace with Redis cache read once role-module-actions cache is implemented
    if (_pageActions && _pageActions.create === 0) {
        var _prodTbody = document.querySelector('#ProductsTable tbody');
        if (_prodTbody) {
            new MutationObserver(function () {
                $('.addItem').hide();
            }).observe(_prodTbody, { childList: true });
        }
    }

    $('#SearchDetails').val(_prodInitSearch || '');
    $(ProdHeader + ',' + ProdRow).prop('checked', false).trigger('change');

    if (_prodInitSearch && _prodInitSearch.length >= 3) {
        Filter['SearchAllData'] = _prodInitSearch;
        $('#clearSearch').removeClass('d-none');
        PageNo = 1;
    }

    $('.TabPane').click(function(e) {
        e.preventDefault();
        var TabValue = $(this).data('id');
        if (TabValue) {
            $('.products-filter-group').each(function () {
                var tabs = String($(this).data('product-filter-tabs') || '').split(',');
                $(this).toggleClass('d-none', tabs.indexOf(String(TabValue)) === -1);
            });
            SelectedUIDs = [];
            _prodClearSelectAll();
            ActiveTabId = TabValue;
            ActiveTabModuleId = $(this).data('moduleid');
            $('.trans-tab-count').addClass('d-none');
            _pushTabUrl(TabValue, '');
            $('#ProductStatsRow').toggleClass('d-none', TabValue === 'Groups' || TabValue === 'PriceLists' || TabValue === 'Sizes');
            $('#NewItem,#NewComboItem,#NewPriceList,#NewCategory,#NewBrand,#NewSize,#CloneOption,#DeleteOption,#ItemCategory-Div').addClass('d-none');
            $('#ActionsDD-Div').addClass('d-none');
            $('#productTypeFilter,#categoryFilter').toggleClass('d-none', TabValue !== 'Item');
            $('#statusFilter,#taxFilter').toggleClass('d-none', TabValue !== 'Item' && TabValue !== 'Groups');
            $('#plStatusFilter,#plAssignedToFilter,#plScopeFilter').toggleClass('d-none', TabValue !== 'PriceLists');
            $('#productCatgFilter').toggleClass('d-none', TabValue !== 'Categories');
            $('#brandProductFilter').toggleClass('d-none', TabValue !== 'Brands');
            $('#btnSyncSizesCache').toggleClass('d-none', TabValue !== 'Sizes');
            var _prodSearchPlaceholders = { Item: 'Search items...', Groups: 'Search groups...', PriceLists: 'Search price lists...', Categories: 'Search categories...', Brands: 'Search brands...', Sizes: 'Search sizes...' };
            $('#SearchDetails').val('').attr('placeholder', _prodSearchPlaceholders[TabValue] || 'Search...');
            PageNo = 1;
            Filter = {};
            // Reset all sort visual states
            sortState = 0; catgSortState = 0; brandSortState = 0; sizeSortState = 0; groupSortState = 0; plNameSortState = 0; colSortStates = {};
            $('.name-sortable .sort-icon, .col-sortable .sort-icon').removeClass('ph-arrow-up ph-arrow-down text-primary').addClass('ph-arrows-down-up');
            $('.name-sortable, .col-sortable').removeClass('col-active').attr('data-bs-title', 'Click for ascending order');
            $('.mp-filterbox').hide();
            $('#categoryFilter, #productTypeFilter, #statusFilter, #taxFilter').removeClass('text-primary');
            $('#plStatusFilter, #plAssignedToFilter, #plScopeFilter').removeClass('text-primary has-filter');
            $('#productCatgFilter, #brandProductFilter, #lastUpdatedFilter').removeClass('has-filter');
            if (lastUpdatedFilter) lastUpdatedFilter.reset();
            if (typeof brandProductFilter !== 'undefined') brandProductFilter.reset();
            if (typeof prodCatgFilter !== 'undefined') prodCatgFilter.reset();
            $('#ProductCountWrap').addClass('d-none');
            $('#btnSyncProductsCache,#btnSyncCategoriesCache,#btnSyncPriceListCache,#btnSyncBrandsCache,#btnSyncSizesCache').addClass('d-none');
            if (ActiveTabId == 'Item') {
                $('#NewItem,#ItemCategory-Div,#ProductCountWrap').removeClass('d-none');
                $('#btnSyncProductsCache').removeClass('d-none');
                var itemLen = $(ProdTable + ' ' + ProdRow).length;
                if (itemLen == 0) {
                    getProductDetails(PageNo, RowLimit, Filter);
                } else {
                    $(ProdHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(ProdTable, ProdRow);
                    updateProductCount(parseInt($('#productTotalCount').text(), 10) || 0);
                }
            } else if (ActiveTabId == 'Groups') {
                $('#NewComboItem').removeClass('d-none');
                $('#btnSyncProductsCache').removeClass('d-none');
                var grpLen = $(GroupTable + ' ' + ProdRow).length;
                if (grpLen == 0) {
                    getGroupDetails(PageNo, RowLimit, Filter);
                } else {
                    $(GroupHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(GroupTable, ProdRow);
                    updateGroupCount(parseInt($('#groupTotalCount').text(), 10) || 0);
                }
            } else if (ActiveTabId == 'PriceLists') {
                $('#NewPriceList,#btnSyncPriceListCache').removeClass('d-none');
                var plLen = $(PLTable + ' tr.pl-list-row').length;
                if (plLen == 0) {
                    getPriceListDetails(PageNo, RowLimit, Filter);
                } else {
                    $(PLHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(PLTable, PLRow);
                    _updatePLCount(parseInt($('#priceListTotalCount').text(), 10) || 0);
                }
            } else if (ActiveTabId == 'Categories') {
                $('#NewCategory').removeClass('d-none');
                $('#btnSyncCategoriesCache').removeClass('d-none');
                var catgLen = $(CatgTable + ' ' + CatgRow).length;
                if (catgLen == 0 || _catgListDirty) {
                    _catgListDirty = false;
                    getCategoriesDetails(PageNo, RowLimit, Filter);
                } else {
                    $(CatgHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(CatgTable, CatgRow);
                    updateCategoryCount(parseInt($('#categoryTotalCount').text(), 10) || 0);
                }
            } else if (ActiveTabId == 'Brands') {
                $('#NewBrand').removeClass('d-none');
                $('#btnSyncBrandsCache').removeClass('d-none');
                var brandLen = $(BrandTable + ' ' + BrandRow).length;
                if (brandLen == 0 || _brandListDirty) {
                    _brandListDirty = false;
                    getBrandsDetails(PageNo, RowLimit, Filter);
                } else {
                    $(BrandHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(BrandTable, BrandRow);
                    updateBrandCount(parseInt($('#brandTotalCount').text(), 10) || 0);
                }
            } else if (ActiveTabId == 'Sizes') {
                $('#NewSize').removeClass('d-none');
                $('#btnSyncSizesCache').removeClass('d-none');
                var sizeLen = $(SizeTable + ' ' + SizeRow).length;
                if (sizeLen == 0 || _sizeListDirty) {
                    _sizeListDirty = false;
                    getSizesDetails(PageNo, RowLimit, Filter);
                } else {
                    $(SizeHeader).prop('checked', false).prop('indeterminate', false);
                    unSelectTableRecords(SizeTable, SizeRow);
                    updateSizeCount(parseInt($('#sizeTotalCount').text(), 10) || 0);
                }
            }
        }
    });

    // Mobile filter picker and the existing desktop filter boxes.
    var _productsMobileCanvas = null;
    var _productsFilterBox = null;
    var _productsFilterParent = null;
    var _productsFilterSheet = null;

    function _closeProductsFilterSheet() {
        $(document).off('keydown.productsFilterSheet');
        if (_productsFilterBox && _productsFilterParent) {
            _productsFilterBox.detach().appendTo(_productsFilterParent).hide();
        }
        if (_productsFilterSheet) _productsFilterSheet.remove();
        $('#productsFilterBackdrop').remove();
        _productsFilterBox = _productsFilterParent = _productsFilterSheet = null;
    }

    function _openProductsFilterSheet($box, $trigger) {
        if (!$box.length || !_productsMobileCanvas) return;
        $('#productsMobileFilterCanvas').one('hidden.bs.offcanvas', function () {
            _productsFilterBox = $box;
            _productsFilterParent = $box.parent();
            $trigger.trigger('click');
            $box.css({ position: '', top: '', left: '', right: '', display: 'flex' });
            $('#productsFilterBackdrop').remove();
            _productsFilterSheet = $('<div class="products-mobile-filter-sheet"></div>').appendTo('body');
            $('<div id="productsFilterBackdrop" class="products-mobile-filter-backdrop"></div>').appendTo('body')
                .on('click', function () { $box.hide(); _closeProductsFilterSheet(); });
            $box.detach().appendTo(_productsFilterSheet);
            _productsFilterSheet.on('click', function (e) {
                e.stopPropagation();
                if ($(e.target).closest('.tcf-apply-btn, .tcf-reset-btn, .tcf-close-btn').length) {
                    setTimeout(_closeProductsFilterSheet, 20);
                }
            });
            $(document).on('keydown.productsFilterSheet', function (e) {
                if (e.key === 'Escape') { $box.hide(); _closeProductsFilterSheet(); }
            });
        });
        _productsMobileCanvas.hide();
    }

    $(document).on('click', '#productsMobileFilterBtn', function () {
        if (!_productsMobileCanvas) {
            var canvasEl = document.getElementById('productsMobileFilterCanvas');
            if (canvasEl) _productsMobileCanvas = new bootstrap.Offcanvas(canvasEl);
        }
        var activeTab = $('.TabPane.active').data('id') || 'Item';
        $('.products-filter-group').each(function () {
            var tabs = String($(this).data('product-filter-tabs') || '').split(',');
            $(this).toggleClass('d-none', tabs.indexOf(String(activeTab)) === -1);
        });
        if (_productsMobileCanvas) _productsMobileCanvas.show();
    });

    $(document).on('click', '[data-product-filter-trigger]', function () {
        var triggerId = $(this).data('product-filter-trigger');
        _openProductsFilterSheet($('#' + triggerId + 'Box'), $('#' + triggerId));
    });

    // The filter groups should match the tab selected on initial page load too.
    $('.products-filter-group').each(function () {
        var tabs = String($(this).data('product-filter-tabs') || '').split(',');
        $(this).toggleClass('d-none', tabs.indexOf(String(ActiveTabId || 'Item')) === -1);
    });

    $('.SearchDetails').on('input', inputDelay(function(e) {
        PageNo = 1;
        let searchText = $('#SearchDetails').val();
        if (searchText.length >= 3) {
            SelectedUIDs = [];
            delete Filter['SearchAllData'];
            $('#clearSearch').removeClass('d-none');
            if (searchText) {
                Filter['SearchAllData'] = searchText;
            }
            $('#SearchDetails').blur();
            showProductPageDetails();
            _pushTabUrl(ActiveTabId, searchText);
        }
    }, 1500));

    $('#clearSearch').click(function(e) {
        e.preventDefault();
        var searchText = $('#SearchDetails').val();
        $('#SearchDetails').val('');
        $('#clearSearch').addClass('d-none');
        if ($.trim(searchText) != '') {
            PageNo = 1;
            SelectedUIDs = [];
            delete Filter['SearchAllData'];
            $('#SearchDetails').blur();
            showProductPageDetails();
            _pushTabUrl(ActiveTabId, '');
        }
    });

    $('#btnDelete').click(function(e) {
        e.preventDefault();
        if (SelectedUIDs.length > 0 || (ActiveTabId === 'Item' && _prodSelectAllMode)) {
            let DeleteContent;
            if (ActiveTabId == 'Item' || ActiveTabId == 'Groups') {
                var delCount = (ActiveTabId === 'Item' && _prodSelectAllMode) ? _prodTotalRecords : SelectedUIDs.length;
                DeleteContent = 'Do you want to delete ' + delCount + ' selected product(s)?';
            } else if (ActiveTabId == 'Categories') {
                DeleteContent = 'Do you want to delete all the selected category?';
            } else if (ActiveTabId == 'Brands') {
                DeleteContent = 'Do you want to delete all the selected brand?';
            } else if (ActiveTabId == 'Sizes') {
                DeleteContent = 'Do you want to delete all the selected size?';
            } else if (ActiveTabId == 'PriceLists') {
                DeleteContent = 'Do you want to delete all the selected price list?';
            }
            Swal.fire({
                title: DeleteContent,
                text: "You won't be able to revert this!",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonColor: "#3085d6",
            }).then((result) => {
                if (result.isConfirmed) {
                    if (ActiveTabId == 'Item' || ActiveTabId == 'Groups') {
                        deleteMultipleProduct();
                    } else if (ActiveTabId == 'Categories') {
                        deleteMultipleCategory();
                    } else if (ActiveTabId == 'Brands') {
                        deleteMultipleBrand();
                    } else if (ActiveTabId == 'Sizes') {
                        deleteMultipleSize();
                    } else if (ActiveTabId == 'PriceLists') {
                        deleteMultiplePriceList();
                    }
                }
            });
        }
    });

    initExport({ moduleUID: 203, getFilters: function () { return Filter; } });

    $(document).on('change', '#selectAllCategories', function() {
        const isChecked = $(this).is(':checked');
        $('.category-checkbox').prop('checked', isChecked);
        $('#selectAllLabel').text(isChecked ? 'Deselect All' : 'Select All');
    });

    $(document).on('input', '#categorySearch', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('#categoryList .catg-list-item').each(function() {
            const labelText = $(this).text().toLowerCase();
            $(this).toggle(labelText.includes(searchTerm));
        });
    });

    $(document).on('change', '.category-checkbox', function() {
        const total = $('.category-checkbox').length;
        const checked = $('.category-checkbox:checked').length;
        const allChecked = total === checked && total > 0;
        $('#selectAllCategories').prop('checked', allChecked);
        $('#selectAllLabel').text(allChecked ? 'Deselect All' : 'Select All');
    });

    $('#selectAllStorage').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.storage-checkbox').prop('checked', isChecked);
    });

    $('#storageSearch').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('#storageList .form-check').each(function() {
            const labelText = $(this).text().toLowerCase();
            $(this).toggle(labelText.includes(searchTerm));
        });
    });

    $('.storage-checkbox').on('change', function() {
        const total = $('.storage-checkbox').length;
        const checked = $('.storage-checkbox:checked').length;
        $('#selectAllStorage').prop('checked', total === checked);
        $('#str_selectAllLabel').text(total === checked ? 'Clear All' : 'Select All');
    });

    /** sorting operations */
    var productCardSortTargets = {
        Item: '#sortName',
        Groups: '#sortGroupName',
        PriceLists: '#sortPLName',
        Categories: '#sortCatgName',
        Brands: '#sortBrandName',
        Sizes: '#sortSizeName'
    };
    $(document).on('click', '.products-sort-btn', function () {
        var target = productCardSortTargets[ActiveTabId];
        if (target) $(target).trigger('click');
    });

    /* Edit inside the three-dot dropdown applies only to the mobile/tablet
       layouts; desktop lists keep the standalone edit icons. The width is
       checked when the dropdown opens and injected items are removed again
       on desktop widths. */
    $(document).on('show.bs.dropdown', '.products-page tbody .dropdown', function () {
        var $wrap = $(this);
        /* Skip status-badge menus — only the actions (3-dot) menu gets Edit. */
        if (!$wrap.children('.trans-actions-btn').length) return;
        var $menu = $wrap.find('.dropdown-menu').first();
        if (!window.matchMedia('(max-width: 1024px)').matches) {
            $menu.children('.prod-mobile-edit-injected').remove();
            return;
        }
        if ($menu.children('.prod-mobile-edit-injected').length) return;
        var $edit = $wrap.closest('tr').find('.EditProduct, .editCategory, .editBrand, .editSize, .editPriceList').first();
        if (!$edit.length) return;
        var $li = $('<li class="prod-mobile-edit-injected"></li>');
        $('<button type="button" class="dropdown-item"><i class="ph ph-note-pencil me-2 text-warning"></i>Edit</button>')
            .on('click', function (e) { e.preventDefault(); e.stopPropagation(); $edit.trigger('click'); })
            .appendTo($li);
        $menu.prepend($li);
    });

    $(document).on('click', '.name-sortable', function(e) {
        e.preventDefault();
        let defSortState = 0;
        let defFieldName;
        if (ActiveTabId == 'Item') {
            sortState = (sortState + 1) % 3;
            defSortState = sortState;
            defFieldName = '#sortName';
        } else if (ActiveTabId == 'Groups') {
            groupSortState = (groupSortState + 1) % 3;
            defSortState = groupSortState;
            defFieldName = '#sortGroupName';
        } else if (ActiveTabId == 'PriceLists') {
            plNameSortState = (plNameSortState + 1) % 3;
            defSortState = plNameSortState;
            defFieldName = '#sortPLName';
        } else if (ActiveTabId == 'Categories') {
            catgSortState = (catgSortState + 1) % 3;
            defSortState = catgSortState;
            defFieldName = '#sortCatgName';
        } else if (ActiveTabId == 'Brands') {
            brandSortState = (brandSortState + 1) % 3;
            defSortState = brandSortState;
            defFieldName = '#sortBrandName';
        } else if (ActiveTabId == 'Sizes') {
            sizeSortState = (sizeSortState + 1) % 3;
            defSortState = sizeSortState;
            defFieldName = '#sortSizeName';
        }
        const icon = $(this).find('.sort-icon');
        icon.removeClass('ph-arrows-down-up ph-arrow-up ph-arrow-down text-primary');
        if (defSortState == 1) {
            icon.addClass('ph-arrow-up text-primary');
            $(this).attr('data-bs-title', 'Click for descending order');
            Filter['NameSorting'] = 1;
        } else if (defSortState === 2) {
            icon.addClass('ph-arrow-down text-primary');
            $(this).attr('data-bs-title', 'Click to remove sorting');
            Filter['NameSorting'] = 2;
        } else {
            icon.addClass('ph-arrows-down-up');
            $(this).attr('data-bs-title', 'Click for ascending order');
            delete Filter['NameSorting'];
        }
        var _ttEl = this;
        var _tt = bootstrap.Tooltip.getInstance(_ttEl);
        if (_tt) _tt.dispose();
        new bootstrap.Tooltip(_ttEl);
        showProductPageDetails();
    });

    /** Column Asc/Desc Sorting — multi-column allowed */
    $(document).on('click', '.col-sortable', function(e) {
        e.preventDefault();
        if (ActiveTabId !== 'Item' && ActiveTabId !== 'Groups' && ActiveTabId !== 'PriceLists') return;
        const filterKey = $(this).data('filterkey');
        // Cycle this column independently (multi-sort)
        colSortStates[filterKey] = ((colSortStates[filterKey] || 0) + 1) % 3;
        const state = colSortStates[filterKey];
        const icon = $(this).find('.sort-icon');
        icon.removeClass('ph-arrows-down-up ph-arrow-up ph-arrow-down text-primary');
        if (state === 1) {
            icon.addClass('ph-arrow-up text-primary');
            $(this).attr('data-bs-title', 'Click for descending order');
            Filter[filterKey] = 1;
        } else if (state === 2) {
            icon.addClass('ph-arrow-down text-primary');
            $(this).attr('data-bs-title', 'Click to remove sorting');
            Filter[filterKey] = 2;
        } else {
            icon.addClass('ph-arrows-down-up');
            $(this).attr('data-bs-title', 'Click for ascending order');
            delete Filter[filterKey];
        }
        var _ttEl2 = this;
        var _tt2 = bootstrap.Tooltip.getInstance(_ttEl2);
        if (_tt2) _tt2.dispose();
        new bootstrap.Tooltip(_ttEl2);
        showProductPageDetails();
    });

    /** Column active highlight updater */
    window.updateColumnHighlights = function() {
        // Name sort
        const nameSortActive = sortState > 0;
        // ProductType filter
        const ptypeActive = Filter.ProductType && Filter.ProductType.length > 0;
        if (nameSortActive || ptypeActive) {
            $('#sortName').addClass('col-active');
        } else {
            $('#sortName').removeClass('col-active');
        }
        $('#productTypeFilter').toggleClass('text-primary', !!ptypeActive);

        // Category col — active if filter OR sort applied
        const catgActive = (Filter.Category && Filter.Category.length > 0) || (colSortStates['CategorySorting'] || 0) > 0;
        $('#ItemCategory-Div').closest('th').toggleClass('col-active', catgActive);
        $('#categoryFilter').toggleClass('text-primary', !!(Filter.Category && Filter.Category.length > 0));

        // Status col — active if filter OR sort applied
        const statusActive = (Filter.StatusFilter && Filter.StatusFilter.length > 0) || (colSortStates['StatusSorting'] || 0) > 0;
        $('#statusFilter').closest('th').toggleClass('col-active', statusActive);
        $('#statusFilter').toggleClass('text-primary', !!(Filter.StatusFilter && Filter.StatusFilter.length > 0));

        // Tax filter active
        $('#taxFilter').toggleClass('text-primary', !!(Filter.Tax && Filter.Tax.length > 0));

        // Each col-sortable (skip CategorySorting — already handled above)
        $('.col-sortable').each(function() {
            const k = $(this).data('filterkey');
            if (k === 'CategorySorting') return; // handled above
            $(this).toggleClass('col-active', (colSortStates[k] || 0) > 0);
        });
    };

    var prodTypeFilter = new TransColFilter({
        boxId       : 'productTypeFilterBox',
        triggerId   : 'productTypeFilter',
        filterKey   : 'ProductType',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = prodTypeFilter.getState()['ProductType'] || [];
            if (vals.length) Filter['ProductType'] = vals; else delete Filter['ProductType'];
            updateColumnHighlights();
            PageNo = 1;
            showProductPageDetails();
        }
    });

    var prodStatusFilter = new TransColFilter({
        boxId       : 'statusFilterBox',
        triggerId   : 'statusFilter',
        filterKey   : 'StatusFilter',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = prodStatusFilter.getState()['StatusFilter'] || [];
            if (vals.length) Filter['StatusFilter'] = vals; else delete Filter['StatusFilter'];
            updateColumnHighlights();
            PageNo = 1;
            showProductPageDetails();
        }
    });

    // Lazy-load tax items into filter box on first click (DropdownCache)
    var _taxFilterPromise = null;
    $(document).on('click', '#taxFilter', function () {
        if (_taxFilterPromise) return;
        _taxFilterPromise = DropdownCache.ready().then(function (data) {
            prodTaxFilter.setItems(
                (data.taxDetails || []).map(function (t) {
                    return {
                        value: parseInt(t.TaxDetailsUID || 0, 10),
                        label: t.Percentage ? smartDecimal(t.Percentage) + '%' : ''
                    };
                })
            );
        }).catch(function () { _taxFilterPromise = null; });
    });

    var prodTaxFilter = new TransColFilter({
        boxId       : 'taxFilterBox',
        triggerId   : 'taxFilter',
        filterKey   : 'Tax',
        activeClass : 'has-filter',
        onApply     : function () {
            var vals = prodTaxFilter.getState()['Tax'] || [];
            if (vals.length) Filter['Tax'] = vals; else delete Filter['Tax'];
            updateColumnHighlights();
            PageNo = 1;
            showProductPageDetails();
        }
    });

    // ── Category filter (TransColFilter) ────────────────────────────────────
    var categoryColFilter = new TransColFilter({
        boxId        : 'categoryFilterBox',
        triggerId    : 'categoryFilter',
        filterKey    : 'Category',
        activeClass  : 'text-primary',
        onBeforeShow : function () {
            CategoryAppend.filterBox('#categoryFilterBox', _cfbConfig, Filter.Category || []);
        }
    });

    $(document).on('click', '.prod-status-toggle', function(e) {
        e.preventDefault();
        var uid       = $(this).data('uid');
        var newStatus = $(this).data('newstatus');
        var label     = newStatus == 1 ? 'Active' : 'In-Active';
        var icon      = newStatus == 1 ? 'ph ph-check-circle' : 'ph ph-x-circle';
        var color     = newStatus == 1 ? '#198754' : '#dc3545';
        Swal.fire({
            title: 'Change Status?',
            html: 'Mark this product as <strong style="color:' + color + ';">' + label + '</strong>?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: color,
            confirmButtonText: 'Yes, mark ' + label,
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Cancel',
        }).then(function(result) {
            if (result.isConfirmed) {
                toggleProductStatus(uid, newStatus);
            }
        });
    });

    $(document).on('click', '.addItem', function(e) {
        e.preventDefault();
        ProductForm.open('add', null, { onSaveSuccess: _prodPageSaveSuccess });
    });
    
    basePaginationFunc(ProdPag, function (pg, rl, f) { _prodClearSelectAll(); getProductDetails(pg, rl, f); });
    basePaginationFunc(GroupPag, getGroupDetails);
    baseRefreshPageFunc('.PageRefresh', showProductPageDetails);
    $('.PageRefresh').off('click').on('click', function(e) {
        e.preventDefault();
        SelectedUIDs = [];
        showProductPageDetails();
    });
    
    basePageHeaderFunc(ProdHeader, ProdTable, ProdRow);
    $(ProdHeader).on('click', function () { _prodUpdateSelectAllBanner(); });
    basePageHeaderFunc(GroupHeader, GroupTable, ProdRow);

    // ── Banner interactions (Items tab) ──
    $(document).on('click', '#prodSelectAllLink', function (e) {
        e.preventDefault();
        _prodSelectAllMode = true;
        _prodUpdateSelectAllBanner();
    });
    $(document).on('click', '#prodSelectAllClear', function (e) {
        e.preventDefault();
        SelectedUIDs = [];
        unSelectTableRecords(ProdTable, ProdRow);
        $(ProdHeader).prop('checked', false).prop('indeterminate', false);
        _prodClearSelectAll();
        MultipleDeleteOption();
    });

    $(document).on('change', ProdRow, function() {
        $(this).closest('tr').toggleClass('row-sel', $(this).is(':checked'));
        var activeTbl = (ActiveTabId === 'Groups') ? GroupTable : ProdTable;
        var activeHdr = (ActiveTabId === 'Groups') ? GroupHeader : ProdHeader;
        onClickOfCheckbox($(this), activeTbl, activeHdr, ProdRow);
        if (ActiveTabId === 'Item') _prodClearSelectAll();
        MultipleDeleteOption();
    });

    $(document).on('change', CatgRow, function() {
        $(this).closest('tr').toggleClass('row-sel', $(this).is(':checked'));
        onClickOfCheckbox($(this), CatgTable, CatgHeader, CatgRow);
        MultipleDeleteOption();
    });

    $(document).on('change', BrandRow, function() {
        $(this).closest('tr').toggleClass('row-sel', $(this).is(':checked'));
        onClickOfCheckbox($(this), BrandTable, BrandHeader, BrandRow);
        MultipleDeleteOption();
    });

    $(document).on('change', SizeRow, function() {
        $(this).closest('tr').toggleClass('row-sel', $(this).is(':checked'));
        onClickOfCheckbox($(this), SizeTable, SizeHeader, SizeRow);
        MultipleDeleteOption();
    });

    $(document).on('change', PLRow, function() {
        $(this).closest('tr').toggleClass('row-sel', $(this).is(':checked'));
        onClickOfCheckbox($(this), PLTable, PLHeader, PLRow);
        MultipleDeleteOption();
    });

    $(document).on('click', '.EditProduct', function(e) {
        e.preventDefault();
        var getValue      = $(this).data('uid');
        var isComposite   = parseInt($(this).data('iscomposite')) || 0;
        if (getValue) {
            if (isComposite === 1) {
                loadComboForEdit(getValue);
            } else {
                retrieveProductDetails(getValue, false);
            }
        }
    });

    $(document).on('click', '.CloneProduct', function(e) {
        e.preventDefault();
        var uid = $(this).data('uid');
        if (uid) { retrieveProductDetails(uid, true); }
    });


    $(document).on('click', '.DeleteProduct', function(e) {
        e.preventDefault();
        var GetId = $(this).data('productuid');
        if (GetId) {
            Swal.fire({
                title: "Do you want to delete the product?",
                text: "You won't be able to revert this!",
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
                cancelButtonColor: "#3085d6",
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteProduct(GetId);
                }
            });
        }
    });

    // Categories Page Coding Starts Here
    $(document).on('click', '.addCategory', function(e) {
        e.preventDefault();
        // Explicitly reset all fields for Add mode
        $('#categoryForm').trigger('reset');
        $('#CatgModalTitle').text('Add Category');
        $('.CatgSaveButton').text('Save');
        $('#CategoryUID').val(0);
        $('#CategoryName').val('');
        $('#CategoryDescription').val('');
        // Bind listeners once (no-op if already bound), then reset attachment state
        if (typeof _attachBindListeners === 'function') _attachBindListeners('Category');
        if (typeof _attachResetState    === 'function') _attachResetState('Category');
        $('#categoryModal').modal('show');
    });

    $('#categoryModal').on('shown.bs.modal', function() {
        $('#CategoryName').trigger('focus');
    });

    $('#categoryModal').on('hide.bs.modal', function() {
        $('#categoryModalDialog').removeClass('modal-md').addClass('modal-lg');
        if (!$(this).data('calledFromItemForm')) {
            formOpenCloseDefActions();
        }
    });
    
    basePaginationFunc(CatgPag, getCategoriesDetails);
    basePageHeaderFunc(CatgHeader, CatgTable, CatgRow);
    basePaginationFunc(BrandPag, getBrandsDetails);
    basePageHeaderFunc(BrandHeader, BrandTable, BrandRow);
    basePaginationFunc(SizePag, getSizesDetails);
    basePaginationFunc(PLPag, getPriceListDetails);
    basePageHeaderFunc(PLHeader, PLTable, PLRow);

    // ── Price List filter instances ───────────────────────────────────────────

    var plStatusColFilter = new TransColFilter({
        boxId      : 'plStatusFilterBox',
        triggerId  : 'plStatusFilter',
        filterKey  : 'StatusFilter',
        activeClass: 'has-filter',
        onApply    : function () {
            var vals = plStatusColFilter.getState()['StatusFilter'] || [];
            if (vals.length) Filter['StatusFilter'] = vals; else delete Filter['StatusFilter'];
            PageNo = 1;
            getPriceListDetails(PageNo, RowLimit, Filter);
        }
    });

    var plAssignedToColFilter = new TransColFilter({
        boxId      : 'plAssignedToFilterBox',
        triggerId  : 'plAssignedToFilter',
        filterKey  : 'AssignedToFilter',
        activeClass: 'has-filter',
        onApply    : function () {
            var vals = plAssignedToColFilter.getState()['AssignedToFilter'] || [];
            if (vals.length) Filter['AssignedToFilter'] = vals; else delete Filter['AssignedToFilter'];
            PageNo = 1;
            getPriceListDetails(PageNo, RowLimit, Filter);
        }
    });

    var plScopeColFilter = new TransColFilter({
        boxId      : 'plScopeFilterBox',
        triggerId  : 'plScopeFilter',
        filterKey  : 'ScopeFilter',
        activeClass: 'has-filter',
        onApply    : function () {
            var vals = plScopeColFilter.getState()['ScopeFilter'] || [];
            if (vals.length) Filter['ScopeFilter'] = vals; else delete Filter['ScopeFilter'];
            PageNo = 1;
            getPriceListDetails(PageNo, RowLimit, Filter);
        }
    });

    // ── Product filter for Categories tab ────────────────────────────────────
    var _prodCatgFilterLoaded = false;

    $(document).on('click', '#productCatgFilter', function () {
        if (_prodCatgFilterLoaded) return;
        ProductAppend.load(
            function (products) {
                _prodCatgFilterLoaded = true;
                prodCatgFilter.setItems(
                    products.map(function (p) {
                        return { value: String(p.id), label: p.text || p.itemName || '' };
                    })
                );
            },
            function () { _prodCatgFilterLoaded = false; }
        );
    });

    var prodCatgFilter = new TransColFilter({
        boxId      : 'productCatgFilterBox',
        triggerId  : 'productCatgFilter',
        filterKey  : 'ProductFilter',
        activeClass: 'has-filter',
        onApply    : function () {
            var vals = prodCatgFilter.getState()['ProductFilter'] || [];
            if (vals.length) Filter['ProductFilter'] = vals; else delete Filter['ProductFilter'];
            PageNo = 1;
            getCategoriesDetails(PageNo, RowLimit, Filter);
        }
    });

    // ── Product filter for Brands tab ────────────────────────────────────────
    var _brandProdFilterLoaded = false;

    $(document).on('click', '#brandProductFilter', function () {
        if (_brandProdFilterLoaded) return;
        ProductAppend.load(
            function (products) {
                _brandProdFilterLoaded = true;
                brandProductFilter.setItems(
                    products.map(function (p) {
                        return { value: String(p.id), label: p.text || p.itemName || '' };
                    })
                );
            },
            function () { _brandProdFilterLoaded = false; }
        );
    });

    var brandProductFilter = new TransColFilter({
        boxId      : 'brandProductFilterBox',
        triggerId  : 'brandProductFilter',
        filterKey  : 'ProductFilter',
        activeClass: 'has-filter',
        onApply    : function () {
            var vals = brandProductFilter.getState()['ProductFilter'] || [];
            if (vals.length) Filter['ProductFilter'] = vals; else delete Filter['ProductFilter'];
            PageNo = 1;
            getBrandsDetails(PageNo, RowLimit, Filter);
        }
    });

    // ── Last Updated filter — visible on all tabs ────────────────────────────
    var lastUpdatedFilter = document.getElementById('lastUpdatedFilterBox')
        ? new TransColFilter({
            boxId      : 'lastUpdatedFilterBox',
            triggerId  : 'lastUpdatedFilter',
            filterKey  : 'LastUpdatedFilter',
            activeClass: 'has-filter',
            onApply    : function () {
                var vals = lastUpdatedFilter.getState()['LastUpdatedFilter'] || [];
                if (vals.length) Filter['LastUpdatedFilter'] = vals; else delete Filter['LastUpdatedFilter'];
                PageNo = 1;
                showProductPageDetails();
            }
        })
        : null;


    $(document).on('click', '.editCategory', function(e) {
        e.preventDefault();
        var getVal   = $(this).data('uid');
        if (!getVal) return;

        var getName       = $(this).data('name');
        var getDesc       = $(this).data('description');
        var getAttachRaw  = $(this).data('attachments');   // already in DOM — no AJAX needed

        $('#categoryForm').trigger('reset');
        $('#CatgModalTitle').text('Edit Category');
        $('#CatgSaveButton').text('Update');

        $('#CategoryUID').val(getVal);
        $('#CategoryName').val(getName ? atob(getName) : '');
        $('#CategoryDescription').val(getDesc ? atob(getDesc) : '');

        // Bind listeners once, reset state, then load existing from DOM data — no AJAX
        if (typeof _attachBindListeners === 'function') _attachBindListeners('Category');
        if (typeof _attachResetState    === 'function') _attachResetState('Category');

        try {
            var attachments = typeof getAttachRaw === 'string' ? JSON.parse(getAttachRaw) : (getAttachRaw || []);
            if (attachments.length && _attachState['Category']) {
                // Map to the shape _attachRender expects: AttachUID, FileName, FileSize, Url
                _attachState['Category'].existing = attachments.map(function(a, i) {
                    return {
                        AttachUID : a.AttachUID || (1000 + i),
                        FileName  : a.name  || a.FileName  || '',
                        FilePath  : a.url   || a.FilePath  || '',
                        FileSize  : a.FileSize || 0,
                        Url       : a.url   || a.Url       || '',
                    };
                });
                if (typeof _attachRender === 'function') _attachRender('Category');
            }
        } catch(err) {}

        $('#categoryModal').modal('show');
    });

    $('#categoryForm').submit(function(e) {
        e.preventDefault();

        var formData    = new FormData($('#categoryForm')[0]);
        var CategoryUID = parseInt($('#CategoryUID').val() || 0);

        formData.append('PageNo',    PageNo);
        formData.append('RowLimit',  RowLimit);
        formData.append('ModuleId',  CategoryModuleId);
        if (Object.keys(Filter).length > 0) formData.append('Filter', JSON.stringify(Filter));

        // Append new attachment files directly into this request — no separate upload round trip
        if (typeof _attachState !== 'undefined' && _attachState['Category']) {
            (_attachState['Category'].newFiles || []).forEach(function(f) {
                formData.append('CatgAttachFiles[]', f, f.name);
            });
        }

        var $btn = $('#CatgSaveButton');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        var onDone = function() {
            $btn.prop('disabled', false).text(CategoryUID ? 'Update' : 'Save');
            $('#categoryModal').modal('hide');
        };

        if (CategoryUID === 0) {
            addCategoryDetails(formData, onDone);
        } else {
            editCategoryDetails(formData, onDone);
        }

    });

    $(document).on('click', '.DeleteCategory', function(e) {
        e.preventDefault();
        var GetId        = $(this).data('categoryuid');
        var productCount = parseInt($(this).data('productcount') || 0, 10);
        var catName      = $(this).data('categoryname') || 'this category';

        if (!GetId) return;

        // Block immediately — no server call needed, count is already in the DOM
        if (productCount > 0) {
            showToastNotification(
                '"' + catName + '" has ' + productCount + ' linked product' + (productCount > 1 ? 's' : '') + '. Remove the product link first before deleting.',
                'error'
            );
            return false;
        }

        Swal.fire({
            title: "Delete category?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonColor: "#3085d6",
        }).then((result) => {
            if (result.isConfirmed) {
                deleteCategory(GetId);
            }
        });
    });

    // ── Brands Page ─────────────────────────────────────────────────────────────
    var _brandIsDirty      = false;
    var _brandIsCreateMode = false;

    $(document).on('click', '.addBrand', function(e) {
        e.preventDefault();
        $('#brandForm').trigger('reset');
        $('#BrandModalTitle').text('Add Brand');
        $('#BrandSaveButton').text('Save');
        $('#BrandUID').val(0);
        $('#BrandName').val('');
        $('#BrandCode').val('');
        $('#BrandDescription').val('');
        if (typeof _attachBindListeners === 'function') _attachBindListeners('Brand');
        if (typeof _attachResetState    === 'function') _attachResetState('Brand');
        $('#brandModal').modal('show');
        _brandIsCreateMode = true;
        _brandIsDirty      = false;
    });

    $('#brandModal').on('shown.bs.modal', function() {
        $('#BrandName').trigger('focus');
    });

    $('#brandModal').on('hide.bs.modal', function(e) {
        if (_brandIsDirty && _brandIsCreateMode) {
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
                    _brandIsDirty      = false;
                    _brandIsCreateMode = false;
                    $('#brandModal').modal('hide');
                }
            });
            return;
        }
        _brandIsCreateMode = false;
        _brandIsDirty      = false;
        formOpenCloseDefActions();
    });

    $(document).on('input change', '#brandForm input, #brandForm textarea, #brandForm select', function () {
        if (_brandIsCreateMode) _brandIsDirty = true;
    });


    $(document).on('click', '.editBrand', function(e) {
        e.preventDefault();
        var getVal = $(this).data('uid');
        if (!getVal) return;

        var getName      = $(this).data('name');
        var getCode      = $(this).data('code');
        var getDesc      = $(this).data('description');
        var getAttachRaw = $(this).data('attachments');

        $('#brandForm').trigger('reset');
        $('#BrandModalTitle').text('Edit Brand');
        $('#BrandSaveButton').text('Update');

        $('#BrandUID').val(getVal);
        $('#BrandName').val(getName ? atob(getName) : '');
        $('#BrandCode').val(getCode ? atob(getCode) : '');
        $('#BrandDescription').val(getDesc ? atob(getDesc) : '');

        if (typeof _attachBindListeners === 'function') _attachBindListeners('Brand');
        if (typeof _attachResetState    === 'function') _attachResetState('Brand');

        try {
            var attachments = typeof getAttachRaw === 'string' ? JSON.parse(getAttachRaw) : (getAttachRaw || []);
            if (attachments.length && _attachState['Brand']) {
                _attachState['Brand'].existing = attachments.map(function(a, i) {
                    return {
                        AttachUID : a.AttachUID || (1000 + i),
                        FileName  : a.name  || a.FileName  || '',
                        FilePath  : a.url   || a.FilePath  || '',
                        FileSize  : a.FileSize || 0,
                        Url       : a.url   || a.Url       || '',
                    };
                });
                if (typeof _attachRender === 'function') _attachRender('Brand');
            }
        } catch(err) {}

        $('#brandModal').modal('show');
    });

    $('#brandForm').submit(function(e) {
        e.preventDefault();

        var formData = new FormData($('#brandForm')[0]);
        var BrandUID = parseInt($('#BrandUID').val() || 0);

        formData.append('PageNo',   PageNo);
        formData.append('RowLimit', RowLimit);
        if (Object.keys(Filter).length > 0) formData.append('Filter', JSON.stringify(Filter));

        if (typeof _attachState !== 'undefined' && _attachState['Brand']) {
            (_attachState['Brand'].newFiles || []).forEach(function(f) {
                formData.append('BrandAttachFiles[]', f, f.name);
            });
        }

        var $btn = $('#BrandSaveButton');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        var onDone = function() {
            $btn.prop('disabled', false).text(BrandUID ? 'Update' : 'Save');
            _brandIsDirty      = false;
            _brandIsCreateMode = false;
            $('#brandModal').modal('hide');
        };

        if (BrandUID === 0) {
            addBrandDetails(formData, onDone);
        } else {
            editBrandDetails(formData, onDone);
        }
    });

    $(document).on('click', '.DeleteBrand', function(e) {
        e.preventDefault();
        var GetId        = $(this).data('branduid');
        var productCount = parseInt($(this).data('productcount') || 0, 10);
        var brandName    = $(this).data('brandname') || 'this brand';

        if (!GetId) return;

        if (productCount > 0) {
            showToastNotification(
                '"' + brandName + '" has ' + productCount + ' linked product' + (productCount > 1 ? 's' : '') + '. Remove the product link first before deleting.',
                'error'
            );
            return false;
        }

        Swal.fire({
            title: "Delete brand?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonColor: "#3085d6",
        }).then((result) => {
            if (result.isConfirmed) {
                deleteBrand(GetId);
            }
        });
    });

    $('#btnSyncBrandsCache').click(function(e) {
        e.preventDefault();
        $.ajax({
            url    : global_services_url + 'api/products/syncBrandsCache',
            method : 'POST',
            cache  : false,
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            success: function(r) {
                showToastNotification(r.Message || 'Brands cache synced.', r.Error ? 'error' : 'success');
            }
        });
    });

    // ── Sizes Page ─────────────────────────────────────────────────────────────
    var _sizeIsDirty      = false;
    var _sizeIsCreateMode = false;

    $(document).on('click', '.addSize', function(e) {
        e.preventDefault();
        $('#sizeForm').trigger('reset');
        $('#SizeModalTitle').text('Add Size');
        $('#SizeSaveButton').text('Save');
        $('#SizeUID').val(0);
        $('#SizeDimensionUOM').val('');
        $('#SizeWeightUOM').val('');
        $('#sizeModal').modal('show');
        _sizeIsCreateMode = true;
        _sizeIsDirty      = false;
    });

    $('#sizeModal').on('shown.bs.modal', function() {
        $('#SizeName').trigger('focus');
    });

    $('#sizeModal').on('hide.bs.modal', function(e) {
        if (_sizeIsDirty && _sizeIsCreateMode) {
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
                    _sizeIsDirty      = false;
                    _sizeIsCreateMode = false;
                    $('#sizeModal').modal('hide');
                }
            });
            return;
        }
        _sizeIsCreateMode = false;
        _sizeIsDirty      = false;
        formOpenCloseDefActions();
    });

    $(document).on('input change', '#sizeForm input', function () {
        if (_sizeIsCreateMode) _sizeIsDirty = true;
    });

    $(document).on('click', '.editSize', function(e) {
        e.preventDefault();
        var $el = $(this);
        var getVal = $el.data('uid');
        if (!getVal) return;

        $('#sizeForm').trigger('reset');
        $('#SizeModalTitle').text('Edit Size');
        $('#SizeSaveButton').text('Update');

        $('#SizeUID').val(getVal);
        $('#SizeName').val($el.data('name')        ? atob($el.data('name'))        : '');
        $('#SizeCode').val($el.data('code')        ? atob($el.data('code'))        : '');
        $('#SizeDescription').val($el.data('description') ? atob($el.data('description')) : '');
        $('#SizeLength').val($el.data('length')    || '');
        $('#SizeWidth').val($el.data('width')      || '');
        $('#SizeHeight').val($el.data('height')    || '');
        $('#SizeDepth').val($el.data('depth')      || '');
        $('#SizeDiameter').val($el.data('diameter') || '');
        $('#SizeThickness').val($el.data('thickness') || '');
        $('#SizeWeight').val($el.data('weight')    || '');
        $('#SizeDimensionUOM').val($el.data('dimensionuom') || '');
        $('#SizeWeightUOM').val($el.data('weightuom') || '');

        $('#sizeModal').modal('show');
    });

    $('#sizeForm').submit(function(e) {
        e.preventDefault();

        var SizeUID  = parseInt($('#SizeUID').val() || 0);
        var formData = {};
        $.each($(this).serializeArray(), function(_, f) { formData[f.name] = f.value; });
        formData.SizeUID   = SizeUID;
        formData.PageNo    = PageNo;
        formData.RowLimit  = RowLimit;
        formData[CsrfName] = CsrfToken;
        if (Object.keys(Filter).length > 0) formData.Filter = JSON.stringify(Filter);

        var $btn = $('#SizeSaveButton');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

        var onDone = function(insertId) {
            $btn.prop('disabled', false).text(SizeUID ? 'Update' : 'Save');
            _sizeIsDirty      = false;
            _sizeIsCreateMode = false;
            if (SizeUID === 0 && insertId) {
                $(document).trigger('r2k:sizeAdded', { SizeUID: insertId, SizeName: formData.SizeName });
            }
            $('#sizeModal').modal('hide');
        };

        if (SizeUID === 0) {
            addSizeListDetails(formData, onDone);
        } else {
            editSizeListDetails(formData, onDone);
        }
    });

    $(document).on('click', '.DeleteSize', function(e) {
        e.preventDefault();
        var GetId        = $(this).data('sizeuid');
        var productCount = parseInt($(this).data('productcount') || 0, 10);
        var sizeName     = $(this).data('sizename') || 'this size';

        if (!GetId) return;

        if (productCount > 0) {
            showToastNotification(
                '"' + sizeName + '" has ' + productCount + ' linked product' + (productCount > 1 ? 's' : '') + '. Remove the product link first before deleting.',
                'error'
            );
            return false;
        }

        Swal.fire({
            title: 'Delete size?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonColor: '#3085d6',
        }).then((result) => {
            if (result.isConfirmed) {
                deleteSizeItem(GetId);
            }
        });
    });

    $('#btnSyncSizesCache').click(function(e) {
        e.preventDefault();
        var $icon = $(this).find('i');
        $icon.removeClass('ph-cloud-arrow-up').addClass('ph-spinner-gap ph-spin');
        $.ajax({
            url    : global_services_url + 'api/products/syncSizesCache',
            method : 'POST',
            cache  : false,
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            success: function(r) {
                showToastNotification(r.Message || 'Sizes cache synced.', r.Error ? 'error' : 'success');
            },
            error: function() {
                showToastNotification('Failed to sync sizes cache.', 'error');
            },
            complete: function() {
                $icon.removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            }
        });
    });

    if (window.location.search.indexOf('action=create') !== -1) {
        $('#NewItem').trigger('click');
    }

    /**
     * Called by the Quick Create handler in default.js when the user is already
     * on this page. Returns true if the create modal was opened, false if the
     * caller should navigate instead (e.g. we're on Categories/Brands tab).
     * @returns {boolean}
     */
    window._qcPageCreate = function () {
        if ($('#NewItem').hasClass('d-none')) return false;
        $('#NewItem').trigger('click');
        return true;
    };

    showProductPageDetails();
    if (_prodShowStats) { loadProductStats(); }

});

// ── Price List Modal ────────────────────────────────────────────────────────

var _plFpFrom, _plFpTo;
var _plRuleSeq        = 0;
var _plCustomerTypes  = null; // null = not yet fetched; Array = cached (may be empty)
var _plGroupsCache    = null; // null = not yet fetched; Array = cached
var _plProductCache   = null; // null = not yet loaded; Array = full product list from Upstash/AJAX
var _plTierHeadHtml   = '';   // cached thead HTML for tier sub-tables inside product blocks
var _plCurSym              = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';
var _plBelowPurchaseAction = '<?php echo addslashes($JwtData->TransSettings->BelowPurchasePriceAction ?? 'warn'); ?>';
var _prodShowStats         = <?php echo (int)(($JwtData->GenSettings->ShowStats ?? 1) == 1); ?>;
var _ppListDateFormat      = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
var _ppCurSym              = '<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>';
var _ppDecPlaces           = <?php echo (int)($JwtData->GenSettings->DecimalPlaces ?? 2); ?>;
var _ppOrgName    = <?php echo json_encode((string)($JwtData->Org->OrgName        ?? '')); ?>;
var _ppOrgPhone   = <?php echo json_encode((string)($JwtData->Org->OrgMobile      ?? ($JwtData->Org->MobileNumber ?? ''))); ?>;
var _ppOrgEmail   = <?php echo json_encode((string)($JwtData->Org->EmailAddress   ?? '')); ?>;
var _ppOrgGSTIN   = <?php echo json_encode((string)($JwtData->Org->GSTIN          ?? '')); ?>;
var _ppOrgAddress = <?php $_b2 = (string)($JwtData->Org->BLine2 ?? ''); echo json_encode(trim((string)($JwtData->Org->BLine1 ?? '') . ($_b2 ? ', ' . $_b2 : ''))); ?>;
var _ppOrgCity    = <?php echo json_encode((string)($JwtData->Org->BCityText      ?? '')); ?>;
var _ppOrgState   = <?php echo json_encode((string)($JwtData->Org->StateName      ?? '')); ?>;
var _ppOrgPincode = <?php echo json_encode((string)($JwtData->Org->BPincode       ?? '')); ?>;

/**
 * Load all products via ProductAppend (Upstash → AJAX fallback), cached after first load.
 * @param {Function} callback  receives Array of product objects
 * @returns {void}
 */
function _loadPlProducts(callback) {
    if (_plProductCache) { callback(_plProductCache); return; }
    ProductAppend.load(
        function (products) { _plProductCache = products; callback(products); },
        function ()         { callback([]); }
    );
}

/**
 * Fetch variant list for a product (used in price list rule blocks).
 * @param {number}   productUID
 * @param {Function} cb  Called with array of {VariantUID:number, Label:string}
 * @returns {void}
 */
function _fetchPLVariants(productUID, cb) {
    if (_plProductCache) {
        for (var _vi = 0; _vi < _plProductCache.length; _vi++) {
            if (_plProductCache[_vi].id === productUID) {
                cb(_plProductCache[_vi].variants || []);
                return;
            }
        }
    }
    $.ajax({
        url    : global_services_url + 'api/products/getProductVariantsForPricelist',
        method : 'GET',
        cache  : false,
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : {
            orgId     : parseInt(JwtData.Org.OrgUID, 10),
            ProductUID: productUID,
        },
        success: function (r) { cb(r.Error ? [] : (r.Variants || [])); },
        error  : function ()  { cb([]); }
    });
}

/**
 * Update the Price Lists tab count badge.
 * @param {number} n
 * @returns {void}
 */
function _updatePLCount(n) {
    var $badge = $('#priceListTotalCount');
    if (!$badge.length) return;
    if (n > 0) $badge.text(n).removeClass('d-none');
    else       $badge.text('').addClass('d-none');
}

/**
 * Apply a price list AJAX response — refreshes table, pagination, and count badge.
 * @param {Object} response
 * @returns {void}
 */
function _applyPLResponse(response) {
    $(PLPag).html(response.Pagination);
    $(PLTable + ' tbody').html(response.List);
    if (typeof response.TotalCount !== 'undefined') {
        _updatePLCount(response.TotalCount);
        updateProductsListSummary(response.TotalCount, PageNo, RowLimit, 'PriceLists');
    }
    headerCheckboxTrueFalse(PLTable, PLHeader, PLRow);
    MultipleDeleteOption();
    $(window).trigger('scroll');
}

// ── Date pickers ─────────────────────────────────────────────────────────────

/**
 * @returns {void}
 */
function _initPLDatePickers() {
    if (typeof flatpickr === 'undefined') return;
    var _fmt = (typeof _transFormDateFormat !== 'undefined' && _transFormDateFormat) ? _transFormDateFormat : 'd-m-Y';
    if (_plFpFrom) _plFpFrom.destroy();
    if (_plFpTo)   _plFpTo.destroy();
    _plFpFrom = flatpickr('#PLValidFrom', {
        dateFormat: 'Y-m-d', altInput: true, altFormat: _fmt,
        static: true, position: 'below left',
        onChange: function (s) { $('#PLValidFromRaw').val(s.length ? s[0].toISOString().slice(0, 10) : ''); }
    });
    _plFpTo = flatpickr('#PLValidTo', {
        dateFormat: 'Y-m-d', altInput: true, altFormat: _fmt,
        static: true, position: 'below left',
        onChange: function (s) { $('#PLValidToRaw').val(s.length ? s[0].toISOString().slice(0, 10) : ''); }
    });
}

// ── Customer Groups loader ────────────────────────────────────────────────────

/**
 * Load customer groups from /customers/getGroupsForDropdown and populate
 * the #PLCustomerGroups Select2. Cached for the lifetime of the page.
 * @param {function} [callback]  called once options are ready (or immediately if already cached)
 * @returns {void}
 */
function _loadPLGroups(callback) {
    if (_plGroupsCache !== null) {
        if (typeof callback === 'function') callback();
        return;
    }

    var $sel = $('#PLCustomerGroups');
    $sel.prop('disabled', true).next('.select2-container').css('opacity', .5);

    function _applyGroups(groups) {
        _plGroupsCache = groups;
        $sel.empty();
        $.each(groups, function (_, g) {
            $sel.append($('<option>').val(g.GroupUID).text(g.GroupName));
        });
        $sel.prop('disabled', false).next('.select2-container').css('opacity', '');
        $sel.trigger('change.select2');
        if (typeof callback === 'function') callback();
    }

    function _fetchFromServer() {
        $.ajax({
            url: '/customers/getGroupsForDropdown', method: 'GET', cache: false,
            success: function (r) {
                _applyGroups((!r.Error && r.Groups && r.Groups.length) ? r.Groups : []);
            },
            error: function () {
                _plGroupsCache = [];
                $sel.prop('disabled', false).next('.select2-container').css('opacity', '');
                showToastNotification('Failed to load customer groups.', 'error');
                if (typeof callback === 'function') callback();
            }
        });
    }

    if (typeof UpstashService !== 'undefined' && UpstashService.isEnabled()) {
        UpstashService.hgetall(UpstashService.orgKey('customer-groups')).then(function (map) {
            if (map && Object.keys(map).length > 0) {
                var groups = Object.values(map)
                    .map(function (v) { return typeof v === 'string' ? JSON.parse(v) : v; })
                    .sort(function (a, b) { return (a.GroupName || '').localeCompare(b.GroupName || ''); });
                _applyGroups(groups);
            } else {
                _fetchFromServer();
            }
        }).catch(function () { _fetchFromServer(); });
    } else {
        _fetchFromServer();
    }
}

// ── Customer loader for #PLCustomers Select2 ─────────────────────────────────

/**
 * Load customers into #PLCustomers Select2.
 * Tries Upstash orgKey('customers') first; falls back to AJAX.
 * Page-level cache: _plCustomersCache persists across modal opens.
 * @param {function} [callback]  called once options are ready (or immediately if already cached)
 * @returns {void}
 */
var _plCustomersCache = null;

function _loadPLCustomers(callback) {
    if (_plCustomersCache !== null) {
        if (typeof callback === 'function') callback();
        return;
    }

    var $sel = $('#PLCustomers');
    $sel.prop('disabled', true).next('.select2-container').css('opacity', .5);

    /**
     * @param {Array<{id: number, text: string}>} items
     * @returns {void}
     */
    function _populate(items) {
        _plCustomersCache = items;
        $sel.empty();
        $.each(items, function (_, c) {
            $sel.append($('<option>').val(c.id).text(c.text));
        });
        $sel.prop('disabled', false).next('.select2-container').css('opacity', '');
        $sel.trigger('change.select2');
        if (typeof callback === 'function') callback();
    }

    /**
     * @returns {void}
     */
    function _fallback() {
        $.ajax({
            url: '/customers/getCustomerSearchList', method: 'GET', cache: false,
            data: { limit: 500, page: 1, search: '' },
            success: function (r) {
                var rows = (!r.Error && r.Data && r.Data.length) ? r.Data : [];
                _populate(rows.map(function (c) {
                    return { id: c.CustomerUID, text: c.Name || c.CustomerName || '' };
                }));
            },
            error: function () {
                _plCustomersCache = [];
                $sel.prop('disabled', false).next('.select2-container').css('opacity', '');
                showToastNotification('Failed to load customers.', 'error');
                if (typeof callback === 'function') callback();
            }
        });
    }

    if (typeof UpstashService === 'undefined' || !UpstashService.isEnabled()) {
        _fallback(); return;
    }

    UpstashService.hgetall(UpstashService.orgKey('customers'))
        .then(function (map) {
            if (!map || typeof map !== 'object' || !Object.keys(map).length) {
                _fallback(); return;
            }
            var items = [];
            Object.keys(map).forEach(function (uid) {
                var c = map[uid];
                var name = c.Name || c.CustomerName || '';
                if (name) items.push({ id: parseInt(uid, 10), text: name });
            });
            items.sort(function (a, b) { return a.text.localeCompare(b.text); });
            _populate(items);
        })
        .catch(_fallback);
}

// ── Customer Types loader ─────────────────────────────────────────────────────

/**
 * Load customer types from Upstash (r2k-customer-types) with AJAX fallback.
 * Calls callback immediately when already cached.
 * @param {function(Array): void} callback
 * @returns {void}
 */
function _loadCustTypes(callback) {
    if (_plCustomerTypes !== null) { callback(_plCustomerTypes); return; }

    /**
     * @param {Array} types
     * @returns {void}
     */
    function _done(types) {
        _plCustomerTypes = types;
        callback(types);
    }

    /**
     * @returns {void}
     */
    function _fallback() {
        $.ajax({ url: '/customers/getCustomerTypes', method: 'GET', cache: false,
            success: function (r) { _done(!r.Error && r.Data ? r.Data : []); },
            error:   function ()  { _done([]); }
        });
    }

    UpstashService.get(UpstashService.globalKey('customer-types'))
        .then(function (d) { (d && Array.isArray(d) && d.length) ? _done(d) : _fallback(); })
        .catch(_fallback);
}

// ── Build Global Discount table (All Products scope) ─────────────────────────

/**
 * Renders one row per customer type (or one row for Specific Customers).
 * @param {Array}   types
 * @param {boolean} isSpecific  true = "Specific Customers" selected
 * @returns {void}
 */
function _buildGlobalTable(types, isSpecific) {
    var curSym   = $('<span>').text(_plCurSym).html();
    var typeOpts = '<option value="Percentage">% Discount</option>'
        + '<option value="Fixed">Fixed Discount (' + curSym + ')</option>'
        + '<option value="NoDiscount">No Discount</option>';
    var html = '';

    if (isSpecific || !types || !types.length) {
        html = '<tr data-ctuid="0">'
            + '<td class="text-muted r2k-text-md">All Selected Customers</td>'
            + '<td><select class="form-select form-select-sm pl-global-type">' + typeOpts + '</select></td>'
            + '<td><div class="input-group input-group-sm">'
            +   '<span class="input-group-text pl-global-sym">%</span>'
            +   '<input type="number" class="form-control pl-global-val" min="0" step="' + _plDecStep() + '" placeholder="0" value="0">'
            + '</div></td></tr>';
    } else {
        $.each(types, function (_, t) {
            var uid = parseInt(t.CustomerTypeUID);
            var lbl = $('<span>').text(t.TypeName).html();
            html += '<tr data-ctuid="' + uid + '">'
                + '<td class="fw-semibold">' + lbl + '</td>'
                + '<td><select class="form-select form-select-sm pl-global-type">' + typeOpts + '</select></td>'
                + '<td><div class="input-group input-group-sm">'
                +   '<span class="input-group-text pl-global-sym">%</span>'
                +   '<input type="number" class="form-control pl-global-val" min="0" step="' + _plDecStep() + '" placeholder="0" value="0">'
                + '</div></td></tr>';
        });
    }

    $('#PLGlobalBody').html(html);
    $('#PLGlobalLoading').addClass('d-none');
    $('#PLGlobalTableWrap').removeClass('d-none');
}

// ── Build Price Rules table header (Specific Products scope) ─────────────────

/**
 * Generates CustomerType columns dynamically in the price rules thead.
 * @param {Array}   types
 * @param {boolean} isSpecific  true = "Specific Customers" selected
 * @returns {void}
 */
/**
 * Build the thead HTML for a tier sub-table (MinQty | MaxQty | CT prices | Remove).
 * @param {Array}   types
 * @param {boolean} isSpecific
 * @returns {string}
 */
function _buildTierHead(types, isSpecific) {
    var curSym = $('<span>').text(_plCurSym).html();
    var th = '<tr>'
        + '<th style="width:80px;">Min Qty</th>'
        + '<th style="width:80px;">Max Qty</th>';
    if (isSpecific || !types || !types.length) {
        th += '<th style="min-width:100px;">Price (' + curSym + ')</th>';
    } else {
        $.each(types, function (_, t) {
            th += '<th style="min-width:100px;">'
                + $('<span>').text(t.TypeName).html()
                + '<br><small class="r2k-text-sm" style="font-weight:400">price (' + curSym + ')</small>'
                + '</th>';
        });
    }
    th += '<th style="width:32px;"></th></tr>';
    return th;
}

/**
 * Cache the tier thead HTML and push it into all existing product block tables.
 * Variant-mode blocks get the variant thead; tier-mode blocks get the tier thead.
 * @param {Array}   types
 * @param {boolean} isSpecific
 * @returns {void}
 */
function _buildRulesHeader(types, isSpecific) {
    _plTierHeadHtml = _buildTierHead(types, isSpecific);
    $('.pl-prod-block[data-mode="tier"] .pl-tiers-thead').html(_plTierHeadHtml);
    $('.pl-prod-block[data-mode="variant"] .pl-var-section .pl-tiers-thead').html(_plTierHeadHtml);
    $('#PLRulesLoading').addClass('d-none');
}

// ── Scope toggle ─────────────────────────────────────────────────────────────

$(document).on('change', 'input[name="PLScope"]', function () {
    var isSpecific = $(this).val() === 'Specific';
    $('#PLGlobalSection').toggleClass('d-none', isSpecific);
    $('#PLRulesSection').toggleClass('d-none', !isSpecific);
    if (isSpecific && _plCustomerTypes === null) {
        $('#PLRulesLoading').removeClass('d-none');
        $('#PLRulesTableWrap').addClass('d-none');
    }
});

// ── Assigned To toggle ────────────────────────────────────────────────────────

$(document).on('change', 'input[name="PLAssignedTo"]', function () {
    var val        = $(this).val();
    var isSpecific = val === 'Customers';
    $('#PLGroupsRow').toggleClass('d-none', val !== 'Groups');
    $('#PLSpecificCustRow').toggleClass('d-none', val !== 'Customers');
    if (val === 'Groups')     _loadPLGroups();
    if (val === 'Customers')  _loadPLCustomers();
    if (_plCustomerTypes !== null) {
        _buildGlobalTable(_plCustomerTypes, isSpecific);
        _buildRulesHeader(_plCustomerTypes, isSpecific);
        $('#PLProductBlocksWrap .pl-prod-block').remove();
        _syncRulesEmpty();
    }
});

// ── Global discount symbol update ─────────────────────────────────────────────

$(document).on('change', '.pl-global-type', function () {
    var val = $(this).val();
    var sym = val === 'Percentage' ? '%' : (val === 'NoDiscount' ? '—' : _plCurSym);
    var $tr = $(this).closest('tr');
    $tr.find('.pl-global-sym').text(sym);
    $tr.find('.pl-global-val').prop('disabled', val === 'NoDiscount');
    if (val === 'NoDiscount') $tr.find('.pl-global-val').val('0');
});
$(document).on('keydown', '.pl-global-val, .pl-ct-price', function (e) {
    if (!/^\d$/.test(e.key)) return;
    var dec = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
    var raw = this.value;
    var dot = raw.indexOf('.');
    if (dot === -1) return;
    if ((raw.length - dot - 1) >= dec) e.preventDefault();
});
$(document).on('blur', '.pl-global-val', function () {
    var v = parseFloat(this.value);
    if (isNaN(v) || v < 0) v = 0;
    this.value = _plSmartDec(v);
});
$(document).on('blur', '.pl-ct-price', function () {
    var self = this;
    var v    = parseFloat(this.value);
    if (isNaN(v) || v < 0) { this.value = ''; return; }
    this.value  = _plSmartDec(v);
    var entered = parseFloat(this.value);
    if (!entered || !_plProductCache || (_plBelowPurchaseAction !== 'strict' && _plBelowPurchaseAction !== 'warn')) return;
    var $block  = $(this).closest('.pl-prod-block');
    var prodUID = parseInt($block.find('.pl-prod-uid').val() || 0, 10);
    if (!prodUID) return;
    var prodObj = null;
    for (var _bi = 0; _bi < _plProductCache.length; _bi++) {
        if (parseInt(_plProductCache[_bi].id, 10) === prodUID) { prodObj = _plProductCache[_bi]; break; }
    }
    if (!prodObj || !(prodObj.purchasePrice > 0)) return;
    var dec   = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
    var effPP = (prodObj.purchasePriceTaxUID === 1)
        ? prodObj.purchasePrice
        : prodObj.purchasePrice * (1 + (prodObj.taxPercent || 0) / 100);
    if (entered < effPP) {
        var msg = 'Price (' + _plCurSym + entered.toFixed(dec) + ') is below purchase cost (' + _plCurSym + effPP.toFixed(dec) + ').';
        if (_plBelowPurchaseAction === 'strict') {
            self.value = '';
            showToastNotification(msg + ' Value cleared.', 'error');
        } else {
            showToastNotification(msg, 'warning');
        }
    }
});

// ── Price Rules table ─────────────────────────────────────────────────────────

/**
 * @returns {void}
 */
function _syncRulesEmpty() {
    $('#PLRulesEmpty').toggleClass('d-none', $('#PLProductBlocksWrap .pl-prod-block').length > 0);
}

$(document).on('focusin', '.pl-prod-block .pl-max-qty, .pl-prod-block .pl-ct-price', function () {
    var $block = $(this).closest('.pl-prod-block');
    if (!parseInt($block.find('.pl-prod-uid').val() || 0, 10)) {
        var self = this;
        setTimeout(function () { $(self).blur(); }, 0);
        showToastNotification('Select a product before entering prices.', 'warning');
    }
});

/**
 * Build one price-input cell (shared by tier rows and variant-tier rows).
 * @param {number} ctUID
 * @param {string} pv        saved price string (empty = blank)
 * @param {string} curSym    HTML-escaped currency symbol
 * @param {number} dec       decimal places
 * @param {number} maxLen    max price length
 * @returns {string}
 */
function _plBuildPriceCell(ctUID, pv, curSym, dec, maxLen) {
    return '<td><div class="input-group input-group-sm">'
        + '<span class="input-group-text">' + curSym + '</span>'
        + '<input type="text" class="form-control form-control-sm pl-ct-price" data-ctuid="' + ctUID + '"'
        + ' value="' + (pv || '') + '" placeholder="0.00"'
        + ' onkeydown="return handleDotOnly(event)"'
        + ' oninput="validatePriceInput(this,' + maxLen + ',' + dec + ')"'
        + ' onpaste="handlePricePaste(event,' + maxLen + ',' + dec + ')"'
        + ' ondrop="handlePriceDrop(event,' + maxLen + ',' + dec + ')">'
        + '</div></td>';
}

/**
 * Add one price-tier row to a product block's tier tbody.
 * @param {jQuery} $tbody
 * @param {Object} [tierData]  {MinQty, MaxQty, Prices:{ctUID:value}}
 * @returns {void}
 */
function _plAddTierRow($tbody, tierData) {
    var types      = _plCustomerTypes || [];
    var isSpecific = $('input[name="PLAssignedTo"]:checked').val() === 'Customers';
    var t          = tierData || {};
    var maxVal     = (t.MaxQty !== null && t.MaxQty !== undefined && t.MaxQty !== 0) ? t.MaxQty : '';
    var curSym     = $('<span>').text(_plCurSym).html();
    var dec        = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
    var maxLen     = 28; /* decimal(18,8) → 18 integer digits + 10 buffer */

    var priceCells = '';
    if (isSpecific || !types.length) {
        var pv0 = (t.Prices && t.Prices[0] !== undefined) ? t.Prices[0] : '';
        priceCells = _plBuildPriceCell(0, pv0, curSym, dec, maxLen);
    } else {
        $.each(types, function (_, ct) {
            var uid = parseInt(ct.CustomerTypeUID);
            var pv  = (t.Prices && t.Prices[uid] !== undefined) ? t.Prices[uid] : '';
            priceCells += _plBuildPriceCell(uid, pv, curSym, dec, maxLen);
        });
    }

    $tbody.append(
        '<tr class="pl-tier-row">'
        + '<td><input type="number" class="form-control form-control-sm pl-min-qty bg-light" value="' + (t.MinQty || 1) + '" min="1" step="1" readonly tabindex="-1"></td>'
        + '<td><input type="number" class="form-control form-control-sm pl-max-qty" value="' + maxVal + '" min="1" step="1" placeholder="—"'
        +     ' onblur="var v=parseInt(this.value,10);if(isNaN(v)||v<=0)this.value=\'\';">'
        + '</td>'
        + priceCells
        + '<td class="text-center"><button type="button" class="btn btn-sm btn-link text-danger pl-remove-tier-btn p-0" title="Remove tier"><i class="ph ph-minus-circle"></i></button></td>'
        + '</tr>'
    );
}

/**
 * Switch a product block to variant mode — one sub-section per variant.
 * @param {jQuery} $block
 * @param {Array<{VariantUID:number,Label:string,Tiers?:Array}>} variants
 * @returns {void}
 */
function _activateVariantMode($block, variants) {
    var types    = _plCustomerTypes || [];
    var isSpec   = $('input[name="PLAssignedTo"]:checked').val() === 'Customers';
    var headHtml = _buildTierHead(types, isSpec);

    $block.find('.pl-block-header .pl-add-tier-btn').addClass('d-none');
    $block.find('.pl-tier-table-wrap').addClass('d-none');
    var $sections = $block.find('.pl-variant-sections').empty().removeClass('d-none');

    $.each(variants, function (_, v) {
        var labelHtml = $('<span>').text(v.Label).html();
        var $section = $(
            '<div class="pl-var-section border-bottom" data-variant-uid="' + v.VariantUID + '">'
            + '<div class="pl-var-section-header d-flex align-items-center justify-content-between px-2 py-1">'
            +   '<span class="fw-semibold small text-muted">' + labelHtml + '</span>'
            +   '<button type="button" class="btn btn-sm btn-outline-primary pl-add-tier-btn py-0">'
            +     '<i class="ph ph-plus me-1"></i>Add Tier'
            +   '</button>'
            + '</div>'
            + '<div class="table-responsive">'
            +   '<table class="table table-sm table-bordered align-middle mb-0">'
            +     '<thead class="r2k-thead pl-tiers-thead">' + headHtml + '</thead>'
            +     '<tbody class="pl-tiers-body"></tbody>'
            +   '</table>'
            + '</div>'
            + '</div>'
        );
        $sections.append($section);
        var $tbody = $section.find('.pl-tiers-body');
        var tiers  = (v.Tiers && v.Tiers.length) ? v.Tiers : [{ MinQty: 1, Prices: {} }];
        $.each(tiers, function (_, tier) { _plAddTierRow($tbody, tier); });
    });

    $block.data('mode', 'variant');
}

/**
 * Switch a product block to tier mode — single flat table with block-level Add Tier.
 * @param {jQuery} $block
 * @returns {void}
 */
function _activateTierMode($block) {
    $block.find('.pl-block-header .pl-add-tier-btn').removeClass('d-none');
    $block.find('.pl-tier-table-wrap').removeClass('d-none');
    $block.find('.pl-variant-sections').addClass('d-none').empty();
    $block.data('mode', 'tier');
}

/**
 * Add a product block card to the rules section.
 * Product is always pre-selected (from search panel or edit restore).
 * @param {Object} data  {ProductUID:number, ProductName:string, variants?:Array, VariantRows?:Array, Tiers?:Array}
 * @returns {void}
 */
function plAddProductBlock(data) {
    if (_plCustomerTypes === null) {
        showToastNotification('Customer types are still loading. Please wait a moment.', 'warning');
        return;
    }

    _plRuleSeq++;
    var d        = data || {};
    var nameHtml = d.ProductName
        ? $('<span>').text(d.ProductName).html()
        : '<em class="text-muted">Unknown product</em>';

    var $block = $(
        '<div class="pl-prod-block card border mb-2" data-seq="' + _plRuleSeq + '" data-mode="tier">'
        + '<div class="pl-block-header d-flex align-items-center gap-2 p-2 border-bottom">'
        +   '<input type="hidden" class="pl-prod-uid" value="' + (d.ProductUID || 0) + '">'
        +   '<span class="pl-prod-name fw-semibold flex-grow-1 text-truncate">' + nameHtml + '</span>'
        +   '<button type="button" class="btn btn-sm btn-outline-secondary pl-pick-product-btn flex-shrink-0" title="Change product">'
        +     '<i class="ph ph-note-pencil"></i>'
        +   '</button>'
        +   '<button type="button" class="btn btn-sm btn-outline-primary pl-add-tier-btn flex-shrink-0">'
        +     '<i class="ph ph-plus me-1"></i>Add Tier'
        +   '</button>'
        +   '<button type="button" class="btn btn-sm btn-link text-danger p-0 pl-remove-block-btn flex-shrink-0" title="Remove product">'
        +     '<i class="ph ph-trash"></i>'
        +   '</button>'
        + '</div>'
        + '<div class="pl-tier-table-wrap table-responsive">'
        +   '<table class="table table-sm table-bordered align-middle mb-0">'
        +     '<thead class="r2k-thead pl-tiers-thead">' + _plTierHeadHtml + '</thead>'
        +     '<tbody class="pl-tiers-body"></tbody>'
        +   '</table>'
        + '</div>'
        + '<div class="pl-variant-sections d-none"></div>'
        + '</div>'
    );

    $('#PLProductBlocksWrap').append($block);

    var variantList = d.VariantRows || d.variants || [];

    if (variantList.length) {
        _activateVariantMode($block, variantList);
    } else if (d.Tiers && d.Tiers.length) {
        $.each(d.Tiers, function (_, tier) { _plAddTierRow($block.find('.pl-tiers-body'), tier); });
    } else {
        _plAddTierRow($block.find('.pl-tiers-body'), null);
    }

    _syncRulesEmpty();
}

// Remove an entire product block
$(document).on('click', '.pl-remove-block-btn', function () {
    $(this).closest('.pl-prod-block').remove();
    _syncRulesEmpty();
});

// Remove a single tier row
$(document).on('click', '.pl-remove-tier-btn', function () {
    var $block   = $(this).closest('.pl-prod-block');
    var $section = $(this).closest('.pl-var-section');
    $(this).closest('.pl-tier-row').remove();
    if ($section.length) {
        // Variant sub-section: always keep at least one empty row per variant
        if (!$section.find('.pl-tier-row').length) {
            _plAddTierRow($section.find('.pl-tiers-body'), null);
        }
    } else {
        // Tier mode: remove the whole block when its last row is gone
        if (!$block.find('.pl-tier-row').length) {
            $block.remove();
            _syncRulesEmpty();
        }
    }
});

// Add a new tier row — validate existing rows in this context (section or block) first
$(document).on('click', '.pl-add-tier-btn', function () {
    var $btn     = $(this);
    var $section = $btn.closest('.pl-var-section');
    var $block   = $btn.closest('.pl-prod-block');
    var blockNo  = $('#PLProductBlocksWrap .pl-prod-block').index($block) + 1;

    var $contextTiers, $targetTbody, errorPrefix;
    if ($section.length) {
        // Variant sub-section button: validate only this section's tiers
        $contextTiers = $section.find('.pl-tier-row');
        $targetTbody  = $section.find('.pl-tiers-body');
        var varLabel  = $.trim($section.find('.pl-var-section-header span').text());
        errorPrefix   = 'Product ' + blockNo + ' — ' + varLabel + ': ';
    } else {
        // Item-level button: tier mode
        $contextTiers = $block.find('.pl-tier-row');
        $targetTbody  = $block.find('.pl-tiers-body');
        errorPrefix   = 'Product ' + blockNo + ': ';
    }

    var error      = null;
    var nextMinQty = 1;

    $contextTiers.each(function (ti) {
        if (error) return false;
        var $tr    = $(this);
        var tierNo = ti + 1;
        var minQty = parseInt($tr.find('.pl-min-qty').val() || 1, 10);
        var maxRaw = $.trim($tr.find('.pl-max-qty').val());
        var maxQty = maxRaw !== '' ? parseInt(maxRaw, 10) : null;

        if (maxQty === null || maxQty <= 0) {
            error = 'Tier ' + tierNo + ': Set Max Qty before adding another tier.';
            $tr.find('.pl-max-qty').focus();
            return false;
        }
        if (maxQty <= minQty) {
            error = 'Tier ' + tierNo + ': Max Qty (' + maxQty + ') must be greater than Min Qty (' + minQty + ').';
            $tr.find('.pl-max-qty').focus();
            return false;
        }
        nextMinQty = maxQty + 1;

        $tr.find('.pl-ct-price').each(function () {
            if (error) return false;
            var raw = $.trim($(this).val());
            var v   = parseFloat(raw);
            if (raw === '' || isNaN(v) || v <= 0) {
                error = 'Tier ' + tierNo + ': Fill all price fields with a value greater than zero.';
                $(this).focus();
                return false;
            }
        });
    });

    if (error) { showToastNotification(errorPrefix + error, 'warning'); return; }
    _plAddTierRow($targetTbody, { MinQty: nextMinQty });
});

// ── PL Product Search Panel ───────────────────────────────────────────────────

/** null = new block add; jQuery block element = re-pick product for existing block */
var _plCurrentPickTarget = null;

/**
 * Open the inline product search panel.
 * @param {jQuery|null} target  null to add a new block; block jQuery to re-pick
 * @returns {void}
 */
function _openPLProductSearch(target) {
    _plCurrentPickTarget = target || null;
    $('#plProdSearchInput').val('');
    $('#plProdSearchClear').addClass('d-none');
    $('#PLProductSearchPanel').removeClass('d-none');
    $('#plProdSearchInput').trigger('focus');
    if (_plProductCache) {
        _renderPLSearchResults('');
    } else {
        $('#plProdSearchResults').html(
            '<tr><td colspan="2" class="text-center py-4 text-muted"><i class="ph ph-spinner-gap ph-spin me-1"></i>Loading products…</td></tr>'
        );
        $('#plProdSearchPageInfo').text('');
        _loadPlProducts(function () { _renderPLSearchResults(''); });
    }
}

/**
 * Filter and render rows in the PL product search panel.
 * @param {string} term
 * @returns {void}
 */
function _renderPLSearchResults(term) {
    var products = _plProductCache || [];
    var t        = $.trim(term).toLowerCase();
    var filtered = t
        ? products.filter(function (p) {
            return (p.text + ' ' + (p.categoryName || '') + ' ' + (p.partNumber || '')).toLowerCase().indexOf(t) !== -1;
          })
        : products;

    $('#plProdSearchPageInfo').text(filtered.length + ' product' + (filtered.length !== 1 ? 's' : ''));

    if (!filtered.length) {
        $('#plProdSearchResults').html(
            '<tr><td colspan="2" class="text-center py-4 text-muted">No products found.</td></tr>'
        );
        return;
    }

    var limit = Math.min(filtered.length, 150);
    var rows  = '';
    for (var _ri = 0; _ri < limit; _ri++) {
        var p        = filtered[_ri];
        var varCount = (p.variants && p.variants.length) ? p.variants.length : 0;
        var varBadge = varCount > 0
            ? ' <span class="badge bg-label-info r2k-text-xs">' + varCount + ' variant' + (varCount > 1 ? 's' : '') + '</span>'
            : '';
        rows += '<tr class="pl-prod-search-row" data-uid="' + p.id + '">'
            + '<td>'
            +   '<div class="fw-semibold r2k-text-md">' + $('<span>').text(p.text).html() + varBadge + '</div>'
            +   (p.categoryName ? '<div class="text-muted r2k-text-sm">' + $('<span>').text(p.categoryName).html() + '</div>' : '')
            + '</td>'
            + '<td class="text-muted r2k-text-md">' + $('<span>').text(p.primaryUnit || '').html() + '</td>'
            + '</tr>';
    }
    if (filtered.length > limit) {
        rows += '<tr><td colspan="2" class="text-center py-2 text-muted r2k-text-74">'
              + 'Showing first ' + limit + ' — refine your search to see more.'
              + '</td></tr>';
    }
    $('#plProdSearchResults').html(rows);
}

var _plSearchDebounce;
$(document).on('input', '#plProdSearchInput', function () {
    clearTimeout(_plSearchDebounce);
    var t = $(this).val();
    $('#plProdSearchClear').toggleClass('d-none', t === '');
    _plSearchDebounce = setTimeout(function () { _renderPLSearchResults(t); }, 280);
});

$(document).on('click', '#plProdSearchClear', function () {
    $('#plProdSearchInput').val('').trigger('input').trigger('focus');
});

$(document).on('click', '#plProdSearchCancel', function () {
    _plCurrentPickTarget = null;
    $('#PLProductSearchPanel').addClass('d-none');
});

// Product row click — pick product
$(document).on('click', '.pl-prod-search-row', function () {
    var uid     = parseInt($(this).data('uid'), 10);
    var product = null;
    var cache   = _plProductCache || [];
    for (var _pi = 0; _pi < cache.length; _pi++) {
        if (cache[_pi].id === uid) { product = cache[_pi]; break; }
    }
    if (!product) return;

    var variants = product.variants || [];
    $('#PLProductSearchPanel').addClass('d-none');

    if (_plCurrentPickTarget) {
        var $block = _plCurrentPickTarget;
        _plCurrentPickTarget = null;
        $block.find('.pl-prod-uid').val(uid);
        $block.find('.pl-prod-name').text(product.text);
        $block.find('.pl-tiers-body').empty();
        $block.find('.pl-variant-sections').empty();
        if (variants.length) {
            _activateVariantMode($block, variants);
        } else {
            _activateTierMode($block);
            _plAddTierRow($block.find('.pl-tiers-body'), null);
        }
    } else {
        plAddProductBlock({ ProductUID: uid, ProductName: product.text, variants: variants });
    }
});

// Pencil icon in block header — re-pick product
$(document).on('click', '.pl-pick-product-btn', function () {
    _openPLProductSearch($(this).closest('.pl-prod-block'));
});

// ── Open / Reset ──────────────────────────────────────────────────────────────

/**
 * Open the Price List modal. Loads customer types first (cached after first fetch).
 * Tables are built after types are available; modal opens immediately.
 * @returns {void}
 */
function openPriceListModal() {
    $('#PLUID').val(0);
    $('#PLModalTitle').text('Create Price List');
    $('#PLName').val('');
    $('#PLPriority').val('1');
    $('#PLStatus').val('1');
    $('#PLDescription').val('');
    $('#PLValidFromRaw,#PLValidToRaw').val('');
    $('input[name="PLAssignedTo"][value="All"]').prop('checked', true);
    $('input[name="PLScope"][value="All"]').prop('checked', true);
    $('#PLGroupsRow,#PLSpecificCustRow').addClass('d-none');
    if ($.fn.select2) {
        var $modal = $('#priceListModal');
        if (!$('#PLCustomerGroups').hasClass('select2-hidden-accessible')) {
            $('#PLCustomerGroups').select2({
                placeholder: 'Search and select customer groups…',
                allowClear: true,
                dropdownParent: $modal,
                width: '100%'
            });
        }
        if (!$('#PLCustomers').hasClass('select2-hidden-accessible')) {
            $('#PLCustomers').select2({
                placeholder: 'Search and select customers…',
                allowClear: true,
                dropdownParent: $modal,
                width: '100%'
            });
        }
        $('#PLCustomerGroups,#PLCustomers').val(null).trigger('change.select2');
    } else {
        $('#PLCustomerGroups,#PLCustomers').val(null);
    }
    $('#PLGlobalSection').removeClass('d-none');
    $('#PLRulesSection').addClass('d-none');
    $('#PLGlobalBasedOn').val('SellingPrice');
    $('#PLGlobalBody').empty();
    $('#PLGlobalLoading').removeClass('d-none');
    $('#PLGlobalTableWrap').addClass('d-none');
    $('#PLProductBlocksWrap .pl-prod-block').remove();
    _plTierHeadHtml = '';
    $('#PLRulesLoading').addClass('d-none');
    _syncRulesEmpty();
    _plRuleSeq = 0;
    $('#PLProductSearchPanel').addClass('d-none');
    _loadPlProducts(function () {});
    _initPLDatePickers();
    $('#priceListModal').modal('show');

    _loadCustTypes(function (types) {
        var isSpecific = $('input[name="PLAssignedTo"]:checked').val() === 'Customers';
        _buildGlobalTable(types, isSpecific);
        _buildRulesHeader(types, isSpecific);
    });
}

$(document).on('click', '#NewPriceList, #NewPriceListEmpty', function (e) {
    e.preventDefault();
    openPriceListModal();
});

// ── Edit ──────────────────────────────────────────────────────────────────────

/**
 * Populate the price list modal form with data fetched for editing.
 * Call this after openPriceListModal() has already reset/shown the modal.
 * @param {Object} data  response from getPriceListForEdit (header fields + Assignments/Discounts/Rules)
 * @returns {void}
 */
/**
 * Format a number using org decimal settings, stripping unnecessary trailing zeros.
 * @param {number|string} v
 * @returns {number}
 */
function _plSmartDec(v) {
    var dec = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
    return parseFloat(parseFloat(v || 0).toFixed(dec));
}
function _plDecStep() {
    var dec = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
    return (1 / Math.pow(10, dec)).toFixed(dec);
}

/**
 * @param {Object} data  response from getPriceListForEdit (header fields + Assignments/Discounts/Rules)
 * @returns {void}
 */
function _fillPriceListForm(data) {
    var assignedTo = data.AssignedToType || 'All';
    var scope      = data.Scope || 'All';
    var isSpecific = assignedTo === 'Customers';

    // Basic fields
    $('#PLName').val(data.Name || '');
    $('#PLStatus').val(String(data.Status != null ? data.Status : 1));
    $('#PLPriority').val(data.Priority || 1);
    $('#PLDescription').val(data.Description || '');

    // Dates
    if (data.ValidFrom && _plFpFrom) _plFpFrom.setDate(data.ValidFrom);
    if (data.ValidTo   && _plFpTo)   _plFpTo.setDate(data.ValidTo);

    // Assigned To — set radio + visibility WITHOUT triggering change (avoids double-loading)
    $('input[name="PLAssignedTo"][value="' + assignedTo + '"]').prop('checked', true);
    $('#PLGroupsRow').toggleClass('d-none', assignedTo !== 'Groups');
    $('#PLSpecificCustRow').toggleClass('d-none', assignedTo !== 'Customers');

    // Scope — set radio + section visibility
    $('input[name="PLScope"][value="' + scope + '"]').prop('checked', true);
    $('#PLGlobalSection').toggleClass('d-none', scope === 'Specific');
    $('#PLRulesSection').toggleClass('d-none', scope !== 'Specific');
    $('#PLGlobalBasedOn').val(data.GlobalBasedOn || 'SellingPrice');

    // Build tables with correct isSpecific, then fill saved values
    _loadCustTypes(function (types) {
        _buildGlobalTable(types, isSpecific);
        _buildRulesHeader(types, isSpecific);

        // Fill All Products discount rows (smart decimal on value)
        if (scope === 'All' && data.Discounts && data.Discounts.length) {
            $.each(data.Discounts, function (_, d) {
                var $tr = $('#PLGlobalBody tr[data-ctuid="' + d.CustomerTypeUID + '"]');
                if (!$tr.length) return;
                $tr.find('.pl-global-type').val(d.DiscountType).trigger('change');
                $tr.find('.pl-global-val').val(_plSmartDec(d.DiscountValue));
            });
        }

        // Fill Specific Products — group by ProductUID; detect variant vs tier mode per product
        if (scope === 'Specific' && data.Rules && data.Rules.length) {
            var prodMap   = {};
            var prodOrder = [];
            $.each(data.Rules, function (_, r) {
                var pKey = r.ProductUID;
                if (!prodMap[pKey]) {
                    prodMap[pKey] = {
                        ProductUID:   r.ProductUID,
                        ProductName:  r.ProductName,
                        HasVariants:  false,
                        VariantMap:   {},
                        VariantOrder: [],
                        Tiers:        {},
                        TierOrder:    []
                    };
                    prodOrder.push(pKey);
                }
                var varUID = r.VariantUID || 0;
                if (varUID > 0) {
                    prodMap[pKey].HasVariants = true;
                    if (!prodMap[pKey].VariantMap[varUID]) {
                        var varParts = [r.BrandName, r.SizeName].filter(Boolean);
                        prodMap[pKey].VariantMap[varUID] = {
                            VariantUID: varUID,
                            BrandName:  r.BrandName || '',
                            SizeName:   r.SizeName  || '',
                            Label:      varParts.length ? varParts.join(' / ') : ('Variant #' + varUID),
                            Tiers:      {},
                            TierOrder:  []
                        };
                        prodMap[pKey].VariantOrder.push(varUID);
                    }
                    // Group tiers within this variant
                    var vData = prodMap[pKey].VariantMap[varUID];
                    var tKey2 = r.MinQty + '_' + (r.MaxQty !== null && r.MaxQty !== undefined ? r.MaxQty : '');
                    if (!vData.Tiers[tKey2]) {
                        vData.Tiers[tKey2] = { MinQty: r.MinQty, MaxQty: r.MaxQty, Prices: {} };
                        vData.TierOrder.push(tKey2);
                    }
                    vData.Tiers[tKey2].Prices[r.CustomerTypeUID] = _plSmartDec(r.Price);
                } else {
                    var tKey = r.MinQty + '_' + (r.MaxQty !== null && r.MaxQty !== undefined ? r.MaxQty : '');
                    if (!prodMap[pKey].Tiers[tKey]) {
                        prodMap[pKey].Tiers[tKey] = { MinQty: r.MinQty, MaxQty: r.MaxQty, Prices: {} };
                        prodMap[pKey].TierOrder.push(tKey);
                    }
                    prodMap[pKey].Tiers[tKey].Prices[r.CustomerTypeUID] = _plSmartDec(r.Price);
                }
            });
            $.each(prodOrder, function (_, pKey) {
                var prod = prodMap[pKey];
                if (prod.HasVariants) {
                    plAddProductBlock({
                        ProductUID:  prod.ProductUID,
                        ProductName: prod.ProductName,
                        VariantRows: prod.VariantOrder.map(function (vUID) {
                            var vm = prod.VariantMap[vUID];
                            return {
                                VariantUID: vm.VariantUID,
                                BrandName:  vm.BrandName,
                                SizeName:   vm.SizeName,
                                Label:      vm.Label,
                                Tiers:      vm.TierOrder.map(function (tk) { return vm.Tiers[tk]; })
                            };
                        })
                    });
                } else {
                    plAddProductBlock({
                        ProductUID:  prod.ProductUID,
                        ProductName: prod.ProductName,
                        Tiers:       prod.TierOrder.map(function (k) { return prod.Tiers[k]; })
                    });
                }
            });
        }
    });

    // Set assignment selections after their options are populated
    var refUIDs = (data.Assignments || []).map(function (a) { return String(a.RefUID); });
    if (assignedTo === 'Groups' && refUIDs.length) {
        _loadPLGroups(function () { $('#PLCustomerGroups').val(refUIDs).trigger('change.select2'); });
    } else if (assignedTo === 'Customers' && refUIDs.length) {
        _loadPLCustomers(function () { $('#PLCustomers').val(refUIDs).trigger('change.select2'); });
    }
}

// Fetch data first, open modal only after data is ready
$(document).on('click', '.editPriceList', function () {
    var uid = parseInt($(this).data('uid'), 10);
    if (!uid) return;

    var $btn = $(this).prop('disabled', true).html('<i class="ph ph-spinner-gap ph-spin"></i>');

    $.ajax({
        url    : global_services_url + 'api/products/getPriceListForEdit',
        method : 'GET',
        cache  : false,
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : {
            orgId   : parseInt(JwtData.Org.OrgUID, 10),
            uid     : uid,
            langCode: (JwtData.User && JwtData.User.LangCode) ? JwtData.User.LangCode : 'en',
        },
        success: function (r) {
            $btn.prop('disabled', false).html('<i class="ph ph-note-pencil"></i>');
            if (r.Error) { showToastNotification(r.Message || 'Failed to load price list.', 'error'); return; }
            openPriceListModal();
            $('#PLModalTitle').text('Edit Price List');
            $('#PLUID').val(uid);
            _fillPriceListForm(r.Data);
        },
        error: function () {
            $btn.prop('disabled', false).html('<i class="ph ph-note-pencil"></i>');
            showToastNotification('Failed to load price list data. Please try again.', 'error');
        }
    });
});

// ── Save ──────────────────────────────────────────────────────────────────────

/**
 * Collect discount rows from the All Products global table.
 * @returns {Array<{CustomerTypeUID:number,DiscountType:string,DiscountValue:number}>}
 */
function _collectDiscounts() {
    var rows = [];
    $('#PLGlobalBody tr').each(function () {
        var $tr   = $(this);
        var uid   = parseInt($tr.data('ctuid') || 0, 10);
        var dtype = $tr.find('.pl-global-type').val() || 'Percentage';
        var val   = parseFloat($tr.find('.pl-global-val').val()) || 0;
        rows.push({ CustomerTypeUID: uid, DiscountType: dtype, DiscountValue: val });
    });
    return rows;
}

/**
 * Collect rule rows from the Specific Products table.
 * In variant mode: one rule per variant row per customer type (MinQty=1, MaxQty=null).
 * In tier mode: one rule per tier row per customer type (existing behaviour).
 * @returns {Array<{ProductUID:number,VariantUID:number,MinQty:number,MaxQty:number|null,CustomerTypeUID:number,Price:number|null}>}
 */
function _collectRules() {
    var rules = [];
    $('#PLProductBlocksWrap .pl-prod-block').each(function () {
        var $block  = $(this);
        var prodUID = parseInt($block.find('.pl-prod-uid').val() || 0, 10);

        if ($block.data('mode') === 'variant') {
            $block.find('.pl-var-section').each(function () {
                var $section   = $(this);
                var variantUID = parseInt($section.data('variant-uid') || 0, 10);
                $section.find('.pl-tier-row').each(function () {
                    var $tr       = $(this);
                    var minQty    = parseInt($tr.find('.pl-min-qty').val() || 1, 10);
                    var maxQtyRaw = $.trim($tr.find('.pl-max-qty').val());
                    var maxQty    = maxQtyRaw !== '' ? parseInt(maxQtyRaw, 10) : null;
                    $tr.find('.pl-ct-price').each(function () {
                        var raw = $.trim($(this).val());
                        rules.push({
                            ProductUID:      prodUID,
                            VariantUID:      variantUID,
                            MinQty:          minQty,
                            MaxQty:          maxQty,
                            CustomerTypeUID: parseInt($(this).data('ctuid') || 0, 10),
                            Price:           raw !== '' ? (parseFloat(raw) || 0) : null
                        });
                    });
                });
            });
        } else {
            $block.find('.pl-tier-row').each(function () {
                var $tr       = $(this);
                var minQty    = parseInt($tr.find('.pl-min-qty').val() || 1, 10);
                var maxQtyRaw = $.trim($tr.find('.pl-max-qty').val());
                var maxQty    = maxQtyRaw !== '' ? parseInt(maxQtyRaw, 10) : null;
                $tr.find('.pl-ct-price').each(function () {
                    var raw = $.trim($(this).val());
                    rules.push({
                        ProductUID:      prodUID,
                        VariantUID:      0,
                        MinQty:          minQty,
                        MaxQty:          maxQty,
                        CustomerTypeUID: parseInt($(this).data('ctuid') || 0, 10),
                        Price:           raw !== '' ? (parseFloat(raw) || 0) : null
                    });
                });
            });
        }
    });
    return rules;
}

/**
 * Validate all product blocks + tiers for Specific Products scope.
 * @returns {string|null}  error message, or null if all valid
 */
function _validateAllRules() {
    var $blocks = $('#PLProductBlocksWrap .pl-prod-block');
    if (!$blocks.length) return 'Add at least one product rule, or switch Scope to All Products.';

    var errorMsg = null;

    $blocks.each(function (bi) {
        if (errorMsg) return false;
        var $block  = $(this);
        var blockNo = bi + 1;

        if (!parseInt($block.find('.pl-prod-uid').val() || 0, 10)) {
            errorMsg = 'Product ' + blockNo + ': Please select a product.';
            return false;
        }

        if ($block.data('mode') === 'variant') {
            // Validate each variant sub-section independently
            $block.find('.pl-var-section').each(function () {
                if (errorMsg) return false;
                var $section = $(this);
                var varLabel = $.trim($section.find('.pl-var-section-header span').text());
                var prefix   = 'Product ' + blockNo + ' — ' + varLabel + ': ';
                var $tiers   = $section.find('.pl-tier-row');

                if (!$tiers.length) {
                    errorMsg = prefix + 'Add at least one price tier.';
                    return false;
                }

                $tiers.each(function (ti) {
                    if (errorMsg) return false;
                    var $tr    = $(this);
                    var tierNo = ti + 1;
                    var isLast = ti === $tiers.length - 1;
                    var minQty = parseInt($tr.find('.pl-min-qty').val() || 1, 10);
                    var maxRaw = $.trim($tr.find('.pl-max-qty').val());
                    var maxQty = maxRaw !== '' ? parseInt(maxRaw, 10) : null;

                    if (!isLast) {
                        if (maxQty === null || maxQty <= 0) {
                            errorMsg = prefix + 'Tier ' + tierNo + ': Max Qty is required (only the last tier can be open-ended).';
                            $tr.find('.pl-max-qty').focus(); return false;
                        }
                        if (maxQty <= minQty) {
                            errorMsg = prefix + 'Tier ' + tierNo + ': Max Qty (' + maxQty + ') must be greater than Min Qty (' + minQty + ').';
                            $tr.find('.pl-max-qty').focus(); return false;
                        }
                    } else if (maxQty !== null && maxQty > 0 && maxQty <= minQty) {
                        errorMsg = prefix + 'Tier ' + tierNo + ': Max Qty must be greater than Min Qty (' + minQty + ').';
                        $tr.find('.pl-max-qty').focus(); return false;
                    }

                    if (ti > 0) {
                        var prevMaxRaw = $.trim($tiers.eq(ti - 1).find('.pl-max-qty').val());
                        var prevMax    = prevMaxRaw !== '' ? parseInt(prevMaxRaw, 10) : null;
                        if (prevMax !== null && minQty !== prevMax + 1) {
                            errorMsg = prefix + 'Tier ' + tierNo + ': Min Qty (' + minQty + ') must equal previous tier\'s Max Qty + 1 (' + (prevMax + 1) + ').';
                            $tr.find('.pl-min-qty').closest('td').addClass('table-warning'); return false;
                        }
                    }

                    $tr.find('.pl-ct-price').each(function () {
                        if (errorMsg) return false;
                        var raw = $.trim($(this).val());
                        var v   = parseFloat(raw);
                        if (raw === '' || isNaN(v) || v <= 0) {
                            errorMsg = prefix + 'Tier ' + tierNo + ': Fill all price fields with a value greater than zero.';
                            $(this).focus(); return false;
                        }
                    });
                });
            });
        } else {
            // Tier mode validation
            var $tiers = $block.find('.pl-tier-row');
            if (!$tiers.length) {
                errorMsg = 'Product ' + blockNo + ': Add at least one price tier.';
                return false;
            }

            $tiers.each(function (ti) {
                if (errorMsg) return false;
                var $tr    = $(this);
                var tierNo = ti + 1;
                var isLast = ti === $tiers.length - 1;
                var minQty = parseInt($tr.find('.pl-min-qty').val() || 1, 10);
                var maxRaw = $.trim($tr.find('.pl-max-qty').val());
                var maxQty = maxRaw !== '' ? parseInt(maxRaw, 10) : null;

                if (!isLast) {
                    if (maxQty === null || maxQty <= 0) {
                        errorMsg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Max Qty is required (only the last tier can be open-ended).';
                        $tr.find('.pl-max-qty').focus(); return false;
                    }
                    if (maxQty <= minQty) {
                        errorMsg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Max Qty (' + maxQty + ') must be greater than Min Qty (' + minQty + ').';
                        $tr.find('.pl-max-qty').focus(); return false;
                    }
                } else if (maxQty !== null && maxQty > 0 && maxQty <= minQty) {
                    errorMsg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Max Qty must be greater than Min Qty (' + minQty + ').';
                    $tr.find('.pl-max-qty').focus(); return false;
                }

                if (ti > 0) {
                    var prevMaxRaw = $.trim($tiers.eq(ti - 1).find('.pl-max-qty').val());
                    var prevMax    = prevMaxRaw !== '' ? parseInt(prevMaxRaw, 10) : null;
                    if (prevMax !== null && minQty !== prevMax + 1) {
                        errorMsg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Min Qty (' + minQty + ') must equal previous tier\'s Max Qty + 1 (' + (prevMax + 1) + ').';
                        $tr.find('.pl-min-qty').closest('td').addClass('table-warning'); return false;
                    }
                }

                $tr.find('.pl-ct-price').each(function () {
                    if (errorMsg) return false;
                    var raw = $.trim($(this).val());
                    var v   = parseFloat(raw);
                    if (raw === '' || isNaN(v) || v <= 0) {
                        errorMsg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Fill all price fields with a value greater than zero.';
                        $(this).focus(); return false;
                    }
                });
                if (errorMsg) return false;

                if (_plProductCache && (_plBelowPurchaseAction === 'strict' || _plBelowPurchaseAction === 'warn')) {
                    var prodUID2 = parseInt($block.find('.pl-prod-uid').val() || 0, 10);
                    var prodObj  = null;
                    for (var _pi = 0; _pi < _plProductCache.length; _pi++) {
                        if (parseInt(_plProductCache[_pi].id, 10) === prodUID2) { prodObj = _plProductCache[_pi]; break; }
                    }
                    if (prodObj && prodObj.purchasePrice > 0) {
                        var dec2  = (typeof JwtData !== 'undefined' && JwtData.GenSettings) ? 2 : 2;
                        var effPP = (prodObj.purchasePriceTaxUID === 1)
                            ? prodObj.purchasePrice
                            : prodObj.purchasePrice * (1 + (prodObj.taxPercent || 0) / 100);
                        $tr.find('.pl-ct-price').each(function () {
                            if (errorMsg) return false;
                            var raw2    = $.trim($(this).val());
                            if (raw2 === '') return;
                            var entered = parseFloat(raw2);
                            if (!isNaN(entered) && entered > 0 && entered < effPP) {
                                var msg = 'Product ' + blockNo + ', Tier ' + tierNo + ': Price (' + _plCurSym + entered.toFixed(dec2) + ') is below purchase cost (' + _plCurSym + effPP.toFixed(dec2) + ').';
                                if (_plBelowPurchaseAction === 'strict') {
                                    errorMsg = msg + ' Cannot save.'; $(this).focus();
                                } else {
                                    showToastNotification(msg, 'warning');
                                }
                            }
                        });
                    }
                }
            });
        }
    });

    return errorMsg;
}

/**
 * Validate the All Products global discount table.
 * @returns {string|null}
 */
function _validateGlobalDiscounts() {
    var errorMsg = null;
    $('#PLGlobalBody tr').each(function (i) {
        if (errorMsg) return false;
        var $tr   = $(this);
        var dtype = $tr.find('.pl-global-type').val() || 'Percentage';
        if (dtype === 'NoDiscount') return;
        var val   = parseFloat($tr.find('.pl-global-val').val());
        var label = $.trim($tr.find('td:first').text()) || ('Row ' + (i + 1));
        if (isNaN(val) || val <= 0) {
            errorMsg = 'Discount for "' + label + '": Enter a value greater than zero, or select No Discount.';
            $tr.find('.pl-global-val').focus();
            return false;
        }
    });
    return errorMsg;
}

/**
 * @returns {void}
 */
function savePriceListForm() {
    var name = $.trim($('#PLName').val());
    if (!name) {
        showToastNotification('Please enter a price list name.', 'error');
        $('#PLName').focus();
        return;
    }

    var assignedTo  = $('input[name="PLAssignedTo"]:checked').val() || 'All';
    var scope       = $('input[name="PLScope"]:checked').val()       || 'All';
    var assignments = [];

    if (assignedTo === 'Groups') {
        assignments = $('#PLCustomerGroups').val() || [];
        if (!assignments.length) {
            showToastNotification('Please select at least one customer group.', 'error');
            return;
        }
    } else if (assignedTo === 'Customers') {
        assignments = $('#PLCustomers').val() || [];
        if (!assignments.length) {
            showToastNotification('Please select at least one customer.', 'error');
            return;
        }
    }

    var rules = [];
    if (scope === 'All') {
        var discErr = _validateGlobalDiscounts();
        if (discErr) { showToastNotification(discErr, 'error'); return; }
    }
    if (scope === 'Specific') {
        var ruleErr = _validateAllRules();
        if (ruleErr) { showToastNotification(ruleErr, 'error'); return; }
        rules = _collectRules();
    }

    var isEdit  = parseInt($('#PLUID').val(), 10) > 0;
    var payload = {
        PLUID:          parseInt($('#PLUID').val(), 10) || 0,
        PageNo:         isEdit ? PageNo : 1,
        RowLimit:       RowLimit,
        Filter:         JSON.stringify(Filter),
        Name:           name,
        Status:         $('#PLStatus').val(),
        Priority:       $('#PLPriority').val() || 1,
        ValidFrom:      $('#PLValidFromRaw').val(),
        ValidTo:        $('#PLValidToRaw').val(),
        Description:    $.trim($('#PLDescription').val()),
        AssignedToType: assignedTo,
        Scope:          scope,
        GlobalBasedOn:  $('#PLGlobalBasedOn').val() || 'SellingPrice',
        Assignments:    JSON.stringify(assignments),
        Discounts:      JSON.stringify(scope === 'All' ? _collectDiscounts() : []),
        Rules:          JSON.stringify(rules)
    };

    payload.orgId  = parseInt(JwtData.Org.OrgUID,  10);
    payload.userId = parseInt(JwtData.User.UserUID, 10);

    function _submitPL() {
        var $btn = $('#priceListModal .btn-primary').first().prop('disabled', true).text('Saving…');
        $.ajax({
            url    : global_services_url + 'api/products/savePriceList',
            method : 'POST',
            data   : payload,
            cache  : false,
            headers: { Authorization: 'Bearer ' + JwtToken },
            success: function (r) {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                if (r.Error) { showToastNotification(r.Message, 'error'); return; }
                $('#priceListModal').modal('hide');
                showToastNotification(r.Message, 'success');
                _applyPLResponse(r);
            },
            error: function () {
                $btn.prop('disabled', false).html('<i class="ph ph-check me-1"></i>Save');
                showToastNotification('Server error. Please try again.', 'error');
            }
        });
    }

    if (!isEdit) {
        Swal.fire({
            title: 'Create Price List?',
            html: 'Once created, this price list will be <strong>applied to matching products</strong> and will <strong>affect customer pricing</strong> on the transaction page.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            confirmButtonText: 'Yes, Create',
            cancelButtonColor: '#6c757d',
            cancelButtonText: 'Cancel',
        }).then(function (r) {
            if (r.isConfirmed) _submitPL();
        });
    } else {
        _submitPL();
    }
}

// ── Delete Price List ─────────────────────────────────────────────────────────

$(document).on('click', '.deletePriceList', function () {
    var uid  = parseInt($(this).data('uid'), 10);
    var name = $(this).data('name') || 'this price list';
    if (!uid) return;

    Swal.fire({
        title: 'Delete Price List?',
        html: 'Are you sure you want to delete <strong>' + $('<span>').text(name).html() + '</strong>? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, delete',
        cancelButtonColor: '#6c757d',
        cancelButtonText: 'Cancel',
    }).then(function (result) {
        if (!result.isConfirmed) return;
        $.ajax({
            url    : global_services_url + 'api/products/deletePriceList',
            method : 'POST',
            cache  : false,
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                orgId       : parseInt(JwtData.Org.OrgUID,  10),
                userId      : parseInt(JwtData.User.UserUID, 10),
                PriceListUID: uid,
                PageNo      : PageNo,
                RowLimit    : RowLimit,
                Filter      : JSON.stringify(Filter),
            },
            success: function (r) {
                if (r.Error) { showToastNotification(r.Message, 'error'); return; }
                showToastNotification(r.Message, 'success');
                _applyPLResponse(r);
            },
            error: function () { showToastNotification('Failed to delete. Please try again.', 'error'); }
        });
    });
});

// Category product count click
$(document).on('click', '.catg-prod-count-btn', function () {
    var catgUID  = $(this).data('catguid');
    var catgName = $(this).data('catgname');
    var prodCount = parseInt($(this).text()) || 0;
    var sym = (typeof currencySymbol !== 'undefined') ? currencySymbol : '\u20b9';
    var dec = typeof JwtData !== 'undefined' && JwtData.GenSettings ? 2 : 2;

    // Show banner + skeleton immediately — no blank page
    var skeleton =
        '<div style="background:#e8f0fe;border-left:4px solid #0d6efd;padding:14px 20px;">'
        + '<div class="d-flex align-items-center gap-3">'
        + '<div style="background:#0d6efd22;border-radius:10px;padding:9px 11px;">'
        + '<i class="ph ph-stack" style="font-size:1.7rem;color:#0d6efd;display:block;"></i></div>'
        + '<div>'
        + '<div class="r2k-text-md" style="font-weight:800;color:#0d6efd">' + $('<span>').text(catgName).html() + '</div>'
        + '<div class="r2k-text-md" style="color:#6c757d;margin-top:3px">'
        + '<i class="ph ph-package me-1"></i>' + prodCount + ' active product' + (prodCount !== 1 ? 's' : '')
        + '</div></div></div></div>'
        // skeleton summary cards
        + '<div style="padding:14px 20px;border-bottom:1px solid #e9ecef;">'
        + '<div class="row g-2">'
        + '<div class="col-6"><div style="background:#f0f0f0;border-radius:6px;height:60px;" class="catg-skeleton"></div></div>'
        + '<div class="col-6"><div style="background:#f0f0f0;border-radius:6px;height:60px;" class="catg-skeleton"></div></div>'
        + '</div></div>'
        // skeleton rows
        + '<div style="padding:14px 20px;">'
        + [1,2,3].map(function(){ return '<div style="background:#f0f0f0;border-radius:4px;height:32px;margin-bottom:8px;" class="catg-skeleton"></div>'; }).join('')
        + '</div>';

    $('#catgProductsModalBody').html(skeleton);
    $('#catgProductsModal').modal('show');
    ajaxLoading(0);
    $.ajax({
        url    : global_services_url + 'api/products/getProductsByCategory',
        method : 'GET',
        cache  : false,
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : {
            orgId      : parseInt(JwtData.Org.OrgUID, 10),
            CategoryUID: catgUID,
            langCode   : (JwtData.User && JwtData.User.LangCode) ? JwtData.User.LangCode : 'en',
        },
        success: function (res) {
            ajaxLoading(1);
            function _amt(n) { return sym + ' ' + parseFloat(n || 0).toFixed(dec); }
            function _infoCard(content, borderColor) {
                return '<div style="background:#fafafa;border:1px solid #e9ecef;border-left:3px solid '
                    + borderColor + ';border-radius:6px;padding:10px 12px;height:100%;">' + content + '</div>';
            }
            function _secHdr(icon, label, color) {
                return '<div class="d-flex align-items-center gap-2" style="padding:4px 0 10px;">'
                    + '<i class="' + icon + ' r2k-text-md" style="color:' + color + '"></i>'
                    + '<span class="r2k-text-sm" style="font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:' + color + '">' + label + '</span></div>';
            }

            // Banner always stays — update product count with real value
            var realCount = (res.Products && res.Products.length) ? res.Products.length : 0;
            var html = '<div style="background:#e8f0fe;border-left:4px solid #0d6efd;padding:14px 20px;">'
                + '<div class="d-flex align-items-center gap-3">'
                + '<div style="background:#0d6efd22;border-radius:10px;padding:9px 11px;">'
                + '<i class="ph ph-stack" style="font-size:1.7rem;color:#0d6efd;display:block;"></i></div>'
                + '<div>'
                + '<div class="r2k-text-md" style="font-weight:800;color:#0d6efd">' + _esc(catgName) + '</div>'
                + '<div class="r2k-text-md" style="color:#6c757d;margin-top:3px">'
                + '<i class="ph ph-package me-1"></i>' + realCount + ' active product' + (realCount !== 1 ? 's' : '')
                + '</div></div></div></div>';

            if (res.Error || !res.Products || res.Products.length === 0) {
                html += '<div class="d-flex flex-column align-items-center py-5 text-muted">'
                    + '<i class="ph ph-package" style="font-size:2.5rem;color:#dee2e6;"></i>'
                    + '<p class="mt-2 mb-0 r2k-text-88">No active products in this category.</p>'
                    + '</div>';
                $('#catgProductsModalBody').html(html);
                return;
            }

            // Summary cards
            var totalStockVal = 0;
            res.Products.forEach(function(p) {
                totalStockVal += parseFloat(p.AvailableQuantity || 0) * parseFloat(p.PurchasePrice || 0);
            });
            var card1 = '<div class="r2k-text-xs" style="font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#6c757d;margin-bottom:5px"><i class="ph ph-package me-1"></i>Total Items</div>'
                + '<div class="r2k-text-kpi-ico" style="font-weight:800;color:#0d6efd">' + res.Products.length + '</div>';
            var card2 = '<div class="r2k-text-xs" style="font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#6c757d;margin-bottom:5px"><i class="ph ph-currency-inr me-1"></i>Stock Value</div>'
                + '<div class="r2k-text-lg" style="font-weight:800;color:#198754">' + sym + ' ' + totalStockVal.toFixed(dec) + '</div>';
            html += '<div style="padding:14px 20px;border-bottom:1px solid #e9ecef;">'
                + _secHdr('ph ph-chart-bar', 'Summary', '#6c757d')
                + '<div class="row g-2">'
                + '<div class="col-6">' + _infoCard(card1, '#0d6efd') + '</div>'
                + '<div class="col-6">' + _infoCard(card2, '#198754') + '</div>'
                + '</div></div>';

            // Product table
            var rows = '';
            res.Products.forEach(function (p, i) {
                var qty = parseFloat(p.AvailableQuantity || 0);
                var qtyHtml = qty > 0
                    ? '<span style="color:#198754;font-weight:600;">' + qty + '</span>'
                    : (qty === 0
                        ? '<span style="color:#dc3545;font-weight:600;">0</span>'
                        : '<span style="color:#dc3545;font-weight:600;">' + qty + '</span><span class="badge bg-label-danger ms-1 r2k-text-xs">Out</span>');
                var mrp = parseFloat(p.MRP || 0);
                rows += '<tr>'
                    + '<td class="text-muted text-center" style="width:32px;">' + (i + 1) + '</td>'
                    + '<td><span style="font-weight:500;">' + _esc(p.ItemName) + '</span></td>'
                    + '<td class="text-end">' + _amt(p.SellingPrice) + '</td>'
                    + '<td class="text-end">' + (mrp > 0 ? _amt(mrp) : '<span class="text-muted">—</span>') + '</td>'
                    + '<td class="text-end">' + _amt(p.PurchasePrice) + '</td>'
                    + '<td class="text-center">' + qtyHtml + '</td>'
                    + '</tr>';
            });
            html += '<div style="padding:14px 20px;">'
                + _secHdr('ph ph-package', 'Product List', '#fd7e14')
                + '<div class="table-responsive">'
                + '<table class="table table-sm table-hover mb-0 r2k-text-md">'
                + '<thead><tr style="background:#fff3e0;">'
                + '<th class="text-center">#</th><th>Item Name</th>'
                + '<th class="text-end">Selling Price</th><th class="text-end">MRP</th>'
                + '<th class="text-end">Purchase Price</th><th class="text-center">Avail. Qty</th>'
                + '</tr></thead><tbody>' + rows + '</tbody></table></div></div>';

            $('#catgProductsModalBody').html(html);
        },
        error: function () {
            ajaxLoading(1);
            $('#catgProductsModalBody').html('<div class="alert alert-danger m-3">Failed to load products.</div>');
        }
    });
});

// ── Client-side tab switching (menu interceptor + browser back/forward) ───────
var _paramToTabId = { 'item': 'Item', 'group': 'Groups', 'category': 'Categories' };

$(document).on('samePageTabSwitch', function (e, tabParam) {
    var tabId = _paramToTabId[(tabParam || '').toLowerCase()];
    if (!tabId) return;
    var $tab = $('.TabPane[data-id="' + tabId + '"]');
    if ($tab.length && !$tab.hasClass('active') && $tab[0]) $tab[0].click();
});

$(window).on('popstate', function () {
    var m = window.location.search.match(/[?&]tab=([^&]+)/i);
    var tabParam = m ? m[1].toLowerCase() : 'item';
    $(document).trigger('samePageTabSwitch', [tabParam]);
});

// Sync Items Cache
$(document).on('click', '#btnSyncProductsCache', function () {
    var $btn = $(this);
    $btn.find('i').removeClass('ph-cloud-arrow-up').addClass('ph-spinner-gap ph-spin');
    $.ajax({
        url    : global_services_url + 'api/products/syncProductsCache',
        method : 'POST',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
        success: function (resp) {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            if (resp.Error) { showToastNotification(resp.Message, 'error'); }
            else { showToastNotification(resp.Message, 'success'); }
        },
        error: function () {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            showToastNotification('Sync failed. Please try again.', 'error');
        }
    });
});

// Sync Categories Cache
$(document).on('click', '#btnSyncCategoriesCache', function () {
    var $btn = $(this);
    $btn.find('i').removeClass('ph-cloud-arrow-up').addClass('ph-spinner-gap ph-spin');
    $.ajax({
        url    : global_services_url + 'api/products/syncCategoriesCache',
        method : 'POST',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
        success: function (resp) {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            if (resp.Error) { showToastNotification(resp.Message, 'error'); }
            else { showToastNotification(resp.Message, 'success'); }
        },
        error: function () {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            showToastNotification('Sync failed. Please try again.', 'error');
        }
    });
});

// Sync Price List Cache
$(document).on('click', '#btnSyncPriceListCache', function () {
    var $btn = $(this);
    $btn.find('i').removeClass('ph-cloud-arrow-up').addClass('ph-spinner-gap ph-spin');
    $.ajax({
        url    : global_services_url + 'api/products/syncPriceListCache',
        method : 'POST',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
        success: function (resp) {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            if (resp.Error) { showToastNotification(resp.Message, 'error'); }
            else { showToastNotification(resp.Message, 'success'); }
        },
        error: function () {
            $btn.find('i').removeClass('ph-spinner-gap ph-spin').addClass('ph-cloud-arrow-up');
            showToastNotification('Sync failed. Please try again.', 'error');
        }
    });
});

// ── Product Stats ─────────────────────────────────────────────────────────

/**
 * Fetch product stats from services and populate the stats strip.
 * @returns {void}
 */
function loadProductStats() {
    if (!$('#ProductStatsRow').length) return;
    $.ajax({
        url     : global_services_url + 'api/products/getProductStats',
        method  : 'POST',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
        success : function(res) {
            if (!res || res.Error) return;
            var s = res.Data || res;
            $('#statTotalProducts').text(Number(s.TotalProducts || 0).toLocaleString());
            $('#statActiveCount').text(Number(s.ActiveCount || 0).toLocaleString() + ' Active');
            $('#statInActiveCount').text(Number(s.InActiveCount || 0).toLocaleString() + ' In-Active');
            $('#statStockValue').text(_ppCurSym + ' ' + _ppFmtNum(s.TotalStockValue || 0));
            $('#statAddedMonth').text(Number(s.AddedThisMonth || 0).toLocaleString());
            $('#statAddedFY').text(Number(s.AddedThisFY || 0).toLocaleString());
            $('#statUpdated7d').text(Number(s.RecentlyUpdated || 0).toLocaleString());
            $('#statLowStock').text(Number(s.LowStockItems || 0).toLocaleString());
            $('#statNotForSale').text(Number(s.NotForSale || 0).toLocaleString());
        }
    });
}

// ── Product Profile Modal ──────────────────────────────────────────────────
var _ppCurrentUID = 0;
var _ppTabLoaded  = {};

/**
 * Opens the product profile modal and loads the overview tab.
 * @param {number} uid - ProductUID
 * @returns {void}
 */
window.openProductProfile = function (uid) {
    _ppCurrentUID = uid;
    _ppTabLoaded  = {};
    // Clear stale header from previous open before AJAX fills it
    $('#ppModalTitle').text('');
    $('#ppModalSubtitle').text('');
    $('#ppBtnEdit').removeAttr('data-uid');
    $('#ppAvatarWrap').html('<span id="ppAvatarInitials" class="cp-avatar-initials"></span>');
    $('#ppTabContent .pp-tab-pane').empty().removeClass('d-block').addClass('d-none');
    $('#ppTabContent_overview').removeClass('d-none').addClass('d-block');
    $('#ppTabNav .pp-tab-link').removeClass('active');
    $('#ppTab_overview').addClass('active');
    $('#productProfileModal').modal('show');
    _loadPPTab('overview');
};

// ── Product Profile: Transaction Tab Data ────────────────────────────────────
var _ppTxAllRows      = [];   // full row set from last AJAX fetch
var _ppTxVisibleRows  = [];   // rows currently visible after filter

/** @type {{[key:number]: {label:string,color:string,dir:string}}} */
var _ppTxModuleMap = {
    101: { label: 'Quotation',        color: 'warning',   dir: 'none' },
    102: { label: 'Sales Order',      color: 'info',      dir: 'none' },
    103: { label: 'Invoice',          color: 'primary',   dir: 'out'  },
    104: { label: 'Purchase Order',   color: 'secondary', dir: 'none' },
    105: { label: 'Purchase',         color: 'success',   dir: 'in'   },
    106: { label: 'Sales Return',     color: 'danger',    dir: 'in'   },
    108: { label: 'Purchase Return',  color: 'danger',    dir: 'out'  },
    109: { label: 'Debit Note',       color: 'secondary', dir: 'none' },
    112: { label: 'Delivery Challan', color: 'info',      dir: 'out'  },
    113: { label: 'Proforma Invoice', color: 'secondary', dir: 'none' }
};

/** @type {{[key:string]: string}} */
var _ppTxStatusColors = {
    Confirmed: 'primary', Issued: 'primary',
    Partial: 'warning', Completed: 'success', Paid: 'success',
    Cancelled: 'danger', Rejected: 'danger', Pending: 'warning'
};

/**
 * Format a MySQL date string using _ppListDateFormat.
 * @param {string} mysqlDate
 * @returns {string}
 */
function _ppFmtDate(mysqlDate) {
    if (!mysqlDate) return '—';
    var parts = mysqlDate.split('-');
    if (parts.length < 3) return mysqlDate;
    var d = parseInt(parts[2], 10);
    var m = parseInt(parts[1], 10) - 1;
    var y = parseInt(parts[0], 10);
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var fmt = _ppListDateFormat || 'd M Y';
    return fmt
        .replace('d',  String(d).padStart(2,'0'))
        .replace('j',  String(d))
        .replace('M',  months[m])
        .replace('m',  String(m+1).padStart(2,'0'))
        .replace('Y',  String(y))
        .replace('y',  String(y).slice(-2));
}

/**
 * Format a number to decimal places.
 * @param {number|string} val
 * @returns {string}
 */
function _ppFmtNum(val) {
    var n = parseFloat(val) || 0;
    return n.toLocaleString('en-IN', { minimumFractionDigits: _ppDecPlaces, maximumFractionDigits: _ppDecPlaces });
}

/**
 * Escape HTML entities.
 * @param {string} str
 * @returns {string}
 */
function _ppEsc(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

/**
 * Render the static transaction tab shell (filter bar + export + spinner grid) immediately.
 * @param {jQuery} $pane
 * @returns {void}
 */
function _initPPTxShell($pane) {
    var modOpts = '<option value="">All Modules</option>';
    $.each(_ppTxModuleMap, function(mid, m) {
        modOpts += '<option value="' + mid + '">' + _ppEsc(m.label) + '</option>';
    });
    var stOpts = '<option value="">All Status</option>';
    $.each(_ppTxStatusColors, function(st) {
        stOpts += '<option value="' + _ppEsc(st) + '">' + _ppEsc(st) + '</option>';
    });

    $pane.html(
        '<div class="pp-tx-topbar">' +
            '<div class="pp-tx-filters">' +
                '<select class="form-select pp-tx-filter-sel" id="ppTxModuleFilter">' + modOpts + '</select>' +
                '<select class="form-select pp-tx-filter-sel" id="ppTxStatusFilter">' + stOpts + '</select>' +
                '<button class="btn btn-primary btn-sm" id="ppTxFilterBtn"><i class="ph ph-funnel me-1"></i>Filter</button>' +
                '<span class="pp-tx-reset" id="ppTxResetBtn">Reset</span>' +
            '</div>' +
            '<div class="pp-tx-actions">' +
                '<span class="pp-tx-count" id="ppTxVisibleCount">Loading…</span>' +
                '<div class="dropdown">' +
                    '<button class="pp-tx-export-btn" data-bs-toggle="dropdown" disabled>' +
                        '<i class="ph ph-download-simple"></i>' +
                        '<span>Export</span>' +
                        '<i class="ph ph-caret-down pp-tx-export-caret"></i>' +
                    '</button>' +
                    '<ul class="dropdown-menu dropdown-menu-end pp-tx-export-menu">' +
                        '<li class="pp-tx-export-section">Print</li>' +
                        '<li><a class="pp-tx-export-item" id="ppTxExportPrint" href="#">' +
                            '<span class="pp-tx-export-icon pp-tx-ei-print"><i class="ph ph-printer"></i></span>' +
                            '<span class="pp-tx-export-label"><strong>Print Preview</strong><small>Opens print dialog</small></span>' +
                        '</a></li>' +
                        '<li><a class="pp-tx-export-item" id="ppTxExportPdf" href="#">' +
                            '<span class="pp-tx-export-icon pp-tx-ei-pdf"><i class="ph ph-file-pdf"></i></span>' +
                            '<span class="pp-tx-export-label"><strong>PDF</strong><small>Save as PDF file</small></span>' +
                        '</a></li>' +
                        '<li class="pp-tx-export-section">Download</li>' +
                        '<li><a class="pp-tx-export-item" id="ppTxExportCsv" href="#">' +
                            '<span class="pp-tx-export-icon pp-tx-ei-csv"><i class="ph ph-table"></i></span>' +
                            '<span class="pp-tx-export-label"><strong>CSV</strong><small>Comma-separated values</small></span>' +
                        '</a></li>' +
                        '<li><a class="pp-tx-export-item" id="ppTxExportExcel" href="#">' +
                            '<span class="pp-tx-export-icon pp-tx-ei-xls"><i class="ph ph-microsoft-excel-logo"></i></span>' +
                            '<span class="pp-tx-export-label"><strong>Excel</strong><small>Microsoft Excel (.xls)</small></span>' +
                        '</a></li>' +
                    '</ul>' +
                '</div>' +
            '</div>' +
        '</div>' +
        '<div id="ppTxGridWrap">' +
            '<div class="d-flex justify-content-center align-items-center py-5">' +
            '<div class="spinner-border text-success" role="status"></div></div>' +
        '</div>'
    );
}

/**
 * Build a single table row string from a row data object.
 * @param {Object} r
 * @param {boolean} hasVariants
 * @returns {string}
 */
function _buildPPTxRow(r, hasVariants) {
    var muid    = parseInt(r.ModuleUID, 10) || 0;
    var mMeta   = _ppTxModuleMap[muid] || { label: 'Module ' + muid, color: 'secondary', dir: 'none' };
    var status  = r.DocStatus || '—';
    var badgeCls= _ppTxStatusColors[status] || 'secondary';
    var party   = r.PartyType === 'C' ? (r.CustomerName || '—') : (r.VendorName || '—');
    var qty     = Math.abs(parseFloat(r.Quantity) || 0);
    var up      = parseFloat(r.UnitPrice) || 0;
    var amount  = parseFloat(r.LineAmount) || (qty * up);
    var dir     = mMeta.dir;
    var variant = r.VariantLabel || '';
    var qtyHtml = dir === 'in'
        ? '<span class="pp-tx-qty-in">' + qty + '</span>'
        : dir === 'out'
            ? '<span class="pp-tx-qty-out">' + qty + '</span>'
            : '<span class="pp-tx-qty-neutral">' + qty + '</span>';
    var varCol  = hasVariants
        ? '<td>' + (variant ? '<span class="pp-tx-variant-chip">' + _ppEsc(variant) + '</span>' : '<span class="text-muted">—</span>') + '</td>'
        : '';
    return '<tr data-module="' + muid + '" data-status="' + _ppEsc(status) + '">' +
        '<td><div class="pp-tx-ref">' + _ppEsc(r.UniqueNumber || '—') + '</div>' +
            '<div class="pp-tx-date">' + _ppFmtDate(r.TransDate) + '</div></td>' +
        '<td><span class="badge bg-label-' + mMeta.color + ' pp-tx-badge">' + _ppEsc(mMeta.label) + '</span></td>' +
        '<td><div class="pp-tx-party" title="' + _ppEsc(party) + '">' + _ppEsc(party) + '</div></td>' +
        varCol +
        '<td class="text-end text-nowrap">' + qtyHtml + '</td>' +
        '<td class="text-end text-nowrap text-muted pp-tx-up">' + _ppCurSym + ' ' + _ppFmtNum(up) + '</td>' +
        '<td class="text-end text-nowrap pp-tx-amt">' + _ppCurSym + ' ' + _ppFmtNum(amount) + '</td>' +
        '<td><span class="badge bg-label-' + badgeCls + ' pp-tx-badge">' + _ppEsc(status) + '</span></td>' +
    '</tr>';
}

/**
 * Inject rows into the grid after AJAX returns, wire up filter + export.
 * @param {Array} rows
 * @returns {void}
 */
function _renderPPTxGrid(rows) {
    _ppTxAllRows     = rows.filter(function(r) { return r.DocStatus !== 'Draft'; });
    _ppTxVisibleRows = _ppTxAllRows.slice();
    var hasVariants  = _ppTxAllRows.some(function(r) { return !!r.VariantLabel; });

    var thead = '<tr>' +
        '<th>Date &amp; Ref</th><th>Module</th><th>Party</th>' +
        (hasVariants ? '<th>Variant</th>' : '') +
        '<th class="text-end">Qty</th><th class="text-end">Unit Price</th>' +
        '<th class="text-end">Amount</th><th>Status</th></tr>';

    var tbody = _ppTxAllRows.length
        ? _ppTxAllRows.map(function(r) { return _buildPPTxRow(r, hasVariants); }).join('')
        : '<tr><td colspan="' + (hasVariants ? 8 : 7) + '" class="text-center py-5">' +
          '<div class="pp-tx-empty"><i class="ph ph-receipt"></i>' +
          '<div class="pp-tx-empty-title">No transactions found for this product</div></div></td></tr>';

    var tableHtml =
        '<div class="pp-tx-wrap">' +
        '<table class="pp-tx-tbl" id="ppTxTable">' +
        '<thead>' + thead + '</thead>' +
        '<tbody>' + tbody + '</tbody>' +
        '</table></div>';

    if (_ppTxAllRows.length) {
        tableHtml += '<div class="pp-tx-footer-note">Showing up to 100 most recent transactions — use the transaction pages for full history.</div>';
    }

    $('#ppTxGridWrap').html(tableHtml);
    $('#ppTxVisibleCount').text(_ppTxAllRows.length + ' record' + (_ppTxAllRows.length !== 1 ? 's' : ''));
    $('.pp-tx-export-btn').prop('disabled', _ppTxAllRows.length === 0);
}

/**
 * Apply filter to table rows on Filter button click.
 * @returns {void}
 */
function _applyPPTxFilter() {
    var mod = $('#ppTxModuleFilter').val();
    var st  = $('#ppTxStatusFilter').val();
    _ppTxVisibleRows = _ppTxAllRows.filter(function(r) {
        var matchMod = !mod || String(r.ModuleUID) === String(mod);
        var matchSt  = !st  || r.DocStatus === st;
        return matchMod && matchSt;
    });
    $('#ppTxTable tbody tr').each(function() {
        var $tr      = $(this);
        var matchMod = !mod || String($tr.data('module')) === String(mod);
        var matchSt  = !st  || $tr.data('status') === st;
        $tr.toggle(matchMod && matchSt);
    });
    $('#ppTxVisibleCount').text(_ppTxVisibleRows.length + ' record' + (_ppTxVisibleRows.length !== 1 ? 's' : ''));
}

/**
 * Trigger file download with given content.
 * @param {string} content
 * @param {string} filename
 * @param {string} mime
 * @returns {void}
 */
function _ppTxDownload(content, filename, mime) {
    var blob = new Blob([content], { type: mime });
    var url  = URL.createObjectURL(blob);
    var a    = document.createElement('a');
    a.href   = url; a.download = filename;
    document.body.appendChild(a); a.click();
    setTimeout(function() { document.body.removeChild(a); URL.revokeObjectURL(url); }, 100);
}

/**
 * Build CSV string from visible rows, with org header lines at top.
 * @returns {string}
 */
function _ppTxBuildCsv() {
    var hasVar  = _ppTxVisibleRows.some(function(r) { return !!r.VariantLabel; });
    var now     = new Date().toLocaleString();
    var csvEsc  = function(v) { v = String(v||''); return v.indexOf(',')>-1||v.indexOf('"')>-1||v.indexOf('\n')>-1 ? '"'+v.replace(/"/g,'""')+'"' : v; };
    var lines   = [];
    if (_ppOrgName)  lines.push(csvEsc(_ppOrgName));
    var addr = [_ppOrgAddress, _ppOrgCity, _ppOrgState, _ppOrgPincode].filter(Boolean).join(', ');
    if (addr)        lines.push(csvEsc(addr));
    if (_ppOrgGSTIN) lines.push(csvEsc('GSTIN: ' + _ppOrgGSTIN));
    var contact = [_ppOrgPhone ? 'Ph: ' + _ppOrgPhone : '', _ppOrgEmail ? 'Email: ' + _ppOrgEmail : ''].filter(Boolean).join(' | ');
    if (contact)     lines.push(csvEsc(contact));
    lines.push(csvEsc('Printed on: ' + now));
    lines.push('');
    var headers = ['Date','Ref No','Module','Party'];
    if (hasVar) headers.push('Variant');
    headers.push('Qty','Unit Price','Amount','Status');
    lines.push(headers.map(csvEsc).join(','));
    _ppTxVisibleRows.forEach(function(r) {
        var muid = parseInt(r.ModuleUID,10)||0;
        var mod  = (_ppTxModuleMap[muid]||{}).label||('Module '+muid);
        var party= r.PartyType==='C'?(r.CustomerName||''):(r.VendorName||'');
        var row  = [_ppFmtDate(r.TransDate), r.UniqueNumber||'', mod, party];
        if (hasVar) row.push(r.VariantLabel||'');
        row.push(r.Quantity||0, parseFloat(r.UnitPrice||0).toFixed(_ppDecPlaces),
                 parseFloat(r.LineAmount||0).toFixed(_ppDecPlaces), r.DocStatus||'');
        lines.push(row.map(csvEsc).join(','));
    });
    return lines.join('\r\n');
}

/**
 * Build Excel-compatible HTML table from visible rows, with org header rows at top.
 * @returns {string}
 */
function _ppTxBuildExcelHtml() {
    var hasVar    = _ppTxVisibleRows.some(function(r) { return !!r.VariantLabel; });
    var colCount  = hasVar ? 9 : 8;
    var now       = new Date().toLocaleString();
    var th        = function(v) { return '<th style="background:#f0f0f0;font-weight:bold;border:1px solid #ccc;padding:6px 10px">' + _ppEsc(v) + '</th>'; };
    var td        = function(v,align) { return '<td style="border:1px solid #ccc;padding:5px 10px;text-align:'+(align||'left')+'">' + _ppEsc(String(v||'')) + '</td>'; };
    var orgTd     = function(v,style) { return '<td colspan="'+colCount+'" style="border:none;padding:4px 6px;'+(style||'')+'">' + _ppEsc(String(v||'')) + '</td>'; };
    var addr      = [_ppOrgAddress, _ppOrgCity, _ppOrgState, _ppOrgPincode].filter(Boolean).join(', ');
    var contact   = [_ppOrgPhone ? 'Ph: ' + _ppOrgPhone : '', _ppOrgEmail ? 'Email: ' + _ppOrgEmail : ''].filter(Boolean).join('  |  ');
    var orgRows   = '';
    if (_ppOrgName)  orgRows += '<tr>' + orgTd(_ppOrgName, 'font-weight:bold;font-size:14px') + '</tr>';
    if (addr)        orgRows += '<tr>' + orgTd(addr, 'color:#555') + '</tr>';
    if (_ppOrgGSTIN) orgRows += '<tr>' + orgTd('GSTIN: ' + _ppOrgGSTIN, 'color:#555') + '</tr>';
    if (contact)     orgRows += '<tr>' + orgTd(contact, 'color:#555') + '</tr>';
    orgRows += '<tr>' + orgTd('Printed on: ' + now, 'color:#888;font-size:11px') + '</tr>';
    orgRows += '<tr><td colspan="'+colCount+'" style="border:none;padding:6px 0"></td></tr>';
    var headers = [th('Date'),th('Ref No'),th('Module'),th('Party')];
    if (hasVar) headers.push(th('Variant'));
    headers.push(th('Qty'),th('Unit Price'),th('Amount'),th('Status'));
    var rows = _ppTxVisibleRows.map(function(r) {
        var muid  = parseInt(r.ModuleUID,10)||0;
        var mod   = (_ppTxModuleMap[muid]||{}).label||('Module '+muid);
        var party = r.PartyType==='C'?(r.CustomerName||''):(r.VendorName||'');
        var cells = [td(_ppFmtDate(r.TransDate)),td(r.UniqueNumber||''),td(mod),td(party)];
        if (hasVar) cells.push(td(r.VariantLabel||''));
        cells.push(
            td(r.Quantity||0,'right'),
            td(parseFloat(r.UnitPrice||0).toFixed(_ppDecPlaces),'right'),
            td(parseFloat(r.LineAmount||0).toFixed(_ppDecPlaces),'right'),
            td(r.DocStatus||'')
        );
        return '<tr>' + cells.join('') + '</tr>';
    });
    return '<table border="1" cellspacing="0">' +
           '<tbody>' + orgRows + '</tbody>' +
           '<thead><tr>' + headers.join('') + '</tr></thead>' +
           '<tbody>' + rows.join('') + '</tbody>' +
           '</table>';
}

/**
 * Open a clean print window with org header and visible transaction rows.
 * @returns {void}
 */
function _ppTxPrint() {
    var hasVar   = _ppTxVisibleRows.some(function(r) { return !!r.VariantLabel; });
    var title    = ($('#ppModalTitle').text() || 'Product') + ' — Transactions';
    var now      = new Date().toLocaleString();
    var th       = function(v,cls) { return '<th' + (cls?' class="'+cls+'"':'') + '>' + _ppEsc(v) + '</th>'; };
    var tHead    = '<tr>' + th('Date') + th('Ref No') + th('Module') + th('Party') +
                   (hasVar?th('Variant'):'') + th('Qty','num') + th('Unit Price','num') + th('Amount','num') + th('Status') + '</tr>';
    var tRows    = _ppTxVisibleRows.map(function(r) {
        var muid  = parseInt(r.ModuleUID,10)||0;
        var mod   = (_ppTxModuleMap[muid]||{}).label||('Module '+muid);
        var party = r.PartyType==='C'?(r.CustomerName||'—'):(r.VendorName||'—');
        var qty   = parseFloat(r.Quantity)||0;
        var amt   = parseFloat(r.LineAmount)||(qty*parseFloat(r.UnitPrice||0));
        return '<tr>' +
            '<td>' + _ppFmtDate(r.TransDate) + '</td>' +
            '<td><strong>' + _ppEsc(r.UniqueNumber||'—') + '</strong></td>' +
            '<td>' + _ppEsc(mod) + '</td>' +
            '<td>' + _ppEsc(party) + '</td>' +
            (hasVar ? '<td>' + _ppEsc(r.VariantLabel||'—') + '</td>' : '') +
            '<td class="num">' + qty + '</td>' +
            '<td class="num">' + _ppCurSym + ' ' + _ppFmtNum(parseFloat(r.UnitPrice||0)) + '</td>' +
            '<td class="num">' + _ppCurSym + ' ' + _ppFmtNum(amt) + '</td>' +
            '<td>' + _ppEsc(r.DocStatus||'—') + '</td>' +
            '</tr>';
    }).join('');
    var addr    = [_ppOrgAddress, _ppOrgCity, _ppOrgState, _ppOrgPincode].filter(Boolean).join(', ');
    var contact = [_ppOrgPhone ? 'Ph: ' + _ppOrgPhone : '', _ppOrgEmail ? _ppOrgEmail : ''].filter(Boolean).join('  |  ');
    var orgHtml = '<div class="org-hdr">' +
        (_ppOrgName  ? '<div class="org-name">' + _ppEsc(_ppOrgName) + '</div>' : '') +
        (addr        ? '<div class="org-line">' + _ppEsc(addr) + '</div>' : '') +
        (_ppOrgGSTIN ? '<div class="org-line">GSTIN: ' + _ppEsc(_ppOrgGSTIN) + '</div>' : '') +
        (contact     ? '<div class="org-line">' + _ppEsc(contact) + '</div>' : '') +
        '</div>';
    var html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' + _ppEsc(title) + '</title>' +
        '<style>body{font-family:Arial,sans-serif;font-size:12px;margin:20px}' +
        '.org-hdr{margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #333}' +
        '.org-name{font-size:16px;font-weight:bold;color:#111;margin-bottom:3px}' +
        '.org-line{font-size:11px;color:#555;margin-top:2px}' +
        'h2{font-size:14px;margin:10px 0 4px}' +
        '.print-meta{margin:0 0 12px;color:#666;font-size:11px}' +
        'table{border-collapse:collapse;width:100%}' +
        'th{background:#f0f0f0;border:1px solid #ccc;padding:6px 8px;font-size:11px;text-align:left}' +
        'td{border:1px solid #ddd;padding:5px 8px;font-size:11px}' +
        '.num{text-align:right}' +
        'tr:nth-child(even) td{background:#fafafa}' +
        '@media print{@page{margin:1cm}}</style>' +
        '</head><body>' +
        orgHtml +
        '<h2>' + _ppEsc(title) + '</h2>' +
        '<p class="print-meta">Printed on ' + _ppEsc(now) + ' &nbsp;|&nbsp; ' + _ppTxVisibleRows.length + ' record(s)</p>' +
        '<table><thead>' + tHead + '</thead><tbody>' + tRows + '</tbody></table>' +
        '</body></html>';
    var win = window.open('', '_blank', 'width=900,height=650');
    if (!win) { showToastNotification('Please allow pop-ups to use Print Preview.', 'warning'); return; }
    win.document.write(html);
    win.document.close();
    win.focus();
    setTimeout(function() { win.print(); }, 400);
}

/**
 * Export visible transaction rows as a PDF file using jsPDF + autoTable (lazy-loaded).
 * @returns {void}
 */
function _ppTxExportPdf() {
    if (!_ppTxVisibleRows.length) return;

    function _buildPdf() {
        var hasVar       = _ppTxVisibleRows.some(function(r) { return !!r.VariantLabel; });
        var doc          = new window.jspdf.jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });
        var pageW        = doc.internal.pageSize.getWidth();
        var margin       = 40;
        var y            = 30;

        // ── Org header ────────────────────────────────────────────────────────
        if (_ppOrgName) {
            doc.setFontSize(14); doc.setFont(undefined, 'bold');
            doc.text(_ppOrgName, margin, y); y += 18;
        }
        doc.setFontSize(8.5); doc.setFont(undefined, 'normal');
        var addr = [_ppOrgAddress, _ppOrgCity, _ppOrgState, _ppOrgPincode].filter(Boolean).join(', ');
        if (addr)        { doc.text(addr, margin, y); y += 12; }
        if (_ppOrgGSTIN) { doc.text('GSTIN: ' + _ppOrgGSTIN, margin, y); y += 12; }
        var contact = [_ppOrgPhone ? 'Ph: ' + _ppOrgPhone : '', _ppOrgEmail || ''].filter(Boolean).join('   |   ');
        if (contact)     { doc.text(contact, margin, y); y += 12; }

        // ── Separator line ────────────────────────────────────────────────────
        y += 4;
        doc.setDrawColor(180); doc.setLineWidth(0.5);
        doc.line(margin, y, pageW - margin, y); y += 10;

        // ── Report title + meta ───────────────────────────────────────────────
        var title = ($('#ppModalTitle').text() || 'Product') + ' — Transactions';
        doc.setFontSize(11); doc.setFont(undefined, 'bold');
        doc.text(title, margin, y); y += 14;
        doc.setFontSize(8); doc.setFont(undefined, 'normal');
        doc.text('Printed on: ' + new Date().toLocaleString() + '   |   ' + _ppTxVisibleRows.length + ' record(s)', margin, y);

        // ── Table ─────────────────────────────────────────────────────────────
        var head = [['Date', 'Ref No', 'Module', 'Party']];
        if (hasVar) head[0].push('Variant');
        head[0].push('Qty', 'Unit Price', 'Amount', 'Status');

        var body = _ppTxVisibleRows.map(function(r) {
            var muid  = parseInt(r.ModuleUID, 10) || 0;
            var mod   = (_ppTxModuleMap[muid] || {}).label || ('Module ' + muid);
            var party = r.PartyType === 'C' ? (r.CustomerName || '—') : (r.VendorName || '—');
            var qty   = Math.abs(parseFloat(r.Quantity) || 0);
            var up    = parseFloat(r.UnitPrice  || 0);
            var amt   = parseFloat(r.LineAmount || 0) || (qty * up);
            var row   = [_ppFmtDate(r.TransDate), r.UniqueNumber || '—', mod, party];
            if (hasVar) row.push(r.VariantLabel || '—');
            row.push(qty, up.toFixed(_ppDecPlaces), amt.toFixed(_ppDecPlaces), r.DocStatus || '—');
            return row;
        });

        var numStart    = hasVar ? 5 : 4;
        var colStyles   = {};
        colStyles[numStart]     = { halign: 'right' };
        colStyles[numStart + 1] = { halign: 'right' };
        colStyles[numStart + 2] = { halign: 'right' };

        doc.autoTable({
            startY       : y + 10,
            head         : head,
            body         : body,
            styles       : { fontSize: 8, cellPadding: 4, overflow: 'linebreak' },
            headStyles   : { fillColor: [240, 242, 245], textColor: [60, 60, 60], fontStyle: 'bold', lineWidth: 0.3, lineColor: [200, 200, 200] },
            alternateRowStyles: { fillColor: [250, 250, 252] },
            columnStyles : colStyles,
            margin       : { left: margin, right: margin },
        });

        doc.save('transactions.pdf');
    }

    // Lazy-load jsPDF + autoTable on first call
    if (window.jspdf && window.jspdf.jsPDF) { _buildPdf(); return; }
    ajaxLoading(1);
    var s1 = document.createElement('script');
    s1.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
    s1.onload = function() {
        var s2 = document.createElement('script');
        s2.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js';
        s2.onload  = function() { ajaxLoading(0); _buildPdf(); };
        s2.onerror = function() { ajaxLoading(0); showToastNotification('Failed to load PDF library.', 'danger'); };
        document.head.appendChild(s2);
    };
    s1.onerror = function() { ajaxLoading(0); showToastNotification('Failed to load PDF library.', 'danger'); };
    document.head.appendChild(s1);
}

/**
 * Render the Overview tab from services JSON data.
 * Also updates the modal header (title, subtitle, avatar, edit button).
 * @param {Object} d - product data object from services
 * @returns {void}
 */
function _renderPPOverview(d) {
    if (!d) return;
    var initials = (d.ProductName || '?').split(' ').slice(0, 2).map(function(w) { return (w || '')[0] || ''; }).join('').toUpperCase();
    $('#ppAvatarInitials').text(initials);
    $('#ppModalTitle').text(d.ProductName || '');
    $('#ppModalSubtitle').text(d.ProductType || '');
    $('#ppBtnEdit').attr('data-uid', d.ProductUID);

    var html = '';

    if (d.IsLowStock) {
        html += '<div class="alert alert-warning py-2 px-3 mx-3 mt-3 mb-0" role="alert">' +
                '<i class="ph ph-warning me-1"></i> Low stock — only <strong>' + _ppFmtNum(d.CurrentStock) + '</strong> ' + _ppEsc(d.UnitName || 'units') + ' remaining (threshold: ' + _ppFmtNum(d.LowStockLevel) + ').' +
                '</div>';
    }
    if (d.NotForSale) {
        html += '<div class="alert alert-secondary py-2 px-3 mx-3 mt-3 mb-0" role="alert">' +
                '<i class="ph ph-prohibit me-1"></i> This product is marked as <strong>Not For Sale</strong>.' +
                '</div>';
    }

    var sp = parseFloat(d.SellingPrice) || 0;
    var pp = parseFloat(d.PurchasePrice) || 0;
    var margin = sp > 0 ? (((sp - pp) / sp) * 100).toFixed(1) + '%' : '—';

    html += '<div class="pp-kpi-row">' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Current Stock</div><div class="pp-kpi-val">' + _ppFmtNum(d.CurrentStock || 0) + ' <small class="text-muted">' + _ppEsc(d.UnitName || '') + '</small></div></div>' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Selling Price</div><div class="pp-kpi-val">' + _ppCurSym + ' ' + _ppFmtNum(sp) + '</div></div>' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Purchase Price</div><div class="pp-kpi-val">' + _ppCurSym + ' ' + _ppFmtNum(pp) + '</div></div>' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Margin</div><div class="pp-kpi-val">' + margin + '</div></div>' +
    '</div>';

    html += '<div class="pp-cards-row">';

    var detailRows = '';
    if (d.ProductCode)  detailRows += '<div class="pp-detail-key">Code</div><div class="pp-detail-val">' + _ppEsc(d.ProductCode) + '</div>';
    if (d.ProductType)  detailRows += '<div class="pp-detail-key">Type</div><div class="pp-detail-val">' + _ppEsc(d.ProductType) + '</div>';
    if (d.CategoryName) detailRows += '<div class="pp-detail-key">Category</div><div class="pp-detail-val">' + _ppEsc(d.CategoryName) + '</div>';
    if (d.UnitName)     detailRows += '<div class="pp-detail-key">Unit</div><div class="pp-detail-val">' + _ppEsc(d.UnitName) + '</div>';
    if (d.HSNCode)      detailRows += '<div class="pp-detail-key">HSN</div><div class="pp-detail-val">' + _ppEsc(d.HSNCode) + '</div>';
    if (d.TaxName)      detailRows += '<div class="pp-detail-key">Tax</div><div class="pp-detail-val">' + _ppEsc(d.TaxName) + '</div>';
    if (d.BrandName || d.SizeName) {
        var chips = (d.BrandName ? '<span class="badge bg-label-info me-1">' + _ppEsc(d.BrandName) + '</span>' : '') +
                    (d.SizeName  ? '<span class="badge bg-label-secondary">'  + _ppEsc(d.SizeName)  + '</span>' : '');
        detailRows += '<div class="pp-detail-key">Variants</div><div class="pp-detail-val">' + chips + '</div>';
    }
    var activeBadge = d.IsActive ? '<span class="badge bg-label-success">Active</span>' : '<span class="badge bg-label-danger">Inactive</span>';
    detailRows += '<div class="pp-detail-key">Status</div><div class="pp-detail-val">' + activeBadge + '</div>';
    html += '<div class="pp-card"><div class="pp-card-title">Product Details</div><div class="pp-detail-grid">' + detailRows + '</div></div>';

    var priceRows = '';
    if (d.MRP)           priceRows += '<div class="pp-detail-key">MRP</div><div class="pp-detail-val">' + _ppCurSym + ' ' + _ppFmtNum(d.MRP) + '</div>';
    priceRows += '<div class="pp-detail-key">Selling Price</div><div class="pp-detail-val fw-semibold">' + _ppCurSym + ' ' + _ppFmtNum(sp) + '</div>';
    priceRows += '<div class="pp-detail-key">Purchase Price</div><div class="pp-detail-val">' + _ppCurSym + ' ' + _ppFmtNum(pp) + '</div>';
    if (d.IsInclTax !== undefined && d.IsInclTax !== null) {
        priceRows += '<div class="pp-detail-key">Tax Incl.</div><div class="pp-detail-val">' + (d.IsInclTax ? 'Yes' : 'No') + '</div>';
    }
    html += '<div class="pp-card"><div class="pp-card-title">Pricing</div><div class="pp-detail-grid">' + priceRows + '</div></div>';

    html += '</div>';

    if (d.Description) {
        html += '<div class="pp-section"><div class="pp-section-title">Description</div><div class="pp-description">' + _ppEsc(d.Description) + '</div></div>';
    }

    if (d.TopCustomers && d.TopCustomers.length) {
        var tcRows = d.TopCustomers.map(function(c) {
            return '<tr><td>' + _ppEsc(c.CustomerName || c.Name || '') + '</td>' +
                   '<td class="text-end">' + _ppFmtNum(c.TotalQty || 0) + '</td>' +
                   '<td class="text-end">' + _ppCurSym + ' ' + _ppFmtNum(c.TotalAmount || 0) + '</td></tr>';
        }).join('');
        html += '<div class="pp-section"><div class="pp-section-title">Top Customers</div>' +
                '<table class="pp-mini-tbl"><thead><tr><th>Customer</th><th class="text-end">Qty</th><th class="text-end">Amount</th></tr></thead>' +
                '<tbody>' + tcRows + '</tbody></table></div>';
    }

    var recInfo = [];
    if (d.CreatedAt) recInfo.push('Created: ' + _ppEsc(d.CreatedAt) + (d.CreatedBy ? ' by ' + _ppEsc(d.CreatedBy) : ''));
    if (d.UpdatedAt) recInfo.push('Updated: ' + _ppEsc(d.UpdatedAt) + (d.UpdatedBy ? ' by ' + _ppEsc(d.UpdatedBy) : ''));
    if (recInfo.length) {
        html += '<div class="pp-record-info">' + recInfo.map(function(r) { return '<span>' + r + '</span>'; }).join('') + '</div>';
    }

    $('#ppTabContent_overview').html(html);
}

/**
 * Render the Stock tab from services JSON data.
 * @param {Object} d - stock data object from services
 * @returns {void}
 */
function _renderPPStock(d) {
    if (!d) return;
    var html = '<div class="pp-kpi-row">' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Current Stock</div><div class="pp-kpi-val">' + _ppFmtNum(d.CurrentStock || 0) + '</div></div>' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Opening Stock</div><div class="pp-kpi-val">' + _ppFmtNum(d.OpeningStock || 0) + '</div></div>' +
        '<div class="pp-kpi-item"><div class="pp-kpi-label">Movements</div><div class="pp-kpi-val">' + (d.MovementCount || 0) + '</div></div>' +
    '</div>';

    if (d.Variants && d.Variants.length) {
        var varRows = d.Variants.map(function(v) {
            var label = [v.SizeName, v.BrandName].filter(Boolean).join(' · ');
            var codeChip = v.BrandCode ? ' <span class="badge bg-label-secondary">' + _ppEsc(v.BrandCode) + '</span>' : '';
            var qty = parseFloat(v.CurrentQty) || 0;
            var aClr = qty > 0 ? 'text-success' : (qty < 0 ? 'text-danger' : 'text-muted');
            return '<div class="pp-variant-row">' +
                   '<div class="pp-variant-label">' + _ppEsc(label) + codeChip + '</div>' +
                   '<div class="pp-variant-qty ' + aClr + '">' + _ppFmtNum(qty) + '</div></div>';
        }).join('');
        html += '<div class="pp-section"><div class="pp-section-title">Variants</div><div class="pp-variant-grid">' + varRows + '</div></div>';
    }

    if (d.Movements && d.Movements.length) {
        var mvRows = d.Movements.map(function(m) {
            var inQ  = parseFloat(m.InQty)  || 0;
            var outQ = parseFloat(m.OutQty) || 0;
            return '<tr>' +
                '<td class="text-nowrap">' + _ppFmtDate(m.TransDate) + '</td>' +
                '<td>' + _ppEsc(m.ModuleName || '') + '</td>' +
                '<td>' + _ppEsc(m.UniqueNumber || '') + '</td>' +
                '<td class="text-end text-success">' + (inQ  > 0 ? '+' + _ppFmtNum(inQ)  : '') + '</td>' +
                '<td class="text-end text-danger">'  + (outQ > 0 ? '−' + _ppFmtNum(outQ) : '') + '</td>' +
                '<td class="text-end fw-semibold">'  + _ppFmtNum(m.RunningBalance || 0) + '</td></tr>';
        }).join('');
        html += '<div class="pp-section"><div class="pp-section-title">Stock Movements</div>' +
                '<div class="table-responsive"><table class="pp-mini-tbl">' +
                '<thead><tr><th>Date</th><th>Module</th><th>Ref</th><th class="text-end">In</th><th class="text-end">Out</th><th class="text-end">Balance</th></tr></thead>' +
                '<tbody>' + mvRows + '</tbody></table></div></div>';
    }

    $('#ppTabContent_stock').html(html);
}

/**
 * Render the History tab from services JSON data.
 * @param {Object} d - history data object from services
 * @returns {void}
 */
function _renderPPHistory(d) {
    if (!d) return;
    var rows = (d.Rows || d || []);
    if (!rows.length) {
        $('#ppTabContent_history').html(
            '<div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">' +
            '<i class="ph ph-clock-counter-clockwise fs-1 mb-2 opacity-50"></i><div>No history records found.</div></div>'
        );
        return;
    }
    var actionClr = { Created: 'success', Updated: 'primary', Deleted: 'danger', Restored: 'warning', 'Status Changed': 'info' };
    var html = '<div class="pp-history-timeline">';
    rows.forEach(function(r) {
        var clr = actionClr[r.ActionType] || 'secondary';
        html += '<div class="pp-history-item">' +
            '<div class="pp-history-dot bg-' + clr + '"></div>' +
            '<div class="pp-history-body">' +
                '<div class="pp-history-header">' +
                    '<span class="badge bg-label-' + clr + '">' + _ppEsc(r.ActionType || '') + '</span>' +
                    '<span class="pp-history-meta">' + _ppEsc(r.ChangedByName || '') + ' &middot; ' + _ppEsc(r.ChangedAt || '') + '</span>' +
                '</div>';
        if (r.FieldName) {
            html += '<table class="pp-diff-tbl mt-2"><thead><tr><th>Field</th><th>Old</th><th>New</th></tr></thead>' +
                    '<tbody><tr><td>' + _ppEsc(r.FieldName) + '</td>' +
                    '<td class="text-danger">' + _ppEsc(r.OldValue || '—') + '</td>' +
                    '<td class="text-success">' + _ppEsc(r.NewValue || '—') + '</td></tr></tbody></table>';
        }
        if (r.Source || r.IPAddress) {
            html += '<div class="pp-history-source text-muted">' +
                    (r.Source    ? '<span>' + _ppEsc(r.Source)    + '</span>' : '') +
                    (r.IPAddress ? '<span>IP: ' + _ppEsc(r.IPAddress) + '</span>' : '') +
                    '</div>';
        }
        html += '</div></div>';
    });
    html += '</div>';
    $('#ppTabContent_history').html(html);
}

/**
 * Loads a product profile tab via AJAX (fetched once, cached thereafter).
 * Transactions tab renders a static shell immediately, then fetches rows separately.
 * @param {string} tab - Tab name: overview | transactions | stock | history
 * @returns {void}
 */
function _loadPPTab(tab) {
    var $pane = $('#ppTabContent_' + tab);
    if (_ppTabLoaded[tab]) return;

    if (tab === 'transactions') {
        _initPPTxShell($pane);
        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/products/getProductProfileTab/' + _ppCurrentUID + '/transactions?orgId=' + parseInt(JwtData.Org.OrgUID, 10),
            method  : 'GET',
            headers : { Authorization: 'Bearer ' + JwtToken },
            success : function(res) {
                if (!res || res.Error) {
                    $('#ppTxGridWrap').html('<div class="alert alert-danger m-4">' + _ppEsc(res && res.Message ? res.Message : 'Failed to load.') + '</div>');
                    return;
                }
                _renderPPTxGrid(res.Rows || []);
                _ppTabLoaded['transactions'] = true;
            },
            error: function() {
                $('#ppTxGridWrap').html('<div class="alert alert-danger m-4">An error occurred. Please try again.</div>');
            },
            complete: function() { ajaxLoading(1); }
        });
        return;
    }

    $pane.html(
        '<div class="d-flex justify-content-center align-items-center py-5">' +
        '<div class="spinner-border text-success" role="status"></div></div>'
    );

    ajaxLoading(0);
    $.ajax({
        url     : global_services_url + 'api/products/getProductProfileTab/' + _ppCurrentUID + '/' + tab + '?orgId=' + parseInt(JwtData.Org.OrgUID, 10),
        method  : 'GET',
        headers : { Authorization: 'Bearer ' + JwtToken },
        success : function(res) {
            if (!res || res.Error) {
                $pane.html('<div class="alert alert-danger m-4">' + _ppEsc(res && res.Message ? res.Message : 'Failed to load.') + '</div>');
                return;
            }
            var data = res.Data || res;
            if (tab === 'overview') {
                var p = data.Prod || data;
                _renderPPOverview({
                    ProductUID    : p.ProductUID,
                    ProductName   : p.ItemName    || p.ProductName,
                    ProductType   : p.ProductType,
                    ProductCode   : p.PartNumber  || p.SKU || p.ProductCode,
                    CurrentStock  : p.AvailableQty != null ? p.AvailableQty : (p.CurrentStock || 0),
                    UnitName      : p.UnitShortName || p.UnitName,
                    IsLowStock    : p.LowStockAlertAt > 0 && p.AvailableQty < p.LowStockAlertAt,
                    LowStockLevel : p.LowStockAlertAt || p.LowStockLevel,
                    SellingPrice  : p.SellingPrice,
                    PurchasePrice : p.PurchasePrice,
                    MRP           : p.MRP,
                    IsInclTax     : p.IsInclTax,
                    CategoryName  : p.CategoryName,
                    HSNCode       : p.HSNSACCode  || p.HSNCode,
                    TaxName       : p.SellingTaxType || p.TaxName,
                    BrandName     : p.BrandName,
                    SizeName      : p.SizeName,
                    IsActive      : p.IsActive,
                    NotForSale    : p.NotForSale,
                    Description   : p.Description,
                    TopCustomers  : data.TopCustomers || [],
                    CreatedAt     : p.CreatedOn  || p.CreatedAt,
                    UpdatedAt     : p.UpdatedOn  || p.UpdatedAt,
                    CreatedBy     : p.CreatedBy,
                    UpdatedBy     : p.UpdatedBy,
                });
            } else if (tab === 'stock') {
                _renderPPStock(data);
            } else if (tab === 'history') {
                _renderPPHistory(data);
            }
            _ppTabLoaded[tab] = true;
        },
        error: function() {
            $pane.html('<div class="alert alert-danger m-4">An error occurred. Please try again.</div>');
        },
        complete: function() { ajaxLoading(1); }
    });
}

// Tab click handler
$(document).on('click', '.pp-tab-link', function () {
    var tab = $(this).data('tab');
    $('#ppTabNav .pp-tab-link').removeClass('active');
    $(this).addClass('active');
    $('#ppTabContent .pp-tab-pane').removeClass('d-block').addClass('d-none');
    $('#ppTabContent_' + tab).removeClass('d-none').addClass('d-block');
    _loadPPTab(tab);
});

// Open from product name link in the list
$(document).on('click', '.prod-profile-link', function (e) {
    e.preventDefault();
    var uid = parseInt($(this).data('uid'), 10);
    if (uid > 0) window.openProductProfile(uid);
});

// Edit button inside modal — close modal, then open edit form
$(document).on('click', '#ppBtnEdit', function () {
    var uid = $(this).data('uid');
    $('#productProfileModal').modal('hide');
    setTimeout(function () {
        $('[data-uid="' + uid + '"].editItem').first().trigger('click');
    }, 350);
});

// Transaction tab: Filter button
$(document).on('click', '#ppTxFilterBtn', function() { _applyPPTxFilter(); });

// Transaction tab: Reset button
$(document).on('click', '#ppTxResetBtn', function() {
    $('#ppTxModuleFilter').val('');
    $('#ppTxStatusFilter').val('');
    $('#ppTxTable tbody tr').show();
    _ppTxVisibleRows = _ppTxAllRows.slice();
    $('#ppTxVisibleCount').text(_ppTxAllRows.length + ' record' + (_ppTxAllRows.length !== 1 ? 's' : ''));
});

// Transaction tab: Export — Print Preview
$(document).on('click', '#ppTxExportPrint', function(e) {
    e.preventDefault(); _ppTxPrint();
});

// Transaction tab: Export — PDF (auto-download via jsPDF)
$(document).on('click', '#ppTxExportPdf', function(e) {
    e.preventDefault(); _ppTxExportPdf();
});

// Transaction tab: Export — CSV
$(document).on('click', '#ppTxExportCsv', function(e) {
    e.preventDefault();
    if (!_ppTxVisibleRows.length) return;
    _ppTxDownload(_ppTxBuildCsv(), 'transactions.csv', 'text/csv;charset=utf-8;');
});

// Transaction tab: Export — Excel
$(document).on('click', '#ppTxExportExcel', function(e) {
    e.preventDefault();
    if (!_ppTxVisibleRows.length) return;
    var xls = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">' +
              '<head><meta charset="utf-8"><style>td,th{mso-number-format:"@"}</style></head>' +
              '<body>' + _ppTxBuildExcelHtml() + '</body></html>';
    _ppTxDownload(xls, 'transactions.xls', 'application/vnd.ms-excel');
});

// Reset modal state when fully hidden
$('#productProfileModal').on('hidden.bs.modal', function () {
    _ppTabLoaded     = {};
    _ppCurrentUID    = 0;
    _ppTxAllRows     = [];
    _ppTxVisibleRows = [];
    $('#ppTabContent .pp-tab-pane').empty();
    $('#ppModalTitle').text('');
    $('#ppModalSubtitle').text('');
    $('#ppBtnEdit').removeAttr('data-uid');
    $('#ppAvatarWrap').html('<span id="ppAvatarInitials" class="cp-avatar-initials"></span>');
});
</script>
