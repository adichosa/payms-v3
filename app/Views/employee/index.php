
<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
    .employee-list-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1rem;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: .75rem;
        box-shadow: 0 .15rem .6rem rgba(31, 45, 61, .05);
    }
    .employee-list-heading h1 { margin: 0; font-size: 1.25rem; font-weight: 650; }
    .employee-list-heading p { margin: .25rem 0 0; color: #6c757d; }
    .employee-search-card, .employee-table-card {
        padding: 1rem;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: .7rem;
        box-shadow: 0 .1rem .45rem rgba(31, 45, 61, .04);
    }
    .employee-search-card { margin-bottom: 1rem; }
    .employee-search-card .form-control { min-height: 2.6rem; }
    .employee-table-card { padding: 0; overflow: hidden; }
    .employee-table-card .table { margin: 0; }
    .employee-table-card thead th {
        padding: .85rem .9rem;
        color: #4b5968;
        background: #f5f8fb;
        border-bottom: 1px solid #e5eaf0;
        font-size: .82rem;
        font-weight: 650;
        text-transform: uppercase;
        letter-spacing: .035em;
        white-space: nowrap;
    }
    .employee-table-card tbody td { padding: .8rem .9rem; vertical-align: middle; }
    .employee-table-card tbody tr:last-child td { border-bottom: 0; }
    .employee-company-link { font-weight: 600; text-decoration: none; }
    .employee-no { color: #315b86; font-weight: 600; white-space: nowrap; }
    .employee-name { color: #25313d; font-weight: 550; }
    .employee-date { color: #596675; white-space: nowrap; }
    .employee-row-actions { display: flex; gap: .4rem; white-space: nowrap; }
    .employee-list-pagination { display: flex; justify-content: flex-end; margin-top: 1rem; }
    @media (max-width: 767.98px) {
        .employee-list-heading { align-items: flex-start; flex-direction: column; padding: 1rem; }
        .employee-list-heading .btn { width: 100%; }
        .employee-search-card { padding: .75rem; }
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
    <div class="employee-list-heading">
        <div>
            <h1>Employees</h1>
            <p>View and manage employee records.</p>
        </div>
        <a href="<?= base_url('employee/create') ?>" class="btn btn-primary <?=GotAccess('Employee',0,0,1)?>">
            <i class="bi bi-plus" aria-hidden="true"></i> Create New Employee
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?> 

    <div class="employee-search-card">
        <?= form_open(base_url('employee/search')) ?>
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md">
                    <label for="search" class="visually-hidden">Search employees</label>
                    <input type="text" class="form-control" name="search" id="search" value="<?= esc(set_value('search')) ?>"
                    placeholder="Search by employee name or number" aria-label="Search employees">
                </div>
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search" aria-hidden="true"></i>&nbsp;Search</button>
                </div>
            </div>
        <?= form_close() ?>
    </div>

    <div class="employee-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="d-none">ID</th><th>Company</th><th>Employee No</th><th>BIO ID</th><th>Name</th><th>Date Hired</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (count($employees) === 0): ?>
                    <tr><td colspan="7" class="py-5 text-center text-secondary">No employees found.</td></tr>
                <?php else: ?>
                    <?php foreach ($employees as $e): ?>
                    <tr>
                        <td class="d-none"><?= esc($e['id']) ?></td>
                        <td><a class="employee-company-link" href="<?= base_url('company/edit/' . (int) ($e['company']['id'] ?? 0)) ?>" target="_blank"><?= esc($e['company']['company_code'] ?? '—') ?></a></td>
                        <td class="employee-no"><?= esc($e['employee_no'] ?? '—') ?></td>
                        <td><?= esc($e['bio_id'] ?? '—') ?></td>
                        <td class="employee-name"><?= esc(trim(($e['last_name'] ?? '') . ', ' . ($e['first_name'] ?? '') . ' ' . ($e['middle_name'] ?? '') . ' ' . ($e['suffix'] ?? ''))) ?></td>
                        <td class="employee-date"><?= esc($e['employment_details'][0]['date_hired'] ?? '—') ?></td>
                        <td>
                            <div class="employee-row-actions justify-content-end">
                                <a href="<?= base_url('employee/edit/' . (int) $e['id']) ?>" class="btn btn-sm btn-outline-primary" aria-label="Edit employee" title="Edit"><i class="bi bi-pencil-fill" aria-hidden="true"></i></a>
                                <a href="<?= base_url('employee/delete/' . (int) $e['id']) ?>" class="btn btn-sm btn-outline-danger <?=GotAccess('Employee',0,1,0)?>" aria-label="Delete employee" title="Delete" onclick="return confirm('Delete this employee?')"><i class="bi bi-trash" aria-hidden="true"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


<?php if ($pager->getPageCount() > 1 ):?>
<div class="employee-list-pagination"><?= $pager->links() ?></div>
<?php endif;?>
<?= $this->endSection() ?>
