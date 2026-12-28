<?php
include 'db_connect.php';

echo "<h2>Testing Database Connection</h2>";

// Test connection
if ($conn) {
    echo "✅ Database connected successfully!<br><br>";
}

// Check if users table exists
$check_table = $conn->query("SHOW TABLES LIKE 'users'");
if ($check_table && $check_table->num_rows > 0) {
    echo "✅ 'users' table exists<br><br>";
} else {
    echo "❌ 'users' table does NOT exist!<br><br>";
}

// Count users
$count = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($count) {
    $row = $count->fetch_assoc();
    echo "📊 Total users in database: " . $row['total'] . "<br><br>";
}

// Show all users
$users = $conn->query("SELECT * FROM users");
if ($users && $users->num_rows > 0) {
    echo "<h3>All Users:</h3>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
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
    echo "❌ No users found!<br>";
    echo "<a href='../frontend/register1.html'>Go to Registration</a>";
}

$conn->close();
?>