<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $opportunity_id = intval($_POST['opportunity_id']);
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $institution = $conn->real_escape_string($_POST['institution']);
    $course = $conn->real_escape_string($_POST['course']);
    $year_of_study = $conn->real_escape_string($_POST['year_of_study']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $department_preference = $conn->real_escape_string($_POST['department_preference'] ?? '');
    $cover_letter = $conn->real_escape_string($_POST['cover_letter'] ?? '');
    
    // Check if already applied
    $check = $conn->query("SELECT * FROM attachment_applications WHERE user_id=$user_id AND status != 'Rejected'");
    if ($check && $check->num_rows > 0) {
        header("Location: ../frontend/my_attachments.php?error=You have already applied for an attachment");
        exit();
    }
    
    // Handle CV upload
    $cv_path = "";
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
        $upload_dir = "uploads/attachments/";
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $file_extension = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
        $cv_path = $upload_dir . time() . "_" . uniqid() . "." . $file_extension;
        move_uploaded_file($_FILES['cv']['tmp_name'], $cv_path);
    }
    
    // Insert application
    $sql = "INSERT INTO attachment_applications 
            (user_id, full_name, email, phone, institution, course, year_of_study, 
             start_date, end_date, department_preference, cover_letter, cv_path, status) 
            VALUES 
            ($user_id, '$full_name', '$email', '$phone', '$institution', '$course', '$year_of_study', 
             '$start_date', '$end_date', '$department_preference', '$cover_letter', '$cv_path', 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        // Send confirmation email
        $subject = "🎓 Attachment Application Received - KPLC";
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
                    <h3>Dear " . $full_name . ",</h3>
                    <p>Thank you for applying for the Industrial Attachment at Kenya Power and Lighting Company.</p>
                    <div class='details'>
                        <p><strong>Institution:</strong> " . $institution . "</p>
                        <p><strong>Course:</strong> " . $course . "</p>
                        <p><strong>Year of Study:</strong> " . $year_of_study . "</p>
                        <p><strong>Duration:</strong> " . date('M d, Y', strtotime($start_date)) . " - " . date('M d, Y', strtotime($end_date)) . "</p>
                        <p><strong>Status:</strong> Pending Review</p>
                    </div>
                    <p>We will review your application and contact you if shortlisted.</p>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
                <div class='footer'>
                    &copy; 2026 KPLC. All rights reserved.
                </div>
            </div>
        </body>
        </html>
        ";
        
        sendEmail($email, $subject, $message);
        
        header("Location: ../frontend/my_attachments.php?success=Attachment application submitted successfully!");
        exit();
    } else {
        header("Location: ../frontend/apply_attachment.php?error=" . urlencode($conn->error));
        exit();
    }
} else {
    header("Location: ../frontend/apply_attachment.php");
    exit();
}
?>