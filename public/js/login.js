$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '<?=base_url("login/auth") ?>', // make sure this matches your route
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            success: function(response) {
                if (response.status === 'success') {
                    $('#message').html('<p style="color:green;">' + response.message + '</p>');
                    window.location.href = '<?= site_url("dashboard") ?>';
                } else {
                    $('#message').html('<p style="color:red;">' + response.message + '</p>');
                }
            },
            error: function() {
                $('#message').html('<p style="color:red;">An unexpected error occurred.</p>');
            }
        });
    });
});
