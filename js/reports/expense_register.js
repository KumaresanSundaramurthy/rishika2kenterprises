(function () {
    'use strict';


    /**
     * @param {string} status
     * @returns {string}
     */
    function _statusBadge(status) {
        var map = {
            'Approved': 'reg-status-issued',
            'Paid':     'reg-status-paid',
        };
        var cls = map[status] || 'reg-status-other';
        return '<span class="reg-status ' + cls + '">' + _esc(status) + '</span>';
    }

    /**
     * @param {number|string} isPaid
     * @returns {string}
     */
    function _paidBadge(isPaid) {
        if (parseInt(isPaid, 10) === 1) {
            return '<span class="exr-paid-chip">Paid</span>';
        }
        return '<span class="exr-unpaid-chip">Unpaid</span>';
    }

    /** @type {Array<Object>} */
    var _rows = [];

    /**
     * @param {Array<Object>} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#exrTableBody');
        var $tfoot  = $('#exrTableFoot');
        var $footer = $('#exrTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="10">' +
                '<div class="rpt-empty"><i class="ph ph-wallet"></i>' +
                '<div class="rpt-empty-title">No expenses found</div>' +
                '<div>Try adjusting the date range</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            return;
        }

        var totAmount = 0, totTax = 0, totNet = 0;
        var uniqueCats = {};
        var html = '';

        rows.forEach(function (r, i) {
            var amount = parseFloat(r.Amount)    || 0;
            var tax    = parseFloat(r.TaxAmount) || 0;
            var net    = parseFloat(r.NetAmount) || 0;
            totAmount += amount; totTax += tax; totNet += net;
            if (r.CategoryName && r.CategoryName !== '—') uniqueCats[r.CategoryName] = true;

            html += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + _esc(r.DocNo) + '</td>' +
                '<td>' + _fmtDate(r.TransDate) + '</td>' +
                '<td>' + _esc(r.VendorName) + '</td>' +
                '<td><span class="exr-cat-chip">' + _esc(r.CategoryName) + '</span></td>' +
                '<td class="rpt-col-num">' + amount.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num rpt-num-yellow">' + tax.toFixed(_dec) + '</td>' +
                '<td class="rpt-col-num rpt-num-purple">' + net.toFixed(_dec) + '</td>' +
                '<td>' + _paidBadge(r.IsPaid) + '</td>' +
                '<td>' + _statusBadge(r.DocStatus) + '</td>' +
                '</tr>';
        });
        $tbody.html(html);

        $('#exrFtAmount').text(totAmount.toFixed(_dec));
        $('#exrFtTax').text(totTax.toFixed(_dec));
        $('#exrFtNet').text(totNet.toFixed(_dec));
        $tfoot.removeClass('d-none');

        _updateStats(rows, uniqueCats, totTax, totNet);

        $('#exrRowCount').text(rows.length + ' expense' + (rows.length !== 1 ? 's' : ''));
        $('#exrFooterTax').text(_fmt(totTax));
        $('#exrFooterNet').text(_fmt(totNet));
        $footer.removeClass('d-none');
    }

    /**
     * @param {Array<Object>} rows
     * @param {Object} uniqueCats
     * @param {number} totTax
     * @param {number} totNet
     * @returns {void}
     */
    function _updateStats(rows, uniqueCats, totTax, totNet) {
        $('#exrStatCount').text(rows.length);
        $('#exrStatCats').text(Object.keys(uniqueCats).length);
        $('#exrStatTax').text(_fmt(totTax));
        $('#exrStatNet').text(_fmt(totNet));
    }

    /** @returns {void} */
    function _fetch() {
        var from = $('#exrFrom').val();
        var to   = $('#exrTo').val();

        ajaxLoading(0);
        $('#exrTableBody').html(_rptLoadingRow(10));
        $('#exrTableFoot').addClass('d-none');
        $('#exrTblFooter').addClass('d-none');

        $.ajax({
            type    : 'GET',
            url     : global_services_url + 'api/reports/getExpenseRegisterData',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to },
            success : function (res) {
                if (res.Error) {
                    $('#exrTableBody').html(_rptErrorRow(10, res.Message || null));
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error   : function () {
                $('#exrTableBody').html(_rptErrorRow(10));
            }
        }).always(function () { ajaxLoading(1); });
    }

    /** @returns {void} */
    function _initDatePickers() {
        var initFrom = (typeof _exrInitFrom !== 'undefined') ? _exrInitFrom : '';
        var initTo   = (typeof _exrInitTo   !== 'undefined') ? _exrInitTo   : '';

        flatpickr('#exrFromDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initFrom || undefined,
            onChange: function (sel, dateStr) { $('#exrFrom').val(dateStr); }
        });
        if (initFrom) { $('#exrFromDisplay').val(_fmtDate(initFrom)); }

        flatpickr('#exrToDisplay', {
            static: true, position: 'below left', dateFormat: 'Y-m-d',
            defaultDate: initTo || undefined,
            onChange: function (sel, dateStr) { $('#exrTo').val(dateStr); }
        });
        if (initTo) { $('#exrToDisplay').val(_fmtDate(initTo)); }
    }

    /**
     * Export report data via the services endpoint.
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var from    = $('#exrFrom').val();
        var to      = $('#exrTo').val();
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: from, to: to, Type: type };
        _rptExport(global_services_url + 'api/reports/exportExpenseRegister', payload, 'Expense_Register_' + from + '_' + to);
    }

    /** @returns {void} */
    function _init() {
        _initDatePickers();
        $('#exrApplyBtn').on('click', _fetch);
        $('#exrRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
})();
