(function () {
    'use strict';


    /**
     * @param {string} status
     * @returns {string}
     */
    function _statusBadge(status) {
        var map = {
            'Issued':   'reg-status-issued',
            'Paid':     'reg-status-paid',
        };
        var cls = map[status] || 'reg-status-other';
        return '<span class="reg-status ' + cls + '">' + _esc(status) + '</span>';
    }

    /** @type {Array<Object>} */
    var _rows = [];

    /**
     * @param {Array<Object>} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#srrTableBody');
        var $tfoot  = $('#srrTableFoot');
        var $footer = $('#srrTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="11">' +
                '<div class="rpt-empty"><i class="ph ph-arrow-counter-clockwise"></i>' +
                '<div class="rpt-empty-title">No credit notes found</div>' +
                '<div>Try adjusting the date range</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            return;
        }

        var totTaxable = 0, totCgst = 0, totSgst = 0, totIgst = 0, totTax = 0, totNet = 0;
        var html = '';
        rows.forEach(function (r, i) {
            var taxable = parseFloat(r.Taxable)    || 0;
            var cgst    = parseFloat(r.CgstAmount) || 0;
            var sgst    = parseFloat(r.SgstAmount) || 0;
            var igst    = parseFloat(r.IgstAmount) || 0;
            var tax     = parseFloat(r.TaxAmount)  || 0;
            var net     = parseFloat(r.NetAmount)  || 0;
            totTaxable += taxable; totCgst += cgst; totSgst += sgst;
            totIgst += igst; totTax += tax; totNet += net;

            html += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + _esc(r.DocNo) + '</td>' +
                '<td>' + _fmtDate(r.TransDate) + '</td>' +
                '<td>' + _esc(r.PartyName) + '</td>' +
                '<td class="rpt-col-num">' + taxable.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num">' + cgst.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num">' + sgst.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num">' + igst.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num rpt-num-yellow">' + tax.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num rpt-num-red">' + net.toFixed(_dec) + '</td>' +
                '<td>' + _statusBadge(r.DocStatus) + '</td>' +
                '</tr>';
        });
        $tbody.html(html);

        $('#srrFtTaxable').text(totTaxable.toFixed(_dec));
        $('#srrFtCgst').text(totCgst.toFixed(_dec));
        $('#srrFtSgst').text(totSgst.toFixed(_dec));
        $('#srrFtIgst').text(totIgst.toFixed(_dec));
        $('#srrFtTax').text(totTax.toFixed(_dec));
        $('#srrFtNet').text(totNet.toFixed(_dec));
        $tfoot.removeClass('d-none');

        _updateStats(rows, totTaxable, totTax, totNet);

        $('#srrRowCount').text(rows.length + ' credit note' + (rows.length !== 1 ? 's' : ''));
        $('#srrFooterTax').text(_fmt(totTax));
        $('#srrFooterNet').text(_fmt(totNet));
        $footer.removeClass('d-none');
    }

    /**
     * @param {Array<Object>} rows
     * @param {number} totTaxable
     * @param {number} totTax
     * @param {number} totNet
     * @returns {void}
     */
    function _updateStats(rows, totTaxable, totTax, totNet) {
        $('#srrStatCount').text(rows.length);
        $('#srrStatTaxable').text(_fmt(totTaxable));
        $('#srrStatTax').text(_fmt(totTax));
        $('#srrStatNet').text(_fmt(totNet));
    }

    /** @returns {void} */
    function _fetch() {
        var from = $('#srrFrom').val();
        var to   = $('#srrTo').val();

        ajaxLoading(0);
        $('#srrTableBody').html(_rptLoadingRow(11));
        $('#srrTableFoot').addClass('d-none');
        $('#srrTblFooter').addClass('d-none');

        $.ajax({
            type    : 'GET',
            url     : global_services_url + 'api/reports/getSalesReturnRegisterData',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (res.Error) {
                    $('#srrTableBody').html(_rptErrorRow(11, res.Message || null));
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error   : function () {
                $('#srrTableBody').html(_rptErrorRow(11));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /** @returns {void} */
    function _initDatePickers() {
        var initFrom = (typeof _srrInitFrom !== 'undefined') ? _srrInitFrom : '';
        var initTo   = (typeof _srrInitTo   !== 'undefined') ? _srrInitTo   : '';

        flatpickr('#srrFromDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initFrom || undefined,
            onChange: function (sel, dateStr) { $('#srrFrom').val(dateStr); }
        });
        if (initFrom) { $('#srrFromDisplay').val(_fmtDate(initFrom)); }

        flatpickr('#srrToDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initTo || undefined,
            onChange: function (sel, dateStr) { $('#srrTo').val(dateStr); }
        });
        if (initTo) { $('#srrToDisplay').val(_fmtDate(initTo)); }
    }

    /**
     * Export report data via the services endpoint.
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#srrFrom').val();
        var to      = $('#srrTo').val();
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, report: 'salesReturn', Type: type };
        _rptExport(global_services_url + 'api/reports/exportRegister', payload, 'Sales_Return_Register_' + from + '_' + to);
    }

    /** @returns {void} */
    function _init() {
        _initDatePickers();
        $('#srrApplyBtn').on('click', _fetch);
        $('#srrRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
})();
