<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 22mm 16mm 18mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 10px; }
        .letterhead { width: 100%; text-align: center; margin-bottom: 9px; }
        .logo { width: 145px; height: auto; }
        .brand-fallback { font-size: 15px; font-weight: bold; }
        .gold-rule { height: 4px; background: #f2c400; border-bottom: 1px solid #444; margin-bottom: 17px; }
        h1 { text-align: center; font-size: 17px; margin: 0 0 12px; }
        .employee { text-align: center; margin-bottom: 18px; line-height: 1.5; }
        .section { margin-top: 18px; page-break-inside: avoid; }
        h2 { font-size: 12px; margin: 0 0 7px; padding-bottom: 5px; border-bottom: 1px solid #777; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .summary td { padding: 4px 6px; border: 1px solid #aaa; }
        .summary .label { background: #f1f1f1; font-weight: bold; width: 20%; }
        table.transactions { width: 100%; border-collapse: collapse; }
        .transactions th, .transactions td { border: 1px solid #888; padding: 5px 6px; }
        .transactions th { background: #ececec; text-align: left; }
        .right { text-align: right; }
        .muted { color: #666; font-size: 9px; }
        .no-rows { color: #666; text-align: center; }
        .signature-block { width: 48%; margin-top: 48px; page-break-inside: avoid; }
        .signature-line { height: 24px; border-bottom: 1px solid #333; }
        .signature-label { margin-top: 5px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <div class="letterhead">
        <?php if (! empty($jvc_logo)): ?><img class="logo" src="<?= esc($jvc_logo) ?>" alt="JVC Tough Core"><?php else: ?><div class="brand-fallback">JVC TOUGH CORE</div><?php endif; ?>
    </div>
    <div class="gold-rule"></div>
    <h1>EMPLOYEE LOAN LEDGER</h1>
    <div class="employee">
        <strong><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></strong><br>
        Employee No. <?= esc((string) ($employee['employee_no'] ?? '')) ?>
        · <?= esc($company['company_name'] ?? '') ?><br>
        <span class="muted">Generated <?= esc(date('F j, Y')) ?></span>
    </div>

    <?php foreach ($loan_ledgers as $ledger): ?>
        <div class="section">
            <h2><?= esc($ledger['agency'] . ' ' . $ledger['label']) ?></h2>
            <table class="summary">
                <tr>
                    <td class="label"><?= $ledger['is_ca'] ? 'Approved Advances' : 'Opening Balance' ?></td>
                    <td class="right"><?= esc(number_format((float) $ledger['opening'], 2)) ?></td>
                    <td class="label">Payments</td>
                    <td class="right"><?= esc(number_format((float) $ledger['paid'], 2)) ?></td>
                    <td class="label">Remaining</td>
                    <td class="right"><strong><?= esc(number_format((float) $ledger['remaining'], 2)) ?></strong></td>
                </tr>
                <?php if (! $ledger['is_ca'] && ! empty($ledger['balance_date'])): ?>
                    <tr><td class="label">Balance Date</td><td colspan="5"><?= esc((string) $ledger['balance_date']) ?></td></tr>
                <?php endif; ?>
            </table>
            <table class="transactions">
                <thead><tr><th>Date</th><th>Transaction</th><th>Details / Payroll Period</th><th class="right">Amount</th><th class="right">Running Balance</th></tr></thead>
                <tbody>
                    <?php foreach ($ledger['transactions'] as $transaction): ?>
                        <tr>
                            <td><?= esc((string) ($transaction['date'] ?? '')) ?></td>
                            <td><?= esc((string) ($transaction['type'] ?? 'Payroll Payment')) ?></td>
                            <td><?= esc((string) ($transaction['details'] ?? '')) ?></td>
                            <td class="right"><?= (float) $transaction['amount'] < 0 ? '−' : '+' ?><?= esc(number_format(abs((float) $transaction['amount']), 2)) ?></td>
                            <td class="right"><?= esc(number_format((float) ($transaction['balance'] ?? 0), 2)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($ledger['transactions'] === []): ?><tr><td colspan="5" class="no-rows">No transactions recorded for this loan type.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endforeach; ?>

    <div class="signature-block">
        <div class="signature-line"></div>
        <div class="signature-label">Prepared By</div>
    </div>
</body>
</html>
