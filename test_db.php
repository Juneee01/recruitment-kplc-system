<?php
echo "<h2>🔍 Database Connection Test</h2>";

// Try to connect
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recruitment_kplc_db";

echo "Connecting to: <strong>" . $dbname . "</strong><br><br>";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
    exit();
}

echo "<p style='color: green;'>✅ Connected successfully to database: " . $dbname . "</p><br>";

// Check if users table exists
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check && $table_check->num_rows > 0) {
    echo "<p style='color: green;'>✅ 'users' table exists</p><br>";
} else {
    echo "<p style='color: red;'>❌ 'users' table does NOT exist!</p>";
    echo "<p>Please run the SQL setup script.</p>";
    exit();
}

// Count users
$count = $conn->query("SELECT COUNT(*) as total FROM users");
if ($count) {
    $row = $count->fetch_assoc();
    echo "<p><strong>Total Users:</strong> " . $row['total'] . "</p><br>";
}

// Show all users
$users = $conn->query("SELECT * FROM users");
if ($users && $users->num_rows > 0) {
    echo "<h3>All Users:</h3>";
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #2a5f8f; color: white;'>";
    echo "<th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
    while ($user = $users->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['user_id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>No users found!</p>";
}

$conn->close();
?>