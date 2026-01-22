<?php
session_start();

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

// Function to check if user is an admin
function isAdmin() {
    return isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'admin';
}

// Function to get current admin ID
function getCurrentAdminId() {
    return $_SESSION['admin_id'] ?? null;
}

// Function to get current admin username
function getCurrentAdminUsername() {
    return $_SESSION['admin_username'] ?? null;
}

// Function to require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit();
    }
}

// Function to require admin role
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit();
    }
}

// Function to log out
function logout() {
    session_unset();
    session_destroy();
    header('Location: ' . SITE_URL . '/admin/login.php');
    exit();
}

// Function to log admin action
function logAdminAction($action, $details) {
    global $conn;
    if (isLoggedIn()) {
        $admin_id = getCurrentAdminId();
        $sql = "INSERT INTO admin_logs (admin_id, action, details) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $admin_id, $action, $details);
        $stmt->execute();
    }
}
?> 