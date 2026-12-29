
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('holidays/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add a Holiday
    </a>

    <form action="<?= base_url('holidays') ?>" method="get">
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= esc($searchTerm ?? '') ?>"
                    placeholder="Search by name, type, or date">
                </div>
                
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>  
                    
               
            </div>
        </div>
       
    </form>
        
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="d-none">ID</th><th>Name</th><th>Date</th><th>Type</th><th>Recurring</th><th>No Office</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php if ($holidays === []): ?>
            <tr><td colspan="7" class="text-center text-muted">No holidays found.</td></tr>
        <?php endif; ?>
        <?php foreach ($holidays as $h): ?>
            <tr>
                <td class="d-none"><?= esc($h['id']) ?></td>
                <td><?= esc($h['name']) ?></td>
                <td><?= esc($h['date']) ?></td>
                <td><?= esc(strtoupper(str_replace('_', ' ', $h['type']))) ?></td>
                <td><?= ! empty($h['is_recurring']) ? 'Yes' : 'No' ?></td>
                <td><?= $h['type'] === 'special_non_working' && ! empty($h['no_office']) ? 'Yes' : 'No' ?></td>
                <td>
                    <a href="<?= base_url('holidays/edit/'.$h['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <form action="<?= base_url('holidays/delete/' . $h['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this holiday?')">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-sm btn-danger" aria-label="Delete holiday"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
