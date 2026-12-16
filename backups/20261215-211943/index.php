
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

    <?= form_open(base_url('employee/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="">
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
            <th class="d-none">ID</th><th>Company</th><th>Employee No</th><th>Name</th><th>Date Hired</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($employees as $e): ?>
    
    <tr>
        <td class="d-none"><?= esc($e['id']) ?></td>
        <td><a href="<?=base_url('company/edit/'.@$e['company']['id'])?>" target="_blank"><?= esc(@$e['company']['company_code']) ?></a></td> 
        <td><?= esc(@$e['employee_no']) ?></td>    
        
        <td><?= esc(@$e['last_name']) .", ".esc($e['first_name']) . ' ' .esc($e['middle_name']) . " " . esc(@$e['suffix']) ?></td> 
        <td><?= esc(@$e['employment_details'][0]['date_hired'])?></td>
        <td>
            <a href="<?= base_url('employee/edit/'.$e['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('employee/delete/'.$e['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('Employee',0,1,0)?>" onclick="return confirm('Delete this request slip?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
