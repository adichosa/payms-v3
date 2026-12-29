<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payroll Payslips</title>
    <style>
        @page { size: <?= ! empty($four_per_page) ? 'letter portrait' : '4.25in 5.5in' ?>; margin: 0.08in; }
        * { box-sizing: border-box; }
        body { color: #111; font-family: DejaVu Sans, sans-serif; font-size: 4.4pt; line-height: 1; margin: 0; }
        .page { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .page.four-up > tbody > tr { page-break-inside: avoid; break-inside: avoid; }
        .slot { width: 50%; padding: 0.045in 0.09in; vertical-align: top; page-break-inside: avoid; break-inside: avoid; }
        .page.single .slot { width: 100%; }
        .slip { border: 1px solid #222; padding: 0.04in 0.055in; page-break-inside: avoid; break-inside: avoid; }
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
        .summary .label { width: 70%; padding-left: 8px; }
        .summary .amount { width: 30%; text-align: right; white-space: nowrap; }
        .summary .total td { border-top: 1px solid #555; font-weight: bold; }
        .summary .net td { background: #d1e7dd; border-top: 1px solid #222; border-bottom: 2px double #222; font-weight: bold; padding-top: 1px; padding-bottom: 1px; }
        .details { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 1px; font-size: 3.9pt; }
        .details td { border: 1px solid #888; padding: 0.1px 1px; }
        .details .section td { background: #eee; border-color: #222; text-align: center; font-weight: bold; }
        .details .head td { font-weight: bold; }
        .details .right { text-align: right; }
        .details .center { text-align: center; }
        .signature { width: 100%; table-layout: fixed; border-collapse: collapse; margin-top: 4px; }
        .signature td { padding: 0 0.06in; vertical-align: top; text-align: center; }
        .signature .received-field { width: 68%; }
        .signature .date-field { width: 32%; }
        .signature-space { height: 0.28in; border-bottom: 1px solid #222; margin-bottom: 2px; }
        .signature-caption { font-size: 4pt; }
    </style>
</head>
<body>
<?php
$money = static function ($value): string {
    $value = (float) $value;
    return $value < 0
        ? '₱ (' . number_format(abs($value), 2) . ')'
        : '₱ ' . ($value == 0.0 ? '-' : number_format($value, 2));
};
$pages = array_chunk($payslips, ! empty($four_per_page) ? 4 : 1);
?>
<?php foreach ($pages as $pageIndex => $page): ?>
    <table class="page <?= ! empty($four_per_page) ? 'four-up' : 'single' ?>" style="<?= $pageIndex < count($pages) - 1 ? 'page-break-after: always;' : '' ?>"><tbody>
    <?php foreach (array_chunk($page, ! empty($four_per_page) ? 2 : 1) as $row): ?><tr>
    <?php foreach ($row as $payslip): $amounts = $payslip['amounts']; $lateSummary = $payslip['details']['late_summary'] ?? ['weighted_minutes' => 0, 'grace_minutes' => 0, 'adjusted_minutes' => 0]; ?>
        <td class="slot">
            <div class="slip">
                <div class="heading">
                    <div class="company"><?= esc($payslip['company_name']) ?></div>
                    <div class="title"><?= ! empty($payslip['is_thirteenth_month']) ? '13TH MONTH PAYSLIP' : 'PAYSLIP' ?></div>
                    <div class="period"><?= ! empty($payslip['is_thirteenth_month']) ? 'FOR CALENDAR YEAR' : 'FOR THE PERIOD' ?>&nbsp; <?= esc($payslip['period']) ?></div>
                </div>
                <div class="employee">Employee: <strong><?= esc($payslip['employee_name']) ?></strong></div>

                <table class="summary">
                    <tr class="section"><td colspan="2">EARNINGS</td></tr>
                    <tr class="columns"><td class="label">Earning Type</td><td class="amount">Amount</td></tr>
                    <tr><td class="label">Salary Rate</td><td class="amount"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
                    <tr><td class="label">Holiday Pay</td><td class="amount"><?= esc($money($amounts['holiday'])) ?></td></tr>
                    <tr><td class="label">Allowance</td><td class="amount"><?= esc($money($amounts['allowances'])) ?></td></tr>
                    <tr><td class="label">Retro</td><td class="amount"><?= esc($money($amounts['retro'])) ?></td></tr>
                    <tr><td class="label">Absences</td><td class="amount"><?= esc($money(-abs((float) $amounts['absences']))) ?></td></tr>
                    <tr><td class="label">Lates</td><td class="amount"><?= esc($money(-abs((float) $amounts['late']))) ?></td></tr>
                    <tr><td class="label">Undertimes</td><td class="amount"><?= esc($money(-abs((float) $amounts['undertime']))) ?></td></tr>
                    <tr class="total"><td>Total Attendance Deductions</td><td class="amount"><?= esc($money(-abs((float) $amounts['absences']) - abs((float) $amounts['late']) - abs((float) $amounts['undertime']))) ?></td></tr>
                    <tr class="total"><td>Total Earnings</td><td class="amount"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
                    <tr class="section"><td colspan="2">DEDUCTIONS</td></tr>
                    <tr class="columns"><td class="label">Deduction Type</td><td class="amount">Amount</td></tr>
                    <tr><td class="label">Pag-ibig</td><td class="amount"><?= esc($money($amounts['pagibig'])) ?></td></tr>
                    <tr><td class="label">PhilHealth</td><td class="amount"><?= esc($money($amounts['philhealth'])) ?></td></tr>
                    <tr><td class="label">SSS</td><td class="amount"><?= esc($money($amounts['sss'])) ?></td></tr>
                    <tr><td class="label">Loans</td><td class="amount"><?= esc($money($amounts['pagibig_loan'] + $amounts['sss_loan'])) ?></td></tr>
                    <tr><td class="label">CA</td><td class="amount"><?= esc($money($amounts['advances'])) ?></td></tr>
                    <tr><td class="label">Withholding Tax</td><td class="amount"><?= esc($money($amounts['withholding_tax'])) ?></td></tr>
                    <tr class="net"><td>NET PAY</td><td class="amount"><?= esc($money($amounts['net_pay'])) ?></td></tr>
                </table>

                <table class="details">
                    <tr class="section"><td colspan="4">EARNING DETAILS</td></tr>
                    <tr class="head"><td colspan="3">Earning Desc</td><td class="right">Amount</td></tr>
                    <tr><td colspan="3">Salary Rate</td><td class="right"><?= esc($money($amounts['regular_pay'])) ?></td></tr>
                    <tr><td colspan="3">Allowance</td><td class="right"><?= esc($money($amounts['allowances'])) ?></td></tr>
                    <tr class="head"><td colspan="3" class="right">Total Earnings</td><td class="right"><?= esc($money($amounts['gross_pay'])) ?></td></tr>
                    <tr class="section"><td colspan="4">RETRO EARNINGS</td></tr>
                    <tr class="head"><td>Affected Period</td><td colspan="2">Reason</td><td class="right">Amount</td></tr>
                    <?php foreach ($payslip['retro_details'] as $retro): ?>
                        <tr><td><?= esc($retro['affected_from'] . ' – ' . $retro['affected_to']) ?></td><td colspan="2"><?= esc($retro['reason']) ?></td><td class="right"><?= esc($money($retro['amount'])) ?></td></tr>
                    <?php endforeach; ?>
                    <?php if ($payslip['retro_details'] === []): ?><tr><td colspan="3">-</td><td class="right"><?= esc($money(0)) ?></td></tr><?php endif; ?>
                    <tr class="head"><td colspan="3" class="right">Total Retro</td><td class="right"><?= esc($money($amounts['retro'])) ?></td></tr>
                    <tr class="section"><td colspan="4">OVERTIME DETAILS</td></tr>
                    <tr class="head"><td>OT Date / Desc</td><td class="center">OT No. of Hours</td><td class="center">OT Rate</td><td class="right">Amount</td></tr>
                    <?php foreach ($payslip['details']['overtime'] as $overtime): ?>
                        <tr><td><?= esc(date('M j, Y', strtotime($overtime['date'])) . ' / ' . $overtime['reason']) ?></td><td class="center"><?= esc(number_format($overtime['hours'], 2)) ?></td><td class="right"><?= esc($money($overtime['rate'])) ?></td><td class="right"><?= esc($money($overtime['amount'])) ?></td></tr>
                    <?php endforeach; ?>
                    <?php if ($payslip['details']['overtime'] === []): ?><tr><td colspan="3">-</td><td class="right"><?= esc($money($amounts['overtime'])) ?></td></tr><?php endif; ?>
                    <tr class="section"><td colspan="4">LEAVE DETAILS</td></tr>
                    <tr class="head"><td>Leave Type</td><td>Date Availed</td><td>No. of Days</td><td>Remaining</td></tr>
                    <?php foreach (['vl' => 'VL', 'sl' => 'SL'] as $leaveType => $leaveLabel): ?>
                        <?php if ($payslip['details']['leave'][$leaveType] === []): ?>
                            <tr><td><?= esc($leaveLabel) ?></td><td>-</td><td class="center">-</td><td class="right"><?= esc(number_format($payslip['details']['leave_remaining'][$leaveType], 2)) ?></td></tr>
                        <?php else: foreach ($payslip['details']['leave'][$leaveType] as $leave): ?>
                            <tr><td><?= esc($leaveLabel) ?></td><td><?= esc($leave['date']) ?></td><td class="center"><?= esc(number_format($leave['days'], 2)) ?></td><td class="right"><?= esc(number_format($payslip['details']['leave_remaining'][$leaveType], 2)) ?></td></tr>
                        <?php endforeach; endif; ?>
                    <?php endforeach; ?>
                    <tr class="section"><td colspan="4">ABSENCES/ LEAVES/ UNDERTIMES</td></tr>
                    <tr class="head"><td colspan="2">Description</td><td class="center">Total Hours</td><td class="right">Total Amount</td></tr>
                    <?php $alulTotals = []; foreach ($payslip['details']['alul'] as $alul) {
                        $description = $alul['description'];
                        $alulTotals[$description] ??= ['hours' => 0.0, 'amount' => 0.0];
                        $alulTotals[$description]['hours'] += (float) $alul['hours'];
                        $alulTotals[$description]['amount'] += (float) $alul['amount'];
                    } ?>
                    <?php foreach ($alulTotals as $description => $totals): ?>
                        <tr><td colspan="2"><?= esc($description) ?></td><td class="center"><?= esc(number_format($totals['hours'], 2)) ?></td><td class="right"><?= esc($money($totals['amount'])) ?></td></tr>
                    <?php endforeach; ?>
                    <?php if ($alulTotals === []): ?><tr><td colspan="3">-</td><td class="right">-</td></tr><?php endif; ?>
                    <tr class="head"><td colspan="3" class="right">Total Absences/ Leaves/ Undertimes</td><td class="right"><?= esc($money($amounts['late'] + $amounts['undertime'] + $amounts['absences'])) ?></td></tr>
                    <tr class="section"><td colspan="4">LOAN DETAILS</td></tr>
                    <tr class="head"><td>Loan Particulars</td><td>Balance at Start</td><td>Payment This Period</td><td class="right">Remaining Balance</td></tr>
                    <?php foreach ([
                        'hdmf_multi_purpose' => 'HDMF Multi-Purpose',
                        'hdmf_calamity' => 'HDMF Calamity',
                        'hdmf_safe' => 'HDMF Safe',
                        'sss_calamity' => 'SSS Calamity',
                        'sss_salary' => 'SSS Salary',
                        'sss_emergency' => 'SSS Emergency',
                    ] as $loanType => $loanLabel): $loan = $payslip['loan_balances']['categories'][$loanType] ?? ['opening' => 0, 'payment' => 0, 'balance' => 0]; ?>
                        <tr><td><?= esc($loanLabel) ?></td><td><?= esc($money($loan['opening'])) ?></td><td><?= esc($money($loan['payment'])) ?></td><td class="right"><?= esc($money($loan['balance'])) ?></td></tr>
                    <?php endforeach; ?>
                    <tr class="section"><td colspan="4">REMITTANCE</td></tr>
                    <tr class="head"><td colspan="3">Contribution</td><td class="right">Employee Amount</td></tr>
                    <tr><td colspan="3">SSS</td><td class="right"><?= esc($money($amounts['sss'])) ?></td></tr>
                    <tr><td colspan="3">Pag-ibig</td><td class="right"><?= esc($money($amounts['pagibig'])) ?></td></tr>
                    <tr><td colspan="3">PhilHealth</td><td class="right"><?= esc($money($amounts['philhealth'])) ?></td></tr>
                </table>

                <table class="signature">
                    <tr>
                        <td class="received-field"><div class="signature-space"></div><div class="signature-caption">Received By</div></td>
                        <td class="date-field"><div class="signature-space"></div><div class="signature-caption">Date</div></td>
                    </tr>
                </table>
            </div>
        </td>
    <?php endforeach; ?>
    <?php if (! empty($four_per_page) && count($row) === 1): ?><td class="slot"></td><?php endif; ?>
    </tr><?php endforeach; ?>
    </tbody></table>
<?php endforeach; ?>
</body>
</html>
