<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

// Shortlist candidate (POST from form)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'])) {
    $app_id = intval($_POST['app_id']);
    
    // Get candidate details
    $candidate = $conn->query("
        SELECT a.*, u.name, u.email, u.phone, j.title 
        FROM applications a
        JOIN users u ON a.user_id = u.user_id
        JOIN jobs j ON a.job_id = j.job_id
        WHERE a.application_id=$app_id
    ")->fetch_assoc();
    
    if ($candidate) {
        // Update status
        $conn->query("UPDATE applications SET status='Shortlisted' WHERE application_id=$app_id");
        
        // Include mailer and send email
        include '../backend/mailer_config.php';
        $subject = "⭐ Shortlisted - " . $candidate['title'];
        $message = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f9f9f9; }
                .header { background: #2a5f8f; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: white; }
                .highlight { background: #f0f7ff; padding: 15px; border-radius: 8px; }
                .btn { background: #2a5f8f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h2>⚡ KPLC Recruitment</h2>
                </div>
                <div class='content'>
                    <h3>Dear " . $candidate['name'] . ",</h3>
                    <p>Congratulations! You have been <strong>shortlisted</strong> for <strong>" . $candidate['title'] . "</strong>.</p>
                    <div class='highlight'>
                        <p><strong>Position:</strong> " . $candidate['title'] . "</p>
                        <p><strong>Status:</strong> Shortlisted</p>
                    </div>
                    <p>HR will contact you for interview scheduling.</p>
                    <p><a href='http://localhost/recruitment_kplc/frontend/my_applications.php' class='btn'>View Status</a></p>
                    <br>
                    <p>Best regards,<br>KPLC Recruitment Team</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        sendEmail($candidate['email'], $subject, $message);
        
        $success = "✅ " . $candidate['name'] . " shortlisted & email sent!";
    }
}

// Get pending applications
$applications = $conn->query("
    SELECT a.*, u.name, u.email, u.phone, j.title, j.department 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.status='Pending' OR a.status='Reviewed'
    ORDER BY a.created_at DESC
");

// Get shortlisted applications
$shortlisted = $conn->query("
    SELECT a.*, u.name, u.email, u.phone, j.title, j.department 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.status='Shortlisted'
    ORDER BY a.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shortlist Candidates - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .shortlist-container { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .navbar-brand { font-weight: 700; }
        .table th { background: #2a5f8f; color: white; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC HR</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="hr1.php">Dashboard</a>
                <a class="nav-link active" href="shortlist.php">Shortlist</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="shortlist-container">
            <h2 class="text-center mb-4"><i class="bi bi-star"></i> Candidate Shortlisting</h2>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>
            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <!-- Shortlisted Candidates -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-star-fill"></i> Shortlisted Candidates (<?php echo $shortlisted ? $shortlisted->num_rows : 0; ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if($shortlisted && $shortlisted->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Job</th>
                                        <th>Department</th>
                                        <th>CV</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($app = $shortlisted->fetch_assoc()): ?>
                                        <tr class="table-success">
                                            <td><strong><?php echo htmlspecialchars($app['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                                            <td><?php echo htmlspecialchars($app['phone'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($app['title']); ?></td>
                                            <td><?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></td>
                                            <td>
                                                <?php if($app['cv_path']): ?>
                                                    <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="schedule_interview.php?app_id=<?php echo $app['application_id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-calendar-plus"></i> Schedule Interview
                                                </a>
                                                <a href="#" class="btn btn-sm btn-warning" onclick="sendReminder('<?php echo $app['email']; ?>', '<?php echo $app['name']; ?>', '<?php echo $app['title']; ?>')">
                                                    <i class="bi bi-envelope"></i> Email
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No shortlisted candidates yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pending Applications -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-clock"></i> Pending Applications (<?php echo $applications ? $applications->num_rows : 0; ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if($applications && $applications->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Job</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th>CV</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($app = $applications->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($app['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                                            <td><?php echo htmlspecialchars($app['phone'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($app['title']); ?></td>
                                            <td><?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="status-badge bg-<?php echo $app['status']=='Pending'?'pending':'reviewed'; ?>">
                                                    <?php echo $app['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($app['cv_path']): ?>
                                                    <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-flex gap-1">
                                                    <input type="hidden" name="app_id" value="<?php echo $app['application_id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="bi bi-star"></i> Shortlist
                                                    </button>
                                                </form>
                                                <form method="POST" action="hr1.php" class="mt-1">
                                                    <input type="hidden" name="app_id" value="<?php echo $app['application_id']; ?>">
                                                    <select name="app_status" class="form-select form-select-sm d-inline w-auto">
                                                        <option value="Reviewed">Reviewed</option>
                                                        <option value="Rejected">Rejected</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No pending applications.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sendReminder(email, name, job) {
            if(confirm('Send email reminder to ' + name + '?')) {
                window.location.href = '../backend/send_shortlist_email.php?email=' + encodeURIComponent(email) + '&name=' + encodeURIComponent(name) + '&job=' + encodeURIComponent(job);
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>