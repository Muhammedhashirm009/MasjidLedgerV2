<?php
$occasions = getOccasionsData();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Program Management</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOccasionModal">
                    <i class="fas fa-plus me-1"></i>Add New Program
                </button>
            </div>
        </div>
    </div>

    <div class="row">
        <?php if (!empty($occasions)): ?>
            <?php foreach ($occasions as $occasion): ?>
                <div class="col-lg-6 col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?= htmlspecialchars($occasion['name']) ?></h5>
                            <div class="btn-group">
                                <button type="button" class="btn btn-sm btn-success generate-pdf" 
                                        data-occasion-id="<?= htmlspecialchars($occasion['id']) ?>"
                                        title="Generate PDF Report"
                                        onclick="generateProgramPDF('<?= htmlspecialchars($occasion['id']) ?>')">
                                    <i class="fas fa-download text-white"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary edit-occasion" 
                                        data-occasion-id="<?= htmlspecialchars($occasion['id']) ?>"
                                        title="Edit Program">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger delete-occasion" 
                                        data-occasion-id="<?= htmlspecialchars($occasion['id']) ?>"
                                        data-program-name="<?= htmlspecialchars($occasion['name']) ?>"
                                        title="Delete Program">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-3"><?= htmlspecialchars($occasion['description']) ?></p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Income Categories</h6>
                                    <ul class="list-group list-group-flush">
                                        <?php if (!empty($occasion['categories']['income'])): ?>
                                            <?php foreach ($occasion['categories']['income'] as $category): ?>
                                                <li class="list-group-item p-2 small">
                                                    <i class="fas fa-plus-circle text-success me-1"></i>
                                                    <?= htmlspecialchars($category) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li class="list-group-item p-2 small text-muted">No income categories</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Expense Categories</h6>
                                    <ul class="list-group list-group-flush">
                                        <?php if (!empty($occasion['categories']['expense'])): ?>
                                            <?php foreach ($occasion['categories']['expense'] as $category): ?>
                                                <li class="list-group-item p-2 small">
                                                    <i class="fas fa-minus-circle text-danger me-1"></i>
                                                    <?= htmlspecialchars($category) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <li class="list-group-item p-2 small text-muted">No expense categories</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-check fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No programs created yet</h5>
                        <p class="text-muted">Create your first program to organize income and expenses by events.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOccasionModal">
                            <i class="fas fa-plus me-1"></i>Add New Program
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Occasion Modal -->
<div class="modal fade" id="addOccasionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="occasionModalTitle">Add New Program</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="occasionForm">
                <div class="modal-body">
                    <input type="hidden" id="occasionId" name="occasion_id">
                    
                    <div class="mb-3">
                        <label for="occasionName" class="form-label">Program Name *</label>
                        <input type="text" class="form-control" id="occasionName" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="occasionDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="occasionDescription" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Income Categories</h6>
                                <button type="button" class="btn btn-sm btn-outline-success" onclick="showAddCategoryInput('income')">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            
                            <!-- Add new income category input -->
                            <div id="addIncomeCategoryDiv" class="mb-2" style="display: none;">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" id="newIncomeCategory" placeholder="Enter new income category"
                                           onkeydown="handleCategoryKeydown(event, 'income')">
                                    <button type="button" class="btn btn-success" onclick="addNewCategory('income')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="hideAddCategoryInput('income')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div id="incomeCategories">
                                <?php 
                                $allCategories = getCategoriesData();
                                if (!empty($allCategories['income'])): ?>
                                    <?php foreach ($allCategories['income'] as $category): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="income_categories[]" 
                                                   value="<?= htmlspecialchars($category) ?>"
                                                   id="income_<?= htmlspecialchars($category) ?>">
                                            <label class="form-check-label" for="income_<?= htmlspecialchars($category) ?>">
                                                <?= htmlspecialchars($category) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Expense Categories</h6>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="showAddCategoryInput('expense')">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            
                            <!-- Add new expense category input -->
                            <div id="addExpenseCategoryDiv" class="mb-2" style="display: none;">
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" id="newExpenseCategory" placeholder="Enter new expense category"
                                           onkeydown="handleCategoryKeydown(event, 'expense')">
                                    <button type="button" class="btn btn-danger" onclick="addNewCategory('expense')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="hideAddCategoryInput('expense')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div id="expenseCategories">
                                <?php if (!empty($allCategories['expense'])): ?>
                                    <?php foreach ($allCategories['expense'] as $category): ?>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="expense_categories[]" 
                                                   value="<?= htmlspecialchars($category) ?>"
                                                   id="expense_<?= htmlspecialchars($category) ?>">
                                            <label class="form-check-label" for="expense_<?= htmlspecialchars($category) ?>">
                                                <?= htmlspecialchars($category) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <span id="submitButtonText">Create Occasion</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const occasionForm = document.getElementById('occasionForm');
    const modal = new bootstrap.Modal(document.getElementById('addOccasionModal'));
    
    // Handle form submission
    occasionForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const occasionId = document.getElementById('occasionId').value;
        
        if (occasionId) {
            formData.append('action', 'update');
        } else {
            formData.append('action', 'add');
        }
        
        fetch('ajax/process_occasions.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showMessage(data.message, 'success');
                modal.hide();
                setTimeout(() => location.reload(), 1000);
            } else {
                showMessage(data.message || 'Failed to save occasion', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred while saving the occasion', 'error');
        });
    });
    
    // Handle edit buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-occasion') || e.target.closest('.edit-occasion')) {
            const button = e.target.classList.contains('edit-occasion') ? e.target : e.target.closest('.edit-occasion');
            const occasionId = button.getAttribute('data-occasion-id');
            editOccasion(occasionId);
        }
        
        // Handle delete buttons
        if (e.target.classList.contains('delete-occasion') || e.target.closest('.delete-occasion')) {
            const button = e.target.classList.contains('delete-occasion') ? e.target : e.target.closest('.delete-occasion');
            const occasionId = button.getAttribute('data-occasion-id');
            const occasionName = button.getAttribute('data-occasion-name');
            
            if (confirm(`Are you sure you want to delete the occasion "${occasionName}"?`)) {
                deleteOccasion(occasionId);
            }
        }
        
        // Handle PDF generation buttons
        if (e.target.classList.contains('generate-pdf') || e.target.closest('.generate-pdf')) {
            const button = e.target.classList.contains('generate-pdf') ? e.target : e.target.closest('.generate-pdf');
            const occasionId = button.getAttribute('data-occasion-id');
            generateOccasionPDF(occasionId);
        }
    });
    
    // Reset modal when hidden
    document.getElementById('addOccasionModal').addEventListener('hidden.bs.modal', function() {
        resetModal();
    });
});

