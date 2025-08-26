<?php
if ($_POST['action'] ?? null === 'add_income') {
    $data = [
        'type' => 'income',
        'description' => $_POST['description'],
        'amount' => floatval($_POST['amount']),
        'category_id' => intval($_POST['category_id']),
        'receipt_book_id' => intval($_POST['receipt_book_id']),
        'notes' => $_POST['notes'] ?? ''
    ];
    
    if (addTransaction($data)) {
        $success = "Income added successfully!";
    } else {
        $error = "Failed to add income.";
    }
}

if ($_GET['delete'] ?? null) {
    if (deleteTransaction($_GET['delete'])) {
        $success = "Income deleted successfully!";
    } else {
        $error = "Failed to delete income.";
    }
}

$incomes = getTransactions('income');
$categories = getCategories('income');
$receiptBooks = getReceiptBooks();
?>

<div class="income-page">
    <h2>💰 Income Management</h2>
    
    <?php if (isset($success)): ?>
        <div class="alert success"><?= $success ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="transaction-form">
        <input type="hidden" name="action" value="add_income">
        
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
        
        <button type="submit" class="btn btn-primary">Add Income</button>
    </form>

    <div class="income-list">
        <h3>Income Records</h3>
        <?php if (!empty($incomes)): ?>
            <?php foreach (array_reverse($incomes) as $income): ?>
                <div class="transaction-item income">
                    <div class="transaction-info">
                        <strong><?= htmlspecialchars($income['description']) ?></strong>
                        <small><?= formatDate($income['created_at']) ?></small>
                        <?php if (isset($income['receipt_number'])): ?>
                            <small>Receipt: <?= htmlspecialchars($income['receipt_number']) ?></small>
                        <?php endif; ?>
                        <?php if (!empty($income['notes'])): ?>
                            <small>Notes: <?= htmlspecialchars($income['notes']) ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="transaction-amount income">
                        +₹<?= formatCurrency($income['amount']) ?>
                        <a href="?page=income&delete=<?= $income['id'] ?>" 
                           class="delete-btn"
                           onclick="return confirm('Are you sure you want to delete this income record?')">🗑️</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-data">No income records found.</p>
        <?php endif; ?>
    </div>
</div>