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
                                <span class="fw-semibold me-1" style="font-size:var(--r2k-text-md); white-space:nowrap;">All Notifications</span>
                                <span class="badge bg-label-primary" id="notifPageTotal" style="display:none;"></span>
                                <div class="ms-auto d-flex align-items-center gap-2">
                                    <?php if (!empty($IsSuperAdmin) && !empty($OrgUsers)): ?>
                                    <select id="notifUserFilter" class="form-select form-select-sm" style="min-width:170px; font-size:var(--r2k-text-78);">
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


<style>
.notif-page-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid #f1f5f9;
    transition: background .12s;
    border-left: 3px solid transparent;
}
.notif-page-item:last-child { border-bottom: none; }
.notif-page-item.unread {
    border-left-color: #696cff;
    background: rgba(99, 102, 241, 0.03);
}
.notif-page-item:hover { background: rgba(99, 102, 241, 0.04); }
.notif-page-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(99, 102, 241, 0.1);
    color: #696cff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}
.notif-page-body { flex: 1 1 0; min-width: 0; }
.notif-page-title { font-size: var(--r2k-text-md); font-weight: 600; color: #1e293b; }
.notif-page-item.unread .notif-page-title { color: #4f46e5; }
.notif-page-text { font-size: var(--r2k-text-78); color: #64748b; margin-top: 3px; }
.notif-page-time { font-size: var(--r2k-text-70); color: #94a3b8; margin-top: 4px; }
.notif-page-action { flex-shrink: 0; display: flex; align-items: center; }
.notif-page-read-btn {
    background: none;
    border: none;
    cursor: pointer;
    color: #696cff;
    font-size: 1.1rem;
    border-radius: 50%;
    padding: 4px;
    transition: color .15s, background .15s;
    display: flex;
    align-items: center;
}
.notif-page-read-btn:hover { color: #4f46e5; background: rgba(99, 102, 241, 0.1); }
.notif-page-read-done { color: #cbd5e1; font-size: 1.1rem; display: flex; align-items: center; padding: 4px; }
.notif-page-user-badge { display: inline-flex; align-items: center; gap: 3px; margin-left: 8px; font-size: var(--r2k-text-70); color: #696cff; background: rgba(99,102,241,.08); border-radius: 20px; padding: 1px 7px; }
</style>
