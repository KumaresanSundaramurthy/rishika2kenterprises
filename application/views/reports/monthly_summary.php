<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today       = date('Y-m-d');
$_listFmt     = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_initYear    = (int)($_initYear    ?? date('Y'));
$_currentYear = (int)($_currentYear ?? date('Y'));
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Monthly Summary',
                    'pageDescription' => 'Combined income and expense by month',
                    'pageIconBg'      => '#ede9fe',
                    'pageIconColor'   => '#7c3aed',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <!-- Filter Row -->
                <div class="apex-filter-row">
                    <div class="ms-year-wrap">
                        <button class="ms-year-btn" id="msYearPrev" title="Previous year"><i class="ph ph-caret-left"></i></button>
                        <span class="ms-year-label" id="msYearLabel"><?php echo $_initYear; ?></span>
                        <input type="hidden" id="msYear" value="<?php echo $_initYear; ?>" />
                        <button class="ms-year-btn" id="msYearNext" title="Next year"><i class="ph ph-caret-right"></i></button>
                    </div>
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
                                    <div class="rpt-stat-label">Net Sales</div>
                                    <div class="rpt-stat-val" id="msStatSales">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-trend-down"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Purchase</div>
                                    <div class="rpt-stat-val" id="msStatPur">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-chart-bar"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Balance</div>
                                    <div class="rpt-stat-val" id="msStatBalance">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-star"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Best Month</div>
                                    <div class="rpt-stat-val" id="msStatBest">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Card -->
                    <div class="card rpt-accent-card">

                        <!-- Table -->
                        <div class="ms-table-wrap">
                            <table class="ms-table" id="msTable">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th class="ms-col-num-hd ms-hd-sales">Sales</th>
                                        <th class="ms-col-num-hd ms-hd-sales">Sales Returns</th>
                                        <th class="ms-col-num-hd ms-hd-sales">Net Sales</th>
                                        <th class="ms-col-num-hd ms-hd-pur">Purchases</th>
                                        <th class="ms-col-num-hd ms-hd-pur">Pur. Returns</th>
                                        <th class="ms-col-num-hd ms-hd-pur">Net Purchase</th>
                                        <th class="ms-col-num-hd ms-hd-net">Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="msTableBody">
                                    <tr><td colspan="8" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="msTableFoot" class="d-none">
                                    <tr>
                                        <td>Total</td>
                                        <td class="ms-col-num" id="msFtSales"></td>
                                        <td class="ms-col-num" id="msFtSalesRet"></td>
                                        <td class="ms-col-num" id="msFtNetSales"></td>
                                        <td class="ms-col-num" id="msFtPur"></td>
                                        <td class="ms-col-num" id="msFtPurRet"></td>
                                        <td class="ms-col-num" id="msFtNetPur"></td>
                                        <td class="ms-col-num" id="msFtBalance"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="msTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-calendar-blank"></i><span id="msFooterNote">12 months</span></span></div>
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
var _msToday    = '<?php echo $_today; ?>';
var _msInitYear = <?php echo (int)$_initYear; ?>;
var _msListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/monthly_summary.js"></script>
