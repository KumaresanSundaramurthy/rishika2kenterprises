<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'TCS Payable',
                    'pageDescription' => 'Tax Collected at Source — Payable to Government (Section 206C)',
                    'pageIconBg'      => '#ede9fe',
                    'pageIconColor'   => '#7c3aed',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">
                    <div class="card">
                        <div class="rpt-empty-lg">
                            <i class="ph ph-house-line rpt-empty-icon-purple"></i>
                            <div class="rpt-empty-title">TCS Payable — Not Yet Configured</div>
                            <div class="rpt-empty-desc">
                                TCS Payable represents tax you have collected from buyers that must be remitted to the
                                government under Section 206C. This requires TCS collection to be enabled and mapped
                                against your invoice transactions.
                            </div>
                            <div class="rpt-info-grid">
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>TCS collected must be remitted by 7th of the following month</span></div>
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>Filed quarterly in Form 27EQ (TCS return)</span></div>
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>TAN (Tax Deduction &amp; Collection Account No.) is mandatory</span></div>
                                <div class="rpt-info-item"><i class="ph ph-info"></i><span>Contact support to enable TCS remittance tracking</span></div>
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
