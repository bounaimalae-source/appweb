<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Color Sequence Master - Clever Kids</title>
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

        .color-wheel {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 20px auto;
            max-width: 400px;
        }

        .color-segment {
            aspect-ratio: 1;
            border-radius: 50%;
            cursor: pointer;
            transition: transform 0.3s, filter 0.3s;
            position: relative;
            overflow: hidden;
        }

        .color-segment:hover {
            transform: scale(1.05);
        }

        .color-segment.active {
            filter: brightness(1.2);
            transform: scale(1.1);
        }

        .color-segment::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
        }

        .red { background-color: #ff4444; }
        .blue { background-color: #4444ff; }
        .green { background-color: #44ff44; }
        .yellow { background-color: #ffff44; }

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

        .restart-btn, .back-btn {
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

        .button-container {
            display: flex;
            justify-content: center;
            gap: 10px;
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

        .sequence-length {
            font-size: 18px;
            margin: 10px 0;
            color: #2196F3;
        }

        .combo {
            font-size: 18px;
            margin: 10px 0;
            color: #FF9800;
        }

        .difficulty-selector {
            margin: 20px 0;
        }

        .difficulty-btn {
            background-color: #FF9800;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin: 0 5px;
        }

        .difficulty-btn.active {
            background-color: #F57C00;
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
        <h1 class="game-title">🎨 Color Sequence Master</h1>
        <div class="rules-container">
            <div class="rules-title">How to Play:</div>
            <ul class="rules-list">
                <li>Watch the color sequence carefully</li>
                <li>Click the colors in the same order</li>
                <li>Earn points for correct sequences</li>
                <li>Build combos for bonus points</li>
                <li>Choose difficulty level:
                    <ul>
                        <li>Normal: Standard speed</li>
                        <li>Fast: Quicker sequences</li>
                        <li>Expert: Very fast sequences</li>
                    </ul>
                </li>
                <li>Level up every 100 points</li>
                <li>Higher levels have longer sequences</li>
                <li>Game ends when time runs out</li>
            </ul>
        </div>
        <div class="level">Level: <span id="level">1</span></div>
        <div class="timer">Time: <span id="time">60</span>s</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="combo">Combo: <span id="combo">0</span>x</div>
        <div class="sequence-length">Sequence Length: <span id="sequenceLength">3</span></div>
        <div class="difficulty-selector">
            <button class="difficulty-btn active" onclick="changeDifficulty('normal')">Normal</button>
            <button class="difficulty-btn" onclick="changeDifficulty('fast')">Fast</button>
            <button class="difficulty-btn" onclick="changeDifficulty('expert')">Expert</button>
        </div>
        <div class="color-wheel">
            <div class="color-segment red" data-color="red"></div>
            <div class="color-segment blue" data-color="blue"></div>
            <div class="color-segment green" data-color="green"></div>
            <div class="color-segment yellow" data-color="yellow"></div>
        </div>
        <div class="feedback" id="feedback"></div>
        <div class="button-container">
            <button class="restart-btn" onclick="restartGame()">Restart Game</button>
            <a href="../games.php"><button class="back-btn">Back to Games</button></a>
        </div>
    </div>

    <script>
        const colors = ['red', 'blue', 'green', 'yellow'];
        let score = 0;
        let level = 1;
        let timeLeft = 60;
        let timer;
        let sequence = [];
        let playerSequence = [];
        let isShowingPattern = false;
        let sequenceLength = 3;
        let combo = 0;
        let difficulty = 'normal';
        let showSpeed = 1000;
        let hideSpeed = 500;

        function createColorWheel() {
            const segments = document.querySelectorAll('.color-segment');
            segments.forEach(segment => {
                segment.addEventListener('click', handleColorClick);
            });
        }

        function generateSequence() {
            sequence = [];
            for (let i = 0; i < sequenceLength; i++) {
                sequence.push(colors[Math.floor(Math.random() * colors.length)]);
            }
        }

        function showPattern() {
            isShowingPattern = true;
            let i = 0;
            const interval = setInterval(() => {
                if (i < sequence.length) {
                    const segment = document.querySelector(`[data-color="${sequence[i]}"]`);
                    segment.classList.add('active');
                    setTimeout(() => {
                        segment.classList.remove('active');
                    }, hideSpeed);
                    i++;
                } else {
                    clearInterval(interval);
                    isShowingPattern = false;
                    playerSequence = [];
                }
            }, showSpeed);
        }

        function handleColorClick() {
            if (isShowingPattern) return;
            
            const color = this.dataset.color;
            playerSequence.push(color);
            this.classList.add('active');
            setTimeout(() => {
                this.classList.remove('active');
            }, 300);

            if (playerSequence.length === sequence.length) {
                checkSequence();
            }
        }

        function checkSequence() {
            const isCorrect = sequence.every((value, index) => value === playerSequence[index]);
            if (isCorrect) {
                combo++;
                score += 10 * level * combo;
                document.getElementById('feedback').textContent = `Correct! +${10 * level * combo} points`;
                document.getElementById('feedback').className = 'feedback correct';
                
                if (score >= level * 100) {
                    level++;
                    sequenceLength = Math.min(sequenceLength + 1, 8);
                    document.getElementById('level').textContent = level;
                    document.getElementById('sequenceLength').textContent = sequenceLength;
                }
            } else {
                combo = 0;
                document.getElementById('feedback').textContent = 'Try again!';
                document.getElementById('feedback').className = 'feedback incorrect';
            }

            document.getElementById('score').textContent = score;
            document.getElementById('combo').textContent = combo;
            setTimeout(() => {
                generateSequence();
                showPattern();
            }, 1000);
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
            sequenceLength = 3;
            combo = 0;
            document.getElementById('score').textContent = score;
            document.getElementById('level').textContent = level;
            document.getElementById('time').textContent = timeLeft;
            document.getElementById('sequenceLength').textContent = sequenceLength;
            document.getElementById('combo').textContent = combo;
            document.getElementById('feedback').textContent = '';
            startTimer();
            generateSequence();
            showPattern();
        }

        function changeDifficulty(newDifficulty) {
            difficulty = newDifficulty;
            document.querySelectorAll('.difficulty-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            switch(difficulty) {
                case 'fast':
                    showSpeed = 800;
                    hideSpeed = 400;
                    break;
                case 'expert':
                    showSpeed = 600;
                    hideSpeed = 300;
                    break;
                default:
                    showSpeed = 1000;
                    hideSpeed = 500;
            }

            restartGame();
        }

        // Initialize game
        createColorWheel();
        startTimer();
        generateSequence();
        showPattern();
    </script>
</body>
</html> 