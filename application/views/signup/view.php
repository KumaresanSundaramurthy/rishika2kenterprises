<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $_homeUrl = rtrim(preg_replace('#/app/?$#', '', rtrim(base_url(), '/')), '/') . '/'; ?>

<?php $pageTitle = 'Sign Up'; $this->load->view('login/header', ['pageTitle' => $pageTitle]); ?>

<link rel="stylesheet" href="/assets/css/signup-flow.css">
<style>
/* Freeze the body so the admin theme's main.js cannot shift the layout */
html, body {
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    height: 100% !important;
}
</style>

<div class="su-root">

    <!-- ── LEFT PANEL ── -->
    <div class="su-brand">
        <div class="su-rain-canvas" id="suRainCanvas"></div>

        <a href="<?php echo $_homeUrl; ?>" class="su-home-link" title="Back to homepage">
            <i class="ph ph-arrow-left"></i>
            Home
        </a>

        <div class="su-brand-content">

            <p class="su-brand-tagline">Start managing your <em>business</em> the smarter way</p>
            <p class="su-brand-sub">One platform for invoicing, inventory, purchases, accounting, and your entire team.</p>

            <div class="su-brand-features">
                <div class="su-feat-item"><span class="su-feat-dot"></span>Multi-branch inventory &amp; transactions</div>
                <div class="su-feat-item"><span class="su-feat-dot"></span>GST-ready invoicing &amp; reports</div>
                <div class="su-feat-item"><span class="su-feat-dot"></span>Role-based access for your team</div>
                <div class="su-feat-item"><span class="su-feat-dot"></span>Real-time accounting &amp; P&amp;L</div>
            </div>
        </div>
    </div>

    <!-- ── RIGHT FORM PANEL ── -->
    <div class="su-form-panel" style="position:relative;">

        <!-- Language switcher pill -->
        <div class="su-lang-switch" id="suLangSwitch">
            <button class="su-lang-trigger" id="suLangTrigger" type="button" aria-label="Switch language">
                <span id="suLangLabel">En</span>
                <i class="ph ph-caret-down su-lang-chevron"></i>
            </button>
            <div class="su-lang-dropdown" id="suLangDropdown">
                <button class="su-lang-opt su-lang-active" data-lang="en" type="button">&#127760; English</button>
                <button class="su-lang-opt" data-lang="ta" type="button">&#127760; Tamil (த)</button>
            </div>
        </div>

        <div class="su-form-wrap">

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
                <i class="ph ph-warning-circle" style="font-size:1.1rem;flex-shrink:0;margin-top:1px;"></i>
                <span id="suAlertText"></span>
            </div>

            <!-- ── STEP 1: ORGANISATION ── -->
            <div id="suFormStep1">
                <h2 class="su-step-title">Organisation Details</h2>
                <p class="su-step-hint">Basic information about your business.</p>

                <!-- Google One Tap fill -->
                <?php if (!empty(getenv('GOOGLE_CLIENT_ID'))): ?>
                <div id="suGoogleWrap" style="margin-bottom:1.25rem;">
                    <button type="button" id="suGoogleFillBtn" onclick="suTriggerGoogle()" style="width:100%;display:flex;align-items:center;justify-content:center;gap:0.7rem;padding:0.68rem 1rem;border-radius:8px;border:1px solid rgba(96,165,200,0.22);background:rgba(255,255,255,0.04);color:#c8dff0;font-size:var(--r2k-text-88);font-weight:500;cursor:pointer;font-family:inherit;transition:all 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.08)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                        <svg width="17" height="17" viewBox="0 0 18 18" style="flex-shrink:0;"><path fill="#4285F4" d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"/><path fill="#34A853" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/><path fill="#FBBC05" d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z"/><path fill="#EA4335" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 6.29C4.672 4.163 6.656 3.58 9 3.58z"/></svg>
                        Sign up with Google
                    </button>
                </div>
                <div style="display:flex;align-items:center;gap:0.7rem;margin-bottom:1.25rem;">
                    <div style="flex:1;height:1px;background:rgba(96,165,200,0.13);"></div>
                    <span class="su-or-divider" style="font-size:var(--r2k-text-sm);color:rgba(160,190,215,0.38);white-space:nowrap;">or fill manually</span>
                    <div style="flex:1;height:1px;background:rgba(96,165,200,0.13);"></div>
                </div>
                <?php endif; ?>

                <div class="su-field-row" style="grid-template-columns: 1fr 140px;">
                    <div class="su-field">
                        <label class="su-label" for="suOrgName">Organisation Name</label>
                        <input type="text" id="suOrgName" name="OrgName" class="su-input" placeholder="e.g. Rishika 2K Enterprises" autocomplete="off" maxlength="150">
                        <div class="su-field-err" id="suOrgNameErr"></div>
                    </div>
                    <div class="su-field">
                        <label class="su-label" for="suShortCode">Short Code</label>
                        <input type="text" id="suShortCode" name="ShortCode" class="su-input" placeholder="ABC" maxlength="3" autocomplete="off" style="text-transform:uppercase;letter-spacing:0.15em;font-weight:600;">
                        <div class="su-field-hint">3 letters · org prefix</div>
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

                <div class="su-field">
                    <label class="su-label" for="suState">State</label>
                    <select id="suState" name="State" class="su-input">
                        <option value="">Select state...</option>
                    </select>
                    <div class="su-field-err" id="suStateErr"></div>
                </div>

                <div class="su-field">
                    <label class="su-label" for="suTimezone">Timezone</label>
                    <select id="suTimezone" name="suTimezone" class="su-input">
                        <option value="">Select timezone...</option>
                    </select>
                    <div class="su-field-err" id="suTimezoneErr"></div>
                </div>

                <div class="su-field">
                    <label class="su-label" for="suGSTIN">GSTIN <span class="su-optional">(optional)</span></label>
                    <input type="text" id="suGSTIN" name="GSTIN" class="su-input" placeholder="22AAAAA0000A1Z5" autocomplete="off" maxlength="15" style="text-transform:uppercase;">
                    <div class="su-field-err" id="suGSTINErr"></div>
                    <div class="su-field-ok" id="suGSTINOk">GSTIN is available</div>
                </div>

                <div class="su-btn-row">
                    <button type="button" class="su-btn su-btn-primary" id="suNextBtn" onclick="suNextStep()" disabled>
                        Next <i class="ph ph-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── STEP 2: ADDRESS DETAILS (shown only when no GSTIN) ── -->
            <div id="suFormStepAddr" style="display:none;">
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
                        <select id="suAddrCity" name="AddrCity" class="su-input">
                            <option value="">Select city…</option>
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
                        <i class="ph ph-arrow-left"></i> Back
                    </button>
                    <button type="button" class="su-btn su-btn-primary" id="suNextAddrBtn" onclick="suNextStepAddr()" disabled>
                        Next <i class="ph ph-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── STEP 3: ADMIN ACCOUNT ── -->
            <div id="suFormStep2" style="display:none;">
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
                            At least 1 uppercase letter (A–Z)
                        </li>
                        <li class="su-pw-criterion" id="suCritLower">
                            <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                            At least 1 lowercase letter (a–z)
                        </li>
                        <li class="su-pw-criterion" id="suCritNum">
                            <span class="su-crit-icon"><i class="ph ph-minus"></i></span>
                            At least 1 number (0–9)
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
                        <button type="button" class="su-pw-toggle" onclick="suTogglePw('suConfirmPassword', this)" tabindex="-1">
                            <i class="ph ph-eye-slash"></i>
                        </button>
                    </div>
                    <div class="su-field-err" id="suConfirmPasswordErr"></div>
                    <div class="su-field-ok" id="suConfirmPasswordOk">Passwords match</div>
                </div>

                <div class="su-btn-row">
                    <button type="button" class="su-btn su-btn-ghost" onclick="suPrevStep()">
                        <i class="ph ph-arrow-left"></i> Back
                    </button>
                    <button type="button" class="su-btn su-btn-primary" id="suNextStep2Btn" onclick="suNextStep2()" disabled>
                        <span id="suNextStep2Label">Next</span>
                        <i class="ph ph-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- ── STEP 3: SELECT PLAN ── -->
            <div id="suFormStep3" style="display:none;">
                <h2 class="su-step-title" id="suStep3Title">Select Your Plan</h2>
                <p class="su-step-hint" id="suStep3Hint">Choose the plan that fits your business.</p>

                <!-- Plan loading state -->
                <div id="suPlansLoading" class="su-plans-loading">
                    <i class="ph ph-spinner-gap ph-spin"></i>
                    <span>Loading plans…</span>
                </div>

                <!-- Plan cards container -->
                <div id="suPlanCards" style="display:none;"></div>

                <!-- Plan error -->
                <div id="suPlansError" style="display:none;text-align:center;padding:1.5rem 0;color:rgba(248,113,113,0.8);font-size:0.84rem;">
                    <i class="ph ph-warning-circle" style="font-size:1.3rem;display:block;margin-bottom:0.4rem;"></i>
                    <span id="suPlansErrorText">Could not load plans. Please go back and try again.</span>
                </div>

                <input type="hidden" id="suSectorPlanUID" name="SectorPlanUID" value="0">

                <div class="su-btn-row" style="margin-top:1.25rem;">
                    <button type="button" class="su-btn su-btn-ghost" onclick="suPrevStep2()">
                        <i class="ph ph-arrow-left"></i> Back
                    </button>
                    <button type="button" class="su-btn su-btn-primary" id="suSubmitBtn" onclick="suSubmit()" disabled>
                        <span id="suSubmitLabel">Create Account</span>
                        <i class="ph ph-check-circle" id="suSubmitIcon"></i>
                        <i class="ph ph-spinner-gap ph-spin" id="suSubmitLoader" style="display:none;"></i>
                    </button>
                </div>
            </div>

            <!-- ── SUCCESS SCREEN ── -->
            <div class="su-success" id="suSuccess">
                <div class="su-success-icon"><i class="ph ph-envelope"></i></div>
                <h2 class="su-success-title">Verify your email</h2>
                <p class="su-success-msg">
                    Your organisation account has been created successfully!<br><br>
                    We've sent a verification link to<br>
                    <strong id="suSuccessEmail"></strong><br><br>
                    Please check your inbox and click the link to verify your email address.<br>
                    <span style="color:rgba(248,113,113,0.9);font-size:var(--r2k-text-82);">
                        You will not be able to log in until your email is verified.
                    </span>
                </p>
                <a href="<?= site_url('login') ?>" class="su-btn su-btn-primary" style="display:inline-flex;text-decoration:none;justify-content:center;">
                    <i class="ph ph-sign-in"></i> Go to Sign In
                </a>
            </div>

            <p class="su-login-link" id="suLoginLink">
                Already have an account? <a href="<?= site_url('login') ?>">Sign in</a>
            </p>

        </div>
    </div>
