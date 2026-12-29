(function () {
    'use strict';


    /**
     * @param {number} available
     * @param {number} threshold
     * @returns {string}
     */
    function _severityBadge(available, threshold) {
        if (available <= 0) {
            return '<span class="ls-severity-badge ls-sev-out"><i class="ph ph-x-circle"></i>Out of Stock</span>';
        }
        if (available <= threshold * 0.5) {
            return '<span class="ls-severity-badge ls-sev-critical"><i class="ph ph-warning"></i>Critical</span>';
        }
        return '<span class="ls-severity-badge ls-sev-low"><i class="ph ph-clock"></i>Low</span>';
    }

    /**
     * @param {number} available
     * @param {number} threshold
     * @returns {string}
     */
    function _stockBar(available, threshold) {
        var pct     = threshold > 0 ? Math.min(100, Math.round((available / threshold) * 100)) : 0;
        var fillCls = available <= 0 ? 'ls-bar-zero' : (available <= threshold * 0.5 ? 'ls-bar-low' : 'ls-bar-ok');
        return '<div class="ls-bar-wrap"><div class="ls-bar-bg"><div class="ls-bar-fill ' + fillCls + '" style="width:' + pct + '%"></div></div><span class="r2k-text-sm" style="color:#64748b;white-space:nowrap">' + pct + '%</span></div>';
    }

    /**
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#lsTableBody');
        var $footer = $('#lsTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="9"><div class="rpt-empty"><i class="ph ph-check-circle" style="color:#16a34a"></i><div class="rpt-empty-title">All products are well stocked</div><div class="r2k-text-82">No items below their minimum threshold</div></div></td></tr>');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var html = '';
        var totOut = 0, totCritical = 0, totLow = 0;

        rows.forEach(function (r, i) {
            var avail     = parseFloat(r.AvailableQty    || 0);
            var threshold = parseFloat(r.LowStockAlertAt || 0);
            var shortfall = parseFloat(r.ShortfallQty    || 0);

            if (avail <= 0) { totOut++; }
            else if (avail <= threshold * 0.5) { totCritical++; }
            else { totLow++; }

            html += '<tr>';
            html += '<td>' + (i + 1) + '</td>';
            html += '<td>' + _esc(r.ItemName) + '</td>';
            html += '<td>' + (r.SKU ? _esc(r.SKU) : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td>' + (r.CategoryName ? _esc(r.CategoryName) : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td>' + _severityBadge(avail, threshold) + '</td>';
            html += '<td class="rpt-col-num ' + (avail <= 0 ? 'rpt-num-red' : 'rpt-num-orange') + '">' + parseFloat(avail).toFixed(2) + (r.UnitName ? ' ' + _esc(r.UnitName) : '') + '</td>';
            html += '<td class="rpt-col-num">' + parseFloat(threshold).toFixed(2) + (r.UnitName ? ' ' + _esc(r.UnitName) : '') + '</td>';
            html += '<td class="rpt-col-num rpt-num-red">' + parseFloat(shortfall > 0 ? shortfall : 0).toFixed(2) + '</td>';
            html += '<td>' + _stockBar(avail, threshold) + '</td>';
            html += '</tr>';
        });

        $tbody.html(html);
        $('#lsRowCount').text(rows.length + ' product' + (rows.length !== 1 ? 's' : ''));
        $('#lsFooterTotal').text(rows.length);
        $footer.removeClass('d-none');
        _updateStats(rows.length, totOut, totCritical, totLow);
    }

    /**
     * @param {number} total
     * @param {number} out
     * @param {number} critical
     * @param {number} low
     * @returns {void}
     */
    function _updateStats(total, out, critical, low) {
        $('#lsStatTotal').text(total);
        $('#lsStatOut').text(out);
        $('#lsStatCritical').text(critical);
        $('#lsStatLow').text(low);
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var $tbody = $('#lsTableBody');
        $tbody.html(_rptLoadingRow(9));
        $('#lsTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/reports/getLowStockAlertData',
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            type    : 'GET',
            dataType: 'json',
            headers : { Authorization: 'Bearer ' + JwtToken },
            success : function (res) {
                if (!res || res.Error) {
                    $tbody.html(_rptErrorRow(9, (res && res.Message) ? res.Message : null));
                    return;
                }
                _render(res.rows || []);
            },
            error   : function () {
                $tbody.html(_rptErrorRow(9, 'Network error. Please try again.'));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /**
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), Type: type };
        _rptExport(global_services_url + 'api/reports/exportLowStockAlert', payload, 'low_stock_alert');
    }

    /**
     * @returns {void}
     */
    function _init() {
        $('#lsRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
}());
