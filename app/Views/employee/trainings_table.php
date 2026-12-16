<?php $trainingRows = $trainingRows ?? ($employee['trainings'] ?? []); ?>
<div class="d-flex align-items-start justify-content-between flex-wrap gap-2 mb-3">
    <p class="text-secondary small mb-0">Record planned and completed training for this employee. Add a certificate link or document reference when available.</p>
    <button type="button" class="btn btn-sm btn-outline-primary" id="addTrainingRow">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Add Training
    </button>
</div>
<template id="trainingRowTemplate">
    <tr data-id="">
        <td><input class="form-control form-control-sm training-title" maxlength="255" aria-label="Training title"></td>
        <td><input class="form-control form-control-sm training-provider" maxlength="255" aria-label="Provider"></td>
        <td><input class="form-control form-control-sm training-category" maxlength="120" aria-label="Category"></td>
        <td><input type="date" class="form-control form-control-sm training-start" aria-label="Start date"></td>
        <td><input type="date" class="form-control form-control-sm training-end" aria-label="End date"></td>
        <td><input type="number" min="0" step="0.25" class="form-control form-control-sm training-hours" aria-label="Training hours"></td>
        <td><select class="form-select form-select-sm training-delivery" aria-label="Delivery type"><option value="">Choose</option><option>In person</option><option>Online</option><option>Hybrid</option><option>Other</option></select></td>
        <td><select class="form-select form-select-sm training-status" aria-label="Training status"><option>Planned</option><option>In Progress</option><option>Completed</option><option>Cancelled</option></select></td>
        <td><input type="url" class="form-control form-control-sm training-certificate" aria-label="Certificate or document link" placeholder="https://"></td>
        <td><input class="form-control form-control-sm training-notes" aria-label="Notes"></td>
        <td><button type="button" class="btn btn-sm btn-outline-danger remove-training" aria-label="Remove training"><i class="bi bi-trash" aria-hidden="true"></i></button></td>
    </tr>
</template>
<div class="table-responsive">
    <table class="table table-sm table-bordered align-middle" id="trainingTable" style="min-width: 1500px">
        <thead class="table-light">
            <tr>
                <th scope="col">Training title</th>
                <th scope="col">Provider</th>
                <th scope="col">Category</th>
                <th scope="col">Start date</th>
                <th scope="col">End date</th>
                <th scope="col">Hours</th>
                <th scope="col">Delivery</th>
                <th scope="col">Status</th>
                <th scope="col">Certificate / document link</th>
                <th scope="col">Notes</th>
                <th scope="col"><span class="visually-hidden">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($trainingRows === []): ?>
                <tr class="training-empty"><td colspan="11" class="text-center text-secondary py-4">No training records yet.</td></tr>
            <?php else: ?>
                <?php foreach ($trainingRows as $training): ?>
                    <tr data-id="<?= esc($training['id']) ?>">
                        <td><input class="form-control form-control-sm training-title" maxlength="255" value="<?= esc($training['training_title']) ?>" aria-label="Training title"></td>
                        <td><input class="form-control form-control-sm training-provider" maxlength="255" value="<?= esc($training['provider'] ?? '') ?>" aria-label="Provider"></td>
                        <td><input class="form-control form-control-sm training-category" maxlength="120" value="<?= esc($training['category'] ?? '') ?>" aria-label="Category"></td>
                        <td><input type="date" class="form-control form-control-sm training-start" value="<?= esc($training['start_date'] ?? '') ?>" aria-label="Start date"></td>
                        <td><input type="date" class="form-control form-control-sm training-end" value="<?= esc($training['end_date'] ?? '') ?>" aria-label="End date"></td>
                        <td><input type="number" min="0" step="0.25" class="form-control form-control-sm training-hours" value="<?= esc($training['duration_hours'] ?? '') ?>" aria-label="Training hours"></td>
                        <td>
                            <select class="form-select form-select-sm training-delivery" aria-label="Delivery type">
                                <option value="">Choose</option>
                                <?php foreach (['In person', 'Online', 'Hybrid', 'Other'] as $delivery): ?>
                                    <option value="<?= esc($delivery) ?>" <?= ($training['delivery_type'] ?? '') === $delivery ? 'selected' : '' ?>><?= esc($delivery) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <select class="form-select form-select-sm training-status" aria-label="Training status">
                                <?php foreach (['Planned', 'In Progress', 'Completed', 'Cancelled'] as $status): ?>
                                    <option value="<?= esc($status) ?>" <?= ($training['status'] ?? 'Planned') === $status ? 'selected' : '' ?>><?= esc($status) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="url" class="form-control form-control-sm training-certificate" value="<?= esc($training['certificate_url'] ?? '') ?>" aria-label="Certificate or document link" placeholder="https://"></td>
                        <td><input class="form-control form-control-sm training-notes" value="<?= esc($training['notes'] ?? '') ?>" aria-label="Notes"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger remove-training" aria-label="Remove training"><i class="bi bi-trash" aria-hidden="true"></i></button></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
