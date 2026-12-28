<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $app_id = intval($_POST['application_id']);
    $start_date = $_POST['start_date'];
    $salary = $_POST['salary'];
    $position = $_POST['position'];
    $offer_notes = $_POST['offer_notes'] ?? '';
    $send_email = isset($_POST['send_email']) ? 1 : 0;
    
    // Get candidate details
    $candidate = $conn->query("
        SELECT a.*, u.name, u.email, u.phone, j.title, j.department 
        FROM applications a
        JOIN users u ON a.user_id = u.user_id
        JOIN jobs j ON a.job_id = j.job_id
        WHERE a.application_id=$app_id
    ")->fetch_assoc();
    
    if (!$candidate) {
        header("Location: ../frontend/hr1.php?error=Candidate not found");
        exit();
    }
    
    // Generate offer number
    $offer_number = "KPLC/OF/" . date('Y') . "/" . str_pad($app_id, 4, '0', STR_PAD_LEFT);
    
    // Save offer to database
    $sql = "INSERT INTO offers (application_id, offer_number, offer_date, start_date, salary, position, notes, status) 
            VALUES ($app_id, '$offer_number', NOW(), '$start_date', '$salary', '$position', '$offer_notes', 'Pending')";
    
    if ($conn->query($sql) === TRUE) {
        $offer_id = $conn->insert_id;
        
        // Update application status
        $conn->query("UPDATE applications SET status='Accepted' WHERE application_id=$app_id");
        
        // Generate offer letter HTML
        $offer_html = generateOfferLetter($candidate, $offer_number, $start_date, $salary, $position, $offer_notes);
        
        // Save offer HTML to file (optional)
        $offer_dir = "offers/";
        if (!is_dir($offer_dir)) mkdir($offer_dir, 0777, true);
        $offer_file = $offer_dir . "offer_" . $offer_id . ".html";
        file_put_contents($offer_file, $offer_html);
        
        // Send email if checked
        if ($send_email) {
            $subject = "📄 Job Offer - " . $candidate['title'];
            $email_message = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                    .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background: white; }
                    .btn { background: #2a5f8f; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block; }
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
                        <p>We are pleased to offer you the position of <strong>" . $position . "</strong> at Kenya Power and Lighting Company.</p>
                        <p><strong>Offer Details:</strong></p>
                        <ul>
                            <li><strong>Offer Number:</strong> " . $offer_number . "</li>
                            <li><strong>Start Date:</strong> " . date('F d, Y', strtotime($start_date)) . "</li>
                            <li><strong>Salary:</strong> KSh " . number_format($salary) . " per month</li>
                        </ul>
                        <p>Please review the full offer letter attached.</p>
                        <p style='text-align: center;'>
                            <a href='http://localhost/recruitment_kplc/backend/offers/offer_" . $offer_id . ".html' class='btn'>View Offer Letter</a>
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
            
            sendEmail($candidate['email'], $subject, $email_message);
        }
        
        header("Location: ../frontend/hr1.php?success=Offer letter generated successfully!");
    } else {
        header("Location: ../frontend/hr1.php?error=" . urlencode($conn->error));
    }
    exit();
}

// =============================================
// Function to Generate Offer Letter HTML
// =============================================
function generateOfferLetter($candidate, $offer_number, $start_date, $salary, $position, $notes) {
    $date = date('F d, Y');
    
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Offer Letter - KPLC</title>
        <style>
            body { font-family: 'Times New Roman', serif; padding: 40px; max-width: 800px; margin: 0 auto; }
            .header { text-align: center; border-bottom: 2px solid #2a5f8f; padding-bottom: 20px; }
            .header h1 { color: #2a5f8f; font-size: 28px; }
            .header .subtitle { color: #666; font-size: 14px; }
            .content { padding: 30px 0; }
            .content h2 { color: #1a3a5c; }
            .offer-details { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
            .offer-details table { width: 100%; border-collapse: collapse; }
            .offer-details td { padding: 8px; border-bottom: 1px solid #e9ecef; }
            .offer-details .label { font-weight: bold; width: 40%; }
            .signature { margin-top: 40px; }
            .footer { text-align: center; padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 12px; color: #666; }
            .btn { background: #2a5f8f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
            @media print { .no-print { display: none; } }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>⚡ KENYA POWER AND LIGHTING COMPANY</h1>
            <p class='subtitle'>OFFICIAL OFFER LETTER</p>
        </div>
        
        <div class='content'>
            <p><strong>Offer Number:</strong> " . $offer_number . "</p>
            <p><strong>Date:</strong> " . $date . "</p>
            <br>
            
            <h2>Dear " . $candidate['name'] . ",</h2>
            
            <p>We are delighted to offer you the position of <strong>" . $position . "</strong> at Kenya Power and Lighting Company (KPLC). We were impressed by your qualifications and experience, and we believe you will be a valuable addition to our team.</p>
            
            <div class='offer-details'>
                <h3>Offer Details</h3>
                <table>
                    <tr><td class='label'>Position</td><td>" . $position . "</td></tr>
                    <tr><td class='label'>Department</td><td>" . ($candidate['department'] ?? 'N/A') . "</td></tr>
                    <tr><td class='label'>Start Date</td><td>" . date('F d, Y', strtotime($start_date)) . "</td></tr>
                    <tr><td class='label'>Salary</td><td>KSh " . number_format($salary) . " per month</td></tr>
                    <tr><td class='label'>Offer Number</td><td>" . $offer_number . "</td></tr>
                    " . ($notes ? "<tr><td class='label'>Notes</td><td>" . nl2br($notes) . "</td></tr>" : "") . "
                </table>
            </div>
            
            <p><strong>To accept this offer:</strong></p>
            <ol>
                <li>Review the terms and conditions</li>
                <li>Reply to this email confirming your acceptance</li>
                <li>Complete the onboarding process</li>
            </ol>
            
            <div class='signature'>
                <p>We look forward to welcoming you to the KPLC team!</p>
                <br><br>
                <p><strong>_______________________</strong></p>
                <p>HR Manager<br>Kenya Power and Lighting Company</p>
            </div>
            
            <div class='no-print' style='text-align: center; margin-top: 30px;'>
                <button onclick='window.print()' class='btn' style='background: #2a5f8f; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>
                    🖨️ Print Offer Letter
                </button>
                <a href='../frontend/hr1.php' class='btn' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>
                    Back to Dashboard
                </a>
            </div>
        </div>
        
        <div class='footer'>
            &copy; " . date('Y') . " Kenya Power and Lighting Company. All rights reserved.<br>
            This offer letter is confidential and intended for the recipient only.
        </div>
    </body>
    </html>
    ";
}
?>