
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('employee/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Employee',0,0,1)?>">
        <i class="bi bi-plus"></i> Create New Employee
    </a>

    <?= form_open(base_url('rs/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter document no, revision no or project code">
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
            <th class="d-none">ID</th><th>Employee No</th><th>JO No</th><th>RS No</th><th>Date Requested</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rs as $r): ?>
    
    <tr>
        <td class="d-none"><?= esc($r['id']) ?></td>
        <td><a href="<?=base_url('projects/edit/'.@$r['project']['id'])?>" target="_blank"><?= esc(@$r['project']['code']) ?></a></td> 
        <td><a href="<?=base_url('jo/edit/'.@$r['jo']['id'])?>" target="_blank"><?= esc(@$r['jo']['jo_no']) ?></a></td>  
        <td><?= esc($r['rs_no']) ?></td>    
        <td><?= esc($r['date_requested']) ?></td>
        <td>
            <a href="<?= base_url('rs/edit/'.$r['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('rs/delete/'.$r['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('RS',0,1,0)?>" onclick="return confirm('Delete this request slip?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
