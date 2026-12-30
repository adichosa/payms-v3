<?= $this->extend('main') ?>

<?php
$latitude = is_numeric($selfie['latitude'] ?? null) ? (float) $selfie['latitude'] : null;
$longitude = is_numeric($selfie['longitude'] ?? null) ? (float) $selfie['longitude'] : null;
$hasCoordinates = $latitude !== null && $longitude !== null && $latitude >= -90 && $latitude <= 90 && $longitude >= -180 && $longitude <= 180;
$createdAt = strtotime((string) ($selfie['created_at'] ?? ''));
$imageUrl = base_url('public/' . ltrim((string) ($selfie['image_path'] ?? ''), '/'));
?>

<?= $this->section('styles') ?>
<?php if ($hasCoordinates): ?><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"><?php endif; ?>
<style>
    .selfie-detail-image { width: 100%; max-height: 560px; object-fit: contain; background: #f3f5f8; }
    .selfie-detail-map { min-height: 360px; }
    @media (max-width: 767.98px) { .selfie-detail-map { min-height: 280px; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('selfies') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Back to selfies</a>
    <h2 class="h4 mt-2 mb-0">Selfie details</h2>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <section class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="d-flex align-items-center gap-3">
                    <span class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-person fs-5" aria-hidden="true"></i></span>
                    <div class="text-break">
                        <h3 class="h5 mb-1"><?= esc($selfie['employee_name']) ?></h3>
                        <div class="small text-muted"><i class="bi bi-calendar3 me-1" aria-hidden="true"></i><?= $createdAt ? esc(date('F j, Y · g:i A', $createdAt)) : esc($selfie['created_at'] ?? '') ?></div>
                    </div>
                </div>
            </div>
            <div class="card-body px-4">
                <img src="<?= esc($imageUrl) ?>" alt="Selfie submitted by <?= esc($selfie['employee_name']) ?>" class="selfie-detail-image rounded-3" loading="lazy">
                <div class="mt-3">
                    <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Coordinates</div>
                    <?php if ($hasCoordinates): ?>
                        <a class="text-decoration-none" target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat=<?= rawurlencode((string) $latitude) ?>&amp;mlon=<?= rawurlencode((string) $longitude) ?>#map=16/<?= rawurlencode((string) $latitude) ?>/<?= rawurlencode((string) $longitude) ?>">
                            <?= esc((string) $latitude) ?>, <?= esc((string) $longitude) ?> <i class="bi bi-box-arrow-up-right ms-1 small" aria-hidden="true"></i>
                        </a>
                    <?php else: ?><span class="text-muted">Location coordinates are unavailable.</span><?php endif; ?>
                </div>
            </div>
        </section>
    </div>
    <div class="col-lg-7">
        <section class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-4 px-4"><h3 class="h6 mb-0"><i class="bi bi-map me-2 text-primary" aria-hidden="true"></i>Submission location</h3></div>
            <div class="card-body pt-3">
                <?php if ($hasCoordinates): ?>
                    <div id="selfie-map" class="selfie-detail-map rounded-3 overflow-hidden" role="region" aria-label="Map showing selfie submission location"></div>
                <?php else: ?>
                    <div class="selfie-detail-map rounded-3 bg-light d-flex flex-column align-items-center justify-content-center text-center p-4">
                        <i class="bi bi-geo-alt text-muted fs-1 mb-2" aria-hidden="true"></i><p class="text-muted mb-0">No valid location was recorded for this selfie.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>
<?= $this->endSection() ?>

<?php if ($hasCoordinates): ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const selfieLocation = [<?= json_encode($latitude) ?>, <?= json_encode($longitude) ?>];
    const selfieMap = L.map('selfie-map').setView(selfieLocation, 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap contributors' }).addTo(selfieMap);
    L.marker(selfieLocation).addTo(selfieMap)
        .bindPopup(<?= json_encode((string) $selfie['employee_name'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>)
        .openPopup();
</script>
<?= $this->endSection() ?>
<?php endif; ?>
