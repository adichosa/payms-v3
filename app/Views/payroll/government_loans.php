<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<?php
$paymentsByAccount = [];
foreach ($history as $payment) {
    foreach (['hdmf' => 'hdmf_loan', 'sss' => 'sss_loan'] as $type => $field) {
        $amount = (float) $payment[$field];
        if (abs($amount) < 0.005) continue;
        $employeeId = (int) $payment['employee_id'];
        $paymentsByAccount[$employeeId][$type][] = ['amount' => $amount, 'row' => $payment];
    }
}
?>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <p class="text-muted mb-0">Set each employee’s outstanding balance as of a date. Saved payroll deductions are then applied to it.</p>
    </div>
</div>

<?= form_open(base_url('payroll/loans/save')) ?>
<?= csrf_field() ?>
<div class="table-responsive">
    <table class="table table-bordered table-striped align-middle">
        <thead><tr><th>Employee</th><th>HDMF Opening Balance</th><th>Effective Date</th><th>SSS Opening Balance</th><th>Effective Date</th><th>Remaining HDMF</th><th>Remaining SSS</th></tr></thead>
        <tbody>
        <?php foreach ($employees as $employee): $employeeId = (int) $employee['id']; ?>
            <?php
            $hdmf = $accounts[$employeeId]['hdmf'] ?? null;
            $sss = $accounts[$employeeId]['sss'] ?? null;
            $remaining = [];
            foreach (['hdmf' => $hdmf, 'sss' => $sss] as $type => $account) {
                $paid = 0.0;
                foreach ($paymentsByAccount[$employeeId][$type] ?? [] as $payment) {
                    if ($account && $payment['row']['to'] >= $account['effective_date']) $paid += $payment['amount'];
                }
                $remaining[$type] = max(0, (float) ($account['opening_balance'] ?? 0) - $paid);
            }
            ?>
            <tr>
                <td><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></td>
                <td><input class="form-control" name="loans[<?= $employeeId ?>][hdmf][balance]" type="number" min="0" step="0.01" value="<?= esc(number_format((float) ($hdmf['opening_balance'] ?? 0), 2, '.', '')) ?>"></td>
                <td><input class="form-control" name="loans[<?= $employeeId ?>][hdmf][effective_date]" type="date" value="<?= esc($hdmf['effective_date'] ?? date('Y-m-d')) ?>"></td>
                <td><input class="form-control" name="loans[<?= $employeeId ?>][sss][balance]" type="number" min="0" step="0.01" value="<?= esc(number_format((float) ($sss['opening_balance'] ?? 0), 2, '.', '')) ?>"></td>
                <td><input class="form-control" name="loans[<?= $employeeId ?>][sss][effective_date]" type="date" value="<?= esc($sss['effective_date'] ?? date('Y-m-d')) ?>"></td>
                <td><?= esc(number_format($remaining['hdmf'], 2)) ?></td>
                <td><?= esc(number_format($remaining['sss'], 2)) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($employees === []): ?><tr><td colspan="7" class="text-center text-muted">No employees found.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<button class="btn btn-primary <?= GotAccess('Payroll', 1) ?>" type="submit">Save Opening Balances</button>
<?= form_close() ?>

<h2 class="h5 mt-5">Payroll Payment History</h2>
<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead><tr><th>Employee</th><th>Loan</th><th>Payroll Period</th><th>Deduction</th></tr></thead>
        <tbody>
        <?php foreach ($history as $payment): ?>
            <?php foreach (['hdmf' => 'hdmf_loan', 'sss' => 'sss_loan'] as $type => $field): $amount = (float) $payment[$field]; if (abs($amount) < 0.005) continue; ?>
                <tr>
                    <td><?= esc($payment['last_name'] . ', ' . $payment['first_name']) ?></td>
                    <td><?= $type === 'hdmf' ? 'HDMF' : 'SSS' ?></td>
                    <td><?= esc($payment['from']) ?> – <?= esc($payment['to']) ?></td>
                    <td><?= esc(number_format($amount, 2)) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <?php if ($history === []): ?><tr><td colspan="4" class="text-center text-muted">No loan deductions have been saved yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
