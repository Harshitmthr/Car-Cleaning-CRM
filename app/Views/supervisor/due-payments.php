<div class="mb-4">
    <h1 class="h4 mb-1 text-gray-800">Due Payments</h1>
    <p class="text-muted fs-7 mb-0">Collect outstanding dues from customers</p>
</div>

<div class="mb-3">
    <input type="text" id="paymentSearch" class="form-control rounded-pill px-4" placeholder="Search by name, mobile or Code..." onkeyup="filterPayments()">
</div>

<div class="row g-3 max-w-500">
    <?php if (empty($duePayments)): ?>
        <div class="col-12 text-center py-5">
            <h5 class="text-muted">No pending payments found.</h5>
        </div>
    <?php else: ?>
        <?php foreach ($duePayments as $payment): ?>
            <div class="col-12 payment-card-container">
                <div class="card shadow-sm border-0 rounded-4 border-start border-warning border-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark payment-search-target"><?php echo htmlspecialchars($payment['customer_name']); ?></h6>
                                <p class="mb-0 text-muted fs-7"><?php echo htmlspecialchars($payment['mobile']); ?> • #<?php echo htmlspecialchars($payment['customer_code']); ?></p>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill">Due</span>
                        </div>

                        <div class="mb-3">
                            <h4 class="fw-bold text-danger mb-0">₹<?php echo htmlspecialchars($payment['amount']); ?></h4>
                            <p class="text-muted fs-7 mb-0">Date: <?php echo date('d M Y', strtotime($payment['date'])); ?></p>
                        </div>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-success btn-sm flex-grow-1" onclick="collectPayment(<?php echo $payment['customer_id']; ?>, <?php echo $payment['amount']; ?>)">
                                <i class="bi bi-cash"></i> Collect Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Collect Payment Modal -->
<div class="modal fade" id="collectPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Collect Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/payments" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" id="paymentCustomerId">
                    <input type="hidden" name="status" value="Success">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Amount (₹)</label>
                        <input type="number" step="0.01" class="form-control" name="amount" id="paymentAmount" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Payment Method</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="Cash">Cash</option>
                            <option value="QR">QR Code</option>
                            <option value="Online">Online Link Sent</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Transaction ID (Optional)</label>
                        <input type="text" class="form-control" name="internal_txn_id" placeholder="e.g. UPI Ref No">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Date</label>
                        <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterPayments() {
    let input = document.getElementById('paymentSearch').value.toLowerCase();
    let containers = document.querySelectorAll('.payment-card-container');

    containers.forEach(container => {
        let textData = container.innerText.toLowerCase();
        if (textData.includes(input)) {
            container.style.display = "";
        } else {
            container.style.display = "none";
        }
    });
}

function collectPayment(customerId, amount) {
    document.getElementById('paymentCustomerId').value = customerId;
    document.getElementById('paymentAmount').value = amount;
    new bootstrap.Modal(document.getElementById('collectPaymentModal')).show();
}
</script>
