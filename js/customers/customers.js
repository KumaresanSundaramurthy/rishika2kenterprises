// ── Select-all (Pattern 3) state ──────────────────────────────────────────
var _custSelectAllMode = false;
var _custTotalRecords  = 0;
var _custPageCount     = 0;
var _custReqSeq        = 0;

/**
 * Disable party hover previews on the Customers list at touch-sized widths.
 * The profile link remains intact, so tapping a customer's name still opens
 * the ProfileDetails modal. Restore the normal preview and title on desktop.
 * @returns {void}
 */
function _custSyncPartyHoverPreview() {
    var isTouchLayout = !!(window.matchMedia &&
        window.matchMedia('(max-width: 1024px)').matches);

    $('#CustomersTable .cust-profile-link').each(function () {
        var $link = $(this);
        var $trigger = $link.find('.chc-trigger');
        if (isTouchLayout) {
            $trigger.removeClass('chc-trigger');
            $link.removeAttr('title');
        } else {
            $trigger.addClass('chc-trigger');
            $link.attr('title', 'View Profile');
        }
    });

    if (isTouchLayout) $('.chc-pop').hide();
}

$(window).on('resize.custPartyHoverPreview', _custSyncPartyHoverPreview);

/**
 * @returns {void}
 */
function _custUpdateSelectAllBanner() {
    var $banner = $('#custSelectAllBanner');
    var $msg    = $('#custSelectAllMsg');
    var $link   = $('#custSelectAllLink');
    var $clear  = $('#custSelectAllClear');

    if (!_custPageCount || !$(ModuleHeader).prop('checked')) {
        $banner.addClass('d-none');
        return;
    }

    if (_custSelectAllMode) {
        $msg.text('All ' + _custTotalRecords + ' customers are selected.');
        $link.addClass('d-none');
        $clear.removeClass('d-none');
    } else {
        $msg.text('All ' + _custPageCount + ' customers on this page are selected.');
        $clear.addClass('d-none');
        if (_custTotalRecords > _custPageCount) {
            $link.text('Select all ' + _custTotalRecords + ' customers?').removeClass('d-none');
        } else {
            $link.addClass('d-none');
            $banner.addClass('d-none');
            return;
        }
    }
    $banner.removeClass('d-none');
}

/**
 * @returns {void}
 */
function _custClearSelectAll() {
    _custSelectAllMode = false;
    $('#custSelectAllBanner').addClass('d-none');
    $('#custSelectAllLink').removeClass('d-none');
    $('#custSelectAllClear').addClass('d-none');
}

/**
 * @param {number|string} PageNo
 * @param {number|string} RowLimit
 * @param {object}        Filter
 * @param {Function}      [onDone]
 * @returns {void}
 */
function getCustomersDetails(PageNo, RowLimit, Filter, onDone) {
    var reqSeq      = ++_custReqSeq;
    var serialStart = (parseInt(PageNo, 10) - 1) * parseInt(RowLimit, 10);
    ajaxLoading(0);
    showTabSpinner(ModuleTable, ModulePag);
    $.ajax({
        url      : global_services_url + 'api/customers/getCustomersPageDetails/' + PageNo,
        method   : 'GET',
        dataType : 'json',
        headers  : { Authorization: 'Bearer ' + JwtToken },
        data     : {
            orgId    : JwtData.Org.OrgUID,
            RowLimit : RowLimit,
            langCode : (JwtData.User && JwtData.User.LangCode) ? JwtData.User.LangCode : 'en',
            Filter   : JSON.stringify(Filter)
        },
        success: function (response) {
            if (reqSeq !== _custReqSeq) return;
            ajaxLoading(1);
            if (response.Error) {
                $(ModuleTable + ' tbody').html('');
                $(ModulePag).html('<div class="alert alert-danger" role="alert"><strong>' + response.Message + '</strong></div>');
            } else {
                var pagHtml = generateCustomersPagination(response.TotalCount, PageNo, RowLimit);
                $(ModulePag).html(pagHtml).toggleClass('r2k-pag-hidden', parseInt(response.TotalCount, 10) === 0);
                $(ModuleTable + ' tbody').html(generateCustomersHtml(response.Data, serialStart));
                _custSyncPartyHoverPreview();
                $(ModuleTable + ' tbody .cust-list-img').each(function () {
                    var $img = $(this);
                    $img.on('error', function () {
                        $(this).addClass('d-none');
                        $(this).next('.avatar-initial').removeClass('d-none');
                    });
                    if (this.complete && !this.naturalWidth) {
                        $img.addClass('d-none');
                        $img.next('.avatar-initial').removeClass('d-none');
                    }
                });
                if (window._custScheduleFloatingPagination) window._custScheduleFloatingPagination();
                _custTotalRecords = parseInt(response.TotalCount) || 0;
                _custPageCount    = $(ModuleTable + ' tbody ' + ModuleRow).length;
                var cnt = _custTotalRecords;
                $('.cust-tab .trans-tab-count').text(cnt > 0 ? cnt : '').toggleClass('d-none', cnt === 0);
                $(window).trigger('scroll');
            }
            executeTablePagnCommonFunc(response, false);
            if (typeof onDone === 'function') onDone();
        },
        error: function () {
            if (reqSeq !== _custReqSeq) return;
            ajaxLoading(1);
        },
    });
}

