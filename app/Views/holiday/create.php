<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<form action="<?=base_url('holidays/store') ?>" method="post">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Type</label>
        <select class="form-select" id="type" name="type">
            <option selected disabled>Choose...</option>
            <option value="regular">Regular</option>
            <option value="special_non_working">Special Non-Working</option>
            <option value="special_working">Special Working</option>
        </select>
    </div>  

    <div class="form-group">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Recurring?</label>
        <input type="checkbox" name="recurring" class="row-check">
    </div>
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('holidays') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
