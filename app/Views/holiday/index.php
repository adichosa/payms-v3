
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('holidays/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add a Holiday
    </a>

    <?= form_open(base_url('holiday/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter holiday code or name to search">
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
                <th class="d-none">ID</th><th>Name</th><th>Type</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($holidays as $h): ?>
            
            <tr>
                <td class="d-none"><?= esc($h['id']) ?></td>
                <td><?= esc($h['name']) ?></td>                
                <td><?= esc(strtoupper( str_replace('_',' ', $h['type']))) ?></td>                
                <td>
                    <a href="<?= base_url('holidays/edit/'.$h['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('holidays/delete/'.$h['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this holiday?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
