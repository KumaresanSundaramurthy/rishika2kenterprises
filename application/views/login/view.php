<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php $_homeUrl = rtrim(preg_replace('#/app/?$#', '', rtrim(base_url(), '/')), '/') . '/'; ?>

<?php $this->load->view('login/header'); ?>

<?php if (!empty($TwoStepEnabled) && !empty($this->session->flashdata('danger'))): ?>
<script>/* Runs before body paints ΓÇö prevents Step 1 flash on wrong-password reload */
(function(){try{if(sessionStorage.getItem('lr_step2_user'))document.documentElement.classList.add('lr-step2-active');}catch(_){}}());
</script>
<?php endif; ?>

<div class="lr-root">

    <!-- ΓöÇΓöÇ LEFT: Time-of-Day Adaptive Panel ΓöÇΓöÇ -->
    <div class="lr-brand time-night" id="lrBrand">
        <img id="lrBgImg" class="lr-img-bg" src="" alt="">
        <div class="lr-video-overlay"></div>

        <!-- ΓöÇΓöÇ Branding hero ΓöÇΓöÇ -->
        <div class="lr-brand-hero">
            <!-- Brand row: logo + Home pill anchored together -->
            <div class="lr-brand-top">
                <?php if (!empty($OrgLogo)): ?>
                <img class="lr-brand-logo" src="<?php echo htmlspecialchars($OrgLogo); ?>" alt="<?php echo getSiteConfiguration()->ShortName; ?>">
                <?php endif; ?>
            </div>

            <!-- Headline + subtitle -->
            <h1 class="lr-brand-headline">Welcome<br>back.</h1>
            <p class="lr-brand-sub">Sign in with your account details to pick up right where you left off.</p>

            <!-- Sign In pill button -->
            <button class="lr-brand-signin-btn" type="button" onclick="$('#UserName').focus()">
                Sign In
                <i class="ph ph-arrow-right"></i>
            </button>

            <!-- Bottom footer -->
            <div class="lr-brand-footer">Fast onboarding &nbsp;&middot;&nbsp; Zero setup</div>
        </div>

        <div class="lr-glass-card" id="lrGlassCard">
            <div class="lr-glass-greeting" id="lrGreeting">Good Evening</div>
            <div class="lr-glass-clock" id="lrLiveClock">--:--:-- --</div>
            <div class="lr-glass-status">
                <span class="lr-status-dot"></span>
                System Operational &bull; 99.9% Uptime
            </div>
        </div>
        <div class="lr-agri-scene">
            <svg viewBox="0 0 900 195" preserveAspectRatio="xMidYMax meet" xmlns="http://www.w3.org/2000/svg">
                <!-- Far hills -->
                <path d="M0 195 L0 128 Q150 65 300 108 Q450 150 600 78 Q750 8 900 58 L900 195 Z" fill="#040f06"/>
                <!-- Mid hills -->
                <path d="M0 195 L0 152 Q100 116 220 142 Q340 168 460 132 Q580 96 700 126 Q800 150 900 138 L900 195 Z" fill="#061508"/>
                <!-- Foreground ground -->
                <path d="M0 195 L0 172 Q220 163 450 168 Q660 173 900 165 L900 195 Z" fill="#08200b"/>

                <!-- Wheat stalks ΓÇö LEFT -->
                <g stroke="#13381a" stroke-linecap="round" fill="none">
                    <line x1="42" y1="190" x2="44" y2="163" stroke-width="1.5"/><ellipse cx="44" cy="161" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="44" y1="163" x2="39" y2="168" stroke-width="1"/><line x1="44" y1="163" x2="49" y2="168" stroke-width="1"/>
                    <line x1="44" y1="169" x2="39" y2="174" stroke-width="1"/><line x1="44" y1="169" x2="49" y2="174" stroke-width="1"/>

                    <line x1="72" y1="190" x2="74" y2="157" stroke-width="1.5"/><ellipse cx="74" cy="155" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="74" y1="157" x2="69" y2="162" stroke-width="1"/><line x1="74" y1="157" x2="79" y2="162" stroke-width="1"/>
                    <line x1="74" y1="163" x2="69" y2="168" stroke-width="1"/><line x1="74" y1="163" x2="79" y2="168" stroke-width="1"/>
                    <line x1="74" y1="169" x2="69" y2="174" stroke-width="1"/><line x1="74" y1="169" x2="79" y2="174" stroke-width="1"/>

                    <line x1="100" y1="190" x2="102" y2="161" stroke-width="1.5"/><ellipse cx="102" cy="159" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="102" y1="161" x2="97" y2="166" stroke-width="1"/><line x1="102" y1="161" x2="107" y2="166" stroke-width="1"/>
                    <line x1="102" y1="167" x2="97" y2="172" stroke-width="1"/><line x1="102" y1="167" x2="107" y2="172" stroke-width="1"/>

                    <line x1="128" y1="190" x2="130" y2="166" stroke-width="1.5"/><ellipse cx="130" cy="164" rx="2.5" ry="4" fill="#13381a" stroke="none"/>
                    <line x1="130" y1="166" x2="125" y2="171" stroke-width="1"/><line x1="130" y1="166" x2="135" y2="171" stroke-width="1"/>
                    <line x1="130" y1="172" x2="125" y2="177" stroke-width="1"/><line x1="130" y1="172" x2="135" y2="177" stroke-width="1"/>

                    <line x1="155" y1="190" x2="157" y2="159" stroke-width="1.5"/><ellipse cx="157" cy="157" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="157" y1="159" x2="152" y2="164" stroke-width="1"/><line x1="157" y1="159" x2="162" y2="164" stroke-width="1"/>
                    <line x1="157" y1="165" x2="152" y2="170" stroke-width="1"/><line x1="157" y1="165" x2="162" y2="170" stroke-width="1"/>
                    <line x1="157" y1="171" x2="152" y2="176" stroke-width="1"/><line x1="157" y1="171" x2="162" y2="176" stroke-width="1"/>

                    <line x1="183" y1="190" x2="185" y2="162" stroke-width="1.5"/><ellipse cx="185" cy="160" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="185" y1="162" x2="180" y2="167" stroke-width="1"/><line x1="185" y1="162" x2="190" y2="167" stroke-width="1"/>
                    <line x1="185" y1="168" x2="180" y2="173" stroke-width="1"/><line x1="185" y1="168" x2="190" y2="173" stroke-width="1"/>
                    <line x1="185" y1="174" x2="180" y2="179" stroke-width="1"/><line x1="185" y1="174" x2="190" y2="179" stroke-width="1"/>

                    <line x1="213" y1="190" x2="215" y2="164" stroke-width="1.5"/><ellipse cx="215" cy="162" rx="2.5" ry="4.5" fill="#13381a" stroke="none"/>
                    <line x1="215" y1="164" x2="210" y2="169" stroke-width="1"/><line x1="215" y1="164" x2="220" y2="169" stroke-width="1"/>
                    <line x1="215" y1="170" x2="210" y2="175" stroke-width="1"/><line x1="215" y1="170" x2="220" y2="175" stroke-width="1"/>

                    <line x1="248" y1="190" x2="250" y2="161" stroke-width="1.5"/><ellipse cx="250" cy="159" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="250" y1="161" x2="245" y2="166" stroke-width="1"/><line x1="250" y1="161" x2="255" y2="166" stroke-width="1"/>
                    <line x1="250" y1="167" x2="245" y2="172" stroke-width="1"/><line x1="250" y1="167" x2="255" y2="172" stroke-width="1"/>
                    <line x1="250" y1="173" x2="245" y2="178" stroke-width="1"/><line x1="250" y1="173" x2="255" y2="178" stroke-width="1"/>

                    <line x1="278" y1="190" x2="280" y2="165" stroke-width="1.5"/><ellipse cx="280" cy="163" rx="2.5" ry="4" fill="#13381a" stroke="none"/>
                    <line x1="280" y1="165" x2="275" y2="170" stroke-width="1"/><line x1="280" y1="165" x2="285" y2="170" stroke-width="1"/>
                    <line x1="280" y1="171" x2="275" y2="176" stroke-width="1"/><line x1="280" y1="171" x2="285" y2="176" stroke-width="1"/>

                    <line x1="308" y1="190" x2="310" y2="158" stroke-width="1.5"/><ellipse cx="310" cy="156" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="310" y1="158" x2="305" y2="163" stroke-width="1"/><line x1="310" y1="158" x2="315" y2="163" stroke-width="1"/>
                    <line x1="310" y1="164" x2="305" y2="169" stroke-width="1"/><line x1="310" y1="164" x2="315" y2="169" stroke-width="1"/>
                    <line x1="310" y1="170" x2="305" y2="175" stroke-width="1"/><line x1="310" y1="170" x2="315" y2="175" stroke-width="1"/>
                </g>

                <!-- Windmill (center x=450) -->
                <polygon points="438,193 462,193 455,108 445,108" fill="#071208" stroke="#13381a" stroke-width="0.5"/>
                <rect x="436" y="108" width="28" height="5" rx="2" fill="#0d2010"/>
                <circle cx="450" cy="110" r="5" fill="#1a4520"/>
                <g fill="#1a4520" opacity="0.88">
                    <rect x="447" y="74" width="6" height="34" rx="3"/>
                    <rect x="450" y="107" width="34" height="6" rx="3"/>
                    <rect x="447" y="110" width="6" height="34" rx="3"/>
                    <rect x="416" y="107" width="34" height="6" rx="3"/>
                    <animateTransform attributeName="transform" type="rotate"
                        from="0 450 110" to="360 450 110" dur="7s" repeatCount="indefinite"/>
                </g>

                <!-- Wheat stalks ΓÇö RIGHT -->
                <g stroke="#13381a" stroke-linecap="round" fill="none">
                    <line x1="590" y1="190" x2="592" y2="164" stroke-width="1.5"/><ellipse cx="592" cy="162" rx="2.5" ry="4" fill="#13381a" stroke="none"/>
                    <line x1="592" y1="164" x2="587" y2="169" stroke-width="1"/><line x1="592" y1="164" x2="597" y2="169" stroke-width="1"/>
                    <line x1="592" y1="170" x2="587" y2="175" stroke-width="1"/><line x1="592" y1="170" x2="597" y2="175" stroke-width="1"/>

                    <line x1="620" y1="190" x2="622" y2="159" stroke-width="1.5"/><ellipse cx="622" cy="157" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="622" y1="159" x2="617" y2="164" stroke-width="1"/><line x1="622" y1="159" x2="627" y2="164" stroke-width="1"/>
                    <line x1="622" y1="165" x2="617" y2="170" stroke-width="1"/><line x1="622" y1="165" x2="627" y2="170" stroke-width="1"/>
                    <line x1="622" y1="171" x2="617" y2="176" stroke-width="1"/><line x1="622" y1="171" x2="627" y2="176" stroke-width="1"/>

                    <line x1="648" y1="190" x2="650" y2="162" stroke-width="1.5"/><ellipse cx="650" cy="160" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="650" y1="162" x2="645" y2="167" stroke-width="1"/><line x1="650" y1="162" x2="655" y2="167" stroke-width="1"/>
                    <line x1="650" y1="168" x2="645" y2="173" stroke-width="1"/><line x1="650" y1="168" x2="655" y2="173" stroke-width="1"/>
                    <line x1="650" y1="174" x2="645" y2="179" stroke-width="1"/><line x1="650" y1="174" x2="655" y2="179" stroke-width="1"/>

                    <line x1="676" y1="190" x2="678" y2="165" stroke-width="1.5"/><ellipse cx="678" cy="163" rx="2.5" ry="4.5" fill="#13381a" stroke="none"/>
                    <line x1="678" y1="165" x2="673" y2="170" stroke-width="1"/><line x1="678" y1="165" x2="683" y2="170" stroke-width="1"/>
                    <line x1="678" y1="171" x2="673" y2="176" stroke-width="1"/><line x1="678" y1="171" x2="683" y2="176" stroke-width="1"/>

                    <line x1="706" y1="190" x2="708" y2="161" stroke-width="1.5"/><ellipse cx="708" cy="159" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="708" y1="161" x2="703" y2="166" stroke-width="1"/><line x1="708" y1="161" x2="713" y2="166" stroke-width="1"/>
                    <line x1="708" y1="167" x2="703" y2="172" stroke-width="1"/><line x1="708" y1="167" x2="713" y2="172" stroke-width="1"/>
                    <line x1="708" y1="173" x2="703" y2="178" stroke-width="1"/><line x1="708" y1="173" x2="713" y2="178" stroke-width="1"/>

                    <line x1="734" y1="190" x2="736" y2="163" stroke-width="1.5"/><ellipse cx="736" cy="161" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="736" y1="163" x2="731" y2="168" stroke-width="1"/><line x1="736" y1="163" x2="741" y2="168" stroke-width="1"/>
                    <line x1="736" y1="169" x2="731" y2="174" stroke-width="1"/><line x1="736" y1="169" x2="741" y2="174" stroke-width="1"/>
                    <line x1="736" y1="175" x2="731" y2="180" stroke-width="1"/><line x1="736" y1="175" x2="741" y2="180" stroke-width="1"/>

                    <line x1="762" y1="190" x2="764" y2="158" stroke-width="1.5"/><ellipse cx="764" cy="156" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="764" y1="158" x2="759" y2="163" stroke-width="1"/><line x1="764" y1="158" x2="769" y2="163" stroke-width="1"/>
                    <line x1="764" y1="164" x2="759" y2="169" stroke-width="1"/><line x1="764" y1="164" x2="769" y2="169" stroke-width="1"/>
                    <line x1="764" y1="170" x2="759" y2="175" stroke-width="1"/><line x1="764" y1="170" x2="769" y2="175" stroke-width="1"/>

                    <line x1="790" y1="190" x2="792" y2="166" stroke-width="1.5"/><ellipse cx="792" cy="164" rx="2.5" ry="4" fill="#13381a" stroke="none"/>
                    <line x1="792" y1="166" x2="787" y2="171" stroke-width="1"/><line x1="792" y1="166" x2="797" y2="171" stroke-width="1"/>
                    <line x1="792" y1="172" x2="787" y2="177" stroke-width="1"/><line x1="792" y1="172" x2="797" y2="177" stroke-width="1"/>

                    <line x1="820" y1="190" x2="822" y2="161" stroke-width="1.5"/><ellipse cx="822" cy="159" rx="3" ry="5" fill="#13381a" stroke="none"/>
                    <line x1="822" y1="161" x2="817" y2="166" stroke-width="1"/><line x1="822" y1="161" x2="827" y2="166" stroke-width="1"/>
                    <line x1="822" y1="167" x2="817" y2="172" stroke-width="1"/><line x1="822" y1="167" x2="827" y2="172" stroke-width="1"/>
                    <line x1="822" y1="173" x2="817" y2="178" stroke-width="1"/><line x1="822" y1="173" x2="827" y2="178" stroke-width="1"/>

                    <line x1="850" y1="190" x2="852" y2="164" stroke-width="1.5"/><ellipse cx="852" cy="162" rx="2.5" ry="4.5" fill="#13381a" stroke="none"/>
                    <line x1="852" y1="164" x2="847" y2="169" stroke-width="1"/><line x1="852" y1="164" x2="857" y2="169" stroke-width="1"/>
                    <line x1="852" y1="170" x2="847" y2="175" stroke-width="1"/><line x1="852" y1="170" x2="857" y2="175" stroke-width="1"/>
                </g>
            </svg>
        </div>

    </div>

    <!-- ΓöÇΓöÇ RIGHT: Form Panel ΓöÇΓöÇ -->
    <div class="lr-form-panel">

        <!-- Language switcher pill -->
        <div class="lr-lang-switch" id="lrLangSwitch">
            <button class="lr-lang-trigger" id="lrLangTrigger" type="button" aria-label="Switch language">
                <span id="lrLangLabel">En</span>
                <i class="ph ph-caret-down lr-lang-chevron"></i>
            </button>
            <div class="lr-lang-dropdown" id="lrLangDropdown">
                <button class="lr-lang-opt lr-lang-active" data-lang="en" type="button">&#127760; English</button>
                <button class="lr-lang-opt" data-lang="ta" type="button">&#127760; Tamil (α«ñ)</button>
            </div>
        </div>

        <div class="lr-form-card">

            <!-- Mobile-only logo -->
            <div class="lr-mobile-logo">
                <?php if (!empty($OrgLogo)): ?>
                <img src="<?php echo htmlspecialchars($OrgLogo); ?>" alt="logo">
                <?php endif; ?>
                <h2><span>RISHIKA 2K</span> ENTERPRISES</h2>
            </div>

            <?php if (!empty($TwoStepEnabled)): ?>
            <!-- ΓöÇΓöÇ TWO-STEP FLOW ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ -->

            <!-- Step 1: Username -->
            <div id="lrStep1Panel">
                <div class="lr-form-head">
                    <div class="lr-head-row">
                        <?php if (!empty($OrgLogo)): ?>
                        <a href="<?php echo $_homeUrl; ?>" class="lr-head-logo-link" title="Back to homepage">
                            <img class="lr-form-head-logo" src="<?php echo htmlspecialchars($OrgLogo); ?>" alt="<?php echo getSiteConfiguration()->ShortName; ?>">
                        </a>
                        <?php endif; ?>
                        <h3>Sign in</h3>
                        <a href="<?php echo $_homeUrl; ?>" class="lr-card-home" title="Back to homepage">
                            <i class="ph ph-arrow-left"></i><span>Home</span>
                        </a>
                    </div>
                    <p>Enter your credentials to continue</p>
                </div>

                <div id="lrStep1Error" class="lr-alerts" style="display:none;">
                    <div class="alert alert-danger">
                        <button type="button" class="lr-alert-close" aria-label="Dismiss"></button>
                        <span id="lrStep1ErrorMsg"></span>
                        <div id="lrStep1ErrorSub" class="lr-error-sub"></div>
                        <div id="lrResendWrap" class="lr-resend-wrap">
                            <span class="lr-resend-hint">Didn't receive it?</span>
                            <button type="button" id="lrResendBtn" class="lr-resend-btn">Resend Email</button>
                        </div>
                        <div id="lrRenewWrap">
                            <a id="lrRenewBtn" href="#" class="lr-renew-btn">
                                <i class="ph ph-arrows-clockwise"></i> Renew Subscription
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lr-field">
                    <label for="UserName">Username (or) Email</label>
                    <div class="lr-input-wrap">
                        <input type="text" id="UserName" name="UserName" placeholder="Enter your username"
                               autocomplete="off" />
                        <i class="ph ph-user lr-input-icon"></i>
                    </div>
                </div>

                <button type="button" class="lr-btn" id="lrContinueBtn">
                    <span>
                        <i class="ph ph-arrow-circle-right"></i>
                        Continue
                    </span>
                </button>

                <!-- Social sign-in -->
                <div class="lr-social-divider"><span>or continue with</span></div>
                <div class="lr-social-btns">
                    <a href="<?= rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/auth/google' ?>" class="lr-social-btn lr-social-google">
                        <svg class="lr-social-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Continue with Google
                    </a>
                </div>
            </div>

            <!-- Step 2: OTP / Password (hidden until step 1 succeeds) -->
            <div id="lrStep2Panel">

                <div id="lrStep2AlertWrap" class="lr-alerts">
                    <?php $this->load->view('login/alerts'); ?>
                </div>

                <!-- Confirmed-user card -->
                <div class="lr-user-card" id="lrUserCard">
                    <div class="lr-user-avatar">
                        <i class="ph ph-user-circle"></i>
                    </div>
                    <div class="lr-user-info">
                        <div class="lr-user-name" id="lrWelcomeName"></div>
                        <a href="javascript:void(0);" class="lr-not-you" id="lrNotYou">Not you?</a>
                    </div>
                </div>

                <!-- Tab switcher -->
                <div class="lr-step2-tabs" id="lrStep2Tabs">
                    <button type="button" class="lr-step2-tab lr-step2-tab--active" id="tabOtp" data-panel="lrOtpPanel">
                        <i class="ph ph-envelope"></i> Sign in with OTP
                    </button>
                    <button type="button" class="lr-step2-tab" id="tabPw" data-panel="lrPwPanel">
                        <i class="ph ph-lock-simple"></i> Password
                    </button>
                </div>

                <!-- Hidden loginToken (kept in JS; this is a convenience ref) -->
                <input type="hidden" id="step2LoginToken" value="">

                <!-- OTP Panel -->
                <div id="lrOtpPanel">
                    <div id="lrOtpSendWrap">
                        <p class="lr-otp-desc">We'll send a 6-digit OTP to your registered email address. Valid for 5&nbsp;minutes.</p>
                        <button type="button" class="lr-btn" id="lrSendOtpBtn">
                            <span><i class="ph ph-paper-plane-tilt"></i> Send OTP</span>
                        </button>
                    </div>
                    <div id="lrOtpVerifyWrap" style="display:none;">
                        <p class="lr-otp-desc lr-otp-desc--sent">OTP sent! Check your registered email.</p>
                        <div class="lr-field">
                            <label for="OtpInput">Enter OTP</label>
                            <div class="lr-input-wrap">
                                <input type="text" id="OtpInput" placeholder="6-digit code"
                                       maxlength="6" inputmode="numeric" autocomplete="one-time-code" />
                                <i class="ph ph-key lr-input-icon"></i>
                            </div>
                        </div>
                        <div id="lrOtpError" class="lr-alerts" style="display:none;">
                            <div class="alert alert-danger"><span id="lrOtpErrorMsg"></span></div>
                        </div>
                        <div class="lr-otp-footer">
                            <span id="lrOtpCountdown" class="lr-otp-countdown"></span>
                            <button type="button" class="lr-link-btn" id="lrResendOtpBtn" disabled>Resend OTP</button>
                        </div>
                        <button type="button" class="lr-btn" id="lrVerifyOtpBtn">
                            <span><i class="ph ph-check-circle"></i> Verify OTP</span>
                        </button>
                    </div>
                </div>

                <!-- Password Panel -->
                <div id="lrPwPanel" style="display:none;">
                    <?php $FormAttribute2 = array('id' => 'doLoginForm', 'name' => 'doLoginForm', 'autocomplete' => 'on');
                    echo form_open('login/doLoginForm', $FormAttribute2); ?>

                    <input type="hidden" id="step2UserName" name="UserName" value="">

                    <div class="lr-field">
                        <label for="UserPassword">Password</label>
                        <div class="lr-input-wrap">
                            <input type="password" id="UserPassword" name="UserPassword"
                                   placeholder="Enter your password" autocomplete="current-password" required />
                            <button type="button" class="lr-pw-toggle" id="pwToggle" aria-label="Toggle password visibility">
                                <i class="ph ph-eye-slash" id="pwIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="lr-bottom-row lr-bottom-row--spread">
                        <label class="lr-remember" for="RememberMe">
                            <input type="checkbox" id="RememberMe" name="RememberMe" value="1" />
                            <span>Remember me</span>
                        </label>
                        <a href="<?= site_url('forgot-password') ?>" class="lr-forgot">Forgot password?</a>
                    </div>

                    <button type="submit" class="lr-btn" id="lrSubmit">
                        <span>
                            <i class="ph ph-sign-in"></i>
                            Sign In
                        </span>
                    </button>

                    <?php echo form_close(); ?>
                </div>

            </div>

            <?php else: ?>
            <!-- ΓöÇΓöÇ SINGLE-STEP FLOW (default) ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ -->

            <div class="lr-form-head">
                <div class="lr-head-row">
                    <?php if (!empty($OrgLogo)): ?>
                    <a href="<?php echo $_homeUrl; ?>" class="lr-head-logo-link" title="Back to homepage">
                        <img class="lr-form-head-logo" src="<?php echo htmlspecialchars($OrgLogo); ?>" alt="<?php echo getSiteConfiguration()->ShortName; ?>">
                    </a>
                    <?php endif; ?>
                    <h3>Sign in</h3>
                    <a href="<?php echo $_homeUrl; ?>" class="lr-card-home" title="Back to homepage">
                        <i class="ph ph-arrow-left"></i><span>Home</span>
                    </a>
                </div>
                <p>Enter your credentials to continue</p>
            </div>

            <?php $FormAttribute = array('id' => 'doLoginForm', 'name' => 'doLoginForm', 'autocomplete' => 'on');
            echo form_open('login/doLoginForm', $FormAttribute); ?>

            <div class="lr-alerts">
                <?php $this->load->view('login/alerts'); ?>
            </div>

            <div class="lr-field">
                <label for="UserName">Username or Email</label>
                <div class="lr-input-wrap">
                    <input type="text" id="UserName" name="UserName" placeholder="Enter your username" autocomplete="off" required />
                    <i class="ph ph-user lr-input-icon"></i>
                </div>
            </div>

            <div class="lr-field">
                <label for="UserPassword">Password</label>
                <div class="lr-input-wrap">
                    <input type="password" id="UserPassword" name="UserPassword" placeholder="Enter your password" autocomplete="current-password" required />
                    <button type="button" class="lr-pw-toggle" id="pwToggle" aria-label="Toggle password visibility">
                        <i class="ph ph-eye-slash" id="pwIcon"></i>
                    </button>
                </div>
            </div>

            <div class="lr-bottom-row lr-bottom-row--spread">
                <label class="lr-remember" for="RememberMe">
                    <input type="checkbox" id="RememberMe" name="RememberMe" value="1" />
                    <span>Remember me</span>
                </label>
                <a href="<?= site_url('forgot-password') ?>" class="lr-forgot">Forgot password?</a>
            </div>

            <button type="submit" class="lr-btn" id="lrSubmit">
                <span>
                    <i class="ph ph-sign-in"></i>
                    Sign In
                </span>
            </button>

            <?php echo form_close(); ?>

            <!-- Social sign-in -->
            <div class="lr-social-divider">
                <span>or continue with</span>
            </div>

            <div class="lr-social-btns">
                <a href="<?= rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/auth/google' ?>" class="lr-social-btn lr-social-google">
                    <svg class="lr-social-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Continue with Google
                </a>
            </div>

            <?php endif; ?>

            <p class="lr-footer-note lr-signup-note">
                New here? <a href="<?= site_url('signup') ?>">Create your account</a>
            </p>

            <p class="lr-footer-note">&copy; <?php echo date('Y'); ?> <span><?php echo getSiteConfiguration()->ShortName; ?></span>. All rights reserved.</p>

            <div class="lr-trust-row">
                <span class="lr-trust-badge"><i class="ph ph-shield-check"></i> SSL Secured</span>
                <span class="lr-trust-badge"><i class="ph ph-lock-key"></i> Data Encrypted</span>
                <span class="lr-trust-badge"><i class="ph ph-cloud-check"></i> Always Backed Up</span>
            </div>
        </div>

    </div>

