<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link rel="stylesheet" href="<?php echo _assetV('/assets/css/settings/dataimport.css'); ?>" />

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>

                <!-- ── Toolbar ── -->
                <div class="apex-filter-row">
                    <a href="javascript:void(0);" id="diHistModuleFilterBtn" class="apex-filter-btn" title="Filter by Module">
                        <i class="ph ph-squares-four me-1"></i>Module
                    </a>
                    <div class="apex-filter-spacer"></div>
                    <button type="button" class="apex-filter-btn" id="diHistRefreshBtn" title="Refresh">
                        <i class="ph ph-arrows-clockwise"></i>
                    </button>
                </div>

                <div class="container-xxl flex-grow-1 pb-4">

                    <!-- Table card -->
                    <div class="card apex-main-card">
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table trans-table MainviewTable mb-0">
                                    <thead class="r2k-thead">
                                        <tr>
                                            <th>#</th>
                                            <th>Module</th>
                                            <th>File</th>
                                            <th class="text-center">Imported</th>
                                            <th class="text-center">Skipped</th>
                                            <th class="text-center">Errors</th>
                                            <th>Status</th>
                                            <th>Date Time</th>
                                        </tr>
                                    </thead>
                                    <tbody class="r2k-tbody table-border-bottom-0" id="diHistTableBody">
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-5">
                                                <i class="ph ph-spinner-gap di-hist-spinner"></i>
                                                <div class="mt-2 small">Loading…</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        <?php $this->load->view('common/filter_panels/col_filter_box', [
            'ColFilterConfig' => [
                'id'        => 'diHistModuleFilterBox',
                'triggerId' => 'diHistModuleFilterBtn',
                'checkClass'=> 'di-hist-mod-chk',
                'title'     => 'Module',
                'icon'      => 'ph ph-squares-four',
                'filterKey' => 'Module',
                'items'     => [
                    ['value' => 'customers', 'label' => 'Customers'],
                    ['value' => 'vendors',   'label' => 'Vendors'],
                    ['value' => 'products',  'label' => 'Products'],
                ],
            ],
        ]); ?>
        </div>
    </div>
</div>
