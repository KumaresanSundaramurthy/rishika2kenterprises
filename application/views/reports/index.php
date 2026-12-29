<?php defined('BASEPATH') or exit('No direct script access allowed');

$categories = [
    [
        'id'      => 'tax',
        'name'    => 'Tax Reports',
        'icon'    => 'ph ph-receipt',
        'color'   => '#4f46e5',
        'bg'      => '#ede9fe',
        'reports' => [
            ['name' => 'GSTR - 1',             'desc' => 'Outward supplies — B2B, B2CS, CDNR, exports',          'url' => '/reports/gstr1',           'icon' => 'ph ph-file'],
            ['name' => 'GSTR - 2B',            'desc' => 'Auto-drafted inward supplies ITC statement',           'url' => '/reports/gstr2b',          'icon' => 'ph ph-file-text'],
            ['name' => 'GSTR - 3B',            'desc' => 'Monthly consolidated summary return filing',           'url' => '/reports/gstr3b',          'icon' => 'ph ph-table'],
            ['name' => 'GSTR - 7',             'desc' => 'TDS deducted at source under GST',                    'url' => '/reports/gstr7',           'icon' => 'ph ph-minus-circle'],
            ['name' => 'Sale Summary by HSN',  'desc' => 'HSN / SAC code-wise outward supplies summary',         'url' => '/reports/hsn',             'icon' => 'ph ph-list-checks'],
            ['name' => 'TDS Receivable',       'desc' => 'TDS deducted on payments received from customers',     'url' => '/reports/tds-receivable',  'icon' => 'ph ph-trend-up'],
            ['name' => 'TDS Payable',          'desc' => 'TDS to be deducted on vendor payments made',           'url' => '/reports/tds-payable',     'icon' => 'ph ph-trend-down'],
            ['name' => 'TCS Receivable',       'desc' => 'TCS collected on receipts from customers',             'url' => '/reports/tcs-receivable',  'icon' => 'ph ph-coin'],
            ['name' => 'TCS Payable',          'desc' => 'TCS payable to the government on sales',               'url' => '/reports/tcs-payable',     'icon' => 'ph ph-coins'],
        ],
    ],
    [
        'id'      => 'transaction',
        'name'    => 'Transaction Reports',
        'icon'    => 'ph ph-arrows-left-right',
        'color'   => '#0d9488',
        'bg'      => '#ccfbf1',
        'reports' => [
            ['name' => 'Sales Register',           'desc' => 'Invoice-wise sales with tax breakup in a date range',    'url' => '/reports/sales-register',          'icon' => 'ph ph-storefront'],
            ['name' => 'Purchase Register',        'desc' => 'Purchase bill-wise report with tax breakup',             'url' => '/reports/purchase-register',       'icon' => 'ph ph-shopping-cart'],
            ['name' => 'Sales Return Register',    'desc' => 'Credit note-wise sales returns in a date range',         'url' => '/reports/sales-return-register',   'icon' => 'ph ph-arrow-counter-clockwise'],
            ['name' => 'Purchase Return Register', 'desc' => 'Debit note-wise purchase returns in a date range',       'url' => '/reports/purchase-return-register','icon' => 'ph ph-arrow-clockwise'],
            ['name' => 'Delivery Challan Register','desc' => 'Dispatch-wise delivery challans in a date range',        'url' => '/reports/dc-register',             'icon' => 'ph ph-package'],
            ['name' => 'Expense Register',         'desc' => 'All expenses recorded in a date range',                  'url' => '/reports/expense-register',        'icon' => 'ph ph-wallet'],
        ],
    ],
    [
        'id'      => 'billwise',
        'name'    => 'Bill-wise Item Reports',
        'icon'    => 'ph ph-list-bullets',
        'color'   => '#f59e0b',
        'bg'      => '#fef3c7',
        'reports' => [
            ['name' => 'Invoice Item-wise',         'desc' => 'Each invoice line-item with rate, qty and tax',   'url' => '/reports/invoice-itemwise',  'icon' => 'ph ph-receipt'],
            ['name' => 'Purchase Item-wise',        'desc' => 'Each purchase line-item with rate, qty and tax',  'url' => '/reports/purchase-itemwise', 'icon' => 'ph ph-tag'],
            ['name' => 'Sales Return Item-wise',    'desc' => 'Returned items per credit note in detail',        'url' => '/reports/sr-itemwise',       'icon' => 'ph ph-arrow-counter-clockwise'],
            ['name' => 'Purchase Return Item-wise', 'desc' => 'Returned items per debit note in detail',         'url' => '/reports/pr-itemwise',       'icon' => 'ph ph-arrow-clockwise'],
        ],
    ],
    [
        'id'      => 'item',
        'name'    => 'Item Reports',
        'icon'    => 'ph ph-box',
        'color'   => '#10b981',
        'bg'      => '#d1fae5',
        'reports' => [
            ['name' => 'Item Wise Sales',    'desc' => 'Product-wise total sales quantity and value',   'url' => '/reports/item-sales',       'icon' => 'ph ph-trend-up'],
            ['name' => 'Item Wise Purchase', 'desc' => 'Product-wise total purchase quantity and cost', 'url' => '/reports/item-purchase',    'icon' => 'ph ph-trend-down'],
            ['name' => 'Low Stock Alert',    'desc' => 'Products below minimum stock threshold',        'url' => '/reports/low-stock',        'icon' => 'ph ph-warning-circle'],
            ['name' => 'Stock Summary',      'desc' => 'Current stock position for all products',       'url' => '/reports/stock-summary',    'icon' => 'ph ph-stack'],
            ['name' => 'Brand Wise Sales',   'desc' => 'Sales quantity and value grouped by brand',     'url' => '/reports/brand-wise-sales', 'icon' => 'ph ph-tag-simple'],
            ['name' => 'Variant Stock',      'desc' => 'Current stock position per brand and size',     'url' => '/reports/variant-stock',    'icon' => 'ph ph-git-branch'],
        ],
    ],
    [
        'id'      => 'party',
        'name'    => 'Party Reports',
        'icon'    => 'ph ph-users',
        'color'   => '#3b82f6',
        'bg'      => '#dbeafe',
        'reports' => [
            ['name' => 'Customer Outstanding', 'desc' => 'Pending receivables from customers',            'url' => '/reports/customer-outstanding', 'icon' => 'ph ph-user-gear'],
            ['name' => 'Customer Ledger',      'desc' => 'Transaction-wise customer account statement',   'url' => '/reports/customer-ledger',      'icon' => 'ph ph-user'],
            ['name' => 'Customer Ageing',      'desc' => 'Age-wise overdue receivables from customers',   'url' => '/reports/customer-ageing',      'icon' => 'ph ph-clock'],
            ['name' => 'Supplier Outstanding', 'desc' => 'Pending payables to suppliers',                 'url' => '/reports/supplier-outstanding', 'icon' => 'ph ph-briefcase'],
            ['name' => 'Supplier Ledger',      'desc' => 'Transaction-wise supplier account statement',   'url' => '/reports/supplier-ledger',      'icon' => 'ph ph-buildings'],
        ],
    ],
    [
        'id'      => 'pl',
        'name'    => 'Profit & Loss Reports',
        'icon'    => 'ph ph-chart-line',
        'color'   => '#ef4444',
        'bg'      => '#fee2e2',
        'reports' => [
            ['name' => 'P&L Statement', 'desc' => 'Gross and net profit for a period',        'url' => '/reports/pl-statement', 'icon' => 'ph ph-chart-bar'],
            ['name' => 'Balance Sheet', 'desc' => 'Assets, liabilities and equity summary',   'url' => '/reports/balance-sheet','icon' => 'ph ph-sliders'],
            ['name' => 'Trial Balance', 'desc' => 'Debit and credit totals for all accounts', 'url' => '/reports/trial-balance','icon' => 'ph ph-scales'],
        ],
    ],
    [
        'id'      => 'payment',
        'name'    => 'Payment Reports',
        'icon'    => 'ph ph-credit-card',
        'color'   => '#8b5cf6',
        'bg'      => '#ede9fe',
        'reports' => [
            ['name' => 'Payment Received', 'desc' => 'Receipts collected from customers',    'url' => '/reports/payment-received', 'icon' => 'ph ph-arrow-circle-down'],
            ['name' => 'Payment Made',     'desc' => 'Payments made to suppliers',           'url' => '/reports/payment-made',     'icon' => 'ph ph-arrow-circle-up'],
            ['name' => 'Bank Statement',   'desc' => 'Bank and cash account-wise statement', 'url' => '/reports/bank-statement',   'icon' => 'ph ph-bank'],
        ],
    ],
    [
        'id'      => 'summary',
        'name'    => 'Summary Reports',
        'icon'    => 'ph ph-chart-bar',
        'color'   => '#ec4899',
        'bg'      => '#fce7f3',
        'reports' => [
            ['name' => 'Sales Summary',    'desc' => 'Month-wise or period-wise sales totals',    'url' => '/reports/sales-summary',    'icon' => 'ph ph-trend-up'],
            ['name' => 'Purchase Summary', 'desc' => 'Month-wise or period-wise purchase totals', 'url' => '/reports/purchase-summary', 'icon' => 'ph ph-trend-down'],
            ['name' => 'Monthly Summary',  'desc' => 'Combined income and expense by month',      'url' => '/reports/monthly-summary',  'icon' => 'ph ph-calendar-check'],
        ],
    ],
    [
        'id'      => 'daybook',
        'name'    => 'Day Book',
        'icon'    => 'ph ph-calendar',
        'color'   => '#64748b',
        'bg'      => '#f1f5f9',
        'reports' => [
            ['name' => 'Day Book', 'desc' => 'All transactions recorded on a given date', 'url' => '/reports/daybook', 'icon' => 'ph ph-calendar-dots'],
        ],
    ],
];

