$(document).ready(function () {

    /* Guard against transaction number exceeding INT max (2,147,483,647) */
    var _MAX_TRANS_NUM = 2147483647;
    $('#transNumber').on('input', function () {
        var v = parseInt($(this).val(), 10) || 0;
        $(this).toggleClass('is-invalid', v > _MAX_TRANS_NUM);
    });


    /* No-prefix blocking modal — only rendered when PrefixData is empty */
    var $npModal = $('#noPrefixBlockModal');
    if ($npModal.length) {
        $('body').append($npModal);
        var _npModal = new bootstrap.Modal($npModal[0], { backdrop: 'static', keyboard: false });
        _npModal.show();
        $(document).on('keydown.noPrefixBlock', function (e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }
        });
    }

    /* Series-exhausted blocking modal — only rendered when all series are full */
    var $seModal = $('#seriesExhaustedModal');
    if ($seModal.length) {
        $('body').append($seModal);
        var _seModal = new bootstrap.Modal($seModal[0], { backdrop: 'static', keyboard: false });
        _seModal.show();
        $(document).on('keydown.seriesExhausted', function (e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }
        });
    }

});
