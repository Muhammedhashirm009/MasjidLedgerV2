<?php
// Configuration settings
define('BASE_PATH', __DIR__);
define('DATA_PATH', BASE_PATH . '/data');
define('UPLOADS_PATH', BASE_PATH . '/uploads');

// Data file paths
define('RECEIPT_INCOME_FILE', DATA_PATH . '/receipt_income.json');
define('NON_RECEIPT_INCOME_FILE', DATA_PATH . '/non_receipt_income.json');
define('EXPENSES_FILE', DATA_PATH . '/expenses.json');
define('RECEIPT_BOOKS_FILE', DATA_PATH . '/receipt_books.json');
define('CATEGORIES_FILE', DATA_PATH . '/categories.json');
define('OCCASIONS_FILE', DATA_PATH . '/occasions.json');
define('SETTINGS_FILE', DATA_PATH . '/settings.json');

// Default categories (kept for backward compatibility)
$defaultCategories = [
    'income' => [
        'Donations',
        'Zakat',
        'Sadaqah',
        'Rent',
        'Events',
        'Other'
    ],
    'expense' => [
        'Utilities',
        'Maintenance',
        'Staff Salaries',
        'Cleaning Supplies',
        'Events',
        'Administrative',
        'Other'
    ]
];

// Default occasions
$defaultOccasions = [
    [
        'id' => 'occasion_1',
        'name' => 'Monthly Operations',
        'description' => 'Regular monthly income and expenses',
        'categories' => [
            'income' => ['Donations', 'Zakat', 'Rent'],
            'expense' => ['Utilities', 'Staff Salaries', 'Maintenance']
        ],
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'id' => 'occasion_2',
        'name' => 'Special Events',
        'description' => 'Income and expenses for special occasions',
        'categories' => [
            'income' => ['Events', 'Sadaqah'],
            'expense' => ['Events', 'Cleaning Supplies']
        ],
        'created_at' => date('Y-m-d H:i:s')
    ],
    [
        'id' => 'occasion_3',
        'name' => 'Administrative',
        'description' => 'Administrative income and expenses',
        'categories' => [
            'income' => ['Other'],
            'expense' => ['Administrative', 'Other']
        ],
        'created_at' => date('Y-m-d H:i:s')
    ]
];

// Create necessary directories
if (!file_exists(DATA_PATH)) {
    mkdir(DATA_PATH, 0755, true);
}

if (!file_exists(UPLOADS_PATH)) {
    mkdir(UPLOADS_PATH, 0755, true);
}
?>
