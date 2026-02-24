<?php
require_once '../config.php';

// Generate new token
$token = bin2hex(random_bytes(32));
$expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

// Update admin (ID 1 is usually the first admin)
$admin_id = 1; // Change this if your admin has different ID
$query = "UPDATE admin SET reset_token = ?, reset_expiry = ? WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ssi", $token, $expiry, $admin_id);

if (mysqli_stmt_execute($stmt)) {
    $reset_link = "http://localhost/swad-foods/admin/reset-password.php?token=" . $token;
    echo "<h3>✅ New Reset Link Generated</h3>";
    echo "<p><strong>Token:</strong> " . $token . "</p>";
    echo "<p><strong>Expires:</strong> " . $expiry . "</p>";
    echo "<p><strong>Reset Link:</strong> <a href='$reset_link'>$reset_link</a></p>";
    echo "<p><a href='$reset_link' class='btn btn-primary'>Click Here to Reset Password</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>