<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Payments</h1>
        <p class="text-muted">Manage all customer collections and transactions.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#collectPaymentModal">
        Collect Payment
    </button>
</div>

<!-- Collect Payment Modal -->
<div class="modal fade" id="collectPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/payments">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Record Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Customer</label>
                        <select name="customer_id" class="form-select select2-customer" required style="width: 100%;">
                            <option value="">Select Customer</option>
                            <?php
                                $customers = \app\Models\Customer::findAll(['status' => 'Active']);
                                foreach ($customers as $customer):
                                    // Get vehicles to make them searchable as well
                                    $vehicles = \app\Models\Vehicle::findAll(['customer_id' => $customer->id]);
                                    $carNumbers = array_map(function($v) { return $v->registration_number; }, $vehicles);
                                    $carText = !empty($carNumbers) ? ' - ' . implode(', ', $carNumbers) : '';
                            ?>
                                <option value="<?php echo $customer->id; ?>">
                                    <?php echo htmlspecialchars($customer->name . ' (' . $customer->mobile . ')' . $carText); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="Cash">Cash</option>
                            <option value="Online">Online / Gateway</option>
                            <option value="QR">QR Code</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Internal Transaction ID</label>
                        <input type="text" name="internal_txn_id" class="form-control" value="<?php echo 'TXN-' . time(); ?>" required readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Success">Success</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Initialize Select2 when the modal is shown
document.addEventListener('DOMContentLoaded', function() {
    $('#collectPaymentModal').on('shown.bs.modal', function () {
        $('.select2-customer').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#collectPaymentModal'),
            placeholder: 'Search by Name, Mobile or Car Number',
            allowClear: true
        });
    });
});
</script>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Txn ID</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No payments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $payment): ?>
                            <tr>
                                <td data-label="Date" class="ps-md-4 py-3 text-muted fs-7"><?php echo date('d M Y, h:i A', strtotime($payment->date)); ?></td>
                                <td data-label="Txn ID" class="font-monospace fs-7"><?php echo htmlspecialchars($payment->internal_txn_id); ?></td>
                                <td data-label="Amount" class="fw-bold text-success">₹<?php echo htmlspecialchars($payment->amount); ?></td>
                                <td data-label="Method"><?php echo htmlspecialchars($payment->payment_method); ?></td>
                                <td data-label="Status">
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($payment->status === 'Success') $badge = 'bg-success';
                                        if ($payment->status === 'Failed') $badge = 'bg-danger';
                                        if (in_array($payment->status, ['Pending', 'Processing'])) $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($payment->status); ?></span>
                                </td>
                                <td data-label="Actions" class="text-end pe-md-4">
                                    <a href="<?php echo BASE_URL; ?>/payments/receipt?id=<?php echo $payment->id; ?>" class="btn btn-sm btn-outline-primary" target="_blank">Receipt</a>
                                    <?php if (\app\Core\Application::$app->session->get('user_role') === 'Admin' && !$payment->deleted_at): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/payments/delete" class="d-inline ms-1">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $payment->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Mark this payment as deleted?')"><i class="bi bi-trash"></i> Delete</button>
                                    </form>
                                    <?php elseif (\app\Core\Application::$app->session->get('user_role') === 'Admin' && $payment->deleted_at): ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 ms-1">Deleted</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
