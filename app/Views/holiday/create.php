<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<form action="<?=base_url('holidays/store') ?>" method="post">
    <?= csrf_field() ?>
    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endif; ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger"><ul class="mb-0">
            <?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc(old('name')) ?>" maxlength="255" required>
    </div>

    <div class="form-group">
        <label>Type</label>
        <select class="form-select" id="type" name="type" required>
            <option value="" disabled <?= old('type') ? '' : 'selected' ?>>Choose...</option>
            <option value="regular" <?= old('type') === 'regular' ? 'selected' : '' ?>>Regular</option>
            <option value="special_non_working" <?= old('type') === 'special_non_working' ? 'selected' : '' ?>>Special Non-Working</option>
            <option value="special_working" <?= old('type') === 'special_working' ? 'selected' : '' ?>>Special Working</option>
        </select>
    </div>  

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" class="form-control" value="<?= esc(old('date')) ?>" required>
    </div>

    <div class="form-group">
        <label>Recurring?</label>
        <input type="hidden" name="recurring" value="0">
        <input type="checkbox" name="recurring" class="row-check" value="1" <?= old('recurring') === '1' ? 'checked' : '' ?>>
        <small class="form-text text-muted">Repeats every year on the same month and day.</small>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="no_office" value="0">
        <input type="checkbox" name="no_office" id="no_office" class="form-check-input" value="1" <?= old('no_office') === '1' ? 'checked' : '' ?>>
        <label class="form-check-label" for="no_office">No office (special non-working holiday)</label>
    </div>
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('holidays') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
