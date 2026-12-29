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
                    'pageTitle'       => 'Payment Received',
                    'pageDescription' => 'Receipts collected from customers',
                    'pageIconBg'      => '#dcfce7',
                    'pageIconColor'   => '#16a34a',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="prFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="prFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="prToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="prTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="prApplyBtn">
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
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Receipts</div>
                                    <div class="rpt-stat-count-val" id="prStatCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Received</div>
                                    <div class="rpt-stat-val" id="prStatTotal">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Cash Received</div>
                                    <div class="rpt-stat-val" id="prStatCash">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-credit-card"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Bank / Digital</div>
                                    <div class="rpt-stat-val" id="prStatBank">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Card -->
                    <div class="card rpt-accent-card">

                        <div class="rpt-table-wrap">
                            <table class="rpt-table" id="prTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Receipt No</th>
                                        <th>Customer</th>
                                        <th>Payment Mode</th>
                                        <th>Account</th>
                                        <th>Reference</th>
                                        <th class="rpt-col-num-hd">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="prTableBody">
                                    <tr><td colspan="7" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="prTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="6">Total</td>
                                        <td class="rpt-col-num" id="prFtTotal"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="prTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-arrow-circle-down"></i><span id="prRowCount">—</span></span></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="rpt-footer-chip rpt-footer-chip-teal"><i class="ph ph-wallet"></i>Cash: <span id="prFooterCash"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-blue"><i class="ph ph-credit-card"></i>Bank: <span id="prFooterBank"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-green"><i class="ph ph-arrow-circle-down"></i>Total: <span id="prFooterTotal"></span></span>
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
var _prToday    = '<?php echo $_today; ?>';
var _prInitFrom = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _prInitTo   = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _prListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/payment_received.js"></script>
