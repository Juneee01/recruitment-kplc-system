<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $interview_id = intval($_POST['interview_id']);
    $status = $_POST['status'];
    
    // Get interview details
    $interview = $conn->query("
        SELECT i.*, u.name, u.email, j.title 
        FROM interview_schedules i
        JOIN applications a ON i.application_id = a.application_id
        JOIN users u ON a.user_id = u.user_id
        JOIN jobs j ON a.job_id = j.job_id
        WHERE i.id=$interview_id
    ")->fetch_assoc();
    
    if ($interview) {
        // Update interview status
        $conn->query("UPDATE interview_schedules SET status='$status' WHERE id=$interview_id");
        
        // If completed, update application status
        if ($status == 'Completed') {
            $conn->query("UPDATE applications SET status='Accepted' WHERE application_id=" . $interview['application_id']);
        }
        
        // Send email to candidate
        $subject = "Interview Status Update - " . $interview['title'];
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: white; }
                .status-Confirmed { color: #28a745; }
                .status-Completed { color: #17a2b8; }
                .status-Cancelled { color: #dc3545; }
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
                    <p>Your interview status has been updated.</p>
                    <p><strong>Position:</strong> " . $interview['title'] . "</p>
                    <p><strong>New Status:</strong> <span class='status-" . $status . "'>" . $status . "</span></p>
                    <p>Please check your dashboard for more details.</p>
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
        
        header("Location: ../frontend/schedule_interview.php?success=Interview status updated");
    } else {
        header("Location: ../frontend/schedule_interview.php?error=Interview not found");
    }
    exit();
}
?>