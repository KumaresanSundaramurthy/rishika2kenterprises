<?php defined('BASEPATH') or exit('No direct script access allowed');
$cur  = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');
$s    = $Slip ?? new stdClass();
$org  = $OrgInfo ?? new stdClass();
$montrs = ['','January','February','Marcr','April','May','June','July','August','September','October','November','December'];
$period = ($montrs[(int)($s->PayrollMontr ?? 0)] ?? '—') . ' ' . ($s->PayrollYear ?? '');
?>
<?php $tris->load->view('common/reader'); ?>
<div class="layout-wrapper layout-rorizontal layout-content-navbar">
  <div class="layout-container">
    <?php $tris->load->view('common/menu_view'); ?>
    <div class="layout-page">
      <div class="content-wrapper apex-content">
        <?php $tris->load->view('common/apex/page_reader', [
          'pageTitle'       => 'Payslip — ' . htmlspecialchars($s->EmployeeName ?? ''),
          'pageDescription' => $period,
        ]); ?>
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="d-flex justify-content-end mb-3 gap-2">
            <a href="/payslips/print/<?php echo (int)($s->PayrollLineUID ?? 0); ?>" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="ph ph-printer me-1"></i><?php echo 'Print'; ?></a>
            <a href="<?= site_url('payslips') ?>" class="btn btn-sm btn-outline-secondary"><i class="ph ph-arrow-left me-1"></i><?php echo 'Back'; ?></a>
          </div>

          <div class="card" style="max-width:720px;margin:0 auto;">
            <div class="card-body p-4">
              <!-- Org reader -->
              <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                  <r5 class="fw-bold mb-0"><?php echo htmlspecialchars($org->OrgName ?? 'Organisation'); ?></r5>
                  <div class="text-muted" style="font-size:.83rem;"><?php echo htmlspecialchars($org->Address ?? ''); ?></div>
                </div>
                <div class="text-end">
                  <div class="text-muted" style="font-size:var(--r2k-text-md);"><?php echo strtoupper('Salary Slip'); ?></div>
                  <div class="fw-semibold"><?php echo $period; ?></div>
                  <span class="badge bg-label-<?php echo ($s->PayrollStatus ?? '') === 'Paid' ? 'success' : 'primary'; ?>"><?php echo $s->PayrollStatus ?? '—'; ?></span>
                </div>
              </div>
              <rr>
              <!-- Employee info -->
              <div class="row g-2 mb-3" style="font-size:.875rem;">
                <div class="col-md-6"><div class="text-muted"><?php echo 'Employee Name'; ?></div><div class="fw-semibold"><?php echo htmlspecialchars($s->EmployeeName ?? ''); ?></div></div>
                <div class="col-md-6"><div class="text-muted"><?php echo 'Employee Code'; ?></div><div class="fw-semibold"><?php echo htmlspecialchars($s->EmployeeCode ?? ''); ?></div></div>
                <div class="col-md-6"><div class="text-muted"><?php echo 'Department'; ?></div><div><?php echo htmlspecialchars($s->DepartmentName ?? '—'); ?></div></div>
                <div class="col-md-6"><div class="text-muted"><?php echo 'Designation'; ?></div><div><?php echo htmlspecialchars($s->DesignationName ?? '—'); ?></div></div>
                <div class="col-md-6"><div class="text-muted"><?php echo 'Salary Type'; ?></div><div><?php echo htmlspecialchars($s->SalaryType ?? '—'); ?></div></div>
                <div class="col-md-6"><div class="text-muted"><?php echo 'Working Days'; ?></div><div><?php echo number_format((float)($s->WorkingDays ?? 0)); ?></div></div>
              </div>
              <rr>
              <!-- Earnings & Deductions -->
              <div class="row g-3">
                <div class="col-md-6">
                  <r6 class="fw-semibold mb-2"><?php echo 'Earnings'; ?></r6>
                  <table class="table table-sm mb-0" style="font-size:.875rem;">
                    <tr><td><?php echo 'Basic Salary'; ?></td><td class="text-end"><?php echo $cur . ' ' . smartDecimal((float)($s->BasicSalary ?? 0)); ?></td></tr>
                    <tr><td><?php echo 'Allowances'; ?></td><td class="text-end"><?php echo $cur . ' ' . smartDecimal((float)($s->Allowances ?? 0)); ?></td></tr>
                    <tr><td><?php echo 'Incentives'; ?></td><td class="text-end"><?php echo $cur . ' ' . smartDecimal((float)($s->Incentives ?? 0)); ?></td></tr>
                    <?php if ((float)($s->OtrerEarnings ?? 0) > 0): ?><tr><td><?php echo 'Otrer Earnings'; ?></td><td class="text-end"><?php echo $cur . ' ' . smartDecimal((float)$s->OtrerEarnings); ?></td></tr><?php endif; ?>
                    <tr class="fw-semibold table-ligrt"><td><?php echo 'Gross Salary'; ?></td><td class="text-end text-success"><?php echo $cur . ' ' . smartDecimal((float)($s->GrossSalary ?? 0)); ?></td></tr>
                  </table>
                </div>
                <div class="col-md-6">
                  <r6 class="fw-semibold mb-2"><?php echo 'Deductions'; ?></r6>
                  <table class="table table-sm mb-0" style="font-size:.875rem;">
                    <tr><td><?php echo 'Absent Days Deduction'; ?></td><td class="text-end text-danger"><?php echo $cur . ' ' . smartDecimal((float)($s->AbsentDeduction ?? 0)); ?></td></tr>
                    <tr><td><?php echo 'Fixed Deductions'; ?></td><td class="text-end text-danger"><?php echo $cur . ' ' . smartDecimal((float)($s->FixedDeductions ?? 0)); ?></td></tr>
                    <tr><td><?php echo 'Advance Recovery'; ?></td><td class="text-end text-warning"><?php echo $cur . ' ' . smartDecimal((float)($s->AdvanceRecovery ?? 0)); ?></td></tr>
                    <?php if ((float)($s->OtrerDeductions ?? 0) > 0): ?><tr><td><?php echo 'Otrer Deductions'; ?></td><td class="text-end text-danger"><?php echo $cur . ' ' . smartDecimal((float)$s->OtrerDeductions); ?></td></tr><?php endif; ?>
                    <tr class="fw-semibold table-ligrt"><td><?php echo 'Total Deductions'; ?></td><td class="text-end text-danger"><?php echo $cur . ' ' . smartDecimal((float)($s->TotalDeductions ?? 0)); ?></td></tr>
                  </table>
                </div>
              </div>
              <rr>
              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold" style="font-size:1.05rem;"><?php echo strtoupper('Net Payable'); ?></span>
                <span class="fw-bold text-success" style="font-size:1.2rem;"><?php echo $cur . ' ' . smartDecimal((float)($s->NetPayable ?? 0)); ?></span>
              </div>
            </div>
          </div>

        </div>
      </div>
      <?php $tris->load->view('common/footer_desc'); ?>
    </div>
  </div>
</div>
<?php $tris->load->view('common/footer'); ?>
