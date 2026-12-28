<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE user_id=$user_id")->fetch_assoc();

$opportunity_id = intval($_GET['id'] ?? 0);
$opportunity = null;

if ($opportunity_id > 0) {
    $opportunity = $conn->query("SELECT * FROM attachment_opportunities WHERE id=$opportunity_id")->fetch_assoc();
}

// Get all open opportunities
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
    <title>Apply for Attachment - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .apply-container { max-width: 800px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
        .form-label { font-weight: 600; color: #1a3a5c; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="attachments.php">Attachments</a>
                <a class="nav-link" href="my_attachments.php">My Attachments</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="apply-container">
            <h2 class="text-center mb-4"><i class="bi bi-file-earmark-text"></i> Apply for Industrial Attachment</h2>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
            <?php endif; ?>

            <?php if($opportunity): ?>
                <div class="alert alert-info">
                    <h5><i class="bi bi-info-circle"></i> <?php echo htmlspecialchars($opportunity['title']); ?></h5>
                    <p class="mb-1"><strong>Department:</strong> <?php echo $opportunity['department'] ?? 'N/A'; ?></p>
                    <p class="mb-1"><strong>Slots:</strong> <?php echo $opportunity['slots']; ?></p>
                    <p class="mb-1"><strong>Duration:</strong> <?php echo date('M d, Y', strtotime($opportunity['start_date'])); ?> - <?php echo date('M d, Y', strtotime($opportunity['end_date'])); ?></p>
                    <p class="mb-0"><strong>Deadline:</strong> <?php echo date('M d, Y', strtotime($opportunity['application_deadline'])); ?></p>
                </div>
            <?php endif; ?>

            <form action="../backend/submit_attachment.php" method="POST" enctype="multipart/form-data">
                
                <!-- Select Opportunity -->
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-briefcase"></i> Select Attachment Opportunity <span class="text-danger">*</span></label>
                    <select name="opportunity_id" class="form-select" required>
                        <option value="">-- Select Opportunity --</option>
                        <?php while($opp = $opportunities->fetch_assoc()): ?>
                            <option value="<?php echo $opp['id']; ?>" <?php if($opportunity_id == $opp['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($opp['title']); ?> - <?php echo $opp['department']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Personal Information -->
                <h5 class="mt-4 mb-3"><i class="bi bi-person"></i> Personal Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="e.g., 0712345678">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department Preference</label>
                        <input type="text" name="department_preference" class="form-control" placeholder="e.g., IT, Engineering, HR">
                    </div>
                </div>

                <!-- Academic Information -->
                <h5 class="mt-4 mb-3"><i class="bi bi-book"></i> Academic Information</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Institution <span class="text-danger">*</span></label>
                        <input type="text" name="institution" class="form-control" placeholder="e.g., Technical University of Mombasa" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Course <span class="text-danger">*</span></label>
                        <input type="text" name="course" class="form-control" placeholder="e.g., Diploma in ICT" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year of Study <span class="text-danger">*</span></label>
                        <select name="year_of_study" class="form-select" required>
                            <option value="">Select Year</option>
                            <option value="Year 1">Year 1</option>
                            <option value="Year 2">Year 2</option>
                            <option value="Year 3">Year 3</option>
                            <option value="Year 4">Year 4</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Attachment Duration <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="date" name="start_date" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <input type="date" name="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents -->
                <h5 class="mt-4 mb-3"><i class="bi bi-paperclip"></i> Documents</h5>
                
                <div class="mb-3">
                    <label class="form-label">Upload CV <span class="text-danger">*</span></label>
                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
                    <div class="form-text">Upload your CV (PDF, DOC, DOCX)</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cover Letter</label>
                    <textarea name="cover_letter" class="form-control" rows="5" placeholder="Tell us why you want to do your attachment at KPLC..."></textarea>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">I confirm that the information provided is accurate.</label>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-send"></i> Submit Application
                </button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>