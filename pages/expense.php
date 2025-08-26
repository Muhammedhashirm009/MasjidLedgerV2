<?php
if ($_POST['action'] ?? null === 'add_expense') {
    $data = [
        'type' => 'expense',
        'description' => $_POST['description'],
        'amount' => floatval($_POST['amount']),
        'category_id' => intval($_POST['category_id']),
        'receipt_book_id' => intval($_POST['receipt_book_id']),
        'notes' => $_POST['notes'] ?? ''
    ];
    
    if (addTransaction($data)) {
        $success = "Expense added successfully!";
    } else {
        $error = "Failed to add expense.";
    }
}

if ($_GET['delete'] ?? null) {
    if (deleteTransaction($_GET['delete'])) {
        $success = "Expense deleted successfully!";
    } else {
        $error = "Failed to delete expense.";
    }
}

$expenses = getTransactions('expense');
$categories = getCategories('expense');
$receiptBooks = getReceiptBooks();
?>

<div class="expense-page">
    <h2>💸 Expense Management</h2>
    
    <?php if (isset($success)): ?>
        <div class="alert success"><?= $success ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="transaction-form">
        <input type="hidden" name="action" value="add_expense">
        
        <div class="form-group">
            <label for="description">Description *</label>
            <input type="text" id="description" name="description" required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="amount">Amount *</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="receipt_book_id">Receipt Book *</label>
            <select id="receipt_book_id" name="receipt_book_id" required>
                <option value="">Select Receipt Book</option>
                <?php foreach ($receiptBooks as $book): ?>
                    <option value="<?= $book['id'] ?>">
                        <?= htmlspecialchars($book['name']) ?> 
                        (Next: <?= $book['prefix'] ?>-<?= str_pad($book['current_number'], 4, '0', STR_PAD_LEFT) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="notes">Notes</label>
            <textarea id="notes" name="notes" rows="3"></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Add Expense</button>
    </form>

    <div class="expense-list">
        <h3>Expense Records</h3>
        <?php if (!empty($expenses)): ?>
            <?php foreach (array_reverse($expenses) as $expense): ?>
                <div class="transaction-item expense">
                    <div class="transaction-info">
                        <strong><?= htmlspecialchars($expense['description']) ?></strong>
                        <small><?= formatDate($expense['created_at']) ?></small>
                        <?php if (isset($expense['receipt_number'])): ?>
                            <small>Receipt: <?= htmlspecialchars($expense['receipt_number']) ?></small>
                        <?php endif; ?>
                        <?php if (!empty($expense['notes'])): ?>
                            <small>Notes: <?= htmlspecialchars($expense['notes']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="transaction-amount expense">
                        -$<?= formatCurrency($expense['amount']) ?>
                        <a href="?page=expense&delete=<?= $expense['id'] ?>" 
                           class="delete-btn"
                           onclick="return confirm('Are you sure you want to delete this expense record?')">🗑️</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-data">No expense records found.</p>
        <?php endif; ?>
    </div>
</div>