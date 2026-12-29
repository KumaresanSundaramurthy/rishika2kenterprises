<?php defined('BASEPATH') or exit('No direct script access allowed');

$_from    = $this->pageData['_prrInitFrom'] ?? date('Y-01-01');
$_to      = $this->pageData['_prrInitTo']   ?? date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Purchase Return Register',
                    'pageDescription' => 'Debit note-wise purchase returns in a date range',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="prrFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="prrFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="prrToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="prrTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="prrApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="prrRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Debit Notes</div>
                                    <div class="rpt-stat-val" id="prrStatCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Taxable</div>
                                    <div class="rpt-stat-val" id="prrStatTaxable">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-yellow"><i class="ph ph-arrows-left-right"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Tax</div>
                                    <div class="rpt-stat-val" id="prrStatTax">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Return Value</div>
                                    <div class="rpt-stat-val" id="prrStatNet">—</div>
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
                                        <th class="rpt-col-num-hd">Taxable</th>
                                        <th class="rpt-col-num-hd">CGST</th>
                                        <th class="rpt-col-num-hd">SGST</th>
                                        <th class="rpt-col-num-hd">IGST</th>
                                        <th class="rpt-col-num-hd">Total Tax</th>
                                        <th class="rpt-col-num-hd">Net Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="prrTableBody">
                                    <tr><td colspan="11" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="prrTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num" id="prrFtTaxable"></td>
                                        <td class="rpt-col-num" id="prrFtCgst"></td>
                                        <td class="rpt-col-num" id="prrFtSgst"></td>
                                        <td class="rpt-col-num" id="prrFtIgst"></td>
                                        <td class="rpt-col-num rpt-num-yellow" id="prrFtTax"></td>
                                        <td class="rpt-col-num rpt-num-orange" id="prrFtNet"></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="prrTblFooter">
                            <div class="rpt-footer-left"><span id="prrRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-yellow"><i class="ph ph-arrows-left-right"></i>Tax: <span id="prrFooterTax"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-orange"><i class="ph ph-money"></i>Return Value: <span id="prrFooterNet"></span></span>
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
var _prrInitFrom = '<?php echo addslashes($_from); ?>';
var _prrInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/purchase_return_register.js"></script>
