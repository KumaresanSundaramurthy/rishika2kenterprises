<script>
var JwtToken = '<?php echo $JwtToken; ?>';
var JwtData = <?php echo json_encode($JwtData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
var _appLang = <?php echo json_encode((array)($this->lang->language ?? []), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
<?php
$_lp_packs = [];
foreach (['en' => 'english', 'ta' => 'tamil'] as $_lp_code => $_lp_dir) {
    $lang = [];
    $_lp_file = APPPATH . 'language/' . $_lp_dir . '/app_lang.php';
    if (file_exists($_lp_file)) { include $_lp_file; }
    $_lp_packs[$_lp_code] = $lang;
}
unset($_lp_code, $_lp_dir, $_lp_file, $lang);
?>
window._langPacks = <?php echo json_encode($_lp_packs, JSON_UNESCAPED_UNICODE); ?>;
<?php unset($_lp_packs); ?>
var CsrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
const defaultIso2 = '<?php echo $JwtData->Org->OrgCISO2 ?? 'IN'; ?>';
const defaultCCode = '+91';
var RowLimit = <?php echo isset($JwtData->GenSettings->RowLimit) ? $JwtData->GenSettings->RowLimit : 10; ?>;
// Date format settings — available on all pages (customers, vendors, etc.)
var _transFormDateFormat      = '<?php echo addslashes($JwtData->GenSettings->FormDateFormat      ?? 'd-m-Y'); ?>';
var _transListDateFormat      = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat      ?? 'd-m-Y'); ?>';
var _transPrintDateFormat     = '<?php echo addslashes($JwtData->GenSettings->PrintDateFormat     ?? 'd-m-Y'); ?>';
var _transFormDateTimeFormat  = '<?php echo addslashes($JwtData->GenSettings->FormDateTimeFormat  ?? 'd-m-Y H:i'); ?>';
var _transListDateTimeFormat  = '<?php echo addslashes($JwtData->GenSettings->ListDateTimeFormat  ?? 'd-m-Y H:i'); ?>';
var _transPrintDateTimeFormat = '<?php echo addslashes($JwtData->GenSettings->PrintDateTimeFormat ?? 'd-m-Y H:i'); ?>';
var UserRoleUID = <?php echo isset($JwtData->User->RoleUID) ? $JwtData->User->RoleUID : 0; ?>;
var _permsSeen  = <?php echo (int)($JwtData->User->PermsSeenAt ?? 0); ?>;
var PageNo = 1;
var Filter = {};
var AjaxLoading = 1;
var global_base_url   = '<?php echo base_url(); ?>';
var global_services_url = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
var _appBasePath    = global_base_url.replace(window.location.origin, '').replace(/\/$/, '');
var CDN_URL = '<?php echo getenv('FILE_UPLOAD') == 'amazonaws' ? getenv('CDN_URL') : getenv('CFLARE_R2_CDN') ?>';
var defUserImg = '<?php echo '/website/images/logo/avathar_user.png'; ?>';
var myOneDropzone;
var myTwoDropzone;
var quill;
var hasRemovedStoredImage = false;
var SelectedUIDs = [];
var exportModule;
var expActionType;
var delBankDataFlag = 0;
var delBankData = [];
var delAddrDetailFlag = 0;
var delAddrData = [];
const currencySymbol  = '<?php echo $JwtData->GenSettings->CurrenySymbol ?? '₹'; ?>';
const decimalPlaces   = 2;

/* ── Global services AJAX interceptor ───────────────────────────────────────
   Injects Authorization: Bearer on all calls to global_services_url.
   Auto-refreshes the JWT on 401 tokenExpired and retries the queued calls.
   On unrecoverable 401, redirects to login.
   ─────────────────────────────────────────────────────────────────────────*/
(function() {
    var _refreshPending = false;
    var _refreshQueue   = [];

    /**
     * Queues the failed call, triggers one token refresh, then retries all queued calls.
     * @param {Object} origOptions - original $.ajax options before the prefilter wrapped them
     * @returns {void}
     */
    function _retryAfterRefresh(origOptions) {
        _refreshQueue.push(origOptions);
        if (_refreshPending) return;
        _refreshPending = true;
        $.ajax({
            url        : global_services_url + 'api/auth/login/refresh',
            method     : 'POST',
            xhrFields  : { withCredentials: true },
            success    : function(resp) {
                if (resp && resp.token) JwtToken = resp.token;
                _refreshPending = false;
                var queue = _refreshQueue.splice(0);
                $.each(queue, function(_, opts) {
                    $.ajax($.extend(true, {}, opts, { _refreshRetry: true }));
                });
            },
            error      : function() {
                _refreshPending = false;
                _refreshQueue.splice(0);
                window.location.href = global_base_url + 'login';
            }
        });
    }

    $.ajaxPrefilter(function(options, originalOptions) {
        /* Skip retry attempts to prevent infinite loops. */
        if (originalOptions._refreshRetry) return;

        var isServicesCall = !!(options.url && options.url.indexOf(global_services_url) === 0);

        /* Inject current JWT as Authorization header on services calls only. */
        if (isServicesCall) {
            options.headers                  = options.headers || {};
            options.headers['Authorization'] = 'Bearer ' + JwtToken;
        }

        /* Intercept tokenExpired 401 on ALL AJAX calls (services + CI3 endpoints). */
        var origError = originalOptions.error;
        options.error = function(xhr) {
            if (xhr.status === 401) {
                var resp = {};
                try { resp = JSON.parse(xhr.responseText); } catch (e) {}
                if (resp.tokenExpired) {
                    _retryAfterRefresh(originalOptions);
                    return;
                }
            }
            if (origError) origError.apply(this, arguments);
        };
    });
}());

/* ── Session slide on settings saves ────────────────────────────────────────
   After any successful api/settings/update* call, extend the session and its
   Upstash keys back to the full login window via /cache/extend (the API
   re-signs the JWT; this endpoint resets the cookie). JwtToken is swapped so
   in-page service calls keep using the freshly-signed token. */
(function() {
    var _extendedAt = 0;
    $(document).ajaxSuccess(function(e, xhr, opts) {
        if (!opts || !opts.url) return;
        if (opts.url.indexOf(global_services_url) !== 0) return;
        if (opts.url.indexOf('/api/settings/update') === -1) return;
        var now = Date.now();
        if (now - _extendedAt < 3000) return; /* one slide per save burst */
        _extendedAt = now;
        $.post(global_base_url + 'cache/extend', function(r) {
            if (r && !r.Error && r.Token) JwtToken = r.Token;
        }, 'json');
    });
}());

$(function() {
	'use strict';

    /* Subscription reminder modal — show once per login+org session.
       Composite value OrgUID|SessionToken: 1 key, never accumulates,
       handles org switching correctly. */
    <?php if (!empty($SubscriptionModalType)): ?>
    (function () {
        var _orgUID    = (JwtData && JwtData.Org)  ? (JwtData.Org.OrgUID          || '') : '';
        var _sessToken = (JwtData && JwtData.User) ? (JwtData.User.SessionToken || '') : '';
        var _expected  = _orgUID + '|' + _sessToken;
        if (_expected !== '|' && sessionStorage.getItem('sub_modal_shown') !== _expected) {
            $('#subReminderModal').modal('show');
            sessionStorage.setItem('sub_modal_shown', _expected);
        }
    }());
    <?php endif; ?>

    // Bootstrap tooltips — init all [data-bs-toggle="tooltip"] elements on page
    $('[data-bs-toggle="tooltip"]').each(function () {
        new bootstrap.Tooltip(this, { trigger: 'hover' });
    });

    // Settings menu toggle
    $('#SettingsMenuBarBtn').click(function() {
        $('#ModulesMenuBar').addClass('d-none');
        $('#SettingsMenuBar').removeClass('d-none');
        $('.menu-settings-pinned').addClass('d-none');
    });
    $('#SettingsBackMenuBarBtn').click(function() {
        $('#SettingsMenuBar').addClass('d-none');
        $('#ModulesMenuBar').removeClass('d-none');
        $('.menu-settings-pinned').removeClass('d-none');
    });

    // Settings sidebar accordion — handle nested menu-toggle clicks independently
    // stopPropagation prevents Sneat Menu.js (bound on #layout-menu) from double-toggling
    $('#SettingsMenuBar').on('click', '.menu-link.menu-toggle', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var $li = $(this).closest('li.menu-item');
        var $sub = $li.children('ul.menu-sub');
        if (!$sub.length) return;
        if ($li.hasClass('open')) {
            $li.removeClass('open');
        } else {
            $li.siblings('li.menu-item.open').removeClass('open');
            $li.addClass('open');
        }
    });


    $('.ChangePasswordBtn').click(function(e) {
        e.preventDefault();
        $('#ChangePasswordModal').modal('show');
        $('#ChangePasswordModal #ResetPasswordForm').trigger('reset');
        $('#ResetPasswordSubBtn').removeAttr('disabled');
    });

    $('#ResetPasswordForm').submit(function(e) {
        e.preventDefault();

        var newPassword = $('#NewPassword').val();
        var confirmPassword = $('#ConfirmPassword').val();
        if (newPassword !== confirmPassword) {
            showToastNotification('Passwords do not match!', 'error');
            return false;
        }

        var oldPassword = $('#OldPassword').val();
        if(oldPassword === newPassword) {
            showToastNotification('Old & New Passwords are same!', 'error');
            return false;
        }

        resetUserPassword($('#ResetPasswordForm').serializeArray());

    });

    // Initialize Dropzone for file upload - Only One will be allowed
    var dropzoneElement = $('#DropzoneOneBasic')[0];
    if (dropzoneElement) {
        myOneDropzone = new Dropzone(dropzoneElement, {
            url: "#",
            autoProcessQueue: false,
            previewTemplate: `
                <div class="dz-preview dz-file-preview">
                    <div class="dz-details">
                        <div class="dz-thumbnail">
                            <img data-dz-thumbnail>
                            <span class="dz-nopreview">No preview</span>
                            <div class="dz-success-mark"></div>
                            <div class="dz-error-mark"></div>
                            <div class="dz-error-message"><span data-dz-errormessage></span></div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
                            </div>
                        </div>
                        <div class="dz-filename" data-dz-name></div>
                        <div class="dz-size" data-dz-size></div>
                    </div>
                </div>
            `,
            parallelUploads: 1,
            maxFilesize: 1, // In MB
            acceptedFiles: ".jpg,.jpeg,.png",
            addRemoveLinks: true,
            maxFiles: 1,
            init: function() {
                this.on("addedfile", function(file) {
                    if (this.files.length > 1) {
                        this.removeFile(this.files[1]); // Only allow one
                    }
                });
                this.on("error", function(file, message) {
                    if (file.size > this.options.maxFilesize * 1024 * 1024) {
                        Swal.fire({
                            icon: "error",
                            title: "File too large",
                            text: "Maximum allowed size is 1 MB.",
                        });
                        this.removeFile(file);
                    }
                });
                this.on("removedfile", function(file) {
                    if (file.isStored) {
                        hasRemovedStoredImage = true;
                    }
                });
                this.on("maxfilesexceeded", function(file) {
                    this.removeFile(file);
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Only one image is allowed.",
                    });
                });
            }
        });

        // Optional: Disable click if one file already added
        $(dropzoneElement).on("click", function(e) {
            if (myOneDropzone.files.length >= 1) {
                e.preventDefault();
                e.stopPropagation();
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Only one image is allowed.",
                });
            }
        });

    }

    var dzElement = $('#DropzoneTwoBasic')[0];
    if (dzElement) {
        myTwoDropzone = new Dropzone(dzElement, {
            url: "#",
            autoProcessQueue: false,
            previewTemplate: `
                <div class="dz-preview dz-file-preview">
                    <div class="dz-details">
                        <div class="dz-thumbnail">
                            <img data-dz-thumbnail>
                            <span class="dz-nopreview">No preview</span>
                            <div class="dz-success-mark"></div>
                            <div class="dz-error-mark"></div>
                            <div class="dz-error-message"><span data-dz-errormessage></span></div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
                            </div>
                        </div>
                        <div class="dz-filename" data-dz-name></div>
                        <div class="dz-size" data-dz-size></div>
                    </div>
                </div>
            `,
            parallelUploads: 1,
            maxFilesize: 1, // In MB
            acceptedFiles: ".jpg,.jpeg,.png",
            addRemoveLinks: true,
            maxFiles: 1,
            init: function() {
                this.on("addedfile", function(file) {
                    if (this.files.length > 1) {
                        this.removeFile(this.files[1]); // Only allow one
                    }
                });
                this.on("error", function(file, message) {
                    if (file.size > this.options.maxFilesize * 1024 * 1024) {
                        Swal.fire({icon: "error", title: "File too large", text: "Maximum allowed size is 1 MB."});
                        this.removeFile(file);
                    }
                });
                this.on("removedfile", function(file) {
                    if (file.isStored) {
                        hasRemovedStoredImage = true;
                    }
                });
                this.on("maxfilesexceeded", function(file) {
                    this.removeFile(file);
                    Swal.fire({icon: "error", title: "Oops...", text: "Only one image is allowed."});
                });
            }
        });

        // Optional: Disable click if one file already added
        $(dzElement).on("click", function(e) {
            if (myTwoDropzone.files.length >= 1) {
                e.preventDefault();
                e.stopPropagation();
                Swal.fire({icon: "error", title: "Oops...", text: "Only one image is allowed."});
            }
        });

    }


    // ── Party hover card ──────────────────────────────────────────────────
    (function () {
        var $pop   = null;
        var _timer = null;

        function _esc(str) { return $('<s>').text(str).html(); }

        function _getOrCreate() {
            if (!$pop) $pop = $('<div class="chc-pop"><div class="chc-card"></div></div>').appendTo('body');
            return $pop;
        }

        $(document).on('mouseenter', '.chc-trigger', function () {
            clearTimeout(_timer);
            var el     = this;
            var $el    = $(el);
            var name   = $el.data('name')   || '';
            var mobile = String($el.data('mobile') || '');
            var code   = String($el.data('code')   || '');
            var area   = $el.data('area')   || '';
            var img    = $el.data('img')    || '';

            var words    = name.trim().split(/\s+/);
            var initials = ((words[0] || '')[0] || '') + ((words[1] || '')[0] || '');
            initials = initials.toUpperCase();

            var avatarHtml = img
                ? '<img class="chc-img" src="' + img + '" alt="">'
                : '<div class="chc-avatar">' + _esc(initials || '?') + '</div>';

            var mobileHtml = '';
            if (mobile) {
                var display = (code ? code + ' ' : '') + mobile;
                var waNum   = (code + mobile).replace(/\D/g, '');
                mobileHtml  = '<div class="chc-mobile">' + _esc(display) +
                    ' <a href="https://wa.me/' + waNum + '?text=Hi" target="_blank" rel="noopener" onclick="event.stopPropagation()">' +
                    '<i class="ph ph-whatsapp-logo chc-wa"></i></a></div>';
            }

            var areaHtml = area ? '<div class="chc-area">' + _esc(area) + '</div>' : '';

            var html = '<div class="chc-inner">' + avatarHtml +
                '<div><div class="chc-name">' + _esc(name) + '</div>' + mobileHtml + areaHtml + '</div>' +
                '</div>';

            var $card = _getOrCreate();
            $card.find('.chc-card').html(html);
            $card.css({ display:'block', top:-999, left:-999 });

            var rect  = el.getBoundingClientRect();
            var cardW = $card.outerWidth();
            var cardH = $card.outerHeight();
            var vpW   = $(window).width();
            var vpH   = $(window).height();
            // position:fixed — viewport-relative coords, no scrollY offset
            var top  = rect.bottom + 6;
            var left = rect.left;

            if (left + cardW > vpW - 8) left = vpW - cardW - 8;
            if (top  + cardH > vpH - 8) top  = rect.top - cardH - 6;

            $card.css({ top: top, left: left });
        });

        $(document).on('mouseleave', '.chc-trigger', function () {
            _timer = setTimeout(function () { if ($pop) $pop.hide(); }, 150);
        });
    }());

});

</script>