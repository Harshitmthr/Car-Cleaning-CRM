<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cleaner Dashboard</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link href="<?php echo BASE_URL; ?>/public/css/style.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-bottom: 70px; }
        .bottom-nav { position: fixed; bottom: 0; width: 100%; background: #fff; box-shadow: 0 -2px 10px rgba(0,0,0,0.05); z-index: 1030; }
        .bottom-nav .nav-link { color: #6c757d; text-align: center; font-size: 0.75rem; padding: 0.5rem 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 2px; width: 80px;}
        .bottom-nav .nav-link i { font-size: 1.4rem; display: block; margin-bottom: 0px; line-height: 1; }
        .bottom-nav .nav-link.active { color: #0066cc; font-weight: bold; }

        .cleaner-header { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 1rem; position: sticky; top: 0; z-index: 1020; }
        .fs-7 { font-size: 0.85rem; }
        .max-w-500 { max-width: 500px; margin-left: auto; margin-right: auto; }
    </style>
</head>
<body>
    <header class="cleaner-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold text-primary">Doorstep Cleaner</h5>
        <div class="d-flex align-items-center">
            <button class="btn btn-light rounded-circle position-relative p-2 me-2 border-0 bg-transparent" aria-label="Notifications" onclick="Notification.requestPermission().then(function(result) { if(result === 'granted'){ alert('Notifications Enabled!'); } })">
                 <i class="bi bi-bell fs-5"></i>
                 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                    0
                 </span>
            </button>
            <span class="badge bg-light text-dark border me-2"><i class="bi bi-person"></i> <?php echo htmlspecialchars(\app\Core\Application::$app->session->get('user_name') ?? 'Staff'); ?></span>
            <a href="<?php echo BASE_URL; ?>/logout" class="text-danger"><i class="bi bi-box-arrow-right fs-5"></i></a>
        </div>
    </header>

    <main class="container-fluid py-3">
        <?php
            use app\Core\Application;
            if ($error = Application::$app->session->getFlash('error')):
        ?>
            <div class="alert alert-danger shadow-sm rounded-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if ($success = Application::$app->session->getFlash('success')): ?>
            <div class="alert alert-success shadow-sm rounded-3"><?php echo $success; ?></div>
        <?php endif; ?>

        {{content}}
    </main>

    <!-- Bottom Navigation -->
    <nav class="bottom-nav d-flex justify-content-around">
        <?php $role = \app\Core\Application::$app->session->get('user_role'); ?>
        <?php if ($role === 'Supervisor'): ?>
            <a href="<?php echo BASE_URL; ?>/supervisor/dashboard" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/supervisor/dashboard') !== false ? 'active' : ''; ?>">
                <i class="bi bi-card-checklist"></i>
                Jobs
            </a>
            <a href="<?php echo BASE_URL; ?>/supervisor/due-payments" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/supervisor/due-payments') !== false ? 'active' : ''; ?>">
                <i class="bi bi-cash-coin"></i>
                Dues
            </a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>/cleaner/dashboard" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/cleaner/dashboard') !== false ? 'active' : ''; ?>">
                <i class="bi bi-card-checklist"></i>
                Jobs
            </a>
            <a href="<?php echo BASE_URL; ?>/cleaner/attendance" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/cleaner/attendance') !== false ? 'active' : ''; ?>">
                <i class="bi bi-camera"></i>
                Attendance
            </a>
        <?php endif; ?>
    </nav>

    <!-- Bootstrap & App JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/js/app.js"></script>
</body>
</html>
