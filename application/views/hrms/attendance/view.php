<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
  <div class="layout-container">
    <?php $this->load->view('common/menu_view'); ?>
    <div class="layout-page">
      <div class="content-wrapper apex-content">
        <?php $this->load->view('common/apex/page_header'); ?>
        <div class="container-xxl flex-grow-1 container-p-y">

          <div class="d-flex justify-content-end mb-3 gap-2">
            <input type="text" class="form-control form-control-sm flatpickr-date" id="attendanceDatePicker" value="<?php echo date('Y-m-d'); ?>" style="width:140px;">
            <a href="<?= site_url('attendance/monthly') ?>" class="btn btn-sm btn-outline-secondary"><i class="ph ph-calendar-blank me-1"></i><?php echo 'Monthly View'; ?></a>
          </div>

          <!-- Stat cards -->
          <div class="row g-3 mb-3">
            <div class="col-6 col-md"><div class="trans-stat-card stat-all"><div class="trans-stat-label"><?php echo 'Present'; ?></div><div class="trans-stat-count" id="statPresent">0</div><div class="trans-stat-amount">&nbsp;</div><i class="ph ph-check-circle trans-stat-icon"></i></div></div>
            <div class="col-6 col-md"><div class="trans-stat-card stat-draft"><div class="trans-stat-label"><?php echo 'Absent'; ?></div><div class="trans-stat-count" id="statAbsent">0</div><div class="trans-stat-amount">&nbsp;</div><i class="ph ph-x-circle trans-stat-icon"></i></div></div>
            <div class="col-6 col-md"><div class="trans-stat-card stat-active"><div class="trans-stat-label"><?php echo 'Half Day'; ?></div><div class="trans-stat-count" id="statHalfDay">0</div><div class="trans-stat-amount">&nbsp;</div><i class="ph ph-circle-half trans-stat-icon"></i></div></div>
            <div class="col-6 col-md"><div class="trans-stat-card stat-converted"><div class="trans-stat-label"><?php echo 'Leave'; ?></div><div class="trans-stat-count" id="statLeave">0</div><div class="trans-stat-amount">&nbsp;</div><i class="ph ph-calendar-minus trans-stat-icon"></i></div></div>
          </div>

          <div class="card">
            <div class="trans-toolbar">
              <div class="trans-toolbar-tabs">
                <ul class="nav trans-status-tabs" role="tablist">
                  <li class="nav-item"><a class="nav-link active att-tab" data-status="" href="#"><?php echo 'All'; ?></a></li>
                  <li class="nav-item"><a class="nav-link att-tab" data-status="Present"  href="#"><?php echo 'Present'; ?></a></li>
                  <li class="nav-item"><a class="nav-link att-tab" data-status="Absent"   href="#"><?php echo 'Absent'; ?></a></li>
                  <li class="nav-item"><a class="nav-link att-tab" data-status="HalfDay"  href="#"><?php echo 'Half Day'; ?></a></li>
                  <li class="nav-item"><a class="nav-link att-tab" data-status="Leave"    href="#"><?php echo 'Leave'; ?></a></li>
                </ul>
              </div>
              <div class="trans-toolbar-actions">
                <button class="btn btn-sm btn-success" id="btnSaveAttendance" style="display:none;"><i class="ph ph-floppy-disk me-1"></i><?php echo 'Save Changes'; ?></button>
                <button class="btn btn-sm btn-outline-primary" id="btnMarkAllPresent"><i class="ph ph-checks me-1"></i><?php echo 'Mark All Present'; ?></button>
                <a href="#" class="r2k-icon-btn PageRefresh"><i class="ph ph-arrows-clockwise"></i></a>
                <div class="r2k-search-wrap"><i class="ph ph-magnifying-glass r2k-si"></i><input type="text" id="SearchDetails" placeholder="Search employee…"><i class="ph ph-x r2k-clear d-none" id="clearSearch"></i></div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table trans-table MainviewTable mb-0">
                <thead class="r2k-thead"><tr><th><?php echo '#'; ?></th><th><?php echo 'Employee'; ?></th><th><?php echo 'Department'; ?></th><th><?php echo 'Status'; ?></th><th><?php echo 'Check In'; ?></th><th><?php echo 'Check Out'; ?></th><th><?php echo 'Hours'; ?></th><th><?php echo 'Remarks'; ?></th></tr></thead>
                <tbody class="r2k-tbody table-border-bottom-0" id="AttendanceTableBody"></tbody>
              </table>
            </div>
            <hr class="my-0">
            <div class="row mx-3 my-2 justify-content-between align-items-center AttendancePagination" id="AttendancePagination"></div>
          </div>
        </div>
      </div>
      <?php $this->load->view('common/footer_desc'); ?>
    </div>
  </div>
</div>
<?php $this->load->view('common/footer'); ?>
<script src="/js/hrms/attendance.js"></script>
