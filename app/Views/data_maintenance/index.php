<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Clear system data</h3></div>
      <div class="card-body">
        <p class="text-muted">Choose transaction tables to clear. Header selections include their detail tables.</p>
        <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
        <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>
        <form method="post" action="<?= base_url('admin/data-maintenance/clear') ?>" id="clear-data-form">
          <?= csrf_field() ?>
          <?php $group = null; foreach ($tables as $name => $table): ?>
            <?php if ($group !== $table['group']): ?>
              <?php if ($group !== null): ?></tbody></table><?php endif ?>
              <?php $group = $table['group']; ?>
              <h5 class="mt-4"><?= esc($group) ?></h5>
              <div class="table-responsive"><table class="table table-sm table-bordered align-middle mb-0"><thead><tr><th style="width:48px">Clear</th><th>Table</th><th class="text-end">Records</th></tr></thead><tbody>
            <?php endif ?>
            <tr>
              <td class="text-center"><input class="form-check-input" type="checkbox" name="tables[]" value="<?= esc($name) ?>" id="table-<?= esc($name) ?>"></td>
              <td><label class="mb-0" for="table-<?= esc($name) ?>"><?= esc($table['label']) ?> <small class="text-muted">(<?= esc($name) ?>)</small></label></td>
              <td class="text-end"><?= number_format((int) $table['count']) ?></td>
            </tr>
          <?php endforeach ?>
          <?php if ($group !== null): ?></tbody></table></div><?php endif ?>
          <div class="alert alert-warning mt-4 mb-3"><strong>This permanently deletes the selected records.</strong> This action cannot be undone.</div>
          <button type="submit" class="btn btn-danger" <?= $tables === [] ? 'disabled' : '' ?>>Clear selected data</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('clear-data-form')?.addEventListener('submit', function (event) {
    if (!this.querySelector('input[name="tables[]"]:checked')) {
        event.preventDefault();
        window.alert('Select at least one table to clear.');
        return;
    }
    if (!window.confirm('Permanently clear the selected transaction data and any dependent detail records?')) {
        event.preventDefault();
    }
});
</script>
<?= $this->endSection() ?>
