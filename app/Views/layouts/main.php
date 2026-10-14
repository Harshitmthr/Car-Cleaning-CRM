<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Doorstep Car Cleaning CRM</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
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
            <button class="btn btn-light rounded-circle position-relative p-2" aria-label="Notifications" onclick="alert('No new notifications')">
                 <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
                 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                    0
                 </span>
            </button>
        </div>
    </header>

    <div class="d-flex">
        <?php $currentUserRole = \app\Core\Application::$app->session->get('user_role'); ?>
        <!-- Sidebar Drawer -->
        <nav id="sidebarMenu" class="sidebar bg-white shadow-sm flex-column p-3">
            <h6 class="text-uppercase text-muted mb-3 fs-7 fw-bold" style="letter-spacing: 0.5px;">Main Menu</h6>
            <ul class="nav flex-column mb-auto gap-1">
                <?php if ($currentUserRole === 'Customer'): ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/portal" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/portal') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        My Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/complaints" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/complaints') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        My Complaints
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/dashboard" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/dashboard') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                        Dashboard
                    </a>
                </li>
                <?php if (in_array($currentUserRole, ['Admin', 'Manager'])): ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/leads" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/leads') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        Leads CRM
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/customers" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/customers') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Customers
                    </a>
                </li>
                <?php if (in_array($currentUserRole, ['Admin', 'Manager'])): ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/staff" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/staff') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><polyline points="17 11 19 13 23 9"></polyline></svg>
                        Staff Management
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/daily-operations" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/daily-operations') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                        Daily Operations
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/attendance" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/attendance') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        Attendance Logs
                    </a>
                </li>

                <?php if (in_array($currentUserRole, ['Admin', 'Manager'])): ?>
                <h6 class="text-uppercase text-muted mb-2 mt-4 fs-7 fw-bold" style="letter-spacing: 0.5px;">Setup & Config</h6>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/locations" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/locations') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        Locations & Areas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/packages" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/packages') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                        Service Packages
                    </a>
                </li>

                <h6 class="text-uppercase text-muted mb-2 mt-4 fs-7 fw-bold" style="letter-spacing: 0.5px;">Finance</h6>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/payments" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/payments') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        Payments
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/expenses" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/expenses') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                        Expenses
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/reports" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/reports') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        Reports
                    </a>
                </li>
                <?php endif; ?>

                <h6 class="text-uppercase text-muted mb-2 mt-4 fs-7 fw-bold" style="letter-spacing: 0.5px;">Communication</h6>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/complaints" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/complaints') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        Complaints
                    </a>
                </li>
                <?php if (in_array($currentUserRole, ['Admin', 'Manager'])): ?>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/campaigns" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/campaigns') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg>
                        Campaigns
                    </a>
                </li>
                <?php endif; ?>
                <?php endif; ?>

                <?php if ($currentUserRole === 'Admin'): ?>
                <h6 class="text-uppercase text-muted mb-2 mt-4 fs-7 fw-bold" style="letter-spacing: 0.5px;">System</h6>
                <li class="nav-item">
                    <a href="<?php echo BASE_URL; ?>/settings" class="nav-link <?php echo strpos($_SERVER['REQUEST_URI'], '/settings') !== false ? 'active' : ''; ?>">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                        Settings
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item mt-2 pt-2 border-top">
                    <a href="<?php echo BASE_URL; ?>/logout" class="nav-link text-danger d-flex align-items-center">
                        <svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none" class="me-2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        Logout
                    </a>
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

    <!-- jQuery (needed for Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap & App JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="<?php echo BASE_URL; ?>/public/js/app.js"></script>

    <script>
        // Init Revenue Chart if canvas exists
        document.addEventListener("DOMContentLoaded", function() {
            var ctx = document.getElementById('revenueChart');
            if (ctx) {
                const chartLabels = window.appChartLabels || ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
                const chartData = window.appChartData || [0, 0, 0, 0, 0, 0];
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: 'Revenue (₹)',
                            data: chartData,
                            borderColor: '#0066cc',
                            backgroundColor: 'rgba(0, 102, 204, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { borderDash: [2, 2] } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }
        });
    </script>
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
