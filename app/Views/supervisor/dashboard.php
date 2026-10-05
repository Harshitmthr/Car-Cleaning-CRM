<div class="mb-4">
    <h1 class="h4 mb-1 text-gray-800">Area Overview</h1>
    <p class="text-muted fs-7 mb-0">Today's Jobs under Supervision</p>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <?php if ($paymentQr): ?>
        <button class="btn btn-outline-secondary w-100 me-2" onclick="showQrCode()">
            <i class="bi bi-qr-code"></i> Show Company QR
        </button>
    <?php endif; ?>
</div>

<div class="row g-3">
    <?php if (empty($jobs)): ?>
        <div class="col-12 text-center py-5">
            <h5 class="text-muted">No jobs assigned for today in your area.</h5>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($job['registration_number']); ?></h6>
                                <p class="mb-0 text-muted fs-7"><?php echo htmlspecialchars($job['brand'] . ' ' . $job['model']); ?></p>
                            </div>
                            <?php
                                $statusBadge = 'bg-secondary';
                                if ($job['status'] === 'Completed' || $job['status'] === 'Vehicle Cleaned') $statusBadge = 'bg-success';
                                if ($job['status'] === 'Pending') $statusBadge = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?php echo $statusBadge; ?> rounded-pill"><?php echo htmlspecialchars($job['status']); ?></span>
                        </div>

                        <div class="mb-3">
                            <p class="mb-0 fs-7 text-dark"><i class="bi bi-person"></i> <?php echo htmlspecialchars($job['customer_name']); ?> (<?php echo htmlspecialchars($job['mobile']); ?>)</p>
                            <p class="mb-0 fs-7 text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['address'] ?? 'No address'); ?></p>
                            <p class="mb-0 fs-7 text-primary mt-1 fw-bold"><i class="bi bi-person-badge"></i> Cleaner: <?php echo htmlspecialchars($job['cleaner_name']); ?></p>

                            <?php if (!empty($job['proof_image'])): ?>
                                <button type="button" class="btn btn-sm btn-outline-primary fs-8 mt-2 py-0 px-2" onclick="window.open('<?php echo BASE_URL . '/' . htmlspecialchars($job['proof_image']); ?>', '_blank')">
                                    <i class="bi bi-image"></i> View Proof
                                </button>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-outline-success btn-sm flex-grow-1" onclick="collectPayment(<?php echo $job['customer_id']; ?>)">
                                <i class="bi bi-cash"></i> Collect Payment
                            </button>
                            <button class="btn btn-outline-secondary btn-sm flex-grow-1" onclick="shareDetails(<?php echo htmlspecialchars(json_encode([
                                'customer_name' => $job['customer_name'],
                                'registration' => $job['registration_number'],
                                'model' => $job['brand'] . ' ' . $job['model'],
                                'status' => $job['status']
                            ])); ?>)">
                                <i class="bi bi-whatsapp"></i> Share Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="qrModalLabel">Company QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4">
                <?php if ($paymentQr): ?>
                    <img src="<?php echo BASE_URL . '/' . htmlspecialchars($paymentQr); ?>" alt="Payment QR" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                    <p class="text-muted mt-3 mb-0">Scan to pay</p>
                <?php else: ?>
                    <p class="text-muted">No QR code configured.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Collect Payment Modal -->
<div class="modal fade" id="collectPaymentModal" tabindex="-1" aria-labelledby="collectPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="collectPaymentModalLabel">Collect Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/payments/create" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" id="paymentCustomerId">
                    <input type="hidden" name="status" value="Success">

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" class="form-control" name="amount" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="Cash">Cash</option>
                            <option value="QR">QR Code</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Transaction ID (Optional)</label>
                        <input type="text" class="form-control" name="internal_txn_id" placeholder="e.g. UPI Ref No">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showQrCode() {
    new bootstrap.Modal(document.getElementById('qrModal')).show();
}

function collectPayment(customerId) {
    document.getElementById('paymentCustomerId').value = customerId;
    new bootstrap.Modal(document.getElementById('collectPaymentModal')).show();
}

function shareDetails(jobData) {
    let text = `*Job Status Update*\n\n`;
    text += `Customer: ${jobData.customer_name}\n`;
    text += `Vehicle: ${jobData.registration} (${jobData.model})\n`;
    text += `Current Status: *${jobData.status}*\n`;

    // Attempt to open WhatsApp via web/app intent
    const url = `https://wa.me/?text=${encodeURIComponent(text)}`;
    window.open(url, '_blank');
}
</script>
