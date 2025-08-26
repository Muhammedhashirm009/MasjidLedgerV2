<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch($action) {
        case 'add':
            handleAddCategory();
            break;
            
        case 'delete':
            handleDeleteCategory();
            break;
            
        case 'update':
            handleUpdateCategory();
            break;
            
        case 'list':
            listCategories();
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch(Exception $e) {
    logError('Category processing error: ' . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'An error occurred while processing your request'], 500);
}

function handleAddCategory() {
    $type = sanitizeInput($_POST['type'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    
    // Validate inputs
    $requiredFields = ['type', 'category'];
    $errors = validateRequired($requiredFields, ['type' => $type, 'category' => $category]);
    
    if (!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
        return;
    }
    
    if (!in_array($type, ['income', 'expense'])) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid category type'], 400);
        return;
    }
    
    // Get current categories
    $categories = getCategoriesData();
    
    // Check if category already exists
    if (in_array($category, $categories[$type])) {
        sendJsonResponse(['success' => false, 'message' => 'Category already exists'], 400);
        return;
    }
    
    // Add new category
    $categories[$type][] = $category;
    
    // Save updated categories
    if (saveCategoriesData($categories)) {
        sendJsonResponse([
            'success' => true, 
            'message' => ucfirst($type) . ' category "' . $category . '" added successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save category'], 500);
    }
}

function handleDeleteCategory() {
    $type = sanitizeInput($_POST['type'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    
    // Validate inputs
    $requiredFields = ['type', 'category'];
    $errors = validateRequired($requiredFields, ['type' => $type, 'category' => $category]);
    
    if (!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
        return;
    }
    
    if (!in_array($type, ['income', 'expense'])) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid category type'], 400);
        return;
    }
    
    // Prevent deletion of "Other" category
    if ($category === 'Other') {
        sendJsonResponse(['success' => false, 'message' => 'Cannot delete the default "Other" category'], 400);
        return;
    }
    
    // Check if category is in use
    if (isCategoryInUse($type, $category)) {
        sendJsonResponse(['success' => false, 'message' => 'Cannot delete category that is currently in use'], 400);
        return;
    }
    
    // Get current categories
    $categories = getCategoriesData();
    
    // Remove category from array
    $categories[$type] = array_filter($categories[$type], function($cat) use ($category) {
        return $cat !== $category;
    });
    
    // Reindex array to remove gaps
    $categories[$type] = array_values($categories[$type]);
    
    // Save updated categories
    if (saveCategoriesData($categories)) {
        sendJsonResponse([
            'success' => true, 
            'message' => ucfirst($type) . ' category "' . $category . '" deleted successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save categories'], 500);
    }
}

function handleUpdateCategory() {
    $type = sanitizeInput($_POST['type'] ?? '');
    $oldCategory = sanitizeInput($_POST['old_category'] ?? '');
    $newCategory = sanitizeInput($_POST['new_category'] ?? '');
    
    // Validate inputs
    $requiredFields = ['type', 'old_category', 'new_category'];
    $errors = validateRequired($requiredFields, [
        'type' => $type, 
        'old_category' => $oldCategory, 
        'new_category' => $newCategory
    ]);
    
    if (!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
        return;
    }
    
    if (!in_array($type, ['income', 'expense'])) {
        sendJsonResponse(['success' => false, 'message' => 'Invalid category type'], 400);
        return;
    }
    
    // Prevent updating "Other" category
    if ($oldCategory === 'Other') {
        sendJsonResponse(['success' => false, 'message' => 'Cannot rename the default "Other" category'], 400);
        return;
    }
    
    // Get current categories
    $categories = getCategoriesData();
    
    // Check if old category exists
    if (!in_array($oldCategory, $categories[$type])) {
        sendJsonResponse(['success' => false, 'message' => 'Original category not found'], 400);
        return;
    }
    
    // Check if new category name already exists (but not the same as old one)
    if ($newCategory !== $oldCategory && in_array($newCategory, $categories[$type])) {
        sendJsonResponse(['success' => false, 'message' => 'A category with this name already exists'], 400);
        return;
    }
    
    // Update category in categories array
    $key = array_search($oldCategory, $categories[$type]);
    if ($key !== false) {
        $categories[$type][$key] = $newCategory;
    }
    
    // Update all transactions that use this category
    updateTransactionsCategory($type, $oldCategory, $newCategory);
    
    // Save updated categories
    if (saveCategoriesData($categories)) {
        sendJsonResponse([
            'success' => true, 
            'message' => ucfirst($type) . ' category updated from "' . $oldCategory . '" to "' . $newCategory . '" successfully'
        ]);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save category changes'], 500);
    }
}

function updateTransactionsCategory($type, $oldCategory, $newCategory) {
    if ($type === 'income') {
        // Update receipt income
        $receiptIncome = getReceiptIncomeData();
        $updated = false;
        foreach ($receiptIncome as &$income) {
            if (isset($income['category']) && $income['category'] === $oldCategory) {
                $income['category'] = $newCategory;
                $updated = true;
            }
        }
        if ($updated) {
            saveReceiptIncomeData($receiptIncome);
        }
        
        // Update non-receipt income
        $nonReceiptIncome = getNonReceiptIncomeData();
        $updated = false;
        foreach ($nonReceiptIncome as &$income) {
            if (isset($income['category']) && $income['category'] === $oldCategory) {
                $income['category'] = $newCategory;
                $updated = true;
            }
        }
        if ($updated) {
            saveNonReceiptIncomeData($nonReceiptIncome);
        }
    } elseif ($type === 'expense') {
        // Update expenses
        $expenses = getExpenseData();
        $updated = false;
        foreach ($expenses as &$expense) {
            if (isset($expense['category']) && $expense['category'] === $oldCategory) {
                $expense['category'] = $newCategory;
                $updated = true;
            }
        }
        if ($updated) {
            saveExpenseData($expenses);
        }
    }
}

function listCategories() {
    $categories = getCategoriesData();
    sendJsonResponse(['success' => true, 'data' => $categories]);
}

function isCategoryInUse($type, $category) {
    if ($type === 'income') {
        // Check receipt income
        $receiptIncome = getReceiptIncomeData();
        foreach ($receiptIncome as $income) {
            if (isset($income['category']) && $income['category'] === $category) {
                return true;
            }
        }
        
        // Check non-receipt income
        $nonReceiptIncome = getNonReceiptIncomeData();
        foreach ($nonReceiptIncome as $income) {
            if (isset($income['category']) && $income['category'] === $category) {
                return true;
            }
        }
    } elseif ($type === 'expense') {
        // Check expenses
        $expenses = getExpenseData();
        foreach ($expenses as $expense) {
            if (isset($expense['category']) && $expense['category'] === $category) {
                return true;
            }
        }
    }
    
    return false;
}
?>