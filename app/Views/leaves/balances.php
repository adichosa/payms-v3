<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <p class="text-muted mb-0">Allowable and used days for <?= esc($leave_balance_year) ?>. Only approved leave is counted.</p>
    </div>
    <a href="<?= base_url('leaves') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Leaves
    </a>
</div>

<form method="get" action="<?= base_url('leaves/balances') ?>" class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <label for="leave-balance-search" class="form-label">Search employees</label>
        <div class="input-group">
            <input type="search" class="form-control" id="leave-balance-search" name="search"
                   value="<?= esc($leave_balance_search) ?>" placeholder="Name, employee number<?= isSuperAdmin() ? ' or company' : '' ?>">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            <?php if ($leave_balance_search !== ''): ?>
                <a class="btn btn-outline-secondary" href="<?= base_url('leaves/balances') ?>">Clear</a>
            <?php endif; ?>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <?php if (isSuperAdmin()): ?><th rowspan="2">Company</th><?php endif; ?>
                        <th rowspan="2">Employee</th>
                        <th colspan="3" class="text-center">Sick Leave</th>
                        <th colspan="3" class="text-center">Vacation Leave</th>
                    </tr>
                    <tr>
                        <th>Allowable</th><th>Used</th><th>Remaining</th>
                        <th>Allowable</th><th>Used</th><th>Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($leave_balances === []): ?>
                        <tr><td colspan="<?= isSuperAdmin() ? 8 : 7 ?>" class="text-center text-muted py-4">No employees found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($leave_balances as $balance): ?>
                            <tr>
                                <?php if (isSuperAdmin()): ?><td><?= esc($balance['company_code'] ?? '') ?></td><?php endif; ?>
                                <td><?= esc($balance['last_name'] . ', ' . $balance['first_name'] . ' ' . ($balance['middle_name'] ?? '')) ?></td>
                                <td><?= number_format($balance['sick_leave_allowable'], 2) ?></td>
                                <td><?= number_format($balance['sick_leave_used'], 2) ?></td>
                                <td class="fw-semibold"><?= number_format($balance['sick_leave_remaining'], 2) ?></td>
                                <td><?= number_format($balance['vacation_leave_allowable'], 2) ?></td>
                                <td><?= number_format($balance['vacation_leave_used'], 2) ?></td>
                                <td class="fw-semibold"><?= number_format($balance['vacation_leave_remaining'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($pager->getPageCount('leave_balances') > 1): ?>
    <div class="d-flex justify-content-center mt-3">
        <?= $pager->only(['search'])->links('leave_balances') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
