<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: white; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        .form-control { padding: 0.8rem; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h5 class="fw-bold text-primary">Change Your Password</h5>
            <p class="text-muted small">For your security, please set a new password before continuing.</p>
        </div>

        <?php
            use app\Core\Application;
            if ($error = Application::$app->session->getFlash('error')):
        ?>
            <div class="alert alert-danger p-2 fs-7"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>/change-password" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">New Password</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Password</button>
        </form>
    </div>
</body>
</html>
