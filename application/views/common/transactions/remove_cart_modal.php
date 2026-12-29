<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!-- Remove from Cart confirmation modal — populated by transactions.js -->
<div class="modal fade" id="removeCartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px;">
        <div class="modal-content" style="border:none;border-radius:14px;overflow:hidden;">
            <div class="modal-body p-4">

                <!-- Header -->
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span style="width:32px;height:32px;background:#fee2e2;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="ph ph-trash r2k-text-md" style="color:#dc2626"></i>
                        </span>
                        <div>
                            <div class="r2k-text-90" style="font-weight:700;color:#111827">Remove from Cart</div>
                            <div class="r2k-text-75" style="color:#9ca3af">This action cannot be undone.</div>
                        </div>
                    </div>
                    <!-- <button type="button" class="btn-close r2k-text-70" data-bs-dismiss="modal"></button> -->
                </div>

                <!-- Product info card -->
                <div style="background:#f9fafb;border-radius:10px;padding:14px 16px;margin-bottom:14px;">
                    <div class="r2k-text-md" id="rcm-name" style="font-weight:700;color:#111827;margin-bottom:12px"></div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                        <div>
                            <div class="r2k-text-65" style="color:#9ca3af;text-transform:uppercase;letter-spacing:.4px;margin-bottom:2px">Qty</div>
                            <div class="r2k-text-88" id="rcm-qty" style="font-weight:600;color:#374151"></div>
                        </div>
                        <div>
                            <div class="r2k-text-65" style="color:#9ca3af;text-transform:uppercase;letter-spacing:.4px;margin-bottom:2px">Unit Price</div>
                            <div class="r2k-text-88" id="rcm-price" style="font-weight:600;color:#374151"></div>
                        </div>
                        <div>
                            <div class="r2k-text-65" style="color:#9ca3af;text-transform:uppercase;letter-spacing:.4px;margin-bottom:2px">Tax</div>
                            <div class="r2k-text-88" id="rcm-tax" style="font-weight:600;color:#374151"></div>
                        </div>
                    </div>
                </div>

                <!-- Net Amount highlight -->
                <div style="background:#fff7ed;border-left:3px solid #fb923c;border-radius:0 8px 8px 0;padding:10px 14px;margin-bottom:20px;">
                    <div class="r2k-text-xs" style="color:#9a3412;font-weight:600;text-transform:uppercase;letter-spacing:.3px;margin-bottom:2px">Net Amount</div>
                    <div class="r2k-text-lg" id="rcm-net" style="font-weight:800;color:#dc2626"></div>
                </div>

                <!-- Buttons -->
                <div class="d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal"><?php echo 'Cancel'; ?></button>
                    <button type="button" class="btn btn-danger btn-sm px-4" id="rcm-confirm">
                        <i class="ph ph-trash me-1"></i>Remove
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
