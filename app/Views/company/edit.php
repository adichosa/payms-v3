<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('companies/update/'.$company['id']) ?>" method="post">
    <div class="row">
        <div class="col col-4">
            <div class="form-group">
                <label>Code</label>
                <input type="text" name="code" class="form-control" value="<?=$company['company_code']?>" required>
            </div>
        </div>
        <div class="col col-8">
             <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="<?=$company['company_name']?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col col-12">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?=$company['company_email']?>">
            </div>  
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card card-secondary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                <div class="card-title">Grace Period <small>(in minute)</small></div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                    <div class="row">
                        <div class="col col-12">
                            <div class="form-group">  
                                <small>*NOTE: Grace period is the n minutes allowance during clock-in before one will be considered as late.</small>                              
                                <input type="text" name="grace_period" class="form-control" value="<?=@$company['grace_period']?>">
                            </div>  
                        </div>
                    </div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card card-secondary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                <div class="card-title">Regular Working Days</div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                    <div class="row">
                        <div class="col col-6">
                            <div class="form-group">
                                <label>From</label>
                                <select class="form-select" id="working_day_from" name="working_day_from">
                                    <option value="">Select Day</option>
                                    <option value="1">Monday</option>
                                    <option value="2">Tuesday</option>
                                    <option value="3">Wednesday</option>
                                    <option value="4">Thursday</option>
                                    <option value="5">Friday</option>
                                    <option value="6">Saturday</option>
                                    <option value="7">Sunday</option>
                                </select>
                            </div>
                        </div>
                        <div class="col col-6">
                            <div class="form-group">
                                <label>To</label>
                                <select class="form-select" id="working_day_to" name="working_day_to">
                                    <option value="">Select Day</option>
                                    <option value="1">Monday</option>
                                    <option value="2">Tuesday</option>
                                    <option value="3">Wednesday</option>
                                    <option value="4">Thursday</option>
                                    <option value="5">Friday</option>
                                    <option value="6">Saturday</option>
                                    <option value="7">Sunday</option>
                                </select>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="card card-secondary card-outline mb-4">
                <!--begin::Header-->
                <div class="card-header">
                <div class="card-title">Regular Working Hours</div>
                </div>
                <!--end::Header-->
                <!--begin::Body-->
                <div class="card-body">
                    <div class="row">
                        <div class="col col-3">
                            <div class="form-group">
                                <label>In <small>(AM)</small></label>
                                <input type="time" name="in_am" class="form-control" placeholder="8:00"
                                value="<?=@$company['in_am']?>" required>
                            </div>
                        </div>
                        <div class="col col-3">
                            <div class="form-group">
                                <label>Out <small>(AM)</small></label>
                                <input type="time" name="out_am" class="form-control" placeholder="12:00"
                                value="<?=@$company['out_am']?>" required>
                            </div>
                        </div>
                        <div class="col col-3">
                            <div class="form-group">
                                <label>In <small>(PM)</small></label>
                                <input type="time" name="in_pm" class="form-control" placeholder="1:00"
                                value="<?=@$company['in_pm']?>" required>
                            </div>
                        </div>
                        <div class="col col-3">
                            <div class="form-group">
                                <label>Out <small>(PM)</small></label>
                                <input type="time" name="out_pm" class="form-control" placeholder="5:00"
                                value="<?=@$company['out_pm']?>" required>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Body-->
            </div>
        </div>
    </div>

    
   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('companies') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('#working_day_from').val('<?=@$company['working_day_from']?>');
        $('#working_day_to').val('<?=@$company['working_day_to']?>');
    });


</script>
<?= $this->endSection() ?>