$totalReports = array_sum(array_map(fn($c) => count($c['reports']), $categories));

$this->load->view('common/transactions/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">

                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => 'Reports',
                    'pageDescription' => $totalReports . ' ' . 'reports across' . ' ' . count($categories) . ' ' . 'categories',
                    'pageIconBg'      => '#dbeafe',
                    'pageIconColor'   => '#3b82f6',
                ]); ?>

                <div class="container-xxl flex-grow-1 container-p-y">

                    <div class="row g-3 align-items-start">

                        <!-- Left Nav -->
                        <div class="col-md-3">
                            <div class="rpt-nav-card">

                                <!-- Search at top of nav -->
                                <div class="rpt-nav-search">
                                    <div class="rpt-nav-search-inner">
                                        <i class="ph ph-magnifying-glass rpt-nav-search-icon"></i>
                                        <input type="text" id="rptSearch" class="rpt-nav-search-input" placeholder="<?php echo 'Search reports...'; ?>" autocomplete="off" />
                                        <i class="ph ph-x rpt-search-clear d-none" id="rptSearchClear"></i>
                                    </div>
                                </div>

                                <div class="rpt-nav-item active" data-cat="all">
                                    <span class="rpt-nav-icon-wrap rpt-nav-icon-all">
                                        <i class="ph ph-squares-four"></i>
                                    </span>
                                    <span class="rpt-nav-label"><?php echo 'All Reports'; ?></span>
                                    <span class="rpt-nav-badge"><?php echo $totalReports; ?></span>
                                </div>
                                <div class="rpt-nav-divider"></div>
                                <?php foreach ($categories as $cat): ?>
                                <div class="rpt-nav-item" data-cat="<?php echo $cat['id']; ?>">
                                    <span class="rpt-nav-icon-wrap" data-cat="<?php echo $cat['id']; ?>">
                                        <i class="<?php echo $cat['icon']; ?>"></i>
                                    </span>
                                    <span class="rpt-nav-label"><?php echo $cat['name']; ?></span>
                                    <span class="rpt-nav-badge"><?php echo count($cat['reports']); ?></span>
                                </div>
                                <?php endforeach; ?>

                            </div>
                        </div>

                        <!-- Right Content -->
                        <div class="col-md-9">

                            <div id="rptNoResults" class="d-none text-center py-5 text-muted">
                                <i class="ph ph-magnifying-glass rpt-no-results-icon"></i>
                                <?php echo 'No reports found.'; ?>
                            </div>

                            <?php foreach ($categories as $cat): ?>
                            <div class="rpt-section mb-4" data-section="<?php echo $cat['id']; ?>">
                                <div class="rpt-section-header">
                                    <span class="rpt-section-icon-wrap" data-cat="<?php echo $cat['id']; ?>">
                                        <i class="<?php echo $cat['icon']; ?>"></i>
                                    </span>
                                    <span class="rpt-section-title"><?php echo $cat['name']; ?></span>
                                    <span class="rpt-section-count"><?php echo count($cat['reports']); ?></span>
                                </div>
                                <div class="row g-3">
                                    <?php foreach ($cat['reports'] as $rpt):
                                        $rptKey = 'report_' . str_replace('-', '_', basename($rpt['url']));
                                    ?>
                                    <div class="col-md-4 rpt-card-col" data-name="<?php echo strtolower($rpt['name']); ?>" data-cat="<?php echo $cat['id']; ?>">
                                        <a href="<?php echo rtrim(base_url(), '/') . $rpt['url']; ?>" class="rpt-card">
                                            <div class="rpt-card-icon-wrap" data-cat="<?php echo $cat['id']; ?>">
                                                <i class="<?php echo $rpt['icon']; ?>"></i>
                                            </div>
                                            <div class="rpt-card-body">
                                                <div class="rpt-card-name"><?php echo t($rptKey, $rpt['name']); ?></div>
                                                <div class="rpt-card-desc"><?php echo t($rptKey . '_desc', $rpt['desc']); ?></div>
                                            </div>
                                            <i class="ph ph-caret-right rpt-card-arrow"></i>
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>

                        </div>
                    </div>

                </div>
                </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div><!-- /layout-page -->
    </div><!-- /layout-container -->
