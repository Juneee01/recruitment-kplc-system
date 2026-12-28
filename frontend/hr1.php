<?php
session_start();

// =============================================
// ACCESS CONTROL: HR Only
// =============================================
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}

include '../backend/db_connect.php';

// =============================================
// Handle Job Status Update
// =============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['job_id'], $_POST['status'])) {
    $job_id = intval($_POST['job_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE jobs SET status='$status' WHERE job_id=$job_id");
    header("Location: hr1.php?success=Job status updated");
    exit();
}

// =============================================
// Handle Application Status Update
// =============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'], $_POST['app_status'])) {
    $app_id = intval($_POST['app_id']);
    $app_status = $conn->real_escape_string($_POST['app_status']);
    $conn->query("UPDATE applications SET status='$app_status' WHERE application_id=$app_id");
    header("Location: hr1.php?success=Application status updated");
    exit();
}

// =============================================
// Handle Attachment Status Update
// =============================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['attachment_id'], $_POST['attachment_status'])) {
    $attachment_id = intval($_POST['attachment_id']);
    $attachment_status = $conn->real_escape_string($_POST['attachment_status']);
    $conn->query("UPDATE attachment_applications SET status='$attachment_status' WHERE id=$attachment_id");
    header("Location: hr1.php?success=Attachment status updated");
    exit();
}

// =============================================
// Get Statistics
// =============================================
$total_jobs = 0;
$open_jobs = 0;
$total_apps = 0;
$pending_apps = 0;
$total_attachments = 0;
$pending_attachments = 0;

$result = $conn->query("SELECT COUNT(*) as count FROM jobs");
if ($result) $total_jobs = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM jobs WHERE status='Open'");
if ($result) $open_jobs = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM applications");
if ($result) $total_apps = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Pending'");
if ($result) $pending_apps = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM attachment_applications");
if ($result) $total_attachments = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM attachment_applications WHERE status='Pending'");
if ($result) $pending_attachments = $result->fetch_assoc()['count'];

// =============================================
// Get All Jobs
// =============================================
$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");

