<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Expenses</h1>
        <p class="text-muted">Track company operational costs.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addExpenseModal">+ Add Expense</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    $('#addExpenseModal').on('shown.bs.modal', function () {
        $('.select2-staff').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addExpenseModal'),
            placeholder: 'Search by Name or Mobile',
            allowClear: true
        });
    });
});

function toggleStaffSelection() {
    var category = document.getElementById('expenseCategory').value;
    var staffDiv = document.getElementById('staffSelectionDiv');
    if (category === 'Salary') {
        staffDiv.style.display = 'block';
    } else {
        staffDiv.style.display = 'none';
        staffDiv.querySelector('select').value = '';
    }
}
// Init on load
document.addEventListener('DOMContentLoaded', toggleStaffSelection);
</script>

<!-- Add Expense Modal -->
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?php echo BASE_URL; ?>/expenses">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Log Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Category</label>
                        <select name="category" class="form-select" id="expenseCategory" required onchange="toggleStaffSelection()">
                            <option value="Salary">Salary</option>
                            <option value="Fuel">Fuel</option>
                            <option value="Materials">Cleaning Materials</option>
                            <option value="Equipment">Equipment</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Misc">Miscellaneous</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3" id="staffSelectionDiv" style="display:none;">
                        <label class="form-label text-muted small fw-bold">Link to Staff (for Salary)</label>
                        <select name="staff_id" class="form-select select2-staff" style="width: 100%;">
                            <option value="">Select Staff</option>
                            <?php foreach (\app\Models\User::findAll(['status' => 'Active']) as $staff): ?>
                                <option value="<?php echo $staff->id; ?>"><?php echo htmlspecialchars($staff->name . ' (' . $staff->mobile . ' - ' . $staff->role_name . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted fs-7 text-uppercase">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Description</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No expenses recorded.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $expense): ?>
                            <tr>
                                <td class="ps-4 py-3 text-muted"><?php echo htmlspecialchars($expense->date); ?></td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($expense->category); ?></td>
                                <td class="fw-bold text-danger">₹<?php echo htmlspecialchars($expense->amount); ?></td>
                                <td class="text-muted fs-7">
                                    <?php echo htmlspecialchars($expense->description); ?>
                                    <?php if ($expense->staff_id): ?>
                                        <?php $staff = \app\Models\User::findOne(['id' => $expense->staff_id]); ?>
                                        <?php if ($staff): ?>
                                            <span class="badge bg-secondary text-white ms-1"><?php echo htmlspecialchars($staff->name); ?></span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <form method="POST" action="<?php echo BASE_URL; ?>/expenses/delete" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(\app\Core\Application::$app->session->getCsrfToken()); ?>">
                                        <input type="hidden" name="id" value="<?php echo $expense->id; ?>">
                                        <button type="submit" class="btn btn-sm btn-light text-danger" onclick="return confirm('Delete this expense record?')">Delete</button>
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
