<div class="mb-4">
    <h1 class="h4 mb-1 text-gray-800">My Attendance</h1>
    <p class="text-muted fs-7 mb-0">Record your daily presence.</p>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4 text-center py-4 max-w-500">
    <div class="card-body">
        <h5 class="fw-bold mb-3"><?php echo date('l, M j, Y'); ?></h5>
        <?php if ($attendance): ?>
            <?php if (!empty($attendance['check_in']) && empty($attendance['check_out'])): ?>
                <div class="text-success mb-3">
                    <i class="bi bi-check-circle-fill fs-1"></i>
                    <h5 class="mt-2">Checked In</h5>
                    <p class="text-muted fs-7">at <?php echo date('h:i A', strtotime($attendance['check_in'])); ?></p>
                </div>
                <?php if (isset($canCheckOut) && $canCheckOut): ?>
                    <button class="btn btn-warning fw-bold px-4" onclick="triggerAttendance('out')">Mark Check Out</button>
                <?php else: ?>
                    <div class="alert alert-warning fs-8 py-2">You must complete all assigned cars before checking out. (<?php echo $jobStats['pending'] ?? 0; ?> pending)</div>
                    <button class="btn btn-warning fw-bold px-4 opacity-50" disabled>Mark Check Out</button>
                <?php endif; ?>
            <?php elseif (!empty($attendance['check_in']) && !empty($attendance['check_out'])): ?>
                <div class="text-secondary mb-3">
                    <i class="bi bi-calendar-check fs-1"></i>
                    <h5 class="mt-2">Shift Completed</h5>
                    <p class="text-muted fs-7 mb-0">In: <?php echo date('h:i A', strtotime($attendance['check_in'])); ?></p>
                    <p class="text-muted fs-7">Out: <?php echo date('h:i A', strtotime($attendance['check_out'])); ?></p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-muted mb-3">
                <i class="bi bi-clock fs-1 opacity-50"></i>
                <h5 class="mt-2 text-dark">Not Checked In</h5>
            </div>
            <button class="btn btn-primary fw-bold px-5 py-2" onclick="triggerAttendance('in')">Mark Check In</button>
        <?php endif; ?>
    </div>
</div>

<div class="mb-3 max-w-500">
    <h6 class="fw-bold">Recent History</h6>
</div>
<div class="list-group list-group-flush bg-white rounded-4 shadow-sm border-0 max-w-500">
    <?php if (empty($history)): ?>
        <div class="list-group-item text-center text-muted py-4 fs-7 border-0">No attendance history found.</div>
    <?php else: ?>
        <?php foreach ($history as $record): ?>
            <div class="list-group-item border-0 border-bottom py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-bold fs-7"><?php echo date('M j, Y', strtotime($record['date'])); ?></h6>
                        <span class="badge <?php echo $record['status'] === 'Present' ? 'bg-success' : 'bg-danger'; ?> bg-opacity-10 text-<?php echo $record['status'] === 'Present' ? 'success' : 'danger'; ?> fs-8">
                            <?php echo htmlspecialchars($record['status']); ?>
                        </span>
                    </div>
                    <div class="text-end text-muted fs-8">
                        <div>In: <span class="fw-bold text-dark"><?php echo !empty($record['check_in']) ? date('h:i A', strtotime($record['check_in'])) : '--:--'; ?></span></div>
                        <div>Out: <span class="fw-bold text-dark"><?php echo !empty($record['check_out']) ? date('h:i A', strtotime($record['check_out'])) : '--:--'; ?></span></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<form id="attendanceForm" method="POST" action="<?php echo BASE_URL; ?>/api/attendance/check-in" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
    <input type="hidden" name="type" id="attendanceType">
    <input type="hidden" name="lat" id="attendanceLat">
    <input type="hidden" name="lng" id="attendanceLng">
    <input type="file" name="photo" id="attendancePhoto" accept="image/*" capture="user">
</form>

<!-- Loading Overlay -->
<div id="attendanceLoading" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; flex-direction:column; justify-content:center; align-items:center;">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <h5 class="mt-3 text-dark">Processing Location & Image...</h5>
</div>

<script>
function triggerAttendance(type) {
    document.getElementById('attendanceType').value = type;
    // Request camera instantly first
    document.getElementById('attendancePhoto').click();
}

// After photo is captured, request GPS and submit
document.getElementById('attendancePhoto').addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        document.getElementById('attendanceLoading').style.display = 'flex';

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    document.getElementById('attendanceLat').value = position.coords.latitude;
                    document.getElementById('attendanceLng').value = position.coords.longitude;
                    document.getElementById('attendanceForm').submit();
                },
                (error) => {
                    document.getElementById('attendanceLoading').style.display = 'none';
                    alert("GPS location is mandatory to mark attendance. Please enable it in your browser/device settings.");
                    e.target.value = ''; // Reset file input
                },
                { enableHighAccuracy: true, maximumAge: 0 }
            );
        } else {
            document.getElementById('attendanceLoading').style.display = 'none';
            alert("Geolocation is not supported by this browser.");
            e.target.value = ''; // Reset file input
        }
    }
});
</script>
