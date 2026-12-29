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
                    'pageTitle'       => 'Customer Ageing',
                    'pageDescription' => 'Age-wise overdue receivables from customers',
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
                                    <div class="rpt-stat-label">Total Outstanding</div>
                                    <div class="rpt-stat-val" id="caStatTotal">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-purple"><i class="ph ph-check-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Current (0–30 days)</div>
                                    <div class="rpt-stat-val" id="caStatCurrent">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-orange"><i class="ph ph-warning"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Overdue 31–90 days</div>
                                    <div class="rpt-stat-val" id="caStatMid">—</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="rpt-stat-card">
                                <div class="rpt-stat-icon rpt-icon-red"><i class="ph ph-x-circle"></i></div>
                                <div class="rpt-stat-body">
                                    <div class="rpt-stat-label">Overdue 90+ days</div>
                                    <div class="rpt-stat-val" id="caStatOld">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-2">
                        <button class="btn btn-outline-secondary" id="caRefreshBtn" title="Refresh"><i class="ph ph-arrows-clockwise"></i></button>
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
                                        <th class="rpt-col-num-hd age-bucket-0">0–30 days</th>
                                        <th class="rpt-col-num-hd age-bucket-1">31–60 days</th>
                                        <th class="rpt-col-num-hd age-bucket-2">61–90 days</th>
                                        <th class="rpt-col-num-hd age-bucket-3">91–120 days</th>
                                        <th class="rpt-col-num-hd age-bucket-4">120+ days</th>
                                        <th class="rpt-col-num-hd">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="caTableBody">
                                    <tr><td colspan="9" class="rpt-loading-cell">
                                        <div class="rpt-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>
                                    </td></tr>
                                </tbody>
                                <tfoot id="caTableFoot" class="d-none">
                                    <tr>
                                        <td colspan="3">Total</td>
                                        <td class="rpt-col-num age-bucket-0" id="caFt0_30"></td>
                                        <td class="rpt-col-num age-bucket-1" id="caFt31_60"></td>
                                        <td class="rpt-col-num age-bucket-2" id="caFt61_90"></td>
                                        <td class="rpt-col-num age-bucket-3" id="caFt91_120"></td>
                                        <td class="rpt-col-num age-bucket-4" id="caFt120Plus"></td>
                                        <td class="rpt-col-num rpt-num-red" id="caFtTotal"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="rpt-tbl-footer d-none" id="caTblFooter">
                            <div class="rpt-footer-left"><span id="caRowCount"></span></div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="rpt-footer-chip rpt-footer-chip-red"><i class="ph ph-warning-circle"></i>Total Overdue: <span id="caFooterTotal"></span></span>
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
var _caToday   = '<?php echo $_today; ?>';
var _caListFmt = '<?php echo addslashes($_listFmt); ?>';
ajaxLoading(0);
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const genSettings = <?php echo json_encode($JwtData->GenSettings ?? new stdClass()); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="/js/reports/customer_ageing.js"></script>
