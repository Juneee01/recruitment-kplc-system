<?php
session_start();

// Check if logged in and is admin
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login1.html");
    exit();
}

include '../backend/db_connect.php';

// Handle user role update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'], $_POST['role'])) {
    $user_id = intval($_POST['user_id']);
    $role = $conn->real_escape_string($_POST['role']);
    $conn->query("UPDATE users SET role='$role' WHERE user_id=$user_id");
    header("Location: admin1.php?success=User role updated");
    exit();
}

// Get statistics with error checking
$total_users = 0;
$total_jobs = 0;
$total_apps = 0;
$pending_apps = 0;

$result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($result) {
    $total_users = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM jobs");
if ($result) {
    $total_jobs = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM applications");
if ($result) {
    $total_apps = $result->fetch_assoc()['count'];
}

$result = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status='Pending'");
if ($result) {
    $pending_apps = $result->fetch_assoc()['count'];
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .dashboard-container { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .stat-card { background: #f8f9fa; border-radius: 10px; padding: 20px; text-align: center; border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: #2a5f8f; }
        .stat-card .label { color: #6c757d; font-weight: 500; }
        .navbar-brand { font-weight: 700; }
        .table th { background: #2a5f8f; color: white; }
    </style>
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><span class="nav-link text-light">Welcome, <?php echo $_SESSION['user']; ?>!</span></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admin1.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="../backend/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-container">
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    ✅ <?php echo htmlspecialchars($_GET['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <h2 class="text-center mb-4">👑 Admin Dashboard</h2>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="number"><?php echo $total_users; ?></div>
                        <div class="label">Total Users</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #28a745;">
                        <div class="number" style="color: #28a745;"><?php echo $total_jobs; ?></div>
                        <div class="label">Total Jobs</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #ffc107;">
                        <div class="number" style="color: #ffc107;"><?php echo $total_apps; ?></div>
                        <div class="label">Applications</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card" style="border-left-color: #17a2b8;">
                        <div class="number" style="color: #17a2b8;"><?php echo $pending_apps; ?></div>
                        <div class="label">Pending Review</div>
                    </div>
                </div>
            </div>

            <!-- User Management -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">👥 Manage Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($users && $users->num_rows > 0): ?>
                                    <?php while($user = $users->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $user['user_id']; ?></td>
                                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $user['role']=='admin'?'danger':
                                                    ($user['role']=='hr'?'warning':'secondary'); 
                                                ?>">
                                                    <?php echo $user['role']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" class="d-flex">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">
                                                    <select name="role" class="form-select form-select-sm me-1" style="width: auto;">
                                                        <option value="applicant" <?php if($user['role']=='applicant') echo 'selected'; ?>>Applicant</option>
                                                        <option value="hr" <?php if($user['role']=='hr') echo 'selected'; ?>>HR</option>
                                                        <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2026 KPLC Admin Dashboard. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>