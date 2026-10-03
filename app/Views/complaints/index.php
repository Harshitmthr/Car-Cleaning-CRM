<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Complaints</h1>
        <p class="text-muted">Manage and track customer issues.</p>
    </div>
    <!-- Simple mockup button -->
    <button class="btn btn-primary" onclick="alert('Open add modal')">+ New Complaint</button>
</div>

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
                                <td><span class="badge bg-secondary rounded-pill"><?php echo htmlspecialchars($complaint->status); ?></span></td>
                                <td class="text-end pe-4">
                                    <form method="POST" action="<?php echo BASE_URL; ?>/complaints/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $complaint->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this complaint?')">Delete</button>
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
