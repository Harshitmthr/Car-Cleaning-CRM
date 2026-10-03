<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">Expenses</h1>
        <p class="text-muted">Track company operational costs.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Open expense modal')">+ Add Expense</button>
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
                                <td class="text-muted fs-7"><?php echo htmlspecialchars($expense->description); ?></td>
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
