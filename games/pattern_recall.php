<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pattern Recall - Clever Kids</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Londrina+Solid&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Londrina Solid', cursive;
        }

        body {
            background-color: #8E89E6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .game-container {
            background-color: #6461A5;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            text-align: center;
            color: white;
        }

        .game-title {
            color: #333;
            margin-bottom: 20px;
        }

        .pattern-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin: 2rem 0;
        }

        .pattern-cell {
            width: 80px;
            height: 80px;
            background-color: #8E89E6;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .pattern-cell:hover {
            transform: scale(1.05);
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .pattern-cell.active {
            background-color: #6461A5;
            border: 3px solid #8E89E6;
        }

        .pattern-cell.highlight {
            background-color: #FF9800;
        }

        .score {
            font-size: 1.5rem;
            margin: 1rem 0;
            color: white;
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

        .controls {
            margin-top: 2rem;
        }

        button {
            background-color: #8E89E6;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 25px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
            margin: 0 0.5rem;
        }

        button:hover {
            background-color: #6461A5;
            transform: translateY(-2px);
        }

        .message {
            font-size: 1.2rem;
            margin: 1rem 0;
            color: white;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <h1 class="game-title">
            <svg class="icon" viewBox="0 0 24 24">
                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/>
            </svg>
            Pattern Recall
        </h1>
        <div class="level">Level: <span id="level">1</span></div>
        <div class="timer">Time: <span id="time">30</span>s</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="sequence-length">Sequence Length: <span id="sequenceLength">3</span></div>
        <div class="pattern-grid" id="patternGrid"></div>
        <div class="feedback" id="feedback"></div>
        <div class="button-container">
            <button class="restart-btn" onclick="restartGame()">Restart Game</button>
            <a href="../games.php"><button class="back-btn">Back to Games</button></a>
        </div>
    </div>

    <script>
        let score = 0;
        let level = 1;
        let timeLeft = 30;
        let timer;
        let sequence = [];
        let playerSequence = [];
        let isShowingPattern = false;
        let sequenceLength = 3;

        function createGrid() {
            const grid = document.getElementById('patternGrid');
            grid.innerHTML = '';
            for (let i = 0; i < 9; i++) {
                const cell = document.createElement('div');
                cell.className = 'pattern-cell';
                cell.dataset.index = i;
                cell.addEventListener('click', handleCellClick);
                grid.appendChild(cell);
            }
        }

        function generateSequence() {
            sequence = [];
            for (let i = 0; i < sequenceLength; i++) {
                sequence.push(Math.floor(Math.random() * 9));
            }
        }

        function showPattern() {
            isShowingPattern = true;
            let i = 0;
            const interval = setInterval(() => {
                if (i < sequence.length) {
                    const cell = document.querySelector(`[data-index="${sequence[i]}"]`);
                    cell.classList.add('highlight');
                    setTimeout(() => {
                        cell.classList.remove('highlight');
                    }, 500);
                    i++;
                } else {
                    clearInterval(interval);
                    isShowingPattern = false;
                    playerSequence = [];
                }
            }, 1000);
        }

        function handleCellClick() {
            if (isShowingPattern) return;
            
            const index = parseInt(this.dataset.index);
            playerSequence.push(index);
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
                score += 10 * level;
                document.getElementById('feedback').textContent = 'Correct!';
                document.getElementById('feedback').className = 'feedback correct';
                
                if (score >= level * 50) {
                    level++;
                    sequenceLength = Math.min(sequenceLength + 1, 9);
                    document.getElementById('level').textContent = level;
                    document.getElementById('sequenceLength').textContent = sequenceLength;
                }
            } else {
                document.getElementById('feedback').textContent = 'Try again!';
                document.getElementById('feedback').className = 'feedback incorrect';
            }

            document.getElementById('score').textContent = score;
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
            timeLeft = 30;
            sequenceLength = 3;
            document.getElementById('score').textContent = score;
            document.getElementById('level').textContent = level;
            document.getElementById('time').textContent = timeLeft;
            document.getElementById('sequenceLength').textContent = sequenceLength;
            document.getElementById('feedback').textContent = '';
            startTimer();
            generateSequence();
            showPattern();
        }

        // Initialize game
        createGrid();
        startTimer();
        generateSequence();
        showPattern();
    </script>
</body>
</html> 