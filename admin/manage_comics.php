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
        // Get the file paths before deleting
        $stmt = $pdo->prepare("SELECT pdf_path FROM comics WHERE id = ?");
        $stmt->execute([$id]);
        $comic = $stmt->fetch();
        
        if ($comic) {
            // Delete the PDF file
            $pdf_path = "../" . $comic['pdf_path'];
            if (file_exists($pdf_path)) {
                unlink($pdf_path);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM comics WHERE id = ?");
            $stmt->execute([$id]);
            
            // Log the action
            $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details) VALUES (?, 'delete', 'Deleted comic ID: ?')");
            $stmt->execute([$_SESSION['admin_id'], $id]);
            
            $_SESSION['success'] = "Comic deleted successfully";
        }
    } catch(PDOException $e) {
        error_log("Error deleting comic: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting comic";
    }
    header('Location: manage_comics.php');
    exit();
}

// Fetch all comics
try {
    $stmt = $pdo->query("SELECT * FROM comics ORDER BY created_at DESC");
    $comics = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching comics: " . $e->getMessage();
    $comics = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Comics - Admin Dashboard</title>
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

        .comics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .comic-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
            padding: 1.5rem;
        }

        .comic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .comic-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .comic-content {
            padding: 0;
        }

        .comic-title {
            color: #4CAF50;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .comic-description {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .comic-actions {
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
            display: inline-flex;
            align-items: center;
            margin-bottom: 1.5rem;
            color: #2196F3;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            background: rgba(33, 150, 243, 0.1);
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(33, 150, 243, 0.2);
            transform: translateX(-5px);
        }

        .back-link::before {
            content: "←";
            margin-right: 0.5rem;
            font-size: 1.2rem;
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
        <h1>Manage Comics</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <a href="add_comic.php" class="add-btn">Add New Comic</a>

        <div class="comics-grid">
            <?php foreach ($comics as $comic): ?>
                <div class="comic-card">
                    <div class="comic-content">
                        <h3 class="comic-title"><?php echo htmlspecialchars($comic['title']); ?></h3>
                        <p class="comic-description"><?php echo htmlspecialchars($comic['description']); ?></p>
                        <div class="comic-actions">
                            <a href="edit_comic.php?id=<?php echo $comic['id']; ?>" class="edit-btn">Edit</a>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $comic['id']; ?>">
                                <button type="submit" name="delete" class="delete-btn" 
                                        onclick="return confirm('Are you sure you want to delete this comic?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>
</body>
</html> 