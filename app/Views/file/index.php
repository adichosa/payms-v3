<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
    .grabber-hero { background: linear-gradient(135deg, #123b6d 0%, #2169a8 100%); color: #fff; overflow: hidden; }
    .grabber-hero-icon { width: 64px; height: 64px; display: inline-flex; align-items: center; justify-content: center; border-radius: 18px; background: rgba(255,255,255,.14); font-size: 1.8rem; }
    .grabber-qr { width: min(100%, 250px); height: auto; background: #fff; padding: 10px; border-radius: 16px; box-shadow: 0 8px 24px rgba(20, 42, 67, .12); }
    .grabber-step { width: 34px; height: 34px; flex: 0 0 34px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; background: #e8f0fe; color: #2457a6; font-weight: 700; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-12 col-xxl-10">
        <section class="card grabber-hero border-0 shadow-sm mb-4">
            <div class="card-body p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="grabber-hero-icon"><i class="bi bi-camera-fill" aria-hidden="true"></i></span>
                            <span class="badge rounded-pill text-bg-light text-primary">Android app</span>
                        </div>
                        <h2 class="display-6 fw-semibold mb-2">Selfie Grabber</h2>
                        <p class="lead mb-4 text-white-50">Install the mobile app to capture and submit employee selfies with location details.</p>
                        <a href="<?= base_url('public/uploads/jvc-selfie-grabber_v1.apk') ?>" class="btn btn-light btn-lg text-primary fw-semibold" download>
                            <i class="bi bi-download me-2" aria-hidden="true"></i>Download APK
                        </a>
                    </div>
                    <div class="col-lg-4 text-center">
                        <div class="d-inline-block rounded-4 bg-white bg-opacity-10 p-3">
                            <img src="data:image/png;base64,<?= esc($android_qr) ?>" alt="QR code to download the Selfie Grabber Android app" class="grabber-qr">
                            <div class="small text-white mt-2"><i class="bi bi-phone me-1" aria-hidden="true"></i>Scan with your phone</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h3 class="h5 mb-3">Install the app</h3>
                <div class="row g-3">
                    <div class="col-md-4"><div class="d-flex gap-3"><span class="grabber-step">1</span><div><div class="fw-semibold">Download</div><div class="small text-muted">Scan the QR code or tap Download APK.</div></div></div></div>
                    <div class="col-md-4"><div class="d-flex gap-3"><span class="grabber-step">2</span><div><div class="fw-semibold">Open the file</div><div class="small text-muted">Find the APK in your phone’s Downloads folder.</div></div></div></div>
                    <div class="col-md-4"><div class="d-flex gap-3"><span class="grabber-step">3</span><div><div class="fw-semibold">Install</div><div class="small text-muted">Follow Android’s prompts to finish setup.</div></div></div></div>
                </div>
                <div class="alert alert-light border d-flex gap-2 align-items-start mt-4 mb-0 small" role="note">
                    <i class="bi bi-info-circle text-primary mt-1" aria-hidden="true"></i>
                    <span>If Android asks for permission to install apps from this source, allow it to continue.</span>
                </div>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>
