<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'TCS Receivable',
                    'pageDescription' => 'Tax Collected at Source from Customers (Section 206C)',
                    'pageIconBg'      => '#dcfce7',
                    'pageIconColor'   => '#16a34a',
                    'pageBackUrl'     => '/reports',
                ]); ?>

                <div class="container-xxl flex-grow-1">
                    <div class="card">
                        <div class="rpt-empty-lg">
                            <i class="ph ph-credit-card rpt-empty-icon-green"></i>
                            <div class="rpt-empty-title">TCS Receivable — Not Yet Configured</div>
                            <div class="rpt-empty-desc">
                                Tax Collected at Source (TCS under Section 206C) applies when your business collects tax
                                from buyers on specific notified goods like timber, scrap, minerals, or liquor.
                                TCS collection is not yet tracked in this system.
                            </div>
                            <div class="rpt-info-grid">
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>Applicable on notified goods — timber, scrap, minerals, liquor</span></div>
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>Rate ranges from 0.1% to 5% depending on goods category</span></div>
                                <div class="rpt-info-item"><i class="ph ph-check-circle"></i><span>Filed quarterly in Form 27EQ (TCS return)</span></div>
                                <div class="rpt-info-item"><i class="ph ph-info"></i><span>Contact support to enable TCS tracking for your business</span></div>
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
