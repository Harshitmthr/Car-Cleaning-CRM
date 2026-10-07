<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Reports</h1>
        <p class="text-muted">Generate and view system reports.</p>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo BASE_URL; ?>/reports" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">Report Type</label>
                <select name="type" class="form-select">
                    <option value="revenue" <?php echo $type === 'revenue' ? 'selected' : ''; ?>>Revenue & Collections</option>
                    <option value="expenses" <?php echo $type === 'expenses' ? 'selected' : ''; ?>>Expenses & Salaries</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?php echo htmlspecialchars($start_date); ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold small">End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?php echo htmlspecialchars($end_date); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Generate Report</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($title); ?></h5>
        <p class="text-muted fs-7">Showing data from <?php echo date('d M Y', strtotime($start_date)); ?> to <?php echo date('d M Y', strtotime($end_date)); ?></p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <?php if ($type === 'revenue'): ?>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Payment Method</th>
                            <th class="text-end pe-4">Total Amount (₹)</th>
                        </tr>
                    <?php elseif ($type === 'expenses'): ?>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Category</th>
                            <th>Description / Staff</th>
                            <th class="text-end pe-4">Amount (₹)</th>
                        </tr>
                    <?php endif; ?>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No data found for this period.</td>
                        </tr>
                    <?php else: ?>
                        <?php
                            $totalSum = 0;
                            foreach ($data as $row):
                        ?>
                            <?php if ($type === 'revenue'): ?>
                                <?php $totalSum += $row['total_amount']; ?>
                                <tr>
                                    <td class="ps-4 py-3 text-muted"><?php echo date('d M Y', strtotime($row['report_date'])); ?></td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['payment_method']); ?></td>
                                    <td class="text-end pe-4 fw-bold text-success">₹<?php echo number_format($row['total_amount'], 2); ?></td>
                                </tr>
                            <?php elseif ($type === 'expenses'): ?>
                                <?php $totalSum += $row['amount']; ?>
                                <tr>
                                    <td class="ps-4 py-3 text-muted"><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                                    <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td class="text-muted fs-7">
                                        <?php echo htmlspecialchars($row['description']); ?>
                                        <?php if ($row['staff_name']): ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1">Staff: <?php echo htmlspecialchars($row['staff_name']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-danger">₹<?php echo number_format($row['amount'], 2); ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <tr class="bg-light">
                            <td colspan="<?php echo $type === 'revenue' ? '2' : '3'; ?>" class="text-end fw-bold text-uppercase ps-4 py-3">Total</td>
                            <td class="text-end pe-4 fw-bold fs-5 <?php echo $type === 'revenue' ? 'text-success' : 'text-danger'; ?>">
                                ₹<?php echo number_format($totalSum, 2); ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>