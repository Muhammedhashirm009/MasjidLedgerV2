<?php
// Ensure backup handler is included
require_once 'includes/backup_handler.php';

// Calculate backup size estimate
$dataSize = 0;
$uploadSize = 0;

// Calculate data files size
$dataFiles = [RECEIPT_INCOME_FILE, NON_RECEIPT_INCOME_FILE, EXPENSES_FILE, RECEIPT_BOOKS_FILE, CATEGORIES_FILE];
foreach($dataFiles as $file) {
    if(file_exists($file)) {
        $dataSize += filesize($file);
    }
}

// Calculate uploads size
if(is_dir(UPLOADS_PATH)) {
    $uploadFiles = scandir(UPLOADS_PATH);
    foreach($uploadFiles as $file) {
        if($file !== '.' && $file !== '..' && $file !== '.htaccess') {
            $filePath = UPLOADS_PATH . '/' . $file;
            if(is_file($filePath)) {
                $uploadSize += filesize($filePath);
            }
        }
    }
}

$totalSize = $dataSize + $uploadSize;

function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

// Get data counts for summary
$receiptIncome = getReceiptIncomeData();
$nonReceiptIncome = getNonReceiptIncomeData();
$expenses = getExpenseData();
$receiptBooks = getReceiptBooksData();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="fas fa-download me-2"></i>Backup & Restore</h2>
        <p class="text-muted">Backup all your financial data and receipt images, or restore from a previous backup.</p>
    </div>
</div>

<!-- Backup Section -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-download me-2"></i>Create Backup
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-receipt fa-2x text-success mb-2"></i>
                            <h6>Receipt Income</h6>
                            <span class="badge bg-success"><?php echo count($receiptIncome); ?> records</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-hand-holding-usd fa-2x text-info mb-2"></i>
                            <h6>Non-Receipt Income</h6>
                            <span class="badge bg-info"><?php echo count($nonReceiptIncome); ?> records</span>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-minus-circle fa-2x text-danger mb-2"></i>
                            <h6>Expenses</h6>
                            <span class="badge bg-danger"><?php echo count($expenses); ?> records</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-book fa-2x text-primary mb-2"></i>
                            <h6>Receipt Books</h6>
                            <span class="badge bg-primary"><?php echo count($receiptBooks); ?> books</span>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info">
                    <strong>Backup Size Estimate:</strong><br>
                    Data Files: <?php echo formatBytes($dataSize); ?><br>
                    Receipt Images: <?php echo formatBytes($uploadSize); ?><br>
                    <strong>Total: <?php echo formatBytes($totalSize); ?></strong>
                </div>
                
                <div class="d-grid">
                    <button class="btn btn-success btn-lg" onclick="createBackup()" id="backupBtn">
                        <i class="fas fa-download me-2"></i>Download Backup
                    </button>
                </div>
                
                <div class="mt-3" id="backupMessage"></div>
            </div>
        </div>
    </div>
    
    <!-- Restore Section -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-upload me-2"></i>Restore from Backup
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> Restoring a backup will replace all current data and receipt images. This action cannot be undone.
                </div>
                
                <form id="restoreForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="backup_file" class="form-label">Select Backup File</label>
                        <input type="file" class="form-control" id="backup_file" name="backup_file" 
                               accept=".zip" required>
                        <div class="form-text">Upload a ZIP backup file created by this system</div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="confirm_restore" required>
                            <label class="form-check-label text-danger" for="confirm_restore">
                                I understand that this will replace all current data
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning btn-lg">
                            <i class="fas fa-upload me-2"></i>Restore Backup
                        </button>
                    </div>
                </form>
                
                <div class="mt-3" id="restoreMessage"></div>
            </div>
        </div>
    </div>
</div>

<!-- Backup History -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history me-2"></i>Backup Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-download text-success me-2"></i>Creating Backups</h6>
                        <ul class="list-unstyled ms-3">
                            <li><i class="fas fa-check text-success me-2"></i>Includes all financial records</li>
                            <li><i class="fas fa-check text-success me-2"></i>Includes all receipt images</li>
                            <li><i class="fas fa-check text-success me-2"></i>Includes receipt books and categories</li>
                            <li><i class="fas fa-check text-success me-2"></i>Creates a single ZIP file</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-upload text-warning me-2"></i>Restoring Backups</h6>
                        <ul class="list-unstyled ms-3">
                            <li><i class="fas fa-exclamation-triangle text-warning me-2"></i>Replaces ALL current data</li>
                            <li><i class="fas fa-exclamation-triangle text-warning me-2"></i>Deletes existing receipt images</li>
                            <li><i class="fas fa-exclamation-triangle text-warning me-2"></i>Cannot be undone</li>
                            <li><i class="fas fa-info-circle text-info me-2"></i>Creates backup of current data first</li>
                        </ul>
                    </div>
                </div>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Recommendation:</strong> Create regular backups (weekly or monthly) and store them in a safe location. 
                    Consider keeping multiple backup versions in case you need to restore to an earlier state.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function createBackup() {
    const btn = document.getElementById('backupBtn');
    const messageDiv = document.getElementById('backupMessage');
    
    // Disable button and show loading
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Backup...';
    messageDiv.innerHTML = '<div class="alert alert-info">Creating backup, please wait...</div>';
    
    // Create and submit a form to trigger download
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'ajax/backup_data.php';
    form.style.display = 'none';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'download';
    form.appendChild(actionInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    // Reset button after a delay
    setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-download me-2"></i>Download Backup';
        messageDiv.innerHTML = '<div class="alert alert-success">Backup download started. Check your downloads folder.</div>';
    }, 2000);
}

document.getElementById('restoreForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const messageDiv = document.getElementById('restoreMessage');
    const submitBtn = this.querySelector('button[type="submit"]');
    
    // Show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Restoring...';
    messageDiv.innerHTML = '<div class="alert alert-info">Restoring backup, please wait...</div>';
    
    fetch('ajax/restore_data.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            messageDiv.innerHTML = '<div class="alert alert-success">' + data.message + '<br><strong>Please refresh the page to see updated data.</strong></div>';
            
            // Auto refresh after 3 seconds
            setTimeout(() => {
                location.reload();
            }, 3000);
        } else {
            messageDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
        }
    })
    .catch(error => {
        messageDiv.innerHTML = '<div class="alert alert-danger">Error: ' + error.message + '</div>';
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Restore Backup';
    });
});
</script>
