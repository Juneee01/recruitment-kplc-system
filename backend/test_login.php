<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    echo "<h2>Login Debug</h2>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . $password . "<br><br>";
    
    // Check if user exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "User found: " . $user['name'] . "<br>";
        echo "Role: " . $user['role'] . "<br>";
        echo "Password hash: " . $user['password'] . "<br><br>";
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            echo "<span style='color:green;'>✅ Password MATCHES!</span><br>";
            
            $_SESSION['user'] = $user['name'];
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            echo "<p>Login successful! Redirecting...</p>";
            echo "<script>setTimeout(function(){ window.location.href='../frontend/index.html'; }, 2000);</script>";
        } else {
            echo "<span style='color:red;'>❌ Password does NOT match!</span><br>";
            echo "Please reset your password.";
        }
    } else {
        echo "<span style='color:red;'>❌ User not found!</span><br>";
        echo "<a href='../frontend/register1.html'>Register here</a>";
    }
    
    $conn->close();
}
?>