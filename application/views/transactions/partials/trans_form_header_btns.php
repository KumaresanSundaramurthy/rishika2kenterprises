<?php defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Card-header action button panel for transaction forms.
 *
 * Parameters:
 *   string $_hBtnLayout   'split'        — create: draft+split; edit: [draft]+save (PUR/PR/PO/SR)
 *                         'always_split' — draft conditional; always: split-group (PF/DC)
 *                         'invoice'      — create: draft+print-first; edit: [draft]+save (INV)
 *   bool   $_hDcMenu      true = dc-save-menu class + no inline style on dropdown (DC only)
 *   bool   $_hEditSavePx3 true = add px-3 to edit-mode save btn (SR only; default false)
 *
 *   bool   $_hIsEdit       true when editing an existing transaction
 *   bool   $_hIsDraftEdit  true when editing a Draft-status transaction
 *   string $_hCloseUrl     URL for the Close button (back to list)
 */
$_hLayout   = $_hBtnLayout    ?? 'split';
$_hDcMenu   = $_hDcMenu       ?? false;
$_hSavePx3  = $_hEditSavePx3  ?? false;
$_hIsEdit   = $_hIsEdit       ?? false;
$_hIsDraft  = $_hIsDraftEdit  ?? false;
$_hCloseUrl = $_hCloseUrl     ?? '#';
$_hHideNav = (int)($JwtData->TransSettings->HideNavOnTransForm ?? 0);
$_hMenuCls = 'dropdown-menu dropdown-menu-end shadow r2k-export-menu' . ($_hDcMenu ? ' dc-save-menu' : '');
$_hMenuSty = $_hDcMenu ? '' : 'min-width:260px;font-size:.83rem;';
$_hHdrSty  = $_hDcMenu ? '' : 'font-size:var(--r2k-text-xs);letter-spacing:.4px;';
?>
<div class="d-flex align-items-center gap-2">

<?php if ($_hLayout === 'always_split'): ?>

    <?php if (!$_hIsEdit || $_hIsDraft): ?>
    <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save and continue editing later'; ?>"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save as Draft'; ?></button>
    <?php endif; ?>
    <div class="btn-group">
        <button type="submit" name="action" value="save" class="btn btn-sm btn-primary px-3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>">
            <i class="ph ph-check me-1"></i>Save
        </button>
        <button type="button" class="btn btn-sm btn-primary dropdown-toggle dropdown-toggle-split ps-2 pe-2 r2k-save-print-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Save options</span>
        </button>
        <ul class="<?php echo $_hMenuCls; ?>"<?php if ($_hMenuSty): ?> style="<?php echo $_hMenuSty; ?>"<?php endif; ?>>
            <li><span class="dropdown-header py-1"<?php if ($_hHdrSty): ?> style="<?php echo $_hHdrSty; ?>"<?php endif; ?>>SAVE &amp; PRINT</span></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a4"><i class="ph ph-file text-primary me-2"></i>A4 <small class="text-muted ms-1">(Standard, most printers)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a5"><i class="ph ph-file text-info me-2"></i>A5 <small class="text-muted ms-1">(Half-page, compact)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_thermal"><i class="ph ph-receipt text-success me-2"></i>Thermal <small class="text-muted ms-1">(POS / receipt printer)</small></button></li>
        </ul>
    </div>

<?php elseif ($_hLayout === 'invoice'): ?>

    <?php if (!$_hIsEdit): ?>
    <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save and continue editing later'; ?>"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save as Draft'; ?></button>
    <div class="btn-group">
        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle r2k-save-print-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="ph ph-printer me-1"></i><?php echo 'Save &amp; Print'; ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow r2k-export-menu r2k-text-md" style="min-width:260px">
            <li><span class="dropdown-header py-1 r2k-text-xs" style="letter-spacing:.4px">SAVE &amp; PRINT</span></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a4"><i class="ph ph-file text-primary me-2"></i>A4 <small class="text-muted ms-1">(Standard, most printers)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a5"><i class="ph ph-file text-info me-2"></i>A5 <small class="text-muted ms-1">(Half-page, compact)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_thermal"><i class="ph ph-receipt text-success me-2"></i>Thermal <small class="text-muted ms-1">(POS / receipt printer)</small></button></li>
        </ul>
    </div>
    <button type="submit" name="action" value="save" class="btn btn-sm btn-primary px-3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>"><i class="ph ph-check me-1"></i>Save</button>
    <?php else: ?>
    <?php if ($_hIsDraft): ?>
    <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save and continue editing later'; ?>"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save as Draft'; ?></button>
    <?php endif; ?>
    <button type="submit" name="action" value="save" class="btn btn-sm btn-primary px-3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>"><i class="ph ph-check me-1"></i>Save</button>
    <?php endif; ?>

<?php else: /* split — PUR/PR/PO/SR */ ?>

    <?php if (!$_hIsEdit): ?>
    <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save and continue editing later'; ?>"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save as Draft'; ?></button>
    <div class="btn-group">
        <button type="submit" name="action" value="save" class="btn btn-sm btn-primary px-3" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>"><i class="ph ph-check me-1"></i>Save</button>
        <button type="button" class="btn btn-sm btn-primary dropdown-toggle dropdown-toggle-split ps-2 pe-2 r2k-save-print-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="visually-hidden">Save options</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow r2k-export-menu r2k-text-md" style="min-width:260px">
            <li><span class="dropdown-header py-1 r2k-text-xs" style="letter-spacing:.4px">SAVE &amp; PRINT</span></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a4"><i class="ph ph-file text-primary me-2"></i>A4 <small class="text-muted ms-1">(Standard, most printers)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_a5"><i class="ph ph-file text-info me-2"></i>A5 <small class="text-muted ms-1">(Half-page, compact)</small></button></li>
            <li><button type="submit" class="dropdown-item py-1" name="action" value="save_thermal"><i class="ph ph-receipt text-success me-2"></i>Thermal <small class="text-muted ms-1">(POS / receipt printer)</small></button></li>
        </ul>
    </div>
    <?php elseif ($_hIsDraft): ?>
    <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save and continue editing later'; ?>"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save as Draft'; ?></button>
    <button type="submit" name="action" value="save" class="btn btn-sm btn-primary<?php echo $_hSavePx3 ? ' px-3' : ''; ?>" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>"><i class="ph ph-check me-1"></i>Save</button>
    <?php else: ?>
    <button type="submit" name="action" value="save" class="btn btn-sm btn-primary<?php echo $_hSavePx3 ? ' px-3' : ''; ?>" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Save transaction'; ?>"><i class="ph ph-check me-1"></i>Save</button>
    <?php endif; ?>

<?php endif; ?>

    <a href="<?php echo $_hCloseUrl; ?>" class="btn btn-sm btn-outline-danger px-3<?php echo $_hHideNav ? ' d-none' : ''; ?>" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Return to list'; ?>"><i class="ph ph-x me-1"></i>Close</a>
</div>
