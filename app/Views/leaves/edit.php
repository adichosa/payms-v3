<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
  

</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
    <form action="" method="post" id="rsForm">
        <div class="row g-3 mb-3">           
            <div class="col-12 col-md-12">
                <div class="p-3 border rounded h-100">
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="code" class="form-label">Document No</label>
                                <input type="text" class="form-control" id="document_no" name="document_no" value="<?=@$rs['document_no']?>" placeholder="Enter document no">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">Revision No</label>
                                <input type="text" class="form-control" id="revision_no" name="revision_no" value="<?=@$rs['revision_no']?>"  placeholder="Enter revision no">
                            </div>
                        </div>

                        

                        <div class="col-md-4">
                            <div class=" p-2">
                                <label for="effectivity_date" class="form-label">Effectivity Date</label>                        
                                <div class="input-group date" id="effectivity_date">
                                    <input type="text" id="effectivity_date" name="effectivity_date"  value="<?=@$rs['effectivity_date']?>"  class="form-control" placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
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
                <div class="" >
                    <div class="row">
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="jo_no" class="form-label">JO No.</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="jo_no" id="jo_no" style="width:100%"></select>
                                    
                                </div>
                            </div>
                        </div>
                    </div>   
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    <!-- <h5 class="mb-3">Project Info</h5>
                    <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class=" p-2">
                   
                                <label for="date_requested" class="form-label">Date Requested</label>                        
                                <div class="input-group date" id="date_requested">
                                    <input type="text" id="date_requested" name="date_requested"  value="<?=@$rs['date_requested']?>"  class="form-control" placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>           
                            </div>   
                        </div>
                        <div class="col-md-3">
                            <div class="p-2">
                                <label for="project" class="form-label">Project</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="project" id="project" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class=" p-2">
                   
                                <label for="name" class="form-label">RS No</label>
                                <input type="text" class="form-control" id="rs_no" name="rs_no" value="<?=@$rs['rs_no']?>" placeholder="Enter rs no">
                            </div>
                        </div>
                 
                        <div class="col-md-3">
                            <div class=" p-2">                    
                                <label for="date_needed" class="form-label">Date Needed</label>                        
                                <div class="input-group date" id="date_needed">
                                    <input type="text" id="date_needed" name="date_needed" value="<?=@$rs['date_needed']?>"  class="form-control" placeholder="YYYY-MM-DD">   
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                        </span>
                                    </div>
                                </div>  
                            </div>
                        </div>    
                    </div>        

                    <!-- <div class="row">
                        <div class="col-md-12">
                            <div class=" p-2">


                                <label for="date_requested" class="form-label">Select category</label>    
                               
                            </div>
                        </div>
                    </div> -->
                    
                </div>
            </div>
        </div>

         <div class="row g-3 mb-3" >           
            <div class="col-12 col-md-12">
                <div class="" >
                    <div class="row">
                        <div class="col-md-4">
                            <div class="p-2">
                                <label for="truck_no" class="form-label">EC/ Truck No.</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="truck_no" id="truck_no" style="width:100%"></select>                                    
                                </div>
                            </div>
                        </div>
                 
                        <div class="col-md-4">
                            <div class=" p-2">                    
                                <label for="equipment_operator" class="form-label">Equipment Operator</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="equipment_operator" id="equipment_operator" style="width:100%"></select>                                    
                                </div>  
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
                <!-- <h5 class="mb-3">Estimated Project Materials</h5>
                <p class="small text-muted">Below are the estimated project materials.</p> -->

                    <?=view('rs/create-materials',[])?>
                
                
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3" >           
        <div class="col-12 col-md-12">
            <div class="p-3   h-100" >
                <!-- <h5 class="mb-3">Project Info</h5>
                <p class="small text-muted">Below are the basic infor regarding the project.</p> -->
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
                            <label for="prepared_by" class="form-label">Prepared by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="prepared_by" id="prepared_by" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div>
                        </div>
                    </div>
                
                    <div class="col-md-4">
                        <div class="container mt-3">                    
                            <label for="approved_by" class="form-label">Approved by</label>
                                <div class="input-group mb-3">
                                    <select class="form-select" name="approved_by" id="approved_by" style="width:100%"></select>
                                    <!-- <button id="new_project" class="btn btn-outline-primary" type="button" target="_blank">
                                        <i class="bi bi-plus"></i>
                                    </button> -->
                                </div> 
                        </div>
                    </div>    
                </div>        
                
            </div>
        </div>
    </div>



    <br />
    <button type="submit" class="btn btn-success btnSave <?=GotAccess('RS',0,0,1)?>">Save</button>
    <a href="<?= base_url('rs') ?>" class="btn btn-secondary">Cancel</a>

    

