<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content r2k-form-body">
                <?php $this->load->view('common/apex/page_header', $this->pageData); ?>
                <div class="container-xxl flex-grow-1">

                    <div class="card rpt-accent-card mt-3">
                        <div class="card-body p-0">
                            <!-- Toolbar -->
                            <div class="d-flex align-items-center px-3 py-2 border-bottom gap-2">
                                <span class="fw-semibold me-1 r2k-text-md" style="white-space:nowrap">All Notifications</span>
                                <span class="badge bg-label-primary" id="notifPageTotal" style="display:none;"></span>
                                <div class="ms-auto d-flex align-items-center gap-2">
                                    <?php if (!empty($IsSuperAdmin) && !empty($OrgUsers)): ?>
                                    <select id="notifUserFilter" class="form-select form-select-sm r2k-text-md" style="min-width:170px">
                                        <option value="">All users</option>
                                        <?php foreach ($OrgUsers as $u): ?>
                                        <option value="<?php echo (int)$u->UserUID; ?>"><?php echo htmlspecialchars($u->FullName ?? ''); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-outline-secondary" id="notifPageMarkAll" type="button" style="white-space:nowrap;">
                                        <i class="ph ph-checks me-1"></i> Mark all read
                                    </button>
                                </div>
                            </div>

                            <!-- Loading state -->
                            <div id="notifPageLoading" class="text-center py-5 text-muted">
                                <i class="ph ph-spinner-gap ph-spin" style="font-size:1.6rem;"></i>
                            </div>

                            <!-- Empty state -->
                            <div id="notifPageEmpty" class="text-center py-5 text-muted" style="display:none;">
                                <i class="ph ph-bell-slash" style="font-size:2.5rem;display:block;margin-bottom:8px;"></i>
                                No notifications yet.
                            </div>

                            <!-- List -->
                            <div id="notifPageList"></div>
                        </div>
                    </div>

                </div>
            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>



