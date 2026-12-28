<?php
session_start();
include 'db_connect.php';

// Only admin can add FAQs
if (!isset($_SESSION['user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../frontend/login1.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);
    $order_by = intval($_POST['order_by'] ?? 0);
    
    $sql = "INSERT INTO faqs (question, answer, order_by) VALUES ('$question', '$answer', $order_by)";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: ../frontend/admin1.php?success=FAQ added successfully");
    } else {
        header("Location: ../frontend/admin1.php?error=Failed to add FAQ");
    }
    exit();
}
?>