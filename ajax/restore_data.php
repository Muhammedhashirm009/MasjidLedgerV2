<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';
require_once '../includes/backup_handler.php';

header('Content-Type: application/json');

try {
    if(!isset($_FILES['backup_file'])) {
        sendJsonResponse(['success' => false, 'message' => 'No backup file uploaded'], 400);
    }
    
    $result = restoreBackup($_FILES['backup_file']);
    
    if($result['success']) {
        sendJsonResponse(['success' => true, 'message' => $result['message']]);
    } else {
        sendJsonResponse(['success' => false, 'message' => $result['message']], 400);
    }
    
} catch(Exception $e) {
    logError('Restore error: ' . $e->getMessage());
    sendJsonResponse(['success' => false, 'message' => 'Restore failed: ' . $e->getMessage()], 500);
}
?>
