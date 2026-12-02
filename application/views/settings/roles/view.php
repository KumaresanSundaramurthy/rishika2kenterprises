<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php $this->load->view('common/header'); ?>

<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">

        <?php $this->load->view('common/menu_view'); ?>

        <div class="layout-page">

            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header', [
                    'pageTitle'       => $PageTitle       ?? 'Roles &amp; Permissions',
                    'pageDescription' => $PageDescription ?? '',
                ]); ?>
                <div class="container-xxl flex-grow-1 container-p-y pt-2">

                    <div class="row g-3">

                        <!-- ── Left panel: role list ────────────────────────────── -->
                        <div class="col-md-3">
                            <div class="card h-100">
                                <div class="card-header d-flex align-items-center justify-content-between py-2 px-3">
                                    <span class="fw-semibold" style="font-size:var(--r2k-text-85);">
                                        <i class="bx bx-shield-alt-2 me-1 text-primary"></i>Roles
                                    </span>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-outline-secondary btn-sm px-2 py-1" id="btnRefreshTokens"
                                            title="Refresh the Tokens" data-bs-toggle="tooltip" data-bs-placement="top"
                                            style="font-size:var(--r2k-text-75);">
                                            <i class="bx bx-refresh"></i>
                                        </button>
                                        <button class="btn btn-primary btn-sm px-2 py-1" id="btnAddRole" style="font-size:var(--r2k-text-75);">
                                            <i class="bx bx-plus me-1"></i>Add Role
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <ul class="list-group list-group-flush" id="roleListUL">
                                        <li class="list-group-item text-center py-3">
                                            <span class="spinner-border spinner-border-sm text-primary"></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- ── Right panel: permission matrix + actions ─────────── -->
                        <div class="col-md-9">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between py-2 px-3">
                                    <span class="fw-semibold" style="font-size:var(--r2k-text-85);" id="permMatrixTitle">
                                        <i class="bx bx-lock-open-alt me-1 text-primary"></i>
                                        Select a role to configure permissions
                                    </span>
                                    <div class="d-flex align-items-center gap-2">
                                        <button class="btn btn-success btn-sm px-3 py-1 d-none" id="btnSavePermissions" style="font-size:var(--r2k-text-75);">
                                            <span class="spinner-border spinner-border-sm me-1 d-none" id="savePrmSpinner"></span>
                                            <i class="bx bx-save me-1"></i>Save Permissions
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-2">
                                    <!-- Empty state -->
                                    <div class="text-center text-muted py-5" id="permMatrixEmpty">
                                        <i class="bx bx-shield-x" style="font-size:2.5rem;opacity:.3;"></i>
                                        <p class="mt-2" style="font-size:var(--r2k-text-82);">Select a role from the left to view and edit its permissions.</p>
                                    </div>
                                    <div id="permMatrixBody" class="d-none"></div>
                                </div>
                            </div>
                        </div>

                    </div><!-- /row -->

                </div>
            </div><!-- /content-wrapper -->

            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- ── Add / Edit Role Modal ─────────────────────────────────────────── -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:420px;">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title mb-0" id="roleModalTitle"><i class="bx bx-shield-alt-2 me-1"></i>Add Role</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-3">
                <input type="hidden" id="RoleModalUID" value="0">
                <label class="form-label small fw-semibold mb-1">Role Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-sm" id="RoleName" maxlength="100" placeholder="e.g. Sales Executive">
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm px-4" id="saveRoleBtn">
                    <span class="spinner-border spinner-border-sm me-1 d-none" id="saveRoleSpinner"></span>
                    Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Module Actions Modal ──────────────────────────────────────────── -->
