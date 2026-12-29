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
                    'pageTitle'       => 'P&L Statement',
                    'pageDescription' => 'Profit and Loss for a period',
                    'pageIconBg'      => '#fee2e2',
                    'pageIconColor'   => '#ef4444',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="plFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="plFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="plToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="plTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="plApplyBtn">
                        <i class="ph ph-magnifying-glass me-1"></i>Apply
                    </button>
                    <div class="apex-filter-spacer"></div>
                    <?php $this->load->view('common/partials/export_btn'); ?>
                </div>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-trend-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Revenue</div>
                                    <div class="rpt-stat-val" id="plStatRevenue">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-trend-down"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Expenses</div>
                                    <div class="rpt-stat-val" id="plStatExpenses">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-chart-bar"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Profit / Loss</div>
                                    <div class="rpt-stat-val" id="plStatNet">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-chart-line"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Margin</div>
                                    <div class="rpt-stat-val" id="plStatMargin">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rpt-accent-card">

                        <div id="plContent">
                            <div class="fin-loading">
                                <span class="spinner-border spinner-border-sm"></span>Loading…
                            </div>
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
var _plToday    = '<?php echo $_today; ?>';
var _plInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _plInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _plListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/pl_statement.js"></script>
