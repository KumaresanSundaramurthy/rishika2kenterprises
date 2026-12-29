<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- ── Common Image Gallery Preview Modal ────────────────────────────────────
     Usage (JS):  openImageGallery(images, startIndex)
     images = [{url:'...', name:'...'}]
     Or single:   openImageGallery([{url:'https://...', name:'photo.jpg'}])
     Keyboard:    ← → to navigate, Esc to close
─────────────────────────────────────────────────────────────────────────── -->
<!-- z-index 2000 ensures this sits above any other open modal (Bootstrap default is 1055) -->
<!-- data-bs-backdrop="false" prevents a second backdrop from appearing over the parent modal -->
<!-- Usage (JS): openPdfPreview(url, name, isBlob)  — included here so it loads with imagepreview_modal everywhere -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="false" style="z-index:2000;">
    <div class="modal-dialog modal-dialog-centered" style="width:100vw;max-width:100vw;margin:0;">
        <div class="modal-content border-0 shadow-lg" style="background:#0f172a;border-radius:14px;overflow:hidden;">

            <!-- Header bar -->
            <div class="d-flex align-items-center gap-2 px-3 flex-shrink-0" style="background:rgba(0,0,0,.55);height:46px;">
                <i class="ph ph-image text-white r2k-text-md" style="flex-shrink:0"></i>
                <span class="r2k-text-88" id="imgPreviewTitle" style="font-weight:600;color:#e2e8f0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1;min-width:0">Image Preview</span>
                <span class="r2k-text-78" id="imgPreviewCounter" style="color:#94a3b8;flex-shrink:0;white-space:nowrap"></span>
                <button type="button" data-bs-dismiss="modal" aria-label="Close"
                    style="flex-shrink:0;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:6px;color:#fff;width:30px;height:30px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                    <i class="ph ph-x r2k-text-kpi-ico" style="line-height:1"></i>
                </button>
            </div>

            <!-- Image area -->
            <div class="position-relative d-flex align-items-center justify-content-center" style="background:#0f172a;min-height:320px;max-height:78vh;">

                <!-- Prev button -->
                <button id="imgPreviewPrev" onclick="imgGalleryNav(-1)"
                    style="position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:10;background:rgba(0,0,0,.5);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:50%;width:38px;height:38px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s;">
                    <i class="ph ph-caret-left r2k-text-kpi-val"></i>
                </button>

                <img id="imagePreviewTarget" src="" alt=""
                    style="max-width:100%;max-height:78vh;object-fit:contain;display:block;border-radius:4px;padding:12px;">

                <!-- Next button -->
                <button id="imgPreviewNext" onclick="imgGalleryNav(1)"
                    style="position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:10;background:rgba(0,0,0,.5);border:1px solid rgba(255,255,255,.2);color:#fff;border-radius:50%;width:38px;height:38px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:background .15s;">
                    <i class="ph ph-caret-right r2k-text-kpi-val"></i>
                </button>

            </div>

        </div>
    </div>
</div>

<!-- ── PDF Preview Modal ─────────────────────────────────────────────────────
     Usage (JS):  openPdfPreview(url, name, isBlob)
     isBlob = true when url is a blob: URL (revoked on modal close)
─────────────────────────────────────────────────────────────────────────── -->
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-hidden="true"
     data-bs-backdrop="false" style="z-index:2000;">
    <div class="modal-dialog modal-dialog-centered" style="max-width:min(96vw,960px);">
        <div class="modal-content border-0 shadow-lg" style="background:#1e293b;border-radius:14px;overflow:hidden;">

            <!-- Header bar -->
            <div class="d-flex align-items-center gap-2 px-3 flex-shrink-0" style="background:rgba(0,0,0,.55);height:46px;">
                <i class="ph ph-file-pdf r2k-text-lg" style="color:#f87171;flex-shrink:0"></i>
                <span class="r2k-text-88" id="pdfPreviewTitle" style="font-weight:600;color:#e2e8f0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;flex:1;min-width:0">PDF Preview</span>
                <button type="button" data-bs-dismiss="modal" aria-label="Close"
                    style="flex-shrink:0;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);border-radius:6px;color:#fff;width:30px;height:30px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
                    <i class="ph ph-x r2k-text-kpi-ico" style="line-height:1"></i>
                </button>
            </div>

            <!-- PDF iframe -->
            <iframe id="pdfPreviewFrame" src="" title="PDF Preview"
                style="width:100%;height:80vh;border:none;display:block;background:#fff;"></iframe>

        </div>
    </div>
</div>
