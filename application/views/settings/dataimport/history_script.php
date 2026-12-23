<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script src="<?php echo _assetV('/js/core/col_filter.js'); ?>"></script>
<script>
/* global $, global_services_url, JwtData, showToastNotification, TransColFilter, r2kFormatDateTime */
$(function () {

    var _activeModules = [];   // array of selected module values from filter
    var _allRows       = [];

    /* ── Load history from NestJS ─────────────────────────────────────────── */
    /**
     * @returns {void}
     */
    function _load() {
        $('#diHistTableBody').html(
            '<tr><td colspan="8" class="text-center text-muted py-5">' +
            '<i class="ph ph-spinner-gap di-hist-spinner"></i>' +
            '<div class="mt-2 small">Loading…</div></td></tr>'
        );
        $.ajax({
            url      : global_services_url + 'api/data-import/history',
            method   : 'GET',
            global   : false,
            data     : { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            dataType : 'json',
            success  : function (resp) {
                if (resp.Error || !resp.Data) {
                    _allRows = [];
                } else {
                    _allRows = resp.Data || [];
                }
                _render();
            },
            error : function () {
                showToastNotification('Failed to load import history.', 'error');
                _allRows = [];
                _render();
            },
        });
    }

    /* ── Render filtered rows ─────────────────────────────────────────────── */
    /**
     * @returns {void}
     */
    function _render() {
        var rows = _activeModules.length
            ? $.grep(_allRows, function (r) { return _activeModules.indexOf(r.Module) !== -1; })
            : _allRows;

        if (!rows.length) {
            $('#diHistTableBody').html(
                '<tr><td colspan="8" class="text-center text-muted py-5">' +
                '<i class="ph ph-clock-clockwise" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4;"></i>' +
                'No imports found.</td></tr>'
            );
            return;
        }

        var statusMap = {
            completed  : { cls: 'di-hist-status-ok',   label: 'Completed'  },
            processing : { cls: 'di-hist-status-proc',  label: 'Processing' },
            failed     : { cls: 'di-hist-status-fail',  label: 'Failed'     },
            pending    : { cls: 'di-hist-status-pend',  label: 'Pending'    },
        };

        var html = '';
        $.each(rows, function (i, j) {
            var s   = statusMap[j.Status] || { cls: 'di-hist-status-pend', label: j.Status };
            var mod = j.Module ? (j.Module.charAt(0).toUpperCase() + j.Module.slice(1)) : '—';
            var dt  = r2kFormatDateTime(j.CreatedOn);
            html += '<tr>' +
                '<td class="text-muted small">' + (i + 1) + '</td>' +
                '<td><span class="di-hist-module-badge di-hmod-' + _esc(j.Module) + '">' + _esc(mod) + '</span></td>' +
                '<td class="di-hist-file-cell" title="' + _esc(j.FileName) + '">' + _esc(j.FileName || '—') + '</td>' +
                '<td class="text-center"><span class="di-hc di-hc-ok"><i class="ph ph-check-circle"></i>' + (j.SuccessCount || 0) + '</span></td>' +
                '<td class="text-center"><span class="di-hc di-hc-skip"><i class="ph ph-minus-circle"></i>' + (j.SkippedCount || 0) + '</span></td>' +
                '<td class="text-center"><span class="di-hc di-hc-err"><i class="ph ph-x-circle"></i>' + (j.ErrorCount || 0) + '</span></td>' +
                '<td><span class="di-hist-status ' + s.cls + '">' + _esc(s.label) + '</span></td>' +
                '<td>' +
                    '<div class="r2k-col-date">' + dt.formatted + '</div>' +
                    (dt.ago ? '<div class="r2k-col-date-ago">' + dt.ago + '</div>' : '') +
                    '<div class="text-muted r2k-col-date-by">by ' + _esc(j.ImportedBy || '—') + '</div>' +
                '</td>' +
                '</tr>';
        });
        $('#diHistTableBody').html(html);
    }

    /* ── Module filter (TransColFilter dropdown) ─────────────────────────── */
    var moduleFilter = new TransColFilter({
        boxId     : 'diHistModuleFilterBox',
        triggerId : 'diHistModuleFilterBtn',
        filterKey : 'Module',
        onApply   : function () {
            _activeModules = moduleFilter.getState().Module || [];
            _render();
        },
    });

    $('#diHistRefreshBtn').on('click', _load);

    /* ── Helpers ──────────────────────────────────────────────────────────── */
    /**
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) {
        return $('<div>').text(str).html();
    }


    _load();
});
</script>
