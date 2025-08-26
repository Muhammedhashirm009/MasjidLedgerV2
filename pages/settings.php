<?php
// Handle form submission
if ($_POST && isset($_POST['app_name'])) {
    $settings = getSettings();
    $settings['app_name'] = trim($_POST['app_name']);
    saveSettings($settings);
    
    $success = "Settings updated successfully!";
}

$settings = getSettings();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-cog me-2"></i>Settings</h1>
                <p class="text-muted">Configure application settings</p>
            </div>
        </div>
    </div>

    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Application Settings
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="?page=settings">
                        <div class="mb-3">
                            <label for="app_name" class="form-label">
                                <i class="fas fa-building me-1"></i>Application Name
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="app_name" 
                                   name="app_name" 
                                   value="<?php echo htmlspecialchars($settings['app_name']); ?>" 
                                   required>
                            <div class="form-text">
                                This name will appear in the navigation bar, page titles, and reports.
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>About
                    </h5>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Configure your application settings here. Changes will be applied immediately across the entire system.
                    </p>
                    <hr>
                    <small class="text-muted">
                        <i class="fas fa-version me-1"></i>Version 1.0
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>