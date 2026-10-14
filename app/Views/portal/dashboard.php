<div class="dashboard-header mb-4">
    <h1 class="h3 mb-0 text-gray-800">My Dashboard</h1>
    <p class="text-muted">Welcome back, <?php echo htmlspecialchars($customer->name); ?>!</p>
</div>

<div class="row g-4 mb-4">
    <!-- Customer Profile / Location Update -->
    <div class="col-md-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <form method="POST" action="<?php echo BASE_URL; ?>/portal/profile">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <h5 class="fw-bold mb-3">Service Location</h5>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <input type="text" name="address" class="form-control" placeholder="Full Address" value="<?php echo htmlspecialchars($customer->address ?? ''); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="landmark" class="form-control" placeholder="Landmark" value="<?php echo htmlspecialchars($customer->landmark ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <input type="text" id="gps_lat" name="lat" class="form-control" placeholder="Latitude" value="<?php echo htmlspecialchars($customer->lat ?? ''); ?>" readonly required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" id="gps_lng" name="lng" class="form-control" placeholder="Longitude" value="<?php echo htmlspecialchars($customer->lng ?? ''); ?>" readonly required>
                        </div>
                        <div class="col-12 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-primary" onclick="pinLocation()">📍 Pin Current GPS Location</button>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Active Memberships -->
    <div class="col-md-12">
        <h5 class="fw-bold mt-2">Active Service Plans</h5>
        <div class="row g-3">
            <?php if (empty($packages)): ?>
                <div class="col-12 text-muted">You do not have any active service plans.</div>
            <?php else: ?>
                <?php foreach ($packages as $pkg): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 rounded-4 shadow-sm bg-primary text-white h-100">
                            <div class="card-body">
                                <h5 class="fw-bold"><?php echo htmlspecialchars($pkg['package_name']); ?></h5>
                                <p class="fs-7 text-white-50 mb-2"><?php echo htmlspecialchars($pkg['frequency']); ?></p>
                                <h3 class="fw-bold mb-0">₹<?php echo htmlspecialchars($pkg['price']); ?></h3>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-6 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">My Vehicles</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addVehicleModal">+ Add Vehicle</button>
            </div>
            <div class="card-body">
                <?php if (empty($vehicles)): ?>
                    <div class="text-center py-4 text-muted">You have no vehicles registered yet.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($vehicles as $vehicle): ?>
                            <div class="list-group-item px-0 py-3 d-flex align-items-center">
                                <div class="bg-light rounded-3 p-3 me-3 text-center" style="width: 60px;">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 16H9m10 0h3v-3.15a1 1 0 00-.84-.99L16 11l-2.7-3.6a2 2 0 00-1.6-.8H9.3a2 2 0 00-1.6.8L5 11l-5.16.86a1 1 0 00-.84.99V16h3m10 0a2 2 0 11-4 0m4 0a2 2 0 10-4 0m-8 0a2 2 0 11-4 0m4 0a2 2 0 10-4 0"></path></svg>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($vehicle['registration_number']); ?></h6>
                                    <p class="mb-0 text-muted fs-7"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></p>
                                </div>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-sm btn-light" onclick="editVehicle(<?php echo htmlspecialchars(json_encode($vehicle)); ?>)">Manage</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0 rounded-4 h-100 bg-primary text-white">
            <div class="card-body d-flex flex-column justify-content-center align-items-center text-center p-5">
                <h6 class="text-white-50 text-uppercase tracking-wide fw-bold mb-2">Outstanding Dues</h6>
                <h1 class="display-4 fw-bold mb-4">₹<?php echo number_format($outstandingDues ?? 0, 2); ?></h1>

                <?php if (($outstandingDues ?? 0) > 0): ?>
                    <button class="btn btn-light w-100 fw-bold text-primary mb-2" data-bs-toggle="modal" data-bs-target="#payNowModal">Pay Now</button>
                    <p class="mt-1 fs-7 text-white-50">Please clear your pending dues.</p>
                <?php else: ?>
                    <button class="btn btn-light w-100 fw-bold text-primary mb-2" data-bs-toggle="modal" data-bs-target="#payNowModal">Make Advance Payment</button>
                    <p class="mt-1 fs-7 text-white-50">No pending dues.</p>
                <?php endif; ?>

                <?php if (isset($paymentQr) && $paymentQr): ?>
                    <button class="btn btn-outline-light w-100 btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#qrModal">
                        <i class="bi bi-qr-code"></i> Show Company QR Code
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Pay Now / Record Payment Modal -->
<div class="modal fade" id="payNowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/payments">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Make a Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer->id); ?>">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" value="<?php echo ($outstandingDues > 0) ? $outstandingDues : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Payment Method</label>
                        <select class="form-select" name="payment_method" required>
                            <option value="Online">Online Gateway (Razorpay/Cashfree)</option>
                            <option value="QR">Scan QR & Upload UTR</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Transaction / UTR No.</label>
                        <input type="text" name="internal_txn_id" class="form-control" placeholder="Required if paid via QR">
                    </div>

                    <input type="hidden" name="status" value="Processing">
                    <input type="hidden" name="date" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="qrModalLabel">Scan to Pay</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center pb-4">
                <?php if (isset($paymentQr) && $paymentQr): ?>
                    <img src="<?php echo BASE_URL . '/' . htmlspecialchars($paymentQr); ?>" alt="Payment QR" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                    <p class="text-muted mt-3 mb-0">After paying, click "Make Advance Payment" / "Pay Now" and enter your UTR number.</p>
                <?php else: ?>
                    <p class="text-muted">No QR code configured.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Support / Complaints -->
