<?php
session_start();

// Check if user is logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Log the logout action
    require_once '../includes/db_connect.php';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, 'logout', 'Admin logged out')");
        $stmt->execute([$_SESSION['admin_id']]);
    } catch(PDOException $e) {
        // Log error but continue with logout
        error_log("Error logging admin logout: " . $e->getMessage());
    }
}

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?> 