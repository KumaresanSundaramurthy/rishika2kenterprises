<?php
defined('BASEPATH') or exit('No direct script access allowed');
/**
 * Reusable party (customer / vendor) column filter box.
 *
 * Renders a floating card populated dynamically by TransPartyColFilter
 * from the Upstash HGETALL cache. Scroll-to-load, single-select.
 *
 * Also emits _upstashUrl / _upstashReadToken / _custCacheKey / _vendorCacheKey
 * JS variables so individual view files do not need to repeat them.
 *
 * Required $ColPartyFilterConfig keys:
 *   'id'        => string   Unique DOM id  e.g. 'soPartyFilterBox'
 *   'title'     => string   Header label   e.g. 'Filter by Customer'
 *   'icon'      => string   Phosphor icon class e.g. 'ph ph-user'
 */

$cfg   = $ColPartyFilterConfig ?? [];
$boxId = htmlspecialchars($cfg['id']    ?? 'partyFilterBox');
$title = htmlspecialchars($cfg['title'] ?? 'Filter');
$icon  = htmlspecialchars($cfg['icon']  ?? 'ph ph-user');
?>

<script>
var _upstashUrl       = '<?php echo addslashes($UpstashReadUrl   ?? ''); ?>';
var _upstashReadToken = '<?php echo addslashes($UpstashReadToken ?? ''); ?>';
var _custCacheKey     = '<?php echo addslashes($CustomerCacheKey ?? ''); ?>';
var _vendorCacheKey   = '<?php echo addslashes($VendorCacheKey   ?? ''); ?>';
</script>



<div id="<?php echo $boxId; ?>"
     class="card tpcf-box"
     style="z-index:9999;display:none;position:fixed;">

    <!-- Header -->
    <div class="catg-filter-header">
        <span class="catg-filter-title">
            <i class="<?php echo $icon; ?> me-1"></i><?php echo $title; ?>
        </span>
        <div class="d-flex align-items-center gap-2">
            <span class="badge tpcf-count-badge" style="display:none;"></span>
            <button type="button" class="catg-filter-close-btn tpcf-close-btn" title="Close">&times;</button>
        </div>
    </div>

    <!-- Search -->
    <div class="catg-filter-search-wrap">
        <div class="catg-search-inner">
            <input type="text" class="form-control form-control-sm tpcf-search-input"
                   placeholder="Search <?php echo strtolower(str_replace('Filter by ', '', $title)); ?>...">
            <button type="button" class="catg-search-clear" title="Clear" style="display:none;">
                <i class="ph ph-x"></i>
            </button>
        </div>
    </div>

    <!-- Party list — filled by TransPartyColFilter from Upstash cache -->
    <div class="tpcf-list" style="max-height:260px;"></div>

    <!-- Footer -->
    <div class="catg-filter-footer" style="justify-content:space-between;align-items:center;">
        <button type="button" class="btn btn-outline-secondary btn-sm tpcf-clear-btn" style="display:none;">
            <i class="ph ph-x me-1"></i>Clear Filter
        </button>
        <span class="tpcf-hint text-muted ms-auto r2k-text-sm">Scroll to load more</span>
    </div>

</div>
