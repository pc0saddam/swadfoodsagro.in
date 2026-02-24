<?php
session_start();
require_once '../config.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

// Check for password reset success
if (isset($_GET['reset']) && $_GET['reset'] == 'success') {
    $success = 'Password reset successful! Please login with your new password.';
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;
    
    // Rate limiting - prevent brute force
    $ip = $_SERVER['REMOTE_ADDR'];
    $attempt_time = time();
    
    // Check if login_attempts table exists, if not create it
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'login_attempts'");
    if (mysqli_num_rows($table_check) == 0) {
        // Create login_attempts table
        $create_table = "CREATE TABLE IF NOT EXISTS login_attempts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ip VARCHAR(45) NOT NULL,
            attempt_time INT NOT NULL,
            INDEX idx_ip_time (ip, attempt_time)
        )";
        mysqli_query($conn, $create_table);
    }
    
    // Clean old attempts
    mysqli_query($conn, "DELETE FROM login_attempts WHERE attempt_time < " . (time() - 900)); // 15 minutes
    
    // Check attempts
    $attempt_check = mysqli_query($conn, "SELECT COUNT(*) as attempts FROM login_attempts WHERE ip = '$ip' AND attempt_time > " . (time() - 900));
    
    // FIXED: Check if query was successful before fetching
    if ($attempt_check && mysqli_num_rows($attempt_check) > 0) {
        $attempt_data = mysqli_fetch_assoc($attempt_check);
        
        if ($attempt_data['attempts'] >= 5) {
            $error = 'Too many failed attempts. Please try again after 15 minutes.';
        } else {
            if (empty($username) || empty($password)) {
                $error = 'Please enter username and password';
                // Log failed attempt
                mysqli_query($conn, "INSERT INTO login_attempts (ip, attempt_time) VALUES ('$ip', $attempt_time)");
            } else {
                // Check admin credentials
                $query = "SELECT id, username, password FROM admin WHERE username = ?";
                $stmt = mysqli_prepare($conn, $query);
                
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "s", $username);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    
                    if (mysqli_num_rows($result) == 1) {
                        $admin = mysqli_fetch_assoc($result);
                        
                        if (password_verify($password, $admin['password'])) {
                            // Check if password needs rehash
                            if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
                                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                                $update = "UPDATE admin SET password = ? WHERE id = ?";
                                $update_stmt = mysqli_prepare($conn, $update);
                                mysqli_stmt_bind_param($update_stmt, "si", $new_hash, $admin['id']);
                                mysqli_stmt_execute($update_stmt);
                            }
                            
                            // Set session
                            $_SESSION['admin_id'] = $admin['id'];
                            $_SESSION['admin_username'] = $admin['username'];
                            $_SESSION['login_time'] = time();
                            
                            // Remember me functionality
                            if ($remember) {
                                $token = bin2hex(random_bytes(32));
                                $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
                                
                                // Check if admin_tokens table exists
                                $token_table_check = mysqli_query($conn, "SHOW TABLES LIKE 'admin_tokens'");
                                if (mysqli_num_rows($token_table_check) == 0) {
                                    // Create admin_tokens table
                                    $create_token_table = "CREATE TABLE IF NOT EXISTS admin_tokens (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        admin_id INT NOT NULL,
                                        token VARCHAR(255) NOT NULL,
                                        expiry DATETIME NOT NULL,
                                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                        FOREIGN KEY (admin_id) REFERENCES admin(id) ON DELETE CASCADE,
                                        INDEX idx_token (token)
                                    )";
                                    mysqli_query($conn, $create_token_table);
                                }
                                
                                // Store token in database
                                $token_query = "INSERT INTO admin_tokens (admin_id, token, expiry) VALUES (?, ?, ?)";
                                $token_stmt = mysqli_prepare($conn, $token_query);
                                if ($token_stmt) {
                                    mysqli_stmt_bind_param($token_stmt, "iss", $admin['id'], $token, $expiry);
                                    mysqli_stmt_execute($token_stmt);
                                    
                                    // Set cookie
                                    setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true); // 30 days
                                }
                            }
                            
                            // Clear failed attempts
                            mysqli_query($conn, "DELETE FROM login_attempts WHERE ip = '$ip'");
                            
                            header('Location: dashboard.php');
                            exit();
                        } else {
                            $error = 'Invalid password';
                            // Log failed attempt
                            mysqli_query($conn, "INSERT INTO login_attempts (ip, attempt_time) VALUES ('$ip', $attempt_time)");
                        }
                    } else {
                        $error = 'Invalid username';
                        // Log failed attempt
                        mysqli_query($conn, "INSERT INTO login_attempts (ip, attempt_time) VALUES ('$ip', $attempt_time)");
                    }
                } else {
                    $error = 'Database error occurred';
                }
            }
        }
    } else {
        // If query failed, proceed without rate limiting
        if (empty($username) || empty($password)) {
            $error = 'Please enter username and password';
        } else {
            // Check admin credentials directly
            $query = "SELECT id, username, password FROM admin WHERE username = ?";
            $stmt = mysqli_prepare($conn, $query);
            
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "s", $username);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                
                if (mysqli_num_rows($result) == 1) {
                    $admin = mysqli_fetch_assoc($result);
                    
                    if (password_verify($password, $admin['password'])) {
                        $_SESSION['admin_id'] = $admin['id'];
                        $_SESSION['admin_username'] = $admin['username'];
                        $_SESSION['login_time'] = time();
                        
                        header('Location: dashboard.php');
                        exit();
                    } else {
                        $error = 'Invalid password';
                    }
                } else {
                    $error = 'Invalid username';
                }
            } else {
                $error = 'Database error occurred';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SWAD FOODS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #1E3A8A;
            --secondary-red: #C62828;
            --accent-green: #2E7D32;
        }

        body {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-green) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                rgba(255,255,255,0.03) 0px,
                rgba(255,255,255,0.03) 20px,
                transparent 20px,
                transparent 40px
            );
            animation: moveBg 20s linear infinite;
        }

        @keyframes moveBg {
            0% { transform: translate(-10%, -10%) rotate(0deg); }
            100% { transform: translate(-30%, -30%) rotate(10deg); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-green));
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 45px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .login-header h3 {
            color: var(--primary-blue);
            font-weight: bold;
            font-size: 1.8rem;
            margin-bottom: 5px;
        }

        .login-header p {
            color: #666;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .input-group:focus-within {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }

        .input-group-text {
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-green));
            color: white;
            border: none;
            padding: 12px 15px;
        }

        .form-control {
            padding: 12px 15px;
            border: 2px solid #eef2f7;
            border-left: none;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: none;
        }

        .toggle-password {
            background: white;
            border: 2px solid #eef2f7;
            border-left: none;
            cursor: pointer;
            padding: 12px 15px;
            color: #666;
            transition: all 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--primary-blue);
            background: #f8fafd;
        }

        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary-blue);
        }

        .remember-me label {
            color: #666;
            font-size: 0.95rem;
            cursor: pointer;
        }

        .forgot-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .forgot-link:hover {
            color: var(--accent-green);
            text-decoration: underline;
        }

        .forgot-link i {
            margin-right: 5px;
            font-size: 0.8rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--secondary-red), #b71c1c);
            border: none;
            padding: 14px;
            font-weight: 600;
            width: 100%;
            color: white;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            letter-spacing: 1px;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(198, 40, 40, 0.4);
        }

        .btn-login i {
            margin-right: 8px;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eef2f7;
        }

        .back-link a {
            color: #666;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .back-link a:hover {
            color: var(--primary-blue);
        }

        .back-link a i {
            margin-right: 5px;
            transition: transform 0.3s ease;
        }

        .back-link a:hover i {
            transform: translateX(-3px);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: none;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border-left: 4px solid #c62828;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #2e7d32;
        }

        .alert i {
            font-size: 1.2rem;
        }

        @media (max-width: 480px) {
            .login-card {
                margin: 20px;
                padding: 30px 20px;
            }

            .options-row {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .logo {
                width: 70px;
                height: 70px;
                font-size: 35px;
            }

            .login-header h3 {
                font-size: 1.5rem;
            }
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-login.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="logo">
                <i class="fas fa-leaf"></i>
            </div>
            <h3>Admin Login</h3>
            <p>SWAD FOODS AGRO PRODUCTS</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i>
                <span><?php echo $error; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $success; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" id="loginForm">
            <div class="mb-3">
                <label for="username" class="form-label">
                    <i class="fas fa-user me-2"></i>Username
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" 
                           class="form-control" 
                           id="username" 
                           name="username" 
                           placeholder="Enter your username"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           required 
                           autofocus
                           autocomplete="username">
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>Password
                </label>
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" 
                           class="form-control" 
                           id="password" 
                           name="password" 
                           placeholder="Enter your password"
                           required
                           autocomplete="current-password">
                    <button class="toggle-password" type="button" onclick="togglePassword()">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="options-row">
                <label class="remember-me">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Remember me</label>
                </label>
                <a href="forgot-password.php" class="forgot-link">
                    <i class="fas fa-key"></i> Forgot Password?
                </a>
            </div>
            
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Login to Dashboard
            </button>

            <div class="back-link">
                <a href="<?php echo BASE_URL; ?>">
                    <i class="fas fa-arrow-left"></i> Back to Website
                </a>
            </div>
        </form>

        <div class="text-center mt-3">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Default: admin / Admin@123
            </small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.innerHTML = '<i class="fas fa-circle-notch"></i> Logging in...';
        });

        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 5000);

        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.borderColor = '#1E3A8A';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.borderColor = '#eef2f7';
            });
        });

        let submitted = false;
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            if (submitted) {
                e.preventDefault();
                return;
            }
            submitted = true;
        });
    </script>
</body>
</html>