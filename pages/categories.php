<?php
$categories = getCategoriesData();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Category Management</h2>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Income Categories Management -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Income Categories</h4>
                </div>
                <div class="card-body">
                    <!-- Add New Income Category Form -->
                    <form id="incomeCategoyForm" class="mb-4">
                        <div class="input-group">
                            <input type="text" 
                                   id="newIncomeCategory" 
                                   name="new_category" 
                                   class="form-control" 
                                   placeholder="Enter new income category"
                                   required>
                            <button type="submit" class="btn btn-success">Add Category</button>
                        </div>
                    </form>

                    <!-- Income Categories List -->
                    <div id="incomeCategoriesList">
                        <?php if (!empty($categories['income'])): ?>
                            <ul class="list-group">
                                <?php foreach ($categories['income'] as $index => $category): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="category-name-container flex-grow-1 me-3">
                                            <span class="category-display" onclick="editCategory(this, 'income', '<?php echo htmlspecialchars($category); ?>')" 
                                                  style="cursor: pointer;" title="Click to edit">
                                                <?php echo htmlspecialchars($category); ?>
                                            </span>
                                            <input type="text" class="form-control category-edit d-none" 
                                                   value="<?php echo htmlspecialchars($category); ?>" 
                                                   onblur="saveCategory(this, 'income', '<?php echo htmlspecialchars($category); ?>')" 
                                                   onkeydown="handleCategoryKeydown(event, this, 'income', '<?php echo htmlspecialchars($category); ?>')">
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary edit-category" 
                                                    data-type="income" 
                                                    data-category="<?php echo htmlspecialchars($category); ?>"
                                                    title="Edit category name">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger delete-category" 
                                                    data-type="income" 
                                                    data-category="<?php echo htmlspecialchars($category); ?>"
                                                    <?php echo $category === 'Other' ? 'disabled title="Cannot delete default category"' : ''; ?>>
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted">No income categories available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expense Categories Management -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Expense Categories</h4>
                </div>
                <div class="card-body">
                    <!-- Add New Expense Category Form -->
                    <form id="expenseCategoryForm" class="mb-4">
                        <div class="input-group">
                            <input type="text" 
                                   id="newExpenseCategory" 
                                   name="new_category" 
                                   class="form-control" 
                                   placeholder="Enter new expense category"
                                   required>
                            <button type="submit" class="btn btn-success">Add Category</button>
                        </div>
                    </form>

                    <!-- Expense Categories List -->
                    <div id="expenseCategoriesList">
                        <?php if (!empty($categories['expense'])): ?>
                            <ul class="list-group">
                                <?php foreach ($categories['expense'] as $index => $category): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div class="category-name-container flex-grow-1 me-3">
                                            <span class="category-display" onclick="editCategory(this, 'expense', '<?php echo htmlspecialchars($category); ?>')" 
                                                  style="cursor: pointer;" title="Click to edit">
                                                <?php echo htmlspecialchars($category); ?>
                                            </span>
                                            <input type="text" class="form-control category-edit d-none" 
                                                   value="<?php echo htmlspecialchars($category); ?>" 
                                                   onblur="saveCategory(this, 'expense', '<?php echo htmlspecialchars($category); ?>')" 
                                                   onkeydown="handleCategoryKeydown(event, this, 'expense', '<?php echo htmlspecialchars($category); ?>')">
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary edit-category" 
                                                    data-type="expense" 
                                                    data-category="<?php echo htmlspecialchars($category); ?>"
                                                    title="Edit category name">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger delete-category" 
                                                    data-type="expense" 
                                                    data-category="<?php echo htmlspecialchars($category); ?>"
                                                    <?php echo $category === 'Other' ? 'disabled title="Cannot delete default category"' : ''; ?>>
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted">No expense categories available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle Income Category Form Submission
    document.getElementById('incomeCategoyForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const categoryName = document.getElementById('newIncomeCategory').value.trim();
        if (categoryName) {
            addCategory('income', categoryName);
        }
    });

    // Handle Expense Category Form Submission
    document.getElementById('expenseCategoryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const categoryName = document.getElementById('newExpenseCategory').value.trim();
        if (categoryName) {
            addCategory('expense', categoryName);
        }
    });

    // Handle Delete Category Buttons
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-category') || e.target.closest('.delete-category')) {
            const button = e.target.classList.contains('delete-category') ? e.target : e.target.closest('.delete-category');
            const type = button.getAttribute('data-type');
            const category = button.getAttribute('data-category');
            
            if (confirm(`Are you sure you want to delete the ${type} category "${category}"?`)) {
                deleteCategory(type, category);
            }
        }
        
        // Handle Edit Category Buttons
        if (e.target.classList.contains('edit-category') || e.target.closest('.edit-category')) {
            const button = e.target.classList.contains('edit-category') ? e.target : e.target.closest('.edit-category');
            const type = button.getAttribute('data-type');
            const category = button.getAttribute('data-category');
            
            const listItem = button.closest('li');
            editCategory(listItem.querySelector('.category-display'), type, category);
        }
    });
});

