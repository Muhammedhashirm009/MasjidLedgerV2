<?php
require_once '../config.php';
require_once '../includes/functions.php';
require_once '../includes/data_handler.php';
require_once '../includes/backup_handler.php';

$action = $_POST['action'] ?? $_GET['action'] ?? 'download';

try {
    switch($action) {
        case 'download':
            downloadBackup();
            break;
            
        default:
            header('Content-Type: application/json');
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
} catch(Exception $e) {
    logError('Backup error: ' . $e->getMessage());
    header('Content-Type: application/json');
    sendJsonResponse(['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()], 500);
}
?>
