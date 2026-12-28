<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if (isset($_GET['id'])) {
    $interview_id = intval($_GET['id']);
    
    $interview = $conn->query("
        SELECT i.*, u.name, u.email, j.title 
        FROM interview_schedules i
        JOIN applications a ON i.application_id = a.application_id
        JOIN users u ON a.user_id = u.user_id
        JOIN jobs j ON a.job_id = j.job_id
        WHERE i.id=$interview_id
    ")->fetch_assoc();
    
    if ($interview) {
        $subject = "🔔 Interview Reminder - " . $interview['title'];
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: white; }
                .details { background: #f0f7ff; padding: 15px; border-radius: 8px; }
                .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>⚡ KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $interview['name'] . ",</h3>
                    <p>This is a reminder for your upcoming interview.</p>
                    <div class='details'>
                        <p><strong>📅 Date:</strong> " . date('l, F d, Y', strtotime($interview['interview_date'])) . "</p>
                        <p><strong>🕐 Time:</strong> " . $interview['interview_time'] . "</p>
                        <p><strong>📍 Location:</strong> " . $interview['interview_location'] . "</p>
                    </div>
                    <p>Please be on time and bring all required documents.</p>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
                <div class='footer'>
                    &copy; 2026 KPLC. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ";
        
        sendEmail($interview['email'], $subject, $message);
        
        header("Location: ../frontend/schedule_interview.php?success=Reminder sent to candidate");
    } else {
        header("Location: ../frontend/schedule_interview.php?error=Interview not found");
    }
    exit();
}
?>