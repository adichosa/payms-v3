
<?= $this->extend('main') ?>
<?= $this->section('content') ?>

<!-- <a href="<?= base_url('public/uploads/jvc-selfie-grabber_v1.apk') ?>" class="btn btn-sm btn-primary">
    <i class="bi bi-download"></i> Download Selfie Grabber (for Android)
</a> -->
<div class="row">
    <div class="col-3">
        Android Installer (APK)
    </div>
    <div class="col-9">
        <img src="data:image/png;base64,<?= $android_qr ?>" alt="QR Code">
    </div>
</div>

<?= $this->endSection() ?>
