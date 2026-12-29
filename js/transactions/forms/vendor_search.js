/**
 * Vendor Search — shared across all purchase-side transaction pages.
 *
 * searchVendors(key)  — initialises the vendor Select2 dropdown on the element
 *                       with id=key.  Loads from Upstash cache; AJAX fallback.
 *
 * Vendor Search Modal — popup table for searching / picking a vendor.
 */

// ── Address line formatter (file scope — used by both Select2 and IIFE) ──────
/**
 * @param {{Line1:string,Line2:string,City:string,State:string,Pincode:string}} a
 * @returns {string}
 */
function _buildVendAddrLine(a) {
    var parts = [];
    if (a.Line1)   parts.push(a.Line1.trim());
    if (a.Line2)   parts.push(a.Line2.trim());
    var cityState = [a.City, a.State].filter(Boolean).map(function (s) { return s.trim(); }).join(', ');
    if (cityState) parts.push(cityState);
    if (a.Pincode) parts.push(a.Pincode.trim());
    return parts.join(', ');
}

// ── Vendor state + balance indicators ────────────────────────────────────────

/**
 * Shows Inter-State / Intra-State badge in #vendTypeIndicator.
 * @param {string} vendState  vendor's billing state (StateText)
 * @returns {void}
 */
function _showVendTypeIndicator(vendState) {
    var $box = $('#vendTypeIndicator');
    if (!$box.length) return;
    var orgState = (typeof _orgState !== 'undefined' ? _orgState : '').trim().toLowerCase();
    var vs       = (vendState || '').trim().toLowerCase();
    var typeLabel, typeClass, typeIcon;
    if (vs && orgState && vs !== orgState) {
        typeLabel = 'Inter-State Vendor';
        typeClass = 'cust-type-interstate';
        typeIcon  = 'ph-arrows-left-right';
    } else {
        typeLabel = 'Intra-State Vendor';
        typeClass = 'cust-type-intrastate';
        typeIcon  = 'ph-map-pin';
    }
    $box.html('<span class="cust-type-badge ' + typeClass + '"><i class="ph ' + typeIcon + '"></i> ' + typeLabel + '</span>').removeClass('d-none');
}

/**
 * Shows pending debit notes total in #vendDebitNotesBadge.
 * @param {number} debitNotesTotal  pending debit notes amount (0 = hide badge)
 * @returns {void}
 */
function _showVendDebitNotesBadge(debitNotesTotal) {
    var $badge = $('#vendDebitNotesBadge');
    if (!$badge.length) return;
    var amt = parseFloat(debitNotesTotal) || 0;
    if (amt === 0) { $badge.addClass('d-none'); return; }
    var cur    = (typeof CurrencySymbol !== 'undefined' && CurrencySymbol) ? CurrencySymbol : '₹';
    var fmtAmt = amt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    $('#vendDebitNotesTotal').text(cur + ' ' + fmtAmt);
    $badge.removeClass('d-none');
}

