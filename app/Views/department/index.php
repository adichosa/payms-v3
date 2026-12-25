
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('departments/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add a Department
    </a>

    <?= form_open(base_url('departments/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter department code or name to search">
                </div>
                
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>  
                    
               
            </div>
        </div>
       
    <?= form_close() ?>
        
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="d-none">ID</th><th>Code</th><th>Name</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($departments as $d): ?>
            
            <tr>
                <td class="d-none"><?= esc($d['id']) ?></td>
                <td><?= esc($d['code']) ?></td>                
                <td><?= esc($d['name']) ?></td>                
                <td>
                    <a href="<?= base_url('departments/edit/'.$d['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('departments/delete/'.$d['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this department?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
