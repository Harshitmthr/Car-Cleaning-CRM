<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Vehicles</h1>
        <p class="text-muted">Manage all customer vehicles.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Open add vehicle modal')">
        + Add Vehicle
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Reg. No</th>
                        <th>Brand & Model</th>
                        <th>Type</th>
                        <th>Color</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No vehicles found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $vehicle): ?>
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark fs-6"><?php echo htmlspecialchars($vehicle->registration_number); ?></td>
                                <td><?php echo htmlspecialchars($vehicle->brand . ' ' . $vehicle->model); ?></td>
                                <td class="text-muted fs-7"><?php echo htmlspecialchars($vehicle->type); ?></td>
                                <td><?php echo htmlspecialchars($vehicle->color); ?></td>
                                <td class="text-end pe-4">
                                    <form method="POST" action="<?php echo BASE_URL; ?>/vehicles/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $vehicle->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this vehicle?')">Delete</button>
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