<div class="card shadow-sm border-0 rounded-4 mb-4 bg-light">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Need Support?</h5>
            <p class="text-muted mb-0 fs-7">Have an issue with your service? Let us know.</p>
        </div>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#logComplaintModal">Log Complaint</button>
    </div>
</div>

<!-- Log Complaint Modal -->
<div class="modal fade" id="logComplaintModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/complaints">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Log New Complaint</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description of the issue</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Complaint</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="mb-0 fw-bold">Recent Payments</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Txn ID</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No recent payments.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td data-label="Date" class="ps-md-4 py-3 text-muted"><?php echo date('M d, Y', strtotime($payment['date'])); ?></td>
                                <td data-label="Txn ID" class="font-monospace fs-7"><?php echo htmlspecialchars($payment['internal_txn_id']); ?></td>
                                <td data-label="Method"><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                                <td data-label="Amount" class="fw-bold">₹<?php echo htmlspecialchars($payment['amount']); ?></td>
                                <td data-label="Status">
                                    <?php
                                        $badge = $payment['status'] === 'Success' ? 'bg-success' : 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill"><?php echo htmlspecialchars($payment['status']); ?></span>
                                </td>
                                <td data-label="Actions" class="text-end pe-md-4">
                                    <?php if ($payment['status'] === 'Success'): ?>
                                        <a href="<?php echo BASE_URL; ?>/payments/receipt?id=<?php echo $payment['id']; ?>" class="btn btn-sm btn-outline-primary" target="_blank">Receipt</a>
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

<!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/vehicles">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Add Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer->id); ?>">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Registration Number</label>
                        <input type="text" name="registration_number" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Brand</label>
                            <input type="text" name="brand" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Model</label>
                            <input type="text" name="model" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Color</label>
                            <input type="text" name="color" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Vehicle Type</label>
                            <select name="type" class="form-select" required>
                                <option value="Hatchback">Hatchback</option>
                                <option value="Sedan">Sedan</option>
                                <option value="SUV">SUV</option>
                                <option value="MUV">MUV</option>
                                <option value="Luxury">Luxury</option>
                                <option value="Bike">Bike</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="vehicleForm" method="POST" action="<?php echo BASE_URL; ?>/vehicles/update">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Manage Vehicle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="id" id="editVehicleId">
                    <input type="hidden" name="customer_id" value="<?php echo htmlspecialchars($customer->id); ?>">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Registration Number</label>
                        <input type="text" name="registration_number" id="editVehicleReg" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Brand</label>
                            <input type="text" name="brand" id="editVehicleBrand" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Model</label>
                            <input type="text" name="model" id="editVehicleModel" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Vehicle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editVehicle(vehicle) {
    document.getElementById('editVehicleId').value = vehicle.id;
    document.getElementById('editVehicleReg').value = vehicle.registration_number;
    document.getElementById('editVehicleBrand').value = vehicle.brand;
    document.getElementById('editVehicleModel').value = vehicle.model;

    new bootstrap.Modal(document.getElementById('editVehicleModal')).show();
}

function pinLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                document.getElementById('gps_lat').value = position.coords.latitude;
                document.getElementById('gps_lng').value = position.coords.longitude;
                alert("GPS location successfully pinned!");
            },
            (error) => {
                alert("Could not get GPS location. Please check your browser permissions.");
            },
            { enableHighAccuracy: true }
        );
    } else {
        alert("Geolocation is not supported by your browser.");
    }
}
</script>
