<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
$_initTopTab    = $InitTopTab    ?? 'general';
$_initSubPaneId = $InitSubPaneId ?? 'tab-general';
$_isGeneral     = $_initTopTab === 'general';
$_isTxn         = $_initTopTab === 'transaction';
$gsMobileTheme  = $GenSettings->MobileTheme ?? 'classic';
if (!in_array($gsMobileTheme, ['classic', 'ocean', 'violet', 'sunset'], true)) { $gsMobileTheme = 'classic'; }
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

                                            <a class="nav-link gs-tab-link gs-mobile-appearance-link<?php echo $_initSubPaneId === 'tab-appearance' ? ' active' : ''; ?> px-4 py-3" id="tab-appearance-tab"
                                                data-bs-toggle="pill" data-bs-target="#tab-appearance"
                                                role="tab" aria-controls="tab-appearance" aria-selected="<?php echo $_initSubPaneId === 'tab-appearance' ? 'true' : 'false'; ?>"
                                                href="javascript:void(0);">
                                                <i class="ph ph-palette me-2"></i>Appearance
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
                                                <p class="text-muted fw-semibold mb-2" style="font-size:var(--r2k-text-75);text-transform:uppercase;letter-spacing:.5px;">Regional &amp; Currency</p>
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
                                                        <i class="ph ph-calendar" style="font-size:1.15rem;color:#b45309;"></i>
                                                        <span class="fw-bold" style="font-size:.92rem;">Financial Year</span>
                                                        <span class="badge bg-label-warning ms-1" style="font-size:var(--r2k-text-xs);letter-spacing:.3px;">Critical Setting</span>
                                                    </div>
                                                    <p class="text-muted mb-3" style="font-size:.79rem;">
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
                                                                <div class="text-muted mb-1" style="font-size:.71rem;font-weight:600;text-transform:uppercase;letter-spacing:.4px;">Current Financial Year</div>
                                                                <div class="fw-bold" style="font-size:.95rem;color:#b45309;">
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
                                                <p class="text-muted fw-semibold mb-2" style="font-size:var(--r2k-text-75);text-transform:uppercase;letter-spacing:.5px;">Display Preferences</p>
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
                                                <p class="text-muted fw-semibold mb-2" style="font-size:var(--r2k-text-75);text-transform:uppercase;letter-spacing:.5px;">Input Limits</p>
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
                                                <p class="text-muted fw-semibold mb-3" style="font-size:var(--r2k-text-75);text-transform:uppercase;letter-spacing:.5px;">Features</p>

                                                <!-- Storage sub-group -->
                                                <div class="border rounded p-3 mb-3">
                                                    <div class="fw-semibold mb-3" style="font-size:var(--r2k-text-82);">Storage &amp; Warehouse</div>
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
                                                    <div class="fw-semibold mb-3" style="font-size:var(--r2k-text-82);">Stats Panel</div>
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
                                                    <div class="fw-semibold mb-3" style="font-size:var(--r2k-text-82);">AI Assistant</div>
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
                                                        <i class="ph ph-shield-check text-primary" style="font-size:1rem;"></i>
                                                        <span class="fw-semibold" style="font-size:var(--r2k-text-82);">Login Security</span>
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
                                                <p class="text-muted fw-semibold mb-2" style="font-size:var(--r2k-text-75);text-transform:uppercase;letter-spacing:.5px;">HRMS</p>

                                                <div class="border rounded p-3 mb-4">
                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                        <i class="ph ph-identification-card text-primary" style="font-size:1rem;"></i>
                                                        <span class="fw-semibold" style="font-size:var(--r2k-text-88);">Employee Code Format</span>
                                                    </div>
                                                    <p class="text-muted mb-3" style="font-size:var(--r2k-text-78);">Define how auto-generated employee codes are structured. The code is built as <strong>Prefix + Separator + Number</strong>.</p>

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
                                                        <span class="text-muted" style="font-size:var(--r2k-text-78);">Preview:</span>
                                                        <span id="empCodePreview" class="badge bg-label-primary fw-semibold px-3 py-2" style="font-size:var(--r2k-text-82); letter-spacing:.5px; font-family:monospace;"><?php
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
                                                <div class="mobile-appearance-panel">
                                                    <div class="d-flex align-items-start justify-content-between gap-3 mb-4">
                                                        <div>
                                                            <h5 class="mb-1">Mobile appearance</h5>
                                                            <p class="text-muted mb-0 small">Choose the color style used across the app on phones. Your preview updates immediately; save to keep it for your organisation.</p>
                                                        </div>
                                                        <button type="button" class="btn btn-primary flex-shrink-0" id="btnSaveMobileAppearance">
                                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="mobileAppearanceSpinner"></span>
                                                            Save
                                                        </button>
                                                    </div>

                                                    <div class="mobile-theme-grid" role="radiogroup" aria-label="Mobile appearance theme">
                                                        <?php
                                                        $mobileThemeOptions = [
                                                            'classic' => ['Classic', 'Warm cream and forest green', '#1F3D2B', '#F7F5F1'],
                                                            'ocean'   => ['Ocean', 'Calm blue and light mist', '#176B87', '#F2F8FA'],
                                                            'violet'  => ['Violet', 'Soft lavender and plum', '#6650A4', '#F7F5FB'],
                                                            'sunset'  => ['Sunset', 'Warm terracotta and sand', '#A84F3B', '#FBF6F2'],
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
                                                    <div class="mobile-appearance-note"><i class="ph ph-device-mobile me-1"></i> This appearance setting is applied only at mobile widths. Desktop colors stay unchanged.</div>
                                                </div>
                                            </div>
                                            <!-- / Mobile Appearance -->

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
                                                                    <p class="text-muted mb-0" style="font-size:var(--r2k-text-75);"><em>E.g. Items ₹10 + ₹8 = ₹18 sum, combo ₹20 → stored as ₹11.11 + ₹8.89</em></p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100 <?php echo $tgsComboDist === 'average' ? 'border-primary bg-label-primary' : ''; ?>" style="cursor:pointer;" onclick="selectComboPriceDist('average')">
                                                                    <div class="d-flex align-items-center gap-2 mb-2">
                                                                        <input class="form-check-input mt-0" type="radio" name="ComboPriceDistribution" id="cpd_average" value="average" <?php echo $tgsComboDist === 'average' ? 'checked' : ''; ?>>
                                                                        <label class="fw-semibold mb-0" for="cpd_average" style="cursor:pointer;">Equal Split (Average)</label>
                                                                    </div>
                                                                    <p class="text-muted small mb-1">The price difference is divided equally across all component items regardless of their individual prices. Simple and predictable — each component gets the same adjustment.</p>
                                                                    <p class="text-muted mb-0" style="font-size:var(--r2k-text-75);"><em>E.g. Items ₹10 + ₹8 = ₹18 sum, combo ₹20 → stored as ₹11 + ₹9</em></p>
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

    var savedMobileTheme = <?php echo json_encode($gsMobileTheme); ?>;
    var selectedMobileTheme = savedMobileTheme;
    function setMobileThemePreview(theme) {
        var allowed = ['classic', 'ocean', 'violet', 'sunset'];
        if (allowed.indexOf(theme) === -1) theme = 'classic';
        selectedMobileTheme = theme;
        document.documentElement.setAttribute('data-mobile-theme', theme);
        $('.mobile-theme-choice').each(function () {
            var selected = $(this).data('mobile-theme-choice') === theme;
            $(this).toggleClass('is-selected', selected).attr('aria-checked', selected ? 'true' : 'false');
        });
    }

    $('.mobile-theme-choice').on('click', function () {
        setMobileThemePreview($(this).data('mobile-theme-choice'));
    });

    var appearanceMobileQuery = window.matchMedia('(max-width: 767.98px)');
    function keepAppearanceTabMobileOnly() {
        if (!appearanceMobileQuery.matches && $('#tab-appearance-tab').hasClass('active')) {
            bootstrap.Tab.getOrCreateInstance(document.getElementById('tab-general-tab')).show();
        }
    }
    if (appearanceMobileQuery.addEventListener) {
        appearanceMobileQuery.addEventListener('change', keepAppearanceTabMobileOnly);
    } else if (appearanceMobileQuery.addListener) {
        appearanceMobileQuery.addListener(keepAppearanceTabMobileOnly);
    }
    keepAppearanceTabMobileOnly();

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
