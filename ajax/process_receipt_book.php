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
            handleAddReceiptBook();
            break;
            
        case 'list':
            listReceiptBooks();
            break;
            
        case 'get':
            getReceiptBookDetails();
            break;
            
        case 'update':
            handleUpdateReceiptBook();
            break;
            
        case 'delete':
            deleteReceiptBookRecord();
            break;
            
        case 'details':
            getReceiptBookWithReceipts();
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch(Exception $e) {
    logError('Receipt book processing error: ' . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'An error occurred while processing your request'], 500);
}

function handleAddReceiptBook() {
    // Validate required fields
    $requiredFields = ['name', 'start_number', 'end_number'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $startNumber = intval($_POST['start_number']);
    $endNumber = intval($_POST['end_number']);
    
    // Validate number range
    if($startNumber <= 0 || $endNumber <= 0) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt numbers must be positive'], 400);
    }
    
    if($startNumber >= $endNumber) {
        sendJsonResponse(['success' => false, 'message' => 'End number must be greater than start number'], 400);
    }
    
    // Check for overlapping ranges with existing books
    $existingBooks = getReceiptBooksData();
    foreach($existingBooks as $book) {
        if(($startNumber >= $book['start_number'] && $startNumber <= $book['end_number']) ||
           ($endNumber >= $book['start_number'] && $endNumber <= $book['end_number']) ||
           ($startNumber <= $book['start_number'] && $endNumber >= $book['end_number'])) {
            sendJsonResponse(['success' => false, 'message' => 'Receipt number range overlaps with existing book: ' . $book['name']], 400);
        }
    }
    
    // Prepare book data
    $bookData = [
        'name' => sanitizeInput($_POST['name']),
        'start_number' => $startNumber,
        'end_number' => $endNumber,
        'description' => sanitizeInput($_POST['description'] ?? '')
    ];
    
    // Save to database
    if(addReceiptBook($bookData)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt book added successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to save receipt book'], 500);
    }
}

function listReceiptBooks() {
    $booksData = getReceiptBooksData();
    
    // Calculate usage for each book
    $receiptIncome = getReceiptIncomeData();
    $usage = [];
    
    foreach($receiptIncome as $income) {
        $bookId = $income['receipt_book_id'];
        if(!isset($usage[$bookId])) {
            $usage[$bookId] = 0;
        }
        $usage[$bookId]++;
    }
    
    sendJsonResponse([
        'success' => true, 
        'data' => [
            'books' => $booksData,
            'usage' => $usage
        ]
    ]);
}

function getReceiptBookDetails() {
    $id = $_GET['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book ID is required'], 400);
    }
    
    $book = getReceiptBookById($id);
    if(!$book) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book not found'], 404);
    }
    
    sendJsonResponse(['success' => true, 'data' => $book]);
}

function handleUpdateReceiptBook() {
    $bookId = $_POST['book_id'] ?? '';
    if(empty($bookId)) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book ID is required'], 400);
    }
    
    // Validate required fields
    $requiredFields = ['name', 'start_number', 'end_number'];
    $errors = validateRequired($requiredFields, $_POST);
    
    if(!empty($errors)) {
        sendJsonResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $startNumber = intval($_POST['start_number']);
    $endNumber = intval($_POST['end_number']);
    
    // Validate number range
    if($startNumber <= 0 || $endNumber <= 0) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt numbers must be positive'], 400);
    }
    
    if($startNumber >= $endNumber) {
        sendJsonResponse(['success' => false, 'message' => 'End number must be greater than start number'], 400);
    }
    
    // Check for overlapping ranges with other books (excluding current book)
    $existingBooks = getReceiptBooksData();
    foreach($existingBooks as $book) {
        if($book['id'] === $bookId) continue; // Skip current book
        
        if(($startNumber >= $book['start_number'] && $startNumber <= $book['end_number']) ||
           ($endNumber >= $book['start_number'] && $endNumber <= $book['end_number']) ||
           ($startNumber <= $book['start_number'] && $endNumber >= $book['end_number'])) {
            sendJsonResponse(['success' => false, 'message' => 'Receipt number range overlaps with existing book: ' . $book['name']], 400);
        }
    }
    
    // Check if any receipts would be outside the new range
    $receiptIncome = getReceiptIncomeData();
    foreach($receiptIncome as $income) {
        if($income['receipt_book_id'] === $bookId) {
            $receiptNum = intval($income['receipt_number']);
            if($receiptNum < $startNumber || $receiptNum > $endNumber) {
                sendJsonResponse(['success' => false, 'message' => 'Cannot update range: Receipt #' . $receiptNum . ' would be outside the new range'], 400);
            }
        }
    }
    
    // Prepare updated book data
    $bookData = [
        'name' => sanitizeInput($_POST['name']),
        'start_number' => $startNumber,
        'end_number' => $endNumber,
        'description' => sanitizeInput($_POST['description'] ?? '')
    ];
    
    // Update in database
    if(updateReceiptBook($bookId, $bookData)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt book updated successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to update receipt book'], 500);
    }
}

function deleteReceiptBookRecord() {
    $id = $_POST['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book ID is required'], 400);
    }
    
    // Check if book has any receipts
    $receiptIncome = getReceiptIncomeData();
    $hasReceipts = false;
    foreach($receiptIncome as $income) {
        if($income['receipt_book_id'] === $id) {
            $hasReceipts = true;
            break;
        }
    }
    
    if($hasReceipts) {
        sendJsonResponse(['success' => false, 'message' => 'Cannot delete receipt book: It contains receipt records'], 400);
    }
    
    if(deleteReceiptBook($id)) {
        sendJsonResponse(['success' => true, 'message' => 'Receipt book deleted successfully']);
    } else {
        sendJsonResponse(['success' => false, 'message' => 'Failed to delete receipt book'], 500);
    }
}

function getReceiptBookWithReceipts() {
    $id = $_GET['id'] ?? '';
    if(empty($id)) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book ID is required'], 400);
    }
    
    $book = getReceiptBookById($id);
    if(!$book) {
        sendJsonResponse(['success' => false, 'message' => 'Receipt book not found'], 404);
    }
    
    // Get receipts for this book
    $receiptIncome = getReceiptIncomeData();
    $bookReceipts = array_filter($receiptIncome, function($income) use ($id) {
        return $income['receipt_book_id'] === $id;
    });
    
    // Sort receipts by date descending
    usort($bookReceipts, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']);
    });
    
    sendJsonResponse([
        'success' => true, 
        'data' => [
            'book' => $book,
            'receipts' => array_values($bookReceipts)
        ]
    ]);
}
?>
