<?php defined('BASEPATH') or exit('No direct script access allowed');

$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Variant Stock',
                    'pageDescription' => 'Current stock position per brand and size variant',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#2563eb',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-git-branch"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Variants</div>
                                    <div class="rpt-stat-val" id="vsStatVariants">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-check-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">In Stock</div>
                                    <div class="rpt-stat-val" id="vsStatInStock">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-x-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Out of Stock</div>
                                    <div class="rpt-stat-val" id="vsStatOutOfStock">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Stock Value</div>
                                    <div class="rpt-stat-val" id="vsStatValue">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        <button class="btn btn-outline-secondary" id="vsRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                        <?php $this->load->view('common/partials/export_btn'); ?>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Brand</th>
                                        <th>Size</th>
                                        <th>Product</th>
                                        <th>Part #</th>
                                        <th class="rpt-col-num-hd">Purchase Price</th>
                                        <th class="rpt-col-num-hd">Selling Price</th>
                                        <th class="rpt-col-num-hd">Stock Qty</th>
                                        <th class="rpt-col-num-hd">Stock Value</th>
                                    </tr>
                                </thead>
                                <tbody id="vsTableBody">
                                    <tr><td colspan="9" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="vsTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="7">Total</td>
                                        <td class="rpt-col-num rpt-num-green" id="vsFtQty"></td>
                                        <td class="rpt-col-num rpt-num-green" id="vsFtValue"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="vsTblFooter">
                            <div class="rpt-footer-left"><span id="vsRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-green"><i class="ph ph-money"></i>Stock Value: <span id="vsFooterValue"></span></span>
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
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/variant_stock.js"></script>
