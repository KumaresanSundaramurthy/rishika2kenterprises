<?php defined('BASEPATH') or exit('No direct script access allowed');

$_from    = $this->pageData['_prInitFrom'] ?? date('Y-01-01');
$_to      = $this->pageData['_prInitTo']   ?? date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Purchase Return Item-wise',
                    'pageDescription' => 'Returned items per debit note in detail',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="prFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="prFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="prToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="prTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="prApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="prRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-list-bullets"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Line Items</div>
                                    <div class="rpt-stat-val" id="prStatItems">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-arrows-down-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Qty Returned</div>
                                    <div class="rpt-stat-val" id="prStatQty">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Tax</div>
                                    <div class="rpt-stat-val" id="prStatTax">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Return Value</div>
                                    <div class="rpt-stat-val" id="prStatNet">—</div>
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
                                        <th>Debit Note No</th>
                                        <th>Date</th>
                                        <th>Supplier</th>
                                        <th>Item</th>
                                        <th class="rpt-col-num-hd">Qty</th>
                                        <th>Unit</th>
                                        <th class="rpt-col-num-hd">Rate</th>
                                        <th class="rpt-col-num-hd">Taxable</th>
                                        <th class="rpt-col-num-hd">Tax %</th>
                                        <th class="rpt-col-num-hd">Tax Amt</th>
                                        <th class="rpt-col-num-hd">Net Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="prTableBody">
                                    <tr><td colspan="12" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="prTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="5">Total</td>
                                        <td class="rpt-col-num" id="prFtQty"></td>
                                        <td></td>
                                        <td></td>
                                        <td class="rpt-col-num" id="prFtTaxable"></td>
                                        <td></td>
                                        <td class="rpt-col-num rpt-num-yellow" id="prFtTax"></td>
                                        <td class="rpt-col-num rpt-num-orange" id="prFtNet"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="prTblFooter">
                            <div class="rpt-footer-left"><span id="prRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-yellow"><i class="ph ph-money"></i>Tax: <span id="prFooterTax"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-orange"><i class="ph ph-money"></i>Return Value: <span id="prFooterNet"></span></span>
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
var _prInitFrom = '<?php echo addslashes($_from); ?>';
var _prInitTo   = '<?php echo addslashes($_to); ?>';
var _prListFmt  = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/purchase_return_itemwise.js"></script>
