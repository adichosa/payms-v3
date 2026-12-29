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
    <h1>OVERTIME REQUEST</h1>
    <div class="subtitle">Request No. <?= esc((string) ($ot['id'] ?? '')) ?> · Status: <?= esc(ucwords((string) ($ot['status'] ?? 'Pending'))) ?></div>

    <table class="meta">
        <tr><td><strong>Document No:</strong> <?= esc((string) ($ot['doc_no'] ?? '')) ?></td><td><strong>Revision No:</strong> <?= esc((string) ($ot['rev_no'] ?? '')) ?></td></tr>
        <tr><td><strong>Effectivity Date:</strong> <?= ! empty($ot['effectivity_date']) ? esc(date('M j, Y', strtotime($ot['effectivity_date']))) : '' ?></td><td><strong>Date Requested:</strong> <?= ! empty($ot['date_requested']) ? esc(date('M j, Y', strtotime($ot['date_requested']))) : '' ?></td></tr>
    </table>

    <div class="section">Employee and OT Details</div>
    <table class="data">
        <tr><th>Employee</th><td><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></td></tr>
        <tr><th>Employee No.</th><td><?= esc((string) ($employee['employee_no'] ?? '')) ?></td></tr>
        <tr><th>Date of OT</th><td><?= ! empty($ot['date_of_ot']) ? esc(date('M j, Y', strtotime($ot['date_of_ot']))) : '' ?></td></tr>
        <tr><th>Time</th><td><?= ! empty($ot['start_time']) ? esc(date('g:i A', strtotime($ot['start_time']))) : '' ?> – <?= ! empty($ot['end_time']) ? esc(date('g:i A', strtotime($ot['end_time']))) : '' ?></td></tr>
        <tr><th>Reason for OT</th><td><?= nl2br(esc((string) ($ot['reason_for_ot'] ?? ''))) ?></td></tr>
        <tr><th>Work to be Completed</th><td><?= nl2br(esc((string) ($ot['desc_of_work_to_be_completed'] ?? ''))) ?></td></tr>
        <tr><th>Impact if Not Approved</th><td><?= nl2br(esc((string) ($ot['impact_of_non_approval'] ?? ''))) ?></td></tr>
    </table>

    <table class="signatures">
        <tr>
            <td><div class="line"><?= esc(trim(($requested_by['first_name'] ?? '') . ' ' . ($requested_by['last_name'] ?? ''))) ?><br><span class="muted">Requested by</span></div></td>
            <td><div class="line"><?= esc(trim(($reviewed_by['first_name'] ?? '') . ' ' . ($reviewed_by['last_name'] ?? ''))) ?><br><span class="muted">Reviewed by</span></div></td>
            <td><div class="line"><?= esc(trim(($approved_by['first_name'] ?? '') . ' ' . ($approved_by['last_name'] ?? ''))) ?><br><span class="muted">Approved by</span></div></td>
        </tr>
        <tr>
            <td class="muted"><?= ! empty($ot['date_requested']) ? esc(date('M j, Y', strtotime($ot['date_requested']))) : '' ?></td>
            <td class="muted"><?= ! empty($ot['date_reviewed']) ? esc(date('M j, Y', strtotime($ot['date_reviewed']))) : '' ?></td>
            <td class="muted"><?= ! empty($ot['date_approved']) ? esc(date('M j, Y', strtotime($ot['date_approved']))) : '' ?></td>
        </tr>
    </table>
</body>
</html>
