<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Debug: Log the token
    error_log("Reset token received: " . $token);
    
    if (empty($token)) {
        header("Location: ../frontend/reset_password_form.html?error=Invalid reset token - Token is empty");
        exit();
    }
    
    if (empty($new_password) || strlen($new_password) < 6) {
        header("Location: ../frontend/reset_password_form.html?error=Password must be at least 6 characters");
        exit();
    }
    
    if ($new_password !== $confirm_password) {
        header("Location: ../frontend/reset_password_form.html?error=Passwords do not match");
        exit();
    }
    
    // First check if token exists in database (even if expired)
    $check_token = $conn->query("SELECT * FROM users WHERE reset_token='$token'");
    
    if ($check_token && $check_token->num_rows > 0) {
        $user = $check_token->fetch_assoc();
        
        // Check if token is expired
        $now = date('Y-m-d H:i:s');
        $expiry = $user['reset_expiry'];
        
        if ($expiry < $now) {
            // Token expired - clear it and show error
            $conn->query("UPDATE users SET reset_token=NULL, reset_expiry=NULL WHERE user_id=" . $user['user_id']);
            header("Location: ../frontend/reset_password_form.html?error=Reset link has expired. Please request a new one.");
            exit();
        }
        
        // Token is valid - update password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$hashed_password', reset_token=NULL, reset_expiry=NULL WHERE user_id=" . $user['user_id']);
        
        // Show success
        echo "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Password Reset - KPLC</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        </head>
        <body class='bg-light'>
            <div class='container'>
                <div class='row justify-content-center mt-5'>
                    <div class='col-md-5'>
                        <div class='card shadow'>
                            <div class='card-body p-4 text-center'>
                                <div style='font-size: 60px; color: #28a745;'>✅</div>
                                <h2 style='color: #28a745;'>Password Reset Successful!</h2>
                                <p>Your password has been changed successfully.</p>
                                <p>You can now login with your new password.</p>
                                <a href='login1.html' class='btn btn-primary btn-lg'>Go to Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        exit();
    } else {
        // No token found
        header("Location: ../frontend/reset_password_form.html?error=Invalid reset token - Token not found in database");
        exit();
    }
} else {
    header("Location: ../frontend/forgot_password.html");
    exit();
}
?>