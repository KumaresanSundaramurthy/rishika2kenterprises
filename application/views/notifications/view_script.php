<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
(function () {
    'use strict';

    var _isSuperAdmin = (typeof JwtData !== 'undefined') && JwtData.User.RoleName === 'Super Admin';

    /* UserUID → FullName lookup (populated from OrgUsers passed by PHP) */
    var _userMap = <?php echo !empty($OrgUsers) ? json_encode(
        array_column(array_map(fn($u) => ['uid' => (int)$u->UserUID, 'name' => $u->FullName ?? ''], $OrgUsers), 'name', 'uid')
    ) : '{}'; ?>;

    /**
     * @param {number} userUID
     * @returns {string}
     */
    function _userName(userUID) {
        return _userMap[userUID] || ('User #' + userUID);
    }

    /**
     * @param {number} ts - Unix timestamp (seconds)
     * @returns {string} Relative time
     */
    function relativeTime(ts) {
        var now  = Date.now();
        var then = Number(ts) * 1000;
        var diff = Math.floor((now - then) / 1000);
        if (diff < 60)         return 'Just now';
        if (diff < 3600)       return Math.floor(diff / 60) + 'm ago';
        if (diff < 86400)      return Math.floor(diff / 3600) + 'h ago';
        if (diff < 86400 * 7)  return Math.floor(diff / 86400) + 'd ago';
        return new Date(then).toLocaleDateString();
    }

    /**
     * @param {string|null} entityType
     * @returns {string}
     */
    function iconFor(entityType) {
        var map = { password: 'ph ph-lock', role: 'ph ph-shield', user: 'ph ph-user', invoice: 'ph ph-receipt', payment: 'ph ph-currency-circle-dollar' };
        return map[entityType] || 'ph ph-bell';
    }

    /**
     * @param {Object} item
     * @returns {jQuery}
     */
    function buildRow(item) {
        var isUnread = Number(item.IsRead) === 0;
        var $row = $('<div>').addClass('notif-page-item').toggleClass('unread', isUnread).attr('data-uid', item.NotificationUID);

        var readAction = isUnread
            ? '<button class="notif-page-read-btn" title="Mark as read" type="button"><i class="ph ph-check-circle"></i></button>'
            : '<span class="notif-page-read-done"><i class="ph ph-check-circle-fill"></i></span>';

        /* For Super Admin show which user this notification belongs to */
        var userBadge = (_isSuperAdmin && item.UserUID)
            ? '<span class="notif-page-user-badge"><i class="ph ph-user-circle"></i> ' + $('<span>').text(_userName(item.UserUID)).html() + '</span>'
            : '';

        $row.html(
            '<div class="notif-page-icon"><i class="' + iconFor(item.EntityType) + '"></i></div>' +
            '<div class="notif-page-body">' +
                '<div class="notif-page-title">' + $('<span>').text(item.Title).html() + '</div>' +
                (item.Body ? '<div class="notif-page-text">' + $('<span>').text(item.Body).html() + '</div>' : '') +
                '<div class="notif-page-time">' + relativeTime(item.CreatedOn) + userBadge + '</div>' +
            '</div>' +
            '<div class="notif-page-action">' + readAction + '</div>'
        );

        if (isUnread) {
            $row.find('.notif-page-read-btn').on('click', function (e) {
                e.stopPropagation();
                var uid = $row.data('uid');
                $row.removeClass('unread');
                $(this).closest('.notif-page-action').html('<span class="notif-page-read-done"><i class="ph ph-check-circle-fill"></i></span>');
                $.ajax({
                    url:      global_services_url + 'api/notifications/' + uid + '/read',
                    method:   'POST',
                    dataType: 'json',
                    global:   false,
                    headers:  { Authorization: 'Bearer ' + JwtToken },
                    success:  function () {
                        var c = parseInt($('#apexNotifCount').text(), 10) || 0;
                        var nc = Math.max(0, c - 1);
                        if (nc > 0) { $('#apexNotifCount').text(nc > 99 ? '99+' : nc).show(); }
                        else        { $('#apexNotifCount').hide(); }
                    }
                });
            });
        }

        return $row;
    }

    /**
     * @param {number|string} userId - 0 or '' = all users (Super Admin only)
     * @returns {void}
     */
    function loadNotifications(userId) {
        $('#notifPageList').empty();
        $('#notifPageEmpty').hide();
        $('#notifPageLoading').show();
        $('#notifPageTotal').hide();

        var url = global_services_url + 'api/notifications?limit=200';
        if (_isSuperAdmin && userId) url += '&userId=' + parseInt(userId, 10);

        $.ajax({
            url:      url,
            method:   'GET',
            dataType: 'json',
            global:   false,
            headers:  { Authorization: 'Bearer ' + JwtToken },
            success: function (res) {
                $('#notifPageLoading').hide();
                var items = res.items || [];
                if (items.length === 0) {
                    $('#notifPageEmpty').show();
                    return;
                }
                $('#notifPageTotal').text(items.length).show();
                $.each(items, function (i, item) {
                    $('#notifPageList').append(buildRow(item));
                });
            }
        });
    }

    $(function () {
        loadNotifications('');

        /* Super Admin user filter */
        $('#notifUserFilter').on('change', function () {
            loadNotifications($(this).val());
        });

        $('#notifPageMarkAll').on('click', function () {
            var userId = _isSuperAdmin ? ($('#notifUserFilter').val() || '') : '';
            var url    = global_services_url + 'api/notifications/read-all';
            /* mark-all scoped to currently filtered user if a filter is active */
            if (_isSuperAdmin && userId) url += '?userId=' + parseInt(userId, 10);
            $.ajax({
                url:      url,
                method:   'POST',
                dataType: 'json',
                global:   false,
                headers:  { Authorization: 'Bearer ' + JwtToken },
                success: function () {
                    $('.notif-page-item').removeClass('unread')
                        .find('.notif-page-action')
                        .html('<span class="notif-page-read-done"><i class="ph ph-check-circle-fill"></i></span>');
                    if (!_isSuperAdmin || !userId) $('#apexNotifCount').hide();
                }
            });
        });
    });
})();
</script>
