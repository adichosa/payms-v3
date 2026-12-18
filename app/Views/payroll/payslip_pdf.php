<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payroll Payslips</title>
    <style>
        @page { size: <?= ! empty($four_per_page) ? 'letter portrait' : '4.25in 4.5in' ?>; margin: 0.10in; }
        * { box-sizing: border-box; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 5pt; line-height: 1.05; margin: 0; }
        .slip { border: 1px solid #222; padding: 0.05in; }
        .sheet { width: 100%; table-layout: fixed; border-collapse: collapse; }
        .slot { width: <?= ! empty($four_per_page) ? '50%' : '100%' ?>; padding: 0.04in; vertical-align: top; }
        .heading { text-align: center; border-bottom: 1px solid #222; padding-bottom: 3px; margin-bottom: 4px; }
        .company { font-size: 6pt; font-weight: bold; letter-spacing: 0.3px; text-transform: uppercase; }
        .title { margin-top: 1px; font-size: 6pt; font-weight: bold; letter-spacing: 0.5px; }
        .period { margin-top: 1px; font-weight: bold; }
        .received { border-bottom: 1px solid #222; padding: 1px 0; margin-bottom: 1px; }
        .received strong { float: right; }
        .employee { padding: 1px 0; border-bottom: 1px solid #aaa; }
        .employee strong { float: right; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 0.5px; }
        .section td { padding-top: 1px; font-weight: bold; }
        .label { padding-left: 8px; }
        .amount { width: 30%; text-align: right; white-space: nowrap; }
        .total td { border-top: 1px solid #222; font-weight: bold; padding-top: 1px; }
        .net td { border-top: 1px solid #222; border-bottom: 3px double #222; font-weight: bold; padding: 1px; }
        .signature { margin-top: 3px; }
        .line { display: inline-block; width: 55%; border-bottom: 1px solid #222; height: 5px; }
        .date-line { display: inline-block; width: 45%; border-bottom: 1px solid #222; height: 5px; }
    </style>
</head>
<body>
<?php $pages = ! empty($four_per_page) ? array_chunk($payslips, 6) : array_map(static fn ($slip) => [$slip], $payslips); ?>
<?php foreach ($pages as $pageIndex => $page): ?>
    <table class="sheet" style="<?= $pageIndex < count($pages) - 1 ? 'page-break-after: always;' : '' ?>"><tbody>
    <?php foreach (array_chunk($page, 2) as $row): ?><tr>
        <?php foreach ($row as $payslip): ?><td class="slot">
    <?php
    $money = static function ($value): string {
        $value = (float) $value;
        return $value < 0
            ? '(' . number_format(abs($value), 2) . ')'
            : ($value == 0.0 ? '-' : number_format($value, 2));
    };
    $amounts = $payslip['amounts'];
    ?>
    <div class="slip">
        <div class="heading">
            <div class="company"><?= esc($payslip['company_name']) ?></div>
            <div class="title"><?= ! empty($payslip['is_thirteenth_month']) ? '13TH MONTH PAYSLIP' : 'PAYSLIP' ?></div>
            <div class="period">
                <?= ! empty($payslip['is_thirteenth_month']) ? 'FOR CALENDAR YEAR' : 'FOR THE PERIOD' ?>&nbsp;&nbsp;
                <?= esc($payslip['period']) ?>
            </div>
        </div>

        <div class="received">Received the amount of <strong><?= esc($money($amounts['net_pay'])) ?></strong></div>
        <div class="employee">Name of Employee: <strong><?= esc($payslip['employee_name']) ?></strong></div>

        <?php if (! empty($payslip['is_thirteenth_month'])): ?>
            <table>
                <tr><td>Basic Salary Earned in Year</td><td class="amount"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
                <tr class="total"><td>13th Month Pay</td><td class="amount"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
                <tr class="section"><td colspan="2">Less: Deductions</td></tr>
                <tr><td class="label">Pag-ibig Loan</td><td class="amount"><?= esc($money($amounts['pagibig_loan'])) ?></td></tr>
                <tr><td class="label">SSS Loan</td><td class="amount"><?= esc($money($amounts['sss_loan'])) ?></td></tr>
                <tr><td class="label">Withholding Tax</td><td class="amount"><?= esc($money($amounts['withholding_tax'])) ?></td></tr>
                <tr class="total"><td>Total Deductions</td><td class="amount"><?= esc($money($amounts['total_deductions'])) ?></td></tr>
                <tr class="net"><td>Net Take Home Pay</td><td class="amount"><?= esc($money($amounts['net_pay'])) ?></td></tr>
            </table>
        <?php else: ?>
            <table>
            <tr><td>Salary Rate</td><td class="amount"><?= esc($money($amounts['salary_rate'])) ?></td></tr>
            <tr><td>Regular Pay</td><td class="amount"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
            <tr class="section"><td colspan="2">Add / (Less)</td></tr>
            <tr><td class="label">Allowances</td><td class="amount"><?= esc($money($amounts['allowances'])) ?></td></tr>
            <tr><td class="label">SL / VL</td><td class="amount"><?= esc($money($amounts['leave'])) ?></td></tr>
            <tr><td class="label">Overtime</td><td class="amount"><?= esc($money($amounts['overtime'])) ?></td></tr>
            <tr><td class="label">Holiday Pay</td><td class="amount"><?= esc($money($amounts['holiday'])) ?></td></tr>
            <tr><td class="label">Late</td><td class="amount"><?= esc($money(-$amounts['late'])) ?></td></tr>
            <tr><td class="label">Undertime</td><td class="amount"><?= esc($money(-$amounts['undertime'])) ?></td></tr>
            <tr><td class="label">Absences</td><td class="amount"><?= esc($money(-$amounts['absences'])) ?></td></tr>
            <tr class="total"><td>Total</td><td class="amount"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
            <tr class="section"><td colspan="2">Less: Deductions</td></tr>
            <tr><td class="label">Advances</td><td class="amount"><?= esc($money($amounts['advances'])) ?></td></tr>
            <tr><td class="label">SSS</td><td class="amount"><?= esc($money($amounts['sss'])) ?></td></tr>
            <tr><td class="label">PhilHealth</td><td class="amount"><?= esc($money($amounts['philhealth'])) ?></td></tr>
            <tr><td class="label">Pag-ibig</td><td class="amount"><?= esc($money($amounts['pagibig'])) ?></td></tr>
            <tr><td class="label">Pag-ibig Loan</td><td class="amount"><?= esc($money($amounts['pagibig_loan'])) ?></td></tr>
            <tr><td class="label">SSS Loan</td><td class="amount"><?= esc($money($amounts['sss_loan'])) ?></td></tr>
            <tr><td class="label">Withholding Tax</td><td class="amount"><?= esc($money($amounts['withholding_tax'])) ?></td></tr>
            <tr class="total"><td>Total Deductions</td><td class="amount"><?= esc($money($amounts['total_deductions'])) ?></td></tr>
            <tr class="net"><td>Net Take Home Pay</td><td class="amount"><?= esc($money($amounts['net_pay'])) ?></td></tr>
            </table>
        <?php endif; ?>
        

        <div class="signature">Received by: <span class="line"></span></div>
        <div class="signature">Date: <span class="date-line"></span></div>
    </div>
        </td><?php endforeach; ?>
        <?php if (! empty($four_per_page) && count($row) === 1): ?><td class="slot"></td><?php endif; ?>
    </tr><?php endforeach; ?>
    </tbody></table>
<?php endforeach; ?>
</body>
</html>