/* ── Services lazy-load helpers ─────────────────────────────────────────── */

/**
 * Fetch customer tags from services and invoke callback with the response.
 * Caller is responsible for calling custTagFilter.setItems() and showing the button.
 * @param {Function} onLoaded  Called with the raw response object on success
 * @returns {void}
 */
function loadCustomerTags(onLoaded) {
    $.ajax({
        url     : global_services_url + 'api/customers/getCustomerTags',
        method  : 'GET',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: JwtData.Org.OrgUID },
        success : function (response) {
            if (typeof onLoaded === 'function') onLoaded(response);
        }
    });
}

/**
 * Fetch customer stats from services and populate the stat card elements.
 * Respects _custShowStats gate — call this only when stats are enabled.
 * @returns {void}
 */
function loadCustomerStats() {
    $.ajax({
        url     : global_services_url + 'api/customers/getCustomerStats',
        method  : 'GET',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: JwtData.Org.OrgUID },
        success : function (response) {
            if (!response.Error && response.Data) updateCustomerStats(response.Data);
        }
    });
}

/**
 * Fetch group stats from services and invoke callback with the response.
 * @param {Function} onLoaded  Called with the raw response object on success
 * @returns {void}
 */
function loadGroupStats(onLoaded) {
    $.ajax({
        url     : global_services_url + 'api/customers/getGroupStats',
        method  : 'GET',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: JwtData.Org.OrgUID },
        success : function (response) {
            if (typeof onLoaded === 'function') onLoaded(response);
        }
    });
}

/* ── HTML generation helpers ────────────────────────────────────────────── */

/**
 * Escape text content for safe insertion as HTML text.
 * @param {*} str
 * @returns {string}
 */
function _escHtml(str) {
    return $('<div>').text(String(str == null ? '' : str)).html();
}

/**
 * Escape a value for use inside an HTML attribute (double-quoted).
 * @param {*} str
 * @returns {string}
 */
function _escHtmlAttr(str) {
    return String(str == null ? '' : str)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}



/**
 * Build table row HTML for the customer list from Nest.js JSON data.
 * @param {Array}  data         Array of customer record objects from Nest.js response
 * @param {number} serialStart  Zero-based offset for the S.No column
 * @returns {string}
 */
function _custHasActiveFiltersOrSearch() {
    if (!window.matchMedia || !window.matchMedia('(max-width: 1024px)').matches) return false;
    var hasSearch = $.trim($('#SearchDetails').val() || '').length >= 3;
    var hasFilters = !$('#custClearFiltersBtn').hasClass('d-none');
    return !!(hasSearch || hasFilters);
}

