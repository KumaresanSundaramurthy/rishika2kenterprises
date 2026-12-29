<?php defined('BASEPATH') or exit('No direct script access allowed');

$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Low Stock Alert',
                    'pageDescription' => 'Products below minimum stock threshold',
                    'pageIconBg'      => '#fee2e2',
                    'pageIconColor'   => '#dc2626',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-warning-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Alerts Total</div>
                                    <div class="rpt-stat-val" id="lsStatTotal">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-x-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Out of Stock</div>
                                    <div class="rpt-stat-val" id="lsStatOut">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-warning"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Critical (≤50% threshold)</div>
                                    <div class="rpt-stat-val" id="lsStatCritical">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-yellow"><i class="ph ph-clock"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Low Stock</div>
                                    <div class="rpt-stat-val" id="lsStatLow">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        <button class="btn btn-outline-secondary" id="lsRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                        <?php $this->load->view('common/partials/export_btn'); ?>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>SKU</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th class="rpt-col-num-hd">In Stock</th>
                                        <th class="rpt-col-num-hd">Threshold</th>
                                        <th class="rpt-col-num-hd">Shortfall</th>
                                        <th>Stock Level</th>
                                    </tr>
                                </thead>
                                <tbody id="lsTableBody">
                                    <tr><td colspan="9" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="lsTblFooter">
                            <div class="rpt-footer-left"><span id="lsRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-warning-circle"></i>Alerts: <span id="lsFooterTotal"></span></span>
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
var _lsListFmt = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/low_stock_alert.js"></script>
