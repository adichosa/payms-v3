
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
  

    <?= form_open(base_url('selfies/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter date or employee to search">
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
                <th class="d-none">ID</th><th>Date</th><th>Employee</th><th>Location</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($selfies as $s): ?>
            
            <tr>
                <td class="d-none"><?= esc($s['id']) ?></td>
                <td><?= esc($s['created_at']) ?></td>                
                <td><?= esc($s['employee_name']) ?></td>       
                <td><?= esc($s['location']) ?></td>              
                <td>
                    <a href="<?= base_url('selfies/edit/'.$s['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-geo-alt"></i></a>
                    
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
