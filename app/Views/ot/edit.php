<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  
</style>
<?= $this->endSection() ?> 

<?= $this->section('content') ?>
    <form action="" method="post" id="otForm">
        <div class="row g-3 mb-3 d-none">
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=$ot['doc_no']?>"
                                placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=$ot['rev_no']?>"
                                placeholder="Enter revision no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label> 
                                <input type="date" id="effectivity_date" name="effectivity_date" class="form-control" 
                                value="<?=$ot['effectivity_date']?>">   
                                
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >
            <div class="col-12 col-md-12"> 
                <div class="p-1">    
                    <div class="row">       
                        <div class="col-md-4">  
                            <div class="p-2">
                                <label for="employee_name" class="form-label">Employee Name</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="employee_name" id="employee_name" style="width:100%">
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= (int) $employee['id'] ?>" <?= (int) $employee['id'] === (int) $ot['employee_id'] ? 'selected' : '' ?>><?= esc(trim(($employee['last_name'] ?? '') . ', ' . ($employee['first_name'] ?? '') . ' ' . ($employee['middle_name'] ?? ''))) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">  
                            <div class="p-2">
                                <label for="employee_no" class="form-label">Employee No.</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="employee_no" style="width:100%" readonly />
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">  
                            <div class="p-2">
                                <label for="contact_no" class="form-label">Contact No.</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="contact_no" style="width:100%" readonly />
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">  
                            <div class="p-2">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="email" style="width:100%" readonly />
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">  
                <div class="p-1">  
                    <div class="row">
                        <div class="col-md-4">
                            <div class="p-1">
                                <label for="department" class="form-label">Department</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="department" style="width:100%" readonly />
                                    
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-md-4">  
                            <div class="p-1">
                                <label for="position" class="form-label">Position</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="position" style="width:100%" readonly />
                                    
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">  
                            <div class="p-1">
                                <label for="supervisor" class="form-label">Supervisor</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="" 
                                    id="supervisor" style="width:100%" readonly />
                                </div>
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="accordion" id="detailsAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#details">
                    OT Details
                </button>
                </h2>
                <div id="details" class="accordion-collapse collapse show">
                <div class="accordion-body">
                    <div class="row g-3 mb-3" >           
                        <div class="col-12 col-md-12">  
                            <div class="p-1">  
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="p-1">
                                             <label for="date_of_ot" class="form-label">Date of OT</label>
                                            <div class="input-group mb-3">
                                                <input type="date" class="form-control" name="date_of_ot" 
                                                id="date_of_ot" style="width:100%" value="<?=$ot['date_of_ot']?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="p-1">
                                             <label for="start_time" class="form-label">Start Time</label>
                                            <div class="input-group mb-3">
                                                <input type="time" class="form-control" name="start_time" 
                                                id="start_time" style="width:100%" value="<?=$ot['start_time']?>" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="p-1">
                                             <label for="end_time" class="form-label">End time</label>
                                            <div class="input-group mb-3">
                                                <input type="time" class="form-control" name="end_time" 
                                                id="end_time" style="width:100%" value="<?=$ot['end_time']?>" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2"> 
                                        <div class="p-1">
                                            <div class="mb-3">
                                                <label for="total_ot_hrs_requested" class="form-label">Total OT Hrs Requested</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="total_ot_hrs_requested" 
                                                    id="total_ot_hrs_requested" style="width:100%" readonly />
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3"> 
                                        <div class="p-1">
                                            <div class="mb-3">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-select" id="status" name="status">
                                                <?php if((isAdminUser()
                                                || ($ot['status']=="approved")
                                                ||($ot['status']=="not approved"))){  ?>

                                                    <option selected disabled>Choose...</option>
                                                    <option value="approved" <?=($ot['status']=="approved")?'selected':''?>>Approved</option>
                                                    <?php if (isAdminUser()){?>
                                                        <option value="not approved" <?=($ot['status']=="not approved")?"selected":""?>>Not Approved</option>
                                                        <option value="pending" <?=($ot['status']=="pending")?"selected":""?>>Pending</option>
                                                    <?php }?>
                                                <?php }else{?>
                                                    <option value="not approved" <?=($ot['status']=="not approved")?"selected":""?>>Not Approved</option>
                                                    <option value="pending" <?=($ot['status']=="pending")?"selected":""?>>Pending</option>
                                                <?php }?>
                                            </select>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row g-3 mb-3" >           
                        <div class="col-12 col-md-12">  
                            <div class="p-1">  
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="p-1">
                                             <label for="department" class="form-label">Reason for OT Request</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="reason_for_ot" 
                                                id="reason_for_leave"><?=$ot['reason_for_ot']?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3" >           
                        <div class="col-12 col-md-12">  
                            <div class="p-1">  
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="p-1">
                                             <label for="desc_of_work_to_be_completed" class="form-label">Description of Work To Be Completed</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="desc_of_work_to_be_completed" 
                                                id="desc_of_work_to_be_completed"><?=$ot['desc_of_work_to_be_completed']?></textarea>
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3" >           
                        <div class="col-12 col-md-12">  
                            <div class="p-1">  
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="p-1">
                                             <label for="impact_of_non_approval" class="form-label">Impact of Not Approving Overtime</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="impact_of_non_approval" 
                                                id="impact_of_non_approval"><?=$ot['impact_of_non_approval']?></textarea>                                                
                                            </div>
                                        </div>
                                    </div>                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">  
                <div class="p-1">  
                    <div class="row">
                        <div class="col-md-3">
                            <div class="p-1">
                                <label for="requested_by" class="form-label">Requested by</label>
                                <div class="input-group mb-3">                                   
                                    <select class="form-select" name="requested_by" 
                                    id="requested_by" style="width:100%"></select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="date_requested" class="form-label">Date Requested</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" name="date_requested" 
                                    id="date_requested" style="width:100%" value="<?=$ot['date_requested']?>" />                                    
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="p-1">
                                <label for="approved_by" class="form-label">Approved by</label>
                                <div class="input-group mb-3">                                   
                                    <select class="form-select" name="approved_by" 
                                    id="approved_by" style="width:100%"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="date_approved" class="form-label">Date Approved</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" name="date_approved" 
                                    id="date_approved" style="width:100%" value="<?=$ot['date_approved']?>"/>                                    
                                </div>
                            </div>
                        </div>   

                        <div class="col-md-3">
                            <div class="p-1">
                                <label for="reviewed_by" class="form-label">Reviewed by</label>
                                <div class="input-group mb-3">                                   
                                    <select class="form-select" name="reviewed_by" 
                                    id="reviewed_by" style="width:100%"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="date_reviewed" class="form-label">Date Reviewed</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" name="date_reviewed" 
                                    id="date_reviewed" style="width:100%" value="<?=$ot['date_reviewed']?>"/>                                    
                                </div>
                            </div>
                        </div>   
                    </div>
                </div>
            </div>
        </div>

        <div class="p-3">
            <button type="button" class="btn btn-success btnSave <?=GotAccess('OT',0,0,1)?>">Save</button>
            <a href="<?= base_url('ot') ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    $(function(){});

    $(document).ready(function() {
        $('#requested_by, #approved_by, #reviewed_by').select2({
            placeholder: 'Search or select employee',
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
                    results: data.map(employee => ({
                        id: employee.id,
                        text: employee.fullname
                    }))
                    };
                },
                cache: true
            }
        });
        $('#employee_name').select2({
            placeholder: 'Choose employee',
            allowClear: true,
            width: '100%'
        });

        $('#employee_name').on('change', function() {
            console.log("Employee ID",  $('#employee_name').val());

            $.ajax({
                url: '<?=base_url("/ot/get-emp-detail")?>',       // your CI4 controller route
                type: 'POST',
                data: {emp_id:$('#employee_name').val()}, // send form data
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Response", response);

                    $("#employee_no").val(response.res.employee_no);
                    $("#contact_no").val(response.res.cellphone_no);
                    $("#email").val(response.res.email_address);
                    $("#department").val(response.res.dep_name);
                    $("#position").val(response.res.pos_name);
                    $("#supervisor").val(response.res.supervisor);
                } else {
                    console.log("Something went wrong saving the contractor!");
                }
                },
                error: function () {
                
                    $('#responseMsg').html('<div class="alert alert-danger">An error occurred.</div>');
                    },
                complete: function () {
                
                    // Re-enable button after request completes (optional)
                    // $btn.prop('disabled', false).text('Submit');
                }
            });
        });

        $('#employee_name').trigger('change');
        
        <?php if ($ot['supervisor']){?>
            var defaultClient= new Option('<?=@$ot['supervisor']['last_name'] . ', ' . @$ot['supervisor']['first_name']?>', '<?=@$ot['supervisor']['id']?>', true, true);
            $('#supervisor').append(defaultClient).trigger('change');
        <?php }?>

        <?php if ($ot['requested_by'] != "0"){ ?>
            var defaultClient= new Option('<?=@$ot['requested_by']['last_name'] . ', ' . @$ot['requested_by']['first_name']?>', '<?=@$ot['requested_by']['id']?>', true, true);
            $('#requested_by').append(defaultClient).trigger('change');
        <?php } ?>
        
        <?php if ($ot['reviewed_by']){?>
            var defaultClient= new Option('<?=@$ot['reviewed_by']['last_name'] . ', ' . @$ot['reviewed_by']['first_name']?>', '<?=@$ot['reviewed_by']['id']?>', true, true);
            $('#reviewed_by').append(defaultClient).trigger('change');
        <?php }?>

        <?php if ($ot['approved_by']){?>
            var defaultClient= new Option('<?=@$ot['approved_by']['last_name'] . ', ' . @$ot['approved_by']['first_name']?>', '<?=@$ot['approved_by']['id']?>', true, true);
            $('#approved_by').append(defaultClient).trigger('change');
        <?php }?>

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');
            var ot = $('#otForm').serializeArray();
            
            console.log("OT",ot);
            $.ajax({
                url: "<?= base_url('ot/update/'.$ot['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(ot),
                success: function(res) {
                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('ot/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });

        $('#employee_name').on('change', function() {
            console.log("Employee ID",  $('#employee_name').val());

            $.ajax({
                url: '<?=base_url("/ot/get-emp-detail")?>',       // your CI4 controller route
                type: 'POST',
                data: {emp_id:$('#employee_name').val()}, // send form data
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Response", response);

                    $("#employee_no").val(response.res.employee_no);
                    $("#contact_no").val(response.res.cellphone_no);
                    $("#email").val(response.res.email_address);
                    $("#department").val(response.res.dep_name);
                    $("#position").val(response.res.pos_name);
                    $("#supervisor").val(response.res.supervisor);
                } else {
                    console.log("Something went wrong saving the contractor!");
                }
                },
                error: function () {
                
                    $('#responseMsg').html('<div class="alert alert-danger">An error occurred.</div>');
                    },
                complete: function () {
                
                    // Re-enable button after request completes (optional)
                    // $btn.prop('disabled', false).text('Submit');
                }
            });
        });

        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            $('#itemTable tbody tr').each(function() {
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
            url: "<?= base_url('rs/delete-selected'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(selectedIds),
            success: function(res) {
                if (res.status === 'success') {
                    alert('Selected rows deleted successfully!');
                    // loadData();
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $('#start_time, #end_time').trigger('change');
    });   

    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');
    const totalHours = document.getElementById('total_ot_hrs_requested'); // rename id if needed

    function calculateHours() {
        console.log('Calculating OT hours...');
        if (!startTime.value || !endTime.value) {
            totalHours.value = '';
            return;
        }

        const [startH, startM] = startTime.value.split(':').map(Number);
        const [endH, endM] = endTime.value.split(':').map(Number);

        const startMinutes = startH * 60 + startM;
        let endMinutes = endH * 60 + endM;

        // If end is earlier than start, treat as next day (optional)
        if (endMinutes < startMinutes) {
        endMinutes += 24 * 60;
        }

        const diffMinutes = endMinutes - startMinutes;
        const diffHours = diffMinutes / 60;

        totalHours.value = diffHours.toFixed(2); // e.g. 1.50
    }

    startTime.addEventListener('change', calculateHours);
    endTime.addEventListener('change', calculateHours);
    calculateHours();

    console.log('End of script');

</script>
<?= $this->endSection() ?>


