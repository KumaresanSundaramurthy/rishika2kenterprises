$(document).ready(function () {

    /* Guard: block split-payment modal if no items are added yet */
    $(document).on('click', '#splitPaymentBtn', function (e) {
        if (!_hasItems()) {
            showToastNotification('Please add at least one product before adding a payment.', 'error');
            e.stopImmediatePropagation();
        }
    });

});
