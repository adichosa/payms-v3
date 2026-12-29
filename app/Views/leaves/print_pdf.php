<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 24mm 18mm 20mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #222; font-size: 11px; }
        h1 { margin: 0; font-size: 18px; text-align: center; }
        .letterhead { width: 100%; text-align: center; margin-bottom: 10px; }
        .logo { width: 150px; height: auto; }
        .brand-fallback { font-size: 15px; font-weight: bold; }
        .gold-rule { height: 4px; background: #f2c400; border-bottom: 1px solid #444; margin-bottom: 20px; }
        .subtitle { text-align: center; color: #555; margin: 5px 0 22px; }
        .meta { width: 100%; margin-bottom: 18px; }
        .meta td { padding: 3px 0; }
        table.data { width: 100%; border-collapse: collapse; }
        .data th, .data td { border: 1px solid #777; padding: 8px; vertical-align: top; }
        .data th { width: 28%; background: #f0f0f0; text-align: left; }
        .section { margin: 18px 0 8px; font-weight: bold; }
        .signatures { width: 100%; margin-top: 54px; }
        .signatures td { width: 33.33%; padding: 26px 8px 0; text-align: center; vertical-align: bottom; }
        .line { border-top: 1px solid #333; padding-top: 5px; }
        .muted { color: #666; font-size: 9px; }
    </style>
</head>
<body>
    <div class="letterhead">
        <?php if (! empty($jvc_logo)): ?><img class="logo" src="<?= esc($jvc_logo) ?>" alt="JVC Tough Core"><?php else: ?><div class="brand-fallback">JVC TOUGH CORE</div><?php endif; ?>
    </div>
    <div class="gold-rule"></div>
    <h1>LEAVE REQUEST</h1>
    <div class="subtitle">Request No. <?= esc((string) ($leave['id'] ?? '')) ?> · Status: <?= esc(ucwords((string) ($leave['leave_status'] ?? 'Pending'))) ?></div>

    <table class="meta">
        <tr><td><strong>Document No:</strong> <?= esc((string) ($leave['doc_no'] ?? '')) ?></td><td><strong>Revision No:</strong> <?= esc((string) ($leave['rev_no'] ?? '')) ?></td></tr>
        <tr><td><strong>Effectivity Date:</strong> <?= ! empty($leave['effectivity_date']) ? esc(date('M j, Y', strtotime($leave['effectivity_date']))) : '' ?></td><td><strong>Filed Date:</strong> <?= ! empty($leave['date']) ? esc(date('M j, Y', strtotime($leave['date']))) : '' ?></td></tr>
    </table>

    <?php $leaveTypes = ['sl' => 'Sick Leave', 'vl' => 'Vacation Leave', 'pl' => 'Personal Leave', 'mpl' => 'Maternity/Paternity Leave', 'bl' => 'Bereavement Leave', 'ol' => 'Other']; ?>
    <div class="section">Employee and Leave Details</div>
    <table class="data">
        <tr><th>Employee</th><td><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></td></tr>
        <tr><th>Employee No.</th><td><?= esc((string) ($employee['employee_no'] ?? '')) ?></td></tr>
        <tr><th>Leave Type</th><td><?= esc($leaveTypes[$leave['leave_type'] ?? ''] ?? strtoupper((string) ($leave['leave_type'] ?? ''))) ?></td></tr>
        <tr><th>Start</th><td><?= ! empty($leave['start_date']) ? esc(date('M j, Y g:i A', strtotime($leave['start_date']))) : '' ?></td></tr>
        <tr><th>End</th><td><?= ! empty($leave['end_date']) ? esc(date('M j, Y g:i A', strtotime($leave['end_date']))) : '' ?></td></tr>
        <tr><th>Leave Days</th><td><?= esc(number_format((float) ($leave['ndays'] ?? 0), 2)) ?></td></tr>
        <tr><th>Reason</th><td><?= nl2br(esc((string) ($leave['reason'] ?? ''))) ?></td></tr>
        <?php if (! empty($leave['comments'])): ?><tr><th>Comments</th><td><?= nl2br(esc((string) $leave['comments'])) ?></td></tr><?php endif; ?>
    </table>

    <table class="signatures">
        <tr>
            <td><div class="line"><?= esc(trim(($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? ''))) ?><br><span class="muted">Requested by</span></div></td>
            <td><div class="line"><?= esc(trim(($supervisor['first_name'] ?? '') . ' ' . ($supervisor['last_name'] ?? ''))) ?><br><span class="muted">Supervisor</span></div></td>
            <td><div class="line"><?= esc(trim(($hro['first_name'] ?? '') . ' ' . ($hro['last_name'] ?? ''))) ?><br><span class="muted">HR Officer</span></div></td>
        </tr>
    </table>
</body>
</html>
