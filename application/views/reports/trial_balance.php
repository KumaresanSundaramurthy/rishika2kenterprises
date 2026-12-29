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
                    'pageTitle'       => 'Trial Balance',
                    'pageDescription' => 'Debit and credit totals for all accounts',
                    'pageIconBg'      => '#ede9fe',
                    'pageIconColor'   => '#7c3aed',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="tbFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="tbFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="tbToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="tbTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="tbApplyBtn">
                        <i class="ph ph-magnifying-glass me-1"></i>Apply
                    </button>
                    <div class="apex-filter-spacer"></div>
                    <?php $this->load->view('common/partials/export_btn'); ?>
                </div>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-list-bullets"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Accounts</div>
                                    <div class="rpt-stat-count-val" id="tbStatCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-arrow-circle-down"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Debit</div>
                                    <div class="rpt-stat-val" id="tbStatDebit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-arrow-circle-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Credit</div>
                                    <div class="rpt-stat-val" id="tbStatCredit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-shield-check"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Balanced</div>
                                    <div class="rpt-stat-val" id="tbStatBalanced">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rpt-accent-card">

                        <div class="rpt-table-wrap">
                            <table class="rpt-table" id="tbTable">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Account</th>
                                        <th>Type</th>
                                        <th class="rpt-col-num-hd">Opening Dr</th>
                                        <th class="rpt-col-num-hd">Opening Cr</th>
                                        <th class="rpt-col-num-hd">Period Dr</th>
                                        <th class="rpt-col-num-hd">Period Cr</th>
                                        <th class="rpt-col-num-hd">Closing Dr</th>
                                        <th class="rpt-col-num-hd">Closing Cr</th>
                                    </tr>
                                </thead>
                                <tbody id="tbTableBody">
                                    <tr><td colspan="9" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="tbTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="3">Grand Total</td>
                                        <td class="rpt-col-num tb-dr" id="tbFtObDr"></td>
                                        <td class="rpt-col-num tb-cr" id="tbFtObCr"></td>
                                        <td class="rpt-col-num tb-dr" id="tbFtPeriodDr"></td>
                                        <td class="rpt-col-num tb-cr" id="tbFtPeriodCr"></td>
                                        <td class="rpt-col-num tb-dr" id="tbFtCloseDr"></td>
                                        <td class="rpt-col-num tb-cr" id="tbFtCloseCr"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="tbTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-list-bullets"></i><span id="tbRowCount">—</span></span></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="rpt-footer-chip rpt-footer-chip-blue"><i class="ph ph-arrow-circle-down"></i>Closing Dr: <span id="tbFooterDr"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-arrow-circle-up"></i>Closing Cr: <span id="tbFooterCr"></span></span>
                                <span id="tbFooterBalanced"></span>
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
var _tbToday    = '<?php echo $_today; ?>';
var _tbInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _tbInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _tbListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/trial_balance.js"></script>
