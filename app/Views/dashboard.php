<div class="dashboard-header mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <p class="text-muted">Welcome back! Here is today's overview.</p>
</div>

<div class="row g-3 mb-4">
    <!-- KPI Cards -->
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100" style="background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark mb-0 fs-7 fw-bold text-uppercase opacity-75">Active Customers</h6>
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" class="text-primary opacity-50"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                </div>
                <h2 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($activeCustomers ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100" style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark mb-0 fs-7 fw-bold text-uppercase opacity-75">Today's Jobs</h6>
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" class="text-success opacity-50"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                </div>
                <h2 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($todaysJobs ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100" style="background: linear-gradient(135deg, #fef9c3 0%, #fef08a 100%);">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark mb-0 fs-7 fw-bold text-uppercase opacity-75">Pending Jobs</h6>
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" class="text-warning opacity-75"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <h2 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($pendingJobs ?? 0); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card shadow-sm border-0 rounded-4 h-100" style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);">
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="text-dark mb-0 fs-7 fw-bold text-uppercase opacity-75">Outstanding Dues</h6>
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" class="text-danger opacity-50"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <h2 class="mb-0 fw-bold text-dark">₹<?php echo htmlspecialchars($outstandingDues ?? 0); ?></h2>
            </div>
        </div>
    </div>
</div>

<script>
    window.appChartLabels = <?php echo $chartLabels ?? "[]"; ?>;
    window.appChartData = <?php echo $chartData ?? "[]"; ?>;
</script>

<div class="row g-4 mb-4">
    <!-- Chart Container -->
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Revenue Trends</h5>
                <select class="form-select form-select-sm w-auto border-0 bg-light text-muted fw-bold">
                    <option>This Month</option>
                    <option>Last Month</option>
                    <option>This Year</option>
                </select>
            </div>
            <div class="card-body">
                <!-- Placeholder for Chart.js -->
                <canvas id="revenueChart" style="min-height: 250px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h5 class="mb-0 fw-bold">Quick Actions</h5>
            </div>
            <div class="card-body d-flex flex-column gap-3 pt-3">
                <a href="<?php echo BASE_URL; ?>/customers" class="btn btn-light d-flex align-items-center p-3 rounded-3 border">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold text-dark">New Customer</div>
                        <div class="text-muted fs-7">Add a customer to the CRM</div>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>/daily-operations" class="btn btn-light d-flex align-items-center p-3 rounded-3 border">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold text-dark">Assign Jobs</div>
                        <div class="text-muted fs-7">Allocate daily cleanings</div>
                    </div>
                </a>
                <a href="<?php echo BASE_URL; ?>/payments" class="btn btn-light d-flex align-items-center p-3 rounded-3 border">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3">
                        <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                    </div>
                    <div class="text-start">
                        <div class="fw-bold text-dark">Record Payment</div>
                        <div class="text-muted fs-7">Log an incoming payment</div>
                    </div>
                </a>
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
        <div class="table-responsive table-responsive-cards">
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
                                <td data-label="Customer" class="ps-md-4 py-3">
                                    <div class="fw-bold text-dark d-inline-block text-end"><?php echo htmlspecialchars($job['customer_name']); ?>
                                    <br><span class="text-muted fs-7">#<?php echo htmlspecialchars($job['customer_code']); ?></span></div>
                                </td>
                                <td data-label="Vehicle">
                                    <div class="fw-bold d-inline-block text-end"><?php echo htmlspecialchars($job['registration_number']); ?>
                                    <br><span class="text-muted fs-7"><?php echo htmlspecialchars($job['model']); ?></span></div>
                                </td>
                                <td data-label="Status">
                                    <?php
                                        $badgeClass = 'bg-secondary';
                                        if ($job['status'] === 'Completed') $badgeClass = 'bg-success';
                                        if ($job['status'] === 'In Progress') $badgeClass = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badgeClass; ?> rounded-pill px-3"><?php echo htmlspecialchars($job['status']); ?></span>
                                </td>
                                <td data-label="Assigned To" class="pe-md-4"><?php echo htmlspecialchars($job['cleaner_name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
