/**
 * Vendors page — compact Vendor Group form layout (tablet + phone).
 * Preserves all existing IDs, fields, validation, and save handlers.
 */
(function ($) {
    'use strict';

    var mq = window.matchMedia('(max-width: 1024px)');
    var saveHome = null;
    var saveNext = null;
    var footer = null;
    var hrStash = [];

    function modal() {
        return document.getElementById('VendorGroupFormModal');
    }

    function root() {
        var form = document.getElementById('VGroupModalForm');
        return form && form.querySelector(':scope > .p-4');
    }

    function buildSections() {
        var body = root();
        if (!body) return;
        var headers = body.querySelectorAll('.card-header.modal-header-center-sticky');
        var cards = body.querySelectorAll(':scope > .vgrp-form-card');
        if (headers.length && cards.length === headers.length) return;

        Array.prototype.slice.call(cards).forEach(function (card) {
            while (card.firstChild) body.insertBefore(card.firstChild, card);
            card.remove();
        });

        var current = null;
        Array.prototype.slice.call(body.children).forEach(function (el) {
            if (el.classList.contains('card-header') && el.classList.contains('modal-header-center-sticky')) {
                current = document.createElement('section');
                current.className = 'vgrp-form-card';
                body.insertBefore(current, el);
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

    function buildFooter() {
        var host = modal();
        var save = document.getElementById('VGroupSaveBtn');
        var content = host && host.querySelector('.modal-content');
        if (!host || !save || !content) return;
        if (!saveHome) {
            saveHome = save.parentNode;
            saveNext = save.nextSibling;
        }
        if (!footer) {
            footer = document.createElement('div');
            footer.className = 'vgrp-form-foot';
            footer.innerHTML =
                '<span class="vgrp-form-foot-label">Vendor Group</span>' +
                '<div class="vgrp-form-foot-actions">' +
                    '<button type="button" class="vgrp-form-foot-cancel" data-bs-dismiss="modal">' +
                        '<i class="ph ph-x" aria-hidden="true"></i><span>Cancel</span>' +
                    '</button>' +
                '</div>';
            content.appendChild(footer);
        }
        var actions = footer.querySelector('.vgrp-form-foot-actions');
        if (save.parentNode !== actions) {
            save.classList.add('vgrp-form-foot-save');
            actions.appendChild(save);
        }
        footer.classList.remove('is-hidden');
    }

    function restoreDesktop() {
        var save = document.getElementById('VGroupSaveBtn');
        if (save && saveHome && save.parentNode !== saveHome) {
            save.classList.remove('vgrp-form-foot-save');
            if (saveNext && saveNext.parentNode === saveHome) saveHome.insertBefore(save, saveNext);
            else saveHome.appendChild(save);
        }
        if (footer) footer.classList.add('is-hidden');

        var body = root();
        if (!body) return;
        Array.prototype.slice.call(body.querySelectorAll(':scope > .vgrp-form-card')).forEach(function (card) {
            while (card.firstChild) body.insertBefore(card.firstChild, card);
            card.remove();
        });
        hrStash.forEach(function (item) {
            if (item.next && item.next.parentNode === body) body.insertBefore(item.el, item.next);
            else body.appendChild(item.el);
        });
        hrStash = [];
    }

    function sync() {
        if (!modal()) return;
        if (mq.matches) {
            buildSections();
            buildFooter();
        } else {
            restoreDesktop();
        }
    }

    $(function () {
        if (!modal()) return;
        sync();
        $(document).on('shown.bs.modal', '#VendorGroupFormModal', sync);
        if (mq.addEventListener) mq.addEventListener('change', sync);
        else if (mq.addListener) mq.addListener(sync);
    });
})(jQuery);
