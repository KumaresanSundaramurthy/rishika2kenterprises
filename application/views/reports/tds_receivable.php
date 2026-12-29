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
                    'pageTitle'       => 'TDS Receivable',
                    'pageDescription' => 'Invoices where customers may deduct TDS before payment',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#2563eb',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="tdrFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="tdrFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="tdrToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="tdrTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="tdrApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="tdrRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="tdr-info-bar">
                        <i class="ph ph-info"></i>
                        <div>Shows sales invoices &ge; &#8377;30,000 where customers may deduct income tax (TDS) before payment. Estimated TDS shown at 2% for reference. Actual TDS is confirmed via customer's Form 26AS / TDS certificate.</div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-file"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Qualifying Invoices</div><div class="rpt-stat-val" id="tdrStatCount">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-user-check"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Customers</div><div class="rpt-stat-val" id="tdrStatCustomers">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Invoice Value</div><div class="rpt-stat-val" id="tdrStatNet">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-yellow"><i class="ph ph-calculator"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Est. TDS @ 2%</div><div class="rpt-stat-val" id="tdrStatEst">—</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead><tr>
                                    <th>#</th><th>Invoice No</th><th>Date</th>
                                    <th>Customer Name</th><th>GSTIN</th>
                                    <th class="rpt-col-num-hd">Taxable</th>
                                    <th class="rpt-col-num-hd">Tax</th>
                                    <th class="rpt-col-num-hd">Invoice Value</th>
                                    <th class="rpt-col-num-hd">Est. TDS @ 2%</th>
                                    <th>Status</th>
                                </tr></thead>
                                <tbody id="tdrTableBody"><tr><td colspan="10" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                <tfoot id="tdrTableFoot" class="d-none"><tr>
                                    <td colspan="5">Total</td>
                                    <td class="rpt-col-num" id="tdrFtTaxable"></td>
                                    <td class="rpt-col-num" id="tdrFtTax"></td>
                                    <td class="rpt-col-num rpt-num-blue" id="tdrFtNet"></td>
                                    <td class="rpt-col-num rpt-num-orange" id="tdrFtEst"></td>
                                    <td></td>
                                </tr></tfoot>
                            </table>
                        </div>
                    </div>

                    </div><!-- /px-3 -->
                </div><!-- /container-xxl -->
            </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<script>
var _tdrInitFrom = '<?php echo addslashes($_from); ?>';
var _tdrInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/tds_receivable.js"></script>
