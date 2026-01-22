<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

// Get some basic statistics
try {
    // Count total categories
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categories");
    $categoryCount = $stmt->fetch()['total'];

    // Count total vocabulary items
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vocabulary_items");
    $vocabularyCount = $stmt->fetch()['total'];

    // Get recent admin activities
    $stmt = $pdo->query("
        SELECT al.*, a.username 
        FROM admin_logs al 
        JOIN admin a ON al.admin_id = a.id 
        ORDER BY al.created_at DESC 
        LIMIT 5
    ");
    $recentActivities = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $error = "Error loading dashboard data";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cleaver Kids</title>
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

        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo {
            width: auto;
            height: 100px;
            margin-right: 1.5rem;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: scale(1.05);
        }

        .header h1 {
            font-size: 2rem;
            margin: 0;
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

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-card h3 {
            color: #2196F3;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .stat-card .number {
            font-size: 3rem;
            color: #4CAF50;
            margin-bottom: 0.5rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: all 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .action-card h3 {
            color: #2196F3;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .action-card p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .action-btn {
            background: #4CAF50;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }

        .activity-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .activity-section h2 {
            color: #2196F3;
            margin-bottom: 1.5rem;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 1rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-details {
            flex-grow: 1;
        }

        .activity-time {
            color: #666;
            font-size: 0.9rem;
        }

        .icon {
            width: 48px;
            height: 48px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo-container">
            <a href="../index.php">
                <img src="../assets/images/logo.png" alt="Cleaver Kids Logo" class="logo">
            </a>
        </div>
        <h1>Admin Dashboard</h1>
        <div class="admin-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>
        
    <main class="main-content">
        <div class="dashboard-grid">
                <div class="stat-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9h-4v4h-2v-4H9V9h4V5h2v4h4v2z"/>
                </svg>
                <h3>Total Categories</h3>
                <div class="number"><?php echo $categoryCount; ?></div>
            </div>
                <div class="stat-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2V9h-2V7h4v10z"/>
                </svg>
                <h3>Total Vocabulary Items</h3>
                <div class="number"><?php echo $vocabularyCount; ?></div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="add_category.php" class="action-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <h3>Add Category</h3>
                <p>Create a new vocabulary category with image</p>
                <span class="action-btn">Add New Category</span>
            </a>
            <a href="add_word.php" class="action-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2V9h-2V7h4v10z"/>
                </svg>
                <h3>Add Word</h3>
                <p>Add new vocabulary items with images</p>
                <span class="action-btn">Add New Word</span>
            </a>
            <a href="manage_activities.php" class="action-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z"/>
                </svg>
                <h3>Manage Activities</h3>
                <p>View, edit, and manage all activities</p>
                <span class="action-btn">Manage Activities</span>
            </a>
            <a href="manage_comics.php" class="action-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14h-2V9h-2V7h4v10z"/>
                </svg>
                <h3>Manage Comics</h3>
                <p>View, edit, and manage all comics</p>
                <span class="action-btn">Manage Comics</span>
            </a>
            <a href="manage_videos.php" class="action-card">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/>
                </svg>
                <h3>Manage Videos</h3>
                <p>View, edit, and manage all videos</p>
                <span class="action-btn">Manage Videos</span>
            </a>
        </div>

        <div class="activity-section">
            <h2>Recent Activities</h2>
            <ul class="activity-list">
                <?php foreach ($recentActivities as $activity): ?>
                    <li class="activity-item">
                        <div class="activity-details">
                            <strong><?php echo htmlspecialchars($activity['username']); ?></strong>
                            <?php echo htmlspecialchars($activity['action']); ?>
                            <?php if ($activity['details']): ?>
                                - <?php echo htmlspecialchars($activity['details']); ?>
                            <?php endif; ?>
                </div>
                        <div class="activity-time">
                            <?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?>
            </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>
</body>
</html> 