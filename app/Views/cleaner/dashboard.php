<div class="mb-4">
    <h1 class="h4 mb-1 text-gray-800">My Daily Jobs</h1>
    <p class="text-muted fs-7 mb-0">Server Time: <span id="serverClock" data-server-time="<?php echo $serverTime; ?>">--:--</span></p>
</div>

<div class="mb-3">
    <input type="text" id="jobSearch" class="form-control rounded-pill px-4" placeholder="Search by Car Number..." onkeyup="filterJobs()">
</div>

<div class="row g-3 max-w-500">
    <?php if (empty($jobs)): ?>
        <div class="col-12 text-center py-5">
            <h5 class="text-muted">No jobs assigned for today.</h5>
        </div>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div class="col-12 job-card-container">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="fw-bold mb-0 text-dark job-car-number"><?php echo htmlspecialchars($job['registration_number']); ?></h6>
                                <p class="mb-0 text-muted fs-7"><?php echo htmlspecialchars($job['brand'] . ' ' . $job['model']); ?> • <?php echo htmlspecialchars($job['color']); ?></p>
                            </div>
                            <?php
                                $statusBadge = 'bg-secondary';
                                if ($job['status'] === 'Completed' || $job['status'] === 'Vehicle Cleaned') $statusBadge = 'bg-success';
                                if ($job['status'] === 'Pending') $statusBadge = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?php echo $statusBadge; ?> rounded-pill"><?php echo htmlspecialchars($job['status']); ?></span>
                        </div>

                        <div class="mb-3">
                            <p class="mb-0 fs-7 text-dark"><i class="bi bi-person"></i> <?php echo htmlspecialchars($job['customer_name']); ?> (<?php echo htmlspecialchars($job['mobile']); ?>)</p>
                            <p class="mb-0 fs-7 text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($job['address'] ?? 'No address'); ?></p>
                            <p class="mb-0 fs-7 text-muted fw-bold">Parking: <?php echo htmlspecialchars($job['parking_location'] ?? 'Unknown'); ?></p>
                        </div>

                        <!-- Live Countdown Logic container -->
                        <?php if ($job['expected_departure_time'] && $job['status'] === 'Pending'): ?>
                            <div class="countdown-container p-2 rounded-3 text-center mb-3 bg-light border"
                                 data-departure="<?php echo $job['job_date'] . ' ' . $job['expected_departure_time']; ?>">
                                <div class="fs-7 text-muted mb-1">Vehicle Departs At: <strong><?php echo date('h:i A', strtotime($job['expected_departure_time'])); ?></strong></div>
                                <h4 class="fw-bold mb-0 timer-text tracking-wide">--:--:--</h4>
                                <div class="timer-status fs-7 fw-bold mt-1">Calculating...</div>
                            </div>
                        <?php endif; ?>

                        <div class="d-grid gap-2">
                            <?php if ($job['status'] === 'Pending'): ?>
                                <button class="btn btn-primary fw-bold" onclick="triggerJobCompletion(<?php echo $job['id']; ?>)">Complete Cleaning</button>
                                <button class="btn btn-outline-danger btn-sm" onclick="reportIssue(<?php echo $job['id']; ?>)">Report Issue</button>
                            <?php else: ?>
                                <button class="btn btn-light text-primary" disabled>Completed</button>
                            <?php endif; ?>

                            <?php if ($paymentQr): ?>
                                <button class="btn btn-outline-secondary btn-sm mt-2" onclick="showQrCode()">
                                    <i class="bi bi-qr-code"></i> Show QR Code
                                </button>
                            <?php endif; ?>

                            <?php if ($enablePayment === '1'): ?>
                                <button class="btn btn-outline-success btn-sm mt-1" onclick="collectPayment(<?php echo $job['customer_id']; ?>)">
                                    <i class="bi bi-cash"></i> Collect Payment
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="qrModalLabel">Company QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4">
                <?php if ($paymentQr): ?>
                    <img src="<?php echo BASE_URL . '/' . htmlspecialchars($paymentQr); ?>" alt="Payment QR" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                    <p class="text-muted mt-3 mb-0">Scan to pay</p>
                <?php else: ?>
                    <p class="text-muted">No QR code configured.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Collect Payment Modal -->
