<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<button id="fab-bottom" class="dtr-scroll-fab" type="button" aria-label="Scroll to bottom" title="Scroll to bottom">↓</button>

<?php
$loanCategories = [
    'SSS' => [
        'sss_calamity' => 'Calamity',
        'sss_salary' => 'Salary',
        'sss_emergency' => 'Emergency',
    ],
    'HDMF' => [
        'hdmf_multi_purpose' => 'Multi-Purpose',
        'hdmf_calamity' => 'Calamity',
        'hdmf_safe' => 'Safe',
    ],
];
$primaryLegacyCategory = ['sss' => 'sss_salary', 'hdmf' => 'hdmf_multi_purpose'];
$paidByCategory = [];
foreach ($history as $payment) {
    $summaryId = (int) $payment['summary_id'];
    if (isset($allocations[$summaryId])) {
        foreach ($allocations[$summaryId] as $loanType => $amount) {
            $paidByCategory[(int) $payment['employee_id']][$loanType] = ($paidByCategory[(int) $payment['employee_id']][$loanType] ?? 0) + (float) $amount;
        }
        continue;
    }
    foreach (['hdmf' => 'hdmf_loan', 'sss' => 'sss_loan'] as $agency => $field) {
        $loanType = $primaryLegacyCategory[$agency];
        $paidByCategory[(int) $payment['employee_id']][$loanType] = ($paidByCategory[(int) $payment['employee_id']][$loanType] ?? 0) + abs((float) $payment[$field]);
    }
}
?>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="mb-4">
    <h2 class="h5 mb-1">Government Loan Balances</h2>
    <p class="text-muted mb-0">Enter an opening balance for each loan category. Existing SSS balances and repayments are assigned to Salary; existing HDMF balances and repayments are assigned to Multi-Purpose.</p>
</div>

<?= form_open(base_url('payroll/loans/save')) ?>
<?= csrf_field() ?>
<?php foreach ($employees as $employee): $employeeId = (int) $employee['id']; ?>
    <div class="card mb-3">
        <div class="card-header fw-semibold"><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle mb-0">
                <thead><tr><th>Agency</th><th>Loan Category</th><th>Opening Balance</th><th>Balance Date</th><th>Paid</th><th>Remaining</th></tr></thead>
                <tbody>
                <?php foreach ($loanCategories as $agency => $categories): foreach ($categories as $loanType => $label):
                    $account = $accounts[$employeeId][$loanType] ?? null;
                    $paid = (float) ($paidByCategory[$employeeId][$loanType] ?? 0);
                    $opening = (float) ($account['opening_balance'] ?? 0);
                    $remaining = max(0, $opening - $paid);
                    $defaultDate = $account['effective_date'] ?? date('Y-m-d');
                ?>
                    <tr>
                        <td><?= esc($agency) ?></td>
                        <td><?= esc($label) ?></td>
                        <td><input class="form-control form-control-sm" name="loans[<?= $employeeId ?>][<?= esc($loanType) ?>][balance]" type="number" min="0" step="0.01" value="<?= esc(number_format($opening, 2, '.', '')) ?>" aria-label="<?= esc($agency . ' ' . $label . ' opening balance') ?>"></td>
                        <td><input class="form-control form-control-sm" name="loans[<?= $employeeId ?>][<?= esc($loanType) ?>][effective_date]" type="date" value="<?= esc($defaultDate) ?>" aria-label="<?= esc($agency . ' ' . $label . ' balance date') ?>"></td>
                        <td class="text-end"><?= esc(number_format($paid, 2)) ?></td>
                        <td class="text-end fw-semibold"><?= esc(number_format($remaining, 2)) ?></td>
                    </tr>
                <?php endforeach; endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>
<?php if ($employees === []): ?><div class="text-muted mb-3">No employees found.</div><?php endif; ?>
<button class="btn btn-primary <?= GotAccess('Payroll', 1) ?>" type="submit">Save Opening Balances</button>
<?= form_close() ?>

<h2 class="h5 mt-5">Payroll Repayment History</h2>
<p class="text-muted">Loan repayment categories are entered in Payroll Summary. Existing payroll deductions are shown under SSS Salary and HDMF Multi-Purpose unless their category split was saved in Payroll Summary.</p>
<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr>
                <th rowspan="2">Employee</th><th rowspan="2">Payroll Period</th>
                <th colspan="3" class="text-center">SSS</th><th rowspan="2">SSS Total</th>
                <th colspan="3" class="text-center">HDMF</th><th rowspan="2">HDMF Total</th>
            </tr>
            <tr><th>Calamity</th><th>Salary</th><th>Emergency</th><th>Multi-Purpose</th><th>Calamity</th><th>Safe</th></tr>
        </thead>
        <tbody>
        <?php foreach ($history as $payment):
            $summaryId = (int) $payment['summary_id'];
            $savedAllocations = $allocations[$summaryId] ?? [];
            $isAllocated = isset($allocations[$summaryId]);
            $sssTotal = abs((float) $payment['sss_loan']);
            $hdmfTotal = abs((float) $payment['hdmf_loan']);
            $values = [
                'sss_calamity' => $isAllocated ? (float) ($savedAllocations['sss_calamity'] ?? 0) : 0,
                'sss_salary' => $isAllocated ? (float) ($savedAllocations['sss_salary'] ?? 0) : $sssTotal,
                'sss_emergency' => $isAllocated ? (float) ($savedAllocations['sss_emergency'] ?? 0) : 0,
                'hdmf_multi_purpose' => $isAllocated ? (float) ($savedAllocations['hdmf_multi_purpose'] ?? 0) : $hdmfTotal,
                'hdmf_calamity' => $isAllocated ? (float) ($savedAllocations['hdmf_calamity'] ?? 0) : 0,
                'hdmf_safe' => $isAllocated ? (float) ($savedAllocations['hdmf_safe'] ?? 0) : 0,
            ];
        ?>
            <tr>
                <td><?= esc($payment['last_name'] . ', ' . $payment['first_name']) ?></td>
                <td><?= esc($payment['from'] . ' – ' . $payment['to']) ?></td>
                <?php foreach (['sss_calamity', 'sss_salary', 'sss_emergency'] as $loanType): ?>
                    <td class="text-end"><?= esc(number_format($values[$loanType], 2)) ?></td>
                <?php endforeach; ?>
                <td class="text-end" data-expected="<?= esc(number_format($sssTotal, 2, '.', '')) ?>"><?= esc(number_format($sssTotal, 2)) ?></td>
                <?php foreach (['hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe'] as $loanType): ?>
                    <td class="text-end"><?= esc(number_format($values[$loanType], 2)) ?></td>
                <?php endforeach; ?>
                <td class="text-end" data-expected="<?= esc(number_format($hdmfTotal, 2, '.', '')) ?>"><?= esc(number_format($hdmfTotal, 2)) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($history === []): ?><tr><td colspan="10" class="text-center text-muted">No payroll loan deductions have been saved yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('fab-bottom')?.addEventListener('click', function() {
    window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
});
</script>
<?= $this->endSection() ?>
