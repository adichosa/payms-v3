<?= $this->extend('main') ?>
<?= $this->section('content') ?>


    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
        
    <a href="<?= base_url('users/create') ?>" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Add User
    </a>

    <form action="<?= base_url('users') ?>" method="get">
        <div class="form-group">
            <div class="row">
  
                <div class="col col-5">
                    <input type="text" class="form-control" name="search" id="search" value="<?= esc($search ?? '') ?>" placeholder="Enter username or email">
                </div>
                <?php if (isSuperAdmin()): ?>
                <div class="col col-4">
                    <select class="form-control" name="company_id" id="company_id">
                        <option value="">All companies</option>
                        <?php foreach ($companies as $company): ?>
                            <option value="<?= esc($company['id']) ?>" <?= (string) $selected_company_id === (string) $company['id'] ? 'selected' : '' ?>><?= esc($company['company_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col col-<?= isSuperAdmin() ? '3' : '7' ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>  
                    
               
            </div>
        </div>
       
    </form>
        
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th class="d-none">ID</th><th>Fullname</th><th>Username</th><th>Email</th><th>Company</th><th>Role</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            
        <?php foreach ($users as $u): ?>
            
            <tr>
                <td class="d-none"><?= esc($u['id']) ?></td>
                <td><?= esc($u['fullname']) ?></td> 
                <td><?= esc($u['username']) ?></td>                
                <td><?= esc($u['email']) ?></td> 
                <td><?= esc($companiesById[$u['company_id']]['company_name'] ?? '') ?></td>
                <td ><span class="badge bg-info"><?= @ucfirst(esc($u['role']['name'])) ?></span></td> 
                <td>
                    <span class="badge <?= $u['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>">
                        <?= ucfirst($u['status']) ?>
                    </span>
                </td>              
                <td>
                    <?php if((int) $u['role_id'] !== 4 || isSuperAdmin()){ ?>
                    <a href="<?= base_url('users/edit/'.$u['id']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-fill"></i></a>
                    <?php if (strtolower((string) $u['email']) !== 'admin@example.com'): ?>
                    <a href="<?= base_url('users/delete/'.$u['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
                    <?php endif; ?>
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
