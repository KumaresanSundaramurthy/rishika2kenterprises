<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>


<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php
                $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Dashboard',
                    'pageIconBg'      => '#eef2ff',
                    'pageIconColor'   => '#696cff',
                ]); ?>
                <div class="container-xxl flex-grow-1 container-p-y">

                    <!-- ── KPI Tabs ──────────────────────────────────────────── -->
                    <div class="row g-3 mb-3">

                        <!-- Today's Sales -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-tab kpi-blue active"
                                 data-metric="sales"
                                 data-color="#0d6efd" data-rgb="13,110,253">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">Today's Sales</span>
                                        <div class="kpi-icon-wrap">
                                            <i class="ph ph-receipt kpi-ph-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value" id="kpiTodaySalesVal">—</div>
                                    <div class="kpi-sub text-muted" id="kpiTodaySalesSub">...</div>
                                </div>
                            </div>
                        </div>

                        <!-- This Month Sales -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-tab kpi-yellow"
                                 data-metric="monthly"
                                 data-color="#f59e0b" data-rgb="245,158,11">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">This Month</span>
                                        <div class="kpi-icon-wrap">
                                            <i class="ph ph-trend-up kpi-ph-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value" id="kpiMonthSalesVal">—</div>
                                    <div class="kpi-sub" id="kpiMonthSalesSub">
                                        <span class="kpi-badge flat">—</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- To Collect (Receivable) -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-tab kpi-green"
                                 data-metric="receivable"
                                 data-color="#198754" data-rgb="25,135,84">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">To Collect</span>
                                        <div class="kpi-icon-wrap">
                                            <i class="ph ph-arrow-circle-down kpi-ph-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value" id="kpiReceivableVal">—</div>
                                    <div class="kpi-sub text-muted">Customer outstanding</div>
                                </div>
                            </div>
                        </div>

                        <!-- To Pay (Payable) -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-tab kpi-red"
                                 data-metric="payable"
                                 data-color="#dc3545" data-rgb="220,53,69">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">To Pay</span>
                                        <div class="kpi-icon-wrap">
                                            <i class="ph ph-arrow-circle-up kpi-ph-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value" id="kpiPayableVal">—</div>
                                    <div class="kpi-sub text-muted">Vendor outstanding</div>
                                </div>
                            </div>
                        </div>

                        <!-- Today's Purchases (info card — no chart switch) -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-info">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">Today Bought</span>
                                        <div class="kpi-icon-wrap kpi-purch-icon">
                                            <i class="ph ph-tag kpi-purch-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value kpi-purch-val" id="kpiTodayPurchVal">—</div>
                                    <div class="kpi-sub text-muted" id="kpiTodayPurchSub">...</div>
                                </div>
                            </div>
                        </div>

                        <!-- This Month Purchases (info card — no chart switch) -->
                        <div class="col-6 col-sm-4 col-md-2">
                            <div class="card h-100 kpi-info">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="text-muted kpi-label">Month Purchases</span>
                                        <div class="kpi-icon-wrap kpi-mpurch-icon">
                                            <i class="ph ph-storefront kpi-mpurch-ico"></i>
                                        </div>
                                    </div>
                                    <div class="kpi-value kpi-mpurch-val" id="kpiMonthPurchVal">—</div>
                                    <div class="kpi-sub" id="kpiMonthPurchSub">
                                        <span class="kpi-badge flat">—</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ── Pending Actions Strip ──────────────────────────── -->
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body py-2 px-3 d-flex align-items-center gap-4 flex-wrap pend-strip">
                                    <span class="text-muted fw-semibold pend-strip-label">Pending Actions</span>
                                    <div class="pend-badge">
                                        <span class="pend-count pend-count-draft" id="pendDraftCount">—</span>
                                        <a href="<?= site_url('invoices') ?>?tab=Draft" class="pend-lnk">Drafts</a>
                                    </div>
                                    <div class="pend-badge">
                                        <span class="pend-count pend-count-inv" id="pendOpenInv">—</span>
                                        <a href="<?= site_url('invoices') ?>" class="pend-lnk">Open Invoices</a>
                                    </div>
                                    <div class="pend-badge">
                                        <span class="pend-count pend-count-po" id="pendOpenPOs">—</span>
                                        <a href="<?= site_url('purchaseorders') ?>" class="pend-lnk">Open POs</a>
                                    </div>
                                    <div class="pend-badge">
                                        <span class="pend-count pend-count-purch" id="pendOpenPurch">—</span>
                                        <a href="<?= site_url('purchases') ?>" class="pend-lnk">Open Purchases</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── Chart + Overdue ───────────────────────────────── -->
                    <div class="row g-3 mb-4">

                        <!-- Interactive Chart -->
                        <div class="col-md-8">
                            <div class="card h-100" id="dashChartCard">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="chart-title">
                                        <span class="chart-metric-dot" id="chartDot" style="background:#0d6efd;"></span>
                                        <span id="chartTitle">Sales — Last 30 Days</span>
                                    </span>
                                    <a href="<?= site_url('invoices') ?>" id="chartViewAllLink" class="btn btn-sm btn-outline-primary">View All</a>
                                </div>
                                <div class="card-body pt-2 pb-3" style="position:relative;">
                                    <div id="dashChartOverlay">
                                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                    </div>
                                    <!-- Dotted grid background (21st.dev pattern) -->
                                    <svg style="position:absolute;inset:16px;pointer-events:none;opacity:.4;" width="100%" height="100%">
                                        <defs>
                                            <pattern id="dotGrid" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                                                <circle cx="10" cy="10" r="1" fill="#94a3b8"/>
                                            </pattern>
                                        </defs>
                                        <rect width="100%" height="100%" fill="url(#dotGrid)"/>
                                    </svg>
                                    <canvas id="salesChart" height="110" style="position:relative;z-index:1;"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Overdue Invoices -->
                        <div class="col-md-4">
                            <div class="card h-100">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title text-danger"><i class="ph ph-clock-countdown me-1"></i>Overdue Invoices</span>
                                    <span class="badge bg-danger" id="overdueCount">—</span>
                                </div>
                                <div class="card-body p-0 dash-scroll-240" id="overdueBody">
                                    <div class="dash-spinner">
                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ── Top Customers + Recent Transactions ──────────── -->
                    <div class="row g-3">

                        <!-- Top Customers + Top Vendors (stacked) -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title">Top Customers</span>
                                    <a href="<?= site_url('customers') ?>" class="btn btn-sm btn-outline-secondary dash-view-all">View All</a>
                                </div>
                                <div class="card-body p-0" id="topCustBody">
                                    <div class="dash-spinner">
                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Top Vendors -->
                            <div class="card mt-3">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title">Top Vendors</span>
                                    <a href="<?= site_url('vendors') ?>" class="btn btn-sm btn-outline-secondary dash-view-all">View All</a>
                                </div>
                                <div class="card-body p-0" id="topVendBody">
                                    <div class="dash-spinner">
                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Transactions -->
                        <div class="col-md-8">
                            <div class="card h-100">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title">Recent Transactions</span>
                                    <a href="<?= site_url('invoices') ?>" class="btn btn-sm btn-outline-secondary dash-view-all">View All</a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm mb-0 dash-recent-tbl">
                                        <thead>
                                            <tr>
                                                <th class="ps-3 fw-semibold text-muted">Date</th>
                                                <th class="fw-semibold text-muted">Doc No</th>
                                                <th class="fw-semibold text-muted">Type</th>
                                                <th class="fw-semibold text-muted">Party</th>
                                                <th class="fw-semibold text-muted text-end pe-3">Amount</th>
                                                <th class="fw-semibold text-muted">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody id="recentTxnBody">
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <div class="spinner-border spinner-border-sm text-muted" role="status"></div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ── Expense Summary + Top Products ────────────────── -->
                    <div class="row g-3 mt-1 mb-4">

                        <!-- Expense Summary -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title"><i class="ph ph-wallet text-danger me-1"></i>Expenses — This Month</span>
                                    <a href="<?= site_url('expenses') ?>" class="btn btn-sm btn-outline-secondary dash-view-all">View All</a>
                                </div>
                                <div class="card-body py-3" id="expSummaryBody">
                                    <div class="dash-spinner">
                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Top Products -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header d-flex align-items-center justify-content-between py-2">
                                    <span class="fw-semibold dash-card-title"><i class="ph ph-cube text-primary me-1"></i>Top Products — This Month</span>
                                    <a href="<?= site_url('products') ?>" class="btn btn-sm btn-outline-secondary dash-view-all">View All</a>
                                </div>
                                <div class="card-body py-3" id="topProductsBody">
                                    <div class="dash-spinner">
                                        <div class="spinner-border spinner-border-sm" role="status"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="<?php echo _assetV('/js/common/datefilter.js'); ?>"></script>
<script src="<?php echo _assetV('/js/dashboard.js'); ?>"></script>