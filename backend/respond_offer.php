<?php
session_start();
include 'db_connect.php';
include 'mailer_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login1.html");
    exit();
}

$offer_id = intval($_GET['id'] ?? 0);
$action = $_GET['action'] ?? '';

if (!$offer_id || !in_array($action, ['accept', 'decline'])) {
    header("Location: ../frontend/my_offers.php?error=Invalid action");
    exit();
}

// Get offer details
$offer = $conn->query("
    SELECT o.*, u.name, u.email, j.title 
    FROM offers o
    JOIN applications a ON o.application_id = a.application_id
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE o.id=$offer_id
")->fetch_assoc();

if (!$offer) {
    header("Location: ../frontend/my_offers.php?error=Offer not found");
    exit();
}

// Update offer status
$status = ($action == 'accept') ? 'Accepted' : 'Declined';
$conn->query("UPDATE offers SET status='$status' WHERE id=$offer_id");

// Update application status
$app_status = ($action == 'accept') ? 'Accepted' : 'Rejected';
$conn->query("UPDATE applications SET status='$app_status' WHERE application_id=" . $offer['application_id']);

// Send notification to HR
$hr = $conn->query("SELECT email FROM users WHERE role='hr' LIMIT 1")->fetch_assoc();
if ($hr) {
    $subject = "Offer " . $status . " - " . $offer['title'];
    $message = "
    <html>
    <body>
        <h2>KPLC Recruitment</h2>
        <p><strong>" . $offer['name'] . "</strong> has " . strtolower($status) . " the offer for <strong>" . $offer['title'] . "</strong>.</p>
        <p>Please check the system for more details.</p>
    </body>
    </html>
    ";
    sendEmail($hr['email'], $subject, $message);
}

header("Location: ../frontend/my_offers.php?success=Offer " . strtolower($status));
exit();
?>