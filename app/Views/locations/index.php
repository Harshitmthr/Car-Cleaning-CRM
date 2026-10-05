<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Locations & Areas</h1>
        <p class="text-muted">Manage service areas for customer and staff mapping.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLocationModal">
        + Add Area
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Area Name</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">No areas found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $area): ?>
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark"><?php echo htmlspecialchars($area->name ?? ''); ?></td>
                                <td class="text-muted fs-7"><?php echo htmlspecialchars($area->description ?? ''); ?></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editLocation(<?php echo htmlspecialchars(json_encode($area)); ?>)">Edit</button>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/locations/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $area->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this area?')">Delete</button>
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

<!-- Add/Edit Location Modal -->
<div class="modal fade" id="addLocationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="locationForm" method="POST" action="<?php echo BASE_URL; ?>/locations">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="locationModalTitle">Add Service Area</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="id" id="locationId">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Area Name</label>
                        <input type="text" name="name" id="locationName" class="form-control" placeholder="e.g. Malviya Nagar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea name="description" id="locationDesc" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="locationSubmitBtn">Save Area</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editLocation(area) {
    document.getElementById('locationModalTitle').innerText = 'Edit Service Area';
    document.getElementById('locationForm').action = '<?php echo BASE_URL; ?>/locations/update';
    document.getElementById('locationId').value = area.id;
    document.getElementById('locationName').value = area.name;
    document.getElementById('locationDesc').value = area.description || '';
    document.getElementById('locationSubmitBtn').innerText = 'Update Area';

    new bootstrap.Modal(document.getElementById('addLocationModal')).show();
}

document.getElementById('addLocationModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('locationModalTitle').innerText = 'Add Service Area';
    document.getElementById('locationForm').action = '<?php echo BASE_URL; ?>/locations';
    document.getElementById('locationForm').reset();
    document.getElementById('locationId').value = '';
    document.getElementById('locationSubmitBtn').innerText = 'Save Area';
});
</script>
