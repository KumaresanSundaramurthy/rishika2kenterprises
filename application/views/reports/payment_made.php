<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today    = date('Y-m-d');
$_listFmt  = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_formFmt  = $JwtData->GenSettings->FormDateFormat ?? 'd-m-Y';
$_initFrom = $_initFrom ?? date('Y-01-01');
$_initTo   = $_initTo   ?? $_today;
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Payment Made',
                    'pageDescription' => 'Payments made to suppliers',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="pmFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="pmFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="pmToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="pmTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="pmApplyBtn">
                        <i class="ph ph-magnifying-glass me-1"></i>Apply
                    </button>
                    <div class="apex-filter-spacer"></div>
                    <?php $this->load->view('common/partials/export_btn'); ?>
                </div>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Payments</div>
                                    <div class="rpt-stat-count-val" id="pmStatCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Paid</div>
                                    <div class="rpt-stat-val" id="pmStatTotal">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Cash Paid</div>
                                    <div class="rpt-stat-val" id="pmStatCash">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-credit-card"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Bank / Digital</div>
                                    <div class="rpt-stat-val" id="pmStatBank">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rpt-accent-card">

                        <div class="rpt-table-wrap">
                            <table class="rpt-table" id="pmTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Payment No</th>
                                        <th>Vendor / Supplier</th>
                                        <th>Payment Mode</th>
                                        <th>Account</th>
                                        <th>Reference</th>
                                        <th class="rpt-col-num-hd">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="pmTableBody">
                                    <tr><td colspan="7" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="pmTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="6">Total</td>
                                        <td class="rpt-col-num" id="pmFtTotal"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="pmTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-arrow-circle-up"></i><span id="pmRowCount">—</span></span></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="rpt-footer-chip rpt-footer-chip-orange"><i class="ph ph-wallet"></i>Cash: <span id="pmFooterCash"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-blue"><i class="ph ph-credit-card"></i>Bank: <span id="pmFooterBank"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-arrow-circle-up"></i>Total: <span id="pmFooterTotal"></span></span>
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
var _pmToday    = '<?php echo $_today; ?>';
var _pmInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _pmInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _pmListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/payment_made.js"></script>
