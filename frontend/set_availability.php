<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $availability = $_POST['availability'];
    $conn->query("UPDATE users SET interview_availability='$availability' WHERE user_id=$user_id");
    $success = "Availability updated!";
}

$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Set Interview Availability - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">📅 Interview Availability</h2>
                        
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">When are you available for interviews?</label>
                                <textarea name="availability" class="form-control" rows="4" placeholder="e.g., Weekdays after 2pm, Weekends anytime, etc."><?php echo $user['interview_availability'] ?? ''; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Availability</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>