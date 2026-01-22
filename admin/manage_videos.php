<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';

// Handle delete
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    try {
        // Get the thumbnail path before deleting
        $stmt = $pdo->prepare("SELECT thumbnail_path FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        $video = $stmt->fetch();
        
        if ($video) {
            // Delete the thumbnail file
            $file_path = "../" . $video['thumbnail_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
            $stmt->execute([$id]);
            
            // Log the action
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, 'delete', 'Deleted video ID: ?')");
            $stmt->execute([$_SESSION['admin_id'], $id]);
        }
    } catch(PDOException $e) {
        $error = "Error deleting video: " . $e->getMessage();
    }
}

// Fetch all videos
try {
    $stmt = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
    $videos = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching videos: " . $e->getMessage();
    $videos = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Videos - Admin Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Londrina+Solid&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Londrina Solid', cursive;
        }

        body {
            background: linear-gradient(135deg, #f0f9ff 0%, #e1f5fe 100%);
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2196F3;
            margin-bottom: 2rem;
            text-align: center;
        }

        .add-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            margin-bottom: 2rem;
            transition: all 0.3s;
        }

        .add-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .videos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .video-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .video-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .video-thumbnail {
            width: 100%;
            height: 200px;
            object-fit: cover;
            position: relative;
        }

        .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 64px;
            height: 64px;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .video-content {
            padding: 1.5rem;
        }

        .video-title {
            color: #4CAF50;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .video-description {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .video-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .edit-btn, .delete-btn {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .edit-btn {
            background: #2196F3;
        }

        .edit-btn:hover {
            background: #1976D2;
        }

        .delete-btn {
            background: #f44336;
        }

        .delete-btn:hover {
            background: #d32f2f;
        }

        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #2196F3;
            text-decoration: none;
            font-size: 1.1rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            text-align: center;
        }

        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Videos</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <a href="add_video.php" class="add-btn">Add New Video</a>

        <div class="videos-grid">
            <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <?php if (!empty($video['video_path'])): ?>
                        <a href="../<?php echo htmlspecialchars($video['video_path']); ?>" target="_blank" style="text-decoration: none; color: inherit;">
                    <?php endif; ?>
                        <div style="position: relative;">
                            <?php if (!empty($video['thumbnail_path'])): ?>
                                <img src="../<?php echo htmlspecialchars($video['thumbnail_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($video['title']); ?>" 
                                     class="video-thumbnail">
                            <?php else: ?>
                                <div class="video-thumbnail" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                    <span style="color: #666;">No thumbnail</span>
                                </div>
                            <?php endif; ?>
                            <div class="play-icon">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="white">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="video-content">
                            <h3 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h3>
                            <p class="video-description"><?php echo htmlspecialchars($video['description']); ?></p>
                            <?php if (!empty($video['category_id'])): ?>
                                <div class="video-category">
                                    <?php
                                    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
                                    $stmt->execute([$video['category_id']]);
                                    $category = $stmt->fetch();
                                    if ($category) {
                                        echo htmlspecialchars($category['name']);
                                    }
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php if (!empty($video['video_path'])): ?>
                        </a>
                    <?php endif; ?>
                    <div class="video-actions">
                        <a href="edit_video.php?id=<?php echo $video['id']; ?>" class="edit-btn">Edit</a>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
                            <button type="submit" name="delete" class="delete-btn" 
                                    onclick="return confirm('Are you sure you want to delete this video?')">Delete</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html> 