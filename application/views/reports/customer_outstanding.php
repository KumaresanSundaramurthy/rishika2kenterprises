<?php defined('BASEPATH') or exit('No direct script access allowed');

$_today   = date('Y-m-d');
$_listFmt = $JwtData->GenSettings->ListDateFormat ?? 'd M Y';
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Customer Outstanding',
                    'pageDescription' => 'Pending receivables from customers',
                    'pageIconBg'      => '#fee2e2',
                    'pageIconColor'   => '#dc2626',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-users"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Customers</div>
                                    <div class="rpt-stat-val" id="coStatCustomers">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-blue"><i class="ph ph-receipt"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Invoices</div>
                                    <div class="rpt-stat-val" id="coStatInvoices">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-wallet"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Billed</div>
                                    <div class="rpt-stat-val" id="coStatBilled">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-warning-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Total Outstanding</div>
                                    <div class="rpt-stat-val" id="coStatOutstanding">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        <button class="btn btn-outline-secondary" id="coRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
                        <?php $this->load->view('common/partials/export_btn'); ?>
                    </div>

                    <div class="card">
                        <div class="rpt-table-wrap">
                            <table class="rpt-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Mobile</th>
                                        <th>Area</th>
                                        <th class="rpt-col-num-hd">Invoices</th>
                                        <th class="rpt-col-num-hd">Total Billed</th>
                                        <th class="rpt-col-num-hd">Paid</th>
                                        <th class="rpt-col-num-hd">Outstanding</th>
                                    </tr>
                                </thead>
                                <tbody id="coTableBody">
                                    <tr><td colspan="8" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="coTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td class="rpt-col-num" id="coFtInvoices"></td>
                                        <td class="rpt-col-num rpt-num-orange" id="coFtBilled"></td>
                                        <td class="rpt-col-num" id="coFtPaid"></td>
                                        <td class="rpt-col-num rpt-num-red" id="coFtOutstanding"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="coTblFooter">
                            <div class="rpt-footer-left"><span id="coRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-warning-circle"></i>Outstanding: <span id="coFooterOutstanding"></span></span>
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
var _coToday   = '<?php echo $_today; ?>';
var _coListFmt = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/customer_outstanding.js"></script>
