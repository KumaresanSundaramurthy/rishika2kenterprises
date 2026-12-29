// ── Invoice form — init, submit, and sticky bar ───────────────────────────────
// PHP data is injected by form.php as window._transFormData before this file loads.

var _cfg = window._transFormData || {};

// Globals — kept at file scope because other transaction scripts reference them
const EnableStorage    = !!_cfg.enableStorage;
const EnableCostCenter = !!_cfg.enableCostCenter;
var _formModuleUID     = _cfg.moduleUID  || 0;
var _isEdit            = !!_cfg.isEdit;
var _isDraftEdit       = !!_cfg.isDraftEdit;
var _orgState          = _cfg.orgState   || '';
var _upstashUrl        = _cfg.upstashUrl || '';
var _upstashReadToken  = _cfg.upstashToken  || '';
var _custCacheKey      = _cfg.custCacheKey  || '';
var _returnTab         = _cfg.returnTab     || '';
var _returnPage        = _cfg.returnPage    || 1;
let imgData;
var _isDirty      = false;
var _isPopulating = false;

// Derived locals
var _editData         = _isEdit ? (_cfg.editData || {}) : {};
var _custState        = _isEdit ? (_editData.custState || '') : '';

var _editItems        = _isEdit ? (_editData.items     || []) : [];
var _paidAmount       = _isEdit ? (_editData.paidAmount || 0) : 0;
var _fromSO           = !_isEdit ? (_cfg.fromSO           || null) : null;
var _fromSOItems      = !_isEdit ? (_cfg.fromSOItems       || [])  : [];
var _fromQuotation    = !_isEdit ? (_cfg.fromQuotation     || null) : null;
var _fromQuotItems    = !_isEdit ? (_cfg.fromQuotItems     || [])   : [];
var _fromChallan      = !_isEdit ? (_cfg.fromChallan       || null) : null;
var _fromChallanItems = !_isEdit ? (_cfg.fromChallanItems  || [])   : [];

/* Cost Centers — load on page init to populate #transCostCenter */
var _transCostCentersLoaded = false;

/**
 * @returns {void}
 */
function _loadTransCostCenters() {
    if (_transCostCentersLoaded) return;
    var cacheKey = typeof UpstashService !== 'undefined' ? UpstashService.orgKey('cost-centers') : null;
    var _fill = function (list) {
        if (_transCostCentersLoaded) return;
        _transCostCentersLoaded = true;
        var $sel = $('#transCostCenter');
        var cur  = $sel.val();
        $sel.find('option:not(:first)').remove();
        list.forEach(function (cc) {
            $sel.append(new Option(cc.Name, cc.CostCenterUID));
        });
        if (cur) {
            $sel.val(cur);
        } else {
            var def = list.find(function (cc) { return parseInt(cc.IsDefault || 0, 10) === 1; });
            if (def) $sel.val(def.CostCenterUID);
        }
    };
    var _ajax = function () {
        $.ajax({
            url    : global_services_url + 'api/cost-centers/getList',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
            success: function (resp) { if (!resp.Error && Array.isArray(resp.Data)) _fill(resp.Data); }
        });
    };
    if (cacheKey && typeof UpstashService !== 'undefined' && UpstashService.isEnabled()) {
        UpstashService.get(cacheKey).then(function (cached) {
            if (Array.isArray(cached) && cached.length) { _fill(cached); } else { _ajax(); }
        }).catch(_ajax);
    } else {
        _ajax();
    }
}

