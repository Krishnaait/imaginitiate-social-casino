<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bingo - IMAGINITIATE Social Casino</title>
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

        .bingo-card-section {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .bingo-card {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
            padding: 1rem;
            border-radius: 8px;
            border: 2px solid var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .bingo-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .bingo-cell {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(139, 92, 246, 0.2);
            border: 2px solid var(--primary-purple);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-gold);
            transition: all 0.2s ease;
        }

        .bingo-cell:hover {
            background: rgba(139, 92, 246, 0.4);
            transform: scale(1.05);
        }

        .bingo-cell.marked {
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--accent-gold) 100%);
            color: var(--dark-bg);
            border-color: var(--primary-gold);
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        }

        .bingo-cell.free {
            background: rgba(16, 185, 129, 0.2);
            border-color: var(--success);
            color: var(--success);
            font-size: 1rem;
        }

        .bingo-cell.free.marked {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            color: white;
            border-color: var(--success);
        }

        .controls-section {
            background: rgba(139, 92, 246, 0.05);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .controls-section h3 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .number-caller {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            padding: 1.5rem;
            border-radius: 8px;
            border: 2px solid var(--primary-gold);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .number-caller h4 {
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .current-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .called-numbers {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
            min-height: 40px;
        }

        .called-number {
            background: rgba(139, 92, 246, 0.3);
            border: 1px solid var(--primary-purple);
            color: var(--primary-gold);
            padding: 0.4rem 0.8rem;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .call-button {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            margin-bottom: 1rem;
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
            font-size: 1.3rem;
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

        @media (max-width: 768px) {
            .game-content {
                grid-template-columns: 1fr;
            }

            .game-header h2 {
                font-size: 1.8rem;
            }

            .bingo-grid {
                gap: 0.3rem;
            }

            .bingo-cell {
                font-size: 1rem;
            }

            .current-number {
                font-size: 2.5rem;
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
            <h2>🎲 Bingo</h2>
            <p>Mark numbers and complete patterns to win!</p>
        </div>

        <div class="game-content">
            <!-- Bingo Card -->
            <div class="bingo-card-section">
                <h3 style="color: var(--primary-gold); margin-bottom: 1rem;">Your Card</h3>
                <div class="bingo-card">
                    <div class="bingo-grid" id="bingo-grid"></div>
                </div>

                <div class="game-stats">
                    <div class="stat-box">
                        <div class="stat-label">Marked</div>
                        <div class="stat-value" id="marked-count">0/25</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Status</div>
                        <div class="stat-value" id="card-status">Playing</div>
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <div class="controls-section">
                <h3>Game Controls</h3>

                <div class="result-message" id="result-message" style="display: none;"></div>

                <div class="number-caller">
                    <h4>Current Number</h4>
                    <div class="current-number" id="current-number">-</div>
                    <h4>Called Numbers</h4>
                    <div class="called-numbers" id="called-numbers"></div>
                </div>

                <button id="call-button" class="btn btn-primary call-button">CALL NUMBER</button>

                <div class="bet-input-group">
                    <label for="bet-amount">Bet Amount (20-500 Credits)</label>
                    <input type="number" id="bet-amount" placeholder="Enter bet amount" min="20" max="500" value="100">
                </div>

                <div class="action-buttons">
                    <button id="start-button" class="btn btn-primary">Start Game</button>
                    <button id="reset-button" class="btn btn-secondary">Reset Card</button>
                </div>

                <div class="game-stats" style="margin-top: 1rem;">
                    <div class="stat-box">
                        <div class="stat-label">Games Played</div>
                        <div class="stat-value" id="games-played">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Games Won</div>
                        <div class="stat-value" id="games-won">0</div>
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
    <script src="../js/bingo.js"></script>
</body>
</html>
