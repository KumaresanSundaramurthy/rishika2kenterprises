/**
 * Customer Search Modal — Common
 *
 * Data strategy:
 *   1. First open: HGETALL from Upstash → build in-memory list → filter + paginate locally
 *   2. Infinite scroll: slices next 20 from in-memory list (zero extra network calls)
 *   3. Cache miss / Upstash disabled: falls back to /customers/getCustomerSearchList (paginated AJAX)
 *
 * _cacheData persists across modal opens within the same page session.
 *
 * Page-level flags:
 *   window.R2K_CUST_HIDE_CREATE = true  →  hide "+ Create Customer" on this page
 */
(function ($) {
    'use strict';

    var _limit   = 20;
    var _page    = 1;
    var _term    = '';
    var _loading = false;
    var _hasMore = false;
    var _observer = null;

    // ── Cache state (persists across modal opens in the same page session) ─────
    var _cacheAttempted = false; // true after first Upstash HGETALL attempt completes
    var _cacheData      = null;  // null = miss/error; Array = hit (full customer list)

    // ── Open search modal ─────────────────────────────────────────────────────
    $(document).on('click', '#openCustomerSearchModal', function () {
        _page = 1; _term = ''; _loading = false; _hasMore = false;
        $('#custSearchInput').val('');
        $('#custSearchClear').addClass('d-none');
        $('#btnCreateCustomerFromSearch').toggleClass('d-none', !!(window.R2K_CUST_HIDE_CREATE));
        _resetBody();
        $('#customerSearchModal').modal('show');
    });

    // ── Edit selected customer ────────────────────────────────────────────────
    $(document).on('click', '#editCustomerBtn', function () {
        var _uid = parseInt($('#customerSearch').val(), 10) || 0;
        if (_uid > 0 && typeof CustomerForm !== 'undefined') {
            CustomerForm.open('edit', _uid, {
                onSaveSuccess: function (response) {
                    _refreshCustomerUI(
                        (response && response.Customer) ? response.Customer : null,
                        response.Message || 'Customer updated successfully.'
                    );
                }
            });
        }
    });

    // Inject no-address warning strip once after the address box
    $(function () {
        var $ab = $('#customerAddressBox');
        if ($ab.length && !$('#customerNoAddressBox').length) {
            $ab.after(
                '<div id="customerNoAddressBox" class="trans-addr-warn d-none">' +
                '<i class="ph ph-info"></i>' +
                '<span>This customer has no address details. Click the <i class="ph ph-note-pencil"></i> edit icon above to add address information.</span>' +
                '</div>'
            );
        }
    });

    $('#customerSearchModal').on('shown.bs.modal', function () {
        _setupObserver();
        $('#custSearchInput').trigger('focus');
        _load(false);
    });

    $('#customerSearchModal').on('hidden.bs.modal', function () {
        _destroyObserver();
        _cacheAttempted = false;
        _cacheData      = null;
    });

    // ── Search (debounced 380 ms) ─────────────────────────────────────────────
    var _searchTimer;
    $(document).on('input', '#custSearchInput', function () {
        clearTimeout(_searchTimer);
        _term = $.trim($(this).val());
        $('#custSearchClear').toggleClass('d-none', _term === '');
        _searchTimer = setTimeout(function () {
            _page = 1; _hasMore = false; _loading = false;
            _resetBody();
            _load(false);
        }, 380);
    });

    $(document).on('click', '#custSearchClear', function () {
        $('#custSearchInput').val('').trigger('input');
    });

    // ── Row click → select customer ───────────────────────────────────────────
    $(document).on('click', '.cust-search-row', function () {
        var custUID      = $(this).data('uid');
        var custName     = $(this).data('name');
        var address      = $(this).data('address');
        var state        = $(this).data('state');
        var countryISO2  = $(this).data('country') || 'IN';
        var area         = $(this).data('area')    || '';
        var mobile       = $(this).data('mobile')  || '';
        var oaBalance    = parseFloat($(this).data('oa-balance')       || 0);
        var advanceTotal = parseFloat($(this).data('advance-total')    || 0);
        var cnTotal      = parseFloat($(this).data('credit-note-total')|| 0);
        var oaRecordsRaw = $(this).data('oa-records');
        var oaRecords    = [];
        if (oaRecordsRaw) {
            try { oaRecords = typeof oaRecordsRaw === 'string' ? JSON.parse(oaRecordsRaw) : oaRecordsRaw; }
            catch (e) {}
        }
        if (!custUID || !custName) return;

        // Build formatted display text matching templateSelection: Name, Area (Mobile)
        var displayText = custName;
        if (area)   displayText += ', ' + area;
        if (mobile) displayText += ' (' + mobile + ')';

        var $select = $('#customerSearch');
        if ($select.find('option[value="' + custUID + '"]').length === 0) {
            $select.append(new Option(displayText, custUID, true, true));
        } else {
            $select.val(custUID);
        }
        $select.trigger('change');
        $select.closest('.customer-search-group').addClass('party-has-selection');

        if (address) {
            $('#customerAddressBox').find('span').text(_buildAddrLine(address));
            $('#customerAddressBox').removeClass('d-none');
            $('#customerNoAddressBox').addClass('d-none');
            if (typeof window._onCustStateSelected === 'function') {
                window._onCustStateSelected((state || (address && address.State) || '').trim());
            }
        } else {
            $('#customerAddressBox').addClass('d-none').find('span').text('');
            $('#customerNoAddressBox').removeClass('d-none');
        }

        if (typeof _showCustTypeIndicator === 'function') {
            _showCustTypeIndicator({ countryISO2: countryISO2, address: address || null });
        }

        if (typeof _showOnAccountBanner === 'function') {
            _showOnAccountBanner(oaBalance, oaRecords, custUID, advanceTotal, cnTotal);
        }

        $('#customerSearchModal').modal('hide');
    });

    // ── Infinite scroll sentinel ──────────────────────────────────────────────
    function _setupObserver() {
        _destroyObserver();
        var el   = document.getElementById('custSearchSentinel');
        var root = document.getElementById('custSearchScrollBody');
        if (!el || !root || !window.IntersectionObserver) return;
        _observer = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting && _hasMore && !_loading) {
                _page++;
                _load(true);
            }
        }, { root: root, threshold: 0.1 });
        _observer.observe(el);
    }

    function _destroyObserver() {
        if (_observer) { _observer.disconnect(); _observer = null; }
    }

    // ── Main load dispatcher ──────────────────────────────────────────────────
    function _load(append) {
        if (_loading) return;

        // Cache already resolved this session — go directly
        if (_cacheAttempted) {
            if (_cacheData) {
                _renderFromCache(append); // synchronous; no _loading guard needed
            } else {
                _loadFromBackend(append); // async AJAX fallback
            }
            return;
        }

        // First ever load — try Upstash
        if (typeof UpstashService === 'undefined' || !UpstashService.isEnabled()) {
            _cacheAttempted = true;
            _cacheData = null;
            _loadFromBackend(append);
            return;
        }

        _loading = true; // block while HGETALL is in-flight
        UpstashService.hgetall(UpstashService.orgKey('customers'))
            .then(function (map) {
                _loading = false;
                _cacheAttempted = true;

                if (!map || typeof map !== 'object' || !Object.keys(map).length) {
                    _cacheData = null;
                    _loadFromBackend(append);
                    return;
                }

                // Build normalised array from Upstash hash
                var list = [];
                Object.keys(map).forEach(function (uid) {
                    var c = map[uid];
                    var entry = {
                        CustomerUID:      parseInt(c.CustomerUID || uid, 10),
                        Name:             c.Name          || '',
                        Area:             c.Area          || '',
                        MobileNumber:     c.MobileNumber  || '',
                        Balance:          parseFloat(c.ClosingBalance  || 0),
                        BalanceType:      c.ClosingBalType || 'Debit',
                        CountryISO2:      c.CountryISO2   || 'IN',
                        _lastUpdatedAt:   c.LastUpdatedAt || '',
                        OnAccountBalance: parseFloat(c.OnAccountBalance || 0),
                        OnAccountRecords: (function () {
                            try { return c.OnAccountRecords ? (typeof c.OnAccountRecords === 'string' ? JSON.parse(c.OnAccountRecords) : c.OnAccountRecords) : []; }
                            catch (e) { return []; }
                        }()),
                    };
                    // Pick billing address; fall back to first address
                    if (c.Address && c.Address.length) {
                        var addr = c.Address[0];
                        c.Address.forEach(function (a) {
                            if (a.AddressType === 'Billing') addr = a;
                        });
                        entry.address = {
                            Line1:   addr.Line1     || '',
                            Line2:   addr.Line2     || '',
                            Pincode: addr.Pincode   || '',
                            City:    addr.CityText  || '',
                            State:   addr.StateText || '',
                        };
                    }
                    list.push(entry);
                });

                // Sort: most recently transacted first, then A-Z
                list.sort(function (a, b) {
                    if (a._lastUpdatedAt && b._lastUpdatedAt) {
                        return a._lastUpdatedAt > b._lastUpdatedAt ? -1 : a._lastUpdatedAt < b._lastUpdatedAt ? 1 : 0;
                    }
                    if (a._lastUpdatedAt) return -1;
                    if (b._lastUpdatedAt) return  1;
                    return a.Name.localeCompare(b.Name);
                });

                _cacheData = list;
                _renderFromCache(append);
            })
            .catch(function () {
                _loading = false;
                _cacheAttempted = true;
                _cacheData = null;
                _loadFromBackend(append);
            });
    }

    // ── Render from in-memory cache ────────────────────────────────────────────
    function _renderFromCache(append) {
        var term = _term.toLowerCase();
        var filtered = term
            ? _cacheData.filter(function (c) {
                return (c.Name         && c.Name.toLowerCase().includes(term))        ||
                       (c.Area         && c.Area.toLowerCase().includes(term))        ||
                       (c.MobileNumber && c.MobileNumber.toLowerCase().includes(term));
              })
            : _cacheData;

        var total  = filtered.length;
        var start  = (_page - 1) * _limit;
        var end    = start + _limit;
        var slice  = filtered.slice(start, end);
        _hasMore   = end < total;

        if (!append && slice.length === 0) {
            _showEmpty();
            $('#custSearchPageInfo').text('');
            return;
        }

        var currency = (typeof CurrencySymbol !== 'undefined' && CurrencySymbol) ? CurrencySymbol : '₹';
        var rows = '';
        slice.forEach(function (cust, idx) {
            var serial  = start + idx + 1;
            var balCls  = cust.BalanceType === 'Debit' ? 'cust-bal-debit' : 'cust-bal-credit';
            var balLbl  = cust.BalanceType === 'Debit' ? 'Receivable'     : 'Payable';
            var addrAttr    = cust.address ? " data-address='" + JSON.stringify(cust.address).replace(/'/g, '&#39;') + "'" : '';
            var stateAttr   = cust.address ? ' data-state="'   + _esc((cust.address && cust.address.State)   || '') + '"' : '';
            var countryAttr = ' data-country="' + _esc(cust.CountryISO2 || 'IN') + '"';
            var areaAttr    = ' data-area="'    + _esc(cust.Area         || '') + '"';
            var mobileAttr  = ' data-mobile="'  + _esc(cust.MobileNumber || '') + '"';
            var oaBalAttr   = ' data-oa-balance="'        + (cust.OnAccountBalance  || 0) + '"';
            var oaRecAttr   = " data-oa-records='"        + JSON.stringify(cust.OnAccountRecords || []).replace(/'/g, '&#39;') + "'";
            var advAttr     = ' data-advance-total="'     + (cust.AdvanceTotal      || 0) + '"';
            var cnAttr      = ' data-credit-note-total="' + (cust.CreditNoteTotal   || 0) + '"';

            var _w = (cust.Name || '').trim().split(/\s+/);
            var _ini = ((_w[0]||'')[0]||'') + ((_w[1]||'')[0]||'');
            _ini = _ini.toUpperCase() || '?';
            var _av = cust.Image
                ? '<img src="' + (CDN_URL||'') + cust.Image + '" class="cust-avatar-img" alt="">'
                : '<span class="cust-avatar-ini">' + _ini + '</span>';
            rows += '<tr class="cust-search-row" data-uid="' + cust.CustomerUID + '" data-name="' + _esc(cust.Name) + '"' + addrAttr + stateAttr + countryAttr + areaAttr + mobileAttr + oaBalAttr + oaRecAttr + advAttr + cnAttr + '>';
            rows +=   '<td class="text-center"><span class="cust-serial">' + serial + '</span></td>';
            rows +=   '<td><div class="d-flex align-items-center gap-2">' + _av + '<div class="cust-name">' + _esc(cust.Name) + '</div></div></td>';
            rows +=   '<td><span class="cust-meta">' + _esc(cust.Area || '—') + '</span></td>';
            rows +=   '<td><span class="cust-meta">' + _esc(cust.MobileNumber || '—') + '</span></td>';
            rows +=   '<td class="text-end"><div class="' + balCls + '">' + currency + ' ' + _fmt(cust.Balance) + '</div>' +
                      '<div class="cust-meta">' + balLbl + '</div></td>';
            rows += '</tr>';
        });

        if (append) {
            $('#custSearchResults').append(rows);
            $('#custSearchLoadingMore').addClass('d-none');
        } else {
            $('#custSearchResults').html(rows);
        }

        var shown = Math.min(end, total);
        $('#custSearchPageInfo').text('Showing ' + shown + ' of ' + total + ' customers');
    }

    // ── Backend AJAX fallback (paginated, used when cache is miss) ────────────
    function _loadFromBackend(append) {
        if (_loading) return;
        _loading = true;
        ajaxLoading(0);
        if (append) $('#custSearchLoadingMore').removeClass('d-none');

        var postData = { orgId: JwtData.Org.OrgUID, PageNo: _page, RowLimit: _limit, Search: _term };

        $.ajax({
            url     : global_services_url + 'api/customers/getCustomerSearchList',
            method  : 'POST',
            dataType: 'json',
            headers : { Authorization: 'Bearer ' + JwtToken },
            data    : postData,
            success: function (res) {
                _loading = false;
                ajaxLoading(1);
                $('#custSearchLoadingMore').addClass('d-none');

                if (res.Error) {
                    if (!append) _showError(res.Message || 'Error loading customers');
                    _hasMore = false;
                    return;
                }

                var total = parseInt(res.TotalCount || 0);
                var custs = res.Customers || [];

                if (!append && custs.length === 0) {
                    _showEmpty();
                    $('#custSearchPageInfo').text('');
                    _hasMore = false;
                    return;
                }

                _hasMore = (_page * _limit) < total;
                var currency = (typeof CurrencySymbol !== 'undefined' && CurrencySymbol) ? CurrencySymbol : '₹';
                var rows = '';
                $.each(custs, function (idx, cust) {
                    var serial  = (_page - 1) * _limit + idx + 1;
                    var balType = cust.BalanceType || 'Debit';
                    var balCls  = balType === 'Debit' ? 'cust-bal-debit' : 'cust-bal-credit';
                    var balLbl  = balType === 'Debit' ? 'Receivable'     : 'Payable';
                    var addrAttr    = cust.address ? " data-address='" + JSON.stringify(cust.address).replace(/'/g, '&#39;') + "'" : '';
                    var stateAttr   = cust.address ? ' data-state="'   + _esc((cust.address && cust.address.State)   || '') + '"' : '';
                    var countryAttr = ' data-country="' + _esc(cust.CountryISO2 || 'IN') + '"';
                    var areaAttr    = ' data-area="'    + _esc(cust.Area         || '') + '"';
                    var mobileAttr  = ' data-mobile="'  + _esc(cust.MobileNumber || '') + '"';

                    var _w2 = (cust.Name || '').trim().split(/\s+/);
                    var _ini2 = ((_w2[0]||'')[0]||'') + ((_w2[1]||'')[0]||'');
                    _ini2 = _ini2.toUpperCase() || '?';
                    var _av2 = cust.Image
                        ? '<img src="' + (CDN_URL||'') + cust.Image + '" class="cust-avatar-img" alt="">'
                        : '<span class="cust-avatar-ini">' + _ini2 + '</span>';
                    rows += '<tr class="cust-search-row" data-uid="' + cust.CustomerUID + '" data-name="' + _esc(cust.Name) + '"' + addrAttr + stateAttr + countryAttr + areaAttr + mobileAttr + ' data-oa-balance="0" data-oa-records=\'[]\' data-advance-total="0" data-credit-note-total="0"' + '>';
                    rows +=   '<td class="text-center"><span class="cust-serial">' + serial + '</span></td>';
                    rows +=   '<td><div class="d-flex align-items-center gap-2">' + _av2 + '<div class="cust-name">' + _esc(cust.Name) + '</div></div></td>';
                    rows +=   '<td><span class="cust-meta">' + _esc(cust.Area || '—') + '</span></td>';
                    rows +=   '<td><span class="cust-meta">' + _esc(cust.MobileNumber || '—') + '</span></td>';
                    rows +=   '<td class="text-end"><div class="' + balCls + '">' + currency + ' ' + _fmt(parseFloat(cust.Balance || 0)) + '</div>' +
                              '<div class="cust-meta">' + balLbl + '</div></td>';
                    rows += '</tr>';
                });

                if (append) {
                    $('#custSearchResults').append(rows);
                } else {
                    $('#custSearchResults').html(rows);
                }

                var shown = Math.min(_page * _limit, total);
                $('#custSearchPageInfo').text('Showing ' + shown + ' of ' + total + ' customers');
            },
            error: function () {
                _loading = false;
                ajaxLoading(1);
                $('#custSearchLoadingMore').addClass('d-none');
                if (!append) _showError('Failed to load customers. Please try again.');
                _hasMore = false;
            }
        });
    }

    // ── Shared helpers ────────────────────────────────────────────────────────
    function _resetBody() {
        $('#custSearchResults').html(
            '<tr><td colspan="5" class="text-center py-5">' +
            '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>' +
            '</td></tr>'
        );
        $('#custSearchLoadingMore').addClass('d-none');
        $('#custSearchPageInfo').text('Loading…');
    }

    function _showEmpty() {
        $('#custSearchResults').html(
            '<tr><td colspan="5" class="text-center py-5 text-muted">' +
            '<i class="ph ph-user-x fs-3 d-block mb-2"></i>' +
            '<div class="mb-2 r2k-text-88">No customers found</div>' +
            (!(window.R2K_CUST_HIDE_CREATE)
                ? '<button type="button" class="btn btn-primary btn-sm px-3" id="custSearchCreateBtn">' +
                  '<i class="ph ph-plus me-1"></i>Create Customer</button>'
                : '') +
            '</td></tr>'
        );
    }

    function _showError(msg) {
        $('#custSearchResults').html(
            '<tr><td colspan="5" class="text-center py-5 text-danger">' +
            '<i class="ph ph-warning-circle fs-3 d-block mb-2"></i>' + _esc(msg) +
            '</td></tr>'
        );
        $('#custSearchPageInfo').text('');
    }

    // ── Create Customer ───────────────────────────────────────────────────────
    function _openCreate() {
        var prefill = $('#custSearchInput').val().trim();
        $('#customerSearchModal').modal('hide');
        setTimeout(function () {
            CustomerForm.open('add', null, {
                prefillName  : prefill,
                onSaveSuccess: function (response) {
                    var c = response.Customer;
                    if (!c || !c.id) return;
                    var $sel = $('#customerSearch');
                    if ($sel.find('option[value="' + c.id + '"]').length === 0) {
                        $sel.append(new Option(c.text, c.id, true, true));
                    } else {
                        $sel.val(c.id);
                    }
                    $sel.trigger('change');
                    $sel.trigger({ type: 'select2:select', params: { data: { id: c.id, text: c.text } } });
                    if (c.address) {
                        $('#customerAddressBox').find('span').text(_buildAddrLine(c.address));
                        $('#customerAddressBox').removeClass('d-none');
                    } else {
                        $('#customerAddressBox').addClass('d-none').find('span').text('');
                    }
                    // Invalidate cache so next modal open re-fetches the new customer
                    _cacheAttempted = false;
                    _cacheData = null;
                }
            });
        }, 300);
    }

    $(document).on('click', '#btnCreateCustomerFromSearch, #custSearchCreateBtn', _openCreate);

    function _esc(s) {
        return String(s || '').replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    function _fmt(n) {
        return parseFloat(n || 0).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    function _buildAddrLine(a) {
        var lines = [a.Line1, a.Line2].filter(Boolean).join(', ');
        var loc   = [a.City, a.State].filter(Boolean).join(', ');
        if (a.Pincode) loc += ' – ' + a.Pincode;
        return [lines, loc].filter(Boolean).join(' · ');
    }

    /**
     * Refresh the transaction form after a successful customer edit.
     * Updates the select2 label, address strip, and invalidates the session cache.
     * @param {Object|null} c  Customer data from PHP response
     * @returns {void}
     */
    function _refreshCustomerUI(c, successMsg) {
        if (!c) return;
        var uid    = parseInt(c.CustomerUID, 10) || parseInt($('#customerSearch').val(), 10) || 0;
        var name   = c.Name         || '';
        var area   = c.Area         || '';
        var mobile = c.MobileNumber || '';

        var displayText = name;
        if (area)   displayText += ', ' + area;
        if (mobile) displayText += ' (' + mobile + ')';

        // Update option text + select2 internal data cache (templateSelection reads d.name/area/mobile)
        var $select = $('#customerSearch');
        var $opt    = $select.find('option[value="' + uid + '"]');
        $opt.text(displayText);
        var _s2d = $opt.data('data');
        if (_s2d) {
            _s2d.name   = name;
            _s2d.area   = area;
            _s2d.mobile = mobile;
        }

        // Resolve billing address from Address array
        var addrObj = null;
        if (c.Address && c.Address.length) {
            var _pick = c.Address[0];
            c.Address.forEach(function (a) { if (a.AddressType === 'Billing') _pick = a; });
            if (_pick.Line1) addrObj = _pick;
        }

        // Patch select2 option address data so future select2:select events read fresh values
        if (_s2d) {
            if (addrObj) {
                _s2d.address = {
                    Line1   : addrObj.Line1     || '',
                    Line2   : addrObj.Line2     || '',
                    City    : addrObj.CityText  || '',
                    State   : addrObj.StateText || '',
                    Pincode : addrObj.Pincode   || '',
                };
            }
            $opt.data('data', _s2d);
        }

        // Sync window._currentCustAddr so address edit modal pre-fills with fresh data
        if (addrObj) {
            window._currentCustAddr = {
                customerUID : uid,
                Line1       : addrObj.Line1     || '',
                Line2       : addrObj.Line2     || '',
                City        : addrObj.CityText  || '',
                State       : addrObj.StateText || '',
                Pincode     : addrObj.Pincode   || '',
            };
        }

        // Directly overwrite select2's rendered label — trigger('change') does not
        // flush the cached display when the selected UID is unchanged.
        var _s2Instance = $select.data('select2');
        if (_s2Instance && _s2Instance.$container) {
            _s2Instance.$container.find('.select2-selection__rendered')
                .text(displayText).attr('title', displayText);
        }

        showToastNotification(successMsg || 'Customer updated successfully.', 'success');

        if (addrObj) {
            $('#customerAddressBox').find('span').text(_buildAddrLine({
                Line1:   addrObj.Line1     || '',
                Line2:   addrObj.Line2     || '',
                Pincode: addrObj.Pincode   || '',
                City:    addrObj.CityText  || '',
                State:   addrObj.StateText || '',
            }));
            $('#customerAddressBox').removeClass('d-none');
            $('#customerNoAddressBox').addClass('d-none');
            if (typeof window._onCustStateSelected === 'function') {
                window._onCustStateSelected((addrObj.StateText || '').trim());
            }
        } else {
            $('#customerAddressBox').addClass('d-none').find('span').text('');
            $('#customerNoAddressBox').removeClass('d-none');
        }

        if (typeof _showCustTypeIndicator === 'function') {
            _showCustTypeIndicator({
                countryISO2: c.CountryISO2 || 'IN',
                address: addrObj ? { State: addrObj.StateText || '' } : null,
            });
        }

        // Invalidate session cache so next Search modal open fetches fresh data
        _cacheAttempted = false;
        _cacheData      = null;
    }

}(jQuery));