$(function () {
    'use strict';
    _isPopulating = true;

    searchCustomers('customerSearch');

    if (!_isEdit) {
        /**
         * @param {number} oaTotal
         * @param {Array}  oaRecords
         * @param {number} customerUID
         * @param {number} advTotal
         * @param {number} cnTotal
         * @returns {void}
         */
        window._showOnAccountBanner = function (oaTotal, oaRecords, customerUID, advTotal, cnTotal) {
            window._showCreditsBadges(oaTotal, advTotal, cnTotal);
            if (typeof window._cnUpdateBanner === 'function') {
                window._cnUpdateBanner(customerUID, cnTotal);
            }
        };

        $(document).on('click', '#creditNoteBadge', function () {
            var custUID = parseInt($('#customerSearch').val(), 10) || 0;
            if (!custUID) return;
            var modal    = bootstrap.Modal.getOrCreateInstance(document.getElementById('creditNoteDetailModal'));
            var $loading = $('#cnDetailLoading');
            var $content = $('#cnDetailContent');
            $loading.removeClass('d-none');
            $content.addClass('d-none');
            $('#cnDetailSummary').text('');
            modal.show();
            var _prevAjax = (typeof AjaxLoading !== 'undefined') ? AjaxLoading : 1;
            if (typeof ajaxLoading === 'function') ajaxLoading(0);
            $.ajax({
                url    : global_services_url + 'api/payments/getCustomerCreditNoteDetail',
                method : 'GET',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), PartyUID: custUID },
                success: function (resp) {
                    if (typeof AjaxLoading !== 'undefined') AjaxLoading = _prevAjax;
                    $loading.addClass('d-none');
                    if (resp && !resp.Error) {
                        _renderCreditNoteDetail(resp);
                        $content.removeClass('d-none');
                    } else {
                        $loading.html('<span class="text-danger small">Failed to load credit notes.</span>').removeClass('d-none');
                    }
                }
            }).fail(function () {
                if (typeof AjaxLoading !== 'undefined') AjaxLoading = _prevAjax;
                $loading.html('<span class="text-danger small">Server error. Please try again.</span>').removeClass('d-none');
            });
        });

        $(document).on('click', '#onAccountIndicator', function () {
            var custUID = parseInt($('#customerSearch').val(), 10) || 0;
            if (!custUID) return;
            var modal    = bootstrap.Modal.getOrCreateInstance(document.getElementById('creditsDetailModal'));
            var $loading = $('#credDetailLoading');
            var $content = $('#credDetailContent');
            $loading.removeClass('d-none');
            $content.addClass('d-none');
            $('#credDetailSummary').text('');
            modal.show();
            // Suppress global overlay — modal has its own spinner
            var _prevAjax = (typeof AjaxLoading !== 'undefined') ? AjaxLoading : 1;
            if (typeof ajaxLoading === 'function') ajaxLoading(0);
            $.ajax({
                url    : global_services_url + 'api/payments/getCustomerCreditsDetail',
                method : 'GET',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), PartyUID: custUID },
                success: function (resp) {
                    if (typeof AjaxLoading !== 'undefined') AjaxLoading = _prevAjax;
                    $loading.addClass('d-none');
                    if (resp && !resp.Error) {
                        _renderCreditsDetail(resp);
                        $content.removeClass('d-none');
                    } else {
                        $loading.html('<span class="text-danger small">Failed to load credits.</span>').removeClass('d-none');
                    }
                }
            }).fail(function () {
                if (typeof AjaxLoading !== 'undefined') AjaxLoading = _prevAjax;
                $loading.html('<span class="text-danger small">Server error. Please try again.</span>').removeClass('d-none');
            });
        });
    }

    if (!_isEdit || _isDraftEdit) {
        transDatePickr('#transDate_disp', '#transDate', false, false, true, true, '');
    }
    transDatePickr('#dueDate_disp', '#dueDate', false, false, false, false, (_isEdit && !_isDraftEdit) ? '' : '#transDate');

    if (!_isEdit) {
        var _dueDatePicker   = document.querySelector('#dueDate')   ? document.querySelector('#dueDate')._flatpickr   : null;
        var _transDatePicker = document.querySelector('#transDate') ? document.querySelector('#transDate')._flatpickr : null;
        if (_dueDatePicker && _transDatePicker) {
            document.querySelector('#transDate').addEventListener('change', function () {
                if (_transDatePicker.selectedDates[0]) {
                    var _dueDays = (typeof _invDueDays === 'number' && _invDueDays > 0) ? _invDueDays : 30;
                    var _newDue  = new Date(_transDatePicker.selectedDates[0].getTime() + _dueDays * 86400000);
                    _dueDatePicker.setDate(_newDue, true);
                }
            });
        }
    }

    if (_isEdit) {
        initTooltips();
        renderTransAttachmentsFromData(_editData.attachments || []);
        if (_editData.custUID > 0) {
            var _custLabel = _editData.custName || '';
            if (_editData.custArea)   _custLabel += ', ' + _editData.custArea;
            if (_editData.custMobile) _custLabel += ' (' + _editData.custMobile + ')';
            $('#customerSearch')
                .append(new Option(_custLabel, _editData.custUID, true, true))
                .trigger('change');

            // Populate address strip from PHP-supplied billing address
            (function () {
                var _aLines = [_editData.custBillLine1, _editData.custBillLine2].filter(Boolean).join(', ');
                var _aLoc   = [_editData.custBillCity, _editData.custBillState].filter(Boolean).join(', ');
                if (_editData.custBillPincode) _aLoc += ' – ' + _editData.custBillPincode;
                var _aText  = [_aLines, _aLoc].filter(Boolean).join(' · ');
                if (_aText) { $('#customerAddressBox').find('span').text(_aText).end().removeClass('d-none'); }
            }());
            window._currentCustAddr = {
                customerUID : _editData.custUID        || 0,
                Line1       : _editData.custBillLine1   || '',
                Line2       : _editData.custBillLine2   || '',
                City        : _editData.custBillCity    || '',
                State       : _editData.custBillState   || '',
                Pincode     : _editData.custBillPincode || '',
            };
            // select2:select never fires on programmatic population, so manually
            // restore the customer indicator badges (inter-state, credits, price list chip).
            (function _restoreEditIndicators() {
                var uid = _editData.custUID;
                // Immediately show inter-state badge using PHP-supplied customer state
                if (typeof _showCustTypeIndicator === 'function') {
                    _showCustTypeIndicator({ countryISO2: 'IN', address: { State: _editData.custState || '' } });
                }
                // Show price list chip baseline (no prices re-applied on edit)
                if (typeof _plShowNoneChip === 'function') { _plShowNoneChip(); }
                // Fetch the customer cache entry for accurate credits + country ISO2
                if (typeof UpstashService === 'undefined' || !UpstashService.isEnabled()) return;
                UpstashService.hget(UpstashService.orgKey('customers'), String(uid)).then(function (c) {
                    if (!c) return;
                    var addr = null;
                    if (Array.isArray(c.Address) && c.Address.length) {
                        addr = c.Address[0];
                        c.Address.forEach(function (a) { if (a.AddressType === 'Billing') addr = a; });
                    }
                    if (typeof _showCustTypeIndicator === 'function') {
                        _showCustTypeIndicator({
                            countryISO2: c.CountryISO2 || 'IN',
                            address: addr ? { State: addr.StateText || '' } : { State: _editData.custState || '' },
                        });
                    }
                    var cnTotal = parseFloat(c.CreditNoteTotal || 0);
                    if (typeof _showOnAccountBanner === 'function') {
                        _showOnAccountBanner(
                            parseFloat(c.OnAccountBalance || 0),
                            c.OnAccountRecords || [],
                            uid,
                            parseFloat(c.AdvanceTotal || 0),
                            cnTotal
                        );
                    }
                    if (_isDraftEdit && typeof window._cnUpdateBanner === 'function') {
                        window._cnUpdateBanner(uid, cnTotal);
                    }
                    // Pre-populate the Reserved CN strip on draft edit
                    if (_isDraftEdit && _editData.draftCN && typeof window._cnPrePopulate === 'function') {
                        var dcn = _editData.draftCN;
                        window._cnPrePopulate(dcn.uid, dcn.number, dcn.amount, dcn.type || '');
                    }
                }).catch(function () {});
            }());

            if (!_isDraftEdit) {
                $('#customerSearch')
                    .on('select2:opening',  function (e) { e.preventDefault(); })
                    .on('select2:clearing', function (e) { e.preventDefault(); });
                $('#customerSearch').data('select2').$container.addClass('select2-party-readonly');
            }
        }
        $('#extraDiscount').val(_editData.extraDiscAmount || 0);
        var $extDT = $('#extDiscountType');
        if ($extDT.children('option').length) {
            if (typeof billManager !== 'undefined' && billManager && billManager.summary && billManager.summary.extra) {
                billManager.summary.extra.discountType = (_editData.extraDiscType || '').toLowerCase();
            }
            $extDT.val(_editData.extraDiscType || '').trigger('change');
        } else {
            $extDT.data('r2kPendingVal', _editData.extraDiscType || '');
        }
        $('#globalDiscount').val(_editData.globalDiscPercent || 0).trigger('input');

        if (typeof billManager !== 'undefined' && _orgState && _custState) {
            billManager.isInterState = (_custState.trim().toLowerCase() !== _orgState.trim().toLowerCase());
        }

        if (typeof billManager !== 'undefined' && Array.isArray(_editItems) && _editItems.length > 0) {
            billManager.batchAdd(_editItems, null);
            $('#btnClearCart').removeClass('d-none');
            if (_editItems.length >= 2) { $('#chkReverseOrder').closest('.form-check-inline').removeClass('d-none'); }
        }

        if (_paidAmount > 0) {
            var $_paidWarn = $('<div id="r2kPaidAmtWarn" class="r2k-paid-warn-header d-none">' +
                '<i class="ph ph-warning-circle"></i><span id="r2kPaidAmtWarnMsg"></span>' +
            '</div>');
            $('#transHeaderInfo').after($_paidWarn);

            /**
             * Shows or hides the paid-amount warning based on the current grand total.
             * @returns {void}
             */
            function _checkPaidAmountGuard() {
                var bm         = typeof billManager !== 'undefined' ? billManager : null;
                var grandTotal = bm && bm.summary && bm.summary.totals ? (bm.summary.totals.grandTotal || 0) : 0;
                var cur        = genSettings.CurrenySymbol || '₹';
                var dec        = 2;
                if (grandTotal < _paidAmount) {
                    var shortfall = smartDecimal(Math.abs(_paidAmount - grandTotal), dec, true);
                    $('#r2kPaidAmtWarnMsg').text(
                        'Total (' + cur + ' ' + smartDecimal(grandTotal, dec, true) + ') is below the paid amount (' +
                        cur + ' ' + smartDecimal(_paidAmount, dec, true) + '). Needs ' + cur + ' ' + shortfall + ' more.'
                    );
                    $('#r2kPaidAmtWarn').removeClass('d-none');
                } else {
                    $('#r2kPaidAmtWarn').addClass('d-none');
                }
            }

            $(document).on('r2k:billTotalsUpdated', _checkPaidAmountGuard);
            _checkPaidAmountGuard();
        }

    } else {
        var _sourceData  = _fromSO || _fromQuotation || _fromChallan;
        var _sourceItems = _fromSO ? _fromSOItems : (_fromQuotation ? _fromQuotItems : _fromChallanItems);

        if (_sourceData && _sourceData.uid > 0) {
            if (_sourceData.customer > 0) {
                var _invCustLabel = _sourceData.customerName;
                if (_sourceData.customerArea)   _invCustLabel += ', '   + _sourceData.customerArea;
                if (_sourceData.customerMobile) _invCustLabel += ' (' + _sourceData.customerMobile + ')';
                $('#customerSearch').append(new Option(_invCustLabel, _sourceData.customer, true, true)).trigger('change');
            }
            if (typeof billManager !== 'undefined' && typeof formationTableBillItems === 'function'
                    && Array.isArray(_sourceItems) && _sourceItems.length > 0) {
                $('#billTableBody').empty();
                billManager.batchAdd(_sourceItems, formationTableBillItems);
            }
        }
    }

    _isPopulating = false;

    if (EnableCostCenter) _loadTransCostCenters();

    var _formId = _cfg.formId || 'invForm';
    var $form   = $('#' + _formId);
    if ($form.length) {

        $form.on('submit', function (e) {
            e.preventDefault();

            if (typeof AutoDraft !== 'undefined') AutoDraft.cancel();
            if (typeof AutoDraft !== 'undefined' && AutoDraft.isBusy()) return;

            var $btn     = $('button[type="submit"][name="action"]:focus, button[type="submit"][name="action"].active-submit', $form);
            var action   = _resolveFormAction($btn.val() || 'save');
            var csrfName = $form.data('csrf');
            var csrfVal  = $form.data('csrf-value');

            var customerUID = parseInt($('#customerSearch').val(), 10);
            if (!customerUID || customerUID <= 0) return showFormError('Please select a customer.');

            if (!_isEdit && action !== 'draft') {
                var prefixUID = parseInt($('#transPrefixSelect').val(), 10);
                if (!prefixUID || prefixUID <= 0) return showFormError('Please select an invoice prefix.');

                var transNumber = $.trim($('#transNumber').val());
                if (!transNumber || parseInt(transNumber, 10) <= 0) return showFormError('Transaction number must be greater than 0.');
            }

            var transDate = $.trim($('[name="transDate"]').val());
            if (!transDate || !/^\d{4}-\d{2}-\d{2}$/.test(transDate)) return showFormError('Please enter a valid invoice date.');

            var items = typeof billManager !== 'undefined' ? billManager.getAllItems() : [];
            if (!items || items.length === 0) return showFormError('Please add at least one product.');
            if (typeof validateBrandItems === 'function' && !validateBrandItems()) return;

            if (_isEdit && _paidAmount > 0) {
                var bm = typeof billManager !== 'undefined' ? billManager : null;
                var newTotal = bm && bm.summary && bm.summary.totals ? (bm.summary.totals.grandTotal || 0) : 0;
                if (newTotal < _paidAmount) {
                    var cur = genSettings.CurrenySymbol || '₹';
                    var dec = 2;
                    return showFormError(
                        'Cannot save: invoice total (' + cur + ' ' + smartDecimal(newTotal, dec, true) +
                        ') is below the already paid amount (' + cur + ' ' + smartDecimal(_paidAmount, dec, true) +
                        '). Please increase the total or adjust the payment first.'
                    );
                }
            }

            if (!_isEdit) {
                for (var i = 0; i < items.length; i++) {
                    var item = items[i];
                    var qty  = parseFloat(item.quantity);
                    if (!qty || qty <= 0) return showFormError('Row ' + (i + 1) + ': Quantity must be greater than 0.');
                    if (parseFloat(item.unitPrice) < 0) return showFormError('Row ' + (i + 1) + ': Price cannot be negative.');
                }
            }

            if (typeof SerialTracker !== 'undefined' && !_isEdit && action !== 'draft') {
                var _serialErr = SerialTracker.getValidationError(items);
                if (_serialErr) return showFormError(_serialErr);
            }

            var bm            = typeof billManager !== 'undefined' ? billManager : null;
            var summary       = bm ? bm.summary : {};
            var netAmount     = summary.totals    ? (summary.totals.grandTotal       || 0) : 0;
            var subTotal      = summary.items     ? (summary.items.taxableAmount     || 0) : 0;
            var discountAmt   = summary.items     ? (summary.items.discountTotal     || 0) : 0;
            var taxAmt        = summary.taxTotals ? (summary.taxTotals.totalTax      || 0) : 0;
            var cgstAmt       = summary.taxTotals ? (summary.taxTotals.cgstTotal     || 0) : 0;
            var sgstAmt       = summary.taxTotals ? (summary.taxTotals.sgstTotal     || 0) : 0;
            var igstAmt       = summary.taxTotals ? (summary.taxTotals.igstTotal     || 0) : 0;
            var addCharges    = (summary.additionalCharges && summary.additionalCharges.total) ? (summary.additionalCharges.total.grossAmount || 0) : 0;
            var globalDiscPct = bm ? (bm.globalDiscountPercent || 0) : 0;
            var roundOff      = summary.extra ? (summary.extra.roundOff || 0) : 0;
            var extraDisc     = parseFloat($('#extraDiscount').val()) || 0;

            var charges = {};
            if (summary.additionalCharges) {
                ['shipping', 'handling', 'packing', 'other'].forEach(function (t) {
                    var c = summary.additionalCharges[t];
                    if (c && c.grossAmount > 0) {
                        charges[t + 'Amount'] = c.grossAmount;
                        charges[t + 'Tax']    = c.taxPercent || 0;
                    }
                });
            }

            if (!_isEdit && action !== 'draft') {
                if (typeof getPaymentAttachmentFiles === 'function') {
                    var _payFiles = getPaymentAttachmentFiles();
                    if (_payFiles && _payFiles.length > 0) {
                        var _totalPayAmt = 0;
                        $('#paymentRowsBody tr').each(function () {
                            _totalPayAmt += parseFloat($(this).find('.pay-amount-inp').val()) || 0;
                        });
                        if (_totalPayAmt <= 0) return showFormError('Payment attachments are added but no payment amount is entered. Please enter a payment amount or remove the attachments.');
                    }
                }
                if (!serializePaymentRows()) return showFormError('Please enter a valid amount for every payment row.');

                var _paidTotal = 0;
                $('#paymentRowsBody tr').each(function () {
                    _paidTotal += parseFloat($(this).find('.pay-amount-inp').val()) || 0;
                });

                var _overAmt = _paidTotal - netAmount;
                if (_overAmt > 0.005) {
                    var _cur = genSettings.CurrenySymbol || '₹';
                    var _dec = 2;
                    Swal.fire({
                        title             : 'Payment is More Than Bill Amount',
                        html              : 'You are collecting <b>' + _cur + ' ' + smartDecimal(_paidTotal, _dec, true) + '</b> ' +
                                            'but the invoice total is only <b>' + _cur + ' ' + smartDecimal(netAmount, _dec, true) + '</b>.<br><br>' +
                                            'The extra <b>' + _cur + ' ' + smartDecimal(_overAmt, _dec, true) + '</b> will be saved as advance for this customer.',
                        icon              : 'warning',
                        showCancelButton  : true,
                        confirmButtonText : 'Yes, Proceed',
                        cancelButtonText  : 'Go Back',
                        confirmButtonColor: '#696cff',
                        reverseButtons    : true,
                    }).then(function (result) {
                        if (result.isConfirmed) _doSubmit();
                    });
                    return;
                }
            }

            _doSubmit();
            function _doSubmit() {
            var fd = new FormData();
            var _autoDraftUid = (!_isEdit && typeof AutoDraft !== 'undefined') ? AutoDraft.getDraftUid() : 0;
            fd.append('orgId',    parseInt(JwtData.Org.OrgUID, 10));
            fd.append('userId',   parseInt(JwtData.User.UserUID, 10));
            fd.append('branchId', parseInt(JwtData.Org.BranchUID, 10) || 1);
            if (_isEdit) fd.append('TransUID', parseInt($('input[name="TransUID"]').val(), 10));
            else if (_autoDraftUid > 0) fd.append('TransUID', _autoDraftUid);
            fd.append('transPrefixSelect',      parseInt($('#transPrefixSelect').val(), 10) || 0);
            fd.append('transNumber',            $.trim($('#transNumber').val()));
            fd.append('transDate',              transDate);
            fd.append('dueDate',                $.trim($('#dueDate').val()));
            fd.append('customerSearch',         customerUID);
            if (!_isEdit) {
                fd.append('fromSalesOrderUID',  parseInt($('#fromSalesOrderUID').val(), 10) || 0);
                fd.append('fromQuotationUID',   parseInt($('#fromQuotationUID').val(), 10)  || 0);
            }
            fd.append('placeOfSupplyCode',      $('#placeOfSupplyCode').val() || '');
            fd.append('placeOfSupplyName',      $('#placeOfSupplyName').val() || '');
            fd.append('isInterState',           $('#isInterStateHidden').val());
            fd.append('invoiceType',            $('[name="invoiceType"]').val() || '');
            fd.append('dispatchFrom',           $('[name="dispatchFrom"]').val() || '');
            fd.append('referenceDetails',       $.trim($('#referenceDetails').val()));
            fd.append('transNotes',             $.trim($('#transNotes').val()));
            fd.append('transTermsCond',         $.trim($('#transTermsCond').val()));
            fd.append('costCenterUID',          parseInt($('#transCostCenter').val()) || 0);
            fd.append('extraDiscount',          extraDisc);
            fd.append('extDiscountType',        $('#extDiscountType').val() || '');
            fd.append('SubTotal',               subTotal);
            fd.append('DiscountAmount',         discountAmt);
            fd.append('TaxAmount',              taxAmt);
            fd.append('CgstAmount',             cgstAmt);
            fd.append('SgstAmount',             sgstAmt);
            fd.append('IgstAmount',             igstAmt);
            fd.append('AdditionalChargesTotal', addCharges);
            fd.append('AdditionalCharges', JSON.stringify(typeof collectAdditionalCharges === 'function' ? collectAdditionalCharges() : []));
            fd.append('GlobalDiscPercent',      globalDiscPct);
            fd.append('RoundOff',               roundOff);
            fd.append('NetAmount',              netAmount);
            fd.append('Items',                  JSON.stringify(items));
            fd.append('SignatureUID',           parseInt($('#transSignatureUID').val(), 10) || 0);
            fd.append('action',                 action);
            if (typeof _plTransInjectFormData === 'function') _plTransInjectFormData(fd);
            $.each(charges, function (k, v) { fd.append(k, v); });
            collectTransAttachData(fd);
            if (!_isEdit || _isDraftEdit) {
                fd.append('CreditNoteUID',      parseInt($('#CreditNoteUIDInput').val(), 10) || 0);
                fd.append('PaymentRows',        $('#PaymentRowsJson').val()    || '');
                fd.append('IsFullyPaid',        $('#isFullyPaid').is(':checked') ? 1 : 0);
                fd.append('RecordPayment',      action !== 'draft' ? 1 : 0);
                if (typeof getPaymentAttachmentFiles === 'function') {
                    var paymentFiles = getPaymentAttachmentFiles();
                    if (paymentFiles && paymentFiles.length > 0) {
                        paymentFiles.forEach(function (file) { fd.append('PaymentFiles[]', file); });
                    }
                }
            }

            ajaxLoading(1);
            setFormLoading('#' + _formId, true, action);

            $.ajax({
                url         : global_services_url + 'api/' + (_autoDraftUid > 0 ? (_cfg.updateAction || _cfg.formAction || '') : (_cfg.formAction || '')),
                method      : 'POST',
                headers     : { Authorization: 'Bearer ' + JwtToken },
                data        : fd,
                processData : false,
                contentType : false,
                cache       : false,
                success: function (response) {
                    if (response.Error) {
                        ajaxLoading(0);
                        setFormLoading('#' + _formId, false);
                        if (response.CreditNoteConflict) {
                            Swal.fire({
                                title             : 'Credit Note Already Used',
                                text              : response.Message,
                                icon              : 'error',
                                confirmButtonText : 'Clear Applied Credit Note',
                                confirmButtonColor: '#dc3545',
                                showCancelButton  : false,
                                allowOutsideClick : false,
                                allowEscapeKey    : false,
                            }).then(function() {
                                if (typeof window._clearAppliedCN === 'function') window._clearAppliedCN();
                            });
                        } else {
                            showFormError(response.Message);
                        }
                    } else if (_pendingPrintFormat) {
                        var _fmt = _pendingPrintFormat;
                        _pendingPrintFormat = null;
                        _isDirty = false;
                        if (response.Token) {
                            window.open('/app/flow/doc/' + response.Token + '?format=' + _fmt, '_blank');
                        }
                        window._r2kRedirecting = true;
                        showUIBlock();
                        var _isDraftSave = (action === 'draft');
                        var _toastMsg    = _isDraftSave ? 'Draft saved successfully.' : (_isEdit ? (response.Message || 'Invoice updated successfully.') : 'Invoice created successfully.');
                        _setPendingToast('_invPendingToast', _toastMsg, 'success');
                        if (response.CreditNoteWarning) { _setPendingToast('_invPendingCnWarn', response.CreditNoteWarning, 'warning'); }
                        window.location.href = _buildReturnUrl('/invoices');
                    } else {
                        var _isDraftSave = (action === 'draft');
                        var _toastTitle  = _isDraftSave ? 'Draft Saved' : (_isEdit ? 'Invoice Updated' : 'Invoice Saved');
                        var _toastMsg    = _isDraftSave ? 'Draft saved successfully.' : (_isEdit ? (response.Message || 'Invoice updated successfully.') : 'Invoice created successfully.');
                        if (response.CreditNoteWarning) { _setPendingToast('_invPendingCnWarn', response.CreditNoteWarning, 'warning'); }
                        _showSavedAndGo(_toastTitle, _toastMsg, action);
                    }
                },
                error: function () {
                    ajaxLoading(0);
                    setFormLoading('#' + _formId, false);
                    showFormError('Server error. Please try again.');
                }
            });
            }
        });

        $form.on('click', 'button[type="submit"][name="action"]', function () {
            $form.find('button[type="submit"][name="action"]').removeClass('active-submit');
            $(this).addClass('active-submit');
        });
    }

    // ── Unsaved-changes guard ─────────────────────────────────────────────────
    $(document).on('input change', function (e) {
        if (_isPopulating) return;
        var t = e.target;
        if (t && t.type !== 'hidden' && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT')) {
            _isDirty = true;
        }
    });
    $(window).on('beforeunload', function (e) {
        if (_isDirty) { e.preventDefault(); e.returnValue = ''; }
    });
    $(document).on('click', 'a.btn-outline-danger, a[href="javascript:history.back()"]', function (e) {
        if (!_isDirty) return;
        e.preventDefault();
        var $a = $(this);
        Swal.fire({
            title             : t('swal_unsaved_title',   'Unsaved Changes'),
            text              : t('swal_unsaved_msg',     'Your changes will be lost if you close now.'),
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonText : t('swal_unsaved_confirm', 'Close Anyway'),
            cancelButtonText  : t('swal_unsaved_cancel',  'Stay'),
            confirmButtonColor: '#d33',
            cancelButtonColor : '#3085d6',
        }).then(function (result) {
            if (result.isConfirmed) {
                _isDirty = false;
                var href = $a.attr('href');
                if (!href || href === 'javascript:history.back()') {
                    history.back();
                } else {
                    window.location.href = href;
                }
            }
        });
    });

    // ── Billing address edit — open #addEditAddressModal ────────────────────
    var _custAddrModalActive = false;

    // Direct handler runs before address.js delegated handler; intercepts save when flag is set.
    $('#AddrSaveBtn').on('click.invBillAddr', function (e) {
        if (!_custAddrModalActive) return;
        e.stopImmediatePropagation();

        var addr     = window._currentCustAddr || {};
        if (!addr.customerUID) return;

        var line1     = $.trim($('#ModalAddrLine1').val());
        var line2     = $.trim($('#ModalAddrLine2').val());
        var pincode   = $.trim($('#ModalAddrPincode').val());
        var stateText = $.trim($('#ModalAddrState option:selected').text());
        var cityText  = $.trim($('#ModalAddrCity  option:selected').text());
        if (stateText === '-- Select State --') stateText = '';
        if (cityText  === '-- Select City --')  cityText  = '';
        var stateId   = $('#ModalAddrState option:selected').val() || '';
        var cityId    = $('#ModalAddrCity  option:selected').val() || '';

        if (!line1) { showToastNotification('Address Line 1 is required.', 'error'); return; }

        ajaxLoading(1);
        $.ajax({
            url     : global_services_url + 'api/customers/updateBillingAddress',
            method  : 'POST',
            headers : { Authorization: 'Bearer ' + JwtToken },
            dataType: 'json',
            data   : {
                orgId       : JwtData.Org.OrgUID,
                userId      : JwtData.User.UserUID,
                CustomerUID : addr.customerUID,
                Line1       : line1,
                Line2       : line2,
                StateId     : stateId,
                StateText   : stateText,
                CityId      : cityId,
                CityText    : cityText,
                Pincode     : pincode,
            },
            success: function (resp) {
                ajaxLoading(0);
                if (resp.Error) { showToastNotification(resp.Message || 'Failed to update address.', 'error'); return; }
                var _lines = [line1, line2].filter(Boolean).join(', ');
                var _loc   = [cityText, stateText].filter(Boolean).join(', ');
                if (pincode) _loc += ' – ' + pincode;
                var _text  = [_lines, _loc].filter(Boolean).join(' · ');
                $('#customerAddressBox').find('span').text(_text).end().removeClass('d-none');
                window._currentCustAddr = {
                    customerUID : addr.customerUID,
                    Line1       : line1,
                    Line2       : line2,
                    City        : cityText,
                    State       : stateText,
                    Pincode     : pincode,
                };
                // Sync updated address into the select2 option's internal data object so
                // any future select2:select event reads the fresh address instead of the
                // stale value that was loaded at page render / initial customer selection.
                var $custOpt = $('#customerSearch').find('option[value="' + addr.customerUID + '"]');
                var _s2d     = $custOpt.data('data');
                if (_s2d && _s2d.address) {
                    _s2d.address.Line1   = line1;
                    _s2d.address.Line2   = line2;
                    _s2d.address.City    = cityText;
                    _s2d.address.State   = stateText;
                    _s2d.address.Pincode = pincode;
                    $custOpt.data('data', _s2d);
                }
                if (typeof _showCustTypeIndicator === 'function') {
                    _showCustTypeIndicator({ countryISO2: 'IN', address: { State: stateText } });
                }
                _custAddrModalActive = false;
                $('#addEditAddressModal').modal('hide');
                showToastNotification(resp.Message || 'Address updated.', 'success');
            },
            error: function () {
                ajaxLoading(0);
                showToastNotification('Server error. Please try again.', 'error');
            }
        });
    });

    $(document).on('hide.bs.modal', '#addEditAddressModal', function () {
        _custAddrModalActive = false;
    });

    $(document).on('click', '#btnEditCustAddr', function () {
        var addr = window._currentCustAddr || {};
        if (!addr.customerUID) {
            showToastNotification('Please select a customer first.', 'error');
            return;
        }

        /**
         * Pre-fills and opens the billing address modal with the given address.
         * @param {object} a  address with Line1/Line2/City/State/Pincode
         * @returns {void}
         */
        function _openModal(a) {
            $('#addrModalTitle').text('Edit Billing Address');
            $('#AddrUID').val(0);
            $('#AddrType').val('Billing');
            $('#ModalAddrLine1').val(a.Line1 || '');
            $('#ModalAddrLine2').val(a.Line2 || '');
            $('#ModalAddrPincode').val(a.Pincode || '');
            csc_loadStates('ModalAddrState', 'IN', '', function () {
                var stateText = $.trim(a.State || '').toLowerCase();
                var stateISO2 = '';
                if (stateText) {
                    $('#ModalAddrState option').each(function () {
                        if ($.trim($(this).text()).toLowerCase() === stateText) {
                            stateISO2 = $(this).data('iso2') || '';
                            $('#ModalAddrState').val($(this).val());
                            if ($('#ModalAddrState').hasClass('select2')) {
                                // Set flag so the delegated #ModalAddrState change handler in
                                // address.js skips its city reload — we call csc_loadCities
                                // below with the correct city name; without this the two async
                                // calls race and the city pre-selection can be lost.
                                $('#ModalAddrState').data('skipCityLoad', true);
                                $('#ModalAddrState').trigger('change.select2');
                            }
                            return false;
                        }
                    });
                }
                if (stateISO2) {
                    csc_loadCities('ModalAddrCity', 'IN', stateISO2, '', a.City || '', null);
                } else {
                    $('#ModalAddrCity').empty().append('<option value="">-- Select City --</option>');
                    if ($('#ModalAddrCity').hasClass('select2')) {
                        $('#ModalAddrCity').select2({ width: '100%', dropdownParent: $('#addEditAddressModal .modal-content') });
                    }
                }
                if (_editData && _editData.hasReturns) {
                    var $ms = $('#ModalAddrState');
                    $ms.prop('disabled', true);
                    if ($ms.hasClass('select2')) { $ms.data('skipCityLoad', true); $ms.trigger('change.select2'); }
                }
            });
            _custAddrModalActive = true;
            $('#addEditAddressModal').modal('show');
        }

        _openModal(window._currentCustAddr);
    });

});

