<div class="dashboard-header mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <p class="text-muted">Welcome back! Here is today's overview.</p>
</div>

<div class="row g-3 mb-4">
    <!-- KPI Card -->
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2 fs-7 text-uppercase">Active Customers</h6>
                <h2 class="mb-0 fw-bold text-primary"><?php echo htmlspecialchars($activeCustomers); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2 fs-7 text-uppercase">Today's Jobs</h6>
                <h2 class="mb-0 fw-bold text-success"><?php echo htmlspecialchars($todaysJobs); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body">
                <h6 class="text-muted mb-2 fs-7 text-uppercase">Pending Jobs</h6>
                <h2 class="mb-0 fw-bold text-warning"><?php echo htmlspecialchars($pendingJobs); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity / Jobs -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="mb-0 fw-bold">Recent Jobs</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Customer</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentJobs)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No recent jobs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentJobs as $job): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($job['customer_name']); ?></div>
                                    <div class="text-muted fs-7">#<?php echo htmlspecialchars($job['customer_code']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($job['registration_number']); ?></div>
                                    <div class="text-muted fs-7"><?php echo htmlspecialchars($job['model']); ?></div>
                                </td>
                                <td>
                                    <?php
                                        $badgeClass = 'bg-secondary';
                                        if ($job['status'] === 'Completed') $badgeClass = 'bg-success';
                                        if ($job['status'] === 'In Progress') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3"><?php echo htmlspecialchars($job['status']); ?></span>
                                </td>
                                <td><?php echo htmlspecialchars($job['cleaner_name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
