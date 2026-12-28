<?php
session_start();
include '../backend/db_connect.php';

// =============================================
// Get all open jobs
// =============================================
$jobs = $conn->query("SELECT * FROM jobs WHERE status='Open' ORDER BY created_at DESC");
$job_count = ($jobs && $jobs->num_rows > 0) ? $jobs->num_rows : 0;

// =============================================
// Get featured jobs (latest 6)
// =============================================
$featured_jobs = $conn->query("SELECT * FROM jobs WHERE status='Open' ORDER BY created_at DESC LIMIT 6");

// =============================================
// Get departments for filter
// =============================================
$departments = $conn->query("SELECT DISTINCT department FROM jobs WHERE department IS NOT NULL AND department != ''");

// =============================================
// Get open attachment opportunities
// =============================================
$attachments = $conn->query("
    SELECT * FROM attachment_opportunities 
    WHERE status='Open' AND application_deadline >= CURDATE() 
    ORDER BY created_at DESC 
    LIMIT 3
");
$attachment_count = $conn->query("SELECT COUNT(*) as count FROM attachment_opportunities WHERE status='Open' AND application_deadline >= CURDATE()")->fetch_assoc()['count'];

// =============================================
// Get user's saved jobs if logged in
// =============================================
$saved_jobs = [];
if (isset($_SESSION['user_id'])) {
    $saved = $conn->query("SELECT job_id FROM saved_jobs WHERE user_id=" . $_SESSION['user_id']);
    if ($saved) {
        while ($row = $saved->fetch_assoc()) {
            $saved_jobs[] = $row['job_id'];
        }
    }
}

// =============================================
// Get statistics
// =============================================
$total_apps = 0;
$apps_result = $conn->query("SELECT COUNT(*) as count FROM applications");
if ($apps_result) $total_apps = $apps_result->fetch_assoc()['count'];

$total_users = 0;
$users_result = $conn->query("SELECT COUNT(*) as count FROM users");
if ($users_result) $total_users = $users_result->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPLC Recruitment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero { background: linear-gradient(135deg, #1a3a5c 0%, #2a5f8f 100%); color: white; padding: 100px 0; margin-top: 56px; }
        .hero h1 { font-size: 3.5rem; font-weight: 700; }
        .hero .subtitle { font-size: 1.2rem; opacity: 0.9; }
        .hero .btn-hero { padding: 12px 40px; border-radius: 50px; font-weight: 600; transition: transform 0.3s; }
        .hero .btn-hero:hover { transform: translateY(-3px); }
        .hero .stats { margin-top: 40px; display: flex; justify-content: center; gap: 50px; }
        .hero .stats .stat-item { text-align: center; }
        .hero .stats .stat-number { font-size: 2.5rem; font-weight: 700; }
        .hero .stats .stat-label { font-size: 0.9rem; opacity: 0.8; }
        .job-card { border-left: 4px solid #2a5f8f; transition: transform 0.3s, box-shadow 0.3s; height: 100%; border-radius: 12px; }
        .job-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .job-card .job-title { color: #1a3a5c; font-weight: 600; }
        .job-card .job-meta { font-size: 0.85rem; color: #6c757d; }
        .job-card .job-meta i { margin-right: 5px; }
        .job-card .badge-save { cursor: pointer; transition: color 0.3s; color: #6c757d; }
        .job-card .badge-save:hover { color: #ffc107; }
        .job-card .badge-save.saved { color: #ffc107; }
        .feature-card { text-align: center; padding: 30px 20px; border-radius: 12px; transition: transform 0.3s; height: 100%; }
        .feature-card:hover { transform: translateY(-5px); }
        .feature-card .feature-icon { font-size: 3rem; color: #2a5f8f; margin-bottom: 15px; }
        .attachment-card { border-left: 4px solid #28a745; transition: transform 0.3s; height: 100%; border-radius: 12px; }
        .attachment-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .footer { background: #1a2a3a; color: #ccc; padding: 40px 0; }
        .footer a { color: #8ab4f8; text-decoration: none; transition: color 0.3s; }
        .footer a:hover { color: #fff; }
        .footer .footer-heading { color: #fff; font-weight: 600; margin-bottom: 15px; }
        .navbar-brand { font-weight: 700; }
        .job-count { background: #2a5f8f; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; }
        .attachment-count { background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; }
        .btn-primary { background: #2a5f8f; border: none; }
        .btn-primary:hover { background: #1a3a5c; }
        .btn-success { background: #1e7e34; border: none; }
        .btn-success:hover { background: #146c2a; }
        .section-title { color: #1a3a5c; font-weight: 700; margin-bottom: 20px; }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .hero .stats { gap: 20px; flex-wrap: wrap; }
            .hero .stats .stat-number { font-size: 1.8rem; }
        }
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
                    <li class="nav-item"><a class="nav-link" href="#jobs">Vacancies</a></li>
                    <li class="nav-item"><a class="nav-link" href="attachments.php">Attachments</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#process">Process</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    <?php if(isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="my_applications.php">My Applications</a></li>
                        <li class="nav-item"><a class="nav-link" href="my_attachments.php">My Attachments</a></li>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            <li class="nav-item"><a class="nav-link" href="admin1.php">Admin Panel</a></li>
                        <?php endif; ?>
                        <?php if($_SESSION['role'] == 'hr'): ?>
                            <li class="nav-item"><a class="nav-link" href="hr1.php">HR Dashboard</a></li>
                        <?php endif; ?>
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
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-3 fw-bold">Powering Careers at KPLC</h1>
            <p class="subtitle">Join us in lighting up Kenya's future. Explore opportunities and build your career.</p>
            <div class="mt-4">
                <a href="#jobs" class="btn btn-primary btn-hero me-2"><i class="bi bi-search"></i> View Jobs</a>
                <a href="attachments.php" class="btn btn-success btn-hero me-2"><i class="bi bi-mortarboard"></i> Attachment</a>
                <a href="register1.html" class="btn btn-warning btn-hero"><i class="bi bi-person-plus"></i> Apply Now</a>
            </div>
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number"><?php echo $job_count; ?></div>
                    <div class="stat-label">Open Positions</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $attachment_count; ?></div>
                    <div class="stat-label">Attachment Slots</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_apps; ?></div>
                    <div class="stat-label">Applications</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-label">Registered Users</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container my-5">
        <h2 class="text-center section-title">Why Join KPLC?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="feature-icon"><i class="bi bi-trophy"></i></div>
                    <h5>Career Growth</h5>
                    <p class="text-muted">Opportunities for professional development and career advancement.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="feature-icon"><i class="bi bi-people"></i></div>
                    <h5>Great Culture</h5>
                    <p class="text-muted">Inclusive, diverse, and supportive work environment.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card feature-card">
                    <div class="feature-icon"><i class="bi bi-lightbulb"></i></div>
                    <h5>Meaningful Work</h5>
                    <p class="text-muted">Contribute to powering Kenya's future and making a difference.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Listings -->
    <section class="container my-5" id="jobs">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><i class="bi bi-briefcase"></i> Current Vacancies</h2>
            <span class="job-count"><?php echo $job_count; ?> Open Positions</span>
        </div>
        
        <!-- Search/Filter -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="input-group">
                    <input type="text" id="jobSearch" class="form-control" placeholder="Search jobs by title, department..." onkeyup="filterJobs()">
                    <button class="btn btn-primary" onclick="filterJobs()"><i class="bi bi-search"></i> Search</button>
                </div>
            </div>
            <div class="col-md-4">
                <select id="departmentFilter" class="form-select" onchange="filterJobs()">
                    <option value="">All Departments</option>
                    <?php if($departments): ?>
                        <?php while($dept = $departments->fetch_assoc()): ?>
                            <option value="<?php echo $dept['department']; ?>"><?php echo $dept['department']; ?></option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>
            </div>
        </div>
        
        <div class="row" id="jobContainer">
            <?php if($featured_jobs && $featured_jobs->num_rows > 0): ?>
                <?php while($job = $featured_jobs->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4 job-item" 
                         data-title="<?php echo strtolower($job['title']); ?>" 
                         data-department="<?php echo strtolower($job['department'] ?? ''); ?>">
                        <div class="card h-100 job-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h5 class="card-title job-title"><?php echo htmlspecialchars($job['title']); ?></h5>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <a href="../backend/save_job.php?job_id=<?php echo $job['job_id']; ?>" class="badge-save <?php echo in_array($job['job_id'], $saved_jobs) ? 'saved' : ''; ?>" title="Save Job">
                                            <i class="bi bi-bookmark<?php echo in_array($job['job_id'], $saved_jobs) ? '-fill' : ''; ?>"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($job['description']), 0, 100); ?>...</p>
                                <div class="job-meta">
                                    <p class="mb-1"><i class="bi bi-building"></i> <?php echo $job['department'] ?? 'N/A'; ?></p>
                                    <p class="mb-1"><i class="bi bi-clock"></i> <?php echo $job['experience'] ?? 'N/A'; ?></p>
                                    <p class="mb-1"><i class="bi bi-calendar"></i> <?php echo $job['closing_date'] ?? 'N/A'; ?></p>
                                </div>
                                
                                <?php if(isset($_SESSION['user'])): ?>
                                    <form action="../backend/apply.php" method="POST" enctype="multipart/form-data" class="mt-2">
                                        <input type="hidden" name="job_id" value="<?php echo $job['job_id']; ?>">
                                        <div class="mb-2">
                                            <input type="file" name="cv" class="form-control form-control-sm" accept=".pdf,.doc,.docx" required>
                                            <small class="text-muted">Upload CV (PDF, DOC, DOCX)</small>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-sm w-100">Apply Now</button>
                                    </form>
                                <?php else: ?>
                                    <a href="login1.html" class="btn btn-outline-primary btn-sm w-100 mt-2">Login to Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5><i class="bi bi-info-circle"></i> No open positions at the moment.</h5>
                        <p>Please check back later for new opportunities.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Attachment Opportunities Section -->
    <section class="container my-5" id="attachments">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="section-title"><i class="bi bi-mortarboard"></i> Industrial Attachment</h2>
            <span class="attachment-count"><?php echo $attachment_count; ?> Open Slots</span>
        </div>
        
        <div class="row">
            <?php if($attachments && $attachments->num_rows > 0): ?>
                <?php while($att = $attachments->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 attachment-card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($att['title']); ?></h5>
                                <p class="card-text text-muted small"><?php echo substr(htmlspecialchars($att['description']), 0, 100); ?>...</p>
                                <p class="text-muted small"><i class="bi bi-building"></i> <strong>Department:</strong> <?php echo $att['department'] ?? 'N/A'; ?></p>
                                <p class="text-muted small"><i class="bi bi-people"></i> <strong>Slots:</strong> <?php echo $att['slots']; ?></p>
                                <p class="text-muted small"><i class="bi bi-clock"></i> <strong>Deadline:</strong> <?php echo date('M d, Y', strtotime($att['application_deadline'])); ?></p>
                                <?php if(isset($_SESSION['user'])): ?>
                                    <a href="apply_attachment.php?id=<?php echo $att['id']; ?>" class="btn btn-success btn-sm w-100">Apply for Attachment</a>
                                <?php else: ?>
                                    <a href="login1.html" class="btn btn-outline-success btn-sm w-100">Login to Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5>No attachment opportunities available at the moment.</h5>
                        <p>Please check back later.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-3">
            <a href="attachments.php" class="btn btn-outline-success">View All Attachment Opportunities <i class="bi bi-arrow-right"></i></a>
        </div>
    </section>

    <!-- About Section -->
    <section class="container my-5" id="about">
        <div class="row">
            <div class="col-md-6">
                <h2 class="section-title"><i class="bi bi-info-circle"></i> About KPLC</h2>
                <p>Kenya Power and Lighting Company (KPLC) is the leading electricity distribution company in Kenya, committed to providing reliable and affordable power to all Kenyans.</p>
                <p>Join our team of professionals who are passionate about powering Kenya's future and making a difference in people's lives.</p>
                <a href="faq.php" class="btn btn-outline-primary"><i class="bi bi-question-circle"></i> View FAQ</a>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h4><i class="bi bi-check-circle-fill text-success"></i> Why Work With Us?</h4>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check text-success"></i> Competitive compensation and benefits</li>
                            <li><i class="bi bi-check text-success"></i> Career growth and development opportunities</li>
                            <li><i class="bi bi-check text-success"></i> Inclusive and diverse work environment</li>
                            <li><i class="bi bi-check text-success"></i> Work on meaningful projects</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recruitment Process -->
    <section class="container my-5" id="process">
        <h2 class="text-center section-title"><i class="bi bi-arrow-repeat"></i> Recruitment Process</h2>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="display-1 text-primary">1</div>
                        <h5><i class="bi bi-file-earmark-text"></i> Submit Application</h5>
                        <p class="text-muted">Complete your profile and apply</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="display-1 text-primary">2</div>
                        <h5><i class="bi bi-search"></i> Shortlisting</h5>
                        <p class="text-muted">Your application is reviewed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="display-1 text-primary">3</div>
                        <h5><i class="bi bi-person-check"></i> Interview</h5>
                        <p class="text-muted">Selected candidates are invited</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="display-1 text-primary">4</div>
                        <h5><i class="bi bi-handshake"></i> Offer & Onboarding</h5>
                        <p class="text-muted">Successful candidates get offers</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Preview -->
    <section class="container my-5 bg-light p-4 rounded">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3><i class="bi bi-question-circle text-primary"></i> Frequently Asked Questions</h3>
                <p class="text-muted">Find answers to common questions about our recruitment process.</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="faq.php" class="btn btn-primary">View All FAQs <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container my-5" id="contact">
        <div class="row">
            <div class="col-md-6">
                <h2 class="section-title"><i class="bi bi-envelope"></i> Contact Us</h2>
                <p>Have questions? Reach out to our HR team.</p>
                <form>
                    <div class="mb-3">
                        <input type="text" class="form-control" placeholder="Your Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" placeholder="Your Email Address" required>
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" rows="4" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <div class="card bg-light">
                    <div class="card-body">
                        <h4><i class="bi bi-info-circle"></i> HR Contact Information</h4>
                        <p><strong>Email:</strong> hr@kplc.co.ke</p>
                        <p><strong>Phone:</strong> +254 711 022 122</p>
                        <p><strong>Address:</strong> KPLC Headquarters, Nairobi, Kenya</p>
                        <p><strong>Working Hours:</strong> Mon-Fri, 8:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="footer-heading">Quick Links</h5>
                    <a href="index.php">Home</a><br>
                    <a href="#jobs">Vacancies</a><br>
                    <a href="attachments.php">Attachments</a><br>
                    <a href="faq.php">FAQ</a>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="footer-heading">About</h5>
                    <a href="#about">About KPLC</a><br>
                    <a href="#process">Recruitment Process</a><br>
                    <a href="#contact">Contact Us</a>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="footer-heading">Account</h5>
                    <a href="login1.html">Login</a><br>
                    <a href="register1.html">Register</a><br>
                    <a href="forgot_password.html">Forgot Password</a>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="mb-0">&copy; 2026 Kenya Power & Lighting Company. All rights reserved.</p>
            <small class="text-muted">Empowering Kenya through reliable energy and career growth.</small>
        </div>
    </footer>

    <script>
        // =============================================
        // Filter Jobs by Search and Department
        // =============================================
        function filterJobs() {
            const searchTerm = document.getElementById('jobSearch').value.toLowerCase();
            const department = document.getElementById('departmentFilter').value.toLowerCase();
            const jobs = document.querySelectorAll('.job-item');
            
            jobs.forEach(function(job) {
                const title = job.getAttribute('data-title') || '';
                const jobDepartment = job.getAttribute('data-department') || '';
                
                const matchesSearch = title.includes(searchTerm) || jobDepartment.includes(searchTerm);
                const matchesDepartment = department === '' || jobDepartment === department;
                
                if (matchesSearch && matchesDepartment) {
                    job.style.display = 'block';
                } else {
                    job.style.display = 'none';
                }
            });
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>