// ── Sticky bottom bar — total sync + button delegation ─────────────────────
(function () {
    var cur = (_cfg && _cfg.currency) ? _cfg.currency : '₹';
    var dec = (_cfg && _cfg.decimals) ? _cfg.decimals : 2;
    var _formId = (_cfg && _cfg.formId) ? _cfg.formId : 'invForm';

    function _alignStickyBar() {
        var bar  = document.getElementById('stickyBottomBar');
        var form = document.getElementById(_formId);
        if (bar && form) {
            var rect        = form.getBoundingClientRect();
            var clientWidth = document.documentElement.clientWidth;
            bar.style.left  = Math.round(rect.left)               + 'px';
            bar.style.right = Math.round(clientWidth - rect.right) + 'px';
        }
    }
    document.addEventListener('DOMContentLoaded', _alignStickyBar);
    window.addEventListener('resize', _alignStickyBar);

    document.addEventListener('DOMContentLoaded', function () {
        _alignStickyBar();

        var inlineBar = document.getElementById('inlineSummaryBar');
        if (inlineBar) {
            new IntersectionObserver(function (entries) {
                var sticky = document.getElementById('stickyBottomBar');
                if (sticky) sticky.style.display = entries[0].isIntersecting ? 'none' : 'flex';
            }, { threshold: 0.1 }).observe(inlineBar);
        }
    });

    function _r2(v) { return parseFloat((+v || 0).toFixed(dec)); }

    function _toggleGroup(ids, show, amtIds, amtValue) {
        ids.forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.classList.toggle('d-none', !show);
            el.classList.toggle('d-flex', show);
        });
        if (amtIds) amtIds.forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.textContent = cur + ' ' + (amtValue || 0).toFixed(dec);
        });
    }

    function _syncStickyTotals() {
        if (typeof billManager === 'undefined') return;

        var grand = billManager.summary && billManager.summary.totals
            ? (billManager.summary.totals.grandTotal || 0) : 0;
        var tax = billManager.summary && billManager.summary.taxTotals
            ? (billManager.summary.taxTotals.totalTax || 0) : 0;

        var rowsPaid = 0;
        document.querySelectorAll('#paymentRowsBody tr .pay-amount-inp').forEach(function (inp) {
            rowsPaid += parseFloat(inp.value) || 0;
        });

        // On edit the payment section is hidden; seed paid from the already-recorded DB amount.
        var dbPaid = (_isEdit && _cfg.editData) ? (parseFloat(_cfg.editData.paidAmount) || 0) : 0;

        var paid    = _r2(rowsPaid + dbPaid);
        var balance = grand > 0 ? Math.max(0, _r2(grand - paid)) : 0;
        var excess  = grand > 0 ? Math.max(0, _r2(paid - grand)) : 0;

        ['stickyGrandTotal', 'inlineGrandTotal'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.textContent = cur + ' ' + grand.toFixed(dec);
        });
        ['stickyTotalTax', 'inlineTotalTax'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.textContent = cur + ' ' + tax.toFixed(dec);
        });

        _toggleGroup(['stickyPaidGroup', 'inlinePaidGroup'],
            paid > 0, ['stickyTotalPaid', 'inlineTotalPaid'], paid);
        _toggleGroup(['stickyBalanceGroup', 'inlineBalanceGroup'],
            grand > 0 && balance > 0 && excess === 0,
            ['stickyBalanceAmt', 'inlineBalanceAmt'], balance);
        _toggleGroup(['stickyExcessGroup', 'inlineExcessGroup'],
            excess > 0, ['stickyExcessAmt', 'inlineExcessAmt'], excess);
    }

    document.addEventListener('DOMContentLoaded', function () {
        var billTotEl = document.querySelector('.bill_tot_amt');
        if (billTotEl) {
            new MutationObserver(function () {
                if (typeof updatePaymentSummary === 'function') updatePaymentSummary();
                _syncStickyTotals();
            }).observe(billTotEl, { childList: true, characterData: true, subtree: true });
        }

        document.addEventListener('input', function (e) {
            if (e.target && e.target.classList.contains('pay-amount-inp')) {
                _syncStickyTotals();
            }
        });

        _syncStickyTotals();
        _syncStickyTotals();

        var d = document.getElementById('stickyDraftBtn');
        var s = document.getElementById('stickySaveBtn');
        if (d) d.addEventListener('click', function () { var o = document.querySelector('[name="action"][value="draft"]'); if (o) o.click(); });
        if (s) s.addEventListener('click', function () { var o = document.querySelector('[name="action"][value="save"]');  if (o) o.click(); });
        document.querySelectorAll('[data-sticky-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var o = document.querySelector('[name="action"][value="' + this.getAttribute('data-sticky-action') + '"]');
                if (o) o.click();
            });
        });

        var id = document.getElementById('inlineDraftBtn');
        var is = document.getElementById('inlineSaveBtn');
        if (id) id.addEventListener('click', function () { var o = document.querySelector('[name="action"][value="draft"]'); if (o) o.click(); });
        if (is) is.addEventListener('click', function () { var o = document.querySelector('[name="action"][value="save"]');  if (o) o.click(); });
        document.querySelectorAll('[data-inline-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var o = document.querySelector('[name="action"][value="' + this.getAttribute('data-inline-action') + '"]');
                if (o) o.click();
            });
        });
    });
}());

