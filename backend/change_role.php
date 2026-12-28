<?php
include 'db_connect.php';

$user_id = $_POST['user_id'];
$new_role = $_POST['role'];

$sql = "UPDATE users SET role='$new_role' WHERE user_id='$user_id'";

if ($conn->query($sql) === TRUE) {
  echo "User role updated successfully!";
} else {
  echo "Error updating role.";
}

$conn->close();
?>
