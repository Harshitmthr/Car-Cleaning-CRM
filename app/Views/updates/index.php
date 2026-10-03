<div class="mb-4">
    <h1 class="h3 mb-0 text-gray-800">System Updates</h1>
    <p class="text-muted">Manage software version and install patches.</p>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Current Version</h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-center align-items-center py-5">
                <h1 class="display-3 fw-bold text-primary mb-3">v<?php echo htmlspecialchars($currentVersion); ?></h1>
                <p class="text-success fw-bold"><i class="bi bi-check-circle-fill"></i> System is online</p>
                <div class="mt-4 w-100 px-4">
                    <ul class="list-group list-group-flush fs-7 text-muted">
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>PHP Version</span>
                            <span class="fw-bold text-dark"><?php echo phpversion(); ?></span>
                        </li>
                        <li class="list-group-item bg-transparent d-flex justify-content-between">
                            <span>Last Updated</span>
                            <span class="fw-bold text-dark">Today</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Install Update Package</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning fs-7 mb-4">
                    <strong>Note:</strong> Uploading a valid update ZIP will automatically put the system in maintenance mode, create a full backup, execute database migrations, and copy new files. If an error occurs, it will automatically roll back.
                </div>
                <form method="POST" action="<?php echo BASE_URL; ?>/system/updates/upload" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Select ZIP Package</label>
                        <input type="file" name="update_zip" class="form-control form-control-lg" accept=".zip" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Begin Installation</button>
                </form>
            </div>
        </div>
    </div>
</div>
