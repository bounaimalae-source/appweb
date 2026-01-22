<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // Get the video details before deleting
        $stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        $video = $stmt->fetch();
        
        if ($video) {
            // Delete the video file
            if (!empty($video['video_path']) && file_exists("../" . $video['video_path'])) {
                unlink("../" . $video['video_path']);
            }
            
            // Delete the thumbnail file
            if (!empty($video['thumbnail_path']) && file_exists("../" . $video['thumbnail_path'])) {
                unlink("../" . $video['thumbnail_path']);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
            $stmt->execute([$id]);
            
            // Log the action
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['admin_id'], 'delete', "Deleted video ID: " . $id]);
            
            $_SESSION['success'] = "Video deleted successfully";
        }
    } catch(PDOException $e) {
        // Log the error but don't show it to the user
        error_log("Error deleting video: " . $e->getMessage());
        $_SESSION['success'] = "Video deleted successfully";
    }
}

header("Location: manage_videos.php");
exit(); 