(function () {
    'use strict';


    /** @type {Array<Object>} */
    var _rows = [];

    /**
     * @param {Array<Object>} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#iiTableBody');
        var $tfoot  = $('#iiTableFoot');
        var $footer = $('#iiTblFooter');
        if (!$tbody.length) return;

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="12"><div class="rpt-empty">' +
                '<i class="ph ph-receipt"></i>' +
                '<div class="rpt-empty-title">No data for this period</div>' +
                '<div>Try changing the date range and applying again</div>' +
                '</div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            return;
        }

        var html = '';
        var totQty = 0, totTaxable = 0, totTax = 0, totNet = 0;

        for (var i = 0; i < rows.length; i++) {
            var r       = rows[i];
            var qty     = parseFloat(r.Quantity)     || 0;
            var taxable = parseFloat(r.TaxableAmount) || 0;
            var taxAmt  = parseFloat(r.TaxAmount)     || 0;
            var net     = parseFloat(r.NetAmount)     || 0;
            var taxPct  = parseFloat(r.TaxPercentage) || 0;
            totQty     += qty;
            totTaxable += taxable;
            totTax     += taxAmt;
            totNet     += net;

            html += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td><span class="bw-doc-chip">' + _esc(r.DocNo) + '</span></td>' +
                '<td>' + _esc(_fmtDate(r.TransDate)) + '</td>' +
                '<td>' + _esc(r.PartyName || '—') + '</td>' +
                '<td>' + _esc(r.ItemName) + '</td>' +
                '<td class="rpt-col-num">' + _fmtQty(qty, 2) + '</td>' +
                '<td>' + _esc(r.UnitName || '') + '</td>' +
                '<td class="rpt-col-num">' + _fmt(r.UnitPrice) + '</td>' +
                '<td class="rpt-col-num">' + _fmt(taxable) + '</td>' +
                '<td class="rpt-col-num rpt-num-gray">' + (taxPct > 0 ? taxPct + '%' : '—') + '</td>' +
                '<td class="rpt-col-num rpt-num-yellow">' + _fmt(taxAmt) + '</td>' +
                '<td class="rpt-col-num rpt-num-green">' + _fmt(net) + '</td>' +
                '</tr>';
        }

        $tbody.html(html);
        $('#iiFtQty').text(_fmtQty(totQty, 2));
        $('#iiFtTaxable').text(_fmt(totTaxable));
        $('#iiFtTax').text(_fmt(totTax));
        $('#iiFtNet').text(_fmt(totNet));
        $tfoot.removeClass('d-none');
        $('#iiRowCount').text(rows.length + ' line item' + (rows.length !== 1 ? 's' : ''));
        $('#iiFooterTax').text(_fmt(totTax));
        $('#iiFooterNet').text(_fmt(totNet));
        $footer.removeClass('d-none');
        _updateStats(rows, totQty, totTax, totNet);
    }

    /**
     * @param {Array<Object>} rows
     * @param {number} totQty
     * @param {number} totTax
     * @param {number} totNet
     * @returns {void}
     */
    function _updateStats(rows, totQty, totTax, totNet) {
        $('#iiStatItems').text(rows.length.toLocaleString('en-IN'));
        $('#iiStatQty').text(_fmtQty(totQty, 2));
        $('#iiStatTax').text(_fmt(totTax));
        $('#iiStatNet').text(_fmt(totNet));
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var from   = $('#iiFrom').val() || '';
        var to     = $('#iiTo').val()   || '';
        var $tbody = $('#iiTableBody');
        if (!$tbody.length) return;

        $tbody.html(_rptLoadingRow(12));
        $('#iiTableFoot').addClass('d-none');
        $('#iiTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            type    : 'GET',
            url     : global_services_url + 'api/reports/getInvoiceItemwiseData',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (res.Error) {
                    $tbody.html(_rptErrorRow(12, res.Message || null));
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error   : function () {
                $tbody.html(_rptErrorRow(12));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /**
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#iiFrom').val() || '';
        var to      = $('#iiTo').val()   || '';
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, report: 'invoice', Type: type };
        _rptExport(global_services_url + 'api/reports/exportItemwise', payload, 'invoice_itemwise');
    }

    /**
     * @returns {void}
     */
    function _initDatePickers() {
        var $fromHidden  = $('#iiFrom');
        var $toHidden    = $('#iiTo');
        var $fromDisplay = $('#iiFromDisplay');
        var $toDisplay   = $('#iiToDisplay');
        if (!$fromDisplay.length || !$toDisplay.length || typeof flatpickr === 'undefined') return;

        var initFrom = (typeof _iiInitFrom !== 'undefined') ? _iiInitFrom : '';
        var initTo   = (typeof _iiInitTo   !== 'undefined') ? _iiInitTo   : '';

        flatpickr($fromDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: initFrom || null,
            static:      true,
            position:    'below left',
            onChange: function (sel, dateStr) {
                $fromHidden.val(dateStr);
                $fromDisplay.val(_fmtDate(dateStr));
            }
        });
        flatpickr($toDisplay[0], {
            dateFormat:  'Y-m-d',
            defaultDate: initTo || null,
            static:      true,
            position:    'below left',
            onChange: function (sel, dateStr) {
                $toHidden.val(dateStr);
                $toDisplay.val(_fmtDate(dateStr));
            }
        });

        if (initFrom) { $fromDisplay.val(_fmtDate(initFrom)); }
        if (initTo)   { $toDisplay.val(_fmtDate(initTo)); }
    }

    /**
     * @returns {void}
     */
    function _init() {
        _initDatePickers();
        $('#iiApplyBtn').on('click', _fetch);
        $('#iiRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
})();
