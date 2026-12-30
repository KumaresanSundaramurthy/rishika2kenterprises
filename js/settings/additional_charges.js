/**
 * Additional Charges — Settings page
 * CRUD for Settings.AdditionalChargesTbl
 *
 * Globals injected by view.php:
 *   CsrfName, CsrfToken, acTaxOptions, acChargeLimit, acChargeCount, acNextSortOrder
 *
 * Modal open/save/reset logic lives in js/common/additional_charge_form.js
 * which fires $(document).trigger('acFormSaved', [resp]) on success.
 */
(function ($) {
    'use strict';

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * @param {string} s
     * @returns {string}
     */
    function escHtml(s) {
        return String(s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    /**
     * Renders Data[] rows from the API into tbody HTML.
     * @param {Array} rows
     * @returns {string}
     */
    function renderRows(rows) {
        if (!rows || rows.length === 0) {
            return '<tr class="r2k-empty-row"><td colspan="7">'
                + '<div class="r2k-list-empty"><div class="r2k-list-empty-inner">'
                + '<div class="r2k-empty-icon icon-info"><i class="ph ph-tag"></i></div>'
                + '<div class="r2k-empty-title">No additional charges yet</div>'
                + '<div class="r2k-empty-sub">Add custom charges like delivery, packaging or handling fees to apply on transactions.</div>'
                + '<button type="button" class="btn btn-primary px-4" id="btnAddChargeEmpty"><i class="ph ph-plus me-1"></i> Add Charge</button>'
                + '</div></div>'
                + '</td></tr>';
        }

        var html = '';
        $.each(rows, function (i, row) {
            var isSystem  = parseInt(row.IsSystem, 10) === 1;
            var showByDef = parseInt(row.ShowByDefault, 10) === 1;
            var taxLabel  = row.TaxName
                ? escHtml(row.TaxName) + (row.TaxPercentage != null ? ' (' + row.TaxPercentage + '%)' : '')
                : '<span class="text-muted">—</span>';
            var desc = row.Description ? escHtml(row.Description) : '<span class="text-muted">—</span>';

            /* charge data passed to edit modal */
            var chargeJson = escHtml(JSON.stringify({
                ChargeUID    : row.ChargeUID,
                Name         : row.Name,
                DisplayName  : row.DisplayName,
                DefaultTaxUID: row.DefaultTaxUID,
                Description  : row.Description,
                ShowByDefault: row.ShowByDefault,
                IsSystem     : row.IsSystem,
                SortOrder    : row.SortOrder,
            }));

            html += '<tr>';
            html += '<td class="text-center">' + (i + 1) + '</td>';
            html += '<td>'
                  + '<span class="fw-semibold">' + escHtml(row.DisplayName) + '</span>'
                  + (isSystem ? ' <span class="badge bg-label-warning ms-1 r2k-text-sm">System</span>' : '')
                  + '</td>';
            html += '<td>' + taxLabel + '</td>';
            html += '<td style="white-space:normal;max-width:260px;">' + desc + '</td>';
            html += '<td class="text-center">'
                  + (showByDef
                      ? '<i class="ph ph-check-circle text-success" title="Yes"></i>'
                      : '<i class="ph ph-x-circle text-muted" title="No"></i>')
                  + '</td>';
            html += '<td class="text-center">' + escHtml(String(row.SortOrder ?? '—')) + '</td>';
            html += '<td class="text-center">';
            if (!isSystem) {
                html += '<button class="btn btn-icon btn-sm text-warning EditAdditionalCharge" data-charge=\'' + chargeJson + '\' title="Edit"><i class="ph ph-note-pencil"></i></button>';
                html += '<button class="btn btn-icon btn-sm text-danger DeleteAdditionalCharge" data-uid="' + row.ChargeUID + '" data-name="' + escHtml(row.DisplayName) + '" title="Delete"><i class="ph ph-trash"></i></button>';
            }
            html += '</td>';
            html += '</tr>';
        });
        return html;
    }

    // ── Sync Add button & count badge ─────────────────────────────────────────

    /**
     * @param {number} chargeCount
     * @param {number} chargeLimit
     * @param {number} nextSortOrder
     * @returns {void}
     */
    function syncState(chargeCount, chargeLimit, nextSortOrder) {
        acChargeCount   = chargeCount;
        acChargeLimit   = chargeLimit;
        acNextSortOrder = nextSortOrder;
        $('#acCountBadge').text(chargeCount + ' / ' + chargeLimit + ' charges used');
        var $btn = $('#btnAddAdditionalCharge');
        if (chargeCount >= chargeLimit) {
            $btn.prop('disabled', true).attr('title', 'Charge limit reached');
        } else {
            $btn.prop('disabled', false).removeAttr('title');
        }
    }

    // ── Open Add ──────────────────────────────────────────────────────────────

    $(document).on('click', '#btnAddAdditionalCharge, #btnAddChargeEmpty', function () {
        if (acChargeCount >= acChargeLimit) {
            showToastNotification('You have reached the maximum of ' + acChargeLimit + ' charges.', 'error');
            return;
        }
        $(document).trigger('acFormOpen', [{ taxOptions: acTaxOptions, sortOrder: acNextSortOrder }]);
    });

    // ── Open Edit ─────────────────────────────────────────────────────────────

    $(document).on('click', '.EditAdditionalCharge', function () {
        var charge = $(this).data('charge');
        if (!charge) return;
        $(document).trigger('acFormOpen', [{ taxOptions: acTaxOptions, chargeData: charge }]);
    });

    // ── React to save ─────────────────────────────────────────────────────────

    $(document).on('acFormSaved', function (_e, resp) {
        if (resp.Data) {
            $('#AdditionalChargesBody').html(renderRows(resp.Data));
            syncState(resp.ChargeCount, resp.ChargeLimit, resp.NextSortOrder);
        }
    });

    // ── Delete ────────────────────────────────────────────────────────────────

    $(document).on('click', '.DeleteAdditionalCharge', function () {
        var uid  = $(this).data('uid');
        var name = $(this).data('name');

        Swal.fire({
            title             : 'Delete "' + escHtml(name) + '"?',
            text              : 'This cannot be undone.',
            icon              : 'warning',
            showCancelButton  : true,
            confirmButtonColor: '#d33',
            confirmButtonText : 'Yes, delete it!',
            cancelButtonColor : '#6c757d',
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url   : global_services_url + 'api/settings/deleteAdditionalCharge',
                method: 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data  : { acChargeUID: uid, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
                success: function (resp) {
                    if (resp.Error) {
                        Swal.fire({ icon: 'error', title: 'Error', text: resp.Message });
                        return;
                    }
                    $('#AdditionalChargesBody').html(renderRows(resp.Data));
                    syncState(resp.ChargeCount, resp.ChargeLimit, resp.NextSortOrder);
                    showToastNotification(resp.Message, 'success');
                },
                error: function () { showToastNotification('Server error. Please try again.', 'error'); },
            });
        });
    });

    // ── Load list on page ready ───────────────────────────────────────────────

    /**
     * @returns {void}
     */
    function loadAdditionalChargesList() {
        $('#AdditionalChargesBody').html(
            '<tr><td colspan="7" class="text-center py-4"><span class="spinner-border spinner-border-sm me-2"></span>Loading...</td></tr>'
        );
        $.ajax({
            url    : global_services_url + 'api/settings/getAdditionalChargesList',
            method : 'GET',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function (resp) {
                if (resp.Error) { showToastNotification(resp.Message, 'error'); return; }
                $('#AdditionalChargesBody').html(renderRows(resp.Data));
                syncState(resp.ChargeCount, resp.ChargeLimit, resp.NextSortOrder);
                if (resp.TaxList) { acTaxOptions = resp.TaxList; }
            },
            error: function () { showToastNotification('Failed to load charges.', 'error'); }
        });
    }

    $(loadAdditionalChargesList);

}(jQuery));