function generateCustomersHtml(data, serialStart) {
    if (!data || data.length === 0) {
        var cols = $(ModuleTable + ' thead tr:first th:visible').length || 6;
        var filtered = _custHasActiveFiltersOrSearch();
        var title = filtered ? 'No customers found' : 'No customers yet';
        var sub = filtered
            ? 'No matching customers for the current search or filters. Try changing or clearing them.'
            : 'Add your first customer to start managing sales, contacts and payment history.';
        var icon = filtered ? 'ph-magnifying-glass' : 'ph-users-three';
        var actions = filtered
            ? '<div class="cust-empty-actions">' +
              '<button type="button" class="btn cust-empty-clear"><i class="ph ph-arrow-counter-clockwise"></i> Clear Filters</button>' +
              '<a href="javascript:void(0);" class="btn btn-primary px-4" id="btnCreateCustomerEmpty"><i class="ph ph-plus me-1"></i> Add Customer</a>' +
              '</div>'
            : '<a href="javascript:void(0);" class="btn btn-primary px-4" id="btnCreateCustomerEmpty"><i class="ph ph-plus me-1"></i> Add Customer</a>';
        return '<tr class="r2k-empty-row"><td colspan="' + cols + '">' +
            '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
            '<div class="r2k-empty-icon icon-primary"><i class="ph ' + icon + '"></i></div>' +
            '<div class="r2k-empty-title">' + title + '</div>' +
            '<div class="r2k-empty-sub">' + sub + '</div>' +
            actions +
            '</div></div></td></tr>';
    }

    var showSerial = $(ModuleTable + ' thead .th-sno').is(':not(.d-none)');
    var sym = (typeof currencySymbol !== 'undefined') ? currencySymbol : '₹';
    var html = '';

    $.each(data, function (i, list) {
        var sno = serialStart + i + 1;
        var uid = parseInt(list.TablePrimaryUID, 10);
        var sal = list.SalutationName ? _escHtml(list.SalutationName) + '. ' : '';
        var name = sal + _escHtml(list.Name || '—');

        /* Avatar */
        var imgSrc = list.PrimaryImageUrl || (list.Image ? CDN_URL + list.Image : null);
        var imagesJson = _escHtmlAttr(list.AttachmentsJson || '[]');
        var words = (list.Name || '').trim().split(/\s+/);
        var initials = (words[0] ? words[0][0] : '').toUpperCase();
        if (words[1]) initials += words[1][0].toUpperCase();

        var avatarHtml = imgSrc
            ? '<img src="' + _escHtmlAttr(imgSrc) + '" alt="' + name + '" class="rounded-circle cursor-pointer cust-list-img" data-images="' + imagesJson + '" style="width:36px;height:36px;object-fit:cover;" />'
              + '<span class="avatar-initial rounded-circle bg-label-primary d-none">' + initials + '</span>'
            : '<span class="avatar-initial rounded-circle bg-label-primary">' + initials + '</span>';

        /* Status badge */
        var isActive   = parseInt(list.IsActive, 10) === 1;
        var badgeClass = isActive ? 'bg-label-success' : 'bg-label-danger';
        var badgeText  = isActive ? 'Active' : 'In-Active';
        var toggleSt   = isActive ? 0 : 1;
        var toggleIcon = isActive
            ? '<i class="ph ph-x-circle me-2 text-danger"></i>Mark In-Active'
            : '<i class="ph ph-check-circle me-2 text-success"></i>Mark Active';

        var partyHtml = '<span class="chc-trigger" style="cursor:default;"'
            + ' data-name="'   + _escHtmlAttr(list.Name || '')        + '"'
            + ' data-mobile="' + _escHtmlAttr(list.MobileNumber || '') + '"'
            + ' data-code="'   + _escHtmlAttr(list.CountryCode || '')  + '"'
            + (list.Area   ? ' data-area="' + _escHtmlAttr(list.Area)   + '"' : '')
            + (imgSrc      ? ' data-img="'  + _escHtmlAttr(imgSrc)      + '"' : '')
            + '>' + _escHtml(list.Name || '') + '</span>';

        /* Mobile */
        var mobileHtml;
        if (list.MobileNumber) {
            var fullMobile = (list.CountryCode ? list.CountryCode + ' ' : '') + list.MobileNumber;
            var waNum = (list.CountryCode + list.MobileNumber).replace(/[^0-9]/g, '');
            mobileHtml = '<div class="d-flex align-items-center gap-1">'
                + '<span class="copy-mobile cursor-pointer" data-mobile="' + _escHtmlAttr(list.MobileNumber) + '" data-bs-toggle="tooltip" data-bs-placement="top" title="Click to copy mobile number" style="font-size:var(--r2k-text-82);">'
                + _escHtml(fullMobile) + '</span></div>'
                + '<a href="https://wa.me/' + _escHtmlAttr(waNum) + '?text=Hi" target="_blank" class="text-success" style="font-size:var(--r2k-text-75);"><i class="ph ph-whatsapp-logo me-1"></i>WhatsApp</a>';
        } else {
            mobileHtml = '<span class="text-muted">—</span>';
        }

        /* GSTIN / Company */
        var gstinHtml = '';
        if (list.GSTIN) {
            gstinHtml += '<div style="font-size:var(--r2k-text-82);font-family:monospace;">' + _escHtml(list.GSTIN) + '</div>';
        }
        if (list.CompanyName) {
            gstinHtml += '<div class="text-muted" style="font-size:var(--r2k-text-75);">' + _escHtml(list.CompanyName) + '</div>';
        } else if (!list.GSTIN) {
            gstinHtml = '<span class="text-muted">—</span>';
        }

        /* Closing Balance */
        var bal      = Math.round(parseFloat(list.ClosingBalance) || 0);
        var balType  = list.ClosingBalanceType || 'Debit';
        var balClass = bal === 0 ? 'text-muted' : (balType === 'Debit' ? 'text-success' : 'text-danger');
        var balLabel = bal === 0 ? '' : (balType === 'Debit' ? 'To Collect' : 'To Pay');
        var balHtml  = '<div class="fw-semibold ' + balClass + '">' + sym + ' ' + (typeof smartDecimal === 'function' ? smartDecimal(bal) : bal) + '</div>'
                     + '<div style="font-size:var(--r2k-text-sm);color:#aaa;">' + balLabel + '</div>';

        /* Updated On */
        var dtObj    = r2kFormatDateTime(list.UpdatedOn);
        var dateHtml = '<div class="r2k-col-date">' + dtObj.formatted + '</div>'
                     + (dtObj.ago ? '<div class="r2k-col-date-ago">' + dtObj.ago + '</div>' : '')
                     + '<div class="text-muted r2k-col-date-by">by ' + _escHtml(list.UpdatedBy || '—') + '</div>';

        /* Customer Type badge */
        var custTypeHtml = list.CustomerTypeName
            ? '<span class="badge bg-label-primary">' + _escHtml(list.CustomerTypeName) + '</span>'
            : '<span class="text-muted">—</span>';

        /* Action dropdown extra items */
        var waItem = '';
        var emailItem = '';
        if (list.MobileNumber) {
            var waMobileNum = list.MobileNumber.replace(/[^0-9]/g, '');
            waItem = '<li><a class="dropdown-item" href="https://wa.me/' + _escHtmlAttr(waMobileNum) + '?text=Hi" target="_blank"><i class="ph ph-whatsapp-logo me-2 text-success"></i>Send WhatsApp</a></li>'
                   + '<li class="d-none"><button class="dropdown-item comm-send-single" data-commtype="SMS" data-recipienttype="Customer"'
                   + ' data-uid="' + uid + '" data-name="' + _escHtmlAttr(list.Name || '') + '" data-mobile="' + _escHtmlAttr(list.MobileNumber || '') + '" data-email="' + _escHtmlAttr(list.EmailAddress || '') + '">'
                   + '<i class="ph ph-chat-circle me-2 text-info"></i>Send SMS</button></li>';
        }
        if (list.EmailAddress) {
            emailItem = '<li><button class="dropdown-item comm-send-single" data-commtype="Email" data-recipienttype="Customer"'
                      + ' data-uid="' + uid + '" data-name="' + _escHtmlAttr(list.Name || '') + '" data-mobile="' + _escHtmlAttr(list.MobileNumber || '') + '" data-email="' + _escHtmlAttr(list.EmailAddress || '') + '">'
                      + '<i class="ph ph-envelope me-2 text-primary"></i>Send Email</button></li>';
        }

        html += '<tr>'
            + '<td><div class="form-check mb-0"><input class="form-check-input table-chkbox customerCheck" type="checkbox" value="' + uid + '"></div></td>'
            + '<td class="' + (showSerial ? '' : 'd-none') + ' table-serialno"><span class="text-muted" style="font-size:var(--r2k-text-78);">' + sno + '</span></td>'
            + '<td>'
            +   '<div class="d-flex align-items-center gap-2">'
            +     '<div class="avatar avatar-sm me-1">' + avatarHtml + '</div>'
            +     '<div>'
            +       '<a href="javascript:void(0);" class="cust-profile-link r2k-profile-link fw-semibold text-body text-decoration-none" data-uid="' + uid + '" title="View Profile">' + partyHtml + '</a>'
            +       (list.CompanyName ? '<div class="cust-company-sub">' + _escHtml(list.CompanyName) + '</div>' : '')
            +       ((list.MobileNumber || list.Area) ? (
                        '<div class="cust-mobile-contact-row">'
            +           (list.MobileNumber ? '<span class="cust-mcr-phone"><i class="ph ph-phone cust-mcr-icon"></i>' + _escHtml((list.CountryCode ? list.CountryCode + ' ' : '') + list.MobileNumber) + '</span>' : '')
            +           (list.Area ? '<span class="cust-mcr-area"><i class="ph ph-map-pin cust-mcr-icon"></i>' + _escHtml(list.Area) + '</span>' : '')
            +           '</div>'
                    ) : '')
            +       '<div class="mt-1"><div class="dropdown d-inline-block">'
            +         '<span class="badge ' + badgeClass + ' cursor-pointer" style="font-size:var(--r2k-text-xs);" data-bs-toggle="dropdown">' + badgeText + ' <i class="ph ph-caret-down" style="font-size:var(--r2k-text-65);"></i></span>'
            +         '<ul class="dropdown-menu r2k-action-menu"><li><button class="dropdown-item cust-status-toggle" data-uid="' + uid + '" data-newstatus="' + toggleSt + '">' + toggleIcon + '</button></li></ul>'
            +       '</div></div>'
            +     '</div>'
            +   '</div>'
            + '</td>'
            + '<td>' + (list.Area ? '<span style="font-size:var(--r2k-text-82);">' + _escHtml(list.Area) + '</span>' : '<span class="text-muted">—</span>') + '</td>'
            + '<td>' + mobileHtml + '</td>'
            + '<td>' + gstinHtml + '</td>'
            + '<td>' + balHtml + '</td>'
            + '<td>' + custTypeHtml + '</td>'
            + '<td>' + dateHtml + '</td>'
            + '<td>'
            +   '<div class="d-flex align-items-center justify-content-center gap-1">'
            +     '<button class="btn btn-icon btn-sm text-warning cust-edit-btn" data-uid="' + uid + '" title="Edit"><i class="ph ph-note-pencil"></i></button>'
            +     '<div class="dropdown">'
            +       '<button class="trans-actions-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ph ph-dots-three-vertical fs-5 cust-dd-icon-desk"></i><i class="ph ph-dots-three fs-5 cust-dd-icon-mobile"></i></button>'
            +       '<ul class="dropdown-menu dropdown-menu-end r2k-action-menu">'
            +         '<li class="cust-mobile-edit-li"><button class="dropdown-item cust-edit-btn" data-uid="' + uid + '"><i class="ph ph-note-pencil me-2 text-warning"></i>Edit</button></li>'
            +         '<li class="cust-mobile-edit-sep"><hr class="dropdown-divider my-1"></li>'
            +         '<li><button class="dropdown-item cust-clone-btn" data-uid="' + uid + '"><i class="ph ph-copy me-2 text-secondary"></i>Clone</button></li>'
            +         waItem
            +         emailItem
            +         '<li><hr class="dropdown-divider my-1"></li>'
            +         '<li><button class="dropdown-item text-danger DeleteCustomer" data-customeruid="' + uid + '" data-name="' + _escHtmlAttr(name) + '"><i class="ph ph-trash me-2"></i>Delete</button></li>'
            +       '</ul>'
            +     '</div>'
            +   '</div>'
            + '</td>'
            + '</tr>';
    });

    return html;
}

