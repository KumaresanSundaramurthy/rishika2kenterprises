<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => $PageTitle       ?? 'Activity Log',
                    'pageDescription' => $PageDescription ?? '',
                ]); ?>

                <div class="container-xxl flex-grow-1">

                    <style>
                        .al-sticky-col {
                            position: sticky;
                            right: 0;
                            z-index: 2;
                            background: var(--bs-body-bg, #fff);
                            box-shadow: -2px 0 6px rgba(0,0,0,.06);
                            width: 56px;
                            text-align: center;
                        }
                        [data-bs-theme="dark"] .al-sticky-col,
                        :root[data-theme="dark"] .al-sticky-col { background: var(--bs-body-bg, #1e293b); }
                        thead .al-sticky-col { z-index: 3; }
                    </style>

                    <div class="card">

                        <!-- Filter Row -->
                        <div class="apex-filter-row">
                            <div class="r2k-search-wrap">
                                <i class="ph ph-magnifying-glass r2k-si"></i>
                                <input type="text" id="alSearch" placeholder="Search user, action, ref...">
                            </div>

                            <!-- Module filter — populated via JS after services response -->
                            <select id="alModuleFilter" class="form-select form-select-sm d-none" style="max-width:160px;">
                                <option value="">All Modules</option>
                            </select>

                            <!-- User filter — populated via JS after services response -->
                            <select id="alUserFilter" class="form-select form-select-sm d-none" style="max-width:160px;">
                                <option value="">All Users</option>
                            </select>

                            <?php $this->load->view('common/transactions/date_filter_btn'); ?>

                            <div class="apex-filter-spacer"></div>
                            <a href="javascript:void(0);" class="apex-icon-btn pageRefresh" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
                            <?php $this->load->view('common/partials/export_btn'); ?>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="alTable" style="min-width:1600px;">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:120px;">Date / Time</th>
                                        <th style="width:180px;">User</th>
                                        <th style="width:130px;">Module</th>
                                        <th style="width:200px;">Action</th>
                                        <th style="width:160px;">Reference</th>
                                        <th style="min-width:200px;">Summary</th>
                                        <th style="width:130px;">Category</th>
                                        <th style="width:100px;">Result</th>
                                        <th style="width:100px;">Type</th>
                                        <th style="width:130px;">IP Address</th>
                                        <th style="width:100px;">Device</th>
                                        <th class="al-sticky-col"></th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="alTableBody">
                                    <tr><td colspan="12" class="text-center py-4"><span class="spinner-border spinner-border-sm text-primary"></span></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="row mx-0 px-3 mt-1 justify-content-between align-items-center apex-pag-sticky r2k-pag-hidden" id="alPagination">
                        </div>

                    </div><!-- /card -->

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- Details Modal -->
<div class="modal fade" id="alDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="modal-doc-icon" style="background:#ede9fe;">
                        <i class="ph ph-code modal-doc-icon-inner" style="color:#7c3aed;"></i>
                    </div>
                    <h6 class="modal-title mb-0">Action Details</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="alDetailsBody">
                <pre style="font-size:var(--r2k-text-md);background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;padding:12px;overflow-x:auto;max-height:480px;"></pre>
            </div>
        </div>
    </div>
</div>

<!-- Entity History Panel (reusable — opened programmatically) -->
<div id="alHistoryPanel" style="display:none;position:fixed;z-index:1055;min-width:320px;max-width:420px;background:#fff;border:1px solid #e2e8f0;border-radius:10px;box-shadow:0 8px 32px rgba(0,0,0,.14);overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-bottom:1px solid #f1f5f9;background:#fafafa;">
        <div style="font-size:.83rem;font-weight:700;color:#1e293b;" id="alHistoryPanelTitle">History</div>
        <button type="button" id="alHistoryPanelClose" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1.1rem;padding:0;line-height:1;"><i class="ph ph-x"></i></button>
    </div>
    <div style="max-height:360px;overflow-y:auto;padding:10px 14px;" id="alHistoryPanelBody">
        <div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>
    </div>
</div>

<?php $this->load->view('common/transactions/footer'); ?>

<script>
(function () {
    'use strict';

    var Filter   = {};
    var PageNo   = 1;
    var RowLimit = parseInt((JwtData && JwtData.GenSettings && JwtData.GenSettings.RowLimit) || 25, 10);

    /* Date range from saved preference (PHP), falling back to current FY */
    Filter.DateFrom = '<?php echo addslashes($SavedDateFrom ?? ''); ?>';
    Filter.DateTo   = '<?php echo addslashes($SavedDateTo   ?? ''); ?>';
    (function () {
        if (!Filter.DateFrom || !Filter.DateTo) {
            var now    = new Date();
            var yr     = now.getFullYear();
            var month  = now.getMonth() + 1;
            var fyYear = month >= 4 ? yr : yr - 1;
            Filter.DateFrom = Filter.DateFrom || (fyYear + '-04-01');
            Filter.DateTo   = Filter.DateTo   || now.toISOString().slice(0, 10);
        }
    })();

    // ── HTML helpers ─────────────────────────────────────────────────────────

    /**
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) {
        return $('<span>').text(str == null ? '' : String(str)).html();
    }

    /**
     * @param {number} total
     * @param {number} page
     * @param {number} limit
     * @returns {string}
     */
    function _buildPagination(total, page, limit) {
        var totalPages = Math.ceil(total / limit);
        if (totalPages <= 1) return '';
        var html = '<div class="col-auto text-muted small">Showing ' + ((page - 1) * limit + 1) + '–' + Math.min(page * limit, total) + ' of ' + total + '</div>';
        html += '<nav class="col-auto"><ul class="pagination pagination-sm mb-0 gap-1">';
        html += '<li class="page-item' + (page <= 1 ? ' disabled' : '') + '">';
        html += '<a class="page-link" href="#" data-page="' + (page - 1) + '">&laquo;</a></li>';
        var start = Math.max(1, page - 2);
        var end   = Math.min(totalPages, start + 4);
        start = Math.max(1, end - 4);
        for (var i = start; i <= end; i++) {
            html += '<li class="page-item' + (i === page ? ' active' : '') + '">';
            html += '<a class="page-link" href="#" data-page="' + i + '">' + i + '</a></li>';
        }
        html += '<li class="page-item' + (page >= totalPages ? ' disabled' : '') + '">';
        html += '<a class="page-link" href="#" data-page="' + (page + 1) + '">&raquo;</a></li>';
        html += '</ul></nav>';
        return html;
    }

    /**
     * @param {Array} logs
     * @returns {string}
     */
    function _renderActivityLogRows(logs) {
        if (!logs || !logs.length) {
            return '<tr><td colspan="12" class="text-center py-4 text-muted">No activity records found.</td></tr>';
        }
        var html = '';
        $.each(logs, function (i, log) {
            var createdOn = '';
            var createdAt = '';
            if (log.CreatedOn) {
                var d = new Date(log.CreatedOn.replace(' ', 'T'));
                createdOn = d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
                createdAt = d.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' });
            }
            var actionLower = (log.Action || '').toLowerCase();
            var badgeStyle;
            if (actionLower.indexOf('delete') !== -1 || actionLower.indexOf('cancel') !== -1) {
                badgeStyle = 'background:#fee2e2;color:#dc2626;';
            } else if (actionLower.indexOf('create') !== -1 || actionLower.indexOf('add') !== -1) {
                badgeStyle = 'background:#dcfce7;color:#16a34a;';
            } else if (actionLower.indexOf('update') !== -1 || actionLower.indexOf('edit') !== -1 || actionLower.indexOf('save') !== -1) {
                badgeStyle = 'background:#dbeafe;color:#2563eb;';
            } else if (actionLower.indexOf('convert') !== -1 || actionLower.indexOf('duplicate') !== -1) {
                badgeStyle = 'background:#fef9c3;color:#854d0e;';
            } else {
                badgeStyle = 'background:#f1f5f9;color:#475569;';
            }
            var result      = log.Result || '';
            var resultStyle = result === 'FAILED'
                ? 'background:#fee2e2;color:#dc2626;'
                : 'background:#dcfce7;color:#16a34a;';
            var summary = log.Summary || '';
            var summaryDisplay = summary.length > 60 ? summary.slice(0, 58) + '…' : summary;

            html += '<tr>';
            html += '<td style="white-space:nowrap;">';
            html += '<div style="font-size:.82rem;font-weight:600;color:#1e293b;">' + _esc(createdOn) + '</div>';
            if (createdAt) html += '<div style="font-size:.72rem;color:#94a3b8;">' + _esc(createdAt) + '</div>';
            html += '</td>';

            html += '<td><div style="font-size:.83rem;font-weight:600;color:#374151;">' + _esc(log.UserName || '—') + '</div></td>';

            html += '<td><span style="font-size:.76rem;font-weight:600;padding:2px 8px;border-radius:20px;' + badgeStyle + '">';
            html += _esc(log.Module || log.EntityType || '—') + '</span></td>';

            html += '<td><span style="font-size:.75rem;font-family:monospace;background:#f8fafc;border:1px solid #e2e8f0;padding:2px 6px;border-radius:4px;color:#475569;">';
            html += _esc(log.Action || '—') + '</span></td>';

            html += '<td style="font-size:.82rem;color:#374151;">' + _esc(log.EntityRef || '—') + '</td>';

            html += '<td style="font-size:.8rem;color:#64748b;min-width:200px;">';
            if (summary) html += '<span title="' + _esc(summary) + '">' + _esc(summaryDisplay) + '</span>';
            html += '</td>';

            html += '<td style="font-size:.78rem;color:#475569;white-space:nowrap;">' + _esc(log.AuditCategory || '—') + '</td>';

            html += '<td style="white-space:nowrap;">';
            if (result) {
                html += '<span style="font-size:.72rem;font-weight:600;padding:2px 7px;border-radius:20px;' + resultStyle + '">' + _esc(result) + '</span>';
            } else {
                html += '—';
            }
            html += '</td>';

            html += '<td style="font-size:.78rem;color:#475569;white-space:nowrap;">' + _esc(log.Source || '—') + '</td>';
            html += '<td style="font-size:.78rem;color:#475569;white-space:nowrap;font-family:monospace;">' + _esc(log.IPAddress || '—') + '</td>';
            html += '<td style="font-size:.78rem;color:#475569;white-space:nowrap;">' + _esc(log.DeviceType || '—') + '</td>';

            html += '<td class="al-sticky-col" style="text-align:center;">';
            if (log.Details) {
                html += '<button type="button" class="btn btn-sm btn-link p-0 alDetailsBtn"';
                html += ' data-uid="' + parseInt(log.AuditUID, 10) + '"';
                html += ' data-details=\'' + _esc(typeof log.Details === 'string' ? log.Details : JSON.stringify(log.Details)) + '\'';
                html += ' title="View details"><i class="ph ph-code" style="font-size:1rem;color:#7c3aed;"></i></button>';
            }
            html += '</td>';
            html += '</tr>';
        });
        return html;
    }

    /**
     * @param {Array} modules
     * @returns {void}
     */
    function _populateModuleSelect(modules) {
        if (!modules || !modules.length) return;
        var $sel = $('#alModuleFilter');
        var current = $sel.val();
        $sel.find('option:not(:first)').remove();
        $.each(modules, function (i, mod) {
            $sel.append($('<option>').val(_esc(mod)).text(mod));
        });
        if (current) $sel.val(current);
        $sel.removeClass('d-none');
    }

    /**
     * @param {Array} users
     * @returns {void}
     */
    function _populateUserSelect(users) {
        if (!users || users.length <= 1) return;
        var $sel = $('#alUserFilter');
        var current = $sel.val();
        $sel.find('option:not(:first)').remove();
        $.each(users, function (i, u) {
            $sel.append($('<option>').val(u.UserUID).text(u.UserName || ''));
        });
        if (current) $sel.val(current);
        $sel.removeClass('d-none');
    }

    var _dropdownsLoaded = false;

    // ── Fetch list ───────────────────────────────────────────────────────────

    /**
     * @returns {void}
     */
    function getActivityLog() {
        ajaxLoading(0);
        $('#alTableBody').html('<tr><td colspan="12" class="text-center py-4"><span class="spinner-border spinner-border-sm text-primary"></span></td></tr>');
        $('#alPagination').addClass('r2k-pag-hidden').empty();
        var params = {
            RowLimit: RowLimit,
            PageNo:   PageNo,
            Filter:   JSON.stringify(Filter),
            orgId:    parseInt(JwtData.Org.OrgUID, 10),
            userId:   parseInt(JwtData.User.UserUID, 10)
        };
        $.ajax({
            url:     global_services_url + 'api/activitylog/getPageDetails',
            method:  'GET',
            cache:   false,
            headers: { Authorization: 'Bearer ' + JwtToken },
            data:    params,
            success: function (resp) {
                ajaxLoading(1);
                if (resp.Error) { showToastNotification(resp.Message || 'Failed to load.', 'error'); return; }
                $('#alTableBody').html(_renderActivityLogRows(resp.Data || resp.Logs || []));
                var pagHtml = _buildPagination(parseInt(resp.TotalCount) || 0, PageNo, RowLimit);
                $('#alPagination').html(pagHtml).toggleClass('r2k-pag-hidden', !pagHtml);
                if (!_dropdownsLoaded) {
                    _populateModuleSelect(resp.Modules);
                    _populateUserSelect(resp.OrgUsers);
                    _dropdownsLoaded = true;
                }
                initTooltips();
            },
            error: function () {
                ajaxLoading(1);
                showToastNotification('Failed to load activity log.', 'error');
            }
        });
    }

    // ── Date filter (shared date_filter_btn component) ───────────────────────

    $(document).on('click', '.date-option', function () {
        var range = $(this).data('range') || '';
        if (range === 'custom') return;
        var dates = getDateRange(range);
        Filter.DateFrom = dates.from;
        Filter.DateTo   = dates.to;
        var lbl = $.trim($(this).clone().children('.df-date-preview').remove().end().text());
        if (lbl) $('#dateFilterLabel').text(lbl);
        $('.date-option').removeClass('active');
        $(this).addClass('active');
        PageNo = 1; getActivityLog();
    });

    // ── Search ───────────────────────────────────────────────────────────────

    $('#alSearch').on('input', debounce(function () {
        var val = $.trim($(this).val());
        if (val) Filter.Search = val; else delete Filter.Search;
        PageNo = 1; getActivityLog();
    }, 1200));

    // ── Module filter ────────────────────────────────────────────────────────

    $('#alModuleFilter').on('change', function () {
        var val = $(this).val();
        if (val) Filter.Module = val; else delete Filter.Module;
        PageNo = 1; getActivityLog();
    });

    // ── User filter ──────────────────────────────────────────────────────────

    $('#alUserFilter').on('change', function () {
        var val = $(this).val();
        if (val) Filter.UserUID = val; else delete Filter.UserUID;
        PageNo = 1; getActivityLog();
    });

    // ── Refresh ──────────────────────────────────────────────────────────────

    $(document).on('click', '.pageRefresh', function (e) {
        e.preventDefault(); PageNo = 1; getActivityLog();
    });

    // ── Pagination ───────────────────────────────────────────────────────────

    $(document).on('click', '#alPagination .r2k-pag-btn:not(.disabled):not(.active)', function (e) {
        e.preventDefault();
        var pg = parseInt($(this).data('page'), 10);
        if (pg && pg !== PageNo) { PageNo = pg; getActivityLog(); }
    });

    // ── Details modal ────────────────────────────────────────────────────────

    $(document).on('click', '.alDetailsBtn', function () {
        var raw = $(this).data('details') || '';
        var pretty = '';
        try {
            var obj = typeof raw === 'string' ? JSON.parse(raw) : raw;
            pretty = JSON.stringify(obj, null, 2);
        } catch (e) {
            pretty = raw;
        }
        $('#alDetailsBody pre').text(pretty);
        new bootstrap.Modal(document.getElementById('alDetailsModal')).show();
    });

    // ── Entity history panel ──────────────────────────────────────────────────

    var _historyPanel     = document.getElementById('alHistoryPanel');
    var _historyPanelOpen = null;

    /**
     * @param {string} entityType
     * @param {number} entityUID
     * @param {string} label
     * @param {Element} triggerEl
     * @returns {void}
     */
    window.alOpenHistory = function (entityType, entityUID, label, triggerEl) {
        if (_historyPanelOpen && _historyPanelOpen[0] === entityType && _historyPanelOpen[1] === entityUID && $(_historyPanel).is(':visible')) {
            $(_historyPanel).hide(); _historyPanelOpen = null; return;
        }
        _historyPanelOpen = [entityType, entityUID];
        $('#alHistoryPanelTitle').text((label || entityType) + ' History');
        $('#alHistoryPanelBody').html('<div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>');

        var $panel = $(_historyPanel);
        if (triggerEl) {
            var rect = triggerEl.getBoundingClientRect();
            var pw   = 380;
            var left = rect.left;
            var top  = rect.bottom + 6;
            if (left + pw + 16 > window.innerWidth) left = window.innerWidth - pw - 16;
            $panel.css({ top: top + window.scrollY, left: left });
        }
        $panel.show();

        $.ajax({
            url:     global_services_url + 'api/activitylog/getEntityHistory',
            method:  'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data:    {
                EntityType: entityType,
                EntityUID:  entityUID,
                orgId:      parseInt(JwtData.Org.OrgUID, 10),
                userId:     parseInt(JwtData.User.UserUID, 10)
            },
            success: function (resp) {
                if (resp.Error || !resp.History || !resp.History.length) {
                    $('#alHistoryPanelBody').html('<p class="text-muted mb-0" style="font-size:var(--r2k-text-md);">No history found.</p>');
                    return;
                }
                var html = '';
                resp.History.forEach(function (h, i) {
                    if (i > 0) html += '<hr style="margin:8px 0;border-color:#f1f5f9;">';
                    var ts = h.CreatedOn ? new Date(h.CreatedOn.replace(' ', 'T')) : null;
                    var dateStr = ts ? ts.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) + ' ' + ts.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit' }) : '';
                    var actionLower = (h.Action || '').toLowerCase();
                    var dotClr = '#7c3aed';
                    if (actionLower.indexOf('delete') !== -1 || actionLower.indexOf('cancel') !== -1) dotClr = '#dc2626';
                    else if (actionLower.indexOf('create') !== -1 || actionLower.indexOf('add') !== -1) dotClr = '#16a34a';
                    else if (actionLower.indexOf('update') !== -1 || actionLower.indexOf('save') !== -1) dotClr = '#2563eb';

                    html += '<div class="d-flex gap-2">';
                    html += '<div style="margin-top:3px;flex-shrink:0;width:8px;height:8px;border-radius:50%;background:' + dotClr + ';"></div>';
                    html += '<div style="min-width:0;flex:1;">';
                    html += '<div style="font-size:var(--r2k-text-78);font-weight:600;color:#374151;">' + _esc(h.Action || '') + '</div>';
                    if (h.Summary) html += '<div style="font-size:.74rem;color:#64748b;margin-top:1px;">' + _esc(h.Summary) + '</div>';
                    html += '<div style="font-size:var(--r2k-text-70);color:#94a3b8;margin-top:2px;">';
                    if (h.UserName) html += _esc(h.UserName) + ' &middot; ';
                    if (dateStr)    html += _esc(dateStr);
                    html += '</div>';
                    html += '</div></div>';
                });
                $('#alHistoryPanelBody').html(html);
            },
            error: function () {
                $('#alHistoryPanelBody').html('<p class="text-danger mb-0" style="font-size:var(--r2k-text-md);">Failed to load history.</p>');
            }
        });
    };

    $('#alHistoryPanelClose').on('click', function () { $(_historyPanel).hide(); _historyPanelOpen = null; });
    $(document).on('click', function (e) {
        if ($(_historyPanel).is(':visible') && !$(e.target).closest('#alHistoryPanel, .alHistoryBtn').length) {
            $(_historyPanel).hide(); _historyPanelOpen = null;
        }
    });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { $(_historyPanel).hide(); _historyPanelOpen = null; } });

    // ── Export ───────────────────────────────────────────────────────────────
    initExport({
        moduleUID: 700,
        getFilters: function () { return Filter; }
    });

    // ── Init ─────────────────────────────────────────────────────────────────
    getActivityLog();

})();
</script>
