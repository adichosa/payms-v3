<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set up PayMS account</title>
    <link rel="stylesheet" href="<?= base_url('public/css/adminlte.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/css/styles.css') ?>">
</head>
<body class="login-page bg-body-secondary">
<main class="login-box mx-auto" style="max-width: 460px; padding-top: 10vh;">
    <div class="card shadow-sm">
        <div class="card-body login-card-body">
            <h1 class="h4 mb-2">Set up your PayMS account</h1>
            <?php if (! empty($valid_token)): ?>
                <p class="text-secondary">Choose a password for <?= esc($email) ?>. This setup link can only be used once.</p>
                <?php if (! empty($error)): ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif; ?>
                <form method="post" action="<?= base_url('login/setup') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="token" value="<?= esc($token) ?>">
                    <div class="mb-3">
                        <label for="password" class="form-label">New password</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="12" maxlength="128" autocomplete="new-password" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="12" maxlength="128" autocomplete="new-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Password</button>
                </form>
            <?php else: ?>
                <div class="alert alert-warning">This setup link is invalid, expired, or already used. Ask HR to send a new link.</div>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary w-100">Back to Login</a>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
