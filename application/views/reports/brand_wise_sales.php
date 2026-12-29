<?php defined('BASEPATH') or exit('No direct script access allowed');

$_from    = $this->pageData['_bwsInitFrom'] ?? date('Y-01-01');
$_to      = $this->pageData['_bwsInitTo']   ?? date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Brand Wise Sales',
                    'pageDescription' => 'Sales quantity and value grouped by brand',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="bwsFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="bwsFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="bwsToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="bwsTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="bwsApplyBtn">
                                <i class="ph ph-magnifying-glass me-1"></i>Apply
                            </button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="bwsRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-tag"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Brands Sold</div>
                                    <div class="rpt-stat-val" id="bwsStatBrands">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Invoices</div>
                                    <div class="rpt-stat-val" id="bwsStatInvoices">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-arrows-down-up"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Quantity</div>
                                    <div class="rpt-stat-val" id="bwsStatQty">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-money"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Sales Value</div>
                                    <div class="rpt-stat-val" id="bwsStatValue">—</div>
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
                                        <th>Brand</th>
                                        <th class="rpt-col-num-hd">Products</th>
                                        <th class="rpt-col-num-hd">Invoices</th>
                                        <th class="rpt-col-num-hd">Qty Sold</th>
                                        <th class="rpt-col-num-hd">Avg Price</th>
                                        <th class="rpt-col-num-hd">Total Value</th>
                                    </tr>
                                </thead>
                                <tbody id="bwsTableBody">
                                    <tr><td colspan="7" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="bwsTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="3">Total</td>
                                        <td class="rpt-col-num" id="bwsFtInvoices"></td>
                                        <td class="rpt-col-num rpt-num-teal" id="bwsFtQty"></td>
                                        <td class="rpt-col-num"></td>
                                        <td class="rpt-col-num rpt-num-green" id="bwsFtValue"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="bwsTblFooter">
                            <div class="rpt-footer-left"><span id="bwsRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-green"><i class="ph ph-money"></i>Total: <span id="bwsFooterValue"></span></span>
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
var _bwsInitFrom = '<?php echo addslashes($_from); ?>';
var _bwsInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/brand_wise_sales.js"></script>
