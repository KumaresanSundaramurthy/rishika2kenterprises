<?php defined('BASEPATH') or exit('No direct script access allowed');

$_from    = $this->pageData['_sregInitFrom'] ?? date('Y-01-01');
$_to      = $this->pageData['_sregInitTo']   ?? date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Sales Register',
                    'pageDescription' => 'Invoice-wise sales with tax breakup in a date range',
                    'pageIconBg'      => '#ccfbf1',
                    'pageIconColor'   => '#0d9488',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="sregFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="sregFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="sregToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="sregTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="sregApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="sregRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Invoices</div>
                                    <div class="rpt-stat-val" id="sregStatCount">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Taxable</div>
                                    <div class="rpt-stat-val" id="sregStatTaxable">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-yellow"><i class="ph ph-arrows-left-right"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Tax</div>
                                    <div class="rpt-stat-val" id="sregStatTax">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Net Amount</div>
                                    <div class="rpt-stat-val" id="sregStatNet">—</div>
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
                                        <th>Invoice No</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th class="rpt-col-num-hd">Taxable</th>
                                        <th class="rpt-col-num-hd">CGST</th>
                                        <th class="rpt-col-num-hd">SGST</th>
                                        <th class="rpt-col-num-hd">IGST</th>
                                        <th class="rpt-col-num-hd">Total Tax</th>
                                        <th class="rpt-col-num-hd">Net Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="sregTableBody">
                                    <tr><td colspan="11" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="sregTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num" id="sregFtTaxable"></td>
                                        <td class="rpt-col-num" id="sregFtCgst"></td>
                                        <td class="rpt-col-num" id="sregFtSgst"></td>
                                        <td class="rpt-col-num" id="sregFtIgst"></td>
                                        <td class="rpt-col-num rpt-num-yellow" id="sregFtTax"></td>
                                        <td class="rpt-col-num rpt-num-green" id="sregFtNet"></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="sregTblFooter">
                            <div class="rpt-footer-left"><span id="sregRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-yellow"><i class="ph ph-arrows-left-right"></i>Tax: <span id="sregFooterTax"></span></span>
                                <span class="rpt-footer-chip rpt-footer-chip-green"><i class="ph ph-money"></i>Net: <span id="sregFooterNet"></span></span>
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
var _sregInitFrom = '<?php echo addslashes($_from); ?>';
var _sregInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/sales_register.js"></script>
