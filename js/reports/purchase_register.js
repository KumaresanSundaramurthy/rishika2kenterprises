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
            'Partial':  'reg-status-partial',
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
        var $tbody  = $('#pregTableBody');
        var $tfoot  = $('#pregTableFoot');
        var $footer = $('#pregTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="11">' +
                '<div class="rpt-empty"><i class="ph ph-receipt"></i>' +
                '<div class="rpt-empty-title">No purchase bills found</div>' +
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
                '<td class="rpt-col-num rpt-num-orange">' + net.toFixed(_dec) + '</td>' +
                '<td>' + _statusBadge(r.DocStatus) + '</td>' +
                '</tr>';
        });
        $tbody.html(html);

        $('#pregFtTaxable').text(totTaxable.toFixed(_dec));
        $('#pregFtCgst').text(totCgst.toFixed(_dec));
        $('#pregFtSgst').text(totSgst.toFixed(_dec));
        $('#pregFtIgst').text(totIgst.toFixed(_dec));
        $('#pregFtTax').text(totTax.toFixed(_dec));
        $('#pregFtNet').text(totNet.toFixed(_dec));
        $tfoot.removeClass('d-none');

        _updateStats(rows, totTaxable, totTax, totNet);

        $('#pregRowCount').text(rows.length + ' bill' + (rows.length !== 1 ? 's' : ''));
        $('#pregFooterTax').text(_fmt(totTax));
        $('#pregFooterNet').text(_fmt(totNet));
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
        $('#pregStatCount').text(rows.length);
        $('#pregStatTaxable').text(_fmt(totTaxable));
        $('#pregStatTax').text(_fmt(totTax));
        $('#pregStatNet').text(_fmt(totNet));
    }

    /** @returns {void} */
    function _fetch() {
        var from = $('#pregFrom').val();
        var to   = $('#pregTo').val();

        ajaxLoading(0);
        $('#pregTableBody').html(_rptLoadingRow(11));
        $('#pregTableFoot').addClass('d-none');
        $('#pregTblFooter').addClass('d-none');

        $.ajax({
            type    : 'GET',
            url     : global_services_url + 'api/reports/getPurchaseRegisterData',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (res.Error) {
                    $('#pregTableBody').html(_rptErrorRow(11, res.Message || null));
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error   : function () {
                $('#pregTableBody').html(_rptErrorRow(11));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /** @returns {void} */
    function _initDatePickers() {
        var initFrom = (typeof _pregInitFrom !== 'undefined') ? _pregInitFrom : '';
        var initTo   = (typeof _pregInitTo   !== 'undefined') ? _pregInitTo   : '';

        flatpickr('#pregFromDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initFrom || undefined,
            onChange: function (sel, dateStr) { $('#pregFrom').val(dateStr); }
        });
        if (initFrom) { $('#pregFromDisplay').val(_fmtDate(initFrom)); }

        flatpickr('#pregToDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initTo || undefined,
            onChange: function (sel, dateStr) { $('#pregTo').val(dateStr); }
        });
        if (initTo) { $('#pregToDisplay').val(_fmtDate(initTo)); }
    }

    /**
     * Export report data via the services endpoint.
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#pregFrom').val();
        var to      = $('#pregTo').val();
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, report: 'purchase', Type: type };
        _rptExport(global_services_url + 'api/reports/exportRegister', payload, 'Purchase_Register_' + from + '_' + to);
    }

    /** @returns {void} */
    function _init() {
        _initDatePickers();
        $('#pregApplyBtn').on('click', _fetch);
        $('#pregRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
})();
