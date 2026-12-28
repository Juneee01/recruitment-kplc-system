<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

$interviews = $conn->query("
    SELECT i.*, j.title, j.department 
    FROM interview_schedules i
    JOIN applications a ON i.application_id = a.application_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.user_id = $user_id
    ORDER BY i.interview_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Interviews - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .interview-card { border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .interview-card:hover { transform: translateY(-3px); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-confirmed { background: #28a745; color: white; }
        .bg-completed { background: #17a2b8; color: white; }
        .bg-cancelled { background: #dc3545; color: white; }
        .navbar-brand { font-weight: 700; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="my_interviews.php">My Interviews</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <h2 class="text-center mb-4"><i class="bi bi-calendar-event"></i> My Interviews</h2>

            <?php if($interviews && $interviews->num_rows > 0): ?>
                <?php while($interview = $interviews->fetch_assoc()): ?>
                    <div class="card mb-3 interview-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5><?php echo htmlspecialchars($interview['title']); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($interview['department']); ?></p>
                                </div>
                                <span class="status-badge bg-<?php echo strtolower($interview['status']); ?>">
                                    <?php echo $interview['status']; ?>
                                </span>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <i class="bi bi-calendar3"></i>
                                    <strong>Date:</strong> <?php echo date('l, F d, Y', strtotime($interview['interview_date'])); ?>
                                </div>
                                <div class="col-md-3">
                                    <i class="bi bi-clock"></i>
                                    <strong>Time:</strong> <?php echo $interview['interview_time']; ?>
                                </div>
                                <div class="col-md-5">
                                    <i class="bi bi-geo-alt"></i>
                                    <strong>Location:</strong> <?php echo htmlspecialchars($interview['interview_location']); ?>
                                </div>
                            </div>
                            <?php if($interview['notes']): ?>
                                <div class="mt-2">
                                    <small class="text-muted"><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($interview['notes'])); ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5><i class="bi bi-info-circle"></i> No Interviews Scheduled</h5>
                    <p>You don't have any interviews scheduled yet.</p>
                    <p class="text-muted">When you are shortlisted, HR will schedule an interview.</p>
                    <a href="index.php#jobs" class="btn btn-primary">Browse Jobs</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>