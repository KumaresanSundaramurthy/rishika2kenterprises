<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>R2K ERP — The business system that stays out of your way</title>
<meta name="description" content="R2K ERP brings billing, inventory, accounting, payroll and GST compliance into one calm, reliable workspace for growing Indian businesses.">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%23182A25'/><text x='16' y='22.5' font-family='Georgia,serif' font-size='18' font-weight='700' text-anchor='middle' fill='%23F6F3ED'>R</text></svg>" type="image/svg+xml">
<link rel="icon" href="/images/logo/favicon_io/favicon.ico?v=2" type="image/x-icon">
<link rel="apple-touch-icon" href="/images/logo/favicon_io/apple-touch-icon.png">
<link rel="manifest" href="/manifest.json">
<meta name="theme-color" content="#182A25">
<meta name="theme-color" media="(max-width: 767px)" content="#009b68">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="R2K ERP">
<script defer src="/assets/js/pwa-register.js"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&amp;family=Instrument+Serif:ital@0;1&amp;display=swap">
<link rel="stylesheet" href="/assets/css/launch-index.css?v=<?= filemtime(FCPATH.'assets/css/launch-index.css') ?>">
<link rel="preconnect" href="https://unpkg.com" crossorigin>
<link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />
<link rel="stylesheet" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/fill/style.css" />
<script src="/assets/vendor/libs/jquery/jquery.js"></script>
<!-- Visitor tracking is disabled: the tracker script is not loaded and no visit data is sent to the services endpoint. -->

    <link rel="stylesheet" href="/assets/css/global-scrollbar.css?v=<?php echo file_exists(FCPATH . 'assets/css/global-scrollbar.css') ? filemtime(FCPATH . 'assets/css/global-scrollbar.css') : time(); ?>" />
</head>
<body>

<?php
$_su     = $signupUrl ?? '#';
$_lu     = $loginUrl  ?? '#';
$_cur    = '₹';
$_eq     = $enquiryEndpoint ?? '';
$_svcUrl  = rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/';
$_pubTok  = getenv('PUBLIC_SERVICE_TOKEN') ?: '';
$_upUrl   = rtrim(getenv('UPSTASH_REDIS_REST_URL') ?: '', '/');
$_upTok   = getenv('UPSTASH_REDIS_REST_TOKEN') ?: '';
$_p      = $plansByCycle ?? [];
$_hM     = !empty($_p['monthly']);
$_hY     = !empty($_p['yearly']);
$_hF     = !empty($_p['free']);
$_any    = !empty($_p);
$_popIdx = 1;
$_cycDef = $_hY ? 'yearly' : 'monthly';

$_savePct = 0;
if ($_hM && $_hY) {
    $mPlans = array_values($_p['monthly']);
    $yPlans = array_values($_p['yearly']);
    $pairs  = min(count($mPlans), count($yPlans));
    $total  = 0;
    $count  = 0;
    for ($i = 0; $i < $pairs; $i++) {
        $mAnnual = (float)($mPlans[$i]->TotalAmount ?: $mPlans[$i]->Price ?: 0) * 12;
        $yCost   = (float)($yPlans[$i]->TotalAmount ?: $yPlans[$i]->Price ?: 0);
        if ($mAnnual > 0 && $yCost < $mAnnual) {
            $total += (($mAnnual - $yCost) / $mAnnual) * 100;
            $count++;
        }
    }
    if ($count > 0) { $_savePct = (int)round($total / $count); }
}
?>

<!-- ================= NAV ================= -->
<nav class="nav" id="mainNav">
  <div class="nav-inner">
    <a class="nav-logo" href="#top" aria-label="R2K ERP home">
      <span class="nav-mark"><img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="R2K logo"></span>
      <span class="nav-wordmark">R2K <span>ERP</span></span>
    </a>
    <ul class="nav-links">
      <li><a href="#capabilities">Capabilities</a></li>
      <li><a href="#modules">Modules</a></li>
      <li><a href="#method">How it works</a></li>
      <li><a href="#pricing">Pricing</a></li>
    </ul>
    <div class="nav-ctas">
      <button class="nav-enquiry" id="navEnquiryBtn" type="button">Enquiry</button>
      <a href="<?= htmlspecialchars($_lu) ?>" class="btn btn-ghost btn-sm hide-mobile">Sign in</a>
      <a href="<?= htmlspecialchars($_su) ?>" class="btn btn-primary btn-sm">Start free trial</a>
    </div>
  </div>
</nav>

<!-- ================= ENQUIRY MODAL ================= -->
<div class="enq-overlay" id="enqOverlay" aria-hidden="true">
  <div class="enq-modal" role="dialog" aria-modal="true" aria-labelledby="enqModalTitle">
        <div class="enq-header">
      <div>
        <p class="enq-eyebrow">Get in touch</p>
        <h2 class="enq-title" id="enqModalTitle">Let's talk about your business.</h2>
        <p class="enq-sub">Leave a note - we'll get back within one business day.</p>
      </div>
      <button class="enq-close" id="enqCloseBtn" aria-label="Close"><i class="ph ph-x"></i></button>
    </div>

    <div class="enq-contact-card">
      <a class="enq-contact-whatsapp" href="https://wa.me/919790831180?text=Hi%20R2K%2C%20I%20would%20like%20to%20know%20more%20about%20R2K%20ERP." target="_blank" rel="noopener" aria-label="Chat with R2K on WhatsApp">
        <span class="enq-contact-wa-icon"><i class="ph-fill ph-whatsapp-logo"></i></span>
        <span class="enq-contact-wa-text">
          <span class="enq-contact-wa-label">Chat on WhatsApp</span>
          <span class="enq-contact-wa-num">+91 97908 31180</span>
        </span>
        <i class="ph ph-arrow-up-right enq-contact-wa-arrow"></i>
      </a>
      <div class="enq-contact-meta">
        <a class="enq-contact-phone" href="tel:+919790831180">
          <i class="ph ph-phone-call"></i>
          <span>+91 97908 31180</span>
        </a>
        <div class="enq-contact-hours">
          <span class="enq-contact-hours-dot" aria-hidden="true"></span>
          <span>9:00 AM - 7:00 PM</span>
        </div>
      </div>
    </div>
