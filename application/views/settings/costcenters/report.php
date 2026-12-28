<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today    = date('Y-m-d');
$_listFmt  = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_initFrom = $_initFrom ?? date('Y-01-01');
$_initTo   = $_initTo   ?? $_today;
$this->load->view('common/transactions/header'); ?>

<style>
.rpt-stat-card{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:9px 12px;display:flex;align-items:center;gap:10px;transition:box-shadow .15s}
.rpt-stat-card:hover{box-shadow:0 2px 12px rgba(0,0,0,.07)}
.rpt-stat-icon{width:30px;height:30px;border-radius:8px;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.rpt-stat-icon i{font-size:.95rem}
.rpt-icon-green{background:#dcfce7}.rpt-icon-green i{color:#16a34a}
.rpt-icon-red{background:#fee2e2}.rpt-icon-red i{color:#dc2626}
.rpt-icon-blue{background:#dbeafe}.rpt-icon-blue i{color:#2563eb}
.rpt-icon-purple{background:#ede9fe}.rpt-icon-purple i{color:#7c3aed}
.rpt-stat-body{flex:1;min-width:0}
.rpt-stat-label{font-size:var(--r2k-text-sm);color:#64748b;font-weight:500;text-transform:uppercase;letter-spacing:.03em}
.rpt-stat-val{font-size:1rem;font-weight:700;color:#1e293b;margin-top:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rpt-date-group{display:flex;align-items:center;gap:6px;flex-shrink:0}
.rpt-date-label{font-size:var(--r2k-text-75);color:#64748b;font-weight:600;white-space:nowrap}
.rpt-date-input-wrap{display:flex;align-items:center;gap:4px;background:#fff;border:1.5px solid #e2e8f0;border-radius:7px;padding:0 8px;height:34px;cursor:pointer;transition:border-color .12s}
.rpt-date-input-wrap:focus-within{border-color:#7c3aed}
.rpt-date-input-wrap i{color:#7c3aed;font-size:var(--r2k-text-88);flex-shrink:0}
.rpt-fp-input{border:none;outline:none;background:transparent;font-size:var(--r2k-text-82);font-weight:600;color:#1e293b;width:108px;cursor:pointer}

/* Cost Center Report table */
.cc-tbl-wrap{overflow-x:auto}
.cc-table{width:100%;border-collapse:collapse}
.cc-table thead th{font-size:var(--r2k-text-xs);font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:#64748b;padding:10px 14px;border-bottom:2px solid #e2e8f0;white-space:nowrap;background:#f8fafc}
.cc-table thead th.num{text-align:right}
.cc-table tbody td{padding:9px 14px;border-bottom:1px solid #f1f5f9;font-size:var(--r2k-text-85)}
.cc-table tbody td.num{text-align:right;font-variant-numeric:tabular-nums;white-space:nowrap}
.cc-table tbody tr:last-child td{border-bottom:none}
.cc-table tfoot td{padding:10px 14px;font-size:var(--r2k-text-85);font-weight:700;border-top:2px solid #e2e8f0;background:#f8fafc;white-space:nowrap}
.cc-table tfoot td.num{text-align:right;font-variant-numeric:tabular-nums}
.cc-net-pos{color:#16a34a;font-weight:700}
.cc-net-neg{color:#dc2626;font-weight:700}
.cc-unassigned{color:#94a3b8;font-style:italic}
.cc-loading{display:flex;align-items:center;justify-content:center;padding:60px;color:#64748b;font-size:var(--r2k-text-85);gap:8px}
.cc-empty{display:flex;flex-direction:column;align-items:center;padding:60px 20px;color:#94a3b8}
.cc-empty i{font-size:2.5rem;margin-bottom:8px;opacity:.5}
.rpt-tbl-footer{padding:10px 16px;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:8px}
.rpt-count-badge{display:inline-flex;align-items:center;gap:5px;font-size:var(--r2k-text-75);color:#64748b;background:#f8fafc;border:1px solid #e2e8f0;border-radius:20px;padding:2px 10px}

@media(prefers-color-scheme:dark){
    .rpt-stat-card,.rpt-date-input-wrap,.cc-table thead th,.cc-table tfoot td,.cc-table tfoot td{background:#1e293b;border-color:#334155}
    .rpt-stat-val{color:#f1f5f9}
    .rpt-fp-input{color:#f1f5f9}
    .cc-table tbody td{border-color:#1e293b}
    .cc-table tfoot{border-color:#334155}
}
:root[data-theme="dark"] .rpt-stat-card,:root[data-theme="dark"] .rpt-date-input-wrap{background:#1e293b;border-color:#334155}
:root[data-theme="dark"] .rpt-stat-val{color:#f1f5f9}
:root[data-theme="dark"] .rpt-fp-input{color:#f1f5f9}
:root[data-theme="dark"] .cc-table thead th,:root[data-theme="dark"] .cc-table tfoot td{background:#1e293b;border-color:#334155}
:root[data-theme="light"] .rpt-stat-card{background:#fff;border-color:#e2e8f0}
:root { --rpt-accent: #7c3aed; }
</style>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Cost Center Report',
                    'pageDescription' => 'Income, Expenditure &amp; Net P&amp;L per cost center',
                    'pageIconBg'      => '#ede9fe',
                    'pageIconColor'   => '#7c3aed',
                    'pageBackUrl'     => '/costcenters',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="ccrFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="ccrFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="ccrToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="ccrTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="ccrApplyBtn">
                        <i class="ph ph-magnifying-glass me-1"></i>Apply
                    </button>
                    <div class="apex-filter-spacer"></div>
                    <?php $this->load->view('common/partials/export_btn'); ?>
                </div>

                <div class="container-xxl flex-grow-1">

                    <!-- Stat Cards -->
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-trend-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Income</div>
                                    <div class="rpt-stat-val" id="ccrStatIncome">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-trend-down"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Expenditure</div>
                                    <div class="rpt-stat-val" id="ccrStatExpend">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-chart-bar"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net P&amp;L</div>
                                    <div class="rpt-stat-val" id="ccrStatNet">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-buildings"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Cost Centers</div>
                                    <div class="rpt-stat-val" id="ccrStatCount">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Card -->
                    <div class="card rpt-accent-card">
                        <div class="cc-tbl-wrap">
                            <table class="cc-table" id="ccrTable">
                                <thead>
                                    <tr>
                                        <th style="width:34px">#</th>
                                        <th>Cost Center</th>
                                        <th class="num">Income</th>
                                        <th class="num">Expenditure</th>
                                        <th class="num">Net P&amp;L</th>
                                        <th class="num">% of Income</th>
                                    </tr>
                                </thead>
                                <tbody id="ccrTableBody">
                                    <tr><td colspan="6" class="text-center py-5">
                                        <div class="cc-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="ccrTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="2">Total</td>
                                        <td class="num" id="ccrFtIncome"></td>
                                        <td class="num" id="ccrFtExpend"></td>
                                        <td class="num" id="ccrFtNet"></td>
                                        <td class="num">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="ccrTblFooter">
                            <span class="rpt-count-badge"><i class="ph ph-buildings"></i><span id="ccrFooterNote"></span></span>
                        </div>
                    </div>

                </div>
                </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<script>
var _ccrToday    = '<?php echo $_today; ?>';
var _ccrInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _ccrInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _ccrListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/settings/costcenter_report.js"></script>
