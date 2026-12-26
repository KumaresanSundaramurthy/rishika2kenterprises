(function ($) {
    'use strict';

    function isCustomersResponsiveView() {
        return !!(window.matchMedia && window.matchMedia('(max-width: 1024px)').matches) &&
            !!document.querySelector('.customers-page');
    }

    // Empty-state content is rendered by customers.js. This delegated action
    // intentionally does not create or wrap cards, preventing duplicate UI.
    $(document).on('click', '.customers-page .cust-empty-clear', function (event) {
        if (!isCustomersResponsiveView()) return;
        event.preventDefault();

        var hasFilters = !$('#custClearFiltersBtn').hasClass('d-none');
        var hasSearch = $.trim($('#SearchDetails').val() || '').length > 0;

        if (hasFilters) $('#custClearFiltersBtn').trigger('click');
        if (hasSearch) $('#clearSearch').trigger('click');
    });
})(jQuery);