<form id="enqForm" novalidate autocomplete="off">
      <div class="enq-field">
        <label for="enqName">Full name <span class="enq-req">*</span></label>
        <input type="text" id="enqName" name="name" class="enq-input" placeholder="Your name" autocomplete="off">
        <div class="enq-err" id="enqNameErr"></div>
      </div>
      <div class="enq-field">
        <label>Phone <span class="enq-req">*</span></label>
        <div class="enq-phone-wrap">
          <div class="enq-cc-wrap">
            <button type="button" class="enq-cc-btn" id="enqCCBtn">India +91</button>
            <div class="enq-cc-dropdown" id="enqCCDropdown">
              <input type="text" class="enq-cc-search" id="enqCCSearch" placeholder="Search country..." autocomplete="off">
              <div class="enq-cc-list" id="enqCCList"></div>
            </div>
          </div>
          <input type="tel" id="enqPhone" name="phone" class="enq-input enq-phone-num" placeholder="98765 43210" autocomplete="off">
          <input type="hidden" id="enqPhoneCode" value="+91">
          <input type="hidden" id="enqPhoneISO2" value="IN">
        </div>
        <div class="enq-err" id="enqPhoneErr"></div>
      </div>
      <div class="enq-field">
        <label for="enqEmail">Work email <span class="enq-req">*</span></label>
        <input type="email" id="enqEmail" name="email" class="enq-input" placeholder="you@company.com" autocomplete="off">
        <div class="enq-err" id="enqEmailErr"></div>
      </div>
      <div class="enq-field">
        <label for="enqMessage">How can we help? <span class="enq-req">*</span></label>
        <textarea id="enqMessage" name="message" class="enq-input enq-textarea" placeholder="Tell us about your business and what you're looking for..." rows="4"></textarea>
        <div class="enq-err" id="enqMessageErr"></div>
      </div>
      <div class="enq-footer">
        <div class="enq-status" id="enqStatus"></div>
        <button type="submit" class="enq-submit" id="enqSubmitBtn">
          <span>Send enquiry</span> <i class="ph ph-arrow-right"></i>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ================= HERO ================= -->
<header class="hero" id="top">
  <div class="hero-gridfx" aria-hidden="true"></div>
  <div class="hero-orb hero-orb-a" aria-hidden="true"></div>
  <div class="hero-orb hero-orb-b" aria-hidden="true"></div>
  <div class="hero-orb hero-orb-c" aria-hidden="true"></div>
  <div class="hero-inner container">
    <div class="hero-copy">
      <p class="eyebrow hero-eyebrow"><span class="eyebrow-line"></span>Built for Indian businesses</p>
      <h1 class="hero-title">
        <span class="hero-line">Run the business.</span>
        <span class="hero-line"><em>Not the busywork.</em></span>
      </h1>
      <p class="hero-lead">
        R2K ERP brings billing, inventory, accounts, payroll and GST compliance
        into one fast, calm workspace - so your team spends less time chasing numbers
        and more time moving forward.
      </p>
      <div class="hero-actions">
        <a href="<?= htmlspecialchars($_su) ?>" class="btn btn-primary">
          <span>Start your free trial</span><i class="ph ph-arrow-right"></i>
        </a>
        <a href="#capabilities" class="btn btn-outline">
          <span>See how it works</span>
        </a>
      </div>
      <div class="hero-trust">
        <div class="trust-avatars" aria-hidden="true">
          <span class="av" style="background:#DCE8E3;color:#2F6B57">R</span>
          <span class="av" style="background:#F3E6D8;color:#A0622A">S</span>
          <span class="av" style="background:#E7E3F0;color:#6A5A8A">M</span>
          <span class="av" style="background:#FBEAE5;color:#C94A2A">+</span>
        </div>
        <p class="trust-note">Trusted by retail, trading &amp; manufacturing teams across India</p>
      </div>
    </div>

    <div class="hero-visual" aria-label="R2K ERP dashboard preview">
      <div class="device-stage" id="deviceStage">
        <div class="device-glow"></div>
        <div class="device-frame" id="deviceFrame">
          <div class="device-topbar">
            <div class="device-dots"><span></span><span></span><span></span></div>
            <div class="device-address">app.r2kenterprises.in / dashboard</div>
            <div class="device-topbar-right"><span class="live-pill"><span class="live-dot"></span>Live</span></div>
          </div>
          <div class="device-body">
            <aside class="device-sidebar">
              <div class="ds-brand">R2K</div>
              <div class="ds-item active"><i class="ph ph-squares-four"></i></div>
              <div class="ds-item"><i class="ph ph-receipt"></i></div>
              <div class="ds-item"><i class="ph ph-package"></i></div>
              <div class="ds-item"><i class="ph ph-users-three"></i></div>
              <div class="ds-item"><i class="ph ph-chart-line-up"></i></div>
              <div class="ds-item"><i class="ph ph-gear"></i></div>
            </aside>
            <div class="device-main">
              <div class="dm-head">
                <div>
                  <div class="dm-greet">Good morning</div>
                  <div class="dm-title">Business overview</div>
                </div>
                <div class="dm-date"><i class="ph ph-calendar-blank"></i> Today</div>
              </div>
              <div class="dm-stats">
                <div class="dm-stat">
                  <div class="dm-stat-label">Revenue <span class="dm-badge up">+18%</span></div>
                  <div class="dm-stat-value">&#8377;4.28L</div>
                  <div class="dm-stat-bar"><span style="width:72%"></span></div>
                </div>
                <div class="dm-stat">
                  <div class="dm-stat-label">Receivables</div>
                  <div class="dm-stat-value">&#8377;86.4K</div>
                  <div class="dm-stat-bar amber"><span style="width:38%"></span></div>
                </div>
                <div class="dm-stat">
                  <div class="dm-stat-label">Orders</div>
                  <div class="dm-stat-value">128</div>
                  <div class="dm-stat-bar moss"><span style="width:84%"></span></div>
                </div>
              </div>
              <div class="dm-panel">
                <div class="dm-panel-head">
                  <span>Recent invoices</span>
                  <span class="dm-panel-link">View all</span>
                </div>
                <div class="dm-table">
                  <div class="dm-row dm-row-head"><span>Invoice</span><span>Customer</span><span>Amount</span><span>Status</span></div>
                  <div class="dm-row"><span class="dm-id">#INV-2041</span><span>Lakshmi Traders</span><span>&#8377;24,800</span><span class="pill paid">Paid</span></div>
                  <div class="dm-row"><span class="dm-id">#INV-2040</span><span>Sun Industries</span><span>&#8377;18,200</span><span class="pill pending">Pending</span></div>
                  <div class="dm-row"><span class="dm-id">#INV-2039</span><span>Nova Supplies</span><span>&#8377;9,450</span><span class="pill paid">Paid</span></div>
                  <div class="dm-row"><span class="dm-id">#INV-2038</span><span>Mehta &amp; Co.</span><span>&#8377;31,600</span><span class="pill overdue">Overdue</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- floating annotation cards -->
        <div class="float-card float-card-a">
          <div class="float-icon moss"><i class="ph-fill ph-check-circle"></i></div>
          <div>
            <div class="float-title">GST filed</div>
            <div class="float-sub">GSTR-1 ready to export</div>
          </div>
        </div>
        <div class="float-card float-card-b">
          <div class="float-icon signal"><i class="ph-fill ph-bell-ringing"></i></div>
          <div>
            <div class="float-title">Low stock alert</div>
            <div class="float-sub">3 items below reorder point</div>
          </div>
        </div>
        <div class="float-card float-card-c">
          <div class="float-icon gold"><i class="ph-fill ph-chart-line-up"></i></div>
          <div>
            <div class="float-sub">Collections this week</div>
            <div class="float-kpi">&#8377;1.2L</div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <a class="hero-scroll" href="#proof" aria-label="Scroll down">
    <span class="hero-scroll-line"></span>
    <span class="hero-scroll-text">Scroll</span>
  </a>
