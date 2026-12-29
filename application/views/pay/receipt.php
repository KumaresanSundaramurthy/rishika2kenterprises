<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Receipt — <?php echo htmlspecialchars($data->UniqueNumber ?? '', ENT_QUOTES, 'UTF-8'); ?></title>


    <link rel="stylesheet" href="/assets/css/global-scrollbar.css?v=<?php echo file_exists(FCPATH . 'assets/css/global-scrollbar.css') ? filemtime(FCPATH . 'assets/css/global-scrollbar.css') : time(); ?>" />

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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

.rcpt-card {
    width: 100%;
    max-width: 460px;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,0.5);
    animation: rcptFadeUp 0.4s cubic-bezier(0.34,1.3,0.64,1) both;
}

@keyframes rcptFadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* â”€â”€ Org header banner â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-org-banner {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 60%, #6d28d9 100%);
    padding: 1.75rem 1.75rem 1.5rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 0.6rem;
    position: relative;
}

.rcpt-org-banner::after {
    content: '';
    position: absolute;
    bottom: -1px; left: 0; right: 0;
    height: 20px;
    background: #0f1a3a;
    clip-path: ellipse(55% 100% at 50% 100%);
}

.rcpt-org-logo-wrap {
    width: 70px; height: 70px;
    border-radius: 16px;
    background: #fff;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 6px 24px rgba(0,0,0,0.3), 0 0 0 3px rgba(255,255,255,0.2);
}

.rcpt-org-logo-wrap img {
    width: 100%; height: 100%;
    object-fit: contain;
    padding: 8px;
}

.rcpt-org-initial {
    font-size: 1.5rem;
    font-weight: 900;
    color: #4f46e5;
}

.rcpt-org-name {
    font-size: 1.1rem;
    font-weight: 800;
    color: #fff;
}

.rcpt-org-sub {
    font-size: 0.78rem;
    color: rgba(255,255,255,0.6);
    font-weight: 500;
}

