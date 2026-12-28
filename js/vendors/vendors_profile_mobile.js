/**
 * Vendors page — touch-friendly profile tab switcher on tablet/phone widths.
 * The original tab links remain in the DOM and continue to own tab loading.
 */
(function ($) {
    'use strict';

    var mq = window.matchMedia('(max-width: 1024px)');
    var $switcher = null;

    function buildSwitcher() {
        if ($switcher) return;

        var $links = $('#vpTabNav .vp-tab-link');
        if (!$links.length) return;

        var tabs = [];
        $links.each(function (idx) {
            var $link = $(this);
            var $label = $link.clone();
            $label.find('i').remove();
            tabs.push({
                index: idx,
                tab: $link.data('tab'),
                label: $label.text().trim(),
                $link: $link
            });
        });

        var activeIndex = 0;
        tabs.forEach(function (tab, idx) {
            if (tab.$link.hasClass('active')) activeIndex = idx;
        });

        var options = tabs.map(function (tab) {
            return '<option value="' + tab.tab + '"' +
                (tab.index === activeIndex ? ' selected' : '') + '>' +
                $('<div>').text(tab.label).html() + '</option>';
        }).join('');

        $switcher = $(
            '<div class="mts-wrap vp-mts-wrap">' +
                '<div class="mts-row">' +
                    '<div class="mts-tab-cell">' +
                        '<div class="mts-inner">' +
                            '<div class="mts-left"><span class="mts-name"></span></div>' +
                            '<div class="mts-right"><i class="ph ph-caret-down mts-caret"></i></div>' +
                            '<select class="mts-select" aria-label="Switch vendor profile tab">' +
                                options +
                            '</select>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</div>'
        );
        $switcher.find('.mts-name').text(tabs[activeIndex].label);
        $('#vpTabNav').before($switcher);

        $switcher.find('.mts-select').on('change.vpMts', function () {
            var tabName = $(this).val();
            $('#vpTabNav .vp-tab-link[data-tab="' + tabName + '"]').trigger('click');
        });

        tabs.forEach(function (tab) {
            tab.$link.on('click.vpMts', function () {
                if (!$switcher) return;
                $switcher.find('.mts-name').text(tab.label);
                $switcher.find('.mts-select').val(tab.tab);
            });
        });
    }

    function destroySwitcher() {
        if (!$switcher) return;
        $switcher.find('.mts-select').off('.vpMts');
        $('#vpTabNav .vp-tab-link').off('.vpMts');
        $switcher.remove();
        $switcher = null;
    }

    function sync() {
        if (!$('#vendorProfileModal').length) return;
        if (mq.matches && $('#vendorProfileModal').hasClass('show')) buildSwitcher();
        else if (!mq.matches) destroySwitcher();
    }

    $(function () {
        if (!$('#vendorProfileModal').length) return;

        $('#vendorProfileModal')
            .on('show.bs.modal.vpMts', function () {
                if (mq.matches) buildSwitcher();
            })
            .on('hidden.bs.modal.vpMts', destroySwitcher);

        if (typeof mq.addEventListener === 'function') mq.addEventListener('change', sync);
        else if (typeof mq.addListener === 'function') mq.addListener(sync);

        $(window).on('resize.vpMts', sync);
    });
})(jQuery);
