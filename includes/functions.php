<?php

// Settings functions
function getSettings() {
    if (!file_exists(SETTINGS_FILE)) {
        $defaultSettings = [
            'app_name' => 'TSM Financial Management System'
        ];
        saveSettings($defaultSettings);
        return $defaultSettings;
    }
    
    $data = file_get_contents(SETTINGS_FILE);
    $settings = json_decode($data, true);
    
    // Ensure app_name exists for backward compatibility
    if (!isset($settings['app_name'])) {
        $settings['app_name'] = 'TSM Financial Management System';
        saveSettings($settings);
    }
    
    return $settings ?: ['app_name' => 'TSM Financial Management System'];
}

function saveSettings($settings) {
    return file_put_contents(SETTINGS_FILE, json_encode($settings, JSON_PRETTY_PRINT));
}

function getAppName() {
    $settings = getSettings();
    return $settings['app_name'];
}
/**
 * Utility functions for the Financial Management System
 */

function generateId() {
    return uniqid('', true);
}

function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateRequired($fields, $data) {
    $errors = [];
    foreach ($fields as $field) {
        if (empty($data[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }
    return $errors;
}

function validateAmount($amount) {
    if (!is_numeric($amount) || $amount <= 0) {
        return 'Amount must be a valid positive number';
    }
    return null;
}

function validateDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        return 'Invalid date format';
    }
    return null;
}

function uploadReceiptImage($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }

    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and PDF files are allowed'];
    }

    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File size too large. Maximum 5MB allowed'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'receipt_' . time() . '_' . generateId() . '.' . $extension;
    $uploadPath = UPLOADS_PATH . '/' . $fileName;

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => true, 'filename' => $fileName, 'path' => $uploadPath];
    } else {
        return ['success' => false, 'message' => 'Failed to upload file'];
    }
}

function deleteReceiptImage($filename) {
    if (empty($filename)) return;
    
    $filePath = UPLOADS_PATH . '/' . $filename;
    if (file_exists($filePath)) {
        unlink($filePath);
    }
}

function getReceiptImageUrl($filename) {
    if (empty($filename)) return '';
    return 'uploads/' . $filename;
}

function initializeDataFiles() {
    global $defaultCategories, $defaultOccasions;
    
    // Initialize categories file
    if (!file_exists(CATEGORIES_FILE)) {
        file_put_contents(CATEGORIES_FILE, json_encode($defaultCategories, JSON_PRETTY_PRINT));
    }
    
    // Initialize occasions file
    if (!file_exists(OCCASIONS_FILE)) {
        file_put_contents(OCCASIONS_FILE, json_encode($defaultOccasions, JSON_PRETTY_PRINT));
    }
    
    // Initialize empty data files
    $dataFiles = [
        RECEIPT_INCOME_FILE => [],
        NON_RECEIPT_INCOME_FILE => [],
        EXPENSES_FILE => [],
        RECEIPT_BOOKS_FILE => []
    ];
    
    foreach ($dataFiles as $file => $defaultData) {
        if (!file_exists($file)) {
            file_put_contents($file, json_encode($defaultData, JSON_PRETTY_PRINT));
        }
    }
}

function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function logError($message) {
    error_log(date('[Y-m-d H:i:s] ') . $message . PHP_EOL, 3, DATA_PATH . '/error.log');
}

function filterTransactionsByDateRange($transactions, $startDate, $endDate) {
    if (empty($startDate) && empty($endDate)) {
        return $transactions;
    }
    
    return array_filter($transactions, function($transaction) use ($startDate, $endDate) {
        $transactionDate = $transaction['date'];
        
        if (!empty($startDate) && $transactionDate < $startDate) {
            return false;
        }
        
        if (!empty($endDate) && $transactionDate > $endDate) {
            return false;
        }
        
        return true;
    });
}

function filterTransactionsByCategory($transactions, $category) {
    if (empty($category)) {
        return $transactions;
    }
    
    return array_filter($transactions, function($transaction) use ($category) {
        return $transaction['category'] === $category;
    });
}

function filterTransactionsByOccasion($transactions, $occasionId) {
    if (empty($occasionId)) {
        return $transactions;
    }
    
    // Get the occasion to find its categories
    $occasion = getOccasionById($occasionId);
    if (!$occasion) {
        return [];
    }
    
    // Get all categories for this occasion
    $occasionCategories = array_merge(
        $occasion['categories']['income'] ?? [],
        $occasion['categories']['expense'] ?? []
    );
    
    return array_filter($transactions, function($transaction) use ($occasionCategories) {
        return in_array($transaction['category'], $occasionCategories);
    });
}

function getTransactionsByOccasion($occasionId, $limit = 10) {
    $allTransactions = getTransactions();
    $occasion = getOccasionById($occasionId);
    
    if (!$occasion) {
        return [];
    }
    
    // Get all categories for this occasion
    $occasionCategories = array_merge(
        $occasion['categories']['income'] ?? [],
        $occasion['categories']['expense'] ?? []
    );
    
    // Filter transactions by occasion categories
    $filteredTransactions = array_filter($allTransactions, function($transaction) use ($occasionCategories) {
        return in_array($transaction['category'], $occasionCategories);
    });
    
    // Return most recent transactions
    return array_slice(array_reverse($filteredTransactions), 0, $limit);
}

function getCategoriesForOccasion($occasionId, $type = null) {
    $occasion = getOccasionById($occasionId);
    if (!$occasion) {
        return [];
    }
    
    if ($type) {
        return $occasion['categories'][$type] ?? [];
    }
    
    return $occasion['categories'] ?? [];
}

function getSummary() {
    $receiptIncome = getReceiptIncomeData();
    $nonReceiptIncome = getNonReceiptIncomeData();
    $expenses = getExpenseData();
    
    $totalIncome = array_sum(array_column($receiptIncome, 'amount')) + array_sum(array_column($nonReceiptIncome, 'amount'));
    $totalExpenses = array_sum(array_column($expenses, 'amount'));
    
    return [
        'income' => $totalIncome,
        'expense' => $totalExpenses,
        'balance' => $totalIncome - $totalExpenses
    ];
}

function getTransactions() {
    $receiptIncome = getReceiptIncomeData();
    $nonReceiptIncome = getNonReceiptIncomeData();
    $expenses = getExpenseData();
    
    $transactions = [];
    
    // Add receipt income
    foreach ($receiptIncome as $income) {
        $transactions[] = [
            'type' => 'income',
            'description' => $income['category'] . ' - Receipt #' . $income['receipt_number'],
            'amount' => $income['amount'],
            'date' => $income['date'],
            'created_at' => $income['created_at'],
            'receipt_number' => $income['receipt_number'],
            'category' => $income['category']
        ];
    }
    
    // Add non-receipt income
    foreach ($nonReceiptIncome as $income) {
        $transactions[] = [
            'type' => 'income',
            'description' => $income['category'] . ' - ' . $income['donor_name'],
            'amount' => $income['amount'],
            'date' => $income['date'],
            'created_at' => $income['created_at'],
            'category' => $income['category']
        ];
    }
    
    // Add expenses
    foreach ($expenses as $expense) {
        $transactions[] = [
            'type' => 'expense',
            'description' => $expense['description'],
            'amount' => $expense['amount'],
            'date' => $expense['date'],
            'created_at' => $expense['created_at'],
            'category' => $expense['category']
        ];
    }
    
    // Sort by created_at date
    usort($transactions, function($a, $b) {
        return strtotime($a['created_at']) - strtotime($b['created_at']);
    });
    
    return $transactions;
}

function formatDate($dateString) {
    return date('M j, Y', strtotime($dateString));
}
?>
