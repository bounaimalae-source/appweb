<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Validate input
    if (empty($title)) {
        $_SESSION['error'] = "Title is required";
        header('Location: add_video.php');
        exit();
    }

    // Validate video file
    if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = "Video file is required";
        header('Location: add_video.php');
        exit();
    }

    // Handle file uploads
    $thumbnail_path = '';
    $video_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/images/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        if (!in_array($file_extension, $allowed_extensions)) {
            $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed for thumbnails";
            header('Location: add_video.php');
            exit();
        }
        $filename = uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $thumbnail_path = 'uploads/images/' . $filename;
        } else {
            $_SESSION['error'] = "Error uploading thumbnail image";
            header('Location: add_video.php');
            exit();
        }
    }

    // Handle video upload
    $upload_dir = '../uploads/videos/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $file_extension = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = array('mp4', 'webm', 'ogg');
    if (!in_array($file_extension, $allowed_extensions)) {
        $_SESSION['error'] = "Only MP4, WebM & OGG video files are allowed";
        header('Location: add_video.php');
        exit();
    }
    $filename = uniqid() . '.' . $file_extension;
    $target_path = $upload_dir . $filename;
    if (move_uploaded_file($_FILES['video']['tmp_name'], $target_path)) {
        $video_path = 'uploads/videos/' . $filename;
    } else {
        $_SESSION['error'] = "Error uploading video";
        header('Location: add_video.php');
        exit();
    }

    try {
        // Insert video into database
        $stmt = $pdo->prepare("INSERT INTO videos (title, description, thumbnail_path, video_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $description, $thumbnail_path, $video_path]);
        logAdminAction('add_video', "Added new video: " . $title);
        $_SESSION['success'] = "Video added successfully";
        header('Location: manage_videos.php');
        exit();
    } catch(PDOException $e) {
        error_log("Error adding video: " . $e->getMessage());
        $_SESSION['error'] = "Error adding video";
    }
}

// Fetch categories for the dropdown
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    $categories = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Video - Admin Dashboard</title>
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
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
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
            display: none;
        }

        .submit-btn {
            background: #4CAF50;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.3s;
            width: 100%;
        }

        .submit-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #2196F3;
            text-decoration: none;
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
        <h1>Add New Video</h1>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <form action="add_video.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"></textarea>
            </div>
            <div class="form-group">
                <label for="image" class="file-label">
                    Choose Thumbnail Image
                    <input type="file" id="image" name="image" class="file-input" accept="image/*" onchange="previewImage(this)" required>
                </label>
                <div class="preview-container">
                    <img id="preview" class="preview-image" src="#" alt="Preview">
                </div>
            </div>
            <div class="form-group">
                <label for="video" class="file-label">
                    Upload Video File
                    <input type="file" id="video" name="video" class="file-input" accept="video/*" required>
                </label>
                <small>Supported formats: MP4, WebM, OGG</small>
            </div>
            <button type="submit" class="submit-btn">Add Video</button>
        </form>

        <a href="manage_videos.php" class="back-link">← Back to Manage Videos</a>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html> 