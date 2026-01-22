<?php
require_once '../includes/db_connect.php';
// Fetch all vocabulary words from the database
try {
    $stmt = $pdo->query("SELECT word FROM vocabulary_items");
    $vocabWords = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch(PDOException $e) {
    $vocabWords = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Wiz - Clever Kids</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Londrina+Solid:wght@400;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Londrina Solid', cursive;
        }

        body {
            background-color: #8E89E6;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .game-container {
            background-color: #6461A5;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            width: 100%;
            text-align: center;
        }

        .game-title {
            color: #333;
            margin-bottom: 20px;
        }

        .word-container {
            font-size: 36px;
            margin: 20px 0;
            color: #2196F3;
            letter-spacing: 5px;
        }

        .input-container {
            margin: 20px 0;
        }

        .answer-input {
            font-size: 24px;
            padding: 10px;
            width: 200px;
            text-align: center;
            border: 2px solid #2196F3;
            border-radius: 5px;
            text-transform: uppercase;
        }

        .score {
            font-size: 20px;
            margin: 20px 0;
        }

        .timer {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .level {
            font-size: 18px;
            margin-bottom: 20px;
            color: #4CAF50;
        }

        .restart-btn, .back-btn, .hint-btn {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px;
        }

        .back-btn {
            background-color: #2196F3;
        }

        .hint-btn {
            background-color: #FF9800;
        }

        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .feedback {
            font-size: 18px;
            margin: 10px 0;
            height: 24px;
        }

        .correct {
            color: #4CAF50;
        }

        .incorrect {
            color: #f44336;
        }

        .hint {
            font-size: 18px;
            margin: 10px 0;
            color: #FF9800;
        }

        .rules-container {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            text-align: left;
        }

        .rules-title {
            color: #2196F3;
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .rules-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .rules-list li {
            margin: 8px 0;
            padding-left: 20px;
            position: relative;
        }

        .rules-list li:before {
            content: "•";
            color: #4CAF50;
            position: absolute;
            left: 0;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1 class="game-title">🧩 Word Wiz</h1>
        <div class="rules-container">
            <div class="rules-title">How to Play:</div>
            <ul class="rules-list">
                <li>Unscramble the letters to form a word</li>
                <li>Type your answer and press Enter</li>
                <li>Earn points based on speed:
                    <ul>
                        <li>Under 5 seconds: 10 points</li>
                        <li>Under 10 seconds: 5 points</li>
                        <li>Over 10 seconds: 2 points</li>
                    </ul>
                </li>
                <li>Use hints when stuck (up to 2 per word)</li>
                <li>Level up every 50 points</li>
                <li>Words are now taken from the vocabulary content dynamically!</li>
                <li>Game ends when time runs out</li>
            </ul>
        </div>
        <div class="level">Level: <span id="level">1</span></div>
        <div class="timer">Time: <span id="time">60</span>s</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="word-container" id="scrambledWord"></div>
        <div class="hint" id="hint"></div>
        <div class="input-container">
            <input type="text" class="answer-input" id="answer" placeholder="Type your answer" autofocus>
        </div>
        <div class="feedback" id="feedback"></div>
        <div class="button-container">
            <button class="hint-btn" onclick="showHint()">Get Hint</button>
            <button class="restart-btn" onclick="restartGame()">Restart Game</button>
            <a href="../games.php"><button class="back-btn">Back to Games</button></a>
        </div>
    </div>

    <script>
        // Words from vocabulary content (PHP to JS)
        const vocabWords = <?php echo json_encode(array_values(array_unique(array_filter($vocabWords, function($w){ return strlen($w) > 2; }))), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        // Optionally, add some simple words for level 1
        const simpleWords = ['CAT', 'DOG', 'SUN', 'HAT', 'RUN', 'BIG', 'RED', 'BLUE'];
        // Merge and shuffle all words
        function shuffle(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
            return array;
        }
        let allWords = shuffle([...simpleWords, ...vocabWords.map(w => w.toUpperCase())]);
        let score = 0;
        let level = 1;
        let timeLeft = 60;
        let timer;
        let currentWord = '';
        let startTime;
        let hintsUsed = 0;
        let usedWords = [];

        function scrambleWord(word) {
            return word.split('').sort(() => Math.random() - 0.5).join('');
        }

        function getNextWord() {
            // Remove used words from the pool
            let available = allWords.filter(w => !usedWords.includes(w));
            if (available.length === 0) {
                usedWords = [];
                available = allWords;
            }
            // For higher levels, prefer longer words
            let filtered = available;
            if (level >= 2) filtered = available.filter(w => w.length >= 5);
            if (level >= 3) filtered = available.filter(w => w.length >= 7);
            if (filtered.length === 0) filtered = available;
            return filtered[Math.floor(Math.random() * filtered.length)];
        }

        function generateWord() {
            currentWord = getNextWord();
            usedWords.push(currentWord);
            const scrambled = scrambleWord(currentWord);
            document.getElementById('scrambledWord').textContent = scrambled;
            document.getElementById('answer').value = '';
            document.getElementById('answer').focus();
            document.getElementById('hint').textContent = '';
            hintsUsed = 0;
            startTime = Date.now();
        }

        function showHint() {
            if (hintsUsed < 2) {
                const hint = currentWord.substring(0, hintsUsed + 1);
                document.getElementById('hint').textContent = `Hint: ${hint}`;
                hintsUsed++;
            }
        }

        function checkAnswer() {
            const userAnswer = document.getElementById('answer').value.toUpperCase();
            const timeTaken = (Date.now() - startTime) / 1000;
            let points = 0;

            if (userAnswer === currentWord) {
                if (timeTaken < 5) {
                    points = 10;
                } else if (timeTaken < 10) {
                    points = 5;
                } else {
                    points = 2;
                }
                score += points;
                document.getElementById('feedback').textContent = `Correct! +${points} points`;
                document.getElementById('feedback').className = 'feedback correct';
                
                if (score >= level * 50) {
                    level++;
                    document.getElementById('level').textContent = level;
                }
            } else {
                document.getElementById('feedback').textContent = 'Try again!';
                document.getElementById('feedback').className = 'feedback incorrect';
            }

            document.getElementById('score').textContent = score;
            generateWord();
        }

        function startTimer() {
            timer = setInterval(() => {
                timeLeft--;
                document.getElementById('time').textContent = timeLeft;
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    alert(`Game Over! Your score: ${score}`);
                }
            }, 1000);
        }

        function restartGame() {
            clearInterval(timer);
            score = 0;
            level = 1;
            timeLeft = 60;
            usedWords = [];
            document.getElementById('score').textContent = score;
            document.getElementById('level').textContent = level;
            document.getElementById('time').textContent = timeLeft;
            document.getElementById('feedback').textContent = '';
            document.getElementById('hint').textContent = '';
            startTimer();
            generateWord();
        }

        document.getElementById('answer').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkAnswer();
            }
        });

        // Initialize game
        startTimer();
        generateWord();
    </script>
</body>
</html> 