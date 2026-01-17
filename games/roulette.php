<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roulette - IMAGINITIATE Social Casino</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        .game-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .game-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .game-header h2 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--accent-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .game-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .roulette-section {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
            text-align: center;
        }

        #roulette-canvas {
            width: 100%;
            max-width: 300px;
            height: 300px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
            border-radius: 12px;
            border: 2px solid var(--primary-gold);
            margin: 0 auto 1rem;
            display: block;
        }

        .spin-button {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .betting-section {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .betting-section h3 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .bet-type-group {
            margin-bottom: 1.5rem;
        }

        .bet-type-group h4 {
            color: var(--accent-gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.8rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .bet-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(60px, 1fr));
            gap: 0.5rem;
        }

        .bet-btn {
            padding: 0.6rem;
            background: rgba(139, 92, 246, 0.2);
            border: 2px solid var(--primary-purple);
            color: var(--primary-purple);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .bet-btn:hover {
            background: var(--primary-purple);
            color: white;
        }

        .bet-btn.active {
            background: var(--primary-gold);
            border-color: var(--primary-gold);
            color: var(--dark-bg);
        }

        .bet-amount-section {
            background: rgba(255, 215, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .bet-amount-section label {
            display: block;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .bet-amount-section input {
            width: 100%;
            padding: 0.8rem;
            background: rgba(139, 92, 246, 0.1);
            border: 2px solid var(--primary-purple);
            color: var(--primary-gold);
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
        }

        .bet-amount-section input::placeholder {
            color: var(--text-muted);
        }

        .bet-controls {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .bet-controls button {
            flex: 1;
            padding: 0.6rem;
            background: rgba(139, 92, 246, 0.2);
            border: 2px solid var(--primary-purple);
            color: var(--primary-purple);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .bet-controls button:hover {
            background: var(--primary-purple);
            color: white;
        }

        .game-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .stat-box {
            background: rgba(139, 92, 246, 0.1);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.3rem;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-gold);
        }

        .result-message {
            background: rgba(16, 185, 129, 0.1);
            border: 2px solid var(--success);
            color: #A7F3D0;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 600;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .result-message.loss {
            background: rgba(239, 68, 68, 0.1);
            border-color: var(--danger);
            color: #FCA5A5;
        }

        @media (max-width: 768px) {
            .game-content {
                grid-template-columns: 1fr;
            }

            .game-header h2 {
                font-size: 1.8rem;
            }

            .bet-buttons {
                grid-template-columns: repeat(4, 1fr);
            }

            .game-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>IMAGINITIATE</h1>
            </div>
            <ul class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="../pages/games.php">Games</a></li>
                <li><a href="../pages/how-to-play.php">How to Play</a></li>
                <li><a href="../pages/about.php">About Us</a></li>
                <li><a href="../pages/faq.php">FAQ</a></li>
                <li><a href="../pages/contact.php">Contact</a></li>
            </ul>
            <div class="credits-display">
                <span id="credits-amount">10,000</span> Credits
            </div>
        </div>
    </nav>

    <!-- Game Container -->
    <div class="game-container">
        <div class="game-header">
            <h2>🎡 Roulette</h2>
            <p>Spin the wheel and test your luck!</p>
        </div>

        <div class="game-content">
            <!-- Roulette Wheel -->
            <div class="roulette-section">
                <canvas id="roulette-canvas"></canvas>
                <button id="spin-button" class="btn btn-primary spin-button">SPIN THE WHEEL</button>
                <div class="game-stats">
                    <div class="stat-box">
                        <div class="stat-label">Last Number</div>
                        <div class="stat-value" id="last-number">-</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Spins Today</div>
                        <div class="stat-value" id="spins-count">0</div>
                    </div>
                </div>
            </div>

            <!-- Betting Section -->
            <div class="betting-section">
                <h3>Place Your Bet</h3>

                <div class="result-message" id="result-message" style="display: none;"></div>

                <div class="bet-amount-section">
                    <label for="bet-amount">Bet Amount (Credits)</label>
                    <input type="number" id="bet-amount" placeholder="Enter bet amount" min="10" max="1000" value="100">
                </div>

                <div class="bet-controls">
                    <button onclick="setBetAmount(50)">+50</button>
                    <button onclick="setBetAmount(100)">+100</button>
                    <button onclick="clearBet()">Clear</button>
                </div>

                <div class="bet-type-group">
                    <h4>Red or Black</h4>
                    <div class="bet-buttons">
                        <button class="bet-btn" onclick="selectBet('red')" data-bet="red">🔴 Red</button>
                        <button class="bet-btn" onclick="selectBet('black')" data-bet="black">⚫ Black</button>
                    </div>
                </div>

                <div class="bet-type-group">
                    <h4>Odd or Even</h4>
                    <div class="bet-buttons">
                        <button class="bet-btn" onclick="selectBet('odd')" data-bet="odd">Odd</button>
                        <button class="bet-btn" onclick="selectBet('even')" data-bet="even">Even</button>
                    </div>
                </div>

                <div class="bet-type-group">
                    <h4>Number (1-36)</h4>
                    <div class="bet-buttons" id="number-buttons"></div>
                </div>

                <div class="game-stats">
                    <div class="stat-box">
                        <div class="stat-label">Your Bet</div>
                        <div class="stat-value" id="current-bet">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Potential Win</div>
                        <div class="stat-value" id="potential-win">0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 3rem;">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5>IMAGINITIATE</h5>
                    <p>Your destination for free social casino entertainment.</p>
                </div>
                <div class="footer-section">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="../pages/games.php">Games</a></li>
                        <li><a href="../pages/how-to-play.php">How to Play</a></li>
                        <li><a href="../pages/faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="../pages/terms.php">Terms & Conditions</a></li>
                        <li><a href="../pages/privacy.php">Privacy Policy</a></li>
                        <li><a href="../pages/responsible-gaming.php">Responsible Gaming</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 IMAGINITIATE VENTURES PRIVATE LIMITED. All rights reserved. For Entertainment Purposes Only.</p>
            </div>
        </div>
    </footer>

    <script src="../js/credits.js"></script>
    <script src="../js/roulette.js"></script>
</body>
</html>