</header>
<!-- ================= PROOF STRIP ================= -->
<section class="proof-strip" id="proof" aria-label="Highlights">
  <div class="container proof-inner">
    <div class="proof-item">
      <span class="proof-num">15<span class="proof-sym">+</span></span>
      <span class="proof-label">Business modules</span>
    </div>
    <div class="proof-divider" aria-hidden="true"></div>
    <div class="proof-item">
      <span class="proof-num">GST</span>
      <span class="proof-label">Compliant invoicing</span>
    </div>
    <div class="proof-divider" aria-hidden="true"></div>
    <div class="proof-item">
      <span class="proof-num">100<span class="proof-sym">%</span></span>
      <span class="proof-label">Cloud, secure &amp; backed up</span>
    </div>
    <div class="proof-divider" aria-hidden="true"></div>
    <div class="proof-item">
      <span class="proof-num">₹0</span>
      <span class="proof-label">To get started</span>
    </div>
  </div>
</section>

<!-- ================= MARQUEE ================= -->
<div class="marquee" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item"><i class="ph-fill ph-lightning"></i> Billing that moves fast</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-package"></i> Inventory in real time</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-shield-check"></i> GST-ready records</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-chart-line-up"></i> Reports on demand</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-users-three"></i> Built for growing teams</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-lock-key"></i> Secure by default</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-lightning"></i> Billing that moves fast</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-package"></i> Inventory in real time</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-shield-check"></i> GST-ready records</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-chart-line-up"></i> Reports on demand</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-users-three"></i> Built for growing teams</span><span class="marquee-dot"></span>
    <span class="marquee-item"><i class="ph-fill ph-lock-key"></i> Secure by default</span><span class="marquee-dot"></span>
  </div>
</div>

<!-- ================= MANIFESTO / INTRO ================= -->
<section class="manifesto">
  <div class="container manifesto-inner">
    <div class="manifesto-left">
      <p class="eyebrow">Why R2K</p>
      <h2 class="section-title">One system.<br><em>Every moving part.</em></h2>
    </div>
    <div class="manifesto-right">
      <p class="manifesto-lead">
        Most businesses run on a patchwork of spreadsheets, WhatsApp messages and disconnected tools.
        R2K replaces the patchwork with a single, dependable system — built around how Indian businesses
        actually buy, sell, stock, pay and report.
      </p>
      <div class="manifesto-signature">
        <span class="sig-line"></span>
        <span class="sig-text">Made for the people who keep things running.</span>
      </div>
    </div>
  </div>
</section>