function addCategory(type, categoryName) {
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
            // Clear form
            if (type === 'income') {
                document.getElementById('newIncomeCategory').value = '';
            } else {
                document.getElementById('newExpenseCategory').value = '';
            }
            
            // Show success message
            showMessage(data.message, 'success');
            
            // Reload categories list
            location.reload();
        } else {
            showMessage(data.message || 'Failed to add category', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while adding the category', 'error');
    });
}

function deleteCategory(type, categoryName) {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('type', type);
    formData.append('category', categoryName);

    fetch('ajax/process_categories.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message, 'success');
            // Reload categories list
            location.reload();
        } else {
            showMessage(data.message || 'Failed to delete category', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while deleting the category', 'error');
    });
}

function editCategory(displayElement, type, originalCategory) {
    const container = displayElement.parentElement;
    const editInput = container.querySelector('.category-edit');
    
    displayElement.classList.add('d-none');
    editInput.classList.remove('d-none');
    editInput.focus();
    editInput.select();
}

function saveCategory(inputElement, type, originalCategory) {
    const container = inputElement.parentElement;
    const displayElement = container.querySelector('.category-display');
    const newCategoryName = inputElement.value.trim();
    
    if (newCategoryName === originalCategory) {
        // No change, just switch back to display mode
        inputElement.classList.add('d-none');
        displayElement.classList.remove('d-none');
        return;
    }
    
    if (!newCategoryName) {
        showMessage('Category name cannot be empty', 'error');
        inputElement.value = originalCategory;
        return;
    }
    
    // Call the update function
    updateCategory(type, originalCategory, newCategoryName, function(success) {
        if (success) {
            displayElement.textContent = newCategoryName;
            displayElement.setAttribute('onclick', `editCategory(this, '${type}', '${newCategoryName}')`);
            inputElement.value = newCategoryName;
            
            // Update button data attributes
            const listItem = container.closest('li');
            listItem.querySelectorAll('button').forEach(btn => {
                if (btn.hasAttribute('data-category')) {
                    btn.setAttribute('data-category', newCategoryName);
                }
            });
            
            showMessage('Category updated successfully', 'success');
        }
        
        inputElement.classList.add('d-none');
        displayElement.classList.remove('d-none');
    });
}

function handleCategoryKeydown(event, inputElement, type, originalCategory) {
    if (event.key === 'Enter') {
        inputElement.blur();
    } else if (event.key === 'Escape') {
        inputElement.value = originalCategory;
        const container = inputElement.parentElement;
        const displayElement = container.querySelector('.category-display');
        inputElement.classList.add('d-none');
        displayElement.classList.remove('d-none');
    }
}

function updateCategory(type, oldCategory, newCategory, callback) {
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('type', type);
    formData.append('old_category', oldCategory);
    formData.append('new_category', newCategory);

    fetch('ajax/process_categories.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            callback(true);
        } else {
            showMessage(data.message || 'Failed to update category', 'error');
            callback(false);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showMessage('An error occurred while updating the category', 'error');
        callback(false);
    });
}

function showMessage(message, type) {
    // Create alert element
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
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