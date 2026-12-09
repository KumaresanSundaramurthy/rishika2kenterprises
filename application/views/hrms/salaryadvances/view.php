<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
  <div class="layout-container">
    <?php $this->load->view('common/menu_view'); ?>
    <div class="layout-page">
      <div class="content-wrapper apex-content">
        <?php $this->load->view('common/apex/page_header', [
          'pageTitle'       => 'Salary Advances',
          'pageDescription' => 'Track advance payments &amp; recoveries',
        ]); ?>

        <!-- ── Stats Strip ──────────────────────────────────────────────────── -->
        <div class="apex-stats-strip">

          <a href="javascript:void(0);" class="apex-stat-item adv-stat-clickable active" data-filter="All" style="--stat-color:#7367f0">
            <div class="apex-stat-icon" style="background:#ede9ff"><i class="ph ph-money" style="color:#7367f0"></i></div>
            <div class="apex-stat-body">
              <div class="apex-stat-label"><?php echo t('stat_total_advances', 'Total Advances'); ?></div>
              <div class="apex-stat-bottom">
                <span class="apex-stat-count adv-s-total">0</span>
                <span class="apex-stat-amount adv-s-total-amt">&nbsp;</span>
              </div>
            </div>
          </a>

          <a href="javascript:void(0);" class="apex-stat-item adv-stat-clickable" data-filter="Requested" style="--stat-color:#3b82f6">
            <div class="apex-stat-icon" style="background:#eff6ff"><i class="ph ph-hourglass" style="color:#3b82f6"></i></div>
            <div class="apex-stat-body">
              <div class="apex-stat-label"><?php echo t('stat_requested', 'Requested'); ?></div>
              <div class="apex-stat-bottom">
                <span class="apex-stat-count adv-s-requested">0</span>
                <span class="apex-stat-amount adv-s-requested-amt">&nbsp;</span>
              </div>
            </div>
          </a>

          <a href="javascript:void(0);" class="apex-stat-item adv-stat-clickable" data-filter="Approved" style="--stat-color:#f59e0b">
            <div class="apex-stat-icon" style="background:#fef3c7"><i class="ph ph-clock" style="color:#f59e0b"></i></div>
            <div class="apex-stat-body">
              <div class="apex-stat-label"><?php echo t('stat_approved_pending', 'Approved (Pending Recovery)'); ?></div>
              <div class="apex-stat-bottom">
                <span class="apex-stat-count adv-s-approved">0</span>
                <span class="apex-stat-amount adv-s-approved-amt">&nbsp;</span>
              </div>
            </div>
          </a>

          <a href="javascript:void(0);" class="apex-stat-item adv-stat-clickable" data-filter="Settled" style="--stat-color:#10b981">
            <div class="apex-stat-icon" style="background:#dcfce7"><i class="ph ph-check-circle" style="color:#10b981"></i></div>
            <div class="apex-stat-body">
              <div class="apex-stat-label"><?php echo t('stat_settled', 'Settled'); ?></div>
              <div class="apex-stat-bottom">
                <span class="apex-stat-count adv-s-settled">0</span>
                <span class="apex-stat-amount adv-s-settled-amt">&nbsp;</span>
              </div>
            </div>
          </a>

        </div>

        <!-- ── Main Content ─────────────────────────────────────────────────── -->
        <div class="container-xxl flex-grow-1">
          <div class="card">

            <!-- Filter Row -->
            <div class="apex-filter-row">
              <div class="r2k-search-wrap">
                <i class="ph ph-magnifying-glass r2k-si"></i>
                <input type="text" id="SearchDetails" placeholder="Employee, remarks…">
                <i class="ph ph-x r2k-clear d-none" id="clearSearch"></i>
              </div>
              <div class="apex-filter-spacer"></div>
              <a href="javascript:void(0);" class="apex-icon-btn PageRefresh" title="Refresh"><i class="ph ph-arrows-clockwise"></i></a>
              <button class="btn btn-primary btn-sm" id="btnNewAdvance"
                      data-bs-toggle="tooltip" data-bs-placement="bottom" title="<?php echo t('btn_new_advance', 'New Advance'); ?>">
                <i class="ph ph-plus me-1"></i><?php echo t('lbl_new', 'New'); ?>
              </button>
            </div>

            <!-- Tabs Row -->
            <div class="apex-tabs-row">
              <ul class="nav trans-status-tabs" role="tablist">
                <li class="nav-item"><a class="nav-link active adv-tab" data-filter="All"       href="javascript:void(0);"><?php echo t('tab_all', 'All'); ?></a></li>
                <li class="nav-item"><a class="nav-link adv-tab"        data-filter="Requested" href="javascript:void(0);"><?php echo t('stat_requested', 'Requested'); ?></a></li>
                <li class="nav-item"><a class="nav-link adv-tab"        data-filter="Approved"  href="javascript:void(0);"><?php echo t('btn_approve', 'Approved'); ?></a></li>
                <li class="nav-item"><a class="nav-link adv-tab"        data-filter="Settled"   href="javascript:void(0);"><?php echo t('stat_settled', 'Settled'); ?></a></li>
                <li class="nav-item"><a class="nav-link adv-tab"        data-filter="Rejected"  href="javascript:void(0);"><?php echo t('stat_rejected', 'Rejected'); ?></a></li>
              </ul>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table class="table trans-table MainviewTable mb-0">
                <thead class="r2k-thead">
                  <tr>
                    <th><?php echo t('col_sno', '#'); ?></th>
                    <th><?php echo t('col_employee_name', 'Employee'); ?></th>
                    <th><?php echo t('col_advance_date', 'Advance Date'); ?></th>
                    <th><?php echo t('col_advance_amount', 'Amount'); ?></th>
                    <th><?php echo t('col_recovered', 'Recovered'); ?></th>
                    <th><?php echo t('col_balance', 'Balance'); ?></th>
                    <th><?php echo t('col_status', 'Status'); ?></th>
                    <th><?php echo t('lbl_remarks', 'Remarks'); ?></th>
                    <th class="th-act text-center"><?php echo t('col_actions', 'Actions'); ?></th>
                  </tr>
                </thead>
                <tbody class="r2k-tbody table-border-bottom-0" id="AdvTableBody"></tbody>
              </table>
            </div>

            <hr class="my-0">
            <div class="row mx-3 my-2 justify-content-between align-items-center SalaryadvancesPagination" id="SalaryadvancesPagination"></div>

          </div>
        </div>

      </div>
      <?php $this->load->view('common/footer_desc'); ?>
    </div>
  </div>
