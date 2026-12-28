<?php
include 'db_connect.php';

$sql = "SELECT applications.application_id, users.name AS applicant_name, jobs.title AS job_title, applications.status
        FROM applications
        JOIN users ON applications.applicant_id = users.user_id
        JOIN jobs ON applications.job_id = jobs.job_id";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "<h2>Applications</h2>";
  echo "<table border='1'>
          <tr><th>ID</th><th>Applicant</th><th>Job</th><th>Status</th></tr>";
  while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$row['application_id']."</td>
            <td>".$row['applicant_name']."</td>
            <td>".$row['job_title']."</td>
            <td>".$row['status']."</td>
          </tr>";
  }
  echo "</table>";
} else {
  echo "No applications found.";
}

$conn->close();
?>
