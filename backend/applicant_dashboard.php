<?php
session_start();
if ($_SESSION['role'] != 'applicant') {
  header("Location: login.html");
  exit();
}
include '../backend/db_connect.php';

echo "<h2>Welcome Applicant</h2>";

// Show jobs dynamically
$sql = "SELECT * FROM jobs";
$result = $conn->query($sql);

echo "<h3>Available Jobs</h3>";
if ($result->num_rows > 0) {
  echo "<ul>";
  while($row = $result->fetch_assoc()) {
    echo "<li>".$row['title']." - ".$row['description']." (Closing: ".$row['closing_date'].") 
          <form action='../backend/apply.php' method='POST'>
            <input type='hidden' name='job_id' value='".$row['job_id']."'>
            <button type='submit'>Apply</button>
          </form>
          </li>";
  }
  echo "</ul>";
} else {
  echo "No jobs available.";
}
?>
