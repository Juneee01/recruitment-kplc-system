<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_connect.php';
include 'mailer_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    
    if (empty($email)) {
        header("Location: ../frontend/forgot_password.html?error=Please enter your email or phone");
        exit();
    }
    
    // Check if user exists by email or phone
    $result = $conn->query("SELECT * FROM users WHERE email='$email' OR phone='$email'");
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_email = $user['email'];
        
        // Generate reset token
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        
        // Check if columns exist
        $check = $conn->query("SHOW COLUMNS FROM users LIKE 'reset_token'");
        if ($check && $check->num_rows == 0) {
            $conn->query("ALTER TABLE users ADD COLUMN reset_token VARCHAR(64) NULL");
            $conn->query("ALTER TABLE users ADD COLUMN reset_expiry DATETIME NULL");
        }
        
        $conn->query("UPDATE users SET reset_token='$token', reset_expiry='$expiry' WHERE email='$user_email'");
        
        $reset_link = "http://localhost/recruitment_kplc/frontend/reset_password_form.html?token=" . $token;
        
        // Send email
        $subject = "🔑 Password Reset Request - KPLC";
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 550px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                .content { padding: 25px; background: white; }
                .btn { background: #2a5f8f; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
                .warning { background: #fff3cd; padding: 10px; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>🔑 KPLC Password Reset</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $user['name'] . ",</h3>
                    <p>We received a request to reset your password.</p>
                    <p style='text-align: center;'>
                        <a href='" . $reset_link . "' class='btn'>Reset Password</a>
                    </p>
                    <p>This link will expire in 1 hour.</p>
                    <p>If you did not request this, please ignore this email.</p>
                    <br>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
                <div class='footer'>
                    &copy; 2026 KPLC. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ";
        
        if (sendEmail($user_email, $subject, $message)) {
            header("Location: ../frontend/forgot_password.html?success=Password reset link sent to your email");
        } else {
            // Show link directly
            echo "
            <html>
            <head><title>Reset Link - KPLC</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
            </head>
            <body class='bg-light'>
                <div class='container'>
                    <div class='row justify-content-center mt-5'>
                        <div class='col-md-6'>
                            <div class='card shadow'>
                                <div class='card-body p-4'>
                                    <h2 class='text-center'>🔑 Reset Link</h2>
                                    <p class='text-center text-muted'>Click the link below to reset your password:</p>
                                    <div class='alert alert-info'>
                                        <a href='$reset_link' target='_blank'>$reset_link</a>
                                    </div>
                                    <p class='text-center'>
                                        <a href='$reset_link' class='btn btn-primary'>Reset Password</a>
                                    </p>
                                    <p class='text-muted small'>This link will expire in 1 hour.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </body>
            </html>
            ";
        }
        exit();
    } else {
        header("Location: ../frontend/forgot_password.html?error=No account found with this email or phone");
        exit();
    }
} else {
    header("Location: ../frontend/forgot_password.html");
    exit();
}
?>