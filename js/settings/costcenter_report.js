/**
 * Cost Center Report
 * Shows Income, Expenditure and Net P&L per cost center for a date range.
 */

(function () {
    'use strict';

    var _from   = _ccrInitFrom;
    var _to     = _ccrInitTo;
    var _rows   = [];
    var _fpFrom = null;
    var _fpTo   = null;

    var _cur = (typeof genSettings !== 'undefined' && genSettings.CurrenySymbol) ? genSettings.CurrenySymbol : '₹';
    var _dec = (typeof genSettings !== 'undefined' && genSettings.DecimalPlaces)  ? parseInt(genSettings.DecimalPlaces, 10) : 2;

    /**
     * @param {number} n
     * @returns {string}
     */
    function _fmt(n) {
        return _cur + ' ' + parseFloat(n || 0).toLocaleString('en-IN', {
            minimumFractionDigits : _dec,
            maximumFractionDigits : _dec,
        });
    }

    /**
     * Render the table body from the row array.
     *
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#ccrTableBody');
        var $tfoot  = $('#ccrTableFoot');
        var $footer = $('#ccrTblFooter');

        if (!rows.length) {
            $tbody.html('<tr><td colspan="6"><div class="cc-empty"><i class="ph ph-buildings"></i>'
                + '<div style="font-size:var(--r2k-text-90);font-weight:600;color:#64748b;margin-bottom:4px;">No transactions found</div>'
                + '<div style="font-size:var(--r2k-text-82);">No cost centers have activity in this period.</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var totIncome = 0, totExpend = 0, totNet = 0;
        rows.forEach(function (r) {
            totIncome += parseFloat(r.Income)      || 0;
            totExpend += parseFloat(r.Expenditure) || 0;
            totNet    += parseFloat(r.Net)         || 0;
        });

        var html = '';
        rows.forEach(function (r, i) {
            var inc    = parseFloat(r.Income)      || 0;
            var exp    = parseFloat(r.Expenditure) || 0;
            var net    = parseFloat(r.Net)         || 0;
            var pct    = totIncome > 0 ? ((net / totIncome) * 100).toFixed(1) : '—';
            var netCls = net >= 0 ? 'cc-net-pos' : 'cc-net-neg';
            var nameCls = r.CostCenterUID === null ? ' cc-unassigned' : '';

            html += '<tr>'
                + '<td style="color:#94a3b8;font-size:var(--r2k-text-80)">' + (i + 1) + '</td>'
                + '<td class="fw-semibold' + nameCls + '">' + (r.Name || '—') + '</td>'
                + '<td class="num">' + _fmt(inc) + '</td>'
                + '<td class="num">' + _fmt(exp) + '</td>'
                + '<td class="num ' + netCls + '">' + _fmt(net) + '</td>'
                + '<td class="num">' + (pct === '—' ? '—' : pct + '%') + '</td>'
                + '</tr>';
        });

        $tbody.html(html);

        var footNetCls = totNet >= 0 ? 'cc-net-pos' : 'cc-net-neg';
        $('#ccrFtIncome').text(_fmt(totIncome));
        $('#ccrFtExpend').text(_fmt(totExpend));
        $('#ccrFtNet').html('<span class="' + footNetCls + '">' + _fmt(totNet) + '</span>');

        var named = rows.filter(function (r) { return r.CostCenterUID !== null; }).length;
        var n = named + (rows.length > named ? 1 : 0);
        $('#ccrFooterNote').text(n + ' cost center' + (n !== 1 ? 's' : ''));

        $tfoot.removeClass('d-none');
        $footer.removeClass('d-none');

        _updateStats(totIncome, totExpend, totNet, rows.length);
        history.replaceState(null, '', '?from=' + _from + '&to=' + _to);
    }

    /**
     * @param {number} income
     * @param {number} expend
     * @param {number} net
     * @param {number} count
     * @returns {void}
     */
    function _updateStats(income, expend, net, count) {
        $('#ccrStatIncome').text(_fmt(income));
        $('#ccrStatExpend').text(_fmt(expend));
        $('#ccrStatNet').text(_fmt(net));
        $('#ccrStatCount').text(count);
    }

    /** Fetch data and render. */
    function _fetch() {
        $('#ccrTableBody').html('<tr><td colspan="6"><div class="cc-loading"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div></td></tr>');
        $('#ccrTableFoot, #ccrTblFooter').addClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url      : global_services_url + 'api/cost-centers/getReport',
            type     : 'GET',
            dataType : 'json',
            headers  : { Authorization: 'Bearer ' + JwtToken },
            data     : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: _from, to: _to },
            success  : function (res) {
                ajaxLoading(0);
                if (!res || res.Error) {
                    $('#ccrTableBody').html('<tr><td colspan="6" class="text-center py-4" style="color:#dc2626;">'
                        + (res && res.Message ? res.Message : 'Server error') + '</td></tr>');
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error: function () {
                ajaxLoading(0);
                $('#ccrTableBody').html('<tr><td colspan="6" class="text-center py-4" style="color:#dc2626;">Request failed. Please try again.</td></tr>');
            },
        });
    }

    /**
     * Client-side CSV export of the loaded data.
     *
     * @returns {void}
     */
    function _exportCsv() {
        if (!_rows.length) { showToastNotification('No data to export.', 'warning'); return; }

        var lines = [['#', 'Cost Center', 'Income', 'Expenditure', 'Net P&L', '% of Income'].join(',')];
        var totIncome = _rows.reduce(function (s, r) { return s + (parseFloat(r.Income) || 0); }, 0);

        _rows.forEach(function (r, i) {
            var inc = parseFloat(r.Income)      || 0;
            var exp = parseFloat(r.Expenditure) || 0;
            var net = parseFloat(r.Net)         || 0;
            var pct = totIncome > 0 ? ((net / totIncome) * 100).toFixed(1) + '%' : '—';
            lines.push([
                i + 1,
                '"' + (r.Name || '').replace(/"/g, '""') + '"',
                inc.toFixed(_dec),
                exp.toFixed(_dec),
                net.toFixed(_dec),
                pct,
            ].join(','));
        });

        var blob = new Blob([lines.join('\n')], { type: 'text/csv' });
        var url  = URL.createObjectURL(blob);
        var $a   = $('<a>').attr({ href: url, download: 'cost_center_report_' + _from + '_' + _to + '.csv' }).appendTo('body');
        $a[0].click();
        setTimeout(function () { URL.revokeObjectURL(url); $a.remove(); }, 3000);
    }

    /** Wire up Flatpickr date pickers. */
    function _initDatePickers() {
        _fpFrom = flatpickr('#ccrFromDisplay', {
            dateFormat  : 'Y-m-d',
            altInput    : true,
            altFormat   : _ccrListFmt,
            defaultDate : _ccrInitFrom,
            onChange    : function (dates, str) { _from = str; },
        });
        _fpTo = flatpickr('#ccrToDisplay', {
            dateFormat  : 'Y-m-d',
            altInput    : true,
            altFormat   : _ccrListFmt,
            defaultDate : _ccrInitTo,
            onChange    : function (dates, str) { _to = str; },
        });
    }

    /** Initialise the page. */
    function _init() {
        _initDatePickers();
        $('#ccrApplyBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            var fmt = $(this).data('format');
            if (fmt === 'csv') {
                _exportCsv();
            } else {
                showToastNotification('Only CSV export is available for this report.', 'info');
            }
        });
        _fetch();
    }

    $(document).ready(_init);

}());
