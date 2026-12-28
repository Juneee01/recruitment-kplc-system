<?php
include 'db_connect.php';

echo "<h2>Password Reset Tool</h2>";

// Check if users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if (!$table_check || $table_check->num_rows == 0) {
    echo "<p style='color:red;'>❌ Table 'users' does not exist!</p>";
    echo "<p>Please run the SQL script in phpMyAdmin first.</p>";
    exit();
}

// New password: admin123
$new_password = password_hash('admin123', PASSWORD_DEFAULT);

// Check if users exist
$check = $conn->query("SELECT * FROM users WHERE email IN ('admin@kplc.com', 'hr@kplc.com')");

if ($check && $check->num_rows > 0) {
    // Update existing users
    $sql = "UPDATE users SET password='$new_password' WHERE email IN ('admin@kplc.com', 'hr@kplc.com', 'applicant@kplc.com')";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Passwords updated to: <strong>admin123</strong></p>";
    }
} else {
    // Insert new users
    $sql = "INSERT INTO users (name, email, password, role) VALUES 
    ('Admin User', 'admin@kplc.com', '$new_password', 'admin'),
    ('HR Manager', 'hr@kplc.com', '$new_password', 'hr'),
    ('Applicant User', 'applicant@kplc.com', '$new_password', 'applicant')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>✅ Users created with password: <strong>admin123</strong></p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $conn->error . "</p>";
    }
}

// Show all users
$result = $conn->query("SELECT * FROM users");
echo "<h3>Current Users:</h3>";
echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
while ($user = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $user['user_id'] . "</td>";
    echo "<td>" . $user['name'] . "</td>";
    echo "<td>" . $user['email'] . "</td>";
    echo "<td>" . $user['role'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p><a href='../frontend/login1.html' class='btn btn-primary'>Go to Login</a></p>";
echo "<p><a href='../frontend/admin1.php' class='btn btn-success'>Go to Admin Dashboard</a></p>";

$conn->close();
?>