<!-- ================= CAPABILITIES ================= -->
<section class="capabilities" id="capabilities">
  <div class="container">
    <div class="section-head">
      <p class="eyebrow">Capabilities</p>
      <h2 class="section-title">Everything connects.<br><em>Nothing falls through.</em></h2>
      <p class="section-lead">Each part of R2K talks to the next. An invoice updates stock. A payment closes the books. A report is already ready.</p>
    </div>

    <!-- Capability 1 -->
    <div class="cap-row">
      <div class="cap-text">
        <span class="cap-index">01 / Billing</span>
        <h3 class="cap-title">Invoices that <em>practically</em> write themselves.</h3>
        <p class="cap-desc">Create GST-compliant invoices, quotations and sales orders in seconds. Track what's paid, what's due, and what needs a nudge — without digging through files.</p>
        <ul class="cap-list">
          <li><i class="ph ph-check"></i><span>GST-ready invoices, credit notes &amp; e-way bills</span></li>
          <li><i class="ph ph-check"></i><span>Quotations that convert to orders in one click</span></li>
          <li><i class="ph ph-check"></i><span>Automatic payment reminders &amp; aging</span></li>
        </ul>
        <a class="cap-link" href="<?= htmlspecialchars($_su) ?>">Start invoicing free <i class="ph ph-arrow-right"></i></a>
      </div>
      <div class="cap-visual">
        <div class="cap-card cap-card-invoice">
          <div class="cap-card-head">
            <div>
              <span class="cap-card-label">Invoice</span>
              <span class="cap-card-id">#INV-2042</span>
            </div>
            <span class="pill paid">Paid</span>
          </div>
          <div class="cap-invoice-to">
            <span class="muted">Billed to</span>
            <strong>Lakshmi Traders</strong>
            <span class="muted">GSTIN 33AABCL1234F1Z5</span>
          </div>
          <div class="cap-invoice-lines">
            <div class="cil"><span>LED Panel Light 18W (x40)</span><span>₹12,000</span></div>
            <div class="cil"><span>Ceiling Fan Premium (x10)</span><span>₹18,500</span></div>
            <div class="cil"><span>Wiring Kit 2.5mm (x25)</span><span>₹7,500</span></div>
          </div>
          <div class="cap-invoice-total">
            <div class="cit"><span>Subtotal</span><span>₹38,000</span></div>
            <div class="cit"><span>CGST 9% + SGST 9%</span><span>₹6,840</span></div>
            <div class="cit grand"><span>Total</span><span>₹44,840</span></div>
          </div>
          <div class="cap-invoice-stamp" aria-hidden="true"><span>PAID</span></div>
        </div>
      </div>
    </div>

    <!-- Capability 2 -->
    <div class="cap-row reverse">
      <div class="cap-text">
        <span class="cap-index">02 / Inventory</span>
        <h3 class="cap-title">Know what's on the shelf. <em>Always.</em></h3>
        <p class="cap-desc">Track stock across branches in real time. Get alerted before you run out, and see exactly what's moving, what's stuck, and what's making money.</p>
        <ul class="cap-list">
          <li><i class="ph ph-check"></i><span>Real-time stock across multiple branches</span></li>
          <li><i class="ph ph-check"></i><span>Low-stock alerts &amp; reorder points</span></li>
          <li><i class="ph ph-check"></i><span>Batch, barcode &amp; valuation reports</span></li>
        </ul>
        <a class="cap-link" href="<?= htmlspecialchars($_su) ?>">Track your inventory <i class="ph ph-arrow-right"></i></a>
      </div>
      <div class="cap-visual">
        <div class="cap-card cap-card-stock">
          <div class="cap-card-head">
            <div>
              <span class="cap-card-label">Stock overview</span>
              <span class="cap-card-id">All branches</span>
            </div>
            <span class="pill-soft">Live</span>
          </div>
          <div class="stock-list">
            <div class="stock-item">
              <div class="stock-meta"><span class="stock-name">LED Panel Light 18W</span><span class="stock-val ok">248 units</span></div>
              <div class="stock-bar"><span class="ok" style="width:78%"></span></div>
            </div>
            <div class="stock-item">
              <div class="stock-meta"><span class="stock-name">Ceiling Fan Premium</span><span class="stock-val ok">132 units</span></div>
              <div class="stock-bar"><span class="ok" style="width:55%"></span></div>
            </div>
            <div class="stock-item">
              <div class="stock-meta"><span class="stock-name">Copper Wire 2.5mm</span><span class="stock-val warn">24 units</span></div>
              <div class="stock-bar"><span class="warn" style="width:18%"></span></div>
            </div>
            <div class="stock-item">
              <div class="stock-meta"><span class="stock-name">MCB Switch 32A</span><span class="stock-val low">8 units</span></div>
              <div class="stock-bar"><span class="low" style="width:6%"></span></div>
            </div>
          </div>
          <div class="stock-alert">
            <i class="ph-fill ph-warning-circle"></i>
            <span><strong>2 items</strong> need reordering this week</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Capability 3 -->
    <div class="cap-row">
      <div class="cap-text">
        <span class="cap-index">03 / Accounting &amp; reports</span>
        <h3 class="cap-title">Your books, <em>always</em> ready.</h3>
        <p class="cap-desc">From day book to balance sheet, every number stays in place. Reconcile banks, track expenses, and pull the report you need — the moment you need it.</p>
        <ul class="cap-list">
          <li><i class="ph ph-check"></i><span>Ledgers, P&amp;L, balance sheet &amp; cash flow</span></li>
          <li><i class="ph ph-check"></i><span>Bank reconciliation &amp; expense tracking</span></li>
          <li><i class="ph ph-check"></i><span>One-click PDF &amp; Excel exports</span></li>
        </ul>
        <a class="cap-link" href="<?= htmlspecialchars($_su) ?>">See the full picture <i class="ph ph-arrow-right"></i></a>
      </div>
      <div class="cap-visual">
        <div class="cap-card cap-card-report">
          <div class="cap-card-head">
            <div>
              <span class="cap-card-label">Monthly overview</span>
              <span class="cap-card-id">April 2026</span>
            </div>
            <span class="pill-soft">P&amp;L</span>
          </div>
          <div class="report-bars">
            <div class="rb-row">
              <span class="rb-label">Jan</span>
              <div class="rb-track"><span class="rb-fill" style="width:42%"></span><span class="rb-fill alt" style="width:28%"></span></div>
            </div>
            <div class="rb-row">
              <span class="rb-label">Feb</span>
              <div class="rb-track"><span class="rb-fill" style="width:55%"></span><span class="rb-fill alt" style="width:32%"></span></div>
            </div>
            <div class="rb-row">
              <span class="rb-label">Mar</span>
              <div class="rb-track"><span class="rb-fill" style="width:48%"></span><span class="rb-fill alt" style="width:35%"></span></div>
            </div>
            <div class="rb-row">
              <span class="rb-label">Apr</span>
              <div class="rb-track"><span class="rb-fill" style="width:72%"></span><span class="rb-fill alt" style="width:30%"></span></div>
            </div>
            <div class="rb-row">
              <span class="rb-label">May</span>
              <div class="rb-track"><span class="rb-fill" style="width:64%"></span><span class="rb-fill alt" style="width:38%"></span></div>
            </div>
            <div class="rb-row">
              <span class="rb-label">Jun</span>
              <div class="rb-track"><span class="rb-fill" style="width:80%"></span><span class="rb-fill alt" style="width:34%"></span></div>
            </div>
          </div>
          <div class="report-legend">
            <span><i class="dot moss"></i>Income</span>
            <span><i class="dot sand"></i>Expense</span>
            <span class="report-net">Net profit <strong>₹2.84L</strong></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= MODULES ================= -->
