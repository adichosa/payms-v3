<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
    .selfies-page .selfies-search { max-width: 640px; }
    .selfies-page .selfie-avatar { width: 42px; height: 42px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: #e8f0fe; color: #2457a6; font-size: 1.15rem; }
    .selfies-page .table > :not(caption) > * > * { vertical-align: middle; }
    .selfies-page .selfie-date { white-space: nowrap; }
    @media (max-width: 575.98px) { .selfies-page .selfies-search { max-width: none; } .selfies-page .selfie-date { white-space: normal; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="selfies-page">
    <?php if ($message = session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h2 class="h5 mb-1"><i class="bi bi-camera me-2 text-primary" aria-hidden="true"></i>Selfie records</h2>
                    <p class="text-muted small mb-0">Browse employee selfie submissions and view their locations.</p>
                </div>
                <?= form_open(base_url('selfies/search'), ['class' => 'selfies-search w-100']) ?>
                    <label class="visually-hidden" for="selfie-search">Search selfies</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search" aria-hidden="true"></i></span>
                        <input type="search" class="form-control" name="search" id="selfie-search" value="<?= esc(set_value('search')) ?>" placeholder="Search by date or employee">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
        <div class="card-body px-0 pt-3">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th scope="col" class="ps-4">Employee</th><th scope="col">Submitted</th><th scope="col" class="text-end pe-4">Action</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($selfies)): ?>
                        <tr><td colspan="3" class="text-center py-5"><i class="bi bi-camera text-muted fs-2 d-block mb-2" aria-hidden="true"></i><span class="text-muted">No selfie records found.</span></td></tr>
                    <?php else: ?>
                        <?php foreach ($selfies as $s): ?>
                            <tr>
                                <td class="ps-4"><div class="d-flex align-items-center gap-3"><span class="selfie-avatar" aria-hidden="true"><i class="bi bi-person"></i></span><span class="fw-semibold"><?= esc($s['employee_name']) ?></span></div></td>
                                <td class="selfie-date text-muted"><i class="bi bi-clock me-1" aria-hidden="true"></i><?php $timestamp = strtotime((string) $s['created_at']); ?><?= $timestamp ? esc(date('M j, Y · g:i A', $timestamp)) : esc($s['created_at']) ?></td>
                                <td class="text-end pe-4"><a href="<?= base_url('selfies/edit/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-geo-alt me-sm-1" aria-hidden="true"></i><span class="d-none d-sm-inline">View</span></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php if ($pager->getPageCount() > 1): ?>
            <div class="card-footer bg-white border-0 px-4 pb-4"><?= $pager->links() ?></div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