// =============================================
// Get All Applications
// =============================================
$applications = $conn->query("
    SELECT a.*, u.name, u.email, u.phone, j.title 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    ORDER BY a.created_at DESC
");

// =============================================
// Get All Attachment Applications
// =============================================
$attachments = $conn->query("
    SELECT a.*, u.name as user_name, u.email as user_email 
    FROM attachment_applications a
    JOIN users u ON a.user_id = u.user_id
    ORDER BY a.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Dashboard - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .dashboard-container { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-card { background: #f8f9fa; border-radius: 10px; padding: 20px; text-align: center; border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2.5rem; font-weight: 700; color: #2a5f8f; }
        .stat-card .label { color: #6c757d; font-weight: 500; }
        .stat-card .icon { font-size: 1.8rem; margin-bottom: 5px; }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-interview { background: #fd7e14; color: white; }
        .bg-open { background: #28a745; color: white; }
        .bg-closed { background: #6c757d; color: white; }
        .navbar-brand { font-weight: 700; }
        .table th { background: #2a5f8f; color: white; }
        .btn-action { padding: 2px 8px; font-size: 12px; }
        .welcome-badge { background: #2a5f8f; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC HR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="hr1.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="shortlist.php">Shortlist</a></li>
                    <li class="nav-item"><a class="nav-link" href="schedule_interview.php">Schedule Interview</a></li>
                    <li class="nav-item"><a class="nav-link" href="hr_attachments.php">Attachments</a></li>
                    <li class="nav-item"><a class="nav-link" href="bulk_email.php">Bulk Email</a></li>
                    <li class="nav-item"><span class="nav-link text-light welcome-badge">Welcome, <?php echo $_SESSION['user']; ?></span></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="../backend/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-container">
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

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-grid-3x3-gap-fill"></i> HR Dashboard</h2>
                <span class="badge bg-primary">HR</span>
            </div>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #17a2b8;">
                        <div class="icon"><i class="bi bi-briefcase"></i></div>
                        <div class="number" style="color: #17a2b8;"><?php echo $total_jobs; ?></div>
                        <div class="label">Total Jobs</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #28a745;">
                        <div class="icon"><i class="bi bi-check-circle"></i></div>
                        <div class="number" style="color: #28a745;"><?php echo $open_jobs; ?></div>
                        <div class="label">Open Positions</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #ffc107;">
                        <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="number" style="color: #ffc107;"><?php echo $total_apps; ?></div>
                        <div class="label">Applications</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #6f42c1;">
                        <div class="icon"><i class="bi bi-mortarboard"></i></div>
                        <div class="number" style="color: #6f42c1;"><?php echo $total_attachments; ?></div>
                        <div class="label">Attachments</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-plus-circle"></i> Post Job</h5>
                            <p>Create new vacancy</p>
                            <button class="btn btn-light btn-sm" data-bs-toggle="collapse" data-bs-target="#postJobForm">Post Now</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-star"></i> Shortlist</h5>
                            <p>Shortlist candidates</p>
                            <a href="shortlist.php" class="btn btn-light btn-sm">Go to Shortlist</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-calendar-event"></i> Schedule</h5>
                            <p>Schedule interviews</p>
                            <a href="schedule_interview.php" class="btn btn-light btn-sm">Schedule Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h5><i class="bi bi-envelope"></i> Bulk Email</h5>
                            <p>Send mass emails</p>
                            <a href="bulk_email.php" class="btn btn-light btn-sm">Send Now</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Post Job Form (Collapsible) -->
            <div class="collapse mb-4" id="postJobForm">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Post a New Job</h5>
                    </div>
                    <div class="card-body">
                        <form action="../backend/post_job.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Job Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" placeholder="Enter job title" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department</label>
                                    <input type="text" name="department" class="form-control" placeholder="e.g., IT, HR, Engineering">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Experience Required</label>
                                    <input type="text" name="experience" class="form-control" placeholder="e.g., 3+ years">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Closing Date <span class="text-danger">*</span></label>
                                    <input type="date" name="closing_date" class="form-control" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Job Description <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="4" placeholder="Enter job description" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-plus-circle"></i> Post Job
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Manage Jobs -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-briefcase"></i> Manage Jobs</h5>
                </div>
                <div class="card-body">
                    <?php if($jobs && $jobs->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Job Title</th>
                                        <th>Department</th>
                                        <th>Experience</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($job = $jobs->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $job['job_id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($job['title']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($job['department'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($job['experience'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="status-badge bg-<?php echo strtolower($job['status']); ?>">
                                                    <?php echo $job['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($job['created_at'])); ?></td>
                                            <td>
                                                <form method="POST" class="d-flex">
                                                    <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                                    <select name="status" class="form-select form-select-sm me-1" style="width: auto;">
                                                        <option value="Open" <?php if($job['status']=='Open') echo 'selected'; ?>>Open</option>
                                                        <option value="Closed" <?php if($job['status']=='Closed') echo 'selected'; ?>>Closed</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary btn-action">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No jobs posted yet. <a href="#" data-bs-toggle="collapse" data-bs-target="#postJobForm">Post your first job</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Applications -->
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Job Applications</h5>
                </div>
                <div class="card-body">
                    <?php if($applications && $applications->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Applicant</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Job</th>
                                        <th>Status</th>
                                        <th>CV</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; while($app = $applications->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($app['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($app['email']); ?></td>
                                            <td><?php echo htmlspecialchars($app['phone'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($app['title']); ?></td>
                                            <td>
                                                <span class="status-badge bg-<?php echo strtolower($app['status']); ?>">
                                                    <?php echo $app['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($app['cv_path']): ?>
                                                    <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary btn-action">View</a>
                                                <?php else: ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-flex flex-wrap gap-1">
                                                    <input type="hidden" name="app_id" value="<?php echo $app['application_id']; ?>">
                                                    <select name="app_status" class="form-select form-select-sm me-1" style="width: auto;">
                                                        <option value="Pending" <?php if($app['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                        <option value="Reviewed" <?php if($app['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
                                                        <option value="Shortlisted" <?php if($app['status']=='Shortlisted') echo 'selected'; ?>>Shortlisted</option>
                                                        <option value="Interview" <?php if($app['status']=='Interview') echo 'selected'; ?>>Interview</option>
                                                        <option value="Accepted" <?php if($app['status']=='Accepted') echo 'selected'; ?>>Accepted</option>
                                                        <option value="Rejected" <?php if($app['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary btn-action">Update</button>
                                                </form>
                                                <?php if($app['status'] == 'Shortlisted'): ?>
                                                    <a href="generate_offer_form.php?id=<?php echo $app['application_id']; ?>" class="btn btn-sm btn-success btn-action mt-1">
                                                        <i class="bi bi-file-earmark-text"></i> Offer
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <h5><i class="bi bi-info-circle"></i> No applications yet</h5>
                            <p class="mb-0">When applicants apply, they will appear here.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Attachment Applications -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-mortarboard"></i> Attachment Applications</h5>
                </div>
                <div class="card-body">
                    <?php if($attachments && $attachments->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>Institution</th>
                                        <th>Course</th>
                                        <th>Year</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>CV</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; while($att = $attachments->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($att['full_name']); ?></strong><br>
                                                <small><?php echo htmlspecialchars($att['email']); ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($att['institution']); ?></td>
                                            <td><?php echo htmlspecialchars($att['course']); ?></td>
                                            <td><?php echo htmlspecialchars($att['year_of_study']); ?></td>
                                            <td>
                                                <?php echo date('M d', strtotime($att['start_date'])); ?> - 
                                                <?php echo date('M d, Y', strtotime($att['end_date'])); ?>
                                            </td>
                                            <td>
                                                <span class="status-badge bg-<?php echo strtolower($att['status']); ?>">
                                                    <?php echo $att['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if($att['cv_path']): ?>
                                                    <a href="../backend/<?php echo $att['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary btn-action">View</a>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-flex">
                                                    <input type="hidden" name="attachment_id" value="<?php echo $att['id']; ?>">
                                                    <select name="attachment_status" class="form-select form-select-sm me-1" style="width: auto;">
                                                        <option value="Pending" <?php if($att['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                        <option value="Reviewed" <?php if($att['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
                                                        <option value="Shortlisted" <?php if($att['status']=='Shortlisted') echo 'selected'; ?>>Shortlisted</option>
                                                        <option value="Accepted" <?php if($att['status']=='Accepted') echo 'selected'; ?>>Accepted</option>
                                                        <option value="Rejected" <?php if($att['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary btn-action">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <h5><i class="bi bi-info-circle"></i> No attachment applications yet</h5>
                            <p class="mb-0">When students apply for attachment, they will appear here.</p>
                        </div>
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