<section class="modules" id="modules">
  <div class="container">
    <div class="section-head centered">
      <p class="eyebrow">The full toolkit</p>
      <h2 class="section-title">Fifteen modules.<br><em>One quiet system.</em></h2>
      <p class="section-lead">Everything you need to run the day-to-day — without stitching together five different apps.</p>
    </div>

    <div class="modules-grid">
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-receipt"></i></div>
        <div class="module-name">Invoicing</div>
        <div class="module-desc">GST invoices, credit notes &amp; payment tracking.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-file-text"></i></div>
        <div class="module-name">Quotations</div>
        <div class="module-desc">Professional quotes that convert to orders.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-shopping-cart"></i></div>
        <div class="module-name">Sales Orders</div>
        <div class="module-desc">Confirm, fulfill and deliver with clarity.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-package"></i></div>
        <div class="module-name">Inventory</div>
        <div class="module-desc">Stock, batches, barcodes &amp; valuations.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-truck"></i></div>
        <div class="module-name">Purchases &amp; GRN</div>
        <div class="module-desc">Purchase orders and goods receipt, end to end.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-users-three"></i></div>
        <div class="module-name">Customers</div>
        <div class="module-desc">Profiles, balances and full history in one place.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-buildings"></i></div>
        <div class="module-name">Vendors</div>
        <div class="module-desc">Supplier records, payables and purchase history.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-chart-line-up"></i></div>
        <div class="module-name">Accounting</div>
        <div class="module-desc">Ledgers, journals and bank reconciliation.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-wallet"></i></div>
        <div class="module-name">Expenses</div>
        <div class="module-desc">Record, categorize and control every spend.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-chart-bar"></i></div>
        <div class="module-name">Reports</div>
        <div class="module-desc">P&amp;L, balance sheet, GST &amp; stock reports.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-user-circle-gear"></i></div>
        <div class="module-name">HRMS &amp; Payroll</div>
        <div class="module-desc">Employees, attendance and payslips.</div>
      </div>
      <div class="module-card">
        <div class="module-icon"><i class="ph ph-shield-check"></i></div>
        <div class="module-name">Roles &amp; Access</div>
        <div class="module-desc">Fine-grained permissions for every team member.</div>
      </div>
    </div>

    <p class="modules-more">Plus sales returns, purchase returns, delivery challans, multi-branch &amp; more.</p>
  </div>
</section>

<!-- ================= HOW IT WORKS ================= -->
<section class="method" id="method">
  <div class="container method-inner">
    <div class="method-left">
      <p class="eyebrow">How it works</p>
      <h2 class="section-title">Up and running<br><em>before lunch.</em></h2>
      <p class="section-lead">No consultants. No six-month rollout. Just a clean setup that gets out of the way.</p>
      <a href="<?= htmlspecialchars($_su) ?>" class="btn btn-primary method-cta">Create your account <i class="ph ph-arrow-right"></i></a>
    </div>
    <div class="method-steps">
      <div class="step">
        <div class="step-num">01</div>
        <div class="step-body">
          <h3 class="step-title">Create your workspace</h3>
          <p class="step-desc">Sign up, add your business details, and your workspace is ready. Takes about two minutes.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-num">02</div>
        <div class="step-body">
          <h3 class="step-title">Bring your data in</h3>
          <p class="step-desc">Add products, customers and vendors — or import what you already have from a spreadsheet.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-num">03</div>
        <div class="step-body">
          <h3 class="step-title">Run your business</h3>
          <p class="step-desc">Raise invoices, track stock, reconcile books. Everything stays connected, automatically.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= PRICING ================= -->
<section class="pricing" id="pricing">
  <div class="container">
    <div class="pricing-top">
      <div class="section-head">
        <p class="eyebrow">Pricing</p>
        <h2 class="section-title">Simple plans.<br><em>No surprises.</em></h2>
        <p class="section-lead">Start free, grow at your pace. No hidden fees, no lock-in.</p>
      </div>

      <?php if ($_any && ($_hM || $_hY)): ?>
      <div class="billing-toggle">
        <span class="billing-label <?= $_hY ? '' : 'active' ?>" id="lblM">Monthly</span>
        <button class="toggle-switch <?= $_hY ? 'on' : '' ?>" id="togBtn" type="button" aria-label="Toggle billing period">
          <span class="toggle-knob"></span>
        </button>
        <span class="billing-label <?= $_hY ? 'active' : '' ?>" id="lblY">
          Yearly
          <?php if ($_savePct > 0): ?><span class="save-tag">Save <?= $_savePct ?>%</span><?php endif; ?>
        </span>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($_any): ?>
    <div class="plans-grid" id="plansGrid">

      <?php if ($_hF): foreach ($_p['free'] as $plan): ?>
      <div class="plan-card">
        <div class="plan-top">
          <p class="plan-kicker">Free forever</p>
          <h3 class="plan-name"><?= htmlspecialchars($plan->PlanName) ?></h3>
          <p class="plan-desc">For getting started and exploring the platform.</p>
        </div>
        <div class="plan-price">
          <span class="plan-currency"><?= $_cur ?></span>
          <span class="plan-amount">0</span>
          <span class="plan-period">/ forever</span>
        </div>
        <p class="plan-note">No credit card required</p>
        <?php $fmu = (int)($plan->MaxUsers ?? 0); $fmb = (int)($plan->MaxBranches ?? 0); ?>
        <div class="plan-meta">
          <span><i class="ph ph-user"></i><?= $fmu > 0 ? $fmu . ' users' : 'Unlimited users' ?></span>
          <span><i class="ph ph-buildings"></i><?= $fmb > 0 ? $fmb . ' branches' : 'Unlimited branches' ?></span>
        </div>
        <?php $featFree = json_decode($plan->FeaturedModules ?? '[]', true) ?: []; ?>
        <?php if (!empty($featFree)): ?>
        <ul class="plan-features">
          <?php foreach ($featFree as $fm): ?>
            <?php if (!empty($fm['name'])): ?>
              <li><i class="ph ph-check"></i><span><?= htmlspecialchars($fm['name']) ?></span></li>
            <?php elseif (!empty($fm['includes'])): ?>
              <li class="plan-includes"><i class="ph ph-plus"></i><span>Everything in <?= htmlspecialchars($fm['includes']) ?></span></li>
            <?php endif; ?>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <a href="<?= htmlspecialchars($_su) ?>" class="plan-btn plan-btn-outline">Get started free</a>
      </div>
      <?php endforeach; endif; ?>

      <?php foreach (['monthly','yearly'] as $cyc):
          if (empty($_p[$cyc])) continue;
          $cyc_plans = $_p[$cyc];
          $cnt = count($cyc_plans);
      ?>
      <div class="cyc-block <?= ($_hY ? $cyc === 'yearly' : $cyc === 'monthly') ? 'active' : '' ?>" id="blk_<?= $cyc ?>">
      <?php foreach ($cyc_plans as $idx => $plan):
          $isPop = ($idx === min($_popIdx, $cnt - 1));
          $price = (float)($plan->TotalAmount ?: $plan->Price ?: 0);
          $dur   = (int)($plan->DurationDays ?? 30);
          $yrs   = intdiv($dur, 365);
          $durLabel = $dur >= 365 ? ($yrs === 1 ? '1 year' : $yrs . ' years') : $dur . ' days';
          $per   = $cyc === 'yearly' ? '/ year' : '/ month';
          $mu    = (int)($plan->MaxUsers ?? 0);
          $mb    = (int)($plan->MaxBranches ?? 0);
          $featured = json_decode($plan->FeaturedModules ?? '[]', true) ?: [];
      ?>
        <div class="plan-card <?= $isPop ? 'featured' : '' ?>">
          <?php if ($isPop): ?><div class="plan-badge">Recommended</div><?php endif; ?>
          <div class="plan-top">
            <p class="plan-kicker"><?= ucfirst($cyc) ?></p>
            <h3 class="plan-name"><?= htmlspecialchars($plan->PlanName) ?></h3>
            <p class="plan-desc"><?= $cyc === 'yearly' ? 'Best value for a growing team.' : 'Flexible month-to-month billing.' ?></p>
          </div>
          <div class="plan-price">
            <span class="plan-currency"><?= $_cur ?></span>
            <span class="plan-amount"><?= number_format($price, 0) ?></span>
            <span class="plan-period"><?= $per ?></span>
          </div>
          <p class="plan-note">GST included &middot; <?= $durLabel ?></p>
          <div class="plan-meta">
            <span><i class="ph ph-user"></i><?= $mu > 0 ? $mu . ' users' : 'Unlimited users' ?></span>
            <span><i class="ph ph-buildings"></i><?= $mb > 0 ? $mb . ' branches' : 'Unlimited branches' ?></span>
          </div>
          <?php if (!empty($featured)): ?>
          <ul class="plan-features">
            <?php foreach ($featured as $fm): ?>
              <?php if (!empty($fm['name'])): ?>
                <li><i class="ph ph-check"></i><span><?= htmlspecialchars($fm['name']) ?></span></li>
              <?php elseif (!empty($fm['includes'])): ?>
                <li class="plan-includes"><i class="ph ph-plus"></i><span>Everything in <?= htmlspecialchars($fm['includes']) ?></span></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <a href="<?= htmlspecialchars($_su) ?>" class="plan-btn <?= $isPop ? 'plan-btn-solid' : 'plan-btn-outline' ?>">Get started</a>
        </div>
      <?php endforeach; ?>
      </div>
      <?php endforeach; ?>

    </div>
    <?php else: ?>
      <div class="plans-empty">
        <p>Plans are being updated. <button class="link-btn" id="enquiryInlineBtn" type="button">Send us an enquiry</button> and we'll get you set up.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================= TESTIMONIAL ================= -->
