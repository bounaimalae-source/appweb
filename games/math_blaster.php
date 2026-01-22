<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Math Blaster - Clever Kids</title>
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

        .equation {
            font-size: 36px;
            margin: 20px 0;
            color: #2196F3;
        }

        .input-container {
            margin: 20px 0;
        }

        .answer-input {
            font-size: 24px;
            padding: 10px;
            width: 100px;
            text-align: center;
            border: 2px solid #2196F3;
            border-radius: 5px;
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
        <h1 class="game-title">🚀 Math Blaster</h1>
        <div class="rules-container">
            <div class="rules-title">How to Play:</div>
            <ul class="rules-list">
                <li>Solve math problems as quickly as possible</li>
                <li>Type your answer and press Enter</li>
                <li>Earn points based on speed:
                    <ul>
                        <li>Under 2 seconds: 10 points</li>
                        <li>Under 5 seconds: 5 points</li>
                        <li>Over 5 seconds: 2 points</li>
                    </ul>
                </li>
                <li>Level up every 50 points</li>
                <li>Higher levels have larger numbers</li>
                <li>Game ends when time runs out</li>
            </ul>
        </div>
        <div class="level">Level: <span id="level">1</span></div>
        <div class="timer">Time: <span id="time">30</span>s</div>
        <div class="score">Score: <span id="score">0</span></div>
        <div class="equation" id="equation"></div>
        <div class="input-container">
            <input type="number" class="answer-input" id="answer" placeholder="?" autofocus>
        </div>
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
        let currentEquation = {};
        let startTime;

        function generateEquation() {
            const operations = ['+', '-', '×'];
            const operation = operations[Math.floor(Math.random() * operations.length)];
            let num1, num2, answer;

            switch(level) {
                case 1:
                    num1 = Math.floor(Math.random() * 10) + 1;
                    num2 = Math.floor(Math.random() * 10) + 1;
                    break;
                case 2:
                    num1 = Math.floor(Math.random() * 20) + 1;
                    num2 = Math.floor(Math.random() * 20) + 1;
                    break;
                case 3:
                    num1 = Math.floor(Math.random() * 50) + 1;
                    num2 = Math.floor(Math.random() * 50) + 1;
                    break;
            }

            switch(operation) {
                case '+':
                    answer = num1 + num2;
                    break;
                case '-':
                    answer = num1 - num2;
                    break;
                case '×':
                    answer = num1 * num2;
                    break;
            }

            currentEquation = { num1, num2, operation, answer };
            document.getElementById('equation').textContent = `${num1} ${operation} ${num2} = ?`;
            document.getElementById('answer').value = '';
            document.getElementById('answer').focus();
            startTime = Date.now();
        }

        function checkAnswer() {
            const userAnswer = parseInt(document.getElementById('answer').value);
            const timeTaken = (Date.now() - startTime) / 1000;
            let points = 0;

            if (userAnswer === currentEquation.answer) {
                if (timeTaken < 2) {
                    points = 10;
                } else if (timeTaken < 5) {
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
            generateEquation();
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
            document.getElementById('score').textContent = score;
            document.getElementById('level').textContent = level;
            document.getElementById('time').textContent = timeLeft;
            document.getElementById('feedback').textContent = '';
            startTimer();
            generateEquation();
        }

        document.getElementById('answer').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkAnswer();
            }
        });

        // Initialize game
        startTimer();
        generateEquation();
    </script>
</body>
</html> 