<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
    .dtr-upload-page { max-width: 1120px; margin: 0 auto; padding: 1.5rem 1rem; }
    .dtr-upload-heading { margin-bottom: 1.5rem; }
    .dtr-upload-heading h1 { font-size: 1.65rem; font-weight: 650; margin: 0 0 .35rem; }
    .dtr-upload-heading p { color: var(--bs-secondary-color); margin: 0; }
    .dtr-upload-card { border: 0; border-radius: 1rem; box-shadow: 0 .35rem 1.5rem rgba(20, 36, 60, .08); overflow: hidden; }
    .dtr-upload-card .card-body { padding: clamp(1.25rem, 3vw, 2rem); }
    .dtr-drop-zone { display: block; padding: 2rem 1rem; text-align: center; border: 2px dashed #b8c7d8; border-radius: .85rem; background: #f8fafc; cursor: pointer; transition: border-color .15s ease, background .15s ease; }
    .dtr-drop-zone:hover, .dtr-drop-zone.is-dragging, .dtr-drop-zone:focus-within { border-color: var(--bs-primary); background: #f0f6ff; }
    .dtr-upload-icon { display: grid; place-items: center; width: 3.5rem; height: 3.5rem; margin: 0 auto 1rem; border-radius: 1rem; color: var(--bs-primary); background: #e8f1ff; font-size: 1.5rem; }
    .dtr-file-input { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
    .dtr-file-name { display: none; margin: 1rem auto 0; max-width: 100%; color: #334155; font-weight: 600; overflow-wrap: anywhere; }
    .dtr-file-name.is-visible { display: block; }
    .dtr-format-card { height: 100%; padding: 1.1rem; border: 1px solid #e5eaf0; border-radius: .8rem; background: #fff; }
    .dtr-format-card h2 { font-size: 1rem; font-weight: 650; margin: 0 0 .75rem; }
    .dtr-format-card ul { color: var(--bs-secondary-color); padding-left: 1.15rem; margin: 0; }
    .dtr-format-card li + li { margin-top: .45rem; }
    @media (max-width: 575.98px) {
        .dtr-upload-page { padding: 1rem .65rem; }
        .dtr-upload-heading h1 { font-size: 1.4rem; }
        .dtr-drop-zone { padding: 1.5rem .75rem; }
        .dtr-upload-actions .btn { width: 100%; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="dtr-upload-page">
    <header class="dtr-upload-heading">
        <h1><i class="bi bi-clock-history text-primary me-2" aria-hidden="true"></i>Upload DTR</h1>
        <p>Import attendance records from your timekeeping device.</p>
    </header>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="status">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <section class="card dtr-upload-card" aria-labelledby="dtr-upload-title">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-lg-7">
                    <h2 id="dtr-upload-title" class="h5 fw-semibold mb-1">Choose an attendance file</h2>
                    <p class="text-secondary mb-4">Select a tab-delimited file exported from your device. Maximum file size: 20 MB.</p>

                    <form action="<?= base_url('dtr/import') ?>" method="post" enctype="multipart/form-data" id="dtr-upload-form">
                        <?= csrf_field() ?>
                        <label class="dtr-drop-zone" id="dtr-drop-zone" for="dat-file">
                            <span class="dtr-upload-icon"><i class="bi bi-cloud-arrow-up" aria-hidden="true"></i></span>
                            <span class="d-block fw-semibold">Drop your file here</span>
                            <span class="d-block text-secondary small mt-1">or <span class="text-primary text-decoration-underline">browse files</span></span>
                            <span id="dtr-file-name" class="dtr-file-name" aria-live="polite"></span>
                            <input class="dtr-file-input" type="file" name="dat_file" id="dat-file" accept=".dat,.txt,text/plain" required aria-describedby="dtr-file-help">
                        </label>
                        <div id="dtr-file-help" class="form-text mt-2">Accepted file types: .dat or .txt</div>

                        <div class="dtr-upload-actions d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary px-4" id="dtr-submit" disabled>
                                <i class="bi bi-upload me-1" aria-hidden="true"></i>Upload and import
                            </button>
                            <a href="<?= base_url('dtr') ?>" class="btn btn-outline-secondary px-4">Back to DTR</a>
                        </div>
                    </form>
                </div>

                <aside class="col-lg-5" aria-label="File format requirements">
                    <div class="dtr-format-card">
                        <h2><i class="bi bi-info-circle text-primary me-2" aria-hidden="true"></i>File format</h2>
                        <ul>
                            <li>Each record must be on its own line.</li>
                            <li>Use six tab-separated columns.</li>
                            <li>Column order: employee number, timestamp, then four numeric values.</li>
                            <li>Timestamp format: <code>YYYY-MM-DD HH:MM:SS</code>.</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
    const input = document.getElementById('dat-file');
    const dropZone = document.getElementById('dtr-drop-zone');
    const fileName = document.getElementById('dtr-file-name');
    const submit = document.getElementById('dtr-submit');
    const form = document.getElementById('dtr-upload-form');

    const showFile = (file) => {
        fileName.textContent = file ? file.name : '';
        fileName.classList.toggle('is-visible', Boolean(file));
        submit.disabled = !file;
    };

    input.addEventListener('change', () => showFile(input.files[0] || null));
    ['dragenter', 'dragover'].forEach((eventName) => {
        dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.add('is-dragging');
        });
    });
    ['dragleave', 'drop'].forEach((eventName) => {
        dropZone.addEventListener(eventName, (event) => {
            event.preventDefault();
            dropZone.classList.remove('is-dragging');
        });
    });
    dropZone.addEventListener('drop', (event) => {
        if (!event.dataTransfer.files.length) return;
        input.files = event.dataTransfer.files;
        showFile(input.files[0]);
    });
    form.addEventListener('submit', () => {
        submit.disabled = true;
        submit.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Uploading…';
    });
})();
</script>
<?= $this->endSection() ?>
