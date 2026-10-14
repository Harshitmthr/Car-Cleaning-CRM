<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Complaints</h1>
        <p class="text-muted">Manage and track customer issues.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addComplaintModal">+ New Complaint</button>
</div>

<!-- Add Complaint Modal -->
<div class="modal fade" id="addComplaintModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/complaints">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Log New Complaint</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Customer</label>
                        <select name="customer_id" class="form-select select2-customer" style="width: 100%;" required>
                            <option value="">Select Customer</option>
                            <?php foreach (\app\Models\Customer::findAll(['status' => 'Active']) as $customer): ?>
                                <option value="<?php echo $customer->id; ?>"><?php echo htmlspecialchars($customer->name . ' (' . $customer->mobile . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Priority</label>
                        <select name="priority" class="form-select" required>
                            <option value="Low">Low</option>
                            <option value="Medium" selected>Medium</option>
                            <option value="High">High</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Complaint</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#addComplaintModal').on('shown.bs.modal', function () {
        $('.select2-customer').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addComplaintModal'),
            placeholder: 'Search Customer',
            allowClear: true
        });
    });
});
</script>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Ticket</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No complaints found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $complaint): ?>
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark"><?php echo htmlspecialchars($complaint->complaint_number); ?></td>
                                <td class="text-muted fs-7 text-truncate" style="max-width: 250px;"><?php echo htmlspecialchars($complaint->description); ?></td>
                                <td>
                                    <?php
                                        $pClass = 'text-success';
                                        if ($complaint->priority === 'High') $pClass = 'text-danger fw-bold';
                                        if ($complaint->priority === 'Medium') $pClass = 'text-warning text-dark';
                                    ?>
                                    <span class="<?php echo $pClass; ?>"><i class="bi bi-circle-fill fs-7 me-1"></i><?php echo htmlspecialchars($complaint->priority); ?></span>
                                </td>
                                <td>
                                    <?php
                                        $sBadge = 'bg-secondary';
                                        if ($complaint->status === 'Resolved') $sBadge = 'bg-success';
                                    ?>
                                    <span class="badge <?php echo $sBadge; ?> rounded-pill"><?php echo htmlspecialchars($complaint->status); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($complaint->status !== 'Resolved' && in_array(\app\Core\Application::$app->session->get('user_role'), ['Admin', 'Manager', 'Supervisor'])): ?>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/complaints/update" class="d-inline me-1">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo $complaint->id; ?>">
                                            <input type="hidden" name="status" value="Resolved">
                                            <button type="submit" class="btn btn-sm btn-outline-success">Mark Resolved</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (\app\Core\Application::$app->session->get('user_role') === 'Admin'): ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/complaints/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $complaint->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this complaint?')">Delete</button>
                                    </form>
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
