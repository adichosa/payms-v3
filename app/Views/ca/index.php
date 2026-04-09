
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('ca/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('CA',0,0,1)?>">
        <i class="bi bi-plus"></i> New Cash Advance
    </a>
 
    <?= form_open(base_url('ca/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= $search?>" 
                    placeholder="Enter employee name, amount or CA status to search">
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
            <th class="d-none">ID</th><th>Name</th><th>Date Issued</th><th>Amount</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ca as $o): ?>
    
    <tr>
        <td class="d-none"><?= esc($o['id']) ?></td>
        
        <td><?= esc($o['employee']['last_name']) . ', '. esc($o['employee']['first_name']) . ' ' . esc($o['employee']['middle_name']) ?></td>    
        <td><?= esc($o['date_issued']) ?></td>
        <td><?= toMoney($o['amount']) ?></td>        
        <td>
            <?php if (strtoupper( esc($o['status'])) == "APPROVED"){      ?>      
                <span class="badge bg-success">Approved</span>
            <?php } else if (strtoupper( esc($o['status'])) == "NOT APPROVED"){      ?>
                <span class="badge bg-danger">Not Approved</span>
            <?php } else if (strtoupper( esc($o['status'])) == "DEDUCTED"){      ?>
                <span class="badge bg-secondary">Deducted</span>
            <?php }else{?>
                <span class="badge bg-warning text-dark">Pending</span>
            <?php }?>
        </td>
        <td>
            <a href="<?= base_url('ca/edit/'.$o['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('ca/delete/'.$o['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('CA',0,1,0)?>" 
            onclick="return confirm('Delete this CA?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
