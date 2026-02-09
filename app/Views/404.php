<?= $this->extend('main') ?>

<?= $this->section('styles') ?>
<style>
   body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
        }
        .error-code {
            font-size: 8rem;
            font-weight: bold;
            color: #dc3545;
        }
        .error-message {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .btn-home {
            padding: 0.75rem 2rem;
        }
        img {
            max-width: 300px;
            margin-bottom: 20px;
        }
</style>
<?= $this->endSection() ?>
<?= $this->section('content') ?>

 <div class="error-container">
        <img src="https://cdn-icons-png.flaticon.com/512/564/564619.png" alt="404 Icon">
        <div class="error-code">404</div>
        <div class="error-message">Oops! The page you are looking for does not exist.</div>
        <a href="<?= base_url() ?>" class="btn btn-primary btn-home">Go to Homepage</a>
    </div>

<?= $this->endSection() ?>
