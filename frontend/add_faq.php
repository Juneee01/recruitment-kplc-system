<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: login1.html");
    exit();
}
include '../backend/db_connect.php';

// Delete FAQ
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM faqs WHERE id=$id");
    header("Location: admin_faq.php?success=FAQ deleted");
    exit();
}

// Toggle status
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn->query("UPDATE faqs SET status = IF(status='active', 'inactive', 'active') WHERE id=$id");
    header("Location: admin_faq.php?success=FAQ status updated");
    exit();
}

$faqs = $conn->query("SELECT * FROM faqs ORDER BY order_by ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage FAQs - KPLC Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">⚡ KPLC Admin</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin1.php">Dashboard</a>
                <a class="nav-link active" href="admin_faq.php">Manage FAQs</a>
                <a class="nav-link" href="../backend/logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5 pt-5">
        <h2 class="text-center mb-4"><i class="bi bi-question-circle"></i> Manage FAQs</h2>
        
        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['success']); ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">❌ <?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Add New FAQ</div>
            <div class="card-body">
                <form action="../backend/add_faq.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Question</label>
                        <input type="text" name="question" class="form-control" placeholder="Enter question" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Answer</label>
                        <textarea name="answer" class="form-control" rows="4" placeholder="Enter answer" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order</label>
                        <input type="number" name="order_by" class="form-control" placeholder="Order number" value="0">
                    </div>
                    <button type="submit" class="btn btn-success">Add FAQ</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">Existing FAQs</div>
            <div class="card-body">
                <?php if($faqs && $faqs->num_rows > 0): ?>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question</th>
                                <th>Status</th>
                                <th>Order</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; while($faq = $faqs->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td><?php echo htmlspecialchars(substr($faq['question'], 0, 50)); ?>...</td>
                                    <td>
                                        <span class="badge bg-<?php echo $faq['status']=='active'?'success':'secondary'; ?>">
                                            <?php echo $faq['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $faq['order_by']; ?></td>
                                    <td>
                                        <a href="admin_faq.php?toggle=<?php echo $faq['id']; ?>" class="btn btn-sm btn-warning">
                                            Toggle
                                        </a>
                                        <a href="admin_faq.php?delete=<?php echo $faq['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No FAQs added yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>