<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch($action) {
        case 'add_receipt':
        case '': // Default action for receipt income
            handleReceiptIncome();
            break;
            
        case 'add_nonreceipt':
            handleNonReceiptIncome();
            break;
            
        case 'list_receipt':
            listReceiptIncome();
            break;
            
        case 'list_nonreceipt':
            listNonReceiptIncome();
            break;
            
        case 'get_nonreceipt':
            getNonReceiptIncome();
            break;
            
        case 'delete_receipt':
            deleteReceiptIncomeRecord();
            break;
            
        case 'delete_nonreceipt':
            deleteNonReceiptIncomeRecord();
            break;
            
        case 'update_receipt':
            updateReceiptIncome();
            break;
            
        case 'update_nonreceipt':
            updateNonReceiptIncome();
            break;
            
        case 'get_receipt':
            getReceiptIncome();
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch(Exception $e) {
    logError('Income processing error: ' . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'An error occurred while processing your request'], 500);
}

function handleReceiptIncome() {
    // Validate required fields
    $requiredFields = ['receipt_book', 'receipt_number', 'category', 'amount', 'date'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Validate amount
    $amountError = validateAmount($_POST['amount']);
    if($amountError) {
        sendJsonResponse(['success' => false, 'message' => $amountError], 400);
    }
    
    // Validate date
    $dateError = validateDate($_POST['date']);
    if($dateError) {
        sendJsonResponse(['success' => false, 'message' => $dateError], 400);
    }
    
    // Validate receipt book exists
    $receiptBook = getReceiptBookById($_POST['receipt_book']);
    if(!$receiptBook) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid receipt book selected'], 400);
    }
    
    // Validate receipt number is within book range
    $receiptNumber = intval($_POST['receipt_number']);
    if($receiptNumber < $receiptBook['start_number'] || $receiptNumber > $receiptBook['end_number']) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt number must be between ' . $receiptBook['start_number'] . ' and ' . $receiptBook['end_number']], 400);
    }
    
    // Check if receipt number already exists in this book
    $existingIncome = getReceiptIncomeData();
    foreach($existingIncome as $income) {
        if($income['receipt_book_id'] === $_POST['receipt_book'] && $income['receipt_number'] === $_POST['receipt_number']) {
            sendJsonResponse(['success' => false, 'message' => 'Receipt number already exists in this book'], 400);
        }
    }
    
    // Handle receipt image upload
    $receiptImage = '';
    if(isset($_FILES['receipt_image']) && $_FILES['receipt_image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadReceiptImage($_FILES['receipt_image']);
        if(!$uploadResult['success']) {
            sendJsonResponse(['success' => false, 'message' => $uploadResult['message']], 400);
        }
        $receiptImage = $uploadResult['filename'];
    }
    
    // Prepare income data
    $incomeData = [
        'receipt_book_id' => sanitizeInput($_POST['receipt_book']),
        'receipt_number' => sanitizeInput($_POST['receipt_number']),
        'category' => sanitizeInput($_POST['category']),
        'amount' => floatval($_POST['amount']),
        'date' => sanitizeInput($_POST['date']),
        'receipt_image' => $receiptImage,
        'notes' => sanitizeInput($_POST['notes'] ?? '')
    ];
    
    // Save to database
    if(addReceiptIncome($incomeData)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt-based income added successfully']);
    } else {
        // Clean up uploaded image if database save failed
        if($receiptImage) {
            deleteReceiptImage($receiptImage);
        }
        sendJsonResponse(['success' => false, 'message' => 'Failed to save income record'], 500);
    }
}

function handleNonReceiptIncome() {
    // Validate required fields
    $requiredFields = ['donor_name', 'category', 'amount', 'date'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Validate amount
    $amountError = validateAmount($_POST['amount']);
    if($amountError) {
        sendJsonResponse(['success' => false, 'message' => $amountError], 400);
    }
    
    // Validate date
    $dateError = validateDate($_POST['date']);
    if($dateError) {
        sendJsonResponse(['success' => false, 'message' => $dateError], 400);
    }
    
    // Prepare income data
    $incomeData = [
        'donor_name' => sanitizeInput($_POST['donor_name']),
        'category' => sanitizeInput($_POST['category']),
        'amount' => floatval($_POST['amount']),
        'date' => sanitizeInput($_POST['date']),
        'payment_method' => sanitizeInput($_POST['payment_method'] ?? 'Cash'),
        'notes' => sanitizeInput($_POST['notes'] ?? '')
    ];
    
    // Save to database
    if(addNonReceiptIncome($incomeData)) {
        sendJsonResponse(['success' => true, 'message' => 'Non-receipt income added successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save income record'], 500);
    }
}

function listReceiptIncome() {
    $incomeData = getReceiptIncomeData();
    sendJsonResponse(['success' => true, 'data' => $incomeData]);
}

function listNonReceiptIncome() {
    $incomeData = getNonReceiptIncomeData();
    sendJsonResponse(['success' => true, 'data' => $incomeData]);
}

function getNonReceiptIncome() {
    $id = $_GET['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    $incomeData = getNonReceiptIncomeData();
    foreach($incomeData as $income) {
        if($income['id'] === $id) {
            sendJsonResponse(['success' => true, 'data' => $income]);
        }
    }
    
    sendJsonResponse(['success' => false, 'message' => 'Income record not found'], 404);
}

function deleteReceiptIncomeRecord() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    if(deleteReceiptIncome($id)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt income deleted successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete income record'], 500);
    }
}

function deleteNonReceiptIncomeRecord() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    if(deleteNonReceiptIncome($id)) {
        sendJsonResponse(['success' => true, 'message' => 'Non-receipt income deleted successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete income record'], 500);
    }
}

