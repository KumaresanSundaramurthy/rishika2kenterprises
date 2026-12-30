<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$_initTopTab    = $InitTopTab    ?? 'general';
$_initSubPaneId = $InitSubPaneId ?? 'tab-general';
$_isGeneral     = $_initTopTab === 'general';
$_isTxn         = $_initTopTab === 'transaction';
$gsMobileTheme  = $GenSettings->MobileTheme ?? 'classic';
if (!in_array($gsMobileTheme, ['classic', 'ocean', 'violet', 'sunset'], true)) { $gsMobileTheme = 'classic'; }
$gsFontFamily   = $GenSettings->fontFamily ?? ($JwtData->GenSettings->fontFamily ?? 'public-sans');
$appFontOptions = [
    'public-sans' => [
        'name'    => 'Public Sans',
        'family'  => "'Public Sans', 'Noto Sans Tamil', sans-serif",
        'badge'   => 'Default',
        'desc'    => 'Neutral, classic ERP readability',
        'cdn'     => '',
    ],
    'plus-jakarta-sans' => [
        'name'    => 'Plus Jakarta Sans',
        'family'  => "'Plus Jakarta Sans', 'Noto Sans Tamil', sans-serif",
        'badge'   => 'Recommended',
        'desc'    => 'Warm, modern executive SaaS feel',
        'cdn'     => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap',
    ],
    'inter' => [
        'name'    => 'Inter',
        'family'  => "'Inter', 'Noto Sans Tamil', sans-serif",
        'badge'   => 'Free',
        'desc'    => 'Ultra-crisp fintech & dense data tables',
        'cdn'     => 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
    ],
    'dm-sans' => [
        'name'    => 'DM Sans',
        'family'  => "'DM Sans', 'Noto Sans Tamil', sans-serif",
        'badge'   => 'Free',
        'desc'    => 'Clean, minimal geometric product UI',
        'cdn'     => 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap',
    ],
    'manrope' => [
        'name'    => 'Manrope',
        'family'  => "'Manrope', 'Noto Sans Tamil', sans-serif",
        'badge'   => 'Free',
        'desc'    => 'Sharp, balanced modern typography',
        'cdn'     => 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap',
    ],
];
if (!array_key_exists($gsFontFamily, $appFontOptions)) { $gsFontFamily = 'public-sans'; }

$gsFontSizeOptions = [11, 12, 13, 14, 15, 16, 17, 18];
$gsFontSizeLabels  = [
    11 => 'Small',
    12 => 'Compact',
    13 => 'Default',
    14 => 'Medium',
    15 => 'Comfortable',
    16 => 'Large',
    17 => 'XL',
    18 => 'XXL',
];
$gsAppFontSize = (int)($GenSettings->appFontSize ?? ($JwtData->GenSettings->appFontSize ?? 13));
if (!in_array($gsAppFontSize, $gsFontSizeOptions, true)) { $gsAppFontSize = 13; }

$gsAppTheme   = $GenSettings->appTheme   ?? ($JwtData->GenSettings->appTheme   ?? 'light-indigo');
$gsAppAccent  = trim((string)($GenSettings->appAccent ?? ($JwtData->GenSettings->appAccent ?? '')));
$gsAppSidebar = $GenSettings->appSidebar ?? ($JwtData->GenSettings->appSidebar ?? 'dark');
$gsAppDensity = $GenSettings->appDensity ?? ($JwtData->GenSettings->appDensity ?? 'comfortable');
$gsAppRadius  = $GenSettings->appRadius  ?? ($JwtData->GenSettings->appRadius  ?? 'default');
$gsAppSurface = $GenSettings->appSurface ?? ($JwtData->GenSettings->appSurface ?? 'elevated');
$gsAppMode    = str_starts_with($gsAppTheme, 'dark-')
    ? 'dark'
    : (str_starts_with($gsAppTheme, 'moderate-') ? 'moderate' : 'light');
$gsIsCustomHex = (bool)preg_match('/^#[0-9a-fA-F]{6}$/', $gsAppAccent);
?>

<?php $this->load->view('common/header'); ?>

