<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
    .employee-edit-view { --employee-accent: #0d6efd; }
    .employee-edit-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        margin-bottom: 1rem;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: .75rem;
        box-shadow: 0 .15rem .6rem rgba(31, 45, 61, .05);
    }
    .employee-edit-heading h1 { margin: 0; font-size: 1.25rem; font-weight: 650; }
    .employee-edit-heading p { margin: .25rem 0 0; color: #6c757d; }
    .employee-edit-number {
        display: inline-flex;
        align-items: center;
        padding: .4rem .7rem;
        color: #315b86;
        background: #eef5fc;
        border-radius: 999px;
        font-size: .875rem;
        font-weight: 600;
        white-space: nowrap;
    }
    #accordFlows { display: grid; gap: .65rem; }
    #accordFlows .accordion-item {
        overflow: hidden;
        border: 1px solid #e5eaf0;
        border-radius: .65rem;
        box-shadow: 0 .1rem .4rem rgba(31, 45, 61, .035);
    }
    #accordFlows .accordion-button { padding: 1rem 1.15rem; font-weight: 600; }
    #accordFlows .accordion-button:not(.collapsed) {
        color: #174f86;
        background: #f3f8fd;
        box-shadow: inset 0 -1px 0 #e5eaf0;
    }
    #accordFlows .accordion-body { padding: 1.25rem; }
    #accordFlows .form-label { color: #45515e; font-size: .9rem; font-weight: 550; }
    #accordFlows .form-control, #accordFlows .form-select { min-height: 2.55rem; border-color: #d9e0e7; }
    #accordFlows .form-control:focus, #accordFlows .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
    }
    .file-btn {
        display: inline-block;
        padding: 9px 15px;
        color: #fff;
        background: var(--employee-accent);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
    }
    .file-btn:hover { background: #0b5ed7; }
    .file-name { margin-left: 10px; color: #555; font-size: 14px; }
    .employee-edit-actions {
        position: sticky;
        bottom: 0;
        z-index: 5;
        display: flex;
        justify-content: flex-end;
        gap: .6rem;
        padding: .85rem 1rem;
        margin-top: 1rem;
        background: rgba(255, 255, 255, .96);
        border: 1px solid #e5eaf0;
        border-radius: .65rem;
        box-shadow: 0 -.2rem .8rem rgba(31, 45, 61, .06);
        backdrop-filter: blur(8px);
    }
    @media (max-width: 575.98px) {
        .employee-edit-heading { align-items: flex-start; padding: 1rem; }
        #accordFlows .accordion-body { padding: .8rem; }
        .employee-edit-actions { margin-left: -.5rem; margin-right: -.5rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <div class="employee-edit-view">
    <div class="employee-edit-heading">
        <div>
            <h1>Edit Employee</h1>
            <p><?= esc(trim(($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? '') . ' ' . ($employee['last_name'] ?? ''))) ?></p>
        </div>
        <span class="employee-edit-number">No. <?= esc($employee['employee_no'] ?? '—') ?></span>
    </div>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (! empty($can_manage_login)): ?>
        <?php $loginAccount = $employee['login_account'] ?? null; ?>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h5 mb-1">Login Access</h2>
                    <?php if ($loginAccount): ?>
                        <div class="text-secondary">Account: <?= esc($loginAccount['email']) ?> · Status: <span class="badge text-bg-<?= strtolower($loginAccount['status']) === 'active' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($loginAccount['status'])) ?></span></div>
                    <?php else: ?>
                        <div class="text-secondary">No login account is linked. A setup link will be sent to <?= esc($employee['email_address'] ?: 'the employee work email') ?>.</div>
                    <?php endif; ?>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form method="post" action="<?= base_url('employee/account/' . (int) $employee['id'] . '/setup') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-primary"><?= $loginAccount ? (strtolower($loginAccount['status']) === 'active' ? 'Send Password Reset Link' : 'Resend Setup Link') : 'Create Login and Send Setup Link' ?></button>
                    </form>
                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#adminLoginCredentials" aria-expanded="false" aria-controls="adminLoginCredentials">Set Password as Admin</button>
                    <?php if ($loginAccount && strtolower($loginAccount['status']) === 'active'): ?>
                        <form method="post" action="<?= base_url('employee/account/' . (int) $employee['id'] . '/deactivate') ?>" onsubmit="return confirm('Deactivate this login account? Employee and account history will be retained.');">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger">Deactivate Login</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
            <div class="collapse border-top" id="adminLoginCredentials">
                <div class="card-body">
                    <p class="text-secondary small mb-3">Set or reset the employee’s password directly. They can sign in with it immediately.</p>
                    <form method="post" action="<?= base_url('employee/account/' . (int) $employee['id'] . '/credentials') ?>" class="row g-3 align-items-end" onsubmit="return confirm('Set this password for the employee and activate their login?');">
                        <?= csrf_field() ?>
                        <div class="col-12 col-md-5">
                            <label for="admin_login_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="admin_login_password" name="password" minlength="12" maxlength="128" autocomplete="new-password" required>
                        </div>
                        <div class="col-12 col-md-5">
                            <label for="admin_login_password_confirmation" class="form-label">Confirm password</label>
                            <input type="password" class="form-control" id="admin_login_password_confirmation" name="password_confirmation" minlength="12" maxlength="128" autocomplete="new-password" required>
                        </div>
                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Save Credentials</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="accordion" id="accordFlows">

                <!-- Employee Information-->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#info" aria-expanded="true" aria-controls="info">
                        <b>Employee Information</b>
                        </button>
                    </h2>
                    <div id="info" class="accordion-collapse collapse show" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">
                            <div class="row g-3 mb-3">
                                <div class="col-12 d-flex justify-content-center">
                                    <div class="p-2">
                                        <!-- <label class="form-label justify-content-center">Employee Photo</label> -->

                                        <div class="mb-2 text-center">
                                            <?php
                                            $photo = $employee['photo']; // filename from DB
                                            $uploadPath = WRITEPATH . 'uploads/employees/';
                                            $legacyUploadPath = FCPATH . 'public/uploads/employees/';
                                            $defaultImage = base_url('public/images/placeholder-profile-icon-8qmjk1094ijhbem9.png'); // default holder
                                            $photoUrl = $defaultImage;
                                            if (!empty($photo) && file_exists($uploadPath . $photo)) {
                                                $photoUrl = base_url('employee/photo/' . rawurlencode($photo));
                                            } elseif (!empty($photo) && file_exists($legacyUploadPath . $photo)) {
                                                $photoUrl = base_url('public/uploads/employees/' . rawurlencode($photo));
                                            }
                                            ?>
                                            <img id="photoPreview" src="<?= esc($photoUrl) ?>" alt="Employee Photo" style="width:150px;height:150px;object-fit:cover;"
                                            class="img-thumbnail">
                                        </div>
                                        
                                        <input type="file"
                                            id="photo"
                                            name="photo"
                                            accept="image/*"
                                            hidden>

                                        <label for="photo" class="file-btn">
                                        📷 Choose Photo
                                        </label>

                                        <span id="file-name" class="file-name d-none">No file chosen</span>

                                    </div>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">           
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="company_id" class="form-label">Company *</label>
                                        <div class="input-group mb-3">
                                            <select class="form-select" name="company_id" id="company_id" 
                                            style="width:100%"></select>
                                        </div>
                                    </div> 
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="emp_no" class="form-label">Employee No *</label>
                                        <input type="text" class="form-control" id="emp_no" name="emp_no" 
                                        value="<?=$employee['employee_no']?>" placeholder="EMP-000">
                                    </div>
                                </div>
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="bio_id" class="form-label">Bio ID</label>
                                        <input type="text" class="form-control" id="bio_id" name="bio_id" 
                                        value="<?=$employee['bio_id']?>" placeholder="">
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row g-3 mb-3">           
                                  
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Last *</label>
                                        <input type="text" class="form-control" id="last" name="last" 
                                        value="<?=$employee['last_name']?>">
                                    </div> 
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">First *</label>
                                        <input type="text" class="form-control" id="first" name="first" 
                                        value="<?=$employee['first_name']?>">
                                    </div>
                                </div>
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Middle</label>
                                        <input type="text" class="form-control" id="middle" name="middle" 
                                        value="<?=$employee['middle_name']?>">
                                    </div>
                                </div>
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Suffix</label>
                                        <!-- <input type="text" class="form-control" id="last" name="last" placeholder=""> -->
                                        <select class="form-control form-select" name="suffix" id="suffix">
                                        <option value="" selected></option>
                                        <option value="Jr">Jr</option>
                                        <option value="Sr">Sr</option>
                                        <option value="II">II</option>
                                        <option value="III">III</option>
                                        <option value="IV">IV</option>
                                        <option value="V">V</option>
                                        
                                        </select>
                                    </div> 
                                </div> 
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="nickname" class="form-label">Nickname</label>
                                        <input type="text" class="form-control" id="nickname" name="nickname" 
                                        value="<?=$employee['nickname']?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                        value="<?=$employee['date_of_birth']?>">
                                    </div> 
                                </div>
                                <div class="col-5 col-md-5">                                        
                                    <div class=" p-2">
                                        <label for="place_of_birth" class="form-label">Place of Birth</label>
                                        <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" 
                                        value="<?=$employee['place_of_birth']?>">
                                    </div>
                                </div>
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="height" class="form-label">Height</label>
                                        <input type="text" class="form-control" id="height" name="height" 
                                        value="<?=$employee['height']?>">
                                    </div>
                                </div>
                                <div class="col-2 col-md-2">                                        
                                    <div class=" p-2">
                                        <label for="weight" class="form-label">Weight</label>
                                        <input type="text" class="form-control" id="weight" name="weight" 
                                        value="<?=$employee['weight']?>">
                                    </div>
                                </div>                               
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="gender" class="form-label">Gender</label>
                                        <select class="form-select form-control" id="gender" name="gender">
                                            <option value="male" <?=($employee['gender']=='male')?'selected':''?>>Male</value>
                                            <option value="female" <?=($employee['gender']=='female')?'selected':''?>>Female</value>
                                            <option value="other" <?=($employee['gender']=='other')?'selected':''?>>Other</value>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="civil_status" class="form-label">Civil Status</label>
                                        <select class="form-select form-control" id="civil_status" name="civil_status">
                                            <option value="single" <?=($employee['civil_status']=='single')?'selected':''?>>Single</value>
                                            <option value="married" <?=($employee['civil_status']=='married')?'selected':''?>>Married</value>
                                            <option value="separated" <?=($employee['civil_status']=='separated')?'selected':''?>>Separated</value>
                                            <option value="widowed" <?=($employee['civil_status']=='widowed')?'selected':''?>>Widowed</value>
                                            <option value="divorced" <?=($employee['civil_status']=='divorced')?'selected':''?>>Divorced</value>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="nationality" class="form-label">Nationality</label>
                                        <input type="text" class="form-control" id="nationality" name="nationality" 
                                        value="<?=$employee['nationality']?>">
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="religion" class="form-label">Religion</label>
                                        <input type="text" class="form-control" id="religion" name="religion" 
                                        value="<?=$employee['religion']?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                        value="<?=$employee['phone_no']?>">
                                    </div> 
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="cellphone" class="form-label">Cellphone</label>
                                        <input type="text" class="form-control" id="cellphone" name="cellphone" 
                                        value="<?=$employee['cellphone_no']?>">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                        value="<?=$employee['email_address']?>">
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="address_1" class="form-label">Address 1</label>
                                        <input type="text" class="form-control" id="address_1" name="address_1" 
                                        value="<?=$employee['address_1']?>">
                                    </div> 
                                </div>
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="address_2" class="form-label">Address 2</label>
                                        <input type="text" class="form-control" id="address_2" name="address_2" 
                                        value="<?=$employee['address_2']?>">
                                    </div> 
                                </div>
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-12 col-md-12">                                        
                                    <div class=" p-2">
                                        <label for="spouse_name" class="form-label">Spouse Name</label>
                                        <input type="text" class="form-control" id="spouse_name" name="spouse_name" 
                                        value="<?=$employee['name_of_spouse']?>">
                                    </div> 
                                </div>
                            </div>

                            <div class="row g-3 mb-3">      
                                <div class="col-12 col-md-12">                                        
                                    <div class=" p-2">
                                        <label for="cellphone" class="form-label"><b>Name of Children</b></label>
                                        <?=view('employee/create-children',[])?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-12">
                                    <div class="p-3 border rounded h-100">  
                                        <h5 class="mb-3">In-case of Emergency</h5>
                                        <p class="small text-muted">Below is the info who to contact in-case of emergency.</p>                  
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class=" p-2">
                                                    <label for="contact_name" class="form-label">Name</label>
                                                    <input type="text" class="form-control" id="contact_name" name="contact_name" 
                                                    value="<?=$employee['emergency_contact_name']?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class=" p-2">
                                                    <label for="contact_relationship" class="form-label">Relationship</label>
                                                    <input type="text" class="form-control" id="contact_relationship" name="contact_relationship" 
                                                    value="<?=$employee['emergency_contact_relationship']?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class=" p-2">
                                                    <label for="contact_no" class="form-label">Contact No</label>
                                                    <input type="text" class="form-control" id="contact_no" name="contact_no" 
                                                    value="<?=$employee['emergency_contact_number']?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class=" p-2">
                                                    <label for="contact_address" class="form-label">Address</label>
                                                    <input type="text" class="form-control" id="contact_address" name="contact_address" 
                                                    value="<?=$employee['emergency_contact_address']?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Government Nos -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#nos" aria-expanded="false" aria-controls="nos">
                        <b>Government Nos</b>
                        </button>
                    </h2>
                    <div id="nos" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                                
                            <div class="row g-3 mb-3">           
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">SSS No</label>
                                        <input type="text" class="form-control" id="sss" name="sss" 
                                        value="<?=@$employee['gov_nos']['sss_no']?>">
                                    </div> 
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Philhealth No</label>
                                        <input type="text" class="form-control" id="philhealth" name="philhealth" 
                                        value="<?=@$employee['gov_nos']['philhealth_no']?>">
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Pag-ibig No</label>
                                        <input type="text" class="form-control" id="pagibig" name="pagibig" 
                                        value="<?=@$employee['gov_nos']['pag_ibig_no']?>">
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">TIN No</label>
                                        <input type="text" class="form-control" id="tin" name="tin" 
                                        value="<?=@$employee['gov_nos']['tin_no']?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">LTO License No</label>
                                        <input type="text" class="form-control" id="lto_no" name="lto_no" 
                                        value="<?=@$employee['gov_nos']['lto_no']?>">
                                    </div> 
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">LTO Expiration Date</label>
                                        <input type="date" class="form-control" id="lto_exp" name="lto_exp" 
                                        value="<?=@$employee['gov_nos']['lto_exp']?>">
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">PRC no</label>
                                        <input type="text" class="form-control" id="prc_no" name="prc_no" 
                                        value="<?=@$employee['gov_nos']['prc_no']?>">
                                    </div>
                                </div>
                                <div class="col-3 col-md-3">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">PRC Expiration Date</label>
                                        <input type="date" class="form-control" id="prc_exp" name="prc_exp" 
                                        value="<?=@$employee['gov_nos']['prc_exp']?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Educational Background -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#edu" aria-expanded="false" aria-controls="edu">
                        <b>Educational Background</b>
                        </button>
                    </h2>
                    <div id="edu" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                            
                            <div class="row g-3 mb-3">           
                                <div class="col-12 col-md-12">                                        
                                    <?=view('employee/create-edu',[])?>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

                <!--Skills-->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#skills" aria-expanded="false" aria-controls="skills">
                        <b>Skills</b>
                        </button>
                    </h2>
                    <div id="skills" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                            
                            <div class="row g-3 mb-3">           
                                <div class="col-12 col-md-12">                                        
                                    <?=view('employee/create-skills',[])?>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employee Training History -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#trainings" aria-expanded="false" aria-controls="trainings">
                        <b>Trainings</b>
                        </button>
                    </h2>
                    <div id="trainings" class="accordion-collapse collapse" data-bs-parent="#accordFlows">
                        <div class="accordion-body">
                            <?= view('employee/trainings_table', ['employee' => $employee]) ?>
                        </div>
                    </div>
                </div>

                <?php if (hasPageAccess('Performance Eval', 'read')): ?>
                <!-- Performance Evaluation History -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#performance-history" aria-expanded="false" aria-controls="performance-history">
                        <b>Performance Evaluation History</b>
                        </button>
                    </h2>
                    <div id="performance-history" class="accordion-collapse collapse" data-bs-parent="#accordFlows">
                        <div class="accordion-body">
                            <?php if (empty($employee['performance_reviews'])): ?>
                                <p class="text-secondary mb-0">No evaluations have been recorded for this employee.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped align-middle mb-0">
                                        <thead class="table-light"><tr><th>Period</th><th>Overall rating</th><th>Score</th><th>Status</th><th>Action</th></tr></thead>
                                        <tbody>
                                            <?php foreach ($employee['performance_reviews'] as $review): ?>
                                                <tr>
                                                    <td><?= esc($review['period_start']) ?> – <?= esc($review['period_end']) ?></td>
                                                    <td><?= esc($review['overall_rating'] ?? '—') ?></td>
                                                    <td><?= $review['overall_score'] !== null ? esc(number_format((float) $review['overall_score'], 2)) . ' / 5' : '—' ?></td>
                                                    <td><?= esc($review['status']) ?></td>
                                                    <td><a class="btn btn-sm btn-outline-primary" href="<?= base_url('performance_eval/view/' . (int) $review['id']) ?>">View</a></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Employment Details-->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#emp-details" aria-expanded="false" aria-controls="emp-details">
                        <b>Employment Details</b>
                        </button>
                    </h2>
                    <div id="emp-details" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                                
                            <div class="row g-3 mb-3">           
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Status</label>                                        
                                        <select class="form-control form-select" name="status" id="status">
                                            <option value="probationary" <?=(@$employee['employment_details']['status']=='probationary')?'selected':''?>>Probationary</option>
                                            <option value="regular" <?=(@$employee['employment_details']['status']=='regular')?'selected':''?>>Regular</option>
                                            <option value="contractual" <?=(@$employee['employment_details']['status']=='contractual')?'selected':''?>>Contractual</option>
                                            <option value="inactive" <?=(@$employee['employment_details']['status']=='inactive')?'selected':''?>>Inactive</option>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Date Hired</label>
                                        <input type="date" class="form-control" id="date_hired" name="date_hired" 
                                        value="<?=@$employee['employment_details']['date_hired']?>">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Regularization Date</label>
                                        <input type="date" class="form-control" id="reg_date" name="reg_date" 
                                        value="<?=@$employee['employment_details']['regularization_date']?>">
                                    </div>
                                </div>
                                
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="code" class="form-label">Department</label>                                        
                                        <select class="form-control form-select" name="department_id" id="department_id">
                                            <?php foreach ($departments as $key => $d) {?>
                                            <option value="<?=@$d['id']?>" <?=(@$employee['employment_details']['department_id']==$d['id'])?'selected':''?>><?=$d['code']?></option>
                                            <?php }?>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="position_id" class="form-label">Position</label>
                                        <select class="form-control form-select" name="position_id" id="position_id">
                                            <?php foreach ($positions as $key => $p) {?>
                                            <option value="<?=@$p['id']?>" <?=(@$employee['employment_details']['position_id']==$p['id'])?'selected':''?>><?= esc($p['name']) ?></option>
                                            <?php }?>
                                            
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="im_supervisor" class="form-label">Immediate Supervisor</label>
                                        <div class="input-group mb-3">
                                            <select class="form-select" id="im_supervisor" name="im_supervisor" 
                                            style="width:100%"></select>
                                        </div>
                                    </div>
                                </div>
                               
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-12 col-md-12">                                        
                                    <div class=" p-2">
                                        <label for="work_loc" class="form-label">Work Location</label>                                        
                                        <input type="text" class="form-control" id="work_loc" name="work_loc" 
                                        value="<?=@$employee['employment_details']['work_location']?>">
                                    </div> 
                                </div>
                               
                            </div>

                            <div class="row g-3 mb-3">           
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="emp_type" class="form-label">Employment Type</label>                                        
                                        <select class="form-select" id="emp_type" name="emp_type">
                                            <option value="full-time" <?=(@$employee['employment_details']['employment_type']=='full-time')?'selected':''?>>Full-time</option>
                                            <option value="part-time" <?=(@$employee['employment_details']['employment_type']=='part-time')?'selected':''?>>Part-time</option>
                                            
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="work_sked" class="form-label">Work Schedule</label>                                        
                                        <input type="text" class="form-control" id="work_sked" name="work_sked" 
                                        value="<?=@$employee['employment_details']['work_schedule']?>">
                                    </div> 
                                </div>
                               
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Compensation -->
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#compensation" aria-expanded="false" aria-controls="compensation">
                        <b>Compensation</b>
                        </button>
                    </h2>
                    <div id="compensation" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                                
                            <div class="row g-3 mb-3">           
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="pay_frequency" class="form-label">Pay Frequency</label>
                                        <select class="form-control form-select" name="pay_frequency" id="pay_frequency">
                                            <option value="weekly" <?=(@$employee['compensation']['pay_frequency']=='weekly')?'selected':''?>>Weekly</option>
                                            <option value="semi-monthly" <?=(@$employee['compensation']['pay_frequency']=='semi-monthly')?'selected':''?>>Semi-monthly</option>
                                            <option value="monthly" <?=(@$employee['compensation']['pay_frequency']=='monthly')?'selected':''?>>Monthly</option>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="tax_status" class="form-label">Tax Status</label>
                                        <select class="form-control form-select" name="tax_status" id="tax_status">
                                            <option value="single" <?=(@$employee['compensation']['tax_status']=='single')?'selected':''?>>Single</option>
                                            <option value="married" <?=(@$employee['compensation']['tax_status']=='married')?'selected':''?>>Married</option>
                                            <option value="with dependents" <?=(@$employee['compensation']['tax_status']=='with dependents')?'selected':''?>>With Dependents</option>
                                        </select>
                                    </div> 
                                </div>                                
                            </div>

                            <input type="hidden" id="basic_pay" value="<?= esc((string) ($employee['compensation']['basic_pay'] ?? '')) ?>">
                            <div class="row g-3 mb-3">    
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="rate" class="form-label">Salary Rate</label>
                                        <input type="number" class="form-control" id="rate" name="rate"
                                        value="<?=@$employee['compensation']['monthly_pay']?>">
                                    </div>
                                </div>  
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="pay_rate" class="form-label">Pay Rate</label>
                                        <select class="form-control form-select" id="pay_rate" name="pay_rate">
                                            <option value="Daily" <?= (($employee['compensation']['pay_rate'] ?? 'Monthly') === 'Daily') ? 'selected' : '' ?>>Daily</option>
                                            <option value="Monthly" <?= (($employee['compensation']['pay_rate'] ?? 'Monthly') === 'Monthly') ? 'selected' : '' ?>>Monthly</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4 col-md-4">                                        
                                    <div class=" p-2">
                                        <label for="bank_acc_no" class="form-label">Bank Account No</label>
                                        <input type="text" class="form-control" id="bank_acc_no" name="bank_acc_no" 
                                        value="<?=@$employee['compensation']['bank_acc_no']?>">
                                    </div>
                                </div>     
                            </div>


                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-12">                                        
                                    <div class=" p-2">
                                        <label for="" class="form-label"><b>Benefits</b></label>
                                        <?=view('employee/create-benefits',[])?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#government-loans" aria-expanded="false" aria-controls="government-loans">
                        <b>HDMF and SSS Loans</b>
                        </button>
                    </h2>
                    <div id="government-loans" class="accordion-collapse collapse" data-bs-parent="#accordFlows">
                        <div class="accordion-body">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <h3 class="h6 mb-0">Current Loan Balances</h3>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#printLoanLedgerModal">
                                    <i class="bi bi-printer me-1" aria-hidden="true"></i> Print Loan Ledger
                                </button>
                            </div>
                            <div class="table-responsive mb-4">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead><tr><th>Agency</th><th>Loan Type</th><th>Opening Balance</th><th>Balance Date</th><th>Paid to Date</th><th>Remaining Balance</th><th>Payment Details</th></tr></thead>
                                    <tbody>
                                        <?php foreach (($employee['government_loan_balances'] ?? []) as $loanType => $loan):
                                            $runningBalance = (float) $loan['opening'];
                                            $loanPayments = [];
                                            foreach (($employee['government_loan_history'] ?? []) as $payment) {
                                                $amount = (float) ($payment['category_payments'][$loanType] ?? 0);
                                                if ($amount <= 0) continue;
                                                $runningBalance = max(0, round($runningBalance - $amount, 2));
                                                $loanPayments[] = [
                                                    'period' => $payment['from'] . ' – ' . $payment['to'],
                                                    'amount' => $amount,
                                                    'remaining' => $runningBalance,
                                                ];
                                            }
                                        ?>
                                            <tr>
                                                <td><?= esc($loan['agency']) ?></td>
                                                <td><?= esc($loan['label']) ?></td>
                                                <td class="text-end"><?= esc(number_format((float) $loan['opening'], 2)) ?></td>
                                                <td><?= esc($loan['effective_date'] ?: '—') ?></td>
                                                <td class="text-end"><?= esc(number_format((float) $loan['paid'], 2)) ?></td>
                                                <td class="text-end fw-semibold"><?= esc(number_format((float) $loan['remaining'], 2)) ?></td>
                                                <td>
                                                    <details>
                                                        <summary class="text-primary" style="cursor: pointer;">View payments (<?= count($loanPayments) ?>)</summary>
                                                        <?php if ($loanPayments !== []): ?>
                                                            <div class="table-responsive mt-2">
                                                                <table class="table table-sm table-bordered mb-0">
                                                                    <thead><tr><th>Payroll Period</th><th class="text-end">Payment</th><th class="text-end">Balance After</th></tr></thead>
                                                                    <tbody>
                                                                        <?php foreach ($loanPayments as $loanPayment): ?>
                                                                            <tr>
                                                                                <td><?= esc($loanPayment['period']) ?></td>
                                                                                <td class="text-end"><?= esc(number_format($loanPayment['amount'], 2)) ?></td>
                                                                                <td class="text-end"><?= esc(number_format($loanPayment['remaining'], 2)) ?></td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="small text-secondary mt-1">No payments recorded for this loan.</div>
                                                        <?php endif; ?>
                                                    </details>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <h3 class="h6">Payroll Repayment History</h3>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Payroll Period</th>
                                            <th colspan="3" class="text-center">SSS</th><th rowspan="2">SSS Total</th>
                                            <th colspan="3" class="text-center">HDMF</th><th rowspan="2">HDMF Total</th>
                                        </tr>
                                        <tr><th>Calamity</th><th>Salary</th><th>Emergency</th><th>Multi-Purpose</th><th>Calamity</th><th>Safe</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (($employee['government_loan_history'] ?? []) as $payment):
                                            $categoryPayments = $payment['category_payments'];
                                            $sssTotal = (float) $categoryPayments['sss_calamity'] + (float) $categoryPayments['sss_salary'] + (float) $categoryPayments['sss_emergency'];
                                            $hdmfTotal = (float) $categoryPayments['hdmf_multi_purpose'] + (float) $categoryPayments['hdmf_calamity'] + (float) $categoryPayments['hdmf_safe'];
                                        ?>
                                            <tr>
                                                <td><?= esc($payment['from'] . ' – ' . $payment['to']) ?></td>
                                                <?php foreach (['sss_calamity', 'sss_salary', 'sss_emergency'] as $loanType): ?><td class="text-end"><?= esc(number_format((float) $categoryPayments[$loanType], 2)) ?></td><?php endforeach; ?>
                                                <td class="text-end fw-semibold"><?= esc(number_format($sssTotal, 2)) ?></td>
                                                <?php foreach (['hdmf_multi_purpose', 'hdmf_calamity', 'hdmf_safe'] as $loanType): ?><td class="text-end"><?= esc(number_format((float) $categoryPayments[$loanType], 2)) ?></td><?php endforeach; ?>
                                                <td class="text-end fw-semibold"><?= esc(number_format($hdmfTotal, 2)) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($employee['government_loan_history'])): ?><tr><td colspan="9" class="text-center text-secondary">No government loan repayments have been recorded.</td></tr><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <?php $caLedger = $employee['ca_ledger'] ?? ['approved_issued' => 0, 'paid' => 0, 'remaining' => 0, 'transactions' => []]; ?>
                            <h3 class="h6 mt-4">Cash Advance Ledger</h3>
                            <p class="small text-secondary">Approved CAs are counted as advances. Payroll CA payments are recorded as repayments.</p>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4"><div class="border rounded p-2 h-100"><div class="small text-secondary">Approved CAs</div><div class="fw-semibold"><?= esc(number_format((float) $caLedger['approved_issued'], 2)) ?></div></div></div>
                                <div class="col-md-4"><div class="border rounded p-2 h-100"><div class="small text-secondary">Payroll Payments</div><div class="fw-semibold"><?= esc(number_format((float) $caLedger['paid'], 2)) ?></div></div></div>
                                <div class="col-md-4"><div class="border rounded p-2 h-100"><div class="small text-secondary">Remaining CA Balance</div><div class="fw-semibold"><?= esc(number_format((float) $caLedger['remaining'], 2)) ?></div></div></div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered align-middle mb-0">
                                    <thead><tr><th>Date</th><th>Transaction</th><th>Details</th><th class="text-end">Amount</th><th class="text-end">Running Balance</th></tr></thead>
                                    <tbody>
                                        <?php foreach (($caLedger['transactions'] ?? []) as $transaction): ?>
                                            <tr>
                                                <td><?= esc($transaction['date']) ?></td>
                                                <td><?= esc($transaction['type']) ?></td>
                                                <td><?= esc($transaction['details']) ?></td>
                                                <td class="text-end <?= (float) $transaction['amount'] < 0 ? 'text-success' : '' ?>">
                                                    <?= (float) $transaction['amount'] < 0 ? '−' : '+' ?><?= esc(number_format(abs((float) $transaction['amount']), 2)) ?>
                                                </td>
                                                <td class="text-end fw-semibold"><?= esc(number_format((float) $transaction['balance'], 2)) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php if (empty($caLedger['transactions'])): ?><tr><td colspan="5" class="text-center text-secondary">No approved CAs or payroll payments have been recorded.</td></tr><?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#others" aria-expanded="false" aria-controls="others">
                        <b>Others</b>
                        </button>
                    </h2>
                    <div id="others" class="accordion-collapse collapse" data-bs-parent="#accordFlows" style="">
                        <div class="accordion-body">                                
                            <div class="row g-3 mb-3">           
                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="" class="form-label">Sick Leave Balance</label>
                                        <input type="text" class="form-control" id="" name="" 
                                        value="<?=@$employee['remaining_leaves']['total_leaves_sl']?>" disabled>
                                    </div> 
                                </div>

                                <div class="col-6 col-md-6">                                        
                                    <div class=" p-2">
                                        <label for="" class="form-label">Vacation Leave Balance</label>
                                        <input type="text" class="form-control" id="" name="" 
                                        value="<?=@$employee['remaining_leaves']['total_leaves_vl']?>" disabled>
                                    </div> 
                                </div>
                                                                
                            </div>

                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    

 



    <div class="employee-edit-actions">
        <a href="<?= base_url('employee') ?>" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-success btnSave <?=GotAccess('Employee',0,0,1)?>">Save Changes</button>
    </div>
    </div>

    <div class="modal fade" id="printLoanLedgerModal" tabindex="-1" aria-labelledby="printLoanLedgerTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="printLoanLedgerTitle">Print Loan Ledger</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('employee/loan-ledger-pdf/' . (int) $employee['id']) ?>" method="get" target="_blank">
                    <div class="modal-body">
                        <p class="small text-secondary">Choose one or more loan types to include in the PDF.</p>
                        <div class="row g-2">
                            <?php foreach ([
                                'sss_calamity' => 'SSS Calamity',
                                'sss_salary' => 'SSS Salary',
                                'sss_emergency' => 'SSS Emergency',
                                'hdmf_multi_purpose' => 'HDMF Multi-Purpose',
                                'hdmf_calamity' => 'HDMF Calamity',
                                'hdmf_safe' => 'HDMF Safe',
                                'ca' => 'CA (Cash Advance)',
                            ] as $loanType => $loanLabel): ?>
                                <div class="col-sm-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="loan_types[]" value="<?= esc($loanType) ?>" id="print_loan_<?= esc($loanType) ?>" checked>
                                        <label class="form-check-label" for="print_loan_<?= esc($loanType) ?>"><?= esc($loanLabel) ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-printer me-1" aria-hidden="true"></i> Open Printable PDF</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<?= $this->endSection() ?>




<?= $this->section('scripts') ?>
<script>
    $(function(){
        /*$('#date_hired').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#reg_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });  
        $('#date_of_birth').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });  
        $('#lto_exp').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        }); 
        $('#prc_exp').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });  */ 
    });

    $(document).ready(function() {
        if (window.location.hash === '#trainings') {
            const trainingsAccordion = document.getElementById('trainings');
            if (trainingsAccordion && window.bootstrap) {
                bootstrap.Collapse.getOrCreateInstance(trainingsAccordion, { toggle: false }).show();
                setTimeout(() => trainingsAccordion.scrollIntoView({ behavior: 'smooth', block: 'start' }), 150);
            }
        }

        $('#addTrainingRow').on('click', function() {
            $('#trainingTable .training-empty').remove();
            const newRow = document.getElementById('trainingRowTemplate').content.firstElementChild.cloneNode(true);
            $('#trainingTable tbody').append(newRow);
        });
        $('#trainingTable').on('click', '.remove-training', function() {
            $(this).closest('tr').remove();
            if ($('#trainingTable tbody tr').length === 0) {
                $('#trainingTable tbody').append('<tr class="training-empty"><td colspan="11" class="text-center text-secondary py-4">No training records yet.</td></tr>');
            }
        });

        $('#company_id').select2({
            placeholder: 'Search or select a company',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("companies/get-companies")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(company => ({
                        id: company.id,
                        text: company.company_code
                    }))
                    };
                },
                cache: true
            }
        });
        var defaultClient= new Option('<?=@$employee['company']['company_code']?>', '<?=@$employee['company']['id']?>', true, true);
        $('#company_id').append(defaultClient).trigger('change');

        $('#im_supervisor').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("employee/get-employees")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(user => ({
                        id: user.id,
                        text: user.fullname
                    }))
                    };
                },
                cache: true
            }
        });
        var defaultClient= new Option('<?=@$employee['employment_details']['immediate_supervisor']['first_name'] ." ". @$employee['employment_details']['immediate_supervisor']['last_name']?>', '<?=@$employee['employment_details']['immediate_supervisor']['id']?>', true, true);
        $('#im_supervisor').append(defaultClient).trigger('change');

        $('#suffix').val('<?=$employee['suffix']?>');            
        $('#photo').on('change', function() {

        console.log("Photo is being replaced!");
            const file = this.files[0];
            console.log("File", file);
            if(file) {
                const reader = new FileReader();
                reader.onload = function(e) {

                    console.log('e', e.target.result);
                    $('#photoPreview').attr('src', e.target.result); // update preview
                }
                reader.readAsDataURL(file); // read the file as base64
            }
        });
            
       
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');
            
            //Push employee information
            var emp = [];

            emp.push({ name: "company_id", value: $("#company_id").val()});
            emp.push({ name: "employee_no", value: $("#emp_no").val()});
            emp.push({ name: "bio_id", value: $("#bio_id").val()});
            emp.push({ name: "suffix", value: $("#suffix").val()});
            emp.push({ name: "last_name", value: $("#last").val()});            
            emp.push({ name: "middle_name", value: $("#middle").val()});
            emp.push({ name: "first_name", value: $("#first").val()});
            emp.push({ name: "nickname", value: $("#nickname").val()});
            emp.push({ name: "date_of_birth", value: $("#date_of_birth").val()});
            emp.push({ name: "place_of_birth", value: $("#place_of_birth").val()});
            emp.push({ name: "gender", value: $("#gender").val()});
            emp.push({ name: "civil_status", value: $("#civil_status").val()});
            emp.push({ name: "nationality", value: $("#nationality").val()});
            emp.push({ name: "religion", value: $("#religion").val()});
            emp.push({ name: "phone_no", value: $("#phone").val()});
            emp.push({ name: "cellphone_no", value: $("#cellphone").val()});
            emp.push({ name: "email_address", value: $("#email").val()});
            emp.push({ name: "name_of_spouse", value: $("#spouse_name").val()});
            emp.push({ name: "height", value: $("#height").val()});
            emp.push({ name: "weight", value: $("#weight").val()});
            emp.push({ name: "address_1", value: $("#address_1").val()});
            emp.push({ name: "address_2", value: $("#address_2").val()});
            emp.push({ name: "emergency_contact_name", value: $("#contact_name").val()});
            emp.push({ name: "emergency_contact_relationship", value: $("#contact_relationship").val()});
            emp.push({ name: "emergency_contact_no", value: $("#contact_no").val()});
            emp.push({ name: "emergency_contact_address", value: $("#contact_address").val()});
            
            
            let rows = [];

            //Push children
            $('#childrenTable tbody tr').each(function() {
                const row = $(this);

                if (row.find('.name').text().trim() != ''){
                    rows.push({
                        id: row.data('id'),                    
                        name: row.find('.name').text().trim(),
                        
                    });
                }
               
            });

            //Push emergency contact
            emp.push({ name: "name_of_children", value: rows});
            emp.push({ name: "emergency_contact_name", value: $("#contact_name").val()});
            emp.push({ name: "emergency_contact_relationship", value: $("#contact_relationship").val()});
            emp.push({ name: "emergency_contact_number", value: $("#contact_no").val()});
            emp.push({ name: "emergency_contact_address", value: $("#contact_address").val()});

            //Push government numbers
            rows=[];
            rows.push({name: "sss_no", value: $("#sss").val()});
            rows.push({name: "philhealth_no", value: $("#philhealth").val()});
            rows.push({name: "pag_ibig_no", value: $("#pagibig").val()});
            rows.push({name: "tin_no", value: $("#tin").val()});
            rows.push({name: "lto_no", value: $("#lto_no").val()});
            rows.push({name: "lto_exp", value: $("#lto_exp").val()});
            rows.push({name: "prc_no", value: $("#prc_no").val()});
            rows.push({name: "prc_exp", value: $("#prc_exp").val()});
            emp.push({ name: "gov_nos", value: rows});

            rows=[];
            //Push edu background
            $('#eduTable tbody tr').each(function() {
                const row = $(this);
                

                if (row.find('.school').text().trim() != ''){
                    rows.push({
                        id: row.data('id'), 
                        level: row.find('.level-select').val(),                   
                        school: row.find('.school').text().trim(),
                        course: row.find('.course').text().trim(),
                        year_attended: row.find('.year_attended').text().trim(),
                    });
                }
                
            });     emp.push({ name: "edu_background", value: rows});

            rows=[];
            //Push skills
            $('#skillsTable tbody tr').each(function() {
                const row = $(this);
                
                if (row.find('.skill').text().trim() != ''){
                    rows.push({
                        id: row.data('id'),                                        
                        skill: row.find('.skill').text().trim(),                    
                    });
                }
                
            }); emp.push({ name: "skills", value: rows});

            rows=[];
            $('#trainingTable tbody tr:not(.training-empty)').each(function() {
                const row = $(this);
                const title = row.find('.training-title').val().trim();
                if (title !== '') {
                    rows.push({
                        id: row.attr('data-id'),
                        training_title: title,
                        provider: row.find('.training-provider').val().trim(),
                        category: row.find('.training-category').val().trim(),
                        start_date: row.find('.training-start').val(),
                        end_date: row.find('.training-end').val(),
                        duration_hours: row.find('.training-hours').val(),
                        delivery_type: row.find('.training-delivery').val(),
                        status: row.find('.training-status').val(),
                        certificate_url: row.find('.training-certificate').val().trim(),
                        notes: row.find('.training-notes').val().trim()
                    });
                }
            });
            emp.push({ name: "trainings", value: rows});

            rows=[];
            //Push employment details
            rows.push({name: "status", value: $("#status").val()});
            rows.push({name: "date_hired", value: $("#date_hired").val()});
            rows.push({name: "regularization_date", value: $("#reg_date").val()});
            rows.push({name: "department_id", value: $("#department_id").val()});
            rows.push({name: "position_id", value: $("#position_id").val()});
            rows.push({name: "immediate_supervisor", value: $("#im_supervisor").val()});
            rows.push({name: "work_location", value: $("#work_loc").val()});
            rows.push({name: "employment_type", value: $("#emp_type").val()});
            rows.push({name: "work_schedule", value: $("#work_sked").val()});
            emp.push({ name: "emp_details", value: rows});

            rows=[];
            //Push compensation
            rows.push({name: "pay_frequency", value: $("#pay_frequency").val()});
            rows.push({name: "tax_status", value: $("#tax_status").val()});
            rows.push({name: "basic_pay", value: $("#basic_pay").val()});
            rows.push({name: "monthly_pay", value: $("#rate").val()});
            rows.push({name: "pay_rate", value: $("#pay_rate").val()});
            rows.push({name: "bank_acc_no", value: $("#bank_acc_no").val()});
            emp.push({ name: "compensation", value: rows});

            rows=[];
            //Push benefits
            $('#benefitsTable tbody tr').each(function() 
            {
                const row = $(this);
               
                rows.push({
                    id: row.data('id'),                                        
                    name: row.find('.name').text().trim(),        
                    frequency: row.find('.frequency-select').val(),   
                    amount: row.find('.amount').text().trim(),               
                });
                
            }); emp.push({ name: "benefits", value: rows});


            let formData = new FormData();

            // Append your employee JSON
            formData.append('employee_data', JSON.stringify(emp));

            // Append photo file
            let photoFiles = $('#photo')[0].files;
            console.log('Photo File', photoFiles[0]);

            if (photoFiles.length > 0) {
                console.log('Photo File is not empty');
                formData.append('photo', photoFiles[0]);
                // formData.append('photo', photoFile);
            }    

            console.log("Employee (edit mode)",emp);
            $.ajax({
                url: "<?= base_url('employee/update/'.$employee['id']); ?>",
                method: "POST",
                processData: false,
                contentType: false,                
                data:formData,
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('employee/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg.photo);
                    }
                }
            });
        });
    

        

        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });
 
        // Add new row
        $('#addRowBtn-children').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td width="5%"><input type="checkbox" class="row-check"></td>
                <td width="5%" class="d-none">—</td>
                <td width="90%" contenteditable="true" class="name"></td>                
            </tr>`;

            $('#childrenTable tbody').prepend(newRow);
            // initSelect2();
        });

        $('#addRowBtn-benefits').click(function() 
        {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td width="5%"><input type="checkbox" class="row-check"></td>
                <td width="5%" class="d-none">—</td>
                <td width="30%" contenteditable="true" class="name"></td>    
                <td width="30%" contenteditable="true">${createFrequencyDropdown()}</td>    
                <td width="30%" contenteditable="true" class="amount"></td>                
            </tr>`;

            $('#benefitsTable tbody').prepend(newRow);
            // initSelect2();
        });

        $('#addRowBtn-skills').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td width="5%"><input type="checkbox" class="row-check"></td>
                <td width="5%" class="d-none">—</td>
                <td width="90%" contenteditable="true" class="skill"></td>    
                              
            </tr>`;

            $('#skillsTable tbody').prepend(newRow);
            // initSelect2();
        });

        $('#addRowBtn-edu').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td width="5%"><input type="checkbox" class="row-check"></td>
                <td width="5%" class="d-none">—</td>
                <td width="30%">${createLevelDropdown()}</td>    
                <td width="20%" contenteditable="true" class="school"></td>    
                <td width="30%" contenteditable="true" class="course"></td>  
                <td width="20%" contenteditable="true" class="year_attended"></td>    
                              
            </tr>`;

            $('#eduTable tbody').prepend(newRow);
            initSelect2();
        });

        // Delete selected rows
        $('#deleteSelectedBtn-children').click(function() {
            let selectedIds = [];

            $('#childrenTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—') selectedIds.push(id);
                else $(this).remove();
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('employee/delete-selected-children'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData('<?=$employee['id']?>');
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $('#deleteSelectedBtn-benefits').click(function() {
            let selectedIds = [];

            $('#benefitsTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—') selectedIds.push(id);
                else $(this).remove();
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('employee/delete-selected-benefits'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData('<?=$employee['id']?>');
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $('#deleteSelectedBtn-skills').click(function() {
            let selectedIds = [];

            $('#skillsTable tbody tr').each(function() {
            if ($(this).find('.row-check').is(':checked')) {
                let id = $(this).data('id');
                if (id !== '—') selectedIds.push(id);
                else $(this).remove();
            }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('employee/delete-selected-skills'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData('<?=$employee['id']?>');
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $('#deleteSelectedBtn-edu').click(function() {
            let selectedIds = [];

            $('#eduTable tbody tr').each(function() {
                if ($(this).find('.row-check').is(':checked')) {
                    let id = $(this).data('id');
                    if (id !== '—') selectedIds.push(id);
                    else $(this).remove();
                }
            });

            if (selectedIds.length === 0) {
                alert('Please select rows to delete.');
                return;
            }

            if (!confirm('Delete selected rows?')) return;

            $.ajax({
            url: "<?= base_url('employee/delete-selected-edu'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    loadData('<?=$employee['id']?>');
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });
    });

    
    function loadData(id=null) {
        console.log("Employee",id);

        //populate edu background
        $.getJSON("<?= base_url('employee/fetch-edu')?>",{employee_id:id}, function(data) {

            console.log ("Edu", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td width="5%"><input type="checkbox" class="row-check"></td>
                    <td class="d-none">${row.id}</td>
                    <td class="w-30">${createLevelDropdown(row.level)}</td>
                    <td contenteditable="true" class="w-30 school">${row.school}</td> 
                    <td contenteditable="true" class="w-30 course">${row.course}</td>
                    <td contenteditable="true" class="w-20 year_attended">${row.year_attended}</td>                    
                </tr>`
            });

            $('#eduTable tbody').html(html);            
            
        });

        //populate skills
        $.getJSON("<?= base_url('employee/fetch-skills')?>",{employee_id:id}, function(data) {

            console.log ("Skills", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td width="5%"><input type="checkbox" class="row-check"></td>
                    <td class="d-none">${row.id}</td>
                    <td contenteditable="true" class="w-90 skill">${row.skill}</td> 
                </tr>`
            });

            $('#skillsTable tbody').html(html);            
            
        });

        //populate benefits
        $.getJSON("<?= base_url('employee/fetch-benefits')?>",{employee_id:id}, function(data) {

            console.log ("Benefits", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td width="5%"><input type="checkbox" class="row-check"></td>
                    <td class="d-none">${row.id}</td>
                    <td contenteditable="true" class="name">${row.name}</td> 
                    <td>${createFrequencyDropdown(row.frequency)}</td> 
                    <td contenteditable="true" class="amount">${row.amount}</td> 
                </tr>`
            });

            $('#benefitsTable tbody').html(html);            
            
        });

        

        
    }
    loadData('<?=$employee['id']?>');

    
    
    function createLevelDropdown(selectedId = null) {
        return `<select class="form-control form-select form-select-sm level-select" data-defaule="${selectedId ?? ''}">
        <option value="secondary" ${selectedId === 'secondary' ? 'selected' : ''} >Secondary</option>
        <option value="vocational" ${selectedId === 'vocational' ? 'selected' : ''}>Vocational</option>
        <option value="college" ${selectedId === 'college' ? 'selected' : ''}>College</option>
        <option value="masteral" ${selectedId === 'masteral' ? 'selected' : ''}>Masteral</option>
        </select>`;
    }   
    
    function createFrequencyDropdown(selectedId = null) {
        return `<select class="form-control form-select form-select-sm frequency-select" data-selected="${selectedId ?? ''}">
        <option value="daily" ${selectedId === 'daily' ? 'selected' : ''}>Daily</option>
        <option value="weekly" ${selectedId === 'weekly' ? 'selected' : ''}>Weekly</option>
        <option value="semi-monthly" ${selectedId === 'semi-monthly' ? 'selected' : ''}>Semi-monthly</option>
        <option value="monthly" ${selectedId === 'monthly' ? 'selected' : ''}>Monthly</option>
        </select>`;
    } 
    

    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        

        
    }

    




</script>
<?= $this->endSection() ?>

