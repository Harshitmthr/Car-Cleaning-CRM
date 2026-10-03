<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Lead CRM</h1>
        <p class="text-muted">Manage potential customers and inquiries.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLeadModal">
        + Add Lead
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Lead Name</th>
                        <th>Mobile</th>
                        <th>Vehicle</th>
                        <th>Stage</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No leads found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $lead): ?>
                            <tr>
                                <td class="ps-4 py-3 fw-bold text-dark"><?php echo htmlspecialchars($lead->name); ?></td>
                                <td><?php echo htmlspecialchars($lead->mobile); ?></td>
                                <td class="text-muted fs-7"><?php echo htmlspecialchars($lead->vehicle_details); ?></td>
                                <td>
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($lead->stage === 'Converted') $badge = 'bg-success';
                                        if (in_array($lead->stage, ['Interested', 'Trial Scheduled'])) $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($lead->stage); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <form method="POST" action="<?php echo BASE_URL; ?>/leads/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $lead->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this lead?')">Delete</button>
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

<!-- Add Lead Modal -->
<div class="modal fade" id="addLeadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/leads">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Mobile</label>
                        <input type="text" name="mobile" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Vehicle Details</label>
                        <input type="text" name="vehicle_details" class="form-control" placeholder="e.g. Hyundai Creta">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Source</label>
                        <select name="source" class="form-select">
                            <option value="WhatsApp">WhatsApp</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Referral">Referral</option>
                            <option value="Walk-in">Walk-in</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
