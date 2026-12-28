<?php
$money = static function ($value): string {
    $value = (float) $value;
    return $value < 0
        ? '(' . number_format(abs($value), 2) . ')'
        : ($value == 0.0 ? '-' : number_format($value, 2));
};
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= esc($payroll_type) ?> Payroll Summary</title>
    <style>
        @page { margin: 0.28in; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 6pt; }
        h1 { font-size: 12pt; margin: 0 0 3px; text-align: center; text-transform: uppercase; }
        .period { font-size: 8pt; margin-bottom: 10px; text-align: center; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #555; padding: 3px 2px; vertical-align: middle; }
        th { background: #e9ecef; font-size: 5.8pt; text-align: center; }
        td { overflow-wrap: anywhere; }
        td.amount { text-align: right; white-space: nowrap; }
        .employee-no { width: 5%; }
        .employee-name { width: 9%; }
        .total td { background: #f1f3f5; font-weight: bold; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
    </style>
</head>
<body>
<h1><?= esc($company_name) ?> — <?= esc($payroll_type) ?> Payroll Summary</h1>
<div class="period">Period: <?= esc($period) ?></div>

<?php if ($is_thirteenth_month): ?>
    <table>
        <thead>
        <tr>
            <th class="employee-no">Employee No.</th>
            <th class="employee-name">Employee</th>
            <th>Basic Salary<br>Earned</th>
            <th>13th Month<br>Pay</th>
            <th>Pag-ibig<br>Loan</th>
            <th>SSS<br>Loan</th>
            <th>Withholding<br>Tax</th>
            <th>Total<br>Deductions</th>
            <th>Net Take Home<br>Pay</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= esc($row['employee_no']) ?></td>
                <td><?= esc($row['employee_name']) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['regular_pay'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['gross_pay'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['hdmf_loan'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['sss_loan'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['withholding_tax'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['total_deductions'])) ?></td>
                <td class="amount"><?= esc($money($row['amounts']['net_pay'])) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="total">
                <td colspan="2">TOTAL</td>
                <td class="amount"><?= esc($money($totals['regular_pay'])) ?></td>
                <td class="amount"><?= esc($money($totals['gross_pay'])) ?></td>
                <td></td>
                <td></td>
                <td class="amount"><?= esc($money($totals['withholding_tax'])) ?></td>
                <td class="amount"><?= esc($money($totals['total_deductions'])) ?></td>
                <td class="amount"><?= esc($money($totals['net_pay'])) ?></td>
            </tr>
        </tbody>
    </table>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th class="employee-no">Employee No.</th>
            <th class="employee-name">Employee</th>
            <th>Rate</th>
            <th>Regular<br>Pay</th>
            <th>Allowances</th>
            <th>Retro</th>
            <th>SL/VL<br>Pay</th>
            <th>OT</th>
            <th>Holiday</th>
            <th>Late</th>
            <th>Undertime</th>
            <th>Absences</th>
            <th>Gross<br>Pay</th>
            <th>Advances</th>
            <th>Pag-ibig<br>Employer</th>
            <th>Pag-ibig<br>Employee</th>
            <th>SSS<br>Employer</th>
            <th>SSS<br>Employee</th>
            <th>PhilHealth<br>Employer</th>
            <th>PhilHealth<br>Employee</th>
            <th>HDMF<br>Loan</th>
            <th>SSS<br>Loan</th>
            <th>Withholding<br>Tax</th>
            <th>Total<br>Deductions</th>
            <th>Net Take Home<br>Pay</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <?php $a = $row['amounts']; ?>
            <tr>
                <td><?= esc($row['employee_no']) ?></td>
                <td><?= esc($row['employee_name']) ?></td>
                <td class="amount"><?= esc($money($a['salary_rate'])) ?></td>
                <td class="amount"><?= esc($money($a['regular_pay'])) ?></td>
                <td class="amount"><?= esc($money($a['allowances'])) ?></td>
                <td class="amount"><?= esc($money($a['retro'])) ?></td>
                <td class="amount"><?= esc($money($a['leave'])) ?></td>
                <td class="amount"><?= esc($money($a['overtime'])) ?></td>
                <td class="amount"><?= esc($money($a['holiday'])) ?></td>
                <td class="amount"><?= esc($money($a['late'])) ?></td>
                <td class="amount"><?= esc($money($a['undertime'])) ?></td>
                <td class="amount"><?= esc($money($a['absences'])) ?></td>
                <td class="amount"><?= esc($money($a['gross_pay'])) ?></td>
                <td class="amount"><?= esc($money($a['advances'])) ?></td>
                <td class="amount"><?= esc($money($a['pagibig_employer'])) ?></td>
                <td class="amount"><?= esc($money($a['pagibig_employee'])) ?></td>
                <td class="amount"><?= esc($money($a['sss_employer'])) ?></td>
                <td class="amount"><?= esc($money($a['sss_employee'])) ?></td>
                <td class="amount"><?= esc($money($a['philhealth_employer'])) ?></td>
                <td class="amount"><?= esc($money($a['philhealth_employee'])) ?></td>
                <td class="amount"><?= esc($money($a['hdmf_loan'])) ?></td>
                <td class="amount"><?= esc($money($a['sss_loan'])) ?></td>
                <td class="amount"><?= esc($money($a['withholding_tax'])) ?></td>
                <td class="amount"><?= esc($money($a['total_deductions'])) ?></td>
                <td class="amount"><?= esc($money($a['net_pay'])) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="total">
                <td colspan="2">TOTAL</td>
                <td></td>
                <?php foreach (['regular_pay', 'allowances', 'retro', 'leave', 'overtime', 'holiday', 'late', 'undertime', 'absences', 'gross_pay', 'advances'] as $field): ?>
                    <td class="amount"><?= esc($money($totals[$field])) ?></td>
                <?php endforeach; ?>
                <td class="amount"><?= esc($money($totals['pagibig_employer'])) ?></td>
                <td class="amount"><?= esc($money($totals['pagibig_employee'])) ?></td>
                <td class="amount"><?= esc($money($totals['sss_employer'])) ?></td>
                <td class="amount"><?= esc($money($totals['sss_employee'])) ?></td>
                <td class="amount"><?= esc($money($totals['philhealth_employer'])) ?></td>
                <td class="amount"><?= esc($money($totals['philhealth_employee'])) ?></td>
                <?php foreach (['hdmf_loan', 'sss_loan', 'withholding_tax', 'total_deductions', 'net_pay'] as $field): ?>
                    <td class="amount"><?= esc($money($totals[$field])) ?></td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>
