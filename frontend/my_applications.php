<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

// Get JOB applications only
$apps = $conn->query("
    SELECT a.*, j.title, j.department 
    FROM applications a
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.user_id = $user_id
    ORDER BY a.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-interview { background: #fd7e14; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
        .bg-withdrawn { background: #6c757d; color: white; }
        .navbar-brand { font-weight: 700; }
        .table th { background: #2a5f8f; color: white; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="my_applications.php">My Applications</a>
                <a class="nav-link" href="my_attachments.php">My Attachments</a>
                <a class="nav-link" href="my_interviews.php">My Interviews</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-file-earmark-text"></i> My Job Applications</h2>
                <a href="index.php#jobs" class="btn btn-primary">Browse More Jobs</a>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✅ Application submitted successfully!</div>
            <?php endif; ?>

            <?php if($apps && $apps->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Job Title</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>CV</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; while($app = $apps->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><strong><?php echo htmlspecialchars($app['title']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($app['department'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="status-badge bg-<?php echo strtolower($app['status']); ?>">
                                            <?php echo $app['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <?php if($app['cv_path']): ?>
                                            <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($app['status'] == 'Pending' || $app['status'] == 'Reviewed'): ?>
                                            <a href="withdraw_application.php?id=<?php echo $app['application_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Withdraw this application?')">Withdraw</a>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5><i class="bi bi-info-circle"></i> No Job Applications Yet</h5>
                    <p>You haven't applied for any jobs. Browse our vacancies and apply!</p>
                    <a href="index.php#jobs" class="btn btn-primary">Browse Jobs</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2026 KPLC Recruitment. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>