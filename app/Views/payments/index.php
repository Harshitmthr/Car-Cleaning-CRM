<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Payments</h1>
        <p class="text-muted">Manage all customer collections and transactions.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Open collect payment modal')">
        Collect Payment
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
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
                                <td class="ps-4 py-3 text-muted fs-7"><?php echo date('d M Y, h:i A', strtotime($payment->date)); ?></td>
                                <td class="font-monospace fs-7"><?php echo htmlspecialchars($payment->internal_txn_id); ?></td>
                                <td class="fw-bold text-success">₹<?php echo htmlspecialchars($payment->amount); ?></td>
                                <td><?php echo htmlspecialchars($payment->payment_method); ?></td>
                                <td>
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($payment->status === 'Success') $badge = 'bg-success';
                                        if ($payment->status === 'Failed') $badge = 'bg-danger';
                                        if (in_array($payment->status, ['Pending', 'Processing'])) $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($payment->status); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light text-primary" onclick="alert('View Receipt')">Receipt</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