/* â”€â”€ Success badge â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-success-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: rgba(34,197,94,0.18);
    border: 1px solid rgba(34,197,94,0.4);
    border-radius: 100px;
    padding: 0.28rem 0.85rem;
    font-size: 0.75rem;
    font-weight: 700;
    color: #86efac;
    letter-spacing: 0.03em;
    margin-top: 0.1rem;
}

/* â”€â”€ Card body â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-body {
    background: #0f1a3a;
    padding: 1.75rem 1.75rem 2rem;
}

/* â”€â”€ Amount hero â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-amount-hero {
    text-align: center;
    padding: 1.25rem 1rem 1.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.07);
    margin-bottom: 1.5rem;
}

.rcpt-amount-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: rgba(199,210,254,0.5);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 0.4rem;
}

.rcpt-amount-value {
    font-size: 2.5rem;
    font-weight: 900;
    color: #4ade80;
    letter-spacing: -0.03em;
    font-variant-numeric: tabular-nums;
}

/* â”€â”€ Detail rows â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-details { display: flex; flex-direction: column; gap: 0; }

.rcpt-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 0.7rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    gap: 1rem;
}

.rcpt-row:last-child { border-bottom: none; }

.rcpt-row-key {
    font-size: 0.8rem;
    color: rgba(148,163,184,0.55);
    font-weight: 500;
    white-space: nowrap;
    flex-shrink: 0;
}

.rcpt-row-val {
    font-size: 0.84rem;
    font-weight: 600;
    color: #e2e8f0;
    text-align: right;
    word-break: break-all;
}

.rcpt-row-val.mono {
    font-family: 'Courier New', monospace;
    font-size: 0.78rem;
    color: #a5b4fc;
}

/* â”€â”€ Action buttons â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-top: 1.75rem;
}

.rcpt-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem 1.5rem;
    border-radius: 10px;
    font-size: 0.95rem;
    font-weight: 700;
    font-family: inherit;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}

.rcpt-btn-primary {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    color: #fff;
    box-shadow: 0 4px 18px rgba(99,102,241,0.45);
}

.rcpt-btn-primary:hover {
    box-shadow: 0 6px 24px rgba(99,102,241,0.6);
    transform: translateY(-1px);
}

.rcpt-btn-secondary {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    color: rgba(199,210,254,0.8);
}

.rcpt-btn-secondary:hover {
    background: rgba(255,255,255,0.1);
}

/* â”€â”€ Footer note â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
.rcpt-footer {
    margin-top: 1.25rem;
    text-align: center;
    font-size: 0.72rem;
    color: rgba(148,163,184,0.35);
}

@media (max-width: 480px) {
    body { padding: 0 0 2rem; }
    .rcpt-card { border-radius: 0 0 20px 20px; max-width: 100%; }
    .rcpt-org-banner { padding: 1.5rem 1.5rem 1.35rem; }
    .rcpt-body { padding: 1.25rem 1.4rem 1.5rem; }
    .rcpt-amount-value { font-size: 2rem; }
}

</style>
</head>
<body>

<?php
$e      = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$fmtAmt = fn(float $v): string  => '&#8377;' . number_format($v, 2);

$orgNameEsc = $e($orgName);
$initial    = strtoupper(mb_substr($orgName, 0, 1) ?: 'V');

$paidAmount = (float)($data->Amount ?? 0);

$paidOn = '';
if (!empty($data->CreatedOn)) {
    $ts = strtotime((string)$data->CreatedOn);
    $paidOn = $ts ? date('d M Y, h:i A', $ts) : $e((string)$data->CreatedOn);
}

$docUrlEsc = !empty($docUrl) ? htmlspecialchars($docUrl, ENT_QUOTES, 'UTF-8') : null;
?>

<div class="rcpt-card">

    <!-- ── Org banner ───────────────────────────────────────── -->
    <div class="rcpt-org-banner">
        <div class="rcpt-org-logo-wrap">
            <?php if (!empty($orgLogo)): ?>
            <img src="<?php echo $e($orgLogo); ?>" alt="<?php echo $orgNameEsc; ?> logo">
            <?php else: ?>
            <span class="rcpt-org-initial"><?php echo $initial; ?></span>
            <?php endif; ?>
        </div>
        <div class="rcpt-org-name"><?php echo $orgNameEsc; ?></div>
        <div class="rcpt-org-sub">Payment Receipt</div>
        <div class="rcpt-success-badge">&#10003;&nbsp; Payment Successful</div>
    </div>

    <!-- ── Card body ────────────────────────────────────────── -->
    <div class="rcpt-body">

        <!-- Amount hero -->
        <div class="rcpt-amount-hero">
            <div class="rcpt-amount-label">Amount Paid</div>
            <div class="rcpt-amount-value"><?php echo $fmtAmt($paidAmount); ?></div>
        </div>

        <!-- Detail rows -->
        <div class="rcpt-details">

            <div class="rcpt-row">
                <span class="rcpt-row-key">Invoice No.</span>
                <span class="rcpt-row-val"><?php echo $e($data->UniqueNumber ?? '—'); ?></span>
            </div>

            <div class="rcpt-row">
                <span class="rcpt-row-key">Customer</span>
                <span class="rcpt-row-val"><?php echo $e($data->PartyName ?? '—'); ?></span>
            </div>

            <div class="rcpt-row">
                <span class="rcpt-row-key">Paid On</span>
                <span class="rcpt-row-val"><?php echo $paidOn ?: '—'; ?></span>
            </div>

            <?php if (!empty($data->ReferenceNo)): ?>
            <div class="rcpt-row">
                <span class="rcpt-row-key">Payment Ref.</span>
                <span class="rcpt-row-val mono"><?php echo $e($data->ReferenceNo); ?></span>
            </div>
            <?php endif; ?>

            <div class="rcpt-row">
                <span class="rcpt-row-key">Payment Mode</span>
                <span class="rcpt-row-val">Online (Razorpay)</span>
            </div>

        </div>

        <!-- Action buttons -->
        <div class="rcpt-actions">
            <?php if ($docUrlEsc): ?>
            <a href="<?php echo $docUrlEsc; ?>" class="rcpt-btn rcpt-btn-primary">
                &#128196;&nbsp; View Invoice
            </a>
            <?php endif; ?>
            <button type="button" class="rcpt-btn rcpt-btn-secondary" onclick="window.print()">
                &#128424;&nbsp; Print Receipt
            </button>
        </div>

        <div class="rcpt-footer">
            &#128274;&nbsp; Secured by Razorpay &nbsp;|&nbsp; <?php echo $orgNameEsc; ?>
        </div>

    </div><!-- /.rcpt-body -->
</div><!-- /.rcpt-card -->

</body>
</html>
