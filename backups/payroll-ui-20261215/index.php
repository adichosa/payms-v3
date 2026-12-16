
<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('payroll/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Payroll',0,0,1)?>">
        <i class="fas fa-plus"></i> Create Payroll
    </a>

    <?= form_open(base_url('payroll/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $searchTerm ?>" 
                    placeholder="Enter date to search">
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
                <th class="d-none">ID</th>
                <th rowspan="2" class="align-middle text-center">Date Created</th>
                <th rowspan="2" class="align-middle text-center">Payroll Type</th>
                <th colspan="2" class="align-middle text-center">Period</th>                
                <th rowspan="2" class="align-middle text-center">Net</th>
                <th rowspan="2" class="align-middle text-center">Action</th>
            </tr>
            <tr>
                <th class="d-none">ID</th>
                <th class="align-middle text-center">From</th>
                <th class="align-middle text-center">To</th>               
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($payrolls as $p): ?> 
            
            <tr>
                <td class="d-none"><?= esc($p['id']) ?></td>
                <td><?=$p['date_created'] ?></td>  
                <td><?=$p['payroll_type'] ?></td>              
                <td><?=$p['from'] ?></td>      
                <td><?=$p['to'] ?></td>          
                <td><?= isset($p['net']) && $p['net'] !== null ? toMoney($p['net']) : '—' ?></td>
                <td>
                    <a href="<?= base_url('payroll/edit/'.$p['id']) ?>" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil-fill"></i>
                    </a>
                    <a href="<?= base_url('payroll/delete/'.$p['id']) ?>" class="btn btn-sm btn-danger" 
                        onclick="return confirm('Delete this payroll?')"><i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
 <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
