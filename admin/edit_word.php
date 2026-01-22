<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Get word ID from URL
$word_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($word_id <= 0) {
    header('Location: categories.php');
    exit();
}

try {
    // Get word details
    $stmt = $pdo->prepare("SELECT * FROM vocabulary_items WHERE id = ?");
    $stmt->execute([$word_id]);
    $word = $stmt->fetch();

    if (!$word) {
        header('Location: categories.php');
        exit();
    }

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title']);
        
        if (empty($title)) {
            $_SESSION['error'] = "Word is required";
        } else {
            try {
                // Handle image upload if new one is provided
                $image_path = $word['image_path'];
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = '../assets/images/vocabulary/';
                    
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
                        if (file_exists('../' . $word['image_path'])) {
                            unlink('../' . $word['image_path']);
                        }
                        $image_path = 'assets/images/vocabulary/' . $filename;
                    }
                }

                // Update word in database
                $stmt = $pdo->prepare("UPDATE vocabulary_items SET word = ?, image_path = ? WHERE id = ?");
                $stmt->execute([$title, $image_path, $word_id]);
                
                $_SESSION['success'] = "Word updated successfully";
                header('Location: view_category.php?id=' . $word['category_id']);
                exit();
            } catch(Exception $e) {
                error_log("Error updating word: " . $e->getMessage());
                $_SESSION['error'] = "Error updating word";
            }
        }
    }
} catch(PDOException $e) {
    error_log("Error loading word: " . $e->getMessage());
    $_SESSION['error'] = "Error loading word data";
    header('Location: categories.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Word - Cleaver Kids</title>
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
        <h1>Edit Word</h1>
    </header>

    <main class="main-content">
        <a href="view_category.php?id=<?php echo $word['category_id']; ?>" class="back-btn">← Back to Category</a>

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
            <h2 class="form-title">Edit Word</h2>
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="title">Word</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($word['word']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="image">Word Image</label>
                    <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <?php if ($word['image_path']): ?>
                        <img src="../<?php echo htmlspecialchars($word['image_path']); ?>" 
                             alt="Current image" 
                             class="preview-image">
                    <?php endif; ?>
                </div>

                <button type="submit" class="submit-btn">Update Word</button>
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
                alert('Please enter a word');
                return false;
            }
            return true;
        }
    </script>
</body>
</html> 