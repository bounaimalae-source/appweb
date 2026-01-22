<?php
require_once '../includes/db_connect.php';
require_once '../includes/session.php';

// Check if user is logged in as admin
requireAdmin();

// Get category ID from URL
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($category_id <= 0) {
    header('Location: categories.php');
    exit();
}

try {
    // Get category details
    $stmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $category = $stmt->fetch();

    if (!$category) {
        header('Location: categories.php');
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

        .add-btn {
            display: inline-block;
            background: #4CAF50;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .add-btn:hover {
            background: #45a049;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>Vocabulary Items</h1>
        <div class="admin-info">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </header>

    <main class="main-content">
        <a href="categories.php" class="back-btn">← Back to Categories</a>

        <h2 class="category-title"><?php echo htmlspecialchars($category['name']); ?></h2>

        <?php if (empty($vocabulary_items)): ?>
            <div class="empty-state">
                <p>No vocabulary items found in this category.</p>
                <a href="add_word.php?category=<?php echo $category_id; ?>" class="add-btn">Add New Word</a>
            </div>
        <?php else: ?>
            <div class="vocabulary-grid">
                <?php foreach ($vocabulary_items as $item): ?>
                    <div class="vocabulary-card" onclick="speakWord('<?php echo htmlspecialchars($item['word']); ?>')">
                        <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" 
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
                            <div class="action-buttons">
                                <a href="edit_word.php?id=<?php echo $item['id']; ?>" 
                                   class="edit-btn"
                                   onclick="event.stopPropagation();">Edit</a>
                                <form method="POST" action="delete_word.php" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" class="delete-btn" 
                                            onclick="event.stopPropagation(); return confirm('Are you sure you want to delete this word?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="add_word.php?category=<?php echo $category_id; ?>" class="add-btn">Add New Word</a>
            </div>
        <?php endif; ?>
    </main>

    <script>
        let currentSpeaker = null;

        function speakWord(word) {
            // Stop any currently playing speech
            if (window.speechSynthesis.speaking) {
                window.speechSynthesis.cancel();
            }

            // Create a new speech synthesis utterance
            const utterance = new SpeechSynthesisUtterance(word);
            
            // Configure the speech
            utterance.rate = 0.8; // Slightly slower for better clarity
            utterance.pitch = 1;
            utterance.volume = 1;

            // Get all speaker icons
            const speakerIcons = document.querySelectorAll('.speaker-icon');
            
            // Remove speaking class from all icons
            speakerIcons.forEach(icon => icon.classList.remove('speaking'));

            // Find the speaker icon for this word
            const wordElement = document.querySelector(`.vocabulary-word:contains('${word}')`);
            if (wordElement) {
                const speakerIcon = wordElement.querySelector('.speaker-icon');
                if (speakerIcon) {
                    speakerIcon.classList.add('speaking');
                    currentSpeaker = speakerIcon;
                }
            }

            // Handle speech end
            utterance.onend = function() {
                if (currentSpeaker) {
                    currentSpeaker.classList.remove('speaking');
                    currentSpeaker = null;
                }
            };

            // Speak the word
            window.speechSynthesis.speak(utterance);
        }

        // Add contains selector to jQuery-like functionality
        Element.prototype.matches = Element.prototype.matches || Element.prototype.msMatchesSelector;
        Element.prototype.closest = Element.prototype.closest || function(selector) {
            let el = this;
            while (el) {
                if (el.matches(selector)) {
                    return el;
                }
                el = el.parentElement;
            }
            return null;
        };

        // Add contains method to NodeList
        NodeList.prototype.forEach = Array.prototype.forEach;
    </script>
</body>
</html> 