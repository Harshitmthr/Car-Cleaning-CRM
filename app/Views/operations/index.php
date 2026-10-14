<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Daily Operations</h1>
        <p class="text-muted">Manage daily cleaning assignments and job tracking.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignJobModal">
        + Assign Job
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Customer</th>
                        <th>Vehicle</th>
                        <th>Assigned Cleaner</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($jobs)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No jobs assigned.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td data-label="Date" class="ps-md-4 py-3 fw-bold text-dark fs-7"><?php echo htmlspecialchars($job['job_date']); ?></td>
                                <td data-label="Customer">
                                    <div class="fw-bold d-inline-block text-end"><?php echo htmlspecialchars($job['customer_name']); ?>
                                    <br><span class="text-muted fs-7">#<?php echo htmlspecialchars($job['customer_code']); ?></span></div>
                                </td>
                                <td data-label="Vehicle">
                                    <div class="fw-bold d-inline-block text-end"><?php echo htmlspecialchars($job['registration_number']); ?>
                                    <br><span class="text-muted fs-7"><?php echo htmlspecialchars($job['model']); ?></span></div>
                                </td>
                                <td data-label="Cleaner"><?php echo htmlspecialchars($job['cleaner_name']); ?></td>
                                <td data-label="Status">
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($job['status'] === 'Completed') $badge = 'bg-success';
                                        if ($job['status'] === 'In Progress') $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3 mb-1 d-inline-block"><?php echo htmlspecialchars($job['status']); ?></span>

                                    <?php if (!empty($job['proof_image'])): ?>
                                        <div class="mt-1 text-end text-md-start">
                                            <button type="button" class="btn btn-sm btn-outline-primary fs-8 py-0 px-2" onclick="window.open('<?php echo BASE_URL . '/' . htmlspecialchars($job['proof_image']); ?>', '_blank')">
                                                <i class="bi bi-image"></i> View Proof
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Actions" class="text-end pe-md-4">
                                    <?php if ($job['status'] !== 'Completed' && $job['status'] !== 'Vehicle Cleaned'): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/daily-operations/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this job assignment?')">Delete</button>
                                    </form>
                                    <?php else: ?>
                                        <span class="text-muted fs-8">Locked</span>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#assignJobModal').on('shown.bs.modal', function () {
        $('.select2-customer').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#assignJobModal'),
            placeholder: 'Search Customer',
            allowClear: true
        });
        $('.select2-vehicle').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#assignJobModal'),
            placeholder: 'Search Vehicle',
            allowClear: true
        });
        $('.select2-cleaner').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#assignJobModal'),
            placeholder: 'Search Cleaner',
            allowClear: true
        });
    });
});
</script>

<!-- Assign Job Modal -->
<div class="modal fade" id="assignJobModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/daily-operations/assign">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Assign Daily Job</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Customer ID</label>
                        <select name="customer_id" class="form-select select2-customer" style="width: 100%;" required>
                            <option value="">Select Customer</option>
                            <?php foreach (\app\Models\Customer::findAll(['status' => 'Active']) as $customer): ?>
                                <option value="<?php echo $customer->id; ?>"><?php echo htmlspecialchars($customer->name . ' (' . $customer->mobile . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Vehicle ID</label>
                        <select name="vehicle_id" class="form-select select2-vehicle" style="width: 100%;" required>
                            <option value="">Select Vehicle</option>
                            <?php foreach (\app\Models\Vehicle::findAll() as $vehicle): ?>
                                <option value="<?php echo $vehicle->id; ?>"><?php echo htmlspecialchars($vehicle->registration_number . ' - ' . $vehicle->model); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Assigned Cleaner</label>
                        <select name="cleaner_id" class="form-select select2-cleaner" style="width: 100%;" required>
                            <option value="">Select Cleaner</option>
                            <?php foreach (\app\Models\User::findAll(['role_id' => 4, 'status' => 'Active']) as $cleaner): ?>
                                <option value="<?php echo $cleaner->id; ?>"><?php echo htmlspecialchars($cleaner->name . ' (' . $cleaner->mobile . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Job Date</label>
                            <input type="date" name="job_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Departure Time (Optional)</label>
                            <input type="time" name="expected_departure_time" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Job</button>
                </div>
            </form>
        </div>
    </div>
</div>
