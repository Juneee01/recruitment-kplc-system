<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'hr') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $closing_date = $conn->real_escape_string($_POST['closing_date']);
    $posted_by = $_SESSION['user_id'];
    
    $sql = "INSERT INTO jobs (title, description, closing_date, posted_by) VALUES ('$title', '$description', '$closing_date', $posted_by)";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: ../frontend/hr1.html?success=Job posted");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>