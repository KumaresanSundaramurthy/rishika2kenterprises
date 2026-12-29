(function () {
    'use strict';


    /** @type {Array<Object>} */
    var _rows = [];

    /**
     * @param {Array<Object>} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#prTableBody');
        var $tfoot  = $('#prTableFoot');
        var $footer = $('#prTblFooter');
        if (!$tbody.length) return;

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="12"><div class="rpt-empty">' +
                '<i class="ph ph-arrow-counter-clockwise"></i>' +
                '<div class="rpt-empty-title">No returns for this period</div>' +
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
                '<td><span class="fw-semibold text-warning">' + _esc(r.DocNo) + '</span></td>' +
                '<td>' + _esc(_fmtDate(r.TransDate)) + '</td>' +
                '<td>' + _esc(r.PartyName || '—') + '</td>' +
                '<td>' + _esc(r.ItemName) + '</td>' +
                '<td class="rpt-col-num">' + _fmtQty(qty, 2) + '</td>' +
                '<td>' + _esc(r.UnitName || '') + '</td>' +
                '<td class="rpt-col-num">' + _fmt(r.UnitPrice) + '</td>' +
                '<td class="rpt-col-num">' + _fmt(taxable) + '</td>' +
                '<td class="rpt-col-num rpt-num-gray">' + (taxPct > 0 ? taxPct + '%' : '—') + '</td>' +
                '<td class="rpt-col-num rpt-num-yellow">' + _fmt(taxAmt) + '</td>' +
                '<td class="rpt-col-num rpt-num-orange">' + _fmt(net) + '</td>' +
                '</tr>';
        }

        $tbody.html(html);
        $('#prFtQty').text(_fmtQty(totQty, 2));
        $('#prFtTaxable').text(_fmt(totTaxable));
        $('#prFtTax').text(_fmt(totTax));
        $('#prFtNet').text(_fmt(totNet));
        $tfoot.removeClass('d-none');
        $('#prRowCount').text(rows.length + ' line item' + (rows.length !== 1 ? 's' : ''));
        $('#prFooterTax').text(_fmt(totTax));
        $('#prFooterNet').text(_fmt(totNet));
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
        $('#prStatItems').text(rows.length.toLocaleString('en-IN'));
        $('#prStatQty').text(_fmtQty(totQty, 2));
        $('#prStatTax').text(_fmt(totTax));
        $('#prStatNet').text(_fmt(totNet));
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var from   = $('#prFrom').val() || '';
        var to     = $('#prTo').val()   || '';
        var $tbody = $('#prTableBody');
        if (!$tbody.length) return;

        $tbody.html(_rptLoadingRow(12));
        $('#prTableFoot').addClass('d-none');
        $('#prTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            type    : 'GET',
            url     : global_services_url + 'api/reports/getPurchaseReturnItemwiseData',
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
        var from    = $('#prFrom').val() || '';
        var to      = $('#prTo').val()   || '';
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, report: 'purchaseReturn', Type: type };
        _rptExport(global_services_url + 'api/reports/exportItemwise', payload, 'purchase_return_itemwise');
    }

    /**
     * @returns {void}
     */
    function _initDatePickers() {
        var $fromHidden  = $('#prFrom');
        var $toHidden    = $('#prTo');
        var $fromDisplay = $('#prFromDisplay');
        var $toDisplay   = $('#prToDisplay');
        if (!$fromDisplay.length || !$toDisplay.length || typeof flatpickr === 'undefined') return;

        var initFrom = (typeof _prInitFrom !== 'undefined') ? _prInitFrom : '';
        var initTo   = (typeof _prInitTo   !== 'undefined') ? _prInitTo   : '';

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
        if (initTo)   { $toDisplay.val(_fmtDate(initTo));
        }
    }

    /**
     * @returns {void}
     */
    function _init() {
        _initDatePickers();
        $('#prApplyBtn').on('click', _fetch);
        $('#prRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
})();
