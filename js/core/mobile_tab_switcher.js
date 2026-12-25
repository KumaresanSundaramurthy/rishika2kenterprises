(function ($) {
    'use strict';

    /* ── Mobile Tab Switcher ───────────────────────────────────────────────────
       Builds a 3-part row before .apex-tabs-row on mobile (≤767px):
         [80% tab dropdown]  [10% filter icon]  [10% add icon]

       The filter icon triggers the page's existing mobile filter chip.
       The add icon navigates to or triggers the page's primary CTA.
    ─────────────────────────────────────────────────────────────────────────── */

    /**
     * @returns {boolean}
     */
    function _isMobile() {
        return $(window).width() <= 767;
    }

    /**
     * Extract clean tab name (strips count badge text).
     * @param {jQuery} $link
     * @returns {string}
     */
    function _tabName($link) {
        var $clone = $link.clone();
        $clone.find('.trans-tab-count, .badge').remove();
        return $clone.text().trim();
    }

    /**
     * Extract count text from the tab's badge.
     * @param {jQuery} $link
     * @returns {string}
     */
    function _tabCount($link) {
        return $link.find('.trans-tab-count').text().trim();
    }

    /**
     * Build and inject the MTS row for one .apex-tabs-row.
     * @param {jQuery} $tabsRow
     * @returns {void}
     */
    function _buildSwitcher($tabsRow) {
        if ($tabsRow.data('mts-init')) return;
        $tabsRow.data('mts-init', true);

        var $links = $tabsRow.find('.trans-status-tabs .nav-link');
        if (!$links.length) return;

        var tabs = [];
        $links.each(function (idx) {
            tabs.push({ idx: idx, $el: $(this) });
        });

        var activeIdx = 0;
        tabs.forEach(function (t) {
            if (t.$el.hasClass('active')) activeIdx = t.idx;
        });

        /* Build <select> options */
        var optionsHtml = tabs.map(function (t) {
            var name  = _tabName(t.$el);
            var count = _tabCount(t.$el);
            var label = name + (count ? ' (' + count + ')' : '');
            return '<option value="' + t.idx + '"' + (t.idx === activeIdx ? ' selected' : '') + '>' + label + '</option>';
        }).join('');

        var activeName  = _tabName(tabs[activeIdx].$el);
        var activeCount = _tabCount(tabs[activeIdx].$el);

        /* ── Find action targets ── */
        var $filterTrigger = $('[id$="MobileFilterBtn"]').first();

        /* Primary CTA: look in page header actions (even if currently hidden) */
        var $newSource = $('.apex-page-header-right').find('.btn-primary').first();
        var newHref    = null;
        if ($newSource.is('a')) {
            var _h = $newSource.attr('href') || '';
            if (_h && _h !== '#' && _h.indexOf('javascript') === -1) newHref = _h;
        }

        /* ── Build add button HTML ── */
        var addBtnHtml = '';
        if ($newSource.length) {
            addBtnHtml = newHref
                ? '<a href="' + newHref + '" class="mts-action-btn mts-add-btn" title="Add New"><i class="ph ph-plus"></i></a>'
                : '<button type="button" class="mts-action-btn mts-add-btn" title="Add New"><i class="ph ph-plus"></i></button>';
        }

        /* ── Build switcher HTML ── */
        var $switcher = $(
            '<div class="mts-wrap">' +
                '<div class="mts-row">' +
                    '<div class="mts-tab-cell">' +
                        '<div class="mts-inner">' +
                            '<div class="mts-left">' +
                                '<span class="mts-label">Viewing</span>' +
                                '<span class="mts-name">' + activeName + '</span>' +
                            '</div>' +
                            '<div class="mts-right">' +
                                '<span class="mts-count' + (activeCount ? '' : ' d-none') + '">' + (activeCount || '') + '</span>' +
                                '<i class="ph ph-caret-down mts-caret"></i>' +
                            '</div>' +
                            '<select class="mts-select" aria-label="Switch tab">' + optionsHtml + '</select>' +
                        '</div>' +
                    '</div>' +
                    '<button type="button" class="mts-action-btn mts-filter-btn" title="Filters"><i class="ph ph-sliders-horizontal"></i></button>' +
                    addBtnHtml +
                '</div>' +
            '</div>'
        );

        $tabsRow.before($switcher);

        /* ── Wire events ── */

        /* Native select → click real tab */
        $switcher.find('.mts-select').on('change', function () {
            var idx = parseInt($(this).val(), 10);
            if (tabs[idx]) tabs[idx].$el.trigger('click');
        });

        /* Real tab click → update switcher display */
        tabs.forEach(function (t) {
            t.$el.on('click.mts', function () {
                var name  = _tabName($(this));
                var count = _tabCount($(this));
                $switcher.find('.mts-name').text(name);
                $switcher.find('.mts-count').text(count).toggleClass('d-none', !count);
                $switcher.find('.mts-select').val(t.idx);
            });
        });

        /* Filter icon → trigger page's mobile filter chip */
        $switcher.find('.mts-filter-btn').on('click', function () {
            if ($filterTrigger.length) $filterTrigger.trigger('click');
        });

        /* Add icon → trigger button click (links already navigate via href) */
        if ($newSource.length && !newHref) {
            $switcher.find('.mts-add-btn').on('click', function () {
                $newSource.trigger('click');
            });
        }
    }

    $(function () {
        if (!_isMobile()) return;
        $('.apex-tabs-row').each(function () {
            _buildSwitcher($(this));
        });
    });

}(jQuery));
