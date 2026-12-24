<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<script>
/* global $, global_services_url, JwtData, ajaxLoading, showToastNotification */
$(function () {

    /* ── State ─────────────────────────────────────────────────────────────── */
    var _headers      = [];
    var _preview      = [];
    var _rows         = [];   // ALL raw CSV rows (string[][]) returned from /upload
    var _totalRows    = 0;
    var _module       = '';
    var _mapping      = {};
    var _moduleLocked = false;

    /* ── Context helpers ──────────────────────────────────────────────────── */
    /**
     * @returns {{orgId:number, userId:number, branchId:number}}
     */
    function _ctx() {
        return {
            orgId    : parseInt(JwtData.Org.OrgUID,    10),
            userId   : parseInt(JwtData.User.UserUID,  10),
            branchId : parseInt(JwtData.Org.BranchUID, 10),
        };
    }

    /* ── System fields per module ─────────────────────────────────────────── */
    var DI_FIELDS = {
        customers : ['CustomerName','Mobile','Email','GSTIN','BillingAddress','City','State','Pincode','CustomerType','OpeningBalance','OpeningBalanceType'],
        vendors   : ['VendorName','Mobile','Email','GSTIN','BillingAddress','City','State','Pincode','OpeningBalance','OpeningBalanceType'],
        products  : ['ProductName','SKU','Category','Brand','Unit','HSNCode','TaxRate','PurchasePrice','SellingPrice','OpeningStock'],
    };

    var DI_REQUIRED = { customers: ['CustomerName'], vendors: ['VendorName'], products: ['ProductName'] };

    var DI_TEMPLATE_URLS = {
        customers : '<?php echo site_url("settings/dataimport/template/customers"); ?>',
        vendors   : '<?php echo site_url("settings/dataimport/template/vendors"); ?>',
        products  : '<?php echo site_url("settings/dataimport/template/products"); ?>',
    };

    /* ── Module lock / unlock ────────────────────────────────────────────── */
    /**
     * Lock module cards after a file is selected — prevents changing module mid-flow.
     * @returns {void}
     */
    function _lockModules() {
        _moduleLocked = true;
        $('#diModuleGrid').addClass('di-locked');
        $('input[name="diModule"]').prop('disabled', true);
    }

    /**
     * Unlock module cards when the file is cleared.
     * @returns {void}
     */
    function _unlockModules() {
        _moduleLocked = false;
        $('#diModuleGrid').removeClass('di-locked');
        $('input[name="diModule"]').prop('disabled', false);
    }

    /* ── Module card selection ────────────────────────────────────────────── */
    /**
     * @returns {void}
     */
    function _syncModuleUI() {
        _module = $('input[name="diModule"]:checked').val() || '';
        if (_module) {
            $('#diTemplateHint').show();
            $('#diTemplateLink').attr('href', DI_TEMPLATE_URLS[_module] || '#');
        } else {
            $('#diTemplateHint').hide();
        }
        _syncUploadBtn();
    }

    $(document).on('change', 'input[name="diModule"]', function () {
        $('.di-module-card').removeClass('selected');
        $(this).closest('.di-module-card').addClass('selected');
        _syncModuleUI();
    });

    /* Show toast when user tries to click a module card while a file is selected */
    $('#diModuleGrid').on('click', '.di-module-card', function () {
        if (_moduleLocked) {
            showToastNotification('Remove the uploaded file first to change the module.', 'error');
        }
    });

    _syncModuleUI();

    /* ── File drop zone ───────────────────────────────────────────────────── */
    $('#diDropZone').on('click', function (e) {
        /* Ignore clicks that bubbled up from the file input itself — prevents infinite loop. */
        if ($(e.target).is('#diFileInput')) { return; }
        $('#diFileInput').trigger('click');
    });

    $('#diDropZone').on('dragover', function (e) {
        e.preventDefault();
        $(this).addClass('dragover');
    }).on('dragleave drop', function (e) {
        e.preventDefault();
        $(this).removeClass('dragover');
        if (e.type === 'drop') {
            var files = e.originalEvent.dataTransfer.files;
            if (files.length) { _handleFile(files[0]); }
        }
    });

    $('#diFileInput').on('change', function () {
        if (this.files && this.files[0]) { _handleFile(this.files[0]); }
    });

    /**
     * @param {File} file
     * @returns {void}
     */
    function _handleFile(file) {
        if (!file.name.toLowerCase().endsWith('.csv')) {
            showToastNotification('Only CSV files are allowed.', 'error');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            showToastNotification('File is too large. Maximum allowed size is 5 MB.', 'error');
            return;
        }
        $('#diDropZone').addClass('d-none');
        $('#diFileInfo').removeClass('d-none');
        $('#diFileName').text(file.name);
        $('#diFileMeta').text((file.size / 1024).toFixed(1) + ' KB');
        $('#diFileInput').data('file', file);
        _lockModules();
        _syncUploadBtn();
    }

    $('#diFileClear').on('click', function () {
        $('#diFileInfo').addClass('d-none');
        $('#diDropZone').removeClass('d-none');
        $('#diFileInput').val('').removeData('file');
        _unlockModules();
        _syncUploadBtn();
    });

    /**
     * @returns {void}
     */
    function _syncUploadBtn() {
        var hasFile   = !!$('#diFileInput').data('file');
        var hasModule = !!_module;
        $('#diUploadBtn').prop('disabled', !(hasFile && hasModule));
    }

    /* ── Step 1 → upload ─────────────────────────────────────────────────── */
    $('#diUploadBtn').on('click', function () {
        var file = $('#diFileInput').data('file');
        if (!file || !_module) { return; }

        ajaxLoading(1);
        var ctx = _ctx();
        var fd  = new FormData();
        fd.append('file', file);
        fd.append('module', _module);
        fd.append('orgId',    ctx.orgId);
        fd.append('userId',   ctx.userId);
        fd.append('branchId', ctx.branchId);

        $.ajax({
            url         : global_services_url + 'api/data-import/upload',
            method      : 'POST',
            data        : fd,
            processData : false,
            contentType : false,
            dataType    : 'json',
            success : function (resp) {
                ajaxLoading(0);
                if (resp.Error) { showToastNotification(resp.Message || 'Upload failed.', 'error'); return; }
                _headers   = resp.headers   || [];
                _preview   = resp.preview   || [];
                _rows      = resp.rows      || [];
                _totalRows = resp.TotalRows || resp.totalRows || _rows.length;
                _buildMappingUI();
                _goToStep(2);
            },
            error : function () {
                ajaxLoading(0);
                showToastNotification('Upload failed. Please try again.', 'error');
            },
        });
    });

    /* ── Build mapping UI ────────────────────────────────────────────────── */
    /**
     * @returns {void}
     */
    function _buildMappingUI() {
        var fields  = DI_FIELDS[_module] || [];
        var options = '<option value="">— Skip —</option>';
        $.each(fields, function (_, f) { options += '<option value="' + f + '">' + f + '</option>'; });

        var html = '<table class="table table-sm di-map-table"><thead><tr>' +
            '<th>Your CSV column</th><th>System field</th></tr></thead><tbody>';

        $.each(_headers, function (_, h) {
            var matched = _autoMatch(h, fields);
            html += '<tr>' +
                '<td><span class="di-csv-col">' + _esc(h) + '</span></td>' +
                '<td><select class="form-select form-select-sm di-map-sel" data-col="' + _esc(h) + '">' +
                options.replace('value="' + matched + '"', 'value="' + matched + '" selected') +
                '</select></td></tr>';
        });
        html += '</tbody></table>';
        $('#diMappingTable').html(html);

        _buildPreviewTable();
        $('#diPreviewWrap').show();
    }

    /**
     * @param {string} header
     * @param {string[]} fields
     * @returns {string}
     */
    function _autoMatch(header, fields) {
        var h = header.toLowerCase().replace(/[^a-z0-9]/g, '');
        var aliases = {
            customername : 'CustomerName', name : 'CustomerName', customer : 'CustomerName',
            vendorname   : 'VendorName',   vendor : 'VendorName', supplier : 'VendorName',
            productname  : 'ProductName',  product : 'ProductName', item : 'ProductName',
            mobile       : 'Mobile', phone : 'Mobile', mobilenumber : 'Mobile', contact : 'Mobile',
            email        : 'Email', emailaddress : 'Email',
            gstin        : 'GSTIN', gst : 'GSTIN', gstnumber : 'GSTIN',
            address      : 'BillingAddress', billingaddress : 'BillingAddress', addr : 'BillingAddress',
            city         : 'City',
            state        : 'State',
            pincode      : 'Pincode', pin : 'Pincode', zip : 'Pincode',
            customertype : 'CustomerType', type : 'CustomerType',
            openingbalance : 'OpeningBalance', opening : 'OpeningBalance', balance : 'OpeningBalance',
            openingbalancetype : 'OpeningBalanceType', balancetype : 'OpeningBalanceType',
            sku          : 'SKU', code : 'SKU', barcode : 'SKU',
            category     : 'Category', cat : 'Category',
            brand        : 'Brand',
            unit         : 'Unit', uom : 'Unit',
            hsncode      : 'HSNCode', hsn : 'HSNCode',
            taxrate      : 'TaxRate', gstrate : 'TaxRate', tax : 'TaxRate',
            purchaseprice : 'PurchasePrice', costprice : 'PurchasePrice', cost : 'PurchasePrice',
            sellingprice  : 'SellingPrice', saleprice : 'SellingPrice', price : 'SellingPrice', mrp : 'SellingPrice',
            openingstock  : 'OpeningStock', stock : 'OpeningStock', quantity : 'OpeningStock', qty : 'OpeningStock',
        };
        var candidate = aliases[h] || '';
        return fields.indexOf(candidate) !== -1 ? candidate : '';
    }

    /**
     * @returns {void}
     */
    function _buildPreviewTable() {
        if (!_preview.length) { return; }
        var cols = _headers.length;
        var html = '<thead><tr>';
        $.each(_headers, function (_, h) { html += '<th>' + _esc(h) + '</th>'; });
        html += '</tr></thead><tbody>';
        $.each(_preview, function (_, row) {
            html += '<tr>';
            for (var i = 0; i < cols; i++) {
                html += '<td>' + _esc(row[i] || '') + '</td>';
            }
            html += '</tr>';
        });
        html += '</tbody>';
        $('#diPreviewTable').html(html);
    }

    /* ── Step 2 navigation ───────────────────────────────────────────────── */
    $('#diBackToStep1').on('click', function () { _goToStep(1); });

    $('#diValidateBtn').on('click', function () {
        _mapping = _collectMapping();
        var req  = DI_REQUIRED[_module] || [];
        var mapped = Object.values(_mapping);
        var missing = [];
        $.each(req, function (_, f) {
            if (mapped.indexOf(f) === -1) { missing.push(f); }
        });
        if (missing.length) {
            showToastNotification('Required field(s) not mapped: ' + missing.join(', '), 'error');
            return;
        }

        ajaxLoading(1);
        $.ajax({
            url         : global_services_url + 'api/data-import/validate',
            method      : 'POST',
            contentType : 'application/json',
            data        : JSON.stringify($.extend(_ctx(), {
                rows    : _rows,
                headers : _headers,
                mapping : _mapping,
                module  : _module,
            })),
            dataType    : 'json',
            success : function (resp) {
                ajaxLoading(0);
                if (resp.Error) { showToastNotification(resp.Message || 'Validation failed.', 'error'); return; }
                _showReviewStep(resp);
                _goToStep(3);
            },
            error : function () {
                ajaxLoading(0);
                showToastNotification('Validation failed. Please try again.', 'error');
            },
        });
    });

    /**
     * @returns {Object.<string,string>}
     */
    function _collectMapping() {
        var m = {};
        $('.di-map-sel').each(function () {
            var col = $(this).data('col');
            var val = $(this).val();
            if (val) { m[col] = val; }
        });
        return m;
    }

    /* ── Step 3: review ──────────────────────────────────────────────────── */
    /**
     * @param {{TotalRows:number, ErrorCount:number, Errors:Array}} data
     * @returns {void}
     */
    function _showReviewStep(data) {
        var total  = _totalRows;
        var errors = data.ErrorCount || 0;
        var valid  = total - errors;
        $('#diSumTotal').text(total);
        $('#diSumOk').text(valid);
        $('#diSumErr').text(errors);

        if (errors > 0) {
            $('#diErrorListWrap').show();
            var errHtml = '';
            $.each(data.Errors || [], function (_, e) {
                errHtml += '<div class="di-err-row"><span class="di-err-row-num">Row ' + e.row + '</span>' +
                    '<span class="di-err-field">' + _esc(e.field) + '</span>' +
                    '<span class="di-err-msg">' + _esc(e.message) + '</span></div>';
            });
            $('#diErrorList').html(errHtml);
            $('#diErrToggleLabel').text('Show ' + errors + ' error(s)');
        } else {
            $('#diErrorListWrap').hide();
        }

        $('#diResultBanner').addClass('d-none').html('');
        $('#diProgressWrap').hide();
        $('#diStep3Actions').show();
        $('#diImportBtn').prop('disabled', valid === 0).show();
    }

    $('#diErrToggle').on('click', function () {
        var $list = $('#diErrorList');
        var $icon = $('#diErrToggleIcon');
        $list.toggle();
        $icon.toggleClass('ph-caret-down ph-caret-up');
        $('#diErrToggleLabel').text(
            $list.is(':visible')
                ? 'Hide errors'
                : 'Show ' + $('#diSumErr').text() + ' error(s)'
        );
    });

    $('#diBackToStep2').on('click', function () { _goToStep(2); });

    /* ── Step 3: import ──────────────────────────────────────────────────── */
    $('#diImportBtn').on('click', function () {
        var dupAction = $('input[name="diDupAction"]:checked').val() || 'skip';
        var fileName  = $('#diFileName').text() || 'import.csv';

        $('#diImportBtn').prop('disabled', true);
        $('#diBackToStep2').prop('disabled', true);
        $('#diProgressWrap').show();
        _animateProgress();

        $.ajax({
            url         : global_services_url + 'api/data-import/process',
            method      : 'POST',
            contentType : 'application/json',
            data        : JSON.stringify($.extend(_ctx(), {
                rows      : _rows,
                headers   : _headers,
                mapping   : _mapping,
                module    : _module,
                fileName  : fileName,
                dupAction : dupAction,
            })),
            dataType    : 'json',
            success : function (resp) {
                _stopProgress();
                if (resp.Error) {
                    _showResultBanner('danger', '<i class="ph ph-x-circle me-2"></i>' + (resp.Message || 'Import failed.'));
                    $('#diBackToStep2').prop('disabled', false);
                    return;
                }
                _showResultBanner('success',
                    '<i class="ph ph-check-circle me-2"></i>' +
                    '<strong>' + (resp.Success || 0) + '</strong> imported, ' +
                    '<strong>' + (resp.Skipped || 0) + '</strong> skipped, ' +
                    '<strong>' + (resp.Errors  || 0) + '</strong> errors. ' +
                    '<a href="<?php echo site_url('settings/dataimport/history'); ?>" class="ms-2 fw-semibold">View history →</a>'
                );
                $('#diStep3Actions').hide();
                showToastNotification('Import completed successfully.', 'success');
            },
            error : function () {
                _stopProgress();
                _showResultBanner('danger', '<i class="ph ph-x-circle me-2"></i>Import failed. Please try again.');
                $('#diBackToStep2').prop('disabled', false);
            },
        });
    });

    var _progressTimer = null;
    var _progressVal   = 0;

    /**
     * @returns {void}
     */
    function _animateProgress() {
        _progressVal = 0;
        clearInterval(_progressTimer);
        _progressTimer = setInterval(function () {
            _progressVal = Math.min(_progressVal + Math.random() * 4, 90);
            $('#diProgressBar').css('width', _progressVal + '%');
            $('#diProgressPct').text(Math.floor(_progressVal) + '%');
        }, 300);
    }

    /**
     * @returns {void}
     */
    function _stopProgress() {
        clearInterval(_progressTimer);
        $('#diProgressBar').css('width', '100%');
        $('#diProgressPct').text('100%');
    }

    /**
     * @param {string} type   'success'|'danger'|'warning'
     * @param {string} html
     * @returns {void}
     */
    function _showResultBanner(type, html) {
        $('#diResultBanner')
            .removeClass('d-none alert-success alert-danger alert-warning')
            .addClass('alert alert-' + type)
            .html(html);
    }

    /* ── Step navigation ──────────────────────────────────────────────────── */
    /**
     * @param {number} step
     * @returns {void}
     */
    function _goToStep(step) {
        $('.di-step-panel').addClass('d-none');
        $('#diPanel' + step).removeClass('d-none');

        $('.di-step').each(function () {
            var s = parseInt($(this).data('step'), 10);
            $(this).toggleClass('active', s === step).toggleClass('done', s < step);
        });

        $('html, body').animate({ scrollTop: $('#diSteps').offset().top - 80 }, 200);
    }

    /* ── Helpers ──────────────────────────────────────────────────────────── */
    /**
     * @param {string} str
     * @returns {string}
     */
    function _esc(str) {
        return $('<div>').text(str).html();
    }

    /**
     * @param {string} str
     * @returns {string}
     */
    function _capitalize(str) {
        return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    }

    /**
     * @param {string} dateStr
     * @returns {string}
     */
    function _fmtDate(dateStr) {
        if (!dateStr) { return '—'; }
        var d = new Date(dateStr);
        return isNaN(d.getTime()) ? dateStr : d.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
    }

});
</script>
