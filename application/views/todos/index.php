<?php defined('BASEPATH') or exit('No direct script access allowed');
$_stats    = $this->pageData['TodoStats']  ?? ['total' => 0, 'active' => 0, 'overdue' => 0, 'today' => 0, 'completed' => 0];
$_userList = $this->pageData['UserList']   ?? [];
$_myUID    = (int)($this->pageData['JwtData']->User->UserUID ?? 0);
?>
<?php $this->load->view('common/header'); ?>



<div class="layout-wrapper layout-horizontal layout-content-navbar">
    <div class="layout-container">
        <?php $this->load->view('common/menu_view'); ?>
        <div class="layout-page">
            <div class="content-wrapper apex-content">
                <?php $this->load->view('common/apex/page_header'); ?>

                <!-- ── Filter Row (full-width) ────────────────────────────────── -->
                <div class="apex-filter-row">
                    <div class="r2k-search-wrap">
                        <i class="ph ph-magnifying-glass r2k-si"></i>
                        <input type="text" id="tSearch" placeholder="<?php echo 'Search tasks…'; ?>">
                        <i class="ph ph-x r2k-clear d-none" id="tClearSearch"></i>
                    </div>
                    <label class="todo-my-toggle">
                        <input type="checkbox" id="tMyOnly" checked>
                        <?php echo 'My Tasks Only'; ?>
                    </label>
                    <div class="todo-pri-chip-wrap" id="tPriFilter">
                        <span class="todo-pri-chip active" data-pri=""><?php echo 'All'; ?></span>
                        <span class="todo-pri-chip" data-pri="Urgent"><?php echo 'Urgent'; ?></span>
                        <span class="todo-pri-chip" data-pri="High"><?php echo 'High'; ?></span>
                        <span class="todo-pri-chip" data-pri="Medium"><?php echo 'Medium'; ?></span>
                        <span class="todo-pri-chip" data-pri="Low"><?php echo 'Low'; ?></span>
                    </div>
                    <div class="apex-filter-spacer"></div>
                    <a href="javascript:void(0);" class="apex-filter-btn PageRefresh" data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo 'Page Refresh'; ?>"><i class="ph ph-arrows-clockwise"></i></a>
                    <button class="btn btn-primary btn-sm" id="btnNewTodo">
                        <i class="ph ph-plus me-1"></i><?php echo 'New'; ?>
                    </button>
                </div>

                <!-- ── Stats Row ──────────────────────────────────────────────── -->
                <?php if ($JwtData->GenSettings->ShowStats ?? 1): ?>
                <div class="container-xxl">
                    <div class="row g-3 px-3 pt-2 pb-0">
                        <div class="col-6 col-md-3">
                            <div class="todo-stat-card">
                                <div class="todo-stat-icon todo-stat-icon-indigo"><i class="ph ph-list-bullets"></i></div>
                                <div class="todo-stat-body">
                                    <div class="todo-stat-label"><?php echo 'Active'; ?></div>
                                    <div class="todo-stat-val" id="tStatActive"><?php echo (int)$_stats['active']; ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="todo-stat-card">
                                <div class="todo-stat-icon todo-stat-icon-orange"><i class="ph ph-clock"></i></div>
                                <div class="todo-stat-body">
                                    <div class="todo-stat-label"><?php echo 'Overdue'; ?></div>
                                    <div class="todo-stat-val" id="tStatOverdue"><?php echo (int)$_stats['overdue']; ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="todo-stat-card">
                                <div class="todo-stat-icon todo-stat-icon-blue"><i class="ph ph-calendar-check"></i></div>
                                <div class="todo-stat-body">
                                    <div class="todo-stat-label"><?php echo 'Due Today'; ?></div>
                                    <div class="todo-stat-val" id="tStatToday"><?php echo (int)$_stats['today']; ?></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="todo-stat-card">
                                <div class="todo-stat-icon todo-stat-icon-green"><i class="ph ph-check-circle"></i></div>
                                <div class="todo-stat-body">
                                    <div class="todo-stat-label"><?php echo 'Completed'; ?></div>
                                    <div class="todo-stat-val" id="tStatCompleted"><?php echo (int)$_stats['completed']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- ── Main Area ──────────────────────────────────────────────── -->
                <div class="container-xxl flex-grow-1">
                    <div class="card apex-main-card">

                        <!-- Tab Bar -->
                        <div class="apex-tabs-row">
                            <ul class="nav trans-status-tabs" id="tTabBar">
                                <li class="nav-item">
                                    <a class="nav-link todo-tab-btn active" data-tab="open" href="javascript:void(0);">
                                        <?php echo 'Open'; ?> <span class="trans-tab-count d-none">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link todo-tab-btn" data-tab="overdue" href="javascript:void(0);">
                                        <?php echo 'Overdue'; ?> <span class="trans-tab-count d-none">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link todo-tab-btn" data-tab="duetoday" href="javascript:void(0);">
                                        <?php echo 'Due Today'; ?> <span class="trans-tab-count d-none">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link todo-tab-btn" data-tab="completed" href="javascript:void(0);">
                                        <?php echo 'Completed'; ?> <span class="trans-tab-count d-none">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link todo-tab-btn" data-tab="all" href="javascript:void(0);">
                                        <?php echo 'All'; ?> <span class="trans-tab-count d-none">0</span>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table trans-table MainviewTable mb-0" id="tMainTable">
                                <thead class="r2k-thead">
                                    <tr>
                                        <th style="width:36px"></th>
                                        <th><?php echo 'Priority'; ?></th>
                                        <th><?php echo 'Task'; ?></th>
                                        <th><?php echo 'Assigned To'; ?></th>
                                        <th><?php echo 'Due Date'; ?></th>
                                        <th><?php echo 'Status'; ?></th>
                                        <th class="th-act text-center"><?php echo 'Actions'; ?></th>
                                    </tr>
                                </thead>
                                <tbody class="r2k-tbody table-border-bottom-0" id="tTableBody"></tbody>
                            </table>
                        </div>
                        <hr class="my-0 d-none" id="tPaginationHr">
                        <div class="row mx-3 my-2 justify-content-between align-items-center d-none" id="tPagination"></div>

                    </div>
                </div>

            </div>
            <?php $this->load->view('common/footer_desc'); ?>
        </div>
    </div>
