<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slots - IMAGINITIATE Social Casino</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        .game-container {
            max-width: 900px;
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
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .slots-machine {
            background: linear-gradient(135deg, #1a1f3a 0%, #2d1b4e 100%);
            padding: 2rem;
            border-radius: 12px;
            border: 3px solid var(--primary-gold);
            margin-bottom: 2rem;
            box-shadow: 0 10px 40px rgba(255, 215, 0, 0.2);
        }

        .reels-container {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            background: rgba(0, 0, 0, 0.3);
            padding: 1.5rem;
            border-radius: 8px;
        }

        .reel {
            width: 100px;
            height: 120px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.3) 0%, rgba(255, 215, 0, 0.1) 100%);
            border: 2px solid var(--primary-gold);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            font-weight: bold;
            overflow: hidden;
            position: relative;
        }

        .reel-symbol {
            animation: spin 0.1s linear;
        }

        @keyframes spin {
            from {
                transform: translateY(-100%);
            }
            to {
                transform: translateY(0);
            }
        }

        .spin-button {
            width: 100%;
            padding: 1rem;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .game-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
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

        .quick-bet-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .quick-bet-btn {
            padding: 0.6rem;
            background: rgba(139, 92, 246, 0.2);
            border: 2px solid var(--primary-purple);
            color: var(--primary-purple);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .quick-bet-btn:hover {
            background: var(--primary-purple);
            color: white;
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

        .payline-info {
            background: rgba(255, 215, 0, 0.05);
            padding: 1rem;
            border-radius: 8px;
            border-left: 3px solid var(--primary-gold);
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .game-header h2 {
                font-size: 1.8rem;
            }

            .reels-container {
                gap: 0.5rem;
                padding: 1rem;
            }

            .reel {
                width: 80px;
                height: 100px;
                font-size: 2.5rem;
            }

            .quick-bet-buttons {
                grid-template-columns: repeat(3, 1fr);
            }

            .game-stats {
                grid-template-columns: repeat(2, 1fr);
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
            <h2>🎰 Classic Slots</h2>
            <p>Spin the reels and hit the jackpot!</p>
        </div>

        <div class="game-content">
            <div class="result-message" id="result-message" style="display: none;"></div>

            <div class="slots-machine">
                <div class="reels-container">
                    <div class="reel" id="reel-1">🍎</div>
                    <div class="reel" id="reel-2">🍎</div>
                    <div class="reel" id="reel-3">🍎</div>
                </div>

                <button id="spin-button" class="btn btn-primary spin-button">SPIN</button>

                <div class="game-stats">
                    <div class="stat-box">
                        <div class="stat-label">Total Spins</div>
                        <div class="stat-value" id="total-spins">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Total Wins</div>
                        <div class="stat-value" id="total-wins">0</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Win Rate</div>
                        <div class="stat-value" id="win-rate">0%</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Last Win</div>
                        <div class="stat-value" id="last-win">-</div>
                    </div>
                </div>
            </div>

            <div class="controls-section">
                <h3>Bet Amount</h3>

                <div class="bet-input-group">
                    <label for="bet-amount">Enter Bet (5-500 Credits)</label>
                    <input type="number" id="bet-amount" placeholder="Enter bet amount" min="5" max="500" value="50">
                </div>

                <div class="quick-bet-buttons">
                    <button class="quick-bet-btn" onclick="setBet(5)">5</button>
                    <button class="quick-bet-btn" onclick="setBet(25)">25</button>
                    <button class="quick-bet-btn" onclick="setBet(50)">50</button>
                    <button class="quick-bet-btn" onclick="setBet(100)">100</button>
                </div>

                <div class="payline-info">
                    <strong>Payouts:</strong><br>
                    🍎🍎🍎 = 10x Bet | 🍊🍊🍊 = 15x Bet | 🍋🍋🍋 = 20x Bet | 🎰🎰🎰 = 50x Bet | 💎💎💎 = 100x Bet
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
    <script src="../js/slots.js"></script>
</body>
</html>
