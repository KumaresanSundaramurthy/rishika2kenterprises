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
                    'pageTitle'       => 'TDS Payable',
                    'pageDescription' => 'TDS Deducted on Vendor Payments — Payable to Government',
                    'pageIconBg'      => '#ffedd5',
                    'pageIconColor'   => '#ea580c',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card mb-3">
                        <div class="rpt-filter-bar">
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">From</div>
                                <input type="text" id="tdpFromDisplay" class="form-control rpt-filter-date" placeholder="From date" readonly>
                                <input type="hidden" id="tdpFrom" value="<?php echo htmlspecialchars($_from); ?>">
                            </div>
                            <div class="rpt-filter-group">
                                <div class="rpt-filter-label">To</div>
                                <input type="text" id="tdpToDisplay" class="form-control rpt-filter-date" placeholder="To date" readonly>
                                <input type="hidden" id="tdpTo" value="<?php echo htmlspecialchars($_to); ?>">
                            </div>
                            <button class="btn btn-primary" id="tdpApplyBtn"><i class="ph ph-magnifying-glass me-1"></i>Apply</button>

                            <div class="ms-auto d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary" id="tdpRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                                <?php $this->load->view('common/partials/export_btn'); ?>
                            </div>
                        </div>
                    </div>

                    <div class="px-3">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">TDS Entries</div><div class="rpt-stat-val" id="tdpStatCount">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-teal"><i class="ph ph-storefront"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Vendors</div><div class="rpt-stat-val" id="tdpStatVendors">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-currency-inr"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total Base Amount</div><div class="rpt-stat-val" id="tdpStatBase">—</div></div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-minus-circle"></i></div>
                                <div class="rpt-stat-body"><div class="rpt-stat-label">Total TDS Payable</div><div class="rpt-stat-val" id="tdpStatTds">—</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead><tr>
                                    <th>#</th><th>Expense No</th><th>Date</th>
                                    <th>Vendor Name</th><th>Vendor GSTIN</th>
                                    <th>TDS Section</th><th>Section Desc</th>
                                    <th class="rpt-col-num-hd">Base Amt</th>
                                    <th class="rpt-col-num-hd">TDS %</th>
                                    <th class="rpt-col-num-hd">TDS Payable</th>
                                    <th class="rpt-col-num-hd">Net Paid</th>
                                    <th>Payment</th><th>Status</th>
                                </tr></thead>
                                <tbody id="tdpTableBody"><tr><td colspan="13" class="rpt-loading-cell"><div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr></tbody>
                                <tfoot id="tdpTableFoot" class="d-none"><tr>
                                    <td colspan="7">Total</td>
                                    <td class="rpt-col-num" id="tdpFtBase"></td>
                                    <td></td>
                                    <td class="rpt-col-num rpt-num-red" id="tdpFtTds"></td>
                                    <td class="rpt-col-num rpt-num-orange" id="tdpFtNet"></td>
                                    <td colspan="2"></td>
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
var _tdpInitFrom = '<?php echo addslashes($_from); ?>';
var _tdpInitTo   = '<?php echo addslashes($_to); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/tds_payable.js"></script>
