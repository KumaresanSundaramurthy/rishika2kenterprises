<?php defined('BASEPATH') or exit('No direct script access allowed');
/** @var array  $Rows */
/** @var float  $GrandDebit */
/** @var float  $GrandCredit */
/** @var float  $TotalObDr */
/** @var float  $TotalObCr */
/** @var int    $FinancialYear */
$cur     = htmlspecialchars($JwtData->GenSettings->CurrenySymbol ?? '₹');

function _tbFmt(mixed $n, string $cur): string {
    if (abs((float)$n) < 0.005) return '<span class="text-muted">—</span>';
    return $cur . ' ' . smartDecimal((float)$n);
}

// Group rows by type
$grouped = [];
foreach ($Rows as $row) {
    $grouped[$row->LedgerType][] = $row;
}
$typeOrder = ['Asset', 'Liability', 'Income', 'Expense', 'Customer', 'Vendor', 'Employee', 'Bank', 'Cash'];
$typeBadge = [
    'Asset'     => 'bg-label-primary',   'Liability' => 'bg-label-danger',
    'Income'    => 'bg-label-success',   'Expense'   => 'bg-label-warning',
    'Customer'  => 'bg-label-info',      'Vendor'    => 'bg-label-secondary',
    'Employee'  => 'bg-label-secondary', 'Bank'      => 'bg-label-primary',
    'Cash'      => 'bg-label-success',
];
$typeOrder = array_filter($typeOrder, fn($t) => isset($grouped[$t]));
foreach (array_keys($grouped) as $t) {
    if (!in_array($t, $typeOrder)) $typeOrder[] = $t;
}
?>
<table class="table table-sm table-bordered align-middle mb-0 r2k-text-md" id="tbPrintTable">
    <thead class="r2k-thead">
        <tr>
            <th style="width:44px;">#</th>
            <th style="width:120px;">Code</th>
            <th>Account Name</th>
            <th style="width:90px;">Type</th>
            <th class="text-end" style="width:130px;">Opening (Dr)</th>
            <th class="text-end" style="width:130px;">Opening (Cr)</th>
            <th class="text-end" style="width:130px;">Period Debit</th>
            <th class="text-end" style="width:130px;">Period Credit</th>
            <th class="text-end" style="width:130px;">Closing (Dr)</th>
            <th class="text-end" style="width:130px;">Closing (Cr)</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $serial = 0;
    foreach ($typeOrder as $type):
        $items = $grouped[$type] ?? [];
        if (empty($items)) continue;
        $badge = $typeBadge[$type] ?? 'bg-label-secondary';
    ?>
        <!-- Group header -->
        <tr style="background:#f8f5ff;">
            <td colspan="10" style="padding:6px 12px;">
                <span class="badge <?php echo $badge; ?>" style="font-size:var(--r2k-text-sm);"><?php echo htmlspecialchars($type); ?></span>
                <span class="text-muted ms-2 r2k-text-sm"><?php echo count($items); ?> account<?php echo count($items) > 1 ? 's' : ''; ?></span>
            </td>
        </tr>
        <?php foreach ($items as $r):
            $serial++;
            $ob    = (float)$r->OpeningBalance;
            $obDr  = ($r->OpeningBalanceType === 'Debit')  ? $ob : 0;
            $obCr  = ($r->OpeningBalanceType === 'Credit') ? $ob : 0;
            $cbDr  = ($r->ClosingBalanceType === 'Debit')  ? (float)$r->ClosingBalance : 0;
            $cbCr  = ($r->ClosingBalanceType === 'Credit') ? (float)$r->ClosingBalance : 0;
            $dr    = (float)$r->PeriodDebit;
            $cr    = (float)$r->PeriodCredit;
            $hasActivity = ($dr + $cr + $ob) > 0;
        ?>
        <tr <?php echo !$hasActivity ? 'class="text-muted"' : ''; ?>>
            <td class="r2k-text-sm" style="color:#a4afc5"><?php echo $serial; ?></td>
            <td><code class="r2k-text-sm" style="color:#7c3aed"><?php echo htmlspecialchars($r->LedgerCode ?? ''); ?></code></td>
            <td>
                <span class="fw-semibold"><?php echo htmlspecialchars($r->LedgerName ?? ''); ?></span>
                <?php if (strpos($r->LedgerCode ?? '', 'SYS-') === 0): ?>
                <span class="badge bg-label-secondary ms-1 r2k-text-xs">System</span>
                <?php endif; ?>
            </td>
            <td><span class="badge <?php echo $badge; ?>" style="font-size:var(--r2k-text-xs);"><?php echo htmlspecialchars($type); ?></span></td>
            <td class="text-end text-success"><?php echo $obDr > 0 ? (_tbFmt($obDr, $cur)) : '—'; ?></td>
            <td class="text-end text-danger"> <?php echo $obCr > 0 ? (_tbFmt($obCr, $cur)) : '—'; ?></td>
            <td class="text-end text-success fw-semibold"><?php echo $dr > 0 ? (_tbFmt($dr, $cur)) : '—'; ?></td>
            <td class="text-end text-danger fw-semibold"> <?php echo $cr > 0 ? (_tbFmt($cr, $cur)) : '—'; ?></td>
            <td class="text-end text-success"><?php echo $cbDr > 0 ? (_tbFmt($cbDr, $cur)) : '—'; ?></td>
            <td class="text-end text-danger"> <?php echo $cbCr > 0 ? (_tbFmt($cbCr, $cur)) : '—'; ?></td>
        </tr>
        <?php endforeach; ?>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <!-- Grand Totals -->
        <tr class="r2k-text-md" style="background:#ede9ff;font-weight:700">
            <td colspan="4" class="text-end" style="color:#7c3aed;">Grand Totals</td>
            <td class="text-end text-success"><?php echo $cur . ' ' . smartDecimal($TotalObDr); ?></td>
            <td class="text-end text-danger"> <?php echo $cur . ' ' . smartDecimal($TotalObCr); ?></td>
            <td class="text-end text-success"><?php echo $cur . ' ' . smartDecimal($GrandDebit); ?></td>
            <td class="text-end text-danger"> <?php echo $cur . ' ' . smartDecimal($GrandCredit); ?></td>
            <td colspan="2"></td>
        </tr>
        <!-- Balance Check -->
        <?php $diff = abs($GrandDebit - $GrandCredit); $isBalanced = $diff < 0.01; ?>
        <tr class="<?php echo $isBalanced ? 'table-success' : 'table-danger'; ?>">
            <td colspan="10" class="text-center py-2 r2k-text-md" style="font-weight:600">
                <?php if ($isBalanced): ?>
                    <i class="ph ph-check-circle me-1 text-success"></i>
                    Trial Balance is <strong>BALANCED</strong> — Total Debit equals Total Credit
                <?php else: ?>
                    <i class="ph ph-warning me-1 text-danger"></i>
                    Trial Balance is <strong>UNBALANCED</strong> — Difference: <?php echo $cur . ' ' . smartDecimal($diff); ?>
                <?php endif; ?>
            </td>
        </tr>
    </tfoot>
</table>
