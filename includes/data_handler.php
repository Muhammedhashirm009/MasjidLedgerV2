<?php
/**
 * Data handling functions for JSON file operations
 */

function getReceiptIncomeData() {
    if (!file_exists(RECEIPT_INCOME_FILE)) {
        return [];
    }
    $data = file_get_contents(RECEIPT_INCOME_FILE);
    return json_decode($data, true) ?? [];
}

function saveReceiptIncomeData($data) {
    return file_put_contents(RECEIPT_INCOME_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function getNonReceiptIncomeData() {
    if (!file_exists(NON_RECEIPT_INCOME_FILE)) {
        return [];
    }
    $data = file_get_contents(NON_RECEIPT_INCOME_FILE);
    return json_decode($data, true) ?? [];
}

function saveNonReceiptIncomeData($data) {
    return file_put_contents(NON_RECEIPT_INCOME_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function getExpenseData() {
    if (!file_exists(EXPENSES_FILE)) {
        return [];
    }
    $data = file_get_contents(EXPENSES_FILE);
    return json_decode($data, true) ?? [];
}

function saveExpenseData($data) {
    return file_put_contents(EXPENSES_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function getReceiptBooksData() {
    if (!file_exists(RECEIPT_BOOKS_FILE)) {
        return [];
    }
    $data = file_get_contents(RECEIPT_BOOKS_FILE);
    return json_decode($data, true) ?? [];
}

function saveReceiptBooksData($data) {
    return file_put_contents(RECEIPT_BOOKS_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function getCategoriesData() {
    if (!file_exists(CATEGORIES_FILE)) {
        global $defaultCategories;
        return $defaultCategories;
    }
    $data = file_get_contents(CATEGORIES_FILE);
    return json_decode($data, true) ?? [];
}

function saveCategoriesData($data) {
    return file_put_contents(CATEGORIES_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function getOccasionsData() {
    if (!file_exists(OCCASIONS_FILE)) {
        global $defaultOccasions;
        return $defaultOccasions;
    }
    $data = file_get_contents(OCCASIONS_FILE);
    return json_decode($data, true) ?? [];
}

function saveOccasionsData($data) {
    return file_put_contents(OCCASIONS_FILE, json_encode($data, JSON_PRETTY_PRINT)) !== false;
}

function addOccasion($occasionData) {
    $data = getOccasionsData();
    $occasionData['id'] = generateId();
    $occasionData['created_at'] = date('Y-m-d H:i:s');
    $data[] = $occasionData;
    return saveOccasionsData($data);
}

function updateOccasion($occasionId, $occasionData) {
    $data = getOccasionsData();
    foreach ($data as &$occasion) {
        if ($occasion['id'] === $occasionId) {
            $occasionData['id'] = $occasionId;
            $occasionData['created_at'] = $occasion['created_at'];
            $occasionData['updated_at'] = date('Y-m-d H:i:s');
            $occasion = $occasionData;
            return saveOccasionsData($data);
        }
    }
    return false;
}

function deleteOccasion($occasionId) {
    $data = getOccasionsData();
    $data = array_filter($data, function($occasion) use ($occasionId) {
        return $occasion['id'] !== $occasionId;
    });
    return saveOccasionsData(array_values($data));
}

function getOccasionById($occasionId) {
    $data = getOccasionsData();
    foreach ($data as $occasion) {
        if ($occasion['id'] === $occasionId) {
            return $occasion;
        }
    }
    return null;
}

function addReceiptIncome($incomeData) {
    $data = getReceiptIncomeData();
    $incomeData['id'] = generateId();
    $incomeData['created_at'] = date('Y-m-d H:i:s');
    $data[] = $incomeData;
    return saveReceiptIncomeData($data);
}

function addNonReceiptIncome($incomeData) {
    $data = getNonReceiptIncomeData();
    $incomeData['id'] = generateId();
    $incomeData['created_at'] = date('Y-m-d H:i:s');
    $data[] = $incomeData;
    return saveNonReceiptIncomeData($data);
}

function addExpense($expenseData) {
    $data = getExpenseData();
    $expenseData['id'] = generateId();
    $expenseData['created_at'] = date('Y-m-d H:i:s');
    $data[] = $expenseData;
    return saveExpenseData($data);
}

function addReceiptBook($bookData) {
    $data = getReceiptBooksData();
    $bookData['id'] = generateId();
    $bookData['created_at'] = date('Y-m-d H:i:s');
    $data[] = $bookData;
    return saveReceiptBooksData($data);
}

function updateReceiptBook($bookId, $bookData) {
    $data = getReceiptBooksData();
    foreach ($data as &$book) {
        if ($book['id'] === $bookId) {
            $bookData['id'] = $bookId;
            $bookData['created_at'] = $book['created_at'];
            $bookData['updated_at'] = date('Y-m-d H:i:s');
            $book = $bookData;
            return saveReceiptBooksData($data);
        }
    }
    return false;
}

function deleteReceiptBook($bookId) {
    $data = getReceiptBooksData();
    $data = array_filter($data, function($book) use ($bookId) {
        return $book['id'] !== $bookId;
    });
    return saveReceiptBooksData(array_values($data));
}

function getReceiptBookById($bookId) {
    $data = getReceiptBooksData();
    foreach ($data as $book) {
        if ($book['id'] === $bookId) {
            return $book;
        }
    }
    return null;
}

function deleteReceiptIncome($incomeId) {
    $data = getReceiptIncomeData();
    $incomeToDelete = null;
    
    // Find the income record to get the receipt image
    foreach ($data as $income) {
        if ($income['id'] === $incomeId) {
            $incomeToDelete = $income;
            break;
        }
    }
    
    // Delete the receipt image if exists
    if ($incomeToDelete && !empty($incomeToDelete['receipt_image'])) {
        deleteReceiptImage($incomeToDelete['receipt_image']);
    }
    
    // Remove from data array
    $data = array_filter($data, function($income) use ($incomeId) {
        return $income['id'] !== $incomeId;
    });
    
    return saveReceiptIncomeData(array_values($data));
}

function deleteNonReceiptIncome($incomeId) {
    $data = getNonReceiptIncomeData();
    $data = array_filter($data, function($income) use ($incomeId) {
        return $income['id'] !== $incomeId;
    });
    return saveNonReceiptIncomeData(array_values($data));
}

function deleteExpense($expenseId) {
    $data = getExpenseData();
    $data = array_filter($data, function($expense) use ($expenseId) {
        return $expense['id'] !== $expenseId;
    });
    return saveExpenseData(array_values($data));
}

function updateReceiptIncomeRecord($incomeData) {
    $data = getReceiptIncomeData();
    foreach ($data as &$income) {
        if ($income['id'] === $incomeData['id']) {
            $incomeData['created_at'] = $income['created_at'];
            $incomeData['updated_at'] = date('Y-m-d H:i:s');
            $income = $incomeData;
            return saveReceiptIncomeData($data);
        }
    }
    return false;
}

function updateNonReceiptIncomeRecord($incomeData) {
    $data = getNonReceiptIncomeData();
    foreach ($data as &$income) {
        if ($income['id'] === $incomeData['id']) {
            $incomeData['created_at'] = $income['created_at'];
            $incomeData['updated_at'] = date('Y-m-d H:i:s');
            $income = $incomeData;
            return saveNonReceiptIncomeData($data);
        }
    }
    return false;
}
?>
