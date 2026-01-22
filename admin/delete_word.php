<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    try {
        // Get the word details before deleting
        $stmt = $pdo->prepare("SELECT image_path, category_id FROM vocabulary_items WHERE id = ?");
        $stmt->execute([$id]);
        $word = $stmt->fetch();
        
        if ($word) {
            // Delete the image file
            $file_path = "../" . $word['image_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM vocabulary_items WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['success'] = "Word deleted successfully";
        }
    } catch(PDOException $e) {
        error_log("Error deleting word: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting word";
    }
}

// Redirect back to the category page
header('Location: view_category.php?id=' . $word['category_id']);
exit(); 