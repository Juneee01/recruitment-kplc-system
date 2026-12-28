<?php
include 'db_connect.php';

echo "<h2 style='color:#2a5f8f;'>📋 Registered Users</h2>";

$result = $conn->query("SELECT user_id, name, email, phone, role, created_at FROM users ORDER BY user_id DESC");

if ($result && $result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width:100%;'>";
    echo "<tr style='background: #2a5f8f; color: white;'>";
    echo "<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Registered</th>";
    echo "</tr>";
    
    while ($user = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $user['user_id'] . "</td>";
        echo "<td>" . htmlspecialchars($user['name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . htmlspecialchars($user['phone'] ?? 'N/A') . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $user['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><strong>Total Users:</strong> " . $result->num_rows . "</p>";
} else {
    echo "<p style='color: red;'>❌ No users found in database!</p>";
    echo "<p>Go to: <a href='../frontend/register1.html'>Registration Page</a></p>";
}

$conn->close();
?>