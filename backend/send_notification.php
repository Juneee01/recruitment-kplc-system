<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $app_id = intval($_POST['application_id']);
    $status = $_POST['status'];
    $notes = $_POST['notes'] ?? '';
    
    // Get application details
    $sql = "SELECT a.*, u.name, u.email, j.title 
            FROM applications a
            JOIN users u ON a.user_id = u.user_id
            JOIN jobs j ON a.job_id = j.job_id
            WHERE a.application_id = $app_id";
    $result = $conn->query($sql);
    $app = $result->fetch_assoc();
    
    // Update status
    $conn->query("UPDATE applications SET status='$status' WHERE application_id=$app_id");
    
    // Send email
    $subject = "Application Status Update - " . $app['title'];
    $message = "
        <html>
        <head><style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: #f9f9f9; }
            .status { font-size: 24px; font-weight: bold; padding: 10px; text-align: center; }
        </style></head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $app['name'] . ",</h3>
                    <p>Your application for the position of <strong>" . $app['title'] . "</strong> has been updated.</p>
                    <div class='status' style='color: " . ($status=='Accepted'?'green':($status=='Rejected'?'red':'orange')) . ";'>
                        Status: " . $status . "
                    </div>
                    " . ($notes ? "<p><strong>Notes:</strong> " . $notes . "</p>" : "") . "
                    <p>Please check your dashboard for more details.</p>
                    <br>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
            </div>
        </body>
        </html>
    ";
    
    if (sendEmail($app['email'], $subject, $message)) {
        echo json_encode(['success' => true, 'message' => 'Status updated and email sent']);
    } else {
        echo json_encode(['success' => true, 'message' => 'Status updated but email failed']);
    }
}
?>