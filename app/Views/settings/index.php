<div class="mb-4">
    <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
    <p class="text-muted">Configure application parameters, branding, and integrations.</p>
</div>

<form method="POST" action="<?php echo BASE_URL; ?>/settings">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">

    <div class="row g-4">
        <!-- General Settings -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">General</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="<?php echo htmlspecialchars($settings['company_name'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Currency</label>
                        <input type="text" name="currency" class="form-control" value="<?php echo htmlspecialchars($settings['currency'] ?? 'INR'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Timezone</label>
                        <input type="text" name="timezone" class="form-control" value="<?php echo htmlspecialchars($settings['timezone'] ?? 'Asia/Kolkata'); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- SMTP Settings -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">SMTP Configuration</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SMTP Host</label>
                        <input type="text" name="smtp_host" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_host'] ?? ''); ?>">
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-muted small fw-bold">SMTP Username</label>
                            <input type="text" name="smtp_user" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_user'] ?? ''); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Port</label>
                            <input type="number" name="smtp_port" class="form-control" value="<?php echo htmlspecialchars($settings['smtp_port'] ?? '587'); ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SMTP Password</label>
                        <!-- Don't echo the real password back into the form field for security -->
                        <input type="password" name="smtp_pass" class="form-control" placeholder="Leave blank to keep unchanged">
                    </div>
                </div>
            </div>
        </div>

        <!-- Integration Settings -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Integrations (VAPID & Payments)</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">VAPID Public Key</label>
                            <input type="text" name="vapid_public_key" class="form-control" value="<?php echo htmlspecialchars($settings['vapid_public_key'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">VAPID Private Key</label>
                            <input type="password" name="vapid_private_key" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Razorpay Webhook Secret</label>
                            <input type="password" name="razorpay_webhook_secret" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Cashfree Webhook Secret</label>
                            <input type="password" name="cashfree_webhook_secret" class="form-control" placeholder="••••••••">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-end">
        <button type="submit" class="btn btn-primary btn-lg px-5">Save Configuration</button>
    </div>
</form>
