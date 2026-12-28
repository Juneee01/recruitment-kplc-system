<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'])) {
    $app_id = intval($_POST['app_id']);
    
    // Get candidate details
    $candidate = $conn->query("
        SELECT a.*, u.name, u.email, u.phone, j.title, j.department 
        FROM applications a
        JOIN users u ON a.user_id = u.user_id
        JOIN jobs j ON a.job_id = j.job_id
        WHERE a.application_id=$app_id
    ")->fetch_assoc();
    
    if ($candidate) {
        // Update status
        $conn->query("UPDATE applications SET status='Shortlisted' WHERE application_id=$app_id");
        
        // Send email
        $subject = "⭐ Shortlisted - " . $candidate['title'];
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { padding: 25px; background: white; border-radius: 0 0 8px 8px; }
                .highlight { background: #f0f7ff; padding: 15px; border-radius: 8px; border-left: 4px solid #2a5f8f; }
                .btn { background: #2a5f8f; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
                .footer { text-align: center; padding: 15px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>⚡ KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $candidate['name'] . ",</h3>
                    <p>Congratulations! You have been <strong>shortlisted</strong> for the position of <strong>" . $candidate['title'] . "</strong>.</p>
                    <div class='highlight'>
                        <p><strong>Position:</strong> " . $candidate['title'] . "</p>
                        <p><strong>Department:</strong> " . ($candidate['department'] ?? 'N/A') . "</p>
                        <p><strong>Status:</strong> Shortlisted</p>
                    </div>
                    <p>HR will contact you shortly for interview scheduling.</p>
                    <p style='text-align: center;'>
                        <a href='http://localhost/recruitment_kplc/frontend/my_applications.php' class='btn'>View Status</a>
                    </p>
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
        
        if (sendEmail($candidate['email'], $subject, $message)) {
            $email_status = "Email sent";
        } else {
            $email_status = "Email failed (check configuration)";
        }
        
        header("Location: ../frontend/shortlist.php?success=Candidate shortlisted! " . $email_status);
    } else {
        header("Location: ../frontend/shortlist.php?error=Candidate not found");
    }
    exit();
}
?>