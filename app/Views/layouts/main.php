<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Doorstep Car Cleaning CRM</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo BASE_URL; ?>/public/css/style.css" rel="stylesheet">
    <!-- PWA Manifest -->
    <link rel="manifest" href="<?php echo BASE_URL; ?>/public/manifest.json">
    <meta name="theme-color" content="#0066cc">
</head>
<body class="bg-light">

    <!-- Mobile Header -->
    <header class="mobile-header d-flex justify-content-between align-items-center p-3 bg-white shadow-sm sticky-top">
        <button class="btn btn-light" id="menuToggle" aria-label="Menu">
            <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="brand fw-bold fs-5 text-primary">CRM Pro</div>
        <div class="actions">
            <button class="btn btn-light rounded-circle position-relative p-2" aria-label="Notifications">
                 <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                    3
                 </span>
            </button>
        </div>
    </header>

    <div class="d-flex">
        <!-- Sidebar Drawer -->
        <nav id="sidebarMenu" class="sidebar bg-white shadow-sm flex-column p-3">
            <h6 class="text-uppercase text-muted mb-3 fs-7">Main Menu</h6>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/dashboard" class="nav-link active">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/customers" class="nav-link">Customers</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/staff" class="nav-link">Staff</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/logout" class="nav-link text-danger mt-4">Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="content-wrapper flex-grow-1 p-3 p-md-4">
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
    </div>

    <!-- Bootstrap & App JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/js/app.js"></script>
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?php echo BASE_URL; ?>/public/sw.js')
                    .then(registration => console.log('SW registered'))
                    .catch(err => console.log('SW failed', err));
            });
        }
    </script>
</body>
</html>
