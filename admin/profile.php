<?php
require_once 'admin-auth.php';
$pageTitle = 'My Profile';

$message = '';
$error = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    // Verify current password
    $query = "SELECT password FROM admin WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $_SESSION['admin_id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin_data = mysqli_fetch_assoc($result);
    
    if (!password_verify($current, $admin_data['password'])) {
        $error = 'Current password is incorrect';
    } elseif (strlen($new) < 6) {
        $error = 'New password must be at least 6 characters';
    } elseif ($new != $confirm) {
        $error = 'New passwords do not match';
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $update = "UPDATE admin SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, "si", $hashed, $_SESSION['admin_id']);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Password changed successfully!';
            header('Location: profile.php');
            exit();
        } else {
            $error = 'Failed to change password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #1E3A8A, #2E7D32);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .profile-avatar-large {
            width: 100px;
            height: 100px;
            background: white;
            color: #1E3A8A;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            margin: 0 auto 20px;
            border: 4px solid rgba(255,255,255,0.3);
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Include your sidebar -->
        <?php include 'includes/admin-sidebar.php'; ?>
        
        <main class="admin-main">
            <div class="admin-topbar">
                <h1 class="page-title">My Profile</h1>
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
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <!-- Profile Header -->
            <div class="profile-header text-center">
                <div class="profile-avatar-large">
                    <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
                </div>
                <h2><?php echo htmlspecialchars($admin['username']); ?></h2>
                <p class="mb-0">Administrator Account</p>
            </div>
            
            <div class="row">
                <!-- Account Info -->
                <div class="col-md-6 mb-4">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-info-circle"></i> Account Information</h5>
                        </div>
                        <div class="admin-card-body">
                            <table class="table">
                                <tr>
                                    <th>Username:</th>
                                    <td><?php echo htmlspecialchars($admin['username']); ?></td>
                                </tr>
                                <tr>
                                    <th>Account Type:</th>
                                    <td><span class="badge bg-success">Administrator</span></td>
                                </tr>
                                <tr>
                                    <th>Last Login:</th>
                                    <td><?php echo date('d M Y H:i:s'); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Change Password -->
                <div class="col-md-6 mb-4">
                    <div class="admin-card">
                        <div class="admin-card-header">
                            <h5><i class="fas fa-key"></i> Change Password</h5>
                        </div>
                        <div class="admin-card-body">
                            <form method="POST" action="">
                                <div class="form-group mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" required minlength="6">
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <button type="submit" name="change_password" class="admin-btn admin-btn-primary">
                                    <i class="fas fa-save me-2"></i>Change Password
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