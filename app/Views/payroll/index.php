<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
    .payroll-list .card-header {
        gap: 1rem;
    }
    .payroll-list .table th,
    .payroll-list .table td {
        vertical-align: middle;
    }
    .payroll-list .net-cell {
        text-align: right;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .payroll-list .period-cell {
        white-space: nowrap;
    }
    .payroll-list .actions-cell {
        white-space: nowrap;
        width: 1%;
    }
    @media (max-width: 575.98px) {
        .payroll-list .card-header {
            align-items: stretch !important;
            flex-direction: column;
        }
        .payroll-list .search-row {
            gap: .5rem;
        }
        .payroll-list .search-row > div {
            width: 100%;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="payroll-list">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card card-primary card-outline">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <div>
                <h3 class="card-title mb-1">Payroll</h3>
                <div class="text-secondary small">Review payroll periods and net totals.</div>
            </div>
            <a href="<?= base_url('payroll/create') ?>" class="btn btn-primary <?= GotAccess('Payroll', 0, 0, 1) ?>">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Create Payroll
            </a>
        </div>

        <div class="card-body">
            <?= form_open(base_url('payroll/search'), ['class' => 'mb-3']) ?>
                <div class="row search-row align-items-center">
                    <div class="col-12 col-md">
                        <label for="search" class="form-label visually-hidden">Search by date created</label>
                        <input type="text" class="form-control" name="search" id="search"
                               value="<?= esc($searchTerm) ?>" placeholder="Search by date created">
                    </div>
                    <div class="col-12 col-md-auto">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Search
                        </button>
                    </div>
                </div>
            <?= form_close() ?>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Date Created</th>
                            <th scope="col">Payroll Type</th>
                            <th scope="col">Period</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Net</th>
                            <th scope="col" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($payrolls) === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-5">
                                <i class="bi bi-calendar2-x fs-3 d-block mb-2" aria-hidden="true"></i>
                                No payroll records found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payrolls as $p): ?>
                            <tr>
                                <td><?= esc($p['date_created']) ?></td>
                                <td><span class="badge text-bg-light border"><?= esc($p['payroll_type']) ?></span></td>
                                <td class="period-cell">
                                    <span><?= esc($p['from']) ?></span>
                                    <i class="bi bi-arrow-right mx-1 text-secondary" aria-hidden="true"></i>
                                    <span><?= esc($p['to']) ?></span>
                                </td>
                                <?php $periodStatus = $p['status'] ?? 'Draft'; ?>
                                <td><span class="badge text-bg-<?= $periodStatus === 'Paid' ? 'success' : ($periodStatus === 'Finalized' ? 'primary' : ($periodStatus === 'Reviewed' ? 'warning' : 'secondary')) ?>"><?= esc($periodStatus) ?></span></td>
                                <td class="net-cell">
                                    <?= isset($p['net']) && $p['net'] !== null ? toMoney($p['net']) : '<span class="text-secondary">—</span>' ?>
                                </td>
                                <td class="actions-cell text-center">
                                    <div class="btn-group btn-group-sm" role="group" aria-label="Payroll actions">
                                        <?php $isThirteenthMonth = $p['payroll_type'] === '3th month'; ?>
                                        <a href="<?= base_url('payroll/' . ($isThirteenthMonth ? 'summary/' : 'edit/') . $p['id']) ?>" class="btn btn-outline-primary"
                                           aria-label="<?= $isThirteenthMonth ? 'View 13th month summary' : 'Edit payroll' ?>"
                                           title="<?= $isThirteenthMonth ? 'View 13th month summary' : 'Edit payroll' ?>">
                                            <i class="bi bi-pencil-fill" aria-hidden="true"></i>
                                        </a>
                                        <?php if (! in_array($p['status'] ?? 'Draft', ['Finalized', 'Paid'], true)): ?>
                                            <a href="<?= base_url('payroll/delete/' . $p['id']) ?>" class="btn btn-outline-danger"
                                               aria-label="Delete payroll" title="Delete payroll"
                                               onclick="return confirm('Delete this payroll?')">
                                                <i class="bi bi-trash-fill" aria-hidden="true"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($pager->getPageCount() > 1): ?>
            <div class="card-footer d-flex justify-content-center">
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
