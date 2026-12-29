<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  
</style>
<?= $this->endSection() ?> 

<?= $this->section('content') ?>
    <form action="" method="post" id="caForm">
        <div class="row g-3 mb-3">
            <div class="col-12"><div class="p-3 border rounded">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="document_no" class="form-label">Document No.</label>
                        <input type="text" class="form-control" id="document_no" name="document_no" value="<?= esc((string) ($ca['doc_no'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="revision_no" class="form-label">Revision No.</label>
                        <input type="text" class="form-control" id="revision_no" name="revision_no" value="<?= esc((string) ($ca['rev_no'] ?? '')) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="effectivity_date" class="form-label">Effectivity Date</label>
                        <input type="date" class="form-control" id="effectivity_date" name="effectivity_date" value="<?= esc((string) ($ca['effectivity_date'] ?? '')) ?>">
                    </div>
                </div>
            </div></div>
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
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#details">
                    CA Details
                </button>
                </h2>
                <div id="details" class="accordion-collapse collapse show">
                    <div class="accordion-body">
                        <div class="row g-3 mb-3" >           
                            <div class="col-12 col-md-12">  
                                <div class="p-1">  
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="p-1">
                                                <label for="date_issued" class="form-label">Date Issued</label>
                                                <div class="input-group mb-3">
                                                    <input type="date" class="form-control" name="date_issued" 
                                                    id="date_issued" style="width:100%" value="<?=$ca['date_issued']?>" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4"> 
                                            <div class="p-1">
                                                <div class="mb-3">
                                                    <label for="amount" class="form-label">Amount</label>
                                                    <div class="input-group mb-3">
                                                        <input type="number" class="form-control" name="amount" 
                                                        id="amount" style="width:100%" value="<?=$ca['amount']?>" />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4"> 
                                            <div class="p-1">
                                                <div class="mb-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select class="form-select" id="status" name="status">
                                                    <option selected disabled>Choose...</option>
                                                    <option value="approved" <?=($ca['status']=="approved")?'selected':''?>>Approved</option>
                                                    <option value="not approved" <?=($ca['status']=="not approved")?'selected':''?>>Not Approved</option>
                                                    <option value="pending" <?=($ca['status']=="pending")?'selected':''?>>Pending</option>
                                                    <option value="deducted" <?=($ca['status']=="deducted")?'selected':''?>>Deducted</option>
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
                                                <label for="reason" class="form-label">Reason</label>
                                                <div class="input-group mb-3">
                                                    <textarea class="form-control" name="reason" 
                                                    id="reason"><?=$ca['reason']?></textarea>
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

       

        <div class="p-3">
            <button type="button" class="btn btn-success btnSave <?=GotAccess('CA',0,0,1)?>">Save</button>
            <a href="<?= base_url('ca') ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    
    $(function(){
       

        
    });


    $(document).ready(function() {
        $('#employee_name').on('change', function() {
            console.log("Employee ID",  $('#employee_name').val());

            $.ajax({
                url: '<?=base_url("/ca/get-emp-detail")?>',       // your CI4 controller route
                type: 'POST',
                data: {emp_id:$('#employee_name').val()}, // send form data
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Response", response);

                    // return;

                    $("#employee_no").val(response.res.employee_no);
                    $("#contact_no").val(response.res.cellphone_no);
                    $("#email").val(response.res.email_address);
                    $("#department").val(response.res.dep_name);
                    $("#position").val(response.res.pos_name);
                    $("#supervisor").val(response.res.supervisor);
                } else {
                    console.log("Something went wrong saving this employee!");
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

        $('#employee_name').select2({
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

        var defaultClient= new Option('<?=@$ca['employee']['last_name'] . ', ' . @$ca['employee']['first_name']?>', '<?=@$ca['employee']['id']?>', true, true);
        $('#employee_name').append(defaultClient).trigger('change');

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            $('.btnSave').prop('disabled', true);
            var ca = $('#caForm').serializeArray();
            
            console.log("CA",ca);
            $.ajax({
                url: "<?= base_url('ca/update/'.$ca['id']) ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(ca),
                success: function(res) {
                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('ca/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });

            $('.btnSave').prop('disabled', false);
        });

              
       
    });   

    

    console.log('End of script');

</script>
<?= $this->endSection() ?>


