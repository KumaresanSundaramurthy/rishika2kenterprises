<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(function() {

    var _orderUID      = <?= (int)$order->OrderUID ?>;
    var _targetPlanUID = <?= (int)$order->SectorPlanUID ?>;
    var _renewalType   = '<?= strtolower(addslashes($order->RenewalType ?? 'renewal')) ?>';
    var _svcUrl        = '<?= rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/' ?>';
    var _jwtToken      = '<?= addslashes($this->pageData['JwtToken'] ?? '') ?>';

    /**
     * @returns {object}
     */
    function _authHeaders() {
        return { Authorization: 'Bearer ' + _jwtToken };
    }

    /**
     * On page load, verify the order is still Pending and the plan hasn't been
     * upgraded already by another concurrent session.
     * @returns {void}
     */
    function _checkOrderStillValid() {
        /* Plan-match check is only meaningful for upgrades — on a renewal the
           subscriber is already on the target plan, so the check would always fire. */
        if (_renewalType !== 'upgrade') return;

        $.ajax({
            url     : _svcUrl + 'api/subscription/myPlan',
            headers : _authHeaders(),
            global  : false,
            success : function(res) {
                if (!res.Data) return;
                var currentPlanUID = parseInt(res.Data.SectorPlanUID || 0, 10);
                if (currentPlanUID === _targetPlanUID) {
                    $('#alreadyUpgradedBanner').removeClass('d-none');
                    $('#btnPayNow').prop('disabled', true);
                }
            }
        });
    }

    _checkOrderStillValid();

    /**
     * @returns {void}
     */
    $('#btnPayNow').on('click', function() {
        var $btn = $(this).prop('disabled', true);
        $('#payBtnText').addClass('d-none');
        $('#paySpinner').removeClass('d-none');
        ajaxLoading(0);

        $.ajax({
            url         : _svcUrl + 'api/subscription/createOrderPayment',
            method      : 'POST',
            contentType : 'application/json',
            headers     : _authHeaders(),
            data        : JSON.stringify({ order_uid: _orderUID }),
            dataType    : 'json',
            success : function(res) {
                ajaxLoading(1);
                if (res.Error || !res.OrderId) {
                    _resetBtn($btn);
                    /* Order no longer Pending — another admin completed or replaced it */
                    if (res.Message && res.Message.toLowerCase().indexOf('not found') !== -1) {
                        $('#orderCancelledBanner').removeClass('d-none');
                        $('#btnPayNow').prop('disabled', true);
                    } else {
                        showToastNotification(res.Message || 'Could not initiate payment. Please try again.', 'error');
                    }
                    return;
                }
                _openRazorpay(res, $btn);
            },
            error: function() {
                ajaxLoading(1);
                _resetBtn($btn);
                showToastNotification('Network error. Please try again.', 'error');
            }
        });
    });

    /**
     * Open the Razorpay checkout modal.
     * @param {object} res  Response from createOrderPayment
     * @param {jQuery} $btn
     * @returns {void}
     */
    function _openRazorpay(res, $btn) {
        var options = {
            key         : res.KeyId,
            amount      : res.Amount,
            currency    : res.Currency,
            name        : res.OrgName,
            order_id    : res.OrderId,
            prefill     : { name: res.OrgName, email: res.OrgEmail },
            theme       : { color: '#696cff' },
            handler: function(payment) {
                _verifyPayment(payment, $btn);
            },
            modal: {
                ondismiss: function() { _resetBtn($btn); }
            }
        };
        new Razorpay(options).open();
    }

    /**
     * POST payment details to confirm and mark the order paid.
     * Retries up to 3 times on network failure — Razorpay has already captured the
     * payment at this point, so we must not prompt the user to retry via Pay Now.
     * @param {object} payment  Razorpay success payload
     * @param {jQuery} $btn
     * @param {number} [attempt]  Current attempt number (1-indexed, default 1)
     * @returns {void}
     */
    function _verifyPayment(payment, $btn, attempt) {
        attempt = attempt || 1;
        /* AjaxLoading is already 1 at this point (set in createOrderPayment success).
           Do NOT call ajaxLoading(0) here — that would suppress the overlay.
           The global ajaxStart handler fires when this AJAX starts and shows the overlay. */
        $.ajax({
            url         : _svcUrl + 'api/subscription/confirmOrderPayment',
            method      : 'POST',
            contentType : 'application/json',
            headers     : _authHeaders(),
            data        : JSON.stringify({
                order_uid           : _orderUID,
                razorpay_order_id   : payment.razorpay_order_id,
                razorpay_payment_id : payment.razorpay_payment_id,
                razorpay_signature  : payment.razorpay_signature,
            }),
            dataType    : 'json',
            success : function(res) {
                if (res.Error) {
                    ajaxLoading(1);
                    _resetBtn($btn);
                    showToastNotification(res.Message || 'Payment verification failed. Please contact support.', 'error');
                    return;
                }
                /* Keep overlay alive through the redirect — ajaxStop fires after this AJAX
                   completes; _r2kRedirecting prevents hideUIBlock() from closing the overlay. */
                window._r2kRedirecting = true;
                showToastNotification('Payment successful!', 'success');
                setTimeout(function() { window.location.href = '<?= base_url('subscription/dashboard') ?>'; }, 1500);
            },
            error: function() {
                if (attempt < 3) {
                    /* Retry with 3s delay — payment is captured, we must confirm it */
                    setTimeout(function() { _verifyPayment(payment, $btn, attempt + 1); }, 3000);
                    return;
                }
                /* All 3 attempts failed — payment was captured, do not let user retry via Pay Now */
                ajaxLoading(1);
                _resetBtn($btn);
                $('#btnPayNow').prop('disabled', true);
                showToastNotification(
                    'Your payment was processed but confirmation failed due to a network issue. ' +
                    'Please do NOT retry. Contact support with Order ID: ' + _orderUID,
                    'error'
                );
            }
        });
    }

    /**
     * Re-enable the Pay button after an error or modal dismiss.
     * @param {jQuery} $btn
     * @returns {void}
     */
    function _resetBtn($btn) {
        $btn.prop('disabled', false);
        $('#payBtnText').removeClass('d-none');
        $('#paySpinner').addClass('d-none');
    }

    /* Keep the NestJS Redis session alive while the user is on this page.
       Pings every 2 minutes so the session doesn't expire mid-payment. */
    setInterval(function() {
        $.ajax({
            url     : _svcUrl + 'api/subscription/myPlan',
            headers : _authHeaders(),
            global  : false,
            error   : function(xhr) {
                if (xhr.status === 401) {
                    showToastNotification('Your session has expired. Please log in again to complete the payment.', 'error');
                }
            }
        });
    }, 2 * 60 * 1000);

});
</script>
