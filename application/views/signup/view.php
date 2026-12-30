<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $_homeUrl = rtrim(preg_replace('#/app/?$#', '', rtrim(base_url(), '/')), '/') . '/'; ?>

<?php $pageTitle = 'Sign Up'; $this->load->view('login/header', ['pageTitle' => $pageTitle]); ?>

<link rel="stylesheet" href="/assets/css/signup.css?v=<?= filemtime(FCPATH.'assets/css/signup.css') ?>">

<div class="su-root">

    <!-- ================= LEFT: FORM PANEL ================= -->
    <div class="su-form-panel">
        <a href="<?php echo $_homeUrl; ?>" class="su-mobile-home" aria-label="Back to homepage">
            <i class="ph ph-arrow-left"></i>
            <span>Home</span>
        </a>

        <!-- Language switcher (kept for JS compatibility, hidden in this layout) -->
        <div class="su-lang-switch" id="suLangSwitch" aria-hidden="true" style="display:none;">
            <button class="su-lang-trigger" id="suLangTrigger" type="button" aria-label="Switch language">
                <span id="suLangLabel">En</span>
                <i class="ph ph-caret-down su-lang-chevron"></i>
            </button>
            <div class="su-lang-dropdown" id="suLangDropdown">
                <button class="su-lang-opt su-lang-active" data-lang="en" type="button">&#127760; English</button>
                <button class="su-lang-opt" data-lang="ta" type="button">&#127760; Tamil (à®¤à®®à®¿à®´à¯)</button>
            </div>
        </div>

        <div class="su-form-shell">
            <div class="su-form-card">

                <div class="su-brand-mark">
                    <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="R2K logo" class="su-brand-mark-img">
                    <span class="su-brand-mark-name">R2K <span>ERP</span></span>
                </div>

                <!-- Step indicator -->
                <div class="su-steps" id="suStepIndicator">
                    <div class="su-step active" id="suStep1Ind">
                        <div class="su-step-num">1</div>
                        <div class="su-step-label">Organisation</div>
                    </div>
                    <div class="su-step-line" id="suStepAddrLine" style="display:none;"></div>
                    <div class="su-step" id="suStepAddrInd" style="display:none;">
                        <div class="su-step-num">2</div>
                        <div class="su-step-label" id="suStepAddrLabel">Address</div>
                    </div>
                    <div class="su-step-line"></div>
                    <div class="su-step" id="suStep2Ind">
                        <div class="su-step-num" id="suStep2Num">2</div>
                        <div class="su-step-label">Admin Account</div>
                    </div>
                    <div class="su-step-line"></div>
                    <div class="su-step" id="suStep3Ind">
                        <div class="su-step-num" id="suStep3Num">3</div>
                        <div class="su-step-label">Select Plan</div>
                    </div>
                </div>

                <!-- Alert -->
                <div class="su-alert su-alert-err" id="suAlert">
                    <i class="ph ph-warning-circle su-alert-icon"></i>
                    <span id="suAlertText"></span>
                </div>

                <!-- ========== STEP 1: ORGANISATION ========== -->
                <div id="suFormStep1">
                    <p class="su-kicker">Create your workspace</p>
                    <h1 class="su-step-title">Organisation Details</h1>
                    <p class="su-step-hint">Basic information about your business.</p>

                    <!-- Google One Tap fill -->
                    <?php if (!empty(getenv('GOOGLE_CLIENT_ID'))): ?>
                    <div id="suGoogleWrap" class="su-google-wrap">
                        <button type="button" id="suGoogleFillBtn" class="su-google-btn" onclick="suTriggerGoogle()">
                            <svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true" focusable="false">
                                <path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/>
                                <path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/>
                                <path fill="#FBBC05" d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z"/>
                                <path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 6.29C4.672 4.163 6.656 3.58 9 3.58z"/>
                            </svg>
                            <span>Sign up with Google</span>
                        </button>
                    </div>
                    <div class="su-divider">
                        <span class="su-or-divider">or fill manually</span>
                    </div>
                    <?php endif; ?>

                    <div class="su-field-row su-field-row--org">
                        <div class="su-field">
                            <label class="su-label" for="suOrgName">Organisation Name</label>
                            <input type="text" id="suOrgName" name="OrgName" class="su-input" placeholder="e.g. Rishika 2K Enterprises" autocomplete="off" maxlength="150">
                            <div class="su-field-err" id="suOrgNameErr"></div>
                        </div>
                        <div class="su-field">
                            <label class="su-label" for="suShortCode">Short Code</label>
                            <input type="text" id="suShortCode" name="ShortCode" class="su-input su-input--code" placeholder="ABC" maxlength="3" autocomplete="off">
                            <div class="su-field-hint">3 letters &middot; org prefix</div>
                            <div class="su-field-err" id="suShortCodeErr"></div>
                        </div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suBrandName">Brand Name</label>
                        <input type="text" id="suBrandName" name="BrandName" class="su-input" placeholder="e.g. Rishika Enterprises" autocomplete="off" maxlength="150">
                        <div class="su-field-hint" id="suBrandNameHint">Display name if different from organisation name</div>
                    </div>

                    <div class="su-field-row">
                        <div class="su-field">
                            <label class="su-label" for="suOrgMobile">Mobile Number</label>
                            <div class="su-phone-wrap" id="suOrgMobileWrap">
                                <span class="su-phone-prefix" id="suPhonePrefixLabel">+91</span>
                                <input type="hidden" id="suOrgCountryCode" value="+91">
                                <input type="tel" id="suOrgMobile" name="OrgMobile" class="su-phone-input" placeholder="10-digit number" autocomplete="off" maxlength="10" pattern="[0-9]{10}">
                            </div>
                            <div class="su-field-err" id="suOrgMobileErr"></div>
                            <div class="su-field-ok" id="suOrgMobileOk">Mobile is available</div>
                        </div>
                        <div class="su-field">
                            <label class="su-label" for="suOrgEmail">Email Address</label>
                            <input type="email" id="suOrgEmail" name="OrgEmail" class="su-input" placeholder="admin@company.com" autocomplete="off">
                            <div class="su-field-err" id="suOrgEmailErr"></div>
                            <div class="su-field-ok" id="suOrgEmailOk">Email is available</div>
                        </div>
                    </div>

                    <div class="su-field-row">
                        <div class="su-field">
                            <label class="su-label" for="suState">State</label>
                            <select id="suState" name="State" class="su-input su-select">
                                <option value="">Select state...</option>
                            </select>
                            <div class="su-field-err" id="suStateErr"></div>
                        </div>
                        <div class="su-field">
                            <label class="su-label" for="suTimezone">Timezone</label>
                            <select id="suTimezone" name="suTimezone" class="su-input su-select">
                                <option value="">Select timezone...</option>
                            </select>
                            <div class="su-field-err" id="suTimezoneErr"></div>
                        </div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suGSTIN">GSTIN <span class="su-optional">(optional)</span></label>
                        <input type="text" id="suGSTIN" name="GSTIN" class="su-input su-input--gstin" placeholder="22AAAAA0000A1Z5" autocomplete="off" maxlength="15">
                        <div class="su-field-err" id="suGSTINErr"></div>
                        <div class="su-field-ok" id="suGSTINOk">GSTIN is available</div>
                    </div>

                    <div class="su-btn-row su-btn-row--end">
                        <button type="button" class="su-btn su-btn-primary" id="suNextBtn" onclick="suNextStep()" disabled>
                            <span>Next</span> <i class="ph ph-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- ========== STEP 2: ADDRESS DETAILS ========== -->
                <div id="suFormStepAddr" style="display:none;">
                    <p class="su-kicker">Business location</p>
                    <h2 class="su-step-title" id="suStepAddrTitle">Address Details</h2>
                    <p class="su-step-hint" id="suStepAddrHint">Your organisation's billing address.</p>

                    <div class="su-field">
                        <label class="su-label" for="suAddrLine1">Address Line 1</label>
                        <input type="text" id="suAddrLine1" name="AddrLine1" class="su-input" placeholder="Building no., Street name" autocomplete="off" maxlength="100">
                        <div class="su-field-err" id="suAddrLine1Err"></div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suAddrLine2">Address Line 2 <span class="su-optional">(optional)</span></label>
                        <input type="text" id="suAddrLine2" name="AddrLine2" class="su-input" placeholder="Area, Landmark" autocomplete="off" maxlength="100">
                    </div>

                    <div class="su-field-row">
                        <div class="su-field">
                            <label class="su-label" for="suAddrCity">City</label>
                            <select id="suAddrCity" name="AddrCity" class="su-input su-select">
                                <option value="">Select city...</option>
                            </select>
                            <div class="su-field-err" id="suAddrCityErr"></div>
                        </div>
                        <div class="su-field">
                            <label class="su-label" for="suAddrPincode">PIN Code</label>
                            <input type="text" id="suAddrPincode" name="AddrPincode" class="su-input" placeholder="600001" autocomplete="off" maxlength="10" inputmode="numeric">
                            <div class="su-field-err" id="suAddrPincodeErr"></div>
                        </div>
                    </div>

                    <div class="su-btn-row">
                        <button type="button" class="su-btn su-btn-ghost" onclick="suPrevStepAddr()">
                            <i class="ph ph-arrow-left"></i> <span>Back</span>
                        </button>
                        <button type="button" class="su-btn su-btn-primary" id="suNextAddrBtn" onclick="suNextStepAddr()" disabled>
                            <span>Next</span> <i class="ph ph-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- ========== STEP 3: ADMIN ACCOUNT ========== -->
                <div id="suFormStep2" style="display:none;">
                    <p class="su-kicker">Admin access</p>
                    <h2 class="su-step-title">Admin Account</h2>
                    <p class="su-step-hint">This account will have full access to your organisation.</p>

                    <div class="su-field-row">
                        <div class="su-field">
                            <label class="su-label" for="suFirstName">First Name</label>
                            <input type="text" id="suFirstName" name="AdminFirstName" class="su-input" placeholder="First name" autocomplete="off" maxlength="80">
                            <div class="su-field-err" id="suFirstNameErr"></div>
                        </div>
                        <div class="su-field">
                            <label class="su-label" for="suLastName">Last Name <span class="su-optional">(optional)</span></label>
                            <input type="text" id="suLastName" name="AdminLastName" class="su-input" placeholder="Last name" autocomplete="off" maxlength="80">
                        </div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suUsername">Username</label>
                        <input type="text" id="suUsername" name="AdminUsername" class="su-input" placeholder="Used to log in" autocomplete="off" maxlength="80">
                        <div class="su-field-err" id="suUsernameErr"></div>
                        <div class="su-field-ok" id="suUsernameOk">Username is available</div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suPassword">Password</label>
                        <div class="su-pw-wrap">
                            <input type="password" id="suPassword" name="AdminPassword" class="su-input" placeholder="At least 8 characters" autocomplete="off" maxlength="64">
                        </div>
                        <div class="su-strength" id="suPwStrength">
                            <div class="su-strength-seg" id="suSeg1"></div>
                            <div class="su-strength-seg" id="suSeg2"></div>
                            <div class="su-strength-seg" id="suSeg3"></div>
                            <div class="su-strength-seg" id="suSeg4"></div>
                        </div>
                        <div class="su-strength-label" id="suPwStrengthLabel"></div>

                        <!-- Password criteria -->
                        <ul class="su-pw-criteria" id="suPwCriteria" hidden>
                            <li class="su-pw-criterion" id="suCritLen">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                Minimum 8 characters, maximum 64
                            </li>
                            <li class="su-pw-criterion" id="suCritUpper">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                At least 1 uppercase letter (A-Z)
                            </li>
                            <li class="su-pw-criterion" id="suCritLower">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                At least 1 lowercase letter (a-z)
                            </li>
                            <li class="su-pw-criterion" id="suCritNum">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                At least 1 number (0-9)
                            </li>
                            <li class="su-pw-criterion" id="suCritSpecial">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                At least 1 special character (!&nbsp;@&nbsp;#&nbsp;$&nbsp;%&nbsp;^&nbsp;&amp;&nbsp;*)
                            </li>
                            <li class="su-pw-criterion" id="suCritNoUser">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                Must not contain your username or email
                            </li>
                            <li class="su-pw-criterion" id="suCritNotCommon">
                                <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                                Must not be a commonly used password
                            </li>
                        </ul>

                        <div class="su-field-err" id="suPasswordErr"></div>
                    </div>

                    <div class="su-field">
                        <label class="su-label" for="suConfirmPassword">Confirm Password</label>
                        <div class="su-pw-wrap">
                            <input type="password" id="suConfirmPassword" name="ConfirmPassword" class="su-input" placeholder="Re-enter password" autocomplete="off" maxlength="100">
                            <button type="button" class="su-pw-toggle" onclick="suTogglePw('suConfirmPassword', this)" tabindex="-1" aria-label="Toggle password visibility">
                                <i class="ph ph-eye-slash"></i>
                            </button>
                        </div>
                        <div class="su-field-err" id="suConfirmPasswordErr"></div>
                        <div class="su-field-ok" id="suConfirmPasswordOk">Passwords match</div>
                    </div>

                    <div class="su-btn-row">
                        <button type="button" class="su-btn su-btn-ghost" onclick="suPrevStep()">
                            <i class="ph ph-arrow-left"></i> <span>Back</span>
                        </button>
                        <button type="button" class="su-btn su-btn-primary" id="suNextStep2Btn" onclick="suNextStep2()" disabled>
                            <span id="suNextStep2Label">Next</span>
                            <i class="ph ph-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- ========== STEP 4: SELECT PLAN ========== -->
                <div id="suFormStep3" style="display:none;">
                    <p class="su-kicker">Choose your plan</p>
                    <h2 class="su-step-title" id="suStep3Title">Select Your Plan</h2>
                    <p class="su-step-hint" id="suStep3Hint">Choose the plan that fits your business.</p>

                    <!-- Plan loading state -->
                    <div id="suPlansLoading" class="su-plans-loading">
                        <i class="ph ph-spinner-gap ph-spin"></i>
                        <span>Loading plans...</span>
                    </div>

                    <!-- Plan cards container -->
                    <div id="suPlanCards" style="display:none;"></div>

                    <!-- Plan error -->
                    <div class="r2k-text-md" id="suPlansError" style="display:none;text-align:center;padding:1.5rem 0;color:#B42318">
                        <i class="ph ph-warning-circle r2k-text-kpi-ico" style="display:block;margin-bottom:0.4rem"></i>
                        <span id="suPlansErrorText">Could not load plans. Please go back and try again.</span>
                    </div>

                    <input type="hidden" id="suSectorPlanUID" name="SectorPlanUID" value="0">

                    <div class="su-btn-row" style="margin-top:1.25rem;">
                        <button type="button" class="su-btn su-btn-ghost" onclick="suPrevStep2()">
                            <i class="ph ph-arrow-left"></i> <span>Back</span>
                        </button>
                        <button type="button" class="su-btn su-btn-primary" id="suSubmitBtn" onclick="suSubmit()" disabled>
                            <span id="suSubmitLabel">Create Account</span>
                            <i class="ph ph-check-circle" id="suSubmitIcon"></i>
                            <i class="ph ph-spinner-gap ph-spin" id="suSubmitLoader" style="display:none;"></i>
                        </button>
                    </div>
                </div>

                <!-- ========== SUCCESS SCREEN ========== -->
                <div class="su-success" id="suSuccess">
                    <div class="su-success-icon"><i class="ph ph-envelope"></i></div>
                    <h2 class="su-success-title">Verify your email</h2>
                    <p class="su-success-msg">
                        Your organisation account has been created successfully!<br><br>
                        We've sent a verification link to<br>
                        <strong id="suSuccessEmail"></strong><br><br>
                        Please check your inbox and click the link to verify your email address.<br>
                        <span class="su-success-note">
                            You will not be able to log in until your email is verified.
                        </span>
                    </p>
                    <a href="<?= site_url('login') ?>" class="su-btn su-btn-primary su-success-cta">
                        <i class="ph ph-sign-in"></i> <span>Go to Sign In</span>
                    </a>
                </div>

                <p class="su-login-link" id="suLoginLink">
                    Already have an account? <a href="<?= site_url('login') ?>">Sign in</a>
                </p>

            </div>
        </div>
    </div>

    <!-- ================= RIGHT: NIGHT ORBIT BRAND PANEL (desktop) ================= -->
    <aside class="su-brand" aria-label="R2K brand panel">
        <div class="su-stars" id="suStars" aria-hidden="true">
            <span class="su-starfield su-starfield--a"></span>
            <span class="su-starfield su-starfield--b"></span>
            <span class="su-starfield su-starfield--c"></span>
            <span class="su-shoot su-shoot--1"></span>
            <span class="su-shoot su-shoot--2"></span>
            <span class="su-shoot su-shoot--3"></span>
        </div>
        <div class="su-brand-glow su-brand-glow--a" aria-hidden="true"></div>
        <div class="su-brand-glow su-brand-glow--b" aria-hidden="true"></div>

        <div class="su-brand-top">
            <a href="<?php echo $_homeUrl; ?>" class="su-brand-home" aria-label="Back to homepage">
                <span class="su-brand-home-logo">
                    <img src="/images/logo/favicon_io/android-chrome-512x512-1.png" alt="R2K">
                </span>
                <span class="su-brand-home-text">R2K <span>ERP</span></span>
            </a>
            <a href="<?php echo $_homeUrl; ?>" class="su-brand-home-link">
                <i class="ph ph-arrow-left"></i>
                <span>Home</span>
            </a>
        </div>

        <div class="su-brand-center">
            <p class="su-brand-kicker"><span class="su-brand-kicker-line"></span>YOUR NEXT CHAPTER</p>

            <div class="su-orbit-scene" aria-hidden="true">
                <div class="su-orbit-glow"></div>
                <div class="su-orbit-ring su-orbit-ring--outer"></div>
                <div class="su-orbit-ring su-orbit-ring--inner"></div>
                <div class="su-orbit-track">
                    <span class="su-orbit-dot"></span>
                </div>
                <svg class="su-globe" viewBox="0 0 320 320" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Globe illustration">
                    <defs>
                        <radialGradient id="suGlobeCore" cx="35%" cy="30%" r="75%">
                            <stop offset="0%" stop-color="#2B6B8F" stop-opacity="0.55"/>
                            <stop offset="45%" stop-color="#12324A" stop-opacity="0.35"/>
                            <stop offset="100%" stop-color="#081522" stop-opacity="0.05"/>
                        </radialGradient>
                        <radialGradient id="suGlobeRim" cx="70%" cy="70%" r="70%">
                            <stop offset="0%" stop-color="#FF7A5C" stop-opacity="0.0"/>
                            <stop offset="75%" stop-color="#FF7A5C" stop-opacity="0.06"/>
                            <stop offset="100%" stop-color="#FF7A5C" stop-opacity="0.35"/>
                        </radialGradient>
                        <filter id="suGlow" x="-20%" y="-20%" width="140%" height="140%">
                            <feGaussianBlur stdDeviation="2.5" result="blur"/>
                            <feMerge>
                                <feMergeNode in="blur"/>
                                <feMergeNode in="SourceGraphic"/>
                            </feMerge>
                        </filter>
                        <clipPath id="suGlobeClip">
                            <circle cx="160" cy="160" r="118"/>
                        </clipPath>
                    </defs>
                    <circle cx="160" cy="160" r="132" fill="none" stroke="rgba(255,122,92,0.18)" stroke-width="1"/>
                    <circle cx="160" cy="160" r="126" fill="none" stroke="rgba(120,190,255,0.10)" stroke-width="8"/>
                    <circle cx="160" cy="160" r="118" fill="url(#suGlobeCore)" stroke="rgba(160,210,255,0.35)" stroke-width="1.2"/>
                    <circle cx="160" cy="160" r="118" fill="url(#suGlobeRim)"/>
                    <g clip-path="url(#suGlobeClip)" stroke="rgba(170,220,255,0.28)" stroke-width="1" fill="none">
                        <ellipse cx="160" cy="160" rx="118" ry="30"/>
                        <ellipse cx="160" cy="160" rx="118" ry="62"/>
                        <ellipse cx="160" cy="160" rx="118" ry="92"/>
                        <line x1="42" y1="160" x2="278" y2="160" stroke="rgba(255,170,150,0.35)"/>
                        <path d="M42 110 C 90 102, 230 102, 278 110" />
                        <path d="M42 210 C 90 218, 230 218, 278 210" />
                        <ellipse cx="160" cy="160" rx="30" ry="118"/>
                        <ellipse cx="160" cy="160" rx="62" ry="118"/>
                        <ellipse cx="160" cy="160" rx="92" ry="118"/>
                        <line x1="160" y1="42" x2="160" y2="278"/>
                        <g fill="rgba(210,235,255,0.55)" stroke="none">
                            <circle cx="118" cy="118" r="1.8"/><circle cx="128" cy="112" r="1.8"/><circle cx="138" cy="110" r="1.6"/>
                            <circle cx="145" cy="118" r="1.8"/><circle cx="134" cy="126" r="2"/><circle cx="122" cy="130" r="1.7"/>
                            <circle cx="112" cy="126" r="1.4"/><circle cx="146" cy="132" r="1.5"/><circle cx="156" cy="140" r="1.5"/>
                            <circle cx="186" cy="108" r="1.7"/><circle cx="198" cy="112" r="1.8"/><circle cx="210" cy="122" r="1.8"/>
                            <circle cx="220" cy="134" r="1.6"/><circle cx="228" cy="148" r="1.4"/><circle cx="206" cy="136" r="2"/>
                            <circle cx="194" cy="128" r="1.8"/><circle cx="214" cy="152" r="1.5"/><circle cx="202" cy="156" r="1.6"/>
                            <circle cx="188" cy="148" r="1.6"/><circle cx="176" cy="164" r="1.5"/><circle cx="190" cy="174" r="1.8"/>
                            <circle cx="204" cy="186" r="1.8"/><circle cx="214" cy="202" r="1.5"/><circle cx="196" cy="196" r="1.5"/>
                            <circle cx="150" cy="176" r="1.7"/><circle cx="160" cy="188" r="1.8"/><circle cx="170" cy="200" r="1.8"/>
                            <circle cx="164" cy="214" r="1.5"/><circle cx="152" cy="204" r="1.4"/><circle cx="140" cy="190" r="1.4"/>
                            <circle cx="238" cy="198" r="1.4"/><circle cx="246" cy="206" r="1.2"/><circle cx="232" cy="210" r="1.2"/>
                        </g>
                        <path d="M120 128 C 150 90, 190 90, 214 136" stroke="rgba(255,122,92,0.55)" stroke-width="1.2" filter="url(#suGlow)"/>
                        <path d="M214 136 C 228 168, 210 196, 170 204" stroke="rgba(255,170,150,0.35)" stroke-width="1"/>
                        <path d="M120 128 C 120 170, 140 196, 170 204" stroke="rgba(120,200,255,0.30)" stroke-width="1"/>
                        <g filter="url(#suGlow)">
                            <circle cx="120" cy="128" r="3.5" fill="#FF7A5C"/>
                            <circle cx="214" cy="136" r="3.5" fill="#7DD3FC"/>
                            <circle cx="170" cy="204" r="3.5" fill="#FCD8A8"/>
                        </g>
                    </g>
                    <path d="M102 92 C 122 70, 168 66, 198 82" fill="none" stroke="rgba(255,255,255,0.35)" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <div class="su-orbit-spark su-orbit-spark--a"></div>
                <div class="su-orbit-spark su-orbit-spark--b"></div>
            </div>

            <div class="su-brand-quote">
                <p class="su-brand-quote-mark">&ldquo;</p>
                <h2 class="su-brand-quote-text">One signup. A clearer way to run your whole business.</h2>
                <p class="su-brand-quote-sub">Billing, inventory, accounts, and team &mdash; brought into one calm system.</p>
            </div>
        </div>

        <div class="su-brand-bottom">
            <div class="su-brand-trust">
                <span class="su-brand-trust-dot"></span>
                <span>Built for growing Indian businesses</span>
            </div>
        </div>
    </aside>
</div>

<script src="/assets/js/services/upstash-service.js"></script>
<script src="/js/common/global-overlay.js"></script>
<script>
var global_services_url   = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
var PublicServiceToken    = '<?php echo getenv('PUBLIC_SERVICE_TOKEN') ?: ''; ?>';
(function () {

    /* â”€â”€ Language switcher â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var _suStrings = {
        en: {
            stepOrg:          'Organisation',
            stepAddr:          'Address',
            stepAdmin:         'Admin',
            stepPlan:          'Select Plan',
            titleOrg:          'Organisation Details',
            hintOrg:           'Basic information about your business.',
            titleAddr:         'Address Details',
            hintAddr:          'Your organisation\'s billing address.',
            titleAdmin:        'Admin Account',
            hintAdmin:         'This account will have full access to your organisation.',
            titlePlan:         'Select Your Plan',
            hintPlan:          'Choose the plan that fits your business.',
            btnNext:           'Next',
            btnCreate:         'Create Account',
            btnBack:           'Back',
            btnSignin:         'Already have an account?',
            btnSigninLink:     'Sign in',
            labelOrgName:      'Organisation Name',
            labelShortCode:    'Short Code',
            hintShortCode:     '3 letters Â· org prefix',
            labelBrandName:    'Brand Name',
            hintBrandName:     'Display name if different from organisation name',
            labelMobile:       'Mobile Number',
            labelEmail:        'Email Address',
            labelState:        'State',
            labelTimezone:     'Timezone',
            labelGSTIN:        'GSTIN',
            labelLine1:        'Address Line 1',
            labelLine2:        'Address Line 2',
            labelCity:         'City',
            labelPincode:      'PIN Code',
            labelFirstName:    'First Name',
            labelLastName:     'Last Name',
            labelUsername:     'Username',
            labelPassword:     'Password',
            labelConfirm:      'Confirm Password',
            optional:          '(optional)',
            orFill:            'or fill manually',
            phOrgName:         'e.g. Rishika 2K Enterprises',
            phShortCode:       'ABC',
            phBrandName:       'e.g. Rishika Enterprises',
            phMobile:          '10-digit number',
            phEmail:           'admin@company.com',
            phStateSelect:     'Select state...',
            phTimezoneSelect:  'Select timezone...',
            phGSTIN:           '22AAAAA0000A1Z5',
            phLine1:           'Building no., Street name',
            phLine2:           'Area, Landmark',
            phCity:            'City',
            phPincode:         '600001',
            phFirstName:       'First name',
            phLastName:        'Last name',
            phUsername:        'Used to log in',
            phPassword:        'At least 8 characters',
            phConfirm:         'Re-enter password',
        },
        ta: {
            stepOrg:          'à®¨à®¿à®±à¯à®µà®©à®®à¯',
            stepAddr:          'à®®à¯à®•à®µà®°à®¿',
            stepAdmin:         'à®¨à®¿à®°à¯à®µà®¾à®•à®¿',
            stepPlan:          'à®¤à®¿à®Ÿà¯à®Ÿà®®à¯ à®¤à¯‡à®°à¯à®µà¯',
            titleOrg:          'à®¨à®¿à®±à¯à®µà®© à®µà®¿à®µà®°à®™à¯à®•à®³à¯',
            hintOrg:           'à®‰à®™à¯à®•à®³à¯ à®µà®£à®¿à®•à®®à¯ à®ªà®±à¯à®±à®¿à®¯ à®…à®Ÿà®¿à®ªà¯à®ªà®Ÿà¯ˆ à®¤à®•à®µà®²à¯.',
            titleAddr:         'à®®à¯à®•à®µà®°à®¿ à®µà®¿à®µà®°à®™à¯à®•à®³à¯',
            hintAddr:          'à®‰à®™à¯à®•à®³à¯ à®¨à®¿à®±à¯à®µà®©à®¤à¯à®¤à®¿à®©à¯ à®ªà®¿à®²à¯à®²à®¿à®™à¯ à®®à¯à®•à®µà®°à®¿.',
            titleAdmin:        'à®¨à®¿à®°à¯à®µà®¾à®•à®¿ à®•à®£à®•à¯à®•à¯',
            hintAdmin:         'à®‡à®¨à¯à®¤ à®•à®£à®•à¯à®•à®¿à®±à¯à®•à¯ à®‰à®™à¯à®•à®³à¯ à®¨à®¿à®±à¯à®µà®©à®¤à¯à®¤à®¿à®²à¯ à®®à¯à®´à¯ à®…à®£à¯à®•à®²à¯ à®‡à®°à¯à®•à¯à®•à¯à®®à¯.',
            titlePlan:         'à®‰à®™à¯à®•à®³à¯ à®¤à®¿à®Ÿà¯à®Ÿà®¤à¯à®¤à¯ˆ à®¤à¯‡à®°à¯à®µà¯ à®šà¯†à®¯à¯à®¯à¯à®™à¯à®•à®³à¯',
            hintPlan:          'à®‰à®™à¯à®•à®³à¯ à®µà®£à®¿à®•à®¤à¯à®¤à®¿à®±à¯à®•à¯ à®à®±à¯à®± à®¤à®¿à®Ÿà¯à®Ÿà®¤à¯à®¤à¯ˆ à®¤à¯‡à®°à¯à®¨à¯à®¤à¯†à®Ÿà¯à®•à¯à®•à®µà¯à®®à¯.',
            btnNext:           'à®…à®Ÿà¯à®¤à¯à®¤à®¤à¯',
            btnCreate:         'à®•à®£à®•à¯à®•à¯ˆ à®‰à®°à¯à®µà®¾à®•à¯à®•à¯',
            btnBack:           'à®¤à®¿à®°à¯à®®à¯à®ªà¯',
            btnSignin:         'à®à®±à¯à®•à®©à®µà¯‡ à®•à®£à®•à¯à®•à¯ à®‰à®³à¯à®³à®¤à®¾?',
            btnSigninLink:     'à®‰à®³à¯à®¨à¯à®´à¯ˆà®•',
            labelOrgName:      'à®¨à®¿à®±à¯à®µà®©à®¤à¯à®¤à®¿à®©à¯ à®ªà¯†à®¯à®°à¯',
            labelShortCode:    'à®•à¯à®±à¯à®•à®¿à®¯ à®•à¯à®±à®¿à®¯à¯€à®Ÿà¯',
            hintShortCode:     '3 à®Žà®´à¯à®¤à¯à®¤à¯à®•à®³à¯ Â· org à®®à¯à®©à¯à®©à¯Šà®Ÿà¯à®Ÿà¯',
            labelBrandName:    'à®µà®£à®¿à®• à®ªà¯†à®¯à®°à¯',
            hintBrandName:     'à®¨à®¿à®±à¯à®µà®© à®ªà¯†à®¯à®°à®¿à®²à®¿à®°à¯à®¨à¯à®¤à¯ à®µà¯‡à®±à¯à®ªà®Ÿà¯à®Ÿà®¾à®²à¯ à®•à®¾à®Ÿà¯à®šà®¿ à®ªà¯†à®¯à®°à¯',
            labelMobile:       'à®•à¯ˆà®ªà¯‡à®šà®¿ à®Žà®£à¯',
            labelEmail:        'à®®à®¿à®©à¯à®©à®žà¯à®šà®²à¯ à®®à¯à®•à®µà®°à®¿',
            labelState:        'à®®à®¾à®¨à®¿à®²à®®à¯',
            labelTimezone:     'à®¨à¯‡à®° à®®à®£à¯à®Ÿà®²à®®à¯',
            labelGSTIN:        'à®œà®¿à®Žà®¸à¯à®Ÿà®¿à®à®Žà®©à¯',
            labelLine1:        'à®®à¯à®•à®µà®°à®¿ à®µà®°à®¿ 1',
            labelLine2:        'à®®à¯à®•à®µà®°à®¿ à®µà®°à®¿ 2',
            labelCity:         'à®¨à®•à®°à®®à¯',
            labelPincode:      'à®ªà®¿à®©à¯ à®•à¯à®±à®¿à®¯à¯€à®Ÿà¯',
            labelFirstName:    'à®®à¯à®¤à®²à¯ à®ªà¯†à®¯à®°à¯',
            labelLastName:     'à®•à®Ÿà¯ˆà®šà®¿ à®ªà¯†à®¯à®°à¯',
            labelUsername:     'à®ªà®¯à®©à®°à¯à®ªà¯†à®¯à®°à¯',
            labelPassword:     'à®•à®Ÿà®µà¯à®šà¯à®šà¯Šà®²à¯',
            labelConfirm:      'à®•à®Ÿà®µà¯à®šà¯à®šà¯Šà®²à¯à®²à¯ˆ à®‰à®±à¯à®¤à®¿à®ªà¯à®ªà®Ÿà¯à®¤à¯à®¤à®µà¯à®®à¯',
            optional:          '(à®µà®¿à®°à¯à®ªà¯à®ªà®®à®¾à®©à®¤à¯)',
            orFill:            'à®…à®²à¯à®²à®¤à¯ à®•à¯ˆà®®à¯à®±à¯ˆà®¯à®¾à®• à®¨à®¿à®°à®ªà¯à®ªà®µà¯à®®à¯',
            phOrgName:         'à®Ž.à®•à®¾. à®°à®¿à®·à®¿à®•à®¾ 2à®•à¯‡ à®Žà®£à¯à®Ÿà®°à¯à®ªà®¿à®°à¯ˆà®šà®¸à¯',
            phShortCode:       'ABC',
            phBrandName:       'à®Ž.à®•à®¾. à®°à®¿à®·à®¿à®•à®¾ à®Žà®©à¯à®Ÿà®°à¯à®ªà®¿à®°à¯ˆà®šà®¸à¯',
            phMobile:          '10-à®‡à®²à®•à¯à®• à®Žà®£à¯',
            phEmail:           'admin@company.com',
            phStateSelect:     'à®®à®¾à®¨à®¿à®²à®¤à¯à®¤à¯ˆà®¤à¯ à®¤à¯‡à®°à¯à®¨à¯à®¤à¯†à®Ÿà¯à®•à¯à®•à®µà¯à®®à¯...',
            phTimezoneSelect:  'à®¨à¯‡à®° à®®à®£à¯à®Ÿà®²à®¤à¯à®¤à¯ˆà®¤à¯ à®¤à¯‡à®°à¯à®¨à¯à®¤à¯†à®Ÿà¯à®•à¯à®•à®µà¯à®®à¯...',
            phGSTIN:           '22AAAAA0000A1Z5',
            phLine1:           'à®•à®Ÿà¯à®Ÿà®¿à®Ÿ à®Žà®£à¯, à®¤à¯†à®°à¯ à®ªà¯†à®¯à®°à¯',
            phLine2:           'à®ªà®•à¯à®¤à®¿, à®…à®Ÿà¯ˆà®¯à®¾à®³à®šà¯à®šà®¿à®©à¯à®©à®®à¯',
            phCity:            'à®¨à®•à®°à®®à¯',
            phPincode:         '600001',
            phFirstName:       'à®®à¯à®¤à®²à¯ à®ªà¯†à®¯à®°à¯',
            phLastName:        'à®•à®Ÿà¯ˆà®šà®¿ à®ªà¯†à®¯à®°à¯',
            phUsername:        'à®‰à®³à¯à®¨à¯à®´à¯ˆà®¯ à®ªà®¯à®©à¯à®ªà®Ÿà¯à®•à®¿à®±à®¤à¯',
            phPassword:        'à®•à¯à®±à¯ˆà®¨à¯à®¤à®¤à¯ 8 à®Žà®´à¯à®¤à¯à®¤à¯à®•à®³à¯',
            phConfirm:         'à®•à®Ÿà®µà¯à®šà¯à®šà¯Šà®²à¯à®²à¯ˆ à®®à¯€à®£à¯à®Ÿà¯à®®à¯ à®‰à®³à¯à®³à®¿à®Ÿà®µà¯à®®à¯',
        }
    };

    function _suApplyI18n(lang) {
        var s   = _suStrings[lang] || _suStrings.en;
        var txt = function (sel, val) { var el = document.querySelector(sel); if (el) el.textContent = val; };
        /* Set a label that may contain an (optional) span â€” replaces text node only */
        var lbl = function (forId, val, hasOptional) {
            var el = document.querySelector('label[for="' + forId + '"]');
            if (!el) return;
            if (hasOptional) {
                el.innerHTML = val + ' <span class="su-optional">' + s.optional + '</span>';
            } else {
                el.textContent = val;
            }
        };

        /* Step indicators */
        txt('#suStep1Ind .su-step-label',  s.stepOrg);
        txt('#suStepAddrLabel',            s.stepAddr);
        txt('#suStep2Ind .su-step-label',  s.stepAdmin);
        txt('#suStep3Ind .su-step-label',  s.stepPlan);

        /* Section titles */
        txt('#suFormStep1 .su-step-title', s.titleOrg);
        txt('#suFormStep1 .su-step-hint',  s.hintOrg);
        txt('#suStepAddrTitle',            s.titleAddr);
        txt('#suStepAddrHint',             s.hintAddr);
        txt('#suFormStep2 .su-step-title', s.titleAdmin);
        txt('#suFormStep2 .su-step-hint',  s.hintAdmin);
        txt('#suStep3Title',               s.titlePlan);
        txt('#suStep3Hint',                s.hintPlan);

        /* Step 1 labels */
        lbl('suOrgName',   s.labelOrgName,   false);
        lbl('suShortCode', s.labelShortCode, false);
        lbl('suBrandName', s.labelBrandName, false);
        var brandHint = document.getElementById('suBrandNameHint');
        if (brandHint) brandHint.textContent = s.hintBrandName;
        lbl('suOrgMobile', s.labelMobile,    false);
        lbl('suOrgEmail', s.labelEmail,    false);
        lbl('suState',    s.labelState,    false);
        lbl('suTimezone', s.labelTimezone, false);
        lbl('suGSTIN',    s.labelGSTIN,    true);
        txt('.su-field-hint', s.hintShortCode);

        /* Address step labels */
        lbl('suAddrLine1',   s.labelLine1,   false);
        lbl('suAddrLine2',   s.labelLine2,   true);
        lbl('suAddrCity',    s.labelCity,    false);
        lbl('suAddrPincode', s.labelPincode, false);

        /* Admin step labels */
        lbl('suFirstName',      s.labelFirstName, false);
        lbl('suLastName',       s.labelLastName,  true);
        lbl('suUsername',       s.labelUsername,  false);
        lbl('suPassword',       s.labelPassword,  false);
        lbl('suConfirmPassword',s.labelConfirm,   false);

        /* Buttons */
        var nextBtn = document.getElementById('suNextBtn');
        if (nextBtn) nextBtn.innerHTML = s.btnNext + ' <i class="ph ph-arrow-right"></i>';
        txt('#suSubmitLabel', s.btnCreate);
        var backBtn = document.querySelector('#suFormStep2 .su-btn-ghost');
        if (backBtn) backBtn.innerHTML = '<i class="ph ph-arrow-left"></i> ' + s.btnBack;

        /* Placeholders */
        var ph = function (id, val) { var el = document.getElementById(id); if (el) el.placeholder = val; };
        var phOpt = function (id, val) { var el = document.querySelector('#' + id + ' option[value=""]'); if (el) el.textContent = val; };
        ph('suOrgName',         s.phOrgName);
        ph('suShortCode',       s.phShortCode);
        ph('suBrandName',       s.phBrandName);
        ph('suOrgMobile',       s.phMobile);
        ph('suOrgEmail',        s.phEmail);
        ph('suGSTIN',           s.phGSTIN);
        ph('suAddrLine1',       s.phLine1);
        ph('suAddrLine2',       s.phLine2);
        ph('suAddrPincode',     s.phPincode);
        ph('suFirstName',       s.phFirstName);
        ph('suLastName',        s.phLastName);
        ph('suUsername',        s.phUsername);
        ph('suPassword',        s.phPassword);
        ph('suConfirmPassword', s.phConfirm);
        phOpt('suState',    s.phStateSelect);
        phOpt('suTimezone', s.phTimezoneSelect);

        /* Divider & login link */
        document.querySelectorAll('.su-or-divider').forEach(function(el){ el.textContent = s.orFill; });
        var loginLink = document.getElementById('suLoginLink');
        if (loginLink) loginLink.innerHTML = s.btnSignin + ' <a href="<?= site_url('login') ?>">' + s.btnSigninLink + '</a>';
    }

    (function () {
        var switchEl  = document.getElementById('suLangSwitch');
        var triggerEl = document.getElementById('suLangTrigger');
        var labelEl   = document.getElementById('suLangLabel');
        var opts      = document.querySelectorAll('.su-lang-opt');
        if (!switchEl || !triggerEl) return;

        triggerEl.addEventListener('click', function (e) {
            e.stopPropagation();
            switchEl.classList.toggle('open');
        });

        opts.forEach(function (opt) {
            opt.addEventListener('click', function () {
                var lang = opt.getAttribute('data-lang');
                labelEl.textContent = lang === 'ta' ? 'à®¤' : 'En';
                opts.forEach(function (o) { o.classList.remove('su-lang-active'); });
                opt.classList.add('su-lang-active');
                switchEl.classList.remove('open');
                _suApplyI18n(lang);
            });
        });

        document.addEventListener('click', function () {
            switchEl.classList.remove('open');
        });
    }());

    /* â”€â”€ State â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var currentStep     = 1;
    var _hasAddressStep = false;

    /* Auto-focus first name on page load */
    window.addEventListener('load', function () {
        var f = document.getElementById('suFirstName');
        if (f) f.focus();
    });
    var emailCheckTimer    = null;
    var usernameCheckTimer = null;
    var _emailTaken        = false;
    var _emailAvailable    = false;
    var _mobileTaken       = false;
    var _mobileAvailable   = false;
    var _emailChecking     = false;
    var _mobileChecking    = false;
    var _gstinTaken        = false;
    var _gstinChecking     = false;
    var _usernameTaken     = false;
    var _usernameChecking  = false;
    var _usernameAvailable = false;

    /**
     * Enables Next only when every Step 1 field is clean.
     * @returns {void}
     */
    function _syncNextBtn() {
        var ok = true;
        if (document.getElementById('suOrgName').value.trim().length < 3) ok = false;
        if (document.getElementById('suBrandName').value.trim().length < 3) ok = false;
        var sc = document.getElementById('suShortCode').value.toUpperCase().trim();
        if (!/^[A-Z]{3}$/.test(sc)) ok = false;
        var mobile = document.getElementById('suOrgMobile').value.replace(/\D/g, '');
        if (mobile.length !== 10 || !_mobileAvailable || _mobileTaken || _mobileChecking) ok = false;
        var email = document.getElementById('suOrgEmail').value.trim();
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || !_emailAvailable || _emailTaken || _emailChecking) ok = false;
        if (!document.getElementById('suState').value) ok = false;
        if (!document.getElementById('suTimezone').value) ok = false;
        var gstin = document.getElementById('suGSTIN').value.trim().toUpperCase();
        if (gstin && (!/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstin) || _gstinTaken || _gstinChecking)) ok = false;
        document.getElementById('suNextBtn').disabled = !ok;
    }

    /**
     * Enables Step 2 "Next" button when all Step 2 fields are clean.
     * @returns {void}
     */
    function _syncNextStep2Btn() {
        var ok = true;
        if (document.getElementById('suFirstName').value.trim().length < 3) ok = false;
        var uname = document.getElementById('suUsername').value.trim();
        if (!uname || !_usernameAvailable || _usernameChecking) ok = false;
        var pw  = document.getElementById('suPassword').value;
        var cpw = document.getElementById('suConfirmPassword').value;
        if (pw.length < 8 || !cpw || pw !== cpw) ok = false;
        document.getElementById('suNextStep2Btn').disabled = !ok;
    }

    /**
     * Enables Create Account only when a plan is selected.
     * @returns {void}
     */
    function _syncSubmitBtn() {
        var planUID = parseInt(document.getElementById('suSectorPlanUID').value || '0', 10);
        document.getElementById('suSubmitBtn').disabled = (planUID <= 0);
    }

    /* States loaded from Upstash global cache â€” key: r2k-loc-states */

    /* â”€â”€ Auto-trim / strip spaces on paste, drop, blur â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /* stripSpaceFields: ALL spaces removed (mobile, email)             */
    /* trimFields: only leading/trailing spaces removed (everything else) */
    (function () {
        var stripSpaceFields = ['suOrgMobile', 'suOrgEmail'];
        var trimOnlyFields   = ['suOrgName', 'suShortCode', 'suBrandName', 'suGSTIN',
                                'suFirstName', 'suLastName', 'suUsername'];

        function attachHandlers(id, cleanFn) {
            var el = document.getElementById(id);
            if (!el) return;

            function applyClean() {
                var cleaned = cleanFn(el.value);
                if (el.value !== cleaned) {
                    el.value = cleaned;
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }

            el.addEventListener('paste', function () { setTimeout(applyClean, 0); });
            el.addEventListener('drop',  function () { setTimeout(applyClean, 0); });
            el.addEventListener('blur',  applyClean);
        }

        /* Clean functions per field.
           Mobile: strip spaces + remove +91/91 country code prefix.
           Email:  strip all spaces only.
           Paste is intercepted directly so maxlength truncation cannot
           eat characters before we clean them. */
        var cleanFnMap = {
            suOrgMobile: function (v) {
                v = v.replace(/\s+/g, '');          /* remove all spaces    */
                if (v.slice(0, 3) === '+91') v = v.slice(3);
                else if (v.slice(0, 2) === '91' && v.length >= 12) v = v.slice(2);
                return v.replace(/\D/g, '');         /* digits only          */
            },
            suOrgEmail: function (v) { return v.replace(/\s+/g, ''); },
        };

        stripSpaceFields.forEach(function (id) {
            var el = document.getElementById(id);
            if (!el) return;

            var cleanFn = cleanFnMap[id] || function (v) { return v.replace(/\s+/g, ''); };

            el.addEventListener('paste', function (e) {
                e.preventDefault();
                var raw     = (e.clipboardData || window.clipboardData).getData('text');
                var cleaned = cleanFn(raw);
                /* Respect maxlength if present */
                var max = parseInt(el.getAttribute('maxlength'), 10);
                if (!isNaN(max)) cleaned = cleaned.slice(0, max);
                el.value = cleaned;
                el.dispatchEvent(new Event('input', { bubbles: true }));
            });

            el.addEventListener('drop', function () { setTimeout(function () {
                var cleaned = cleanFn(el.value);
                if (el.value !== cleaned) {
                    el.value = cleaned;
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            }, 0); });

            el.addEventListener('blur', function () {
                var cleaned = cleanFn(el.value);
                if (el.value !== cleaned) {
                    el.value = cleaned;
                    el.dispatchEvent(new Event('input', { bubbles: true }));
                }
            });
        });

        /* Remove only leading / trailing spaces */
        trimOnlyFields.forEach(function (id) {
            attachHandlers(id, function (v) { return v.trim(); });
        });
    }());

    /* â”€â”€ ShortCode + BrandName: auto-suggest from org name â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var _shortCodeManuallyEdited  = false;
    var _brandNameManuallyEdited  = false;

    $('#suOrgName').on('input', function () {
        if (!_shortCodeManuallyEdited) {
            var name     = $(this).val().trim();
            var words    = name.split(/\s+/).filter(function (w) { return /[A-Za-z]/.test(w); });
            var initials = words.map(function (w) { return w.replace(/[^A-Za-z]/g, '')[0] || ''; }).join('').toUpperCase();
            var code     = initials.length >= 3 ? initials.substring(0, 3) : name.replace(/[^A-Za-z]/g, '').toUpperCase().substring(0, 3);
            $('#suShortCode').val(code);
            clearErr('suShortCode');
        }
        if (!_brandNameManuallyEdited) {
            $('#suBrandName').val($(this).val());
        }
        _syncNextBtn();
    });

    $('#suBrandName').on('input', function () {
        _brandNameManuallyEdited = !!$(this).val().trim();
        clearErr('suBrandName');
        _syncNextBtn();
    });

    $('#suShortCode').on('input', function () {
        _shortCodeManuallyEdited = true;
        var pos = this.selectionStart;
        $(this).val($(this).val().toUpperCase().replace(/[^A-Z]/g, ''));
        this.setSelectionRange(pos, pos);
        clearErr('suShortCode');
        _syncNextBtn();
    });

    $('#suState').on('change', function () { _syncNextBtn(); });
    document.getElementById('suTimezone').addEventListener('change', function () { _syncNextBtn(); });

    /* â”€â”€ Populate state dropdown from Upstash global cache â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /* Key: r2k-loc-states (HASH), field: 'in', each row: {id, name, iso2} */
    (function seedStates() {
        if (!UpstashService.isEnabled()) return;
        UpstashService.hget(UpstashService.globalKey('loc-states'), 'in').then(function (data) {
            if (!Array.isArray(data) || data.length === 0) return;
            var sel = document.getElementById('suState');
            data.forEach(function (s) {
                var code = s.iso2 || '';
                var name = s.name || '';
                if (!code || !name) return;
                var opt = document.createElement('option');
                opt.value = code + '|' + name;
                opt.textContent = name;
                sel.appendChild(opt);
            });
        });
    }());

    /* â”€â”€ Timezone data â€” loaded async from Upstash / NestJS fallback â”€â”€ */
    /* Key: r2k-loc-timezone-all (plain get), each row: {TimezoneUID, Timezone, GmtOffset} */
    var _suTimezones = [];

    /* â”€â”€ Populate timezone dropdown â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * Fills _suTimezones from rows and appends options to the select.
     * @param {Array} rows - [{TimezoneUID, Timezone, GmtOffset}]
     * @returns {void}
     */
    function _fillTimezoneDropdown(rows) {
        if (!Array.isArray(rows) || !rows.length) return;
        _suTimezones = rows;
        var sel  = document.getElementById('suTimezone');
        var frag = document.createDocumentFragment();
        rows.forEach(function (tz) {
            var uid   = tz.TimezoneUID || 0;
            var label = (tz.Timezone || '') + ' (' + (tz.GmtOffset || '') + ')';
            if (!uid) return;
            var opt = document.createElement('option');
            opt.value       = uid;
            opt.textContent = label;
            frag.appendChild(opt);
        });
        sel.appendChild(frag);
        _autoDetectTimezone();
    }

    (function seedTimezones() {
        if (!UpstashService.isEnabled()) return;
        /* Step 1: Upstash cache hit â€” instant */
        UpstashService.get(UpstashService.globalKey('loc-timezone-all')).then(function (cached) {
            if (Array.isArray(cached) && cached.length) {
                _fillTimezoneDropdown(cached);
                return;
            }
            /* Step 2: cache miss â€” call NestJS directly + write cache */
            $.ajax({
                url     : global_services_url + 'api/globally/getTimezones',
                method  : 'GET',
                headers : { Authorization: 'Bearer ' + PublicServiceToken },
                success : function (resp) {
                    if (!resp.Error && Array.isArray(resp.Data) && resp.Data.length) {
                        UpstashService.set(UpstashService.globalKey('loc-timezone-all'), resp.Data);
                        _fillTimezoneDropdown(resp.Data);
                    }
                },
                error   : function () {}
            });
        });
    }());

    /* â”€â”€ Auto-select timezone from browser after page load â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * Reads the browser's IANA timezone string and pre-selects the matching
     * option in the dropdown. Never blocks page render.
     * @returns {void}
     */
    function _autoDetectTimezone() {
        var browserTz = '';
        try { browserTz = Intl.DateTimeFormat().resolvedOptions().timeZone || ''; } catch (_) {}
        if (!browserTz) { return; }

        var lowerTz = browserTz.toLowerCase();
        var tzParts = lowerTz.split('/');
        var tzCity  = tzParts[tzParts.length - 1];
        var matched = null;

        /* Strategy 1: exact IANA name match */
        for (var i = 0; i < _suTimezones.length; i++) {
            var rawTzLow = (_suTimezones[i].Timezone || '').toLowerCase();
            if (rawTzLow === lowerTz || rawTzLow.indexOf(lowerTz) === 0) {
                matched = _suTimezones[i]; break;
            }
        }

        /* Strategy 2: city segment match (e.g. "kolkata" in "Asia/Kolkata") */
        if (!matched && tzCity) {
            for (var j = 0; j < _suTimezones.length; j++) {
                if ((_suTimezones[j].Timezone || '').toLowerCase().indexOf(tzCity) !== -1) {
                    matched = _suTimezones[j]; break;
                }
            }
        }

        /* Strategy 3: UTC offset match â€” handles legacy names like Asia/Calcutta â†’ GMT +05:30 */
        if (!matched) {
            var offsetMins  = -(new Date().getTimezoneOffset()); /* +330 for IST */
            var sign        = offsetMins >= 0 ? '+' : '-';
            var absMins     = Math.abs(offsetMins);
            var hh          = String(Math.floor(absMins / 60)).padStart(2, '0');
            var mm          = String(absMins % 60).padStart(2, '0');
            var gmtStr      = 'GMT ' + sign + hh + ':' + mm; /* e.g. "GMT +05:30" */
            for (var k = 0; k < _suTimezones.length; k++) {
                if ((_suTimezones[k].GmtOffset || '') === gmtStr) {
                    matched = _suTimezones[k]; break;
                }
            }
        }

        if (!matched) { return; }

        var $sel = $('#suTimezone');
        var uid  = String(matched.TimezoneUID || '');
        if ($sel.val() === uid) { return; }
        $sel.val(uid);
        _syncNextBtn();
    }

    /* â”€â”€ CSS rain â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    (function buildRain() {
        var canvas = document.getElementById('suRainCanvas');
        if (!canvas) return;
        var frag = document.createDocumentFragment();
        for (var i = 0; i < 55; i++) {
            var d = document.createElement('div');
            d.className = 'su-rain-drop';
            d.style.left       = (Math.random() * 110 - 5) + '%';
            d.style.height     = (12 + Math.random() * 22) + 'px';
            d.style.opacity    = (0.2 + Math.random() * 0.45).toFixed(2);
            d.style.animationDuration  = (0.55 + Math.random() * 0.7) + 's';
            d.style.animationDelay     = (-Math.random() * 1.5) + 's';
            frag.appendChild(d);
        }
        canvas.appendChild(frag);
    }());

    /* â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @param {string} id
     * @param {string} msg
     */
    function showErr(id, msg) {
        var el = document.getElementById(id + 'Err');
        if (!el) return;
        el.textContent = msg;
        el.classList.add('show');
    }

    /**
     * @param {string} id
     */
    function clearErr(id) {
        var el = document.getElementById(id + 'Err');
        if (el) el.classList.remove('show');
    }

    /**
     * @param {string} id
     * @param {boolean} valid
     */
    function setInputState(id, valid) {
        /* For wrapped inputs (e.g. phone prefix), target the wrapper */
        var el = document.getElementById(id + 'Wrap') || document.getElementById(id);
        if (!el) return;
        el.classList.toggle('valid', valid);
        el.classList.toggle('error', !valid);
    }

    /**
     * @param {string} msg
     */
    function showAlert(msg) {
        var a = document.getElementById('suAlert');
        document.getElementById('suAlertText').textContent = msg;
        a.classList.add('show');
    }

    function hideAlert() {
        document.getElementById('suAlert').classList.remove('show');
    }

    /* â”€â”€ Step navigation â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    window.suNextStep = function () {
        if (!validateStep1()) return;

        var gstin = (document.getElementById('suGSTIN').value || '').trim();
        _hasAddressStep = !gstin;

        var addrInd  = document.getElementById('suStepAddrInd');
        var addrLine = document.getElementById('suStepAddrLine');
        if (addrInd)  addrInd.style.display  = _hasAddressStep ? '' : 'none';
        if (addrLine) addrLine.style.display = _hasAddressStep ? '' : 'none';
        var step2Num = document.getElementById('suStep2Num');
        var step3Num = document.getElementById('suStep3Num');
        if (step2Num) step2Num.textContent = _hasAddressStep ? '3' : '2';
        if (step3Num) step3Num.textContent = _hasAddressStep ? '4' : '3';

        document.getElementById('suFormStep1').style.display = 'none';
        document.getElementById('suStep1Ind').className = 'su-step done';
        hideAlert();

        if (_hasAddressStep) {
            currentStep = 2;
            document.getElementById('suFormStepAddr').style.display = '';
            document.getElementById('suStepAddrInd').className = 'su-step active';
            _suLoadAddressCities();
            var line1El = document.getElementById('suAddrLine1');
            if (line1El) line1El.focus();
        } else {
            currentStep = 3;
            document.getElementById('suFormStep2').style.display = '';
            document.getElementById('suStep2Ind').className = 'su-step active';
            suggestUsername();
            var uname = document.getElementById('suUsername').value.trim().toLowerCase();
            _runUsernameCheck(uname);
        }
    };

    /* Address step â†’ Org */
    window.suPrevStepAddr = function () {
        currentStep = 1;
        document.getElementById('suFormStepAddr').style.display = 'none';
        document.getElementById('suFormStep1').style.display = '';
        document.getElementById('suStep1Ind').className = 'su-step active';
        document.getElementById('suStepAddrInd').className = 'su-step';
        hideAlert();
    };

    /* Address step â†’ Admin */
    window.suNextStepAddr = function () {
        if (!validateStepAddr()) return;
        currentStep = 3;
        document.getElementById('suFormStepAddr').style.display = 'none';
        document.getElementById('suFormStep2').style.display = '';
        document.getElementById('suStepAddrInd').className = 'su-step done';
        document.getElementById('suStep2Ind').className = 'su-step active';
        hideAlert();
        suggestUsername();
        var uname = document.getElementById('suUsername').value.trim().toLowerCase();
        _runUsernameCheck(uname);
    };

    /* Admin â†’ back (either Address or Org depending on flow) */
    window.suPrevStep = function () {
        document.getElementById('suFormStep2').style.display = 'none';
        document.getElementById('suStep2Ind').className = 'su-step';
        hideAlert();
        if (_hasAddressStep) {
            currentStep = 2;
            document.getElementById('suFormStepAddr').style.display = '';
            document.getElementById('suStepAddrInd').className = 'su-step active';
            _suLoadAddressCities();
        } else {
            currentStep = 1;
            document.getElementById('suFormStep1').style.display = '';
            document.getElementById('suStep1Ind').className = 'su-step active';
        }
    };

    /* Admin â†’ Plan */
    window.suNextStep2 = function () {
        if (!validateStep2()) return;
        currentStep = 4;
        document.getElementById('suFormStep2').style.display = 'none';
        document.getElementById('suFormStep3').style.display = '';
        document.getElementById('suStep2Ind').className = 'su-step done';
        document.getElementById('suStep3Ind').className = 'su-step active';
        hideAlert();
        _suLoadPlans();
    };

    /* Plan â†’ Admin */
    window.suPrevStep2 = function () {
        currentStep = 3;
        document.getElementById('suFormStep3').style.display = 'none';
        document.getElementById('suFormStep2').style.display = '';
        document.getElementById('suStep2Ind').className = 'su-step active';
        document.getElementById('suStep3Ind').className = 'su-step';
        hideAlert();
    };

    /* â”€â”€ Enter key â†’ active step's Next / Submit button â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;

        var tag = e.target ? e.target.tagName : '';
        if (tag === 'TEXTAREA') return;
        if (tag !== 'INPUT' && tag !== 'SELECT') return; /* only fire when focus is in a form field */

        var btnMap = { 1: 'suNextBtn', 2: 'suNextAddrBtn', 3: 'suNextStep2Btn', 4: 'suSubmitBtn' };
        var btnId  = btnMap[currentStep];
        if (!btnId) return;

        var btn = document.getElementById(btnId);
        if (btn && !btn.disabled) {
            e.preventDefault();
            btn.click();
        }
    });

    /* â”€â”€ Step 1 validation â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @returns {boolean}
     */
    function validateStep1() {
        var ok = true;

        var orgName = document.getElementById('suOrgName').value.trim();
        clearErr('suOrgName');
        if (!orgName) {
            showErr('suOrgName', 'Organisation name is required.');
            setInputState('suOrgName', false);
            ok = false;
        } else if (orgName.length < 3) {
            showErr('suOrgName', 'Organisation name must be at least 3 characters.');
            setInputState('suOrgName', false);
            ok = false;
        }

        var brandName = document.getElementById('suBrandName').value.trim();
        clearErr('suBrandName');
        if (!brandName) {
            showErr('suBrandName', 'Brand name is required.');
            setInputState('suBrandName', false);
            ok = false;
        } else if (brandName.length < 3) {
            showErr('suBrandName', 'Brand name must be at least 3 characters.');
            setInputState('suBrandName', false);
            ok = false;
        }

        var shortCode = document.getElementById('suShortCode').value.trim().toUpperCase();
        clearErr('suShortCode');
        if (!shortCode || shortCode.length !== 3 || !/^[A-Z]{3}$/.test(shortCode)) {
            showErr('suShortCode', 'Short code must be exactly 3 letters (Aâ€“Z).');
            setInputState('suShortCode', false);
            ok = false;
        }

        var mobile = document.getElementById('suOrgMobile').value.replace(/\D/g, '');
        clearErr('suOrgMobile');
        if (!mobile || mobile.length !== 10) {
            showErr('suOrgMobile', 'Enter a valid 10-digit mobile number.');
            setInputState('suOrgMobile', false);
            ok = false;
        } else if (_mobileTaken) {
            showErr('suOrgMobile', 'This mobile number is already registered.');
            setInputState('suOrgMobile', false);
            ok = false;
        }

        var email = document.getElementById('suOrgEmail').value.trim();
        clearErr('suOrgEmail');
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showErr('suOrgEmail', 'Enter a valid email address.');
            setInputState('suOrgEmail', false);
            ok = false;
        } else if (_emailTaken) {
            showErr('suOrgEmail', 'This email is already registered.');
            setInputState('suOrgEmail', false);
            ok = false;
        }

        var stateSel = document.getElementById('suState').value;
        clearErr('suState');
        if (!stateSel) {
            showErr('suState', 'Please select a state.');
            setInputState('suState', false);
            ok = false;
        }

        var tzSel = document.getElementById('suTimezone').value;
        clearErr('suTimezone');
        if (!tzSel) {
            showErr('suTimezone', 'Please select a timezone.');
            setInputState('suTimezone', false);
            ok = false;
        }

        var gstin = document.getElementById('suGSTIN').value.trim();
        clearErr('suGSTIN');
        if (gstin && !/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstin.toUpperCase())) {
            showErr('suGSTIN', 'Invalid GSTIN format (e.g. 22AAAAA0000A1Z5).');
            setInputState('suGSTIN', false);
            ok = false;
        }

        return ok;
    }

    /* â”€â”€ Step 2 validation â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @returns {boolean}
     */
    function validateStep2() {
        var ok = true;

        var firstName = document.getElementById('suFirstName').value.trim();
        clearErr('suFirstName');
        if (!firstName) {
            showErr('suFirstName', 'First name is required.');
            setInputState('suFirstName', false);
            ok = false;
        } else if (firstName.length < 3) {
            showErr('suFirstName', 'First name must be at least 3 characters.');
            setInputState('suFirstName', false);
            ok = false;
        }

        var uname = document.getElementById('suUsername').value.trim();
        clearErr('suUsername');
        if (!uname) {
            showErr('suUsername', 'Username is required.');
            setInputState('suUsername', false);
            ok = false;
        } else if (!/^[a-z0-9_.\-]+$/.test(uname.toLowerCase())) {
            showErr('suUsername', 'Use only letters, numbers, dots, or underscores.');
            setInputState('suUsername', false);
            ok = false;
        }

        var pw = document.getElementById('suPassword').value;
        clearErr('suPassword');
        if (pw.length < 8) {
            showErr('suPassword', 'Password must be at least 8 characters.');
            setInputState('suPassword', false);
            ok = false;
        }

        var cpw = document.getElementById('suConfirmPassword').value;
        clearErr('suConfirmPassword');
        if (pw !== cpw) {
            showErr('suConfirmPassword', 'Passwords do not match.');
            setInputState('suConfirmPassword', false);
            ok = false;
        }

        return ok;
    }

    /**
     * @returns {boolean}
     */
    function validateStepAddr() {
        var ok = true;

        var line1 = (document.getElementById('suAddrLine1').value || '').trim();
        clearErr('suAddrLine1');
        if (!line1) {
            showErr('suAddrLine1', 'Address line 1 is required.');
            setInputState('suAddrLine1', false);
            ok = false;
        }

        var city = (document.getElementById('suAddrCity').value || '').trim();
        clearErr('suAddrCity');
        if (!city) {
            showErr('suAddrCity', 'City is required.');
            setInputState('suAddrCity', false);
            ok = false;
        }

        var pincode = (document.getElementById('suAddrPincode').value || '').replace(/\D/g, '');
        clearErr('suAddrPincode');
        if (!pincode || pincode.length !== 6) {
            showErr('suAddrPincode', 'Enter a valid 6-digit PIN code.');
            setInputState('suAddrPincode', false);
            ok = false;
        }

        return ok;
    }

    /**
     * @returns {void}
     */
    function _syncAddrBtn() {
        var line1   = (document.getElementById('suAddrLine1').value   || '').trim();
        var city    = (document.getElementById('suAddrCity').value    || '').trim();
        var pincode = (document.getElementById('suAddrPincode').value || '').replace(/\D/g, '');
        var btn = document.getElementById('suNextAddrBtn');
        if (btn) btn.disabled = !(line1 && city && pincode.length === 6);
    }

    /* â”€â”€ Auto-suggest username â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    function suggestUsername() {
        var orgName = document.getElementById('suOrgName').value.trim();
        var uField  = document.getElementById('suUsername');
        if (uField.value) return;
        var slug = orgName.toLowerCase().replace(/[^a-z0-9]/g, '').substring(0, 12);
        if (slug) uField.value = 'admin_' + slug;
    }

    /**
     * Fires the username availability AJAX check for a given value.
     * Called on Next click (auto-suggest) and on manual input change.
     * @param {string} uname
     * @returns {void}
     */
    function _runUsernameCheck(uname) {
        clearTimeout(usernameCheckTimer);
        _usernameTaken     = false;
        _usernameAvailable = false;
        document.getElementById('suUsernameOk').classList.remove('show');
        clearErr('suUsername');
        _syncNextStep2Btn();
        if (!uname || uname.length < 3) return;
        _usernameChecking = true;
        _syncNextStep2Btn();
        fetch(global_services_url + 'api/signup/checkUsername?username=' + encodeURIComponent(uname), {
            method: 'GET',
            headers: { Authorization: 'Bearer ' + PublicServiceToken },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            var okEl = document.getElementById('suUsernameOk');
            if (data.available) {
                _usernameTaken     = false;
                _usernameAvailable = true;
                okEl.classList.add('show');
                clearErr('suUsername');
                setInputState('suUsername', true);
            } else {
                _usernameTaken     = true;
                _usernameAvailable = false;
                okEl.classList.remove('show');
                showErr('suUsername', 'This username is already taken.');
                setInputState('suUsername', false);
            }
        })
        .catch(function () {})
        .finally(function () {
            _usernameChecking = false;
            _syncNextStep2Btn();
        });
    }

    /* â”€â”€ Async checks â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    document.getElementById('suOrgEmail').addEventListener('input', function () {
        _emailTaken      = false;
        _emailAvailable  = false;
        document.getElementById('suOrgEmailOk').classList.remove('show');
        clearErr('suOrgEmail');
        _syncNextBtn();
    });

    document.getElementById('suOrgEmail').addEventListener('blur', function () {
        var email = this.value.trim();
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return;
        clearTimeout(emailCheckTimer);
        emailCheckTimer = setTimeout(function () {
            _emailChecking = true;
            _syncNextBtn();
            fetch(global_services_url + 'api/signup/checkEmail?email=' + encodeURIComponent(email), {
                method: 'GET',
                headers: { Authorization: 'Bearer ' + PublicServiceToken },
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var okEl  = document.getElementById('suOrgEmailOk');
                var errEl = document.getElementById('suOrgEmailErr');
                if (data.available) {
                    _emailTaken     = false;
                    _emailAvailable = true;
                    okEl.classList.add('show');
                    errEl.classList.remove('show');
                    setInputState('suOrgEmail', true);
                } else {
                    _emailTaken     = true;
                    _emailAvailable = false;
                    okEl.classList.remove('show');
                    showErr('suOrgEmail', 'This email is already registered.');
                    setInputState('suOrgEmail', false);
                }
            })
            .catch(function () {})
            .finally(function () {
                _emailChecking = false;
                _syncNextBtn();
            });
        }, 400);
    });

    document.getElementById('suOrgMobile').addEventListener('input', function () {
        var clean = this.value.replace(/\D/g, '');
        if (this.value !== clean) this.value = clean;
        _mobileTaken     = false;
        _mobileAvailable = false;
        document.getElementById('suOrgMobileOk').classList.remove('show');
        clearErr('suOrgMobile');
        _syncNextBtn();
    });

    document.getElementById('suOrgMobile').addEventListener('blur', function () {
        var mobile = this.value.replace(/\D/g, '');
        if (mobile.length !== 10) return;
        _mobileChecking = true;
        _syncNextBtn();
        fetch(global_services_url + 'api/signup/checkMobile?mobile=' + encodeURIComponent(mobile), {
            method: 'GET',
            headers: { Authorization: 'Bearer ' + PublicServiceToken },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            var okEl = document.getElementById('suOrgMobileOk');
            if (data.available) {
                _mobileTaken     = false;
                _mobileAvailable = true;
                okEl.classList.add('show');
                clearErr('suOrgMobile');
                setInputState('suOrgMobile', true);
            } else {
                _mobileTaken     = true;
                _mobileAvailable = false;
                okEl.classList.remove('show');
                showErr('suOrgMobile', 'This mobile number is already registered.');
                setInputState('suOrgMobile', false);
            }
        })
        .catch(function () {})
        .finally(function () {
            _mobileChecking = false;
            _syncNextBtn();
        });
    });

    document.getElementById('suFirstName').addEventListener('input', function () { _syncNextStep2Btn(); });

    document.getElementById('suUsername').addEventListener('input', function () {
        var uname = this.value.trim().toLowerCase();
        clearTimeout(usernameCheckTimer);
        usernameCheckTimer = setTimeout(function () { _runUsernameCheck(uname); }, 400);
        // Reset immediately so button disables while debounce is pending
        _usernameAvailable = false;
        _syncNextStep2Btn();
    });

    /* â”€â”€ Password strength â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @param {string} pw
     * @returns {number}
     */
    function pwStrength(pw) {
        var score = 0;
        if (pw.length >= 8)  score++;
        if (pw.length >= 12) score++;
        if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++;
        if (/[0-9]/.test(pw)) score++;
        if (/[^A-Za-z0-9]/.test(pw)) score++;
        return Math.min(4, score);
    }

    /* â”€â”€ Password criteria checker â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var _commonPasswords = [
        'password','password1','password123','password@123','password#123',
        'admin','admin123','admin@123','admin#123','administrator',
        'qwerty','qwerty123','qwerty@123','123456','1234567','12345678',
        '123456789','1234567890','iloveyou','letmein','welcome','welcome1',
        'welcome123','monkey','dragon','master','abc123','pass@123',
        'p@ssword','p@ss123','p@ssw0rd','passw0rd','test123','user123',
        'login123','changeme','superman','sunshine','princess','football'
    ];

    /**
     * Sets a criterion item to pass, fail, or neutral state.
     * @param {string} id - element ID of the <li>
     * @param {boolean|null} state - true=pass, false=fail, null=neutral
     * @returns {void}
     */
    function setCriterion(id, state) {
        var el = document.getElementById(id);
        if (!el) return;
        var icon = el.querySelector('i');
        el.classList.remove('su-crit-pass', 'su-crit-fail');
        if (state === true) {
            el.classList.add('su-crit-pass');
            icon.className = 'ph ph-check';
        } else if (state === false) {
            el.classList.add('su-crit-fail');
            icon.className = 'ph ph-x';
        } else {
            icon.className = 'ph ph-minus';
        }
    }

    /**
     * Evaluates all password criteria and updates the checklist UI.
     * @param {string} pw - current password value
     * @returns {void}
     */
    function checkPwCriteria(pw) {
        var criteriaEl = document.getElementById('suPwCriteria');
        if (!criteriaEl) return;

        if (!pw) {
            criteriaEl.hidden = true;
            ['suCritLen','suCritUpper','suCritLower','suCritNum','suCritSpecial','suCritNoUser','suCritNotCommon']
                .forEach(function (id) { setCriterion(id, null); });
            return;
        }
        criteriaEl.hidden = false;

        var username = (document.getElementById('suUsername') ? document.getElementById('suUsername').value : '').toLowerCase().trim();
        var email    = (document.getElementById('suOrgEmail')  ? document.getElementById('suOrgEmail').value  : '').toLowerCase().trim();
        var emailLocal = email.split('@')[0];
        var pwLower  = pw.toLowerCase();

        setCriterion('suCritLen',       pw.length >= 8 && pw.length <= 64);
        setCriterion('suCritUpper',     /[A-Z]/.test(pw));
        setCriterion('suCritLower',     /[a-z]/.test(pw));
        setCriterion('suCritNum',       /[0-9]/.test(pw));
        setCriterion('suCritSpecial',   /[!@#$%^&*]/.test(pw));
        setCriterion('suCritNoUser',
            !(username   && username.length   > 2 && pwLower.includes(username))   &&
            !(emailLocal && emailLocal.length > 2 && pwLower.includes(emailLocal))
        );
        setCriterion('suCritNotCommon', !_commonPasswords.includes(pwLower));
    }

    /* â”€â”€ Block paste / drag-drop on password fields â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    ['suPassword', 'suConfirmPassword'].forEach(function (id) {
        var el = document.getElementById(id);
        ['paste', 'drop', 'dragover'].forEach(function (evt) {
            el.addEventListener(evt, function (e) { e.preventDefault(); });
        });
    });

    /* â”€â”€ Live password match check â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var _confirmTouched = false;

    /**
     * @returns {void}
     */
    function _checkPwMatch() {
        var pw  = document.getElementById('suPassword').value;
        var cpw = document.getElementById('suConfirmPassword').value;
        var okEl = document.getElementById('suConfirmPasswordOk');

        if (!_confirmTouched || !cpw) {
            okEl.classList.remove('show');
            clearErr('suConfirmPassword');
        } else if (pw === cpw) {
            okEl.classList.add('show');
            clearErr('suConfirmPassword');
            setInputState('suConfirmPassword', true);
        } else {
            okEl.classList.remove('show');
            showErr('suConfirmPassword', 'Passwords do not match.');
            setInputState('suConfirmPassword', false);
        }
        _syncNextStep2Btn();
    }

    document.getElementById('suConfirmPassword').addEventListener('input', function () {
        _confirmTouched = true;
        _checkPwMatch();
    });

    document.getElementById('suPassword').addEventListener('input', function () {
        var pw    = this.value;
        var score = pwStrength(pw);
        var labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        var cls    = ['', 'filled-weak', 'filled-fair', 'filled-good', 'filled-strong'];
        for (var i = 1; i <= 4; i++) {
            var seg = document.getElementById('suSeg' + i);
            seg.className = 'su-strength-seg' + (i <= score ? ' ' + cls[score] : '');
        }
        document.getElementById('suPwStrengthLabel').textContent = pw ? labels[score] : '';
        checkPwCriteria(pw);
        _checkPwMatch();
        _syncNextStep2Btn();
    });

    /* â”€â”€ Password toggle â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @param {string} inputId
     * @param {HTMLElement} btn
     */
    window.suTogglePw = function (inputId, btn) {
        var inp = document.getElementById(inputId);
        var icon = btn.querySelector('i');
        if (inp.type === 'password') {
            inp.type = 'text';
            icon.className = 'ph ph-eye';
        } else {
            inp.type = 'password';
            icon.className = 'ph ph-eye-slash';
        }
    };

    /* â”€â”€ GSTIN auto-uppercase + uniqueness check â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    document.getElementById('suGSTIN').addEventListener('input', function () {
        var pos = this.selectionStart;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(pos, pos);
        _gstinTaken = false;
        document.getElementById('suGSTINOk').classList.remove('show');
        clearErr('suGSTIN');
        _syncNextBtn();
    });

    document.getElementById('suGSTIN').addEventListener('blur', function () {
        var gstin = this.value.trim().toUpperCase();
        if (!gstin || !/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/.test(gstin)) return;
        _gstinChecking = true;
        _syncNextBtn();
        fetch(global_services_url + 'api/signup/checkGSTIN?gstin=' + encodeURIComponent(gstin), {
            method: 'GET',
            headers: { Authorization: 'Bearer ' + PublicServiceToken },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.available) {
                _gstinTaken = false;
                document.getElementById('suGSTINOk').classList.add('show');
                clearErr('suGSTIN');
                setInputState('suGSTIN', true);
            } else {
                _gstinTaken = true;
                document.getElementById('suGSTINOk').classList.remove('show');
                showErr('suGSTIN', 'This GSTIN is already registered.');
                setInputState('suGSTIN', false);
            }
        })
        .catch(function () {})
        .finally(function () {
            _gstinChecking = false;
            _syncNextBtn();
        });
    });

    /* â”€â”€ City dropdown loader â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * Populates the city dropdown from an array of {name} objects.
     * @param {Array} cities
     * @returns {void}
     */
    function _suPopulateCities(cities) {
        var sel = document.getElementById('suAddrCity');
        if (!sel) return;
        sel.innerHTML = '<option value="">Select cityâ€¦</option>';
        if (Array.isArray(cities)) {
            cities.forEach(function (c) {
                var name = c.name || '';
                if (!name) return;
                var opt = document.createElement('option');
                opt.value = name; opt.textContent = name;
                sel.appendChild(opt);
            });
        }
        sel.disabled = false;
        _syncAddrBtn();
    }

    /**
     * Fetches cities from the server (cache miss path), stores result in Upstash, then populates.
     * @param {string} stateISO2
     * @param {string} cacheKey
     * @param {string} cacheField
     * @returns {void}
     */
    function _suFetchCitiesFromServer(stateISO2, cacheKey, cacheField) {
        $.ajax({
            url     : global_services_url + 'api/globally/getCitiesOfState',
            method  : 'GET',
            headers : { Authorization: 'Bearer ' + PublicServiceToken },
            data    : { CountryISO2: 'IN', StateISO2: stateISO2 },
            success : function (data) {
                var cities = (!data.Error && Array.isArray(data.Data)) ? data.Data : [];
                if (cities.length > 0 && UpstashService.isEnabled()) {
                    UpstashService.hset(cacheKey, cacheField, cities);
                }
                _suPopulateCities(cities);
            },
            error   : function () {
                $('#suAddrCity').html('<option value="">Could not load cities</option>').prop('disabled', false);
            }
        });
    }

    /**
     * Loads cities for the currently selected state â€” checks Upstash first, falls back to server.
     * @returns {void}
     */
    function _suLoadAddressCities() {
        var stateVal = (document.getElementById('suState').value || '');
        var sel      = document.getElementById('suAddrCity');
        if (!sel) return;

        var stateISO2 = stateVal ? stateVal.split('|')[0] : '';
        if (!stateISO2) {
            sel.innerHTML = '<option value="">â€” Select a state first â€”</option>';
            _syncAddrBtn();
            return;
        }

        sel.innerHTML = '<option value="">Loading citiesâ€¦</option>';
        sel.disabled  = true;

        var cacheKey   = UpstashService.globalKey('loc-cities-by-state');
        var cacheField = 'in-' + stateISO2.toLowerCase();

        if (UpstashService.isEnabled()) {
            UpstashService.hget(cacheKey, cacheField)
                .then(function (cached) {
                    if (Array.isArray(cached) && cached.length > 0) {
                        _suPopulateCities(cached);
                    } else {
                        _suFetchCitiesFromServer(stateISO2, cacheKey, cacheField);
                    }
                })
                .catch(function () {
                    _suFetchCitiesFromServer(stateISO2, cacheKey, cacheField);
                });
        } else {
            _suFetchCitiesFromServer(stateISO2, cacheKey, cacheField);
        }
    }

    /* â”€â”€ Address field sync â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    ['suAddrLine1', 'suAddrPincode'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('input', _syncAddrBtn);
    });
    var _addrCitySel = document.getElementById('suAddrCity');
    if (_addrCitySel) _addrCitySel.addEventListener('change', _syncAddrBtn);

    /* â”€â”€ Plan loading â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    var _suPlansLoaded = false;
    var _suPlansData   = null;

    /**
     * Loads plans from server, renders cards. Called once when entering Step 3.
     * @returns {void}
     */
    function _suLoadPlans() {
        if (_suPlansLoaded) return;

        document.getElementById('suPlansLoading').style.display = '';
        document.getElementById('suPlanCards').style.display    = 'none';
        document.getElementById('suPlansError').style.display   = 'none';

        if (_suPlansData) {
            document.getElementById('suPlansLoading').style.display = 'none';
            _suRenderPlanCards(_suPlansData, document.getElementById('suPlanCards'), _suSelectPlan);
            document.getElementById('suPlanCards').style.display = '';
            _suPlansLoaded = true;
            return;
        }

        showUIBlock('Loading plansâ€¦');
        fetch(global_services_url + 'api/signup/getPlans', {
            method: 'GET',
            headers: { Authorization: 'Bearer ' + PublicServiceToken },
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            hideUIBlock();
            document.getElementById('suPlansLoading').style.display = 'none';
            if (data.Error || !data.Plans || data.Plans.length === 0) {
                document.getElementById('suPlansErrorText').textContent = data.Plans && data.Plans.length === 0
                    ? 'No plans are available at the moment. Please contact support.'
                    : 'Could not load plans. Please go back and try again.';
                document.getElementById('suPlansError').style.display = '';
                return;
            }
            _suPlansData = data.Plans;
            _suRenderPlanCards(data.Plans, document.getElementById('suPlanCards'), _suSelectPlan);
            document.getElementById('suPlanCards').style.display = '';
            _suPlansLoaded = true;
        })
        .catch(function () {
            hideUIBlock();
            document.getElementById('suPlansLoading').style.display = 'none';
            document.getElementById('suPlansErrorText').textContent = 'A network error occurred loading plans.';
            document.getElementById('suPlansError').style.display = '';
        });
    }

    /**
     * Renders plan cards into the given container element.
     * @param {Array<object>} plans
     * @param {HTMLElement} container
     * @param {function(number|string, HTMLElement): void} onSelectFn
     * @returns {void}
     */
    function _suRenderPlanCards(plans, container, onSelectFn) {
        container.innerHTML = '';
        var grid = document.createElement('div');
        grid.className = 'su-plan-grid';

        plans.forEach(function (plan) {
            var price  = parseFloat(plan.Price || 0);
            var isFree = (price <= 0);
            var cycle  = (plan.BillingCycle || '').toLowerCase();

            var features = [];
            try { features = JSON.parse(plan.FeaturedModules || '[]'); } catch (e) {}

            var card = document.createElement('div');
            card.className = 'su-plan-card';
            card.setAttribute('data-plan-uid', plan.SectorPlanUID);
            card.setAttribute('data-cycle', cycle);
            card.setAttribute('tabindex', '0');

            var priceHtml = isFree
                ? '<span class="sp-free">Free</span>'
                : '<span class="sp-cur">â‚¹</span><span class="sp-amt">' + Math.round(price).toLocaleString('en-IN') + '</span>';

            /* 0 means unlimited (infinity mode); null/undefined means not applicable */
            var maxUsers    = plan.MaxUsers    != null ? parseInt(plan.MaxUsers)    : -1;
            var maxBranches = plan.MaxBranches != null ? parseInt(plan.MaxBranches) : -1;
            var durDays     = plan.DurationDays != null ? parseInt(plan.DurationDays) : -1;

            var metaHtml = '';
            if (maxUsers >= 0) {
                metaHtml += maxUsers === 0
                    ? '<span><i class="ph ph-infinity"></i> Unlimited users</span>'
                    : '<span><i class="ph ph-user"></i> Up to ' + maxUsers + ' user' + (maxUsers === 1 ? '' : 's') + '</span>';
            }
            if (maxBranches >= 0) {
                metaHtml += maxBranches === 0
                    ? '<span><i class="ph ph-infinity"></i> Unlimited branches</span>'
                    : '<span><i class="ph ph-buildings"></i> Up to ' + maxBranches + (maxBranches === 1 ? ' branch' : ' branches') + '</span>';
            }
            if (durDays >= 0) {
                var durIcon  = durDays === 0 ? 'ph-infinity' : 'ph-clock';
                var durLabel = durDays === 0 ? 'Lifetime' : (durDays >= 365 ? Math.round(durDays / 365) + ' yr' : durDays + ' days');
                metaHtml += '<span><i class="ph ' + durIcon + '"></i> ' + durLabel + '</span>';
            }

            var infoBtnHtml = features.length > 0
                ? '<button class="su-plan-info-btn" type="button" aria-label="View included features" title="What\'s included"><i class="ph ph-info"></i></button>'
                : '';

            card.innerHTML =
                '<div class="su-plan-card-top">' +
                    '<div class="su-plan-check"><i class="ph ph-check"></i></div>' +
                    '<div class="su-plan-card-name">' + _suEscape(plan.PlanName || 'Plan') +
                        (isFree ? '<span class="su-plan-free-badge">Free</span>' : '') +
                    '</div>' +
                    infoBtnHtml +
                '</div>' +
                '<div class="su-plan-card-cycle">' + _suEscape(plan.BillingCycle || '') + '</div>' +
                '<div class="su-plan-card-price">' + priceHtml + '</div>' +
                (metaHtml ? '<div class="su-plan-card-meta">' + metaHtml + '</div>' : '');

            $(card).on('click', function () { onSelectFn(plan.SectorPlanUID, card); });
            $(card).on('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); onSelectFn(plan.SectorPlanUID, card); }
            });

            if (features.length > 0) {
                $(card).find('.su-plan-info-btn').on('click', function (e) {
                    e.stopPropagation();
                    _suOpenFeatModal(plan.PlanName, cycle, features);
                });
            }

            grid.appendChild(card);
        });

        container.appendChild(grid);
    }

    /* â”€â”€ Features modal â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */

    /** @returns {void} */
    function _suEnsureFeatModal() {
        if (document.getElementById('suFeatModal')) return;
        $('body').append(
            '<div class="su-feat-backdrop" id="suFeatBackdrop"></div>' +
            '<div class="su-feat-modal" id="suFeatModal" role="dialog" aria-modal="true">' +
                '<div class="su-feat-modal-header">' +
                    '<div class="su-feat-modal-title">' +
                        '<div id="suFeatModalName"></div>' +
                        '<div class="su-feat-modal-sub" id="suFeatModalSub"></div>' +
                    '</div>' +
                    '<button class="su-feat-modal-close" id="suFeatModalClose" type="button" aria-label="Close"><i class="ph ph-x"></i></button>' +
                '</div>' +
                '<div class="su-feat-modal-div"></div>' +
                '<ul class="su-feat-modal-list" id="suFeatModalList"></ul>' +
            '</div>'
        );
        $('#suFeatBackdrop, #suFeatModalClose').on('click', _suCloseFeatModal);
        $(document).on('keydown.suFeatModal', function (e) {
            if (e.key === 'Escape') _suCloseFeatModal();
        });
    }

    /**
     * @param {string} planName
     * @param {string} cycle
     * @param {Array}  features
     * @returns {void}
     */
    function _suOpenFeatModal(planName, cycle, features) {
        _suEnsureFeatModal();
        $('#suFeatModalName').text(planName);
        $('#suFeatModalSub').text("What's included");
        $('#suFeatModal').attr('data-cycle', cycle);

        var listHtml = '';
        $.each(features, function (_, fm) {
            if (fm.name) {
                var cls = fm.highlight ? ' su-feat-highlight' : '';
                listHtml += '<li class="su-feat-item' + cls + '"><i class="ph ph-check-circle"></i>' + _suEscape(fm.name) + '</li>';
            } else if (fm.includes) {
                listHtml += '<li class="su-feat-item su-feat-includes"><i class="ph ph-plus-circle"></i>Everything in ' + _suEscape(fm.includes) + '</li>';
            }
        });
        $('#suFeatModalList').html(listHtml);
        $('#suFeatBackdrop, #suFeatModal').addClass('open');
    }

    /** @returns {void} */
    function _suCloseFeatModal() {
        $('#suFeatBackdrop, #suFeatModal').removeClass('open');
    }

    /**
     * Marks a plan card as selected and stores the UID.
     * @param {number|string} uid
     * @param {HTMLElement} cardEl
     * @returns {void}
     */
    function _suSelectPlan(uid, cardEl) {
        document.querySelectorAll('.su-plan-card').forEach(function (c) { c.classList.remove('selected'); });
        cardEl.classList.add('selected');
        document.getElementById('suSectorPlanUID').value = uid;
        _syncSubmitBtn();
    }

    /**
     * @param {string} str
     * @returns {string}
     */
    function _suEscape(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    /* â”€â”€ Submit â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    /**
     * @param {string} orgName
     * @returns {void}
     */
    function suShowSuccess(orgName) {
        showUIBlock('Account created! Taking you to your dashboardâ€¦');
    }

    /**
     * @returns {void}
     */
    function suShowProcessing() {
        showUIBlock('Creating your accountâ€¦');
        document.getElementById('suSubmitBtn').disabled = true;
        var backBtn = document.querySelector('#suFormStep3 .su-btn-ghost');
        if (backBtn) backBtn.disabled = true;
        var loginLink = document.getElementById('suLoginLink');
        if (loginLink) loginLink.style.pointerEvents = 'none';
    }

    /**
     * @returns {void}
     */
    function suHideProcessing() {
        hideUIBlock();
        $('#suSubmitBtn').prop('disabled', false);
        $('#suFormStep3 .su-btn-ghost').prop('disabled', false);
        $('#suLoginLink').css('pointerEvents', '');
    }

    window.suSubmit = function () {
        hideAlert();

        var planUID = parseInt($('#suSectorPlanUID').val() || '0', 10);
        if (planUID <= 0) {
            showAlert('Please select a plan to continue.');
            return;
        }

        suShowProcessing();

        var stateParts = $('#suState').val().split('|');
        var payload = {
            OrgName:         $('#suOrgName').val().trim(),
            BrandName:       $('#suBrandName').val().trim(),
            ShortCode:       $('#suShortCode').val().trim().toUpperCase(),
            CountryCode:     $('#suOrgCountryCode').val(),
            OrgMobile:       $('#suOrgMobile').val().replace(/\D/g, ''),
            OrgEmail:        $('#suOrgEmail').val().trim(),
            StateCode:       stateParts[0] || '',
            StateName:       stateParts[1] || '',
            TimezoneUID:     parseInt($('#suTimezone').val() || '0', 10),
            GSTIN:           $('#suGSTIN').val().trim(),
            AddrLine1:       $('#suAddrLine1').val().trim(),
            AddrLine2:       ($('#suAddrLine2').val() || '').trim(),
            AddrCity:        ($('#suAddrCity').val() || '').trim(),
            AddrPincode:     ($('#suAddrPincode').val() || '').replace(/\D/g, ''),
            AdminFirstName:  $('#suFirstName').val().trim(),
            AdminLastName:   $('#suLastName').val().trim(),
            AdminUsername:   $('#suUsername').val().trim().toLowerCase(),
            AdminPassword:   $('#suPassword').val(),
            ConfirmPassword: $('#suConfirmPassword').val(),
            SectorPlanUID:   planUID,
        };

        $.ajax({
            url         : '<?php echo site_url('signup/doSignup'); ?>',
            method      : 'POST',
            contentType : 'application/json',
            data        : JSON.stringify(payload),
            success     : function (resp) {
                if (resp.Error) {
                    suHideProcessing();
                    showAlert(resp.Message || 'Registration failed. Please try again.');
                    return;
                }
                suShowSuccess($('#suOrgName').val().trim());
                var isPaid      = !!(resp.Data && resp.Data.IsPaidPlan);
                var checkoutUrl = resp.Data && resp.Data.CheckoutUrl;
                window.location.href = checkoutUrl
                    ? checkoutUrl
                    : isPaid
                        ? '<?php echo base_url('subscribe'); ?>'
                        : '<?php echo base_url('dashboard'); ?>';
            },
            error       : function () {
                suHideProcessing();
                showAlert('A network error occurred. Please try again.');
            },
        });
    };

    /* â”€â”€ Google One Tap â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
    <?php if (!empty(getenv('GOOGLE_CLIENT_ID'))): ?>
    var _suGoogleClientId  = <?php echo json_encode(getenv('GOOGLE_CLIENT_ID')); ?>;
    /**
     * Called by Google Identity Services when an account is selected.
     * Routes through CI3 so the JWT cookie is set server-side (HttpOnly).
     * @param {{credential: string}} response
     * @returns {void}
     */
    function _onGoogleCredential(response) {
        var credential = response.credential || '';
        if (!credential) return;
        showUIBlock('Connecting to Googleâ€¦');
        var planUID = parseInt($('#suSectorPlanUID').val() || '0', 10) || 0;
        $.ajax({
            url         : '<?php echo base_url('signup/doGoogleAuth'); ?>',
            method      : 'POST',
            contentType : 'application/json',
            data        : JSON.stringify({ credential: credential, SectorPlanUID: planUID }),
            success     : function (resp) {
                if (resp.Error) {
                    hideUIBlock();
                    showAlert(resp.Message || 'Google sign-in failed. Please try again.');
                    return;
                }
                window.location.href = resp.CheckoutUrl
                    ? resp.CheckoutUrl
                    : '<?php echo rtrim(base_url(), '/'); ?>/' + (resp.Redirect || 'dashboard');
            },
            error       : function () {
                hideUIBlock();
                showAlert('Google sign-in failed. Please try again.');
            },
        });
    }

    function _initGoogleOneTap() {
        if (!window.google || !window.google.accounts) return;
        google.accounts.id.initialize({
            client_id:             _suGoogleClientId,
            callback:              _onGoogleCredential,
            context:               'signup',
            cancel_on_tap_outside: true,
        });
        google.accounts.id.prompt();
    }

    /**
     * Triggered by the "Sign up with Google" button.
     * Uses One Tap prompt to get the credential, falling back to OAuth redirect.
     * @returns {void}
     */
    window.suTriggerGoogle = function () {
        if (window.google && window.google.accounts) {
            google.accounts.id.prompt(function (notification) {
                if (notification.isNotDisplayed() || notification.isSkippedMoment()) {
                    showUIBlock('Connecting to Googleâ€¦');
                    window.location.href = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/auth/google'; ?>?src=signup';
                }
            });
        } else {
            showUIBlock('Connecting to Googleâ€¦');
            window.location.href = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/auth/google'; ?>?src=signup';
        }
    };

    /* Wait for the async Google script, then initialise */
    window._suGoogleReady = _initGoogleOneTap;
    <?php endif; ?>

}());

/* Preload the overlay logo so it's in cache before the overlay opens */
(function() {
    var _img = new Image();
    _img.src = 'https://pub-bb40942a33344637936ade1f3800ff8b.r2.dev/Global/favicon_io/android-chrome-512x512-1.png';
}());
</script>

<!-- Google Identity Services (One Tap) -->
<?php if (!empty(getenv('GOOGLE_CLIENT_ID'))): ?>
<script src="https://accounts.google.com/gsi/client" async defer onload="window._suGoogleReady && window._suGoogleReady()"></script>
<?php endif; ?>

</body>
</html>

