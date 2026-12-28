<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    
    <form action="" method="post" id="leaveForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="<?=$leave['doc_no']?>"
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="<?=$leave['rev_no']?>"
                                placeholder="Enter revision no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label> 
                                <input type="date" id="effectivity_date" name="effectivity_date" class="form-control" 
                                value="<?=$leave['effectivity_date']?>">  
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
                                    <select class="form-select" name="employee_name" 
                                    id="employee_name" style="width:100%"></select>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">  
                            <div class="p-2">
                                <label for="employee_no" class="form-label">Employee No.</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="employee_no" 
                                    id="employee_no" style="width:100%" disabled />
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">  
                            <div class="p-2">
                                <label for="contact_no" class="form-label">Contact No.</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="contact_no" 
                                    id="contact_no" style="width:100%" disabled />
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">  
                            <div class="p-2">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="email" 
                                    id="email" style="width:100%" disabled />
                                    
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
                        <div class="col-md-5">
                            <div class="p-1">
                                <label for="department" class="form-label">Department</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="department" 
                                    id="department" style="width:100%" disabled />
                                    
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-md-3">  
                            <div class="p-1">
                                <label for="position" class="form-label">Position</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name="position"
                                     id="position" style="width:100%" disabled />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">  
                            <div class="p-1">
                                <label for="remaining_sl" class="form-label">Remaining Sick Leaves</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name=""
                                     id="remaining_sl" style="width:100%" disabled />
                                </div>
                            </div>
                        </div>

                        <div class="col-md-2">  
                            <div class="p-1">
                                <label for="remaining_vl" class="form-label">Remaining Vacation Leaves</label>
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" name=""
                                     id="remaining_vl" style="width:100%" disabled />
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
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#details" type="button">
                    Leave Details
                </button>
                </h2>
                <div id="details" class="accordion-collapse collapse show">
                <div class="accordion-body">
                    <div class="row g-3 mb-3" >           
                        <div class="col-12 col-md-12">  
                            <div class="p-1">  
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="p-1">
                                            <div  class="btn-group d-flex flex-column flex-sm-row w-100" role="group" aria-label="Options">
                                                <input type="radio" class="btn-check" name="leave_type" id="sl" value="sl" autocomplete="off" <?=($leave['leave_type']=='sl')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="sl">Sick Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="vl" value="vl" autocomplete="off" <?=($leave['leave_type']=='vl')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="vl">Vacation Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="pl" value="pl" autocomplete="off" <?=($leave['leave_type']=='pl')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="pl">Personal Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="mpl" value="mpl" autocomplete="off" <?=($leave['leave_type']=='mpl')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="mpl">Maternity/Paternity Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="bl" value="bl" autocomplete="off" <?=($leave['leave_type']=='bl')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="bl">Bereavement Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="ol" value="ol" autocomplete="off" <?=($leave['leave_type']=='ol')?'checked':''?>>
                                                <label class="btn btn-outline-primary" for="ol">Other</label>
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
                                             <label for="department" class="form-label">Start Date of Leave</label>
                                            <div class="input-group mb-3">
                                                <input type="datetime-local" class="form-control" name="start_date_leave" 
                                                id="start_date_leave" style="width:100%"  
                                                value="<?= date('Y-m-d\TH:i', strtotime($leave['start_date'])) ?>" />
                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-1">
                                             <label for="department" class="form-label">End Date of Leave</label>
                                            <div class="input-group mb-3">
                                                <input type="datetime-local" class="form-control" name="end_date_leave" 
                                                id="end_date_leave" style="width:100%"  
                                                value="<?= date('Y-m-d\TH:i', strtotime($leave['end_date'])) ?>" />
                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-1">
                                             <label for="department" class="form-label">Total Nos. of Leave Days</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control bg-light" name="total_leave_days"  
                                                id="total_leave_days" value="<?=$leave['ndays']?>"
                                                style="width:100%"  readonly />
                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-1">
                                            <div class="mb-3">
                                            <label for="employee" class="form-label">Leave Status</label>
                                            <select class="form-select" id="leave_status" name="leave_status">
                                                <?php if((isAdminUser()
                                                || ($leave['leave_status']=="approved")
                                                ||($leave['leave_status']=="not approved"))){  ?>
                                                    <option selected disabled>Choose...</option>
                                                    <option value="approved" <?=($leave['leave_status']=="approved")?"selected":""?>>Approved</option>
                                                    
                                                    <?php if (isAdminUser()){?>
                                                        <option value="not approved" <?=($leave['leave_status']=="not approved")?"selected":""?>>Not Approved</option>
                                                        <option value="pending" <?=($leave['leave_status']=="pending")?"selected":""?>>Pending</option>
                                                    <?php }?>
                                                <?php }else {?>

                                                    <option value="not approved" <?=($leave['leave_status']=="not approved")?"selected":""?>>Not Approved</option>
                                                    <option value="pending" <?=($leave['leave_status']=="pending")?"selected":""?>>Pending</option>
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
                                             <label for="department" class="form-label">Reason for Leave</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="reason_for_leave" 
                                                id="reason_for_leave"><?=$leave['reason']?></textarea>
                                                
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
                                             <label for="department" class="form-label">Supporting Documents</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="supporting_docs" 
                                                id="supporting_docs"><?=$leave['supporting_docs']?></textarea>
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
                                             <label for="department" class="form-label">Comments</label>
                                            <div class="input-group mb-3">
                                                <textarea class="form-control" name="comments" 
                                                id="comments"><?=$leave['comments']?></textarea>
                                                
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
                                    <label for="department" class="form-label">Supervisor</label>
                                <div class="input-group mb-3">
                                    <!-- <input type="text" class="form-control" name="" 
                                    id="total_leave_days" style="width:100%" /> -->
                                    <select class="form-select" name="supervisor" 
                                    id="supervisor" style="width:100%"></select>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="supervisor_date" class="form-label">Date</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" name="supervisor_date" 
                                    id="supervisor_date" style="width:100%" value="<?=$leave['supervisor_date']?>" />
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="department" class="form-label">HRO</label>
                                <div class="input-group mb-3">                                    
                                    <select class="form-select" name="hro" 
                                    id="hro" style="width:100%"></select>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="hro_date" class="form-label">Date</label>
                                <div class="input-group mb-3">
                                    <input type="date" class="form-control" name="hro_date" 
                                    id="hro_date" style="width:100%" value="<?=$leave['hro_date']?>" />
                                    
                                </div>

                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>



        <div class="p-3">
            <button type="button" class="btn btn-success btnSave <?=GotAccess('Leaves',0,0,1)?>">Save</button>
            <a href="<?= base_url('leaves') ?>" class="btn btn-secondary">Cancel</a>
        </div>


    </form>    

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    $(function(){
    });

    $(document).ready(function() {
        let availableLeaveBalance = { sl: 0, vl: 0 };

        function updateRemainingLeaveDisplays() {
            let remainingSl = availableLeaveBalance.sl;
            let remainingVl = availableLeaveBalance.vl;
            const requestedDays = Math.max(0, parseFloat($('#total_leave_days').val()) || 0);
            if ($('#leave_status').val() === 'approved') {
                const leaveType = $('input[name="leave_type"]:checked').val();
                if (leaveType === 'sl') remainingSl -= requestedDays;
                if (leaveType === 'vl') remainingVl -= requestedDays;
            }
            $('#remaining_sl').val(Math.max(0, remainingSl).toFixed(2));
            $('#remaining_vl').val(Math.max(0, remainingVl).toFixed(2));
        }

        $('#employee_name, #supervisor, #hro').select2({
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

        const startDate = document.getElementById('start_date_leave');
        const endDate = document.getElementById('end_date_leave');
        const daysDiff = document.getElementById('total_leave_days');
    
        function getWorkingHours(start, end) {
            let totalMinutes = 0;
            const workdayFrom = <?= (int) (session()->get('company')['working_day_from'] ?? 1) ?>;
            const workdayTo = <?= (int) (session()->get('company')['working_day_to'] ?? 5) ?>;

            let current = new Date(start);

            while (current < end) {
                let dayNumber = current.getDay();
                dayNumber = dayNumber === 0 ? 7 : dayNumber;
                const isWorkday = workdayFrom <= workdayTo
                    ? dayNumber >= workdayFrom && dayNumber <= workdayTo
                    : dayNumber >= workdayFrom || dayNumber <= workdayTo;
                if (!isWorkday) {
                    current.setHours(0, 0, 0, 0);
                    current.setDate(current.getDate() + 1);
                    continue;
                }

                const day = new Date(current);

                // Morning shift: 8AM - 12PM
                const morningStart = new Date(day);
                morningStart.setHours(8, 0, 0, 0);

                const morningEnd = new Date(day);
                morningEnd.setHours(12, 0, 0, 0);

                // Afternoon shift: 1PM - 5PM
                const afternoonStart = new Date(day);
                afternoonStart.setHours(13, 0, 0, 0);

                const afternoonEnd = new Date(day);
                afternoonEnd.setHours(17, 0, 0, 0);

                // Morning overlap
                const mStart = new Date(Math.max(current, morningStart));
                const mEnd = new Date(Math.min(end, morningEnd));

                if (mStart < mEnd) {
                    totalMinutes += (mEnd - mStart) / 60000;
                }

                // Afternoon overlap
                const aStart = new Date(Math.max(current, afternoonStart));
                const aEnd = new Date(Math.min(end, afternoonEnd));

                if (aStart < aEnd) {
                    totalMinutes += (aEnd - aStart) / 60000;
                }

                // Next day
                current.setDate(current.getDate() + 1);
                current.setHours(0, 0, 0, 0);
            }

            return totalMinutes / 60;
        }

        function calculateDays() {
            if (!startDate.value || !endDate.value) {
                daysDiff.value = '';
                updateRemainingLeaveDisplays();
                return;
            }

            const start = new Date(startDate.value);
            const end = new Date(endDate.value);

            const workingHours = getWorkingHours(start, end);

            console.log('Working Hours:', workingHours);

            // daysDiff.value = workingHours;
            const leaveDays = workingHours / 8;
            console.log('Leave Days: ', leaveDays);
            daysDiff.value =leaveDays;
            updateRemainingLeaveDisplays();
        }

        

        var defaultClient= new Option('<?=@$leave['supervisor']['last_name'] . ', ' . @$leave['supervisor']['first_name']?>', '<?=@$leave['supervisor']['id']?>', true, true);
        $('#supervisor').append(defaultClient).trigger('change');

        var defaultClient= new Option('<?=@$leave['hro']['last_name'] . ', ' . @$leave['hro']['first_name']?>', '<?=@$leave['hro']['id']?>', true, true);
        $('#hro').append(defaultClient).trigger('change');
       
        $('#employee_name').on('change', function() {
            console.log("Employee ID",  $('#employee_name').val());

            $.ajax({
                url: '<?=base_url("/leaves/get-emp-detail")?>',       // your CI4 controller route
                type: 'POST',
                data: {
                    emp_id: $('#employee_name').val(),
                    leave_id: <?= (int) $leave['id'] ?>
                },
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Response", response);

                    $("#employee_no").val(response.res.employee_no);
                    $("#contact_no").val(response.res.cellphone_no);
                    $("#email").val(response.res.email_address);
                    $("#department").val(response.res.dep_name);
                    $("#position").val(response.res.pos_name);

                    availableLeaveBalance.sl = parseFloat(response.res.leave_balance.total_leaves_sl) || 0;
                    availableLeaveBalance.vl = parseFloat(response.res.leave_balance.total_leaves_vl) || 0;
                    updateRemainingLeaveDisplays();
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

        // Create and set the default option
        var defaultClient= new Option('<?=@$leave['employee']['last_name'] . ', ' . @$leave['employee']['first_name']?>', '<?=@$leave['employee']['id']?>', true, true);
        $('#employee_name').append(defaultClient).trigger('change');


        $('.btnSave').on('click', function() {
            console.log('Update button pressed!');
            var data = $('#leaveForm').serializeArray();
            
            console.log("Leave",data);
            $.ajax({
                url: "<?= base_url('leaves/update/'.$leave['id']); ?>",
                method: "POST",              
                contentType: "application/json",
                data: JSON.stringify(data),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('leaves/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });
        });



        startDate.addEventListener('change', calculateDays);
        endDate.addEventListener('change', calculateDays);

        $('input[name="leave_type"], #leave_status').on('change', updateRemainingLeaveDisplays);
        
        // calculateDays();
    
    });

    
    

    

</script>
<?= $this->endSection() ?>


