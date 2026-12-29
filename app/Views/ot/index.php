
<?= $this->extend('main') ?>
<?= $this->section('content') ?>
        
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('ot/create') ?>" class="btn btn-primary mb-3 <?=GotAccess('OT',0,0,1)?>">
        <i class="bi bi-plus"></i> New Overtime
    </a>
 
    <?= form_open(base_url('ot/search')) ?>
        <div class="form-group">
            <div class="row">

                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" 
                    placeholder="Enter employee name or OT status to search">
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
            <th class="d-none">ID</th><th>Name</th><th>Date</th><th>Start Time</th><th>End Time</th><th>Status</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ot as $o): ?>
    
    <tr>
        <td class="d-none"><?= esc($o['id']) ?></td>
        
        <td><?= esc($o['employee']['last_name']) . ', '. esc($o['employee']['first_name']) . ' ' . esc($o['employee']['middle_name']) ?></td>    
        <td><?= esc($o['date']) ?></td>
        <td><?= esc($o['start_time']) ?></td>
        <td><?= esc($o['end_time']) ?></td>
        <td>
            <?php if (strtoupper( esc($o['status'])) == "APPROVED"){      ?>      
                <span class="badge bg-success">Approved</span>
            <?php } else if (strtoupper( esc($o['status'])) == "NOT APPROVED"){      ?>
                <span class="badge bg-danger">Not Approved</span>
            <?php }else{?>
                <span class="badge bg-warning text-dark">Pending</span>
            <?php }?>
        </td>
        <td>
            <a href="<?= base_url('ot/pdf/' . (int) $o['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Open printable PDF" aria-label="Print overtime request"><i class="bi bi-printer"></i></a>
            <a href="<?= base_url('ot/edit/'.$o['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
            <a href="<?= base_url('ot/delete/'.$o['id']) ?>" class="btn btn-sm btn-danger <?=GotAccess('OT',0,1,0)?>" onclick="return confirm('Delete this OT?')"><i class="bi bi-trash"></i></a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
<?= $this->endSection() ?>