</div>

<!-- New / Edit Task Modal -->
<div class="modal fade" id="todoModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom d-flex align-items-center justify-content-between px-3 py-2 trans-theme">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-doc-icon bg-primary bg-opacity-10">
                        <i class="ph ph-clipboard-text text-primary modal-doc-icon-inner"></i>
                    </div>
                    <h5 class="modal-title mb-0" id="todoModalTitle"><?php echo 'New Task'; ?></h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-primary" id="btnSaveTodo">
                        <i class="ph ph-check me-1"></i><?php echo 'Save'; ?>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-dismiss="modal">
                        <i class="ph ph-x me-1"></i><?php echo 'Close'; ?>
                    </button>
                </div>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="tTodoUID" value="0">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label"><?php echo 'Task Title'; ?> <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="tTitle" placeholder="<?php echo 'What needs to be done?'; ?>" maxlength="255">
                        <div class="invalid-feedback"><?php echo 'Task title is required.'; ?></div>
                    </div>
                    <div class="col-12">
                        <label class="form-label"><?php echo 'Description'; ?></label>
                        <textarea class="form-control" id="tDescription" rows="3" placeholder="<?php echo 'Optional details or notes…'; ?>" maxlength="2000"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><?php echo 'Priority'; ?></label>
                        <select class="form-select" id="tPriority">
                            <option value="Low"><?php echo 'Low'; ?></option>
                            <option value="Medium" selected><?php echo 'Medium'; ?></option>
                            <option value="High"><?php echo 'High'; ?></option>
                            <option value="Urgent"><?php echo 'Urgent'; ?></option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><?php echo 'Status'; ?></label>
                        <select class="form-select" id="tStatus">
                            <option value="Open"><?php echo 'Open'; ?></option>
                            <option value="InProgress"><?php echo 'In Progress'; ?></option>
                            <option value="OnHold"><?php echo 'On Hold'; ?></option>
                            <option value="Completed"><?php echo 'Completed'; ?></option>
                            <option value="Cancelled"><?php echo 'Cancelled'; ?></option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><?php echo 'Due Date'; ?></label>
                        <input type="text" class="form-control" id="tDueDateDisplay" placeholder="<?php echo 'Pick a date'; ?>" readonly>
                        <input type="hidden" id="tDueDate">
                    </div>
                    <div class="col-12">
                        <label class="form-label"><?php echo 'Assign To'; ?></label>
                        <select class="form-select" id="tAssignedTo">
                            <?php foreach ($_userList as $_u): ?>
                            <option value="<?php echo (int)$_u->UserUID; ?>"
                                <?php echo ((int)$_u->UserUID === $_myUID) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($_u->FullName); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><?php echo 'Link To (Optional)'; ?></label>
                        <select class="form-select" id="tRefType">
                            <option value="General"><?php echo 'No Link'; ?></option>
                            <option value="Customer"><?php echo 'Customer'; ?></option>
                            <option value="Vendor"><?php echo 'Vendor'; ?></option>
                            <option value="Invoice"><?php echo 'Invoice'; ?></option>
                            <option value="PurchaseBill"><?php echo 'Purchase Bill'; ?></option>
                            <option value="Expense"><?php echo 'Expense'; ?></option>
                        </select>
                    </div>
                    <div class="col-md-6" id="tRefLabelWrap" style="display:none">
                        <label class="form-label"><?php echo 'Reference Label'; ?></label>
                        <input type="text" class="form-control" id="tRefLabel" placeholder="e.g. INV-0023 – Ramesh Traders" maxlength="255">
                        <input type="hidden" id="tRefUID" value="0">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch mt-1">
                            <input class="form-check-input" type="checkbox" id="tIsPrivate">
                            <label class="form-check-label" for="tIsPrivate">
                                <?php echo 'Private — visible only to me'; ?>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>
<script>
var CsrfName             = '<?php echo $this->security->get_csrf_token_name(); ?>';
var CsrfToken            = '<?php echo $this->security->get_csrf_hash(); ?>';
var _todoMyUID           = <?php echo $_myUID; ?>;
var _todoInitStats       = <?php echo json_encode($_stats); ?>;
var _todoShowStats       = <?php echo (int)(bool)($JwtData->GenSettings->ShowStats ?? 1); ?>;
var _transListDateFormat = '<?php echo addslashes($JwtData->GenSettings->ListDateFormat ?? 'd M Y'); ?>';
</script>
<script src="<?php echo _assetV('/js/common/pagecheckbox.js'); ?>"></script>
<script src="<?php echo _assetV('/js/todos/todos.js'); ?>"></script>
