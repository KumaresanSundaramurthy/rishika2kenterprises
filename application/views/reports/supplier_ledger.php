<?php defined('BASEPATH') or exit('No direct script access allowed');

$_from    = $this->input->get('from') ?: date('Y-m-01');
$_to      = $this->input->get('to') ?: date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Supplier Ledger',
                    'pageDescription' => 'Transaction-wise supplier account statement',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group" style="flex:1;min-width:220px">
                                <div class="rpt-filter-label">Supplier</div>
                                <select id="slSupplier" class="form-control rpt-filter-control" style="width:100%">
                                    <option value="">Select supplier…</option>
                                </select>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="slFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="slFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="slToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="slTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="slApplyBtn">
                                <i class="ph ph-magnifying-glass me-1"></i>Apply
                            </button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="slRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3" id="slStatsRow" style="display:none!important">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Opening Balance</div>
                                    <div class="rpt-stat-val" id="slStatOpening">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Credit (Bills)</div>
                                    <div class="rpt-stat-val" id="slStatCredit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Debit (Payments)</div>
                                    <div class="rpt-stat-val" id="slStatDebit">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-trend-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Closing Balance</div>
                                    <div class="rpt-stat-val" id="slStatClosing">—</div>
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
                                <tbody id="slTableBody">
                                    <tr><td colspan="7">
                                        <div class="sl-placeholder">
                                            <i class="ph ph-storefront"></i>
                                            <div class="sl-placeholder-title">Select a supplier to view ledger</div>
                                            <div class="r2k-text-82">Choose a supplier and date range, then click Apply</div>
                                        </div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="slTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num rpt-num-green" id="slFtDebit"></td>
                                        <td class="rpt-col-num rpt-num-orange" id="slFtCredit"></td>
                                        <td class="rpt-col-num rpt-num-orange" id="slFtBalance"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="slTblFooter">
                            <div class="rpt-footer-left"><span id="slRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-blue">Debit: <span id="slFooterDebit"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-orange">Balance: <span id="slFooterBalance"></span></span>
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
var _slInitFrom = '<?php echo addslashes($_from); ?>';
var _slInitTo   = '<?php echo addslashes($_to); ?>';
var _slListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/supplier_ledger.js"></script>
