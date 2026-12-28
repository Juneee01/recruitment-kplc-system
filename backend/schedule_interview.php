<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $application_id = intval($_POST['application_id']);
    $interview_date = $_POST['interview_date'];
    $interview_time = $_POST['interview_time'];
    $interview_type = $_POST['interview_type'] ?? 'In-person';
    $interview_location = $conn->real_escape_string($_POST['interview_location']);
    $notes = $conn->real_escape_string($_POST['notes'] ?? '');
    
    // Check if already scheduled
    $check = $conn->query("SELECT * FROM interview_schedules WHERE application_id=$application_id");
    if ($check && $check->num_rows > 0) {
        header("Location: ../frontend/schedule_interview.php?error=Interview already scheduled for this candidate");
        exit();
    }
    
    // Insert interview schedule
    $sql = "INSERT INTO interview_schedules 
            (application_id, interview_date, interview_time, interview_type, interview_location, notes, status) 
            VALUES ($application_id, '$interview_date', '$interview_time', '$interview_type', '$interview_location', '$notes', 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        $interview_id = $conn->insert_id;
        
        // Get candidate details
        $candidate = $conn->query("
            SELECT a.*, u.name, u.email, u.phone, j.title 
            FROM applications a
            JOIN users u ON a.user_id = u.user_id
            JOIN jobs j ON a.job_id = j.job_id
            WHERE a.application_id=$application_id
        ")->fetch_assoc();
        
        // Update application status
        $conn->query("UPDATE applications SET status='Interview' WHERE application_id=$application_id");
        
        // Send email to candidate
        $subject = "📅 Interview Scheduled - " . $candidate['title'];
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: white; }
                .details { background: #f0f7ff; padding: 15px; border-radius: 8px; }
                .btn { background: #2a5f8f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; }
                .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>⚡ KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $candidate['name'] . ",</h3>
                    <p>We are pleased to invite you for an interview for the position of <strong>" . $candidate['title'] . "</strong>.</p>
                    <div class='details'>
                        <p><strong>📅 Date:</strong> " . date('l, F d, Y', strtotime($interview_date)) . "</p>
                        <p><strong>🕐 Time:</strong> " . $interview_time . "</p>
                        <p><strong>📍 Location:</strong> " . $interview_location . "</p>
                        <p><strong>📝 Notes:</strong> " . ($notes ?: 'Please bring your identification documents.') . "</p>
                    </div>
                    <p>Please confirm your availability by replying to this email or contacting our HR team.</p>
                    <p style='text-align: center;'>
                        <a href='http://localhost/recruitment_kplc/frontend/my_applications.php' class='btn'>View My Applications</a>
                    </p>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
                <div class='footer'>
                    &copy; 2026 KPLC. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ";
        
        sendEmail($candidate['email'], $subject, $message);
        
        header("Location: ../frontend/schedule_interview.php?success=Interview scheduled and email sent!");
    } else {
        header("Location: ../frontend/schedule_interview.php?error=" . urlencode($conn->error));
    }
    exit();
}
?>