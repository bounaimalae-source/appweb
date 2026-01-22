<?php
$games = [
    [
        'title' => 'Math Blaster',
        'image' => 'assets/images/games/math_blaster.png',
        'link' => 'games/math_blaster.php',
        'desc' => 'Master your math skills with fun challenges! 🧮'
    ],
    [
        'title' => 'Word Wiz',
        'image' => 'assets/images/games/word_wiz.png',
        'link' => 'games/word_wiz.php',
        'desc' => 'Expand your vocabulary with word puzzles! 📚'
    ],
    [
        'title' => 'Pattern Recall',
        'image' => 'assets/images/games/pattern_recall.png',
        'link' => 'games/pattern_recall.php',
        'desc' => 'Test your memory and recall patterns! 🧠'
    ],
    [
        'title' => 'Color Sequence',
        'image' => 'assets/images/games/color_sequence.png',
        'link' => 'games/color_sequence.php',
        'desc' => 'Follow the color sequence and challenge your brain! 🎨'
    ],
    [
        'title' => 'Memory Match',
        'image' => 'assets/images/games/memory_match.png',
        'link' => 'games/memory-match/index.html',
        'desc' => 'Match pairs and improve your memory! 🧩'
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - Cleaver Kids</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Londrina+Solid&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Londrina Solid', cursive; }
        body { background: linear-gradient(135deg, #f0f9ff 0%, #e1f5fe 100%); min-height: 100vh; }
        .header { background: linear-gradient(45deg, #4CAF50, #8BC34A); color: white; padding: 1rem 2rem; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1); position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; min-height: 120px; }
        .logo { width: auto; height: 100px; margin-right: 1.5rem; object-fit: contain; }
        .header-content { flex-grow: 1; text-align: center; padding-left: 1rem; }
        .admin-button { background-color: rgba(255, 255, 255, 0.2); color: white; padding: 0.8rem 1.5rem; border-radius: 20px; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s; border: 2px solid rgba(255, 255, 255, 0.3); cursor: pointer; font-weight: bold; font-size: 1.2rem; position: absolute; top: 20px; right: 20px; z-index: 10; }
        .admin-button:hover { background-color: rgba(255, 255, 255, 0.3); transform: translateY(-2px); box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2); }
        .nav { background: linear-gradient(45deg, #2196F3, #03A9F4); padding: 1rem; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .nav a { color: white; text-decoration: none; margin: 0 1rem; padding: 0.5rem 1rem; border-radius: 20px; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; }
        .nav a:hover { background-color: rgba(255,255,255,0.2); transform: translateY(-2px); }
        .main-content { max-width: 1200px; margin: 2rem auto; padding: 0 1rem; }
        .games-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; }
        .game-card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; transition: all 0.3s; text-decoration: none; color: inherit; display: flex; flex-direction: column; align-items: center; }
        .game-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
        .game-image { width: 100%; max-width: 100%; height: auto; display: block; background: #f0f0f0; }
        .game-info { padding: 1.5rem; text-align: center; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .game-title { color: #2196F3; font-size: 1.5rem; margin-bottom: 0.5rem; }
        .game-desc { color: #666; margin-bottom: 1rem; }
        .play-btn { background: #4CAF50; color: white; padding: 0.7rem 1.5rem; border-radius: 25px; text-decoration: none; font-size: 1rem; font-weight: bold; transition: all 0.3s; display: inline-block; }
        .play-btn:hover { background: #45a049; transform: translateY(-2px); }
        .footer { background: linear-gradient(45deg, #333, #444); color: white; text-align: center; padding: 1.5rem; position: relative; margin-top: 2rem; }
        .icon { width: 24px; height: 24px; fill: currentColor; }
    </style>
</head>
<body>
    <header class="header">
        <a href="index.php">
            <img src="assets/images/logo.png" alt="Cleaver Kids Logo" class="logo">
        </a>
        <div class="header-content">
            <h1>Games</h1>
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
        <div class="games-grid">
            <?php foreach ($games as $game): ?>
                <a href="<?php echo $game['link']; ?>" class="game-card">
                    <img src="<?php echo $game['image']; ?>" alt="<?php echo htmlspecialchars($game['title']); ?>" class="game-image">
                    <div class="game-info">
                        <div class="game-title"><?php echo htmlspecialchars($game['title']); ?></div>
                        <div class="game-desc"><?php echo htmlspecialchars($game['desc']); ?></div>
                        <span class="play-btn">Play Now</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Cleaver Kids. All rights reserved.</p>
    </footer>
</body>
</html> 