</div><!-- /layout-wrapper -->

        <?php $this->load->view('common/footer.php'); ?>

<script>
(function () {
    var _activeCat = 'all';
    /* Bug 1 fix: block scroll spy on page load; enable after 500ms */
    var _spyReady  = false;
    setTimeout(function () { _spyReady = true; }, 500);

    /**
     * Set active highlight on a nav item; pass null to clear all.
     * @param {string|null} cat
     * @returns {void}
     */
    function _setNavActive(cat) {
        $('.rpt-nav-item').removeClass('active');
        if (cat) { $('.rpt-nav-item[data-cat="' + cat + '"]').addClass('active'); }
    }

    /**
     * Show/hide cards and sections based on active category and search term.
     * @returns {void}
     */
    function _applyFilter() {
        var term         = $('#rptSearch').val().trim().toLowerCase();
        var visibleCount = 0;

        /* Show all sections first so :visible works correctly on their children */
        $('.rpt-section').show();

        $('.rpt-card-col').each(function () {
            var $col     = $(this);
            var matchCat = (_activeCat === 'all') || ($col.data('cat') === _activeCat);
            var matchTxt = !term || $col.data('name').includes(term);
            if (matchCat && matchTxt) { $col.show(); visibleCount++; } else { $col.hide(); }
        });

        $('.rpt-section').each(function () {
            $(this).toggle($(this).find('.rpt-card-col:visible').length > 0);
        });

        $('#rptNoResults').toggleClass('d-none', visibleCount > 0);
    }

    /**
     * Activate a nav item, filter right side immediately, then scroll.
     * Bug 2 fix: filter runs before scroll so right side updates instantly.
     * Bug 1 fix: scroll spy is paused during programmatic scroll.
     * @param {string} cat
     * @returns {void}
     */
    function _activateNav(cat) {
        _activeCat = cat;
        _setNavActive(cat);
        _applyFilter();

        if (cat !== 'all') {
            var $target = $('.rpt-section[data-section="' + cat + '"]');
            if ($target.length) {
                _spyReady = false;
                $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300, function () {
                    _spyReady = true;
                });
            }
        }
    }

    /* ── Category nav clicks ──────────────────────────────────── */
    $(document).on('click', '.rpt-nav-item', function () {
        _activateNav($(this).data('cat'));
    });

    /* ── Search ───────────────────────────────────────────────── */
    $('#rptSearch').on('input', function () {
        var hasVal = !!$(this).val();
        $('#rptSearchClear').toggleClass('d-none', !hasVal);

        if (hasVal) {
            /* Bug 3 fix: search is cross-category — clear nav active state */
            _activeCat = 'all';
            _setNavActive(null);
        } else {
            _setNavActive('all');
        }

        _applyFilter();
    });

    $('#rptSearchClear').on('click', function () {
        $('#rptSearch').val('');
        $(this).addClass('d-none');
        _activeCat = 'all';
        _setNavActive('all');
        _applyFilter();
    });

    /* ── Scroll spy: only when page ready, no category selected, no search */
    var observer = new IntersectionObserver(function (entries) {
        if (!_spyReady || _activeCat !== 'all' || $('#rptSearch').val()) { return; }
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                _setNavActive(entry.target.dataset.section);
            }
        });
    }, { rootMargin: '-30% 0px -60% 0px' });

    document.querySelectorAll('.rpt-section').forEach(function (s) { observer.observe(s); });

}());
</script>