</div>


<?php $this->load->view('login/footer'); ?>

<script>
(function ($) {
    var twoStep      = <?php echo !empty($TwoStepEnabled) ? 'true' : 'false'; ?>;
    var _servicesUrl = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';

    /* Hide template customizer */
    $(function () {
        $('#template-customizer').addClass('d-none');
    });

    /* ΓöÇΓöÇ Shared: password toggle ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
     * @returns {void}
     */
    function initPwToggle() {
        var $pwToggle = $('#pwToggle');
        var $pwInput  = $('#UserPassword');
        var $pwIcon   = $('#pwIcon');
        if (!$pwToggle.length) return;
        $pwToggle.on('click', function () {
            if ($pwInput.attr('type') === 'password') {
                $pwInput.attr('type', 'text');
                $pwIcon.attr('class', 'ph ph-eye');
            } else {
                $pwInput.attr('type', 'password');
                $pwIcon.attr('class', 'ph ph-eye-slash');
            }
        });
    }

    /* ΓöÇΓöÇ Shared: ripple effect
     * @param {jQuery} $btn
     * @returns {void}
     */
    function addRipple($btn) {
        if (!$btn || !$btn.length) return;
        $btn.on('click', function (e) {
            var d    = Math.max($btn[0].clientWidth, $btn[0].clientHeight);
            var rect = $btn[0].getBoundingClientRect();
            var $r   = $('<span>').addClass('lr-ripple').css({
                width : d + 'px',
                height: d + 'px',
                left  : (e.clientX - rect.left - d / 2) + 'px',
                top   : (e.clientY - rect.top  - d / 2) + 'px'
            });
            $btn.append($r);
            setTimeout(function () { $r.remove(); }, 700);
        });
    }

    /* ΓöÇΓöÇ Shared: spinner HTML ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */
    var _spinnerHtml =
        '<span>' +
            '<svg class="lr-spin-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">' +
                '<path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>' +
            '</svg>' +
            '{label}' +
        '</span>';

    /* @param {jQuery|Element} btn  @param {string} label  @returns {void} */
    function spinBtn(btn, label) {
        $(btn).prop('disabled', true)
              .html(_spinnerHtml.replace('{label}', label))
              .addClass('lr-btn--loading');
    }

    /* @param {jQuery|Element} btn  @param {string} iconClass  @param {string} label  @returns {void} */
    function resetBtn(btn, iconClass, label) {
        $(btn).prop('disabled', false)
              .html('<span><i class="' + iconClass + '"></i> ' + label + '</span>')
              .removeClass('lr-btn--loading');
    }

    /* ΓöÇΓöÇ Shared: disable/enable social buttons and signup link
     * @param {boolean} disabled
     * @returns {void}
     */
    function setSocialDisabled(disabled) {
        var props = {'pointer-events': disabled ? 'none' : '', 'opacity': disabled ? '0.4' : ''};
        $('.lr-social-btn').css(props);
        $('.lr-gacct-card, .lr-gacct-continue').css(props);
        $('.lr-signup-note a').css(props);
        $('.lr-forgot').css(props);
        $('.lr-step2-tab').css(props);
        $('#lrNotYou').css(props);
        $('#lrResendOtpBtn').css(props);
    }

    if (twoStep) {
        // ΓöÇΓöÇ TWO-STEP FLOW ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ

        var $csrfInput = $('#doLoginForm input[name^="csrf"]');
        if (!$csrfInput.length) $csrfInput = $('#lrStep1Panel input[name^="csrf"]');
        var csrfName   = $csrfInput.length ? $csrfInput.attr('name') : '';
        var csrfVal    = $csrfInput.length ? $csrfInput.val()        : '';

        var $step1Panel    = $('#lrStep1Panel');
        var $step2Panel    = $('#lrStep2Panel');
        var $continueBtn   = $('#lrContinueBtn');
        var $step1Error    = $('#lrStep1Error');
        var $welcomeName   = $('#lrWelcomeName');
        var $step2Name     = $('#step2UserName');
        var $notYouLink    = $('#lrNotYou');
        var $submitBtn     = $('#lrSubmit');
        var $loginForm     = $('#doLoginForm');
        var $unameInput    = $('#UserName');
        var $resendWrap    = $('#lrResendWrap');
        var $resendBtn     = $('#lrResendBtn');
        var $step1ErrorMsg = $('#lrStep1ErrorMsg');
        var $step1ErrorSub = $('#lrStep1ErrorSub');

        var _loginToken        = '';
        var _otpCountdownTimer = null;

        /* ΓöÇΓöÇ Toast
         * @param {string} msg  @param {boolean} isError  @returns {void}
         */
        var _lrToastTimer = null;
        function lrToast(msg, isError) {
            var $toast = $('#lrToast');
            if (!$toast.length) {
                $toast = $('<div>').attr('id', 'lrToast').addClass('lr-toast');
                $('body').append($toast);
            }
            clearTimeout(_lrToastTimer);
            $toast.text(msg).attr('class', 'lr-toast' + (isError ? ' lr-toast--error' : ''));
            requestAnimationFrame(function () {
                requestAnimationFrame(function () { $toast.addClass('lr-toast--show'); });
            });
            _lrToastTimer = setTimeout(function () {
                $toast.removeClass('lr-toast--show');
            }, 4000);
        }

        /* ΓöÇΓöÇ Resend verification ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */
        var _pendingOrgEmail = '';

        /* @param {boolean} disabled  @returns {void} */
        function setStep1FormDisabled(disabled) {
            $unameInput.prop('disabled', disabled).css('opacity', disabled ? '0.5' : '');
            $continueBtn.prop('disabled', disabled).css({'opacity': disabled ? '0.6' : '', 'cursor': disabled ? 'not-allowed' : ''});
            setSocialDisabled(disabled);
            $resendBtn.prop('disabled', disabled);
        }

        /* @returns {void} */
        function doResendVerification() {
            if (!_pendingOrgEmail) return;
            setStep1FormDisabled(true);
            $resendBtn.text('SendingΓÇª');
            var emailToSend = _pendingOrgEmail;
            $.ajax({
                url        : _servicesUrl + 'api/auth/email/resend-verification',
                method     : 'POST',
                contentType: 'application/json',
                data       : JSON.stringify({ identifier: emailToSend }),
                dataType   : 'json'
            }).done(function () {
                _pendingOrgEmail = '';
                setStep1FormDisabled(false);
                clearStep1Error();
                lrToast('Verification email sent! Please check your inbox.', false);
            }).fail(function (xhr) {
                setStep1FormDisabled(false);
                $resendBtn.text('Resend Email');
                var err = xhr.responseJSON;
                var msg = err && err.message ? (Array.isArray(err.message) ? err.message.join(', ') : err.message) : 'Network error. Please try again.';
                lrToast(msg, true);
            });
        }

        $resendBtn.on('click', doResendVerification);

        /* ΓöÇΓöÇ Initialise from OAuth redirect (Google / Facebook) ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */
        <?php
            /* Flash data = CI3 OAuth; ?error= query param = NestJS OAuth failure */
            $oauthFlashMsg   = $this->session->flashdata('danger') ?: trim($this->input->get('error') ?? '');
            $oauthOrgEmail   = $this->session->flashdata('unverified_org_email');
        ?>
        <?php if (!empty($oauthFlashMsg) && !empty($oauthOrgEmail)): ?>
        _pendingOrgEmail = <?php echo json_encode($oauthOrgEmail); ?>;
        showStep1Error(
            <?php echo json_encode($oauthFlashMsg); ?>,
            true,
            'Verification link sent to: ' + <?php echo json_encode($oauthOrgEmail); ?>
        );
        <?php elseif (!empty($oauthFlashMsg)): ?>
        showStep1Error(<?php echo json_encode($oauthFlashMsg); ?>, false);
        <?php endif; ?>

        /* Clear error when user edits the identifier */
        $unameInput.on('input', function () {
            if (_pendingOrgEmail) {
                _pendingOrgEmail = '';
                clearStep1Error();
            }
        });

        /* @param {string} msg  @param {boolean} showResend  @param {string} [subMsg]  @returns {void} */
        function showStep1Error(msg, showResend, subMsg) {
            $step1ErrorMsg.text(msg);
            if (subMsg) {
                $step1ErrorSub.text(subMsg).show();
            } else {
                $step1ErrorSub.text('').hide();
            }
            $step1Error.show();
            $resendWrap.css('display', showResend ? 'flex' : 'none');
            if (showResend) $resendBtn.prop('disabled', false).text('Resend Email');
        }

        /* @returns {void} */
        function clearStep1Error() {
            $step1Error.hide();
            $resendWrap.hide();
            $step1ErrorSub.text('').hide();
            $('#lrRenewWrap').hide();
            _pendingOrgEmail = '';
        }

        /**
         * Render avatar into $el ΓÇö img with letter-badge fallback on error.
         * @param {jQuery} $el
         * @param {string} letter    ΓÇö single character from NestJS avatarLetter
         * @param {string} imageUrl  ΓÇö may be empty/null
         * @returns {void}
         */
        function setAvatar($el, letter, imageUrl) {
            var $letter = $('<span>').addClass('lr-user-letter').text(letter || '?');
            if (imageUrl) {
                var $img = $('<img>').attr('alt', '').addClass('lr-avatar-img');
                $img.on('error', function () { $el.html($letter); });
                $img.attr('src', imageUrl);
                $el.html($img);
            } else {
                $el.html($letter);
            }
        }

        /* ΓöÇΓöÇ Step 2 tab switching ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */

        /**
         * Switches the visible Step 2 tab panel.
         * @param {string} tabId - 'tabOtp' or 'tabPw'
         * @returns {void}
         */
        function switchStep2Tab(tabId) {
            $('.lr-step2-tab').each(function () {
                var $tab = $(this);
                var panelId = $tab.data('panel');
                if ($tab.attr('id') === tabId) {
                    $tab.addClass('lr-step2-tab--active');
                    $('#' + panelId).show();
                } else {
                    $tab.removeClass('lr-step2-tab--active');
                    $('#' + panelId).hide();
                }
            });
        }

        $('.lr-step2-tab').on('click', function () {
            switchStep2Tab($(this).attr('id'));
        });

        /* ΓöÇΓöÇ OTP send / verify / countdown ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */

        /**
         * Starts the 60-second resend cooldown countdown.
         * @returns {void}
         */
        function startOtpCountdown() {
            var secs = 60;
            var $countdown = $('#lrOtpCountdown');
            var $resendOtp = $('#lrResendOtpBtn');
            $resendOtp.prop('disabled', true);
            clearInterval(_otpCountdownTimer);
            $countdown.text('Resend in ' + secs + 's');
            _otpCountdownTimer = setInterval(function () {
                secs--;
                if (secs <= 0) {
                    clearInterval(_otpCountdownTimer);
                    $countdown.text('');
                    $resendOtp.prop('disabled', false);
                } else {
                    $countdown.text('Resend in ' + secs + 's');
                }
            }, 1000);
        }

        /**
         * Shows an inline error in the OTP panel.
         * @param {string} msg
         * @returns {void}
         */
        function showOtpError(msg) {
            $('#lrOtpErrorMsg').text(msg);
            $('#lrOtpError').show();
        }

        /**
         * Calls CI3 login/send-otp proxy; on success shows the entry section and starts countdown.
         * @returns {void}
         */
        function doSendOtp() {
            if (!_loginToken) { lrToast('Session expired. Please start over.', true); return; }
            spinBtn($('#lrSendOtpBtn'), 'Sending...');
            setSocialDisabled(true);
            var data = { loginToken: _loginToken };
            if (csrfName) data[csrfName] = csrfVal;
            $.ajax({
                url     : '/login/send-otp',
                method  : 'POST',
                data    : data,
                dataType: 'json'
            }).done(function () {
                resetBtn($('#lrSendOtpBtn'), 'ph ph-paper-plane-tilt', 'Send OTP');
                setSocialDisabled(false);
                $('#lrOtpSendWrap').hide();
                $('#lrOtpVerifyWrap').show();
                startOtpCountdown();
                setTimeout(function () { $('#OtpInput').trigger('focus'); }, 100);
            }).fail(function (xhr) {
                resetBtn($('#lrSendOtpBtn'), 'ph ph-paper-plane-tilt', 'Send OTP');
                setSocialDisabled(false);
                var err = xhr.responseJSON;
                var msg = err && err.message ? (Array.isArray(err.message) ? err.message.join(', ') : err.message) : 'Failed to send OTP. Please try again.';
                lrToast(msg, true);
            });
        }

        /**
         * Calls CI3 login/send-otp to resend an OTP after the cooldown expires.
         * @returns {void}
         */
        function doResendOtp() {
            if (!_loginToken) return;
            var $btn = $('#lrResendOtpBtn');
            $btn.prop('disabled', true).text('Sending...');
            setSocialDisabled(true);
            var data = { loginToken: _loginToken };
            if (csrfName) data[csrfName] = csrfVal;
            $.ajax({
                url     : '/login/send-otp',
                method  : 'POST',
                data    : data,
                dataType: 'json'
            }).done(function () {
                $btn.text('Resend OTP');
                setSocialDisabled(false);
                $('#lrOtpError').hide();
                startOtpCountdown();
                lrToast('OTP resent to your email.', false);
            }).fail(function (xhr) {
                $btn.prop('disabled', false).text('Resend OTP');
                setSocialDisabled(false);
                var err = xhr.responseJSON;
                var msg = err && err.message ? (Array.isArray(err.message) ? err.message.join(', ') : err.message) : 'Failed to send OTP.';
                lrToast(msg, true);
            });
        }

        /**
         * Calls CI3 login/do-otp-login; on success sets cookies (via CI3) and redirects.
         * @returns {void}
         */
        function doVerifyOtp() {
            var otp = $('#OtpInput').val().trim();
            if (!otp || otp.length !== 6 || !/^\d{6}$/.test(otp)) {
                showOtpError('Please enter the 6-digit OTP.');
                return;
            }
            if (!_loginToken) { showOtpError('Session expired. Please start over.'); return; }
            spinBtn($('#lrVerifyOtpBtn'), 'Verifying...');
            setSocialDisabled(true);
            $('#lrOtpError').hide();
            var data = { loginToken: _loginToken, otp: otp };
            if (csrfName) data[csrfName] = csrfVal;
            $.ajax({
                url     : '/login/do-otp-login',
                method  : 'POST',
                data    : data,
                dataType: 'json'
            }).done(function (resp) {
                if (resp.ok) {
                    /* Keep disabled until redirect completes */
                    spinBtn($('#lrVerifyOtpBtn'), 'Signing in...');
                    window.location.href = resp.redirectUrl || '/dashboard';
                } else {
                    resetBtn($('#lrVerifyOtpBtn'), 'ph ph-check-circle', 'Verify OTP');
                    setSocialDisabled(false);
                    showOtpError(resp.message || 'Verification failed. Please try again.');
                }
            }).fail(function (xhr) {
                resetBtn($('#lrVerifyOtpBtn'), 'ph ph-check-circle', 'Verify OTP');
                setSocialDisabled(false);
                var err = xhr.responseJSON;
                var msg = err && err.message ? (Array.isArray(err.message) ? err.message.join(', ') : err.message) : 'Verification failed. Please try again.';
                showOtpError(msg);
            });
        }

        $('#lrSendOtpBtn').on('click', doSendOtp);
        $('#lrResendOtpBtn').on('click', doResendOtp);
        $('#lrVerifyOtpBtn').on('click', doVerifyOtp);
        $('#OtpInput').on('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); doVerifyOtp(); }
        });

        /* @param {string} displayName  @param {string} username  @param {string} imageUrl  @param {string} avatarLetter  @param {string} loginToken  @returns {void} */
        function goToStep2(displayName, username, imageUrl, avatarLetter, loginToken) {
            _loginToken = loginToken || '';
            $welcomeName.text(displayName);
            $step2Name.val(username);
            $('#step2LoginToken').val(_loginToken);

            /* Persist so wrong-password page reload can restore step 2 */
            try {
                sessionStorage.setItem('lr_step2_user', username);
                sessionStorage.setItem('lr_step2_name', displayName);
                sessionStorage.setItem('lr_step2_image', imageUrl || '');
                sessionStorage.setItem('lr_step2_letter', avatarLetter || '');
            } catch (_) {}

            var $avatar = $('#lrUserCard .lr-user-avatar');
            if ($avatar.length) {
                setAvatar($avatar, avatarLetter || displayName.charAt(0).toUpperCase(), imageUrl);
            }

            /* Reset OTP panel to initial state each time step 2 opens */
            clearInterval(_otpCountdownTimer);
            $('#lrOtpSendWrap').show();
            $('#lrOtpVerifyWrap').hide();
            $('#OtpInput').val('');
            $('#lrOtpError').hide();
            switchStep2Tab('tabPw');

            $step1Panel.css('animation', 'none').hide();
            $step2Panel.css('animation', '').show();
            setTimeout(function () { $('#UserPassword').trigger('focus'); }, 150);
        }

        /* @returns {void} */
        function goToStep1() {
            $.post('/login/clear-pending');
            try { sessionStorage.removeItem('lr_step2_user'); sessionStorage.removeItem('lr_step2_name'); sessionStorage.removeItem('lr_step2_image'); sessionStorage.removeItem('lr_step2_letter'); } catch (_) {}
            clearInterval(_otpCountdownTimer);
            _loginToken = '';
            $step2Panel.hide();
            $step1Panel.show();
            clearStep1Error();
            $unameInput.trigger('focus');
        }

        /* @returns {void} */
        function doValidate() {
            var username = $unameInput.val().trim();
            if (!username) { showStep1Error('Please enter your username or email.', false); return; }
            $unameInput.trigger('blur');
            clearStep1Error();
            spinBtn($continueBtn, 'Checking...');
            setSocialDisabled(true);

            // Services API: { identifier } in; { username, displayName, imageUrl } back on success,
            // HTTP 4xx { message, needsEmailVerification, orgEmail } on a refused account
            $.ajax({
                url        : _servicesUrl + 'api/auth/login/identify',
                method     : 'POST',
                contentType: 'application/json',
                data       : JSON.stringify({ identifier: username }),
                dataType   : 'json'
            }).done(function (resp) {
                resetBtn($continueBtn, 'ph ph-arrow-circle-right', 'Continue');
                setSocialDisabled(false);
                goToStep2(resp.displayName || resp.username, resp.username || username, resp.imageUrl || '', resp.avatarLetter || '', resp.loginToken || '');
            }).fail(function (xhr) {
                resetBtn($continueBtn, 'ph ph-arrow-circle-right', 'Continue');
                setSocialDisabled(false);
                var err = xhr.responseJSON;
                if (!err) { showStep1Error('Connection failed. Please try again.', false); return; }
                var msg = Array.isArray(err.message) ? err.message.join(', ') : err.message;
                if (err.needsEmailVerification) _pendingOrgEmail = err.orgEmail || '';
                showStep1Error(msg || 'Something went wrong. Please try again.', !!err.needsEmailVerification);
            });
        }

        addRipple($continueBtn);
        $continueBtn.on('click', doValidate);
        $unameInput.on('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); doValidate(); }
        });
        $notYouLink.on('click', goToStep1);
        if ($loginForm.length) {
            addRipple($submitBtn);
            $loginForm.on('submit', function () {
                spinBtn($submitBtn, 'Signing in...');
                setSocialDisabled(true);
            });
        }

        /* Blur password on Enter, then submit ΓÇö prevent default to avoid double-submit */
        $('#UserPassword').on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this).trigger('blur');
                $(this).closest('form').trigger('submit');
            }
        });

        /* On wrong-password page reload: restore step 2 using sessionStorage */
        (function () {
            if (!$('#lrStep2AlertWrap .alert-danger').length) return;
            var pendUser = '', pendName = '';
            try { pendUser = sessionStorage.getItem('lr_step2_user') || ''; pendName = sessionStorage.getItem('lr_step2_name') || ''; } catch (_) {}
            if (!pendUser) return;
            var pendImage = '', pendLetter = '';
            try {
                pendImage  = sessionStorage.getItem('lr_step2_image')  || '';
                pendLetter = sessionStorage.getItem('lr_step2_letter') || '';
            } catch (_) {}
            $welcomeName.text(pendName || pendUser);
            $step2Name.val(pendUser);
            setAvatar($('#lrUserCard .lr-user-avatar'), pendLetter || (pendName || pendUser).charAt(0).toUpperCase(), pendImage);
            $step1Panel.css('animation', 'none').hide();
            $step2Panel.css('animation', '').show();
            switchStep2Tab('tabPw');
            setTimeout(function () { $('#UserPassword').trigger('focus'); }, 150);
        }());

        /* Auto-focus username on initial load (step 1 visible) */
        if ($unameInput.length && $step1Panel.css('display') !== 'none') {
            setTimeout(function () { $unameInput.trigger('focus'); }, 400);
        }

        initPwToggle();

    } else {
        // ΓöÇΓöÇ SINGLE-STEP FLOW ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ

        var $lrBtn     = $('#lrSubmit');
        var $loginForm = $('#doLoginForm');

        addRipple($lrBtn);

        if ($loginForm.length) {
            $loginForm.on('submit', function () {
                spinBtn($lrBtn, 'Signing in...');
                setSocialDisabled(true);
            });
        }

        /* Re-enable on back/bfcache */
        $(window).on('pageshow', function (e) {
            if (e.originalEvent.persisted) {
                resetBtn($lrBtn, 'ph ph-sign-in', 'Sign In');
                $('.lr-social-btn').css({'pointer-events': '', 'opacity': ''});
            }
        });

        /* Blur password on Enter, then submit ΓÇö prevent default to avoid double-submit */
        $('#UserPassword').on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this).trigger('blur');
                $(this).closest('form').trigger('submit');
            }
        });

        /* Wrong password: danger alert present on load ΓÇö focus the password field */
        if ($('.lr-alerts .alert-danger').length) {
            setTimeout(function () { $('#UserPassword').trigger('focus'); }, 300);
        } else {
            /* Auto-focus username only when no error is shown */
            setTimeout(function () { $('#UserName').trigger('focus'); }, 400);
        }

        initPwToggle();
    }

    // ΓöÇΓöÇ Google account picker ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
    /* ── Alert dismissal is handled globally in js/common/default.js
     *    (login pages never load bootstrap.js, so data-bs-dismiss alone
     *    would leave the ✕ buttons dead). */

    /* ── Remember me: on-click suggestion (NO auto-fill on load) ─────────
     * The cookie is written server-side (Login::doLoginForm) ONLY after a
     * successful validation. Nothing is auto-applied here. Instead, when the
     * user clicks/focuses the username field, a browser-style suggestion card
     * shows the remembered profile. Picking it fills the username and the
     * decoded password. A sub-action removes the stored profile. */
    (function () {
        var _rmKey = <?php echo json_encode((string)(getenv('REMEMBER_KEY') ?: 'R2K-RM-2026-Kx')); ?>;

        function rmReadCookie(name) {
            var match = document.cookie.match(
                new RegExp('(?:^|; )' + name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '=([^;]*)')
            );
            return match ? decodeURIComponent(match[1]) : null;
        }

        /** Mirrors PHP _rememberEncode: base64 -> XOR bytes -> UTF-8 string. */
        function rmDecode(b64) {
            try {
                var bin = atob(b64);
                var bytes = new Uint8Array(bin.length);
                for (var i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
                var key = new TextEncoder().encode(_rmKey);
                for (var j = 0; j < bytes.length; j++) bytes[j] ^= key[j % key.length];
                return new TextDecoder('utf-8').decode(bytes);
            } catch (_) { return ''; }
        }

        var _rmData = null;
        var raw = rmReadCookie('r2k_remember');
        if (raw) {
            try {
                var parsed = JSON.parse(atob(raw));
                var u = String((parsed && parsed.u) || '');
                var p = rmDecode(String((parsed && parsed.p) || ''));
                if (u || p) _rmData = { u: u, p: p };
            } catch (_) {}
        }
        if (!_rmData) return;

        var $uname = $('#UserName');
        if (!$uname.length) return;

        var $panel = $(
            '<div class="lr-suggest" id="lrUserSuggest">' +
                '<button type="button" class="lr-suggest-item" data-act="fill">' +
                    '<i class="ph ph-user-circle-dotted"></i>' +
                    '<span class="lr-suggest-name"></span>' +
                    '<span class="lr-suggest-hint">Auto-fills password</span>' +
                '</button>' +
                '<div class="lr-suggest-sep"></div>' +
                '<button type="button" class="lr-suggest-item lr-suggest-item--sub" data-act="clear">' +
                    '<i class="ph ph-eraser"></i>' +
                    '<span class="lr-suggest-remove">Remove saved profile</span>' +
                '</button>' +
            '</div>'
        );
        $panel.find('.lr-suggest-name').text(_rmData.u || 'Saved profile');
        $uname.closest('.lr-field').append($panel);

        function showSuggest() { $panel.addClass('open'); }
        function hideSuggest() { $panel.removeClass('open'); }

        function applyProfile() {
            $uname.val(_rmData.u);
            if ($('#step2UserName').length) $('#step2UserName').val(_rmData.u);
            $('#UserPassword').val(_rmData.p);
            $('#RememberMe').prop('checked', true);
            hideSuggest();
        }

        /* mousedown inside the panel must not blur the input first */
        $panel.on('mousedown', function (e) { e.preventDefault(); });
        $panel.on('click', '.lr-suggest-item', function () {
            if ($(this).data('act') === 'fill') {
                applyProfile();
                return;
            }
            document.cookie = 'r2k_remember=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
            _rmData = null;
            $panel.remove();
        });

        $uname.on('focus', showSuggest);
        $(document).on('mousedown', function (e) {
            if (!$(e.target).closest('#UserName, #lrUserSuggest').length) hideSuggest();
        });

        /* Enter with the panel open picks the profile before the existing
         * validation handlers run (capture phase), then continues normally. */
        if ($uname[0]) {
            $uname[0].addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { hideSuggest(); return; }
                if (e.key === 'Enter' && $panel.hasClass('open') && !_unameHasText()) {
                    e.preventDefault();
                    applyProfile();
                }
            }, true);
        }
        function _unameHasText() { return ($uname.val() || '').trim().length > 0; }
    }());

    (function () {
        /**
         * Reads a document cookie by name.
         * @param {string} name
         * @returns {string|null}
         */
        function readCookie(name) {
            var match = document.cookie.match(
                new RegExp('(?:^|; )' + name.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '=([^;]*)')
            );
            return match ? decodeURIComponent(match[1]) : null;
        }

        var raw = readCookie('r2k_gacct');
        if (!raw) return;

        var acct;
        try { acct = JSON.parse(raw); } catch (_) { return; }
        if (!acct || !acct.email) return;

        var googleHintUrl  = _servicesUrl + 'api/auth/google?hint=' + encodeURIComponent(acct.email);
        var googlePlainUrl = _servicesUrl + 'api/auth/google';

        /* Google icon SVG */
        var googleSvg =
            '<svg class="lr-social-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">' +
            '<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>' +
            '<path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>' +
            '<path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>' +
            '<path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>' +
            '</svg>';

        /**
         * Builds the avatar element ΓÇö picture with letter fallback.
         * @param {Object} account
         * @returns {jQuery}
         */
        function buildAvatar(account) {
            var $el     = $('<div>').addClass('lr-gacct-avatar');
            var letter  = (account.name || account.email).charAt(0).toUpperCase();
            var $letter = $('<span>').addClass('lr-gacct-letter').text(letter);
            if (account.picture) {
                var $img = $('<img>').attr({ src: account.picture, alt: '' });
                $img.on('error', function () { $el.empty().append($letter); });
                $el.append($img);
            } else {
                $el.append($letter);
            }
            return $el;
        }

        /**
         * Injects the account card + generic Google button into a .lr-social-btns container.
         * @param {jQuery} $container
         * @param {Object} account
         * @returns {void}
         */
        function injectAccountPicker($container, account) {
            /* Google G icon for the right end of the card */
            var $gIcon = $(
                '<svg class="lr-gacct-gicon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">' +
                '<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>' +
                '<path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>' +
                '<path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z"/>' +
                '<path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>' +
                '</svg>'
            );

            /* Entire card is a clickable link ΓÇö Google icon on right as account-type indicator */
            var $card = $('<a>').addClass('lr-gacct-card').attr('href', googleHintUrl).append(
                buildAvatar(account),
                $('<div>').addClass('lr-gacct-info').append(
                    $('<div>').addClass('lr-gacct-name').text(account.name || account.email),
                    $('<div>').addClass('lr-gacct-email').text(account.email)
                ),
                $gIcon
            );

            /* X button ΓÇö removes the saved Google account */
            var $removeBtn = $('<button>').attr('type', 'button').addClass('lr-gacct-remove')
                .html('<i class="ph ph-x"></i>');
            $removeBtn.on('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                document.cookie = 'r2k_gacct=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
                $container.empty().append(
                    $('<a>').addClass('lr-social-btn lr-social-google')
                            .attr('href', googlePlainUrl)
                            .html(googleSvg + ' Continue with Google ')
                );
            });
            $card.append($removeBtn);

            var $generic = $('<a>').addClass('lr-social-btn lr-social-google')
                                   .attr('href', googlePlainUrl)
                                   .html(googleSvg + ' Continue with Google ');

            $container.empty().append($card, $generic);
        }

        $('.lr-social-btns').each(function () {
            injectAccountPicker($(this), acct);
        });
    }());

    // ΓöÇΓöÇ i18n translation strings ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
    var _lrStrings = {
        en: {
            heading    : 'Sign in',
            sub        : 'Enter your credentials to continue',
            labelUser  : 'Username or Email',
            phUser     : 'Enter your username',
            labelPass  : 'Password',
            phPass     : 'Enter your password',
            forgot     : 'Forgot password?',
            remember   : 'Remember me',
            suggestHint  : 'Auto-fills password',
            suggestRemove: 'Remove saved profile',
            home         : 'Home',
            notYou     : 'Not you?',
            divider    : 'or continue with',
            btnContinue: 'Continue',
            btnSignin  : 'Sign In',
            btnGoogle  : 'Continue with Google',
            signupPre  : 'New here?',
            signupLink : 'Create your account'
        },
        ta: {
            heading    : 'α«ëα«│α»ìα«¿α»üα«┤α»êα«ò',
            sub        : 'α«ñα»èα«ƒα«░ α«ëα«Öα»ìα«òα«│α»ì α«╡α«┐α«╡α«░α«Öα»ìα«òα«│α»ê α«ëα«│α»ìα«│α«┐α«ƒα«╡α»üα««α»ì',
            labelUser  : 'α«¬α«»α«⌐α«░α»ìα«¬α»åα«»α«░α»ì α«àα«▓α»ìα«▓α«ñα»ü α««α«┐α«⌐α»ìα«⌐α«₧α»ìα«Üα«▓α»ì',
            phUser     : 'α«ëα«Öα»ìα«òα«│α»ì α«¬α«»α«⌐α«░α»ìα«¬α»åα«»α«░α»ê α«ëα«│α»ìα«│α«┐α«ƒα«╡α»üα««α»ì',
            labelPass  : 'α«òα«ƒα«╡α»üα«Üα»ìα«Üα»èα«▓α»ì',
            phPass     : 'α«ëα«Öα»ìα«òα«│α»ì α«òα«ƒα«╡α»üα«Üα»ìα«Üα»èα«▓α»ìα«▓α»ê α«ëα«│α»ìα«│α«┐α«ƒα«╡α»üα««α»ì',
            forgot     : 'α«òα«ƒα«╡α»üα«Üα»ìα«Üα»èα«▓α»ì α««α«▒α«¿α»ìα«ñα»üα«╡α«┐α«ƒα»ìα«ƒα«ñα«╛?',
            remember   : 'என்னை நினைவில் வை',
            suggestHint  : 'கடவுச்சொல் தானாக நிரம்பும்',
            suggestRemove: 'சேமித்த சுயவிவரத்தை அகற்று',
            home         : 'முகப்பு',
            notYou     : 'α«¿α»Çα«Öα»ìα«òα«│α»ì α«çα«▓α»ìα«▓α»êα«»α«╛?',
            divider    : 'α«àα«▓α»ìα«▓α«ñα»ü α«çα«ñα«⌐α»ì α««α»éα«▓α««α»ì α«ñα»èα«ƒα«░α«╡α»üα««α»ì',
            btnContinue: 'α«ñα»èα«ƒα«░α«╡α»üα««α»ì',
            btnSignin  : 'α«ëα«│α»ìα«¿α»üα«┤α»êα«ò',
            btnGoogle  : 'Google α««α»éα«▓α««α»ì α«ñα»èα«ƒα«░α«╡α»üα««α»ì',
            signupPre  : 'α«¬α»üα«ñα«┐α«»α«╡α«░α«╛?',
            signupLink : 'α«òα«úα«òα»ìα«òα»ü α«ëα«░α»üα«╡α«╛α«òα»ìα«òα«╡α»üα««α»ì'
        }
    };

    /**
     * Returns the last non-empty text node child of el.
     * @param {Element} el
     * @returns {Text|null}
     */
    function _lastTextNode(el) {
        if (!el) return null;
        var node = el.lastChild;
        while (node) {
            if (node.nodeType === 3 && node.textContent.trim() !== '') return node;
            node = node.previousSibling;
        }
        return null;
    }

    /**
     * Applies translated strings to all visible page elements without reloading.
     * @param {string} lang - 'en' | 'ta'
     * @returns {void}
     */
    function applyI18n(lang) {
        var s = _lrStrings[lang] || _lrStrings.en;

        $('.lr-form-head h3').text(s.heading);
        $('.lr-form-head p').text(s.sub);
        $('label[for="UserName"]').text(s.labelUser);
        $('label[for="UserPassword"]').text(s.labelPass);
        $('.lr-forgot').text(s.forgot);
        $('label.lr-remember span').text(s.remember);
        $('.lr-suggest-hint').text(s.suggestHint);
        $('.lr-suggest-remove').text(s.suggestRemove);
        $('.lr-card-home span').text(s.home);
        $('.lr-not-you').text(s.notYou);
        $('.lr-social-divider span').text(s.divider);
        $('#UserName').prop('placeholder', s.phUser);
        $('#UserPassword').prop('placeholder', s.phPass);

        /* Continue button ΓÇö update trailing text node, leave icon intact */
        var $contBtn = $('#lrContinueBtn');
        if ($contBtn.length) {
            var tn = _lastTextNode($contBtn.find('span')[0]);
            if (tn) tn.textContent = ' ' + s.btnContinue;
        }

        /* Sign In button(s) ΓÇö update trailing text node, leave icon intact */
        $('button.lr-btn[type="submit"] > span').each(function () {
            var tn = _lastTextNode(this);
            if (tn) tn.textContent = ' ' + s.btnSignin;
        });

        /* Google button(s) ΓÇö update trailing text node, leave SVG intact */
        $('.lr-social-google').each(function () {
            var tn = _lastTextNode(this);
            if (tn) tn.textContent = ' ' + s.btnGoogle + ' ';
        });

        /* Footer signup note */
        var $signupPara = $('.lr-signup-note');
        if ($signupPara.length) {
            var firstTn = $signupPara[0].firstChild;
            while (firstTn && firstTn.nodeType !== 3) firstTn = firstTn.nextSibling;
            if (firstTn) firstTn.textContent = ' ' + s.signupPre + ' ';
            $signupPara.find('a').text(s.signupLink);
        }
    }

    // ΓöÇΓöÇ Language switcher ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
    (function () {
        var $switchEl  = $('#lrLangSwitch');
        var $triggerEl = $('#lrLangTrigger');
        var $labelEl   = $('#lrLangLabel');
        var $opts      = $('.lr-lang-opt');
        if (!$switchEl.length || !$triggerEl.length) return;

        $triggerEl.on('click', function (e) {
            e.stopPropagation();
            $switchEl.toggleClass('open');
        });

        $opts.on('click', function () {
            var lang = $(this).data('lang');
            $labelEl.text(lang === 'ta' ? 'α«ñ' : 'En');
            $opts.removeClass('lr-lang-active');
            $(this).addClass('lr-lang-active');
            $switchEl.removeClass('open');
            applyI18n(lang);
        });

        $(document).on('click', function () {
            $switchEl.removeClass('open');
        });
    }());

}(jQuery));
</script>

