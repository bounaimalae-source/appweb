<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    try {
        // First check if category exists
        $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $category = $stmt->fetch();

        if ($category) {
            // Check if category has any content
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM content WHERE category_id = ?");
            $stmt->execute([$id]);
            $content_count = $stmt->fetchColumn();
            
            if ($content_count > 0) {
                $_SESSION['error'] = "Cannot delete category: It contains " . $content_count . " content items. Please delete or move the content first.";
            } else {
                // Delete the category
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$id]);
                
                // Log the action
                $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, 'delete', 'Deleted category: ?')");
                $stmt->execute([$_SESSION['admin_id'], $category['name']]);
                
                $_SESSION['success'] = "Category deleted successfully!";
            }
        } else {
            $_SESSION['error'] = "Category not found";
        }
    } catch(PDOException $e) {
        error_log("Category deletion error: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting category: " . $e->getMessage();
    }
}

header("Location: categories.php");
exit();
?> 