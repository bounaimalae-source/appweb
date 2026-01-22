<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ../admin/login.php');
        exit();
    }
}

function logAdminAction($action, $details = '') {
    global $pdo;
    if (isAdminLoggedIn() && isset($_SESSION['admin_id'])) {
        try {
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['admin_id'], $action, $details]);
        } catch (PDOException $e) {
            error_log("Failed to log admin action: " . $e->getMessage());
        }
    }
}
?> 