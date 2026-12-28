<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user'])) {
  header("Location: register.html");
  exit();
}

$user = $_SESSION['user'];
$job_id = $_POST['job_id'];
$cover_letter = $_POST['cover_letter'];

$sql = "INSERT INTO applications (user, job_id, cover_letter) VALUES ('$user', '$job_id', '$cover_letter')";
if($conn->query($sql) === TRUE) {
  echo "Application submitted successfully!";
} else {
  echo "Error: " . $conn->error;
}
?>
