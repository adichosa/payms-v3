<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="card-title mb-1">Employee Rankings</h3>
            <div class="text-secondary small">Period snapshots based on closed performance evaluations.</div>
        </div>
        <a href="<?= base_url('performance_eval/') ?>" class="btn btn-outline-secondary">Back to Evaluations</a>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if ($can_create): ?>
            <form action="<?= base_url('performance_eval/rankings/create') ?>" method="post" class="border rounded p-3 mb-4">
                <?= csrf_field() ?>
                <h5 class="mb-3">Create Ranking Period</h5>
                <div class="row g-3 align-items-end">
                    <?php if (isSuperAdmin()): ?>
                        <div class="col-md-3">
                            <label for="company_id" class="form-label">Company</label>
                            <select class="form-select" id="company_id" name="company_id" required>
                                <option value="">Select company</option>
                                <?php foreach ($companies as $company): ?>
                                    <option value="<?= (int) $company['id'] ?>" <?= old('company_id') == $company['id'] ? 'selected' : '' ?>><?= esc($company['company_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="col-md-3">
                        <label for="title" class="form-label">Period Name</label>
                        <input class="form-control" id="title" name="title" maxlength="120" required value="<?= esc(old('title')) ?>" placeholder="2026 Annual Review">
                    </div>
                    <div class="col-md-2">
                        <label for="period_start" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="period_start" name="period_start" required value="<?= esc(old('period_start')) ?>">
                    </div>
                    <div class="col-md-2">
                        <label for="period_end" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="period_end" name="period_end" required value="<?= esc(old('period_end')) ?>">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">Create Snapshot</button>
                    </div>
                </div>
                <div class="form-text mt-2">Score = average closed review score × 20. Employees without a closed review in the period are listed as insufficient data.</div>
            </form>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light"><tr><th>Period</th><th>Company</th><th>Date Range</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    <?php if ($periods === []): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-4">No ranking periods have been created.</td></tr>
                    <?php else: foreach ($periods as $period): ?>
                        <tr>
                            <td><?= esc($period['title']) ?></td>
                            <td><?= esc($period['company_name'] ?? '—') ?></td>
                            <td><?= esc($period['period_start']) ?> – <?= esc($period['period_end']) ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a class="btn btn-sm btn-outline-primary" href="<?= base_url('performance_eval/rankings/' . (int) $period['id']) ?>">View</a>
                                    <?php if ($can_create): ?>
                                        <form action="<?= base_url('performance_eval/rankings/' . (int) $period['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Delete this ranking snapshot and its saved rankings? Performance evaluations will be kept.');">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
