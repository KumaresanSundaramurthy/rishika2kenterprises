/**
 * Customers page — Full-screen image preview gallery (mobile + tablet only)
 * Design reference: 12-image-preview-mobile.png
 *
 * Enhances the shared #imagePreviewModal ONLY on the Customers page and only
 * at <=1024px: warm-charcoal full-screen stage, filmstrip, download / remove.
 * Desktop and all other pages keep the original gallery untouched.
 */
(function ($) {
    'use strict';

    function _custGalActive() {
        return !!document.querySelector('.customers-page') &&
               window.matchMedia('(max-width: 1024px)').matches;
    }

    function _custGalBuild() {
        var modal = document.getElementById('imagePreviewModal');
        if (!modal || modal.querySelector('.cust-gal-foot')) return modal;

        var content = modal.querySelector('.modal-content');
        if (!content) return null;

        var foot = document.createElement('div');
        foot.className = 'cust-gal-foot';
        foot.innerHTML =
            '<div class="cust-gal-film" id="custGalFilm"></div>' +
            '<div class="cust-gal-actions">' +
                '<button type="button" class="cust-gal-act cust-gal-dl" id="custGalDownload">' +
                    '<i class="ph ph-download-simple"></i><span>Download</span>' +
                '</button>' +
                '<button type="button" class="cust-gal-act cust-gal-rm" id="custGalRemove">' +
                    '<i class="ph ph-trash"></i><span>Remove</span>' +
                '</button>' +
            '</div>';
        content.appendChild(foot);
        return modal;
    }

    /* Match the previewed URL back to a removable attachment thumbnail. */
    function _custGalFindAttach(url) {
        if (!url) return null;
        var thumbs = document.querySelectorAll('.prod-attach-item img');
        for (var i = 0; i < thumbs.length; i++) {
            if ((thumbs[i].getAttribute('src') || '') === url) {
                return thumbs[i].closest('.prod-attach-item');
            }
        }
        return null;
    }

    function _custGalRefresh() {
        if (!_custGalActive()) return;
        var modal = _custGalBuild();
        if (!modal) return;
        var g = window._imgGallery;
        var film = document.getElementById('custGalFilm');
        var rmBtn = document.getElementById('custGalRemove');
        if (!film) return;

        if (!g || !g.images || !g.images.length) {
            film.innerHTML = '';
            rmBtn.classList.add('d-none');
            return;
        }

        var total = g.images.length;
        var cur = g.images[g.idx] || {};

        modal.classList.toggle('cust-gal-disabled-prev', !(total > 1 && g.idx > 0));
        modal.classList.toggle('cust-gal-disabled-next', !(total > 1 && g.idx < total - 1));

        /* Filmstrip — tap any thumbnail to jump straight to it */
        film.innerHTML = '';
        if (total > 1) {
            g.images.forEach(function (item, i) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'cust-gal-thumb' + (i === g.idx ? ' on' : '');
                btn.setAttribute('aria-label', 'View image ' + (i + 1));
                var img = document.createElement('img');
                img.src = item.url;
                img.alt = item.name || '';
                btn.appendChild(img);
                film.appendChild(btn);
            });
        }

        /* Remove only when the preview comes from an attachment upload zone */
        if (rmBtn) {
            rmBtn.classList.toggle('d-none', !_custGalFindAttach(cur.url));
        }
    }

    $(function () {
        if (!document.querySelector('.customers-page')) return;
        if (typeof window._imgGalleryRender !== 'function') return;

        if (_custGalActive()) _custGalBuild();

        /* Wrap the shared gallery renderer so prev/next/keyboard stay in sync */
        var _custOrigRender = window._imgGalleryRender;
        window._imgGalleryRender = function () {
            if (typeof _custOrigRender === 'function') _custOrigRender();
            _custGalRefresh();
        };

        /* Filmstrip click (delegated; thumbs are rebuilt on each render) */
        $(document).on('click', '#custGalFilm .cust-gal-thumb', function () {
            var idx = $(this).parent().children('.cust-gal-thumb').index(this);
            if (window._imgGallery && idx >= 0) {
                window._imgGallery.idx = idx;
                _imgGalleryRender();
            }
        });

        /* Download current image */
        $(document).on('click', '#custGalDownload', function () {
            var g = window._imgGallery;
            if (!g || !g.images || !g.images[g.idx]) return;
            var item = g.images[g.idx];
            var a = document.createElement('a');
            a.href = item.url;
            a.download = item.name || 'image';
            a.target = '_blank';
            a.rel = 'noopener';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        });

        /* Remove current attachment via the existing soft-delete/undo flow */
        $(document).on('click', '#custGalRemove', function () {
            var g = window._imgGallery;
            if (!g || !g.images || !g.images[g.idx]) return;
            var attach = _custGalFindAttach(g.images[g.idx].url);
            if (!attach) return;
            var rm = attach.querySelector('.attach-remove');
            if (!rm) return;
            var modalEl = document.getElementById('imagePreviewModal');
            if (modalEl) bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            rm.click();
        });

        /* Clear gallery UI when modal closes */
        $('#imagePreviewModal').on('hidden.bs.modal', function () {
            var modal = this;
            modal.classList.remove('cust-gal-disabled-prev', 'cust-gal-disabled-next');
            var film = document.getElementById('custGalFilm');
            if (film) film.innerHTML = '';
            var rmBtn = document.getElementById('custGalRemove');
            if (rmBtn) rmBtn.classList.add('d-none');
        });
    });
})(jQuery);