// ── Vendor Select2 dropdown ───────────────────────────────────────────────────
function searchVendors(key) {
    var $el         = $('#' + key);
    var wrapId      = 'vendorGroup_' + key;
    var vendorCache = null; // local — freed after vendor is selected

    if (!$el.closest('.vendor-search-group').length) {
        $el.wrap('<div class="input-group input-group-sm input-group-merge vendor-search-group" id="' + wrapId + '"></div>');
        $('<span class="input-group-text p-2 cursor-pointer trans-party-search-btn party-search-icon" id="openVendorSearchModal"><i class="icon-base ph ph-magnifying-glass"></i></span>').insertBefore($el);
        $('<span class="party-edit-icon" id="editVendorBtn" title="Edit Vendor"><i class="ph ph-note-pencil"></i></span>').insertAfter($el);
    }

    $el.select2({
        placeholder: 'Search Vendor by Name, Mobile, GSTIN, Company.',
        minimumInputLength: 0,
        allowClear: true,
        dropdownParent: $('#' + wrapId),
        escapeMarkup: function (markup) { return markup; },
        templateResult: function (d) {
            if (d.loading || !d.name) return d.text;
            var nameHtml   = d.name + (d.mobile ? ' <span class="r2k-text-85" style="color:#6c757d;font-weight:400">(' + d.mobile + ')</span>' : '');
            var balHtml    = _custBalanceHtml(d.balance, d.balanceType);
            var line2Parts = [];
            if (d.area)    line2Parts.push('<span class="r2k-text-78" style="color:#8a8d93;font-style:italic">'         + d.area        + '</span>');
            if (d.company) line2Parts.push('<span class="r2k-text-78" style="color:#696cff;font-style:italic">(' + d.company + ')</span>');
            var line2Html  = line2Parts.length
                ? line2Parts.join(' ')
                : '<span class="r2k-text-78">&nbsp;</span>';
            return $(
                '<div style="display:flex;align-items:flex-start;gap:6px;">' +
                    '<div style="flex:1;min-width:0;">' +
                        '<div style="font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">' + nameHtml + '</div>' +
                        '<div style="margin-top:2px;">' + line2Html + '</div>' +
                    '</div>' +
                    '<div style="text-align:right;white-space:nowrap;flex-shrink:0;padding-top:1px;">' + balHtml + '</div>' +
                '</div>'
            );
        },
        templateSelection: function (d) {
            if (!d.id) return d.text;
            if (d.name) return d.area ? d.name + ' (' + d.area + ')' : d.name;
            return d.text;
        },
        ajax: {
            transport: function (params, success, failure) {
                var term     = ((params.data && params.data.term) || '').toLowerCase().trim();
                var page     = (params.data && params.data.page) || 1;
                var pageSize = 15;

                function _paginate(list) {
                    var filtered = term
                        ? list.filter(function (v) {
                            return (v.name    && v.name.toLowerCase().includes(term))    ||
                                   (v.area    && v.area.toLowerCase().includes(term))    ||
                                   (v.mobile  && v.mobile.toLowerCase().includes(term))  ||
                                   (v.gstin   && v.gstin.toLowerCase().includes(term))   ||
                                   (v.company && v.company.toLowerCase().includes(term));
                          })
                        : list;
                    var start = (page - 1) * pageSize;
                    ajaxLoading(1);
                    success({ Lists: filtered.slice(start, start + pageSize), more: (start + pageSize) < filtered.length });
                }

                if (vendorCache) { _paginate(vendorCache); return; }

                if (typeof _upstashUrl !== 'undefined' && _upstashUrl && typeof _vendorCacheKey !== 'undefined' && _vendorCacheKey) {
                    $.ajax({
                        url: _upstashUrl + '/hgetall/' + encodeURIComponent(_vendorCacheKey),
                        headers: { 'Authorization': 'Bearer ' + _upstashReadToken },
                        dataType: 'json',
                        success: function (resp) {
                            var raw = resp.result;
                            var map = {};
                            if (Array.isArray(raw)) {
                                for (var i = 0; i + 1 < raw.length; i += 2) {
                                    try { map[raw[i]] = JSON.parse(raw[i + 1]); }
                                    catch (e) { map[raw[i]] = raw[i + 1]; }
                                }
                            } else if (raw && typeof raw === 'object') {
                                map = raw;
                            }
                            vendorCache = Object.keys(map).map(function (uid) {
                                var v       = map[uid];
                                var billing = null;
                                (v.Address || []).forEach(function (a) {
                                    if (a && a.AddressType === 'Billing') billing = a;
                                });
                                return {
                                    id:          parseInt(v.VendorUID || uid, 10),
                                    text:        v.Area ? (v.Name + ' (' + v.Area + ')') : (v.Name || ''),
                                    name:        v.Name             || '',
                                    area:        v.Area             || '',
                                    mobile:      v.MobileNumber     || '',
                                    gstin:       v.GSTIN            || '',
                                    company:     v.CompanyName      || '',
                                    balance:     parseFloat(v.ClosingBalance || v.OpeningBalance || 0),
                                    balanceType: v.ClosingBalType   || v.OpeningBalType || 'Credit',
                                    lastUpdatedAt: v.LastUpdatedAt || '',
                                    address:     billing ? {
                                        Line1:   billing.Line1     || '',
                                        Line2:   billing.Line2     || '',
                                        City:    billing.CityText  || '',
                                        State:   billing.StateText || '',
                                        Pincode: billing.Pincode   || '',
                                    } : null,
                                    state:       billing ? (billing.StateText || '') : '',
                                };
                            });
                            vendorCache.sort(function (a, b) {
                                if (a.lastUpdatedAt && b.lastUpdatedAt) return new Date(b.lastUpdatedAt) - new Date(a.lastUpdatedAt);
                                if (a.lastUpdatedAt) return -1;
                                if (b.lastUpdatedAt) return 1;
                                return a.name.localeCompare(b.name);
                            });
                            _paginate(vendorCache);
                        },
                        error: function () {
                            $.ajax({
                                url    : global_services_url + 'api/transactions/searchVendors',
                                method : 'GET',
                                headers: { Authorization: 'Bearer ' + JwtToken },
                                dataType: 'json',
                                data: { term: (params.data && params.data.term) || '', orgId: parseInt(JwtData.Org.OrgUID, 10) },
                                success: function (data) {
                                    if (data.Data) data.Lists = data.Data.Lists;
                                    ajaxLoading(1); success(data);
                                },
                                error: function () { ajaxLoading(1); failure(); }
                            });
                        }
                    });
                } else {
                    $.ajax({
                        url    : global_services_url + 'api/transactions/searchVendors',
                        method : 'GET',
                        headers: { Authorization: 'Bearer ' + JwtToken },
                        dataType: 'json',
                        data: { term: (params.data && params.data.term) || '', orgId: parseInt(JwtData.Org.OrgUID, 10) },
                        success: function (data) {
                            if (data.Data) data.Lists = data.Data.Lists;
                            ajaxLoading(1); success(data);
                        },
                        error: function () { ajaxLoading(1); failure(); }
                    });
                }
            },
            delay: 250,
            data: function (params) {
                ajaxLoading(0);
                return { term: params.term, page: params.page || 1 };
            },
            processResults: function (data) {
                ajaxLoading(1);
                return { results: data.Lists, pagination: { more: data.more || false } };
            },
            cache: false
        }
    }).on('select2:select', function (e) {
        vendorCache = null;
        var data    = e.params.data;
        $('#' + wrapId).addClass('party-has-selection');

        // Address + warning strips
        $('#vendorAddrDivider').removeClass('d-none');
        var addrObj = data.address || null;
        if (addrObj && addrObj.Line1) {
            $('#vendorAddressBox').find('span').text(_buildVendAddrLine(addrObj));
            $('#vendorAddressBox').removeClass('d-none');
            $('#vendorNoAddressBox').addClass('d-none');
            if (typeof billManager !== 'undefined' && typeof _orgState !== 'undefined') {
                var _vendIsInter = (addrObj.State || '').trim().toLowerCase() !== _orgState.trim().toLowerCase();
                billManager.setInterState(_vendIsInter);
                $('#isInterStateHidden').val(_vendIsInter ? '1' : '0');
            }
        } else {
            $('#vendorAddressBox').addClass('d-none').find('span').text('');
            $('#vendorNoAddressBox').removeClass('d-none');
        }
        window._currentVendAddr = {
            vendorUID : parseInt(data.id, 10) || 0,
            Line1     : (addrObj && addrObj.Line1)   ? addrObj.Line1   : '',
            Line2     : (addrObj && addrObj.Line2)   ? addrObj.Line2   : '',
            City      : (addrObj && addrObj.City)    ? addrObj.City    : '',
            State     : (addrObj && addrObj.State)   ? addrObj.State   : '',
            Pincode   : (addrObj && addrObj.Pincode) ? addrObj.Pincode : '',
        };

        // State and vendor balance indicators
        _showVendTypeIndicator(data.state || '');
        _showVendDebitNotesBadge(data.balance || 0);
    }).on('select2:clear', function () {
        $('#' + wrapId).removeClass('party-has-selection');
        $('#vendorAddressBox').addClass('d-none').find('span').text('');
        $('#vendorNoAddressBox').addClass('d-none');
        $('#vendorAddrDivider').addClass('d-none');
        $('#isInterStateHidden').val('');
        $('#vendTypeIndicator').addClass('d-none').empty();
        $('#vendDebitNotesBadge').addClass('d-none');
        window._currentVendAddr = { vendorUID: 0, Line1: '', Line2: '', City: '', State: '', Pincode: '' };
    }).on('select2:close', function () {
        ajaxLoading(1);
        vendorCache = null;
    });
}

