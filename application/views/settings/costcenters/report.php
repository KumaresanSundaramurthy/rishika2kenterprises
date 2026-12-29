<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today    = date('Y-m-d');
$_listFmt  = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_initFrom = $_initFrom ?? date('Y-01-01');
$_initTo   = $_initTo   ?? $_today;
$this->load->view('common/transactions/header'); ?>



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