<section class="testimonial">
  <div class="container testimonial-inner">
    <div class="testimonial-mark" aria-hidden="true">"</div>
    <figure class="testimonial-figure">
      <blockquote class="testimonial-quote">
        We moved our billing, stock and accounts into R2K and stopped chasing spreadsheets the same week.
        The best part is how <em>quiet</em> it feels — everything is just where it should be.
      </blockquote>
      <figcaption class="testimonial-author">
        <span class="author-avatar">A</span>
        <span class="author-meta">
          <strong class="author-name">A growing Indian business</strong>
          <span class="author-role">On running operations with R2K ERP</span>
        </span>
      </figcaption>
    </figure>
  </div>
</section>

<!-- ================= FINAL CTA ================= -->
<section class="final-cta">
  <div class="container final-cta-inner">
    <div class="final-cta-copy">
      <p class="eyebrow">Ready when you are</p>
      <h2 class="section-title">Give your business<br><em>a calmer system.</em></h2>
      <p class="section-lead">Set up in minutes. No credit card. No pressure. Just a better way to run the work.</p>
    </div>
    <div class="final-cta-actions">
      <a href="<?= htmlspecialchars($_su) ?>" class="btn btn-primary">Start your free trial <i class="ph ph-arrow-right"></i></a>
      <button class="btn btn-outline" id="ctaEnquiryBtn" type="button">Talk to us</button>
      <p class="final-cta-note"><i class="ph ph-shield-check"></i> Free forever plan available &middot; GST compliant</p>
    </div>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="container footer-inner">
    <div class="footer-brand">
      <div class="footer-logo">
        <span class="nav-mark"><img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="R2K logo"></span>
        <span class="nav-wordmark">R2K <span>ERP</span></span>
      </div>
      <p class="footer-tagline">A calmer way to run your business.</p>
      <p class="footer-copy">&copy; <?= date('Y') ?> R2K Enterprises. All rights reserved.</p>
    </div>
    <div class="footer-cols">
      <div class="footer-col">
        <p class="footer-head">Product</p>
        <a href="#capabilities">Capabilities</a>
        <a href="#modules">Modules</a>
        <a href="#pricing">Pricing</a>
        <a href="#method">How it works</a>
      </div>
      <div class="footer-col">
        <p class="footer-head">Account</p>
        <a href="<?= htmlspecialchars($_su) ?>">Start free trial</a>
        <a href="<?= htmlspecialchars($_lu) ?>">Sign in</a>
      </div>
      <div class="footer-col">
        <p class="footer-head">Get in touch</p>
        <a class="footer-contact-link footer-contact-whatsapp" href="https://wa.me/919790831180?text=Hi%20R2K%2C%20I%20would%20like%20to%20know%20more%20about%20R2K%20ERP." target="_blank" rel="noopener">
          <i class="ph-fill ph-whatsapp-logo" aria-hidden="true"></i>
          <span>WhatsApp: +91 97908 31180</span>
        </a>
        <a class="footer-contact-link" href="tel:+919790831180">
          <i class="ph ph-phone-call" aria-hidden="true"></i>
          <span>Call: +91 97908 31180</span>
        </a>
        <p class="footer-contact-hours">
          <i class="ph ph-clock" aria-hidden="true"></i>
          <span>9:00 AM - 7:00 PM</span>
        </p>
        <button class="footer-link-btn" id="footerEnquiryBtn" type="button">Send an enquiry</button>
        <span class="footer-note">We reply within one business day.</span>
      </div>
    </div>
  </div>
</footer>

