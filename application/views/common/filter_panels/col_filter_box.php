<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Reusable column-level filter box partial.
 *
 * Renders a floating card filter panel (body-level, position:fixed)
 * that can be shared across any list page.
 *
 * Required $ColFilterConfig keys:
 *   'id'          => string   Unique DOM id for the box div  e.g. 'invPayStatusFilterBox'
 *   'triggerId'   => string   DOM id of the <a> icon that opens it  e.g. 'invPayStatusFilter'
 *   'title'       => string   Header label  e.g. 'Payment Status'
 *   'icon'        => string   Phosphor icon class for header  e.g. 'ph ph-funnel'
 *   'checkClass'  => string   CSS class applied to each checkbox  e.g. 'inv-pay-status-chk'
 *   'items'       => array    [ ['value' => '', 'label' => '', 'icon' => '', 'color' => ''] ]
 *
 * Optional $ColFilterConfig keys:
 *   'filterKey'         => string   JS Filter object key  e.g. 'PaymentStatus'
 *                                   If omitted, data-filter-key attribute is not rendered.
 *   'searchPlaceholder' => string   Search input placeholder text.
 *                                   Defaults to "Search {title}..."
 */

$cfg       = $ColFilterConfig ?? [];
$boxId     = htmlspecialchars($cfg['id']                ?? 'colFilterBox');
$triggerId = htmlspecialchars($cfg['triggerId']         ?? 'colFilterTrigger');
$title     = htmlspecialchars($cfg['title']             ?? 'Filter');
$icon      = htmlspecialchars($cfg['icon'] ?? 'ph ph-funnel');
$chkClass  = htmlspecialchars($cfg['checkClass']        ?? 'col-filter-chk');
$items     = $cfg['items']                              ?? [];
$filterKey = $cfg['filterKey']                          ?? '';
$searchPh  = $cfg['searchPlaceholder']                  ?? ('Search ' . strtolower($title) . '...');
?>
<div id="<?php echo $boxId; ?>" class="card mp-filterbox trans-col-filterbox" data-trigger-id="<?php echo $triggerId; ?>" data-filter-key="<?php echo $filterKey; ?>" data-chk-class="<?php echo $chkClass; ?>" style="z-index:9999; display:none; position:fixed;">

    <!-- Header -->
    <div class="catg-filter-header">
        <span class="catg-filter-title">
            <i class="<?php echo $icon; ?> me-1"></i><?php echo $title; ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <?php if (!empty($items)): ?>
            <span class="badge"><?php echo count($items); ?></span>
            <?php endif; ?>
            <button type="button" class="catg-filter-close-btn tcf-close-btn" title="Close">&times;</button>
        </div>
    </div>

    <?php if (!empty($items)): ?>

    <!-- Search -->
    <div class="catg-filter-search-wrap">
        <div class="catg-search-inner">
            <input type="text" class="form-control form-control-sm tcf-search-input"
                   placeholder="Search <?php echo strtolower($title); ?>...">
            <button type="button" class="catg-search-clear" title="Clear" style="display:none;">
                <i class="ph ph-x"></i>
            </button>
        </div>
    </div>

    <!-- Select All -->
    <div class="catg-select-all-wrap">
        <input type="checkbox" class="form-check-input tcf-select-all"
               id="<?php echo $boxId; ?>SelectAll">
        <label class="small fw-semibold mb-0"
               for="<?php echo $boxId; ?>SelectAll">Select All</label>
    </div>

    <!-- Items -->
    <div class="catg-list" style="max-height:180px;">
        <?php foreach ($items as $item): ?>
        <?php
            $val   = htmlspecialchars($item['value'] ?? '', ENT_QUOTES);
            $label = htmlspecialchars($item['label'] ?? '');
        ?>
        <label class="catg-list-item">
            <input class="form-check-input <?php echo $chkClass; ?>" type="checkbox" value="<?php echo $val; ?>">
            <span><?php echo $label; ?></span>
        </label>
        <?php endforeach; ?>
    </div>

    <!-- Footer -->
    <div class="catg-filter-footer">
        <button type="button" class="btn btn-primary btn-sm tcf-apply-btn">
            <i class="ph ph-check me-1"></i>Apply
        </button>
        <button type="button" class="btn btn-outline-secondary btn-sm tcf-reset-btn">
            <i class="ph ph-arrow-counter-clockwise me-1"></i>Reset
        </button>
    </div>

    <?php else: ?>
    <div class="d-flex flex-column align-items-center justify-content-center py-4 text-muted">
        <i class="ph ph-info fs-2 mb-2"></i>
        <span class="r2k-text-md">No items found</span>
    </div>
    <?php endif; ?>
    
</div>
