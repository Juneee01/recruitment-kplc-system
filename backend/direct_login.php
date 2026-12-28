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
        echo "✅ User found: " . $user['name'] . "<br>";
        echo "Role: " . $user['role'] . "<br><br>";
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            echo "<span style='color:green;font-size:20px;'>✅ Password MATCHES!</span><br>";
            
            $_SESSION['user'] = $user['name'];
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            echo "<p>Login successful! Redirecting...</p>";
            echo "<script>
                setTimeout(function(){ 
                    if ('" . $user['role'] . "' == 'admin') {
                        window.location.href='../frontend/admin1.php';
                    } else if ('" . $user['role'] . "' == 'hr') {
                        window.location.href='../frontend/hr1.html';
                    } else {
                        window.location.href='../frontend/index.html';
                    }
                }, 2000);
            </script>";
        } else {
            echo "<span style='color:red;font-size:20px;'>❌ Password does NOT match!</span><br>";
            echo "Password hash in DB: " . $user['password'] . "<br>";
            echo "<a href='../frontend/login1.html' class='btn btn-primary'>Try Again</a>";
        }
    } else {
        echo "<span style='color:red;font-size:20px;'>❌ User not found!</span><br>";
        echo "<a href='../frontend/register1.html' class='btn btn-success'>Register here</a>";
    }
    
    $conn->close();
}
?>