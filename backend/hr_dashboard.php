<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login.php");
    exit();
}
include '../backend/db_connect.php';

// Handle job status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['job_id'], $_POST['status'])) {
    $job_id = intval($_POST['job_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE jobs SET status='$status' WHERE job_id=$job_id");
}

// Handle application status update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['app_id'], $_POST['app_status'])) {
    $app_id = intval($_POST['app_id']);
    $app_status = $conn->real_escape_string($_POST['app_status']);
    $conn->query("UPDATE applications SET status='$app_status' WHERE application_id=$app_id");
}

$jobs = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
$applications = $conn->query("
    SELECT a.application_id, u.name, u.email, j.title, a.status, a.created_at 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    ORDER BY a.created_at DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="text-center">HR Dashboard</h2>
    <div class="row mt-4">
        <!-- Post Job -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Post a New Job</div>
                <div class="card-body">
                    <form action="../backend/post_job.php" method="POST">
                        <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Job Title" required></div>
                        <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description" required></textarea></div>
                        <div class="mb-2"><input type="date" name="closing_date" class="form-control" required></div>
                        <button type="submit" class="btn btn-success">Post Job</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Manage Jobs -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Manage Jobs</div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead><tr><th>Title</th><th>Status</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php while($job = $jobs->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $job['title']; ?></td>
                                <td><span class="badge <?php echo $job['status']=='Open'?'bg-success':'bg-secondary'; ?>"><?php echo $job['status']; ?></span></td>
                                <td>
                                    <form method="POST" class="d-flex">
                                        <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                        <select name="status" class="form-select form-select-sm me-1">
                                            <option value="Open" <?php if($job['status']=='Open') echo 'selected'; ?>>Open</option>
                                            <option value="Closed" <?php if($job['status']=='Closed') echo 'selected'; ?>>Closed</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Applications -->
    <div class="card mt-4">
        <div class="card-header">All Applications</div>
        <div class="card-body">
            <table class="table table-hover">
                <thead><tr><th>Applicant</th><th>Job</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($app = $applications->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $app['name']; ?></td>
                        <td><?php echo $app['title']; ?></td>
                        <td><span class="badge bg-<?php echo strtolower($app['status']); ?>"><?php echo $app['status']; ?></span></td>
                        <td>
                            <form method="POST" class="d-flex">
                                <input type="hidden" name="app_id" value="<?php echo $app['application_id']; ?>">
                                <select name="app_status" class="form-select form-select-sm me-1">
                                    <option value="Pending" <?php if($app['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Reviewed" <?php if($app['status']=='Reviewed') echo 'selected'; ?>>Reviewed</option>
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
    </div>
</body>
</html>