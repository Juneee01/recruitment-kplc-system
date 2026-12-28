<?php
include 'mailer_config.php';

if (sendMail("juinouko27@gmail.com", "Test Email", "This is a test email from PHPMailer.")) {
    echo "Email sent successfully!";
} else {
    echo "Email failed to send.";
}
?>
