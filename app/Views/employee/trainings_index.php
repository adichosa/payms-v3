<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Employee Trainings</h3>
    </div>
    <div class="card-body">
        <p class="text-secondary">Choose an employee to view and manage their training history.</p>
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Company</th>
                        <th scope="col">Employee No.</th>
                        <th scope="col">Employee</th>
                        <th scope="col" class="text-center">Training records</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($employees === []): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-4">No employees found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><?= esc($employee['company_code'] ?? '') ?></td>
                                <td><?= esc($employee['employee_no'] ?? '') ?></td>
                                <td><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></td>
                                <td class="text-center"><?= (int) ($employee['training_count'] ?? 0) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('employee/edit/' . (int) $employee['id'] . '?section=trainings#trainings') ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-book me-1" aria-hidden="true"></i> Open Trainings
                                    </a>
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
<?= $this->endSection() ?>