</div>

<script src="/assets/js/services/upstash-service.js"></script>
<script src="/js/common/global-overlay.js"></script>
<script>
var global_services_url   = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/'; ?>';
var PublicServiceToken    = '<?php echo getenv('PUBLIC_SERVICE_TOKEN') ?: ''; ?>';
(function () {

    /* ── Language switcher ─────────────────────────────────────────── */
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
            hintShortCode:     '3 letters · org prefix',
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
            stepOrg:          'நிறுவனம்',
            stepAddr:          'முகவரி',
            stepAdmin:         'நிர்வாகி',
            stepPlan:          'திட்டம் தேர்வு',
            titleOrg:          'நிறுவன விவரங்கள்',
            hintOrg:           'உங்கள் வணிகம் பற்றிய அடிப்படை தகவல்.',
            titleAddr:         'முகவரி விவரங்கள்',
            hintAddr:          'உங்கள் நிறுவனத்தின் பில்லிங் முகவரி.',
            titleAdmin:        'நிர்வாகி கணக்கு',
            hintAdmin:         'இந்த கணக்கிற்கு உங்கள் நிறுவனத்தில் முழு அணுகல் இருக்கும்.',
            titlePlan:         'உங்கள் திட்டத்தை தேர்வு செய்யுங்கள்',
            hintPlan:          'உங்கள் வணிகத்திற்கு ஏற்ற திட்டத்தை தேர்ந்தெடுக்கவும்.',
            btnNext:           'அடுத்தது',
            btnCreate:         'கணக்கை உருவாக்கு',
            btnBack:           'திரும்பு',
            btnSignin:         'ஏற்கனவே கணக்கு உள்ளதா?',
            btnSigninLink:     'உள்நுழைக',
            labelOrgName:      'நிறுவனத்தின் பெயர்',
            labelShortCode:    'குறுகிய குறியீடு',
            hintShortCode:     '3 எழுத்துகள் · org முன்னொட்டு',
            labelBrandName:    'வணிக பெயர்',
            hintBrandName:     'நிறுவன பெயரிலிருந்து வேறுபட்டால் காட்சி பெயர்',
            labelMobile:       'கைபேசி எண்',
            labelEmail:        'மின்னஞ்சல் முகவரி',
            labelState:        'மாநிலம்',
            labelTimezone:     'நேர மண்டலம்',
            labelGSTIN:        'ஜிஎஸ்டிஐஎன்',
            labelLine1:        'முகவரி வரி 1',
            labelLine2:        'முகவரி வரி 2',
            labelCity:         'நகரம்',
            labelPincode:      'பின் குறியீடு',
            labelFirstName:    'முதல் பெயர்',
            labelLastName:     'கடைசி பெயர்',
            labelUsername:     'பயனர்பெயர்',
            labelPassword:     'கடவுச்சொல்',
            labelConfirm:      'கடவுச்சொல்லை உறுதிப்படுத்தவும்',
            optional:          '(விருப்பமானது)',
            orFill:            'அல்லது கைமுறையாக நிரப்பவும்',
            phOrgName:         'எ.கா. ரிஷிகா 2கே எண்டர்பிரைசஸ்',
            phShortCode:       'ABC',
            phBrandName:       'எ.கா. ரிஷிகா என்டர்பிரைசஸ்',
            phMobile:          '10-இலக்க எண்',
            phEmail:           'admin@company.com',
            phStateSelect:     'மாநிலத்தைத் தேர்ந்தெடுக்கவும்...',
            phTimezoneSelect:  'நேர மண்டலத்தைத் தேர்ந்தெடுக்கவும்...',
            phGSTIN:           '22AAAAA0000A1Z5',
            phLine1:           'கட்டிட எண், தெரு பெயர்',
            phLine2:           'பகுதி, அடையாளச்சின்னம்',
            phCity:            'நகரம்',
            phPincode:         '600001',
            phFirstName:       'முதல் பெயர்',
            phLastName:        'கடைசி பெயர்',
            phUsername:        'உள்நுழைய பயன்படுகிறது',
            phPassword:        'குறைந்தது 8 எழுத்துகள்',
            phConfirm:         'கடவுச்சொல்லை மீண்டும் உள்ளிடவும்',
        }
    };

    function _suApplyI18n(lang) {
        var s   = _suStrings[lang] || _suStrings.en;
        var txt = function (sel, val) { var el = document.querySelector(sel); if (el) el.textContent = val; };
        /* Set a label that may contain an (optional) span — replaces text node only */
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
                labelEl.textContent = lang === 'ta' ? 'த' : 'En';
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

    /* ── State ─────────────────────────────────────────────────────── */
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

    /* States loaded from Upstash global cache — key: r2k-loc-states */

    /* ── Auto-trim / strip spaces on paste, drop, blur ─────────────── */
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

    /* ── ShortCode + BrandName: auto-suggest from org name ─────────── */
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

    /* ── Populate state dropdown from Upstash global cache ─────────── */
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

    /* ── Timezone data — loaded async from Upstash / NestJS fallback ── */
    /* Key: r2k-loc-timezone-all (plain get), each row: {TimezoneUID, Timezone, GmtOffset} */
    var _suTimezones = [];

    /* ── Populate timezone dropdown ─────────────────────────────────── */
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
        /* Step 1: Upstash cache hit — instant */
        UpstashService.get(UpstashService.globalKey('loc-timezone-all')).then(function (cached) {
            if (Array.isArray(cached) && cached.length) {
                _fillTimezoneDropdown(cached);
                return;
            }
            /* Step 2: cache miss — call NestJS directly + write cache */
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

    /* ── Auto-select timezone from browser after page load ──────────── */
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

        /* Strategy 3: UTC offset match — handles legacy names like Asia/Calcutta → GMT +05:30 */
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

    /* ── CSS rain ──────────────────────────────────────────────────── */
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

    /* ── Helpers ───────────────────────────────────────────────────── */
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

    /* ── Step navigation ───────────────────────────────────────────── */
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

    /* Address step → Org */
    window.suPrevStepAddr = function () {
        currentStep = 1;
        document.getElementById('suFormStepAddr').style.display = 'none';
        document.getElementById('suFormStep1').style.display = '';
        document.getElementById('suStep1Ind').className = 'su-step active';
        document.getElementById('suStepAddrInd').className = 'su-step';
        hideAlert();
    };

    /* Address step → Admin */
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

    /* Admin → back (either Address or Org depending on flow) */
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

    /* Admin → Plan */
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

    /* Plan → Admin */
    window.suPrevStep2 = function () {
        currentStep = 3;
        document.getElementById('suFormStep3').style.display = 'none';
        document.getElementById('suFormStep2').style.display = '';
        document.getElementById('suStep2Ind').className = 'su-step active';
        document.getElementById('suStep3Ind').className = 'su-step';
        hideAlert();
    };

    /* ── Enter key → active step's Next / Submit button ───────── */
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

    /* ── Step 1 validation ─────────────────────────────────────────── */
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
            showErr('suShortCode', 'Short code must be exactly 3 letters (A–Z).');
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

    /* ── Step 2 validation ─────────────────────────────────────────── */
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

    /* ── Auto-suggest username ─────────────────────────────────────── */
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

    /* ── Async checks ──────────────────────────────────────────────── */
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

    /* ── Password strength ─────────────────────────────────────────── */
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

    /* ── Password criteria checker ─────────────────────────────────── */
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

    /* ── Block paste / drag-drop on password fields ───────────────── */
    ['suPassword', 'suConfirmPassword'].forEach(function (id) {
        var el = document.getElementById(id);
        ['paste', 'drop', 'dragover'].forEach(function (evt) {
            el.addEventListener(evt, function (e) { e.preventDefault(); });
        });
    });

    /* ── Live password match check ─────────────────────────────────── */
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

    /* ── Password toggle ───────────────────────────────────────────── */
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

    /* ── GSTIN auto-uppercase + uniqueness check ───────────────────── */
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

    /* ── City dropdown loader ───────────────────────────────────────── */
    /**
     * Populates the city dropdown from an array of {name} objects.
     * @param {Array} cities
     * @returns {void}
     */
    function _suPopulateCities(cities) {
        var sel = document.getElementById('suAddrCity');
        if (!sel) return;
        sel.innerHTML = '<option value="">Select city…</option>';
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
     * Loads cities for the currently selected state — checks Upstash first, falls back to server.
     * @returns {void}
     */
    function _suLoadAddressCities() {
        var stateVal = (document.getElementById('suState').value || '');
        var sel      = document.getElementById('suAddrCity');
        if (!sel) return;

        var stateISO2 = stateVal ? stateVal.split('|')[0] : '';
        if (!stateISO2) {
            sel.innerHTML = '<option value="">— Select a state first —</option>';
            _syncAddrBtn();
            return;
        }

        sel.innerHTML = '<option value="">Loading cities…</option>';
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

    /* ── Address field sync ────────────────────────────────────────── */
    ['suAddrLine1', 'suAddrPincode'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('input', _syncAddrBtn);
    });
    var _addrCitySel = document.getElementById('suAddrCity');
    if (_addrCitySel) _addrCitySel.addEventListener('change', _syncAddrBtn);

    /* ── Plan loading ──────────────────────────────────────────────── */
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

        showUIBlock('Loading plans…');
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
                : '<span class="sp-cur">₹</span><span class="sp-amt">' + Math.round(price).toLocaleString('en-IN') + '</span>';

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

    /* ── Features modal ───────────────────────────────────────────────── */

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

    /* ── Submit ────────────────────────────────────────────────────── */
    /**
     * @param {string} orgName
     * @returns {void}
     */
    function suShowSuccess(orgName) {
        showUIBlock('Account created! Taking you to your dashboard…');
    }

    /**
     * @returns {void}
     */
    function suShowProcessing() {
        showUIBlock('Creating your account…');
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

    /* ── Google One Tap ───────────────────────────────────────────── */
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
        showUIBlock('Connecting to Google…');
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
                    showUIBlock('Connecting to Google…');
                    window.location.href = '<?php echo rtrim(getenv('SERVICES_PUBLIC_URL') ?: getenv('SERVICES_BASE_URL') ?: '', '/') . '/api/auth/google'; ?>?src=signup';
                }
            });
        } else {
            showUIBlock('Connecting to Google…');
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
