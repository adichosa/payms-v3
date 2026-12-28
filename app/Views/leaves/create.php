<?php
// dd(session()->get());
?>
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
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" 
                                value="F-007-01"
                                placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" 
                                value="00"
                                placeholder="Enter revision no">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label> 
                                <input type="date" id="effectivity_date" name="effectivity_date" class="form-control" 
                                >   
                                
                                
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
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#details">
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
                                            <div class="btn-group" role="group" aria-label="Options">
                                                <input type="radio" class="btn-check" name="leave_type" id="sl" value="sl" autocomplete="off" checked>
                                                <label class="btn btn-outline-primary" for="sl">Sick Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="vl" value="vl" autocomplete="off">
                                                <label class="btn btn-outline-primary" for="vl">Vacation Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="pl" value="pl" autocomplete="off">
                                                <label class="btn btn-outline-primary" for="pl">Personal Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="mpl" value="mpl" autocomplete="off">
                                                <label class="btn btn-outline-primary" for="mpl">Maternity/Paternity Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="bl" value="bl" autocomplete="off">
                                                <label class="btn btn-outline-primary" for="bl">Bereavement Leave</label>

                                                <input type="radio" class="btn-check" name="leave_type" id="ol" value="ol" autocomplete="off">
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
                                                id="start_date_leave" style="width:100%" />
                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-1">
                                             <label for="department" class="form-label">End Date of Leave</label>
                                            <div class="input-group mb-3">
                                                <input type="datetime-local" class="form-control" name="end_date_leave" 
                                                id="end_date_leave" style="width:100%" />
                                                
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="p-1">
                                             <label for="department" class="form-label">Total Nos. of Leave Days</label>
                                            <div class="input-group mb-3">
                                                <input type="text" class="form-control" name="total_leave_days" 
                                                id="total_leave_days" style="width:100%" readonly />
                                                
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-md-3"> 
                                        <div class="p-1">
                                            <div class="mb-3">
                                            <label for="employee" class="form-label">Leave Status</label>
                                            <select class="form-select" id="leave_status" name="leave_status">
                                                <?php if(isAdminUser()){  ?>
                                                <option selected disabled>Choose...</option>
                                                <option value="approved">Approved</option>
                                                <option value="not approved">Not Approved</option>
                                                <?php }?>
                                                <option value="pending">Pending</option>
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
                                                id="reason_for_leave"></textarea>
                                                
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
                                                id="supporting_docs"></textarea>
                                                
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
                                                id="comments"></textarea>
                                                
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
                                    id="supervisor_date" style="width:100%" />
                                    
                                </div>

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-1">
                                    <label for="department" class="form-label">HRO</label>
                                <div class="input-group mb-3">
                                    <!-- <input type="text" class="form-control" name="" 
                                    id="total_leave_days" style="width:100%" /> -->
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
                                    id="hro_date" style="width:100%" />
                                    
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

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');
            const saveButton = $(this);
            saveButton.prop('disabled', true);
            var leave = $('#leaveForm').serializeArray();
            
            console.log("Leave",leave);
            // return;

            $.ajax({
                url: "<?= base_url('leaves/store'); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(leave),
                success: function(res) {
                    console.log("Store",res);
                    // return;


                    if (res.status === 'success') {
                        
                        console.log("success");

                        // return ;
                        window.location.href = "<?= base_url('leaves/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                },
                error: function(xhr) {
                    alert('Save failed. ' + (xhr.responseJSON?.msg || 'The leave request could not be saved. Please try again.'));
                },
                complete: function() {
                    saveButton.prop('disabled', false);
                }
            });
        });

       
        
        $('#employee_name').on('change', function() {
            console.log("Employee ID",  $('#employee_name').val());

            $.ajax({
                url: '<?=base_url("/leaves/get-emp-detail")?>',       
                type: 'POST',
                data: {emp_id:$('#employee_name').val()}, // send form data
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Employee", response);

                    $("#employee_no").val(response.res.employee_no);
                    $("#contact_no").val(response.res.cellphone_no);
                    $("#email").val(response.res.email_address);
                    $("#department").val(response.res.dep_name);
                    $("#position").val(response.res.pos_name);

                    $("#remaining_sl").val(response.res.leave_balance.total_leaves_sl);
                    $("#remaining_vl").val(response.res.leave_balance.total_leaves_vl);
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
       
    });   

    const startDate = document.getElementById('start_date_leave');
    const endDate = document.getElementById('end_date_leave');
    const daysDiff = document.getElementById('total_leave_days');
   
    function getWorkingHours(start, end) {
        let totalMinutes = 0;

        let current = new Date(start);

        while (current < end) {
            // 1=Monday ... 7=Sunday
            let dayNumber = current.getDay();
            dayNumber = dayNumber === 0 ? 7 : dayNumber; // Convert Sunday from 0 to 7

            // Skip non-working days
            if (dayNumber < <?=session()->get('company')['working_day_from']?> 
                || dayNumber > <?=session()->get('company')['working_day_to']?>) {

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
    }

    startDate.addEventListener('change', calculateDays);
    endDate.addEventListener('change', calculateDays);


</script>
<?= $this->endSection() ?>


