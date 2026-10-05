<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Service Packages</h1>
        <p class="text-muted">Manage cleaning plans and packages.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPackageModal">
        + Add Package
    </button>
</div>

<div class="row g-4">
    <?php if (empty($records)): ?>
        <div class="col-12 text-center py-5 text-muted">No packages found.</div>
    <?php else: ?>
        <?php foreach ($records as $package): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($package->name ?? ''); ?></h5>
                            <span class="badge bg-primary-subtle text-primary rounded-pill"><?php echo htmlspecialchars($package->frequency ?? ''); ?></span>
                        </div>
                        <?php if(!empty($package->image_url)): ?>
                            <div class="mb-3 text-center">
                                <img src="<?php echo BASE_URL . '/' . htmlspecialchars($package->image_url); ?>" class="img-fluid rounded" style="max-height: 200px; aspect-ratio: 4/5; object-fit: cover;" alt="Package Image">
                            </div>
                        <?php endif; ?>
                        <h3 class="fw-bold mb-3">₹<?php echo htmlspecialchars($package->price ?? '0.00'); ?></h3>
                        <p class="text-muted fs-7 mb-4"><?php echo nl2br(htmlspecialchars($package->description ?? '')); ?></p>

                        <div class="d-flex justify-content-between mt-auto">
                            <button class="btn btn-sm btn-light text-primary w-50 me-2" onclick="editPackage(<?php echo htmlspecialchars(json_encode($package)); ?>)">Edit</button>
                            <form method="POST" action="<?php echo BASE_URL; ?>/packages/delete" class="w-50">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                <input type="hidden" name="id" value="<?php echo $package->id; ?>">
                                <button type="submit" class="btn btn-sm btn-light text-danger w-100" onclick="return confirm('Delete this package?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Add/Edit Package Modal -->
<div class="modal fade" id="addPackageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="packageForm" method="POST" action="<?php echo BASE_URL; ?>/packages" enctype="multipart/form-data">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="packageModalTitle">Add Service Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="id" id="packageId">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Package Name</label>
                        <input type="text" name="name" id="packageName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Price (₹)</label>
                        <input type="number" step="0.01" name="price" id="packagePrice" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Frequency</label>
                        <select name="frequency" id="packageFreq" class="form-select" required>
                            <option value="Daily">Daily</option>
                            <option value="Alternate Day">Alternate Day</option>
                            <option value="Weekly">Weekly</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea name="description" id="packageDesc" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Package Image (Optional, 4:5 portrait)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted d-block mt-1" id="packageImageHint" style="display:none;">Leave blank to keep existing image</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="packageSubmitBtn">Save Package</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPackage(pkg) {
    document.getElementById('packageModalTitle').innerText = 'Edit Service Package';
    document.getElementById('packageForm').action = '<?php echo BASE_URL; ?>/packages/update';
    document.getElementById('packageId').value = pkg.id;
    document.getElementById('packageName').value = pkg.name;
    document.getElementById('packagePrice').value = pkg.price;
    document.getElementById('packageFreq').value = pkg.frequency;
    document.getElementById('packageDesc').value = pkg.description || '';
    document.getElementById('packageSubmitBtn').innerText = 'Update Package';
    document.getElementById('packageImageHint').style.display = 'block';

    new bootstrap.Modal(document.getElementById('addPackageModal')).show();
}

document.getElementById('addPackageModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('packageModalTitle').innerText = 'Add Service Package';
    document.getElementById('packageForm').action = '<?php echo BASE_URL; ?>/packages';
    document.getElementById('packageForm').reset();
    document.getElementById('packageId').value = '';
    document.getElementById('packageSubmitBtn').innerText = 'Save Package';
    document.getElementById('packageImageHint').style.display = 'none';
});
</script>
