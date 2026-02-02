
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('dtr/upload') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Upload DTR
    </a>

    <?= form_open(base_url('dtr/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $searchTerm ?>" 
                    placeholder="Enter upload date to search">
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
                <th class="d-none">ID</th><th>Date Uploaded</th><th>Log file</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($dtr as $d): ?>
            
            <tr>
                <td class="d-none"><?= esc($d['id']) ?></td>
                <td><?=$d['upload_date'] ?></td>                
                <td><?=$d['source_file'] ?></td>                
                <td>
                    <a href="<?= base_url('dtr/edit/'.$d['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('dtr/delete/'.$d['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this dtr upload?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
