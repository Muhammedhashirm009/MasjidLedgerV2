<?php
require_once 'config.php';
require_once 'includes/functions.php';
require_once 'includes/data_handler.php';

// Initialize data files if they don't exist
initializeDataFiles();

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getAppName(); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-islamic">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-mosque me-2"></i><?php echo getAppName(); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'dashboard' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <!-- Desktop dropdown, Mobile expanded -->
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <i class="fas fa-plus-circle me-1"></i>Income
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?page=income_receipt">
                                <i class="fas fa-receipt me-1"></i>Receipt-based
                            </a></li>
                            <li><a class="dropdown-item" href="?page=income_nonreceipt">
                                <i class="fas fa-hand-holding-usd me-1"></i>Non-receipt
                            </a></li>
                        </ul>
                    </li>
                    
                    <!-- Mobile-friendly expanded menu -->
                    <li class="nav-item d-lg-none">
                        <span class="nav-link mobile-section-header">
                            <i class="fas fa-plus-circle me-1"></i>Income
                        </span>
                    </li>
                    <li class="nav-item d-lg-none mobile-sub-item">
                        <a class="nav-link <?php echo $page == 'income_receipt' ? 'active' : ''; ?>" href="?page=income_receipt">
                            <i class="fas fa-receipt me-1"></i>Receipt-based
                        </a>
                    </li>
                    <li class="nav-item d-lg-none mobile-sub-item">
                        <a class="nav-link <?php echo $page == 'income_nonreceipt' ? 'active' : ''; ?>" href="?page=income_nonreceipt">
                            <i class="fas fa-hand-holding-usd me-1"></i>Non-receipt
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'expenses' ? 'active' : ''; ?>" href="?page=expenses">
                            <i class="fas fa-minus-circle me-1"></i>Expenses
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'receipt_books' ? 'active' : ''; ?>" href="?page=receipt_books">
                            <i class="fas fa-book me-1"></i>Receipt Books
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'reports' ? 'active' : ''; ?>" href="?page=reports">
                            <i class="fas fa-chart-bar me-1"></i>Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'occasions' ? 'active' : ''; ?>" href="?page=occasions">
                            <i class="fas fa-calendar-check me-1"></i>Programs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'backup' ? 'active' : ''; ?>" href="?page=backup">
                            <i class="fas fa-download me-1"></i>Backup
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $page == 'settings' ? 'active' : ''; ?>" href="?page=settings">
                            <i class="fas fa-cog me-1"></i>Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <?php
        switch($page) {
            case 'income_receipt':
                include 'pages/income_receipt.php';
                break;
            case 'income_nonreceipt':
                include 'pages/income_nonreceipt.php';
                break;
            case 'expenses':
                include 'pages/expenses.php';
                break;
            case 'receipt_books':
                include 'pages/receipt_books.php';
                break;
            case 'reports':
                include 'pages/reports.php';
                break;
            case 'categories':
                include 'pages/categories.php';
                break;
            case 'occasions':
                include 'pages/occasions.php';
                break;
            case 'backup':
                include 'pages/backup.php';
                break;
            case 'settings':
                include 'pages/settings.php';
                break;
            default:
                // Dashboard
                $receiptIncome = getReceiptIncomeData();
                $nonReceiptIncome = getNonReceiptIncomeData();
                $expenses = getExpenseData();
                $occasions = getOccasionsData();
                
                // Get selected occasion filter
                $selectedOccasion = isset($_GET['occasion']) ? $_GET['occasion'] : '';
                
                // Filter data by occasion if selected
                if (!empty($selectedOccasion)) {
                    $receiptIncome = filterTransactionsByOccasion($receiptIncome, $selectedOccasion);
                    $nonReceiptIncome = filterTransactionsByOccasion($nonReceiptIncome, $selectedOccasion);
                    $expenses = filterTransactionsByOccasion($expenses, $selectedOccasion);
                }
                
                $totalReceiptIncome = array_sum(array_column($receiptIncome, 'amount'));
                $totalNonReceiptIncome = array_sum(array_column($nonReceiptIncome, 'amount'));
                $totalExpenses = array_sum(array_column($expenses, 'amount'));
                $balance = ($totalReceiptIncome + $totalNonReceiptIncome) - $totalExpenses;
                ?>
                <!-- Occasion Filter -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3">
                                    <label for="occasionFilter" class="form-label mb-0 fw-bold">Filter by Program:</label>
                                    <select id="occasionFilter" class="form-select" style="width: auto;">
                                        <option value="">All Programs</option>
                                        <?php
                                        foreach ($occasions as $occasion) {
                                            $selected = ($selectedOccasion === $occasion['id']) ? 'selected' : '';
                                            echo '<option value="' . htmlspecialchars($occasion['id']) . '" ' . $selected . '>' . htmlspecialchars($occasion['name']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <?php if (!empty($selectedOccasion)): ?>
                                        <?php $currentOccasion = getOccasionById($selectedOccasion); ?>
                                        <span class="badge bg-primary">Showing: <?= htmlspecialchars($currentOccasion['name'] ?? 'Unknown') ?></span>
                                        <a href="?page=dashboard" class="btn btn-sm btn-outline-secondary">Clear Filter</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Receipt Income</h6>
                                        <h3 class="mb-0">₹<?php echo number_format($totalReceiptIncome, 2); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-receipt fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Non-Receipt Income</h6>
                                        <h3 class="mb-0">₹<?php echo number_format($totalNonReceiptIncome, 2); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-hand-holding-usd fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total Expenses</h6>
                                        <h3 class="mb-0">₹<?php echo number_format($totalExpenses, 2); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-minus-circle fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-warning text-dark">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Balance</h6>
                                        <h3 class="mb-0">₹<?php echo number_format($balance, 2); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="fas fa-balance-scale fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Recent Transactions</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Type</th>
                                                <th>Description</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Combine all transactions for recent display
                                            $allTransactions = [];
                                            
                                            foreach($receiptIncome as $income) {
                                                $allTransactions[] = [
                                                    'date' => $income['date'],
                                                    'type' => 'Receipt Income',
                                                    'description' => $income['category'] . ' - Receipt #' . $income['receipt_number'],
                                                    'amount' => $income['amount'],
                                                    'timestamp' => strtotime($income['date'])
                                                ];
                                            }
                                            
                                            foreach($nonReceiptIncome as $income) {
                                                $allTransactions[] = [
                                                    'date' => $income['date'],
                                                    'type' => 'Non-Receipt Income',
                                                    'description' => $income['category'] . ' - ' . $income['donor_name'],
                                                    'amount' => $income['amount'],
                                                    'timestamp' => strtotime($income['date'])
                                                ];
                                            }
                                            
                                            foreach($expenses as $expense) {
                                                $allTransactions[] = [
                                                    'date' => $expense['date'],
                                                    'type' => 'Expense',
                                                    'description' => $expense['category'] . ' - ' . $expense['description'],
                                                    'amount' => -$expense['amount'],
                                                    'timestamp' => strtotime($expense['date'])
                                                ];
                                            }
                                            
                                            // Sort by timestamp descending
                                            usort($allTransactions, function($a, $b) {
                                                return $b['timestamp'] - $a['timestamp'];
                                            });
                                            
                                            // Show only last 10 transactions
                                            $recentTransactions = array_slice($allTransactions, 0, 10);
                                            
                                            if(empty($recentTransactions)) {
                                                echo '<tr><td colspan="4" class="text-center text-muted">No transactions yet</td></tr>';
                                            } else {
                                                foreach($recentTransactions as $transaction) {
                                                    $amountClass = $transaction['amount'] >= 0 ? 'text-success' : 'text-danger';
                                                    $amountPrefix = $transaction['amount'] >= 0 ? '+' : '';
                                                    echo '<tr>';
                                                    echo '<td>' . date('M d, Y', $transaction['timestamp']) . '</td>';
                                                    echo '<td>' . $transaction['type'] . '</td>';
                                                    echo '<td>' . htmlspecialchars($transaction['description']) . '</td>';
                                                    echo '<td class="' . $amountClass . '">' . $amountPrefix . '₹' . number_format(abs($transaction['amount']), 2) . '</td>';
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
                <?php
                break;
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        // Occasion filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const occasionFilter = document.getElementById('occasionFilter');
            if (occasionFilter) {
                occasionFilter.addEventListener('change', function() {
                    const selectedOccasion = this.value;
                    const url = new URL(window.location);
                    
                    if (selectedOccasion) {
                        url.searchParams.set('occasion', selectedOccasion);
                    } else {
                        url.searchParams.delete('occasion');
                    }
                    
                    window.location.href = url.toString();
                });
            }
        });
    </script>
</body>
</html>
