
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('positions/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add a Position
    </a>

    <?= form_open(base_url('positions/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter position code or name to search">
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
            
        <?php foreach ($positions as $p): ?>
            
            <tr>
                <td class="d-none"><?= esc($p['id']) ?></td>
                <td><?= esc($p['code']) ?></td>                
                <td><?= esc($p['name']) ?></td>                
                <td>
                    <a href="<?= base_url('positions/edit/'.$p['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('positions/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this position?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
