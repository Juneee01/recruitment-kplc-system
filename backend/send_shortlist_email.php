<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if (isset($_GET['email']) && isset($_GET['name']) && isset($_GET['job'])) {
    $email = $_GET['email'];
    $name = $_GET['name'];
    $job = $_GET['job'];
    
    $subject = "📧 KPLC - Your Application Status";
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
            .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: white; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>⚡ KPLC Recruitment</h2>
            </div>
            <div class='content'>
                <h3>Dear " . $name . ",</h3>
                <p>Your application for the position of <strong>" . $job . "</strong> has been reviewed.</p>
                <p>Please check your dashboard for updates.</p>
                <p>Best regards,<br>KPLC Recruitment Team</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    if (sendEmail($email, $subject, $message)) {
        header("Location: ../frontend/shortlist.php?success=Email sent to " . $name);
    } else {
        header("Location: ../frontend/shortlist.php?error=Failed to send email");
    }
} else {
    header("Location: ../frontend/shortlist.php");
}
exit();
?>