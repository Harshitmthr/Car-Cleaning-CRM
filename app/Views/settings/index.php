<div class="mb-4">
    <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
    <p class="text-muted">Configure application parameters, branding, and integrations.</p>
</div>

<form method="POST" action="<?php echo BASE_URL; ?>/settings" enctype="multipart/form-data">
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
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Primary Brand Color (Hex)</label>
                        <input type="color" name="primary_color" class="form-control form-control-color" value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#0066cc'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Company Address</label>
                        <textarea name="company_address" class="form-control" rows="2"><?php echo htmlspecialchars($settings['company_address'] ?? ''); ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Contact Phone</label>
                            <input type="text" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">WhatsApp Number</label>
                            <input type="text" name="contact_whatsapp" class="form-control" value="<?php echo htmlspecialchars($settings['contact_whatsapp'] ?? ''); ?>">
                        </div>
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

        <!-- Branding & QR -->
        <div class="col-md-12">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Branding & Payment Assets</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">App Logo</label>
                            <input type="file" name="app_logo" class="form-control" accept="image/*">
                            <?php if (!empty($settings['app_logo'])): ?>
                                <div class="mt-2"><img src="<?php echo BASE_URL . '/' . htmlspecialchars($settings['app_logo']); ?>" height="50" alt="Logo"></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Payment Collection QR Code</label>
                            <input type="file" name="payment_qr" class="form-control" accept="image/*">
                            <?php if (!empty($settings['payment_qr'])): ?>
                                <div class="mt-2"><img src="<?php echo BASE_URL . '/' . htmlspecialchars($settings['payment_qr']); ?>" height="100" alt="QR Code"></div>
                            <?php endif; ?>
                        </div>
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
                    </div>

                    <h6 class="fw-bold mt-4 mb-3 border-bottom pb-2">Payment Gateways</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Razorpay Key ID</label>
                            <input type="text" name="razorpay_key_id" class="form-control" value="<?php echo htmlspecialchars($settings['razorpay_key_id'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Razorpay Secret</label>
                            <input type="password" name="razorpay_secret" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Razorpay Webhook Secret</label>
                            <input type="password" name="razorpay_webhook_secret" class="form-control" placeholder="••••••••">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Cashfree Client ID</label>
                            <input type="text" name="cashfree_client_id" class="form-control" value="<?php echo htmlspecialchars($settings['cashfree_client_id'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Cashfree Secret</label>
                            <input type="password" name="cashfree_secret" class="form-control" placeholder="••••••••">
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
