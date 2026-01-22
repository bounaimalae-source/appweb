<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

// Handle category deletion
if (isset($_POST['delete_category'])) {
    $category_id = (int)$_POST['category_id'];
    try {
        // First check if category exists
        $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);
        $category = $stmt->fetch();

        if ($category) {
            // Check if category has any content
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM content WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $content_count = $stmt->fetchColumn();
            
            if ($content_count > 0) {
                $_SESSION['error'] = "Cannot delete category: It contains " . $content_count . " content items. Please delete or move the content first.";
            } else {
                // Delete the category
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$category_id]);
                
                logAdminAction('delete_category', "Deleted category: " . $category['name']);
                $_SESSION['success'] = "Category deleted successfully";
            }
        } else {
            $_SESSION['error'] = "Category not found";
        }
    } catch(PDOException $e) {
        error_log("Category deletion error: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting category: " . $e->getMessage();
    }
    header('Location: categories.php');
    exit();
}

// Fetch all categories
try {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
    $categories = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Error fetching categories: " . $e->getMessage());
    $error = "Error loading categories";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Cleaver Kids</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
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

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .category-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .category-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .category-info {
            padding: 1.5rem;
            text-align: center;
        }

        .category-name {
            color: #2196F3;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .edit-btn, .delete-btn {
            flex: 1;
            padding: 0.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            font-size: 0.9rem;
        }

        .edit-btn {
            background: #2196F3;
            color: white;
        }

        .delete-btn {
            background: #f44336;
            color: white;
        }

        .edit-btn:hover, .delete-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .add-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 2rem;
        }

        .add-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .empty-state p {
            color: #666;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Categories</h1>
        <div class="admin-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="main-content">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>

        <a href="add_category.php" class="add-btn">Add New Category</a>

        <?php if (empty($categories)): ?>
            <div class="empty-state">
                <p>No categories found. Add your first category to get started!</p>
            </div>
        <?php else: ?>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                    <div class="category-card">
                        <a href="view_category.php?id=<?php echo $category['id']; ?>">
                            <img src="../<?php echo htmlspecialchars($category['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($category['name']); ?>" 
                                 class="category-image">
                        </a>
                        <div class="category-info">
                            <h3 class="category-name">
                                <a href="view_category.php?id=<?php echo $category['id']; ?>" style="color: inherit; text-decoration: none;">
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            </h3>
                            <div class="action-buttons">
                                <a href="edit_category.php?id=<?php echo $category['id']; ?>" 
                                   class="edit-btn">Edit</a>
                                <form action="delete_category.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                    <button type="submit" class="delete-btn" 
                                            onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html> 