function updateReceiptIncome() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    // Validate required fields
    $requiredFields = ['receipt_book', 'receipt_number', 'category', 'amount', 'date'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Validate amount
    $amountError = validateAmount($_POST['amount']);
    if($amountError) {
        sendJsonResponse(['success' => false, 'message' => $amountError], 400);
    }
    
    // Validate date
    $dateError = validateDate($_POST['date']);
    if($dateError) {
        sendJsonResponse(['success' => false, 'message' => $dateError], 400);
    }
    
    // Validate receipt book exists
    $receiptBook = getReceiptBookById($_POST['receipt_book']);
    if(!$receiptBook) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid receipt book selected'], 400);
    }
    
    // Validate receipt number is within book range
    $receiptNumber = intval($_POST['receipt_number']);
    if($receiptNumber < $receiptBook['start_number'] || $receiptNumber > $receiptBook['end_number']) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt number must be between ' . $receiptBook['start_number'] . ' and ' . $receiptBook['end_number']], 400);
    }
    
    // Check if receipt number already exists in this book (excluding current record)
    $existingIncome = getReceiptIncomeData();
    foreach($existingIncome as $income) {
        if($income['id'] !== $id && $income['receipt_book_id'] === $_POST['receipt_book'] && $income['receipt_number'] === $_POST['receipt_number']) {
            sendJsonResponse(['success' => false, 'message' => 'Receipt number already exists in this book'], 400);
        }
    }
    
    // Handle receipt image upload
    $receiptImage = $_POST['existing_receipt_image'] ?? '';
    if(isset($_FILES['receipt_image']) && $_FILES['receipt_image']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadReceiptImage($_FILES['receipt_image']);
        if(!$uploadResult['success']) {
            sendJsonResponse(['success' => false, 'message' => $uploadResult['message']], 400);
        }
        // Delete old image if exists
        if($receiptImage) {
            deleteReceiptImage($receiptImage);
        }
        $receiptImage = $uploadResult['filename'];
    }
    
    // Prepare income data
    $incomeData = [
        'id' => $id,
        'receipt_book_id' => sanitizeInput($_POST['receipt_book']),
        'receipt_number' => sanitizeInput($_POST['receipt_number']),
        'category' => sanitizeInput($_POST['category']),
        'amount' => floatval($_POST['amount']),
        'date' => sanitizeInput($_POST['date']),
        'receipt_image' => $receiptImage,
        'notes' => sanitizeInput($_POST['notes'] ?? '')
    ];
    
    // Update record
    if(updateReceiptIncomeRecord($incomeData)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt income updated successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to update income record'], 500);
    }
}

function updateNonReceiptIncome() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    // Validate required fields
    $requiredFields = ['donor_name', 'category', 'amount', 'date'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Validate amount
    $amountError = validateAmount($_POST['amount']);
    if($amountError) {
        sendJsonResponse(['success' => false, 'message' => $amountError], 400);
    }
    
    // Validate date
    $dateError = validateDate($_POST['date']);
    if($dateError) {
        sendJsonResponse(['success' => false, 'message' => $dateError], 400);
    }
    
    // Prepare income data
    $incomeData = [
        'id' => $id,
        'donor_name' => sanitizeInput($_POST['donor_name']),
        'category' => sanitizeInput($_POST['category']),
        'amount' => floatval($_POST['amount']),
        'date' => sanitizeInput($_POST['date']),
        'payment_method' => sanitizeInput($_POST['payment_method'] ?? 'Cash'),
        'notes' => sanitizeInput($_POST['notes'] ?? '')
    ];
    
    // Update record
    if(updateNonReceiptIncomeRecord($incomeData)) {
        sendJsonResponse(['success' => true, 'message' => 'Non-receipt income updated successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to update income record'], 500);
    }
}

function getReceiptIncome() {
    $id = $_GET['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Income ID is required'], 400);
    }
    
    $incomeData = getReceiptIncomeData();
    foreach($incomeData as $income) {
        if($income['id'] === $id) {
            sendJsonResponse(['success' => true, 'data' => $income]);
        }
    }
    
    sendJsonResponse(['success' => false, 'message' => 'Income record not found'], 404);
}
?>
