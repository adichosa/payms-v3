<!DOCTYPE html>
<html>
<head>
    <title>Editable Table - CodeIgniter 4</title>
    <link rel="stylesheet" href="<?=base_url('public/css/bootstrap@5.3.2/bootstrap.min.css')?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body class="p-4">

<div class="container">
    <h3 class="mb-4">Editable Products Table</h3>

    <table class="table table-bordered table-striped" id="productTable">
        <thead class="table-dark">
            <tr>
                <th width="10%">ID</th>
                <th width="40%">Name</th>
                <th width="20%">Price</th>
                <th width="20%">Quantity</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<script>
$(document).ready(function() {
    // Fetch data from database
    function loadData() {
        $.ajax({
            url: "<?= base_url('products/fetch'); ?>",
            method: "GET",
            dataType: "json",
            success: function(data) {
                let html = '';
                data.forEach(function(row) {
                    html += `
                    <tr>
                        <td>${row.id}</td>
                        <td contenteditable="true" data-id="${row.id}" data-field="name">${row.name}</td>
                        <td contenteditable="true" data-id="${row.id}" data-field="price">${row.price}</td>
                        <td contenteditable="true" data-id="${row.id}" data-field="quantity">${row.quantity}</td>
                    </tr>`;
                });
                $('#productTable tbody').html(html);
            }
        });
    }

    loadData();

    // Update cell value when edited
    $('#productTable').on('blur', '[contenteditable="true"]', function() {
        const id = $(this).data('id');
        const field = $(this).data('field');
        const value = $(this).text();

        $.ajax({
            url: "<?= base_url('products/update'); ?>",
            method: "POST",
            data: { id: id, field: field, value: value },
            success: function(response) {
                if (response.status === 'success') {
                    console.log('Updated successfully');
                } else {
                    alert('Update failed');
                }
            }
        });
    });
});
</script>

</body>
</html>
