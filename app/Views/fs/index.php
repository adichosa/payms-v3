
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('fs/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('FS',0,0,1)?>">
        <i class="bi bi-plus"></i> Start New Field Assignment
    </a>

    <?= form_open(base_url('fs/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $search ?>" placeholder="Enter document no, revision no or project code">
                </div>
                <div class="col col-2">                    
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i>&nbsp;Search</button>
                </div>  
                    
            
            </div>
        </div>

    <?= form_close() ?>

         
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th class="d-none">ID</th><th>Name</th><th>Date</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($fs as $f): ?>
    
    <tr>
        <td class="d-none"><?= esc($f['id']) ?></td>
        <td><?=$f['employee_name']?></td> 
        <td><?=$f['date']?></td>
        <td>
            <a href="<?= base_url('fs/edit/'.$f['id'].'/'.$page.'/'.$search) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('fs/delete/'.$f['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('FS',0,1,0)?>" onclick="return confirm('Delete this field assignment slip?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>

 
<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
