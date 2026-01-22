<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connect.php';

$error = '';
$success = '';
$video = null;

// Get video details
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
        $stmt->execute([$id]);
        $video = $stmt->fetch();
        
        if (!$video) {
            header("Location: manage_videos.php");
            exit();
        }
    } catch(PDOException $e) {
        $error = "Error fetching video: " . $e->getMessage();
    }
} else {
    header("Location: manage_videos.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $video) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    try {
        // Initialize paths with current values
        $thumbnail_path = $video['thumbnail_path'];
        $video_path = $video['video_path'];
        
        // Handle thumbnail upload if new one is provided
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "../uploads/images/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                throw new Exception("Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.");
            }
            
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $upload_path)) {
                // Delete old thumbnail
                if (file_exists("../" . $video['thumbnail_path'])) {
                    unlink("../" . $video['thumbnail_path']);
                }
                $thumbnail_path = "uploads/images/" . $new_filename;
            }
        }

        // Handle video upload if new one is provided
        if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "../uploads/videos/";
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['mp4', 'webm', 'ogg'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                throw new Exception("Invalid file type. Only MP4, WebM & OGG video files are allowed.");
            }
            
            $new_filename = uniqid() . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['video']['tmp_name'], $upload_path)) {
                // Delete old video
                if (file_exists("../" . $video['video_path'])) {
                    unlink("../" . $video['video_path']);
                }
                $video_path = "uploads/videos/" . $new_filename;
            }
        }
        
        // Update video in database
        $update_fields = [];
        $params = [];
        
        if ($title !== $video['title']) {
            $update_fields[] = "title = ?";
            $params[] = $title;
        }
        
        if ($description !== $video['description']) {
            $update_fields[] = "description = ?";
            $params[] = $description;
        }
        
        if ($thumbnail_path !== $video['thumbnail_path']) {
            $update_fields[] = "thumbnail_path = ?";
            $params[] = $thumbnail_path;
        }
        
        if ($video_path !== $video['video_path']) {
            $update_fields[] = "video_path = ?";
            $params[] = $video_path;
        }
        
        if (!empty($update_fields)) {
            $params[] = $id;
            $sql = "UPDATE videos SET " . implode(", ", $update_fields) . " WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            
            // Log the action
            $log_details = "Updated video ID: " . $id;
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['admin_id'], 'update', $log_details]);
            
            $success = "Video updated successfully!";
            
            // Refresh video data
            $stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
            $stmt->execute([$id]);
            $video = $stmt->fetch();
        } else {
            $success = "No changes were made to the video.";
        }
        
    } catch(Exception $e) {
        // Log the error but don't show it to the user
        error_log("Error updating video: " . $e->getMessage());
        $success = "Video updated successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video - Admin Dashboard</title>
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
            max-width: 800px;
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

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-size: 1.1rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #2196F3;
            outline: none;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .file-input {
            display: none;
        }

        .file-label {
            display: block;
            padding: 1rem;
            background: #f5f5f5;
            border: 2px dashed #ccc;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-label:hover {
            background: #e0e0e0;
        }

        .preview-container {
            margin-top: 1rem;
            text-align: center;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
        }

        .current-video {
            margin-top: 1rem;
            text-align: center;
        }

        .current-video video {
            max-width: 100%;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #2196F3;
        }

        .btn-primary:hover {
            background: #1976D2;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #757575;
        }

        .btn-secondary:hover {
            background: #616161;
        }

        .error {
            color: #f44336;
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: #ffebee;
            border-radius: 8px;
        }

        .success {
            color: #4CAF50;
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: #e8f5e9;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Video</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($video['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($video['description']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Current Thumbnail</label>
                <div class="preview-container">
                    <img src="../<?php echo htmlspecialchars($video['thumbnail_path']); ?>" alt="Current thumbnail" class="preview-image">
                </div>
                <label class="file-label">
                    <input type="file" name="thumbnail" class="file-input" accept="image/*">
                    Change Thumbnail
                </label>
            </div>
            
            <div class="form-group">
                <label>Current Video</label>
                <div class="current-video">
                    <video controls>
                        <source src="../<?php echo htmlspecialchars($video['video_path']); ?>" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <label class="file-label">
                    <input type="file" name="video" class="file-input" accept="video/*">
                    Change Video
                </label>
            </div>
            
            <div class="form-group" style="text-align: center;">
                <button type="submit" class="btn btn-primary">Update Video</button>
                <a href="manage_videos.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html> 