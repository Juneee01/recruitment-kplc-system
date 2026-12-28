<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}

include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

// Initialize variables with default values
$stats = ['Pending' => 0, 'Reviewed' => 0, 'Shortlisted' => 0, 'Accepted' => 0, 'Rejected' => 0];
$recent = null;

// Get application statistics with error handling
$apps = $conn->query("SELECT status, COUNT(*) as count FROM applications WHERE user_id=$user_id GROUP BY status");
if ($apps) {
    while ($row = $apps->fetch_assoc()) {
        $stats[$row['status']] = $row['count'];
    }
}

// Get recent applications
$recent = $conn->query("
    SELECT a.*, j.title 
    FROM applications a
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.user_id=$user_id
    ORDER BY a.created_at DESC
    LIMIT 5
");

$total_applications = array_sum($stats);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f4f6f9; }
        .dashboard-container { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-card { background: #f8f9fa; border-radius: 10px; padding: 20px; text-align: center; border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2rem; font-weight: 700; }
        .stat-card .label { color: #6c757d; font-weight: 500; }
        .navbar-brand { font-weight: 700; }
        .table th { background: #2a5f8f; color: white; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
        .chart-container { position: relative; height: 300px; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
                    <li class="nav-item"><a class="nav-link" href="../backend/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-container">
            <h2 class="text-center mb-4">📊 Application Dashboard</h2>
            <p class="text-center text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user'] ?? 'User'); ?>!</p>
            
            <!-- Stats -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #ffc107;">
                        <div class="number" style="color: #ffc107;"><?php echo $stats['Pending']; ?></div>
                        <div class="label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #17a2b8;">
                        <div class="number" style="color: #17a2b8;"><?php echo $stats['Reviewed']; ?></div>
                        <div class="label">Reviewed</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #6f42c1;">
                        <div class="number" style="color: #6f42c1;"><?php echo $stats['Shortlisted']; ?></div>
                        <div class="label">Shortlisted</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #28a745;">
                        <div class="number" style="color: #28a745;"><?php echo $stats['Accepted']; ?></div>
                        <div class="label">Accepted</div>
                    </div>
                </div>
            </div>
            
            <?php if($total_applications > 0): ?>
                <!-- Chart -->
                <div class="row mb-4">
                    <div class="col-md-8 mx-auto">
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5>📭 No applications yet</h5>
                    <p>You haven't applied for any jobs yet. Browse jobs and submit your application!</p>
                    <a href="index.php#jobs" class="btn btn-primary">Browse Jobs</a>
                </div>
            <?php endif; ?>
            
            <!-- Recent Applications -->
            <div class="mt-4">
                <h4>📋 Recent Applications</h4>
                <?php if($recent && $recent->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>Job</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($app = $recent->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($app['title']); ?></strong></td>
                                        <td>
                                            <span class="badge bg-<?php echo strtolower($app['status']); ?>">
                                                <?php echo $app['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No applications yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        <?php if($total_applications > 0): ?>
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Reviewed', 'Shortlisted', 'Accepted', 'Rejected'],
                datasets: [{
                    data: [
                        <?php echo $stats['Pending']; ?>, 
                        <?php echo $stats['Reviewed']; ?>, 
                        <?php echo $stats['Shortlisted']; ?>, 
                        <?php echo $stats['Accepted']; ?>, 
                        <?php echo $stats['Rejected']; ?>
                    ],
                    backgroundColor: ['#ffc107', '#17a2b8', '#6f42c1', '#28a745', '#dc3545'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { padding: 20, usePointStyle: true }
                    },
                    title: { 
                        display: true, 
                        text: 'Application Status Distribution',
                        font: { size: 16, weight: 'bold' },
                        padding: { bottom: 20 }
                    }
                }
            }
        });
        <?php endif; ?>
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>