<div class="modal fade" id="moduleActionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border:none;border-radius:12px;overflow:hidden;box-shadow:0 8px 32px rgba(0,0,0,.18);">
            <!-- Coloured header band -->
            <div style="background:linear-gradient(135deg,#7b1fa2,#9c27b0);padding:16px 20px 14px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:rgba(255,255,255,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bx bx-list-check" style="font-size:1.3rem;color:#fff;"></i>
                    </div>
                    <div class="flex-grow-1" style="min-width:0;">
                        <div style="font-size:.7rem;color:rgba(255,255,255,.7);letter-spacing:.04em;text-transform:uppercase;font-weight:600;">Module Actions</div>
                        <div id="actModalModuleName" style="font-size:1rem;font-weight:700;color:#fff;line-height:1.3;"></div>
                    </div>
                    <button type="button" data-bs-dismiss="modal" aria-label="Close"
                        style="background:rgba(255,255,255,.18);border:none;border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;flex-shrink:0;cursor:pointer;color:#fff;font-size:1.1rem;line-height:1;transition:background .15s;"
                        onmouseenter="this.style.background='rgba(255,255,255,.32)'" onmouseleave="this.style.background='rgba(255,255,255,.18)'">
                        &#x2715;
                    </button>
                </div>
                <!-- Enabled count pill -->
                <div id="actModalCountWrap" style="margin-top:10px;display:none;">
                    <span id="actModalCountPill" style="font-size:.72rem;background:rgba(255,255,255,.18);color:#fff;border-radius:20px;padding:3px 10px;font-weight:600;"></span>
                </div>
            </div>
            <!-- Enable-all row -->
            <div id="actModalAllRow" class="d-none d-flex align-items-center justify-content-between px-4 py-2"
                style="background:#f9f4ff;border-bottom:1px solid #ede0ff;">
                <span style="font-size:.8rem;font-weight:600;color:#6a1b9a;">Enable All</span>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="actModalAllToggle" style="width:2.4rem;height:1.2rem;cursor:pointer;accent-color:#7b1fa2;">
                </div>
            </div>
            <!-- Action list -->
            <div class="modal-body p-0" id="actModalBody">
                <div class="text-center py-5">
                    <span class="spinner-border text-primary"></span>
                </div>
            </div>
            <div class="modal-footer py-2 px-3" style="border-top:1px solid #f0e6ff;">
                <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm px-4 fw-semibold" id="btnSaveModuleActions"
                    style="background:#7b1fa2;color:#fff;border:none;">
                    <span class="spinner-border spinner-border-sm me-1 d-none" id="saveActModalSpinner"></span>
                    <i class="bx bx-save me-1"></i>Save Actions
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>

<script>
/* ── Menu data populated by loadMenuData() on DOM ready ─────────────── */
let _allMainMenus = [];
let _allSubMenus  = [];

/* ── State ──────────────────────────────────────────────────────────── */
let _activeRoleUID = 0;
let _permData      = { main: [], sub: [] };

/* ── Helpers ────────────────────────────────────────────────────────── */
function _chk(uid, field, checked, disabled) {
    return `<input type="checkbox" class="form-check-input sm-perm-chk" style="width:.9rem;height:.9rem;cursor:pointer;"
                data-uid="${uid}" data-field="${field}" ${checked ? 'checked' : ''} ${disabled ? 'disabled' : ''}>`;
}

function _mmChk(mmUID, field, checked, disabled) {
    return `<input type="checkbox" class="form-check-input mm-perm-chk" style="width:.9rem;height:.9rem;cursor:pointer;"
                data-mmuid="${mmUID}" data-field="${field}" ${checked ? 'checked' : ''} ${disabled ? 'disabled' : ''}>`;
}

function _colHdrChk(field) {
    return `<div class="d-flex flex-column align-items-center gap-1">
                <input type="checkbox" class="form-check-input col-hdr-chk" style="width:.9rem;height:.9rem;cursor:pointer;"
                    data-field="${field}" title="Select all ${field.replace('Can','')}">
            </div>`;
}