</div>

<!-- ── Advance Modal ─────────────────────────────────────────────────────── -->
<div class="modal fade" id="advanceModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="vtm-banner" style="--vtm-color:#10b981;--vtm-bg:#ecfdf5;--vtm-icon-bg:rgba(16,185,129,.12);">
        <div class="vtm-banner-inner">
          <div class="vtm-banner-left">
            <div class="vtm-banner-icon"><i class="ph ph-money"></i></div>
            <div>
              <div class="vtm-doc-number" id="advModalTitle"><?php echo t('lbl_new_salary_advance', 'New Salary Advance'); ?></div>
              <div class="vtm-doc-meta" id="advModalMeta">Fill in the advance details below</div>
            </div>
          </div>
          <div class="vtm-banner-right">
            <button type="button" class="vtm-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="ph ph-x"></i></button>
          </div>
        </div>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="advUID" value="0">
        <div class="mb-3">
          <label class="form-label"><?php echo t('col_employee_name', 'Employee'); ?> <span class="text-danger">*</span></label>
          <select class="form-select" id="advEmployee">
            <option value="">— Select Employee —</option>
          </select>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label"><?php echo t('col_advance_date', 'Advance Date'); ?> <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="advDate" placeholder="Select date" autocomplete="off">
          </div>
          <div class="col-md-6">
            <label class="form-label"><?php echo t('col_advance_amount', 'Amount'); ?> (<?php echo htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹'); ?>) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="advAmount" min="1" step="any" placeholder="0.00">
          </div>
        </div>
        <div class="mt-3">
          <label class="form-label"><?php echo t('lbl_remarks', 'Remarks'); ?></label>
          <textarea class="form-control" id="advRemarks" rows="2" placeholder="Reason / notes"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal"><?php echo t('btn_cancel', 'Cancel'); ?></button>
        <button type="button" class="btn btn-primary" id="btnSaveAdvance">
          <span class="spinner-border spinner-border-sm me-1 d-none" id="spinnerAdv"></span>
          <i class="ph ph-floppy-disk me-1" id="iconAdv"></i><?php echo t('btn_save', 'Save'); ?>
        </button>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('common/footer'); ?>
<script src="/js/hrms/salaryadvances.js"></script>
