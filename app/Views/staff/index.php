<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Staff Management</h1>
        <p class="text-muted">Manage system users, supervisors, and cleaners.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
        + Add Staff
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Name</th>
                        <th>Role</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No staff found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $staff): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($staff->name); ?></div>
                                    <div class="text-muted fs-7"><?php echo htmlspecialchars($staff->email ?? ''); ?></div>
                                </td>
                                <td>
                                    <?php
                                        $roleMap = [1 => 'Admin', 2 => 'Manager', 3 => 'Supervisor', 4 => 'Cleaner'];
                                        echo htmlspecialchars($roleMap[$staff->role_id] ?? 'Unknown');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($staff->mobile); ?></td>
                                <td>
                                    <?php
                                        $badge = $staff->status === 'Active' ? 'bg-success' : 'bg-secondary';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($staff->status); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-light text-primary me-2 edit-staff-btn" data-staff='<?php echo htmlspecialchars(json_encode($staff)); ?>'>Edit</button>
                                    <!-- Using an empty form for secure CSRF deletion -->
                                    <form method="POST" action="<?php echo BASE_URL; ?>/staff/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $staff->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this staff member?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Staff Modal -->
<div class="modal fade" id="addStaffModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/staff">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="id" value="">

                    <h6 class="text-uppercase text-muted mb-3 fs-7 fw-bold">Basic Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Mobile</label>
                            <input type="text" name="mobile" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Role</label>
                            <select name="role_id" class="form-select" required>
                                <option value="4">Cleaner</option>
                                <option value="3">Supervisor</option>
                                <option value="2">Manager</option>
                                <option value="1">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Joining Date</label>
                            <input type="date" name="joining_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Assigned Area/Locality</label>
                            <select name="area_id" class="form-select select2-area" style="width: 100%;">
                                <option value="">Select Area</option>
                                <?php foreach (\app\Models\Location::findAll() as $area): ?>
                                    <option value="<?php echo $area->id; ?>"><?php echo htmlspecialchars($area->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Assigned Supervisor</label>
                            <select name="supervisor_id" class="form-select select2-supervisor" style="width: 100%;">
                                <option value="">None / Self</option>
                                <?php foreach (\app\Models\User::findAll(['role_id' => 3]) as $supervisor): ?>
                                    <option value="<?php echo $supervisor->id; ?>"><?php echo htmlspecialchars($supervisor->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <h6 class="text-uppercase text-muted mt-3 mb-3 fs-7 fw-bold">Authentication (Optional)</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="For dashboard login">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to use mobile">
                        </div>
                    </div>

                    <h6 class="text-uppercase text-muted mt-3 mb-3 fs-7 fw-bold">Additional Details</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Aadhaar Number</label>
                            <input type="text" name="aadhaar" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Emergency Contact</label>
                            <input type="text" name="emergency_contact" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Full Address</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Basic Salary</label>
                            <input type="number" step="0.01" name="salary" class="form-control" value="0.00">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Staff</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.edit-staff-btn').forEach(button => {
        button.addEventListener('click', function() {
            const staff = JSON.parse(this.dataset.staff);
            const modal = document.getElementById('addStaffModal');
            const form = modal.querySelector('form');

            form.action = '<?php echo BASE_URL; ?>/staff/update';
            form.querySelector('input[name="id"]').value = staff.id;
            form.querySelector('input[name="name"]').value = staff.name;
            form.querySelector('input[name="mobile"]').value = staff.mobile;
            form.querySelector('select[name="role_id"]').value = staff.role_id;
            form.querySelector('input[name="joining_date"]').value = staff.joining_date || '';
            form.querySelector('input[name="email"]').value = staff.email || '';
            form.querySelector('input[name="aadhaar"]').value = staff.aadhaar || '';
            form.querySelector('input[name="emergency_contact"]').value = staff.emergency_contact || '';
            form.querySelector('textarea[name="address"]').value = staff.address || '';
            form.querySelector('input[name="salary"]').value = staff.salary || '0.00';

            if (staff.area_id) form.querySelector('select[name="area_id"]').value = staff.area_id;
            if (staff.supervisor_id) form.querySelector('select[name="supervisor_id"]').value = staff.supervisor_id;

            modal.querySelector('.modal-title').textContent = 'Edit Staff Member';
            modal.querySelector('button[type="submit"]').textContent = 'Update Staff';

            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
        });
    });

    const modalElement = document.getElementById('addStaffModal');
    modalElement.addEventListener('hidden.bs.modal', function () {
        const form = modalElement.querySelector('form');
        form.action = '<?php echo BASE_URL; ?>/staff';
        form.reset();
        form.querySelector('input[name="id"]').value = '';
        modalElement.querySelector('.modal-title').textContent = 'Add New Staff';
        modalElement.querySelector('button[type="submit"]').textContent = 'Save Staff';

        $('.select2-area').val(null).trigger('change');
        $('.select2-supervisor').val(null).trigger('change');
    });

    $('#addStaffModal').on('shown.bs.modal', function () {
        $('.select2-area').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addStaffModal'),
            placeholder: 'Search Area',
            allowClear: true
        });
        $('.select2-supervisor').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addStaffModal'),
            placeholder: 'Search Supervisor',
            allowClear: true
        });
    });
});
</script>
