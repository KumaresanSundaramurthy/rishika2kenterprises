<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>

<style>
/* ── 21st.dev Line Charts 6 — KPI Tab Switcher ── */
.kpi-tab {
    cursor: pointer;
    border: 2px solid transparent;
    border-radius: 10px;
    transition: all .18s ease;
    user-select: none;
}
.kpi-tab:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(0,0,0,.08); }
.kpi-tab.active {
    border-color: var(--kpi-color, #0d6efd);
    background: rgba(var(--kpi-rgb, 13,110,253), .05) !important;
    box-shadow: 0 4px 18px rgba(var(--kpi-rgb, 13,110,253), .15);
}
.kpi-tab .kpi-icon-wrap {
    border-radius: 8px;
    padding: 6px 8px;
    transition: background .18s;
    background: rgba(var(--kpi-rgb, 13,110,253), .12);
}
.kpi-tab .kpi-ph-ico  { font-size: 1.3rem; color: var(--kpi-color, #0d6efd); }
.kpi-tab .kpi-value   { font-size: 1.35rem; font-weight: 700; line-height: 1.2; color: var(--kpi-color, #0d6efd); }
.kpi-tab .kpi-label { font-size:var(--r2k-text-sm); text-transform: uppercase; letter-spacing: .4px; }
.kpi-tab .kpi-sub   { font-size:var(--r2k-text-sm); margin-top: 3px; }
.kpi-badge {
    display: inline-flex; align-items: center; gap: 2px;
    font-size:var(--r2k-text-xs); font-weight: 600;
    padding: 2px 6px; border-radius: 20px;
}
.kpi-badge.up   { background: #d1e7dd; color: #198754; }
.kpi-badge.down { background: #f8d7da; color: #dc3545; }
.kpi-badge.flat { background: #e9ecef; color: #6c757d; }

/* ── Chart container ── */
#dashChartCard .chart-title {
    font-size:var(--r2k-text-88); font-weight: 600; transition: color .18s;
}
#dashChartCard .chart-metric-dot {
    width: 8px; height: 8px; border-radius: 50%;
    display: inline-block; margin-right: 5px;
    transition: background .18s;
}

/* ── Info-only KPI cards (purchases — no chart switching) ── */
.kpi-info {
    border: 2px solid #e9ecef;
    border-radius: 10px;
}
.kpi-info .kpi-icon-wrap { border-radius: 8px; padding: 6px 8px; }
.kpi-info .kpi-value { font-size: 1.35rem; font-weight: 700; line-height: 1.2; }
.kpi-info .kpi-label { font-size:var(--r2k-text-sm); text-transform: uppercase; letter-spacing: .4px; }
.kpi-info .kpi-sub   { font-size:var(--r2k-text-sm); margin-top: 3px; }

/* ── Pending action strip ── */
.pend-strip { font-size:var(--r2k-text-78); }
.pend-badge { display: inline-flex; align-items: center; gap: 6px; }
.pend-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 22px; height: 22px; border-radius: 50%;
    font-size:var(--r2k-text-70); font-weight: 700; padding: 0 6px;
}
.pend-count-draft { background: #e9ecef; color: #495057; }
.pend-count-inv   { background: #dbeafe; color: #1d4ed8; }
.pend-count-po    { background: #fef3c7; color: #b45309; }
.pend-count-purch { background: #ede9fe; color: #6d28d9; }
.pend-lnk { color: #566a7f; text-decoration: none; }
.pend-lnk:hover { color: #0d6efd; }

/* ── View all link (chart card) ── */
#chartViewAllLink { font-size:var(--r2k-text-75); }

/* ── Purchase KPI info cards ── */
.kpi-purch-icon   { background: #ede9fe; }
.kpi-purch-ico    { font-size: 1.3rem; color: #7c3aed; }
.kpi-purch-val    { color: #7c3aed; }
.kpi-mpurch-icon  { background: #e0f2fe; }
.kpi-mpurch-ico   { font-size: 1.3rem; color: #0284c7; }
.kpi-mpurch-val   { color: #0284c7; }

/* ── KPI color variants (drives CSS variable for icon bg, icon color, value color) ── */
.kpi-blue   { --kpi-color:#0d6efd; --kpi-rgb:13,110,253; }
.kpi-yellow { --kpi-color:#f59e0b; --kpi-rgb:245,158,11; }
.kpi-green  { --kpi-color:#198754; --kpi-rgb:25,135,84; }
.kpi-red    { --kpi-color:#dc3545; --kpi-rgb:220,53,69; }

/* ── Dashboard card header + buttons + scrollable body + table ── */
.dash-card-title  { font-size: var(--r2k-text-88); }
.dash-view-all    { font-size: var(--r2k-text-sm); }
.dash-scroll-240  { overflow-y: auto; max-height: 240px; }
.dash-recent-tbl  { font-size: var(--r2k-text-md); }
.dash-recent-tbl thead { background: #f8f9fa; }
.dash-recent-tbl th    { font-size: var(--r2k-text-sm); text-transform: uppercase; }

/* ── Pending strip label ── */
.pend-strip-label { font-size:var(--r2k-text-sm); text-transform: uppercase; letter-spacing: .4px; }

/* ── Top Vendors card ── */
.vend-avatar { width: 32px; height: 32px; background: #fef3c7; color: #b45309; font-size:var(--r2k-text-sm); font-weight: 700; }
.vend-balance { font-size:var(--r2k-text-82); color: #dc3545; }

/* ── Expense Summary card ── */
.exp-cat-name  { font-size:var(--r2k-text-md); font-weight: 500; min-width: 100px; }
.exp-cat-bar   { flex: 1; height: 6px; border-radius: 3px; background: #f0f0f0; overflow: hidden; }
.exp-cat-fill  { height: 100%; border-radius: 3px; background: #dc3545; }
.exp-cat-amt   { font-size:var(--r2k-text-78); font-weight: 600; min-width: 80px; text-align: right; color: #dc3545; }
.exp-total-lbl { font-size:var(--r2k-text-sm); text-transform: uppercase; letter-spacing: .4px; }
.exp-total-val { font-size: 1.1rem; font-weight: 700; color: #dc3545; }

/* ── Top Products card ── */
.prod-rank     { width: 20px; font-size:var(--r2k-text-75); font-weight: 700; color: #adb5bd; flex-shrink: 0; }
.prod-name     { font-size:var(--r2k-text-82); font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.prod-bar      { flex: 1; height: 5px; border-radius: 3px; background: #f0f0f0; overflow: hidden; }
.prod-bar-fill { height: 100%; border-radius: 3px; background: #0d6efd; }
.prod-qty      { font-size:var(--r2k-text-70); color: #6c757d; flex-shrink: 0; }
.prod-rev      { font-size:var(--r2k-text-78); font-weight: 600; color: #0d6efd; min-width: 90px; text-align: right; flex-shrink: 0; }

/* ── Last Updated badge in page header ── */
.dash-lu-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: var(--r2k-text-70);
    font-weight: 500;
    background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
    color: #4f46e5;
    border: 1px solid #c7d2fe;
    border-radius: 20px;
    padding: 2px 10px 2px 7px;
    margin-top: 4px;
    letter-spacing: .1px;
    white-space: nowrap;
}
.dash-lu-badge i { font-size: .8rem; opacity: .85; }
.dash-lu-badge.loading { color: #94a3b8; background: #f1f5f9; border-color: #e2e8f0; }

/* ── Widget loading spinner ── */
.dash-spinner {
    display: flex; align-items: center; justify-content: center;
    gap: 8px; padding: 24px 0; color: #94a3b8;
    font-size: var(--r2k-text-82);
}
/* ── Chart loading overlay ── */
#dashChartOverlay {
    position: absolute; inset: 0; z-index: 2;
    display: flex; align-items: center; justify-content: center;
    background: rgba(255,255,255,.75);
    border-radius: 4px;
}

/* ── Mobile responsive ───────────────────────────────────── */
@media (max-width: 575.98px) {
    /* KPI value + label — tighter on small screens */
    .kpi-tab .kpi-value,
    .kpi-info .kpi-value { font-size: 1.05rem; }
    .kpi-tab .kpi-label,
    .kpi-info .kpi-label { font-size: .58rem; }
    .kpi-tab .kpi-sub,
    .kpi-info .kpi-sub   { font-size: .6rem; }
    .kpi-tab .kpi-ph-ico,
    .kpi-purch-ico,
    .kpi-mpurch-ico      { font-size: 1rem; }
    /* Pending strip — tighter gap on xs */
    .pend-strip          { gap: 0.6rem !important; row-gap: 0.4rem !important; }
    /* Chart taller when it goes full-width */
    #salesChart          { min-height: 180px; }
    /* Card headers — allow title to wrap */
    .card-header .dash-card-title { font-size: var(--r2k-text-82); white-space: normal; }
}
@media (max-width: 767.98px) {
    /* Recent transactions — hide Type column (3rd) on mobile */
    .dash-recent-tbl th:nth-child(3),
    .dash-recent-tbl td:nth-child(3) { display: none; }
    /* Party column — clamp to prevent overflow */
    .dash-recent-tbl th:nth-child(4),
    .dash-recent-tbl td:nth-child(4) { max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
}
</style>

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