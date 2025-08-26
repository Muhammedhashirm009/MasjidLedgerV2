<?php
$receiptBooks = getReceiptBooksData();
$categories = getCategoriesData();
$occasions = getOccasionsData();
$incomeData = getReceiptIncomeData();
?>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-receipt me-2"></i>Add Receipt-based Income
                </h5>
            </div>
            <div class="card-body">
                <form id="receiptIncomeForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="receipt_book" class="form-label">Receipt Book *</label>
                        <select class="form-select" id="receipt_book" name="receipt_book" required>
                            <option value="">Select Receipt Book</option>
                            <?php foreach($receiptBooks as $book): ?>
                                <option value="<?php echo $book['id']; ?>">
                                    <?php echo htmlspecialchars($book['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="receipt_number" class="form-label">Receipt Number *</label>
                        <input type="text" class="form-control" id="receipt_number" name="receipt_number" required>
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
                        <label for="receipt_image" class="form-label">Receipt Image/Document</label>
                        <input type="file" class="form-control" id="receipt_image" name="receipt_image"
                               accept="image/*,.pdf">
                        <div class="form-text">Upload receipt image or PDF document (max 5MB)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-plus me-1"></i>Add Income
                    </button>
                </form>
                
                <div id="receiptIncomeMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Receipt-based Income</h5>
                <button class="btn btn-sm btn-outline-primary" onclick="refreshReceiptIncome()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Receipt #</th>
                                <th>Occasion</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="receiptIncomeList">
                            <?php
                            // Sort by date descending
                            usort($incomeData, function($a, $b) {
                                return strtotime($b['date']) - strtotime($a['date']);
                            });
                            
                            $recentIncome = array_slice($incomeData, 0, 10);
                            
                            if(empty($recentIncome)) {
                                echo '<tr><td colspan="6" class="text-center text-muted">No receipt-based income yet</td></tr>';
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
                                    echo '<td>#' . htmlspecialchars($income['receipt_number']) . '</td>';
                                    echo '<td><small class="text-muted">' . htmlspecialchars($occasionName) . '</small></td>';
                                    echo '<td>' . htmlspecialchars($income['category']) . '</td>';
                                    echo '<td class="text-success">₹' . number_format($income['amount'], 2) . '</td>';
                                    echo '<td>';
                                    if(!empty($income['receipt_image'])) {
                                        echo '<a href="' . getReceiptImageUrl($income['receipt_image']) . '" target="_blank" class="btn btn-sm btn-outline-info me-1" title="View Receipt"><i class="fas fa-eye"></i></a>';
                                    }
                                    echo '<button class="btn btn-sm btn-outline-warning me-1" onclick="editReceiptIncome(\'' . $income['id'] . '\')" title="Edit"><i class="fas fa-edit"></i></button>';
                                    echo '<button class="btn btn-sm btn-outline-danger" onclick="deleteReceiptIncome(\'' . $income['id'] . '\')" title="Delete"><i class="fas fa-trash"></i></button>';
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

<!-- Edit Receipt Income Modal -->
<div class="modal fade" id="editReceiptModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Receipt Income</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editReceiptForm" enctype="multipart/form-data">
                    <input type="hidden" id="editReceiptId" name="id">
                    <input type="hidden" id="editExistingReceiptImage" name="existing_receipt_image">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptBook" class="form-label">Receipt Book *</label>
                                <select class="form-select" id="editReceiptBook" name="receipt_book" required>
                                    <option value="">Select Receipt Book</option>
                                    <?php foreach($receiptBooks as $book): ?>
                                        <option value="<?php echo $book['id']; ?>"><?php echo $book['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptNumber" class="form-label">Receipt Number *</label>
                                <input type="number" class="form-control" id="editReceiptNumber" name="receipt_number" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptCategory" class="form-label">Category *</label>
                                <select class="form-select" id="editReceiptCategory" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach($categories['income'] as $category): ?>
                                        <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptAmount" class="form-label">Amount *</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" class="form-control" id="editReceiptAmount" name="amount" 
                                           step="0.01" min="0.01" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptDate" class="form-label">Date *</label>
                                <input type="date" class="form-control" id="editReceiptDate" name="date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editReceiptImage" class="form-label">Receipt Image</label>
                                <input type="file" class="form-control" id="editReceiptImage" name="receipt_image" 
                                       accept="image/png,image/jpeg,image/jpg">
                                <div class="form-text">Upload a new image to replace the current one (optional)</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editReceiptNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="editReceiptNotes" name="notes" rows="3"></textarea>
                    </div>
                </form>
                
                <div id="editReceiptMessage" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="updateReceiptIncome()">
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

document.getElementById('receiptIncomeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('receiptIncomeMessage');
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
            refreshReceiptIncome();
            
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

function refreshReceiptIncome() {
    fetch('ajax/process_income.php?action=list_receipt')
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            updateReceiptIncomeList(data.data);
        }
    });
}

function updateReceiptIncomeList(incomeData) {
    const tbody = document.getElementById('receiptIncomeList');
    
    if(incomeData.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No receipt-based income yet</td></tr>';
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
            <td>#${income.receipt_number}</td>
            <td><small class="text-muted">${occasionName}</small></td>
            <td>${income.category}</td>
            <td class="text-success">₹${parseFloat(income.amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
            <td>`;
        
        if(income.receipt_image) {
            html += `<a href="uploads/${income.receipt_image}" target="_blank" class="btn btn-sm btn-outline-info me-1" title="View Receipt"><i class="fas fa-eye"></i></a>`;
        }
        
        html += `<button class="btn btn-sm btn-outline-danger" onclick="deleteReceiptIncome('${income.id}')" title="Delete"><i class="fas fa-trash"></i></button>
            </td>
        </tr>`;
    });
    
    tbody.innerHTML = html;
}

function deleteReceiptIncome(incomeId) {
    if(!confirm('Are you sure you want to delete this income record?')) {
        return;
    }
    
    fetch('ajax/process_income.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=delete_receipt&id=' + incomeId
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            refreshReceiptIncome();
        } else {
            alert('Error: ' + data.message);
        }
    });
}

function editReceiptIncome(incomeId) {
    fetch('ajax/process_income.php?action=get_receipt&id=' + incomeId)
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            const income = data.data;
            
            // Populate the edit form
            document.getElementById('editReceiptId').value = income.id;
            document.getElementById('editReceiptBook').value = income.receipt_book_id;
            document.getElementById('editReceiptNumber').value = income.receipt_number;
            document.getElementById('editReceiptCategory').value = income.category;
            document.getElementById('editReceiptAmount').value = income.amount;
            document.getElementById('editReceiptDate').value = income.date;
            document.getElementById('editReceiptNotes').value = income.notes || '';
            document.getElementById('editExistingReceiptImage').value = income.receipt_image || '';
            
            // Clear any previous messages
            document.getElementById('editReceiptMessage').innerHTML = '';
            
            // Show the modal
            new bootstrap.Modal(document.getElementById('editReceiptModal')).show();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error loading income data: ' + error.message);
    });
}

function updateReceiptIncome() {
    const form = document.getElementById('editReceiptForm');
    const formData = new FormData(form);
    formData.append('action', 'update_receipt');
    
    const messageDiv = document.getElementById('editReceiptMessage');
    const updateButton = document.querySelector('button[onclick="updateReceiptIncome()"]');
    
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
                bootstrap.Modal.getInstance(document.getElementById('editReceiptModal')).hide();
                refreshReceiptIncome();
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
