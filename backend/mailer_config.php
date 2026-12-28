<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// Include PHPMailer files
require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);
    
    try {
        // =============================================
        // SMTP Configuration (Gmail)
        // =============================================
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'juinouko27@gmail.com';   // ← YOUR GMAIL
        $mail->Password   = 'oqyw hptb uqtk pmzf';      // ← YOUR APP PASSWORD
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // =============================================
        // Recipients
        // =============================================
        $mail->setFrom('juinouko27@gmail.com', 'KPLC Recruitment');
        $mail->addAddress($to);
        
        // =============================================
        // Content
        // =============================================
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log error for debugging
        error_log("Email Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>