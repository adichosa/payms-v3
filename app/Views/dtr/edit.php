<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<?php
$lastName = trim((string) ($employee['last_name'] ?? ''));
$firstName = trim((string) ($employee['first_name'] ?? ''));
$defaultEmployeeName = $lastName !== '' && $firstName !== ''
    ? $lastName . ', ' . $firstName
    : ($lastName !== '' ? $lastName : $firstName);
?>

<div class="content-wrapper">
   

    <section class="content">
        <div class="box box-default">


            <form method="get"  action="<?= site_url('dtr/edit/'.$dtr['id']) ?>">
                <div class="box-body">
                    <div class="row pb-3">
                        <div class="col-md-2">
                            <input type="date"
                                name="start_date"
                                id="start_date"
                                class="form-control"
                                value="<?= esc($start_date ?? '') ?>"
                                aria-label="Start date"
                                >
                        </div>
                        <div class="col-md-2">
                            <input type="date"
                                name="end_date"
                                id="end_date"
                                class="form-control"
                                value="<?= esc($end_date ?? '') ?>"
                                aria-label="End date"
                                >
                        </div>
                        <div class="col-md-3">
                            <select class="form-control form-select" id="employee" name="employee" 
                                            style="width:100%"></select>
                        </div>
                        <div class="col-md-2">
                            
                            <input type="text"
                                   name="bio_emp_no"
                                   id="bio_emp_no"
                                   class="form-control"
                                   value="<?= esc($bio_emp_no ?? '') ?>"
                                   placeholder="Enter emp no" />
                        </div>

                        <div class="col-md-3" style="">
                            <div class="row">
                                <div class="col-auto pr-1">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-search search"></i> Search
                                    </button>
                                
                                    <button type="button" onclick="clr()" class="btn ">
                                        <i class="fa fa-search"></i> Clear
                                    </button>
                                </div>
                                <div class="col-auto pt-1">
                                    <div class="dropdown">
                                        <button class="btn btn-link p-0" style="text-decoration: none;" data-bs-toggle="dropdown">
                                        <span style="cursor:pointer; font-size:20px;">&#8942;</span>
                                        </button>


                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#myModal" href="#">Add Manual DTR Log</a></li>
                                            <!-- <li><a class="dropdown-item" href="#">Settings</a></li>
                                            <li><a class="dropdown-item text-danger" href="#">Delete</a></li> -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </form>
        </div>

        <form method="post" action="<?= site_url('dtr/bulk-update') ?>">
            <?= csrf_field() ?>

            <div class="box box-primary">
                <div class="box-header">
                    
                </div>
                

                <div class="box-body table-responsive">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <span class="text-secondary small">
                            Showing <?= count($dtr['detail']) ?> records on this page · <?= number_format($detail_count) ?> records in this upload
                        </span>
                        <span class="text-secondary small">50 records per page</span>
                    </div>
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="checkAll">
                            </th>
                            <th>Emp No</th>
                            <th>Name</th>
                            <th>Timestamp</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($dtr['detail'] as $row): ?>
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="<?= $row['dtrd_id'] ?>">
                                </td>
                                <td><?= esc($row['bio_emp_no']) ?></td>
                                <td><?= esc(@$row['employee']['last_name'].", ". @$row['employee']['first_name'] . " " . @$row['employee']['middle_name']) ?></td>
                                <td>
                                    <input type="datetime-local"
                                           name="timestamp[<?= $row['dtrd_id'] ?>]"
                                           class="form-control"
                                           value="<?= date('Y-m-d\TH:i', strtotime($row['timestamp'])) ?>">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if ($pager->getPageCount() > 1): ?>
                        <div class="d-flex justify-content-end mt-3">
                            <?= $pager->links() ?>
                        </div>
                    <?php endif; ?>
                </div>

                <br />
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Save All
                </button>
                <button type="submit"
                    formaction="<?= site_url('dtr/bulk-delete') ?>"
                    class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to delete the selected records?')">
                    <i class="fa fa-trash"></i> Delete Selected
                </button>
            </div>
        </form>
    </section>
</div>

