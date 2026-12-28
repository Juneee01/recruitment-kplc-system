<?php
include 'mailer_config.php';

$to = 'juinouko27@gmail.com';  // Your email address
$subject = '📧 Test Email from KPLC';
$message = '
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
        .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: white; }
        .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>⚡ KPLC Recruitment</h2>
        </div>
        <div class="content">
            <h3>Test Email</h3>
            <p>Your email configuration is working correctly!</p>
            <p>This email was sent using PHPMailer with Gmail SMTP.</p>
        </div>
        <div class="footer">
            &copy; 2026 KPLC. All rights reserved.
        </div>
    </div>
</body>
</html>
';

if (sendEmail($to, $subject, $message)) {
    echo "✅ Email sent successfully! Check your inbox.";
} else {
    echo "❌ Email failed to send. Error logged for debugging.";
}
?>