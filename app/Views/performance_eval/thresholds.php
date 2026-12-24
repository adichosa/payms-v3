<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<?php $oldThresholds = old('thresholds') ?? []; ?>
<div class="card card-primary card-outline">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="card-title mb-1">Performance Evaluation Thresholds</h3>
            <div class="text-secondary small">Set company-specific automatic ratings for lates, absences, and completed trainings.</div>
        </div>
        <a href="<?= base_url('performance_eval') ?>" class="btn btn-outline-secondary">Back to Evaluations</a>
    </div>
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
        <?php if (! empty($companies)): ?>
            <form method="get" action="<?= base_url('performance_eval/thresholds') ?>" class="row g-2 align-items-end mb-4">
                <div class="col-12 col-md-6">
                    <label for="company_id" class="form-label">Company</label>
                    <select class="form-select" id="company_id" name="company_id" required>
                        <option value="">Choose a company</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= (int) $company['id'] ?>" <?= (int) $company['id'] === (int) $company_id ? 'selected' : '' ?>><?= esc($company['company_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-auto"><button type="submit" class="btn btn-outline-primary">Load Thresholds</button></div>
            </form>
        <?php endif; ?>
        <?php if ((int) $company_id < 1): ?>
            <div class="alert alert-info">Choose a company to view or edit its thresholds.</div>
        <?php else: ?>
        <p class="small text-secondary">Lates and absences receive lower ratings as their percentages rise. Training ratings rise as the annualized completed-training rate rises. Rating 1 is the fallback below/above the configured breakpoints. With no DTR rows, lates and absences use a neutral rating of 3.</p>
        <form method="post" action="<?= base_url('performance_eval/thresholds/save') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="company_id" value="<?= (int) $company_id ?>">
            <?php foreach (['lates' => 'Lates', 'absences' => 'Absences', 'trainings' => 'Trainings'] as $code => $label): ?>
                <section class="border rounded p-3 mb-4">
                    <h4 class="h5 mb-1"><?= esc($label) ?></h4>
                    <p class="small text-secondary mb-3"><?= esc($threshold_units[$code]) ?></p>
                    <div class="row g-3">
                        <?php foreach (($code === 'trainings' ? [2, 3, 4, 5] : [5, 4, 3, 2]) as $score): ?>
                            <?php $operator = $code === 'trainings' ? 'at least' : 'at most'; ?>
                            <div class="col-6 col-md-3">
                                <label for="threshold_<?= esc($code) ?>_<?= $score ?>" class="form-label">Rating <?= $score ?> <?= $operator ?></label>
                                <input type="number" class="form-control" id="threshold_<?= esc($code) ?>_<?= $score ?>" name="thresholds[<?= esc($code) ?>][<?= $score ?>]" min="0" max="<?= $code === 'trainings' ? '100000' : '100' ?>" step="0.01" value="<?= esc($oldThresholds[$code][$score] ?? $thresholds[$code][$score]) ?>" required>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="form-text mt-2">
                        <?php if ($code === 'trainings'): ?>Rating 1 is below the Rating 2 minimum.<?php else: ?>Rating 1 is above the Rating 2 maximum.<?php endif; ?>
                    </div>
                </section>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Save Company Thresholds</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
