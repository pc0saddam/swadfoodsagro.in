<?php
require_once '../config.php';

$new_password = 'Admin@123';
$hashed = password_hash($new_password, PASSWORD_DEFAULT);

// Clear any existing tokens and set new password
$query = "UPDATE admin SET 
          password = ?, 
          reset_token = NULL, 
          reset_expiry = NULL 
          WHERE id = 1";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $hashed);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>✅ Password Reset Successful!</h2>";
    echo "<p>New Password: <strong>Admin@123</strong></p>";
    echo "<p><a href='login.php'>Go to Login Page</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>