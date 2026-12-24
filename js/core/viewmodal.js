/**
 * js/transactions/viewmodal.js
 * Shared builder for the viewTransModal deep-preview panel.
 * Exposes: window._buildTransDetailHtml(resp, opts)
 */
(function () {
    'use strict';

    // ── private helpers ────────────────────────────────────────────────────────
    function _escNl(v) {
        if (v === null || v === undefined) return '';
        return $('<span>').text(String(v)).html().replace(/\n/g, '<br>');
    }

    function _fmtDate(s) {
        if (!s) return '—';
        var months     = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        var monthsFull = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        var p = String(s).split(/[-T ]/);
        if (p.length < 3) return s;
        var dy = parseInt(p[2], 10), mo = parseInt(p[1], 10) - 1, yr = parseInt(p[0], 10);
        if (isNaN(dy) || mo < 0 || mo > 11) return s;

        var fmt = (typeof _transListDateFormat !== 'undefined' && _transListDateFormat)
                  ? _transListDateFormat
                  : 'd M Y';

        var tokens = {
            'd': String(dy).padStart(2, '0'),
            'j': String(dy),
            'm': String(mo + 1).padStart(2, '0'),
            'n': String(mo + 1),
            'Y': String(yr),
            'y': String(yr).slice(-2),
            'F': monthsFull[mo],
            'M': months[mo]
        };
        return fmt.replace(/[djmnYyFM]/g, function (tok) {
            return tokens[tok] !== undefined ? tokens[tok] : tok;
        });
    }

    function _smartDec(n) {
        if (n === null || n === undefined || n === '') return '0.00';
        var dec = 2;
        var val = parseFloat(n);
        return (isNaN(val) ? 0 : val).toFixed(dec);
    }

    /**
     * Format a quantity value stripping unnecessary trailing zeros.
     * "10.00" → "10", "10.50" → "10.5", "10.55" → "10.55"
     * @param {*} n - Raw quantity value
     * @returns {string} Formatted quantity string
     */
    function _fmtQty(n) {
        if (n === null || n === undefined || n === '') return '0';
        var val = parseFloat(n);
        if (isNaN(val)) return String(n);
        return String(parseFloat(val.toFixed(6)));
    }

    function _statusBadge(status) {
        if (!status) return '';
        var s = String(status).toLowerCase().trim();
        var cls;
        if      (s === 'paid' || s === 'approved')                       cls = 'bg-success';
        else if (s === 'partial' || s === 'partially paid')              cls = 'bg-warning text-dark';
        else if (s === 'draft')                                          cls = 'bg-secondary';
        else if (s === 'cancelled' || s === 'rejected' || s === 'void') cls = 'bg-danger';
        else if (s === 'issued' || s === 'sent' || s === 'saved')       cls = 'bg-primary';
        else if (s === 'converted')                                      cls = 'bg-info text-dark';
        else if (s === 'expired')                                        cls = 'bg-warning text-dark';
        else                                                             cls = 'bg-secondary';
        return '<span class="badge ' + cls + ' px-2 py-1 vtm-status-badge">' + _esc(status) + '</span>';
    }

    function _buildAddr(l1, l2, city, state, pin) {
        var parts = [];
        if (l1) parts.push(_esc(l1));
        if (l2) parts.push(_esc(l2));
        var cs = [city, state].filter(Boolean).map(_esc).join(', ');
        if (pin) cs += (cs ? ' &ndash; ' : '') + _esc(pin);
        if (cs)  parts.push(cs);
        return parts.join('<br>');
    }

    function _secHdr(icon, label, colorClass) {
        return '<div class="vtm-sec-hdr">' +
            '<i class="' + icon + ' ' + colorClass + '"></i>' +
            '<span class="' + colorClass + '">' + label + '</span>' +
            '</div>';
    }

    function _infoCard(content, borderClass) {
        return '<div class="vtm-info-card ' + borderClass + '">' + content + '</div>';
    }

    function _cardLabel(icon, text) {
        return '<div class="vtm-card-label"><i class="' + icon + ' me-1"></i>' + text + '</div>';
    }

    function _summaryRow(label, value, rowClass) {
        return '<tr' + (rowClass ? ' class="' + rowClass + '"' : '') + '>' +
            '<td class="px-2 py-1">' + label + '</td>' +
            '<td class="text-end px-2 py-1">' + value + '</td>' +
            '</tr>';
    }

    // ── Banner HTML (header — shown instantly) ─────────────────────────────────
    function _buildBannerHtml(h, cfg) {
        var metaParts = [];
        metaParts.push('<i class="ph ph-calendar me-1 text-muted"></i>' + _fmtDate(h.TransDate));
        if (h.Reference) {
            metaParts.push('<i class="ph ph-link me-1 text-muted"></i>Ref: ' + _esc(h.Reference));
        }
        if (cfg.validLabel && h.ValidityDate) {
            metaParts.push('<i class="ph ph-clock me-1 text-muted"></i>' +
                _esc(cfg.validLabel) + ': ' + _fmtDate(h.ValidityDate));
        }

        var editHref = $('#viewTransEditBtn').attr('href') || '#';
        var hideEdit = $('#viewTransEditBtn').data('hide-edit');
        var editBtn  = hideEdit ? '' :
            '<a href="' + editHref + '" class="vtm-edit-btn">' +
            '<i class="ph ph-note-pencil"></i>' + t('vm_edit', 'Edit') + '</a>';

        var closeBtn =
            '<button type="button" class="vtm-close-btn" data-bs-dismiss="modal" aria-label="Close">' +
            '<i class="ph ph-x"></i></button>';

        return '<div class="vtm-banner-inner">' +
            '<div class="vtm-banner-left">' +
                '<div class="vtm-banner-icon">' +
                    '<i class="ph ' + cfg.typeIcon + '"></i>' +
                '</div>' +
                '<div>' +
                    '<div class="vtm-doc-number">' + _esc(h.UniqueNumber || '—') + '</div>' +
                    '<div class="vtm-doc-meta">' + metaParts.join(' &nbsp;&middot;&nbsp; ') + '</div>' +
                '</div>' +
            '</div>' +
            '<div class="vtm-banner-right">' +
                (h.PlaceOfSupplyCode ? '<span class="badge bg-light text-secondary border vtm-pos-badge">POS: ' + _esc(h.PlaceOfSupplyCode) + ' – ' + _esc(h.PlaceOfSupplyName || '') + '</span>' : '') +
                _statusBadge(h.DocStatus) +
                editBtn +
                closeBtn +
            '</div>' +
        '</div>';
    }

    // ── Action panel helpers ───────────────────────────────────────────────────
    /**
     * @param {string} action
     * @param {string} icon   - full Phosphor class e.g. 'ph ph-note-pencil'
     * @param {string} label
     * @returns {string}
     */
    function _apBtn(action, icon, label) {
        return '<button type="button" class="vtm-ap-btn vtm-ap-btn--' + action + '" data-vtm-action="' + action + '">' +
            '<i class="' + icon + '"></i><span>' + _esc(label) + '</span></button>';
    }

    /**
     * @param {object} h - transaction header
     * @returns {string}
     */
    function _buildActionPanel(h) {
        var hasMobile  = !!(String(h.PartyMobile || '').trim());
        var hasEmail   = !!(String(h.PartyEmail  || '').trim());
        var docStatus  = String(h.DocStatus || '').toLowerCase();
        var isPending  = (docStatus === 'issued' || docStatus === 'partial');
        var isInvoice  = (parseInt(h.ModuleUID, 10) === 103);

        var commBtns = '';
        if (hasEmail)  commBtns += _apBtn('email',    'ph ph-envelope',    t('vm_act_email',    'Email'));
        if (hasMobile) commBtns += _apBtn('sms',      'ph ph-chat-dots',   t('act_send_sms',   'Send SMS'), 'd-none');
        if (hasMobile) commBtns += _apBtn('whatsapp', 'ph ph-whatsapp-logo',   'WhatsApp');
        if (hasEmail && isPending && isInvoice) {
            commBtns += _apBtn('send-reminder', 'ph ph-bell-ringing', 'Send Reminder');
        }

        var docBtns =
            _apBtn('print',    'ph ph-printer',  t('vm_act_print',    'Print')) +
            _apBtn('download', 'ph ph-download', t('vm_act_download', 'Download PDF')) +
            _apBtn('thermal',  'ph ph-receipt',  t('vm_act_thermal',  'Thermal'));

        return '<div class="vtm-action-panel"' +
            ' data-vtm-uid="'          + _esc(String(h.TransUID         || 0))    + '"' +
            ' data-vtm-module="'       + _esc(String(h.ModuleUID        || 0))    + '"' +
            ' data-vtm-party-uid="'    + _esc(String(h.PartyUID         || 0))    + '"' +
            ' data-vtm-party-type="'   + _esc(String(h.PartyType        || 'C'))  + '"' +
            ' data-vtm-party-name="'   + _esc(String(h.PartyName        || ''))   + '"' +
            ' data-vtm-email="'        + _esc(String(h.PartyEmail       || ''))   + '"' +
            ' data-vtm-mobile="'       + _esc(String(h.PartyMobile      || ''))   + '"' +
            ' data-vtm-cc="'           + _esc(String(h.PartyCountryCode || '91')) + '"' +
            ' data-vtm-doc="'          + _esc(String(h.UniqueNumber     || ''))   + '"' +
            ' data-vtm-transtype="'    + _esc(String(h.TransType        || ''))   + '"' +
            ' data-vtm-token="'        + _esc(String(h.TransToken       || ''))   + '"' +
            ' data-vtm-net-amount="'   + _esc(String(h.NetAmount        || 0))    + '"' +
            ' data-vtm-paid-amount="'  + _esc(String(h.PaidAmount       || 0))    + '"' +
            ' data-vtm-doc-date="'     + _esc(String(h.TransDate        || ''))   + '"' +
            ' data-vtm-validity="'     + _esc(String(h.ValidityDate     || ''))   + '"' +
            ' data-vtm-doc-status="'   + _esc(String(h.DocStatus        || ''))   + '"' +
            ' data-vtm-amount-words="' + _esc(String(h.AmountInWords    || ''))   + '">' +
            (commBtns
                ? '<div class="vtm-aph-row">' +
                      '<div class="vtm-ap-label">' + t('vm_ap_communication', 'Communication') + '</div>' +
                      '<div class="vtm-aph-btns">' + commBtns + '</div>' +
                  '</div>'
                : '') +
            '<div class="vtm-aph-row">' +
                '<div class="vtm-ap-label">' + t('vm_ap_print', 'Print') + '</div>' +
                '<div class="vtm-aph-btns">' + docBtns + '</div>' +
            '</div>' +
        '</div>';
    }

    // ── main builder (body only — banner already shown) ────────────────────────
    window._buildTransDetailHtml = function (resp, opts) {
        opts = opts || {};
        var h   = resp.Header  || {};
        var org = resp.OrgInfo || {};
        var cur = (org.CurrenySymbol || '&#8377;') + '&nbsp;';

        var partyLabel  = opts.partyLabel  || t('vm_party', 'Party');
        var hasPayments = !!opts.hasPayments;

        function _amt(n) { return cur + _smartDec(n); }
        function _n(n)   { return _smartDec(n); }

        var html = '<div>';

        // ── Party Details ──────────────────────────────────────────────────────
        var billAddr = _buildAddr(h.BillLine1, h.BillLine2, h.BillCity, h.BillState, h.BillPincode);
        var shipAddr = _buildAddr(h.ShipLine1, h.ShipLine2, h.ShipCity, h.ShipState, h.ShipPincode);

        var contactHtml = _cardLabel('ph ph-identification-card', t('vm_contact', 'Contact')) +
            '<div class="vtm-party-name">' + _esc(h.PartyName || '—') + '</div>';
        if (h.PartyArea) {
            contactHtml += '<div class="vtm-party-sub" style="margin-top:2px;">' +
                '<i class="ph ph-map-pin me-1 text-secondary"></i>' +
                '<span>' + _esc(h.PartyArea) + '</span>' +
                '</div>';
        }
        if (h.PartyMobile) {
            var _phoneDisplay = (h.PartyCountryCode ? _esc(h.PartyCountryCode) + ' ' : '') + _esc(h.PartyMobile);
            var _phoneCopy    = (h.PartyCountryCode || '') + h.PartyMobile;
            contactHtml += '<div class="vtm-party-sub">' +
                '<i class="ph ph-phone me-1 text-info"></i>' +
                '<span class="copy-mobile cursor-pointer" data-mobile="' + _esc(_phoneCopy) + '" title="Click to copy">' +
                _phoneDisplay + '</span>' +
                '</div>';
        }
        if (h.PartyGSTIN) {
            contactHtml += '<div class="vtm-party-gstin"><i class="ph ph-buildings me-1 text-purple"></i>GSTIN: <span>' + _esc(h.PartyGSTIN) + '</span></div>';
        }

        var partyCols = '<div class="col-sm-4 mb-2">' + _infoCard(contactHtml, 'vtm-info-card-cyan') + '</div>';
        if (billAddr) {
            var billHtml = _cardLabel('ph ph-house', t('vm_billing_address', 'Billing Address')) +
                '<div class="vtm-addr-text">' + billAddr + '</div>';
            partyCols += '<div class="col-sm-4 mb-2">' + _infoCard(billHtml, 'vtm-info-card-purple') + '</div>';
        }
        if (shipAddr) {
            var shipHtml = _cardLabel('ph ph-map-pin', t('vm_shipping_address', 'Shipping Address')) +
                '<div class="vtm-addr-text">' + shipAddr + '</div>';
            partyCols += '<div class="col-sm-4 mb-2">' + _infoCard(shipHtml, 'vtm-info-card-orange') + '</div>';
        }

        html += '<div class="vtm-section">' +
            _secHdr('ph ph-user-circle', partyLabel + ' Details', 'text-info') +
            '<div class="row g-2">' + partyCols + '</div>' +
            _buildActionPanel(h) +
        '</div>';

        // ── Products / Services ────────────────────────────────────────────────
        var itemRows = '';
        (resp.Items || []).forEach(function (item, i) {
            var cgstPct  = parseFloat(item.CGST  || 0);
            var sgstPct  = parseFloat(item.SGST  || 0);
            var igstPct  = parseFloat(item.IGST  || 0);
            var cgstAmt  = parseFloat(item.CgstAmount || 0);
            var sgstAmt  = parseFloat(item.SgstAmount || 0);
            var igstAmt  = parseFloat(item.IgstAmount || 0);
            var totalTax = cgstAmt + sgstAmt + igstAmt;

            var taxCell;
            if (igstPct > 0) {
                taxCell = '<span class="vtm-tax-igst">IGST ' + igstPct.toFixed(1) + '%</span>' +
                    '<br><span class="vtm-tax-amt">' + (totalTax > 0 ? _smartDec(totalTax) : '—') + '</span>';
            } else if (cgstPct > 0 || sgstPct > 0) {
                taxCell = '<span class="vtm-tax-cgst">CGST ' + cgstPct.toFixed(1) + '%</span>' +
                    ' + <span class="vtm-tax-sgst">SGST ' + sgstPct.toFixed(1) + '%</span>' +
                    '<br><span class="vtm-tax-amt">' + (totalTax > 0 ? _smartDec(totalTax) : '—') + '</span>';
            } else {
                taxCell = '<span class="text-muted">—</span>';
            }

            var discVal  = parseFloat(item.Discount || 0);
            var discCell = discVal > 0
                ? '<span class="vtm-disc-val">' + _n(discVal) + (parseInt(item.DiscountTypeUID, 10) === 2 ? '%' : '') + '</span>'
                : '<span class="text-muted">—</span>';

            itemRows +=
            '<tr>' +
                '<td class="text-center text-muted">' + (i + 1) + '</td>' +
                '<td>' +
                    '<div class="vtm-item-name">' + _esc(item.ProductName) + '</div>' +
                    (item.PartNumber ? '<div class="vtm-item-sub">Part# ' + _esc(item.PartNumber) + '</div>' : '') +
                    (item.HSNCode    ? '<div class="vtm-item-sub">HSN: '  + _esc(item.HSNCode)    + '</div>' : '') +
                    (item.VariantLabel ? '<div class="vtm-item-sub"><i class="ph ph-stack me-1"></i>' + _esc(item.VariantLabel) + '</div>' : (item.BrandName ? '<div class="vtm-item-sub"><i class="ph ph-tag me-1"></i>' + _esc(item.BrandName) + '</div>' : '')) +
                '</td>' +
                '<td class="text-center">' +
                    '<span class="fw-500 text-nowrap">' + _fmtQty(item.Quantity) + ' <span class="vtm-item-sub">' + _esc(item.PrimaryUnitName) + '</span></span>' +
                '</td>' +
                '<td class="text-end">' + _n(item.UnitPrice) + '</td>' +
                '<td class="text-end">' + discCell + '</td>' +
                '<td class="text-end fw-500">' + _n(item.TaxableAmount) + '</td>' +
                '<td>' + taxCell + '</td>' +
                '<td class="text-end fw-semibold">' + _n(item.NetAmount) + '</td>' +
            '</tr>';
        });

        html += '<div class="vtm-section">' +
            _secHdr('ph ph-package', t('vm_products_services', 'Products / Services'), 'text-warning') +
            '<div class="table-responsive">' +
            '<table class="table table-sm table-hover mb-0 vtm-items-table">' +
            '<thead class="vtm-items-thead"><tr>' +
                '<th class="text-center">#</th>' +
                '<th>' + t('vm_product', 'Product') + '</th>' +
                '<th class="text-center">' + t('col_qty', 'Qty') + '</th>' +
                '<th class="text-end">' + t('vm_rate', 'Rate') + '</th>' +
                '<th class="text-end">' + t('vm_disc', 'Disc') + '</th>' +
                '<th class="text-end">' + t('vm_taxable_amt', 'Taxable Amt') + '</th>' +
                '<th>Tax</th>' +
                '<th class="text-end">' + t('vm_net_amt', 'Net Amt') + '</th>' +
            '</tr></thead>' +
            '<tbody>' + itemRows + '</tbody>' +
            '</table></div>' +
        '</div>';

        // ── Amount Summary ─────────────────────────────────────────────────────
        var cgstTot  = parseFloat(h.CgstAmount || 0);
        var sgstTot  = parseFloat(h.SgstAmount || 0);
        var igstTot  = parseFloat(h.IgstAmount || 0);
        var taxTot   = parseFloat(h.TaxAmount  || 0);
        var discTot  = parseFloat(h.DiscountAmount || 0);
        var addChg   = parseFloat(h.AdditionalChargesTotal || 0);
        var roundOff = parseFloat(h.RoundOff || 0);

        var summRows = '';
        summRows += _summaryRow(t('vm_sub_total', 'Sub Total'), _amt(h.SubTotal));
        if (discTot > 0) {
            summRows += _summaryRow(
                '<i class="ph ph-minus-circle me-1"></i>Discount',
                '&minus;&nbsp;' + _amt(h.DiscountAmount), 'vtm-summary-disc'
            );
        }
        if (igstTot > 0) {
            summRows += _summaryRow(t('lbl_igst', 'IGST'), cur + _smartDec(h.IgstAmount));
        } else {
            if (cgstTot > 0) summRows += _summaryRow(t('lbl_cgst', 'CGST'), cur + _smartDec(h.CgstAmount));
            if (sgstTot > 0) summRows += _summaryRow(t('lbl_sgst', 'SGST'), cur + _smartDec(h.SgstAmount));
            if (taxTot > 0 && cgstTot === 0 && sgstTot === 0) summRows += _summaryRow('Tax', _amt(h.TaxAmount));
        }
        if (addChg   > 0) summRows += _summaryRow(t('vm_additional_charges', 'Additional Charges'), _amt(h.AdditionalChargesTotal));
        if (roundOff !== 0) summRows += _summaryRow(t('vm_round_off', 'Round Off'), cur + (roundOff >= 0 ? '+' : '') + _smartDec(roundOff));
        summRows += _summaryRow(
            t('vm_net_amount', 'Net Amount'),
            '<span class="vtm-net-val">' + _amt(h.NetAmount) + '</span>',
            'vtm-summary-net'
        );

        html += '<div class="vtm-section">' +
            _secHdr('ph ph-calculator', t('vm_amount_summary', 'Amount Summary'), 'text-success') +
            '<div class="row"><div class="col-md-5 ms-auto">' +
                '<table class="table table-sm mb-0 vtm-summary-table">' +
                '<tbody>' + summRows + '</tbody></table>' +
            '</div></div>' +
        '</div>';

        // ── Notes / Terms ──────────────────────────────────────────────────────
        if (h.Notes || h.TermsConditions) {
            html += '<div class="vtm-section-notes">';
            if (h.Notes) {
                html += '<div class="mb-2">' +
                    '<div class="vtm-notes-label"><i class="ph ph-note me-1"></i>Notes</div>' +
                    '<div class="vtm-notes-text">' + _escNl(h.Notes) + '</div>' +
                '</div>';
            }
            if (h.TermsConditions) {
                html += '<div' + (h.Notes ? ' class="mt-2"' : '') + '>' +
                    '<div class="vtm-notes-label"><i class="ph ph-file me-1"></i>Terms &amp; Conditions</div>' +
                    '<div class="vtm-terms-text">' + _escNl(h.TermsConditions) + '</div>' +
                '</div>';
            }
            html += '</div>';
        }

        // ── Cancellation Reason ────────────────────────────────────────────────
        if (h.DocStatus === 'Cancelled' && h.CancelReason) {
            html += '<div class="vtm-section-notes">' +
                '<div class="vtm-notes-label text-danger">' +
                '<i class="ph ph-x-circle me-1"></i>Cancellation Reason</div>' +
                '<div class="vtm-notes-text">' + _escNl(h.CancelReason) + '</div>' +
                '</div>';
        }

        // ── Payment Details ────────────────────────────────────────────────────
        if (hasPayments) {
            var payments  = resp.Payments  || [];
            var paidTotal = parseFloat(resp.PaidTotal || 0);
            var netAmt    = parseFloat(h.NetAmount    || 0);
            var balance   = Math.max(0, netAmt - paidTotal);
            var settled   = balance <= 0.001;

            function _pill(pillClass, iconCls, label, value) {
                return '<div class="vtm-pay-pill ' + pillClass + '">' +
                    '<i class="' + iconCls + '"></i>' +
                    '<span>' + label + ': ' + cur + _smartDec(value) + '</span></div>';
            }

            var paidPill = _pill('vtm-pay-pill-paid', 'ph ph-check-circle', t('vm_paid', 'Paid'), paidTotal);
            var balPill  = settled
                ? _pill('vtm-pay-pill-paid', 'ph ph-check-circle', t('vm_balance', 'Balance'), balance)
                : _pill('vtm-pay-pill-due',  'ph ph-warning-circle', t('vm_balance_due', 'Balance Due'), balance);

            var payRows = '';
            if (payments.length) {
                payments.forEach(function (p) {
                    var bankInfo = p.AccountName
                        ? _esc(p.AccountName) + (p.BankName ? ' / ' + _esc(p.BankName) : '')
                        : '—';
                    payRows +=
                    '<tr>' +
                        '<td>' + _fmtDate(p.PaymentDate || p.CreatedOn) + '</td>' +
                        '<td><span class="badge bg-light text-dark border vtm-pay-mode">' + _esc(p.PaymentTypeName || '—') + '</span></td>' +
                        '<td class="vtm-item-sub">' + bankInfo + '</td>' +
                        '<td class="text-muted vtm-item-sub">' + _esc(p.ReferenceNo || '—') + '</td>' +
                        '<td class="text-end fw-semibold">' + cur + _smartDec(p.Amount) + '</td>' +
                    '</tr>';
                });
            } else {
                payRows = '<tr><td colspan="5" class="text-center text-muted py-3">No payments recorded yet</td></tr>';
            }

            html += '<div class="vtm-section-last">' +
                _secHdr('ph ph-wallet', t('vm_payment_details', 'Payment Details'), 'text-purple') +
                '<div class="d-flex gap-3 mb-3 flex-wrap">' + paidPill + balPill + '</div>' +
                '<div class="table-responsive">' +
                '<table class="table table-sm table-hover mb-0 vtm-pay-table">' +
                '<thead class="vtm-pay-thead"><tr>' +
                '<th>Date</th><th>Mode</th><th>Account</th><th>Reference</th>' +
                '<th class="text-end">Amount</th></tr></thead>' +
                '<tbody>' + payRows + '</tbody>' +
                '</table></div>' +
            '</div>';
        } else {
            html += '<div class="vtm-spacer"></div>';
        }

        html += '</div>';
        return html;
    };

    // ── Type config ────────────────────────────────────────────────────────────
    var _typeConfig = {
        'quotation': {
            title      : t('type_quotation', 'Quotation') + ' Details',
            editPath   : '/quotations/edit/',
            dataKey    : '_quotLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-file',
            typeColor  : '#0891b2',
            typeBg     : '#e0f5fb',
            hasPayments: false,
            validLabel : t('vm_valid_until', 'Valid Until'),
            entityType : 'Quotation',
        },
        'invoice': {
            title      : t('type_invoice', 'Invoice') + ' Details',
            editPath   : '/invoices/edit/',
            dataKey    : '_invLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-receipt',
            typeColor  : '#0d6efd',
            typeBg     : '#e8f0fe',
            hasPayments: true,
            entityType : 'Invoice',
        },
        'purchase': {
            title      : t('type_purchase_bill', 'Purchase Bill') + ' Details',
            editPath   : '/purchases/edit/',
            dataKey    : '_purchLastPrintData',
            partyLabel : t('vm_vendor', 'Vendor'),
            typeIcon   : 'ph-shopping-cart',
            typeColor  : '#6f42c1',
            typeBg     : '#f0ebff',
            hasPayments: true,
            validLabel : t('vm_bill_due', 'Bill Due'),
            entityType : 'Purchase',
        },
        'salesorder': {
            title      : t('type_sales_order', 'Sales Order') + ' Details',
            editPath   : '/salesorders/edit/',
            dataKey    : '_soLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-storefront',
            typeColor  : '#d97706',
            typeBg     : '#fff8e1',
            hasPayments: false,
            validLabel : t('vm_exp_delivery', 'Expected Delivery'),
            entityType : 'SalesOrder',
        },
        'purchaseorder': {
            title      : t('type_purchase_order', 'Purchase Order') + ' Details',
            editPath   : '/purchaseorders/edit/',
            dataKey    : '_poLastPrintData',
            partyLabel : t('vm_vendor', 'Vendor'),
            typeIcon   : 'ph-tag',
            typeColor  : '#0f766e',
            typeBg     : '#e0f5f2',
            hasPayments: false,
            validLabel : t('vm_exp_delivery', 'Expected Delivery'),
            entityType : 'PurchaseOrder',
        },
        'salesreturn': {
            title      : 'Sales Return Details',
            editPath   : '/salesreturns/edit/',
            dataKey    : '_srLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-arrow-u-up-left',
            typeColor  : '#0891b2',
            typeBg     : '#e0f5fb',
            hasPayments: false,
            entityType : 'SalesReturn',
        },
        'creditnote': {
            title      : 'Credit Note Details',
            editPath   : '/creditnotes/edit/',
            dataKey    : '_cnLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-credit-card',
            typeColor  : '#0891b2',
            typeBg     : '#e0f5fb',
            hasPayments: false,
            entityType : 'CreditNote',
        },
        'purchasereturn': {
            title      : 'Purchase Return Details',
            editPath   : '/purchasereturns/edit/',
            dataKey    : '_prLastPrintData',
            partyLabel : t('vm_vendor', 'Vendor'),
            typeIcon   : 'ph-arrow-u-up-left',
            typeColor  : '#d97706',
            typeBg     : '#fff8e1',
            hasPayments: false,
            entityType : 'PurchaseReturn',
        },
        'deliverychallan': {
            title      : 'Delivery Challan Details',
            editPath   : '/deliverychallan/edit/',
            dataKey    : '_dcLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-package',
            typeColor  : '#16a34a',
            typeBg     : '#dcfce7',
            hasPayments: false,
            validLabel : t('vm_exp_return', 'Expected Return'),
            entityType : 'DeliveryChallan',
        },
        'proformainvoice': {
            title      : 'Pro Forma Invoice Details',
            editPath   : '/proforma/edit/',
            dataKey    : '_pfLastPrintData',
            partyLabel : t('vm_customer', 'Customer'),
            typeIcon   : 'ph-file',
            typeColor  : '#7c3aed',
            typeBg     : '#ede9fe',
            hasPayments: false,
            validLabel : t('vm_valid_until', 'Valid Until'),
            entityType : 'ProformaInvoice',
        },
    };

    // ── Attachment section ─────────────────────────────────────────────────────
    function _buildAttachSectionHtml(attachments) {
        if (!attachments || !attachments.length) return '';
        var cdnUrl = (typeof CDN_URL !== 'undefined' && CDN_URL) ? CDN_URL : '';
        var cards = '';
        attachments.forEach(function (a) {
            var name     = a.FileName || '';
            var safeName = $('<span>').text(name).html();
            var fullUrl  = cdnUrl + (a.FilePath || '');
            var encUrl   = encodeURIComponent(fullUrl);
            var isImg    = /image\//i.test(a.FileType || '') || /\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i.test(name);
            var isPdf    = /pdf/i.test(a.FileType || '') || /\.pdf$/i.test(name);
            var previewType = isImg ? 'img' : (isPdf ? 'pdf' : 'file');
            var iconCls  = isImg ? 'ph ph-image text-success' : (isPdf ? 'ph ph-file-pdf text-danger' : 'ph ph-file text-secondary');
            var bgClass  = isImg ? 'bg-success bg-opacity-10' : (isPdf ? 'bg-danger bg-opacity-10' : 'bg-light');

            cards +=
            '<div class="col-6 col-sm-4 col-md-3">' +
                '<div class="vtm-attach-card border ' + bgClass + '" ' +
                'onclick="typeof _openAttachPreview===\'function\' && _openAttachPreview(\'' + encUrl + '\',\'' + previewType + '\',\'' + safeName.replace(/'/g, "\\'") + '\')">' +
                    (isImg
                        ? '<img src="' + $('<span>').text(fullUrl).html() + '" class="w-100" style="height:80px;object-fit:cover;display:block;" loading="lazy" alt="' + safeName + '">'
                        : '<div class="d-flex align-items-center justify-content-center" style="height:80px;"><i class="' + iconCls + ' fs-1"></i></div>'
                    ) +
                    '<div class="vtm-attach-name" title="' + safeName + '">' + safeName + '</div>' +
                '</div>' +
            '</div>';
        });
        return '<div class="vtm-section-last">' +
            _secHdr('ph ph-paperclip', t('vm_attachments', 'Attachments') + ' (' + attachments.length + ')', 'text-secondary') +
            '<div class="row g-2">' + cards + '</div>' +
        '</div>';
    }

    // ── History tab helpers ────────────────────────────────────────────────────
    function _spinnerHtml() {
        return '<div class="d-flex justify-content-center py-5"><div class="spinner-border text-primary"></div></div>';
    }

    /**
     * @param {Array} items - Audit log entries
     * @returns {string}
     */
    function _buildAuditRows(items) {
        if (!items || !items.length) {
            return '<tr><td colspan="4" class="text-center text-muted py-3">No audit history found</td></tr>';
        }
        var rows = '';
        items.forEach(function (a) {
            rows += '<tr>' +
                '<td class="vtm-item-sub">' + _fmtDate(a.ActionDate || a.CreatedOn) + '</td>' +
                '<td><span class="badge bg-light text-dark border">' + _esc(a.ActionType || a.Action || '—') + '</span></td>' +
                '<td>' + _esc(a.Summary || a.Reference || '—') + '</td>' +
                '<td class="vtm-item-sub">' + _esc(a.UserName || '—') + '</td>' +
            '</tr>';
        });
        return rows;
    }

    /**
     * @param {Array} items - Communication log entries
     * @returns {string}
     */
    function _buildCommRows(items) {
        if (!items || !items.length) {
            return '<tr><td colspan="5" class="text-center text-muted py-3">No communications found</td></tr>';
        }
        var rows = '';
        items.forEach(function (c) {
            var stCls  = c.SentType === 'Send' ? 'bg-primary' : (c.SentType === 'Manual' ? 'bg-warning text-dark' : 'bg-secondary');
            var staCls = c.Status  === 'Sent'  ? 'bg-success' : 'bg-danger';
            rows += '<tr>' +
                '<td class="vtm-item-sub">' + _fmtDate(c.SentOn) + '</td>' +
                '<td>' +
                    '<span class="badge ' + stCls + ' me-1">' + _esc(c.SentType || '—') + '</span>' +
                    '<span class="badge bg-light text-secondary border">' + _esc(c.CommType || '—') + '</span>' +
                '</td>' +
                '<td class="vtm-item-sub">' + _esc(c.RecipientContact || c.RecipientName || '—') + '</td>' +
                '<td class="vtm-item-sub">' + _esc(c.Subject || '—') + '</td>' +
                '<td><span class="badge ' + staCls + '">' + _esc(c.Status || '—') + '</span></td>' +
            '</tr>';
        });
        return rows;
    }

    /**
     * Wraps detail HTML in a tab structure with lazy Audit Log and Communications tabs.
     * @param {number} uid
     * @param {number} moduleUID
     * @param {string} entityType
     * @param {string} detailHtml
     * @returns {string}
     */
    function _buildTabWrapperHtml(uid, moduleUID, entityType, detailHtml) {
        return '<div class="vtm-hist-wrapper" data-uid="' + uid + '" data-module="' + moduleUID + '" data-entity-type="' + _esc(entityType) + '">' +
            '<ul class="nav vtm-hist-nav" id="vtmHistTabs" role="tablist">' +
                '<li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#vtmTabDetails" type="button" role="tab">' +
                    '<i class="ph ph-file-text me-1"></i>Details</button></li>' +
                '<li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#vtmTabAudit" type="button" role="tab" data-loaded="0">' +
                    '<i class="ph ph-clock-clockwise me-1"></i>Audit Log</button></li>' +
                '<li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#vtmTabComm" type="button" role="tab" data-loaded="0">' +
                    '<i class="ph ph-chat-dots me-1"></i>Communications</button></li>' +
            '</ul>' +
            '<div class="tab-content">' +
                '<div class="tab-pane fade show active" id="vtmTabDetails" role="tabpanel">' + detailHtml + '</div>' +
                '<div class="tab-pane fade" id="vtmTabAudit" role="tabpanel">' + _spinnerHtml() + '</div>' +
                '<div class="tab-pane fade" id="vtmTabComm" role="tabpanel">' + _spinnerHtml() + '</div>' +
            '</div>' +
        '</div>';
    }

    // ── History tab lazy-load ──────────────────────────────────────────────────
    $(document).on('show.bs.tab', '#viewTransModal [data-bs-toggle="tab"]', function () {
        var $btn   = $(this);
        var target = $btn.attr('data-bs-target');
        if (target === '#vtmTabDetails') return;
        if ($btn.data('loaded')) return;
        $btn.data('loaded', 1);

        var $w     = $btn.closest('.vtm-hist-wrapper');
        var uid    = parseInt($w.data('uid'),          10) || 0;
        var mod    = parseInt($w.data('module'),       10) || 0;
        var eType  = String($w.data('entity-type')    || '');
        var orgId  = parseInt(JwtData.Org.OrgUID,      10);
        var $pane  = $(target);

        if (target === '#vtmTabAudit') {
            $.ajax({
                url    : global_services_url + 'api/activitylog/getEntityHistory',
                method : 'GET',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { orgId: orgId, EntityUID: uid, EntityType: eType },
            }).done(function (r) {
                var items = (r && Array.isArray(r.Data)) ? r.Data : [];
                $pane.html(
                    '<div class="table-responsive px-2 py-2">' +
                    '<table class="table table-sm table-hover mb-0 vtm-hist-table">' +
                    '<thead><tr><th>Date</th><th>Action</th><th>Summary</th><th>User</th></tr></thead>' +
                    '<tbody>' + _buildAuditRows(items) + '</tbody>' +
                    '</table></div>'
                );
            }).fail(function () {
                $pane.html('<div class="alert alert-warning m-3">Could not load audit history.</div>');
            });

        } else if (target === '#vtmTabComm') {
            $.ajax({
                url    : global_services_url + 'api/activitylog/getCommLog',
                method : 'GET',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { orgId: orgId, ModuleUID: mod, EntityUID: uid },
            }).done(function (r) {
                var items = (r && Array.isArray(r.Data)) ? r.Data : [];
                $pane.html(
                    '<div class="table-responsive px-2 py-2">' +
                    '<table class="table table-sm table-hover mb-0 vtm-hist-table">' +
                    '<thead><tr><th>Date</th><th>Type</th><th>Recipient</th><th>Subject</th><th>Status</th></tr></thead>' +
                    '<tbody>' + _buildCommRows(items) + '</tbody>' +
                    '</table></div>'
                );
            }).fail(function () {
                $pane.html('<div class="alert alert-warning m-3">Could not load communication history.</div>');
            });
        }
    });

    // ── Action panel click handler ─────────────────────────────────────────────
    $(document).on('click', '#viewTransModal [data-vtm-action]', function () {
        var action    = String($(this).data('vtm-action') || '');
        var $p        = $(this).closest('.vtm-action-panel');
        var uid       = parseInt($p.data('vtm-uid'),        10) || 0;
        var moduleUID = parseInt($p.data('vtm-module'),     10) || 0;
        var partyUID  = parseInt($p.data('vtm-party-uid'), 10) || 0;
        var rawType   = String($p.data('vtm-party-type')   || 'C');
        var partyType = rawType === 'S' ? 'Vendor' : 'Customer';
        var partyName = String($p.data('vtm-party-name')   || '');
        var email     = String($p.data('vtm-email')        || '');
        var mobile    = String($p.data('vtm-mobile')       || '');
        var cc        = String($p.data('vtm-cc')           || '91');
        var docNum    = String($p.data('vtm-doc')          || '');
        var transType = String($p.data('vtm-transtype')    || 'Document');

        var commRowData = {
            partyName:    partyName,
            docNumber:    docNum,
            docType:      transType,
            netAmount:    parseFloat($p.data('vtm-net-amount')   || 0),
            paidAmount:   parseFloat($p.data('vtm-paid-amount')  || 0),
            docDate:      String($p.data('vtm-doc-date')         || ''),
            validityDate: String($p.data('vtm-validity')         || ''),
            docStatus:    String($p.data('vtm-doc-status')       || ''),
            transToken:   String($p.data('vtm-token')            || ''),
            amountWords:  String($p.data('vtm-amount-words')     || ''),
            pdfPath:      '',
        };

        switch (action) {
            case 'email':
            case 'sms': {
                var commType2 = action === 'email' ? 'Email' : 'SMS';
                $('#viewTransModal').modal('hide');
                $('#SendCommModal').one('hidden.bs.modal.vtm', function () {
                    $('#viewTransModal').modal('show');
                });
                openCommModal(commType2, partyType, [partyUID], [partyName], [mobile], [email],
                    { moduleUID: moduleUID, recordUID: uid, rowData: commRowData });
                break;
            }

            case 'whatsapp': {
                var mob   = mobile.replace(/[^0-9+]/g, '');
                var cCode = cc.replace(/[^0-9]/g, '');
                var waNum = mob.startsWith('+') ? mob.replace('+', '') : (cCode + mob);
                var msg   = 'Dear ' + partyName + ',\n\nPlease find your ' + transType +
                            ' details:\n' + docNum + '\n\nThank you for your business!';
                window.open('https://wa.me/' + waNum + '?text=' + encodeURIComponent(msg), '_blank');
                break;
            }

            case 'print':
                if (typeof openA4PrintByUID === 'function') {
                    $('#viewTransModal').modal('hide');
                    openA4PrintByUID(uid, moduleUID, 'a4', function () {
                        $('#viewTransModal').modal('show');
                    });
                }
                break;

            case 'download':
                _submitDownloadPdf(uid, moduleUID);
                break;

            case 'thermal':
                if (typeof openThermalPrintByUID === 'function') {
                    $('#viewTransModal').modal('hide');
                    openThermalPrintByUID(uid, moduleUID, function () {
                        $('#viewTransModal').modal('show');
                    });
                }
                break;

            case 'send-reminder':
                if (typeof openSendReminderModal === 'function') {
                    $('#viewTransModal').modal('hide');
                    $('#invSendReminderModal').one('hidden.bs.modal', function () {
                        $('#viewTransModal').modal('show');
                    });
                    openSendReminderModal(uid, email, partyName);
                }
                break;
        }
    });

    // ── Click handler ──────────────────────────────────────────────────────────
    $(document).on('click', '.viewTransaction', function () {
        var uid       = $(this).data('uid');
        var moduleUID = $(this).data('module');
        var type      = $(this).data('type');
        var cfg       = _typeConfig[type];
        if (!cfg || !uid || !moduleUID) return;

        // Set CSS variables for banner colour
        var $modal = $('#viewTransModal');
        $modal[0].style.setProperty('--vtm-color', cfg.typeColor);
        $modal[0].style.setProperty('--vtm-bg',    cfg.typeBg);
        $modal[0].style.setProperty('--vtm-icon-bg', cfg.typeColor + '22');

        // Set edit href; hide Edit button by default until Permissions.CanEdit confirmed by AJAX
        $('#viewTransEditBtn').attr('href', cfg.editPath + uid).data('hide-edit', true);

        // Build instant header from data attrs embedded in the row link
        var quickHeader = {
            UniqueNumber: $(this).data('number') || $(this).text().trim(),
            TransDate   : $(this).data('date')   || '',
            DocStatus   : $(this).data('status') || '',
        };
        var $hdr = $('#viewTransModalHeader');
        $hdr.html(_buildBannerHtml(quickHeader, cfg)).removeClass('d-none');

        // Show spinner in body while AJAX loads
        $('#viewTransModalBody').html(
            '<div class="d-flex justify-content-center align-items-center py-5">' +
            '<div class="spinner-border text-primary"></div></div>'
        );

        // Show modal immediately — header already visible
        $modal.modal('show');
        ajaxLoading(0);

        $.ajax({
            url    : global_services_url + 'api/transactions/getTransactionDetail',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), TransUID: uid, ModuleUID: moduleUID, PrintType: 'view' },
        }).done(function (resp) {
            ajaxLoading(1);
            if (resp.Error) {
                $('#viewTransModalBody').html('<div class="alert alert-danger m-3">' + _esc(resp.Message || 'Error loading details.') + '</div>');
                return;
            }
            window[cfg.dataKey] = resp;

            // Apply edit-button visibility from server Permissions before rebuilding the banner
            var canEdit = resp.Permissions && resp.Permissions.CanEdit === true;
            $('#viewTransEditBtn').data('hide-edit', !canEdit);

            // Replace quick header with full data (adds PlaceOfSupply, Reference, ValidityDate)
            $hdr.html(_buildBannerHtml(resp.Header || {}, cfg)).removeClass('d-none');

            // Populate body
            var bodyHtml = _buildTransDetailHtml(resp, cfg);

            // Append attachments if present (already included in the same response)
            if (resp.Attachments && resp.Attachments.length > 0) {
                bodyHtml += _buildAttachSectionHtml(resp.Attachments);
            }

            // Wrap in tab structure (Details / Audit Log / Communications)
            $('#viewTransModalBody').html(
                _buildTabWrapperHtml(uid, moduleUID, cfg.entityType || '', bodyHtml)
            );

        }).fail(function () {
            ajaxLoading(1);
            $('#viewTransModalBody').html('<div class="alert alert-danger m-3">Failed to load transaction details.</div>');
        });
    });

}());
