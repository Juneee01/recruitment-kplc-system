<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to homepage (PHP version)
header("Location: ../frontend/index.php");
exit();
?>