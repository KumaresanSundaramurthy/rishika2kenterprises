(function () {
    'use strict';


    /**
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#bwsTableBody');
        var $tfoot  = $('#bwsTableFoot');
        var $footer = $('#bwsTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="7"><div class="rpt-empty"><i class="ph ph-tag"></i><div class="rpt-empty-title">No brand sales found</div><div class="r2k-text-md">Try a different date range</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var html = '';
        var totInvoices = 0, totQty = 0, totValue = 0;

        rows.forEach(function (r, i) {
            var products = parseInt(r.ProductCount  || 0, 10);
            var inv      = parseInt(r.InvoiceCount  || 0, 10);
            var qty      = parseFloat(r.TotalQty    || 0);
            var val      = parseFloat(r.TotalValue   || 0);
            var avg      = parseFloat(r.AvgPrice     || 0);
            totInvoices += inv;
            totQty      += qty;
            totValue    += val;

            html += '<tr>';
            html += '<td>' + (i + 1) + '</td>';
            html += '<td><strong>' + _esc(r.BrandName) + '</strong></td>';
            html += '<td class="rpt-col-num">' + products + '</td>';
            html += '<td class="rpt-col-num">' + inv + '</td>';
            html += '<td class="rpt-col-num rpt-num-teal">' + _fmtQty(qty) + '</td>';
            html += '<td class="rpt-col-num">' + _fmt(avg) + '</td>';
            html += '<td class="rpt-col-num rpt-num-green">' + _fmt(val) + '</td>';
            html += '</tr>';
        });

        $tbody.html(html);
        $('#bwsFtInvoices').text(totInvoices);
        $('#bwsFtQty').text(_fmtQty(totQty));
        $('#bwsFtValue').text(_fmt(totValue));
        $tfoot.removeClass('d-none');
        $('#bwsRowCount').text(rows.length + ' brand' + (rows.length !== 1 ? 's' : ''));
        $('#bwsFooterValue').text(_fmt(totValue));
        $footer.removeClass('d-none');
        _updateStats(rows.length, totInvoices, totQty, totValue);
    }

    /**
     * @param {number} brands
     * @param {number} invoices
     * @param {number} qty
     * @param {number} value
     * @returns {void}
     */
    function _updateStats(brands, invoices, qty, value) {
        $('#bwsStatBrands').text(brands);
        $('#bwsStatInvoices').text(invoices);
        $('#bwsStatQty').text(_fmtQty(qty));
        $('#bwsStatValue').text(_fmt(value));
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var from   = $('#bwsFrom').val();
        var to     = $('#bwsTo').val();
        var $tbody = $('#bwsTableBody');

        $tbody.html(_rptLoadingRow(7));
        $('#bwsTableFoot').addClass('d-none');
        $('#bwsTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/reports/getBrandWiseSalesData',
            type    : 'GET',
            dataType: 'json',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (!res || res.Error) {
                    $tbody.html(_rptErrorRow(7, (res && res.Message) ? res.Message : null));
                    return;
                }
                _render(res.rows || []);
            },
            error   : function () {
                $tbody.html(_rptErrorRow(7, 'Network error. Please try again.'));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /**
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#bwsFrom').val() || '';
        var to      = $('#bwsTo').val()   || '';
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, Type: type };
        _rptExport(global_services_url + 'api/reports/exportBrandWiseSales', payload, 'brand_wise_sales');
    }

    /**
     * @returns {void}
     */
    function _initDatePickers() {
        var $fromHidden  = $('#bwsFrom');
        var $toHidden    = $('#bwsTo');
        var $fromDisplay = $('#bwsFromDisplay');
        var $toDisplay   = $('#bwsToDisplay');

        flatpickr($fromDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: $fromHidden.val() || _bwsInitFrom,
            onChange: function (sel, str) {
                $fromHidden.val(str);
                $fromDisplay.val(_fmtDate(str));
            }
        });

        flatpickr($toDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: $toHidden.val() || _bwsInitTo,
            onChange: function (sel, str) {
                $toHidden.val(str);
                $toDisplay.val(_fmtDate(str));
            }
        });

        if ($fromHidden.val()) { $fromDisplay.val(_fmtDate($fromHidden.val())); }
        if ($toHidden.val())   { $toDisplay.val(_fmtDate($toHidden.val())); }
    }

    /**
     * @returns {void}
     */
    function _init() {
        _initDatePickers();
        $('#bwsApplyBtn').on('click', _fetch);
        $('#bwsRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
}());