/* ── Build permission matrix HTML ──────────────────────────────────── */
function _buildMatrix(mainPerms, subPerms) {

    const mmMap = {};
    mainPerms.forEach(p => mmMap[p.MainMenuUID] = p);
    const smMap = {};
    subPerms.forEach(p => smMap[p.SubMenuUID] = p);

    // Recursive renderer — every item gets full controls; IsParent items also render children below
    function _renderSubs(mmUID, parentUID, mmOn, depth) {
        let rows = '';
        const indent = 2.6 + (depth * 1.6);
        const items  = _allSubMenus
            .filter(s => parentUID ? s.ParentSubMenuUID == parentUID : (s.MainMenuUID == mmUID && !s.ParentSubMenuUID))
            .sort((a, b) => (a.Sorting || 0) - (b.Sorting || 0));

        items.forEach(sm => {
            const sp        = smMap[sm.SubMenuUID] || {};
            const smOn  = mmOn && !!sp.CanView;
            const spdis = smOn ? '' : 'perm-disabled';
            const smEnabled = smOn ? 'sm-enabled' : '';
            const nameHtml  = sm.IsParent
                ? `<strong style="color:#3a3b6e;">${sm.Name}</strong>`
                : sm.Name;
            const rowBg     = sm.IsParent ? 'background:#f4f4fb;' : '';

            rows += `
            <tr class="sm-row ${smEnabled} ${mmOn ? '' : 'sm-hidden'}" data-mmuid="${mmUID}" data-smuid="${sm.SubMenuUID}">
                <td style="padding-left:${indent}rem; border-left:4px solid ${smOn ? '#26a69a' : 'transparent'}; ${rowBg}">
                    <i class="${sm.Icon || 'bx bx-circle'} me-1" style="font-size:var(--r2k-text-85);color:#26a69a;"></i>
                    ${nameHtml}
                </td>
                <td class="text-center" style="background:#f4f0ff; ${rowBg}"></td>
                <td class="text-center td-sm-enable" style="${rowBg}">
                    <div class="form-check form-switch d-flex justify-content-center m-0">
                        <input class="form-check-input sm-enable-toggle" type="checkbox"
                            data-smuid="${sm.SubMenuUID}" data-mmuid="${mmUID}" ${smOn ? 'checked' : ''}>
                    </div>
                </td>
                <td class="text-center ${spdis}" style="${rowBg}">${_chk(sm.SubMenuUID, 'CanView', sp.CanView, !smOn)}</td>
                <td class="text-center td-actions" style="${rowBg}">
                    ${sm.ModuleUID > 0
                        ? `<button class="btn-module-actions" data-moduleuid="${sm.ModuleUID}" data-modulename="${$('<span>').text(sm.ModuleName).html()}" title="Configure actions"><i class="bx bx-list-check" style="font-size:.95rem;"></i></button>`
                        : ''}
                </td>
            </tr>`;

            // Render children below this item (indented one level deeper)
            if (sm.IsParent) {
                rows += _renderSubs(mmUID, sm.SubMenuUID, mmOn, depth + 1);
            }
        });
        return rows;
    }

    let html = `
    <style>
    /* ── Table base ── */
    .perm-table { font-size:var(--r2k-text-78); border-collapse:collapse; width:100%; }
    .perm-table th, .perm-table td { border:1px solid #dee2e6; padding:5px 8px; vertical-align:middle; }

    /* ── Header ── */
    .perm-table thead th { background:#f0f4ff; font-weight:600; text-align:center; color:#3a3b6e; border-bottom:2px solid #c5cff7; }
    .perm-table thead th:first-child { text-align:left; }
    .perm-table thead th.th-enable-mm { background:#ede9ff; color:#5e35b1; }
    .perm-table thead th.th-enable-sm { background:#e8f5e9; color:#2e7d32; }

    /* ── Main-menu rows ── */
    .perm-table .mm-row td { background:#eef1fb; font-weight:600; color:#2c3575; border-top:2px solid #c5cff7; }
    .perm-table .mm-row td:first-child { border-left:4px solid #696cff; padding-left:1rem; }
    .perm-table .mm-row .td-mm-enable { background:#ede9ff; }
    .mm-enable-toggle { accent-color:#696cff; width:2.2rem !important; height:1.1rem !important; cursor:pointer; }
    .mm-access-note { font-size:.71rem; color:#888; font-weight:400; font-style:italic; }

    /* ── Sub-menu rows ── */
    .perm-table .sm-row td { background:#fafafa; color:#444; }
    .perm-table .sm-row.sm-enabled td:first-child { }
    .perm-table .sm-row.sm-hidden { display:none; }
    .perm-table .sm-row .td-sm-enable { background:#f1f8f5; }
    .sm-enable-toggle { accent-color:#26a69a; width:1.8rem !important; height:.95rem !important; cursor:pointer; }

    /* ── Disabled perm cells ── */
    .perm-table td.perm-disabled { opacity:.35; pointer-events:none; }

    /* ── Actions icon column ── */
    .perm-table .td-actions { background:#fdf6ff; }
    .btn-module-actions { background:none; border:none; padding:2px 5px; color:#9c27b0; opacity:.75; border-radius:4px; cursor:pointer; }
    .btn-module-actions:hover { opacity:1; background:#f3e5f5; }
    </style>
    <div class="table-responsive">
    <table class="perm-table">
    <thead>
        <tr>
            <th style="min-width:220px; text-align:left;">Module / Page</th>
            <th class="th-enable-mm" style="width:78px;">
                <i class="bx bx-toggle-right me-1" style="font-size:var(--r2k-text-85);"></i>Menu
            </th>
            <th class="th-enable-sm" style="width:68px;">
                <i class="bx bx-toggle-right me-1" style="font-size:var(--r2k-text-85);"></i>Page
            </th>
            <th style="width:68px;">${_colHdrChk('CanView')}<span>View</span></th>
            <th style="width:60px; text-align:center; background:#f5eeff; color:#7b1fa2;">Actions</th>
        </tr>
    </thead>
    <tbody>`;

    _allMainMenus.forEach(mm => {
        const mp       = mmMap[mm.MainMenuUID] || {};
        const mmOn     = !!mp.CanView;
        const topSubs  = _allSubMenus.filter(s => s.MainMenuUID == mm.MainMenuUID && !s.ParentSubMenuUID);
        const isDirect = mm.IsDirectLink == 1;

        if (isDirect) {
            // No submenus: show inline permission checkboxes directly on the main menu row
            const mmdis = mmOn ? '' : 'perm-disabled';

            html += `
            <tr class="mm-row mm-direct-row" data-mmuid="${mm.MainMenuUID}">
                <td>
                    <i class="${mm.Icon || 'bx bx-menu'} me-1" style="color:#696cff;font-size:.95rem;"></i>
                    <strong>${mm.Name}</strong>
                    <span class="badge ms-1" style="font-size:.6rem;background:#ede9ff;color:#696cff;">
                        <i class="bx bx-link-external" style="font-size:var(--r2k-text-65);"></i> Direct
                    </span>
                </td>
                <td class="text-center td-mm-enable">
                    <div class="form-check form-switch d-flex justify-content-center m-0">
                        <input class="form-check-input mm-enable-toggle" type="checkbox"
                            data-mmuid="${mm.MainMenuUID}" data-isdirect="1" ${mmOn ? 'checked' : ''}>
                    </div>
                </td>
                <td class="text-center" style="background:#e8f5e9;">
                    <span class="badge bg-label-success" style="font-size:.6rem;padding:2px 6px;">
                        <i class="bx bx-link me-1"></i>Direct
                    </span>
                </td>
                <td class="text-center ${mmdis}">${_mmChk(mm.MainMenuUID, 'CanView', mp.CanView, !mmOn)}</td>
                <td class="text-center td-actions">
                    ${mm.ModuleUID > 0
                        ? `<button class="btn-module-actions" data-moduleuid="${mm.ModuleUID}" data-modulename="${$('<span>').text(mm.ModuleName).html()}" title="Configure actions"><i class="bx bx-list-check" style="font-size:.95rem;"></i></button>`
                        : ''}
                </td>
            </tr>`;

        } else {
            html += `
            <tr class="mm-row" data-mmuid="${mm.MainMenuUID}">
                <td>
                    <i class="${mm.Icon || 'bx bx-menu'} me-1" style="color:#696cff;font-size:.95rem;"></i>
                    <strong>${mm.Name}</strong>
                    <span class="badge ms-1" style="font-size:.6rem;background:#e0e3ff;color:#696cff;">${topSubs.length}</span>
                </td>
                <td class="text-center td-mm-enable">
                    <div class="form-check form-switch d-flex justify-content-center m-0">
                        <input class="form-check-input mm-enable-toggle" type="checkbox"
                            data-mmuid="${mm.MainMenuUID}" ${mmOn ? 'checked' : ''}>
                    </div>
                </td>
                <td colspan="3" class="mm-access-note ps-2">
                    ${mmOn
                        ? '<span class="badge bg-label-primary" style="font-size:var(--r2k-text-65);"><i class="bx bx-check me-1"></i>Menu enabled — configure page access below</span>'
                        : '<span class="text-muted" style="font-size:var(--r2k-text-70);">Enable menu to configure pages</span>'
                    }
                </td>
            </tr>`;

            html += _renderSubs(mm.MainMenuUID, null, mmOn, 0);
        }
    });

    html += '</tbody></table></div>';
    return html;
}

