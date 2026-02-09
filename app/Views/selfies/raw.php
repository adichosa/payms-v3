<!DOCTYPE html>
<html>
<head>
    <title>Saved Selfies</title>

    <!-- Leaflet -->
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
    </style>
</head>
<body>

<h2>Saved Selfies</h2>

<?php if (empty($selfies)): ?>
    <p>No records found.</p>
<?php endif; ?>

<?php foreach ($selfies as $index => $row): ?>
    <div class="card">
        <strong>Employee:</strong> <?= esc($row['employee_name']) ?><br>
        <strong>Date:</strong> <?= esc($row['created_at']) ?><br>
        <strong>Latitude:</strong> <?= esc($row['latitude']) ?><br>
        <strong>Longitude:</strong> <?= esc($row['longitude']) ?><br>

        <!-- Show selfie image -->
        <img 
            class="selfie-img" 
            src="<?= base_url('public/'.$row['image_path']) ?>" 
            alt="<?= esc($row['employee_name']) ?>">

        <!-- Map -->
        <div id="map<?= $index ?>" class="map"></div>
    </div>

    <script>
        // Initialize map
        var map<?= $index ?> = L.map('map<?= $index ?>')
            .setView([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>], 15);

        // Tile layer
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map<?= $index ?>);

        // Marker with popup showing employee name AND selfie
        L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>])
            .addTo(map<?= $index ?>)
            .bindPopup(`
                <strong><?= esc($row['employee_name']) ?></strong><br>
                <img class="popup-img" src="<?= base_url($row['image_path']) ?>" alt="<?= esc($row['employee_name']) ?>">
            `)
            .openPopup();
    </script>
<?php endforeach; ?>

</body>
</html>
