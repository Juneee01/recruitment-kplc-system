<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

// Get ATTACHMENT applications only
$attachments = $conn->query("
    SELECT a.*, o.title as opportunity_title, o.department 
    FROM attachment_applications a
    LEFT JOIN attachment_opportunities o ON a.department_preference = o.department
    WHERE a.user_id = $user_id
    ORDER BY a.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attachments - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
        .navbar-brand { font-weight: 700; }
        .attachment-card { border-left: 4px solid #28a745; transition: transform 0.3s; }
        .attachment-card:hover { transform: translateY(-3px); }
        .table th { background: #28a745; color: white; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="my_applications.php">My Applications</a>
                <a class="nav-link active" href="my_attachments.php">My Attachments</a>
                <a class="nav-link" href="my_interviews.php">My Interviews</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-mortarboard"></i> My Attachment Applications</h2>
                <a href="attachments.php" class="btn btn-success">Browse Attachments</a>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✅ Attachment application submitted successfully!</div>
            <?php endif; ?>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <?php if($attachments && $attachments->num_rows > 0): ?>
                <?php while($att = $attachments->fetch_assoc()): ?>
                    <div class="card mb-3 attachment-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5><?php echo htmlspecialchars($att['opportunity_title'] ?? 'Industrial Attachment'); ?></h5>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-building"></i> <?php echo htmlspecialchars($att['institution']); ?> |
                                        <i class="bi bi-book"></i> <?php echo htmlspecialchars($att['course']); ?> |
                                        <i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($att['year_of_study']); ?>
                                    </p>
                                </div>
                                <span class="status-badge bg-<?php echo strtolower($att['status']); ?>">
                                    <?php echo $att['status']; ?>
                                </span>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-3">
                                    <i class="bi bi-calendar"></i>
                                    <strong>Duration:</strong> 
                                    <?php echo date('M d, Y', strtotime($att['start_date'])); ?> - 
                                    <?php echo date('M d, Y', strtotime($att['end_date'])); ?>
                                </div>
                                <div class="col-md-3">
                                    <i class="bi bi-building"></i>
                                    <strong>Dept:</strong> <?php echo $att['department_preference'] ?? 'N/A'; ?>
                                </div>
                                <div class="col-md-3">
                                    <i class="bi bi-clock"></i>
                                    <strong>Applied:</strong> <?php echo date('M d, Y', strtotime($att['created_at'])); ?>
                                </div>
                                <div class="col-md-3">
                                    <?php if($att['cv_path']): ?>
                                        <a href="../backend/<?php echo $att['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-pdf"></i> View CV
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if($att['status'] == 'Pending'): ?>
                                <div class="mt-2">
                                    <small class="text-muted"><i class="bi bi-info-circle"></i> Your attachment application is under review.</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5><i class="bi bi-info-circle"></i> No Attachment Applications</h5>
                    <p>You haven't applied for any industrial attachment yet.</p>
                    <a href="attachments.php" class="btn btn-success">View Attachment Opportunities</a>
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