<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        header("Location: ../frontend/login1.html?error=Email and password required");
        exit();
    }
    
    // Also allow login with phone number
    $sql = "SELECT * FROM users WHERE email='$email' OR phone='$email'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['name'];
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'] ?? '';
            $_SESSION['role'] = $user['role'];
            $_SESSION['logged_in'] = true;
            
            // Log login activity
            $conn->query("INSERT INTO activity_logs (user_id, action, details) VALUES (" . $user['user_id'] . ", 'login', 'User logged in')");
            
            if ($user['role'] == 'admin') {
                header("Location: ../frontend/admin1.php");
            } elseif ($user['role'] == 'hr') {
                header("Location: ../frontend/hr1.php");
            } else {
                header("Location: ../frontend/index.php");
            }
            exit();
        } else {
            header("Location: ../frontend/login1.html?error=Invalid password");
            exit();
        }
    } else {
        header("Location: ../frontend/login1.html?error=User not found");
        exit();
    }
} else {
    header("Location: ../frontend/login1.html");
    exit();
}
?>