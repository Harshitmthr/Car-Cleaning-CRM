<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Staff Attendance</h1>
        <p class="text-muted">View GPS-verified check-ins and check-outs.</p>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Staff Name</th>
                        <th>Check-in Time</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Verification Photo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No attendance records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $log): ?>
                            <tr>
                                <td data-label="Date" class="ps-md-4 py-3 fw-bold text-dark fs-7"><?php echo date('M d, Y', strtotime($log['date'])); ?></td>
                                <td data-label="Staff Name">
                                    <div class="fw-bold d-inline-block text-end"><?php echo htmlspecialchars($log['name']); ?>
                                    <br><span class="text-muted fs-7"><?php echo htmlspecialchars($log['mobile']); ?></span></div>
                                </td>
                                <td data-label="Check-in">
                                    <?php if ($log['check_in']): ?>
                                        <div class="text-success d-inline-block text-end"><i class="bi bi-box-arrow-in-right"></i> <?php echo date('h:i A', strtotime($log['check_in'])); ?>
                                        <br><span class="text-muted fs-7"><small>GPS: <?php echo htmlspecialchars($log['lat'] . ', ' . $log['lng']); ?></small></span></div>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Status">
                                    <?php
                                        $badge = 'bg-success';
                                        if ($log['status'] === 'Absent') $badge = 'bg-danger';
                                        if (in_array($log['status'], ['Half Day', 'Leave'])) $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($log['status']); ?></span>
                                </td>
                                <td data-label="Photo" class="text-end text-md-center pe-md-4">
                                    <?php if (!empty($log['photo_in'])): ?>
                                        <img src="<?php echo BASE_URL . '/' . htmlspecialchars($log['photo_in']); ?>" alt="Proof" class="rounded" style="width: 50px; height: 50px; object-fit: cover; cursor:pointer;" onclick="window.open(this.src)">
                                    <?php else: ?>
                                        <span class="text-muted fs-7">No Photo</span>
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