/**
 * @param {number|string} totalCount
 * @param {number|string} pageNo
 * @param {number|string} rowLimit
 * @returns {string}
 */
function generateCustomersPagination(totalCount, pageNo, rowLimit) {
    return generatePagination(totalCount, pageNo, rowLimit);
}

/* ── Groups HTML generation ─────────────────────────────────────────────── */

/**
 * Build tbody rows for the Groups table from services JSON data.
 * Mirrors application/views/customers/groups/list.php exactly.
 * @param {Array}  data         Array of group records from services
 * @param {number} serialStart  0-based row offset for serial numbering
 * @returns {string}
 */
function generateGroupsHtml(data, serialStart) {
    if (!Array.isArray(data) || !data.length) {
        return '<tr class="r2k-empty-row"><td colspan="9">' +
            '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">' +
            '<div class="r2k-empty-icon icon-warning"><i class="ph ph-stack"></i></div>' +
            '<div class="r2k-empty-title">No customer groups yet</div>' +
            '<div class="r2k-empty-sub">Create groups to organise customers by business relationship, territory or account type.</div>' +
            '<button type="button" class="btn btn-primary px-4 btn-new-group"><i class="ph ph-plus me-1"></i> Create Group</button>' +
            '</div></div></td></tr>';
    }

    var typeColors = {
        'Business Group':  { bg: '#f0efff', c: '#696cff' },
        'Branch Group':    { bg: '#e0f7fa', c: '#0097a7' },
        'Family Group':    { bg: '#fce8ff', c: '#9333ea' },
        'Corporate Group': { bg: '#e8f5e9', c: '#2e7d32' },
        'Dealer Network':  { bg: '#fff3e0', c: '#ef6c00' },
        'Franchise Group': { bg: '#fce4ec', c: '#c62828' },
        'Custom':          { bg: '#f5f5f5', c: '#616161' }
    };

    var html = '';
    $.each(data, function (i, row) {
        var uid        = parseInt(row.GroupUID, 10) || 0;
        var isActive   = parseInt(row.IsActive, 10) === 1;
        var groupType  = _escHtml(row.GroupType || 'Business Group');
        var receivable = parseFloat(row.TotalReceivable) || 0;
        var payable    = parseFloat(row.TotalPayable)    || 0;
        var members    = parseInt(row.MemberCount, 10)   || 0;
        var name       = _escHtml(row.GroupName  || '—');
        var code       = _escHtml(row.GroupCode  || '');
        var primary    = _escHtml(row.PrimaryName || '');
        var tc         = typeColors[row.GroupType] || { bg: '#f5f5f5', c: '#616161' };

        /* Outstanding cell */
        var outstandingHtml;
        if (receivable > 0) {
            outstandingHtml = '<div class="grp-balance-value text-success" style="font-size:var(--r2k-text-82);font-weight:600;color:#28a745;">' +
                              currencySymbol + ' ' + smartDecimal(receivable) + '</div>' +
                              '<div class="grp-balance-type" style="font-size:var(--r2k-text-70);">Receivable</div>';
        } else if (payable > 0) {
            outstandingHtml = '<div class="grp-balance-value text-danger" style="font-size:var(--r2k-text-82);font-weight:600;color:#dc3545;">' +
                              currencySymbol + ' ' + smartDecimal(payable) + '</div>' +
                              '<div class="grp-balance-type" style="font-size:var(--r2k-text-70);">Payable</div>';
        } else {
            outstandingHtml = '<span class="text-muted grp-balance-settled" style="font-size:var(--r2k-text-md);">Settled</span>';
        }

        /* Contact cell */
        var contactHtml;
        if (row.ContactPerson || row.Mobile) {
            contactHtml = '';
            if (row.ContactPerson) contactHtml += '<div style="font-size:var(--r2k-text-82);">' + _escHtml(row.ContactPerson) + '</div>';
            if (row.Mobile)        contactHtml += '<div class="text-muted" style="font-size:.74rem;">' + _escHtml(row.Mobile) + '</div>';
        } else {
            contactHtml = '<span class="text-muted">—</span>';
        }

        html +=
            '<tr>' +
            '<td><div class="form-check mb-0"><input class="form-check-input table-chkbox grpCheck" type="checkbox" value="' + uid + '"></div></td>' +
            '<td>' +
                '<div class="fw-semibold">' +
                    '<button type="button" class="btn btn-link p-0 text-body fw-semibold grp-view-btn" data-uid="' + uid + '" title="View group details" aria-label="View group details: ' + name + '" style="text-decoration:none;font-size:inherit;">' + name + '</button>' +
                '</div>' +
                (primary ? '<div class="text-muted" style="font-size:.74rem;"><i class="ph ph-star" style="color:#f59e0b;font-size:var(--r2k-text-sm);"></i> ' + primary + '</div>' : '') +
            '</td>' +
            '<td>' + (code ? '<span style="font-size:var(--r2k-text-md);font-family:monospace;">' + code + '</span>' : '<span class="text-muted">—</span>') + '</td>' +
            '<td><span class="badge" style="background:' + tc.bg + ';color:' + tc.c + ';font-size:var(--r2k-text-sm);font-weight:600;">' + groupType + '</span></td>' +
            '<td class="text-center"><span class="badge bg-label-primary" style="font-size:var(--r2k-text-78);">' + members + '</span></td>' +
            '<td>' + contactHtml + '</td>' +
            '<td class="text-end">' + outstandingHtml + '</td>' +
            '<td>' +
                '<div class="dropdown d-inline-block">' +
                    '<span class="badge ' + (isActive ? 'bg-label-success' : 'bg-label-danger') + ' cursor-pointer" style="font-size:var(--r2k-text-xs);" data-bs-toggle="dropdown">' +
                        (isActive ? 'Active' : 'Inactive') + ' <i class="ph ph-caret-down" style="font-size:var(--r2k-text-65);"></i>' +
                    '</span>' +
                    '<ul class="dropdown-menu r2k-action-menu">' +
                        '<li><button class="dropdown-item grp-status-toggle" data-uid="' + uid + '" data-newstatus="' + (isActive ? 0 : 1) + '">' +
                            (isActive ? '<i class="ph ph-x-circle me-2 text-danger"></i>Mark Inactive' : '<i class="ph ph-check-circle me-2 text-success"></i>Mark Active') +
                        '</button></li>' +
                    '</ul>' +
                '</div>' +
            '</td>' +
            '<td class="text-center">' +
                '<div class="d-flex align-items-center justify-content-center gap-1">' +
                    '<button type="button" class="btn btn-icon btn-sm text-warning grp-edit-btn" data-uid="' + uid + '" title="Edit"><i class="ph ph-note-pencil"></i></button>' +
                    '<div class="dropdown">' +
                        '<button type="button" class="btn btn-icon btn-sm text-secondary" data-bs-toggle="dropdown" aria-expanded="false" title="More options"><i class="ph ph-dots-three-vertical"></i></button>' +
                        '<ul class="dropdown-menu dropdown-menu-end r2k-action-menu">' +
                            '<li><button class="dropdown-item text-danger grp-delete-btn" data-uid="' + uid + '"><i class="ph ph-trash me-2"></i>Delete</button></li>' +
                        '</ul>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '</tr>';
    });
    return html;
}

