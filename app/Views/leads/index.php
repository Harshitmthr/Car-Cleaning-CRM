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
                                <td class="text-muted fs-7"><?php echo htmlspecialchars($lead->vehicle_brand . ' ' . $lead->vehicle_model . ' (' . $lead->vehicle_reg_number . ')'); ?></td>
                                <td>
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($lead->stage === 'Converted') $badge = 'bg-success';
                                        if (in_array($lead->stage, ['Interested', 'Trial Scheduled'])) $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($lead->stage); ?></span>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($lead->stage !== 'Converted'): ?>
                                        <form method="POST" action="<?php echo BASE_URL; ?>/leads/convert" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                            <input type="hidden" name="id" value="<?php echo $lead->id; ?>">
                                            <button type="submit" class="btn btn-sm btn-light text-success me-2" onclick="return confirm('Convert this lead to a customer?')">Convert</button>
                                        </form>
                                    <?php endif; ?>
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
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Mobile Number</label>
                            <input type="text" name="mobile" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Full Address</label>
                            <input type="text" name="address" class="form-control">
                        </div>
                    </div>

                    <h6 class="text-uppercase text-muted mt-3 mb-3 fs-7 fw-bold">Vehicle Details</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Brand/Company</label>
                            <input type="text" name="vehicle_brand" class="form-control" placeholder="e.g. Hyundai">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Model</label>
                            <input type="text" name="vehicle_model" class="form-control" placeholder="e.g. Creta">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Year</label>
                            <input type="text" name="vehicle_year" class="form-control" placeholder="e.g. 2022">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Color</label>
                            <input type="text" name="vehicle_color" class="form-control" placeholder="e.g. White">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Registration Number</label>
                            <input type="text" name="vehicle_reg_number" class="form-control" placeholder="e.g. MH-01-AB-1234">
                        </div>
                    </div>

                    <h6 class="text-uppercase text-muted mt-3 mb-3 fs-7 fw-bold">Lead Details</h6>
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
