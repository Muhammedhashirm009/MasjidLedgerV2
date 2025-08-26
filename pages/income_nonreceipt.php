<?php
$categories = getCategoriesData();
$occasions = getOccasionsData();
$incomeData = getNonReceiptIncomeData();
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-hand-holding-usd me-2"></i>Add Non-Receipt Income
                </h5>
            </div>
            <div class="card-body">
                <form id="nonReceiptIncomeForm">
                    <div class="mb-3">
                        <label for="donor_name" class="form-label">Donor Name *</label>
                        <input type="text" class="form-control" id="donor_name" name="donor_name" required>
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
                    
                    <!-- Category will be automatically determined by occasion -->
                    <input type="hidden" id="category" name="category" required>
                    <div class="mb-3">
                        <div class="alert alert-info py-2" id="categoryInfo" style="display: none;">
                            <small><i class="fas fa-info-circle me-1"></i>Category: <span id="selectedCategory"></span></small>
                        </div>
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
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method" name="payment_method">
                            <option value="Cash">Cash</option>
                            <option value="Check">Check</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Online">Online</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-plus me-1"></i>Add Income
                    </button>
                </form>
                
                <div id="nonReceiptIncomeMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Non-Receipt Income</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="refreshNonReceiptIncome()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Donor</th>
                                <th>Occasion</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="nonReceiptIncomeList">
                            <?php
                            // Sort by date descending
                            usort($incomeData, function($a, $b) {
                                return strtotime($b['date']) - strtotime($a['date']);
                            });
                            
                            $recentIncome = array_slice($incomeData, 0, 10);
                            
                            if(empty($recentIncome)) {
                                echo '<tr><td colspan="6" class="text-center text-muted">No non-receipt income yet</td></tr>';
                            } else {
                                foreach($recentIncome as $income) {
                                    // Get occasion name
                                    $occasionName = 'N/A';
                                    if(isset($income['occasion_id'])) {
                                        foreach($occasions as $occasion) {
                                            if($occasion['id'] === $income['occasion_id']) {
                                                $occasionName = $occasion['name'];
                                                break;
                                            }
                                        }
                                    }
                                    
                                    echo '<tr>';
                                    echo '<td>' . date('M d', strtotime($income['date'])) . '</td>';
                                    echo '<td>' . htmlspecialchars($income['donor_name']) . '</td>';
                                    echo '<td><small class="text-muted">' . htmlspecialchars($occasionName) . '</small></td>';
                                    echo '<td>' . htmlspecialchars($income['category']) . '</td>';
                                    echo '<td class="text-success">₹' . number_format($income['amount'], 2) . '</td>';
                                    echo '<td>';
                                    echo '<button class="btn btn-sm btn-outline-info me-1" onclick="viewIncomeDetails(\'' . $income['id'] . '\')" title="View Details"><i class="fas fa-eye"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-warning me-1" onclick="editNonReceiptIncome(\'' . $income['id'] . '\')" title="Edit"><i class="fas fa-edit"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-danger" onclick="deleteNonReceiptIncome(\'' . $income['id'] . '\')" title="Delete"><i class="fas fa-trash"></i></button>';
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

<!-- Income Details Modal -->
<div class="modal fade" id="incomeDetailsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Income Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="incomeDetailsContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Edit Income Modal -->
<div class="modal fade" id="editNonReceiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Non-Receipt Income</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editNonReceiptForm">
                    <input type="hidden" id="editIncomeId" name="id">
                    
                    <div class="mb-3">
                        <label for="editDonorName" class="form-label">Donor Name *</label>
                        <input type="text" class="form-control" id="editDonorName" name="donor_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editCategory" class="form-label">Category *</label>
                        <select class="form-select" id="editCategory" name="category" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories['income'] as $category): ?>
                                <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editAmount" class="form-label">Amount *</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" class="form-control" id="editAmount" name="amount" 
                                   step="0.01" min="0.01" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDate" class="form-label">Date *</label>
                        <input type="date" class="form-control" id="editDate" name="date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editPaymentMethod" class="form-label">Payment Method</label>
                        <select class="form-select" id="editPaymentMethod" name="payment_method">
                            <option value="Cash">Cash</option>
                            <option value="Check">Check</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Online">Online</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="editNotes" name="notes" rows="3"></textarea>
                    </div>
                </form>
                
                <div id="editNonReceiptMessage" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="updateNonReceiptIncome()">
                    <i class="fas fa-save me-1"></i>Update Income
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Store selected occasion for persistence
let selectedOccasionId = null;

// Handle occasion change to automatically set category
document.getElementById('occasion').addEventListener('change', function() {
    const occasionId = this.value;
    selectedOccasionId = occasionId;
    const categoryInput = document.getElementById('category');
    const categoryInfo = document.getElementById('categoryInfo');
    const selectedCategorySpan = document.getElementById('selectedCategory');
    
    if (!occasionId) {
        categoryInput.value = '';
        categoryInfo.style.display = 'none';
        return;
    }
    
    // Show loading
    selectedCategorySpan.textContent = 'Loading...';
    categoryInfo.style.display = 'block';
    
    // Fetch categories for the selected occasion
    fetch(`ajax/process_occasions.php?action=get&id=${occasionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.occasion.categories.income && data.occasion.categories.income.length > 0) {
                // Automatically select the first income category
                const firstCategory = data.occasion.categories.income[0];
                categoryInput.value = firstCategory;
                selectedCategorySpan.textContent = firstCategory;
                categoryInfo.className = 'alert alert-info py-2';
                categoryInfo.style.display = 'block';
            } else {
                categoryInput.value = '';
                selectedCategorySpan.textContent = 'No income categories available for this occasion';
                categoryInfo.className = 'alert alert-warning py-2';
                categoryInfo.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error loading categories:', error);
            categoryInput.value = '';
            selectedCategorySpan.textContent = 'Error loading categories';
            categoryInfo.className = 'alert alert-danger py-2';
            categoryInfo.style.display = 'block';
        });
});

document.getElementById('nonReceiptIncomeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'add_nonreceipt');
    const messageDiv = document.getElementById('nonReceiptIncomeMessage');
    const submitButton = this.querySelector('button[type="submit"]');
    
    // Show loading state
    submitButton.disabled = true;
    const originalButtonText = submitButton.innerHTML;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
    messageDiv.innerHTML = '<div class="alert alert-info">Processing...</div>';
    
    fetch('ajax/process_income.php', {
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
            
            // Reset form but keep the selected occasion
            this.reset();
            document.getElementById('date').value = new Date().toISOString().split('T')[0];
            if(selectedOccasionId) {
                document.getElementById('occasion').value = selectedOccasionId;
                // Trigger change event to reload category
                document.getElementById('occasion').dispatchEvent(new Event('change'));
            }
            refreshNonReceiptIncome();
            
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

function refreshNonReceiptIncome() {
    fetch('ajax/process_income.php?action=list_nonreceipt')
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateNonReceiptIncomeList(data.data);
        }
    });
}

function updateNonReceiptIncomeList(incomeData) {
    const tbody = document.getElementById('nonReceiptIncomeList');
    
    if(incomeData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No non-receipt income yet</td></tr>';
        return;
    }
    
    // Sort by date descending
    incomeData.sort((a, b) => new Date(b.date) - new Date(a.date));
    
    let html = '';
    incomeData.slice(0, 10).forEach(income => {
        const date = new Date(income.date).toLocaleDateString('en-US', {month: 'short', day: 'numeric'});
        const occasionName = income.occasion_name || 'N/A';
        html += `<tr>
            <td>${date}</td>
            <td>${income.donor_name}</td>
            <td><small class="text-muted">${occasionName}</small></td>
            <td>${income.category}</td>
            <td class="text-success">₹${parseFloat(income.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
            <td>
                <button class="btn btn-sm btn-outline-info me-1" onclick="viewIncomeDetails('${income.id}')" title="View Details"><i class="fas fa-eye"></i></button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteNonReceiptIncome('${income.id}')" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    tbody.innerHTML = html;
}

function viewIncomeDetails(incomeId) {
    fetch('ajax/process_income.php?action=get_nonreceipt&id=' + incomeId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const income = data.data;
            const content = `
                <div class="row">
                    <div class="col-sm-4"><strong>Donor Name:</strong></div>
                    <div class="col-sm-8">${income.donor_name}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Category:</strong></div>
                    <div class="col-sm-8">${income.category}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Amount:</strong></div>
                    <div class="col-sm-8">₹${parseFloat(income.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Date:</strong></div>
                    <div class="col-sm-8">${new Date(income.date).toLocaleDateString('en-US')}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Payment Method:</strong></div>
                    <div class="col-sm-8">${income.payment_method || 'Not specified'}</div>
                </div>
                ${income.notes ? `
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Notes:</strong></div>
                    <div class="col-sm-8">${income.notes}</div>
                </div>
                ` : ''}
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Added On:</strong></div>
                    <div class="col-sm-8">${new Date(income.created_at).toLocaleString('en-US')}</div>
                </div>
            `;
            
            document.getElementById('incomeDetailsContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('incomeDetailsModal')).show();
        }
    });
}

function deleteNonReceiptIncome(incomeId) {
    if(!confirm('Are you sure you want to delete this income record?')) {
        return;
    }
    
    fetch('ajax/process_income.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=delete_nonreceipt&id=' + incomeId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            refreshNonReceiptIncome();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

function editNonReceiptIncome(incomeId) {
    fetch('ajax/process_income.php?action=get_nonreceipt&id=' + incomeId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const income = data.data;
            
            // Populate the edit form
            document.getElementById('editIncomeId').value = income.id;
            document.getElementById('editDonorName').value = income.donor_name;
            document.getElementById('editCategory').value = income.category;
            document.getElementById('editAmount').value = income.amount;
            document.getElementById('editDate').value = income.date;
            document.getElementById('editPaymentMethod').value = income.payment_method || 'Cash';
            document.getElementById('editNotes').value = income.notes || '';
            
            // Clear any previous messages
            document.getElementById('editNonReceiptMessage').innerHTML = '';
            
            // Show the modal
            new bootstrap.Modal(document.getElementById('editNonReceiptModal')).show();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error loading income data: ' + error.message);
    });
}

function updateNonReceiptIncome() {
    const form = document.getElementById('editNonReceiptForm');
    const formData = new FormData(form);
    formData.append('action', 'update_nonreceipt');
    
    const messageDiv = document.getElementById('editNonReceiptMessage');
    const updateButton = document.querySelector('button[onclick="updateNonReceiptIncome()"]');
    
    // Show loading state
    updateButton.disabled = true;
    const originalButtonText = updateButton.innerHTML;
    updateButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';
    messageDiv.innerHTML = '<div class="alert alert-info">Updating income...</div>';
    
    fetch('ajax/process_income.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button state
        updateButton.disabled = false;
        updateButton.innerHTML = originalButtonText;
        
        if(data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            
            // Close modal after a short delay
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('editNonReceiptModal')).hide();
                refreshNonReceiptIncome();
            }, 1500);
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        // Reset button state on error
        updateButton.disabled = false;
        updateButton.innerHTML = originalButtonText;
        messageDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
        console.error('Update error:', error);
    });
}
</script>
