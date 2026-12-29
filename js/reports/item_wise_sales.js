(function () {
    'use strict';


    /**
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#iwsTableBody');
        var $tfoot  = $('#iwsTableFoot');
        var $footer = $('#iwsTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="8"><div class="rpt-empty"><i class="ph ph-info"></i><div class="rpt-empty-title">No sales found</div><div class="r2k-text-82">Try a different date range</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var html = '';
        var totInvoices = 0, totQty = 0, totValue = 0;

        rows.forEach(function (r, i) {
            var inv = parseInt(r.InvoiceCount || 0, 10);
            var qty = parseFloat(r.TotalQty   || 0);
            var val = parseFloat(r.TotalValue  || 0);
            var avg = parseFloat(r.AvgPrice    || 0);
            totInvoices += inv;
            totQty      += qty;
            totValue    += val;

            html += '<tr>';
            html += '<td>' + (i + 1) + '</td>';
            html += '<td>' + _esc(r.ItemName) + (r.UnitName ? ' <span class="r2k-text-sm" style="color:#94a3b8">/' + _esc(r.UnitName) + '</span>' : '') + '</td>';
            html += '<td>' + (r.SKU ? _esc(r.SKU) : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td>' + (r.CategoryName ? '<span class="iws-cat-chip">' + _esc(r.CategoryName) + '</span>' : '<span style="color:#94a3b8">—</span>') + '</td>';
            html += '<td class="rpt-col-num">' + inv + '</td>';
            html += '<td class="rpt-col-num rpt-num-teal">' + _fmtQty(qty) + '</td>';
            html += '<td class="rpt-col-num">' + _fmt(avg) + '</td>';
            html += '<td class="rpt-col-num rpt-num-green">' + _fmt(val) + '</td>';
            html += '</tr>';
        });

        $tbody.html(html);
        $('#iwsFtInvoices').text(totInvoices);
        $('#iwsFtQty').text(_fmtQty(totQty));
        $('#iwsFtValue').text(_fmt(totValue));
        $tfoot.removeClass('d-none');
        $('#iwsRowCount').text(rows.length + ' product' + (rows.length !== 1 ? 's' : ''));
        $('#iwsFooterValue').text(_fmt(totValue));
        $footer.removeClass('d-none');
        _updateStats(rows.length, totInvoices, totQty, totValue);
    }

    /**
     * @param {number} products
     * @param {number} invoices
     * @param {number} qty
     * @param {number} value
     * @returns {void}
     */
    function _updateStats(products, invoices, qty, value) {
        $('#iwsStatProducts').text(products);
        $('#iwsStatInvoices').text(invoices);
        $('#iwsStatQty').text(_fmtQty(qty));
        $('#iwsStatValue').text(_fmt(value));
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var from   = $('#iwsFrom').val();
        var to     = $('#iwsTo').val();
        var $tbody = $('#iwsTableBody');

        $tbody.html(_rptLoadingRow(8));
        $('#iwsTableFoot').addClass('d-none');
        $('#iwsTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/reports/getItemWiseSalesData',
            type    : 'GET',
            dataType: 'json',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (!res || res.Error) {
                    $tbody.html(_rptErrorRow(8, (res && res.Message) ? res.Message : null));
                    return;
                }
                _render(res.rows || []);
            },
            error   : function () {
                $tbody.html(_rptErrorRow(8, 'Network error. Please try again.'));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /**
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#iwsFrom').val() || '';
        var to      = $('#iwsTo').val()   || '';
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, Type: type };
        _rptExport(global_services_url + 'api/reports/exportItemWiseSales', payload, 'item_wise_sales');
    }

    /**
     * @returns {void}
     */
    function _initDatePickers() {
        var $fromHidden  = $('#iwsFrom');
        var $toHidden    = $('#iwsTo');
        var $fromDisplay = $('#iwsFromDisplay');
        var $toDisplay   = $('#iwsToDisplay');

        flatpickr($fromDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: $fromHidden.val() || _iwsInitFrom,
            onChange: function (sel, str) {
                $fromHidden.val(str);
                $fromDisplay.val(_fmtDate(str));
            }
        });

        flatpickr($toDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: $toHidden.val() || _iwsInitTo,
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
        $('#iwsApplyBtn').on('click', _fetch);
        $('#iwsRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
}());
