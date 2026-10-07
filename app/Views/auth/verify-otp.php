<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - CRM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: white; padding: 2.5rem; border-radius: 1rem; box-shadow: 0 10px 30px rgba(0,0,0,0.05); width: 100%; max-width: 400px; }
        .form-control { padding: 0.8rem; border-radius: 8px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .form-control:focus { background: white; box-shadow: 0 0 0 0.25rem rgba(13,110,253,.15); }
        .btn-primary { padding: 0.8rem; border-radius: 8px; font-weight: 500; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <h4 class="fw-bold text-primary">Verify OTP</h4>
            <p class="text-muted small">Enter the OTP sent to your email</p>
        </div>

        <?php
            use app\Core\Application;
            if ($error = Application::$app->session->getFlash('error')):
        ?>
            <div class="alert alert-danger p-2 fs-7"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php
            if ($success = Application::$app->session->getFlash('success')):
        ?>
            <div class="alert alert-success p-2 fs-7"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="<?php echo BASE_URL; ?>/verify-otp" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>">

            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Enter OTP</label>
                <input type="text" name="otp" class="form-control" required placeholder="123456" pattern="\d{6}">
            </div>
            <button type="submit" class="btn btn-primary w-100">Verify</button>
        </form>
    </div>
</body>
</html>
