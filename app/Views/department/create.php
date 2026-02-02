<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?=base_url('departments/store') ?>" method="post">
    <div class="form-group">
        <label>Code</label>
        <input type="text" name="code" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>  

   
    
    <button type="submit" class="btn btn-success">Save</button>
    <a href="<?= base_url('departments') ?>" class="btn btn-secondary">Cancel</a>
    
</form>

<?= $this->endSection() ?>
