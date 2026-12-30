<?php defined('BASEPATH') or exit('No direct script access allowed');
$this->load->view('common/transactions/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <div class="container-xxl flex-grow-1">



                    <div class="card" id="driveCard">

                        <!-- Toolbar -->
                        <div class="drive-toolbar">
                            <nav class="drive-breadcrumb" id="driveBreadcrumb">
                                <a data-uid="0">My Drive</a>
                            </nav>

                            <?php if (!empty($IsAdmin) && !empty($OrgUsers)): ?>
                            <div class="d-flex align-items-center gap-1" style="flex-shrink:0;">
                                <i class="ph ph-user r2k-text-90" style="color:#64748b"></i>
                                <select id="driveUserPicker" class="form-select form-select-sm r2k-text-md" style="min-width:155px">
                                    <?php foreach ($OrgUsers as $u): ?>
                                    <option value="<?php echo (int)$u->UserUID; ?>"
                                        <?php echo (int)$u->UserUID === (int)($CurrentUserUID ?? 0) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($u->FullName ?? ''); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php endif; ?>

                            <div class="d-flex align-items-center gap-2 ms-auto">
                                <button class="btn btn-sm btn-outline-secondary" id="driveNewFolderBtn">
                                    <i class="ph ph-folder-plus me-1"></i>New Folder
                                </button>
                                <label class="btn btn-sm btn-primary mb-0" style="cursor:pointer;">
                                    <i class="ph ph-upload-simple me-1"></i>Upload
                                    <input type="file" id="driveFileInput" multiple hidden>
                                </label>
                                <button class="btn btn-sm btn-outline-secondary px-2" id="driveRefreshBtn" title="Refresh">
                                    <i class="ph ph-arrows-clockwise"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary px-2" id="driveViewToggle" title="Toggle grid / list view">
                                    <i class="ph ph-list" id="driveViewIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Usage meter -->
                        <div class="drive-usage-row">
                            <i class="ph ph-database r2k-text-90" style="color:#0369a1;flex-shrink:0"></i>
                            <div class="drive-usage-track">
                                <div class="drive-usage-fill" id="driveUsageFill" style="width:0%;"></div>
                            </div>
                            <span class="drive-usage-label" id="driveUsageLabel">—</span>
                        </div>

                        <!-- Content -->
                        <div class="drive-content" id="driveContent">
                            <div class="drive-empty">
                                <div class="spinner-border text-primary mb-2" style="width:2.2rem;height:2.2rem;" role="status"></div>
                                <p>Loading your drive…</p>
                            </div>
                            <!-- Drop overlay -->
                            <div class="drive-drop-overlay" id="driveDropOverlay">
                                <div class="drive-drop-label">
                                    <i class="ph ph-cloud-arrow-up r2k-text-kpi-ico"></i>
                                    Drop files here to upload
                                </div>
                            </div>
                        </div>

                    </div><!-- /card -->

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ── Upload progress toast ──────────────────────────────────────────────── -->
<div class="drive-upload-toast" id="driveUploadToast">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="r2k-text-md" style="font-weight:600">Uploading…</span>
        <span class="r2k-text-sm" style="color:#64748b" id="uploadPct">0%</span>
    </div>
    <div style="height:4px;background:#e2e8f0;border-radius:3px;overflow:hidden;">
        <div id="uploadBar" style="height:100%;background:linear-gradient(90deg,#38bdf8,#0369a1);width:0%;border-radius:3px;transition:width .15s;"></div>
    </div>
</div>

<!-- ── New Folder Modal ───────────────────────────────────────────────────── -->
<div class="modal fade" id="driveNewFolderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:30px;height:30px;border-radius:8px;background:#fef3c7;display:flex;align-items:center;justify-content:center;">
                        <i class="ph ph-folder-plus" style="color:#f59e0b;"></i>
                    </div>
                    <h6 class="modal-title mb-0 r2k-text-88">New Folder</h6>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-3 py-2">
                <label class="form-label mb-1 r2k-text-74" style="font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">Folder Name</label>
                <input type="text" class="form-control form-control-sm" id="newFolderName" placeholder="e.g. Documents" maxlength="255" autocomplete="off">
            </div>
            <div class="modal-footer py-2 px-3">
                <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm btn-primary" id="driveCreateFolderBtn">Create</button>
            </div>
        </div>
    </div>
</div>

<!-- ── Rename Modal ───────────────────────────────────────────────────────── -->
<div class="modal fade" id="driveRenameModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title mb-0 r2k-text-88">Rename</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-3 py-2">
                <label class="form-label mb-1 r2k-text-74" style="font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.04em">New Name</label>
                <input type="text" class="form-control form-control-sm" id="renameInput" maxlength="255" autocomplete="off">
                <input type="hidden" id="renameUID">
            </div>
            <div class="modal-footer py-2 px-3">
                <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm btn-primary" id="driveRenameSaveBtn">Rename</button>
            </div>
        </div>
    </div>
</div>

<!-- ── Move To Modal ──────────────────────────────────────────────────────── -->
<div class="modal fade" id="driveMoveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <div>
                    <h6 class="modal-title mb-0 r2k-text-88">Move to…</h6>
                    <div class="r2k-text-sm" style="color:#64748b" id="moveItemLabel"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-0 py-0">
                <div style="padding:7px 14px;border-bottom:1px solid var(--bs-border-color,#e2e8f0);display:flex;align-items:center;gap:8px;min-height:36px;">
                    <button class="btn btn-sm btn-link p-0 text-primary r2k-text-md" id="moveFolderBackBtn" style="display:none">
                        <i class="ph ph-arrow-left me-1"></i>Back
                    </button>
                    <span class="r2k-text-sm" style="color:#64748b" id="moveBcLabel">My Drive (root)</span>
                </div>
                <div style="max-height:270px;overflow-y:auto;padding:4px 0;" id="moveFolderList">
                    <div class="text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-sm btn-primary" id="driveMoveHereBtn">Move here</button>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('common/transactions/footer'); ?>

<script>
var DriveConfig = {
    cdnUrl:         '<?php echo addslashes(rtrim($CdnUrl ?? '', '/')); ?>',
    isAdmin:        <?php echo !empty($IsAdmin) ? 'true' : 'false'; ?>,
    currentUserUID: <?php echo (int)($CurrentUserUID ?? 0); ?>,
    quotaBytes:     <?php echo (int)($QuotaBytes ?? 104857600); ?>
};
</script>
<script src="<?php echo _assetV('/js/drive/drive.js'); ?>"></script>
