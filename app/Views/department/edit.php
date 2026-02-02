<?= $this->extend('main') ?>
<?= $this->section('content') ?>



<form action="<?= base_url('departments/update/'.$department['id']) ?>" method="post">
    <div class="form-group">
        <label>Code</label>
        <input type="text" name="code" class="form-control" value="<?= esc($department['code']) ?>" required>
    </div>    

    <div class="form-group">
        <label>Name</label>
        <input type="test" name="name" class="form-control" value="<?= esc($department['name']) ?>" required>
    </div>

  

   

    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= base_url('departments') ?>" class="btn btn-secondary">Cancel</a>
</form>

<?= $this->endSection() ?>
