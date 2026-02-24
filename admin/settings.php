<?php
require_once 'admin-auth.php';
$pageTitle = 'Settings';

$message = '';
$error = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_settings'])) {
        // You can add more settings here
        $_SESSION['success'] = 'Settings updated successfully!';
        header('Location: settings.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Include your sidebar -->
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="admin-topbar">
                <h1 class="page-title">Settings</h1>
                <div class="admin-profile">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
                    </div>
                    <div class="profile-info">
                        <div class="profile-name"><?php echo htmlspecialchars($admin['username']); ?></div>
                        <div class="profile-role">Administrator</div>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
            
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            
            <div class="row">
                <!-- Security Settings -->
                <div class="col-md-6 mb-4">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-shield-alt"></i> Security Settings</h5>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST" action="">
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-clock me-2"></i>Session Timeout (minutes)
                                    </label>
                                    <input type="number" class="form-control" value="30" min="5" max="120">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-lock me-2"></i>Password Expiry (days)
                                    </label>
                                    <input type="number" class="form-control" value="90" min="30" max="365">
                                </div>
                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="2fa" checked>
                                    <label class="form-check-label" for="2fa">
                                        Enable Two-Factor Authentication
                                    </label>
                                </div>
                                <button type="submit" name="update_settings" class="admin-btn admin-btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Email Settings -->
                <div class="col-md-6 mb-4">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-envelope"></i> Email Settings</h5>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST" action="">
                                <div class="form-group mb-3">
                                    <label class="form-label">SMTP Host</label>
                                    <input type="text" class="form-control" value="smtp.gmail.com">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">SMTP Port</label>
                                    <input type="number" class="form-control" value="587">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">SMTP Username</label>
                                    <input type="email" class="form-control" value="admin@swadfoodsagro.in">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">SMTP Password</label>
                                    <input type="password" class="form-control" value="********">
                                </div>
                                <button type="submit" name="update_settings" class="admin-btn admin-btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Settings
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>