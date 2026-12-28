/**
 * Customers page — Add / Edit Customer form (mobile + tablet only, <=1024px)
 * Design references:
 *   10-customer-form-mobile.png         (sectioned cards + sticky Save bar)
 *   11-image-attachment-preview-mobile.png (attachment zone + 3 thumbnails)
 *
 * Wraps the existing server-rendered form sections into cards and pins the
 * existing #CustomerFormSaveBtn in a sticky footer. No markup/ID/handler in
 * shared customer_form.js or attachments.js is changed; desktop is untouched.
 */
(function ($) {
    'use strict';

    var _mq          = window.matchMedia('(max-width: 1024px)');
    var _saveBtnHome = null;   // original parent of #CustomerFormSaveBtn
    var _footEl      = null;
    var _attachObs   = null;
    var _hrStash     = [];     // removed <hr> nodes + their original next sibling

    function _active() {
        return !!document.querySelector('.customers-page #CustomerFormModal') && _mq.matches;
    }

    /** Group each .card-header section with its following siblings into a .cust-form-card */
    function _buildSectionCards() {
        var form = document.getElementById('CustomerModalForm');
        if (!form) return;
        var body = form.querySelector(':scope > .p-4');
        if (!body) return;

        var headers = Array.prototype.filter.call(body.children, function (el) {
            return el.classList.contains('card-header') && el.classList.contains('modal-header-center-sticky');
        });
        var cards = body.querySelectorAll(':scope > .cust-form-card');
        if (headers.length && cards.length === headers.length) return; // already built

        // Unwrap any stale cards before rebuilding
        Array.prototype.slice.call(cards).forEach(function (card) {
            while (card.firstChild) body.insertBefore(card.firstChild, card);
            card.remove();
        });

        var current = null;
        Array.prototype.slice.call(body.children).forEach(function (el) {
            if (el.classList.contains('card-header') && el.classList.contains('modal-header-center-sticky')) {
                current = document.createElement('div');
                current.className = 'cust-form-card';
                body.insertBefore(current, el);
                current.appendChild(el);
                return;
            }
            if (!current) return;
            if (el.tagName === 'HR') {
                // Stash instead of destroying: #bankDivider is toggled by bankdetails.js
                _hrStash.push({ el: el, next: el.nextSibling });
                el.remove(); // section separators are replaced by card gaps
                return;
            }
            current.appendChild(el);
        });
    }

    function _attachmentCount() {
        return document.querySelectorAll('#custAttachList .prod-attach-item:not(.pending-delete)').length;
    }

    function _syncMobileFooter() {
        if (!_footEl) return;
        var count = _attachmentCount();
        var info = _footEl.querySelector('.cust-form-foot-info');
        if (info) {
            info.textContent = count + ' image' + (count === 1 ? '' : 's') + ' attached';
        }

        // "3 / 3" badge on the Other Details header (design 11)
        var header = document.querySelector('#CustomerModalForm .cust-form-card:last-child > .card-header');
        if (header) {
            if (count > 0) header.setAttribute('data-attach-badge', count + ' / 3');
            else header.removeAttribute('data-attach-badge');
        }

        // Keep the header icon in sync with the attachment state
        var icon = document.getElementById('custAttachIcon');
        if (icon) {
            icon.className = count >= 3 ? 'ph ph-check-circle'
                           : count > 0  ? 'ph ph-plus'
                           :              'ph ph-image-square-plus';
        }
    }

    function _buildFooter() {
        var modal = document.getElementById('CustomerFormModal');
        var saveBtn = document.getElementById('CustomerFormSaveBtn');
        if (!modal || !saveBtn) return;

        var content = modal.querySelector('.modal-content');
        var header  = modal.querySelector('.modal-header');
        if (!content || !header) return;

        if (!_saveBtnHome) _saveBtnHome = saveBtn.parentNode;

        if (!_footEl) {
            _footEl = document.createElement('div');
            _footEl.className = 'cust-form-foot';
            _footEl.innerHTML =
                '<div class="cust-form-foot-info">0 images attached</div>' +
                '<div class="cust-form-foot-acts">' +
                    '<button type="button" class="cust-form-foot-cancel" data-bs-dismiss="modal">' +
                        '<i class="ph ph-x"></i> Cancel</button>' +
                '</div>';
            content.appendChild(_footEl);
        }
        var acts = _footEl.querySelector('.cust-form-foot-acts');
        if (saveBtn.parentNode !== acts) {
            saveBtn.classList.add('cust-form-foot-save');
            acts.appendChild(saveBtn);
        }
        _syncMobileFooter();

        if (!_attachObs && window.MutationObserver) {
            var list = document.getElementById('custAttachList');
            if (list) {
                _attachObs = new MutationObserver(function () { _syncMobileFooter(); });
                _attachObs.observe(list, { childList: true, subtree: true, attributes: true });
            }
        }
    }

    function _restoreDesktop() {
        var saveBtn = document.getElementById('CustomerFormSaveBtn');
        if (saveBtn && _saveBtnHome && saveBtn.parentNode !== _saveBtnHome) {
            saveBtn.classList.remove('cust-form-foot-save');
            _saveBtnHome.appendChild(saveBtn);
        }
        if (_footEl) _footEl.classList.add('is-hidden');

        // Restore original flat section structure and <hr> dividers for desktop
        var form = document.getElementById('CustomerModalForm');
        var body = form && form.querySelector(':scope > .p-4');
        if (!body) return;
        var cards = body.querySelectorAll(':scope > .cust-form-card');
        Array.prototype.slice.call(cards).forEach(function (card) {
            while (card.firstChild) body.insertBefore(card.firstChild, card);
            card.remove();
        });
        _hrStash.forEach(function (item) {
            if (item.next && item.next.parentNode === body) body.insertBefore(item.el, item.next);
            else body.appendChild(item.el);
        });
        _hrStash = [];
        var badge = document.querySelector('#CustomerModalForm .card-header[data-attach-badge]');
        if (badge) badge.removeAttribute('data-attach-badge');
    }

    function _syncLayout() {
        if (_active()) {
            if (_footEl) _footEl.classList.remove('is-hidden');
            _buildSectionCards();
            _buildFooter();
        } else {
            _restoreDesktop();
        }
    }

    $(function () {
        if (!document.querySelector('.customers-page #CustomerFormModal')) return;

        _syncLayout();
        $(document).on('shown.bs.modal', '#CustomerFormModal', _syncLayout);
        if (_mq.addEventListener) _mq.addEventListener('change', _syncLayout);
        else if (_mq.addListener) _mq.addListener(_syncLayout);
    });
})(jQuery);
