<?php
session_start();
include '../backend/db_connect.php';

$sql = "SELECT * FROM jobs WHERE status='Open' ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KPLC Recruitment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#jobs">Vacancies</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Admin</a></li>
                        <?php endif; ?>
                        <?php if($_SESSION['role'] == 'hr'): ?>
                            <li class="nav-item"><a class="nav-link" href="hr_dashboard.php">HR</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-light me-2" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="btn btn-warning" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="hero text-center mt-5 pt-5">
        <div class="container py-5">
            <h1 class="display-3 fw-bold">Powering Careers at KPLC</h1>
            <p class="lead">Join us in lighting up Kenya’s future.</p>
            <a href="#jobs" class="btn btn-primary btn-lg">View Jobs</a>
            <a href="register.php" class="btn btn-success btn-lg ms-2">Apply Now</a>
        </div>
    </section>

    <!-- Jobs Section -->
    <section class="container my-5" id="jobs">
        <h2 class="text-center mb-4">Current Vacancies</h2>
        <div class="row">
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($job = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 job-card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($job['title']); ?></h5>
                                <p class="card-text"><?php echo substr(htmlspecialchars($job['description']), 0, 100) . '...'; ?></p>
                                <p class="text-muted small">Closes: <?php echo $job['closing_date'] ?? 'N/A'; ?></p>
                                <?php if(isset($_SESSION['user'])): ?>
                                    <form action="../backend/apply.php" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                        <div class="mb-2">
                                            <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Apply Now</button>
                                    </form>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-primary btn-sm w-100">Login to Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12"><p class="text-center">No open positions at the moment. Please check back later.</p></div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-5">
        <p class="mb-0">&copy; 2026 KPLC Recruitment. All rights reserved.</p>
    </footer>
</body>
</html>