<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<!-- 

<form method="post" action="<?= base_url('dtr/upload') ?>" enctype="multipart/form-data">
    <div class="form-group">
        <input type="file" name="text_file" class="custom-file-input" required>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Upload</button>
    </div>
</form> -->

<div class="container mt-5">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Upload DTR</h3>
        </div>

        <form action="<?= base_url('dtr/import') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="card-body">
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>
                <div class="form-group">
                    <label for="customFile">Select file</label>
                    <div class="custom-file">
                        <input type="file" name="dat_file" class="custom-file-input" required>
                        <label class="custom-file-label">Choose file</label>
                    </div>
                </div>

                
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload
                </button>
                <a href="<?= base_url('dtr') ?>" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.custom-file-input').forEach(function(input){
    input.addEventListener('change', function(e){
        var fileName = e.target.files[0].name;
        var label = e.target.nextElementSibling;
        label.textContent = fileName;
    });
});
</script>
<?= $this->endSection() ?>