<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="card-title mb-1">Performance Evaluations</h3>
            <div class="text-secondary small">Review performance, share feedback, and record employee acknowledgment.</div>
        </div>
        <?php if (hasPageAccess('Performance Eval', 'write')): ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('performance_eval/thresholds') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-sliders me-1" aria-hidden="true"></i> Rating Thresholds
                </a>
                <a href="<?= base_url('performance_eval/rankings') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-trophy me-1" aria-hidden="true"></i> Employee Rankings
                </a>
                <a href="<?= base_url('performance_eval/create') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> New Evaluation
                </a>
            </div>
        <?php else: ?>
            <a href="<?= base_url('performance_eval/rankings') ?>" class="btn btn-outline-primary">
                <i class="bi bi-trophy me-1" aria-hidden="true"></i> Employee Rankings
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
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
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Employee</th>
                        <th>Review Period</th>
                        <th>Reviewer</th>
                        <th class="text-center">Score</th>
                        <th>Overall Rating</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($reviews === []): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-5">No performance evaluations found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reviews as $review): ?>
                            <?php $badge = ['Draft' => 'secondary', 'Submitted' => 'primary', 'Acknowledged' => 'info', 'Closed' => 'success'][$review['status']] ?? 'secondary'; ?>
                            <tr>
                                <td><?= esc(trim($review['last_name'] . ', ' . $review['first_name'])) ?><span class="text-secondary small d-block"><?= esc($review['employee_no']) ?></span></td>
                                <td><?= esc($review['period_start']) ?> – <?= esc($review['period_end']) ?></td>
                                <td><?= esc($review['reviewer_name'] ?? '—') ?></td>
                                <td class="text-center"><?= $review['overall_score'] !== null ? esc(number_format((float) $review['overall_score'], 2)) : '—' ?></td>
                                <td><?= esc($review['overall_rating'] ?? '—') ?></td>
                                <td><span class="badge text-bg-<?= esc($badge) ?>"><?= esc($review['status']) ?></span></td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= base_url('performance_eval/view/' . (int) $review['id']) ?>" class="btn btn-sm btn-outline-primary">View</a>
                                        <?php if (! empty($can_delete_reviews)): ?>
                                            <form action="<?= base_url('performance_eval/delete/' . (int) $review['id']) ?>" method="post" onsubmit="return confirm('Delete this performance evaluation and its criterion ratings? Existing ranking snapshots will be unchanged.');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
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
        <div class="card-footer d-flex justify-content-center"><?= $pager->links() ?></div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