<script>
/* ΓöÇΓöÇ Time-of-Day Adaptive Panel ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ */
(function ($) {

    // ΓöÇΓöÇ Image sources ΓÇö served from Cloudflare R2 CDN ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
    var _cdnBase = '<?= $CdnBase ?>';
    var IMAGE_SOURCES = {
        morning: _cdnBase + '/Global/landing%20page/r2k_morning.jpg',
        day    : _cdnBase + '/Global/landing%20page/r2k_day.jpg',
        evening: _cdnBase + '/Global/landing%20page/r2k_evening.jpg',
        night  : _cdnBase + '/Global/landing%20page/r2k_night.jpg'
    };

    /**
     * @returns {string} 'morning' | 'day' | 'evening' | 'night'
     */
    function getTimeSlot() {
        var h = new Date().getHours();
        if (h >= 5  && h < 12) return 'morning';
        if (h >= 12 && h < 17) return 'day';
        if (h >= 17 && h < 20) return 'evening';
        return 'night';
    }

    /**
     * @returns {string} greeting text based on current hour
     */
    function getGreeting() {
        var h = new Date().getHours();
        if (h >= 5  && h < 12) return 'Good Morning';
        if (h >= 12 && h < 17) return 'Good Afternoon';
        if (h >= 17 && h < 20) return 'Good Evening';
        return 'Working Late';
    }

    /**
     * @returns {string} formatted HH:MM:SS AM/PM
     */
    function formatClock() {
        var now  = new Date();
        var h    = now.getHours();
        var m    = now.getMinutes();
        var s    = now.getSeconds();
        var ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return (
            String(h).padStart(2, '0') + ':' +
            String(m).padStart(2, '0') + ':' +
            String(s).padStart(2, '0') + ' ' + ampm
        );
    }

    /**
     * Starts the live clock, updating every second.
     * @returns {void}
     */
    function startClock() {
        var el = document.getElementById('lrLiveClock');
        if (!el) return;
        function tick() { el.textContent = formatClock(); }
        tick();
        setInterval(tick, 1000);
    }

    /**
     * Applies the time-slot gradient class and loads the matching image.
     * @returns {void}
     */
    function initImage() {
        var slot  = getTimeSlot();
        var brand = document.getElementById('lrBrand');
        var img   = document.getElementById('lrBgImg');
        if (!brand) return;

        ['time-morning', 'time-day', 'time-evening', 'time-night'].forEach(function (c) {
            brand.classList.remove(c);
        });
        brand.classList.add('time-' + slot);

        if (img && IMAGE_SOURCES[slot]) {
            img.src = IMAGE_SOURCES[slot];
        }
    }

    /**
     * Wires mouse-parallax on the brand panel.
     * Video shifts opposite to cursor; glass card shifts with cursor for 5D depth.
     * @param {MouseEvent} e - mouse event (internal)
     * @returns {void}
     */
    function initParallax() {
        var panel = document.getElementById('lrBrand');
        var img   = document.getElementById('lrBgImg');
        var card  = document.getElementById('lrGlassCard');
        if (!panel) return;

        panel.addEventListener('mousemove', function (e) {
            var rect = panel.getBoundingClientRect();
            var dx   = (e.clientX - rect.left - rect.width  / 2) / rect.width;
            var dy   = (e.clientY - rect.top  - rect.height / 2) / rect.height;

            if (img) {
                img.style.transform =
                    'translate3d(' + (dx * -20) + 'px, ' + (dy * -15) + 'px, 0) scale(1.06)';
            }
            if (card) {
                card.style.transform =
                    'translate3d(' + (dx * 11) + 'px, ' + (dy * 9) + 'px, 0)';
            }
        });

        panel.addEventListener('mouseleave', function () {
            if (img)  img.style.transform  = 'translate3d(0, 0, 0) scale(1.06)';
            if (card) card.style.transform  = 'translate3d(0, 0, 0)';
        });
    }

    // ΓöÇΓöÇ Boot ΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇΓöÇ
    var greetEl = document.getElementById('lrGreeting');
    if (greetEl) greetEl.textContent = getGreeting();

    startClock();
    initImage();
    initParallax();


    /* Brand CTA: focus sign-in (mobile friendly) */
    $(document).on('click', '#lrFocusSignIn', function () {
        var $target = $('#UserName').length ? $('#UserName') : $('#UserPassword');
        if (!$target.length) { return; }
        if ($(window).width() < 1100) {
            $('html, body').animate({ scrollTop: $target.offset().top - 120 }, 350);
        }
        $target.trigger('focus');
    });

    /* Subtle pointer spotlight on form panel */
    var $formPanel = $('.lr-form-panel');
    if ($formPanel.length && window.matchMedia('(pointer:fine)').matches) {
        $formPanel.on('mousemove.lrspot', function (e) {
            var rect = this.getBoundingClientRect();
            var x = ((e.clientX - rect.left) / rect.width) * 100;
            var y = ((e.clientY - rect.top) / rect.height) * 100;
            $(this).css('--mx', x + '%').css('--my', y + '%');
        });
    }

    /* 3D tilt for auth card */
    var $card = $('#lrFormCard');
    if ($card.length && window.matchMedia('(pointer:fine)').matches) {
        $card.on('mousemove.lrtilt', function (e) {
            var rect = this.getBoundingClientRect();
            var px = (e.clientX - rect.left) / rect.width;
            var py = (e.clientY - rect.top) / rect.height;
            var rx = (0.5 - py) * 7;
            var ry = (px - 0.5) * 9;
            $(this).css('transform', 'perspective(1200px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-2px)');
            $(this).find('.lr-shine').css({ '--cx': (px * 100) + '%', '--cy': (py * 100) + '%' });
        });
        $card.on('mouseleave.lrtilt', function () {
            $(this).css('transform', 'perspective(1200px) rotateX(0deg) rotateY(0deg) translateY(0)');
        });
    }
}(jQuery));
</script>
