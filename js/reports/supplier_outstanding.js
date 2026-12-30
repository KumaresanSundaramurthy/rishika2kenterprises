(function () {
    'use strict';


    /**
     * @param {Array} rows
     * @returns {void}
     */
    function _render(rows) {
        var $tbody  = $('#soTableBody');
        var $tfoot  = $('#soTableFoot');
        var $footer = $('#soTblFooter');

        if (!rows || rows.length === 0) {
            $tbody.html('<tr><td colspan="8"><div class="rpt-empty"><i class="ph ph-info"></i><div class="rpt-empty-title">No outstanding bills</div><div class="r2k-text-md">All supplier bills are fully paid</div></div></td></tr>');
            $tfoot.addClass('d-none');
            $footer.addClass('d-none');
            _updateStats(0, 0, 0, 0);
            return;
        }

        var html = '';
        var totBills = 0, totBilled = 0, totPaid = 0, totOutstanding = 0;

        rows.forEach(function (r, i) {
            var bills = parseInt(r.BillCount        || 0, 10);
            var bill  = parseFloat(r.TotalBilled    || 0);
            var paid  = parseFloat(r.TotalPaid      || 0);
            var owed  = parseFloat(r.TotalOutstanding || 0);
            totBills       += bills;
            totBilled      += bill;
            totPaid        += paid;
            totOutstanding += owed;

            html += '<tr>';
            html += '<td>' + (i + 1) + '</td>';
            html += '<td>' + _esc(r.VendorName) + '</td>';
            html += '<td>' + _esc(r.MobileNumber || '—') + '</td>';
            html += '<td>' + _esc(r.Area || '—') + '</td>';
            html += '<td class="rpt-col-num">' + bills + '</td>';
            html += '<td class="rpt-col-num rpt-num-blue">' + _fmt(bill) + '</td>';
            html += '<td class="rpt-col-num">' + _fmt(paid) + '</td>';
            html += '<td class="rpt-col-num rpt-num-orange">' + _fmt(owed) + '</td>';
            html += '</tr>';
        });

        $tbody.html(html);
        $('#soFtBills').text(totBills);
        $('#soFtBilled').text(_fmt(totBilled));
        $('#soFtPaid').text(_fmt(totPaid));
        $('#soFtOutstanding').text(_fmt(totOutstanding));
        $tfoot.removeClass('d-none');
        $('#soRowCount').text(rows.length + ' supplier' + (rows.length !== 1 ? 's' : ''));
        $('#soFooterOutstanding').text(_fmt(totOutstanding));
        $footer.removeClass('d-none');
        _updateStats(rows.length, totBills, totBilled, totOutstanding);
    }

    /**
     * @param {number} suppliers
     * @param {number} bills
     * @param {number} billed
     * @param {number} outstanding
     * @returns {void}
     */
    function _updateStats(suppliers, bills, billed, outstanding) {
        $('#soStatSuppliers').text(suppliers);
        $('#soStatBills').text(bills);
        $('#soStatBilled').text(_fmt(billed));
        $('#soStatOutstanding').text(_fmt(outstanding));
    }

    /**
     * @returns {void}
     */
    function _fetch() {
        var $tbody = $('#soTableBody');
        $tbody.html(_rptLoadingRow(8));
        $('#soTableFoot').addClass('d-none');
        $('#soTblFooter').addClass('d-none');

        ajaxLoading(0);
        $.ajax({
            url     : global_services_url + 'api/reports/getSupplierOutstandingData',
            data    : { orgId: parseInt(JwtData.Org.OrgUID, 10), langCode: JwtData.User.UILanguage || 'en' },
            type    : 'GET',
            dataType: 'json',
            headers : { Authorization: 'Bearer ' + JwtToken },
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
        var type    = format === 'pdf' ? 'Pdf' : (format === 'print' ? 'Print' : (format === 'excel' ? 'Excel' : 'CSV'));
        var payload = { orgId: parseInt(JwtData.Org.OrgUID, 10), Type: type };
        _rptExport(global_services_url + 'api/reports/exportSupplierOutstanding', payload, 'supplier_outstanding');
    }

    /**
     * @returns {void}
     */
    function _init() {
        $('#soRefreshBtn').on('click', _fetch);
        $(document).on('click', '.r2k-export-btn[data-format]', function () {
            _handleExport($(this).data('format'));
        });
        _fetch();
    }

    $(document).ready(_init);
}());
