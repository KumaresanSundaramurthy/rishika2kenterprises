<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today       = date('Y-m-d');
$_listFmt     = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_formFmt     = $JwtData->GenSettings->FormDateFormat ?? 'd-m-Y';
$_initFrom    = $_initFrom    ?? date('Y-01-01');
$_initTo      = $_initTo      ?? $_today;
$_initGroupBy = $_initGroupBy ?? 'month';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Purchase Summary',
                    'pageDescription' => 'Month-wise or period-wise purchase totals',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <!-- Filter Row -->
                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="purFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="purFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="purToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="purTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-groupby-wrap">
                        <button class="rpt-gb-btn <?php echo $_initGroupBy === 'month'   ? 'active' : ''; ?>" data-groupby="month">Month</button>
                        <button class="rpt-gb-btn <?php echo $_initGroupBy === 'quarter' ? 'active' : ''; ?>" data-groupby="quarter">Quarter</button>
                        <button class="rpt-gb-btn <?php echo $_initGroupBy === 'year'    ? 'active' : ''; ?>" data-groupby="year">Year</button>
                    </div>
                    <button class="btn btn-sm btn-primary" id="purApplyBtn">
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
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-tag"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Purchases</div>
                                    <div class="rpt-stat-count-val" id="purStatPurCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Gross Purchase</div>
                                    <div class="rpt-stat-val" id="purStatGross">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-arrow-counter-clockwise"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Purchase Returns</div>
                                    <div class="rpt-stat-val" id="purStatReturns">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-coins"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Purchase</div>
                                    <div class="rpt-stat-val" id="purStatNet">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Card -->
                    <div class="card rpt-accent-card">

                        <!-- Table -->
                        <div class="rpt-table-wrap">
                            <table class="rpt-table" id="purTable">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Period</th>
                                        <th colspan="4" class="rpt-th-group text-center">Purchases</th>
                                        <th colspan="2" class="rpt-th-group rpt-th-group-red text-center">Purchase Returns</th>
                                        <th rowspan="2" class="rpt-col-num-hd">Net Purchase</th>
                                    </tr>
                                    <tr>
                                        <th class="rpt-col-num-hd">#</th>
                                        <th class="rpt-col-num-hd">Taxable</th>
                                        <th class="rpt-col-num-hd">Tax</th>
                                        <th class="rpt-col-num-hd">Amount</th>
                                        <th class="rpt-col-num-hd">#</th>
                                        <th class="rpt-col-num-hd">Returns</th>
                                    </tr>
                                </thead>
                                <tbody id="purTableBody">
                                    <tr><td colspan="8" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="purTableFoot" class="d-none">
                                    <tr>
                                        <td>Total</td>
                                        <td class="rpt-col-num" id="purFtPurCount"></td>
                                        <td class="rpt-col-num" id="purFtSubTotal"></td>
                                        <td class="rpt-col-num" id="purFtTax"></td>
                                        <td class="rpt-col-num" id="purFtGross"></td>
                                        <td class="rpt-col-num" id="purFtRetCount"></td>
                                        <td class="rpt-col-num" id="purFtReturns"></td>
                                        <td class="rpt-col-num" id="purFtNet"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="purTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-tag"></i><span id="purPeriodCount">—</span></span></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="rpt-footer-chip rpt-footer-chip-orange"><i class="ph ph-trend-down"></i><span id="purFooterGross"></span></span>
                                <span class="text-muted">−</span>
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-arrow-counter-clockwise"></i><span id="purFooterReturns"></span></span>
                                <span class="text-muted">=</span>
                                <span class="rpt-footer-chip rpt-footer-chip-blue"><i class="ph ph-coins"></i><span id="purFooterNet"></span></span>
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
var _purToday    = '<?php echo $_today; ?>';
var _purInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _purInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _purGroupBy  = '<?php echo htmlspecialchars($_initGroupBy, ENT_QUOTES); ?>';
var _purListFmt  = '<?php echo addslashes($_listFmt); ?>';
var _purFormFmt  = '<?php echo addslashes($_formFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/purchase_summary.js"></script>
