<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<?php $badge = ['Draft' => 'secondary', 'Submitted' => 'primary', 'Acknowledged' => 'info', 'Closed' => 'success'][$review['status']] ?? 'secondary'; ?>
<div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="card-title mb-1">Performance Evaluation</h3>
            <span class="text-secondary"><?= esc($review['employee_no']) ?> · <?= esc($review['last_name'] . ', ' . $review['first_name']) ?></span>
        </div>
        <span class="badge text-bg-<?= esc($badge) ?> fs-6"><?= esc($review['status']) ?></span>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <?php if (! empty($review['corrects_review_id'])): ?>
            <div class="alert alert-warning" role="status">Correction of evaluation <a href="<?= base_url('performance_eval/view/' . (int) $review['corrects_review_id']) ?>">#<?= (int) $review['corrects_review_id'] ?></a>. The original remains unchanged.</div>
        <?php endif; ?>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3"><div class="text-secondary small">Review period</div><strong><?= esc($review['period_start']) ?> – <?= esc($review['period_end']) ?></strong></div>
            <div class="col-6 col-lg-3"><div class="text-secondary small">Review date</div><strong><?= esc($review['review_date'] ?? '—') ?></strong></div>
            <div class="col-6 col-lg-3"><div class="text-secondary small">Next review</div><strong><?= esc($review['next_review_date'] ?? '—') ?></strong></div>
            <div class="col-6 col-lg-3"><div class="text-secondary small">Reviewer</div><strong><?= esc($review['reviewer_name'] ?? '—') ?></strong></div>
        </div>

        <div class="alert alert-light border d-flex flex-wrap align-items-center gap-3" role="status">
            <span><span class="text-secondary">Overall score</span> <strong class="ms-1 fs-5"><?= esc(number_format((float) $review['overall_score'], 2)) ?> / 5</strong></span>
            <span><span class="text-secondary">Overall rating</span> <strong class="ms-1"><?= esc($review['overall_rating']) ?></strong></span>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle">
                <thead class="table-light"><tr><th>Criterion</th><th class="text-center" style="width: 130px">Rating</th><th>Evidence and comments</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr><th scope="row"><?= esc($item['criterion_label']) ?></th><td class="text-center fw-semibold"><?= (int) $item['rating'] ?> / 5</td><td><?= nl2br(esc($item['evidence'] ?? '—')) ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <h4 class="h6">Reviewer summary and development plan</h4>
        <div class="border rounded p-3 mb-4"><?= $review['reviewer_summary'] ? nl2br(esc($review['reviewer_summary'])) : '<span class="text-secondary">No summary provided.</span>' ?></div>

        <?php if (! empty($review['employee_comments'])): ?>
            <h4 class="h6">Employee comments</h4>
            <div class="border rounded p-3 mb-4"><?= nl2br(esc($review['employee_comments'])) ?></div>
        <?php endif; ?>

        <?php if ($is_subject && $review['status'] === 'Submitted'): ?>
            <?= form_open(base_url('performance_eval/acknowledge/' . (int) $review['id']), ['class' => 'border rounded p-3 mb-4']) ?>
                <?= csrf_field() ?>
                <h4 class="h6">Employee acknowledgment</h4>
                <p class="text-secondary small">Acknowledgment confirms that you have seen this evaluation; it does not mean that you agree with it. You may add a comment before acknowledging.</p>
                <label for="employee_comments" class="form-label">Comments (optional)</label>
                <textarea class="form-control mb-3" id="employee_comments" name="employee_comments" rows="3" maxlength="10000"></textarea>
                <button type="submit" class="btn btn-primary" onclick="return confirm('Acknowledge that you have seen this evaluation?')">Acknowledge Review</button>
            <?= form_close() ?>
        <?php elseif ($review['status'] === 'Acknowledged'): ?>
            <div class="alert alert-info" role="status">Employee acknowledgment recorded<?= $review['acknowledged_at'] ? ' on ' . esc($review['acknowledged_at']) : '' ?>. This records that the employee viewed the review, not that they agreed with it.</div>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2 mt-4">
            <?php if (! empty($is_admin) && $review['status'] === 'Closed'): ?>
                <a href="<?= base_url('performance_eval/correct/' . (int) $review['id']) ?>" class="btn btn-outline-primary">Create Correction Draft</a>
            <?php endif; ?>
            <?php if ($can_manage && $review['status'] === 'Draft'): ?>
                <a href="<?= base_url('performance_eval/edit/' . (int) $review['id']) ?>" class="btn btn-outline-primary">Edit Draft</a>
                <?= form_open(base_url('performance_eval/submit/' . (int) $review['id']), ['class' => 'd-inline']) ?>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary" onclick="return confirm('Submit this evaluation to the employee? Submitted ratings will be locked.')">Submit to Employee</button>
                <?= form_close() ?>
            <?php elseif ($can_manage && $review['status'] === 'Acknowledged'): ?>
                <?= form_open(base_url('performance_eval/close/' . (int) $review['id']), ['class' => 'd-inline']) ?>
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success" onclick="return confirm('Close this evaluation? It will become read-only.')">Close Evaluation</button>
                <?= form_close() ?>
            <?php endif; ?>
            <a href="<?= base_url('performance_eval') ?>" class="btn btn-outline-secondary">Back to Evaluations</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
