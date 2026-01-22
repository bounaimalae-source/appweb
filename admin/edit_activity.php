<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

// Get activity ID from URL
$activity_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($activity_id <= 0) {
    header('Location: manage_activities.php');
    exit();
}

try {
    // Get activity details
    $stmt = $pdo->prepare("SELECT * FROM activities WHERE id = ?");
    $stmt->execute([$activity_id]);
    $activity = $stmt->fetch();

    if (!$activity) {
        header('Location: manage_activities.php');
        exit();
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title']);
        
        if (empty($title)) {
            $_SESSION['error'] = "Activity title is required";
        } else {
            try {
                // Handle image upload if new one is provided
                $image_path = $activity['image_path'];
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../uploads/activities/';
                    
                    // Create directory if it doesn't exist
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }

                    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

                    if (!in_array($file_extension, $allowed_extensions)) {
                        throw new Exception("Only JPG, JPEG, PNG & GIF files are allowed");
                    }

                    // Generate unique filename
                    $filename = uniqid() . '.' . $file_extension;
                    $target_path = $upload_dir . $filename;

                    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                        // Delete old image if it exists
                        if (file_exists('../' . $activity['image_path'])) {
                            unlink('../' . $activity['image_path']);
                        }
                        $image_path = 'uploads/activities/' . $filename;
                    }
                }

                // Update activity in database
                $stmt = $pdo->prepare("UPDATE activities SET title = ?, image_path = ? WHERE id = ?");
                $stmt->execute([$title, $image_path, $activity_id]);
                
                logAdminAction('edit_activity', "Updated activity: " . $title);
                $_SESSION['success'] = "Activity updated successfully";
                header('Location: manage_activities.php');
                exit();
            } catch(Exception $e) {
                error_log("Error updating activity: " . $e->getMessage());
                $_SESSION['error'] = "Error updating activity";
            }
        }
    }
} catch(PDOException $e) {
    error_log("Error loading activity: " . $e->getMessage());
    $_SESSION['error'] = "Error loading activity data";
    header('Location: manage_activities.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Activity - Cleaver Kids</title>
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
        }

        .header {
            background: linear-gradient(45deg, #4CAF50, #8BC34A);
            color: white;
            padding: 1rem 2rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .main-content {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-title {
            color: #2196F3;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input[type="text"] {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input[type="text"]:focus {
            border-color: #2196F3;
            outline: none;
        }

        .submit-btn {
            background: #4CAF50;
            color: white;
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
            width: 100%;
        }

        .submit-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 1rem;
            color: #2196F3;
            text-decoration: none;
        }

        .back-btn:hover {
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

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Edit Activity</h1>
        <div class="admin-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="main-content">
        <a href="manage_activities.php" class="back-btn">← Back to Activities</a>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <h2 class="form-title">Edit Activity</h2>
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="title">Activity Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($activity['title']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Activity Image</label>
                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <?php if ($activity['image_path']): ?>
                        <img src="../<?php echo htmlspecialchars($activity['image_path']); ?>" 
                             alt="Current image" 
                             class="preview-image">
                    <?php endif; ?>
                </div>

                <button type="submit" class="submit-btn">Update Activity</button>
            </form>
        </div>
    </main>

    <script>
        function previewImage(input) {
            const preview = document.querySelector('.preview-image');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (preview) {
                        preview.src = e.target.result;
                    } else {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'preview-image';
                        input.parentNode.appendChild(img);
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function validateForm() {
            const title = document.getElementById('title').value.trim();
            if (!title) {
                alert('Please enter an activity title');
                return false;
            }
            return true;
        }
    </script>
</body>
</html> 