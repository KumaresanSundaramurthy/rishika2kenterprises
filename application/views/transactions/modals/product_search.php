<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Product Search Modal — included via common_form.php — available on all transaction pages -->
<div class="modal fade" id="productSearchModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-height:90vh;">
        <div class="modal-content" style="height:82vh;">

            <!-- Header -->
            <div class="vtm-banner flex-shrink-0" style="--vtm-color:#28c76f;--vtm-bg:#eafff4;--vtm-icon-bg:rgba(40,199,111,.13);">
                <div class="vtm-banner-inner">
                    <div class="vtm-banner-left">
                        <div class="vtm-banner-icon">
                            <i class="ph ph-package" style="font-size:1.7rem;color:var(--vtm-color);display:block;"></i>
                        </div>
                        <div>
                            <div class="r2k-text-90" style="font-weight:700;color:var(--vtm-color)">Search Products</div>
                            <div class="r2k-text-75" style="color:#6c757d;margin-top:2px">Click a row to add to bill (qty 1)</div>
                        </div>
                    </div>
                    <div class="vtm-banner-right">
                        <div class="input-group input-group-sm" style="width:260px;">
                            <span class="input-group-text"><i class="ph ph-magnifying-glass"></i></span>
                            <input type="text" id="prodSearchInput" class="form-control"
                                   placeholder="Name, category, HSN, part no..." autocomplete="off" />
                            <button type="button" id="prodSearchClear"
                                    class="btn btn-outline-secondary d-none" tabindex="-1">
                                <i class="ph ph-x"></i>
                            </button>
                        </div>
                        <button type="button" class="vtm-close-btn" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ph ph-x"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Scrollable table body -->
            <div class="modal-body p-0" id="prodSearchScrollBody" style="flex:1;overflow-y:auto;">
                <table class="table table-hover table-sm mb-0 align-middle w-100" id="prodSearchTable">
                    <thead class="prod-search-thead">
                        <tr>
                            <th class="text-center" style="width:46px;">#</th>
                            <th>Item Name</th>
                            <th style="width:150px;">Category</th>
                            <th style="width:80px;">Unit</th>
                            <th class="text-end" style="width:110px;">Price</th>
                            <th class="text-end" style="width:90px;">Stock</th>
                        </tr>
                    </thead>
                    <tbody id="prodSearchResults">
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="spinner-border text-success" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div id="prodSearchSentinel" style="height:1px;"></div>
                <div id="prodSearchLoadingMore" class="text-center py-2 d-none">
                    <div class="spinner-border spinner-border-sm text-success" role="status"></div>
                    <span class="ms-2 text-muted r2k-text-md">Loading more…</span>
                </div>
            </div>

            <!-- Footer -->
            <div class="d-flex align-items-center justify-content-between flex-shrink-0 px-3 py-2 border-top"
                 style="background:#eafff4;min-height:36px;">
                <small id="prodSearchPageInfo" style="color:#28c76f;font-weight:600;">Loading…</small>
                <small class="text-muted">Scroll down to load more</small>
            </div>

        </div>
    </div>
</div>


