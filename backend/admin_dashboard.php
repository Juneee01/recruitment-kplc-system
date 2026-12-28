<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
  header("Location: login.html");
  exit();
}

include '../backend/db_connect.php';

echo "<h2>Admin Dashboard</h2>";

// ✅ Show All Users
$sql_users = "SELECT * FROM users";
$result_users = $conn->query($sql_users);

echo "<h3>Users</h3>";
if ($result_users->num_rows > 0) {
  echo "<table border='1'>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>";
  while($row = $result_users->fetch_assoc()) {
    echo "<tr>
            <td>".$row['user_id']."</td>
            <td>".$row['name']."</td>
            <td>".$row['email']."</td>
            <td>".$row['role']."</td>
          </tr>";
  }
  echo "</table>";
} else {
  echo "No users found.";
}

// ✅ Add New User Form
echo "<h3>Add New User</h3>
<form action='../backend/add_user.php' method='POST'>
  <label>Name:</label><br>
  <input type='text' name='name' required><br><br>

  <label>Email:</label><br>
  <input type='email' name='email' required><br><br>

  <label>Password:</label><br>
  <input type='password' name='password' required><br><br>

  <label>Role:</label><br>
  <select name='role'>
    <option value='applicant'>Applicant</option>
    <option value='hr'>HR</option>
    <option value='admin'>Admin</option>
  </select><br><br>

  <button type='submit'>Add User</button>
</form>";

// ✅ Delete User Form
echo "<h3>Delete User</h3>
<form action='../backend/delete_user.php' method='POST'>
  <label>User ID:</label><br>
  <input type='number' name='user_id' required><br><br>
  <button type='submit'>Delete User</button>
</form>";

// ✅ Change User Role Form
echo "<h3>Change User Role</h3>
<form action='../backend/change_role.php' method='POST'>
  <label>User ID:</label><br>
  <input type='number' name='user_id' required><br><br>

  <label>New Role:</label><br>
  <select name='role'>
    <option value='applicant'>Applicant</option>
    <option value='hr'>HR</option>
    <option value='admin'>Admin</option>
  </select><br><br>

  <button type='submit'>Change Role</button>
</form>";
?>
