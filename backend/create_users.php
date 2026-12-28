<?php
include 'db_connect.php';

echo "<h2>Creating Default Users</h2>";

// Password: admin123
$hashed = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

// Check if users exist
$check = $conn->query("SELECT email FROM users WHERE email IN ('admin@kplc.com', 'hr@kplc.com')");

if ($check && $check->num_rows > 0) {
    echo "<p style='color: orange;'>Users already exist. Updating passwords...</p>";
    $conn->query("UPDATE users SET password='$hashed' WHERE email='admin@kplc.com'");
    $conn->query("UPDATE users SET password='$hashed' WHERE email='hr@kplc.com'");
    $conn->query("UPDATE users SET password='$hashed' WHERE email='applicant@kplc.com'");
    echo "<p style='color: green;'>✅ Passwords updated to 'admin123'</p>";
} else {
    // Insert users
    $sql = "INSERT INTO users (name, email, password, role) VALUES 
    ('Admin User', 'admin@kplc.com', '$hashed', 'admin'),
    ('HR Manager', 'hr@kplc.com', '$hashed', 'hr'),
    ('Applicant User', 'applicant@kplc.com', '$hashed', 'applicant')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✅ Users created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Error: " . $conn->error . "</p>";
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

$conn->close();
?>