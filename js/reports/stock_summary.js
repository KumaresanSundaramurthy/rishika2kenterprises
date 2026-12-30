(function () {
    'use strict';


    /**
     * @param {number} available
     * @param {number} threshold
     * @returns {string}
     */
    function _alertBadge(available, threshold) {
        if (threshold > 0 && available <= 0) {
            return ' <span class="ss-out-badge"><i class="ph ph-x-circle"></i>Out</span>';
        }
        if (threshold > 0 && available <= threshold) {
            return ' <span class="ss-low-badge"><i class="ph ph-warning-circle"></i>Low</span>';
        }
        return '';
    }

    /**
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#ssTableBody');
        var $tfoot  = $('#ssTableFoot');
        var $footer = $('#ssTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="9"><div class="rpt-empty"><i class="ph ph-package"></i><div class="rpt-empty-title">No products found</div><div class="r2k-text-md">No active products in the system</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var html = '';
        var totQty = 0, totValue = 0, alerts = 0;

        rows.forEach(function (r, i) {
            var avail     = parseFloat(r.AvailableQty    || 0);
            var threshold = parseFloat(r.LowStockAlertAt || 0);
            var val       = parseFloat(r.StockValue      || 0);
            var purPrice  = parseFloat(r.PurchasePrice   || 0);
            var selPrice  = parseFloat(r.SellingPrice    || 0);

            totQty   += avail;
            totValue += val;
            if (threshold > 0 && avail <= threshold) { alerts++; }

            var rowCls = (threshold > 0 && avail <= 0) ? 'ss-out-row' : (threshold > 0 && avail <= threshold ? 'ss-low-row' : '');

            html += '<tr class="' + rowCls + '">';
            html += '<td>' + (i + 1) + '</td>';
            html += '<td>' + _esc(r.ItemName) + _alertBadge(avail, threshold) + '</td>';
            html += '<td>' + (r.SKU ? _esc(r.SKU) : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td>' + (r.CategoryName ? '<span class="ss-cat-chip">' + _esc(r.CategoryName) + '</span>' : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td>' + (r.UnitName ? _esc(r.UnitName) : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td class="rpt-col-num ' + (avail <= 0 ? 'rpt-num-red' : (threshold > 0 && avail <= threshold ? 'rpt-num-orange' : 'rpt-num-blue')) + '">' + parseFloat(avail).toFixed(2) + '</td>';
            html += '<td class="rpt-col-num">' + _fmt(purPrice) + '</td>';
            html += '<td class="rpt-col-num">' + _fmt(selPrice) + '</td>';
            html += '<td class="rpt-col-num rpt-num-green">' + _fmt(val) + '</td>';
            html += '</tr>';
        });

        $tbody.html(html);
        $('#ssFtQty').text(parseFloat(totQty).toFixed(2));
        $('#ssFtValue').text(_fmt(totValue));
        $tfoot.removeClass('d-none');
        $('#ssRowCount').text(rows.length + ' product' + (rows.length !== 1 ? 's' : ''));
        $('#ssFooterValue').text(_fmt(totValue));
        $('#ssFooterAlerts').text(alerts);
        $footer.removeClass('d-none');
        _updateStats(rows.length, totQty, totValue, alerts);
    }

    /**
     * @param {number} total
     * @param {number} qty
     * @param {number} value
     * @param {number} alerts
     * @returns {void}
     */
    function _updateStats(total, qty, value, alerts) {
        $('#ssStatTotal').text(total);
        $('#ssStatQty').text(parseFloat(qty).toFixed(2));
        $('#ssStatValue').text(_fmt(value));
        $('#ssStatAlert').text(alerts > 0 ? alerts + ' item' + (alerts !== 1 ? 's' : '') : '—');
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var $tbody = $('#ssTableBody');
        $tbody.html(_rptLoadingRow(9));
        $('#ssTableFoot').addClass('d-none');
        $('#ssTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/reports/getStockSummaryData',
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
        _rptExport(global_services_url + 'api/reports/exportStockSummary', payload, 'stock_summary');
    }

    /**
     * @returns {void}
     */
    function _init() {
        $('#ssRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
}());
