<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';
include '../backend/mailer_config.php';

// =============================================
// Handle Bulk Email Send
// =============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_email'])) {
    $recipients = $_POST['recipients'] ?? '';
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    $sender_name = $_SESSION['user'];
    
    // Build recipient list based on selection
    $recipient_list = [];
    $email_subject = $subject;
    $email_message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
            .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; background: white; }
            .footer { text-align: center; padding: 10px; color: #666; font-size: 12px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>⚡ KPLC Recruitment</h2>
            </div>
            <div class='content'>
                <p>" . nl2br($message) . "</p>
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
    
    // Get recipients based on selection
    $sql = "SELECT email FROM users WHERE role='applicant'";
    
    if ($recipients == 'shortlisted') {
        $sql .= " AND user_id IN (SELECT user_id FROM applications WHERE status='Shortlisted')";
    } elseif ($recipients == 'interview') {
        $sql .= " AND user_id IN (SELECT user_id FROM applications WHERE status='Interview')";
    } elseif ($recipients == 'pending') {
        $sql .= " AND user_id IN (SELECT user_id FROM applications WHERE status='Pending')";
    } elseif ($recipients == 'all') {
        // All applicants
    } elseif ($recipients == 'accepted') {
        $sql .= " AND user_id IN (SELECT user_id FROM applications WHERE status='Accepted')";
    } elseif ($recipients == 'rejected') {
        $sql .= " AND user_id IN (SELECT user_id FROM applications WHERE status='Rejected')";
    }
    
    $result = $conn->query($sql);
    $sent_count = 0;
    $failed_count = 0;
    
    if ($result && $result->num_rows > 0) {
        while ($user = $result->fetch_assoc()) {
            if (sendEmail($user['email'], $email_subject, $email_message)) {
                $sent_count++;
            } else {
                $failed_count++;
            }
        }
        $success_message = "Email sent to $sent_count recipients" . ($failed_count > 0 ? " ($failed_count failed)" : "");
        header("Location: bulk_email.php?success=" . urlencode($success_message));
        exit();
    } else {
        header("Location: bulk_email.php?error=No recipients found for selected group");
        exit();
    }
}

// =============================================
// Get Counts for Display
// =============================================
$counts = [];
$counts['all'] = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='applicant'")->fetch_assoc()['count'];
$counts['pending'] = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Pending'")->fetch_assoc()['count'];
$counts['shortlisted'] = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Shortlisted'")->fetch_assoc()['count'];
$counts['interview'] = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Interview'")->fetch_assoc()['count'];
$counts['accepted'] = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Accepted'")->fetch_assoc()['count'];
$counts['rejected'] = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Rejected'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Email - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .email-container { max-width: 900px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
        .recipient-card { background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #2a5f8f; }
        .count-badge { background: #2a5f8f; color: white; padding: 2px 10px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC HR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="hr1.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="bulk_email.php">Bulk Email</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="email-container">
            <h2 class="text-center mb-4"><i class="bi bi-envelope-paper"></i> Bulk Email</h2>
            <p class="text-center text-muted">Send mass emails to applicants</p>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Recipient Groups -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Recipient Groups</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>All</strong><br>
                                <span class="badge bg-primary"><?php echo $counts['all']; ?></span>
                            </div>
                        </div>
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>Pending</strong><br>
                                <span class="badge bg-warning"><?php echo $counts['pending']; ?></span>
                            </div>
                        </div>
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>Shortlisted</strong><br>
                                <span class="badge bg-info"><?php echo $counts['shortlisted']; ?></span>
                            </div>
                        </div>
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>Interview</strong><br>
                                <span class="badge bg-primary"><?php echo $counts['interview']; ?></span>
                            </div>
                        </div>
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>Accepted</strong><br>
                                <span class="badge bg-success"><?php echo $counts['accepted']; ?></span>
                            </div>
                        </div>
                        <div class="col-4 col-md-2 mb-2">
                            <div class="border rounded p-2">
                                <strong>Rejected</strong><br>
                                <span class="badge bg-danger"><?php echo $counts['rejected']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Form -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-envelope"></i> Compose Email</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-people"></i> Recipients</label>
                            <select name="recipients" class="form-select" required>
                                <option value="">-- Select Recipient Group --</option>
                                <option value="all">All Applicants (<?php echo $counts['all']; ?>)</option>
                                <option value="pending">Pending Applications (<?php echo $counts['pending']; ?>)</option>
                                <option value="shortlisted">Shortlisted Candidates (<?php echo $counts['shortlisted']; ?>)</option>
                                <option value="interview">Interview Candidates (<?php echo $counts['interview']; ?>)</option>
                                <option value="accepted">Accepted Candidates (<?php echo $counts['accepted']; ?>)</option>
                                <option value="rejected">Rejected Candidates (<?php echo $counts['rejected']; ?>)</option>
                            </select>
                            <div class="form-text">Select which group of applicants should receive this email.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-tag"></i> Subject</label>
                            <input type="text" name="subject" class="form-control" placeholder="Enter email subject" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-file-text"></i> Message</label>
                            <textarea name="message" class="form-control" rows="8" placeholder="Write your message here..." required></textarea>
                            <div class="form-text">You can use HTML tags for formatting.</div>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            <strong>Note:</strong> This will send an email to all selected recipients. Please ensure your message is appropriate for all recipients.
                        </div>
                        
                        <button type="submit" name="send_email" class="btn btn-success w-100">
                            <i class="bi bi-send"></i> Send Email
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Templates -->
            <div class="card mt-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Quick Templates</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-outline-primary btn-sm w-100" onclick="loadTemplate('interview')">
                                <i class="bi bi-calendar-event"></i> Interview Invitation
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-outline-success btn-sm w-100" onclick="loadTemplate('offer')">
                                <i class="bi bi-file-earmark-text"></i> Job Offer
                            </button>
                        </div>
                        <div class="col-md-4 mb-2">
                            <button class="btn btn-outline-danger btn-sm w-100" onclick="loadTemplate('rejection')">
                                <i class="bi bi-x-circle"></i> Rejection Letter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 KPLC HR. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // =============================================
        // Load Email Templates
        // =============================================
        function loadTemplate(type) {
            const subjectField = document.querySelector('input[name="subject"]');
            const messageField = document.querySelector('textarea[name="message"]');
            
            const templates = {
                interview: {
                    subject: '📅 Interview Invitation - KPLC',
                    message: `Dear Applicant,

We are pleased to invite you for an interview at Kenya Power and Lighting Company.

Date: [Insert Date]
Time: [Insert Time]
Location: [Insert Location]

Please confirm your availability by replying to this email.

Best regards,
KPLC Recruitment Team`
                },
                offer: {
                    subject: '📄 Job Offer - KPLC',
                    message: `Dear Applicant,

We are delighted to offer you the position of [Position] at Kenya Power and Lighting Company.

Start Date: [Insert Date]
Salary: [Insert Salary]

Please review the attached offer letter and confirm your acceptance.

Best regards,
KPLC Recruitment Team`
                },
                rejection: {
                    subject: '📧 Application Update - KPLC',
                    message: `Dear Applicant,

Thank you for your interest in the position of [Position] at Kenya Power and Lighting Company.

After careful consideration, we regret to inform you that we have decided to move forward with other candidates.

We appreciate your time and effort in applying and wish you the best in your future endeavors.

Best regards,
KPLC Recruitment Team`
                }
            };
            
            if (templates[type]) {
                subjectField.value = templates[type].subject;
                messageField.value = templates[type].message;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>