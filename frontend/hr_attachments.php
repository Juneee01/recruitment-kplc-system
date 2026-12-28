<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

// Handle status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'], $_POST['status'])) {
    $app_id = intval($_POST['app_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE attachment_applications SET status='$status' WHERE id=$app_id");
    header("Location: hr_attachments.php?success=Status updated");
    exit();
}

$applications = $conn->query("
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
    <title>Manage Attachments - KPLC HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-reviewed { background: #17a2b8; color: white; }
        .bg-shortlisted { background: #6f42c1; color: white; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-rejected { background: #dc3545; color: white; }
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
                <a class="nav-link active" href="hr_attachments.php">Attachments</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <h2 class="text-center mb-4"><i class="bi bi-mortarboard"></i> Manage Attachment Applications</h2>

            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['success']); ?></div>
            <?php endif; ?>

            <?php if($applications && $applications->num_rows > 0): ?>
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
                            <?php $i=1; while($app = $applications->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($app['full_name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($app['email']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($app['institution']); ?></td>
                                    <td><?php echo htmlspecialchars($app['course']); ?></td>
                                    <td><?php echo htmlspecialchars($app['year_of_study']); ?></td>
                                    <td>
                                        <?php echo date('M d', strtotime($app['start_date'])); ?> - 
                                        <?php echo date('M d, Y', strtotime($app['end_date'])); ?>
                                    </td>
                                    <td>
                                        <span class="status-badge bg-<?php echo strtolower($app['status']); ?>">
                                            <?php echo $app['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($app['cv_path']): ?>
                                            <a href="../backend/<?php echo $app['cv_path']; ?>" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form method="POST" class="d-flex">
                                            <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                            <select name="status" class="form-select form-select-sm me-1" style="width: auto;">
                                                <option value="Pending" <?php if($app['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                <option value="Reviewed" <?php if($app['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
                                                <option value="Shortlisted" <?php if($app['status']=='Shortlisted') echo 'selected'; ?>>Shortlisted</option>
                                                <option value="Accepted" <?php if($app['status']=='Accepted') echo 'selected'; ?>>Accepted</option>
                                                <option value="Rejected" <?php if($app['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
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
                <div class="alert alert-info text-center">
                    <h5>No Attachment Applications</h5>
                    <p>No students have applied for attachment yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>