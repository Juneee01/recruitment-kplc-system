<?php
echo "<h2>Simple Database Test</h2>";

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recruitment_kplc_db";

// Try to connect WITHOUT selecting database first
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("❌ Cannot connect to MySQL: " . $conn->connect_error);
}

echo "✅ Connected to MySQL server!<br><br>";

// Show all databases
$result = $conn->query("SHOW DATABASES");
echo "<strong>Available databases:</strong><br>";
echo "<ul>";
while ($row = $result->fetch_row()) {
    echo "<li>" . $row[0] . "</li>";
}
echo "</ul><br>";

// Try to select the database
if ($conn->select_db($dbname)) {
    echo "✅ Selected database: <strong>" . $dbname . "</strong><br><br>";
    
    // Show tables
    $tables = $conn->query("SHOW TABLES");
    if ($tables && $tables->num_rows > 0) {
        echo "<strong>Tables in database:</strong><br>";
        echo "<ul>";
        while ($table = $tables->fetch_row()) {
            echo "<li>" . $table[0] . "</li>";
        }
        echo "</ul>";
    } else {
        echo "❌ No tables found in database.<br>";
    }
} else {
    echo "❌ Failed to select database: " . $dbname . "<br>";
    echo "Error: " . $conn->error;
}

$conn->close();
?>