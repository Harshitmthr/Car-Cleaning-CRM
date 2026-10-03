<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Email & Push Campaigns</h1>
        <p class="text-muted">Broadcast messages to specific customer or staff segments.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Open compose modal')">
        + Create Campaign
    </button>
</div>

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
