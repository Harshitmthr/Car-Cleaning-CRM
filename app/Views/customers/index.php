<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Customers</h1>
        <p class="text-muted">Manage all customer profiles and information.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
        + Add Customer
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive table-responsive-cards">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Code</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Packages</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No customers found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $customer): ?>
                            <tr>
                                <td data-label="Code" class="ps-md-4 py-3 fw-bold text-dark fs-7"><?php echo htmlspecialchars($customer->customer_code ?? ''); ?></td>
                                <td data-label="Name" class="fw-bold"><?php echo htmlspecialchars($customer->name ?? ''); ?></td>
                                <td data-label="Mobile"><?php echo htmlspecialchars($customer->mobile ?? ''); ?></td>
                                <td data-label="Packages" class="text-muted fs-7">
                                    <?php echo !empty($customer->active_packages) ? htmlspecialchars($customer->active_packages) : '<span class="text-black-50">None</span>'; ?>
                                </td>
                                <td data-label="Joined" class="text-muted fs-7"><?php echo htmlspecialchars($customer->join_date ?? ''); ?></td>
                                <td data-label="Status">
                                    <?php
                                        $badge = 'bg-secondary';
                                        if ($customer->status === 'Active') $badge = 'bg-success';
                                        if ($customer->status === 'Hold') $badge = 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?php echo $badge; ?> rounded-pill px-3"><?php echo htmlspecialchars($customer->status ?? ''); ?></span>
                                </td>
                                <td data-label="Actions" class="text-end pe-md-4">
                                    <button class="btn btn-sm btn-outline-secondary me-1" onclick="assignPackage(<?php echo $customer->id; ?>)">Assign Package</button>
                                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editCustomer(<?php echo htmlspecialchars(json_encode($customer)); ?>)">Edit</button>
                                    <form method="POST" action="<?php echo BASE_URL; ?>/customers/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $customer->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this customer?')">Delete</button>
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

<!-- Add / Edit Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="customerForm" method="POST" action="<?php echo BASE_URL; ?>/customers">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="customerModalTitle">Add New Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="id" id="customerId">

                    <h6 class="fw-bold mb-3 mt-2">Personal Details</h6>
                    <div class="row bg-light rounded-3 p-3 mb-4 mx-0">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Full Name</label>
                            <input type="text" name="name" id="customerName" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Mobile</label>
                            <input type="text" name="mobile" id="customerMobile" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">WhatsApp</label>
                            <input type="text" name="whatsapp" id="customerWhatsapp" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted small fw-bold">Email</label>
                            <input type="email" name="email" id="customerEmail" class="form-control">
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-muted small fw-bold">Address</label>
                            <textarea name="address" id="customerAddress" class="form-control" rows="1"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Landmark</label>
                            <input type="text" name="landmark" id="customerLandmark" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Area</label>
                            <select name="area_id" id="customerArea" class="form-select">
                                <option value="">Select Area</option>
                                <?php
                                    $areas = \app\Models\Location::findAll();
                                    foreach ($areas as $area):
                                ?>
                                    <option value="<?php echo $area->id; ?>"><?php echo htmlspecialchars($area->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Status</label>
                            <select name="status" id="customerStatus" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Hold">Hold</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">Password (Leave blank to generate)</label>
                            <input type="text" name="password" class="form-control" placeholder="Optional">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3" id="vehicleDetailsTitle">Vehicle Details (Optional)</h6>
                    <div class="row bg-light rounded-3 p-3 mx-0" id="vehicleDetailsDiv">
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Type</label>
                            <select name="vehicle_type" id="customerVehicleType" class="form-select">
                                <option value="">Select</option>
                                <option value="Hatchback">Hatchback</option>
                                <option value="Sedan">Sedan</option>
                                <option value="SUV">SUV</option>
                                <option value="Luxury">Luxury</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Brand</label>
                            <input type="text" name="vehicle_brand" id="customerVehicleBrand" class="form-control" placeholder="e.g. Honda">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Model</label>
                            <input type="text" name="vehicle_model" id="customerVehicleModel" class="form-control" placeholder="e.g. City">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label text-muted small fw-bold">Reg. No.</label>
                            <input type="text" name="vehicle_reg" id="customerVehicleReg" class="form-control" placeholder="e.g. RJ14 XX 1234">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="customerSubmitBtn">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editCustomer(customer) {
    document.getElementById('customerModalTitle').innerText = 'Edit Customer';
    document.getElementById('customerForm').action = '<?php echo BASE_URL; ?>/customers/update';
    document.getElementById('customerId').value = customer.id;
    document.getElementById('customerName').value = customer.name;
    document.getElementById('customerMobile').value = customer.mobile;
    document.getElementById('customerWhatsapp').value = customer.whatsapp || '';
    document.getElementById('customerEmail').value = customer.email || '';
    document.getElementById('customerAddress').value = customer.address || '';
    document.getElementById('customerLandmark').value = customer.landmark || '';
    document.getElementById('customerArea').value = customer.area_id || '';
    document.getElementById('customerStatus').value = customer.status || 'Active';
    document.getElementById('customerSubmitBtn').innerText = 'Update Customer';

    // Optionally allow adding vehicle on edit
    document.getElementById('vehicleDetailsTitle').innerText = 'Add New Vehicle (Optional)';
    document.getElementById('vehicleDetailsTitle').style.display = 'block';
    document.getElementById('vehicleDetailsDiv').style.display = 'flex';

    new bootstrap.Modal(document.getElementById('addCustomerModal')).show();
}

// Reset form for add
document.getElementById('addCustomerModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('customerModalTitle').innerText = 'Add New Customer';
    document.getElementById('customerForm').action = '<?php echo BASE_URL; ?>/customers';
    document.getElementById('customerForm').reset();
    document.getElementById('customerId').value = '';
    document.getElementById('customerSubmitBtn').innerText = 'Save Customer';

    // Show vehicle details for add customer
    document.getElementById('vehicleDetailsTitle').innerText = 'Vehicle Details (Optional)';
    document.getElementById('vehicleDetailsTitle').style.display = 'block';
    document.getElementById('vehicleDetailsDiv').style.display = 'flex';
});

