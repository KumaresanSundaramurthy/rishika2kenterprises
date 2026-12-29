<?php defined('BASEPATH') or exit('No direct script access allowed');
$initModule = $this->pageData['InitModule'] ?? '';
?>
<link rel="stylesheet" href="<?php echo _assetV('/assets/css/settings/dataimport.css'); ?>" />

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>

                <!-- ── Filter row (matches products page style) ── -->
                <div class="apex-filter-row">
                    <div class="apex-filter-spacer"></div>
                    <div class="dropdown">
                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="true" aria-expanded="false">
                            <i class="ph ph-download-simple me-1"></i>Download Template
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end r2k-export-menu r2k-text-82" style="min-width:260px">
                            <li><a class="dropdown-item" href="<?php echo site_url('settings/dataimport/template/customers'); ?>"><i class="ph ph-users-three me-2 text-primary"></i>Customers <small class="text-muted ms-1">(Sample CSV for customer import)</small></a></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('settings/dataimport/template/vendors'); ?>"><i class="ph ph-storefront me-2 text-warning"></i>Vendors <small class="text-muted ms-1">(Sample CSV for vendor import)</small></a></li>
                            <li><a class="dropdown-item" href="<?php echo site_url('settings/dataimport/template/products'); ?>"><i class="ph ph-package me-2 text-success"></i>Products <small class="text-muted ms-1">(Sample CSV for product import)</small></a></li>
                        </ul>
                    </div>
                    <a href="<?php echo site_url('settings/dataimport/history'); ?>" class="apex-filter-btn" title="View Import History">
                        <i class="ph ph-clock-clockwise me-1"></i>History
                    </a>
                </div>

                <div class="container-xxl flex-grow-1">

                    <div class="card apex-main-card">

                        <div class="card-body p-4">

                            <!-- ── 3-Step progress ── -->
                            <div class="di-steps" id="diSteps">
                                <div class="di-step active" data-step="1">
                                    <div class="di-step-circle">1</div>
                                    <div class="di-step-label">Select &amp; Upload</div>
                                </div>
                                <div class="di-step-line"></div>
                                <div class="di-step" data-step="2">
                                    <div class="di-step-circle">2</div>
                                    <div class="di-step-label">Map Columns</div>
                                </div>
                                <div class="di-step-line"></div>
                                <div class="di-step" data-step="3">
                                    <div class="di-step-circle">3</div>
                                    <div class="di-step-label">Review &amp; Import</div>
                                </div>
                            </div>

                            <hr class="di-steps-divider" />

                            <!-- ── STEP 1: Module select + upload ── -->
                            <div class="di-step-panel" id="diPanel1">
                                <h6 class="di-panel-title">Select module &amp; upload your CSV file</h6>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Module <span class="text-danger">*</span></label>
                                    <div class="di-module-grid" id="diModuleGrid">
                                        <label class="di-module-card <?php echo $initModule === 'customers' ? 'selected' : ''; ?>">
                                            <input type="radio" name="diModule" value="customers" <?php echo $initModule === 'customers' ? 'checked' : ''; ?> />
                                            <i class="ph ph-users-three di-module-icon"></i>
                                            <span>Customers</span>
                                        </label>
                                        <label class="di-module-card <?php echo $initModule === 'vendors' ? 'selected' : ''; ?>">
                                            <input type="radio" name="diModule" value="vendors" <?php echo $initModule === 'vendors' ? 'checked' : ''; ?> />
                                            <i class="ph ph-storefront di-module-icon"></i>
                                            <span>Vendors</span>
                                        </label>
                                        <label class="di-module-card <?php echo $initModule === 'products' ? 'selected' : ''; ?>">
                                            <input type="radio" name="diModule" value="products" <?php echo $initModule === 'products' ? 'checked' : ''; ?> />
                                            <i class="ph ph-package di-module-icon"></i>
                                            <span>Products</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Drop zone -->
                                <div class="di-drop-zone" id="diDropZone">
                                    <i class="ph ph-upload-simple di-drop-icon"></i>
                                    <div class="di-drop-title">Drag &amp; drop your CSV file here</div>
                                    <div class="di-drop-sub">or click to browse — CSV files only, max 5 MB</div>
                                    <input type="file" id="diFileInput" accept=".csv" style="display:none;" />
                                </div>

                                <!-- Selected file info -->
                                <div class="di-file-info d-none" id="diFileInfo">
                                    <i class="ph ph-file-csv di-file-icon"></i>
                                    <div class="di-file-details">
                                        <div class="di-file-name" id="diFileName">—</div>
                                        <div class="di-file-meta" id="diFileMeta">—</div>
                                    </div>
                                    <button type="button" class="btn-close btn-sm" id="diFileClear"></button>
                                </div>

                                <div class="mt-4 d-flex justify-content-end">
                                    <button type="button" class="btn btn-primary px-4" id="diUploadBtn" disabled>
                                        <i class="ph ph-upload-simple me-2"></i>Upload &amp; Continue
                                    </button>
                                </div>
                            </div>

                            <!-- ── STEP 2: Column mapping ── -->
                            <div class="di-step-panel d-none" id="diPanel2">
                                <h6 class="di-panel-title">Map your CSV columns to system fields</h6>
                                <p class="text-muted small mb-3">
                                    We've auto-matched columns where possible. Review and correct any mismatches below.
                                    Columns mapped to <strong>Skip</strong> will be ignored.
                                </p>

                                <div id="diMappingTable"></div>

                                <!-- Preview rows -->
                                <div class="di-preview-wrap mt-3" id="diPreviewWrap" style="display:none;">
                                    <div class="di-preview-label">
                                        <i class="ph ph-eye me-1"></i>Preview (first 5 rows)
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered di-preview-table" id="diPreviewTable"></table>
                                    </div>
                                </div>

                                <div class="mt-4 d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" id="diBackToStep1">
                                        <i class="ph ph-arrow-left me-1"></i>Back
                                    </button>
                                    <button type="button" class="btn btn-primary px-4" id="diValidateBtn">
                                        Validate &amp; Continue <i class="ph ph-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- ── STEP 3: Review + Import ── -->
                            <div class="di-step-panel d-none" id="diPanel3">
                                <h6 class="di-panel-title">Review &amp; confirm import</h6>

                                <!-- Summary cards -->
                                <div class="di-summary-row" id="diSummaryRow">
                                    <div class="di-summary-card di-summary-total">
                                        <div class="di-summary-num" id="diSumTotal">0</div>
                                        <div class="di-summary-lbl">Total Rows</div>
                                    </div>
                                    <div class="di-summary-card di-summary-ok">
                                        <div class="di-summary-num" id="diSumOk">0</div>
                                        <div class="di-summary-lbl">Valid</div>
                                    </div>
                                    <div class="di-summary-card di-summary-err">
                                        <div class="di-summary-num" id="diSumErr">0</div>
                                        <div class="di-summary-lbl">Errors</div>
                                    </div>
                                </div>

                                <!-- Duplicate action -->
                                <div class="mb-3 mt-3">
                                    <label class="form-label fw-semibold">If a duplicate record is found:</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="diDupAction" id="diDupSkip" value="skip" checked />
                                            <label class="form-check-label" for="diDupSkip">Skip (keep existing)</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="diDupAction" id="diDupUpdate" value="update" />
                                            <label class="form-check-label" for="diDupUpdate">Update (overwrite)</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Error list (collapsible) -->
                                <div id="diErrorListWrap" style="display:none;">
                                    <div class="di-err-toggle" id="diErrToggle">
                                        <i class="ph ph-warning me-1 text-warning"></i>
                                        <span id="diErrToggleLabel">Show errors</span>
                                        <i class="ph ph-caret-down ms-auto" id="diErrToggleIcon"></i>
                                    </div>
                                    <div id="diErrorList" class="di-error-list" style="display:none;"></div>
                                </div>

                                <!-- Progress bar -->
                                <div id="diProgressWrap" style="display:none;" class="mt-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span>Importing…</span>
                                        <span id="diProgressPct">0%</span>
                                    </div>
                                    <div class="progress" style="height:8px;">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" id="diProgressBar" style="width:0%"></div>
                                    </div>
                                </div>

                                <!-- Result banner -->
                                <div id="diResultBanner" class="di-result-banner d-none mt-3"></div>

                                <div class="mt-4 d-flex justify-content-between" id="diStep3Actions">
                                    <button type="button" class="btn btn-outline-secondary px-4" id="diBackToStep2">
                                        <i class="ph ph-arrow-left me-1"></i>Back
                                    </button>
                                    <button type="button" class="btn btn-success px-4" id="diImportBtn">
                                        <i class="ph ph-check-circle me-2"></i>Start Import
                                    </button>
                                </div>
                            </div>

                        </div><!-- /.card-body -->
                    </div><!-- /.card -->

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>
