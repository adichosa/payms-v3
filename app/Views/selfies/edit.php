<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style>
    body {
        font-family: Arial, sans-serif;
    }
    .card {
        border: 1px solid #ddd;
        margin-bottom: 20px;
        padding: 15px;
        border-radius: 6px;
    }
    .map {
        height: 250px;
        margin-top: 10px;
    }
    .selfie-img {
        max-width: 200px;
        border-radius: 6px;
        margin-top: 10px;
    }
    .popup-img {
        max-width: 150px;
        border-radius: 6px;
        display: block;
        margin-top: 5px;
    }
    .form-group {
        margin-bottom: 0;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
<?= $this->endSection() ?>
<?= $this->section('content') ?>


<!-- <div class="card">
    <div class="row">
        <div class="col-3">
            
            <img 
                class="selfie-img" 
                src="<?= base_url('public/'.$selfie['image_path']) ?>" 
                alt="<?= esc($selfie['employee_name']) ?>">
        </div>
        <div class="col-9">
            <div class="form-group">
                <label>Employee</label>
                <?= esc($selfie['employee_name']) ?>
            </div>
            <div class="form-group">
                <small>
                    <label>Date:</label>
                <?= esc($selfie['created_at']) ?>
                </small>
            </div>
            <div class="form-group">
                <small>
                <label>Latitude:</label>
                <?= esc($selfie['latitude']) ?>
                </small>
            </div>
            <div class="form-group">
                <small>
                <label>Longitude:</label>
                <?= esc($selfie['longitude']) ?>
                </small>
            </div>
            
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            
            <div id="map" class="map"></div>
        </div>
    </div>
</div> -->

<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-center">

            <!-- Selfie -->
            <div class="col-3 text-center">
                <img
                    src="<?= base_url('public/'.$selfie['image_path']) ?>"
                    alt="<?= esc($selfie['employee_name']) ?>"
                    class="img-fluid rounded border"
                    style="max-height: 120px; object-fit: cover;"
                >
            </div>

            <!-- Details -->
            <div class="col-9">
                <h6 class="mb-1">
                    <i class="bi bi-person-fill me-1"></i>
                    <?= esc($selfie['employee_name']) ?>
                </h6>

                <small class="text-muted d-block mb-1">
                    <i class="bi bi-calendar-event me-1"></i>
                    <?= date('M d, Y • h:i A', strtotime($selfie['created_at'])) ?>
                </small>

                <small class="text-muted d-block">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                    <?= esc($selfie['latitude']) ?>, <?= esc($selfie['longitude']) ?>
                </small>
            </div>

        </div>
    </div>

    <!-- Map -->
    <div class="card-footer p-0">
        <div id="map" class="map" style="height: 220px;"></div>
    </div>
</div>


<a href="<?= base_url('selfies') ?>" class="btn btn-secondary"><< Back</a>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Initialize map
var map = L.map('map')
    .setView([<?= $selfie['latitude'] ?>, <?= $selfie['longitude'] ?>], 15);

// Tile layer
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Marker with popup showing employee name AND selfie
L.marker([<?= $selfie['latitude'] ?>, <?= $selfie['longitude'] ?>])
    .addTo(map)
    .bindPopup(`
        <strong><?= esc($selfie['employee_name']) ?></strong><br>
        <img class="popup-img" src="<?= base_url($selfie['image_path']) ?>" alt="<?= esc($selfie['employee_name']) ?>">
    `)
    .openPopup();
    </script>
<?= $this->endSection() ?>