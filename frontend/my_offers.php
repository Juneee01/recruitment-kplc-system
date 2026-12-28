<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

$user_id = $_SESSION['user_id'];

$offers = $conn->query("
    SELECT o.*, j.title, j.department 
    FROM offers o
    JOIN applications a ON o.application_id = a.application_id
    JOIN jobs j ON a.job_id = j.job_id
    WHERE a.user_id = $user_id
    ORDER BY o.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Offers - KPLC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background: #f4f6f9; }
        .container-custom { max-width: 1000px; margin: 80px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .offer-card { border-left: 4px solid #28a745; transition: transform 0.3s; }
        .offer-card:hover { transform: translateY(-3px); }
        .status-badge { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; }
        .bg-pending { background: #ffc107; color: #212529; }
        .bg-accepted { background: #28a745; color: white; }
        .bg-declined { background: #dc3545; color: white; }
        .navbar-brand { font-weight: 700; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Careers</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link active" href="my_offers.php">My Offers</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="container-custom">
            <h2 class="text-center mb-4"><i class="bi bi-file-earmark-text"></i> My Job Offers</h2>

            <?php if($offers && $offers->num_rows > 0): ?>
                <?php while($offer = $offers->fetch_assoc()): ?>
                    <div class="card mb-3 offer-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5><?php echo htmlspecialchars($offer['title']); ?></h5>
                                    <p class="text-muted small"><?php echo htmlspecialchars($offer['department']); ?></p>
                                </div>
                                <span class="status-badge bg-<?php echo strtolower($offer['status']); ?>">
                                    <?php echo $offer['status']; ?>
                                </span>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-4">
                                    <i class="bi bi-calendar3"></i>
                                    <strong>Start Date:</strong> <?php echo date('F d, Y', strtotime($offer['start_date'])); ?>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-currency-dollar"></i>
                                    <strong>Salary:</strong> KSh <?php echo number_format($offer['salary']); ?>
                                </div>
                                <div class="col-md-4">
                                    <i class="bi bi-file-text"></i>
                                    <strong>Offer #:</strong> <?php echo $offer['offer_number']; ?>
                                </div>
                            </div>
                            <?php if($offer['notes']): ?>
                                <div class="mt-2">
                                    <small class="text-muted"><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($offer['notes'])); ?></small>
                                </div>
                            <?php endif; ?>
                            <div class="mt-3">
                                <a href="../backend/offers/offer_<?php echo $offer['id']; ?>.html" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye"></i> View Offer
                                </a>
                                <a href="../backend/respond_offer.php?id=<?php echo $offer['id']; ?>&action=accept" class="btn btn-success btn-sm" onclick="return confirm('Accept this offer?')">
                                    <i class="bi bi-check-circle"></i> Accept
                                </a>
                                <a href="../backend/respond_offer.php?id=<?php echo $offer['id']; ?>&action=decline" class="btn btn-danger btn-sm" onclick="return confirm('Decline this offer?')">
                                    <i class="bi bi-x-circle"></i> Decline
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-info text-center">
                    <h5><i class="bi bi-info-circle"></i> No Offers Yet</h5>
                    <p>You don't have any job offers at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>