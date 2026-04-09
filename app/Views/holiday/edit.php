<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<form action="<?=base_url('holidays/update/'.$holiday['id']) ?>" method="post">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="<?= esc($holiday['name']) ?>" required>
    </div>

    <div class="form-group">
        <label>Type</label>
        <select class="form-select" id="type" name="type">
            <option selected disabled>Choose...</option>
            <option value="regular" <?=($holiday['type']=='regular')?'selected':''?>>Regular</option>
            <option value="special_non_working" <?=($holiday['type']=='special_non_working')?'selected':''?>>Special Non-Working</option>
            <option value="special_working" <?=($holiday['type']=='special_working')?'selected':''?>>Special Working</option>
        </select>
    </div>  

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" class="form-control" value="<?= esc($holiday['date']) ?>" required>
    </div>

    <div class="form-group">
        <label>Recurring?</label>
        <input type="checkbox" name="recurring" class="row-check" <?=($holiday['is_recurring'])?'checked':''?>>
    </div>
    
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('holidays') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
