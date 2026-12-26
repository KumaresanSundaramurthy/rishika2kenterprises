/**
 * Customers page — Customer Group form mobile/tablet layout (<=1024px).
 * Keeps the existing form controls and IDs intact while presenting the form
 * as section cards with a fixed Save/Cancel footer on compact screens.
 */
(function ($) {
    'use strict';

    var _mq = window.matchMedia('(max-width: 1024px)');
    var _saveBtnHome = null;
    var _saveBtnNext = null;
    var _footer = null;

    function _modal() {
        return document.querySelector('.customers-page #CustomerGroupFormModal');
    }

    function _formRoot() {
        var form = document.getElementById('CGroupModalForm');
        return form ? form.querySelector(':scope > .p-4') : null;
    }

    function _buildSectionCards() {
        var root = _formRoot();
        if (!root) return;

        var existingCard = root.querySelector(':scope > .cg-form-card-details');
        if (!existingCard) {
            var header = root.querySelector(':scope > .card-header.modal-header-center-sticky');
            var fields = header && header.nextElementSibling;
            if (header && fields && fields.classList.contains('row')) {
                var card = document.createElement('section');
                card.className = 'cg-form-card cg-form-card-details';
                root.insertBefore(card, header);
                card.appendChild(header);
                card.appendChild(fields);
            }
        }

        var members = document.getElementById('cgGroupMembersSection');
        if (members) members.classList.add('cg-form-card', 'cg-form-card-members');
    }

    function _buildFooter() {
        var modal = _modal();
        var saveBtn = document.getElementById('CGroupSaveBtn');
        if (!modal || !saveBtn) return;

        var content = modal.querySelector('.modal-content');
        if (!content) return;

        if (!_saveBtnHome) {
            _saveBtnHome = saveBtn.parentNode;
            _saveBtnNext = saveBtn.nextSibling;
        }

        if (!_footer) {
            _footer = document.createElement('div');
            _footer.className = 'cg-form-foot';
            _footer.innerHTML =
                '<div class="cg-form-foot-label">Customer Group</div>' +
                '<div class="cg-form-foot-actions">' +
                    '<button type="button" class="cg-form-foot-cancel" data-bs-dismiss="modal">' +
                        '<i class="ph ph-x" aria-hidden="true"></i><span>Cancel</span>' +
                    '</button>' +
                '</div>';
            content.appendChild(_footer);
        }

        var actions = _footer.querySelector('.cg-form-foot-actions');
        if (saveBtn.parentNode !== actions) {
            saveBtn.classList.add('cg-form-foot-save');
            actions.appendChild(saveBtn);
        }
        _footer.classList.remove('is-hidden');
    }

    function _restoreDesktop() {
        var saveBtn = document.getElementById('CGroupSaveBtn');
        if (saveBtn && _saveBtnHome && saveBtn.parentNode !== _saveBtnHome) {
            saveBtn.classList.remove('cg-form-foot-save');
            if (_saveBtnNext && _saveBtnNext.parentNode === _saveBtnHome) {
                _saveBtnHome.insertBefore(saveBtn, _saveBtnNext);
            } else {
                _saveBtnHome.appendChild(saveBtn);
            }
        }
        if (_footer) _footer.classList.add('is-hidden');

        var root = _formRoot();
        var card = root && root.querySelector(':scope > .cg-form-card-details');
        if (root && card) {
            while (card.firstChild) root.insertBefore(card.firstChild, card);
            card.remove();
        }

        var members = document.getElementById('cgGroupMembersSection');
        if (members) members.classList.remove('cg-form-card', 'cg-form-card-members');
    }

    function _syncLayout() {
        if (!_modal()) return;
        if (_mq.matches) {
            _buildSectionCards();
            _buildFooter();
        } else {
            _restoreDesktop();
        }
    }

    $(function () {
        if (!_modal()) return;

        _syncLayout();
        $(document).on('shown.bs.modal', '#CustomerGroupFormModal', _syncLayout);
        if (_mq.addEventListener) _mq.addEventListener('change', _syncLayout);
        else if (_mq.addListener) _mq.addListener(_syncLayout);
    });
})(jQuery);