function assignPackage(customerId) {
    // Assuming you have an assign package modal, this would trigger it.
    // If it doesn't exist yet, we will prompt the user to use the specific feature.
    alert('Package assignment for customer ' + customerId + ' is accessed via their profile or specific package assignment menu.');
    // To implement fully: populate a modal with packages and send to /customers/assign-package
}
</script>

<!-- Add Package Assignment Modal -->
<div class="modal fade" id="assignPackageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form id="assignPackageForm" method="POST" action="<?php echo BASE_URL; ?>/customers/assign-package">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Assign Package</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <input type="hidden" name="customer_id" id="assignPackageCustomerId">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Package</label>
                        <select name="package_id" class="form-select" required>
                            <option value="">Select Package</option>
                            <?php foreach (\app\Models\Package::findAll() as $pkg): ?>
                                <option value="<?php echo $pkg->id; ?>"><?php echo htmlspecialchars($pkg->name . ' - ₹' . $pkg->price); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Vehicle</label>
                        <select name="vehicle_id" class="form-select" id="assignPackageVehicleId" required>
                            <option value="">Select Vehicle</option>
                            <!-- Options populated dynamically -->
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign Package</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function assignPackage(customerId) {
    document.getElementById('assignPackageCustomerId').value = customerId;

    // Fetch customer's vehicles
    fetch('<?php echo BASE_URL; ?>/api/vehicles?customer_id=' + customerId)
        .then(response => response.json())
        .then(data => {
            const vehicleSelect = document.getElementById('assignPackageVehicleId');
            vehicleSelect.innerHTML = '<option value="">Select Vehicle</option>';
            if (data.status === 'success' && data.data.length > 0) {
                data.data.forEach(vehicle => {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = vehicle.registration_number + ' - ' + vehicle.brand;
                    vehicleSelect.appendChild(option);
                });
            } else {
                const option = document.createElement('option');
                option.value = "";
                option.textContent = "No vehicles found. Please add a vehicle first.";
                vehicleSelect.appendChild(option);
            }
            new bootstrap.Modal(document.getElementById('assignPackageModal')).show();
        })
        .catch(error => {
            console.error('Error fetching vehicles:', error);
            new bootstrap.Modal(document.getElementById('assignPackageModal')).show();
        });
}
</script>
