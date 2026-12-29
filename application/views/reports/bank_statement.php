<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today          = date('Y-m-d');
$_listFmt        = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$_formFmt        = $JwtData->GenSettings->FormDateFormat ?? 'd-m-Y';
$_initFrom       = $_initFrom       ?? date('Y-01-01');
$_initTo         = $_initTo         ?? $_today;
$_initAccountUID = (int)($_initAccountUID ?? 0);
$_bankAccounts   = $_bankAccounts   ?? [];
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Bank Statement',
                    'pageDescription' => 'Bank and cash account-wise statement',
                    'pageIconBg'      => '#ede9fe',
                    'pageIconColor'   => '#8b5cf6',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="apex-filter-row flex-wrap gap-2">

                    <!-- Account selector -->
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">Account</span>
                        <select id="bsAccount" class="bs-acct-select">
                            <option value="0">All Accounts</option>
                            <?php foreach ($_bankAccounts as $acct): ?>
                            <option value="<?php echo (int)$acct['BankAccountUID']; ?>"
                                <?php echo $_initAccountUID === (int)$acct['BankAccountUID'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($acct['IsCash'] ? 'Cash' : ($acct['AccountName'] . ($acct['BankName'] ? ' — ' . $acct['BankName'] : ''))); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="rpt-date-group">
                        <span class="rpt-date-label">From</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="bsFromDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="bsFrom" value="<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <div class="rpt-date-group">
                        <span class="rpt-date-label">To</span>
                        <div class="rpt-date-input-wrap">
                            <i class="ph ph-calendar-blank"></i>
                            <input type="text" id="bsToDisplay" class="rpt-fp-input" readonly />
                            <input type="hidden" id="bsTo" value="<?php echo htmlspecialchars($_initTo, ENT_QUOTES); ?>" />
                        </div>
                    </div>
                    <button class="btn btn-sm btn-primary" id="bsApplyBtn">
                        <i class="ph ph-magnifying-glass me-1"></i>Apply
                    </button>
                    <div class="apex-filter-spacer"></div>
                    <?php $this->load->view('common/partials/export_btn'); ?>
                </div>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-arrow-circle-down"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Credits (In)</div>
                                    <div class="rpt-stat-val" id="bsStatIn">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-arrow-circle-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Debits (Out)</div>
                                    <div class="rpt-stat-val" id="bsStatOut">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-chart-bar"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Net Balance</div>
                                    <div class="rpt-stat-val" id="bsStatBalance">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-arrows-left-right"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Transactions</div>
                                    <div class="rpt-stat-count-val" id="bsStatCount">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card rpt-accent-card">

                        <div class="rpt-table-wrap">
                            <table class="rpt-table" id="bsTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Ref No</th>
                                        <th>Party</th>
                                        <th>Mode</th>
                                        <th>Account</th>
                                        <th>Type</th>
                                        <th class="rpt-col-num-hd">Credit (In)</th>
                                        <th class="rpt-col-num-hd">Debit (Out)</th>
                                        <th class="rpt-col-num-hd">Balance</th>
                                    </tr>
                                </thead>
                                <tbody id="bsTableBody">
                                    <tr><td colspan="9" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="bsTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="6">Total</td>
                                        <td class="rpt-col-num bs-credit" id="bsFtCredit"></td>
                                        <td class="rpt-col-num bs-debit"  id="bsFtDebit"></td>
                                        <td class="rpt-col-num" id="bsFtBalance"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="rpt-tbl-footer d-none" id="bsTblFooter">
                            <div class="rpt-footer-left"><span class="rpt-count-badge"><i class="ph ph-arrows-left-right"></i><span id="bsRowCount">—</span></span></div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="rpt-footer-chip rpt-footer-chip-green"><i class="ph ph-arrow-circle-down"></i>Credit: <span id="bsFooterIn"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-arrow-circle-up"></i>Debit: <span id="bsFooterOut"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-blue"><i class="ph ph-chart-bar"></i>Net: <span id="bsFooterBalance"></span></span>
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
var _bsToday          = '<?php echo $_today; ?>';
var _bsInitFrom       = '<?php echo htmlspecialchars($_initFrom, ENT_QUOTES); ?>';
var _bsInitTo         = '<?php echo htmlspecialchars($_initTo,   ENT_QUOTES); ?>';
var _bsInitAccountUID = <?php echo (int)$_initAccountUID; ?>;
var _bsListFmt        = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/bank_statement.js"></script>
