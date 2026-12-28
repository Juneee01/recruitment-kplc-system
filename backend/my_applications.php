<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../frontend/login1.html");
    exit();
}

$user = $_SESSION['user'];

$sql = "SELECT a.application_id, j.title AS job_title, j.qualifications, a.status, a.created_at
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        WHERE a.user = '$user'
        ORDER BY a.application_id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Applications</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2 class="text-center mb-4">My Applications</h2>
  <?php if ($result && $result->num_rows > 0): ?>
    <table class="table table-bordered">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Job Title</th>
          <th>Qualifications</th>
          <th>Status</th>
          <th>Date Applied</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['application_id']; ?></td>
            <td><?php echo $row['job_title']; ?></td>
            <td><?php echo $row['qualifications']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-center">No applications yet.</p>
  <?php endif; ?>
</body>
</html>
