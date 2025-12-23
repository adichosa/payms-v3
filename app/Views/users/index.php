<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('users/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add User
    </a>

    <?= form_open(base_url('users/search')) ?>
        <div class="form-group">
            <div class="row">
  
                <div class="col col-10">     
                    <input type="text" class="form-control" name="search" id="search" value="<?= set_value('search') ?>" placeholder="Enter username or email">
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
                <th class="d-none">ID</th><th>Fullname</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($users as $u): ?>
            
            <tr>
                <td class="d-none"><?= esc($u['id']) ?></td>
                <td><?= esc($u['fullname']) ?></td> 
                <td><?= esc($u['username']) ?></td>                
                <td><?= esc($u['email']) ?></td> 
                <td ><span class="badge bg-info"><?= @ucfirst(esc($u['role']['name'])) ?></span></td> 
                <td>
                    <span class="badge <?= $u['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>">
                        <?= ucfirst($u['status']) ?>
                    </span>
                </td>              
                <td>
                    <?php if($u['role_id'] <>4){?>
                    <a href="<?= base_url('users/edit/'.$u['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <a href="<?= base_url('users/delete/'.$u['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
                    <?php }?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
    


<?= $this->endSection() ?>
