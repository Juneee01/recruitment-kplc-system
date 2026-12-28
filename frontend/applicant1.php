<?php
session_start();

// =============================================
// ACCESS CONTROL: Applicant Only
// =============================================
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'applicant') {
    header("Location: login1.html");
    exit();
}

include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();

// =============================================
// Get open jobs
// =============================================
$jobs = $conn->query("SELECT * FROM jobs WHERE status='Open' ORDER BY created_at DESC");

// =============================================
// Get application statistics
// =============================================
$app_count = $conn->query("SELECT COUNT(*) as count FROM applications WHERE user_id=$user_id")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM applications WHERE user_id=$user_id AND status='Pending'")->fetch_assoc()['count'];
$shortlisted_count = $conn->query("SELECT COUNT(*) as count FROM applications WHERE user_id=$user_id AND status='Shortlisted'")->fetch_assoc()['count'];
$accepted_count = $conn->query("SELECT COUNT(*) as count FROM applications WHERE user_id=$user_id AND status='Accepted'")->fetch_assoc()['count'];

// =============================================
// Get attachment statistics
// =============================================
$attachment_count = $conn->query("SELECT COUNT(*) as count FROM attachment_applications WHERE user_id=$user_id")->fetch_assoc()['count'];
$pending_attachments = $conn->query("SELECT COUNT(*) as count FROM attachment_applications WHERE user_id=$user_id AND status='Pending'")->fetch_assoc()['count'];

