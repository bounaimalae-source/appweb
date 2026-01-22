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
        // Get the image path before deleting
        $stmt = $pdo->prepare("SELECT image_path FROM activities WHERE id = ?");
        $stmt->execute([$id]);
        $activity = $stmt->fetch();
        
        if ($activity) {
            // Delete the file
            $file_path = "../" . $activity['image_path'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM activities WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['success'] = "Activity deleted successfully";
        }
    } catch(PDOException $e) {
        error_log("Error deleting activity: " . $e->getMessage());
        $_SESSION['error'] = "Error deleting activity";
    }
    header('Location: manage_activities.php');
    exit();
}

// Fetch all activities
try {
    $stmt = $pdo->query("SELECT * FROM activities ORDER BY created_at DESC");
    $activities = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Error fetching activities: " . $e->getMessage();
    $activities = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Activities - Admin Dashboard</title>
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

        .activities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .activity-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }

        .activity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .activity-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .activity-content {
            padding: 1.5rem;
        }

        .activity-title {
            color: #4CAF50;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .activity-actions {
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
        <h1>Manage Activities</h1>
        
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

        <a href="add_activity.php" class="add-btn">Add New Activity</a>

        <div class="activities-grid">
            <?php foreach ($activities as $activity): ?>
                <div class="activity-card">
                    <img src="../<?php echo htmlspecialchars($activity['image_path']); ?>" 
                         alt="<?php echo htmlspecialchars($activity['title']); ?>" 
                         class="activity-image">
                    <div class="activity-content">
                        <h3 class="activity-title"><?php echo htmlspecialchars($activity['title']); ?></h3>
                        <div class="activity-actions">
                            <a href="edit_activity.php?id=<?php echo $activity['id']; ?>" class="edit-btn">Edit</a>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="id" value="<?php echo $activity['id']; ?>">
                                <button type="submit" name="delete" class="delete-btn" 
                                        onclick="return confirm('Are you sure you want to delete this activity?')">Delete</button>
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