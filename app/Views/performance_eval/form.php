<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<?php
$correctionOfId = (int) ($correction_of_id ?? 0);
$isCorrection = $correctionOfId > 0;
$isEdit = ! empty($review) && ! $isCorrection;
$formUrl = $isEdit ? base_url('performance_eval/update/' . (int) $review['id']) : base_url('performance_eval/store');
$oldCriteria = old('criteria') ?? [];
$value = static fn (string $field, $default = '') => old($field, $review[$field] ?? $default);
?>
<div class="card card-primary card-outline">
    <div class="card-header"><h3 class="card-title"><?= $isCorrection ? 'Create Correction Draft' : ($isEdit ? 'Edit Draft Evaluation' : 'Create Performance Evaluation') ?></h3></div>
    <div class="card-body">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if ($isCorrection): ?>
            <div class="alert alert-warning" role="status">This creates a new draft linked to closed evaluation #<?= $correctionOfId ?>. The original closed review remains unchanged.</div>
        <?php endif; ?>
        <?= form_open($formUrl, ['id' => 'performanceReviewForm']) ?>
            <?= csrf_field() ?>
            <?php if ($isEdit || $isCorrection): ?><input type="hidden" name="employee_id" value="<?= (int) $review['employee_id'] ?>"><?php endif; ?>
            <?php if ($isCorrection): ?><input type="hidden" name="correction_of_id" value="<?= $correctionOfId ?>"><?php endif; ?>
            <div class="row g-3 mb-4">
                <div class="col-12 col-lg-6">
                    <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                    <select class="form-select" id="employee_id" name="employee_id" required <?= $isEdit || $isCorrection ? 'disabled' : '' ?>>
                        <option value="">Choose employee</option>
                        <?php foreach ($employees as $employee): ?>
                            <option value="<?= (int) $employee['id'] ?>" <?= (string) old('employee_id', $review['employee_id'] ?? '') === (string) $employee['id'] ? 'selected' : '' ?>>
                                <?= esc($employee['employee_no'] . ' — ' . $employee['last_name'] . ', ' . $employee['first_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($isEdit): ?><div class="form-text">Employee cannot be changed after a draft is created.</div><?php elseif ($isCorrection): ?><div class="form-text">Correction applies to the same employee as the closed review.</div><?php endif; ?>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="period_start" class="form-label">Review period from <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="period_start" name="period_start" value="<?= esc($value('period_start')) ?>" required>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="period_end" class="form-label">Review period to <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="period_end" name="period_end" value="<?= esc($value('period_end')) ?>" required>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="review_date" class="form-label">Review date</label>
                    <input type="date" class="form-control" id="review_date" name="review_date" value="<?= esc($value('review_date', date('Y-m-d'))) ?>">
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <label for="next_review_date" class="form-label">Next review date</label>
                    <input type="date" class="form-control" id="next_review_date" name="next_review_date" value="<?= esc($value('next_review_date')) ?>">
                </div>
                <div class="col-12 col-lg-6">
                    <label class="form-label">Reviewer</label>
                    <input class="form-control" value="<?= esc(session()->get('fullname') ?? '') ?>" disabled>
                </div>
            </div>

            <h4 class="h5">Evaluation Criteria</h4>
            <p class="text-secondary small">Rate the reviewer-assessed areas from 1 to 5. Lates, Absences, and Trainings are fetched for this review period and rated automatically using the company thresholds.</p>
            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle">
                    <thead class="table-light"><tr><th>Criterion</th><th style="width: 220px">Rating</th><th>Evidence and comments</th></tr></thead>
                    <tbody>
                        <?php foreach ($criteria as $criterion): ?>
                            <?php $item = $items[$criterion['code']] ?? []; $oldItem = $oldCriteria[$criterion['code']] ?? []; ?>
                            <tr>
                                <th scope="row"><?= esc($criterion['label']) ?></th>
                                <?php if (! empty($criterion['automatic'])): ?>
                                    <td><span class="badge text-bg-secondary" id="metric-rating-<?= esc($criterion['code']) ?>">Waiting for review period</span></td>
                                    <td><span id="metric-value-<?= esc($criterion['code']) ?>" class="text-secondary">Choose an employee and review dates to fetch this metric.</span></td>
                                <?php else: ?>
                                    <td>
                                        <select class="form-select" name="criteria[<?= esc($criterion['code']) ?>][rating]" required>
                                            <option value="">Select rating</option>
                                            <?php foreach ([1 => '1 — Unsatisfactory', 2 => '2 — Needs Improvement', 3 => '3 — Meets Expectations', 4 => '4 — Exceeds Expectations', 5 => '5 — Outstanding'] as $score => $label): ?>
                                                <option value="<?= $score ?>" <?= (string) ($oldItem['rating'] ?? $item['rating'] ?? '') === (string) $score ? 'selected' : '' ?>><?= esc($label) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td><textarea class="form-control" name="criteria[<?= esc($criterion['code']) ?>][evidence]" rows="2" maxlength="4000" placeholder="Examples that support this rating"><?= esc($oldItem['evidence'] ?? $item['evidence'] ?? '') ?></textarea></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mb-4">
                <label for="reviewer_summary" class="form-label">Reviewer summary and development plan</label>
                <textarea class="form-control" id="reviewer_summary" name="reviewer_summary" rows="4" maxlength="10000"><?= esc($value('reviewer_summary')) ?></textarea>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-primary"><i class="bi bi-floppy me-1" aria-hidden="true"></i> Save Draft</button>
                <a href="<?= base_url('performance_eval') ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
        <?= form_close() ?>
    </div>
</div>
<script>
(() => {
    const form = document.getElementById('performanceReviewForm');
    if (!form) return;
    const employee = form.querySelector('[name="employee_id"]');
    const start = form.querySelector('[name="period_start"]');
    const end = form.querySelector('[name="period_end"]');
    const ratingLabels = {1: 'Unsatisfactory', 2: 'Needs Improvement', 3: 'Meets Expectations', 4: 'Exceeds Expectations', 5: 'Outstanding'};
    const refreshMetrics = async () => {
        const employeeId = employee ? employee.value : '';
        if (!employeeId || !start.value || !end.value || end.value < start.value) {
            ['lates', 'absences', 'trainings'].forEach((code) => {
                document.getElementById('metric-rating-' + code).textContent = 'Waiting for review period';
                document.getElementById('metric-value-' + code).textContent = 'Choose an employee and valid review dates to fetch this metric.';
            });
            return;
        }
        const query = new URLSearchParams({employee_id: employeeId, period_start: start.value, period_end: end.value});
        try {
            const response = await fetch('<?= base_url('performance_eval/metrics/preview') ?>?' + query.toString(), {headers: {'Accept': 'application/json'}});
            const payload = await response.json();
            if (!response.ok || !payload.metrics) throw new Error(payload.error || 'Could not fetch performance data.');
            Object.entries(payload.metrics).forEach(([code, metric]) => {
                document.getElementById('metric-rating-' + code).textContent = 'Rating ' + metric.rating + ' — ' + ratingLabels[metric.rating];
                document.getElementById('metric-value-' + code).textContent = metric.display;
            });
        } catch (error) {
            ['lates', 'absences', 'trainings'].forEach((code) => {
                document.getElementById('metric-rating-' + code).textContent = 'Unavailable';
                document.getElementById('metric-value-' + code).textContent = error.message;
            });
        }
    };
    [employee, start, end].filter(Boolean).forEach((input) => input.addEventListener('change', refreshMetrics));
    refreshMetrics();
})();
</script>
<?= $this->endSection() ?>