/**
 * Build pagination HTML for the Groups table.
 * Identical structure to customers pagination — delegates to shared generator.
 * @param {number|string} totalCount
 * @param {number|string} pageNo
 * @param {number|string} rowLimit
 * @returns {string}
 */
function generateGroupsPagination(totalCount, pageNo, rowLimit) {
    return generateCustomersPagination(totalCount, pageNo, rowLimit);
}

function deleteCustomer(DeleteId) {
    $.ajax({
        url     : global_services_url + 'api/customers/deleteCustomerData',
        method  : 'POST',
        dataType: 'json',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: JwtData.Org.OrgUID, userId: JwtData.User.UserUID, CustomerUID: DeleteId },
        success: function (response) {
            if (response.Error) {
                showAlertMessageSwal('error', '', response.Message);
            } else {
                showToastNotification(response.Message, 'success');
                hideUIBlock();
                ajaxLoading(0);
                getCustomersDetails(PageNo, RowLimit, Filter);
            }
        }
    });
}

function deleteMultipleCustomers() {
    var postData = _custSelectAllMode
        ? { orgId: JwtData.Org.OrgUID, SelectAll: 1, Filter: JSON.stringify(Filter) }
        : { orgId: JwtData.Org.OrgUID, CustomerUIDs: SelectedUIDs };
    $.ajax({
        url     : global_services_url + 'api/customers/deleteBulkCustomers',
        method  : 'POST',
        dataType: 'json',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : postData,
        success: function (response) {
            if (response.Error) {
                showAlertMessageSwal('error', '', response.Message);
            } else {
                showToastNotification(response.Message, 'success');
                SelectedUIDs = [];
                _custClearSelectAll();
                hideUIBlock();
                ajaxLoading(0);
                getCustomersDetails(PageNo, RowLimit, Filter);
            }
        },
    });
}

