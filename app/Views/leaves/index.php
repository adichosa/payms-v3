
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('leaves/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('Leaves',0,0,1)?>">
        <i class="bi bi-plus"></i> New Leave
    </a>
    <a href="<?= base_url('leaves/balances') ?>" class="btn btn-outline-primary mb-3 ms-1">
        <i class="bi bi-calendar2-check"></i> Leave Balances
    </a>
 
    <?= form_open(base_url('leaves/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter employee name or leave status to search">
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
            <th class="d-none">ID</th><th>Employee Name</th><th>Start Date</th><th>End Date</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($leaves as $l): ?>
    
    <tr>
        <td class="d-none"><?= esc($l['id']) ?></td>
        
        <td><?= esc($l['employee']['last_name']) . ', '. esc($l['employee']['first_name']) . ' ' . esc($l['employee']['middle_name']) ?></td>    
        <td><?= esc(date('m/d/Y',strtotime($l['start_date']))) ?></td>
        <td><?= esc(date('m/d/Y',strtotime($l['end_date']))) ?></td>
        <td>
            <?php if (strtoupper( esc($l['leave_status'])) == "APPROVED"){      ?>      
                <span class="badge bg-success">Approved</span>
            <?php } else if (strtoupper( esc($l['leave_status'])) == "NOT APPROVED"){      ?>
                <span class="badge bg-danger">Not Approved</span>
            <?php }else{?>
                <span class="badge bg-warning text-dark">Pending</span>
            <?php }?>
        </td>
        <td>
            <a href="<?= base_url('leaves/pdf/' . (int) $l['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Open printable PDF" aria-label="Print leave request"><i class="bi bi-printer"></i></a>
            <a href="<?= base_url('leaves/edit/'.$l['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('leaves/delete/'.$l['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('Leaves',0,1,0)?>" onclick="return confirm('Delete this request slip?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