// =============================================
// Get recent applications
// =============================================
$recent_apps = $conn->query("
    SELECT a.*, j.title 
    FROM applications a
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.user_id=$user_id
    ORDER BY a.created_at DESC
    LIMIT 5
");

// =============================================
// Get recent attachments
// =============================================
$recent_attachments = $conn->query("
    SELECT a.*, o.title as opportunity_title 
    FROM attachment_applications a
    LEFT JOIN attachment_opportunities o ON a.department_preference = o.department
    WHERE a.user_id=$user_id
    ORDER BY a.created_at DESC
    LIMIT 3
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicant Dashboard - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .dashboard-container { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-card { background: #f8f9fa; border-radius: 10px; padding: 20px; text-align: center; border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: #2a5f8f; }
        .stat-card .label { color: #6c757d; font-weight: 500; }
        .stat-card .icon { font-size: 1.5rem; margin-bottom: 5px; }
        .job-item { border-left: 4px solid #2a5f8f; padding: 15px; margin-bottom: 15px; background: #f8f9fa; border-radius: 8px; transition: transform 0.2s; }
        .job-item:hover { transform: translateX(5px); }
        .attachment-item { border-left: 4px solid #28a745; padding: 15px; margin-bottom: 15px; background: #f8f9fa; border-radius: 8px; transition: transform 0.2s; }
        .attachment-item:hover { transform: translateX(5px); }
        .navbar-brand { font-weight: 700; }
        .welcome-badge { background: #2a5f8f; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.7rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-interview { background: #fd7e14; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
        .bg-withdrawn { background: #6c757d; color: white; }
        .table th { background: #2a5f8f; color: white; }
        .section-title { color: #1a3a5c; font-weight: 700; }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="applicant1.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_attachments.php">My Attachments</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_interviews.php">My Interviews</a></li>
                    <li class="nav-item"><a class="nav-link" href="saved_jobs.php">Saved Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="job_recommendations.php">Recommendations</a></li>
                    <li class="nav-item"><span class="nav-link text-light welcome-badge">Welcome, <?php echo $_SESSION['user']; ?></span></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="../backend/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-container">
            <h2 class="text-center mb-4"><i class="bi bi-grid-3x3-gap-fill"></i> Applicant Dashboard</h2>
            
            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #17a2b8;">
                        <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="number" style="color: #17a2b8;"><?php echo $app_count; ?></div>
                        <div class="label">Job Applications</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #ffc107;">
                        <div class="icon"><i class="bi bi-clock-history"></i></div>
                        <div class="number" style="color: #ffc107;"><?php echo $pending_count; ?></div>
                        <div class="label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #6f42c1;">
                        <div class="icon"><i class="bi bi-star"></i></div>
                        <div class="number" style="color: #6f42c1;"><?php echo $shortlisted_count; ?></div>
                        <div class="label">Shortlisted</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #28a745;">
                        <div class="icon"><i class="bi bi-check-circle"></i></div>
                        <div class="number" style="color: #28a745;"><?php echo $accepted_count; ?></div>
                        <div class="label">Accepted</div>
                    </div>
                </div>
            </div>

            <!-- Attachment Stats -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="stat-card" style="border-left-color: #28a745;">
                        <div class="icon"><i class="bi bi-mortarboard"></i></div>
                        <div class="number" style="color: #28a745;"><?php echo $attachment_count; ?></div>
                        <div class="label">Attachment Applications</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card" style="border-left-color: #ffc107;">
                        <div class="icon"><i class="bi bi-hourglass-split"></i></div>
                        <div class="number" style="color: #ffc107;"><?php echo $pending_attachments; ?></div>
                        <div class="label">Pending Attachments</div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-briefcase"></i> Browse Jobs</h5>
                            <p>Find your next opportunity</p>
                            <a href="index.php#jobs" class="btn btn-light btn-sm">View Jobs</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-mortarboard"></i> Attachment</h5>
                            <p>Apply for industrial attachment</p>
                            <a href="attachments.php" class="btn btn-light btn-sm">Apply Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-file-earmark-text"></i> My Applications</h5>
                            <p>Track your applications</p>
                            <a href="my_applications.php" class="btn btn-light btn-sm">View Applications</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-calendar-event"></i> Interviews</h5>
                            <p>View scheduled interviews</p>
                            <a href="my_interviews.php" class="btn btn-light btn-sm">View Interviews</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Job Applications</h5>
                </div>
                <div class="card-body">
                    <?php if($recent_apps && $recent_apps->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Job</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($app = $recent_apps->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($app['title']); ?></strong></td>
                                            <td>
                                                <span class="status-badge bg-<?php echo strtolower($app['status']); ?>">
                                                    <?php echo $app['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                            <td>
                                                <?php if($app['status'] == 'Pending'): ?>
                                                    <a href="withdraw_application.php?id=<?php echo $app['application_id']; ?>" class="btn btn-sm btn-danger">Withdraw</a>
                                                <?php endif; ?>
                                                <?php if($app['cv_path']): ?>
                                                    <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">CV</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No applications yet. Start applying for jobs!</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Attachments -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-mortarboard"></i> Recent Attachment Applications</h5>
                </div>
                <div class="card-body">
                    <?php if($recent_attachments && $recent_attachments->num_rows > 0): ?>
                        <?php while($att = $recent_attachments->fetch_assoc()): ?>
                            <div class="attachment-item">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h6><?php echo htmlspecialchars($att['opportunity_title'] ?? 'Industrial Attachment'); ?></h6>
                                        <p class="text-muted small mb-1">
                                            <i class="bi bi-building"></i> <?php echo htmlspecialchars($att['institution']); ?> |
                                            <i class="bi bi-book"></i> <?php echo htmlspecialchars($att['course']); ?> |
                                            <i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($att['start_date'])); ?> - <?php echo date('M d, Y', strtotime($att['end_date'])); ?>
                                        </p>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="status-badge bg-<?php echo strtolower($att['status']); ?>">
                                            <?php echo $att['status']; ?>
                                        </span>
                                    </div>
                                    <div class="col-md-3 text-end">
                                        <a href="my_attachments.php" class="btn btn-sm btn-primary">View Details</a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No attachment applications yet. <a href="attachments.php">Apply for attachment</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Available Jobs -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-briefcase"></i> Available Jobs</h5>
                </div>
                <div class="card-body">
                    <?php if($jobs && $jobs->num_rows > 0): ?>
                        <?php while($job = $jobs->fetch_assoc()): ?>
                            <div class="job-item">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5><?php echo htmlspecialchars($job['title']); ?></h5>
                                        <p class="text-muted small"><?php echo substr(htmlspecialchars($job['description']), 0, 120); ?>...</p>
                                        <p class="text-muted small">
                                            <i class="bi bi-building"></i> <?php echo $job['department'] ?? 'N/A'; ?> |
                                            <i class="bi bi-clock"></i> <?php echo $job['experience'] ?? 'N/A'; ?> |
                                            <i class="bi bi-calendar"></i> <?php echo $job['closing_date'] ?? 'N/A'; ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <form action="../backend/apply.php" method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                            <div class="row g-2">
                                                <div class="col-md-7">
                                                    <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <button type="submit" class="btn btn-primary btn-sm w-100">Apply</button>
                                                </div>
                                                <div class="col-md-2">
                                                    <a href="../backend/save_job.php?job_id=<?php echo $job['job_id']; ?>" class="btn btn-outline-warning btn-sm w-100" title="Save Job">
                                                        <i class="bi bi-bookmark"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No open positions at the moment.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; 2026 Kenya Power & Lighting Company. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>