<?php
$summary = getSummary();
$recentTransactions = array_slice(array_reverse(getTransactions()), 0, 5);
$occasions = getOccasionsData();
$selectedOccasion = isset($_GET['occasion']) ? $_GET['occasion'] : '';

// If an occasion is selected, filter transactions
if (!empty($selectedOccasion)) {
    $recentTransactions = getTransactionsByOccasion($selectedOccasion, 10);
}
?>

<div class="dashboard">
    <div class="summary-cards">
        <div class="card income-card">
            <div class="card-icon">💰</div>
            <div class="card-content">
                <h3>Total Income</h3>
                <p class="amount">₹<?= formatCurrency($summary['income']) ?></p>
            </div>
        </div>
        
        <div class="card expense-card">
            <div class="card-icon">💸</div>
            <div class="card-content">
                <h3>Total Expenses</h3>
                <p class="amount">₹<?= formatCurrency($summary['expense']) ?></p>
            </div>
        </div>
        
        <div class="card balance-card">
            <div class="card-icon">📊</div>
            <div class="card-content">
                <h3>Balance</h3>
                <p class="amount <?= $summary['balance'] >= 0 ? 'positive' : 'negative' ?>">
                    ₹<?= formatCurrency($summary['balance']) ?>
                </p>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <h2>Quick Actions</h2>
        <div class="action-buttons">
            <a href="?page=income" class="btn btn-primary">➕ Add Income</a>
            <a href="?page=expense" class="btn btn-secondary">➖ Add Expense</a>
        </div>
    </div>

    <div class="recent-transactions">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Recent Transactions</h2>
            <select class="form-select" style="width: auto;" onchange="filterByProgram(this.value)">
                <option value="">All Transactions</option>
                <?php foreach ($occasions as $occasion): ?>
                    <option value="<?= htmlspecialchars($occasion['id']) ?>" <?= $selectedOccasion === $occasion['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($occasion['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if (!empty($recentTransactions)): ?>
            <div class="transaction-list">
                <?php foreach ($recentTransactions as $transaction): ?>
                    <div class="transaction-item <?= $transaction['type'] ?>">
                        <div class="transaction-info">
                            <strong><?= htmlspecialchars($transaction['description']) ?></strong>
                            <small><?= formatDate($transaction['created_at']) ?></small>
                            <?php if (isset($transaction['receipt_number'])): ?>
                                <small>Receipt: <?= htmlspecialchars($transaction['receipt_number']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="transaction-amount <?= $transaction['type'] ?>">
                            <?= $transaction['type'] == 'income' ? '+' : '-' ?>₹<?= formatCurrency($transaction['amount']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="no-data">No transactions found. Start by adding income or expenses.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function filterByProgram(occasionId) {
    if (occasionId) {
        window.location.href = '?page=dashboard&occasion=' + encodeURIComponent(occasionId);
    } else {
        window.location.href = '?page=dashboard';
    }
}
</script>