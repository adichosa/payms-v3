<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="card-title mb-1"><?= esc($period['title']) ?></h3>
            <div class="text-secondary small">Review period: <?= esc($period['period_start']) ?> – <?= esc($period['period_end']) ?></div>
        </div>
        <a href="<?= base_url('performance_eval/rankings') ?>" class="btn btn-outline-secondary">All Ranking Periods</a>
    </div>
    <div class="card-body">
        <div class="alert alert-info py-2">Scores are the average of each employee’s closed performance evaluations in this period, scaled from 1–5 to 20–100. Equal scores share a rank. Missing reviews are marked insufficient data.</div>
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light"><tr><th>Rank</th><th>Employee</th><th>Employee No.</th><th class="text-end">Score</th><th class="text-end">Closed Reviews</th><th>Status</th></tr></thead>
                <tbody>
                    <?php if ($items === []): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-4">No employees were included in this snapshot.</td></tr>
                    <?php else: foreach ($items as $item): ?>
                        <tr>
                            <td><?= $item['rank_position'] !== null ? '#' . (int) $item['rank_position'] : '—' ?></td>
                            <td><?= esc(trim($item['last_name'] . ', ' . $item['first_name'])) ?></td>
                            <td><?= esc($item['employee_no'] ?? '—') ?></td>
                            <td class="text-end"><?= $item['score'] !== null ? esc(number_format((float) $item['score'], 2)) : '—' ?></td>
                            <td class="text-end"><?= (int) $item['review_count'] ?></td>
                            <td><?= $item['rank_position'] !== null ? '<span class="badge text-bg-success">Ranked</span>' : '<span class="badge text-bg-secondary">Insufficient data</span>' ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