function toggleCustomerStatus(CustomerUID, IsActive) {
    $.ajax({
        url     : global_services_url + 'api/customers/toggleCustomerStatus',
        method  : 'POST',
        dataType: 'json',
        headers : { Authorization: 'Bearer ' + JwtToken },
        data    : { orgId: JwtData.Org.OrgUID, CustomerUID: CustomerUID, IsActive: IsActive },
        success: function (response) {
            if (response.Error) {
                showAlertMessageSwal('error', '', response.Message);
            } else {
                showToastNotification(response.Message, 'success');
                hideUIBlock();
                ajaxLoading(0);
                getCustomersDetails(PageNo, RowLimit, Filter);
            }
        }
    });
}

function updateCustomerStats(stats) {
    if (!stats) return;
    var s = stats;
    $('.cust-stat-total').text(Number(s.TotalCount || 0).toLocaleString());
    $('.cust-stat-active').text(Number(s.ActiveCount || 0).toLocaleString());
    $('.cust-stat-month').text(Number(s.MonthCount || 0).toLocaleString());
    $('.cust-stat-fy').text(Number(s.FYCount || 0).toLocaleString());
    $('.cust-stat-lastmonth').text(Number(s.LastMonthCount || 0).toLocaleString());
}

// ── Page-level callback: refresh list after any save ─────────────────────
/**
 * @param {Object} response
 * @returns {void}
 */
