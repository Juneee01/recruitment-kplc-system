<?php
// =============================================
// REUSABLE AUTHENTICATION CHECK
// =============================================

function checkAuth($required_role = null) {
    session_start();
    
    // Check if logged in
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../frontend/login1.html");
        exit();
    }
    
    // Check role if required
    if ($required_role && $_SESSION['role'] != $required_role) {
        header("Location: ../frontend/index.html");
        exit();
    }
    
    return $_SESSION;
}

function isLoggedIn() {
    session_start();
    return isset($_SESSION['user_id']);
}

function getCurrentUser() {
    session_start();
    return $_SESSION ?? null;
}

function getCurrentRole() {
    session_start();
    return $_SESSION['role'] ?? null;
}
?>