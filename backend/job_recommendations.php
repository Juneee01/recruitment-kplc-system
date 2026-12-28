<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login1.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user's skills from resume or applications
$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();
$resume = json_decode($user['resume_data'] ?? '{}', true);
$skills = explode(',', $resume['skills'] ?? '');

// Find matching jobs based on skills
$recommendations = [];
if (!empty($skills)) {
    $skill_conditions = [];
    foreach ($skills as $skill) {
        $skill = trim($skill);
        if (!empty($skill)) {
            $skill_conditions[] = "title LIKE '%$skill%' OR description LIKE '%$skill%'";
        }
    }
    
    if (!empty($skill_conditions)) {
        $sql = "SELECT * FROM jobs WHERE status='Open' AND (" . implode(' OR ', $skill_conditions) . ") ORDER BY created_at DESC LIMIT 5";
        $recommendations = $conn->query($sql);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Recommendations - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .recommendation-card { border-left: 4px solid #2a5f8f; transition: transform 0.3s; }
        .recommendation-card:hover { transform: translateY(-5px); }
        .match-badge { background: #28a745; color: white; padding: 2px 10px; border-radius: 20px; font-size: 12px; }
        .navbar-brand { font-weight: 700; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="job_recommendations.php">Recommendations</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <h2 class="text-center mb-4"><i class="bi bi-robot"></i> AI Job Recommendations</h2>
            <p class="text-center text-muted">Jobs matched to your skills and experience</p>

            <?php if(empty($skills) || empty(array_filter($skills))): ?>
                <div class="alert alert-info text-center">
                    <h5>📝 Complete Your Profile</h5>
                    <p>Add your skills in your profile to get personalized job recommendations.</p>
                    <a href="resume_builder.php" class="btn btn-primary">Update Resume</a>
                </div>
            <?php elseif($recommendations && $recommendations->num_rows > 0): ?>
                <div class="row">
                    <?php while($job = $recommendations->fetch_assoc()): ?>
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 recommendation-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5><?php echo htmlspecialchars($job['title']); ?></h5>
                                        <span class="match-badge"><i class="bi bi-check-circle"></i> Match</span>
                                    </div>
                                    <p class="text-muted small"><?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...</p>
                                    <p class="text-muted small">
                                        <i class="bi bi-building"></i> <?php echo $job['department'] ?? 'N/A'; ?>
                                    </p>
                                    <a href="index.php#jobs" class="btn btn-primary btn-sm w-100">Apply Now</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5>🔍 No Matches Found</h5>
                    <p>We couldn't find jobs matching your skills. Try updating your profile.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>