<div class="modal fade" id="collectPaymentModal" tabindex="-1" aria-labelledby="collectPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="collectPaymentModalLabel">Collect Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo BASE_URL; ?>/payments" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" id="paymentCustomerId">
                    <input type="hidden" name="status" value="Success">

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" step="0.01" class="form-control" name="amount" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="Cash">Cash</option>
                            <option value="QR">QR Code</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Transaction ID (Optional)</label>
                        <input type="text" class="form-control" name="internal_txn_id" placeholder="e.g. UPI Ref No">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="jobLoadingOverlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.8); z-index:9999; flex-direction:column; justify-content:center; align-items:center;">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <h5 class="mt-3 text-dark">Processing Image & Location...</h5>
</div>

<!-- Hidden form for capturing image and GPS -->
<form id="jobCompletionForm" method="POST" action="<?php echo BASE_URL; ?>/api/jobs/status" enctype="multipart/form-data" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
    <input type="hidden" name="job_id" id="formJobId">
    <input type="hidden" name="status" value="Completed">
    <input type="hidden" name="lat" id="formLat">
    <input type="hidden" name="lng" id="formLng">
    <!-- capture="environment" forces the rear camera on mobile -->
    <input type="file" name="proof_image" id="formImageCapture" accept="image/*" capture="environment">
</form>

<script>
function filterJobs() {
    let input = document.getElementById('jobSearch').value.toLowerCase();
    let containers = document.querySelectorAll('.job-card-container');

    containers.forEach(container => {
        let carNumber = container.querySelector('.job-car-number').innerText.toLowerCase();
        if (carNumber.includes(input)) {
            container.style.display = "";
        } else {
            container.style.display = "none";
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const clockEl = document.getElementById('serverClock');
    const serverTimestamp = parseInt(clockEl.getAttribute('data-server-time')) * 1000;
    const clientTimestamp = Date.now();
    const timeOffset = serverTimestamp - clientTimestamp; // Diff between client and server

    function updateTimers() {
        const now = new Date(Date.now() + timeOffset);
        clockEl.innerText = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });

        document.querySelectorAll('.countdown-container').forEach(container => {
            const departureStr = container.getAttribute('data-departure');
            const departureTime = new Date(departureStr.replace(' ', 'T')).getTime(); // rough parsing

            const timeLeft = departureTime - now.getTime();
            const textEl = container.querySelector('.timer-text');
            const statusEl = container.querySelector('.timer-status');

            if (timeLeft <= 0) {
                textEl.innerText = '00:00:00';
                textEl.classList.add('text-danger');
                statusEl.innerText = 'Window Expired';
                statusEl.classList.add('text-danger');
                container.classList.add('border-danger', 'bg-danger-subtle');
            } else {
                const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                textEl.innerText = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                // Color coding based on time left
                if (timeLeft < (1000 * 60 * 30)) { // less than 30 mins
                     textEl.classList.add('text-danger');
                     statusEl.innerText = 'Running Low';
                     statusEl.classList.add('text-danger');
                } else {
                     textEl.classList.remove('text-danger');
                     textEl.classList.add('text-success');
                     statusEl.innerText = 'Enough Time';
                     statusEl.classList.add('text-success');
                }
            }
        });
    }

    setInterval(updateTimers, 1000);
    updateTimers();
});

const fileInput = document.getElementById('formImageCapture');
const jobForm = document.getElementById('jobCompletionForm');

function triggerJobCompletion(id) {
    document.getElementById('formJobId').value = id;
    // Trigger camera instantly
    fileInput.click();
}

// When image is captured, get GPS and submit automatically
fileInput.addEventListener('change', (e) => {
    if (e.target.files.length > 0) {
        document.getElementById('jobLoadingOverlay').style.display = 'flex';

        // Check if Geolocation is supported
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    document.getElementById('formLat').value = position.coords.latitude;
                    document.getElementById('formLng').value = position.coords.longitude;
                    jobForm.submit();
                },
                (error) => {
                    document.getElementById('jobLoadingOverlay').style.display = 'none';
                    alert("GPS location is mandatory to complete a job. Please enable it.");
                    e.target.value = '';
                },
                { enableHighAccuracy: true, maximumAge: 0 }
            );
        } else {
            document.getElementById('jobLoadingOverlay').style.display = 'none';
            alert("Geolocation is not supported by this browser.");
            e.target.value = '';
        }
    }
});

function reportIssue(id) {
    // In a real flow, this would open a modal to select an issue type and update status accordingly
    alert("Issue reporting modal for Job ID: " + id);
}

function showQrCode() {
    new bootstrap.Modal(document.getElementById('qrModal')).show();
}

function collectPayment(customerId) {
    document.getElementById('paymentCustomerId').value = customerId;
    new bootstrap.Modal(document.getElementById('collectPaymentModal')).show();
}
</script>
