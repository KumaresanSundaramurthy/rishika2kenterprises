<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Add / Rename Category Modal (shared by expense form and category manager) -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true"
     style="backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);">
    <div class="modal-dialog modal-sm modal-dialog-top-centered">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-doc-icon" style="background:#dcfce7;">
                        <i class="ph ph-tag modal-doc-icon-inner" style="color:#16a34a;"></i>
                    </div>
                    <h6 class="modal-title mb-0" id="catModalTitle">Add Category</h6>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="saveCategoryBtn">
                        <i class="ph ph-check me-1"></i><span id="catSaveBtnLabel">Add</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i>Close
                    </button>
                </div>
            </div>
            <div class="modal-body py-3">
                <input type="hidden" id="catModalUID" value="0">
                <input type="text" class="form-control" id="newCategoryName"
                       placeholder="Category name" maxlength="100" autocomplete="off">
                <div id="catSaveError" class="text-danger mt-1 r2k-text-md" style="display:none"></div>
            </div>
        </div>
    </div>
</div>