function _custPageSaveSuccess(response) {
    hideUIBlock();
    ajaxLoading(0);
    var msg = response ? response.Message : '';
    if (msg) showToastNotification(msg, 'success');
    getCustomersDetails(PageNo, RowLimit, Filter);
}

// ── Customer list image → open gallery from data-images (no AJAX) ────────────
$(document).on('click', '.cust-list-img', function(e) {
    e.stopPropagation();
    var raw = $(this).data('images');
    try {
        var imgs = typeof raw === 'string' ? JSON.parse(raw) : raw;
        if (imgs && imgs.length) { openImageGallery(imgs, 0); return; }
    } catch(err) {}
    var src = this.src;
    if (src) openImageGallery([{ url: src, name: '' }], 0);
});

// ── Open modal triggers ───────────────────────────────────────────────────
$(document).on('click', '.cust-edit-btn', function () {
    CustomerForm.open('edit', $(this).data('uid'), { onSaveSuccess: _custPageSaveSuccess });
});

$(document).on('click', '.cust-clone-btn', function () {
    CustomerForm.open('clone', $(this).data('uid'), { onSaveSuccess: _custPageSaveSuccess });
});

// ── Communication: single send ────────────────────────────────────────────
$(document).on('click', '.comm-send-single', function () {
    var $btn = $(this);
    openCommModal(
        $btn.data('commtype'),
        $btn.data('recipienttype'),
        [$btn.data('uid')],
        [$btn.data('name') || ''],
        [$btn.data('mobile') || ''],
        [$btn.data('email') || '']
    );
});