<script>
var _enquiryEndpoint    = '<?= htmlspecialchars($_eq,     ENT_QUOTES) ?>';
var global_services_url = '<?= htmlspecialchars($_svcUrl, ENT_QUOTES) ?>';
var PublicServiceToken  = '<?= htmlspecialchars($_pubTok, ENT_QUOTES) ?>';
var _upstashUrl         = '<?= htmlspecialchars($_upUrl,  ENT_QUOTES) ?>';
var _upstashToken       = '<?= htmlspecialchars($_upTok,  ENT_QUOTES) ?>';

/**
 * @param {string} sEmail
 * @returns {boolean}
 */
function validateEmail(sEmail) {
    var filter = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
    return filter.test(sEmail);
}

/**
 * @param {string} mobileValue
 * @param {string} countryCode
 * @returns {{ isValid: boolean, message: string }}
 */
function validateMobileNumber(mobileValue, countryCode) {
    countryCode = countryCode || '91';
    if (!mobileValue || mobileValue.trim() === '') { return { isValid: true, message: '' }; }
    var cleanMobile      = mobileValue.replace(/\D/g, '');
    var normalizedMobile = cleanMobile.replace(/^0+/, '');
    var countryRules = {
        '91':  { regex: /^[6-9]\d{9}$/,  message: 'Invalid Indian mobile number. Must be 10 digits starting with 6-9.' },
        '1':   { regex: /^\d{10}$/,       message: 'Invalid US/Canada mobile number. Must be 10 digits.' },
        '44':  { regex: /^\d{10,11}$/,    message: 'Invalid UK mobile number. Must be 10-11 digits.' },
        '61':  { regex: /^\d{9}$/,        message: 'Invalid Australian mobile number. Must be 9 digits.' },
        '971': { regex: /^\d{9}$/,        message: 'Invalid UAE mobile number. Must be 9 digits.' }
    };
    var rule    = countryRules[countryCode] || { regex: /^\d{5,15}$/, message: 'Invalid mobile number. Must be 5-15 digits.' };
    var isValid = rule.regex.test(normalizedMobile);
    return { isValid: isValid, message: isValid ? '' : rule.message };
}

