<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="fsForm">
        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    <div class="row">
                        <div class="col-md-8">
                            <div class="p-2">
                                <label for="employee" class="form-label">Name of Employee:</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="employee" id="employee" style="width:100%"></select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="department" class="form-label">Department:</label>
                                    <input type="text" class="form-control" name="" 
                                    id="department" style="width:100%" readonly />
                            </div>
                        </div>
                    </div>   
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="date" class="form-label">Date:</label>                        
                                <div class="input-group date" id="date_requested">
                                    <input type="date" id="date" name="date" class="form-control" 
                                    value="<?=$fs['date']?>"
                                    placeholder="">   
                                </div>           
                            </div>   
                        </div>    
                        <div class="col-md-2"> 
                            <div class=" p-2">
                                <label for="no" class="form-label">No.:</label>
                                <input type="text" class="form-control" id="no" name="no" 
                                value="<?=$fs['no']?>"
                                placeholder="">
                            </div>
                        </div>
                 
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <label for="time_started" class="form-label">Time Started:</label> 
                                <input type="time" id="time_started" name="time_started" class="form-control" 
                                value="<?=$fs['time_started']?>"
                                placeholder="">   
                            </div>
                        </div>  
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <label for="time_end" class="form-label">Time End:</label> 
                                <input type="time" id="time_end" name="time_end" class="form-control" 
                                value="<?=$fs['time_end']?>"
                                placeholder="">  
                            </div>
                        </div>   
                    </div>   
                </div>
            </div>
        </div>
    </form>



    

    <div class="row g-3 mb-3">
        <!-- Left column -->
        <div class="col-12 col-md-12">
            <div class="p-3   h-100">
                <?=view('fs/create-details',[])?>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="container mt-3">                
                            <label for="requested_by" class="form-label">Requested by</label>
                            <div class="input-group mb-3">
                                <select class="form-select" name="requested_by" id="requested_by" style="width:100%"></select>                                    
                            </div>          
                        </div>   
                    </div>
                    
                
                    <div class="col-md-4">
                        <div class="container mt-3">                    
                            <label for="approved_by" class="form-label">Approved by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="approved_by" id="approved_by" style="width:100%"></select>
                                    
                                </div> 
                        </div>
                    </div>    
                </div>        
                
            </div>
        </div>
    </div>



    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('FS',0,0,1)?>"><i class="bi bi-save"></i> Save</button>
    <a href="<?= base_url('fs') ?>" class="btn btn-secondary">Cancel</a>

    

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
    $(document).on('submit', '#contractorForm', function(e) {
        e.preventDefault(); // stop normal form submit

        
    });

    $(function(){
       //do something
    });

    $(document).ready(function() {
        $('#employee').on('change', function() {
            console.log("Employee ID",  $('#employee').val());

            $.ajax({
                url: '<?=base_url("/ot/get-emp-detail")?>',       // your CI4 controller route
                type: 'POST',
                data: {emp_id:$('#employee').val()}, // send form data
                dataType: 'json',
                success: function (response) {
                if (response.status === 'success') {
                    console.log("Response", response);

                    // return;

                    
                    $("#department").val(response.res.dep_name);
                    
                } else {
                    console.log("Something went wrong saving this field assignment!");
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

        $('#employee').select2({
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

        $('#requested_by').select2({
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

        $('#approved_by').select2({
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
        
        var defaultClient= new Option('<?=@$fs['employee']['last_name'] . ', ' . @$fs['employee']['first_name']?>', '<?=@$fs['employee']['id']?>', true, true);
        $('#employee').append(defaultClient).trigger('change');

        var defaultClient= new Option('<?=@$fs['employee']['last_name'] . ', ' . @$fs['employee']['first_name']?>', '<?=@$fs['employee']['id']?>', true, true);
        $('#requested_by').append(defaultClient).trigger('change');

        var defaultClient= new Option('<?=@$fs['employee']['last_name'] . ', ' . @$fs['employee']['first_name']?>', '<?=@$fs['employee']['id']?>', true, true);
        $('#approved_by').append(defaultClient).trigger('change');

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');
            $('.btnSave').prop('disabled', true);

            //save materials
            let rows = [];
            $('#detailTable tbody tr').each(function() {
                const row = $(this);
                rows.push({
                    id: row.data('id'),                    
                    location: row.find('.location').text(),
                    purpose: row.find('.purpose').text(),                    
                    remarks: row.find('.remarks').text(),
                });
            });

            var fs = $('#fsForm').serializeArray();
            fs.push({ name: "requested_by", value: $("#requested_by").val()});            
            fs.push({ name: "approved_by", value: $("#approved_by").val()});                        
            fs.push({ name: "detail", value: rows});

            console.log("FS",fs);

            // return ;
            $.ajax({
                url: "<?= base_url('fs/update/'.$fs['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(fs),
                success: function(res) {
                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('fs/'); ?>";
                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });

            $('.btnSave').prop('disabled', false);
        });

        // Select/Deselect all
        $('#selectAll').on('change', function() {
            $('.row-check').prop('checked', this.checked);
        });
 
        // Add new row
        $('#addRowBtn').click(function() {
            const newRow = `
            <tr data-id="—" class="new-row">
                <td><input type="checkbox" class="row-check"></td>
                <td>—</td>                
                <td contenteditable="true" class="location"></td>               
                <td contenteditable="true" class="purpose"></td>
                <td contenteditable="true" class="remarks"></td>
            </tr>`;

            $('#detailTable tbody').prepend(newRow);
        });     
        
        // Delete selected rows
        $('#deleteSelectedBtn').click(function() {
            let selectedIds = [];

            if (!confirm('Delete selected rows?')) return;

            $('#detailTable tbody tr').each(function() {
                if ($(this).find('.row-check').is(':checked')) {
                    let id = $(this).data('id');
                    
                    selectedIds.push(id);

                    if (selectedIds.length === 0) {
                        alert('Please select rows to delete.');
                        return;
                    }else{
                        $(this).remove();

                    }
                }
            });
        });
    });   


    function loadData(data) {
            console.log('Data',data);

            const parsedData = JSON.parse(data);
            let html = '';
            parsedData.forEach(item => {
                // console.log(item.location);
           
                let unit_id = 0;
                html += `
                <tr data-id="" class="new-row">
                    <td><input type="checkbox" class="row-check"></td>
                    <td>—</td>
                    <td contenteditable="true" class="location">${item.location}</td>
                    <td contenteditable="true" class="purpose">${item.purpose}</td> 
                    <td contenteditable="true" class="remarks">${item.remarks}</td>
                </tr>`
            });

            $('#detailTable tbody').html(html);
            
            
        
    }

    loadData(`<?=json_encode($fs['details'])?>`);
</script>
<?= $this->endSection() ?>


