<?php
session_start();
include '../backend/db_connect.php';

$opportunities = $conn->query("
    SELECT * FROM attachment_opportunities 
    WHERE status='Open' AND application_deadline >= CURDATE() 
    ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Industrial Attachment - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-attachment { background: linear-gradient(135deg, #1a3a5c 0%, #2a5f8f 100%); color: white; padding: 80px 0; margin-top: 56px; }
        .opportunity-card { border-left: 4px solid #2a5f8f; transition: transform 0.3s; height: 100%; border-radius: 12px; }
        .opportunity-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
        .badge-open { background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; }
        .badge-closed { background: #6c757d; color: white; padding: 5px 15px; border-radius: 20px; }
        .deadline-badge { background: #ffc107; color: #212529; padding: 3px 10px; border-radius: 20px; font-size: 12px; }
        .footer { background: #1a2a3a; color: #ccc; padding: 40px 0; }
        .footer a { color: #8ab4f8; text-decoration: none; }
        .footer a:hover { color: #fff; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#jobs">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link active" href="attachments.php">Attachments</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_attachments.php">My Attachments</a></li>
                        <li class="nav-item"><a class="btn btn-outline-light btn-sm ms-2" href="../backend/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="btn btn-outline-light me-2" href="login1.html">Login</a></li>
                        <li class="nav-item"><a class="btn btn-warning" href="register1.html">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-attachment text-center">
        <div class="container">
            <h1 class="display-3 fw-bold">🎓 Industrial Attachment</h1>
            <p class="lead fs-4">Gain hands-on experience at Kenya Power and Lighting Company</p>
            <a href="#opportunities" class="btn btn-primary btn-lg px-4 me-2">View Opportunities</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="apply_attachment.php" class="btn btn-success btn-lg px-4">Apply Now</a>
            <?php else: ?>
                <a href="register1.html" class="btn btn-success btn-lg px-4">Register to Apply</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Opportunities Section -->
    <section class="container my-5" id="opportunities">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-briefcase"></i> Available Attachment Opportunities</h2>
            <span class="badge bg-primary"><?php echo $opportunities ? $opportunities->num_rows : 0; ?> Open</span>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if($opportunities && $opportunities->num_rows > 0): ?>
                <?php while($opp = $opportunities->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 opportunity-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title"><?php echo htmlspecialchars($opp['title']); ?></h5>
                                    <span class="badge-open">Open</span>
                                </div>
                                <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($opp['description']), 0, 120); ?>...</p>
                                <p class="text-muted small"><i class="bi bi-building"></i> <strong>Department:</strong> <?php echo $opp['department'] ?? 'N/A'; ?></p>
                                <p class="text-muted small"><i class="bi bi-people"></i> <strong>Slots:</strong> <?php echo $opp['slots']; ?></p>
                                <p class="text-muted small"><i class="bi bi-calendar"></i> <strong>Duration:</strong> <?php echo date('M d, Y', strtotime($opp['start_date'])); ?> - <?php echo date('M d, Y', strtotime($opp['end_date'])); ?></p>
                                <p class="text-muted small"><i class="bi bi-clock"></i> <strong>Deadline:</strong> <span class="deadline-badge"><?php echo date('M d, Y', strtotime($opp['application_deadline'])); ?></span></p>
                                
                                <?php if(isset($_SESSION['user'])): ?>
                                    <a href="apply_attachment.php?id=<?php echo $opp['id']; ?>" class="btn btn-primary btn-sm w-100">Apply Now</a>
                                <?php else: ?>
                                    <a href="login1.html" class="btn btn-outline-primary btn-sm w-100">Login to Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5><i class="bi bi-info-circle"></i> No Attachment Opportunities Available</h5>
                        <p>Please check back later for new opportunities.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Why Apply Section -->
    <section class="container my-5">
        <h2 class="text-center mb-4">Why Apply for Attachment at KPLC?</h2>
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h1 class="display-4 text-primary">💼</h1>
                        <h5>Hands-on Experience</h5>
                        <p class="text-muted">Work on real projects and gain practical skills</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h1 class="display-4 text-primary">👨‍🏫</h1>
                        <h5>Expert Mentorship</h5>
                        <p class="text-muted">Learn from experienced professionals</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h1 class="display-4 text-primary">📜</h1>
                        <h5>Certificate</h5>
                        <p class="text-muted">Receive an attachment completion certificate</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h1 class="display-4 text-primary">🚀</h1>
                        <h5>Career Growth</h5>
                        <p class="text-muted">Potential for future employment opportunities</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <p class="mb-0">&copy; 2026 Kenya Power & Lighting Company. All rights reserved.</p>
            <small class="text-muted">Empowering Kenya through reliable energy and career growth.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>