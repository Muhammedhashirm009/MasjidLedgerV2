<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    handleGetOccasion();
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch($action) {
        case 'add':
            handleAddOccasion();
            break;
        case 'update':
            handleUpdateOccasion();
            break;
        case 'delete':
            handleDeleteOccasion();
            break;
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} else {
    sendJsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

function handleGetOccasion() {
    $occasionId = $_GET['id'] ?? '';
    
    if (empty($occasionId)) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion ID is required'], 400);
        return;
    }
    
    $occasion = getOccasionById($occasionId);
    
    if (!$occasion) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion not found'], 404);
        return;
    }
    
    sendJsonResponse(['success' => true, 'occasion' => $occasion]);
}

function handleAddOccasion() {
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $incomeCategories = $_POST['income_categories'] ?? [];
    $expenseCategories = $_POST['expense_categories'] ?? [];
    
    // Validate inputs
    if (empty($name)) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion name is required'], 400);
        return;
    }
    
    // Check if occasion name already exists
    $occasions = getOccasionsData();
    foreach ($occasions as $occasion) {
        if (strtolower($occasion['name']) === strtolower($name)) {
            sendJsonResponse(['success' => false, 'message' => 'An occasion with this name already exists'], 400);
            return;
        }
    }
    
    // Sanitize categories
    $incomeCategories = array_map('sanitizeInput', $incomeCategories);
    $expenseCategories = array_map('sanitizeInput', $expenseCategories);
    
    // Create occasion data
    $occasionData = [
        'name' => $name,
        'description' => $description,
        'categories' => [
            'income' => $incomeCategories,
            'expense' => $expenseCategories
        ]
    ];
    
    if (addOccasion($occasionData)) {
        sendJsonResponse([
            'success' => true, 
            'message' => 'Occasion "' . $name . '" created successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to create occasion'], 500);
    }
}

function handleUpdateOccasion() {
    $occasionId = sanitizeInput($_POST['occasion_id'] ?? '');
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $incomeCategories = $_POST['income_categories'] ?? [];
    $expenseCategories = $_POST['expense_categories'] ?? [];
    
    // Validate inputs
    if (empty($occasionId) || empty($name)) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion ID and name are required'], 400);
        return;
    }
    
    // Check if occasion exists
    $existingOccasion = getOccasionById($occasionId);
    if (!$existingOccasion) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion not found'], 404);
        return;
    }
    
    // Check if new name conflicts with other occasions (excluding current one)
    $occasions = getOccasionsData();
    foreach ($occasions as $occasion) {
        if ($occasion['id'] !== $occasionId && strtolower($occasion['name']) === strtolower($name)) {
            sendJsonResponse(['success' => false, 'message' => 'An occasion with this name already exists'], 400);
            return;
        }
    }
    
    // Sanitize categories
    $incomeCategories = array_map('sanitizeInput', $incomeCategories);
    $expenseCategories = array_map('sanitizeInput', $expenseCategories);
    
    // Create updated occasion data
    $occasionData = [
        'name' => $name,
        'description' => $description,
        'categories' => [
            'income' => $incomeCategories,
            'expense' => $expenseCategories
        ]
    ];
    
    if (updateOccasion($occasionId, $occasionData)) {
        sendJsonResponse([
            'success' => true, 
            'message' => 'Occasion "' . $name . '" updated successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to update occasion'], 500);
    }
}

function handleDeleteOccasion() {
    $occasionId = sanitizeInput($_POST['occasion_id'] ?? '');
    
    if (empty($occasionId)) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion ID is required'], 400);
        return;
    }
    
    // Check if occasion exists
    $occasion = getOccasionById($occasionId);
    if (!$occasion) {
        sendJsonResponse(['success' => false, 'message' => 'Occasion not found'], 404);
        return;
    }
    
    // Check if occasion is being used in transactions
    $isUsed = false;
    $usageMessage = '';
    
    // Get all occasion categories to check for usage
    $occasionCategories = array_merge(
        $occasion['categories']['income'] ?? [],
        $occasion['categories']['expense'] ?? []
    );
    
    if (!empty($occasionCategories)) {
        // Check receipt income
        $receiptIncome = getReceiptIncomeData();
        foreach ($receiptIncome as $income) {
            if (in_array($income['category'], $occasionCategories)) {
                $isUsed = true;
                $usageMessage = 'This occasion contains categories that are being used in transactions';
                break;
            }
        }
        
        // Check non-receipt income if not already used
        if (!$isUsed) {
            $nonReceiptIncome = getNonReceiptIncomeData();
            foreach ($nonReceiptIncome as $income) {
                if (in_array($income['category'], $occasionCategories)) {
                    $isUsed = true;
                    $usageMessage = 'This occasion contains categories that are being used in transactions';
                    break;
                }
            }
        }
        
        // Check expenses if not already used
        if (!$isUsed) {
            $expenses = getExpenseData();
            foreach ($expenses as $expense) {
                if (in_array($expense['category'], $occasionCategories)) {
                    $isUsed = true;
                    $usageMessage = 'This occasion contains categories that are being used in transactions';
                    break;
                }
            }
        }
    }
    
    if ($isUsed) {
        sendJsonResponse(['success' => false, 'message' => $usageMessage], 400);
        return;
    }
    
    if (deleteOccasion($occasionId)) {
        sendJsonResponse([
            'success' => true, 
            'message' => 'Occasion "' . $occasion['name'] . '" deleted successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete occasion'], 500);
    }
}
?>