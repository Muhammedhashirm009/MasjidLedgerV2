<?php
$categories = getCategoriesData();
$occasions = getOccasionsData();
$expenseData = getExpenseData();
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-minus-circle me-2"></i>Add Expense
                </h5>
            </div>
            <div class="card-body">
                <form id="expenseForm">
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <input type="text" class="form-control" id="description" name="description" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="occasion" class="form-label">Occasion *</label>
                        <select class="form-select" id="occasion" name="occasion" required>
                            <option value="">Select Occasion</option>
                            <?php foreach($occasions as $occasion): ?>
                                <option value="<?php echo htmlspecialchars($occasion['id']); ?>">
                                    <?php echo htmlspecialchars($occasion['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-select" id="category" name="category" required disabled>
                            <option value="">Select Occasion First</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount *</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" class="form-control" id="amount" name="amount" 
                                   step="0.01" min="0.01" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="vendor" class="form-label">Vendor/Supplier</label>
                        <input type="text" class="form-control" id="vendor" name="vendor">
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="Cash">Cash</option>
                            <option value="Check">Check</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Credit Card">Credit Card</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-plus me-1"></i>Add Expense
                    </button>
                </form>
                
                <div id="expenseMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Expenses</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="refreshExpenses()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="expensesList">
                            <?php
                            // Sort by date descending
                            usort($expenseData, function($a, $b) {
                                return strtotime($b['date']) - strtotime($a['date']);
                            });
                            
                            $recentExpenses = array_slice($expenseData, 0, 10);
                            
                            if(empty($recentExpenses)) {
                                echo '<tr><td colspan="5" class="text-center text-muted">No expenses yet</td></tr>';
                            } else {
                                foreach($recentExpenses as $expense) {
                                    echo '<tr>';
                                    echo '<td>' . date('M d', strtotime($expense['date'])) . '</td>';
                                    echo '<td>' . htmlspecialchars(substr($expense['description'], 0, 30)) . (strlen($expense['description']) > 30 ? '...' : '') . '</td>';
                                    echo '<td>' . htmlspecialchars($expense['category']) . '</td>';
                                    echo '<td class="text-danger">-₹' . number_format($expense['amount'], 2) . '</td>';
                                    echo '<td>';
                                    echo '<button class="btn btn-sm btn-outline-info me-1" onclick="viewExpenseDetails(\'' . $expense['id'] . '\')" title="View Details"><i class="fas fa-eye"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-danger" onclick="deleteExpense(\'' . $expense['id'] . '\')" title="Delete"><i class="fas fa-trash"></i></button>';
                                    echo '</td>';
                                    echo '</tr>';
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Expense Details Modal -->
<div class="modal fade" id="expenseDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Expense Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="expenseDetailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
// Handle occasion change to load categories
document.getElementById('occasion').addEventListener('change', function() {
    const occasionId = this.value;
    const categorySelect = document.getElementById('category');
    
    if (!occasionId) {
        categorySelect.innerHTML = '<option value="">Select Occasion First</option>';
        categorySelect.disabled = true;
        return;
    }
    
    // Show loading
    categorySelect.innerHTML = '<option value="">Loading...</option>';
    categorySelect.disabled = true;
    
    // Fetch categories for the selected occasion
    fetch(`ajax/process_occasions.php?action=get&id=${occasionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.occasion.categories.expense) {
                categorySelect.innerHTML = '<option value="">Select Category</option>';
                data.occasion.categories.expense.forEach(category => {
                    const option = document.createElement('option');
                    option.value = category;
                    option.textContent = category;
                    categorySelect.appendChild(option);
                });
                categorySelect.disabled = false;
            } else {
                categorySelect.innerHTML = '<option value="">No categories available</option>';
            }
        })
        .catch(error => {
            console.error('Error loading categories:', error);
            categorySelect.innerHTML = '<option value="">Error loading categories</option>';
        });
});

document.getElementById('expenseForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('expenseMessage');
    const submitButton = this.querySelector('button[type="submit"]');
    
    // Show loading state
    submitButton.disabled = true;
    const originalButtonText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
    messageDiv.innerHTML = '<div class="alert alert-info">Processing...</div>';
    
    fetch('ajax/process_expense.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
        
        if(data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            this.reset();
            document.getElementById('date').value = new Date().toISOString().split('T')[0];
            refreshExpenses();
            
            // Clear success message after 3 seconds
            setTimeout(() => {
                messageDiv.innerHTML = '';
            }, 3000);
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        // Reset button state on error
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;
        messageDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        console.error('Form submission error:', error);
    });
});

function refreshExpenses() {
    fetch('ajax/process_expense.php?action=list')
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateExpensesList(data.data);
        }
    });
}

function updateExpensesList(expenseData) {
    const tbody = document.getElementById('expensesList');
    
    if(expenseData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No expenses yet</td></tr>';
        return;
    }
    
    // Sort by date descending
    expenseData.sort((a, b) => new Date(b.date) - new Date(a.date));
    
    let html = '';
    expenseData.slice(0, 10).forEach(expense => {
        const date = new Date(expense.date).toLocaleDateString('en-US', {month: 'short', day: 'numeric'});
        const description = expense.description.length > 30 ? expense.description.substr(0, 30) + '...' : expense.description;
        html += `<tr>
            <td>${date}</td>
            <td>${description}</td>
            <td>${expense.category}</td>
            <td class="text-danger">-₹${parseFloat(expense.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
            <td>
                <button class="btn btn-sm btn-outline-info me-1" onclick="viewExpenseDetails('${expense.id}')" title="View Details"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteExpense('${expense.id}')" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    tbody.innerHTML = html;
}

function viewExpenseDetails(expenseId) {
    fetch('ajax/process_expense.php?action=get&id=' + expenseId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const expense = data.data;
            const content = `
                <div class="row">
                    <div class="col-sm-4"><strong>Description:</strong></div>
                    <div class="col-sm-8">${expense.description}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Category:</strong></div>
                    <div class="col-sm-8">${expense.category}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Amount:</strong></div>
                    <div class="col-sm-8">₹${parseFloat(expense.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Date:</strong></div>
                    <div class="col-sm-8">${new Date(expense.date).toLocaleDateString('en-US')}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Payment Method:</strong></div>
                    <div class="col-sm-8">${expense.payment_method || 'Not specified'}</div>
                </div>
                ${expense.vendor ? `
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Vendor:</strong></div>
                    <div class="col-sm-8">${expense.vendor}</div>
                </div>
                ` : ''}
                ${expense.notes ? `
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Notes:</strong></div>
                    <div class="col-sm-8">${expense.notes}</div>
                </div>
                ` : ''}
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Added On:</strong></div>
                    <div class="col-sm-8">${new Date(expense.created_at).toLocaleString('en-US')}</div>
                </div>
            `;
            
            document.getElementById('expenseDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('expenseDetailsModal')).show();
        }
    });
}

function deleteExpense(expenseId) {
    if(!confirm('Are you sure you want to delete this expense record?')) {
        return;
    }
    
    fetch('ajax/process_expense.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=delete&id=' + expenseId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            refreshExpenses();
        } else {
            alert('Error: ' + data.message);
        }
    });
}
</script>
