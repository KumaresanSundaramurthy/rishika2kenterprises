/* Notifications bell — badge driven by ping, drawer loaded on demand */
(function () {
    'use strict';

    var _drawerOpen = false;
    var _listLoaded = false;

    /* ── helpers ── */

    /**
     * @param {number} ts - Unix timestamp in seconds (UNIX_TIMESTAMP from MySQL, always UTC)
     * @returns {string} Relative time label
     */
    function _relativeTime(ts) {
        var now  = Date.now();
        var then = Number(ts) * 1000;
        var diff = Math.floor((now - then) / 1000);
        if (diff < 60)             return 'Just now';
        if (diff < 3600)           return Math.floor(diff / 60) + 'm ago';
        if (diff < 86400)          return Math.floor(diff / 3600) + 'h ago';
        if (diff < 86400 * 7)      return Math.floor(diff / 86400) + 'd ago';
        return new Date(iso).toLocaleDateString();
    }

    /**
     * @param {string|null} entityType - Notification entity type
     * @returns {string} Phosphor icon class
     */
    function _iconFor(entityType) {
        var map = {
            password: 'ph ph-lock',
            role:     'ph ph-shield',
            user:     'ph ph-user',
            invoice:  'ph ph-receipt',
            payment:  'ph ph-currency-circle-dollar',
        };
        return map[entityType] || 'ph ph-bell';
    }

    /* ── count badge ── */

    /**
     * @returns {void}
     */
    function _fetchCount() {
        $.ajax({
            url:      global_services_url + 'api/notifications/count',
            method:   'GET',
            dataType: 'json',
            global:   false,
            headers:  { Authorization: 'Bearer ' + JwtToken },
            success: function (res) {
                _applyCount(res.count || 0);
            }
        });
    }

    /**
     * @param {number} n - Unread count
     * @returns {void}
     */
    function _applyCount(n) {
        var $badge = $('#apexNotifCount');
        if (n > 0) {
            $badge.text(n > 99 ? '99+' : n).show();
        } else {
            $badge.hide();
        }
    }

    /* ── list ── */

    /**
     * @returns {void}
     */
    function _fetchList() {
        var $list  = $('#apexNotifList');
        var $empty = $('#apexNotifEmpty');
        $list.find('.apex-notif-item, .apex-notif-footer').remove();
        $empty.hide();

        $.ajax({
            url:      global_services_url + 'api/notifications?limit=10',
            method:   'GET',
            dataType: 'json',
            global:   false,
            headers:  { Authorization: 'Bearer ' + JwtToken },
            success: function (res) {
                var items = res.items || [];
                if (items.length === 0) {
                    $empty.show();
                } else {
                    $.each(items, function (i, item) {
                        $list.append(_buildItem(item));
                    });
                }
                /* Always show "Show all" footer */
                $list.append(
                    '<a href="/app/notifications" class="apex-notif-footer">Show all notifications <i class="ph ph-arrow-right"></i></a>'
                );
                _listLoaded = true;
            }
        });
    }

    /**
     * @param {Object} item - Notification row from API
     * @returns {jQuery} DOM element for the notification item
     */
    function _buildItem(item) {
        var isUnread = Number(item.IsRead) === 0;
        var $item = $('<div>')
            .addClass('apex-notif-item')
            .toggleClass('unread', isUnread)
            .attr('data-uid', item.NotificationUID);

        var iconClass = _iconFor(item.EntityType);
        var readBtn = isUnread
            ? '<button class="apex-notif-read-btn" title="Mark as read" type="button"><i class="ph ph-check-circle"></i></button>'
            : '<span class="apex-notif-read-done"><i class="ph ph-check-circle-fill"></i></span>';

        $item.html(
            '<div class="apex-notif-item-icon"><i class="' + iconClass + '"></i></div>' +
            '<div class="apex-notif-item-body">' +
                '<div class="apex-notif-item-title">' + $('<span>').text(item.Title).html() + '</div>' +
                (item.Body ? '<div class="apex-notif-item-text">' + $('<span>').text(item.Body).html() + '</div>' : '') +
                '<div class="apex-notif-item-time">' + _relativeTime(item.CreatedOn) + '</div>' +
            '</div>' +
            '<div class="apex-notif-item-action">' + readBtn + '</div>'
        );

        if (isUnread) {
            $item.find('.apex-notif-read-btn').on('click', function (e) {
                e.stopPropagation();
                var uid = $item.data('uid');
                /* Visual update immediately — no waiting for API */
                $item.removeClass('unread');
                $(this).closest('.apex-notif-item-action')
                    .html('<span class="apex-notif-read-done"><i class="ph ph-check-circle"></i></span>');
                /* Decrement badge count immediately */
                var current = parseInt($('#apexNotifCount').text(), 10) || 0;
                _applyCount(Math.max(0, current - 1));
                $.ajax({
                    url:      global_services_url + 'api/notifications/' + uid + '/read',
                    method:   'POST',
                    dataType: 'json',
                    global:   false,
                    headers:  { Authorization: 'Bearer ' + JwtToken },
                    success:  function () { _fetchCount(); }
                });
            });
        }

        return $item;
    }

    /* ── drawer toggle ── */

    /**
     * @returns {void}
     */
    function _openDrawer() {
        _drawerOpen = true;
        $('#apexNotifDrawer').show();
        _fetchList();
    }

    /**
     * @returns {void}
     */
    function _closeDrawer() {
        _drawerOpen = false;
        $('#apexNotifDrawer').hide();
        _listLoaded = false;
    }

    /* ── mark all read ── */

    /**
     * @returns {void}
     */
    function _markAllRead() {
        $.ajax({
            url:      global_services_url + 'api/notifications/read-all',
            method:   'POST',
            dataType: 'json',
            global:   false,
            headers:  { Authorization: 'Bearer ' + JwtToken },
            success: function () {
                $('#apexNotifList .apex-notif-item').removeClass('unread')
                    .find('.apex-notif-item-action')
                    .html('<span class="apex-notif-read-done"><i class="ph ph-check-circle"></i></span>');
                _applyCount(0);
            }
        });
    }

    /* ── init ── */

    $(function () {
        /* One eager load so the badge shows before the first ping (which waits 5 s + 30 s) */
        _fetchCount();

        /* Subsequent updates come free from the ping — no separate setInterval needed */
        window.addEventListener('r2k:notif-count', function (e) {
            _applyCount(e.detail.count || 0);
        });

        $('#apexNotifBtn').on('click', function (e) {
            e.stopPropagation();
            if (_drawerOpen) {
                _closeDrawer();
            } else {
                _openDrawer();
            }
        });

        $('#apexNotifMarkAll').on('click', function (e) {
            e.stopPropagation();
            _markAllRead();
        });

        /* Close drawer on outside click */
        $(document).on('click.apexNotif', function (e) {
            if (_drawerOpen && !$(e.target).closest('#apexNotifWrap').length) {
                _closeDrawer();
            }
        });
    });
})();