$(function () {
    /* ---- Enquiry modal ---- */
    var _enqCountryCache = null;
    var _enqDetectedISO2 = null;

    /**
     * @param {Function} cb
     * @returns {void}
     */
    function _fetchCountriesFallback(cb) {
        $.ajax({
            url:      global_services_url + 'api/globally/getCountryInfo',
            method:   'GET',
            headers:  { Authorization: 'Bearer ' + PublicServiceToken },
            dataType: 'json',
            success: function (res) { _enqCountryCache = (res && res.Data) ? res.Data : []; cb(_enqCountryCache); },
            error: function () { _enqCountryCache = []; cb([]); }
        });
    }

    /**
     * @param {Function} cb
     * @returns {void}
     */
    function _loadCountries(cb) {
        if (_enqCountryCache !== null) { cb(_enqCountryCache); return; }
        $.ajax({
            url: _upstashUrl + '/get/r2k-loc-countries',
            method: 'GET',
            headers: { Authorization: 'Bearer ' + _upstashToken },
            dataType: 'json',
            success: function (res) {
                var data = null;
                try { data = (res && res.result) ? JSON.parse(res.result) : null; } catch (e) {}
                if (Array.isArray(data) && data.length) { _enqCountryCache = data; cb(_enqCountryCache); return; }
                _fetchCountriesFallback(cb);
            },
            error: function () { _fetchCountriesFallback(cb); }
        });
    }

    /**
     * @param {Function} cb
     * @returns {void}
     */
    function _detectCountry(cb) {
        if (_enqDetectedISO2 !== null) { cb(_enqDetectedISO2); return; }
        $.ajax({
            url: 'https://ipapi.co/json/', method: 'GET', dataType: 'json',
            success: function (res) { _enqDetectedISO2 = (res && res.country_code) ? res.country_code : 'IN'; cb(_enqDetectedISO2); },
            error: function () { _enqDetectedISO2 = 'IN'; cb('IN'); }
        });
    }

    /**
     * @param {string} query
     * @returns {void}
     */
    function _renderCCList(query) {
        if (!_enqCountryCache || !_enqCountryCache.length) { $('#enqCCList').html('<div class="enq-cc-no-result">No countries loaded.</div>'); return; }
        var q = $.trim(query || '').toLowerCase();
        var filtered = q ? $.grep(_enqCountryCache, function (c) {
            return (c.name || '').toLowerCase().indexOf(q) >= 0 || String(c.phonecode || '').indexOf(q) >= 0;
        }) : _enqCountryCache;
        var html = '';
        $.each(filtered, function (_, c) {
            html += '<div class="enq-cc-item" data-iso2="' + (c.iso2 || '') + '" data-code="+' + (c.phonecode || '') + '">' +
                    (c.emoji ? '<span class="enq-cc-flag">' + c.emoji + '</span>' : '') +
                    '<span class="enq-cc-name">' + (c.name || '') + '</span>' +
                    '<span class="enq-cc-code">+' + (c.phonecode || '') + '</span></div>';
        });
        $('#enqCCList').html(html || '<div class="enq-cc-no-result">No results</div>');
    }

    /**
     * @param {string} iso2
     * @returns {void}
     */
    function _selectFromISO2(iso2) {
        if (!_enqCountryCache || !_enqCountryCache.length) { return; }
        var found = null;
        $.each(_enqCountryCache, function (_, c) { if ((c.iso2 || '').toUpperCase() === iso2.toUpperCase()) { found = c; return false; } });
        if (!found) { return; }
        var code = '+' + found.phonecode;
        $('#enqCCBtn').text((found.name || found.iso2) + ' ' + code);
        $('#enqPhoneCode').val(code);
        $('#enqPhoneISO2').val(found.iso2);
    }

    /**
     * @returns {void}
     */
    function openEnqModal() {
        var dCountries = $.Deferred(); var dDetect = $.Deferred();
        _loadCountries(function () { dCountries.resolve(); });
        _detectCountry(function (iso2) { dDetect.resolve(iso2); });
        $.when(dCountries, dDetect).done(function (unused, iso2) {
            _renderCCList(''); _selectFromISO2(iso2);
            $('#enqOverlay').addClass('open').attr('aria-hidden', 'false');
            $('body').addClass('enq-open');
            setTimeout(function () { $('#enqName').trigger('focus'); }, 80);
        });
    }

    /**
     * @returns {void}
     */
    function closeEnqModal() {
        $('#enqOverlay').removeClass('open').attr('aria-hidden', 'true');
        $('body').removeClass('enq-open');
        $('#enqForm')[0].reset();
        $('#enqCCDropdown').removeClass('open');
        $('.enq-err').text('');
        $('.enq-input').removeClass('enq-input-err');
        $('#enqStatus').text('').removeClass('enq-status-ok enq-status-err');
    }

    $('#enqCCBtn').on('click', function (e) {
        e.stopPropagation();
        var $dd = $('#enqCCDropdown');
        if ($dd.hasClass('open')) { $dd.removeClass('open'); }
        else { _renderCCList(''); $dd.addClass('open'); $('#enqCCSearch').val('').trigger('focus'); }
    });
    $('#enqCCSearch').on('input', function () { _renderCCList($(this).val()); });
    $(document).on('click', '.enq-cc-item', function () {
        var iso2 = $(this).data('iso2'); var code = $(this).data('code');
        var cname = $(this).find('.enq-cc-name').text();
        $('#enqCCBtn').text((cname || iso2) + ' ' + code);
        $('#enqPhoneCode').val(code); $('#enqPhoneISO2').val(iso2);
        $('#enqCCDropdown').removeClass('open');
    });
    $(document).on('click', function (e) { if (!$(e.target).closest('.enq-cc-wrap').length) { $('#enqCCDropdown').removeClass('open'); } });

    $('#navEnquiryBtn, #ctaEnquiryBtn, #footerEnquiryBtn, #enquiryInlineBtn').on('click', openEnqModal);
    $('#enqCloseBtn').on('click', closeEnqModal);
    $('#enqOverlay').on('click', function (e) { if ($(e.target).is('#enqOverlay')) { closeEnqModal(); } });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { closeEnqModal(); } });

    /**
     * @param {Event} e
     * @returns {void}
     */
    $('#enqForm').on('submit', function (e) {
        e.preventDefault();
        var name  = $.trim($('#enqName').val());
        var phone = $.trim($('#enqPhone').val());
        var email = $.trim($('#enqEmail').val());
        var code  = ($('#enqPhoneCode').val() || '+91').replace('+', '');
        var message = $.trim($('#enqMessage').val());
        var valid = true;
        $('.enq-err').text(''); $('.enq-input').removeClass('enq-input-err');
        if (!name) { $('#enqNameErr').text('Name is required.'); $('#enqName').addClass('enq-input-err'); valid = false; }
        if (!phone) { $('#enqPhoneErr').text('Phone is required.'); $('#enqPhone').addClass('enq-input-err'); valid = false; }
        else { var pv = validateMobileNumber(phone, code); if (!pv.isValid) { $('#enqPhoneErr').text(pv.message); $('#enqPhone').addClass('enq-input-err'); valid = false; } }
        if (!email) { $('#enqEmailErr').text('Email address is required.'); $('#enqEmail').addClass('enq-input-err'); valid = false; }
        else if (!validateEmail(email)) { $('#enqEmailErr').text('Please enter a valid email address.'); $('#enqEmail').addClass('enq-input-err'); valid = false; }
        if (!message) { $('#enqMessageErr').text('Message is required.'); $('#enqMessage').addClass('enq-input-err'); valid = false; }
        if (!valid) { return; }

        $('#enqSubmitBtn').prop('disabled', true).html('<span>Sending...</span>');
        $('#enqStatus').text('').removeClass('enq-status-ok enq-status-err');
        $.ajax({
            url: _enquiryEndpoint, method: 'POST', contentType: 'application/json',
            data: JSON.stringify({ name: name, phone: ($('#enqPhoneCode').val() || '+91') + phone, email: email, message: message, product: 'R2K ERP' }),
            dataType: 'json',
            success: function () { $('#enqStatus').text("Thank you — we'll be in touch shortly.").addClass('enq-status-ok'); $('#enqForm')[0].reset(); setTimeout(closeEnqModal, 2600); },
            error: function () { $('#enqStatus').text('Something went wrong. Please try again.').addClass('enq-status-err'); },
            complete: function () { $('#enqSubmitBtn').prop('disabled', false).html('<span>Send enquiry</span> <i class="ph ph-arrow-right"></i>'); }
        });
    });

    /* ---- Nav scroll ---- */
    /**
     * @returns {void}
     */
    function checkNavScroll() { $('#mainNav').toggleClass('scrolled', $(window).scrollTop() > 40); }
    $(window).on('scroll', checkNavScroll); checkNavScroll();

    /* ---- Scroll reveal ---- */
    var revealTargets = '.cap-row, .module-card, .step, .plan-card, .testimonial-inner, .final-cta-inner, .manifesto-inner, .proof-item';
    $(revealTargets).addClass('reveal');
    /**
     * @returns {void}
     */
    function runReveal() {
        var vBot = $(window).scrollTop() + $(window).height();
        $('.reveal').each(function () {
            if ($(this).offset().top < vBot - 60) { $(this).addClass('visible'); }
        });
    }
    $(window).on('scroll', runReveal); runReveal();

    /* ---- Hero tilt (subtle 3D) ---- */
    var $frame = $('#deviceFrame');
    var $stage = $('#deviceStage');
    if ($frame.length && window.matchMedia('(pointer:fine)').matches) {
        $stage.on('mousemove', function (e) {
            var rect = this.getBoundingClientRect();
            var x = (e.clientX - rect.left) / rect.width - 0.5;
            var y = (e.clientY - rect.top) / rect.height - 0.5;
            $frame.css('transform', 'rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 6) + 'deg) translateY(-4px)');
        });
        $stage.on('mouseleave', function () { $frame.css('transform', 'rotateY(-6deg) rotateX(3deg) translateY(0)'); });
    }

    /* ---- Pricing toggle ---- */
    var _cyc = '<?= $_cycDef ?>';
    /**
     * @returns {void}
     */
    function toggleCycle() {
        _cyc = (_cyc === 'monthly') ? 'yearly' : 'monthly';
        var isYearly = (_cyc === 'yearly');
        $('#togBtn').toggleClass('on', isYearly);
        $('#lblY').toggleClass('active', isYearly);
        $('#lblM').toggleClass('active', !isYearly);
        $('#blk_monthly').toggleClass('active', !isYearly);
        $('#blk_yearly').toggleClass('active', isYearly);
    }
    $('#togBtn').on('click', toggleCycle);
});
</script>
</body>
</html>