function editOccasion(occasionId) {
    // Fetch occasion data
    fetch(`ajax/process_occasions.php?action=get&id=${occasionId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const occasion = data.occasion;
                
                // Fill form with occasion data
                document.getElementById('occasionId').value = occasion.id;
                document.getElementById('occasionName').value = occasion.name;
                document.getElementById('occasionDescription').value = occasion.description || '';
                
                // Check appropriate categories
                document.querySelectorAll('input[name="income_categories[]"]').forEach(checkbox => {
                    checkbox.checked = occasion.categories.income.includes(checkbox.value);
                });
                
                document.querySelectorAll('input[name="expense_categories[]"]').forEach(checkbox => {
                    checkbox.checked = occasion.categories.expense.includes(checkbox.value);
                });
                
                // Update modal title and button
                document.getElementById('occasionModalTitle').textContent = 'Edit Occasion';
                document.getElementById('submitButtonText').textContent = 'Update Occasion';
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('addOccasionModal'));
                modal.show();
            } else {
                showMessage('Failed to load occasion data', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred while loading the occasion', 'error');
        });
}

function deleteOccasion(occasionId) {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('occasion_id', occasionId);
    
    fetch('ajax/process_occasions.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showMessage(data.message || 'Failed to delete occasion', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while deleting the occasion', 'error');
    });
}

function resetModal() {
    document.getElementById('occasionId').value = '';
    document.getElementById('occasionName').value = '';
    document.getElementById('occasionDescription').value = '';
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => checkbox.checked = false);
    document.getElementById('occasionModalTitle').textContent = 'Add New Occasion';
    document.getElementById('submitButtonText').textContent = 'Create Occasion';
    
    // Hide add category inputs
    hideAddCategoryInput('income');
    hideAddCategoryInput('expense');
}

function showAddCategoryInput(type) {
    const inputDiv = document.getElementById(`add${type.charAt(0).toUpperCase() + type.slice(1)}CategoryDiv`);
    const input = document.getElementById(`new${type.charAt(0).toUpperCase() + type.slice(1)}Category`);
    
    inputDiv.style.display = 'block';
    input.focus();
}

function hideAddCategoryInput(type) {
    const inputDiv = document.getElementById(`add${type.charAt(0).toUpperCase() + type.slice(1)}CategoryDiv`);
    const input = document.getElementById(`new${type.charAt(0).toUpperCase() + type.slice(1)}Category`);
    
    inputDiv.style.display = 'none';
    input.value = '';
}

function addNewCategory(type) {
    const input = document.getElementById(`new${type.charAt(0).toUpperCase() + type.slice(1)}Category`);
    const categoryName = input.value.trim();
    
    if (!categoryName) {
        showMessage('Category name cannot be empty', 'error');
        return;
    }
    
    // Check if category already exists
    const existingCategories = document.querySelectorAll(`input[name="${type}_categories[]"]`);
    for (let checkbox of existingCategories) {
        if (checkbox.value.toLowerCase() === categoryName.toLowerCase()) {
            showMessage('Category already exists', 'error');
            return;
        }
    }
    
    // Add category via AJAX
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('type', type);
    formData.append('category', categoryName);
    
    fetch('ajax/process_categories.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add new checkbox to the list
            const categoriesDiv = document.getElementById(`${type}Categories`);
            const newCheckboxDiv = document.createElement('div');
            newCheckboxDiv.className = 'form-check';
            
            const checkboxId = `${type}_${categoryName.replace(/[^a-zA-Z0-9]/g, '_')}`;
            
            newCheckboxDiv.innerHTML = `
                <input class="form-check-input" type="checkbox" 
                       name="${type}_categories[]" 
                       value="${categoryName}"
                       id="${checkboxId}" checked>
                <label class="form-check-label" for="${checkboxId}">
                    ${categoryName}
                </label>
            `;
            
            categoriesDiv.appendChild(newCheckboxDiv);
            
            // Clear input and hide
            hideAddCategoryInput(type);
            
            showMessage(`${type.charAt(0).toUpperCase() + type.slice(1)} category "${categoryName}" added successfully`, 'success');
        } else {
            showMessage(data.message || 'Failed to add category', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while adding the category', 'error');
    });
}

function handleCategoryKeydown(event, type) {
    if (event.key === 'Enter') {
        event.preventDefault();
        addNewCategory(type);
    } else if (event.key === 'Escape') {
        hideAddCategoryInput(type);
    }
}

function generateProgramPDF(occasionId) {
    // Show loading message
    showMessage('Generating PDF report...', 'info');
    
    // Create a temporary link to download PDF
    const link = document.createElement('a');
    link.href = `ajax/generate_occasion_pdf.php?occasion_id=${encodeURIComponent(occasionId)}`;
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Show success message after a short delay
    setTimeout(() => {
        showMessage('PDF report generated successfully!', 'success');
    }, 1000);
}

function showMessage(message, type) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : (type === 'info' ? 'info' : 'danger')} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the container
    const container = document.querySelector('.container-fluid');
    container.insertBefore(alertDiv, container.firstChild);
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}
</script>