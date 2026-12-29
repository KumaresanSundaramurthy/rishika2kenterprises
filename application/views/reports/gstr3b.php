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
                    'pageTitle'       => 'GSTR-3B',
                    'pageDescription' => 'Monthly Consolidated Tax Return — Outward Supplies and ITC Summary',
                    'pageIconBg'      => '#eef2ff',
                    'pageIconColor'   => '#4338ca',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Month</div>
                                <select id="g3Month" class="form-control rpt-select">
                                    <?php $months=['January','February','March','April','May','June','July','August','September','October','November','December'];
                                    foreach($months as $i=>$mn){ $sel=($i+1)===$_month?'selected':''; echo "<option value='".($i+1)."' $sel>$mn</option>"; } ?>
                                </select>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Year</div>
                                <select id="g3Year" class="form-control rpt-select">
                                    <?php for($y=date('Y');$y>=2020;$y--){ $sel=$y===$_year?'selected':''; echo "<option value='$y' $sel>$y</option>"; } ?>
                                </select>
                            </div>
                            <button class="btn btn-primary" id="g3ApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Fetch Report</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="g3RefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-4">
                        <!-- 3.1 Outward Supplies -->
                        <div class="col-12 col-lg-6">
                            <div class="g3b-section card">
                                <div class="g3b-section-head g3b-head-indigo">
                                    <span class="g3b-section-num">3.1</span>Outward Taxable Supplies
                                </div>
                                <table class="g3b-table">
                                    <tbody>
                                        <tr><td>Sales Invoices</td><td class="g3b-count" id="g3SalesCount">—</td><td class="g3b-amt" id="g3SalesTaxable">—</td><td class="g3b-tax" id="g3SalesTax">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ CGST</td><td></td><td></td><td class="g3b-tax" id="g3SalesCgst">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ SGST</td><td></td><td></td><td class="g3b-tax" id="g3SalesSgst">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ IGST</td><td></td><td></td><td class="g3b-tax" id="g3SalesIgst">—</td></tr>
                                        <tr class="g3b-row-return"><td>Less: Sales Returns (Credit Notes)</td><td class="g3b-count" id="g3ReturnCount">—</td><td class="g3b-amt" id="g3ReturnTaxable">—</td><td class="g3b-tax" id="g3ReturnTax">—</td></tr>
                                        <tr class="g3b-row-net"><td><strong>Net Outward (3.1)</strong></td><td></td><td class="g3b-amt"><strong id="g3NetTaxable">—</strong></td><td class="g3b-tax"><strong id="g3NetTax">—</strong></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- 4. ITC -->
                        <div class="col-12 col-lg-6">
                            <div class="g3b-section card">
                                <div class="g3b-section-head g3b-head-green">
                                    <span class="g3b-section-num">4</span>Eligible ITC Available
                                </div>
                                <table class="g3b-table">
                                    <tbody>
                                        <tr><td>Purchase Bills (GSTIN Suppliers)</td><td class="g3b-count" id="g3PurchaseCount">—</td><td class="g3b-amt" id="g3PurchaseTaxable">—</td><td class="g3b-tax" id="g3PurchaseTax">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ CGST ITC</td><td></td><td></td><td class="g3b-tax" id="g3PurchaseCgst">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ SGST ITC</td><td></td><td></td><td class="g3b-tax" id="g3PurchaseSgst">—</td></tr>
                                        <tr class="g3b-row-light"><td class="ps-4 text-muted r2k-text-78">↳ IGST ITC</td><td></td><td></td><td class="g3b-tax" id="g3PurchaseIgst">—</td></tr>
                                        <tr class="g3b-row-return"><td>Less: Purchase Returns (Debit Notes)</td><td></td><td></td><td class="g3b-tax" id="g3PurchaseReturnTax">—</td></tr>
                                        <tr class="g3b-row-net"><td><strong>Net ITC (4)</strong></td><td></td><td class="g3b-amt"><strong id="g3ItcTaxable">—</strong></td><td class="g3b-tax"><strong id="g3ItcNet">—</strong></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- 6. Net Tax Liability -->
                        <div class="col-12">
                            <div class="g3b-section card">
                                <div class="g3b-section-head g3b-head-red">
                                    <span class="g3b-section-num">6</span>Net Tax Payable (3.1 Tax − 4 ITC)
                                </div>
                                <div class="row g-3 p-3">
                                    <div class="col-6 col-md-3"><div class="g3b-liability-box"><div class="g3b-liability-label">CGST Payable</div><div class="g3b-liability-value" id="g3LiabCgst">—</div></div></div>
                                    <div class="col-6 col-md-3"><div class="g3b-liability-box"><div class="g3b-liability-label">SGST Payable</div><div class="g3b-liability-value" id="g3LiabSgst">—</div></div></div>
                                    <div class="col-6 col-md-3"><div class="g3b-liability-box"><div class="g3b-liability-label">IGST Payable</div><div class="g3b-liability-value" id="g3LiabIgst">—</div></div></div>
                                    <div class="col-6 col-md-3"><div class="g3b-liability-box g3b-liability-total"><div class="g3b-liability-label">Total Net Payable</div><div class="g3b-liability-value" id="g3LiabTotal">—</div></div></div>
                                </div>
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
var _g3InitMonth = <?php echo (int)$_month; ?>;
var _g3InitYear  = <?php echo (int)$_year; ?>;
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/gstr3b.js"></script>
