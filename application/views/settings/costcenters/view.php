<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <!-- Filter Row -->
                <div class="apex-filter-row">
                    <div class="r2k-search-wrap">
                        <i class="ph ph-magnifying-glass r2k-si"></i>
                        <input type="text" id="SearchDetails" placeholder="Search name, description…">
                        <i class="ph ph-x r2k-clear d-none" id="clearSearch"></i>
                    </div>
                    <div class="apex-filter-spacer"></div>
                    <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Refresh">
                        <i class="ph ph-arrows-clockwise"></i>
                    </a>
                    <?php if (($RoleModuleActions['create'] ?? 1) != 0): ?>
                    <button class="btn btn-primary btn-sm" id="btnNewCC" data-bs-toggle="tooltip" data-bs-placement="bottom" title="New Cost Center">
                        <i class="ph ph-plus me-1"></i>New
                    </button>
                    <?php endif; ?>
                </div>

                <div class="container-xxl flex-grow-1">
                    <div class="card apex-main-card">
                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th class="<?php echo ($JwtData->GenSettings->SerialNoDisplay ?? 0) == 1 ? '' : 'd-none'; ?>">S.No</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Default</th>
                                        <th>Status</th>
                                        <th class="th-act text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="CCTableBody"></tbody>
                            </table>
                        </div>
                        <hr class="my-0 d-none" id="CCPaginationHr">
                        <div class="row mx-3 my-2 justify-content-between align-items-center d-none" id="CCPagination"></div>
                    </div>
                </div>

            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>

    </div>
</div>

<!-- Cost Center Modal -->
<div class="modal fade" id="ccModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top">
        <div class="modal-content">
            <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10">
                        <i class="ph ph-funnel text-primary modal-doc-icon-inner"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="ccModalTitle">New Cost Center</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="btnSaveCC"><i class="ph ph-check me-1"></i>Save</button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal"><i class="ph ph-x me-1"></i>Close</button>
                </div>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="ccUID" value="0">
                <div class="mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="ccName" placeholder="e.g. Sales Department" maxlength="100">
                    <div class="invalid-feedback">Cost center name is required.</div>
                </div>
                <div class="mb-0">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" id="ccDesc" rows="3" placeholder="Optional description"></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>
<script src="/js/settings/costcenters.js"></script>
