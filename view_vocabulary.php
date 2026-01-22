<?php
require_once 'includes/db_connect.php';

// Get category ID from URL
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    header('Location: vocabulary.php');
    exit();
}

try {
    // Get category details
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $category = $stmt->fetch();

    if (!$category) {
        header('Location: vocabulary.php');
        exit();
    }

    // Get all vocabulary items for this category
    $stmt = $pdo->prepare("
        SELECT id, word, image_path 
        FROM vocabulary_items 
        WHERE category_id = ? 
        ORDER BY word ASC
    ");
    $stmt->execute([$category_id]);
    $vocabulary_items = $stmt->fetchAll();
} catch(PDOException $e) {
    error_log("Error loading category: " . $e->getMessage());
    $error = "Error loading category data";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($category['name']); ?> - Cleaver Kids</title>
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
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 120px;
        }

        .logo {
            width: auto;
            height: 100px;
            margin-right: 1.5rem;
            object-fit: contain;
        }

        .header-content {
            flex-grow: 1;
            text-align: center;
            padding-left: 1rem;
        }

        .nav {
            background: linear-gradient(45deg, #2196F3, #03A9F4);
            padding: 1rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav a:hover {
            background-color: rgba(255,255,255,0.2);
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
            font-size: 1.2rem;
        }

        .back-btn:hover {
            text-decoration: underline;
        }

        .category-title {
            text-align: center;
            color: #2196F3;
            margin-bottom: 2rem;
            font-size: 2rem;
        }

        .vocabulary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .vocabulary-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }

        .vocabulary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .vocabulary-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .vocabulary-info {
            padding: 1.5rem;
            text-align: center;
        }

        .vocabulary-word {
            color: #2196F3;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .speaker-icon {
            width: 24px;
            height: 24px;
            cursor: pointer;
            transition: transform 0.3s;
        }

        .speaker-icon:hover {
            transform: scale(1.1);
        }

        .speaking {
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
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

        .footer {
            background: linear-gradient(45deg, #333, #444);
            color: white;
            text-align: center;
            padding: 1.5rem;
            position: relative;
            margin-top: 2rem;
        }

        .icon {
            width: 24px;
            height: 24px;
            fill: currentColor;
        }

        .admin-button {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: 2px solid rgba(255, 255, 255, 0.3);
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2rem;
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 10;
        }

        .admin-button:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.php">
            <img src="assets/images/logo.png" alt="Cleaver Kids Logo" class="logo">
        </a>
        <div class="header-content">
            <h1>Vocabulary Items</h1>
        </div>
        <a href="admin/login.php" class="admin-button">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
            </svg>
            Admin
        </a>
    </header>

    <nav class="nav">
        <a href="index.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            Home
        </a>
        <a href="vocabulary.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-1 9h-4v4h-2v-4H9V9h4V5h2v4h4v2z"/>
            </svg>
            Vocabulary
        </a>
        <a href="games.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M21 6H3c-1.1 0-2 .9-2 2v8c0 1.1.9 2 2 2h18c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-10 7H8v3H6v-3H3v-2h3V8h2v3h3v2zm4.5 2c-.83 0-1.5-.67-1.5-15s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm4-3c-.83 0-1.5-.67-1.5-1.5S18.67 9 19.5 9s1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
            </svg>
            Games
        </a>
        <a href="videos.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M17 10.5V7c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1v10c0 .55.45 1 1 1h12c.55 0 1-.45 1-1v-3.5l4 4v-11l-4 4z"/>
            </svg>
            Videos
        </a>
        <a href="activities.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            Activities
        </a>
        <a href="comics.php">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z"/>
            </svg>
            Comics
        </a>
    </nav>

    <main class="main-content">
        <a href="vocabulary.php" class="back-btn">← Back to Categories</a>

        <h2 class="category-title"><?php echo htmlspecialchars($category['name']); ?></h2>

        <?php if (empty($vocabulary_items)): ?>
            <div class="empty-state">
                <p>No vocabulary items found in this category.</p>
            </div>
        <?php else: ?>
            <div class="vocabulary-grid">
                <?php foreach ($vocabulary_items as $item): ?>
                    <div class="vocabulary-card">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($item['word']); ?>" 
                             class="vocabulary-image">
                        <div class="vocabulary-info">
                            <h3 class="vocabulary-word">
                                <?php echo htmlspecialchars($item['word']); ?>
                                <svg class="speaker-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 5L6 9H2v6h4l5 4V5z"/>
                                    <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/>
                                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14"/>
                                </svg>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Cleaver Kids. All rights reserved.</p>
    </footer>

    <script>
        let currentSpeaker = null;

        function speakWord(word, speakerIcon) {
            // Stop any currently playing speech
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }

            // Create a new speech synthesis utterance
            const utterance = new SpeechSynthesisUtterance(word);
            utterance.rate = 0.8; // Slightly slower for better clarity
            utterance.pitch = 1;
            utterance.volume = 1;

            // Remove speaking class from all icons
            document.querySelectorAll('.speaker-icon').forEach(icon => icon.classList.remove('speaking'));

            // Animate the current icon
            if (speakerIcon) {
                speakerIcon.classList.add('speaking');
                currentSpeaker = speakerIcon;
            }

            utterance.onend = function() {
                if (currentSpeaker) {
                    currentSpeaker.classList.remove('speaking');
                    currentSpeaker = null;
                }
            };

            window.speechSynthesis.speak(utterance);
        }

        // Attach event listeners to all speaker icons
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.speaker-icon').forEach(function(icon) {
                icon.addEventListener('click', function(event) {
                    event.stopPropagation();
                    // Get the word from the parent .vocabulary-word
                    const word = icon.parentElement.childNodes[0].nodeValue.trim();
                    speakWord(word, icon);
                });
            });
        });
    </script>
</body>
</html> 