<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>

    
   

    $(document).on('submit', '#contractorForm', function(e) {
        e.preventDefault(); // stop normal form submit

        var $form = $(this);
        var $btn = $('#submit');
        
        // Disable button to prevent double submission
        $btn.prop('disabled', true).text('Submitting...');
        
        $.ajax({
            url: '<?=base_url("/contractors/store-modal")?>',       // your CI4 controller route
            type: 'POST',
            data: $form.serialize(), // send form data
            dataType: 'json',
            success: function (response) {
            if (response.status === 'success') {
                $('#myModal').modal('hide');
            } else {
                console.log("Something went wrong saving the contractor!");
            }
            },
            error: function () {
            
            $('#responseMsg').html('<div class="alert alert-danger">An error occurred.</div>');
            },
            complete: function () {
            
            // Re-enable button after request completes (optional)
            $btn.prop('disabled', false).text('Submit');
            }
        });
    });




    $(function(){
        $('#effectivity_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });

        // $('#effectivity_date').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });


        $('#date_requested').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        // $('#date_requested').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });

        $('#date_needed').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        // $('#date_needed').on('show.datetimepicker', function() {
        //     $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        // });

        $('#resumption_date').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true,
            todayHighlight: true
        });
        $('#resumption_date').on('show.datetimepicker', function() {
            $('.tempus-dominus-widget').css('min-width', $('#datetimepicker input').outerWidth());
        });
    });


    $(document).ready(function() {
        $('#project').select2({
            placeholder: 'Search or select project',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("projects/get-projects")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(project => ({
                        id: project.id,
                        text: project.code
                    }))
                    };
                },
                cache: true
            }
        });

        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['project']['code']?>', '<?=@$rs['project']['id']?>', true, true);
        $('#project').append(defaultClient).trigger('change');

        $('#jo_no').select2({
            placeholder: 'Search or select JO',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("jo/get-jo")?>', // your backend endpoint
                dataType: 'json',
                // delay: 250,
                
                data: function (params) {
                    return {
                    search: params.term // search term from user input
                    };
                },
                processResults: function (data) {
                    return {
                    results: data.map(jo => ({
                        id: jo.id,
                        text: jo.jo_no
                    }))
                    };
                },
                cache: true
            }
        });
        var defaultClient= new Option('<?=@$rs['jo']['jo_no']?>', '<?=@$rs['jo']['id']?>', true, true);
        $('#jo_no').append(defaultClient).trigger('change');

        $('#requested_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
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
        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['requested_by']['fullname']?>', '<?=@$rs['requested_by']['id']?>', true, true);
        $('#requested_by').append(defaultClient).trigger('change');

        $('#prepared_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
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
        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['prepared_by']['fullname']?>', '<?=@$rs['prepared_by']['id']?>', true, true);
        $('#prepared_by').append(defaultClient).trigger('change');

        $('#approved_by').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("users/get-users")?>', // your backend endpoint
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
        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['approved_by']['fullname']?>', '<?=@$rs['approved_by']['id']?>', true, true);
        $('#approved_by').append(defaultClient).trigger('change');

        
        $('#truck_no').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("equipments/get-equipments")?>', // your backend endpoint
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
                        text: user.code
                    }))
                    };
                },
                cache: true
            }
        });
        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['equipment']['code']?>', '<?=@$rs['equipment']['id']?>', true, true);
        $('#truck_no').append(defaultClient).trigger('change');

        $('#equipment_operator').select2({
            placeholder: '',
            allowClear: true,
            width: 'resolve', // makes it fit input group width
            containerCssClass: 'form-control select2-custom',
        
            ajax: {
                url: '<?=base_url("equipment-operators/get-equipmentoperators")?>', // your backend endpoint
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
                        text: user.name
                    }))
                    };
                },
                cache: true
            }
        });
        // Create and set the default option
        var defaultClient= new Option('<?=@$rs['equipment_operator']['name']?>', '<?=@$rs['equipment_operator']['id']?>', true, true);
        $('#equipment_operator').append(defaultClient).trigger('change');
       
        //compute variance
        // $('#occ, #rcc').on('input', function() {
        //     let occ = parseFloat($('#occ').val()) || 0; // default to 0 if empty
        //     let rcc = parseFloat($('#rcc').val()) || 0;
            
        //     let variance = rcc - occ;      
            
        //     $('#variance').val(variance);
        // });

        //compute revised contract duration
        // $('#suspension, #time_extension').on('input', function() {
        //     let contract_duration = parseFloat($('#contract_duration').val()) || 0;
        //     let suspension = parseFloat($('#suspension').val()) || 0; // default to 0 if empty
        //     let time_extension = parseFloat($('#time_extension').val()) || 0;
            
        //     let rcd = suspension + time_extension + contract_duration;      
            
        //     $('#rcd').val(rcd);
        // });

        $(document).on('change', '.item-select', function () {
            let id = $(this).val();                     
            let row = $(this).closest('tr');          

            $.getJSON("<?= base_url('items/get-item-info2')?>",{item_id:id}, function(data) {
                console.log ("Item", data);
            
                row.find('.category').text(data.category.name); 
                row.find('.unit').text(data.unit.name); 
            });
        });

        $('.btnSave').on('click', function() {
            console.log('Save button pressed!');

            //save materials
            let rows = [];
            $('#itemTable tbody tr').each(function() {
                const row = $(this);
                if (row.find('.item-select').val()){
                    rows.push({
                        id: row.data('id'),                    
                        item_id: row.find('.item-select').val(),
                        amount: row.find('.amount').text().trim(),
                        qty: row.find('.quantity').text().trim(),                       
                        remarks: row.find('.remarks').text(),
                        price: row.find('.price').text().trim(),
                        amount: row.find('.amount').text().trim()
                    });
                }
            });

            var rs = $('#rsForm').serializeArray();
            rs.push({ name: "requested_by", value: $("#requested_by").val()});
            rs.push({ name: "prepared_by", value: $("#prepared_by").val()});
            rs.push({ name: "approved_by", value: $("#approved_by").val()});
            rs.push({ name: "purpose", value: $("#purpose").val()});            
            rs.push({ name: "materials", value: rows});

            console.log(rs);
            $.ajax({
                url: "<?= base_url('rs/update/'.$rs['id']); ?>",
                method: "POST",
                contentType: "application/json",
                data: JSON.stringify(rs),
                success: function(res) {


                    console.log("res",res);
                    if (res.status === 'success') {
                        
                        console.log("success");
                        window.location.href = "<?= base_url('rs/'); ?>";
                    


                    } else {
                        alert('Save failed. '+ res.msg);
                    }
                }
            });

            //save project details
            // $('#projForm').submit();
        });
        /* For the Project Materials */
        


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
                <td>${createItemDropdown()}</td>
                <td class="category"></td>       
                <td class="unit"></td>
                <td contenteditable="true" class="quantity"></td>
                <td contenteditable="false" class="po_no"></td>
                <td contenteditable="true" class="remarks"></td>
            </tr>`;

            $('#itemTable tbody').prepend(newRow);
            initSelect2();
        });

        //populate table with default five rows
        // for(i=1;i<=5;i++){
            // $('#addRowBtn').click(); //Initialize with one row
        // }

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
                    loadData("<?=$rs['id']?>");
                    // updateTotal();
                } else {
                    alert('Delete failed.');
                }
            }
            });
        });

        $(document).on('input', '.price, .quantity', function() {
            updateTotal();
        });
    
    });

    function updateTotal() {
        let amount = 0;
        $('#itemTable tbody tr').each(function() {
            const price = parseFloat($(this).find('.price').text()) || 0;
            const quantity = parseFloat($(this).find('.quantity').text()) || 0;
            amount = price * quantity;

            $(this).find('.amount').text(amount.toFixed(2));
        });
    }
    
    function createItemDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm item-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    function createUnitDropdown(selectedId = null) {
        return `<select class="form-select form-select-sm unit-select" data-selected="${selectedId ?? ''}"></select>`;
    }

    // function createCategoryDropdown(selectedId = null) {
    //     return `<select class="form-select form-select-sm category-select" data-selected="${selectedId ?? ''}"></select>`;
    // }

    // Load data
    function loadData(id) {
        $.getJSON("<?= base_url('rs/fetch')?>",{rs_id:id}, function(data) {

            console.log ("Data", data);

            let html = '';
            
            data.forEach(row => {
                html += `
                <tr data-id="${row.id}" class="new-row">
                    <td><input type="checkbox" class="row-check"></td>
                    <td>${row.id}</td>
                    <td>${createItemDropdown(row.item_id)}</td>
                    <td>${row.item.category.name}</td> 
                    <td>${createUnitDropdown(row.unit_id)}</td>
                    <td contenteditable="true" class="quantity">${row.qty}</td>                   
                    <td contenteditable="false" class="po_no">${row.po_no}</td>
                    <td contenteditable="true" class="remarks">${row.remarks}</td>
                </tr>`
            });

            $('#itemTable tbody').html(html);
            initSelect2();
            
        });
    }

    loadData("<?=$rs['id']?>");

    // Initialize Select2 for all category dropdowns
    function initSelect2() {
        $('.item-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');
            

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('items/fetch2'); ?>",
                    dataType: 'json',                        
                    processResults: data => data,

                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                },
                dropdownParent: $("#itemTable")
            });                

            if (selected) {
                $.getJSON("<?= base_url('items/fetch2'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });


        $('.unit-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                // theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('units/fetch'); ?>",
                    dataType: 'json',
                    // delay: 250,
                    processResults: data => data,
                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                        
                   
                }
            });

            if (selected) {
                $.getJSON("<?= base_url('units/fetch'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });

        $('.category-select').each(function() {
            const $select = $(this);
            const selected = $select.data('selected');

            $select.select2({
                theme: 'bootstrap5',
                ajax: {
                    url: "<?= base_url('categories/fetch'); ?>",
                    dataType: 'json',
                    // delay: 250,
                    processResults: data => data,
                    data: function (params) {
                        return {
                        search: params.term // search term from user input
                        };
                    },
                }
            });

            if (selected) {
                $.getJSON("<?= base_url('categories/fetch'); ?>", function(data) {
                const found = data.results.find(c => c.id == selected);
                if (found) {
                    const option = new Option(found.text, found.id, true, true);
                    $select.append(option).trigger('change');
                }
                });
            }
        });
    }


</script>
<?= $this->endSection() ?>