function _showSavedAndGo(title, msg, action) {
    window._r2kRedirecting = true;
    showUIBlock();
    _setPendingToast('_invPendingToast', msg, 'success');
    _isDirty = false;
    window.location.href = _buildReturnUrl('/invoices', action === 'draft' ? 'Draft' : '');
}

/**
 * Renders pending credit note rows into the credit note detail modal.
 * @param {{CreditNotes: Array, Total: number}} resp
 * @returns {void}
 */
function _renderCreditNoteDetail(resp) {
    var cur = typeof CurrencySymbol !== 'undefined' ? CurrencySymbol : '₹';
    var dec = typeof decimalPlaces  !== 'undefined' ? decimalPlaces  : 2;
    var list = resp.CreditNotes || [];
    var html = list.length
        ? list.map(function (r) {
            return '<tr>' +
                '<td style="color:#5c2d91;font-weight:600;">' + (r.CreditNoteNumber || '—') + '</td>' +
                '<td>' + (r.CreatedOn || '—') + '</td>' +
                '<td class="text-end fw-semibold">' + cur + ' ' + parseFloat(r.Amount || 0).toFixed(dec) + '</td>' +
            '</tr>';
        }).join('')
        : '<tr><td colspan="3" class="text-center text-muted py-2 r2k-text-md">No pending credit notes found.</td></tr>';
    $('#cnDetailBody').html(html);
    $('#cnDetailSummary').html('Total: <strong>' + cur + ' ' + parseFloat(resp.Total || 0).toFixed(dec) + '</strong>');
}

