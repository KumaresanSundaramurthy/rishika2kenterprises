<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pay <?php echo htmlspecialchars($stub->UniqueNumber ?? '', ENT_QUOTES, 'UTF-8'); ?></title>


    <link rel="stylesheet" href="/assets/css/global-scrollbar.css?v=<?php echo file_exists(FCPATH . 'assets/css/global-scrollbar.css') ? filemtime(FCPATH . 'assets/css/global-scrollbar.css') : time(); ?>" />

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
[hidden] { display: none !important; }

body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: linear-gradient(145deg, #1a2d6e 0%, #2e1468 48%, #0f3f70 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1.5rem 1rem 3rem;
}

/* â”€â”€ Card shell â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-card {
    width: 100%;
    max-width: 440px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0, 0, 0, 0.5);
    animation: payFadeUp 0.4s cubic-bezier(0.34, 1.3, 0.64, 1) both;
}

@keyframes payFadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* â”€â”€ Org header banner â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-org-banner {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #6d28d9 100%);
    padding: 1.75rem 1.75rem 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.6rem;
    position: relative;
}

.pay-org-banner::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 20px;
    background: #0f1a3a;
    clip-path: ellipse(55% 100% at 50% 100%);
}

.pay-org-logo-wrap {
    width: 70px; height: 70px;
    border-radius: 16px;
    background: #fff;
    border: none;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 6px 24px rgba(0,0,0,0.3), 0 0 0 3px rgba(255,255,255,0.2);
}

.pay-org-logo-wrap img {
    width: 100%; height: 100%;
    object-fit: contain;
    padding: 8px;
}

.pay-org-initial-text {
    font-size: 1.5rem;
    font-weight: 900;
    color: #fff;
    letter-spacing: -0.02em;
}

.pay-org-banner-name {
    font-size: 1.1rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: 0.01em;
}

.pay-org-banner-sub {
    font-size: 0.78rem;
    color: rgba(255,255,255,0.6);
    font-weight: 500;
}

.pay-org-banner-inv {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 100px;
    padding: 0.22rem 0.75rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: rgba(255,255,255,0.9);
    letter-spacing: 0.03em;
    margin-top: 0.1rem;
}

/* â”€â”€ Card body â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-card-body {
    background: #0f1a3a;
    padding: 1.5rem 1.75rem 1.75rem;
}

/* â”€â”€ Trust strip â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-trust {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    padding: 0.65rem 1rem;
    background: rgba(99, 102, 241, 0.08);
    border: 1px solid rgba(99, 102, 241, 0.15);
    border-radius: 10px;
    margin-bottom: 1.25rem;
}

.pay-trust-item {
    display: flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.72rem;
    font-weight: 600;
    color: rgba(199, 210, 254, 0.65);
}

.pay-trust-sep {
    width: 1px; height: 14px;
    background: rgba(99, 102, 241, 0.2);
}

/* â”€â”€ Customer row â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-customer-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.2rem;
    font-size: 0.83rem;
}

.pay-customer-label { color: rgba(148, 163, 184, 0.55); font-weight: 500; }
.pay-customer-val   { font-weight: 700; color: #e2e8f0; text-align: right; }

/* â”€â”€ Amount breakdown â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-amounts {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 10px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
}

.pay-amt-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.38rem 0;
    font-size: 0.84rem;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.pay-amt-row:last-child { border-bottom: none; padding-bottom: 0; }
.pay-amt-row:first-child { padding-top: 0; }

.pay-amt-key { color: rgba(148, 163, 184, 0.55); }

.pay-amt-val {
    font-weight: 600;
    color: #e2e8f0;
    font-variant-numeric: tabular-nums;
}

.pay-amt-row.balance .pay-amt-key {
    font-weight: 700;
    color: rgba(199, 210, 254, 0.8);
}

.pay-amt-row.balance .pay-amt-val {
    color: #a5b4fc;
    font-weight: 800;
}

/* â”€â”€ Amount to pay box â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-to-pay {
    background: linear-gradient(135deg, rgba(99,102,241,0.18) 0%, rgba(139,92,246,0.14) 100%);
    border: 1px solid rgba(165, 180, 252, 0.3);
    border-radius: 12px;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
}

.pay-to-pay-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: rgba(199, 210, 254, 0.6);
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.pay-to-pay-amount {
    font-size: 1.75rem;
    font-weight: 900;
    color: #f0f4f8;
    letter-spacing: -0.02em;
    font-variant-numeric: tabular-nums;
}

/* â”€â”€ Alert â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-alert {
    display: none;
    align-items: flex-start;
    gap: 0.5rem;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 8px;
    padding: 0.65rem 0.85rem;
    font-size: 0.82rem;
    color: #fca5a5;
    line-height: 1.45;
    margin-bottom: 1rem;
}

.pay-alert.show { display: flex; }

/* â”€â”€ Pay button â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-btn {
    width: 100%;
    padding: 0.9rem 1.5rem;
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-size: 1rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    box-shadow: 0 4px 20px rgba(99, 102, 241, 0.5);
    transition: all 0.2s;
    margin-bottom: 0.9rem;
}

.pay-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #818cf8 0%, #a78bfa 100%);
    box-shadow: 0 6px 28px rgba(99, 102, 241, 0.65);
    transform: translateY(-1px);
}

.pay-btn:active:not(:disabled) { transform: translateY(0); }

.pay-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }

/* â”€â”€ Spinner â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-spinner {
    display: inline-block;
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.25);
    border-top-color: #fff;
    border-radius: 50%;
    animation: paySpin 0.65s linear infinite;
}
@keyframes paySpin { to { transform: rotate(360deg); } }

/* â”€â”€ Razorpay badge â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-rzp-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
    font-size: 0.72rem;
    color: rgba(148, 163, 184, 0.4);
}

/* â”€â”€ Success state â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-success {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 0.75rem 0 0.5rem;
    gap: 0.85rem;
}

.pay-success-icon {
    width: 68px; height: 68px;
    background: rgba(34, 197, 94, 0.12);
    border: 2px solid rgba(34, 197, 94, 0.4);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.9rem;
    color: #4ade80;
    animation: payPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) both;
}

@keyframes payPop {
    from { transform: scale(0.5); opacity: 0; }
    to   { transform: scale(1);   opacity: 1; }
}

.pay-success-title {
    font-size: 1.25rem;
    font-weight: 800;
    color: #f0f4f8;
}

.pay-success-msg {
    font-size: 0.84rem;
    color: rgba(148, 163, 184, 0.65);
    line-height: 1.65;
    max-width: 300px;
}

.pay-receipt-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.75rem 1.75rem;
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    border-radius: 10px;
    color: #fff;
    font-size: 0.9rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    box-shadow: 0 4px 18px rgba(34, 197, 94, 0.4);
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.pay-receipt-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 24px rgba(34, 197, 94, 0.55);
}

/* â”€â”€ No Razorpay warning â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.pay-no-rzp {
    background: rgba(245, 158, 11, 0.1);
    border: 1px solid rgba(245, 158, 11, 0.28);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.82rem;
    color: rgba(253, 230, 138, 0.9);
    text-align: center;
    line-height: 1.5;
}

/* â”€â”€ Responsive â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
@media (max-width: 480px) {
    body { padding: 0 0 2rem; }
    .pay-card { border-radius: 0 0 20px 20px; max-width: 100%; }
    .pay-org-banner { padding: 1.5rem 1.5rem 1.35rem; }
    .pay-card-body { padding: 1.25rem 1.4rem 1.5rem; }
    .pay-to-pay-amount { font-size: 1.45rem; }
}

</style>
</head>
<body>

<?php
$e       = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$fmtAmt  = fn(float $v): string  => '&#8377;' . number_format($v, 2);
$orgNameEsc = $e($orgName);
$initial    = strtoupper(mb_substr($orgName, 0, 1) ?: 'V');
?>

<div class="pay-card">

    <!-- ── Organisation banner ───────────────────────────── -->
    <div class="pay-org-banner">
        <div class="pay-org-logo-wrap">
            <?php if (!empty($orgLogo)): ?>
            <img src="<?php echo $e($orgLogo); ?>" alt="<?php echo $orgNameEsc; ?> logo">
            <?php else: ?>
            <span class="pay-org-initial-text"><?php echo $initial; ?></span>
            <?php endif; ?>
        </div>
        <div class="pay-org-banner-name"><?php echo $orgNameEsc; ?></div>
        <div class="pay-org-banner-sub">is requesting a payment</div>
        <div class="pay-org-banner-inv">
            &#128196;&nbsp;<?php echo $e($stub->UniqueNumber ?? '—'); ?>
        </div>
    </div>

    <!-- ── Card body ─────────────────────────────────────── -->
    <div class="pay-card-body">

        <!-- Trust strip -->
        <div class="pay-trust">
            <span class="pay-trust-item">&#128274;&nbsp; SSL Secured</span>
            <span class="pay-trust-sep"></span>
            <span class="pay-trust-item">&#9989;&nbsp; Verified Merchant</span>
            <span class="pay-trust-sep"></span>
            <span class="pay-trust-item">&#127919;&nbsp; Razorpay</span>
        </div>

        <?php if ($isFullyPaid): ?>
        <!-- Already paid -->
        <div class="pay-success">
            <div class="pay-success-icon">&#10003;</div>
            <div class="pay-success-title">Invoice Fully Paid</div>
            <p class="pay-success-msg">
                Invoice <strong><?php echo $e($stub->UniqueNumber ?? ''); ?></strong> has already been
                paid in full. No further payment is needed.
            </p>
        </div>

        <?php else: ?>
        <!-- Payment form -->
        <div id="payMain">

            <!-- Customer -->
            <div class="pay-customer-row">
                <span class="pay-customer-label">Customer</span>
                <span class="pay-customer-val"><?php echo $e($custInfo->PartyName ?? '—'); ?></span>
            </div>

            <!-- Amounts -->
            <div class="pay-amounts">
                <div class="pay-amt-row">
                    <span class="pay-amt-key">Invoice Amount</span>
                    <span class="pay-amt-val"><?php echo $fmtAmt($netAmount); ?></span>
                </div>
                <?php if ($alreadyPaid > 0): ?>
                <div class="pay-amt-row">
                    <span class="pay-amt-key">Already Paid</span>
                    <span class="pay-amt-val" style="color:#86efac;"><?php echo $fmtAmt($alreadyPaid); ?></span>
                </div>
                <?php endif; ?>
                <div class="pay-amt-row balance">
                    <span class="pay-amt-key">Balance Due</span>
                    <span class="pay-amt-val"><?php echo $fmtAmt($balance); ?></span>
                </div>
            </div>

            <!-- Amount to pay -->
            <div class="pay-to-pay">
                <span class="pay-to-pay-label">Amount to Pay</span>
                <span class="pay-to-pay-amount"><?php echo $fmtAmt($balance); ?></span>
            </div>

            <!-- Alert -->
            <div class="pay-alert" id="payAlert">
                <span style="flex-shrink:0;">&#9888;</span>
                <span id="payAlertText"></span>
            </div>

            <?php if ($rzpEnabled): ?>
            <button type="button" class="pay-btn" id="payBtn" onclick="payInitiate()">
                <span id="payBtnLabel">&#128274;&nbsp; Pay <?php echo $fmtAmt($balance); ?></span>
                <span id="payBtnSpinner" hidden><span class="pay-spinner"></span></span>
            </button>
            <?php else: ?>
            <div class="pay-no-rzp">
                &#9888;&nbsp; Online payment is not currently enabled. Please contact
                <strong><?php echo $orgNameEsc; ?></strong> directly.
            </div>
            <?php endif; ?>

            <div class="pay-rzp-badge">
                <span>&#128274;</span>
                <span>Payments processed securely via Razorpay. Your data is encrypted.</span>
            </div>

        </div><!-- /#payMain -->

        <!-- Success state -->
        <div id="paySuccess" class="pay-success" hidden>
            <div class="pay-success-icon">&#10003;</div>
            <div class="pay-success-title">Payment Successful!</div>
            <p class="pay-success-msg">
                Your payment for invoice <strong><?php echo $e($stub->UniqueNumber ?? ''); ?></strong>
                has been verified and recorded by <strong><?php echo $orgNameEsc; ?></strong>.
            </p>
            <button type="button" class="pay-receipt-btn" id="payReceiptBtn" onclick="payOpenReceipt()">
                &#128196; View Receipt
            </button>
            <a href="<?php echo htmlspecialchars($docUrl ?? '#', ENT_QUOTES, 'UTF-8'); ?>"
               style="font-size:0.8rem;color:rgba(148,163,184,0.5);text-decoration:underline;">
                View Invoice
            </a>
        </div>

        <?php endif; ?>

    </div><!-- /.pay-card-body -->
</div><!-- /.pay-card -->

<script src="<?php echo base_url('js/common/global-overlay.js'); ?>"></script>

<?php if ($rzpEnabled && !$isFullyPaid): ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {

    var _token      = '<?php echo $e($token); ?>';
    var _orgName    = <?php echo json_encode($orgName); ?>;
    var _custName   = <?php echo json_encode($custInfo->PartyName    ?? ''); ?>;
    var _custMobile = <?php echo json_encode($custInfo->MobileNumber ?? ''); ?>;
    var _custEmail  = <?php echo json_encode($custInfo->EmailAddress ?? ''); ?>;
    var _receiptUrl = null;

    /** @param {string} msg @returns {void} */
    function payShowAlert(msg) {
        document.getElementById('payAlertText').textContent = msg;
        document.getElementById('payAlert').classList.add('show');
    }
    /** @returns {void} */
    function payHideAlert() {
        document.getElementById('payAlert').classList.remove('show');
    }

    /** @param {boolean} loading @returns {void} */
    function paySetLoading(loading) {
        var btn     = document.getElementById('payBtn');
        var label   = document.getElementById('payBtnLabel');
        var spinner = document.getElementById('payBtnSpinner');
        btn.disabled   = loading;
        label.hidden   = loading;
        spinner.hidden = !loading;
    }

    /** @returns {void} */
    window.payInitiate = function () {
        payHideAlert();
        paySetLoading(true);
        showUIBlock('Preparing payment…');

        fetch('<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/razorpay/createOrder/'; ?>' + _token, {
            method: 'POST',
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            hideUIBlock();
            if (data.Error) {
                paySetLoading(false);
                payShowAlert(data.Message || 'Unable to initiate payment. Please try again.');
                return;
            }
            var rzp = new Razorpay({
                key:         data.key_id,
                amount:      data.amount,
                currency:    data.currency || 'INR',
                name:        _orgName,
                description: data.description || ('Invoice ' + _token),
                order_id:    data.order_id,
                prefill:     { name: _custName, contact: _custMobile, email: _custEmail },
                theme:       { color: '#6366f1' },
                modal: {
                    ondismiss: function () {
                        paySetLoading(false);
                        payShowAlert('Payment cancelled. Click the button above to try again.');
                    }
                },
                handler: function (response) { _payVerify(response, data.order_id); }
            });
            rzp.on('payment.failed', function (resp) {
                paySetLoading(false);
                payShowAlert(resp.error.description || 'Payment failed. Please try again.');
            });
            rzp.open();
        })
        .catch(function () {
            hideUIBlock();
            paySetLoading(false);
            payShowAlert('A network error occurred. Please check your connection and try again.');
        });
    };

    /**
     * @param {object} response
     * @param {string} orderId
     * @returns {void}
     */
    function _payVerify(response, orderId) {
        showUIBlock('Verifying payment…');
        fetch('<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/razorpay/verifyAndRecord/'; ?>' + _token, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({
                razorpay_order_id:   orderId,
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_signature:  response.razorpay_signature,
            }),
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.Error) {
                hideUIBlock();
                paySetLoading(false);
                payShowAlert(
                    (data.Message || 'Verification failed.') +
                    ' If money was deducted, contact support with payment ID: ' +
                    (response.razorpay_payment_id || '')
                );
                return;
            }
            _receiptUrl = data.receiptToken ? window.location.origin + '/app/flow/receipt/' + data.receiptToken : null;
            hideUIBlock();
            document.getElementById('payMain').hidden    = true;
            document.getElementById('paySuccess').hidden = false;
        })
        .catch(function () {
            hideUIBlock();
            paySetLoading(false);
            payShowAlert(
                'Verification failed. If money was deducted, contact support with payment ID: ' +
                (response.razorpay_payment_id || '')
            );
        });
    }

    /** @returns {void} */
    window.payOpenReceipt = function () {
        if (_receiptUrl) {
            showUIBlock('Opening receipt…');
            window.location.href = _receiptUrl;
        }
    };

}());
</script>
<?php endif; ?>

</body>
</html>
