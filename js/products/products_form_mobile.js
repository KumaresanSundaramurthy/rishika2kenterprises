/**
 * Products page — pin each form's existing Save/Close actions to the bottom
 * of the tablet/phone dialog while retaining the same controls and handlers.
 */
(function ($) {
    'use strict';

    var mq = window.matchMedia('(max-width: 1024px)');
    var modalIds = [
        'ProductFormModal',
        'comboItemModal',
        'categoryModal',
        'brandModal',
        'sizeModal',
        'priceListModal',
        'CategoryFormModal'
    ];

    function restore(modal) {
        var actions = modal.__productsFooterActions;
        var placeholder = modal.__productsFooterPlaceholder;
        var footer = modal.__productsFooter;
        if (!actions || !placeholder || !placeholder.parentNode) return;

        var cancel = modal.__productsFooterCancel;
        if (cancel && modal.__productsFooterCancelHtml !== undefined) {
            cancel.innerHTML = modal.__productsFooterCancelHtml;
        }
        actions.classList.remove('products-form-foot-actions');
        placeholder.parentNode.insertBefore(actions, placeholder);
        placeholder.remove();
        if (footer && footer.parentNode) footer.remove();
        delete modal.__productsFooterActions;
        delete modal.__productsFooterPlaceholder;
        delete modal.__productsFooter;
        delete modal.__productsFooterCancel;
        delete modal.__productsFooterCancelHtml;
    }

    function pin(modal) {
        if (!modal || !mq.matches || modal.__productsFooterActions) return;
        var header = modal.querySelector('.modal-header');
        var content = modal.querySelector('.modal-content');
        var actions = header && header.querySelector('.d-flex.align-items-center.gap-2');
        if (!header || !content || !actions || !actions.querySelector('button')) return;

        var placeholder = document.createComment('products-form-actions');
        actions.parentNode.insertBefore(placeholder, actions);

        var form = actions.closest('form');
        var destination = form || content;
        var footer = document.createElement('div');
        footer.className = 'products-form-foot';
        var actionWrap = document.createElement('div');
        actionWrap.className = 'products-form-foot-actions';
        footer.appendChild(actionWrap);
        actionWrap.appendChild(actions);

        var body = destination.querySelector('.modal-body');
        if (body && body.parentNode === destination) {
            body.insertAdjacentElement('afterend', footer);
        } else {
            destination.appendChild(footer);
        }

        var cancel = actions.querySelector('[data-bs-dismiss="modal"]');
        modal.__productsFooterActions = actions;
        modal.__productsFooterPlaceholder = placeholder;
        modal.__productsFooter = footer;
        modal.__productsFooterCancel = cancel;
        if (cancel) {
            modal.__productsFooterCancelHtml = cancel.innerHTML;
            cancel.innerHTML = '<i class="ph ph-x me-1" aria-hidden="true"></i>Cancel';
        }
    }

    function sync() {
        modalIds.forEach(function (id) {
            var modal = document.getElementById(id);
            if (!modal) return;
            if (mq.matches) pin(modal);
            else restore(modal);
        });
    }

    $(function () {
        sync();
        modalIds.forEach(function (id) {
            $(document).on('show.bs.modal.productsFormFooter', '#' + id, function () {
                pin(this);
            });
        });
        if (mq.addEventListener) mq.addEventListener('change', sync);
        else if (mq.addListener) mq.addListener(sync);
    });
}(jQuery));
