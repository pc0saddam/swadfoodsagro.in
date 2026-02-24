<?php
session_start();
require_once '../config.php';

$message = '';
$error = '';
$token = '';

// Get token from URL
if (isset($_GET['token']) && !empty($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    
    // Debug: Check what's in the database
    $debug_query = "SELECT id, username, reset_token, reset_expiry FROM admin WHERE reset_token IS NOT NULL";
    $debug_result = mysqli_query($conn, $debug_query);
    
    // Verify token
    $query = "SELECT id, username FROM admin 
              WHERE reset_token = ? AND reset_expiry > NOW()";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 0) {
        // Token invalid or expired - show debug info
        $error = 'Invalid or expired reset link';
        
        // Debug info (remove in production)
        if (mysqli_num_rows($debug_result) > 0) {
            $error .= '<br><br><strong>Debug Info:</strong>';
            while($row = mysqli_fetch_assoc($debug_result)) {
                $error .= '<br>Token in DB: ' . $row['reset_token'];
                $error .= '<br>Expires: ' . $row['reset_expiry'];
                $error .= '<br>Current time: ' . date('Y-m-d H:i:s');
            }
        }
    } else {
        $user = mysqli_fetch_assoc($result);
    }
} else {
    header('Location: forgot-password.php');
    exit();
}

// Handle password reset
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['reset'])) {
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $token = $_POST['token'];
    
    if (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password != $confirm) {
        $error = 'Passwords do not match';
    } else {
        // Verify token again
        $query = "SELECT id FROM admin 
                  WHERE reset_token = ? AND reset_expiry > NOW()";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $token);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            
            // Update password and clear token
            $update = "UPDATE admin SET 
                      password = ?, 
                      reset_token = NULL, 
                      reset_expiry = NULL 
                      WHERE id = ?";
            $stmt = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt, "si", $hashed, $row['id']);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success'] = 'Password reset successful!';
                header('Location: login.php?reset=success');
                exit();
            } else {
                $error = 'Failed to reset password';
            }
        } else {
            $error = 'Invalid or expired reset link';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1E3A8A 0%, #2E7D32 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .reset-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .logo {
            width: 80px;
            height: 80px;
            background: #1E3A8A;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }
        .btn-reset {
            background: #1E3A8A;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-reset:hover {
            background: #0f2b5e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 58, 138, 0.3);
            color: white;
        }
        .debug-info {
            background: #f8f9fa;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-top: 20px;
            font-size: 0.9rem;
            word-break: break-all;
        }
    </style>
</head>
<body>
    <div class="reset-card">
        <div class="logo">
            <i class="fas fa-lock"></i>
        </div>
        <h3 class="text-center mb-3">Reset Password</h3>
        <p class="text-center text-muted mb-4">Enter your new password</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!isset($user) && !$error): ?>
            <div class="alert alert-warning">
                <i class="fas fa-clock me-2"></i>
                Please generate a new reset link
            </div>
            <div class="text-center mt-3">
                <a href="forgot-password.php" class="btn btn-link">Request New Link</a>
            </div>
        <?php endif; ?>
        
        <?php if (isset($user) && !$error): ?>
        <form method="POST" action="" id="resetForm">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" id="password" 
                           class="form-control" required minlength="6">
                </div>
                <small class="text-muted">Minimum 6 characters</small>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                    <input type="password" name="confirm_password" id="confirm" 
                           class="form-control" required>
                </div>
            </div>
            
            <button type="submit" name="reset" class="btn-reset">
                <i class="fas fa-save me-2"></i>Reset Password
            </button>
        </form>
        <?php endif; ?>
        
        <hr class="my-4">
        <div class="text-center">
            <a href="login.php" class="text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i>Back to Login
            </a>
        </div>
        
        <!-- Quick Fix Section -->
        <div class="debug-info">
            <strong>🔧 Quick Fix:</strong>
            <ol class="mt-2 mb-0">
                <li>Run the manual-reset.php script</li>
                <li>Use the newly generated link</li>
                <li>Reset your password</li>
            </ol>
        </div>
    </div>

    <script>
    document.getElementById('resetForm')?.addEventListener('submit', function(e) {
        let password = document.getElementById('password').value;
        let confirm = document.getElementById('confirm').value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Passwords do not match!');
        }
    });
    </script>
</body>
</html>