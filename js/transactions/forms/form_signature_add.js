$(document).ready(function () {
    'use strict';

    var _sigMap   = {};
    var _savedUID = window._savedSigUID || 0;

    /**
     * Populate the signature <select> and pre-select the appropriate option.
     * @param {Array} data - Array of signature objects from JWT or AJAX.
     * @returns {void}
     */
    function _populateSigSelect(data) {
        var $sel = $('#transSignatureSelect');
        $sel.find('option:not(:first)').remove();
        _sigMap = {};

        if (!data || data.length === 0) {
            $('#transSigLoading').addClass('d-none');
            $('#transSigEmpty').removeClass('d-none');
            return;
        }

        var defaultUID = 0;
        $.each(data, function (_, sig) {
            _sigMap[sig.SignatureUID] = sig;
            if (sig.IsDefault && !defaultUID) defaultUID = sig.SignatureUID;
            $sel.append(
                $('<option>', { value: sig.SignatureUID, text: sig.Label })
                    .attr('data-is-default', sig.IsDefault)
            );
        });

        $('#transSigLoading').addClass('d-none');
        $('#transSigControls').removeClass('d-none');

        // Pre-select: saved UID (edit mode) → default → first
        var selectUID = _savedUID || defaultUID || data[0].SignatureUID;
        $sel.val(selectUID);
        _renderPreview(selectUID);
    }

    /**
     * Render the signature preview panel for the given UID.
     * @param {number} uid - SignatureUID to preview.
     * @returns {void}
     */
    function _renderPreview(uid) {
        $('#transSignatureUID').val(uid || '');

        if (!uid || !_sigMap[uid]) {
            $('#transSigPlaceholder').removeClass('d-none');
            $('#transSigPreviewContent').addClass('d-none');
            $('#transSigPreviewLabel').text('');
            $('#transSigMeta').css('display', 'none');
            return;
        }

        var sig        = _sigMap[uid];
        var label      = sig.Label;
        var type       = sig.SignatureType;
        var badgeClass = type === 'Draw' ? 'bg-label-info' : 'bg-label-secondary';
        var badgeText  = type === 'Draw' ? '<i class="ph ph-pencil me-1"></i>Drawn' : '<i class="ph ph-image me-1"></i>Uploaded';

        $('#transSigPreviewImg').attr('src', sig.ImgSrc);
        $('#transSigPreviewName').text(label);
        $('#transSigPreviewLabel').text(label);
        $('#transSigTypeBadge').removeClass('bg-label-info bg-label-secondary').addClass(badgeClass).html(badgeText);
        $('#transSigDefaultBadge').html(sig.IsDefault ? '<i class="ph ph-star me-1" style="color:#f59e0b;"></i>Default' : '');
        $('#transSigMeta').css('display', '');
        $('#transSigPlaceholder').addClass('d-none');
        $('#transSigPreviewContent').removeClass('d-none');
    }

    /* Load signatures: JWT data if available, otherwise fall back to AJAX */
    if (window._sigData !== null && window._sigData !== undefined) {
        _populateSigSelect(window._sigData);
    } else {
        ajaxLoading(0);
        $.ajax({
            url    : global_services_url + 'api/profile/getSignaturesJson',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : { orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function (resp) {
                ajaxLoading(1);
                _populateSigSelect(resp.Error ? [] : resp.Data);
            },
            error: function () {
                ajaxLoading(1);
                $('#transSigLoading').addClass('d-none');
            }
        });
    }

    $(document).on('change', '#transSignatureSelect', function () {
        _renderPreview(parseInt($(this).val()) || 0);
    });

});
