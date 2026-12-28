<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';  // ← Add this line

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['job_id'])) {
    $job_id = intval($_POST['job_id']);
    $user_id = $_SESSION['user_id'];

    // Check if already applied
    $check = $conn->query("SELECT * FROM applications WHERE job_id=$job_id AND user_id=$user_id");
    if ($check && $check->num_rows > 0) {
        header("Location: ../frontend/index.php?error=Already applied");
        exit();
    }

    $cv_path = "";
    
    // Handle CV upload
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
        $cv_path = $upload_dir . time() . "_" . uniqid() . "." . $file_extension;
        move_uploaded_file($_FILES['cv']['tmp_name'], $cv_path);
    }

    // Insert application
    $sql = "INSERT INTO applications (job_id, user_id, cv_path, status) VALUES ($job_id, $user_id, '$cv_path', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        // =============================================
        // SEND EMAIL CONFIRMATION TO APPLICANT
        // =============================================
        
        // Get user and job details
        $user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
        $job = $conn->query("SELECT * FROM jobs WHERE job_id=$job_id")->fetch_assoc();
        
        $applicant_name = $user['name'];
        $applicant_email = $user['email'];
        $job_title = $job['title'];
        $job_department = $job['department'] ?? 'N/A';
        
        // Email Subject
        $subject = "Application Received - " . $job_title;
        
        // Email Body (HTML)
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
                    <h2>KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $applicant_name . ",</h3>
                    <p>Thank you for applying for the position of <strong>" . $job_title . "</strong> at KPLC.</p>
                    <div class='details'>
                        <p><strong>Position:</strong> " . $job_title . "</p>
                        <p><strong>Department:</strong> " . $job_department . "</p>
                        <p><strong>Status:</strong> Pending Review</p>
                        <p><strong>Application Date:</strong> " . date('F d, Y') . "</p>
                    </div>
                    <p>Your application has been received and is currently under review.</p>
                    <p>You can track the status of your application at any time by visiting your dashboard.</p>
                    <br>
                    <p><a href='http://localhost/recruitment_kplc/frontend/my_applications.php' style='background: #2a5f8f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View My Applications</a></p>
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
        
        // Send email
        $email_sent = sendEmail($applicant_email, $subject, $message);
        
        // =============================================
        // SEND NOTIFICATION TO HR (Optional)
        // =============================================
        // Get HR email
        $hr = $conn->query("SELECT email FROM users WHERE role='hr' LIMIT 1");
        if ($hr && $hr->num_rows > 0) {
            $hr_email = $hr->fetch_assoc()['email'];
            
            $hr_subject = "New Application Received - " . $job_title;
            $hr_message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                    .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: white; }
                    .details { background: #f0f7ff; padding: 15px; border-radius: 8px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>KPLC Recruitment - New Application</h2>
                    </div>
                    <div class='content'>
                        <h3>New Application Received</h3>
                        <div class='details'>
                            <p><strong>Applicant:</strong> " . $applicant_name . "</p>
                            <p><strong>Email:</strong> " . $applicant_email . "</p>
                            <p><strong>Position:</strong> " . $job_title . "</p>
                            <p><strong>Department:</strong> " . $job_department . "</p>
                            <p><strong>Application Date:</strong> " . date('F d, Y') . "</p>
                        </div>
                        <p><a href='http://localhost/recruitment_kplc/frontend/hr1.php' style='background: #2a5f8f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View Application</a></p>
                    </div>
                    <div class='footer'>
                        &copy; 2026 KPLC. All rights reserved.
                    </div>
                </div>
            </body>
            </html>
            ";
            
            sendEmail($hr_email, $hr_subject, $hr_message);
        }
        
        // Redirect to my applications
        header("Location: ../frontend/my_applications.php?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>