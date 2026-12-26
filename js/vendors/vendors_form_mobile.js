/**
 * Vendors page — compact Add/Edit Vendor form layout (tablet + phone).
 * Keeps existing form controls and handlers; restores the original DOM on desktop.
 */
(function ($) {
    'use strict';

    var mq = window.matchMedia('(max-width: 1024px)');
    var saveHome = null;
    var saveNext = null;
    var footer = null;
    var hrStash = [];
    var attachObs = null;

    function modal() {
        return document.getElementById('VendorFormModal');
    }

    function active() {
        return !!modal() && mq.matches;
    }

    function buildSections() {
        var form = document.getElementById('VendorModalForm');
        var root = form && form.querySelector(':scope > .p-4');
        if (!root) return;

        var headers = root.querySelectorAll('.card-header.modal-header-center-sticky');
        var cards = root.querySelectorAll(':scope > .vend-form-card');
        if (headers.length && cards.length === headers.length) return;

        Array.prototype.slice.call(cards).forEach(function (card) {
            while (card.firstChild) root.insertBefore(card.firstChild, card);
            card.remove();
        });

        var current = null;
        Array.prototype.slice.call(root.children).forEach(function (el) {
            if (el.classList.contains('card-header') && el.classList.contains('modal-header-center-sticky')) {
                current = document.createElement('section');
                current.className = 'vend-form-card';
                root.insertBefore(current, el);
                current.appendChild(el);
                return;
            }
            if (!current) return;
            if (el.tagName === 'HR') {
                hrStash.push({ el: el, next: el.nextSibling });
                el.remove();
                return;
            }
            current.appendChild(el);
        });
    }

    function syncAttachmentState() {
        if (!footer) return;
        var count = document.querySelectorAll('#vendAttachList .prod-attach-item:not(.pending-delete)').length;
        var info = footer.querySelector('.vend-form-foot-info');
        if (info) info.textContent = count + ' image' + (count === 1 ? '' : 's') + ' attached';
        var icon = document.getElementById('vendAttachIcon');
        if (icon) icon.className = count >= 3 ? 'ph ph-check-circle'
            : count > 0 ? 'ph ph-plus' : 'ph ph-image-square-plus';
    }

    function buildFooter() {
        var host = modal();
        var save = document.getElementById('VendorFormSaveBtn');
        var content = host && host.querySelector('.modal-content');
        if (!host || !save || !content) return;
        if (!saveHome) {
            saveHome = save.parentNode;
            saveNext = save.nextSibling;
        }

        if (!footer) {
            footer = document.createElement('div');
            footer.className = 'vend-form-foot';
            footer.innerHTML =
                '<span class="vend-form-foot-info">0 images attached</span>' +
                '<div class="vend-form-foot-actions">' +
                    '<button type="button" class="vend-form-foot-cancel" data-bs-dismiss="modal">' +
                        '<i class="ph ph-x" aria-hidden="true"></i><span>Cancel</span>' +
                    '</button>' +
                '</div>';
            content.appendChild(footer);
        }
        var actions = footer.querySelector('.vend-form-foot-actions');
        if (save.parentNode !== actions) {
            save.classList.add('vend-form-foot-save');
            actions.appendChild(save);
        }
        footer.classList.remove('is-hidden');
        syncAttachmentState();

        if (!attachObs && window.MutationObserver) {
            var list = document.getElementById('vendAttachList');
            if (list) {
                attachObs = new MutationObserver(syncAttachmentState);
                attachObs.observe(list, { childList: true, subtree: true, attributes: true });
            }
        }
    }

    function restoreDesktop() {
        var save = document.getElementById('VendorFormSaveBtn');
        if (save && saveHome && save.parentNode !== saveHome) {
            save.classList.remove('vend-form-foot-save');
            if (saveNext && saveNext.parentNode === saveHome) saveHome.insertBefore(save, saveNext);
            else saveHome.appendChild(save);
        }
        if (footer) footer.classList.add('is-hidden');

        var form = document.getElementById('VendorModalForm');
        var root = form && form.querySelector(':scope > .p-4');
        if (!root) return;
        Array.prototype.slice.call(root.querySelectorAll(':scope > .vend-form-card')).forEach(function (card) {
            while (card.firstChild) root.insertBefore(card.firstChild, card);
            card.remove();
        });
        hrStash.forEach(function (item) {
            if (item.next && item.next.parentNode === root) root.insertBefore(item.el, item.next);
            else root.appendChild(item.el);
        });
        hrStash = [];
    }

    function sync() {
        if (active()) {
            buildSections();
            buildFooter();
        } else {
            restoreDesktop();
        }
    }

    $(function () {
        if (!modal()) return;
        sync();
        $(document).on('shown.bs.modal', '#VendorFormModal', sync);
        if (mq.addEventListener) mq.addEventListener('change', sync);
        else if (mq.addListener) mq.addListener(sync);
    });
})(jQuery);
