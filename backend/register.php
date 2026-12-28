<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';

// Check if database columns exist and add phone column if not
$check_phone = $conn->query("SHOW COLUMNS FROM users LIKE 'phone'");
if ($check_phone->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL AFTER email");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $errors = array();
    
    // Validate name
    if (empty($name) || strlen($name) < 2) {
        $errors[] = "Name is required (minimum 2 characters)";
    }
    
    // Validate email
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Validate phone (optional but if provided, must be valid)
    if (!empty($phone) && !preg_match('/^[0-9]{10,15}$/', $phone)) {
        $errors[] = "Phone number must be 10-15 digits";
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Validate password confirmation
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // If there are errors, redirect back with error message
    if (!empty($errors)) {
        $error_msg = implode("\\n", $errors);
        header("Location: ../frontend/register1.html?error=" . urlencode($error_msg));
        exit();
    }
    
    // Check if email already exists
    $check_result = $conn->query("SELECT user_id FROM users WHERE email='$email'");
    if ($check_result && $check_result->num_rows > 0) {
        header("Location: ../frontend/register1.html?error=Email already registered");
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user with phone number
    $sql = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$hashed_password', 'applicant')";
    
    if ($conn->query($sql) === TRUE) {
        // Log registration activity
        $user_id = $conn->insert_id;
        $conn->query("INSERT INTO activity_logs (user_id, action, details) VALUES ($user_id, 'register', 'New user registered with phone: $phone')");
        
        header("Location: ../frontend/login1.html?registered=1");
        exit();
    } else {
        header("Location: ../frontend/register1.html?error=" . urlencode($conn->error));
        exit();
    }
} else {
    header("Location: ../frontend/register1.html");
    exit();
}
?>