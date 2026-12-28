<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header'); ?>
                <div class="container-xxl flex-grow-1 container-p-y pt-2">
                <?php
                $sub            = $subscription ?? null;
                $currentPlanUID = (int)($sub->SectorPlanUID ?? 0);
                $plans          = $plans ?? [];
                $modCount       = $moduleCountMap ?? [];

                /* Group plans by billing cycle */
                $byBilling = ['Trial' => [], 'Monthly' => [], 'Yearly' => []];
                foreach ($plans as $_p) {
                    $bc = $_p->BillingCycle ?? 'Monthly';
                    $byBilling[$bc][] = $_p;
                }

                /* Build yearly savings map: match BASIC_M → BASIC_Y via PlanCode prefix */
                $yearSavings         = []; /* SectorPlanUID(yearly) → savings% */
                $monthlyPerMonth     = []; /* SectorPlanUID(yearly) → monthly equivalent price */
                $monthlyOriginalPrice = []; /* SectorPlanUID(yearly) → original monthly plan price */
                foreach ($byBilling['Monthly'] as $_mp) {
                    $code = $_mp->PlanCode ?? '';
                    if (substr($code, -2) !== '_M') continue;
                    $base = substr($code, 0, -2);
                    foreach ($byBilling['Yearly'] as $_yp) {
                        $yCode = $_yp->PlanCode ?? '';
                        if (substr($yCode, -2) !== '_Y') continue;
                        if (substr($yCode, 0, -2) !== $base) continue;
                        $annualised = (float)$_mp->Price * 12;
                        $yearPrice  = (float)$_yp->Price;
                        if ($annualised > 0) {
                            $yearSavings[(int)$_yp->SectorPlanUID]        = (int)round(($annualised - $yearPrice) / $annualised * 100);
                            $monthlyPerMonth[(int)$_yp->SectorPlanUID]    = round($yearPrice / 12, 0);
                            $monthlyOriginalPrice[(int)$_yp->SectorPlanUID] = (float)$_mp->Price;
                        }
                    }
                }

                /* Plan tier labels / descriptions keyed by PlanCode prefix */
                $tierMeta = [
                    'TRIAL' => ['label' => 'Free',       'desc' => 'Try all features risk-free'],
                    'BASIC' => ['label' => 'Basic',       'desc' => 'For small teams getting started'],
                    'PRO'   => ['label' => 'Pro',         'desc' => 'For growing businesses'],
                    'ENT'   => ['label' => 'Enterprise',  'desc' => 'Scale without limits'],
                ];
                $getTierMeta = function(string $code) use ($tierMeta): array {
                    foreach ($tierMeta as $prefix => $meta) {
                        if (str_starts_with($code, $prefix)) return $meta;
                    }
                    return ['label' => '', 'desc' => ''];
                };

                /* Per-tier color palette: band, CTA gradient, chip */
                $tierColors = [
                    'TRIAL' => ['band'=>'#22c55e', 'g1'=>'#22c55e', 'g2'=>'#16a34a', 'shadow'=>'rgba(34,197,94,.3)',   'chip'=>'#dcfce7', 'chipTxt'=>'#15803d'],
                    'BASIC' => ['band'=>'#f97316', 'g1'=>'#f97316', 'g2'=>'#ea580c', 'shadow'=>'rgba(249,115,22,.3)', 'chip'=>'#ffedd5', 'chipTxt'=>'#c2410c'],
                    'PRO'   => ['band'=>'#8b5cf6', 'g1'=>'#8b5cf6', 'g2'=>'#7c3aed', 'shadow'=>'rgba(139,92,246,.3)', 'chip'=>'#ede9fe', 'chipTxt'=>'#6d28d9'],
                    'ENT'   => ['band'=>'#1e293b', 'g1'=>'#334155', 'g2'=>'#1e293b', 'shadow'=>'rgba(30,41,59,.3)',   'chip'=>'#f1f5f9', 'chipTxt'=>'#0f172a'],
                ];
                $defaultTierColor = ['band'=>'#696cff','g1'=>'#696cff','g2'=>'#5254cc','shadow'=>'rgba(105,108,255,.3)','chip'=>'#ede9fe','chipTxt'=>'#4338ca'];
                $getTierColor = function(string $code) use ($tierColors, $defaultTierColor): array {
                    foreach ($tierColors as $prefix => $color) {
                        if (str_starts_with($code, $prefix)) return $color;
                    }
                    return $defaultTierColor;
                };

                /* Find max savings for the badge in the toggle */
                $maxSavings = !empty($yearSavings) ? max($yearSavings) : 0;

                /* Determine "popular" plan index in each billing group */
                $getPopularUID = function(array $group): int {
                    $cnt = count($group);
                    if ($cnt < 2) return 0;
                    return (int)$group[(int)floor(($cnt - 1) / 2)]->SectorPlanUID;
                };
                $popularM = $getPopularUID($byBilling['Monthly']);
                $popularY = $getPopularUID($byBilling['Yearly']);

                /* Current subscription billing cycle for default tab */
                $currentBC = $sub->BillingCycle ?? 'Monthly';
                $defaultTab = in_array($currentBC, ['Yearly']) ? 'yearly' : 'monthly';

                /* All plans ordered by price for upgrade/downgrade logic */
                $priceMap = [];
                foreach ($plans as $_p) { $priceMap[(int)$_p->SectorPlanUID] = (float)$_p->Price; }
                $currentPrice = $priceMap[$currentPlanUID] ?? 0;
                ?>

                <link rel="stylesheet" href="/assets/css/subscription-styles.css">


                <div class="spl-page">

                <!-- ── Current plan card ─────────────────────────────── -->
                <?php if ($sub): ?>
                <?php
                $_tz          = $JwtData->Org->OrgTimezone ?? 'UTC';
                $_endTs       = viewPageDateTimeFormat($sub->EndDate ?? null, $_tz, 2);
                $_heroTc      = $getTierColor($sub->PlanCode ?? '');
                $_days        = max(0, (int)($sub->DaysRemaining ?? 0));
                $_dur         = max(1, (int)($sub->DurationDays ?? 30));
                $_pct         = min(100, round($_days / $_dur * 100));
                $_status      = $sub->Status ?? '';
                /* Status pill colors */
                $_statusMap   = [
                    'Active'         => ['bg'=>'#dcfce7','color'=>'#15803d','dot'=>'#22c55e'],
                    'Trial'          => ['bg'=>'#dbeafe','color'=>'#1d4ed8','dot'=>'#3b82f6'],
                    'Expired'        => ['bg'=>'#fee2e2','color'=>'#b91c1c','dot'=>'#ef4444'],
                    'PendingPayment' => ['bg'=>'#fef3c7','color'=>'#92400e','dot'=>'#f59e0b'],
                    'Suspended'      => ['bg'=>'#f3f4f6','color'=>'#374151','dot'=>'#9ca3af'],
                ];
                $_sp          = $_statusMap[$_status] ?? ['bg'=>'#f3f4f6','color'=>'#374151','dot'=>'#9ca3af'];
                /* Days pill urgency */
                if ($_days > 30)     { $_dayBg = '#dcfce7'; $_dayColor = '#15803d'; $_dayIcon = 'ph ph-clock'; }
                elseif ($_days > 7)  { $_dayBg = '#fef3c7'; $_dayColor = '#92400e'; $_dayIcon = 'ph ph-clock'; }
                else                 { $_dayBg = '#fee2e2'; $_dayColor = '#b91c1c'; $_dayIcon = 'ph ph-alarm'; }
                /* Progress bar color matches urgency */
                $_barColor    = ($_days > 30) ? '#22c55e' : (($_days > 7) ? '#f59e0b' : '#ef4444');
                ?>
                <div class="spl-hero">
                    <!-- Tier-colored top accent stripe -->
                    <div class="spl-hero-accent" style="background:linear-gradient(90deg,<?php echo $_heroTc['g1']; ?>,<?php echo $_heroTc['g2']; ?>);"></div>
                    <div class="spl-hero-body">
                        <!-- Breadcrumb nav row -->
                        <div class="spl-hero-nav">
                            <a href="<?= site_url('subscription/dashboard') ?>" class="spl-hero-back">
                                <i class="ph ph-caret-left"></i> My Subscription
                            </a>
                            <span class="spl-hero-sep"><i class="ph ph-caret-right" style="font-size:var(--r2k-text-70);"></i></span>
                            <span class="spl-hero-crumb">Plans</span>
                        </div>
                        <!-- Main content row -->
                        <div class="spl-hero-main">
                            <div class="spl-hero-left">
                                <!-- Tier-colored plan icon -->
                                <div class="spl-hero-icon" style="background:linear-gradient(135deg,<?php echo $_heroTc['g1']; ?>,<?php echo $_heroTc['g2']; ?>);box-shadow:0 4px 14px <?php echo $_heroTc['shadow']; ?>;">
                                    <i class="ph ph-crown" style="font-size:1.4rem;"></i>
                                </div>
                                <div>
                                    <div class="spl-hero-plan">
                                        <?php echo htmlspecialchars($sub->PlanName ?? 'Trial'); ?>
                                        <span class="spl-hero-status" style="background:<?php echo $_sp['bg']; ?>;color:<?php echo $_sp['color']; ?>;">
                                            <span style="width:6px;height:6px;border-radius:50%;background:<?php echo $_sp['dot']; ?>;display:inline-block;"></span>
                                            <?php echo htmlspecialchars($_status); ?>
                                        </span>
                                    </div>
                                    <div class="spl-hero-meta">
                                        <?php echo htmlspecialchars($sub->SectorName ?? 'ERP'); ?>
                                        <?php if (!empty($sub->BillingCycle)): ?>&middot; <?php echo htmlspecialchars($sub->BillingCycle); ?><?php endif; ?>
                                        <?php if ((int)($sub->MaxUsers ?? 0) > 0): ?>&middot; <?php echo (int)$sub->MaxUsers; ?> users max<?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Right: expiry + days pill -->
                            <div class="spl-hero-right">
                                <?php if (!empty($sub->EndDate)): ?>
                                <div class="spl-hero-expiry">
                                    <div class="spl-hero-expiry-val"><?php echo $_endTs->formatted; ?></div>
                                    <div class="spl-hero-expiry-lbl">Expires</div>
                                </div>
                                <span class="spl-hero-days" style="background:<?php echo $_dayBg; ?>;color:<?php echo $_dayColor; ?>;">
                                    <i class="<?php echo $_dayIcon; ?>"></i>
                                    <?php echo $_days; ?> day<?php echo $_days !== 1 ? 's' : ''; ?> left
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <!-- Urgency progress bar bleeds to card edges -->
                    <div class="spl-hero-progress">
                        <div style="height:100%;width:<?php echo $_pct; ?>%;background:<?php echo $_barColor; ?>;transition:width .4s;"></div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (empty($plans)): ?>
                <div class="spl-empty">
                    <i class="ph ph-package" style="font-size:3rem;display:block;margin-bottom:.75rem;"></i>
                    No plans available. Please contact support.
                </div>
                <?php else: ?>

                <!-- ── Billing cycle toggle ──────────────────────────── -->
                <div class="spl-toggle-wrap">
                    <div class="spl-toggle">
                        <?php if (!empty($byBilling['Monthly'])): ?>
                        <button class="spl-toggle-btn <?php echo $defaultTab==='monthly'?'active':''; ?>" onclick="splSetTab('monthly',this)">Monthly</button>
                        <?php endif; ?>
                        <?php if (!empty($byBilling['Yearly'])): ?>
                        <button class="spl-toggle-btn <?php echo $defaultTab==='yearly'?'active':''; ?>" onclick="splSetTab('yearly',this)">Yearly</button>
                        <?php endif; ?>
                    </div>
                    <?php if ($maxSavings > 0): ?>
                    <div class="spl-save-badge">
                        <i class="ph ph-trend-down"></i>
                        Save up to <?php echo $maxSavings; ?>% with Yearly
                    </div>
                    <?php endif; ?>
                </div>

                <!-- ── Plan cards (Monthly) ──────────────────────────── -->
                <?php if (!empty($byBilling['Monthly'])): ?>
                <div class="spl-grid spl-tab-monthly" <?php echo $defaultTab!=='monthly'?'style="display:none"':''; ?>>
                <?php foreach ($byBilling['Monthly'] as $_plan):
                    $_isCurrent = ((int)$_plan->SectorPlanUID === $currentPlanUID);
                    $_isPopular = ((int)$_plan->SectorPlanUID === $popularM && !$_isCurrent);
                    $_isFree    = ((float)$_plan->Price <= 0);
                    $_isUpgrade = (!$_isCurrent && (float)$_plan->Price > $currentPrice);
                    $_modCnt    = $modCount[(int)$_plan->PlanUID] ?? 0;
                    $_meta      = $getTierMeta($_plan->PlanCode ?? '');
                    $_tc        = $getTierColor($_plan->PlanCode ?? '');
                    /* Find savings% for this monthly plan's yearly equivalent */
                    $_yearlySav = 0;
                    foreach ($byBilling['Yearly'] as $_yp2) {
                        $yBase = preg_replace('/_Y$/', '', $_yp2->PlanCode ?? '');
                        $mBase = preg_replace('/_M$/', '', $_plan->PlanCode ?? '');
                        if ($yBase === $mBase) { $_yearlySav = $yearSavings[(int)$_yp2->SectorPlanUID] ?? 0; break; }
                    }
                ?>
                <div class="spl-card <?php echo $_isCurrent?'is-current':''; ?> <?php echo $_isPopular?'is-popular':''; ?>">
                    <div class="spl-card-band" style="background:linear-gradient(90deg,<?php echo $_tc['g1']; ?>,<?php echo $_tc['g2']; ?>);"></div>
                    <div class="spl-card-header">
                        <div class="spl-card-eyebrow">
                            <?php if ($_isCurrent): ?>
                            <span class="spl-card-badge"><i class="ph ph-check"></i> Current Plan</span>
                            <?php elseif ($_isPopular): ?>
                            <span class="spl-card-badge popular-badge"><i class="ph ph-star"></i> Most Popular</span>
                            <?php else: echo htmlspecialchars($_meta['label']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="spl-card-name"><?php echo htmlspecialchars($_plan->PlanName); ?></div>
                        <div class="spl-card-desc"><?php echo htmlspecialchars($_meta['desc']); ?></div>
                    </div>
                    <div class="spl-price-block">
                        <?php if ($_isFree): ?>
                        <div class="spl-price-row"><span class="spl-price-free">Free</span></div>
                        <div class="spl-price-sub">No credit card required</div>
                        <?php else: ?>
                        <div class="spl-price-row">
                            <span class="spl-price-cur">&#8377;</span>
                            <span class="spl-price-amt"><?php echo number_format((float)$_plan->Price, 0); ?></span>
                            <span class="spl-price-per">/ month</span>
                        </div>
                        <div class="spl-price-sub">
                            Billed monthly &middot; <?php echo (int)$_plan->DurationDays; ?> days
                        </div>
                        <?php if ($_yearlySav > 0): ?>
                        <div class="spl-save-yearly"><i class="ph ph-trend-down"></i> Switch to Yearly &amp; save <?php echo $_yearlySav; ?>%</div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <div class="spl-features-block">
                        <?php if ((int)($_plan->MaxUsers??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-user"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Users — </span><span class="spl-feat-val"><?php echo (int)$_plan->MaxUsers===0?'Unlimited':(int)$_plan->MaxUsers; ?></span></div></div><?php endif; ?>
                        <?php if ((int)($_plan->MaxBranches??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-buildings"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Branches — </span><span class="spl-feat-val"><?php echo (int)$_plan->MaxBranches===0?'Unlimited':(int)$_plan->MaxBranches; ?></span></div></div><?php endif; ?>
                        <?php if ($_modCnt > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-grid-four"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Modules — </span><span class="spl-feat-val"><?php echo $_modCnt; ?> included</span></div></div><?php endif; ?>
                        <?php if ((float)($_plan->TaxRate??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-receipt"></i></div><div class="spl-feat-text"><span class="spl-feat-label">GST — </span><span class="spl-feat-val"><?php echo number_format((float)$_plan->TaxRate,0); ?>% included</span></div></div><?php endif; ?>
                        <div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-shield-check"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Access — </span><span class="spl-feat-val">Full ERP suite</span></div></div>
                    </div>
                    <div class="spl-cta-block">
                        <?php if ($_isCurrent): ?>
                        <div class="spl-btn-current"><i class="ph ph-check-shield"></i> Your Current Plan</div>
                        <?php elseif ($_isUpgrade): ?>
                        <button type="button" class="spl-btn-primary" style="--btn-g1:<?php echo $_tc['g1']; ?>;--btn-g2:<?php echo $_tc['g2']; ?>;--btn-shadow:<?php echo $_tc['shadow']; ?>;" onclick="splOpenChangePlan(<?php echo (int)$_plan->SectorPlanUID; ?>,<?php echo htmlspecialchars(json_encode($_isUpgrade ? 'Upgrade' : 'Downgrade'), ENT_QUOTES); ?>)"><i class="ph ph-arrow-circle-up"></i> Upgrade Now</button>
                        <?php else: ?>
                        <button type="button" class="spl-btn-outline" style="--btn-band:<?php echo $_tc['band']; ?>;--btn-chip:<?php echo $_tc['chip']; ?>;--btn-shadow:<?php echo $_tc['shadow']; ?>;" onclick="splOpenChangePlan(<?php echo (int)$_plan->SectorPlanUID; ?>,<?php echo htmlspecialchars(json_encode('Downgrade'), ENT_QUOTES); ?>)"><i class="ph ph-arrows-left-right"></i> Switch Plan</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- ── Plan cards (Yearly) ───────────────────────────── -->
                <?php if (!empty($byBilling['Yearly'])): ?>
                <div class="spl-grid spl-tab-yearly" <?php echo $defaultTab!=='yearly'?'style="display:none"':''; ?>>
                <?php foreach ($byBilling['Yearly'] as $_plan):
                    $_isCurrent = ((int)$_plan->SectorPlanUID === $currentPlanUID);
                    $_isPopular = ((int)$_plan->SectorPlanUID === $popularY && !$_isCurrent);
                    $_isFree    = ((float)$_plan->Price <= 0);
                    $_isUpgrade = (!$_isCurrent && (float)$_plan->Price > $currentPrice);
                    $_modCnt    = $modCount[(int)$_plan->PlanUID] ?? 0;
                    $_meta      = $getTierMeta($_plan->PlanCode ?? '');
                    $_tc        = $getTierColor($_plan->PlanCode ?? '');
                    $_savings   = $yearSavings[(int)$_plan->SectorPlanUID] ?? 0;
                    $_perMonth  = $monthlyPerMonth[(int)$_plan->SectorPlanUID] ?? 0;
                    $_origMonth = $monthlyOriginalPrice[(int)$_plan->SectorPlanUID] ?? 0;
                ?>
                <div class="spl-card <?php echo $_isCurrent?'is-current':''; ?> <?php echo $_isPopular?'is-popular':''; ?>">
                    <div class="spl-card-band" style="background:linear-gradient(90deg,<?php echo $_tc['g1'].','.$_tc['g2']; ?>);"></div>
                    <div class="spl-card-header">
                        <div class="spl-card-eyebrow">
                            <?php if ($_isCurrent): ?>
                            <span class="spl-card-badge"><i class="ph ph-check"></i> Current Plan</span>
                            <?php elseif ($_isPopular): ?>
                            <span class="spl-card-badge popular-badge"><i class="ph ph-star"></i> Best Value</span>
                            <?php else: echo htmlspecialchars($_meta['label']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="spl-card-name"><?php echo htmlspecialchars($_plan->PlanName); ?></div>
                        <div class="spl-card-desc"><?php echo htmlspecialchars($_meta['desc']); ?></div>
                    </div>
                    <div class="spl-price-block">
                        <?php if ($_isFree): ?>
                        <div class="spl-price-row"><span class="spl-price-free">Free</span></div>
                        <div class="spl-price-sub">No credit card required</div>
                        <?php else: ?>
                        <div class="spl-price-row" style="align-items:baseline;flex-wrap:wrap;gap:.2rem;">
                            <?php if ($_origMonth > 0): ?>
                            <span class="spl-price-strike">&#8377;<?php echo number_format($_origMonth, 0); ?></span>
                            <?php endif; ?>
                            <span class="spl-price-cur">&#8377;</span>
                            <span class="spl-price-amt"><?php echo $_perMonth > 0 ? number_format($_perMonth, 0) : number_format((float)$_plan->Price, 0); ?></span>
                            <span class="spl-price-per">/ month</span>
                            <?php if ($_savings > 0): ?>
                            <span class="spl-savings-tag">Save <?php echo $_savings; ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div class="spl-price-sub">
                            Pay &#8377;<?php echo number_format((float)$_plan->Price, 0); ?> annually &middot; <?php echo (int)$_plan->DurationDays; ?> days
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="spl-features-block">
                        <?php if ((int)($_plan->MaxUsers??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-user"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Users — </span><span class="spl-feat-val"><?php echo (int)$_plan->MaxUsers===0?'Unlimited':(int)$_plan->MaxUsers; ?></span></div></div><?php endif; ?>
                        <?php if ((int)($_plan->MaxBranches??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-buildings"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Branches — </span><span class="spl-feat-val"><?php echo (int)$_plan->MaxBranches===0?'Unlimited':(int)$_plan->MaxBranches; ?></span></div></div><?php endif; ?>
                        <?php if ($_modCnt > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-grid-four"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Modules — </span><span class="spl-feat-val"><?php echo $_modCnt; ?> included</span></div></div><?php endif; ?>
                        <?php if ((float)($_plan->TaxRate??0) > 0): ?><div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-receipt"></i></div><div class="spl-feat-text"><span class="spl-feat-label">GST — </span><span class="spl-feat-val"><?php echo number_format((float)$_plan->TaxRate,0); ?>% included</span></div></div><?php endif; ?>
                        <div class="spl-feat-row"><div class="spl-feat-icon"><i class="ph ph-shield-check"></i></div><div class="spl-feat-text"><span class="spl-feat-label">Access — </span><span class="spl-feat-val">Full ERP suite</span></div></div>
                    </div>
                    <div class="spl-cta-block">
                        <?php if ($_isCurrent): ?>
                        <div class="spl-btn-current"><i class="ph ph-check-shield"></i> Your Current Plan</div>
                        <?php elseif ($_isUpgrade): ?>
                        <button type="button" class="spl-btn-primary" style="--btn-g1:<?php echo $_tc['g1']; ?>;--btn-g2:<?php echo $_tc['g2']; ?>;--btn-shadow:<?php echo $_tc['shadow']; ?>;" onclick="splOpenChangePlan(<?php echo (int)$_plan->SectorPlanUID; ?>,<?php echo htmlspecialchars(json_encode($_isUpgrade ? 'Upgrade' : 'Downgrade'), ENT_QUOTES); ?>)"><i class="ph ph-arrow-circle-up"></i> Upgrade Now</button>
                        <?php else: ?>
                        <button type="button" class="spl-btn-outline" style="--btn-band:<?php echo $_tc['band']; ?>;--btn-chip:<?php echo $_tc['chip']; ?>;--btn-shadow:<?php echo $_tc['shadow']; ?>;" onclick="splOpenChangePlan(<?php echo (int)$_plan->SectorPlanUID; ?>,<?php echo htmlspecialchars(json_encode('Downgrade'), ENT_QUOTES); ?>)"><i class="ph ph-arrows-left-right"></i> Switch Plan</button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- ── Plan comparison tables (one per billing cycle) ── -->
                <?php
                $supportLabels = ['BASIC'=>'Email','PRO'=>'Priority','ENT'=>'Dedicated'];

                /* Determine the tier base of the current plan (e.g. "ENT" from "ENT_M") */
                $currentPlanBase = '';
                foreach ($plans as $_p) {
                    if ((int)$_p->SectorPlanUID === $currentPlanUID) {
                        $code = $_p->PlanCode ?? '';
                        $currentPlanBase = rtrim(rtrim($code, 'Y'), rtrim($code, 'M'));
                        /* strip trailing _M or _Y */
                        if (preg_match('/^(.+)_[MY]$/', $code, $_m)) {
                            $currentPlanBase = $_m[1];
                        }
                        break;
                    }
                }

                /* Helper: build ordered column map for a billing group */
                $buildTableCols = function(array $group, string $suffix) use ($modCount): array {
                    $cols = [];
                    foreach ($group as $_p) {
                        $code = $_p->PlanCode ?? '';
                        if (strtoupper(substr($code, -2)) !== $suffix) continue;
                        $base = substr($code, 0, -2);
                        if ($base === 'TRIAL') continue;
                        $cols[$base] = $_p;
                    }
                    return $cols;
                };

                $tableColsM = $buildTableCols($byBilling['Monthly'], '_M');
                $tableColsY = $buildTableCols($byBilling['Yearly'],  '_Y');

                /* Render a comparison table given a column map and a price label */
                $renderTable = function(array $cols, string $priceLabel) use ($currentPlanUID, $currentPlanBase, $modCount, $supportLabels, $yearSavings, $monthlyPerMonth, $getTierColor): void {
                    if (count($cols) < 2) return;
                    ?>
                    <div class="spl-table-wrap">
                        <table class="spl-table">
                            <thead>
                                <tr>
                                    <th style="width:35%">Feature</th>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_thTc         = $getTierColor(($_col->PlanCode ?? '') . '_');
                                    ?>
                                                    <th class="<?php echo $_colClass; ?>" style="<?php echo !$_isCurrentCol && !$_isTierCol ? 'border-top:3px solid '.$_thTc['band'].';' : ''; ?>">
                                        <span class="spl-th-badge" style="background:<?php echo $_thTc['chip']; ?>;color:<?php echo $_thTc['chipTxt']; ?>;font-size:var(--r2k-text-78);padding:.3rem .9rem;">
                                            <?php echo htmlspecialchars($_col->PlanName ?? $base); ?>
                                        </span>
                                        <?php if ($_isCurrentCol): ?>
                                        <br><small style="font-weight:700;font-size:var(--r2k-text-65);color:#696cff;margin-top:.25rem;display:block;">&#10003; Current</small>
                                        <?php elseif ($_isTierCol): ?>
                                        <br><small style="font-weight:700;font-size:var(--r2k-text-65);color:#7c3aed;margin-top:.25rem;display:block;">Your Tier</small>
                                        <?php endif; ?>
                                    </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Group: Pricing -->
                                <tr class="spl-group">
                                    <td colspan="<?php echo count($cols) + 1; ?>"><i class="ph ph-currency-dollar me-1"></i> Pricing</td>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-currency-inr"></i> <?php echo $priceLabel; ?></span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_sav = $yearSavings[(int)$_col->SectorPlanUID] ?? 0;
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <?php if ((float)$_col->Price <= 0): ?>
                                        <span class="val" style="color:#22c55e">Free</span>
                                        <?php else: ?>
                                        <span class="val">&#8377;<?php echo number_format((float)$_col->Price,0); ?></span>
                                        <?php if ($_sav > 0): ?><br><small style="color:#16a34a;font-weight:600;">Save <?php echo $_sav; ?>%</small><?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php if ($priceLabel === 'Price / Year'): ?>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-calculator"></i> Per Month Equiv.</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_pm = $monthlyPerMonth[(int)$_col->SectorPlanUID] ?? 0;
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo $_pm > 0 ? '₹'.number_format($_pm,0).'/mo' : '—'; ?></span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endif; ?>
                                <!-- Group: Capacity -->
                                <tr class="spl-group">
                                    <td colspan="<?php echo count($cols) + 1; ?>"><i class="ph ph-stack me-1"></i> Capacity</td>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-user"></i> Max Users</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_maxU = (int)($_col->MaxUsers ?? 0);
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo $_maxU === 0 ? 'Unlimited' : $_maxU; ?></span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-buildings"></i> Branches</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_maxB = (int)($_col->MaxBranches ?? 0);
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo $_maxB === 0 ? 'Unlimited' : $_maxB; ?></span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-grid-four"></i> Modules Included</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $_mc = $modCount[(int)$_col->PlanUID] ?? 0;
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo $_mc > 0 ? $_mc : '—'; ?></span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-calendar"></i> Validity</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo (int)$_col->DurationDays; ?> days</span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-receipt"></i> GST Rate</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo number_format((float)$_col->TaxRate,0); ?>%</span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                                <!-- Group: Features -->
                                <tr class="spl-group">
                                    <td colspan="<?php echo count($cols) + 1; ?>"><i class="ph ph-star me-1"></i> Features</td>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-shield-check"></i> Full ERP Access</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                    ?>
                                    <td class="<?php echo $_colClass; ?>"><i class="ph ph-check-circle check"></i></td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <td><span class="feat-label"><i class="feat-icon ph ph-headset"></i> Support</span></td>
                                    <?php foreach ($cols as $base => $_col):
                                        $_isCurrentCol = (int)$_col->SectorPlanUID === $currentPlanUID;
                                        $_isTierCol    = !$_isCurrentCol && ($currentPlanBase !== '' && $base === $currentPlanBase);
                                        $_colClass     = $_isCurrentCol ? 'col-current' : ($_isTierCol ? 'col-tier' : '');
                                        $supportLabel  = $supportLabels[$base] ?? 'Standard';
                                    ?>
                                    <td class="<?php echo $_colClass; ?>">
                                        <span class="val"><?php echo $supportLabel; ?></span>
                                    </td>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <?php
                };
                ?>

                <?php if (count($tableColsM) >= 2 || count($tableColsY) >= 2): ?>
                <div class="spl-compare">
                    <div class="spl-compare-title-wrap">
                        <span class="spl-compare-title">
                            <i class="ph ph-table"></i> Plan Comparison
                        </span>
                    </div>

                    <?php if (count($tableColsM) >= 2): ?>
                    <div class="spl-tab-monthly" <?php echo $defaultTab !== 'monthly' ? 'style="display:none"' : ''; ?>>
                        <?php $renderTable($tableColsM, 'Price / Month'); ?>
                    </div>
                    <?php endif; ?>

                    <?php if (count($tableColsY) >= 2): ?>
                    <div class="spl-tab-yearly" <?php echo $defaultTab !== 'yearly' ? 'style="display:none"' : ''; ?>>
                        <?php $renderTable($tableColsY, 'Price / Year'); ?>
                    </div>
                    <?php endif; ?>

                </div>
                <?php endif; ?>

                <?php endif; /* !empty($plans) */ ?>

                </div><!-- end spl-page -->

                </div><!-- end container-xxl -->
            </div>

            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     Plan Change Modal
═══════════════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="planChangeModal" tabindex="-1" aria-labelledby="pcmTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:16px;overflow:hidden;">

            <!-- Header -->
            <div class="modal-header border-0 pb-0" id="pcm-header" style="background:var(--bs-card-bg);padding:1.25rem 1.5rem .75rem;transition:box-shadow .2s;">
                <div class="d-flex align-items-center gap-2 flex-grow-1">
                    <div id="pcm-change-badge" class="badge rounded-pill" style="font-size:var(--r2k-text-70);padding:.3rem .7rem;">Upgrade</div>
                    <h5 class="modal-title mb-0 fw-bold" id="pcmTitle">Change Plan</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Plan flow strip -->
            <div class="px-4 pb-0 pt-2" style="background:var(--bs-card-bg);">
                <div class="d-flex align-items-center gap-2 mb-3" style="font-size:var(--r2k-text-85);">
                    <span class="fw-semibold" id="pcm-from-name" style="color:var(--bs-secondary-color);">—</span>
                    <i class="ph ph-arrow-right" style="color:#696cff;font-size:1.1rem;"></i>
                    <span class="fw-bold" id="pcm-to-name" style="color:var(--bs-heading-color);">—</span>
                </div>
                <hr class="mt-0 mb-0">
            </div>

            <div class="modal-body px-4 py-3">

                <!-- Loading -->
                <div id="pcm-loading" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div class="mt-2 text-muted small">Loading options…</div>
                </div>

                <!-- Locked state -->
                <div id="pcm-locked" hidden>
                    <div class="alert alert-warning d-flex gap-2 align-items-start mb-0" style="border-radius:10px;">
                        <i class="ph ph-lock fs-5 mt-1 flex-shrink-0"></i>
                        <div>
                            <div class="fw-bold mb-1">Plan changes are temporarily locked</div>
                            <div id="pcm-locked-msg" class="small"></div>
                        </div>
                    </div>
                </div>

                <!-- Generic error state -->
                <div id="pcm-error" hidden>
                    <div class="alert alert-danger d-flex gap-2 align-items-start mb-0" style="border-radius:10px;">
                        <i class="ph ph-warning-circle fs-5 mt-1 flex-shrink-0"></i>
                        <div>
                            <div class="fw-bold mb-1">Unable to load options</div>
                            <div id="pcm-error-msg" class="small"></div>
                        </div>
                    </div>
                </div>

                <!-- Scheduled plan notice -->
                <div id="pcm-scheduled-notice" hidden class="alert d-flex gap-2 align-items-start mb-3" style="border-radius:10px;background:#ede9fe;border:1.5px solid #c4b5fd;color:#4c1d95;">
                    <i class="ph ph-calendar-check fs-5 mt-1 flex-shrink-0"></i>
                    <div id="pcm-scheduled-msg" class="small"></div>
                </div>

                <!-- Module comparison -->
                <div id="pcm-modules" hidden class="mb-3 p-3 rounded-3" style="background:var(--bs-body-bg);border:1.5px solid var(--bs-border-color);">
                    <div class="fw-semibold small mb-2" style="color:var(--bs-heading-color);">
                        <i class="ph ph-grid-four me-1" style="color:#696cff;"></i> Module Changes
                    </div>
                    <div class="d-flex gap-3 flex-wrap">
                        <div id="pcm-modules-added" hidden>
                            <div class="small fw-bold mb-1" style="color:#15803d;"><i class="ph ph-plus-circle me-1"></i>Added</div>
                            <div id="pcm-modules-added-list"></div>
                        </div>
                        <div id="pcm-modules-removed" hidden>
                            <div class="small fw-bold mb-1" style="color:#b91c1c;"><i class="ph ph-minus-circle me-1"></i>Removed</div>
                            <div id="pcm-modules-removed-list"></div>
                        </div>
                        <div id="pcm-modules-empty" hidden class="small text-muted">Module details not yet configured for this plan.</div>
                    </div>
                </div>

                <!-- Options -->
                <div id="pcm-options" hidden>
                    <div class="fw-semibold small mb-2" style="color:var(--bs-heading-color);">Choose how to switch:</div>
                    <div id="pcm-options-list" class="d-flex flex-column gap-2"></div>
                </div>

                <!-- Detail panel (updates on option select) -->
                <div id="pcm-detail" hidden class="mt-3 p-3 rounded-3" style="background:var(--bs-body-bg);border:1.5px solid var(--bs-border-color);">
                    <div class="row g-2 mb-3">
                        <div class="col-6 col-sm-3 text-center">
                            <div class="small text-muted mb-1">Starts</div>
                            <div class="fw-bold small" id="pcm-d-start">—</div>
                        </div>
                        <div class="col-6 col-sm-3 text-center">
                            <div class="small text-muted mb-1">Ends</div>
                            <div class="fw-bold small" id="pcm-d-end">—</div>
                        </div>
                        <div class="col-6 col-sm-3 text-center">
                            <div class="small text-muted mb-1">Duration</div>
                            <div class="fw-bold small" id="pcm-d-days">—</div>
                        </div>
                        <div class="col-6 col-sm-3 text-center">
                            <div class="small text-muted mb-1">Credit Used</div>
                            <div class="fw-bold small" id="pcm-d-credit">—</div>
                        </div>
                    </div>
                    <hr class="my-2">
                    <!-- GST breakdown -->
                    <div class="d-flex flex-column gap-1" style="font-size:.83rem;">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Base Amount</span>
                            <span id="pcm-d-base">—</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">GST (<span id="pcm-d-taxrate">18</span>%)</span>
                            <span id="pcm-d-tax">—</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top pt-1 mt-1">
                            <span>Total Payable</span>
                            <span id="pcm-d-total" style="color:#696cff;font-size:1rem;">—</span>
                        </div>
                    </div>
                </div>

            </div><!-- modal-body -->

            <div class="modal-footer pt-2 px-4 pb-3" id="pcm-footer" style="border-top:1.5px solid var(--bs-border-color);">
                <button type="button" class="btn btn-label-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm px-4" id="pcm-confirm-btn" hidden onclick="pcmConfirm()">
                    <span id="pcm-confirm-label">Confirm</span>
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Payment processing overlay -->
<div id="pcm-pay-overlay" style="display:none;position:fixed;inset:0;z-index:10050;align-items:center;justify-content:center;">
    <div style="position:absolute;inset:0;background:rgba(8,8,20,.72);backdrop-filter:blur(7px);-webkit-backdrop-filter:blur(7px);"></div>
    <div class="pcm-pay-card">
        <div class="pcm-pay-ring-wrap">
            <div class="pcm-pay-ring-spinner"></div>
            <div class="pcm-pay-logo-inner">
                <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="R2kE" />
            </div>
        </div>
        <p class="pcm-pay-title">Secure Payment</p>
        <p id="pcm-pay-msg" class="pcm-pay-msg">Initiating payment…</p>
        <div id="pcm-pay-dots" class="pcm-pay-dots">
            <span></span><span></span><span></span>
        </div>
        <div id="pcm-pay-success-icon" class="pcm-pay-success-icon" style="display:none;">
            <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="26" cy="26" r="25" stroke="url(#pcm-ok-grad)" stroke-width="2" fill="none"/>
                <path d="M14 27l8 8 16-16" stroke="url(#pcm-ok-grad)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                <defs>
                    <linearGradient id="pcm-ok-grad" x1="0" y1="0" x2="52" y2="52" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#696cff"/><stop offset="1" stop-color="#10b981"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>
</div>



<script>
/* ── Tab toggler ────────────────────────────────────────────────────── */
function splSetTab(tab, btn) {
    document.querySelectorAll('.spl-toggle-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.spl-tab-monthly, .spl-tab-yearly').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.spl-tab-' + tab).forEach(el => {
        el.style.display = el.classList.contains('spl-grid') ? 'grid' : 'block';
    });
}

/* ── Plan change modal ──────────────────────────────────────────────── */
const _pcmListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
let _pcmData   = null;   /* server response */
let _pcmOption = null;   /* selected top-level option key e.g. 'OptionUA' */
let _pcmSubOpt = null;   /* 'DA' or 'DB' for immediate downgrade */
let _pcmSectorPlanUID = 0;

/**
 * Open the plan change modal for the given sector plan.
 * @param {number} sectorPlanUID
 * @param {string} changeType  'Upgrade' | 'Downgrade'
 * @returns {void}
 */
function splOpenChangePlan(sectorPlanUID, changeType) {
    _pcmData          = null;
    _pcmOption        = null;
    _pcmSubOpt        = null;
    _pcmSectorPlanUID = sectorPlanUID;

    /* Reset all modal sections */
    $('#pcm-loading, #pcm-locked, #pcm-error, #pcm-scheduled-notice, #pcm-modules, #pcm-options, #pcm-detail, #pcm-confirm-btn').prop('hidden', true);

    $('#pcm-change-badge').text(changeType).css({
        'background': changeType === 'Upgrade' ? '#696cff' : '#f97316',
        'color': '#fff'
    });

    pcmShowOverlay('Loading plan details…');
    ajaxLoading(0);
    $.ajax({
        url: '/subscription/getPlanChangeOptions',
        type: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        contentType: 'application/x-www-form-urlencoded',
        data: { sector_plan_uid: sectorPlanUID },
        dataType: 'json',
        success: function(data) {
            pcmHandleResponse(data);
            pcmHideOverlay();
            new bootstrap.Modal(document.getElementById('planChangeModal')).show();
        },
        error: function() {
            pcmHideOverlay();
            showToastNotification('Failed to load plan options. Please check your connection and try again.', 'error');
        },
        complete: function() { ajaxLoading(1); }
    });
}

/**
 * Populate modal from server response object.
 * @param {Object} data
 * @returns {void}
 */
function pcmHandleResponse(data) {
    if (data.Status === 'LOCKED') {
        $('#pcm-locked').prop('hidden', false);
        $('#pcm-locked-msg').text(
            'A plan change was made recently. You can make the next change after ' +
            pcmFmtDate(data.UnlocksAt) + ' (' + data.DaysRemaining + ' day(s) remaining). ' +
            'This restriction exists because a GST invoice was already issued.'
        );
        return;
    }
    if (data.Status !== 'OK') {
        $('#pcm-error').prop('hidden', false);
        $('#pcm-error-msg').text(data.Message || 'Something went wrong. Please try again.');
        return;
    }

    _pcmData = data;
    var d = data.Details;

    $('#pcm-from-name').text(d.CurrentPlan?.PlanName || '—');
    $('#pcm-to-name').text(d.NewPlan?.PlanName || '—');

    /* Scheduled notice — only show when it has actual plan/date data */
    if (data.Scheduled && data.Scheduled.NewPlanName && data.Scheduled.ScheduledStartDate) {
        $('#pcm-scheduled-msg').html(
            '<strong>Note:</strong> You already have a scheduled plan change to <strong>' +
            pcmEsc(data.Scheduled.NewPlanName) + '</strong> activating on ' +
            pcmFmtDate(data.Scheduled.ScheduledStartDate) + '. Proceeding will create a new change.'
        );
        $('#pcm-scheduled-notice').prop('hidden', false);
    }

    var mods = data.Modules;
    if (mods) {
        $('#pcm-modules').prop('hidden', false);
        if (!mods.HasData) {
            $('#pcm-modules-empty').prop('hidden', false);
        } else {
            if (mods.Added && mods.Added.length > 0) {
                $('#pcm-modules-added').prop('hidden', false);
                $('#pcm-modules-added-list').html(mods.Added.map(function(m) {
                    return '<span class="pcm-module-pill pcm-module-added">' + pcmEsc(m.DisplayName || m.ModuleUID) + '</span>';
                }).join(''));
            }
            if (mods.Removed && mods.Removed.length > 0) {
                $('#pcm-modules-removed').prop('hidden', false);
                $('#pcm-modules-removed-list').html(
                    mods.Removed.map(function(m) {
                        return '<span class="pcm-module-pill pcm-module-removed">' + pcmEsc(m.DisplayName || m.ModuleUID) + '</span>';
                    }).join('') +
                    '<div class="small mt-1" style="color:#b91c1c;"><i class="ph ph-warning-circle me-1"></i>These modules lose access immediately on an instant switch.</div>'
                );
            }
            if ((!mods.Added || mods.Added.length === 0) && (!mods.Removed || mods.Removed.length === 0)) {
                $('#pcm-modules-empty').prop('hidden', false);
            }
        }
    }

    pcmBuildOptions(d);
    $('#pcm-options').prop('hidden', false);

    /* Auto-select the recommended option so the detail panel shows immediately */
    var defaultOpt    = (d.ChangeType === 'Upgrade') ? 'OptionUA' : 'OptionDB';
    var $defaultRadio = $('#pcm-radio-' + defaultOpt);
    if ($defaultRadio.length) {
        $defaultRadio.prop('checked', true);
        pcmSelectTop(defaultOpt);
    }
}

/**
 * Build option selection cards into the modal list.
 * @param {Object} d  Details object from server response
 * @returns {void}
 */
function pcmBuildOptions(d) {
    var $list = $('#pcm-options-list').empty();

    if (d.ChangeType === 'Upgrade') {
        $list.append(pcmMakeCard('OptionUA', '⚡ Upgrade Today',
            'Switch immediately. Remaining ' + d.RemainingDays + ' days credit (₹' + d.RemainingCredit.toFixed(2) + ') deducted from new plan.',
            true, false));
        $list.append(pcmMakeCard('OptionUB', '📅 Upgrade from ' + pcmFmtDate(d.OptionUB.StartDate),
            'Current plan continues until ' + pcmFmtDate(d.CurrentEndDate) + '. New plan queues up automatically. Pay today.',
            false, false));
    } else {
        /* Immediate downgrade card with two sub-options */
        var immHtml =
            '<div class="pcm-option-card" id="pcm-card-immediate">' +
                '<div class="d-flex align-items-start gap-2">' +
                    '<input type="radio" name="pcm-top-opt" id="pcm-radio-immediate" value="immediate" class="mt-1 flex-shrink-0" onchange="pcmSelectTop(\'immediate\')">' +
                    '<label for="pcm-radio-immediate" class="w-100" style="cursor:pointer;">' +
                        '<div class="fw-semibold small mb-1">⚡ Switch Today</div>' +
                        '<div class="small text-muted">Switch immediately. Choose how to apply your ₹' + d.RemainingCredit.toFixed(2) + ' remaining credit:</div>' +
                        '<div id="pcm-sub-options" class="mt-2">' +
                            '<div class="pcm-sub-option" id="pcm-sub-DA" onclick="pcmSelectSub(\'DA\',event)">' +
                                '<div class="d-flex align-items-start gap-2">' +
                                    '<input type="radio" name="pcm-sub-opt" id="pcm-sub-radio-DA" value="DA" class="mt-1 flex-shrink-0">' +
                                    '<label for="pcm-sub-radio-DA" style="cursor:pointer;">' +
                                        '<div class="fw-semibold small">Pay ₹' + d.OptionDA.TotalAmount.toFixed(2) + ' · Get ' + d.OptionDA.TotalDays + ' days <span class="badge" style="background:#dcfce7;color:#15803d;font-size:var(--r2k-text-65);">+' + d.OptionDA.BonusDays + ' bonus days</span></div>' +
                                        '<div class="small text-muted">Pay full plan price. Credit converted to ' + d.OptionDA.BonusDays + ' extra days. Ends ' + pcmFmtDate(d.OptionDA.EndDate) + '.</div>' +
                                    '</label>' +
                                '</div>' +
                            '</div>' +
                            '<div class="pcm-sub-option" id="pcm-sub-DB" onclick="pcmSelectSub(\'DB\',event)">' +
                                '<div class="d-flex align-items-start gap-2">' +
                                    '<input type="radio" name="pcm-sub-opt" id="pcm-sub-radio-DB" value="DB" class="mt-1 flex-shrink-0">' +
                                    '<label for="pcm-sub-radio-DB" style="cursor:pointer;">' +
                                        '<div class="fw-semibold small">Pay ₹' + d.OptionDB.TotalAmount.toFixed(2) + ' · Standard 30 days <span class="badge" style="background:#dbeafe;color:#1d4ed8;font-size:var(--r2k-text-65);">Recommended</span></div>' +
                                        '<div class="small text-muted">Credit deducted from plan price. Pay less, get standard period. Ends ' + pcmFmtDate(d.OptionDB.EndDate) + '.</div>' +
                                    '</label>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                    '</label>' +
                '</div>' +
            '</div>';
        $list.append($(immHtml));

        $list.append(pcmMakeCard('OptionDC', '📅 Switch from ' + pcmFmtDate(d.OptionDC.StartDate),
            'Current plan continues until ' + pcmFmtDate(d.CurrentEndDate) + '. Downgrade activates automatically. Pay today.',
            true, false));
    }
}

/**
 * Create a single option card jQuery element.
 * @param {string}  optionKey
 * @param {string}  title
 * @param {string}  desc
 * @param {boolean} recommended
 * @param {boolean} selected
 * @returns {jQuery}
 */
function pcmMakeCard(optionKey, title, desc, recommended, selected) {
    var $card = $('<div>').addClass('pcm-option-card' + (selected ? ' selected' : '')).attr('id', 'pcm-card-' + optionKey);
    if (recommended) {
        $card.append($('<span>').addClass('pcm-recommended-badge').text('Recommended'));
    }
    $card.append(
        '<div class="d-flex align-items-start gap-2">' +
        '<input type="radio" name="pcm-top-opt" id="pcm-radio-' + optionKey + '" value="' + optionKey + '" class="mt-1 flex-shrink-0" onchange="pcmSelectTop(\'' + optionKey + '\')">' +
        '<label for="pcm-radio-' + optionKey + '" style="cursor:pointer;">' +
        '<div class="fw-semibold small mb-1">' + pcmEsc(title) + '</div>' +
        '<div class="small text-muted">' + pcmEsc(desc) + '</div>' +
        '</label></div>'
    );
    $card.on('click', function(e) {
        if (!$(e.target).closest('input').length) {
            $('#pcm-radio-' + optionKey).trigger('click');
        }
    });
    return $card;
}

/**
 * Mark a top-level option as selected and update the detail panel.
 * @param {string} value  Option key or 'immediate'
 * @returns {void}
 */
function pcmSelectTop(value) {
    $('.pcm-option-card').removeClass('selected');
    var $card = (value === 'immediate') ? $('#pcm-card-immediate') : $('#pcm-card-' + value);
    $card.addClass('selected');

    _pcmOption = value;
    _pcmSubOpt = null;

    if (value === 'immediate') {
        pcmUpdateDetail(null);
        $('#pcm-confirm-btn').prop('hidden', true);
    } else {
        pcmUpdateDetail(_pcmData.Details[value]);
        $('#pcm-confirm-btn').prop('hidden', false);
        pcmSetConfirmLabel(value);
    }
}

/**
 * Select an immediate-downgrade sub-option (DA or DB).
 * @param {string} subOpt  'DA' | 'DB'
 * @param {Event}  e
 * @returns {void}
 */
function pcmSelectSub(subOpt, e) {
    if (e) e.stopPropagation();
    var $parentRadio = $('#pcm-radio-immediate');
    if ($parentRadio.length) { $parentRadio.prop('checked', true); pcmSelectTop('immediate'); }

    $('.pcm-sub-option').removeClass('selected');
    $('#pcm-sub-' + subOpt).addClass('selected');
    $('#pcm-sub-radio-' + subOpt).prop('checked', true);

    _pcmSubOpt = subOpt;
    pcmUpdateDetail(_pcmData.Details['Option' + subOpt]);
    $('#pcm-confirm-btn').prop('hidden', false);
    pcmSetConfirmLabel(subOpt);
}

/**
 * Populate the pricing detail panel for the given option.
 * @param {Object|null} opt
 * @returns {void}
 */
function pcmUpdateDetail(opt) {
    var $panel = $('#pcm-detail');
    if (!opt) { $panel.prop('hidden', true); return; }
    $panel.prop('hidden', false);
    $('#pcm-d-start').text(pcmFmtDate(opt.StartDate));
    $('#pcm-d-end').text(pcmFmtDate(opt.EndDate));
    $('#pcm-d-days').text((opt.TotalDays || _pcmData.Details.NewPlan?.DurationDays || 30) + ' days');
    $('#pcm-d-credit').text(opt.CreditUsed > 0 ? '₹' + opt.CreditUsed.toFixed(2) : 'None');
    $('#pcm-d-base').text('₹' + opt.BaseAmount.toFixed(2));
    $('#pcm-d-taxrate').text(opt.TaxRate || 18);
    $('#pcm-d-tax').text('₹' + opt.TaxAmount.toFixed(2));
    $('#pcm-d-total').text('₹' + opt.TotalAmount.toFixed(2));
}

/**
 * Set the confirm button label for the selected option.
 * @param {string} optKey
 * @returns {void}
 */
function pcmSetConfirmLabel(optKey) {
    var labels = {
        OptionUA: 'Upgrade Now', OptionUB: 'Schedule Upgrade',
        DA: 'Downgrade Now', DB: 'Downgrade Now', OptionDC: 'Schedule Downgrade'
    };
    $('#pcm-confirm-label').text(labels[optKey] || 'Confirm');
}

/**
 * Initiate payment and confirm plan change.
 * @returns {void}
 */
function pcmConfirm() {
    var effectiveOpt = (_pcmOption === 'immediate') ? _pcmSubOpt : _pcmOption;
    if (!effectiveOpt) { showToastNotification('Please select an option.', 'error'); return; }

    var optMap = { OptionUA: 'UA', OptionUB: 'UB', DA: 'DA', DB: 'DB', OptionDC: 'DC' };
    var optionType = optMap[effectiveOpt];
    if (!optionType) { showToastNotification('Please select an option.', 'error'); return; }

    var resolvedOpt = ['DA','DB'].includes(optionType)
        ? _pcmData.Details['Option' + optionType]
        : _pcmData.Details[effectiveOpt];

    var $btn = $('#pcm-confirm-btn').prop('disabled', true);
    pcmShowOverlay('Initiating secure payment…');
    ajaxLoading(0);
    $.ajax({
        url: '/subscription/initiatePayment',
        type: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        contentType: 'application/x-www-form-urlencoded',
        data: { sector_plan_uid: _pcmSectorPlanUID, option_type: optionType },
        dataType: 'json',
        success: function(ord) {
            $btn.prop('disabled', false);
            if (ord.Error) {
                pcmHideOverlay();
                showToastNotification(ord.Message || 'Could not initiate payment. Please try again.', 'error');
                return;
            }

            pcmHideOverlay();

            /* Step 2: Open Razorpay checkout — genuine exception; jQuery cannot replace the Razorpay SDK */
            var rzp = new Razorpay({
                key:         ord.key_id,
                amount:      ord.amount,
                currency:    ord.currency,
                name:        ord.name,
                description: ord.description,
                order_id:    ord.order_id,
                prefill:     ord.prefill || {},
                theme:       { color: '#696cff' },
                handler: function(response) {
                    pcmShowOverlay('Payment received. Processing your plan…');
                    ajaxLoading(0);
                    var body = 'sector_plan_uid='       + _pcmSectorPlanUID +
                        '&option_type='                 + encodeURIComponent(optionType) +
                        '&amount='                      + encodeURIComponent(resolvedOpt?.TotalAmount || 0) +
                        '&tax='                         + encodeURIComponent(resolvedOpt?.TaxAmount || 0) +
                        '&razorpay_order_id='           + encodeURIComponent(response.razorpay_order_id) +
                        '&razorpay_payment_id='         + encodeURIComponent(response.razorpay_payment_id) +
                        '&razorpay_signature='          + encodeURIComponent(response.razorpay_signature);

                    if (['UB','DC'].includes(optionType) && resolvedOpt) {
                        body += '&scheduled_start=' + encodeURIComponent(resolvedOpt.StartDate) +
                                '&scheduled_end='   + encodeURIComponent(resolvedOpt.EndDate);
                    }

                    $.ajax({
                        url: '/subscription/confirmPlanChange',
                        type: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        contentType: 'application/x-www-form-urlencoded',
                        data: body,
                        dataType: 'json',
                        success: function(res) {
                            if (res.Status === 'OK') {
                                bootstrap.Modal.getInstance(document.getElementById('planChangeModal'))?.hide();
                                pcmSuccessOverlay(res.Message || 'Plan changed successfully!');
                                setTimeout(function() { pcmHideOverlay(); location.reload(); }, 2000);
                            } else {
                                pcmHideOverlay();
                                showToastNotification(res.Message || 'Something went wrong. Please try again.', 'error');
                            }
                        },
                        error: function() {
                            pcmHideOverlay();
                            showToastNotification('Plan change confirmation failed. Please contact support if amount was deducted.', 'error');
                        },
                        complete: function() { ajaxLoading(1); }
                    });
                }
            });
            rzp.open();
        },
        error: function() {
            $btn.prop('disabled', false);
            pcmHideOverlay();
            showToastNotification('Request failed. Please check your connection and try again.', 'error');
        },
        complete: function() { ajaxLoading(1); }
    });
}

/* ── Payment overlay helpers ─────────────────────────────────────── */
/**
 * Show the full-screen payment processing overlay.
 * @param {string} msg
 * @returns {void}
 */
function pcmShowOverlay(msg) {
    $('#pcm-pay-msg').text(msg);
    $('#pcm-pay-dots').css('display', 'flex');
    $('#pcm-pay-success-icon').hide();
    $('.pcm-pay-ring-spinner').css('animation-play-state', 'running');
    $('#pcm-pay-overlay').css('display', 'flex');
}

/**
 * Update the overlay message with a brief fade transition.
 * @param {string} msg
 * @returns {void}
 */
function pcmUpdateOverlay(msg) {
    var $el = $('#pcm-pay-msg');
    $el.css('opacity', '0');
    setTimeout(function() { $el.text(msg).css('opacity', '1'); }, 200);
}

/**
 * Transition overlay to the success state.
 * @param {string} msg
 * @returns {void}
 */
function pcmSuccessOverlay(msg) {
    pcmUpdateOverlay(msg);
    $('#pcm-pay-dots').hide();
    $('.pcm-pay-ring-spinner').css('animation-play-state', 'paused');
    $('#pcm-pay-success-icon').show();
}

/**
 * Hide the payment processing overlay.
 * @returns {void}
 */
function pcmHideOverlay() {
    $('#pcm-pay-overlay').hide();
}

/**
 * Show the modal error panel.
 * @param {string} msg
 * @returns {void}
 */
function pcmShowError(msg) {
    $('#pcm-loading').prop('hidden', true);
    $('#pcm-error').prop('hidden', false);
    $('#pcm-error-msg').text(msg);
}

/**
 * Format a YYYY-MM-DD date string using the user's list date format.
 * @param {string|null} d
 * @returns {string}
 */
function pcmFmtDate(d) {
    if (!d) return '—';
    var parts  = String(d).split('-');
    if (parts.length < 3) return d;
    var day    = parseInt(parts[2], 10);
    var mon    = parseInt(parts[1], 10) - 1;
    var yr     = parseInt(parts[0], 10);
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var fmt    = _pcmListDateFormat || 'd M Y';
    return fmt
        .replace('d', String(day).padStart(2, '0'))
        .replace('j', String(day))
        .replace('M', months[mon])
        .replace('m', String(mon + 1).padStart(2, '0'))
        .replace('Y', String(yr))
        .replace('y', String(yr).slice(-2));
}

/**
 * HTML-escape a string for safe inline rendering.
 * @param {string|*} s
 * @returns {string}
 */
function pcmEsc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

</script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
