<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>




<?php
// echo "<pre>";
//     var_dump(session()->get() );
//     echo "</pre>";
//     die();
?>

    <form action="" method="post" id="userForm">
        <div class="row g-3 mb-3">
            <!-- Left column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->

                    <div class="row mb-3">
                        <label for="fullname" class="col-sm-4 col-form-label">Full Name</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="fullname" name="fullname" value="<?=$user['fullname']?>" placeholder="Enter fullname">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8">
                          <input type="text" class="form-control" id="username" name="username" value="<?=$user['username']?>" placeholder="Enter username">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="email" class="col-sm-4 col-form-label">Email</label>
                        <div class="col-sm-8">
                          <input type="email" class="form-control" id="email" name="email" value="<?=$user['email']?>" placeholder="Enter email">
                        </div>
                    </div>
                    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
                    <div class="row mb-3">
                        <label for="status" class="col-sm-4 col-form-label">Status</label>
                        <div class="col-sm-8">
                            <select id="status" name="status" class="form-select">
                                <option value="active" <?=('active'==$user['status'])?'selected':''?>>Active</option>
                                <option value="inactive" <?=('inactive'==$user['status'])?'selected':''?>>Inctive</option>
                            </select>
                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>

            <!-- Right column -->
            <div class="col-12 col-md-6">
                <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                    <div class="row mb-3">
                        <label for="company_id" class="col-sm-4 col-form-label">Company *</label>
                        <div class="col-sm-8">
                            <select class="form-select" name="company_id" id="company_id" 
                            style="width:100%"></select>
                        </div>
                    </div>

                    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
                    <div class="row mb-3">
                        <label for="username" class="col-sm-4 col-form-label">Role</label>
                        <div class="col-sm-8">
                          <!-- <input type="text" class="form-control" id="username" name="username" placeholder="Enter username"> -->
                          <!-- <label for="role" class="form-label">Status</label> -->
                            <select id="role" name="role" class="form-select">

                                <?php foreach ($roles as $key => $value) {?>
                                    <option value="<?=$value['id']?>" <?=($value['id']==$user['role_id'])?'selected':''?>><?=$value['name']?></option>
                                <?php }?>

                            </select>
                        </div>
                    </div>
                    <?php }?>

                    <div class="row mb-3">
                        <label for="passwrd" class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8">
                          <input type="password" class="form-control" id="passwrd" name="passwrd" placeholder="">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label for="verify_pass" class="col-sm-4 col-form-label">Verify Password</label>
                        <div class="col-sm-8">
                          <input type="password" class="form-control" id="verify_pass" name="verify_pass" placeholder="">
                        </div>
                    </div>
                    
                    <div class="row mb-3"><div class="col-sm-12"><p class="small text-muted">NOTE: Leave password field empty if no changes have been made.</p></div></div>
                </div>
            </div>
        </div>

        <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
        <div class="row g-3 pb-3">
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100 d-flex flex-column justify-content-between">
                    <h5 class="mb-3">Payroll Access Type</h5>
                    <p class="small text-muted">Assign which payroll generation this user can access.</p>
                    
                    <div class="row p-3">
                        <div class="form-check col-md-4">
                            <input class="form-check-input" type="checkbox" value="weekly" 
                            <?=(in_array('weekly',$user['payroll_access_type']))?'checked':''?>
                            id="payroll_type" name="payroll_type">
                            <label class="form-check-label" for="">
                                Weekly
                            </label>
                        </div>
                        <div class="form-check col-md-4">
                            <input class="form-check-input" type="checkbox" value="bi-monthly" 
                            <?=(in_array('bi-monthly',$user['payroll_access_type']))?'checked':''?>
                            id="payroll_type" name="payroll_type">
                            <label class="form-check-label" for="">
                                Bi-monthly
                            </label>
                        </div>
                        <div class="form-check col-md-4">
                            <input class="form-check-input" type="checkbox" value="13th month" 
                            <?=(in_array('13th month',$user['payroll_access_type']))?'checked':''?>
                            id="payroll_type" name="payroll_type">
                            <label class="form-check-label" for="">
                                13ᵗʰ Month
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
    </form>
    
    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3 border rounded h-100">
                <h5 class="mb-3">Access Rights</h5>
                <p class="small text-muted">Below you can grant user role's access rights to all pages.</p>
                                     
                <?=view('users/create-priv',[])?> 
            </div>
        </div>
    </div>
    <?php }?>


    <br />
    <button type="submit" class="btn btn-success btnSave">Save</button>
    <?php if(session()->get('role_id')==1 || session()->get('role_id')==4){      ?>
        <a href="<?= base_url('users') ?>" class="btn btn-secondary">Cancel</a>
    <?php }else{?>
        <a href="<?= base_url('') ?>" class="btn btn-secondary">Cancel</a>
    <?php }?>
    

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(function(){
    });

    $(document).ready(function() {   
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
        var defaultCompany= new Option('<?=@$user['company']['company_code']?>', '<?=@$user['company']['id']?>', true, true);
        $('#company_id').append(defaultCompany).trigger('change');


        $('#role').on('change', function() {
            console.log("Role has changed to "+ $(this).val());

            
            if ($(this).val() == 1 || ($(this).val() == 2)){
                $('.access-right-select').val(  'read/write' ).trigger("change");
            }else if ($(this).val() == 3){
                $('.access-right-select').val(  'read' ).trigger("change");
            }else if ($(this).val() == 5){
                $('.access-right-select').val(  'none' ).trigger("change");
            }
            
            
            
        });
        
        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save access rights
            let rows = [];
            $('#accessrightTable tbody tr').each(function() {
                const row = $(this);
                rows.push({                    
                    form: row.find('.form').text().trim(),
                    access_right: row.find('.access-right-select').val(),
                   
                });
            }); 

            var user = $('#userForm').serializeArray();
            user.push({ name: "access_rights", value: rows});

            //consolidate payroll_types
            const payrollTypes = user
            .filter(item => item.name === "payroll_type")
            .map(item => item.value);

            
            // remove them from original array
            const clean = user.filter(item => item.name !== "payroll_type");

            user=clean;
           


            user.push({ name:"payroll_type",value:payrollTypes});
            console.log("User", user);

            

            $.ajax({
                url: "<?= base_url('users/update/'.$user['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(user),
                success: function(res) {
                    console.log("res",res);

                    if (res.status === 'success') {
                        console.log("success");

                        <?php if (session()->get('role_id')==1 || session()->get('role_id')==4){  ?>
                            window.location.href = "<?= base_url('users/'); ?>";
                        <?php }else{ ?>
                            alert('The system will log you out in order for the changes to take effect.');
                            window.location.href = "<?= base_url('logout/'); ?>";
                        <?php }?>
                    } else {
                        alert('Save failed.');
                    }
                }
            });
        });
        
        
        <?php
        $access_rights = unserialize($user['access_rights']);
        ?>

        //Populate access right table with pages
        <?php foreach ($forms as $key => $form) {?>
            var newRow = `<tr data-id="—" class="new-row">`;
                newRow += `<td contenteditable="false" class="form"><?=$form['name']?></td>`;      
                
                
                <?php
                if (!empty($access_rights)){
                    foreach ($access_rights as $key2 => $ac) {
                        if ($form['name']==$ac->form){
                            ?>
                                newRow += `<td>${createDropdown('<?=@$ac->access_right?>')}</td>`;
                            <?php
                        }else{
                            ?>
                            // newRow += `<td></td>`;
                            <?php
                        }
                    }
                }else{?>
                    newRow += `<td>${createDropdown()}</td>`;
                <?php }
                ?>
                
                newRow += `</tr>`;
            $('#accessrightTable tbody').prepend(newRow);
        <?php }?>
    });
 
    function createDropdown(selectedValue = '') {
        let html = `<select class="form-select form-select-sm access-right-select">`;
        
        html += `<option value="none" ${'none' === selectedValue ? 'selected' : ''}>None</option>`;
        html += `<option value="read" ${'read' === selectedValue ? 'selected' : ''}>Read</option>`;
        html += `<option value="read/write" ${'read/write' === selectedValue ? 'selected' : ''}>Read/Write</option>`;
        
        html += `</select>`;
        return html;
    }  

</script>
<?= $this->endSection() ?>


