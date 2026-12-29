<?php defined('BASEPATH') OR exit('No direct script access allowed');
$_from = $this->pageData['_from'] ?? date('Y-m-01');
$_to   = $this->pageData['_to']   ?? date('Y-m-d');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'HSN / SAC Summary',
                    'pageDescription' => 'Outward Supplies Grouped by HSN Code and Tax Rate',
                    'pageIconBg'      => '#ccfbf1',
                    'pageIconColor'   => '#0d9488',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="hsnFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="hsnFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="hsnToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="hsnTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="hsnApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="hsnRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-barcode"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">HSN Codes</div><div class="rpt-stat-val" id="hsnStatCodes">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-package"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Quantity</div><div class="rpt-stat-val" id="hsnStatQty">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Taxable</div><div class="rpt-stat-val" id="hsnStatTaxable">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-coins"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Tax</div><div class="rpt-stat-val" id="hsnStatTax">—</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead><tr>
                                    <th>#</th><th>HSN / SAC Code</th><th>UOM</th>
                                    <th class="rpt-col-num-hd">Tax Rate %</th>
                                    <th class="rpt-col-num-hd">Total Qty</th>
                                    <th class="rpt-col-num-hd">Taxable Value</th>
                                    <th class="rpt-col-num-hd">CGST</th>
                                    <th class="rpt-col-num-hd">SGST</th>
                                    <th class="rpt-col-num-hd">IGST</th>
                                    <th class="rpt-col-num-hd">Total Tax</th>
                                    <th class="rpt-col-num-hd">Invoices</th>
                                </tr></thead>
                                <tbody id="hsnTableBody"><tr><td colspan="11" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                <tfoot id="hsnTableFoot" class="d-none"><tr>
                                    <td colspan="5">Total</td>
                                    <td class="rpt-col-num" id="hsnFtTaxable"></td>
                                    <td class="rpt-col-num" id="hsnFtCgst"></td>
                                    <td class="rpt-col-num" id="hsnFtSgst"></td>
                                    <td class="rpt-col-num" id="hsnFtIgst"></td>
                                    <td class="rpt-col-num rpt-num-teal" id="hsnFtTax"></td>
                                    <td></td>
                                </tr></tfoot>
                            </table>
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
var _hsnInitFrom = '<?php echo addslashes($_from); ?>';
var _hsnInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/hsn_summary.js"></script>