<!-- Layout wrapper -->
<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <!-- Layout container -->
        <div class="layout-page">

            <!-- Content wrapper -->
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <div class="container-xxl flex-grow-1">

                    <div class="card">

                        <!-- ============================================================
                             TOP-LEVEL HORIZONTAL TABS
                        ============================================================ -->
                        <div class="card-header border-bottom px-0 pt-0 pb-0">
                            <ul class="nav gs-top-tabs px-3 pt-3" id="gsTopTab" role="tablist">

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link gs-top-link<?php echo $_isGeneral ? ' active' : ''; ?>" id="toptab-general-settings-tab"
                                        data-bs-toggle="tab" data-bs-target="#toptab-general-settings"
                                        role="tab" aria-controls="toptab-general-settings" aria-selected="<?php echo $_isGeneral ? 'true' : 'false'; ?>"
                                        href="javascript:void(0);">
                                        <i class="ph ph-gear me-1"></i> <?php echo 'General'; ?>
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link gs-top-link<?php echo $_isTxn ? ' active' : ''; ?>" id="toptab-transaction-settings-tab"
                                        data-bs-toggle="tab" data-bs-target="#toptab-transaction-settings"
                                        role="tab" aria-controls="toptab-transaction-settings" aria-selected="<?php echo $_isTxn ? 'true' : 'false'; ?>"
                                        href="javascript:void(0);">
                                        <i class="ph ph-arrows-left-right me-1"></i> <?php echo 'Transaction'; ?>
                                    </a>
                                </li>

                            </ul>
                        </div>
                        <!-- / Top Tabs Header -->

                        <!-- TOP TAB CONTENT -->
                        <div class="tab-content p-0" id="gsTopTabContent">

                            <!-- ============================================================
                                 TOP TAB 1: General Settings
                            ============================================================ -->
                            <div class="tab-pane fade<?php echo $_isGeneral ? ' show active' : ''; ?>" id="toptab-general-settings" role="tabpanel" aria-labelledby="toptab-general-settings-tab">

                                <div class="row g-0">

                                    <!-- Left Side: Vertical Sub-Tabs -->
                                    <div class="col-md-3 border-end">
                                        <div class="nav flex-column nav-pills gs-nav-pills pb-3" id="genSettingsTab" role="tablist" aria-orientation="vertical">

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-general' ? ' active' : ''; ?> px-4 py-3" id="tab-general-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-general"
                                                role="tab" aria-controls="tab-general" aria-selected="<?php echo $_initSubPaneId === 'tab-general' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-sliders me-2"></i>General
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-product' ? ' active' : ''; ?> px-4 py-3" id="tab-product-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-product"
                                                role="tab" aria-controls="tab-product" aria-selected="<?php echo $_initSubPaneId === 'tab-product' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-cube me-2"></i>Product
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-appearance' ? ' active' : ''; ?> px-4 py-3" id="tab-appearance-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-appearance"
                                                role="tab" aria-controls="tab-appearance" aria-selected="<?php echo $_initSubPaneId === 'tab-appearance' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-palette me-2"></i>Appearances
                                            </a>

                                        </div>
                                    </div>
                                    <!-- / Left Side -->

                                    <!-- Right Side: Sub-Tab Content -->
                                    <div class="col-md-9">
                                        <div class="tab-content p-4" id="genSettingsTabContent">

                                            <!-- Sub-Tab 1: General -->
                                            <?php
                                            $gs              = $GenSettings ?? new stdClass();
                                            $gsCurrency      = htmlspecialchars($gs->CurrenySymbol   ?? '₹');
                                            $gsSerial        = !empty($gs->SerialNoDisplay);
                                            $gsRowLimit      = (int)($gs->RowLimit       ?? 10);
                                            $gsFYMonth       = (int)($gs->FYStartMonth   ?? 4);
                                            $gsEnableStorage = !empty($gs->EnableStorage);
                                            $gsMandatory     = !empty($gs->MandatoryStorage);
                                            $gsShowStats     = isset($gs->ShowStats)       ? !empty($gs->ShowStats)       : true;
                                            $gsStatsDefault  = isset($gs->StatsDefaultOpen) ? !empty($gs->StatsDefaultOpen) : true;
                                            $gsQtyMax        = (int)($gs->QtyMaxLength   ?? 6);
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-general' ? ' show active' : ''; ?>" id="tab-general" role="tabpanel" aria-labelledby="tab-general-tab">

                                                <?php
                                                // ── All derived variables for this tab ──────────────────
                                                $gsEnableAI     = ($gs->EnableAIAssistant ?? 'No') === 'Yes';
                                                $gsMaxShip      = (int)($gs->MaxShippingAddr ?? 3);
                                                $gsEmpPrefix    = htmlspecialchars($gs->EmpCodePrefix    ?? 'EMP');
                                                $gsEmpSeparator = $gs->EmpCodeSeparator ?? '-';
                                                $gsEmpDigits    = (int)($gs->EmpCodeDigits ?? 4);
                                                $formDateFormat  = $gs->FormDateFormat      ?? 'd-m-Y';
                                                $listDateFormat  = $gs->ListDateFormat      ?? 'd-m-Y';
                                                $printDateFormat = $gs->PrintDateFormat     ?? 'd-m-Y';
                                                $formDtFormat    = $gs->FormDateTimeFormat  ?? 'd-m-Y H:i';
                                                $listDtFormat    = $gs->ListDateTimeFormat  ?? 'd-m-Y H:i';
                                                $printDtFormat   = $gs->PrintDateTimeFormat ?? 'd-m-Y H:i';
                                                $dateFormatOptions = [
                                                    'd-m-Y' => '01-06-2026  (DD-MM-YYYY)',
                                                    'd/m/Y' => '01/06/2026  (DD/MM/YYYY)',
                                                    'Y-m-d' => '2026-06-01  (YYYY-MM-DD)',
                                                    'Y/m/d' => '2026/06/01  (YYYY/MM/DD)',
                                                    'd.m.Y' => '01.06.2026  (DD.MM.YYYY)',
                                                    'm/d/Y' => '06/01/2026  (MM/DD/YYYY)',
                                                    'd M Y' => '01 Jun 2026 (DD Mon YYYY)',
                                                ];
                                                $dtFormatOptions = [
                                                    'd-m-Y H:i'   => '01-06-2026 14:30  (24hr)',
                                                    'd/m/Y H:i'   => '01/06/2026 14:30  (24hr)',
                                                    'Y-m-d H:i'   => '2026-06-01 14:30  (24hr)',
                                                    'd M Y H:i'   => '01 Jun 2026 14:30 (24hr)',
                                                    'd-m-Y h:i A' => '01-06-2026 02:30 PM (12hr)',
                                                    'd/m/Y h:i A' => '01/06/2026 02:30 PM (12hr)',
                                                    'Y-m-d h:i A' => '2026-06-01 02:30 PM (12hr)',
                                                    'd M Y h:i A' => '01 Jun 2026 02:30 PM (12hr)',
                                                ];
                                                // Current FY period for display
                                                $fyNow    = (int)date('n');
                                                $fyYear   = (int)date('Y');
                                                if ($fyNow < $gsFYMonth) { $fyYear--; }
                                                $fyEndMonth = $gsFYMonth - 1 ?: 12;
                                                $fyEndYear  = ($gsFYMonth === 1) ? $fyYear : $fyYear + 1;
                                                $fyEndDay   = (int)date('t', mktime(0, 0, 0, $fyEndMonth, 1, $fyEndYear));
                                                $fyStartDate = date('d M Y', mktime(0, 0, 0, $gsFYMonth, 1, $fyYear));
                                                $fyEndDate   = date('d M Y', mktime(0, 0, 0, $fyEndMonth, $fyEndDay, $fyEndYear));
                                                $months = [1=>'January',2=>'February',3=>'March',4=>'April',5=>'May',6=>'June',
                                                           7=>'July',8=>'August',9=>'September',10=>'October',11=>'November',12=>'December'];
                                                $gsDefaultSal = (int)($gs->DefaultSalutationUID ?? 0);
                                                ?>

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">General Preferences</div>
                                                        <div class="text-muted small mb-0">Configure your application's basic display and regional preferences.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveGeneralSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="gsSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 1 — Regional & Currency
                                                ══════════════════════════════════════════════════ -->
                                                <p class="text-muted fw-semibold mb-2 r2k-text-sm" style="text-transform:uppercase;letter-spacing:.5px">Regional &amp; Currency</p>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Currency Symbol <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="gs_CurrenySymbol" name="CurrenySymbol"
                                                               placeholder="e.g. ₹" value="<?php echo $gsCurrency; ?>" maxlength="1" />
                                                        <div class="form-text">Single character representing your country's currency (e.g. ₹ India, $ USA, € Europe).</div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 2 — Financial Year  (Critical)
                                                ══════════════════════════════════════════════════ -->
                                                <div class="border border-warning rounded p-3 mb-3" style="background:rgba(255,193,7,.07);">
                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                        <i class="ph ph-calendar r2k-text-lg" style="color:#b45309"></i>
                                                        <span class="fw-bold r2k-text-90">Financial Year</span>
                                                        <span class="badge bg-label-warning ms-1 r2k-text-xs" style="letter-spacing:.3px">Critical Setting</span>
                                                    </div>
                                                    <p class="text-muted mb-3 r2k-text-md">
                                                        The month from which your financial year begins. Transaction sequence numbers (INV-001, PO-001 etc.)
                                                        reset to 1 when the new FY starts. <strong>Change this with caution</strong> — it affects
                                                        reporting, invoice numbering, and accounting period boundaries across the entire application.
                                                    </p>
                                                    <div class="row g-3 align-items-center">
                                                        <div class="col-md-5">
                                                            <label class="form-label fw-semibold mb-1">Start Month <span class="text-danger">*</span></label>
                                                            <select class="form-select" id="gs_FYStartMonth" name="FYStartMonth">
                                                                <?php foreach ($months as $num => $name): ?>
                                                                <option value="<?php echo $num; ?>" <?php echo $gsFYMonth === $num ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-7">
                                                            <div class="p-3 rounded border" style="background:rgba(255,255,255,.55);">
                                                                <div class="text-muted mb-1 r2k-text-sm" style="font-weight:600;text-transform:uppercase;letter-spacing:.4px">Current Financial Year</div>
                                                                <div class="fw-bold r2k-text-90" style="color:#b45309">
                                                                    <?php echo $fyStartDate; ?> &nbsp;&rarr;&nbsp; <?php echo $fyEndDate; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 3 — Display Preferences
                                                ══════════════════════════════════════════════════ -->
                                                <p class="text-muted fw-semibold mb-2 r2k-text-sm" style="text-transform:uppercase;letter-spacing:.5px">Display Preferences</p>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Rows Per Page</label>
                                                        <select class="form-select" id="gs_RowLimit" name="RowLimit">
                                                            <option value="10"  <?php echo $gsRowLimit === 10  ? 'selected' : ''; ?>>10</option>
                                                            <option value="25"  <?php echo $gsRowLimit === 25  ? 'selected' : ''; ?>>25</option>
                                                            <option value="50"  <?php echo $gsRowLimit === 50  ? 'selected' : ''; ?>>50</option>
                                                            <option value="100" <?php echo $gsRowLimit === 100 ? 'selected' : ''; ?>>100</option>
                                                        </select>
                                                        <div class="form-text">Default number of records shown per page in all list/table views.</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Default Salutation</label>
                                                        <select class="form-select" id="gs_DefaultSalutationUID" name="DefaultSalutationUID">
                                                            <option value="">— None —</option>
                                                            <?php foreach ($SalutationList ?? [] as $sal): ?>
                                                            <option value="<?php echo (int)$sal->SalutationUID; ?>" <?php echo $gsDefaultSal === (int)$sal->SalutationUID ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($sal->SalutationName); ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="form-text">Default salutation pre-selected when creating a new customer or vendor.</div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-check form-switch pt-1">
                                                            <input class="form-check-input" type="checkbox" role="switch"
                                                                   id="gs_SerialNoDisplay" name="SerialNoDisplay"
                                                                   <?php echo $gsSerial ? 'checked' : ''; ?>>
                                                            <label class="form-check-label fw-semibold" for="gs_SerialNoDisplay">Show Serial Number in Lists</label>
                                                        </div>
                                                        <div class="form-text ms-4 ps-2">Displays a row number (#1, #2…) as the first column in all list and table views for easy reference.</div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 4 & 5 — Date / DateTime Formats
                                                ══════════════════════════════════════════════════ -->
                                                <p class="gs-section-label">Date &amp; Time Formats</p>

                                                <!-- Date Formats sub-group -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="d-flex align-items-center gap-2 gs-group-label">
                                                        <i class="ph ph-calendar text-primary"></i>Date Formats
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Form Page</label>
                                                            <select class="form-select" id="FormDateFormat" name="FormDateFormat">
                                                                <?php foreach ($dateFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $formDateFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used in Create / Edit form date pickers.</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">List Page</label>
                                                            <select class="form-select" id="ListDateFormat" name="ListDateFormat">
                                                                <?php foreach ($dateFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $listDateFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used in list page date columns.</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Print / PDF</label>
                                                            <select class="form-select" id="PrintDateFormat" name="PrintDateFormat">
                                                                <?php foreach ($dateFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $printDateFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used in print templates &amp; PDF exports.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Date & Time Formats sub-group -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="d-flex align-items-center gap-2 gs-group-label">
                                                        <i class="ph ph-clock text-primary"></i>Date &amp; Time Formats
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Form Page</label>
                                                            <select class="form-select" id="FormDateTimeFormat" name="FormDateTimeFormat">
                                                                <?php foreach ($dtFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $formDtFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used for datetime fields in forms (e.g. created on).</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">List Page</label>
                                                            <select class="form-select" id="ListDateTimeFormat" name="ListDateTimeFormat">
                                                                <?php foreach ($dtFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $listDtFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used for datetime columns in list pages.</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Print / PDF</label>
                                                            <select class="form-select" id="PrintDateTimeFormat" name="PrintDateTimeFormat">
                                                                <?php foreach ($dtFormatOptions as $val => $lbl): ?>
                                                                <option value="<?php echo $val; ?>" <?php echo $printDtFormat === $val ? 'selected' : ''; ?>><?php echo htmlspecialchars($lbl); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text">Used for datetime in print templates &amp; PDFs.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 6 — Input Limits
                                                ══════════════════════════════════════════════════ -->
                                                <p class="text-muted fw-semibold mb-2 r2k-text-sm" style="text-transform:uppercase;letter-spacing:.5px">Input Limits</p>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Quantity Max Length</label>
                                                        <input type="number" class="form-control" id="gs_QtyMaxLength" name="QtyMaxLength"
                                                               min="1" max="15" value="<?php echo $gsQtyMax; ?>" />
                                                        <div class="form-text">Maximum digits allowed when entering a product quantity (e.g. 6 allows up to 999,999). Includes decimal digits.</div>
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Max Shipping Addresses</label>
                                                        <input type="number" class="form-control" id="gs_MaxShippingAddr" name="MaxShippingAddr"
                                                               min="1" max="5" value="<?php echo $gsMaxShip; ?>" />
                                                        <div class="form-text">Maximum shipping addresses allowed per organisation (1–5).</div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 7 — Features
                                                ══════════════════════════════════════════════════ -->
                                                <p class="text-muted fw-semibold mb-3 r2k-text-sm" style="text-transform:uppercase;letter-spacing:.5px">Features</p>

                                                <!-- Storage sub-group -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="fw-semibold mb-3 r2k-text-md">Storage &amp; Warehouse</div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_EnableStorage" name="EnableStorage"
                                                                       <?php echo $gsEnableStorage ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_EnableStorage">Enable Storage / Warehouse</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">Activates warehouse or storage location tracking. Products can be assigned to specific storage locations and transactions can specify the source/destination store.</div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_MandatoryStorage" name="MandatoryStorage"
                                                                       <?php echo $gsMandatory ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_MandatoryStorage">Make Storage Selection Mandatory</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">Users must select a storage location before saving a transaction. Requires "Enable Storage" to be turned on. Ensures every stock movement is traceable to a specific location.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Stats Panel sub-group -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="fw-semibold mb-3 r2k-text-md">Stats Panel</div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_ShowStats" name="ShowStats"
                                                                       <?php echo $gsShowStats ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_ShowStats">Show Stats Panel</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">When disabled, the stats summary panel is permanently hidden for all users on all list pages.</div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_StatsDefaultOpen" name="StatsDefaultOpen"
                                                                       <?php echo $gsStatsDefault ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_StatsDefaultOpen">Open by Default</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">When enabled, stats load expanded on every list page. Users can still collapse or expand per session. Requires "Show Stats Panel" to be turned on.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- AI Assistant -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="fw-semibold mb-3 r2k-text-md">AI Assistant</div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_EnableAIAssistant" name="EnableAIAssistant"
                                                                       <?php echo $gsEnableAI ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_EnableAIAssistant">Enable AI Business Assistant</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">When enabled, an AI chat widget appears on all pages allowing users to ask questions about sales, receivables, stock, and more. Requires a Gemini API key to be configured.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Security -->
                                                <?php $gsTwoStep = !empty($gs->TwoStepLogin); ?>
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="d-flex align-items-center gap-2 mb-3">
                                                        <i class="ph ph-shield-check text-primary r2k-text-md"></i>
                                                        <span class="fw-semibold r2k-text-md">Login Security</span>
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <div class="form-check form-switch">
                                                                <input class="form-check-input" type="checkbox" role="switch"
                                                                       id="gs_TwoStepLogin" name="TwoStepLogin"
                                                                       <?php echo $gsTwoStep ? 'checked' : ''; ?>>
                                                                <label class="form-check-label fw-semibold" for="gs_TwoStepLogin">Enable Two-Step Login</label>
                                                            </div>
                                                            <div class="form-text ms-4 ps-2">When enabled, users enter their username first (validated server-side), then the password on a second screen — similar to Google or Microsoft login. Prevents password entry for non-existent accounts.</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="my-3">

                                                <!-- ══════════════════════════════════════════════════
                                                     SECTION 8 — HRMS
                                                ══════════════════════════════════════════════════ -->
                                                <p class="text-muted fw-semibold mb-2 r2k-text-sm" style="text-transform:uppercase;letter-spacing:.5px">HRMS</p>

                                                <div class="border rounded p-3 mb-4">
                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                        <i class="ph ph-identification-card text-primary r2k-text-md"></i>
                                                        <span class="fw-semibold r2k-text-88">Employee Code Format</span>
                                                    </div>
                                                    <p class="text-muted mb-3 r2k-text-md">Define how auto-generated employee codes are structured. The code is built as <strong>Prefix + Separator + Number</strong>.</p>

                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Prefix <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control text-uppercase" id="gs_EmpCodePrefix" name="EmpCodePrefix"
                                                                   placeholder="e.g. EMP" value="<?php echo $gsEmpPrefix; ?>"
                                                                   maxlength="10" style="text-transform:uppercase;" />
                                                            <div class="form-text">Short code that appears before the number (max 10 chars, letters &amp; digits only).</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Separator</label>
                                                            <select class="form-select" id="gs_EmpCodeSeparator" name="EmpCodeSeparator">
                                                                <option value="-"    <?php echo $gsEmpSeparator === '-'    ? 'selected' : ''; ?>>&#8211; &nbsp;Hyphen &nbsp;(EMP-0001)</option>
                                                                <option value="/"    <?php echo $gsEmpSeparator === '/'    ? 'selected' : ''; ?>>/  &nbsp;Slash &nbsp;&nbsp;(EMP/0001)</option>
                                                                <option value="none" <?php echo $gsEmpSeparator === 'none' ? 'selected' : ''; ?>>&#8709; &nbsp;None &nbsp;&nbsp;&nbsp;(EMP0001)</option>
                                                            </select>
                                                            <div class="form-text">Character placed between the prefix and the number.</div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Number of Digits</label>
                                                            <select class="form-select" id="gs_EmpCodeDigits" name="EmpCodeDigits">
                                                                <option value="3" <?php echo $gsEmpDigits === 3 ? 'selected' : ''; ?>>3 digits &nbsp;(001 → 999)</option>
                                                                <option value="4" <?php echo $gsEmpDigits === 4 ? 'selected' : ''; ?>>4 digits &nbsp;(0001 → 9999)</option>
                                                                <option value="5" <?php echo $gsEmpDigits === 5 ? 'selected' : ''; ?>>5 digits &nbsp;(00001 → 99999)</option>
                                                                <option value="6" <?php echo $gsEmpDigits === 6 ? 'selected' : ''; ?>>6 digits &nbsp;(000001 → 999999)</option>
                                                            </select>
                                                            <div class="form-text">How many digits the sequence number occupies (zero-padded).</div>
                                                        </div>
                                                    </div>

                                                    <div class="mt-3 d-flex align-items-center gap-2">
                                                        <span class="text-muted r2k-text-md">Preview:</span>
                                                        <span id="empCodePreview" class="badge bg-label-primary fw-semibold px-3 py-2 r2k-text-md font-monospace" style="letter-spacing:.5px"><?php
                                                            $sep = $gsEmpSeparator === 'none' ? '' : $gsEmpSeparator;
                                                            echo $gsEmpPrefix . $sep . str_pad('1', $gsEmpDigits, '0', STR_PAD_LEFT);
                                                        ?></span>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab 1 -->

                                            <!-- Sub-Tab 2: Product Settings -->
                                            <?php
                                            $ps              = $ProdSettings   ?? new stdClass();
                                            $psProductType   = (int)($ps->DefaultProductTypeUID  ?? 0);
                                            $psDiscountType  = (int)($ps->DefaultDiscountTypeUID ?? 0);
                                            $psProductTax    = (int)($ps->DefaultProductTaxUID   ?? 0);
                                            $psTaxDetail     = (int)($ps->DefaultTaxDetailUID    ?? 0);
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-product' ? ' show active' : ''; ?>" id="tab-product" role="tabpanel" aria-labelledby="tab-product-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Product Settings</div>
                                                        <div class="text-muted small mb-0">Set the default selections that pre-fill the product creation form. Users can override these per product.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveProductSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="psSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-3">

                                                    <div class="col-md-6">
                                                        <label class="form-label">Default Product Type</label>
                                                        <select class="form-select" id="ps_ProductType" name="DefaultProductTypeUID">
                                                            <option value="">— Select —</option>
                                                            <?php foreach ($ProdTypeInfo as $pt): ?>
                                                            <option value="<?php echo (int)$pt->ProductTypeUID; ?>"
                                                                <?php echo $psProductType === (int)$pt->ProductTypeUID ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($pt->Name); ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="form-text">Whether a new product defaults to a physical "Product" or an intangible "Service". This controls whether stock tracking and inventory movement apply to the item.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Default Discount Type</label>
                                                        <select class="form-select" id="ps_DiscountType" name="DefaultDiscountTypeUID">
                                                            <option value="">— Select —</option>
                                                            <?php foreach ($DiscTypeInfo as $dt): ?>
                                                            <option value="<?php echo (int)$dt->DiscountTypeUID; ?>"
                                                                <?php echo $psDiscountType === (int)$dt->DiscountTypeUID ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($dt->Name); ?> (<?php echo htmlspecialchars($dt->Symbol); ?>)
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="form-text">The discount calculation method pre-selected on the product form — Percentage (%) deducts a share of the price; Amount (₹) deducts a fixed value.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Default Product Tax Type</label>
                                                        <select class="form-select" id="ps_ProductTax" name="DefaultProductTaxUID">
                                                            <option value="">— Select —</option>
                                                            <?php foreach ($ProdTaxInfo as $ptx): ?>
                                                            <option value="<?php echo (int)$ptx->ProductTaxUID; ?>"
                                                                <?php echo $psProductTax === (int)$ptx->ProductTaxUID ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars($ptx->Name); ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="form-text">Controls how the selling price is interpreted — "With Tax" means the entered price includes GST; "Without Tax" means GST is added on top during invoicing.</div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">Default Tax Percentage</label>
                                                        <select class="form-select" id="ps_TaxDetail" name="DefaultTaxDetailUID">
                                                            <option value="">— Select —</option>
                                                            <?php foreach ($TaxDetInfo as $td): ?>
                                                            <option value="<?php echo (int)$td->TaxDetailsUID; ?>"
                                                                <?php echo $psTaxDetail === (int)$td->TaxDetailsUID ? 'selected' : ''; ?>>
                                                                <?php echo htmlspecialchars(smartDecimal($td->Percentage)); ?>% — <?php echo htmlspecialchars($td->TaxName); ?>
                                                            </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <div class="form-text">The GST slab pre-selected when creating a new product (e.g. 0%, 5%, 12%, 18%, 28%). The split into CGST+SGST or IGST is determined automatically based on the transaction's place of supply.</div>
                                                    </div>

                                                </div>


                                            </div>
                                            <!-- / Sub-Tab 4: Product Settings -->

                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-appearance' ? ' show active' : ''; ?>" id="tab-appearance" role="tabpanel" aria-labelledby="tab-appearance-tab">
                                                <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap">
                                                <div class="mobile-appearance-panel d-flex flex-column gap-3">
                                                    <!-- Font Family Section (Desktop + Mobile) -->
                                                    <div class="card border shadow-none mb-0">
                                                        <div class="card-header border-bottom px-3 py-2 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                                            <div>
                                                                <h6 class="mb-0 fw-bold"><i class="ph ph-text-t me-1 text-primary"></i>Font Family</h6>
                                                                <p class="text-muted mb-0 small mt-1">Choose a free font for your entire ERP application. Click any card to preview live, then click <strong>Apply Changes</strong> to save for your organisation.</p>
                                                            </div>
                                                            <button type="button" class="btn btn-primary btn-sm flex-shrink-0" id="btnSaveFontAppearance">
                                                                <span class="spinner-border spinner-border-sm me-1 d-none" id="fontAppearanceSpinner"></span>
                                                                Apply Changes
                                                            </button>
                                                        </div>
                                                        <div class="card-body">

                                                    <div class="app-font-grid" role="radiogroup" aria-label="Application font family">
                                                        <?php foreach ($appFontOptions as $fontKey => $fontMeta): ?>
                                                        <button type="button"
                                                                class="app-font-choice<?php echo $gsFontFamily === $fontKey ? ' is-selected' : ''; ?>"
                                                                data-app-font-choice="<?php echo $fontKey; ?>"
                                                                role="radio"
                                                                aria-checked="<?php echo $gsFontFamily === $fontKey ? 'true' : 'false'; ?>">
                                                            <span class="app-font-choice-top">
                                                                <span class="app-font-choice-name" style="font-family:<?php echo $fontMeta['family']; ?>"><?php echo htmlspecialchars($fontMeta['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                <span class="app-font-choice-badge"><?php echo htmlspecialchars($fontMeta['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                            </span>
                                                            <span class="app-font-choice-preview" style="font-family:<?php echo $fontMeta['family']; ?>">
                                                                <span class="d-block app-font-preview-heading">Rishika Enterprises</span>
                                                                <span class="d-block app-font-preview-meta">₹ 1,24,500.00 · INV-2026-0042</span>
                                                            </span>
                                                            <span class="app-font-choice-sub"><?php echo htmlspecialchars($fontMeta['desc'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                        </button>
                                                        <?php endforeach; ?>
                                                    </div>

                                                    <div class="mobile-appearance-note mb-0"><i class="ph ph-info me-1"></i> Applies across authenticated ERP pages for your organisation. Login, signup, launch, and print/PDF templates keep their own typography.</div>
                                                        </div>
                                                    </div>

                                                    <!-- Font Size Section (Desktop + Mobile) -->
                                                    <div class="card border shadow-none mb-0">
                                                        <div class="card-header border-bottom px-3 py-2 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                                            <div>
                                                                <h6 class="mb-0 fw-bold"><i class="ph ph-text-aa me-1 text-primary"></i>Font Size</h6>
                                                                <p class="text-muted mb-0 small mt-1">Choose the base text size for your entire ERP application. Click any size to preview live, then click <strong>Apply Changes</strong> to save for your organisation.</p>
                                                            </div>
                                                            <button type="button" class="btn btn-primary btn-sm flex-shrink-0" id="btnSaveFontSizeAppearance">
                                                                <span class="spinner-border spinner-border-sm me-1 d-none" id="fontSizeAppearanceSpinner"></span>
                                                                Apply Changes
                                                            </button>
                                                        </div>
                                                        <div class="card-body">

                                                    <div class="app-font-size-grid" role="radiogroup" aria-label="Application font size">
                                                        <?php foreach ($gsFontSizeOptions as $sizePx): ?>
                                                        <button type="button"
                                                                class="app-font-size-choice<?php echo $gsAppFontSize === $sizePx ? ' is-selected' : ''; ?>"
                                                                data-app-font-size-choice="<?php echo $sizePx; ?>"
                                                                role="radio"
                                                                aria-checked="<?php echo $gsAppFontSize === $sizePx ? 'true' : 'false'; ?>">
                                                            <span class="app-font-size-sample" style="font-size:<?php echo $sizePx; ?>px;">Aa</span>
                                                            <span class="app-font-size-value"><?php echo $sizePx; ?>px</span>
                                                            <span class="app-font-size-label"><?php echo htmlspecialchars($gsFontSizeLabels[$sizePx], ENT_QUOTES, 'UTF-8'); ?></span>
                                                        </button>
                                                        <?php endforeach; ?>
                                                    </div>

                                                    <!-- Live Font Size Preview -->
                                                    <div class="app-font-size-preview" id="appFontSizePreview" style="--afsp-base:<?php echo $gsAppFontSize; ?>px;" aria-live="polite">
                                                        <div class="afsp-head">
                                                            <span class="afsp-kicker"><i class="ph ph-eye me-1"></i>Live Preview</span>
                                                            <span class="afsp-current" id="appFontSizePreviewValue"><?php echo $gsAppFontSize; ?>px base</span>
                                                        </div>
                                                        <div class="afsp-sheet">
                                                            <div class="afsp-page-head">
                                                                <div>
                                                                    <div class="afsp-title">Sales Invoice &mdash; INV-2026-0042</div>
                                                                    <div class="afsp-meta">Customer: Rishika Enterprises &middot; 28 Dec 2026</div>
                                                                </div>
                                                                <span class="afsp-status">Paid</span>
                                                            </div>
                                                            <div class="afsp-table">
                                                                <div class="afsp-row afsp-row-head">
                                                                    <span>Item</span><span>Qty</span><span>Rate</span><span>Amount</span>
                                                                </div>
                                                                <div class="afsp-row">
                                                                    <span>Premium ERP Subscription</span><span>2</span><span>&#8377; 25,000.00</span><span>&#8377; 50,000.00</span>
                                                                </div>
                                                                <div class="afsp-row">
                                                                    <span>Priority Support (Annual)</span><span>1</span><span>&#8377; 12,500.00</span><span>&#8377; 12,500.00</span>
                                                                </div>
                                                            </div>
                                                            <div class="afsp-foot">
                                                                <div class="afsp-field">
                                                                    <span class="afsp-label">Customer Name</span>
                                                                    <span class="afsp-input">Rishika Enterprises</span>
                                                                </div>
                                                                <div class="afsp-total">
                                                                    <span class="afsp-total-label">Grand Total</span>
                                                                    <span class="afsp-total-value">&#8377; 62,500.00</span>
                                                                </div>
                                                            </div>
                                                            <div class="afsp-actions">
                                                                <span class="afsp-btn">Save Invoice</span>
                                                                <span class="afsp-btn afsp-btn-ghost">Print</span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                        </div>
                                                    </div>

                                                    <!-- Desktop App Themes Section (Desktop ONLY >= 992px — Frontend Preview) -->
                                                    <div class="card border shadow-none mb-0 d-none d-lg-block" id="desktopAppThemeSection">
                                                        <div class="card-header border-bottom px-3 py-2 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                                            <div>
                                                                <h6 class="mb-0 fw-bold"><i class="ph ph-palette me-1 text-primary"></i>Theme Customizer</h6>
                                                                <p class="text-muted mb-0 small mt-1">Combine a curated surface theme with any button accent and sidebar style. Click to preview live, then click <strong>Apply Changes</strong> to save for your organisation.</p>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                                <button type="button" class="btn btn-outline-secondary btn-sm" id="btnResetAppThemePreview">Reset</button>
                                                                <button type="button" class="btn btn-primary btn-sm" id="btnApplyAppThemePreview">
                                                                    <span class="spinner-border spinner-border-sm me-1 d-none" id="appThemeSpinner"></span>
                                                                    Apply Changes
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                        <?php
                                                        $desktopThemeGroups = [
                                                            'light' => [
                                                                'label' => 'Light',
                                                                'icon'  => 'ph ph-sun',
                                                                'items' => [
                                                                    'light-indigo'   => ['Indigo Crisp',   'Clean Stripe / Linear style',   '#f4f5f9', '#1e1b4b', '#ffffff', '#ffffff', '#e2e8f0', '#0f172a', '#4f46e5', '79, 70, 229'],
                                                                    'light-emerald'  => ['Emerald Luxe',   'Refined fintech green',         '#f3f7f5', '#064e3b', '#ffffff', '#ffffff', '#d7e6df', '#0b1f18', '#059669', '5, 150, 105'],
                                                                    'light-sapphire' => ['Sapphire Cloud', 'Crisp modern SaaS blue',        '#f2f6fb', '#0c2340', '#ffffff', '#ffffff', '#d9e4f2', '#0b192c', '#2563eb', '37, 99, 235'],
                                                                    'light-obsidian' => ['Obsidian Mono',  'Minimal monochrome luxury',     '#f6f6f6', '#111113', '#ffffff', '#ffffff', '#e4e4e7', '#09090b', '#18181b', '24, 24, 27'],
                                                                    'light-plum'     => ['Royal Plum',     'Sleek executive violet',        '#f7f5fc', '#2e1065', '#ffffff', '#ffffff', '#e4def3', '#1e1338', '#7c3aed', '124, 58, 237'],
                                                                ],
                                                            ],
                                                            'moderate' => [
                                                                'label' => 'Moderate',
                                                                'icon'  => 'ph ph-cloud-sun',
                                                                'items' => [
                                                                    'moderate-linen'    => ['Warm Linen',    'Soft cream & amber paper',   '#efe9df', '#3d2c1e', '#f6f1e9', '#faf7f2', '#dfd4c3', '#291f16', '#b45309', '180, 83, 9'],
                                                                    'moderate-sage'     => ['Sage Mist',     'Calm botanical green tint',  '#e4ece6', '#1b3626', '#eef4f0', '#f4f8f5', '#cbdacd', '#12241a', '#15603a', '21, 96, 58'],
                                                                    'moderate-slate'    => ['Slate Horizon', 'Cool steel-grey workspace',  '#e4eaf2', '#1e293b', '#eef2f7', '#f4f7fb', '#cbd5e1', '#0f172a', '#2563eb', '37, 99, 235'],
                                                                    'moderate-lavender' => ['Lavender Dusk', 'Soft iris-tinted studio',    '#ebe7f5', '#2b2147', '#f1eef9', '#f7f5fc', '#d5cceb', '#1e1635', '#6d28d9', '109, 40, 217'],
                                                                    'moderate-nordic'   => ['Nordic Fog',    'Muted Scandinavian teal',    '#e2ecec', '#133136', '#ecf4f4', '#f3f8f8', '#c5d9da', '#0f2426', '#0f766e', '15, 118, 110'],
                                                                ],
                                                            ],
                                                            'dark' => [
                                                                'label' => 'Dark',
                                                                'icon'  => 'ph ph-moon-stars',
                                                                'items' => [
                                                                    'dark-midnight' => ['Midnight Indigo', 'Linear / Raycast dark mode',  '#0f111a', '#0b0d14', '#141722', '#171a26', '#262b3d', '#f1f5f9', '#818cf8', '129, 140, 248'],
                                                                    'dark-carbon'   => ['Carbon Emerald',  'Supabase-inspired dark green','#101412', '#0b0e0c', '#141916', '#171d1a', '#26312c', '#ecfdf5', '#34d399', '52, 211, 153'],
                                                                    'dark-ocean'    => ['Deep Ocean',      'Rich navy slate & sky cyan',  '#0b1220', '#070d18', '#0f1829', '#111b2e', '#1e2f4a', '#f0f9ff', '#38bdf8', '56, 189, 248'],
                                                                    'dark-graphite' => ['Graphite Amber',  'Executive charcoal & gold',   '#141416', '#0d0d0f', '#18181c', '#1c1c20', '#2c2c33', '#fafafa', '#f59e0b', '245, 158, 11'],
                                                                    'dark-velvet'   => ['Velvet Rose',     'Plum charcoal & coral glow',  '#161019', '#0f0a12', '#1a131f', '#1f1724', '#33263b', '#fdf2f8', '#fb7185', '251, 113, 133'],
                                                                ],
                                                            ],
                                                        ];
                                                        ?>

                                                        <!-- Live Mini-App Preview (Customers / Dashboard Mockup) -->
                                                        <div class="theme-live-mockup" id="appThemeLivePreview" aria-hidden="true">
                                                            <div class="tlm-rail">
                                                                <div class="tlm-logo">R</div>
                                                                <div class="tlm-rail-icon"><i class="ph ph-squares-four"></i></div>
                                                                <div class="tlm-rail-icon is-active"><i class="ph ph-users-three"></i></div>
                                                                <div class="tlm-rail-icon"><i class="ph ph-receipt"></i></div>
                                                                <div class="tlm-rail-icon"><i class="ph ph-package"></i></div>
                                                                <div class="tlm-rail-icon"><i class="ph ph-gear-six"></i></div>
                                                            </div>
                                                            <div class="tlm-main">
                                                                <div class="tlm-topbar">
                                                                    <div class="tlm-topbar-left">
                                                                        <div class="tlm-page-icon"><i class="ph ph-users-three"></i></div>
                                                                        <div>
                                                                            <div class="tlm-title">Customers</div>
                                                                            <div class="tlm-sub">Manage relationships &amp; balances</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tlm-topbar-right">
                                                                        <div class="tlm-search"><i class="ph ph-magnifying-glass"></i> Search...</div>
                                                                        <div class="tlm-cta"><i class="ph ph-plus"></i> New Customer</div>
                                                                    </div>
                                                                </div>
                                                                <div class="tlm-body">
                                                                    <div class="tlm-kpis">
                                                                        <div class="tlm-kpi">
                                                                            <div class="tlm-kpi-label">Total Customers</div>
                                                                            <div class="tlm-kpi-val">1,248</div>
                                                                        </div>
                                                                        <div class="tlm-kpi">
                                                                            <div class="tlm-kpi-label">To Collect</div>
                                                                            <div class="tlm-kpi-val">₹ 8,42,500</div>
                                                                        </div>
                                                                        <div class="tlm-kpi">
                                                                            <div class="tlm-kpi-label">Active Accounts</div>
                                                                            <div class="tlm-kpi-val">96.4%</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="tlm-table-card">
                                                                        <div class="tlm-thead">
                                                                            <span>Customer</span>
                                                                            <span>Mobile</span>
                                                                            <span>Type</span>
                                                                            <span class="text-end">Balance</span>
                                                                        </div>
                                                                        <div class="tlm-row">
                                                                            <span class="tlm-party"><span class="tlm-avatar">AT</span>Apex Traders Pvt Ltd</span>
                                                                            <span>+91 98401 22410</span>
                                                                            <span><span class="tlm-pill">Wholesale</span></span>
                                                                            <span class="tlm-amt">₹ 1,24,500</span>
                                                                        </div>
                                                                        <div class="tlm-row">
                                                                            <span class="tlm-party"><span class="tlm-avatar">SM</span>Sri Murugan Textiles</span>
                                                                            <span>+91 97890 11284</span>
                                                                            <span><span class="tlm-pill">Retail</span></span>
                                                                            <span class="tlm-amt">₹ 38,200</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- 1-Click Designer Recipes -->
                                                        <div class="recipe-bar">
                                                            <span class="recipe-bar-label"><i class="ph ph-sparkle me-1"></i>Quick Recipes</span>
                                                            <button type="button" class="recipe-pill" data-recipe="stripe"><i class="recipe-dot" style="background:#4f46e5;"></i>Stripe Crisp</button>
                                                            <button type="button" class="recipe-pill" data-recipe="linear"><i class="recipe-dot" style="background:#818cf8;"></i>Linear Dark</button>
                                                            <button type="button" class="recipe-pill" data-recipe="supabase"><i class="recipe-dot" style="background:#10b981;"></i>Supabase Carbon</button>
                                                            <button type="button" class="recipe-pill" data-recipe="notion"><i class="recipe-dot" style="background:#b45309;"></i>Warm Paper</button>
                                                            <button type="button" class="recipe-pill" data-recipe="nordic"><i class="recipe-dot" style="background:#0f766e;"></i>Nordic Calm</button>
                                                            <span class="wcag-pill d-none" id="wcagContrastBadge" title="WCAG button text contrast ratio"><i class="ph ph-check-circle"></i><span></span></span>
                                                        </div>

                                                        <!-- Layer 1: Base Theme -->
                                                        <div class="customizer-step">
                                                            <div class="customizer-step-label"><i class="ph ph-stack"></i> 1. Base Surface Theme</div>
                                                            <div class="app-theme-mode-tabs" role="tablist" aria-label="Theme mode filter">
                                                                <?php foreach ($desktopThemeGroups as $modeKey => $modeGroup): ?>
                                                                <button type="button"
                                                                        class="app-theme-mode-btn<?php echo $modeKey === 'light' ? ' is-active' : ''; ?>"
                                                                        data-theme-mode-tab="<?php echo $modeKey; ?>"
                                                                        role="tab"
                                                                        aria-selected="<?php echo $modeKey === 'light' ? 'true' : 'false'; ?>">
                                                                    <i class="<?php echo $modeGroup['icon']; ?>"></i>
                                                                    <span><?php echo htmlspecialchars($modeGroup['label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                    <span class="app-theme-mode-count"><?php echo count($modeGroup['items']); ?></span>
                                                                </button>
                                                                <?php endforeach; ?>
                                                            </div>

                                                            <?php foreach ($desktopThemeGroups as $modeKey => $modeGroup): ?>
                                                            <div class="app-theme-grid<?php echo $modeKey === 'light' ? '' : ' d-none'; ?>"
                                                                 data-theme-mode-panel="<?php echo $modeKey; ?>"
                                                                 role="radiogroup"
                                                                 aria-label="<?php echo htmlspecialchars($modeGroup['label'], ENT_QUOTES, 'UTF-8'); ?> themes">
                                                                <?php foreach ($modeGroup['items'] as $themeKey => $t): ?>
                                                                <button type="button"
                                                                        class="app-theme-card"
                                                                        data-app-theme-choice="<?php echo $themeKey; ?>"
                                                                        data-app-theme-mode="<?php echo $modeKey; ?>"
                                                                        style="--p-bg:<?php echo $t[2]; ?>;--p-sidebar:<?php echo $t[3]; ?>;--p-header:<?php echo $t[4]; ?>;--p-surface:<?php echo $t[5]; ?>;--p-border:<?php echo $t[6]; ?>;--p-ink:<?php echo $t[7]; ?>;--p-accent:<?php echo $t[8]; ?>;--p-accent-rgb:<?php echo $t[9]; ?>;"
                                                                        role="radio"
                                                                        aria-checked="false">
                                                                    <span class="app-theme-swatch">
                                                                        <span class="app-theme-swatch-rail">
                                                                            <i class="is-dot-active"></i><i></i><i></i><i></i>
                                                                        </span>
                                                                        <span class="app-theme-swatch-main">
                                                                            <span class="app-theme-swatch-top"><b></b></span>
                                                                            <span class="app-theme-swatch-body">
                                                                                <span class="app-theme-swatch-card"><i></i><i></i></span>
                                                                            </span>
                                                                        </span>
                                                                    </span>
                                                                    <span class="app-theme-card-title-row">
                                                                        <span class="app-theme-card-title"><?php echo htmlspecialchars($t[0], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                        <i class="ph ph-check-circle app-theme-card-check"></i>
                                                                    </span>
                                                                    <span class="app-theme-card-sub"><?php echo htmlspecialchars($t[1], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                </button>
                                                                <?php endforeach; ?>
                                                            </div>
                                                            <?php endforeach; ?>
                                                        </div>

                                                        <!-- Layer 2: Accent / Button Color -->
                                                        <div class="customizer-step">
                                                            <div class="customizer-step-label"><i class="ph ph-drop-half-bottom"></i> 2. Accent &amp; Button Color</div>
                                                            <?php
                                                            $accentOptions = [
                                                                ''         => ['Theme Default', '',        '79, 70, 229'],
                                                                'indigo'   => ['Indigo',        '#4f46e5', '79, 70, 229'],
                                                                'emerald'  => ['Emerald',       '#059669', '5, 150, 105'],
                                                                'sapphire' => ['Sapphire',      '#2563eb', '37, 99, 235'],
                                                                'violet'   => ['Violet',        '#7c3aed', '124, 58, 237'],
                                                                'teal'     => ['Teal',          '#0f766e', '15, 118, 110'],
                                                                'amber'    => ['Amber',         '#d97706', '217, 119, 6'],
                                                                'rose'     => ['Rose',          '#e11d48', '225, 29, 72'],
                                                                'obsidian' => ['Obsidian',      '#18181b', '24, 24, 27'],
                                                            ];
                                                            ?>
                                                            <div class="accent-swatch-row" role="radiogroup" aria-label="Accent and button color">
                                                                <?php foreach ($accentOptions as $accKey => $acc): ?>
                                                                <button type="button"
                                                                        class="accent-swatch-btn<?php echo $accKey === '' ? ' is-selected' : ''; ?>"
                                                                        data-app-accent-choice="<?php echo $accKey; ?>"
                                                                        style="<?php echo $acc[1] ? '--sw-color:' . $acc[1] . ';' : ''; ?>--sw-rgb:<?php echo $acc[2]; ?>;"
                                                                        role="radio"
                                                                        aria-checked="<?php echo $accKey === '' ? 'true' : 'false'; ?>">
                                                                    <span class="accent-swatch-dot"></span>
                                                                    <span><?php echo htmlspecialchars($acc[0], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                </button>
                                                                <?php endforeach; ?>
                                                                <label class="custom-accent-wrap" title="Pick your own brand color (auto-checks WCAG contrast)">
                                                                    <input type="color" id="customBrandColorInput" class="custom-accent-input" value="#4f46e5">
                                                                    <span>Custom</span>
                                                                    <span class="custom-accent-hex" id="customBrandColorHex">#4F46E5</span>
                                                                </label>
                                                            </div>
                                                        </div>

                                                        <!-- Layer 3: Sidebar Style -->
                                                        <div class="customizer-step">
                                                            <div class="customizer-step-label"><i class="ph ph-sidebar-simple"></i> 3. Sidebar Style</div>

                                                            <!-- Mode tabs -->
                                                            <div class="sidebar-mode-tabs" role="tablist" aria-label="Sidebar style mode">
                                                                <button type="button" class="sidebar-mode-btn is-active" data-sidebar-mode-tab="light" role="tab" aria-selected="true">
                                                                    <i class="ph ph-sun"></i> Light
                                                                </button>
                                                                <button type="button" class="sidebar-mode-btn" data-sidebar-mode-tab="moderate" role="tab" aria-selected="false">
                                                                    <i class="ph ph-cloud-sun"></i> Moderate
                                                                </button>
                                                                <button type="button" class="sidebar-mode-btn" data-sidebar-mode-tab="dark" role="tab" aria-selected="false">
                                                                    <i class="ph ph-moon-stars"></i> Dark
                                                                </button>
                                                            </div>

                                                            <!-- Light panel -->
                                                            <div class="sidebar-mode-panel is-active" data-sidebar-mode-panel="light">
                                                                <div class="sidebar-style-grid" role="radiogroup" aria-label="Light sidebar styles">
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="light" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-light"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Clean Surface</span>
                                                                            <span class="d-block sidebar-style-sub">Minimal airy rail</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="light-warm" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-light-warm"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Warm Paper</span>
                                                                            <span class="d-block sidebar-style-sub">Soft cream tone</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="light-tint" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-light-tint"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Primary Blush</span>
                                                                            <span class="d-block sidebar-style-sub">Pastel accent tint</span>
                                                                        </span>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <!-- Moderate panel -->
                                                            <div class="sidebar-mode-panel" data-sidebar-mode-panel="moderate">
                                                                <div class="sidebar-style-grid" role="radiogroup" aria-label="Moderate sidebar styles">
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="tinted" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-tinted"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Tinted Match</span>
                                                                            <span class="d-block sidebar-style-sub">Blended with theme</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="moderate-grey" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-moderate-grey"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Steel Grey</span>
                                                                            <span class="d-block sidebar-style-sub">Cool slate rail</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="moderate-soft" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-moderate-soft"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Soft Wash</span>
                                                                            <span class="d-block sidebar-style-sub">Muted accent tint</span>
                                                                        </span>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <!-- Dark panel -->
                                                            <div class="sidebar-mode-panel" data-sidebar-mode-panel="dark">
                                                                <div class="sidebar-style-grid" role="radiogroup" aria-label="Dark sidebar styles">
                                                                    <button type="button" class="sidebar-style-card is-selected" data-app-sidebar-choice="dark" role="radio" aria-checked="true">
                                                                        <span class="sidebar-mini-icon is-dark"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Dark Contrast</span>
                                                                            <span class="d-block sidebar-style-sub">Deep executive rail</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="dark-deep" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-dark-deep"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Carbon Black</span>
                                                                            <span class="d-block sidebar-style-sub">Near-black ultra dark</span>
                                                                        </span>
                                                                    </button>
                                                                    <button type="button" class="sidebar-style-card" data-app-sidebar-choice="dark-tinted" role="radio" aria-checked="false">
                                                                        <span class="sidebar-mini-icon is-dark-tinted"><span></span><span></span></span>
                                                                        <span>
                                                                            <span class="d-block sidebar-style-title">Dark Tinted</span>
                                                                            <span class="d-block sidebar-style-sub">Dark + accent glow</span>
                                                                        </span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Layer 4: Layout & Feel -->
                                                        <div class="customizer-step mb-2">
                                                            <div class="customizer-step-label"><i class="ph ph-sliders-horizontal"></i> 4. Layout &amp; Feel</div>
                                                            <div class="layout-feel-grid">
                                                                <div class="feel-group">
                                                                    <div class="feel-group-title"><i class="ph ph-rows"></i> Density</div>
                                                                    <div class="feel-seg" role="radiogroup" aria-label="Display density">
                                                                        <button type="button" class="feel-seg-btn" data-app-density-choice="compact">Compact</button>
                                                                        <button type="button" class="feel-seg-btn is-selected" data-app-density-choice="comfortable">Default</button>
                                                                        <button type="button" class="feel-seg-btn" data-app-density-choice="spacious">Spacious</button>
                                                                    </div>
                                                                </div>
                                                                <div class="feel-group">
                                                                    <div class="feel-group-title"><i class="ph ph-corners-out"></i> Corner Radius</div>
                                                                    <div class="feel-seg" role="radiogroup" aria-label="Corner radius">
                                                                        <button type="button" class="feel-seg-btn" data-app-radius-choice="sharp">Sharp</button>
                                                                        <button type="button" class="feel-seg-btn is-selected" data-app-radius-choice="default">Default</button>
                                                                        <button type="button" class="feel-seg-btn" data-app-radius-choice="rounded">Rounded</button>
                                                                    </div>
                                                                </div>
                                                                <div class="feel-group">
                                                                    <div class="feel-group-title"><i class="ph ph-cards"></i> Surface Style</div>
                                                                    <div class="feel-seg" role="radiogroup" aria-label="Surface style">
                                                                        <button type="button" class="feel-seg-btn is-selected" data-app-surface-choice="elevated">Elevated</button>
                                                                        <button type="button" class="feel-seg-btn" data-app-surface-choice="bordered">Bordered</button>
                                                                        <button type="button" class="feel-seg-btn" data-app-surface-choice="flat">Flat</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="mobile-appearance-note mb-0"><i class="ph ph-desktop me-1"></i> Applies across all desktop ERP pages for your organisation. Mobile and tablet devices use Mobile Appearance.</div>
                                                        </div>
                                                    </div>

                                                    <!-- Mobile Appearance Section (Mobile / Tablet ONLY < 992px) -->
                                                    <div class="card border shadow-none mb-0 d-lg-none" id="mobileAppearanceSection">
                                                        <div class="card-header border-bottom px-3 py-2 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                                                            <div>
                                                                <h6 class="mb-0 fw-bold"><i class="ph ph-device-mobile me-1 text-primary"></i>Mobile Appearance</h6>
                                                                <p class="text-muted mb-0 small mt-1">Choose the color style used across the app on phones and tablets. Your preview updates immediately; save to keep it for your organisation.</p>
                                                            </div>
                                                            <button type="button" class="btn btn-primary btn-sm flex-shrink-0" id="btnSaveMobileAppearance">
                                                                <span class="spinner-border spinner-border-sm me-1 d-none" id="mobileAppearanceSpinner"></span>
                                                                Save
                                                            </button>
                                                        </div>
                                                        <div class="card-body">

                                                        <div class="mobile-theme-grid" role="radiogroup" aria-label="Mobile appearance theme">
                                                            <?php
                                                            $mobileThemeOptions = [
                                                                'classic' => ['Classic', 'Rich emerald and soft sage', '#15603A', '#EFF5F1'],
                                                                'ocean'   => ['Ocean', 'Sapphire blue and crisp sky', '#0B6BCB', '#ECF3FB'],
                                                                'violet'  => ['Violet', 'Royal violet and soft iris', '#5B34DA', '#F1EEFB'],
                                                                'sunset'  => ['Sunset', 'Warm terracotta and amber cream', '#C2410C', '#FBF2EA'],
                                                            ];
                                                            foreach ($mobileThemeOptions as $themeKey => $themeOption):
                                                            ?>
                                                            <button type="button"
                                                                    class="mobile-theme-choice<?php echo $gsMobileTheme === $themeKey ? ' is-selected' : ''; ?>"
                                                                    data-mobile-theme-choice="<?php echo $themeKey; ?>"
                                                                    role="radio"
                                                                    aria-checked="<?php echo $gsMobileTheme === $themeKey ? 'true' : 'false'; ?>">
                                                                <span class="mobile-theme-preview" style="--preview-accent:<?php echo $themeOption[2]; ?>;--preview-bg:<?php echo $themeOption[3]; ?>">
                                                                    <span class="mobile-theme-preview-top"></span>
                                                                    <span class="mobile-theme-preview-card"><i></i><i></i><b></b></span>
                                                                </span>
                                                                <span class="mobile-theme-choice-title"><?php echo htmlspecialchars($themeOption[0], ENT_QUOTES, 'UTF-8'); ?></span>
                                                                <span class="mobile-theme-choice-sub"><?php echo htmlspecialchars($themeOption[1], ENT_QUOTES, 'UTF-8'); ?></span>
                                                            </button>
                                                            <?php endforeach; ?>
                                                        </div>
                                                        <div class="mobile-appearance-note mb-0"><i class="ph ph-device-mobile me-1"></i> This color theme applies on mobile and tablet widths only.</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- / Appearances -->

                                        </div>
                                    </div>
                                    <!-- / Right Side -->

                                </div>

                            </div>
                            <!-- / TOP TAB 1 -->

                            <!-- ============================================================
                                 TOP TAB 2: Transaction Settings
                            ============================================================ -->
                            <div class="tab-pane fade<?php echo $_isTxn ? ' show active' : ''; ?>" id="toptab-transaction-settings" role="tabpanel" aria-labelledby="toptab-transaction-settings-tab">

                                <div class="row g-0">

                                    <!-- Left Side: Vertical Sub-Tabs -->
                                    <div class="col-md-3 border-end">
                                        <div class="nav flex-column nav-pills gs-nav-pills pb-3" id="txnSettingsTab" role="tablist" aria-orientation="vertical">

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-txn-general' ? ' active' : ''; ?> px-4 py-3" id="tab-txn-general-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-txn-general"
                                                role="tab" aria-controls="tab-txn-general" aria-selected="<?php echo $_initSubPaneId === 'tab-txn-general' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-sliders me-2"></i>General
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-invoice-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-invoice-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-invoice-settings"
                                                role="tab" aria-controls="tab-invoice-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-invoice-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-receipt me-2"></i>Invoice
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-sales-return-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-sales-return-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-sales-return-settings"
                                                role="tab" aria-controls="tab-sales-return-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-sales-return-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-arrow-counter-clockwise me-2"></i>Sales Return
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-purchase-return-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-purchase-return-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-purchase-return-settings"
                                                role="tab" aria-controls="tab-purchase-return-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-purchase-return-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-arrow-counter-clockwise me-2"></i>Purchase Return
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-purchase-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-purchase-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-purchase-settings"
                                                role="tab" aria-controls="tab-purchase-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-purchase-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-shopping-cart me-2"></i>Purchase
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-dc-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-dc-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-dc-settings"
                                                role="tab" aria-controls="tab-dc-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-dc-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-package me-2"></i>Delivery Challans
                                            </a>

                                            <a class="nav-link gs-tab-link<?php echo $_initSubPaneId === 'tab-quotation-settings' ? ' active' : ''; ?> px-4 py-3" id="tab-quotation-settings-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-quotation-settings"
                                                role="tab" aria-controls="tab-quotation-settings" aria-selected="<?php echo $_initSubPaneId === 'tab-quotation-settings' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-file me-2"></i>Quotation
                                            </a>

                                        </div>
                                    </div>
                                    <!-- / Left Side -->

                                    <!-- Right Side: Sub-Tab Content -->
                                    <div class="col-md-9">
                                        <div class="tab-content p-4" id="txnSettingsTabContent">

                                            <!-- Sub-Tab: General (T&C) -->
                                            <?php
                                            $tgs = $TransSettings ?? new stdClass();
                                            $tgsTerms         = htmlspecialchars($tgs->TermsAndConditions ?? '', ENT_QUOTES);
                                            $tgsHideNav       = !empty($tgs->HideNavOnTransForm) ? (int)$tgs->HideNavOnTransForm : 0;
                                            $tgsShowDesc      = isset($tgs->ShowProductDescription) ? (int)$tgs->ShowProductDescription : 1;
                                            $tgsShowStats     = isset($tgs->ShowTransactionStats)   ? (int)$tgs->ShowTransactionStats   : 1;
                                            $tgsComboDist     = $tgs->ComboPriceDistribution ?? 'ratio';
                                            $tgsDefaultType   = strtolower($tgs->DefaultTransactionType ?? 'regular');
                                            $tgsAutoDraftSave     = isset($tgs->AutoDraftSave)     ? (int)$tgs->AutoDraftSave     : 1;
                                            $tgsEnableCostCenter  = isset($tgs->EnableCostCenter)  ? (int)$tgs->EnableCostCenter  : 0;
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-txn-general' ? ' show active' : ''; ?>" id="tab-txn-general" role="tabpanel" aria-labelledby="tab-txn-general-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Transaction General Settings</div>
                                                        <div class="text-muted small mb-0">Configure default content that applies across all transaction types.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveTxnGeneral">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="tgSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-3">

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold" for="txn_DefaultTransactionType">Default Transaction Type</label>
                                                        <p class="text-muted small mb-2">Pre-selected type when opening any new transaction form (Invoice, Sales Order, Purchase, etc.). Can still be changed per transaction.</p>
                                                        <select class="form-select" id="txn_DefaultTransactionType" name="DefaultTransactionType">
                                                            <option value="regular"     <?php echo $tgsDefaultType !== 'without_tax' ? 'selected' : ''; ?>>Regular (with GST)</option>
                                                            <option value="without_tax" <?php echo $tgsDefaultType === 'without_tax' ? 'selected' : ''; ?>>Without GST</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Transaction Form Navigation</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="txn_HideNavOnTransForm" name="HideNavOnTransForm"
                                                                       value="1" <?php echo $tgsHideNav ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="txn_HideNavOnTransForm">
                                                                    Hide sidebar &amp; show Back button
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, hides the sidebar navigation and adds a Back button on all transaction create / edit pages.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Show Description</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="txn_ShowProductDescription" name="ShowProductDescription"
                                                                       value="1" <?php echo $tgsShowDesc ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="txn_ShowProductDescription">
                                                                    Show Description checkbox on transaction forms
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, a "Show Description" checkbox appears on all transaction create/edit pages allowing users to toggle the product description row.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Summary Stats on List Pages</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="txn_ShowTransactionStats" name="ShowTransactionStats"
                                                                       value="1" <?php echo $tgsShowStats ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="txn_ShowTransactionStats">
                                                                    Show summary stats strip on all transaction list pages
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, the summary cards (totals strip) appear at the top of every transaction list page — Invoices, Sales Orders, Purchases, etc. Disable globally for a cleaner, faster view.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Cost Center</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="txn_EnableCostCenter" name="EnableCostCenter"
                                                                       value="1" <?php echo $tgsEnableCostCenter ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="txn_EnableCostCenter">
                                                                    Show Cost Center field on transaction forms
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, a Cost Center dropdown appears on all transaction create/edit pages. Assign transactions to departments, projects, or branches for P&amp;L tracking.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Auto Save Draft</label>
                                                        <div class="border rounded p-3">
                                                            <div class="d-flex align-items-start gap-3">
                                                                <div class="flex-shrink-0 mt-1">
                                                                    <span class="badge rounded-pill bg-label-secondary p-2">
                                                                        <i class="ph ph-floppy-disk fs-5"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <div class="d-flex align-items-center justify-content-between mb-1">
                                                                        <label class="fw-semibold mb-0" for="txn_AutoDraftSave">
                                                                            Auto Save Draft on Transaction Forms
                                                                        </label>
                                                                        <div class="form-check form-switch mb-0 ms-3">
                                                                            <input class="form-check-input" type="checkbox"
                                                                                   id="txn_AutoDraftSave" name="AutoDraftSave"
                                                                                   value="1" <?php echo $tgsAutoDraftSave ? 'checked' : ''; ?>>
                                                                        </div>
                                                                    </div>
                                                                    <p class="text-muted small mb-3">
                                                                        While filling a transaction form, the system periodically saves your in-progress data as a local draft. If you close the tab, navigate away, or the browser crashes before submitting, the draft is automatically restored the next time you open a new form of the same type.
                                                                    </p>
                                                                    <div class="row g-2">
                                                                        <div class="col-md-6">
                                                                            <div class="d-flex align-items-start gap-2 p-2 rounded bg-label-success">
                                                                                <i class="ph ph-check-circle text-success mt-1"></i>
                                                                                <div>
                                                                                    <div class="fw-semibold small text-success">When Enabled</div>
                                                                                    <div class="small text-muted">Draft is auto-saved every 30 seconds. A restore prompt appears the next time a new form is opened.</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="d-flex align-items-start gap-2 p-2 rounded bg-label-secondary">
                                                                                <i class="ph ph-x-circle text-secondary mt-1"></i>
                                                                                <div>
                                                                                    <div class="fw-semibold small">When Disabled</div>
                                                                                    <div class="small text-muted">No draft is saved. Unsaved data is permanently lost if you leave the form before submitting.</div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Combo Product Price Distribution</label>
                                                        <p class="text-muted small mb-3">When a combo product is added to a transaction, its selling price often differs from the sum of its individual components — combos are usually cheaper when bought together. This setting controls how that price difference (higher or lower) is spread across each component for stock valuation and accounting.</p>
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $tgsComboDist === 'ratio' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectComboPriceDist('ratio')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="ComboPriceDistribution" id="cpd_ratio" value="ratio" <?php echo $tgsComboDist === 'ratio' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="cpd_ratio" style="cursor:pointer;">Proportional (Ratio-based)</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-1">Each component absorbs the price difference in proportion to its original value. A higher-priced component gets a larger share. Preserves the relative cost of each item and is more accurate for margin and tax reporting.</p>
                                                                    <p class="text-muted mb-0 r2k-text-sm"><em>E.g. Items ₹10 + ₹8 = ₹18 sum, combo ₹20 → stored as ₹11.11 + ₹8.89</em></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $tgsComboDist === 'average' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectComboPriceDist('average')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="ComboPriceDistribution" id="cpd_average" value="average" <?php echo $tgsComboDist === 'average' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="cpd_average" style="cursor:pointer;">Equal Split (Average)</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-1">The price difference is divided equally across all component items regardless of their individual prices. Simple and predictable — each component gets the same adjustment.</p>
                                                                    <p class="text-muted mb-0 r2k-text-sm"><em>E.g. Items ₹10 + ₹8 = ₹18 sum, combo ₹20 → stored as ₹11 + ₹9</em></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php $tgsBelowPurchase = $tgs->BelowPurchasePriceAction ?? 'warn'; ?>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Below Purchase Price Action</label>
                                                        <p class="text-muted small mb-3">When a selling price entered on a sales transaction falls below the product's purchase price, choose how the system should respond. This applies to sales-side pages only (Invoice, Sales Order, Quotation, Delivery Challan) and only for Regular / With Tax product types.</p>
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $tgsBelowPurchase === 'warn' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectBelowPurchaseAction('warn')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="BelowPurchasePriceAction" id="bpa_warn" value="warn" <?php echo $tgsBelowPurchase === 'warn' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="bpa_warn" style="cursor:pointer;">Warn Only</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Show a persistent, closeable warning toast that includes the purchase price and the value the user entered. The user is informed but can still proceed and save the transaction at the lower price.</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $tgsBelowPurchase === 'strict' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectBelowPurchaseAction('strict')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="BelowPurchasePriceAction" id="bpa_strict" value="strict" <?php echo $tgsBelowPurchase === 'strict' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="bpa_strict" style="cursor:pointer;">Block &amp; Revert</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Show the same warning toast and automatically revert the field back to the last valid selling price the user entered. The transaction cannot proceed with a price below cost — the revert is immediate and cannot be overridden.</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold" for="txn_TermsAndConditions">Terms &amp; Conditions</label>
                                                        <textarea class="form-control" id="txn_TermsAndConditions" name="TermsAndConditions"
                                                                  rows="8" placeholder="Enter your default terms and conditions here. This will appear on all transaction documents (invoices, quotations, etc.)."
                                                                  ><?php echo $tgsTerms; ?></textarea>
                                                        <div class="form-text">This text will be printed on all transaction documents unless overridden at the document level.</div>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: General -->

                                            <!-- Sub-Tab: Invoice -->
                                            <?php
                                            $ts = $TransSettings ?? new stdClass();
                                            $invoiceCancelAction = $ts->InvoiceCancelAction ?? 'ask';
                                            $invoiceDueDays = (int)($ts->InvoiceDueDays ?? 7);
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-invoice-settings' ? ' show active' : ''; ?>" id="tab-invoice-settings" role="tabpanel" aria-labelledby="tab-invoice-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Invoice</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for invoice operations.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveTransactionSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="tsSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-4">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Cancelling / Deleting Invoice <span class="text-danger">*</span></label>
                                                        <p class="text-muted small mb-3">When a <strong>paid or partially paid</strong> invoice is cancelled or deleted, define what should happen to the amount already received from the customer.</p>

                                                        <div class="row g-3">

                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $invoiceCancelAction === 'ask' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectCancelAction('ask')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="InvoiceCancelAction" id="ica_ask" value="ask" <?php echo $invoiceCancelAction === 'ask' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="ica_ask" style="cursor:pointer;">Always Ask</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Show a prompt every time so the user can decide on the spot — convert to credit note, issue a refund, or cancel without any action. Best for teams that handle each case individually.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $invoiceCancelAction === 'credit_note' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectCancelAction('credit_note')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="InvoiceCancelAction" id="ica_credit_note" value="credit_note" <?php echo $invoiceCancelAction === 'credit_note' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="ica_credit_note" style="cursor:pointer;">Convert to Credit Note</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Automatically convert the paid amount into a credit note for the customer. The credit note can later be applied against a future invoice or refunded. Ideal for businesses that frequently re-invoice the same customer.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $invoiceCancelAction === 'refund' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectCancelAction('refund')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="InvoiceCancelAction" id="ica_refund" value="refund" <?php echo $invoiceCancelAction === 'refund' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="ica_refund" style="cursor:pointer;">Mark as Refund</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Automatically mark the paid amount as a refund due to the customer. This records the liability to return the money. The actual payment back to the customer must be processed separately (bank transfer / cash).</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $invoiceCancelAction === 'cancel_only' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectCancelAction('cancel_only')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="InvoiceCancelAction" id="ica_cancel_only" value="cancel_only" <?php echo $invoiceCancelAction === 'cancel_only' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="ica_cancel_only" style="cursor:pointer;">Cancel Only</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Simply cancel the invoice without any automatic action on the received payment. The customer balance will naturally show a credit. Use this if your business handles payment adjustments manually outside the system.</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="my-4">

                                                <h6 class="fw-semibold mb-1">Default Payment Due Days</h6>
                                                <p class="text-muted small mb-3">When creating a new invoice, the due date is automatically set to the invoice date plus this many days.</p>
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Due Days <span class="text-danger">*</span></label>
                                                        <input type="number" class="form-control" id="inv_DueDays" name="InvoiceDueDays"
                                                               min="1" max="365" value="<?php echo $invoiceDueDays; ?>">
                                                        <div class="form-text">e.g. 30 means due date = invoice date + 30 days</div>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Invoice -->

                                            <!-- Sub-Tab: Sales Return -->
                                            <?php
                                            $srMethod       = $ts->SalesReturnItemMethod   ?? 'Manual';
                                            $srCancelAction = $ts->SalesReturnCancelAction ?? 'ask';
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-sales-return-settings' ? ' show active' : ''; ?>" id="tab-sales-return-settings" role="tabpanel" aria-labelledby="tab-sales-return-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Sales Return</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for sales return operations.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveSalesReturnSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="srSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-4">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Cancelling a Sales Return with Refund <span class="text-danger">*</span></label>
                                                        <p class="text-muted small mb-3">When a sales return that already has a <strong>cash or bank refund paid out</strong> is cancelled, define what should happen to that refund amount.</p>

                                                        <div class="row g-3">

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srCancelAction === 'ask' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRCancelAction('ask')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnCancelAction" id="srca_ask" value="ask" <?php echo $srCancelAction === 'ask' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srca_ask" style="cursor:pointer;">Always Ask</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Show a prompt every time so the user can choose — recover from the customer or write off the refund. Best for teams that handle each case individually.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srCancelAction === 'recover' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRCancelAction('recover')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnCancelAction" id="srca_recover" value="recover" <?php echo $srCancelAction === 'recover' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srca_recover" style="cursor:pointer;">Recover from Customer</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">The previously refunded amount is recorded as due from the customer. Their balance will reflect what they need to return to you. Physical recovery must be arranged separately.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srCancelAction === 'writeoff' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRCancelAction('writeoff')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnCancelAction" id="srca_writeoff" value="writeoff" <?php echo $srCancelAction === 'writeoff' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srca_writeoff" style="cursor:pointer;">Write Off</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Accept the refund already paid as a business loss. Payment records are marked as written off and no recovery is attempted. Use when you know the money will not come back.</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <hr class="my-4">

                                                <div class="row g-4">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Sales Return Item Method <span class="text-danger">*</span></label>
                                                        <p class="text-muted small mb-3">Controls how products are added when creating a sales return. Choose whether staff must pick items manually from an invoice, have them filled automatically, or allow both approaches.</p>

                                                        <div class="row g-3">

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srMethod === 'Manual' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRMethod('Manual')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnItemMethod" id="srm_manual" value="Manual" <?php echo $srMethod === 'Manual' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srm_manual" style="cursor:pointer;">Manual</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Staff must select a customer and explicitly choose items from one of their past invoices. Products are never pre-filled. Best when you want full control over what is returned and from which invoice.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srMethod === 'Automatic' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRMethod('Automatic')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnItemMethod" id="srm_automatic" value="Automatic" <?php echo $srMethod === 'Automatic' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srm_automatic" style="cursor:pointer;">Automatic</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Once a customer is selected and an invoice is picked, all items from that invoice are automatically loaded into the return form. Staff can adjust quantities but cannot add items outside the invoice.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $srMethod === 'Both' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectSRMethod('Both')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="SalesReturnItemMethod" id="srm_both" value="Both" <?php echo $srMethod === 'Both' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="srm_both" style="cursor:pointer;">Both</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Combines Manual and Automatic. Staff can load items from an invoice automatically and also add extra products manually. Suitable when returns sometimes include items not tied to a specific invoice.</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Sales Return -->

                                            <!-- Sub-Tab: Purchase Return -->
                                            <?php
                                            $prMethod       = $ts->PurchaseReturnItemMethod   ?? 'Manual';
                                            $prCancelAction = $ts->PurchaseReturnCancelAction ?? 'ask';
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-purchase-return-settings' ? ' show active' : ''; ?>" id="tab-purchase-return-settings" role="tabpanel" aria-labelledby="tab-purchase-return-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Purchase Return</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for purchase return operations.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSavePurchaseReturnSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="prSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-4">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Cancelling a Purchase Return with Refund <span class="text-danger">*</span></label>
                                                        <p class="text-muted small mb-3">When a purchase return that already has a <strong>cash or bank refund received from vendor</strong> is cancelled, define what should happen to that refund amount.</p>

                                                        <div class="row g-3">

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prCancelAction === 'ask' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRCancelAction('ask')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnCancelAction" id="prca_ask" value="ask" <?php echo $prCancelAction === 'ask' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prca_ask" style="cursor:pointer;">Always Ask</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Show a prompt every time so the user can choose — recover the refund by paying the vendor back, or write it off as a business gain. Best for teams that handle each case individually.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prCancelAction === 'recover' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRCancelAction('recover')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnCancelAction" id="prca_recover" value="recover" <?php echo $prCancelAction === 'recover' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prca_recover" style="cursor:pointer;">Pay Vendor Back</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">The previously received refund is recorded as payable back to the vendor. A vendor credit note is created to track what you owe them. Physical payment must be arranged separately.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prCancelAction === 'writeoff' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRCancelAction('writeoff')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnCancelAction" id="prca_writeoff" value="writeoff" <?php echo $prCancelAction === 'writeoff' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prca_writeoff" style="cursor:pointer;">Write Off</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Accept the refund already received as a business gain. Payment records are marked as written off and no payback to the vendor is recorded. Use when the vendor agrees to let you keep the refund.</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Purchase Return Item Method <span class="text-danger">*</span></label>
                                                        <p class="text-muted small mb-3">Controls how items are added to a purchase return form — manually, automatically from the original purchase bill, or both.</p>

                                                        <div class="row g-3">

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prMethod === 'Manual' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRMethod('Manual')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnItemMethod" id="prm_manual" value="Manual" <?php echo $prMethod === 'Manual' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prm_manual" style="cursor:pointer;">Manual</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Staff selects a vendor and adds items manually without referencing a specific purchase bill. Best when full control is needed over what is returned.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prMethod === 'Automatic' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRMethod('Automatic')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnItemMethod" id="prm_automatic" value="Automatic" <?php echo $prMethod === 'Automatic' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prm_automatic" style="cursor:pointer;">Automatic</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Once a vendor is selected and a purchase bill is picked, all items from that bill are automatically loaded. Staff can adjust quantities but cannot add items outside the bill.</p>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="border rounded p-3 h-100 <?php echo $prMethod === 'Both' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPRMethod('Both')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="PurchaseReturnItemMethod" id="prm_both" value="Both" <?php echo $prMethod === 'Both' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="prm_both" style="cursor:pointer;">Both</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-0">Combines Manual and Automatic. Staff can load items from a purchase bill automatically and also add extra products manually. Suitable when returns sometimes include items not in the original bill.</p>
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Purchase Return -->

                                            <!-- Sub-Tab: Purchase -->
                                            <?php
                                            $purchaseShowSignature    = !empty($ts->PurchaseShowSignature)    ? (int)$ts->PurchaseShowSignature    : 0;
                                            $purchaseShowTerms        = !empty($ts->PurchaseShowTerms)        ? (int)$ts->PurchaseShowTerms        : 0;
                                            $autoUpdatePurchasePrice  = $ts->AutoUpdatePurchasePrice ?? 'off';
                                            $purchaseCancelAction     = $ts->PurchaseCancelAction    ?? 'ask';
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-purchase-settings' ? ' show active' : ''; ?>" id="tab-purchase-settings" role="tabpanel" aria-labelledby="tab-purchase-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Purchase</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for purchase bill operations.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSavePurchaseSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="purchSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-3">

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Print / PDF Options</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="purch_ShowSignature" name="PurchaseShowSignature"
                                                                       value="1" <?php echo $purchaseShowSignature ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="purch_ShowSignature">
                                                                    Show signature on purchase form
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, a signature section (authorised signatory line) is printed at the bottom of purchase bill PDFs and print layouts.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Terms &amp; Conditions</label>
                                                        <div class="d-flex align-items-center gap-3 p-3 border rounded">
                                                            <div class="form-check form-switch mb-0">
                                                                <input class="form-check-input" type="checkbox"
                                                                       id="purch_ShowTerms" name="PurchaseShowTerms"
                                                                       value="1" <?php echo $purchaseShowTerms ? 'checked' : ''; ?>>
                                                            </div>
                                                            <div>
                                                                <label class="form-check-label fw-semibold mb-0" for="purch_ShowTerms">
                                                                    Show T&amp;C field on purchase forms
                                                                </label>
                                                                <div class="form-text mt-0">When enabled, a Terms &amp; Conditions text box is shown on purchase bill and purchase return forms.</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <hr class="my-4">

                                                <!-- Cancelling / Deleting Purchase Bill -->
                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Cancelling / Deleting Purchase Bill <span class="text-danger">*</span></label>
                                                    <p class="text-muted small mb-3">When a <strong>paid or partially paid</strong> purchase bill is cancelled or deleted, define what should happen to the amount already paid to the vendor.</p>

                                                    <div class="row g-3">

                                                        <div class="col-md-4">
                                                            <div class="border rounded p-3 h-100 <?php echo $purchaseCancelAction === 'ask' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPurchCancelAction('ask')">
                                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                                    <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="PurchaseCancelAction" id="pca_ask" value="ask" <?php echo $purchaseCancelAction === 'ask' ? 'checked' : ''; ?>>
                                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                        <label class="fw-semibold mb-0" for="pca_ask" style="cursor:pointer;"><i class="ph ph-question me-1 text-primary"></i>Always Ask</label>
                                                                        <span class="badge bg-label-secondary">User Decides</span>
                                                                    </div>
                                                                </div>
                                                                <p class="text-muted small mb-0">Show a prompt every time, letting the user pick between Debit Note or Refund on the spot. Best for teams that handle each vendor case individually.</p>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="border rounded p-3 h-100 <?php echo $purchaseCancelAction === 'debit_note' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPurchCancelAction('debit_note')">
                                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                                    <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="PurchaseCancelAction" id="pca_debit_note" value="debit_note" <?php echo $purchaseCancelAction === 'debit_note' ? 'checked' : ''; ?>>
                                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                        <label class="fw-semibold mb-0" for="pca_debit_note" style="cursor:pointer;"><i class="ph ph-receipt me-1 text-warning"></i>Convert to Debit Note</label>
                                                                        <span class="badge bg-label-warning">Vendor Owes You</span>
                                                                    </div>
                                                                </div>
                                                                <p class="text-muted small mb-0">Automatically raise a Debit Note against the vendor for the paid amount. It stays on their account and can be offset against your next purchase from them.</p>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="border rounded p-3 h-100 <?php echo $purchaseCancelAction === 'refund' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectPurchCancelAction('refund')">
                                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                                    <input class="form-check-input mt-0 flex-shrink-0" type="radio" name="PurchaseCancelAction" id="pca_refund" value="refund" <?php echo $purchaseCancelAction === 'refund' ? 'checked' : ''; ?>>
                                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                        <label class="fw-semibold mb-0" for="pca_refund" style="cursor:pointer;"><i class="ph ph-arrows-left-right me-1 text-success"></i>Mark as Refund</label>
                                                                        <span class="badge bg-label-success">Cash Returned</span>
                                                                    </div>
                                                                </div>
                                                                <p class="text-muted small mb-0">Automatically mark the paid amount as a refund due from the vendor. Records the expected return of cash or bank transfer. Physical recovery must be processed separately.</p>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <hr class="my-4">

                                                <div class="row g-3 mt-1">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Purchase Price Update</label>
                                                        <div class="p-3 border rounded">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-md-8">
                                                                    <label class="fw-semibold mb-1" for="purch_AutoUpdatePurchasePrice">
                                                                        Auto-update product purchase price on save
                                                                    </label>
                                                                    <div id="purchAutoUpdateDesc" class="form-text mt-1 mb-0"></div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select id="purch_AutoUpdatePurchasePrice" name="AutoUpdatePurchasePrice" class="form-select">
                                                                        <option value="off"    <?php echo $autoUpdatePurchasePrice === 'off'    ? 'selected' : ''; ?>>Off – Do nothing</option>
                                                                        <option value="auto"   <?php echo $autoUpdatePurchasePrice === 'auto'   ? 'selected' : ''; ?>>Auto – Update silently</option>
                                                                        <option value="manual" <?php echo $autoUpdatePurchasePrice === 'manual' ? 'selected' : ''; ?>>Manual – Ask me first</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Purchase -->

                                            <!-- Sub-Tab: Delivery Challans -->
                                            <?php
                                            $dcDefaultReturnDays = (int)($ts->DCDefaultReturnDays ?? 7);
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-dc-settings' ? ' show active' : ''; ?>" id="tab-dc-settings" role="tabpanel" aria-labelledby="tab-dc-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Delivery Challans</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for delivery challan operations.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveDCSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="dcSettingsSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-3">

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Return Period Defaults</label>
                                                        <div class="p-3 border rounded">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-md-8">
                                                                    <label class="fw-semibold mb-1" for="dc_DefaultReturnDays">
                                                                        Default Expected Return Days
                                                                    </label>
                                                                    <div class="form-text mt-0 mb-2">
                                                                        When a Returnable or Job Work challan is created, the <strong>Expected Return Date</strong> is automatically pre-filled
                                                                        to today's date plus this many days. The user can always change the date manually before saving.
                                                                        Select <strong>"No default"</strong> to leave the field blank.
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <select class="form-select" id="dc_DefaultReturnDays" name="DCDefaultReturnDays">
                                                                        <option value="0"  <?php echo $dcDefaultReturnDays === 0  ? 'selected' : ''; ?>>No default (leave blank)</option>
                                                                        <option value="3"  <?php echo $dcDefaultReturnDays === 3  ? 'selected' : ''; ?>>3 days</option>
                                                                        <option value="5"  <?php echo $dcDefaultReturnDays === 5  ? 'selected' : ''; ?>>5 days</option>
                                                                        <option value="7"  <?php echo $dcDefaultReturnDays === 7  ? 'selected' : ''; ?>>7 days (1 week)</option>
                                                                        <option value="10" <?php echo $dcDefaultReturnDays === 10 ? 'selected' : ''; ?>>10 days</option>
                                                                        <option value="14" <?php echo $dcDefaultReturnDays === 14 ? 'selected' : ''; ?>>14 days (2 weeks)</option>
                                                                        <option value="21" <?php echo $dcDefaultReturnDays === 21 ? 'selected' : ''; ?>>21 days (3 weeks)</option>
                                                                        <option value="30" <?php echo $dcDefaultReturnDays === 30 ? 'selected' : ''; ?>>30 days (1 month)</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Delivery Challans -->

                                            <!-- Sub-Tab: Quotation -->
                                            <?php
                                            $quotValidityDays = (int)($ts->QuotValidityDays ?? 7);
                                            ?>
                                            <div class="tab-pane fade<?php echo $_initSubPaneId === 'tab-quotation-settings' ? ' show active' : ''; ?>" id="tab-quotation-settings" role="tabpanel" aria-labelledby="tab-quotation-settings-tab">

                                                <div class="alert alert-outline-primary d-flex align-items-center justify-content-between mb-4" role="alert">
                                                    <div>
                                                        <div class="fw-semibold mb-1">Quotation</div>
                                                        <div class="text-muted small mb-0">Configure default behaviours for quotation creation.</div>
                                                    </div>
                                                    <div class="flex-shrink-0 ms-3">
                                                        <button type="button" class="btn btn-primary" id="btnSaveQuotationSettings">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="quotSettingsSpinner"></span>
                                                            <?php echo 'Save'; ?>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="row g-3">

                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Validity Period</label>
                                                        <div class="p-3 border rounded">
                                                            <div class="row align-items-center g-3">
                                                                <div class="col-md-8">
                                                                    <label class="fw-semibold mb-1" for="quot_ValidityDays">
                                                                        Default Validity Days
                                                                    </label>
                                                                    <div class="form-text mt-0 mb-2">
                                                                        When a quotation is created, the <strong>Validity Date</strong> is automatically pre-filled
                                                                        to today's date plus this many days. Enter a value between <strong>1</strong> and <strong>365</strong>.
                                                                        The user can always change the date manually before saving.
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <input type="number" class="form-control" id="quot_ValidityDays" name="QuotValidityDays"
                                                                           min="1" max="365" value="<?php echo $quotValidityDays; ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>


                                            </div>
                                            <!-- / Sub-Tab: Quotation -->

                                        </div>
                                    </div>
                                    <!-- / Right Side -->

                                </div>

                            </div>
                            <!-- / TOP TAB 2 -->

                        </div>
                        <!-- / Top Tab Content -->

                    </div>

                </div>
            </div>
            <!-- / Content wrapper -->

            <!-- Modals for thermal/banks/msgtemplates are on their own pages -->

            <?php $this->load->view('common/footer_desc'); ?>

        </div>

    </div>
</div>

<?php $this->load->view('common/footer'); ?>


<script>
var CsrfName  = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';

$(document).ready(function () {
    'use strict';

    var savedAppFont = <?php echo json_encode($gsFontFamily); ?>;
    var selectedAppFont = savedAppFont;
    var appFontCdnMap = <?php echo json_encode(array_map(function ($f) { return $f['cdn']; }, $appFontOptions)); ?>;

    /**
     * Ensures the selected Google Font stylesheet is loaded in <head>.
     * @param {string} fontKey - Font key matching appFontCdnMap.
     * @returns {void}
     */
    function ensureAppFontLoaded(fontKey) {
        var cdnUrl = appFontCdnMap[fontKey] || '';
        if (!cdnUrl) return;
        var $existing = $('#r2k-active-font-link');
        if ($existing.length) {
            if ($existing.attr('href') !== cdnUrl) $existing.attr('href', cdnUrl);
            return;
        }
        $('<link>', { id: 'r2k-active-font-link', rel: 'stylesheet', href: cdnUrl }).appendTo('head');
    }

    /**
     * Previews the selected organization font immediately without refreshing.
     * @param {string} fontKey - Selected font key.
     * @returns {void}
     */
    function setAppFontPreview(fontKey) {
        if (!Object.prototype.hasOwnProperty.call(appFontCdnMap, fontKey)) fontKey = 'public-sans';
        selectedAppFont = fontKey;
        ensureAppFontLoaded(fontKey);
        $('html').attr('data-app-font', fontKey);
        $('.app-font-choice').each(function () {
            var selected = $(this).data('app-font-choice') === fontKey;
            $(this).toggleClass('is-selected', selected).attr('aria-checked', selected ? 'true' : 'false');
        });
    }

    $('.app-font-choice').on('click', function () {
        setAppFontPreview($(this).data('app-font-choice'));
    });

    $('#btnSaveFontAppearance').on('click', function () {
        var $btn = $(this);
        var $spinner = $('#fontAppearanceSpinner');
        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');
        ajaxLoading(1);

        $.ajax({
            url: global_services_url + 'api/settings/updateFontAppearance',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: {
                fontFamily: selectedAppFont,
                orgId: parseInt(JwtData.Org.OrgUID, 10),
                userId: parseInt(JwtData.User.UserUID, 10)
            },
            success: function (resp) {
                if (resp.Error) {
                    setAppFontPreview(savedAppFont);
                    showToastNotification(resp.Message || 'Unable to save font family.', 'error');
                    return;
                }
                savedAppFont = resp.fontFamily || selectedAppFont;
                if (!JwtData.GenSettings) JwtData.GenSettings = {};
                JwtData.GenSettings.fontFamily = savedAppFont;
                setAppFontPreview(savedAppFont);
                showToastNotification(resp.Message || 'Font family updated successfully.', 'success');
            },
            error: function () {
                setAppFontPreview(savedAppFont);
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    var fontSizeOptions = <?php echo json_encode($gsFontSizeOptions); ?>;
    var savedAppFontSize = parseInt(<?php echo json_encode($gsAppFontSize); ?>, 10) || 13;
    var selectedAppFontSize = savedAppFontSize;

    /**
     * Previews the selected base font size inside the Appearance preview card.
     * @param {number|string} sizePx - Base font size in pixels (11-18).
     * @returns {void}
     */
    function setAppFontSizePreview(sizePx) {
        sizePx = parseInt(sizePx, 10);
        if (fontSizeOptions.indexOf(sizePx) === -1) sizePx = 13;
        selectedAppFontSize = sizePx;
        $('.app-font-size-choice').each(function () {
            var selected = parseInt($(this).data('app-font-size-choice'), 10) === sizePx;
            $(this).toggleClass('is-selected', selected).attr('aria-checked', selected ? 'true' : 'false');
        });
        var previewEl = document.getElementById('appFontSizePreview');
        if (previewEl) previewEl.style.setProperty('--afsp-base', sizePx + 'px');
        $('#appFontSizePreviewValue').text(sizePx + 'px base');
    }

    $('.app-font-size-choice').on('click', function () {
        setAppFontSizePreview($(this).data('app-font-size-choice'));
    });

    $('#btnSaveFontSizeAppearance').on('click', function () {
        var $btn = $(this);
        var $spinner = $('#fontSizeAppearanceSpinner');
        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');
        ajaxLoading(1);

        $.ajax({
            url: global_services_url + 'api/settings/updateFontSizeAppearance',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: {
                appFontSize: selectedAppFontSize,
                orgId: parseInt(JwtData.Org.OrgUID, 10),
                userId: parseInt(JwtData.User.UserUID, 10)
            },
            success: function (resp) {
                if (resp.Error) {
                    setAppFontSizePreview(savedAppFontSize);
                    showToastNotification(resp.Message || 'Unable to save font size.', 'error');
                    return;
                }
                savedAppFontSize = parseInt(resp.appFontSize, 10) || selectedAppFontSize;
                if (!JwtData.GenSettings) JwtData.GenSettings = {};
                JwtData.GenSettings.appFontSize = savedAppFontSize;
                setAppFontSizePreview(savedAppFontSize);
                showToastNotification(resp.Message || 'Font size updated successfully.', 'success');
            },
            error: function () {
                setAppFontSizePreview(savedAppFontSize);
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    setAppFontSizePreview(savedAppFontSize);

    var savedMobileTheme = <?php echo json_encode($gsMobileTheme); ?>;
    var selectedMobileTheme = savedMobileTheme;
    /**
     * Previews the selected mobile theme and updates card selection state.
     * @param {string} theme - Mobile theme key.
     * @returns {void}
     */
    function setMobileThemePreview(theme) {
        var allowed = ['classic', 'ocean', 'violet', 'sunset'];
        if (allowed.indexOf(theme) === -1) theme = 'classic';
        selectedMobileTheme = theme;
        $('html').attr('data-mobile-theme', theme);
        $('.mobile-theme-choice').each(function () {
            var selected = $(this).data('mobile-theme-choice') === theme;
            $(this).toggleClass('is-selected', selected).attr('aria-checked', selected ? 'true' : 'false');
        });
    }

    $('.mobile-theme-choice').on('click', function () {
        setMobileThemePreview($(this).data('mobile-theme-choice'));
    });

    /* Desktop Hybrid Theme Customizer (persisted via api/settings/updateAppAppearance) */
    var savedAppAppearance = {
        appTheme:   <?php echo json_encode($gsAppTheme); ?>,
        appMode:    <?php echo json_encode($gsAppMode); ?>,
        appAccent:  <?php echo json_encode($gsIsCustomHex ? '' : $gsAppAccent); ?>,
        customHex:  <?php echo json_encode($gsIsCustomHex ? strtolower($gsAppAccent) : ''); ?>,
        appSidebar: <?php echo json_encode($gsAppSidebar); ?>,
        appDensity: <?php echo json_encode($gsAppDensity); ?>,
        appRadius:  <?php echo json_encode($gsAppRadius); ?>,
        appSurface: <?php echo json_encode($gsAppSurface); ?>
    };

    var selectedAppTheme   = savedAppAppearance.appTheme;
    var selectedAppMode    = savedAppAppearance.appMode;
    var selectedAppAccent  = savedAppAppearance.appAccent;
    var selectedCustomHex  = savedAppAppearance.customHex;
    var selectedAppSidebar = savedAppAppearance.appSidebar;
    var selectedAppDensity = savedAppAppearance.appDensity;
    var selectedAppRadius  = savedAppAppearance.appRadius;
    var selectedAppSurface = savedAppAppearance.appSurface;

    var themeRecipes = {
        stripe:   { theme: 'light-indigo',     mode: 'light',    accent: 'indigo',  sidebar: 'light',  density: 'comfortable', radius: 'default', surface: 'elevated' },
        linear:   { theme: 'dark-midnight',    mode: 'dark',     accent: 'indigo',  sidebar: 'dark',   density: 'compact',     radius: 'sharp',   surface: 'bordered' },
        supabase: { theme: 'dark-carbon',      mode: 'dark',     accent: 'emerald', sidebar: 'dark',   density: 'compact',     radius: 'default', surface: 'bordered' },
        notion:   { theme: 'moderate-linen',   mode: 'moderate', accent: 'amber',   sidebar: 'light',  density: 'spacious',    radius: 'rounded', surface: 'flat'     },
        nordic:   { theme: 'moderate-nordic',  mode: 'moderate', accent: 'teal',    sidebar: 'tinted', density: 'comfortable', radius: 'default', surface: 'elevated' }
    };

    /**
     * Converts a 6-digit hex color string into RGB values.
     * @param {string} hex - Color string like '#4f46e5'.
     * @returns {{r: number, g: number, b: number}} RGB components (0-255).
     */
    function hexToRgb(hex) {
        var clean = String(hex || '#4f46e5').replace('#', '');
        if (clean.length === 3) clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
        var num = parseInt(clean, 16) || 0;
        return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 };
    }

    /**
     * Computes relative luminance and picks an accessible text color + WCAG ratio.
     * @param {string} hex - Background hex color.
     * @returns {{ink: string, ratio: number, grade: string}} Contrast details.
     */
    function getButtonContrast(hex) {
        var rgb = hexToRgb(hex);
        var toLin = function (v) {
            var s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        };
        var lum = 0.2126 * toLin(rgb.r) + 0.7152 * toLin(rgb.g) + 0.0722 * toLin(rgb.b);
        var ratioWhite = (1.0 + 0.05) / (lum + 0.05);
        var ratioDark  = (lum + 0.05) / (0.008 + 0.05);
        var useWhite   = ratioWhite >= ratioDark;
        var ratio      = Math.max(ratioWhite, ratioDark);
        var grade      = ratio >= 7 ? 'AAA' : (ratio >= 4.5 ? 'AA' : 'Low');
        return { ink: useWhite ? '#ffffff' : '#0b0f14', ratio: ratio, grade: grade };
    }

    /**
     * Switches the visible desktop theme mode grid (light, moderate, dark).
     * @param {string} mode - Theme mode key.
     * @returns {void}
     */
    function switchAppThemeModeTab(mode) {
        $('.app-theme-mode-btn').each(function () {
            var active = $(this).data('theme-mode-tab') === mode;
            $(this).toggleClass('is-active', active).attr('aria-selected', active ? 'true' : 'false');
        });
        $('[data-theme-mode-panel]').each(function () {
            $(this).toggleClass('d-none', $(this).data('theme-mode-panel') !== mode);
        });
    }

    /**
     * Applies base theme, accent/custom hex, sidebar style, and layout tokens live.
     * @returns {void}
     */
    function syncAppThemePreview() {
        var $html = $('html');
        var rootEl = $html.get(0);
        if (!selectedAppTheme) {
            $html.removeAttr('data-app-theme')
                 .removeAttr('data-theme-mode')
                 .removeAttr('data-app-accent')
                 .removeAttr('data-app-sidebar')
                 .removeAttr('data-app-density')
                 .removeAttr('data-app-radius')
                 .removeAttr('data-app-surface')
                 .attr('data-bs-theme', 'light');
            rootEl.style.removeProperty('--t-primary');
            rootEl.style.removeProperty('--t-primary-hover');
            rootEl.style.removeProperty('--t-primary-soft');
            rootEl.style.removeProperty('--t-primary-rgb');
            rootEl.style.removeProperty('--t-btn-ink');
            $('#wcagContrastBadge').addClass('d-none');
        } else {
            var _lightSidebars = ['light', 'light-warm', 'light-tint'];
            var _sidebarBsTheme = (_lightSidebars.indexOf(selectedAppSidebar) !== -1) ? 'light' : 'dark';
            $html.attr('data-app-theme', selectedAppTheme)
                 .attr('data-theme-mode', selectedAppMode)
                 .attr('data-app-sidebar', selectedAppSidebar)
                 .attr('data-app-density', selectedAppDensity)
                 .attr('data-app-radius', selectedAppRadius)
                 .attr('data-app-surface', selectedAppSurface)
                 .attr('data-bs-theme', selectedAppMode === 'dark' ? 'dark' : 'light');
            $('#layout-menu').attr('data-bs-theme', _sidebarBsTheme);

            if (selectedCustomHex) {
                $html.removeAttr('data-app-accent');
                var rgb = hexToRgb(selectedCustomHex);
                var contrast = getButtonContrast(selectedCustomHex);
                var hoverHex = 'rgb(' + Math.max(0, rgb.r - 22) + ', ' + Math.max(0, rgb.g - 22) + ', ' + Math.max(0, rgb.b - 22) + ')';
                rootEl.style.setProperty('--t-primary', selectedCustomHex);
                rootEl.style.setProperty('--t-primary-hover', hoverHex);
                rootEl.style.setProperty('--t-primary-soft', 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', 0.14)');
                rootEl.style.setProperty('--t-primary-rgb', rgb.r + ', ' + rgb.g + ', ' + rgb.b);
                rootEl.style.setProperty('--t-btn-ink', contrast.ink);
            } else {
                $('#r2k-custom-accent-style').remove();
                rootEl.style.removeProperty('--t-primary');
                rootEl.style.removeProperty('--t-primary-hover');
                rootEl.style.removeProperty('--t-primary-soft');
                rootEl.style.removeProperty('--t-primary-rgb');
                rootEl.style.removeProperty('--t-btn-ink');
                if (selectedAppAccent) {
                    $html.attr('data-app-accent', selectedAppAccent);
                } else {
                    $html.removeAttr('data-app-accent');
                }
            }

            /* Update live WCAG contrast indicator for active primary button */
            var activePrimary = getComputedStyle(rootEl).getPropertyValue('--t-primary').trim() || '#4f46e5';
            var activeCheck = getButtonContrast(activePrimary);
            var $wcag = $('#wcagContrastBadge');
            $wcag.removeClass('d-none')
                 .toggleClass('is-warn', activeCheck.grade === 'Low')
                 .find('span').text('Contrast ' + activeCheck.ratio.toFixed(1) + ':1 · ' + activeCheck.grade);
        }

        $('.app-theme-card').each(function () {
            var isSel = $(this).data('app-theme-choice') === selectedAppTheme;
            $(this).toggleClass('is-selected', isSel).attr('aria-checked', isSel ? 'true' : 'false');
        });
        $('.accent-swatch-btn').each(function () {
            var isSel = !selectedCustomHex && String($(this).data('app-accent-choice') || '') === selectedAppAccent;
            $(this).toggleClass('is-selected', isSel).attr('aria-checked', isSel ? 'true' : 'false');
        });
        $('.sidebar-style-card').each(function () {
            var isSel = $(this).data('app-sidebar-choice') === selectedAppSidebar;
            $(this).toggleClass('is-selected', isSel).attr('aria-checked', isSel ? 'true' : 'false');
        });
        $('[data-app-density-choice]').each(function () {
            $(this).toggleClass('is-selected', $(this).data('app-density-choice') === selectedAppDensity);
        });
        $('[data-app-radius-choice]').each(function () {
            $(this).toggleClass('is-selected', $(this).data('app-radius-choice') === selectedAppRadius);
        });
        $('[data-app-surface-choice]').each(function () {
            $(this).toggleClass('is-selected', $(this).data('app-surface-choice') === selectedAppSurface);
        });
    }

    /**
     * Ensures a base theme is active before toggling secondary layout options.
     * @returns {void}
     */
    function ensureBaseThemeActive() {
        if (!selectedAppTheme) {
            selectedAppTheme = 'light-indigo';
            selectedAppMode = 'light';
        }
    }

    $('.recipe-pill').on('click', function () {
        var r = themeRecipes[$(this).data('recipe')];
        if (!r) return;
        selectedAppTheme   = r.theme;
        selectedAppMode    = r.mode;
        selectedAppAccent  = r.accent;
        selectedCustomHex  = '';
        selectedAppSidebar = r.sidebar;
        selectedAppDensity = r.density;
        selectedAppRadius  = r.radius;
        selectedAppSurface = r.surface;
        switchAppThemeModeTab(r.mode);
        syncAppThemePreview();
    });

    $('.app-theme-mode-btn').on('click', function () {
        switchAppThemeModeTab($(this).data('theme-mode-tab'));
    });

    $('.app-theme-card').on('click', function () {
        selectedAppTheme = $(this).data('app-theme-choice');
        selectedAppMode  = $(this).data('app-theme-mode');
        syncAppThemePreview();
    });

    $('.accent-swatch-btn').on('click', function () {
        selectedAppAccent = String($(this).data('app-accent-choice') || '');
        selectedCustomHex = '';
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    $('#customBrandColorInput').on('input change', function () {
        var hex = String($(this).val() || '#4f46e5');
        selectedCustomHex = hex;
        selectedAppAccent = '';
        $('#customBrandColorHex').text(hex.toUpperCase());
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    /* Sidebar mode tab switching */
    (function () {
        var modeMap = {
            'light': 'light', 'light-warm': 'light', 'light-tint': 'light',
            'tinted': 'moderate', 'moderate-grey': 'moderate', 'moderate-soft': 'moderate',
            'dark': 'dark', 'dark-deep': 'dark', 'dark-tinted': 'dark'
        };
        /* Activate the tab that owns the currently-saved sidebar choice */
        var initMode = modeMap[selectedAppSidebar] || 'dark';
        $('[data-sidebar-mode-tab]').toggleClass('is-active', false).attr('aria-selected', 'false');
        $('[data-sidebar-mode-panel]').removeClass('is-active');
        $('[data-sidebar-mode-tab="' + initMode + '"]').addClass('is-active').attr('aria-selected', 'true');
        $('[data-sidebar-mode-panel="' + initMode + '"]').addClass('is-active');

        $('[data-sidebar-mode-tab]').on('click', function () {
            var mode = $(this).data('sidebar-mode-tab');
            $('[data-sidebar-mode-tab]').removeClass('is-active').attr('aria-selected', 'false');
            $('[data-sidebar-mode-panel]').removeClass('is-active');
            $(this).addClass('is-active').attr('aria-selected', 'true');
            $('[data-sidebar-mode-panel="' + mode + '"]').addClass('is-active');
        });
    }());

    $('.sidebar-style-card').on('click', function () {
        selectedAppSidebar = $(this).data('app-sidebar-choice');
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    $('[data-app-density-choice]').on('click', function () {
        selectedAppDensity = $(this).data('app-density-choice');
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    $('[data-app-radius-choice]').on('click', function () {
        selectedAppRadius = $(this).data('app-radius-choice');
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    $('[data-app-surface-choice]').on('click', function () {
        selectedAppSurface = $(this).data('app-surface-choice');
        ensureBaseThemeActive();
        syncAppThemePreview();
    });

    $('#btnResetAppThemePreview').on('click', function () {
        selectedAppTheme   = 'light-indigo';
        selectedAppMode    = 'light';
        selectedAppAccent  = '';
        selectedCustomHex  = '';
        selectedAppSidebar = 'dark';
        selectedAppDensity = 'comfortable';
        selectedAppRadius  = 'default';
        selectedAppSurface = 'elevated';
        switchAppThemeModeTab('light');
        syncAppThemePreview();
        showToastNotification('Default theme selected. Click Apply Changes to save.', 'info');
    });

    $('#btnApplyAppThemePreview').on('click', function () {
        var $btn = $(this);
        var $spinner = $('#appThemeSpinner');
        var payloadAccent = selectedCustomHex || selectedAppAccent || '';

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');
        ajaxLoading(1);

        $.ajax({
            url: global_services_url + 'api/settings/updateAppAppearance',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: {
                appTheme:   selectedAppTheme,
                appAccent:  payloadAccent,
                appSidebar: selectedAppSidebar,
                appDensity: selectedAppDensity,
                appRadius:  selectedAppRadius,
                appSurface: selectedAppSurface,
                orgId:      parseInt(JwtData.Org.OrgUID, 10),
                userId:     parseInt(JwtData.User.UserUID, 10)
            },
            success: function (resp) {
                if (resp.Error) {
                    revertAppAppearance();
                    showToastNotification(resp.Message || 'Unable to save theme appearance.', 'error');
                    return;
                }
                var savedHex = (resp.appAccent && /^#[0-9a-fA-F]{6}$/.test(resp.appAccent)) ? resp.appAccent.toLowerCase() : '';
                savedAppAppearance = {
                    appTheme:   resp.appTheme   || selectedAppTheme,
                    appMode:    selectedAppMode,
                    appAccent:  savedHex ? '' : (resp.appAccent || ''),
                    customHex:  savedHex,
                    appSidebar: resp.appSidebar || selectedAppSidebar,
                    appDensity: resp.appDensity || selectedAppDensity,
                    appRadius:  resp.appRadius  || selectedAppRadius,
                    appSurface: resp.appSurface || selectedAppSurface
                };
                if (!JwtData.GenSettings) JwtData.GenSettings = {};
                JwtData.GenSettings.appTheme   = savedAppAppearance.appTheme;
                JwtData.GenSettings.appAccent  = savedHex || savedAppAppearance.appAccent;
                JwtData.GenSettings.appSidebar = savedAppAppearance.appSidebar;
                JwtData.GenSettings.appDensity = savedAppAppearance.appDensity;
                JwtData.GenSettings.appRadius  = savedAppAppearance.appRadius;
                JwtData.GenSettings.appSurface = savedAppAppearance.appSurface;
                syncAppThemePreview();
                showToastNotification(resp.Message || 'Theme appearance saved successfully.', 'success');
            },
            error: function () {
                revertAppAppearance();
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    /**
     * Reverts live theme controls back to the last persisted server state.
     * @returns {void}
     */
    function revertAppAppearance() {
        selectedAppTheme   = savedAppAppearance.appTheme;
        selectedAppMode    = savedAppAppearance.appMode;
        selectedAppAccent  = savedAppAppearance.appAccent;
        selectedCustomHex  = savedAppAppearance.customHex;
        selectedAppSidebar = savedAppAppearance.appSidebar;
        selectedAppDensity = savedAppAppearance.appDensity;
        selectedAppRadius  = savedAppAppearance.appRadius;
        selectedAppSurface = savedAppAppearance.appSurface;
        switchAppThemeModeTab(selectedAppMode);
        syncAppThemePreview();
    }

    if (selectedCustomHex) {
        $('#customBrandColorInput').val(selectedCustomHex);
        $('#customBrandColorHex').text(selectedCustomHex.toUpperCase());
    }
    switchAppThemeModeTab(selectedAppMode);
    syncAppThemePreview();

    $('#btnSaveMobileAppearance').on('click', function () {
        var $btn = $(this);
        var $spinner = $('#mobileAppearanceSpinner');
        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');
        ajaxLoading(1);

        $.ajax({
            url: global_services_url + 'api/settings/updateMobileAppearance',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: {
                MobileTheme: selectedMobileTheme,
                orgId: parseInt(JwtData.Org.OrgUID, 10),
                userId: parseInt(JwtData.User.UserUID, 10)
            },
            success: function (resp) {
                if (resp.Error) {
                    showToastNotification(resp.Message || 'Unable to save mobile appearance.', 'error');
                    return;
                }
                savedMobileTheme = selectedMobileTheme;
                if (!JwtData.GenSettings) JwtData.GenSettings = {};
                JwtData.GenSettings.MobileTheme = selectedMobileTheme;
                showToastNotification(resp.Message || 'Mobile appearance saved successfully.', 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    $('#btnSaveGeneralSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#gsSpinner');

        var currency = $('#gs_CurrenySymbol').val().trim();
        if (!currency) {
            showToastNotification('Currency symbol is required.', 'error');
            return;
        }

        var empPrefix = $('#gs_EmpCodePrefix').val().trim().toUpperCase();
        if (!empPrefix || !/^[A-Z0-9]{1,10}$/.test(empPrefix)) {
            showToastNotification('Employee code prefix must be 1–10 letters/digits.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateGeneralSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                CurrenySymbol          : currency,
RowLimit               : $('#gs_RowLimit').val(),
                FYStartMonth           : $('#gs_FYStartMonth').val(),
                DefaultSalutationUID   : $('#gs_DefaultSalutationUID').val(),
                SerialNoDisplay        : $('#gs_SerialNoDisplay').is(':checked')    ? 1 : 0,
                EnableStorage          : $('#gs_EnableStorage').is(':checked')      ? 1 : 0,
                MandatoryStorage       : $('#gs_MandatoryStorage').is(':checked')   ? 1 : 0,
                ShowStats              : $('#gs_ShowStats').is(':checked')          ? 1 : 0,
                StatsDefaultOpen       : $('#gs_StatsDefaultOpen').is(':checked')   ? 1 : 0,
                EnableAIAssistant      : $('#gs_EnableAIAssistant').is(':checked')  ? 1 : 0,
                TwoStepLogin           : $('#gs_TwoStepLogin').is(':checked')       ? 1 : 0,
                MaxShippingAddr        : $('#gs_MaxShippingAddr').val(),
                QtyMaxLength           : $('#gs_QtyMaxLength').val(),

                FormDateFormat         : $('#FormDateFormat').val(),
                ListDateFormat         : $('#ListDateFormat').val(),
                PrintDateFormat        : $('#PrintDateFormat').val(),
                FormDateTimeFormat     : $('#FormDateTimeFormat').val(),
                ListDateTimeFormat     : $('#ListDateTimeFormat').val(),
                PrintDateTimeFormat    : $('#PrintDateTimeFormat').val(),
                EmpCodePrefix          : empPrefix,
                EmpCodeSeparator       : $('#gs_EmpCodeSeparator').val(),
                EmpCodeDigits          : $('#gs_EmpCodeDigits').val(),
                orgId              : parseInt(JwtData.Org.OrgUID, 10),
                userId             : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                if (resp.Error) {
                    showToastNotification(resp.Message, 'error');
                    $btn.prop('disabled', false);
                    $spinner.addClass('d-none');
                    return;
                }
                // Settings saved — silently refresh app cache so new settings take effect
                // on the next request without needing a page reload.
                $.ajax({
                    url    : global_services_url + 'api/auth/refreshAppCache',
                    method : 'POST',
                    headers: { Authorization: 'Bearer ' + JwtToken },
                }).always(function () {
                    showToastNotification(resp.Message, 'success');
                    $btn.prop('disabled', false);
                    $spinner.addClass('d-none');
                });
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
            },
            complete: function() { ajaxLoading(0); }
        });
    });

    // ── Employee Code live preview ────────────────────────────────────────────
    function _updateEmpCodePreview() {
        var prefix = $('#gs_EmpCodePrefix').val().trim().toUpperCase() || 'EMP';
        var sep    = $('#gs_EmpCodeSeparator').val();
        var digits = parseInt($('#gs_EmpCodeDigits').val(), 10) || 4;
        var num    = String(1).padStart(digits, '0');
        $('#empCodePreview').text(prefix + (sep === 'none' ? '' : sep) + num);
    }

    $('#gs_EmpCodePrefix').on('input', _updateEmpCodePreview);
    $('#gs_EmpCodeSeparator, #gs_EmpCodeDigits').on('change', _updateEmpCodePreview);

    // ── Product Settings save ─────────────────────────────────────────────────
    $('#btnSaveProductSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#psSpinner');

        if (!$('#ps_ProductType').val() || !$('#ps_DiscountType').val() ||
            !$('#ps_ProductTax').val()  || !$('#ps_TaxDetail').val()) {
            showToastNotification('Please select all four fields.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateProductSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                DefaultProductTypeUID  : $('#ps_ProductType').val(),
                DefaultDiscountTypeUID : $('#ps_DiscountType').val(),
                DefaultProductTaxUID   : $('#ps_ProductTax').val(),
                DefaultTaxDetailUID    : $('#ps_TaxDetail').val(),
                orgId              : parseInt(JwtData.Org.OrgUID, 10),
                userId             : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Save Transaction General Settings (T&C) ──────────────────────────────
    $('#btnSaveTxnGeneral').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#tgSpinner');

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                BelowPurchasePriceAction   : $('input[name="BelowPurchasePriceAction"]:checked').val() || 'warn',
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                InvoiceDueDays             : $('#inv_DueDays').val(),
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Invoice cancel action card selection ──────────────────────────────────
    window.selectCancelAction = function (value) {
        $('input[name="InvoiceCancelAction"]').val([value]);
        $('input[name="InvoiceCancelAction"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="InvoiceCancelAction"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Sales Return cancel action card selection ─────────────────────────────
    window.selectSRCancelAction = function (value) {
        $('input[name="SalesReturnCancelAction"]').val([value]);
        $('input[name="SalesReturnCancelAction"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="SalesReturnCancelAction"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Sales Return method card selection ────────────────────────────────────
    window.selectSRMethod = function (value) {
        $('input[name="SalesReturnItemMethod"]').val([value]);
        $('input[name="SalesReturnItemMethod"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="SalesReturnItemMethod"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Purchase Return cancel action card selection ──────────────────────────
    window.selectPRCancelAction = function (value) {
        $('input[name="PurchaseReturnCancelAction"]').val([value]);
        $('input[name="PurchaseReturnCancelAction"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="PurchaseReturnCancelAction"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Purchase Return method card selection ─────────────────────────────────
    window.selectPRMethod = function (value) {
        $('input[name="PurchaseReturnItemMethod"]').val([value]);
        $('input[name="PurchaseReturnItemMethod"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="PurchaseReturnItemMethod"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Purchase cancel action card selection ─────────────────────────────────
    window.selectPurchCancelAction = function (value) {
        $('input[name="PurchaseCancelAction"]').val([value]);
        $('input[name="PurchaseCancelAction"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="PurchaseCancelAction"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Combo price distribution card selection ───────────────────────────────
    window.selectComboPriceDist = function (value) {
        $('input[name="ComboPriceDistribution"]').val([value]);
        $('input[name="ComboPriceDistribution"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="ComboPriceDistribution"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Below purchase price action card selection ────────────────────────────
    window.selectBelowPurchaseAction = function (value) {
        $('input[name="BelowPurchasePriceAction"]').val([value]);
        $('input[name="BelowPurchasePriceAction"]').closest('.border').each(function () {
            $(this).removeClass('border-primary bg-label-primary');
        });
        $('input[name="BelowPurchasePriceAction"][value="' + value + '"]')
            .closest('.border').addClass('border-primary bg-label-primary');
    };

    // ── Save Purchase Return Settings ─────────────────────────────────────────
    $('#btnSavePurchaseReturnSettings').on('click', function () {
        var $btn    = $(this);
        var $spinner = $('#prSpinner');
        var method  = $('input[name="PurchaseReturnItemMethod"]:checked').val();

        if (!method) {
            showToastNotification('Please select a purchase return item method.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : method,
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Save Transaction Settings ─────────────────────────────────────────────
    // ── Transaction General Settings (date formats) save ─────────────────────

    $('#btnSaveTransactionSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#tsSpinner');
        var action   = $('input[name="InvoiceCancelAction"]:checked').val();

        if (!action) {
            showToastNotification('Please select a cancellation action.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                InvoiceCancelAction        : action,
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                InvoiceDueDays             : $('#inv_DueDays').val(),
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Auto Update Purchase Price description ───────────────────────────────
    var _purchPriceUpdateDescs = {
        'off'    : 'No action will be taken. The product\'s stored purchase price remains unchanged even if the billed price is different.',
        'auto'   : 'On saving a purchase bill, the system will automatically update the product\'s purchase price whenever the billed price differs — no prompt shown.',
        'manual' : 'On saving a purchase bill, if any item\'s billed price differs from the stored purchase price, you will be asked whether to update the product\'s purchase price before saving.'
    };
    /**
     * @param {string} val
     * @returns {void}
     */
    function _updatePurchPriceDesc(val) {
        $('#purchAutoUpdateDesc').text(_purchPriceUpdateDescs[val] || '');
    }
    _updatePurchPriceDesc($('#purch_AutoUpdatePurchasePrice').val());
    $('#purch_AutoUpdatePurchasePrice').on('change', function () {
        _updatePurchPriceDesc($(this).val());
    });

    // ── Save Purchase Settings ───────────────────────────────────────────────
    $('#btnSavePurchaseSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#purchSpinner');

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Save Delivery Challan Settings ──────────────────────────────────────
    $('#btnSaveDCSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#dcSettingsSpinner');

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                // carry existing values unchanged
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Save Sales Return Settings ───────────────────────────────────────────
    $('#btnSaveSalesReturnSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#srSpinner');
        var method   = $('input[name="SalesReturnItemMethod"]:checked').val();

        if (!method) {
            showToastNotification('Please select a sales return item method.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : method,
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                QuotValidityDays           : $('#quot_ValidityDays').val(),
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── Save Quotation Settings ──────────────────────────────────────────────
    $('#btnSaveQuotationSettings').on('click', function () {
        var $btn     = $(this);
        var $spinner = $('#quotSettingsSpinner');
        var days     = parseInt($('#quot_ValidityDays').val(), 10);

        if (isNaN(days) || days < 1 || days > 365) {
            showToastNotification('Validity days must be between 1 and 365.', 'error');
            return;
        }

        $btn.prop('disabled', true);
        $spinner.removeClass('d-none');

        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/settings/updateTransactionSettings',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                QuotValidityDays           : days,
                DCDefaultReturnDays        : $('#dc_DefaultReturnDays').val(),
                InvoiceCancelAction        : $('input[name="InvoiceCancelAction"]:checked').val()        || 'ask',
                SalesReturnCancelAction    : $('input[name="SalesReturnCancelAction"]:checked').val()    || 'ask',
                SalesReturnItemMethod      : $('input[name="SalesReturnItemMethod"]:checked').val()      || 'Manual',
                PurchaseReturnCancelAction : $('input[name="PurchaseReturnCancelAction"]:checked').val() || 'ask',
                PurchaseReturnItemMethod   : $('input[name="PurchaseReturnItemMethod"]:checked').val()   || 'Manual',
                PurchaseCancelAction       : $('input[name="PurchaseCancelAction"]:checked').val()       || 'ask',
                PurchaseShowSignature      : $('#purch_ShowSignature').is(':checked') ? 1 : 0,
                PurchaseShowTerms          : $('#purch_ShowTerms').is(':checked')    ? 1 : 0,
                AutoUpdatePurchasePrice    : $('#purch_AutoUpdatePurchasePrice').val() || 'off',
                TermsAndConditions         : $('#txn_TermsAndConditions').val(),
                HideNavOnTransForm         : $('#txn_HideNavOnTransForm').is(':checked') ? 1 : 0,
                ShowProductDescription     : $('#txn_ShowProductDescription').is(':checked') ? 1 : 0,
                ShowTransactionStats       : $('#txn_ShowTransactionStats').is(':checked')   ? 1 : 0,
                EnableCostCenter           : $('#txn_EnableCostCenter').is(':checked') ? 1 : 0,
                ComboPriceDistribution     : $('input[name="ComboPriceDistribution"]:checked').val() || 'ratio',
                DefaultTransactionType     : $('#txn_DefaultTransactionType').val() || 'regular',
                orgId                  : parseInt(JwtData.Org.OrgUID, 10),
                userId                 : parseInt(JwtData.User.UserUID, 10),
            },
            success: function (resp) {
                showToastNotification(resp.Message, resp.Error ? 'error' : 'success');
            },
            error: function () {
                showToastNotification('Request failed. Please try again.', 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
                $spinner.addClass('d-none');
                ajaxLoading(0);
            }
        });
    });

    // ── URL sync: tab=general|transaction & section=<slug> ───────────────────
    var _gsPaneSection = {
        'tab-general':                  { tab: 'general',     section: 'preferences' },
        'tab-product':                  { tab: 'general',     section: 'products' },
        'tab-txn-general':              { tab: 'transaction', section: 'general' },
        'tab-invoice-settings':         { tab: 'transaction', section: 'invoice' },
        'tab-sales-return-settings':    { tab: 'transaction', section: 'sales-return' },
        'tab-purchase-return-settings': { tab: 'transaction', section: 'purchase-return' },
        'tab-purchase-settings':        { tab: 'transaction', section: 'purchase' },
        'tab-dc-settings':              { tab: 'transaction', section: 'delivery-challans' },
        'tab-quotation-settings':       { tab: 'transaction', section: 'quotation' },
    };

    /**
     * Updates the URL bar with ?tab=<tab>&section=<section> using replaceState.
     * @param {string} tab - 'general' or 'transaction'
     * @param {string} section - section slug
     * @returns {void}
     */
    function _gsUpdateUrl(tab, section) {
        var params = new URLSearchParams();
        params.set('tab', tab);
        params.set('section', section);
        history.replaceState(null, '', window.location.pathname + '?' + params.toString());
    }

    /* Sub-tab (pill) click — determines both tab and section from pane ID */
    $(document).on('shown.bs.tab', '.gs-tab-link', function () {
        var paneId = ($(this).data('bs-target') || '').replace('#', '');
        var d = _gsPaneSection[paneId];
        if (d) { _gsUpdateUrl(d.tab, d.section); }
    });

    /* Top-level tab click — reads the currently active sub-tab within the new pane */
    $(document).on('shown.bs.tab', '.gs-top-link', function () {
        var topPaneId = ($(this).data('bs-target') || '').replace('#', '');
        var $activePill = $('#' + topPaneId).find('.gs-tab-link.active');
        var paneId = ($activePill.data('bs-target') || '').replace('#', '');
        var d = _gsPaneSection[paneId];
        if (d) { _gsUpdateUrl(d.tab, d.section); }
    });

});
</script>
