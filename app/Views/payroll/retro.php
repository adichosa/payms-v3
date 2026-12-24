<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>

<div class="card card-primary card-outline mb-4">
    <div class="card-header"><h2 class="card-title">Add Manual Retro Earning</h2></div>
    <div class="card-body">
        <p class="text-muted">Create a draft adjustment for an open weekly or bi-monthly payroll, then approve it to include it in that payroll.</p>
        <?= form_open(base_url('payroll/retro/save')) ?>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="retro_employee">Employee</label>
                <select class="form-select" id="retro_employee" name="employee_id" required>
                    <option value="">Select employee</option>
                    <?php foreach ($employees as $employee): ?>
                        <option value="<?= (int) $employee['id'] ?>"><?= esc($employee['last_name'] . ', ' . $employee['first_name'] . ' ' . ($employee['middle_name'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="retro_payroll">Payroll period</label>
                <select class="form-select" id="retro_payroll" name="payroll_id" required>
                    <option value="">Select open payroll period</option>
                    <?php foreach ($payrolls as $payroll): ?>
                        <option value="<?= (int) $payroll['id'] ?>"><?= esc(ucwords(str_replace('-', ' ', $payroll['payroll_type'])) . ': ' . $payroll['from'] . ' – ' . $payroll['to']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($payrolls === []): ?><div class="form-text">Create a Draft weekly or bi-monthly payroll period first.</div><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="affected_from">Affected from</label>
                <input class="form-control" type="date" id="affected_from" name="affected_from" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="affected_to">Affected to</label>
                <input class="form-control" type="date" id="affected_to" name="affected_to" required>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="retro_amount">Manual amount</label>
                <input class="form-control" type="number" id="retro_amount" name="amount" min="0.01" step="0.01" required>
            </div>
            <div class="col-md-9">
                <label class="form-label" for="retro_reason">Reason</label>
                <input class="form-control" type="text" id="retro_reason" name="reason" maxlength="255" required placeholder="For example, salary rate correction">
            </div>
        </div>
        <button class="btn btn-primary mt-3 <?= GotAccess('Payroll', 1) ?>" type="submit" <?= $payrolls === [] || $employees === [] ? 'disabled' : '' ?>>Save Draft</button>
        <?= form_close() ?>
    </div>
</div>

<div class="card card-primary card-outline">
    <div class="card-header"><h2 class="card-title">Retro Adjustment History</h2></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead><tr><th>Employee</th><th>Payroll Period</th><th>Affected Period</th><th>Reason</th><th class="text-end">Amount</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($adjustments as $adjustment): ?>
                <tr>
                    <td><?= esc($adjustment['last_name'] . ', ' . $adjustment['first_name']) ?></td>
                    <td><?= esc($adjustment['payroll_from'] . ' – ' . $adjustment['payroll_to']) ?></td>
                    <td><?= esc($adjustment['affected_from'] . ' – ' . $adjustment['affected_to']) ?></td>
                    <td><?= esc($adjustment['reason']) ?></td>
                    <td class="text-end"><?= esc(toMoney($adjustment['amount'])) ?></td>
                    <td><span class="badge text-bg-<?= $adjustment['status'] === 'Paid' ? 'success' : ($adjustment['status'] === 'Approved' ? 'primary' : 'secondary') ?>"><?= esc($adjustment['status']) ?></span></td>
                    <td class="text-nowrap">
                        <?php if ($adjustment['status'] === 'Draft' && $adjustment['payroll_status'] === 'Draft'): ?>
                            <?= form_open(base_url('payroll/retro/' . (int) $adjustment['id'] . '/approve'), ['class' => 'd-inline']) ?><?= csrf_field() ?>
                                <button class="btn btn-sm btn-success" type="submit">Approve</button>
                            <?= form_close() ?>
                        <?php endif; ?>
                        <?php if (in_array($adjustment['status'], ['Draft', 'Approved'], true) && $adjustment['payroll_status'] === 'Draft'): ?>
                            <?= form_open(base_url('payroll/retro/' . (int) $adjustment['id'] . '/delete'), ['class' => 'd-inline', 'onsubmit' => "return confirm('Remove this retro adjustment?')"]) ?><?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                            <?= form_close() ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($adjustments === []): ?><tr><td colspan="7" class="text-center text-muted">No retro adjustments have been entered.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
