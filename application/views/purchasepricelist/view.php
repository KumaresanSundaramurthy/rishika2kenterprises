<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <div class="apex-filter-row">
                    <div class="r2k-search-wrap is-expanded">
                        <i class="ph ph-magnifying-glass r2k-si"></i>
                        <input type="text" id="pplSearchInput" placeholder="Search product, SKU, vendor…">
                    </div>
                    <div class="apex-filter-spacer"></div>
                    <a href="javascript:void(0);" class="apex-filter-btn pageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                </div>

                <div class="container-xxl flex-grow-1">
                    <div class="card apex-main-card">
                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0" id="pplTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th class="r2k-sl-col">#</th>
                                        <th>Product</th>
                                        <th>Vendor</th>
                                        <th class="text-end">Purchase Price</th>
                                        <th class="text-center">Tax %</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Discount</th>
                                        <th class="text-end">Total</th>
                                        <th>Last Bill</th>
                                        <th class="r2k-col-date-header">Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="pplTableBody">
                                </tbody>
                            </table>
                        </div>

                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center apex-pag-sticky r2k-pag-hidden" id="pplPagination">
                        </div>
                    </div>
                </div>
            </div>

            <?php $this->load->view('common/footer_desc'); ?>
            <?php $this->load->view('common/footer'); ?>
        </div>
    </div>
</div>

<script src="<?php echo _assetV('/js/core/pagination.js'); ?>"></script>
<script>
window._pplRowLimit = <?php echo (int)($JwtData->GenSettings->RowLimit ?? 25); ?>;
</script>
<script src="/js/purchasepricelist/purchasepricelist.js"></script>
