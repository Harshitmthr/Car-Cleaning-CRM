<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Email & Push Campaigns</h1>
        <p class="text-muted">Broadcast messages to specific customer or staff segments.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
        + Create Campaign
    </button>
</div>

<!-- Create Campaign Modal -->
<div class="modal fade" id="createCampaignModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/campaigns">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Compose Campaign</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Subject / Push Title</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Target Audience</label>
                        <select name="audience" class="form-select" id="audienceSelect" required>
                            <option value="All Customers">All Customers</option>
                            <option value="Active Customers">Active Customers</option>
                            <option value="Specific Area">Customers by Area</option>
                            <option value="Specific Location">Customers by Location</option>
                            <option value="All Staff">All Staff</option>
                            <option value="Cleaners">Cleaners Only</option>
                            <option value="Specific Supervisor">Cleaners under Supervisor</option>
                        </select>
                    </div>

                    <div class="mb-3" id="dynamicFilterDiv" style="display: none;">
                        <label class="form-label text-muted small fw-bold" id="dynamicFilterLabel">Filter Options</label>
                        <select name="filter_id" id="dynamicFilterSelect" class="form-select">
                            <option value="">Select option...</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Message Body (HTML Allowed)</label>
                        <textarea name="body" class="form-control" rows="5" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save as Draft</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const audienceSelect = document.getElementById('audienceSelect');
    const dynamicFilterDiv = document.getElementById('dynamicFilterDiv');
    const dynamicFilterLabel = document.getElementById('dynamicFilterLabel');
    const dynamicFilterSelect = document.getElementById('dynamicFilterSelect');

    // Server-side data for filters passed directly into JS
    const areas = <?php echo json_encode(\app\Models\Location::findAll()); ?>;
    const supervisors = <?php echo json_encode(\app\Models\User::findAll(['role_id' => 3])); ?>;

    audienceSelect.addEventListener('change', function() {
        const value = this.value;
        dynamicFilterSelect.innerHTML = '<option value="">Select option...</option>';

        if (value === 'Specific Area' || value === 'Specific Location') {
            dynamicFilterLabel.textContent = 'Select Area/Location';
            areas.forEach(area => {
                const option = document.createElement('option');
                option.value = area.id;
                option.textContent = area.name;
                dynamicFilterSelect.appendChild(option);
            });
            dynamicFilterDiv.style.display = 'block';
            dynamicFilterSelect.required = true;
        } else if (value === 'Specific Supervisor') {
            dynamicFilterLabel.textContent = 'Select Supervisor';
            supervisors.forEach(supervisor => {
                const option = document.createElement('option');
                option.value = supervisor.id;
                option.textContent = supervisor.name;
                dynamicFilterSelect.appendChild(option);
            });
            dynamicFilterDiv.style.display = 'block';
            dynamicFilterSelect.required = true;
        } else {
            dynamicFilterDiv.style.display = 'none';
            dynamicFilterSelect.required = false;
        }
    });
});
</script>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Subject</th>
                        <th>Audience</th>
                        <th>Sent To</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No campaigns created yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $campaign): ?>
                            <tr>
                                <td class="ps-4 py-3 text-muted fs-7"><?php echo date('M d, Y', strtotime($campaign->created_at)); ?></td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($campaign->subject); ?></td>
                                <td><?php echo htmlspecialchars($campaign->audience); ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($campaign->sent_count); ?></td>
                                <td>
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($campaign->status === 'Completed') $badge = 'bg-success';
                                        if ($campaign->status === 'Processing') $badge = 'bg-primary';
                                        if ($campaign->status === 'Failed') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($campaign->status); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($campaign->status === 'Draft'): ?>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/campaigns/send" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo $campaign->id; ?>">
                                            <button type="submit" class="btn btn-sm btn-primary me-2">Send Now</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/campaigns/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $campaign->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this campaign?')">Delete</button>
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
