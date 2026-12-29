<?php defined('BASEPATH') OR exit('No direct script access allowed');
$_month = $this->pageData['_gstrMonth'] ?? (int)date('n');
$_year  = $this->pageData['_gstrYear']  ?? (int)date('Y');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'GSTR-2B',
                    'pageDescription' => 'Inward Supplies from GSTIN Suppliers — Input Tax Credit Statement',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#2563eb',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Month</div>
                                <select id="g2Month" class="form-control rpt-select">
                                    <?php $months=['January','February','March','April','May','June','July','August','September','October','November','December'];
                                    foreach($months as $i=>$mn){ $sel=($i+1)===$_month?'selected':''; echo "<option value='".($i+1)."' $sel>$mn</option>"; } ?>
                                </select>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Year</div>
                                <select id="g2Year" class="form-control rpt-select">
                                    <?php for($y=date('Y');$y>=2020;$y--){ $sel=$y===$_year?'selected':''; echo "<option value='$y' $sel>$y</option>"; } ?>
                                </select>
                            </div>
                            <button class="btn btn-primary" id="g2ApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Fetch Report</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="g2RefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-storefront"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Purchase Bills</div><div class="rpt-stat-val" id="g2StatCount">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-buildings"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">GSTIN Suppliers</div><div class="rpt-stat-val" id="g2StatSuppliers">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Taxable</div><div class="rpt-stat-val" id="g2StatTaxable">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-shield-check"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">ITC Available</div><div class="rpt-stat-val" id="g2StatItc">—</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead><tr>
                                    <th>#</th><th>Bill No</th><th>Date</th>
                                    <th>Supplier GSTIN</th><th>Supplier Name</th><th>Place of Supply</th>
                                    <th class="rpt-col-num-hd">Taxable</th><th class="rpt-col-num-hd">CGST</th>
                                    <th class="rpt-col-num-hd">SGST</th><th class="rpt-col-num-hd">IGST</th>
                                    <th class="rpt-col-num-hd">Total ITC</th><th class="rpt-col-num-hd">Bill Value</th>
                                </tr></thead>
                                <tbody id="g2TableBody"><tr><td colspan="12" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                <tfoot id="g2TableFoot" class="d-none"><tr>
                                    <td colspan="6">Total</td>
                                    <td class="rpt-col-num" id="g2FtTaxable"></td><td class="rpt-col-num" id="g2FtCgst"></td>
                                    <td class="rpt-col-num" id="g2FtSgst"></td><td class="rpt-col-num" id="g2FtIgst"></td>
                                    <td class="rpt-col-num rpt-num-green" id="g2FtTax"></td><td class="rpt-col-num rpt-num-blue" id="g2FtNet"></td>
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
var _g2InitMonth = <?php echo (int)$_month; ?>;
var _g2InitYear  = <?php echo (int)$_year; ?>;
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/gstr2b.js"></script>
