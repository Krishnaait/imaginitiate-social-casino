<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rummy - IMAGINITIATE Social Casino</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        .game-container {
            max-width: 1200px;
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

        .game-board {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .game-board h3 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .hand-section {
            background: rgba(139, 92, 246, 0.05);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .hand-section h4 {
            color: var(--accent-gold);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .cards-display {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            min-height: 100px;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 60px;
            height: 90px;
            background: linear-gradient(135deg, #FFFFFF 0%, #F0F0F0 100%);
            border: 2px solid #333;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }

        .card.selected {
            border-color: var(--primary-gold);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
        }

        .card.red {
            color: #FF0000;
        }

        .card.black {
            color: #000000;
        }

        .table-section {
            background: rgba(16, 185, 129, 0.1);
            padding: 1.5rem;
            border-radius: 8px;
            border: 2px solid var(--success);
            margin-bottom: 1.5rem;
            min-height: 120px;
        }

        .table-section h4 {
            color: var(--success);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
        }

        .table-cards {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            min-height: 80px;
            align-items: center;
        }

        .controls-section {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .controls-section h3 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }

        .game-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-box {
            background: rgba(139, 92, 246, 0.1);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            text-align: center;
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

        .bet-input-group {
            margin-bottom: 1rem;
        }

        .bet-input-group label {
            display: block;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .bet-input-group input {
            width: 100%;
            padding: 0.8rem;
            background: rgba(139, 92, 246, 0.1);
            border: 2px solid var(--primary-purple);
            color: var(--primary-gold);
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .action-buttons button {
            padding: 0.8rem;
            font-size: 0.95rem;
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

        .game-info {
            background: rgba(255, 215, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid var(--primary-gold);
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .game-content {
                grid-template-columns: 1fr;
            }

            .game-header h2 {
                font-size: 1.8rem;
            }

            .card {
                width: 50px;
                height: 75px;
                font-size: 1rem;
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
            <h2>🃏 Rummy</h2>
            <p>Strategic card game with exciting gameplay!</p>
        </div>

        <div class="game-content">
            <!-- Game Board -->
            <div class="game-board">
                <h3>Game Board</h3>

                <div class="hand-section">
                    <h4>Your Hand</h4>
                    <div class="cards-display" id="player-hand"></div>
                </div>

                <div class="table-section">
                    <h4>Table (Melds)</h4>
                    <div class="table-cards" id="table-melds"></div>
                </div>

                <div class="hand-section">
                    <h4>Opponent's Hand</h4>
                    <div class="cards-display" id="opponent-hand"></div>
                </div>
            </div>

            <!-- Controls -->
            <div class="controls-section">
                <h3>Game Controls</h3>

                <div class="result-message" id="result-message" style="display: none;"></div>

                <div class="game-stats">
                    <div class="stat-box">
                        <div class="stat-label">Your Score</div>
                        <div class="stat-value" id="player-score">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Opponent Score</div>
                        <div class="stat-value" id="opponent-score">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Round</div>
                        <div class="stat-value" id="round-number">1</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Status</div>
                        <div class="stat-value" id="game-status">Waiting</div>
                    </div>
                </div>

                <div class="bet-input-group">
                    <label for="bet-amount">Bet Amount (50-2000 Credits)</label>
                    <input type="number" id="bet-amount" placeholder="Enter bet amount" min="50" max="2000" value="100">
                </div>

                <div class="action-buttons">
                    <button id="start-button" class="btn btn-primary">Start Game</button>
                    <button id="reset-button" class="btn btn-secondary">New Game</button>
                </div>

                <div class="game-info">
                    <strong>How to Play:</strong><br>
                    • Click cards to select them<br>
                    • Form sets (same rank) or sequences (same suit)<br>
                    • Click "Declare" when ready<br>
                    • First to declare wins the round!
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
    <script src="../js/rummy.js"></script>
</body>
</html>
