/**
 * Shared floating pagination for all list pages.
 *
 * Real .apex-pag-sticky paginations remain in normal document flow. This
 * mirrors whichever rendered pagination is active into a fixed bar, shown
 * only while that real pagination is outside the viewport. Clicks on the
 * floating bar are forwarded to the matching control in the real pagination.
 *
 * Customers has its own two-tab implementation (customers/view.php) and is
 * intentionally skipped here.
 */
(function () {
    'use strict';

    if (window.__r2kFloatingPaginationInit) return;
    window.__r2kFloatingPaginationInit = true;

    function boot() {
        if (!document.body) return;
        if (document.querySelector('.customers-page #custFloatingPagination')) return;
        if (document.getElementById('r2kFloatingPagination')) return;

        var host = document.querySelector('.layout-wrapper') || document.body;
        var floatEl = document.createElement('div');
        floatEl.id = 'r2kFloatingPagination';
        floatEl.className = 'r2k-float-pag';
        floatEl.setAttribute('aria-hidden', 'true');

        var innerEl = document.createElement('div');
        innerEl.className = 'r2k-float-pag__inner';
        floatEl.appendChild(innerEl);
        host.appendChild(floatEl);

        var activeEl = null;
        var lastRootEl = null;
        var lastClass = '';
        var lastHtml = '';
        var syncQueued = false;
        var visibilityQueued = false;

        function isRendered(el) {
            if (!el || !el.getClientRects || !el.getClientRects().length) return false;
            if (el.classList && el.classList.contains('r2k-pag-hidden')) return false;
            var cs = window.getComputedStyle ? window.getComputedStyle(el) : null;
            if (cs && (cs.display === 'none' || cs.visibility === 'hidden')) return false;
            return true;
        }

        function hasControls(el) {
            return !!(el.querySelector('.r2k-pag-btn, .page-link, nav a, nav button'));
        }

        function renderedPaginations() {
            var nodes = document.querySelectorAll(
                '.apex-pag-sticky, .apex-pagination-wrap, [class*="Pagination"], [id$="Pagination"]'
            );
            var list = [];
            for (var i = 0; i < nodes.length; i++) {
                var el = nodes[i];
                if (floatEl.contains(el)) continue;
                if (el.closest && el.closest('.modal')) continue;
                if (!isRendered(el) || !hasControls(el)) continue;
                list.push(el);
            }
            return list;
        }

        function isInViewport(el, requireFull) {
            var r = el.getBoundingClientRect();
            var vh = window.innerHeight || document.documentElement.clientHeight || 0;
            var vw = window.innerWidth || document.documentElement.clientWidth || 0;
            if (requireFull) {
                return r.width > 0 && r.height > 0 &&
                    r.top >= 0 && r.left >= 0 &&
                    r.bottom <= vh && r.right <= vw;
            }
            return r.width > 0 && r.height > 0 &&
                r.bottom > 0 && r.top < vh &&
                r.right > 0 && r.left < vw;
        }

        function applyVisibility() {
            visibilityQueued = false;
            var show = false;
            if (activeEl && document.body.contains(activeEl) &&
                isRendered(activeEl) && hasControls(activeEl)) {
                var requireFull = !!(activeEl.classList && activeEl.classList.contains('r2k-pag-full-view'));
                show = !isInViewport(activeEl, requireFull);
            }
            floatEl.classList.toggle('is-visible', show);
            floatEl.setAttribute('aria-hidden', show ? 'false' : 'true');
        }

        function queueVisibility() {
            if (visibilityQueued) return;
            visibilityQueued = true;
            if (window.requestAnimationFrame) {
                window.requestAnimationFrame(applyVisibility);
            } else {
                window.setTimeout(applyVisibility, 16);
            }
        }

        function syncMirror() {
            syncQueued = false;
            var list = renderedPaginations();
            var next = list.length ? list[0] : null;

            if (!next) {
                activeEl = null;
                if (lastHtml !== '') {
                    innerEl.innerHTML = '';
                    lastRootEl = null;
                    lastClass = '';
                    lastHtml = '';
                }
                applyVisibility();
                return;
            }

            activeEl = next;
            var cls = next.className || '';
            var html = next.innerHTML;

            if (next === lastRootEl && cls === lastClass && html === lastHtml) {
                applyVisibility();
                return;
            }

            var clone = next.cloneNode(true);
            clone.removeAttribute('id');
            var withIds = clone.querySelectorAll('[id]');
            for (var i = 0; i < withIds.length; i++) withIds[i].removeAttribute('id');
            clone.classList.add('r2k-float-pag__bar');

            lastRootEl = next;
            lastClass = cls;
            lastHtml = html;

            innerEl.innerHTML = '';
            innerEl.appendChild(clone);
            applyVisibility();
        }

        function queueSync() {
            if (syncQueued) return;
            syncQueued = true;
            if (window.requestAnimationFrame) {
                window.requestAnimationFrame(syncMirror);
            } else {
                window.setTimeout(syncMirror, 16);
            }
        }

        function closestControl(node) {
            while (node && node !== floatEl) {
                if (node.nodeType === 1) {
                    var tag = node.tagName ? node.tagName.toLowerCase() : '';
                    if (tag === 'a' || tag === 'button') return node;
                }
                node = node.parentNode;
            }
            return null;
        }

        function isDisabledControl(el) {
            if (!el) return true;
            if (el.classList && el.classList.contains('disabled')) return true;
            if (el.getAttribute && el.getAttribute('aria-disabled') === 'true') return true;
            var parent = el.parentNode;
            while (parent && parent !== floatEl) {
                if (parent.classList && parent.classList.contains('disabled')) return true;
                parent = parent.parentNode;
            }
            return false;
        }

        floatEl.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            var clicked = closestControl(e.target);
            if (!clicked || !activeEl || isDisabledControl(clicked)) return;

            var mirrorControls = floatEl.querySelectorAll('a, button');
            var index = -1;
            for (var i = 0; i < mirrorControls.length; i++) {
                if (mirrorControls[i] === clicked) { index = i; break; }
            }
            if (index < 0) return;

            var realControls = activeEl.querySelectorAll('a, button');
            var target = realControls[index];
            if (!target || isDisabledControl(target)) return;

            if (typeof target.click === 'function') {
                target.click();
            } else if (window.jQuery) {
                window.jQuery(target).trigger('click');
            }
        });

        function bindMutationObserver() {
            if (!window.MutationObserver) return;
            var target = host;
            var observer = new MutationObserver(function (records) {
                for (var i = 0; i < records.length; i++) {
                    var t = records[i].target;
                    if (t === floatEl || floatEl.contains(t)) continue;
                    if (t && t.nodeType === 3 && t.parentNode && floatEl.contains(t.parentNode)) continue;
                    queueSync();
                    return;
                }
            });
            observer.observe(target, {
                childList: true,
                subtree: true,
                characterData: true,
                attributes: true,
                attributeFilter: ['class', 'style', 'hidden', 'aria-hidden']
            });
        }

        window._r2kSyncFloatingPagination = function () {
            queueSync();
            queueVisibility();
        };

        window.addEventListener('scroll', queueVisibility, { passive: true });
        /* Catch scrolling inside ANY container too (app shells that scroll an
           inner wrapper never fire window scroll; capture sees all of them). */
        document.addEventListener('scroll', queueVisibility, { passive: true, capture: true });
        window.addEventListener('resize', queueSync, { passive: true });
        window.addEventListener('orientationchange', queueSync, { passive: true });
        window.addEventListener('load', queueSync);
        window.addEventListener('pageshow', queueSync);
        document.addEventListener('DOMContentLoaded', queueSync);

        if (window.ResizeObserver) {
            var ro = new ResizeObserver(function () {
                queueVisibility();
            });
            var layoutPage = document.querySelector('.layout-page');
            if (layoutPage) ro.observe(layoutPage);
        }

        bindMutationObserver();
        queueSync();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
