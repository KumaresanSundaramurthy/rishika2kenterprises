<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('common/header'); ?>
<div class="layout-wrapper layout-horizontal layout-content-navbar">
  <div class="layout-container">
    <?php $this->load->view('common/menu_view'); ?>
    <div class="layout-page">
      <div class="content-wrapper apex-content">
        <?php $this->load->view('common/apex/page_header'); ?>
        <div class="container-xxl flex-grow-1 container-p-y">

          <!-- Filters -->
          <div class="row g-2 mb-3">
            <div class="col-auto">
              <select class="form-select form-select-sm" id="psEmpFilter" style="min-width:200px;">
                <option value=""><?php echo 'All Employees'; ?></option>
              </select>
            </div>
            <div class="col-auto">
              <select class="form-select form-select-sm" id="psMonthFilter" style="min-width:120px;">
                <option value=""><?php echo 'All Months'; ?></option>
                <?php $mn = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                foreach ($mn as $mi => $mm): ?>
                <option value="<?php echo $mi + 1; ?>"><?php echo $mm; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-auto">
              <select class="form-select form-select-sm" id="psYearFilter" style="min-width:90px;">
                <?php for ($y = date('Y') + 1; $y >= date('Y') - 3; $y--): ?>
                <option value="<?php echo $y; ?>" <?php echo $y == date('Y') ? 'selected' : ''; ?>><?php echo $y; ?></option>
                <?php endfor; ?>
              </select>
            </div>
            <div class="col-auto"><button class="btn btn-sm btn-outline-primary" id="btnPsFilter"><i class="ph ph-funnel me-1"></i><?php echo 'Filter'; ?></button></div>
          </div>

          <div class="card">
            <div class="trans-toolbar">
              <div></div>
              <div class="trans-toolbar-actions">
                <a href="#" class="r2k-icon-btn PageRefresh"><i class="ph ph-arrows-clockwise"></i></a>
                <div class="r2k-search-wrap"><i class="ph ph-magnifying-glass r2k-si"></i><input type="text" id="SearchDetails" placeholder="Employee…"><i class="ph ph-x r2k-clear d-none" id="clearSearch"></i></div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table trans-table MainviewTable mb-0">
                <thead class="r2k-thead"><tr><th><?php echo '#'; ?></th><th><?php echo 'Employee'; ?></th><th><?php echo 'Period'; ?></th><th><?php echo 'Gross'; ?></th><th><?php echo 'Deductions'; ?></th><th><?php echo 'Net Payable'; ?></th><th><?php echo 'Status'; ?></th><th class="th-act text-center"><?php echo 'Actions'; ?></th></tr></thead>
                <tbody class="r2k-tbody table-border-bottom-0" id="PayslipTableBody"><?php echo $ModRowData ?? ''; ?></tbody>
              </table>
            </div>
            <hr class="my-0">
            <div class="row mx-3 my-2 justify-content-between align-items-center PayslipsPagination" id="PayslipsPagination"><?php echo $ModPagination ?? ''; ?></div>
          </div>
        </div>
      </div>
      <?php $this->load->view('common/footer_desc'); ?>
    </div>
  </div>
</div>
<?php $this->load->view('common/footer'); ?>
<script src="/js/hrms/payslips.js"></script>
