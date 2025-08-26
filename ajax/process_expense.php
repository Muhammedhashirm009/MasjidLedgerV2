<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch($action) {
        case 'add':
        case '': // Default action
            handleAddExpense();
            break;
            
        case 'list':
            listExpenses();
            break;
            
        case 'get':
            getExpense();
            break;
            
        case 'delete':
            deleteExpenseRecord();
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch(Exception $e) {
    logError('Expense processing error: ' . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'An error occurred while processing your request'], 500);
}

function handleAddExpense() {
    // Validate required fields
    $requiredFields = ['description', 'category', 'amount', 'date'];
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
    
    // Prepare expense data
    $expenseData = [
        'description' => sanitizeInput($_POST['description']),
        'category' => sanitizeInput($_POST['category']),
        'amount' => floatval($_POST['amount']),
        'date' => sanitizeInput($_POST['date']),
        'vendor' => sanitizeInput($_POST['vendor'] ?? ''),
        'payment_method' => sanitizeInput($_POST['payment_method'] ?? 'Cash'),
        'notes' => sanitizeInput($_POST['notes'] ?? '')
    ];
    
    // Save to database
    if(addExpense($expenseData)) {
        sendJsonResponse(['success' => true, 'message' => 'Expense added successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save expense record'], 500);
    }
}

function listExpenses() {
    $expenseData = getExpenseData();
    sendJsonResponse(['success' => true, 'data' => $expenseData]);
}

function getExpense() {
    $id = $_GET['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Expense ID is required'], 400);
    }
    
    $expenseData = getExpenseData();
    foreach($expenseData as $expense) {
        if($expense['id'] === $id) {
            sendJsonResponse(['success' => true, 'data' => $expense]);
        }
    }
    
    sendJsonResponse(['success' => false, 'message' => 'Expense record not found'], 404);
}

function deleteExpenseRecord() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Expense ID is required'], 400);
    }
    
    if(deleteExpense($id)) {
        sendJsonResponse(['success' => true, 'message' => 'Expense deleted successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete expense record'], 500);
    }
}
?>
