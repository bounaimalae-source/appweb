<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_name = trim($_POST['category_name']);
    
    // Validate category name
    if (empty($category_name)) {
        $_SESSION['error'] = "Category name is required";
        header('Location: add_category.php');
        exit();
    }

    // Handle file upload
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/categories/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($_FILES['category_image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');

        if (!in_array($file_extension, $allowed_extensions)) {
            $_SESSION['error'] = "Only JPG, JPEG, PNG & GIF files are allowed";
            header('Location: add_category.php');
            exit();
        }

        // Generate unique filename
        $filename = uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['category_image']['tmp_name'], $target_path)) {
            try {
                // Insert category into database
                $stmt = $pdo->prepare("INSERT INTO categories (name, image_path) VALUES (?, ?)");
                $stmt->execute([$category_name, 'assets/images/categories/' . $filename]);
                
                logAdminAction('add_category', "Added new category: " . $category_name);
                $_SESSION['success'] = "Category added successfully";
                header('Location: categories.php');
                exit();
            } catch(PDOException $e) {
                error_log("Error adding category: " . $e->getMessage());
                $_SESSION['error'] = "Error adding category";
            }
        } else {
            $_SESSION['error'] = "Error uploading image";
        }
    } else {
        $_SESSION['error'] = "Please select an image";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - Cleaver Kids</title>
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

        .header h1 {
            font-size: 2rem;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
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
            font-size: 1.1rem;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #2196F3;
            outline: none;
        }

        .submit-btn {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1.2rem;
            cursor: pointer;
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

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            margin-top: 1rem;
            border-radius: 10px;
            display: none;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Add New Category</h1>
        <div class="admin-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="main-content">
        <a href="categories.php" class="back-btn">← Back to Categories</a>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <h2 class="form-title">Add New Category</h2>
            <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="category-name">Category Name</label>
                    <input type="text" id="category-name" name="category_name" required>
                </div>
                <div class="form-group">
                    <label for="category-image">Category Image</label>
                    <input type="file" id="category-image" name="category_image" accept="image/*" required onchange="previewImage(this)">
                    <img id="image-preview" class="preview-image" src="#" alt="Preview">
                </div>
                <button type="submit" class="submit-btn">Add Category</button>
            </form>
        </div>
    </main>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function validateForm() {
            const name = document.getElementById('category-name').value.trim();
            const image = document.getElementById('category-image').files[0];
            
            if (!name) {
                alert('Please enter a category name');
                return false;
            }
            
            if (!image) {
                alert('Please select an image');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html> 