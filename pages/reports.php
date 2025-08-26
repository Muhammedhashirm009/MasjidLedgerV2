<?php
$categories = getCategoriesData();
$receiptIncome = getReceiptIncomeData();
$nonReceiptIncome = getNonReceiptIncomeData();
$expenses = getExpenseData();
$receiptBooks = getReceiptBooksData();

// Calculate totals
$totalReceiptIncome = array_sum(array_column($receiptIncome, 'amount'));
$totalNonReceiptIncome = array_sum(array_column($nonReceiptIncome, 'amount'));
$totalIncome = $totalReceiptIncome + $totalNonReceiptIncome;
$totalExpenses = array_sum(array_column($expenses, 'amount'));
$balance = $totalIncome - $totalExpenses;

// Current month data
$currentMonth = date('Y-m');
$monthlyReceiptIncome = array_filter($receiptIncome, function($item) use ($currentMonth) {
    return strpos($item['date'], $currentMonth) === 0;
});
$monthlyNonReceiptIncome = array_filter($nonReceiptIncome, function($item) use ($currentMonth) {
    return strpos($item['date'], $currentMonth) === 0;
});
$monthlyExpenses = array_filter($expenses, function($item) use ($currentMonth) {
    return strpos($item['date'], $currentMonth) === 0;
});

