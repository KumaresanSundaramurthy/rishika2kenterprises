/**
 * Payment Received Report
 * Lists all customer receipts for the selected date range.
 */

(function () {
    'use strict';

    var MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

    var _from = _prInitFrom;
    var _to   = _prInitTo;
    var _rows = [];
    var _fpFrom = null;
    var _fpTo   = null;


    /**
     * @param {Array} rows
     */
    function _render(rows) {
        var $tbody  = $('#prTableBody');
        var $tfoot  = $('#prTableFoot');
        var $footer = $('#prTblFooter');

        if (!rows.length) {
            $tbody.html('<tr><td colspan="7">'
                + '<div class="rpt-empty"><i class="ph ph-receipt"></i>'
                + '<div class="rpt-empty-title">No receipts found</div>'
                + '<div>Try adjusting the date range</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var totalAmt  = 0;
        var cashAmt   = 0;
        var bankAmt   = 0;

        var html = '';
        rows.forEach(function (r) {
            var amt   = parseFloat(r.Amount) || 0;
            var isCash = parseInt(r.IsCash, 10) === 1;
            totalAmt += amt;
            if (isCash) { cashAmt += amt; } else { bankAmt += amt; }

            var modeHtml = isCash
                ? '<span class="pay-mode-chip pay-mode-cash"><i class="ph ph-wallet"></i>' + r.PaymentMode + '</span>'
                : '<span class="pay-mode-chip"><i class="ph ph-credit-card"></i>' + r.PaymentMode + '</span>';

            var onAccTag = parseInt(r.IsOnAccount, 10) === 1
                ? '<span class="pay-onaccount">On Acct</span>' : '';

            var refHtml = r.ReferenceNo ? ('<span class="text-muted">' + r.ReferenceNo + '</span>') : '—';

            html += '<tr>'
                + '<td>' + _fmtDate(r.PaymentDate) + '</td>'
                + '<td><strong>' + (r.UniqueNumber || '—') + '</strong>' + onAccTag + '</td>'
                + '<td>' + (r.PartyName || '—') + '</td>'
                + '<td>' + modeHtml + '</td>'
                + '<td>' + (isCash ? '—' : (r.AccountName || '—')) + '</td>'
                + '<td>' + refHtml + '</td>'
                + '<td class="rpt-col-num rpt-num-green">' + _fmt(amt) + '</td>'
                + '</tr>';
        });

        $tbody.html(html);

        // Tfoot
        $('#prFtTotal').text(_fmt(totalAmt));
        $tfoot.removeClass('d-none');

        // Bottom footer
        $('#prRowCount').text(rows.length + ' receipt(s)');
        $('#prFooterCash').text(_fmt(cashAmt));
        $('#prFooterBank').text(_fmt(bankAmt));
        $('#prFooterTotal').text(_fmt(totalAmt));
        $footer.removeClass('d-none');

        _updateStats(rows.length, totalAmt, cashAmt, bankAmt);

        history.replaceState(null, '', '?from=' + _from + '&to=' + _to);
    }

    /**
     * @param {number} count
     * @param {number} total
     * @param {number} cash
     * @param {number} bank
     */
    function _updateStats(count, total, cash, bank) {
        $('#prStatCount').text(count || '0');
        $('#prStatTotal').text(_fmt(total));
        $('#prStatCash').text(_fmt(cash));
        $('#prStatBank').text(_fmt(bank));
    }

    /**
     * @param {string} format
     * @returns {void}
     */
    function _handleExport(format) {
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), from: _from, to: _to, Type: type };
        _rptExport(global_services_url + 'api/reports/exportPaymentReceived', payload, 'payment_received');
    }

    /** Fetch data from server and render. */
    function _fetch() {
        var $tbody = $('#prTableBody');
        $tbody.html(_rptLoadingRow(7));
        $('#prTableFoot').addClass('d-none');
        $('#prTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url      : global_services_url + 'api/reports/getPaymentReceivedData',
            type     : 'GET',
            dataType : 'json',
            headers  : { Authorization: 'Bearer ' + JwtToken },
            data     : { orgId: parseInt(JwtData.Org.OrgUID, 10), from: _from, to: _to },
            success  : function (res) {
                ajaxLoading(1);
                if (!res || res.Error) {
                    $tbody.html(_rptErrorRow(7, res && res.Message ? res.Message : null));
                    return;
                }
                _rows = res.rows || [];
                _render(_rows);
            },
            error: function () {
                ajaxLoading(1);
                $tbody.html(_rptErrorRow(7));
            },
        });
    }

    /** Wire up Flatpickr date pickers. */
    /** @returns {void} */
    function _initDatePickers() {
        var fp = _initRptDatePickers(
            '#prFromDisplay', '#prToDisplay', _prInitFrom, _prInitTo,
            function (d, str) { _from = str; },
            function (d, str) { _to   = str; }
        );
        _fpFrom = fp.fpFrom;
        _fpTo   = fp.fpTo;
    }

    /** Initialise the page. */
    function _init() {
        _initDatePickers();
        $('#prApplyBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);

}());