// ── Communication: bulk show/hide ─────────────────────────────────────────
function _updateBulkCommOptions() {
    var checked = $('.customerCheck:checked').length > 0;
    $('#BulkEmailOption').toggleClass('d-none', !checked);
}

$(document).on('change', '.customerCheck', function () {
    _updateBulkCommOptions();
});

$(document).on('click', '#btnBulkSms', function () {
    var uids = [], names = [], mobiles = [], emails = [];
    $('.customerCheck:checked').each(function () {
        var $row = $(this).closest('tr');
        var $ref = $row.find('.comm-send-single[data-commtype="Email"]');
        if (!$ref.length) $ref = $row.find('.comm-send-single');
        uids.push($(this).val());
        names.push($ref.data('name') || '');
        mobiles.push($ref.data('mobile') || '');
        emails.push($ref.data('email') || '');
    });
    if (uids.length) openCommModal('SMS', 'Customer', uids, names, mobiles, emails);
});

$(document).on('click', '#btnBulkEmail', function () {
    var uids = [], names = [], mobiles = [], emails = [];
    $('.customerCheck:checked').each(function () {
        var $row = $(this).closest('tr');
        var $ref = $row.find('.comm-send-single[data-commtype="Email"]');
        if (!$ref.length) $ref = $row.find('.comm-send-single');
        uids.push($(this).val());
        names.push($ref.data('name') || '');
        mobiles.push($ref.data('mobile') || '');
        emails.push($ref.data('email') || '');
    });
    if (uids.length) openCommModal('Email', 'Customer', uids, names, mobiles, emails);
});


