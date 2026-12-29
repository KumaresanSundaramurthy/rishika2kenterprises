<?php defined('BASEPATH') or exit('No direct script access allowed');

$_listFmt    = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_fyStart    = (int)($JwtData->GenSettings->FYStartMonth ?? 4);
$_curMonth   = (int)date('n');
$_curYear    = (int)date('Y');
$_fyFromYear = $_curMonth >= $_fyStart ? $_curYear : $_curYear - 1;
$_fyFrom     = sprintf('%04d-%02d-01', $_fyFromYear, $_fyStart);
$_from       = $this->input->get('from') ?: $_fyFrom;
$_to         = $this->input->get('to')   ?: date('Y-m-d');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Customer Ledger',
                    'pageDescription' => 'Transaction-wise customer account statement',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#2563eb',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group cl-cust-wrap" style="flex:1;min-width:220px">
                                <div class="rpt-filter-label">Customer</div>
                                <div style="position:relative">
                                    <input type="text" id="clCustSearch" class="form-control rpt-filter-control" placeholder="Search customer…" autocomplete="off">
                                    <button id="clCustClear" class="cl-cust-clear d-none" type="button"><i class="ph ph-x"></i></button>
                                    <input type="hidden" id="clCustomerUID" value="0">
                                    <div id="clCustDropdown" class="cl-cust-dropdown"></div>
                                </div>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="clFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="clFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="clToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="clTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="clApplyBtn">
                                <i class="ph ph-magnifying-glass me-1"></i>Apply
                            </button>
                            <div class="ms-auto d-flex align-items-center gap-2">
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Print-only org + customer header -->
                    <div class="cl-print-hd" id="clPrintHd">
                        <div class="cl-ph-org-name" id="clPhOrgName"></div>
                        <div class="cl-ph-org-meta" id="clPhOrgMeta"></div>
                        <div class="cl-ph-report">Customer Ledger</div>
                        <div class="cl-ph-cust" id="clPhCustName"></div>
                        <div class="cl-ph-period" id="clPhPeriod"></div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3" id="clStatsRow" style="display:none!important">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Opening Balance</div>
                                    <div class="rpt-stat-val" id="clStatOpening">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Debit (Invoices)</div>
                                    <div class="rpt-stat-val" id="clStatDebit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Credit (Payments)</div>
                                    <div class="rpt-stat-val" id="clStatCredit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-trend-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Closing Balance</div>
                                    <div class="rpt-stat-val" id="clStatClosing">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Ref No</th>
                                        <th class="rpt-col-num-hd">Debit</th>
                                        <th class="rpt-col-num-hd">Credit</th>
                                        <th class="rpt-col-num-hd">Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="clTableBody">
                                    <tr><td colspan="7">
                                        <div class="cl-placeholder">
                                            <i class="ph ph-user-circle"></i>
                                            <div class="cl-placeholder-title">Select a customer to view ledger</div>
                                            <div class="r2k-text-82">Choose a customer and date range, then click Apply</div>
                                        </div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="clTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num rpt-num-blue" id="clFtDebit"></td>
                                        <td class="rpt-col-num rpt-num-green" id="clFtCredit"></td>
                                        <td class="rpt-col-num rpt-num-red" id="clFtBalance"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="clTblFooter">
                            <div class="rpt-footer-left"><span id="clRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-blue">Debit: <span id="clFooterDebit"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-red">Balance: <span id="clFooterBalance"></span></span>
                            </div>
                        </div>
                    </div>
                    </div><!-- /px-3 -->
                </div>
                </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<script>
var _clInitFrom   = '<?php echo addslashes($_from); ?>';
var _clInitTo     = '<?php echo addslashes($_to); ?>';
var _clListFmt    = '<?php echo addslashes($_listFmt); ?>';
var _clOrgName    = <?php echo json_encode((string)($JwtData->Org->OrgName   ?? '')); ?>;
var _clOrgMobile  = <?php echo json_encode((string)($JwtData->Org->OrgMobile ?? '')); ?>;
var _clOrgBranch  = <?php echo json_encode((string)($JwtData->Org->BranchName ?? '')); ?>;
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/customer_ledger.js"></script>
