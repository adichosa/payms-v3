<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payroll Payslips</title>
    <style>
        @page { size: letter portrait; margin: 0.16in; }
        * { box-sizing: border-box; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 4.8pt; line-height: 1; margin: 0; }
        .page { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .page > tbody > tr > td { padding: 0; vertical-align: top; }
        .page > tbody > tr + tr > td { padding-top: 30px; }
        .slip { border: 1px solid #222; padding: 0.045in 0.08in; }
        .heading { text-align: center; padding-bottom: 1px; margin-bottom: 1px; border-bottom: 1px solid #222; }
        .company { font-size: 6pt; font-weight: bold; text-transform: uppercase; }
        .title { font-size: 6pt; font-weight: bold; margin-top: 0; }
        .period { font-weight: bold; margin-top: 0; }
        .employee { padding: 1px 0; border-bottom: 1px solid #aaa; }
        .employee strong { text-transform: uppercase; }
        .summary { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .summary td { padding: 0.25px 2px; }
        .summary .section td { background: #eee; border-top: 1px solid #222; border-bottom: 1px solid #222; font-weight: bold; text-align: center; letter-spacing: .3px; }
        .summary .columns td { font-weight: bold; border-bottom: 1px solid #777; }
        .summary .label { width: 52%; padding-left: 8px; }
        .summary .hours { width: 19%; text-align: center; }
        .summary .amount { width: 29%; text-align: right; white-space: nowrap; }
        .summary .total td { border-top: 1px solid #555; font-weight: bold; }
        .summary .net td { border-top: 1px solid #222; border-bottom: 2px double #222; font-weight: bold; padding-top: 1px; padding-bottom: 1px; }
        .details { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 1px; font-size: 4.4pt; }
        .details td { border: 1px solid #888; padding: 0.15px 2px; }
        .details .section td { background: #eee; border-color: #222; text-align: center; font-weight: bold; }
        .details .head td { font-weight: bold; }
        .details .right { text-align: right; }
        .details .center { text-align: center; }
        .signature { margin-top: 1px; }
        .signature-line { display: inline-block; width: 32%; border-bottom: 1px solid #222; height: 5px; }
        .spacer { display: inline-block; width: 4%; }
    </style>
</head>
<body>
<?php
$money = static function ($value): string {
    $value = (float) $value;
    return $value < 0 ? '(' . number_format(abs($value), 2) . ')' : ($value == 0.0 ? '-' : number_format($value, 2));
};
$pages = array_chunk($payslips, ! empty($four_per_page) ? 2 : 1);
?>
<?php foreach ($pages as $pageIndex => $page): ?>
    <table class="page" style="<?= $pageIndex < count($pages) - 1 ? 'page-break-after: always;' : '' ?>"><tbody>
    <?php foreach ($page as $payslip): $amounts = $payslip['amounts']; ?>
        <tr><td>
            <div class="slip">
                <div class="heading">
                    <div class="company"><?= esc($payslip['company_name']) ?></div>
                    <div class="title"><?= ! empty($payslip['is_thirteenth_month']) ? '13TH MONTH PAYSLIP' : 'PAYSLIP' ?></div>
                    <div class="period"><?= ! empty($payslip['is_thirteenth_month']) ? 'FOR CALENDAR YEAR' : 'FOR THE PERIOD' ?>&nbsp; <?= esc($payslip['period']) ?></div>
                </div>
                <div class="employee">Employee: <strong><?= esc($payslip['employee_name']) ?></strong></div>

                <table class="summary">
                    <tr class="section"><td colspan="3">EARNINGS</td></tr>
                    <tr class="columns"><td class="label">Earning Type</td><td class="hours">No. of Hours</td><td class="amount">Amount</td></tr>
                    <tr><td class="label">Basic Pay</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
                    <tr><td class="label">Hazard Pay Frontliner</td><td class="hours">-</td><td class="amount">-</td></tr>
                    <tr><td class="label">Legal Holiday</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['holiday'])) ?></td></tr>
                    <tr><td class="label">Technical Allowance</td><td class="hours">-</td><td class="amount">-</td></tr>
                    <tr><td class="label">Other Allowance</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['allowances'])) ?></td></tr>
                    <tr><td class="label">Retro</td><td class="hours">-</td><td class="amount">-</td></tr>
                    <tr class="total"><td colspan="2">Total Earnings</td><td class="amount"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
                    <tr class="section"><td colspan="3">DEDUCTIONS</td></tr>
                    <tr class="columns"><td class="label">Deduction Type</td><td class="hours">No. of Hours</td><td class="amount">Amount</td></tr>
                    <tr><td class="label">Pag-ibig Prem</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['pagibig'])) ?></td></tr>
                    <tr><td class="label">PhilHlth Prem</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['philhealth'])) ?></td></tr>
                    <tr><td class="label">SSS Prem</td><td class="hours">-</td><td class="amount"><?= esc($money($amounts['sss'])) ?></td></tr>
                    <tr class="total"><td colspan="2">Other Deductions (Loans, Advances, Tax)</td><td class="amount"><?= esc($money($amounts['advances'] + $amounts['pagibig_loan'] + $amounts['sss_loan'] + $amounts['withholding_tax'])) ?></td></tr>
                    <tr class="net"><td colspan="2">NET PAY</td><td class="amount"><?= esc($money($amounts['net_pay'])) ?></td></tr>
                </table>

                <table class="details">
                    <tr class="section"><td colspan="4">EARNING DETAILS</td></tr>
                    <tr class="head"><td>Earning Desc</td><td class="center">No. of Hours</td><td class="right">Hrly Rate</td><td class="right">Amount</td></tr>
                    <tr><td>Basic Pay</td><td class="center">-</td><td class="right">-</td><td class="right"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
                    <tr><td>Other Allowance</td><td class="center">-</td><td class="right">-</td><td class="right"><?= esc($money($amounts['allowances'])) ?></td></tr>
                    <tr class="head"><td colspan="3" class="right">Total Earnings</td><td class="right"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
                    <tr class="section"><td colspan="4">RETRO EARNINGS</td></tr>
                    <tr class="head"><td>Date</td><td>No. of Hrs</td><td>Remarks / Retro</td><td class="right">Amount</td></tr>
                    <tr><td colspan="3">&nbsp;</td><td class="right">-</td></tr>
                    <tr class="head"><td colspan="3" class="right">Total Retro</td><td class="right">-</td></tr>
                    <tr class="section"><td colspan="4">OVERTIME DETAILS</td></tr>
                    <tr class="head"><td>OT Date / Desc</td><td class="center">No. of Hrs</td><td class="center">Hrly Rate / OT Rate</td><td class="right">Amount</td></tr>
                    <tr><td colspan="3">&nbsp;</td><td class="right"><?= esc($money($amounts['overtime'])) ?></td></tr>
                    <tr class="section"><td colspan="4">LEAVE DETAILS</td></tr>
                    <tr class="head"><td>Leave Type</td><td>Date Availed</td><td>Availed this Period</td><td>Balance</td></tr>
                    <tr><td>VL / SL</td><td>-</td><td>-</td><td>-</td></tr>
                    <tr class="head"><td colspan="4">Leave Balance: Days / Availed This Period / Total Availed / Balance</td></tr>
                    <tr class="section"><td colspan="4">ALUL DETAILS</td></tr>
                    <tr class="head"><td>Date</td><td>Description</td><td class="center">No. of Hours</td><td class="right">Amount</td></tr>
                    <tr><td>-</td><td>Late / Undertime / Absences</td><td class="center">-</td><td class="right"><?= esc($money($amounts['late'] + $amounts['undertime'] + $amounts['absences'])) ?></td></tr>
                    <tr class="head"><td colspan="3" class="right">Total ALUL</td><td class="right"><?= esc($money($amounts['late'] + $amounts['undertime'] + $amounts['absences'])) ?></td></tr>
                    <tr class="section"><td colspan="4">LOAN DETAILS &amp; REMITTANCE</td></tr>
                    <tr class="head"><td>Loan Particulars</td><td>Loan Amt</td><td>Amortization / Payments</td><td class="right">Balance</td></tr>
                    <tr><td>Pag-ibig / SSS</td><td>-</td><td><?= esc($money($amounts['pagibig_loan'] + $amounts['sss_loan'])) ?> / -</td><td class="right">-</td></tr>
                    <tr class="head"><td>Remittance</td><td>Government Table</td><td colspan="2">Employee Contribution</td></tr>
                    <tr><td>Pag-ibig / PhilHealth / SSS</td><td>-</td><td colspan="2"><?= esc($money($amounts['pagibig'])) ?> / <?= esc($money($amounts['philhealth'])) ?> / <?= esc($money($amounts['sss'])) ?></td></tr>
                </table>

                <div class="signature">Received by: <span class="signature-line"></span><span class="spacer"></span>Date: <span class="signature-line"></span></div>
            </div>
        </td></tr>
    <?php endforeach; ?>
    </tbody></table>
<?php endforeach; ?>
</body>
</html>