/**
 * Renders On Account + Advance rows into the credits detail modal.
 * @param {{OnAccount: Array, Advance: Array, OnAccountTotal: number, AdvanceTotal: number}} resp
 * @returns {void}
 */
function _renderCreditsDetail(resp) {
    var cur = typeof CurrencySymbol !== 'undefined' ? CurrencySymbol : '₹';
    var dec = typeof decimalPlaces  !== 'undefined' ? decimalPlaces  : 2;

    /**
     * @param {Array} list
     * @returns {string}
     */
    function _rows(list) {
        if (!list || !list.length) {
            return '<tr><td colspan="3" class="text-center text-muted py-2 r2k-text-md">No records found.</td></tr>';
        }
        return list.map(function (r) {
            return '<tr>' +
                '<td style="color:#0d6efd;font-weight:600;">' + (r.InvoiceNumber || '—') + '</td>' +
                '<td>' + (r.CreatedOn || '—') + '</td>' +
                '<td class="text-end fw-semibold">' + cur + ' ' + parseFloat(r.Amount || 0).toFixed(dec) + '</td>' +
            '</tr>';
        }).join('');
    }

    $('#credDetailOaBody').html(_rows(resp.OnAccount));
    $('#credDetailAdvBody').html(_rows(resp.Advance));
    $('#credOaTotal').text(cur + ' ' + parseFloat(resp.OnAccountTotal || 0).toFixed(dec));
    $('#credAdvTotal').text(cur + ' ' + parseFloat(resp.AdvanceTotal  || 0).toFixed(dec));

    var grand = (parseFloat(resp.OnAccountTotal || 0) + parseFloat(resp.AdvanceTotal || 0)).toFixed(dec);
    $('#credDetailSummary').html('Total Credits: <strong>' + cur + ' ' + grand + '</strong>');
}

// ── Auto-Draft ────────────────────────────────────────────────────────────────
if (!_isEdit) AutoDraft.initFromCfg(_cfg, '#customerSearch', 'invForm');
