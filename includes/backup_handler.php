<?php
/**
 * Backup and restore functionality
 */

function createBackup() {
    $backupDir = DATA_PATH . '/backup_' . time();
    $zipFile = $backupDir . '.zip';
    
    try {
        $zip = new ZipArchive();
        if ($zip->open($zipFile, ZipArchive::CREATE) !== TRUE) {
            return ['success' => false, 'message' => 'Cannot create backup file'];
        }
        
        // Add JSON data files
        $dataFiles = [
            'receipt_income.json' => RECEIPT_INCOME_FILE,
            'non_receipt_income.json' => NON_RECEIPT_INCOME_FILE,
            'expenses.json' => EXPENSES_FILE,
            'receipt_books.json' => RECEIPT_BOOKS_FILE,
            'categories.json' => CATEGORIES_FILE
        ];
        
        foreach ($dataFiles as $filename => $filepath) {
            if (file_exists($filepath)) {
                $zip->addFile($filepath, 'data/' . $filename);
            }
        }
        
        // Add upload files
        if (is_dir(UPLOADS_PATH)) {
            $uploadFiles = scandir(UPLOADS_PATH);
            foreach ($uploadFiles as $file) {
                if ($file !== '.' && $file !== '..' && $file !== '.htaccess') {
                    $filePath = UPLOADS_PATH . '/' . $file;
                    if (is_file($filePath)) {
                        $zip->addFile($filePath, 'uploads/' . $file);
                    }
                }
            }
        }
        
        // Add metadata
        $metadata = [
            'backup_date' => date('Y-m-d H:i:s'),
            'version' => '1.0',
            'description' => 'Masjid Financial Management System Backup'
        ];
        $zip->addFromString('backup_info.json', json_encode($metadata, JSON_PRETTY_PRINT));
        
        $zip->close();
        
        if (file_exists($zipFile)) {
            return ['success' => true, 'file' => $zipFile];
        } else {
            return ['success' => false, 'message' => 'Backup file was not created'];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()];
    }
}

function downloadBackup() {
    $result = createBackup();
    
    if (!$result['success']) {
        return $result;
    }
    
    $zipFile = $result['file'];
    $filename = 'masjid_backup_' . date('Y-m-d_H-i-s') . '.zip';
    
    if (file_exists($zipFile)) {
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($zipFile));
        
        readfile($zipFile);
        
        // Clean up temporary file
        unlink($zipFile);
        exit;
    } else {
        return ['success' => false, 'message' => 'Backup file not found'];
    }
}

function restoreBackup($uploadedFile) {
    if (!isset($uploadedFile) || $uploadedFile['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No backup file uploaded or upload error'];
    }
    
    if ($uploadedFile['type'] !== 'application/zip' && 
        pathinfo($uploadedFile['name'], PATHINFO_EXTENSION) !== 'zip') {
        return ['success' => false, 'message' => 'Invalid file type. Only ZIP files are allowed'];
    }
    
    $tempDir = DATA_PATH . '/restore_temp_' . time();
    
    try {
        $zip = new ZipArchive();
        if ($zip->open($uploadedFile['tmp_name']) !== TRUE) {
            return ['success' => false, 'message' => 'Cannot open backup file'];
        }
        
        // Create temporary directory
        if (!mkdir($tempDir, 0755, true)) {
            $zip->close();
            return ['success' => false, 'message' => 'Cannot create temporary directory'];
        }
        
        // Extract backup
        if (!$zip->extractTo($tempDir)) {
            $zip->close();
            return ['success' => false, 'message' => 'Cannot extract backup file'];
        }
        
        $zip->close();
        
        // Validate backup structure
        $requiredFiles = ['data/receipt_income.json', 'data/non_receipt_income.json', 
                         'data/expenses.json', 'data/receipt_books.json', 'data/categories.json'];
        
        foreach ($requiredFiles as $file) {
            if (!file_exists($tempDir . '/' . $file)) {
                return ['success' => false, 'message' => 'Invalid backup file structure'];
            }
        }
        
        // Create backup of current data before restore
        $currentBackup = createBackup();
        if (!$currentBackup['success']) {
            return ['success' => false, 'message' => 'Failed to backup current data before restore'];
        }
        
        // Restore data files
        $dataFiles = [
            'receipt_income.json' => RECEIPT_INCOME_FILE,
            'non_receipt_income.json' => NON_RECEIPT_INCOME_FILE,
            'expenses.json' => EXPENSES_FILE,
            'receipt_books.json' => RECEIPT_BOOKS_FILE,
            'categories.json' => CATEGORIES_FILE
        ];
        
        foreach ($dataFiles as $filename => $destination) {
            $source = $tempDir . '/data/' . $filename;
            if (file_exists($source)) {
                if (!copy($source, $destination)) {
                    return ['success' => false, 'message' => 'Failed to restore data file: ' . $filename];
                }
            }
        }
        
        // Clear current uploads and restore backup uploads
        $uploadFiles = scandir(UPLOADS_PATH);
        foreach ($uploadFiles as $file) {
            if ($file !== '.' && $file !== '..' && $file !== '.htaccess') {
                $filePath = UPLOADS_PATH . '/' . $file;
                if (is_file($filePath)) {
                    unlink($filePath);
                }
            }
        }
        
        // Restore upload files if they exist in backup
        $backupUploadsPath = $tempDir . '/uploads';
        if (is_dir($backupUploadsPath)) {
            $backupFiles = scandir($backupUploadsPath);
            foreach ($backupFiles as $file) {
                if ($file !== '.' && $file !== '..') {
                    $source = $backupUploadsPath . '/' . $file;
                    $destination = UPLOADS_PATH . '/' . $file;
                    if (is_file($source)) {
                        copy($source, $destination);
                    }
                }
            }
        }
        
        // Clean up temporary directory
        removeDirectory($tempDir);
        
        return ['success' => true, 'message' => 'Backup restored successfully'];
        
    } catch (Exception $e) {
        // Clean up on error
        if (is_dir($tempDir)) {
            removeDirectory($tempDir);
        }
        return ['success' => false, 'message' => 'Restore failed: ' . $e->getMessage()];
    }
}

function removeDirectory($dir) {
    if (!is_dir($dir)) {
        return;
    }
    
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $filePath = $dir . '/' . $file;
            if (is_dir($filePath)) {
                removeDirectory($filePath);
            } else {
                unlink($filePath);
            }
        }
    }
    rmdir($dir);
}
?>
