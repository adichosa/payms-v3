<?php
$money = static function ($value): string {
    $value = (float) $value;
    return $value < 0
        ? '(' . number_format(abs($value), 2) . ')'
        : ($value == 0.0 ? '-' : number_format($value, 2));
};
$amounts = $payslip['amounts'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payslip - <?= esc($payslip['employee_name']) ?></title>
    <style>
        @page { margin: 12mm; }
        * { box-sizing: border-box; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 9pt; }
        .slip { border: 1px solid #222; padding: 8mm; }
        .heading { text-align: center; border-bottom: 1px solid #222; padding-bottom: 5px; margin-bottom: 7px; }
        .company { font-size: 12pt; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase; }
        .title { margin-top: 3px; font-size: 11pt; font-weight: bold; letter-spacing: 2px; }
        .period { margin-top: 6px; font-weight: bold; }
        .received { border-bottom: 1px solid #222; padding: 5px 0; margin-bottom: 7px; }
        .received strong { float: right; }
        .employee { padding: 4px 0; border-bottom: 1px solid #aaa; }
        .employee strong { float: right; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 2px; }
        .section td { padding-top: 7px; font-weight: bold; }
        .label { padding-left: 12px; }
        .amount { width: 30%; text-align: right; white-space: nowrap; }
        .total td { border-top: 1px solid #222; font-weight: bold; padding-top: 5px; }
        .net td { border-top: 1px solid #222; border-bottom: 3px double #222; font-weight: bold; padding: 6px 2px; }
        .signature { margin-top: 18px; }
        .line { display: inline-block; width: 52%; border-bottom: 1px solid #222; height: 12px; }
        .date-line { display: inline-block; width: 45%; border-bottom: 1px solid #222; height: 12px; }
    </style>
</head>
<body>
<div class="slip">
    <div class="heading">
        <div class="company"><?= esc($payslip['company_name']) ?></div>
        <div class="title">PAYSLIP</div>
        <div class="period">FOR THE PERIOD&nbsp;&nbsp; <?= esc($payslip['period']) ?></div>
    </div>

    <div class="received">Received the amount of <strong><?= esc($money($amounts['net_pay'])) ?></strong></div>
    <div class="employee">Name of Employee: <strong><?= esc($payslip['employee_name']) ?></strong></div>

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

    <div class="signature">Received by: <span class="line"></span></div>
    <div class="signature">Date: <span class="date-line"></span></div>
</div>
</body>
</html>
