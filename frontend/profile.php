<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_profile'])) {
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        
        $conn->query("UPDATE users SET name='$name', email='$email', phone='$phone' WHERE user_id=$user_id");
        $_SESSION['user'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        
        $success = "Profile updated successfully!";
        $user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
    }
    
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (password_verify($old_password, $user['password'])) {
            if ($new_password === $confirm_password && strlen($new_password) >= 6) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $conn->query("UPDATE users SET password='$hashed' WHERE user_id=$user_id");
                $success = "Password changed successfully!";
            } else {
                $error = "Passwords don't match or too short";
            }
        } else {
            $error = "Current password is incorrect";
        }
    }
    
    if (isset($_POST['update_alerts'])) {
        $job_alerts = isset($_POST['job_alerts']) ? 1 : 0;
        $conn->query("UPDATE users SET job_alerts=$job_alerts WHERE user_id=$user_id");
        $success = "Job alerts preference updated!";
        $user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .profile-container { max-width: 600px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="profile.php">Profile</a>
                <a class="nav-link" href="../backend/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-container">
            <h2 class="text-center mb-4"><i class="bi bi-person-circle"></i> My Profile</h2>
            
            <?php if(isset($success)): ?>
                <div class="alert alert-success">✅ <?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger">❌ <?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Profile Info -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">📝 Profile Information</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-person"></i> Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-phone"></i> Phone Number</label>
                            <input type="tel" name="phone" class="form-control" value="<?php echo $user['phone'] ?? ''; ?>" placeholder="Enter your phone number">
                            <div class="form-text">Enter a valid phone number (e.g., 0712345678)</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><i class="bi bi-shield-lock"></i> Role</label>
                            <input type="text" class="form-control" value="<?php echo ucfirst($user['role']); ?>" disabled>
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-primary w-100">Update Profile</button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark">🔑 Change Password</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                            <div class="form-text">Minimum 6 characters</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-warning w-100">Change Password</button>
                    </form>
                </div>
            </div>
            
            <!-- Job Alerts -->
            <div class="card">
                <div class="card-header bg-info text-white">🔔 Job Alerts</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="job_alerts" value="1" 
                                <?php echo $user['job_alerts'] ? 'checked' : ''; ?>>
                            <label class="form-check-label">Receive email notifications for new job opportunities</label>
                        </div>
                        <button type="submit" name="update_alerts" class="btn btn-info mt-3">Update Preference</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>