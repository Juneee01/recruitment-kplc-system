<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'hr') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

// Get all shortlisted candidates
$candidates = $conn->query("
    SELECT a.application_id, u.name, u.email, u.phone, j.title, a.status 
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.status='Shortlisted'
    ORDER BY a.created_at DESC
");

// Get all scheduled interviews
$interviews = $conn->query("
    SELECT i.*, u.name, u.email, u.phone, j.title 
    FROM interview_schedules i
    JOIN applications a ON i.application_id = a.application_id
    JOIN users u ON a.user_id = u.user_id
    JOIN jobs j ON a.job_id = j.job_id
    ORDER BY i.interview_date DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Interview - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .schedule-container { max-width: 1200px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-confirmed { background: #28a745; color: white; }
        .bg-completed { background: #17a2b8; color: white; }
        .bg-cancelled { background: #dc3545; color: white; }
        .table th { background: #2a5f8f; color: white; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC HR</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="hr1.php">Dashboard</a>
                <a class="nav-link active" href="schedule_interview.php">Schedule Interview</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="schedule-container">
            <h2 class="text-center mb-4"><i class="bi bi-calendar-event"></i> Interview Scheduling</h2>

            <!-- Schedule New Interview -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Schedule New Interview</h5>
                </div>
                <div class="card-body">
                    <?php if($candidates && $candidates->num_rows > 0): ?>
                        <form action="../backend/schedule_interview.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Candidate</label>
                                    <select name="application_id" class="form-select" required>
                                        <option value="">-- Select Candidate --</option>
                                        <?php while($cand = $candidates->fetch_assoc()): ?>
                                            <option value="<?php echo $cand['application_id']; ?>">
                                                <?php echo htmlspecialchars($cand['name']); ?> - <?php echo htmlspecialchars($cand['title']); ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Interview Date</label>
                                    <input type="date" name="interview_date" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Interview Time</label>
                                    <input type="time" name="interview_time" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Interview Type</label>
                                    <select name="interview_type" class="form-select">
                                        <option value="In-person">In-person</option>
                                        <option value="Virtual (Zoom)">Virtual (Zoom)</option>
                                        <option value="Virtual (Google Meet)">Virtual (Google Meet)</option>
                                        <option value="Phone">Phone</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Location / Meeting Link</label>
                                    <input type="text" name="interview_location" class="form-control" placeholder="Office address or Zoom/Google Meet link" required>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="2" placeholder="Any additional instructions for the candidate..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="bi bi-calendar-plus"></i> Schedule Interview
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info text-center">
                            <h5><i class="bi bi-info-circle"></i> No Shortlisted Candidates</h5>
                            <p>Shortlist candidates first before scheduling interviews.</p>
                            <a href="shortlist.php" class="btn btn-primary">Go to Shortlist</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Upcoming Interviews -->
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Scheduled Interviews</h5>
                </div>
                <div class="card-body">
                    <?php if($interviews && $interviews->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Candidate</th>
                                        <th>Contact</th>
                                        <th>Job</th>
                                        <th>Date & Time</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1; while($interview = $interviews->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $i++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($interview['name']); ?></strong></td>
                                            <td>
                                                <small>
                                                    <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($interview['email']); ?><br>
                                                    <i class="bi bi-phone"></i> <?php echo htmlspecialchars($interview['phone'] ?? 'N/A'); ?>
                                                </small>
                                            </td>
                                            <td><?php echo htmlspecialchars($interview['title']); ?></td>
                                            <td>
                                                <strong><?php echo date('M d, Y', strtotime($interview['interview_date'])); ?></strong><br>
                                                <small><?php echo $interview['interview_time']; ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?php echo $interview['interview_type'] ?? 'In-person'; ?></span>
                                            </td>
                                            <td>
                                                <span class="status-badge bg-<?php echo strtolower($interview['status']); ?>">
                                                    <?php echo $interview['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form action="../backend/update_interview.php" method="POST" class="d-flex">
                                                    <input type="hidden" name="interview_id" value="<?php echo $interview['id']; ?>">
                                                    <select name="status" class="form-select form-select-sm me-1">
                                                        <option value="Pending" <?php if($interview['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                                        <option value="Confirmed" <?php if($interview['status']=='Confirmed') echo 'selected'; ?>>Confirmed</option>
                                                        <option value="Completed" <?php if($interview['status']=='Completed') echo 'selected'; ?>>Completed</option>
                                                        <option value="Cancelled" <?php if($interview['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                </form>
                                                <a href="../backend/send_interview_reminder.php?id=<?php echo $interview['id']; ?>" class="btn btn-sm btn-warning mt-1">Reminder</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No interviews scheduled yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>