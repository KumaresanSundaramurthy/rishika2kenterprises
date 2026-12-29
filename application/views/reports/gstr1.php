<?php defined('BASEPATH') OR exit('No direct script access allowed');
$_month = $this->pageData['_gstrMonth'] ?? (int)date('n');
$_year  = $this->pageData['_gstrYear']  ?? (int)date('Y');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar gstr1-page">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'GSTR-1',
                    'pageDescription' => 'Outward Supplies — B2B, B2CS, and Credit Notes (CDNR)',
                    'pageIconBg'      => '#e0e7ff',
                    'pageIconColor'   => '#4338ca',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <!-- Filter bar -->
                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Month</div>
                                <select id="g1Month" class="form-control rpt-select">
                                    <?php $months=['January','February','March','April','May','June','July','August','September','October','November','December'];
                                    foreach($months as $i=>$mn){ $sel=($i+1)===$_month?'selected':''; echo "<option value='".($i+1)."' $sel>$mn</option>"; } ?>
                                </select>
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">Year</div>
                                <select id="g1Year" class="form-control rpt-select">
                                    <?php for($y=date('Y');$y>=2020;$y--){ $sel=$y===$_year?'selected':''; echo "<option value='$y' $sel>$y</option>"; } ?>
                                </select>
                            </div>
                            <button class="btn btn-primary" id="g1ApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Fetch Report</button>
                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="g1RefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Stats + Table wrapped in px-3 for side padding -->
                    <div class="px-3">

                    <!-- Summary cards -->
                    <div class="row g-2 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-indigo"><i class="ph ph-buildings"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">B2B Invoices</div><div class="rpt-stat-val" id="g1StatB2b">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-user"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">B2CS Invoices</div><div class="rpt-stat-val" id="g1StatB2cs">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Credit Notes (CDNR)</div><div class="rpt-stat-val" id="g1StatCdnr">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-green"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Net Tax Liability</div><div class="rpt-stat-val" id="g1StatTax">—</div></div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <div class="card">
                        <div id="g1Tabs" class="rpt-tabs">
                            <button class="rpt-tab-btn active" data-tab="b2b"><i class="ph ph-buildings"></i>B2B <span class="rpt-tab-badge" id="g1TabB2bCount">0</span></button>
                            <button class="rpt-tab-btn" data-tab="b2cs"><i class="ph ph-user"></i>B2CS <span class="rpt-tab-badge" id="g1TabB2csCount">0</span></button>
                            <button class="rpt-tab-btn" data-tab="cdnr"><i class="ph ph-receipt"></i>CDNR <span class="rpt-tab-badge" id="g1TabCdnrCount">0</span></button>
                        </div>

                        <!-- B2B panel -->
                        <div id="g1PanelB2b" class="rpt-tab-panel">
                            <div class="rpt-table-wrap">
                                <table class="rpt-table">
                                    <thead><tr>
                                        <th>#</th><th>Invoice No</th><th>Date</th>
                                        <th>Recipient GSTIN</th><th>Recipient Name</th><th>Place of Supply</th>
                                        <th class="rpt-col-num-hd">Taxable</th><th class="rpt-col-num-hd">CGST</th>
                                        <th class="rpt-col-num-hd">SGST</th><th class="rpt-col-num-hd">IGST</th>
                                        <th class="rpt-col-num-hd">Total Tax</th><th class="rpt-col-num-hd">Invoice Value</th>
                                    </tr></thead>
                                    <tbody id="g1B2bBody"><tr><td colspan="12" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                    <tfoot id="g1B2bFoot" class="d-none"><tr>
                                        <td colspan="6">Total</td>
                                        <td class="rpt-col-num" id="g1B2bFtTaxable"></td><td class="rpt-col-num" id="g1B2bFtCgst"></td>
                                        <td class="rpt-col-num" id="g1B2bFtSgst"></td><td class="rpt-col-num" id="g1B2bFtIgst"></td>
                                        <td class="rpt-col-num rpt-num-indigo" id="g1B2bFtTax"></td><td class="rpt-col-num rpt-num-teal" id="g1B2bFtNet"></td>
                                    </tr></tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- B2CS panel -->
                        <div id="g1PanelB2cs" class="rpt-tab-panel d-none">
                            <div class="rpt-table-wrap">
                                <table class="rpt-table">
                                    <thead><tr>
                                        <th>#</th><th>Invoice No</th><th>Date</th>
                                        <th>Customer Name</th><th>Place of Supply</th>
                                        <th class="rpt-col-num-hd">Taxable</th><th class="rpt-col-num-hd">CGST</th>
                                        <th class="rpt-col-num-hd">SGST</th><th class="rpt-col-num-hd">IGST</th>
                                        <th class="rpt-col-num-hd">Total Tax</th><th class="rpt-col-num-hd">Invoice Value</th>
                                    </tr></thead>
                                    <tbody id="g1B2csBody"><tr><td colspan="11" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                    <tfoot id="g1B2csFoot" class="d-none"><tr>
                                        <td colspan="5">Total</td>
                                        <td class="rpt-col-num" id="g1B2csFtTaxable"></td><td class="rpt-col-num" id="g1B2csFtCgst"></td>
                                        <td class="rpt-col-num" id="g1B2csFtSgst"></td><td class="rpt-col-num" id="g1B2csFtIgst"></td>
                                        <td class="rpt-col-num rpt-num-indigo" id="g1B2csFtTax"></td><td class="rpt-col-num rpt-num-teal" id="g1B2csFtNet"></td>
                                    </tr></tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- CDNR panel -->
                        <div id="g1PanelCdnr" class="rpt-tab-panel d-none">
                            <div class="rpt-table-wrap">
                                <table class="rpt-table">
                                    <thead><tr>
                                        <th>#</th><th>Credit Note No</th><th>Date</th>
                                        <th>Recipient GSTIN</th><th>Recipient Name</th>
                                        <th class="rpt-col-num-hd">Taxable</th><th class="rpt-col-num-hd">CGST</th>
                                        <th class="rpt-col-num-hd">SGST</th><th class="rpt-col-num-hd">IGST</th>
                                        <th class="rpt-col-num-hd">Total Tax</th><th class="rpt-col-num-hd">Note Value</th>
                                    </tr></thead>
                                    <tbody id="g1CdnrBody"><tr><td colspan="11" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                    <tfoot id="g1CdnrFoot" class="d-none"><tr>
                                        <td colspan="5">Total</td>
                                        <td class="rpt-col-num" id="g1CdnrFtTaxable"></td><td class="rpt-col-num" id="g1CdnrFtCgst"></td>
                                        <td class="rpt-col-num" id="g1CdnrFtSgst"></td><td class="rpt-col-num" id="g1CdnrFtIgst"></td>
                                        <td class="rpt-col-num rpt-num-indigo" id="g1CdnrFtTax"></td><td class="rpt-col-num rpt-num-teal" id="g1CdnrFtNet"></td>
                                    </tr></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    </div><!-- /px-3 stats+table -->

                </div><!-- /container-xxl -->
            </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

<?php $this->load->view('common/footer.php'); ?>
<script>
var _g1InitMonth = <?php echo (int)$_month; ?>;
var _g1InitYear  = <?php echo (int)$_year; ?>;
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/gstr1.js"></script>