<div class="modal fade" 
    id="myModal" 
    data-backdrop="static"
    data-keyboard="false"            
    tabindex="-1">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
            <h5 class="modal-title">Manual DTR Entry</h5>
            <button type="button" class="close" id="closeBtn" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <div class="container-fluid">            
                
                    <div calss="row ">
                        <div class="col col-12 ">
                            <label for="inp_employee" class="form-label">Employee</label>
                            <select class="form-control form-select" id="inp_employee" name="inp_employee" 
                                style="width:100%"><option></option></select>
                        </div>
                    
                        <div class="col col-12">
                            <label for="inp_timestamp" class="form-label">Timestamp</label>
                            <input  class="form-control" type="datetime-local" id="inp_timestamp" name="inp_timestamp" 
                                style="width:100%" />
                        </div>
                    
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="cancel" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button id="save" type="button" class="btn btn-primary" >Save</button>
            </div>

        </div>
    </div>
</div>


<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
document.getElementById('checkAll').addEventListener('click', function() {
    let checkboxes = document.querySelectorAll('input[name="ids[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

document.querySelector('.btn-success').addEventListener('click', function(e) {
    if (!confirm('Save all visible DTR records?')) {
        e.preventDefault();
    }
});

$(document).ready(function() {
    let allowClose = false;

    $('#employee').select2({
        placeholder: '',
        placeholder: '-- Select an employee --',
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
    var defaultClient= new Option(<?= json_encode($defaultEmployeeName) ?>, <?= json_encode($employee['id'] ?? '') ?>, true, true);
    $('#employee').append(defaultClient).trigger('change');

   

    function toggleModalLock() 
    {
      const isEmpty = !$('#company_id').val() || !$('#inp_timestamp').val();

      if (isEmpty) {
        $('#myModal').data('bs.modal')._config.backdrop = 'static';
        $('#myModal').data('bs.modal')._config.keyboard = false;
      } else {
        $('#myModal').data('bs.modal')._config.backdrop = true;
        $('#myModal').data('bs.modal')._config.keyboard = true;
      }
    }

    $('#myModal').on('hide.bs.modal', function (e) {
        if (allowClose) {
            allowClose = false; // reset
            return; // allow close
        }

        if (!$('#inp_employee').val() || !$('#inp_timestamp').val()) {
            e.preventDefault();
            // alert('Please select a company first.');
        }
    });

    $('#myModal').on('shown.bs.modal', function () {
        $(this).find('.modal-dialog').draggable({
            handle: '.modal-header'
        });

        if (!$('#inp_employee').hasClass('select2-hidden-accessible')) {
            $('#inp_employee').select2({
                dropdownParent: $('#myModal'),
                placeholder: 'Select an employee',
                allowClear: true,
                width: '100%', // makes it fit input group width
                containerCssClass: 'form-control select2-custom',
                minimumInputLength: 0,
                ajax: {
                    url: '<?=base_url("employee/get-employees")?>', // your backend endpoint
                    dataType: 'json',
                    // delay: 250,
                    
                    
                    data: function (params) {
                        return { 
                        search: params.term || '' // search term from user input
                        };
                    },
                    processResults: function (data) {
                        return {
                        results: data.map(user => ({
                            id: user.bio_id,
                            text: user.fullname
                        }))
                        };
                    },
                    cache: true
                }
            });
        }

        
    });

    $('#inp_employee').on('select2:open', function () {
        $('.select2-dropdown').css('z-index', 1056);
    });

    // Close button control
    $('#closeBtn').on('click', function () 
    {
        $('#myModal').modal('hide');
    });

    $('#save').on('click', function () 
    {
        var manual = [];
        manual.push({ name: "dtr_id", value: '<?=$dtr['id']?>'});
        manual.push({ name: "bio_emp_no", value: $("#inp_employee").val()});
        manual.push({ name: "timestamp", value: $("#inp_timestamp").val()});
        manual.push({ name: "manual", value: 1});

        $("#save").prop("disabled", true);

        console.log("Manual",manual);
        $.ajax({
            url: "<?= base_url('dtr/store'); ?>",
            method: "POST",
            contentType: "application/json",
            data: JSON.stringify(manual),
            success: function(res) {


                console.log("res",res);
                if (res.status === 'success') {
                    
                    console.log("success");
                    
                
                    $('.search').trigger('click');

                } else {
                    alert('Save failed. '+ res.msg);
                }

                $("#save").prop("disabled", false);
            }
        });

    });

    $('#cancel').on('click', function () 
    {   
        allowClose = true;
        $('#myModal').modal('hide');
    });

    $('#start_date').on('change', function ()
    {  
        $('#inp_timestamp').val($(this).val());
    });

    
    
}); 

function clr(){
    $('#start_date').val('');
    $('#end_date').val('');
    $('#employee').val('');
    $('#bio_emp_no').val('');
    $('.search').trigger('click');
}
</script>
<?= $this->endSection() ?>