$monthlyReceiptIncomeTotal = array_sum(array_column($monthlyReceiptIncome, 'amount'));
$monthlyNonReceiptIncomeTotal = array_sum(array_column($monthlyNonReceiptIncome, 'amount'));
$monthlyIncomeTotal = $monthlyReceiptIncomeTotal + $monthlyNonReceiptIncomeTotal;
$monthlyExpensesTotal = array_sum(array_column($monthlyExpenses, 'amount'));
$monthlyBalance = $monthlyIncomeTotal - $monthlyExpensesTotal;
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-chart-bar me-2"></i>Financial Reports</h2>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6 class="card-title">Receipt Income</h6>
                <h4>₹<?php echo number_format($totalReceiptIncome, 2); ?></h4>
                <small>All Time</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h6 class="card-title">Non-Receipt Income</h6>
                <h4>₹<?php echo number_format($totalNonReceiptIncome, 2); ?></h4>
                <small>All Time</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6 class="card-title">Total Income</h6>
                <h4>₹<?php echo number_format($totalIncome, 2); ?></h4>
                <small>All Time</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h6 class="card-title">Expenses</h6>
                <h4>₹<?php echo number_format($totalExpenses, 2); ?></h4>
                <small>All Time</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <h6 class="card-title">Balance</h6>
                <h4>₹<?php echo number_format($balance, 2); ?></h4>
                <small>All Time</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-sm-6">
        <div class="card bg-secondary text-white">
            <div class="card-body text-center">
                <h6 class="card-title">This Month</h6>
                <h4>₹<?php echo number_format($monthlyBalance, 2); ?></h4>
                <small><?php echo date('M Y'); ?></small>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form id="reportFilters" class="row g-3">
                    <div class="col-md-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                    </div>
                    <div class="col-md-3">
                        <label for="category_filter" class="form-label">Category</label>
                        <select class="form-select" id="category_filter" name="category">
                            <option value="">All Categories</option>
                            <optgroup label="Income Categories">
                                <?php foreach($categories['income'] as $category): ?>
                                    <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Expense Categories">
                                <?php foreach($categories['expense'] as $category): ?>
                                    <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="receipt_book_filter" class="form-label">Receipt Book</label>
                        <select class="form-select" id="receipt_book_filter" name="receipt_book">
                            <option value="">All Books</option>
                            <?php foreach($receiptBooks as $book): ?>
                                <option value="<?php echo $book['id']; ?>"><?php echo htmlspecialchars($book['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-primary" onclick="applyFilters()">
                            <i class="fas fa-filter me-1"></i>Apply Filters
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                            <i class="fas fa-times me-1"></i>Clear
                        </button>
                        <button type="button" class="btn btn-success" onclick="exportReport()">
                            <i class="fas fa-download me-1"></i>Export CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Reports Tabs -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="reportTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-primary fw-bold" id="income-tab" data-bs-toggle="tab" data-bs-target="#income" type="button" role="tab">
                            <i class="fas fa-plus-circle me-1 text-success"></i>Income Report
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark fw-bold" id="expense-tab" data-bs-toggle="tab" data-bs-target="#expense" type="button" role="tab">
                            <i class="fas fa-minus-circle me-1 text-danger"></i>Expense Report
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark fw-bold" id="category-tab" data-bs-toggle="tab" data-bs-target="#category" type="button" role="tab">
                            <i class="fas fa-chart-pie me-1 text-warning"></i>Category Analysis
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-dark fw-bold" id="donor-tab" data-bs-toggle="tab" data-bs-target="#donor" type="button" role="tab">
                            <i class="fas fa-users me-1 text-info"></i>Donor Report
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content" id="reportTabContent">
                    <!-- Income Report Tab -->
                    <div class="tab-pane fade show active" id="income" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5>Receipt-based Income</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm" id="receiptIncomeTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Receipt #</th>
                                                <th>Category</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="receiptIncomeData">
                                            <?php
                                            $sortedReceiptIncome = $receiptIncome;
                                            usort($sortedReceiptIncome, function($a, $b) {
                                                return strtotime($b['date']) - strtotime($a['date']);
                                            });
                                            
                                            foreach(array_slice($sortedReceiptIncome, 0, 20) as $income) {
                                                echo '<tr>';
                                                echo '<td>' . date('M d, Y', strtotime($income['date'])) . '</td>';
                                                echo '<td>#' . htmlspecialchars($income['receipt_number']) . '</td>';
                                                echo '<td>' . htmlspecialchars($income['category']) . '</td>';
                                                echo '<td class="text-success">₹' . number_format($income['amount'], 2) . '</td>';
                                                echo '</tr>';
                                            }
                                            
                                            if(empty($receiptIncome)) {
                                                echo '<tr><td colspan="4" class="text-center text-muted">No receipt-based income</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>Non-Receipt Income</h5>
                                <div class="table-responsive">
                                    <table class="table table-sm" id="nonReceiptIncomeTable">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Donor</th>
                                                <th>Category</th>
                                                <th>Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody id="nonReceiptIncomeData">
                                            <?php
                                            $sortedNonReceiptIncome = $nonReceiptIncome;
                                            usort($sortedNonReceiptIncome, function($a, $b) {
                                                return strtotime($b['date']) - strtotime($a['date']);
                                            });
                                            
                                            foreach(array_slice($sortedNonReceiptIncome, 0, 20) as $income) {
                                                echo '<tr>';
                                                echo '<td>' . date('M d, Y', strtotime($income['date'])) . '</td>';
                                                echo '<td>' . htmlspecialchars($income['donor_name']) . '</td>';
                                                echo '<td>' . htmlspecialchars($income['category']) . '</td>';
                                                echo '<td class="text-success">₹' . number_format($income['amount'], 2) . '</td>';
                                                echo '</tr>';
                                            }
                                            
                                            if(empty($nonReceiptIncome)) {
                                                echo '<tr><td colspan="4" class="text-center text-muted">No non-receipt income</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Expense Report Tab -->
                    <div class="tab-pane fade" id="expense" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table" id="expenseTable">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Vendor</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="expenseData">
                                    <?php
                                    $sortedExpenses = $expenses;
                                    usort($sortedExpenses, function($a, $b) {
                                        return strtotime($b['date']) - strtotime($a['date']);
                                    });
                                    
                                    foreach(array_slice($sortedExpenses, 0, 50) as $expense) {
                                        echo '<tr>';
                                        echo '<td>' . date('M d, Y', strtotime($expense['date'])) . '</td>';
                                        echo '<td>' . htmlspecialchars($expense['description']) . '</td>';
                                        echo '<td>' . htmlspecialchars($expense['category']) . '</td>';
                                        echo '<td>' . htmlspecialchars($expense['vendor'] ?? '') . '</td>';
                                        echo '<td class="text-danger">₹' . number_format($expense['amount'], 2) . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    if(empty($expenses)) {
                                        echo '<tr><td colspan="5" class="text-center text-muted">No expenses</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Category Analysis Tab -->
                    <div class="tab-pane fade" id="category" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Income by Category</h5>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Receipt Income</th>
                                                <th>Non-Receipt Income</th>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $incomeByCategory = [];
                                            
                                            // Calculate receipt income by category
                                            foreach($receiptIncome as $income) {
                                                $cat = $income['category'];
                                                if(!isset($incomeByCategory[$cat])) {
                                                    $incomeByCategory[$cat] = ['receipt' => 0, 'nonreceipt' => 0];
                                                }
                                                $incomeByCategory[$cat]['receipt'] += $income['amount'];
                                            }
                                            
                                            // Calculate non-receipt income by category
                                            foreach($nonReceiptIncome as $income) {
                                                $cat = $income['category'];
                                                if(!isset($incomeByCategory[$cat])) {
                                                    $incomeByCategory[$cat] = ['receipt' => 0, 'nonreceipt' => 0];
                                                }
                                                $incomeByCategory[$cat]['nonreceipt'] += $income['amount'];
                                            }
                                            
                                            // Sort by total descending
                                            uasort($incomeByCategory, function($a, $b) {
                                                return ($b['receipt'] + $b['nonreceipt']) - ($a['receipt'] + $a['nonreceipt']);
                                            });
                                            
                                            foreach($incomeByCategory as $category => $amounts) {
                                                $total = $amounts['receipt'] + $amounts['nonreceipt'];
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($category) . '</td>';
                                                echo '<td>₹' . number_format($amounts['receipt'], 2) . '</td>';
                                                echo '<td>₹' . number_format($amounts['nonreceipt'], 2) . '</td>';
                                                echo '<td class="fw-bold text-success">₹' . number_format($total, 2) . '</td>';
                                                echo '</tr>';
                                            }
                                            
                                            if(empty($incomeByCategory)) {
                                                echo '<tr><td colspan="4" class="text-center text-muted">No income data</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5>Expenses by Category</h5>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Amount</th>
                                                <th>Count</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $expensesByCategory = [];
                                            
                                            foreach($expenses as $expense) {
                                                $cat = $expense['category'];
                                                if(!isset($expensesByCategory[$cat])) {
                                                    $expensesByCategory[$cat] = ['amount' => 0, 'count' => 0];
                                                }
                                                $expensesByCategory[$cat]['amount'] += $expense['amount'];
                                                $expensesByCategory[$cat]['count']++;
                                            }
                                            
                                            // Sort by amount descending
                                            uasort($expensesByCategory, function($a, $b) {
                                                return $b['amount'] - $a['amount'];
                                            });
                                            
                                            foreach($expensesByCategory as $category => $data) {
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($category) . '</td>';
                                                echo '<td class="text-danger">₹' . number_format($data['amount'], 2) . '</td>';
                                                echo '<td>' . $data['count'] . '</td>';
                                                echo '</tr>';
                                            }
                                            
                                            if(empty($expensesByCategory)) {
                                                echo '<tr><td colspan="3" class="text-center text-muted">No expense data</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Donor Report Tab -->
                    <div class="tab-pane fade" id="donor" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Donor Name</th>
                                        <th>Total Donated</th>
                                        <th>Number of Donations</th>
                                        <th>Last Donation</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $donorStats = [];
                                    
                                    foreach($nonReceiptIncome as $income) {
                                        $donor = $income['donor_name'];
                                        if(!isset($donorStats[$donor])) {
                                            $donorStats[$donor] = [
                                                'total' => 0,
                                                'count' => 0,
                                                'last_date' => $income['date']
                                            ];
                                        }
                                        $donorStats[$donor]['total'] += $income['amount'];
                                        $donorStats[$donor]['count']++;
                                        
                                        if(strtotime($income['date']) > strtotime($donorStats[$donor]['last_date'])) {
                                            $donorStats[$donor]['last_date'] = $income['date'];
                                        }
                                    }
                                    
                                    // Sort by total donated descending
                                    uasort($donorStats, function($a, $b) {
                                        return $b['total'] - $a['total'];
                                    });
                                    
                                    foreach($donorStats as $donor => $stats) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($donor) . '</td>';
                                        echo '<td class="text-success">₹' . number_format($stats['total'], 2) . '</td>';
                                        echo '<td>' . $stats['count'] . '</td>';
                                        echo '<td>' . date('M d, Y', strtotime($stats['last_date'])) . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    if(empty($donorStats)) {
                                        echo '<tr><td colspan="4" class="text-center text-muted">No donor data</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function applyFilters() {
    const formData = new FormData(document.getElementById('reportFilters'));
    
    // Show loading indicator
    document.querySelectorAll('.tab-pane.active tbody').forEach(tbody => {
        tbody.innerHTML = '<tr><td colspan="10" class="text-center">Loading...</td></tr>';
    });
    
    // Apply filters via AJAX - for now just refresh with current data
    setTimeout(() => {
        location.reload();
    }, 500);
}

function clearFilters() {
    document.getElementById('reportFilters').reset();
    location.reload();
}

function exportReport() {
    // Generate CSV export
    const activeTab = document.querySelector('.tab-pane.active').id;
    
    let csvContent = '';
    let filename = 'masjid_report_' + new Date().toISOString().split('T')[0] + '.csv';
    
    if(activeTab === 'income') {
        csvContent = 'Type,Date,Receipt/Donor,Category,Amount\n';
        
        // Add receipt income data
        <?php foreach($receiptIncome as $income): ?>
        csvContent += 'Receipt Income,<?php echo $income['date']; ?>,#<?php echo addslashes($income['receipt_number']); ?>,<?php echo addslashes($income['category']); ?>,<?php echo $income['amount']; ?>\n';
        <?php endforeach; ?>
        
        // Add non-receipt income data
        <?php foreach($nonReceiptIncome as $income): ?>
        csvContent += 'Non-Receipt Income,<?php echo $income['date']; ?>,<?php echo addslashes($income['donor_name']); ?>,<?php echo addslashes($income['category']); ?>,<?php echo $income['amount']; ?>\n';
        <?php endforeach; ?>
        
    } else if(activeTab === 'expense') {
        csvContent = 'Date,Description,Category,Vendor,Amount\n';
        
        <?php foreach($expenses as $expense): ?>
        csvContent += '<?php echo $expense['date']; ?>,<?php echo addslashes($expense['description']); ?>,<?php echo addslashes($expense['category']); ?>,<?php echo addslashes($expense['vendor'] ?? ''); ?>,<?php echo $expense['amount']; ?>\n';
        <?php endforeach; ?>
    }
    
    // Download CSV
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<style>
/* Enhanced tab visibility */
.nav-tabs .nav-link {
    color: #333 !important;
    font-weight: bold;
    border: 1px solid #dee2e6;
    background-color: #f8f9fa;
}

.nav-tabs .nav-link:hover {
    color: #495057 !important;
    background-color: #e9ecef;
}

.nav-tabs .nav-link.active {
    color: #495057 !important;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
}

.nav-tabs .nav-link i {
    font-size: 1.1em;
}
</style>
