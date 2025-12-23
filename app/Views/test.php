<?= $this->extend('main') ?>

<?= $this->section('content') ?>
<?="testdgsdfgfsdg"?>
<?= $this->endSection() ?>





<?= $this->section('scripts') ?>
<script>



$(document).ready(function() {
    $.ajax({
        url: '<?= base_url("users/get-workers"); ?>',
        type: 'POST',        // or GET
        // data: { name: 'Alexis', age: 30 },
        success: function(response) {
            console.log('Server says:', response);
        },
        error: function(xhr, status, error) {
            console.log('AJAX Error:', error);
        }
    });

});  

</script>
<?= $this->endSection() ?>






