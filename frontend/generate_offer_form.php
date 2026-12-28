<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$app_id = intval($_GET['id'] ?? 0);

// Get application details
$candidate = $conn->query("
    SELECT a.*, u.name, u.email, u.phone, j.title, j.department 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.application_id=$app_id AND a.status='Shortlisted'
")->fetch_assoc();

if (!$candidate) {
    header("Location: hr1.php?error=Candidate not found or not shortlisted");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Offer Letter - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .offer-container { max-width: 800px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
        .candidate-info { background: #f8f9fa; padding: 15px; border-radius: 8px; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC HR</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="hr1.php">Dashboard</a>
                <a class="nav-link active" href="generate_offer_form.php?id=<?php echo $app_id; ?>">Generate Offer</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="offer-container">
            <h2 class="text-center mb-4"><i class="bi bi-file-earmark-text"></i> Generate Offer Letter</h2>

            <!-- Candidate Info -->
            <div class="candidate-info mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-person"></i> Name:</strong> <?php echo htmlspecialchars($candidate['name']); ?></p>
                        <p><strong><i class="bi bi-envelope"></i> Email:</strong> <?php echo htmlspecialchars($candidate['email']); ?></p>
                        <p><strong><i class="bi bi-phone"></i> Phone:</strong> <?php echo htmlspecialchars($candidate['phone'] ?? 'N/A'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-briefcase"></i> Position:</strong> <?php echo htmlspecialchars($candidate['title']); ?></p>
                        <p><strong><i class="bi bi-building"></i> Department:</strong> <?php echo htmlspecialchars($candidate['department'] ?? 'N/A'); ?></p>
                        <p><strong><i class="bi bi-star"></i> Status:</strong> <?php echo $candidate['status']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Offer Form -->
            <form action="../backend/generate_offer.php" method="POST">
                <input type="hidden" name="application_id" value="<?php echo $app_id; ?>">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-briefcase"></i> Position</label>
                        <input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($candidate['title']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-calendar3"></i> Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+2 weeks')); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-currency-dollar"></i> Monthly Salary (KSh)</label>
                        <input type="number" name="salary" class="form-control" placeholder="Enter salary amount" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="bi bi-tags"></i> Offer Number</label>
                        <input type="text" class="form-control" value="KPLC/OF/<?php echo date('Y'); ?>/<?php echo str_pad($app_id, 4, '0', STR_PAD_LEFT); ?>" disabled>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label"><i class="bi bi-sticky"></i> Additional Notes</label>
                        <textarea name="offer_notes" class="form-control" rows="3" placeholder="Any additional information for the candidate..."></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="send_email" class="form-check-input" id="send_email" checked>
                            <label class="form-check-label" for="send_email">
                                <i class="bi bi-envelope"></i> Send offer letter via email to candidate
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-file-earmark-text"></i> Generate Offer Letter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>