// ── Vendor Search Modal ───────────────────────────────────────────────────────
(function () {
    'use strict';

    var currentPage = 1;
    var searchTerm  = '';
    var PAGE_SIZE   = 15;
    var vendCache   = null; // populated once from Upstash; null = not yet fetched

    // ── Clear cache on modal close so next open always re-fetches Upstash ───────
    $(document).on('hidden.bs.modal', '#vendorSearchModal', function () {
        vendCache = null;
    });

    // ── Open search modal ─────────────────────────────────────────────────────
    $(document).on('click', '#openVendorSearchModal', function () {
        currentPage = 1;
        searchTerm  = '';
        $('#vendSearchInput').val('');
        $('#vendSearchClear').addClass('d-none');
        $('#vendorSearchModal').modal('show');
        loadVendors();
    });

    // ── Edit selected vendor ──────────────────────────────────────────────────
    $(document).on('click', '#editVendorBtn', function () {
        var uid = parseInt($('#vendorSearch').val(), 10) || 0;
        if (!uid) return;
        if (typeof VendorForm === 'undefined') return;
        VendorForm.open('edit', uid, {
            onSaveSuccess: function (response) {
                _refreshVendorUI(response.Vendor);
            }
        });
    });

    // ── Search input ──────────────────────────────────────────────────────────
    var _timer;
    $(document).on('input', '#vendSearchInput', function () {
        clearTimeout(_timer);
        searchTerm = $.trim($(this).val());
        $('#vendSearchClear').toggleClass('d-none', searchTerm === '');
        _timer = setTimeout(function () {
            currentPage = 1;
            loadVendors();
        }, 300);
    });

    $(document).on('click', '#vendSearchClear', function () {
        $('#vendSearchInput').val('').trigger('input');
    });

    // ── Pagination ────────────────────────────────────────────────────────────
    $(document).on('click', '#vendSearchPagination .page-link', function (e) {
        e.preventDefault();
        var p = parseInt($(this).data('page'), 10);
        if (!p || p < 1) return;
        currentPage = p;
        loadVendors();
    });

    // ── Row selection ─────────────────────────────────────────────────────────
    $(document).on('click', '.vend-search-item', function () {
        var vendUID     = $(this).data('uid');
        var vendName    = $(this).data('name');
        var address     = $(this).data('address');
        var state       = $(this).data('state');
        var balance     = parseFloat($(this).data('balance')) || 0;
        var balanceType = $(this).data('balance-type') || 'Credit';
        if (!vendUID || !vendName) return;

        var $sel = $('#vendorSearch');
        if ($sel.find('option[value="' + vendUID + '"]').length === 0) {
            $sel.append(new Option(vendName, vendUID, true, true));
        } else {
            $sel.val(vendUID);
        }
        $sel.trigger('change');
        $sel.closest('.vendor-search-group').addClass('party-has-selection');

        // Address + warning strips
        $('#vendorAddrDivider').removeClass('d-none');
        if (address && address.Line1) {
            $('#vendorAddressBox').find('span').text(_buildVendAddrLine(address));
            $('#vendorAddressBox').removeClass('d-none');
            $('#vendorNoAddressBox').addClass('d-none');
        } else {
            $('#vendorAddressBox').addClass('d-none').find('span').text('');
            $('#vendorNoAddressBox').removeClass('d-none');
        }
        window._currentVendAddr = {
            vendorUID : parseInt(vendUID, 10) || 0,
            Line1     : (address && address.Line1)   ? address.Line1   : '',
            Line2     : (address && address.Line2)   ? address.Line2   : '',
            City      : (address && address.City)    ? address.City    : '',
            State     : (address && address.State)   ? address.State   : '',
            Pincode   : (address && address.Pincode) ? address.Pincode : '',
        };

        if (typeof billManager !== 'undefined' && typeof _orgState !== 'undefined' && state) {
            billManager.setInterState(state.trim().toLowerCase() !== _orgState.trim().toLowerCase());
        }

        // State and debit notes indicators
        _showVendTypeIndicator(state || '');
        _showVendDebitNotesBadge(0); // debit notes populated when cache key is available

        $('#vendorSearchModal').modal('hide');
    });

    // ── Load (Upstash first, AJAX fallback) ───────────────────────────────────
    function loadVendors() {
        if (vendCache) {
            _render(vendCache);
            return;
        }

        _showSpinner();

        if (typeof UpstashService !== 'undefined' && UpstashService.isEnabled()) {
            UpstashService.hgetall(UpstashService.orgKey('vendors'))
                .then(function (map) {
                    var keys = Object.keys(map || {});
                    if (!keys.length) { _fallbackAjax(); return; }

                    vendCache = keys.map(function (uid) {
                        var v = map[uid];
                        var billing = null;
                        (v.Address || []).forEach(function (a) {
                            if (a.AddressType === 'Billing') billing = a;
                        });
                        return {
                            uid:     parseInt(v.VendorUID || uid, 10),
                            name:    v.Name         || '',
                            area:    v.Area         || '',
                            mobile:  v.MobileNumber || '',
                            gstin:   v.GSTIN        || '',
                            company: v.CompanyName  || '',
                            balance: parseFloat(v.ClosingBalance || v.OpeningBalance || 0),
                            balType: v.ClosingBalType || v.OpeningBalType || 'Credit',
                            lastUpdatedAt: v.LastUpdatedAt || '',
                            address: billing ? {
                                Line1:   billing.Line1     || '',
                                Line2:   billing.Line2     || '',
                                City:    billing.CityText  || '',
                                State:   billing.StateText || '',
                                Pincode: billing.Pincode   || '',
                            } : null,
                        };
                    });

                    vendCache.sort(function (a, b) {
                        if (a.lastUpdatedAt && b.lastUpdatedAt) return new Date(b.lastUpdatedAt) - new Date(a.lastUpdatedAt);
                        if (a.lastUpdatedAt) return -1;
                        if (b.lastUpdatedAt) return 1;
                        return a.name.localeCompare(b.name);
                    });

                    _render(vendCache);
                })
                .catch(function () { _fallbackAjax(); });
        } else {
            _fallbackAjax();
        }
    }

    // ── Post-edit: refresh Select2 label + address strip ─────────────────────
    /**
     * @param {Object|null} v
     * @returns {void}
     */
    function _refreshVendorUI(v) {
        if (!v) return;
        var uid  = parseInt(v.VendorUID, 10) || parseInt($('#vendorSearch').val(), 10) || 0;
        var name = v.Name || '';
        var area = v.Area || '';
        var displayText = name;
        if (area) displayText += ' (' + area + ')';

        var $select = $('#vendorSearch');
        var $opt    = $select.find('option[value="' + uid + '"]');
        $opt.text(displayText);
        var _s2d = $opt.data('data');
        if (_s2d) {
            _s2d.name = name;
            _s2d.area = area;
            $opt.data('data', _s2d);
        }
        $select.trigger('change'); // full Select2 re-render; restores × clear button

        var addrObj = null;
        if (v.Address && v.Address.length) {
            var _pick = v.Address[0];
            v.Address.forEach(function (a) { if (a.AddressType === 'Billing') _pick = a; });
            if (_pick.Line1) addrObj = _pick;
        }
        if (addrObj) {
            var _addrDisplay = {
                Line1:   addrObj.Line1     || '',
                Line2:   addrObj.Line2     || '',
                Pincode: addrObj.Pincode   || '',
                City:    addrObj.CityText  || '',
                State:   addrObj.StateText || '',
            };
            $('#vendorAddressBox').find('span').text(_buildVendAddrLine(_addrDisplay));
            $('#vendorAddressBox').removeClass('d-none');
            $('#vendorNoAddressBox').addClass('d-none');
            window._currentVendAddr = {
                vendorUID : uid,
                Line1     : _addrDisplay.Line1,
                Line2     : _addrDisplay.Line2,
                City      : _addrDisplay.City,
                State     : _addrDisplay.State,
                Pincode   : _addrDisplay.Pincode,
            };
            if (typeof billManager !== 'undefined' && typeof _orgState !== 'undefined') {
                billManager.setInterState((_addrDisplay.State || '').trim().toLowerCase() !== _orgState.trim().toLowerCase());
            }
        } else {
            $('#vendorAddressBox').addClass('d-none').find('span').text('');
            $('#vendorNoAddressBox').removeClass('d-none');
        }

        if (typeof showToastNotification === 'function') {
            showToastNotification('Vendor updated successfully.', 'success');
        }
        vendCache = null; // force refresh on next search modal open
    }

    // ── Inject no-address warning strip on DOM ready ──────────────────────────
    $(function () {
        var $ab = $('#vendorAddressBox');
        if ($ab.length && !$('#vendorNoAddressBox').length) {
            $ab.after(
                '<div id="vendorNoAddressBox" class="trans-addr-warn d-none">' +
                '<i class="ph ph-info"></i>' +
                '<span>This vendor has no address details. Click the <i class="ph ph-note-pencil"></i> edit icon above to add address information.</span>' +
                '</div>'
            );
        }
    });

    // ── Render from in-memory cache ───────────────────────────────────────────
    function _render(all) {
        var term = searchTerm.toLowerCase();
        var filtered = term
            ? all.filter(function (v) {
                return v.name.toLowerCase().indexOf(term)   !== -1
                    || v.mobile.toLowerCase().indexOf(term) !== -1
                    || v.area.toLowerCase().indexOf(term)   !== -1
                    || (v.gstin   && v.gstin.toLowerCase().indexOf(term)   !== -1)
                    || (v.company && v.company.toLowerCase().indexOf(term) !== -1);
              })
            : all;

        var total = filtered.length;
        var start = (currentPage - 1) * PAGE_SIZE;
        var page  = filtered.slice(start, start + PAGE_SIZE);

        if (!page.length) {
            $('#vendSearchResults').html(
                '<div class="text-center py-5 text-muted">' +
                    '<i class="ph ph-storefront" style="font-size:2.5rem;display:block;margin-bottom:10px;"></i>' +
                    '<div class="r2k-text-90" style="margin-bottom:14px">No vendors found</div>' +
                    '<button type="button" class="btn btn-primary btn-sm px-3" id="vendSearchCreateBtn">' +
                        '<i class="ph ph-plus me-1"></i>Create Vendor' +
                    '</button>' +
                '</div>'
            );
            _hidePagination();
            return;
        }

        var cur  = (typeof CurrencySymbol !== 'undefined' && CurrencySymbol) ? CurrencySymbol : '₹';
        var html = '<table class="vend-search-table">'
            + '<thead><tr>'
            + '<th class="col-serial">#</th>'
            + '<th>Vendor</th>'
            + '<th class="col-mobile">Mobile</th>'
            + '<th class="col-balance">Balance</th>'
            + '</tr></thead><tbody>';

        page.forEach(function (v, i) {
            var serial   = start + i + 1;
            var balClass = v.balType === 'Credit' ? 'credit' : 'debit';
            var balLabel = v.balType === 'Credit' ? 'Payable' : 'Receivable';
            var addrJson = v.address ? JSON.stringify(v.address).replace(/'/g, '&#39;') : '';
            var stateVal = v.address ? escapeHtml(v.address.State || '') : '';

            html += '<tr class="vend-search-item"'
                  + ' data-uid="'          + v.uid + '"'
                  + ' data-name="'         + escapeHtml(v.name) + '"'
                  + (addrJson ? ' data-address=\'' + addrJson + '\'' : '')
                  + ' data-state="'        + stateVal + '"'
                  + ' data-balance="'      + (v.balance || 0) + '"'
                  + ' data-balance-type="' + escapeHtml(v.balType || 'Credit') + '"'
                  + '>';
            html += '<td class="col-serial"><div class="vend-serial">' + serial + '</div></td>';
            html += '<td class="col-vendor"><div class="vend-name">' + escapeHtml(v.name) + '</div>';
            var meta = [];
            if (v.area)    meta.push('<i class="ph ph-map-pin me-1"></i>'   + escapeHtml(v.area));
            if (v.company) meta.push('<i class="ph ph-buildings me-1"></i>' + escapeHtml(v.company));
            if (meta.length) html += '<div class="vend-meta">' + meta.join('<span class="vend-sep"> · </span>') + '</div>';
            html += '</td>';
            html += '<td class="col-mobile"><div class="vend-meta">'
                  + (v.mobile ? escapeHtml(v.mobile) : '<span style="color:#bbb;">—</span>')
                  + '</div></td>';
            html += '<td class="col-balance">'
                  + '<div class="vend-balance ' + balClass + '">' + cur + ' ' + formatNumber(v.balance, 2) + '</div>'
                  + '<div class="vend-meta">' + balLabel + '</div>'
                  + '</td>';
            html += '</tr>';
        });

        html += '</tbody></table>';
        $('#vendSearchResults').html(html);
        _renderPagination(total);
    }

    // ── AJAX fallback (Upstash unavailable or empty) ──────────────────────────
    function _fallbackAjax() {
        $.ajax({
            url:     global_services_url + 'api/vendors/getVendorSearchList',
            method:  'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data:    { PageNo: currentPage, RowLimit: PAGE_SIZE, Search: searchTerm, orgId: parseInt(JwtData.Org.OrgUID, 10) },
            success: function (r) {
                if (r.Error || !r.Vendors || !r.Vendors.length) {
                    $('#vendSearchResults').html(
                        '<div class="text-center py-5 text-muted">' +
                            '<i class="ph ph-storefront" style="font-size:2.5rem;display:block;margin-bottom:10px;"></i>' +
                            '<div class="r2k-text-90">' + (r.Message || 'No vendors found') + '</div>' +
                        '</div>'
                    );
                    _hidePagination();
                    return;
                }
                var cur  = (typeof CurrencySymbol !== 'undefined' && CurrencySymbol) ? CurrencySymbol : '₹';
                var html = '<table class="vend-search-table">'
                    + '<thead><tr>'
                    + '<th class="col-serial">#</th>'
                    + '<th>Vendor</th>'
                    + '<th class="col-mobile">Mobile</th>'
                    + '<th class="col-balance">Balance</th>'
                    + '</tr></thead><tbody>';

                r.Vendors.forEach(function (v, i) {
                    var serial   = ((currentPage - 1) * PAGE_SIZE) + i + 1;
                    var bt       = v.BalanceType || 'Credit';
                    var balClass = bt === 'Credit' ? 'credit' : 'debit';
                    var balLabel = bt === 'Credit' ? 'Payable' : 'Receivable';
                    var addrJson = v.address ? JSON.stringify(v.address).replace(/'/g, '&#39;') : '';
                    var stateVal = v.address ? escapeHtml(v.address.State || '') : '';

                    html += '<tr class="vend-search-item"'
                          + ' data-uid="'          + v.VendorUID + '"'
                          + ' data-name="'         + escapeHtml(v.Name) + '"'
                          + (addrJson ? ' data-address=\'' + addrJson + '\'' : '')
                          + ' data-state="'        + stateVal + '"'
                          + ' data-balance="'      + (parseFloat(v.Balance || 0)) + '"'
                          + ' data-balance-type="' + escapeHtml(bt || 'Credit') + '"'
                          + '>';
                    html += '<td class="col-serial"><div class="vend-serial">' + serial + '</div></td>';
                    html += '<td class="col-vendor"><div class="vend-name">' + escapeHtml(v.Name) + '</div>'
                          + (v.Area ? '<div class="vend-meta"><i class="ph ph-map-pin me-1"></i>' + escapeHtml(v.Area) + '</div>' : '')
                          + '</td>';
                    html += '<td class="col-mobile"><div class="vend-meta">'
                          + (v.MobileNumber ? escapeHtml(v.MobileNumber) : '<span style="color:#bbb;">—</span>')
                          + '</div></td>';
                    html += '<td class="col-balance">'
                          + '<div class="vend-balance ' + balClass + '">' + cur + ' ' + formatNumber(parseFloat(v.Balance || 0), 2) + '</div>'
                          + '<div class="vend-meta">' + balLabel + '</div>'
                          + '</td>';
                    html += '</tr>';
                });

                html += '</tbody></table>';
                $('#vendSearchResults').html(html);
                _renderPagination(r.TotalCount || 0);
            },
            error: function () {
                $('#vendSearchResults').html(
                    '<div class="text-center py-5 text-danger">' +
                        '<i class="ph ph-warning-circle fs-3 d-block mb-2"></i>Failed to load vendors' +
                    '</div>'
                );
                _hidePagination();
            }
        });
    }

    // ── Pagination renderer ───────────────────────────────────────────────────
    function _renderPagination(total) {
        var totalPages = Math.ceil(total / PAGE_SIZE);
        var from = ((currentPage - 1) * PAGE_SIZE) + 1;
        var to   = Math.min(currentPage * PAGE_SIZE, total);
        $('#vendSearchPageInfo').text(total > 0 ? 'Showing ' + from + ' – ' + to + ' of ' + total + ' Results' : '');
        var html = '';
        if (totalPages > 1) {
            var s = Math.max(1, currentPage - 2);
            var e = Math.min(totalPages, s + 4);
            s = Math.max(1, e - 4);
            html += '<li class="page-item' + (currentPage <= 1 ? ' disabled' : '') + '">'
                  + '<a class="page-link" href="#" data-page="' + (currentPage - 1) + '">&lsaquo;</a></li>';
            for (var p = s; p <= e; p++) {
                html += '<li class="page-item' + (p === currentPage ? ' active' : '') + '">'
                      + '<a class="page-link" href="#" data-page="' + p + '">' + p + '</a></li>';
            }
            html += '<li class="page-item' + (currentPage >= totalPages ? ' disabled' : '') + '">'
                  + '<a class="page-link" href="#" data-page="' + (currentPage + 1) + '">&rsaquo;</a></li>';
        }
        $('#vendSearchPagination').html(html);
        $('#vendSearchPaginationWrap').toggleClass('d-none', total === 0);
    }

    function _showSpinner() {
        $('#vendSearchResults').html(
            '<div class="text-center py-5">' +
                '<div class="spinner-border text-primary" role="status">' +
                    '<span class="visually-hidden">Loading...</span>' +
                '</div>' +
            '</div>'
        );
        _hidePagination();
    }

    function _hidePagination() {
        $('#vendSearchPagination').html('');
        $('#vendSearchPageInfo').text('');
        $('#vendSearchPaginationWrap').addClass('d-none');
    }

    // ── Create vendor buttons ─────────────────────────────────────────────────
    function _openCreate() {
        $('#vendorSearchModal').modal('hide');
        if (typeof VendorForm === 'undefined') return;
        setTimeout(function () {
            VendorForm.open('add', null, {
                onSaveSuccess: function (response) {
                    var v    = response.Vendor || {};
                    var uid  = parseInt(v.VendorUID || response.VendorUID || 0, 10);
                    var name = v.Name || response.VendorName || '';
                    var area = v.Area || response.VendorArea || '';
                    if (!uid) return;

                    var displayText = area ? name + ' (' + area + ')' : name;
                    var $select = $('#vendorSearch');
                    if ($select.find('option[value="' + uid + '"]').length === 0) {
                        $select.append(new Option(displayText, uid, true, true));
                    } else {
                        $select.val(uid);
                    }
                    $select.trigger('change');
                    $select.closest('.vendor-search-group').addClass('party-has-selection');

                    // Address strip
                    var addrArr = v.Address || [];
                    var billing = null;
                    addrArr.forEach(function (a) { if (a.AddressType === 'Billing') billing = a; });
                    if (billing && billing.Line1) {
                        $('#vendorAddressBox').find('span').text(_buildVendAddrLine({
                            Line1:   billing.Line1     || '',
                            Line2:   billing.Line2     || '',
                            City:    billing.CityText  || '',
                            State:   billing.StateText || '',
                            Pincode: billing.Pincode   || '',
                        }));
                        $('#vendorAddressBox').removeClass('d-none');
                        $('#vendorNoAddressBox').addClass('d-none');
                    } else {
                        $('#vendorAddressBox').addClass('d-none').find('span').text('');
                        $('#vendorNoAddressBox').removeClass('d-none');
                    }
                }
            });
        }, 300);
    }
    $(document).on('click', '#btnCreateVendorFromSearch', function () { _openCreate(); });
    $(document).on('click', '#vendSearchCreateBtn',       function () { _openCreate(); });

    // ── Helpers ───────────────────────────────────────────────────────────────
    function escapeHtml(t) {
        var m = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(t || '').replace(/[&<>"']/g, function (c) { return m[c]; });
    }
    function formatNumber(n, d) {
        return parseFloat(n || 0).toFixed(d).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

}());

// ── Vendor billing address edit — open #addEditAddressModal ──────────────────
$(function () {
    'use strict';

    var _vendAddrModalActive = false;

    $('#AddrSaveBtn').on('click.vendBillAddr', function (e) {
        if (!_vendAddrModalActive) return;
        e.stopImmediatePropagation();
        var addr = window._currentVendAddr || {};
        if (!addr.vendorUID) return;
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
            url    : global_services_url + 'api/vendors/updateBillingAddress',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { VendorUID: parseInt(addr.vendorUID, 10), Line1: line1, Line2: line2, StateId: stateId, StateText: stateText, CityId: cityId, CityText: cityText, Pincode: pincode, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10), branchId: parseInt(JwtData.Org.BranchUID, 10) },
            success: function (resp) {
                ajaxLoading(0);
                if (resp.Error) { showToastNotification(resp.Message || 'Failed to update address.', 'error'); return; }
                var _lines = [line1, line2].filter(Boolean).join(', ');
                var _loc   = [cityText, stateText].filter(Boolean).join(', ');
                if (pincode) _loc += ' – ' + pincode;
                var _text  = [_lines, _loc].filter(Boolean).join(' · ');
                $('#vendorAddressBox').find('span').text(_text).end().removeClass('d-none');
                $('#vendorAddrDivider').removeClass('d-none');
                window._currentVendAddr = { vendorUID: addr.vendorUID, Line1: line1, Line2: line2, City: cityText, State: stateText, Pincode: pincode };
                var $vendOpt = $('#vendorSearch').find('option[value="' + addr.vendorUID + '"]');
                var _s2d = $vendOpt.data('data');
                if (_s2d) { if (!_s2d.address) _s2d.address = {}; _s2d.address.Line1 = line1; _s2d.address.Line2 = line2; _s2d.address.City = cityText; _s2d.address.State = stateText; _s2d.address.Pincode = pincode; $vendOpt.data('data', _s2d); }
                if (typeof _showVendTypeIndicator === 'function') {
                    _showVendTypeIndicator(stateText);
                }
                if (typeof billManager !== 'undefined') {
                    var _org = (typeof _orgState !== 'undefined' ? _orgState : '').trim().toLowerCase();
                    var _vs  = stateText.trim().toLowerCase();
                    billManager.setInterState(!!_vs && !!_org && _vs !== _org);
                }
                _vendAddrModalActive = false;
                $('#addEditAddressModal').modal('hide');
                showToastNotification(resp.Message || 'Address updated.', 'success');
            },
            error: function () { ajaxLoading(0); showToastNotification('Server error. Please try again.', 'error'); }
        });
    });

    $(document).on('hide.bs.modal', '#addEditAddressModal', function () { _vendAddrModalActive = false; });

    $(document).on('click', '#btnEditVendAddr', function () {
        var addr = window._currentVendAddr || {};
        if (!addr.vendorUID) { showToastNotification('Please select a vendor first.', 'error'); return; }
        $('#addrModalTitle').text('Edit Billing Address');
        $('#AddrUID').val(0);
        $('#AddrType').val('Billing');
        $('#ModalAddrLine1').val(addr.Line1 || '');
        $('#ModalAddrLine2').val(addr.Line2 || '');
        $('#ModalAddrPincode').val(addr.Pincode || '');
        csc_loadStates('ModalAddrState', 'IN', '', function () {
            var stateText = $.trim(addr.State || '').toLowerCase();
            var stateISO2 = '';
            if (stateText) {
                $('#ModalAddrState option').each(function () {
                    if ($.trim($(this).text()).toLowerCase() === stateText) {
                        stateISO2 = $(this).data('iso2') || '';
                        $('#ModalAddrState').val($(this).val());
                        if ($('#ModalAddrState').hasClass('select2')) {
                            $('#ModalAddrState').data('skipCityLoad', true);
                            $('#ModalAddrState').trigger('change.select2');
                        }
                        return false;
                    }
                });
            }
            if (stateISO2) {
                csc_loadCities('ModalAddrCity', 'IN', stateISO2, '', addr.City || '', null);
            } else {
                $('#ModalAddrCity').empty().append('<option value="">-- Select City --</option>');
                if ($('#ModalAddrCity').hasClass('select2')) { $('#ModalAddrCity').select2({ width: '100%', dropdownParent: $('#addEditAddressModal .modal-content') }); }
            }
        });
        _vendAddrModalActive = true;
        $('#addEditAddressModal').modal('show');
    });
});