/* ── Sync the enabled-count pill in the actions modal ───────────────── */
/**
 * @returns {void}
 */
function _syncActModalCount() {
    var total = $('.act-modal-toggle').length;
    var on    = $('.act-modal-toggle:checked').length;
    $('#actModalCountPill').text(on + ' of ' + total + ' enabled');
    /* Sync the Enable-All master toggle */
    $('#actModalAllToggle')
        .prop('checked', total > 0 && on === total)
        .prop('indeterminate', on > 0 && on < total);
}

/* ── Open Module Actions modal for a specific module ─────────────────── */
/**
 * @param {number} moduleUID
 * @param {string} moduleName
 * @returns {void}
 */
function _openActionsModal(moduleUID, moduleName) {
    var safeName = $('<span>').text(moduleName).html();
    $('#actModalModuleName').html(safeName);
    $('#actModalCountWrap').hide();
    $('#actModalAllRow').addClass('d-none');
    $('#actModalBody').html('<div class="text-center py-5"><span class="spinner-border text-primary"></span></div>');
    $('#moduleActionsModal').data('moduleuid', moduleUID).modal('show');

    $.ajax({
        url    : global_services_url + 'api/roles/getModuleActions',
        method : 'GET',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { RoleUID: _activeRoleUID, ModuleUID: moduleUID, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
        success: function(res) {
            if (res.Error !== false) {
                $('#actModalBody').html('<div class="alert alert-danger m-3">' + (res.Message || 'Failed to load.') + '</div>');
                return;
            }
            var actions = res.Data || [];
            if (!actions.length) {
                $('#actModalBody').html(
                    '<div class="text-center text-muted py-5">'
                    + '<i class="bx bx-info-circle" style="font-size:2rem;opacity:.3;display:block;"></i>'
                    + '<span style="font-size:var(--r2k-text-82);">No actions configured for this module.</span>'
                    + '</div>'
                );
                return;
            }

            var html = '<div style="max-height:340px;overflow-y:auto;">';
            $.each(actions, function(i, a) {
                var on   = parseInt(a.IsEnabled, 10) === 1;
                var code = $('<span>').text(a.ActionCode).html();
                var lbl  = $('<span>').text(a.ActionLabel).html();
                var border = i === actions.length - 1 ? 'none' : '1px solid #f3eaff';
                html += '<div class="act-modal-row d-flex align-items-center justify-content-between px-4 py-3" style="border-bottom:' + border + ';transition:background .15s;">'
                      + '<div>'
                      + '<div style="font-size:.84rem;font-weight:500;color:#2c2c3e;">' + lbl + '</div>'
                      + '<span style="font-size:.68rem;background:#f3eaff;color:#7b1fa2;border-radius:4px;padding:1px 7px;font-family:monospace;font-weight:600;">' + code + '</span>'
                      + '</div>'
                      + '<div class="form-check form-switch m-0">'
                      + '<input class="form-check-input act-modal-toggle" type="checkbox" role="switch"'
                      + ' data-orgmoduleactionuid="' + a.OrgModuleActionUID + '"'
                      + (on ? ' checked' : '') + ' style="width:2.4rem;height:1.2rem;cursor:pointer;accent-color:#7b1fa2;">'
                      + '</div>'
                      + '</div>';
            });
            html += '</div>';
            $('#actModalBody').html(html);
            $('#actModalAllRow').removeClass('d-none');
            $('#actModalCountWrap').show();
            _syncActModalCount();
        },
        error: function() {
            $('#actModalBody').html('<div class="alert alert-danger m-3">Failed to load actions.</div>');
        }
    });
}

/* ── Load permissions for selected role ─────────────────────────────── */
/**
 * @param {number} roleUID
 * @returns {void}
 */
function loadRolePermissions(roleUID) {
    $('#permMatrixEmpty').addClass('d-none');
    $('#permMatrixBody').addClass('d-none').html('<div class="text-center py-4"><span class="spinner-border text-primary"></span></div>');
    $('#btnSavePermissions').addClass('d-none');
    $('#permMatrixBody').removeClass('d-none');

    ajaxLoading(0);

    $.ajax({
        url    : global_services_url + 'api/roles/getRolePermissions',
        method : 'GET',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { RoleUID: roleUID, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
        success: function(res) {
            if (res.Error === false) {
                _permData = res.Data;
                $('#permMatrixBody').html(_buildMatrix(_permData.main || [], _permData.sub || []));
                _syncHeaderCheckboxes();
                _syncAllRowCheckboxes();
                $('#btnSavePermissions').removeClass('d-none');
            } else {
                $('#permMatrixEmpty').removeClass('d-none');
                $('#permMatrixBody').addClass('d-none');
            }
        },
        error: function() {
            $('#permMatrixBody').html('<div class="alert alert-danger m-3">Failed to load permissions.</div>');
        },
        complete: function() {
            ajaxLoading(1);
        }
    });
}

/* ── Matrix event bindings (all delegated — called once on ready) ────── */
function _bindMatrixEvents() {

    // 1. Column header "Select all column" checkbox — applies to both sub rows and direct-link main rows
    $(document).off('change', '.col-hdr-chk').on('change', '.col-hdr-chk', function() {
        const field   = $(this).data('field');
        const checked = $(this).is(':checked');
        $(`.sm-perm-chk[data-field="${field}"]`).each(function() {
            const $tr = $(this).closest('tr');
            if (!$tr.hasClass('sm-hidden') && !$(this).prop('disabled')) {
                $(this).prop('checked', checked);
            }
        });
        $(`.mm-perm-chk[data-field="${field}"]`).not(':disabled').prop('checked', checked);
    });

    // 3. Main-menu Enable toggle — direct-link: enable/disable inline checkboxes; normal: show/hide sub rows
    $(document).off('change', '.mm-enable-toggle').on('change', '.mm-enable-toggle', function() {
        const mmUID    = $(this).data('mmuid');
        const enabled  = $(this).is(':checked');
        const isDirect = $(this).data('isdirect') == 1;
        const $mmRow   = $(`.mm-row[data-mmuid="${mmUID}"]`);

        if (isDirect) {
            if (enabled) {
                $mmRow.find('.mm-perm-chk').prop('disabled', false).closest('td').removeClass('perm-disabled');
            } else {
                $mmRow.find('.mm-perm-chk').prop('checked', false).prop('disabled', true).closest('td').addClass('perm-disabled');
            }
        } else {
            const $subRows    = $(`.sm-row[data-mmuid="${mmUID}"]`);
            const $accessNote = $mmRow.find('.mm-access-note');
            if (enabled) {
                $accessNote.html('<span class="badge bg-label-primary" style="font-size:var(--r2k-text-65);"><i class="bx bx-check me-1"></i>Menu enabled — configure page access below</span>');
                $subRows.removeClass('sm-hidden');
            } else {
                $accessNote.html('<span class="text-muted" style="font-size:var(--r2k-text-70);">Enable menu to configure pages</span>');
                $subRows.addClass('sm-hidden');
                $subRows.find('.sm-perm-chk').prop('checked', false).prop('disabled', true).closest('td').addClass('perm-disabled');
                $subRows.find('.sm-enable-toggle').prop('checked', false);
                $subRows.removeClass('sm-enabled');
            }
        }

        _syncHeaderCheckboxes();
    });

    // 4. Page Enable toggle — enable/disable perm cells for that page row only
    $(document).off('change', '.sm-enable-toggle').on('change', '.sm-enable-toggle', function() {
        const smUID   = $(this).data('smuid');
        const enabled = $(this).is(':checked');
        const $smRow  = $(`.sm-row[data-smuid="${smUID}"]`);

        if (enabled) {
            $smRow.addClass('sm-enabled');
            $smRow.find('.sm-perm-chk').prop('disabled', false).closest('td').removeClass('perm-disabled');
            $smRow.find(`.sm-perm-chk[data-field="CanView"]`).prop('checked', true);
        } else {
            $smRow.removeClass('sm-enabled');
            $smRow.find('.sm-perm-chk').prop('checked', false).prop('disabled', true).closest('td').addClass('perm-disabled');
        }

        _syncHeaderCheckboxes();
    });

    // 5. Any individual perm checkbox change → sync column header
    $(document).off('change', '.sm-perm-chk').on('change', '.sm-perm-chk', function() {
        _syncHeaderCheckboxes();
    });

    // 5b. Direct-link main menu individual checkbox change
    $(document).off('change', '.mm-perm-chk').on('change', '.mm-perm-chk', function() {
        _syncHeaderCheckboxes();
    });
}

/* ── Sync column header checkboxes ──────────────────────────────────── */
function _syncHeaderCheckboxes() {
    ['CanView'].forEach(function(field) {
        let total = 0, checked = 0;
        $(`.sm-perm-chk[data-field="${field}"]`).each(function() {
            const $tr = $(this).closest('tr');
            if (!$tr.hasClass('sm-hidden') && !$(this).prop('disabled')) {
                total++;
                if ($(this).is(':checked')) checked++;
            }
        });
        $(`.mm-perm-chk[data-field="${field}"]`).each(function() {
            if (!$(this).prop('disabled')) {
                total++;
                if ($(this).is(':checked')) checked++;
            }
        });
        const $hdr = $(`.col-hdr-chk[data-field="${field}"]`);
        $hdr.prop('checked', total > 0 && checked === total);
        $hdr.prop('indeterminate', checked > 0 && checked < total);
    });
}

/* ── Collect matrix data into arrays ────────────────────────────────── */
function _collectPermissions() {

    const mainMenus = [];
    const subMenus  = [];

    // Main menus: rows with no submenus save individual checkbox values; normal rows save enabled flag
    _allMainMenus.forEach(mm => {
        const uid      = mm.MainMenuUID;
        const enabled  = $(`.mm-enable-toggle[data-mmuid="${uid}"]`).is(':checked') ? 1 : 0;
        if (mm.IsDirectLink == 1) {
            mainMenus.push({
                MainMenuUID: uid,
                CanView:    enabled && $(`.mm-perm-chk[data-mmuid="${uid}"][data-field="CanView"]`).is(':checked') ? 1 : 0,
                Sorting:    mm.Sorting || 0,
            });
        } else {
            mainMenus.push({
                MainMenuUID: uid,
                CanView:    enabled,
                Sorting:    mm.Sorting || 0,
            });
        }
    });

    _allSubMenus.forEach(sm => {
        const uid  = sm.SubMenuUID;
        const smOn = $(`.sm-enable-toggle[data-smuid="${uid}"]`).is(':checked');
        subMenus.push({
            SubMenuUID: uid,
            CanView:   smOn && $(`.sm-perm-chk[data-uid="${uid}"][data-field="CanView"]`).is(':checked') ? 1 : 0,
            Sorting:   sm.Sorting || 0,
        });
    });

    return { mainMenus, subMenus };
}

/* ── Render one role list item ───────────────────────────────────────── */
/**
 * @param {Object} role
 * @returns {string}
 */
function _renderRoleItem(role) {
    var isDefault = parseInt(role.IsDefault, 10) === 1;
    var name      = $('<span>').text(role.Name).html();
    var uid       = role.RoleUID;
    var icon      = isDefault
        ? '<i class="bx bx-lock-alt text-warning" style="font-size:var(--r2k-text-85);flex-shrink:0;" title="Default role — cannot be edited or deleted"></i>'
        : '<i class="bx bx-user-circle text-secondary" style="font-size:var(--r2k-text-85);flex-shrink:0;"></i>';
    var actions   = isDefault
        ? '<span class="ms-2 flex-shrink-0" title="System default" style="font-size:var(--r2k-text-65);color:#bbb;"><i class="bx bx-shield-quarter" style="font-size:var(--r2k-text-85);"></i></span>'
        : '<span class="d-flex gap-1 ms-2 flex-shrink-0">' +
              '<button class="btn btn-sm p-0 text-primary edit-role-btn" data-roleuid="' + uid + '" data-rolename="' + name + '" style="line-height:1;" title="Rename"><i class="bx bx-pencil" style="font-size:var(--r2k-text-90);"></i></button>' +
              '<button class="btn btn-sm p-0 text-danger delete-role-btn" data-roleuid="' + uid + '" style="line-height:1;" title="Delete"><i class="bx bx-trash" style="font-size:var(--r2k-text-90);"></i></button>' +
          '</span>';
    return '<li class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-3 py-2 role-item"' +
               ' data-roleuid="' + uid + '" data-rolename="' + name + '" data-isdefault="' + (isDefault ? 1 : 0) + '"' +
               ' style="cursor:pointer;font-size:var(--r2k-text-82);">' +
               '<span class="d-flex align-items-center gap-1 text-truncate" style="min-width:0;">' +
                   icon +
                   '<span class="text-truncate">' + name + '</span>' +
                   '<span class="badge bg-label-secondary ms-1" style="font-size:.62rem;flex-shrink:0;">' + (role.UserCount || 0) + '</span>' +
               '</span>' +
               actions +
           '</li>';
}

/* ── Load all page data from service ─────────────────────────────────── */
/**
 * @returns {void}
 */
function loadPageData() {
    $('#roleListUL').html('<li class="list-group-item text-center py-3"><span class="spinner-border spinner-border-sm text-primary"></span></li>');
    $.ajax({
        url    : global_services_url + 'api/roles/getPageData',
        method : 'GET',
        headers: { Authorization: 'Bearer ' + JwtToken },
        data   : { orgId: parseInt(JwtData.Org.OrgUID, 10) },
        success: function(res) {
            if (res.Error !== false) { showToastNotification(res.Message, 'error'); return; }
            _allMainMenus = res.AllMainMenus || [];
            _allSubMenus  = res.AllSubMenus  || [];
            var html = '';
            $.each(res.RolesList || [], function(i, role) { html += _renderRoleItem(role); });
            $('#roleListUL').html(html || '<li class="list-group-item text-muted text-center py-3" style="font-size:var(--r2k-text-82);">No roles found.</li>');
        },
        error: function() { showToastNotification('Failed to load page data.', 'error'); }
    });
}

/* ── jQuery ready ────────────────────────────────────────────────────── */
$(function() {
    'use strict';

    loadPageData();

    // Refresh Tokens button
    $('#btnRefreshTokens').on('click', function() {
        var $btn = $(this).prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i>');
        ajaxLoading(1);
        $.ajax({
            url    : global_services_url + 'api/auth/refreshAppCache',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            success: function(res) {
                if (res.Error === false) {
                    showToastNotification(res.Message, 'success');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    $btn.prop('disabled', false).html('<i class="bx bx-refresh"></i>');
                    showToastNotification(res.Message, 'error');
                }
            },
            error: function() {
                $btn.prop('disabled', false).html('<i class="bx bx-refresh"></i>');
                showToastNotification('Refresh failed. Please try again.', 'error');
            },
            complete: function() {
                ajaxLoading(1);
            }
        });
    });

    // Bind all delegated matrix events once
    _bindMatrixEvents();

    // Actions icon click — open modal for that module
    $(document).on('click', '.btn-module-actions', function() {
        if (!_activeRoleUID) return;
        _openActionsModal($(this).data('moduleuid'), $(this).data('modulename'));
    });

    // Enable-All toggle inside the modal
    $(document).on('change', '#actModalAllToggle', function() {
        var checked = $(this).is(':checked');
        $('.act-modal-toggle').prop('checked', checked);
        _syncActModalCount();
    });

    // Individual toggle — sync count + all-toggle
    $(document).on('change', '.act-modal-toggle', function() {
        _syncActModalCount();
    });

    // Row hover highlight
    $(document).on('mouseenter', '.act-modal-row', function() { $(this).css('background', '#fdf6ff'); });
    $(document).on('mouseleave', '.act-modal-row', function() { $(this).css('background', ''); });

    // Save module actions from modal
    $('#btnSaveModuleActions').on('click', function() {
        if (!_activeRoleUID) return;
        var actions = [];
        $('.act-modal-toggle').each(function() {
            actions.push({
                OrgModuleActionUID: $(this).data('orgmoduleactionuid'),
                IsEnabled          : $(this).is(':checked') ? 1 : 0,
            });
        });

        $('#saveActModalSpinner').removeClass('d-none');
        $(this).prop('disabled', true);
        ajaxLoading(1);

        $.ajax({
            url    : global_services_url + 'api/roles/saveRoleModuleActions',
            method : 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data   : {
                RoleUID      : _activeRoleUID,
                ModuleActions: JSON.stringify(actions),
                orgId        : parseInt(JwtData.Org.OrgUID, 10),
                userId       : parseInt(JwtData.User.UserUID, 10),
            },
            success: function(res) {
                if (res.Error === false) {
                    showToastNotification(res.Message, 'success');
                    $('#moduleActionsModal').modal('hide');
                } else {
                    showToastNotification(res.Message, 'error');
                }
            },
            error: function() {
                showToastNotification('Request failed.', 'error');
            },
            complete: function() {
                $('#saveActModalSpinner').addClass('d-none');
                $('#btnSaveModuleActions').prop('disabled', false);
                ajaxLoading(1);
            }
        });
    });

    // Role list click
    $(document).on('click', '.role-item', function() {
        const roleUID  = $(this).data('roleuid');
        const roleName = $(this).data('rolename');
        _activeRoleUID = roleUID;
        $('.role-item').removeClass('active');
        $(this).addClass('active');
        $('#permMatrixTitle').html('<i class="bx bx-lock-open-alt me-1 text-primary"></i>Permissions — <strong>' + roleName + '</strong>');
        loadRolePermissions(roleUID);
    });

    // Add Role button
    $('#btnAddRole').click(function() {
        $('#RoleModalUID').val(0);
        $('#RoleName').val('');
        $('#roleModalTitle').html('<i class="bx bx-shield-alt-2 me-1"></i>Add Role');
        $('#roleModal').modal('show');
    });

    // Edit Role button (custom roles only)
    $(document).on('click', '.edit-role-btn', function(e) {
        e.stopPropagation();
        $('#RoleModalUID').val($(this).data('roleuid'));
        $('#RoleName').val($(this).data('rolename'));
        $('#roleModalTitle').html('<i class="bx bx-edit me-1"></i>Rename Role');
        $('#roleModal').modal('show');
    });

    // Save Role
    $('#saveRoleBtn').click(function() {
        const name = $.trim($('#RoleName').val());
        if (!name) { showToastNotification('Role name is required.', 'error'); return; }

        $('#saveRoleSpinner').removeClass('d-none');
        $(this).prop('disabled', true);

        ajaxLoading(0);
        $.ajax({
            url: global_services_url + 'api/roles/saveRole',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: { RoleUID: $('#RoleModalUID').val(), RoleName: name, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function(res) {
                $('#saveRoleSpinner').addClass('d-none');
                $('#saveRoleBtn').prop('disabled', false);
                if (res.Error === false) {
                    showToastNotification(res.Message, 'success');
                    $('#roleModal').modal('hide');
                    setTimeout(() => location.reload(), 800);
                } else {
                    showToastNotification(res.Message, 'error');
                }
            },
            error: function() {
                $('#saveRoleSpinner').addClass('d-none');
                $('#saveRoleBtn').prop('disabled', false);
                showToastNotification('Request failed.', 'error');
            },
            complete: function() {
                ajaxLoading(1);
            }
        });
    });

    // Save Permissions
    $('#btnSavePermissions').click(function() {
        if (!_activeRoleUID) return;

        const { mainMenus, subMenus } = _collectPermissions();

        $('#savePrmSpinner').removeClass('d-none');
        $(this).prop('disabled', true);

        ajaxLoading(1);
        $.ajax({
            url: global_services_url + 'api/roles/saveRolePermissions',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + JwtToken },
            data: { RoleUID: _activeRoleUID, MainMenus: JSON.stringify(mainMenus), SubMenus: JSON.stringify(subMenus), orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
            success: function(res) {
                $('#savePrmSpinner').addClass('d-none');
                $('#btnSavePermissions').prop('disabled', false);
                if (res.Error === false) {
                    showToastNotification(res.Message, 'success');
                } else {
                    showToastNotification(res.Message, 'error');
                }
            },
            error: function() {
                $('#savePrmSpinner').addClass('d-none');
                $('#btnSavePermissions').prop('disabled', false);
                showToastNotification('Request failed.', 'error');
            },
            complete: function() {
                ajaxLoading(1);
            }
        });
    });

    // Delete Role
    $(document).on('click', '.delete-role-btn', function(e) {
        e.stopPropagation();
        const roleUID = $(this).data('roleuid');
        Swal.fire({
            title: 'Delete this role?',
            text: 'Users assigned to this role must be reassigned first.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, delete',
        }).then(result => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: global_services_url + 'api/roles/deleteRole',
                method: 'POST',
                headers: { Authorization: 'Bearer ' + JwtToken },
                data: { RoleUID: roleUID, orgId: parseInt(JwtData.Org.OrgUID, 10), userId: parseInt(JwtData.User.UserUID, 10) },
                success: function(res) {
                    if (res.Error === false) {
                        showToastNotification(res.Message, 'success');
                        setTimeout(() => location.reload(), 800);
                    } else {
                        showToastNotification(res.Message, 'error');
                    }
                },
                error: function() { showToastNotification('Request failed.', 'error'); }
            });
        });
    });

});
</script>
