<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games - IMAGINITIATE Social Casino</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        .games-page-header {
            padding: 3rem 0;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
            border-bottom: 2px solid var(--primary-gold);
        }

        .games-page-header h2 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--accent-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .games-page-header p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .games-container {
            padding: 3rem 0;
        }

        .games-full-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .game-full-card {
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .game-full-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary-gold);
            box-shadow: 0 20px 40px rgba(255, 215, 0, 0.15);
        }

        .game-header {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2) 0%, rgba(255, 215, 0, 0.1) 100%);
            padding: 2rem;
            text-align: center;
            border-bottom: 2px solid var(--border-color);
        }

        .game-icon-large {
            font-size: 5rem;
            margin-bottom: 1rem;
        }

        .game-full-card h3 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }

        .game-difficulty {
            display: inline-block;
            background: rgba(255, 215, 0, 0.2);
            color: var(--primary-gold);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        .game-body {
            padding: 1.5rem;
        }

        .game-description {
            color: var(--text-muted);
            margin-bottom: 1rem;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .game-features {
            background: rgba(139, 92, 246, 0.05);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .game-features h5 {
            color: var(--accent-gold);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .game-features ul {
            list-style: none;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .game-features li {
            padding: 0.3rem 0;
            display: flex;
            align-items: center;
        }

        .game-features li:before {
            content: '✓';
            color: var(--success);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .game-min-bet {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--success);
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #A7F3D0;
        }

        .game-min-bet strong {
            color: var(--success);
        }

        .game-footer {
            display: flex;
            gap: 1rem;
        }

        .game-footer .btn {
            flex: 1;
        }

        .coming-soon {
            opacity: 0.6;
            pointer-events: none;
        }

        .coming-soon-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .game-full-card {
            position: relative;
        }

        @media (max-width: 768px) {
            .games-full-grid {
                grid-template-columns: 1fr;
            }

            .game-full-card h3 {
                font-size: 1.5rem;
            }

            .game-icon-large {
                font-size: 4rem;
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
                <li><a href="games.php" class="active">Games</a></li>
                <li><a href="how-to-play.php">How to Play</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="credits-display">
                <span id="credits-amount">10,000</span> Credits
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="games-page-header">
        <div class="container">
            <h2>Our Games</h2>
            <p>Choose from our collection of exciting free-to-play casino games</p>
        </div>
    </section>

    <!-- Games Container -->
    <section class="games-container">
        <div class="container">
            <div class="games-full-grid">
                <!-- Roulette -->
                <div class="game-full-card">
                    <div class="game-header">
                        <div class="game-icon-large">🎡</div>
                        <h3>Roulette</h3>
                        <span class="game-difficulty">Luck-Based</span>
                    </div>
                    <div class="game-body">
                        <p class="game-description">
                            Experience the thrill of classic roulette. Spin the wheel, place your bets on numbers or colors, and watch as the ball lands on your lucky number. Pure entertainment and excitement!
                        </p>
                        <div class="game-features">
                            <h5>Game Features</h5>
                            <ul>
                                <li>Realistic spinning wheel</li>
                                <li>Multiple betting options</li>
                                <li>Smooth animations</li>
                                <li>Quick rounds</li>
                            </ul>
                        </div>
                        <div class="game-min-bet">
                            <strong>Min Bet:</strong> 10 Credits | <strong>Max Bet:</strong> 1,000 Credits
                        </div>
                        <div class="game-footer">
                            <a href="../games/roulette.php" class="btn btn-primary">Play Now</a>
                            <a href="how-to-play.php#roulette" class="btn btn-secondary">How to Play</a>
                        </div>
                    </div>
                </div>

                <!-- Slots -->
                <div class="game-full-card">
                    <div class="game-header">
                        <div class="game-icon-large">🎰</div>
                        <h3>Slots</h3>
                        <span class="game-difficulty">Luck-Based</span>
                    </div>
                    <div class="game-body">
                        <p class="game-description">
                            Spin the reels and hit the jackpot! Our classic slot machine features animated reels with exciting symbols. Match three symbols to win big and enjoy the rush of victory!
                        </p>
                        <div class="game-features">
                            <h5>Game Features</h5>
                            <ul>
                                <li>3 animated reels</li>
                                <li>Multiple paylines</li>
                                <li>Wild symbols</li>
                                <li>Bonus multipliers</li>
                            </ul>
                        </div>
                        <div class="game-min-bet">
                            <strong>Min Bet:</strong> 5 Credits | <strong>Max Bet:</strong> 500 Credits
                        </div>
                        <div class="game-footer">
                            <a href="../games/slots.php" class="btn btn-primary">Play Now</a>
                            <a href="how-to-play.php#slots" class="btn btn-secondary">How to Play</a>
                        </div>
                    </div>
                </div>

                <!-- Bingo -->
                <div class="game-full-card">
                    <div class="game-header">
                        <div class="game-icon-large">🎲</div>
                        <h3>Bingo</h3>
                        <span class="game-difficulty">Mixed Skill</span>
                    </div>
                    <div class="game-body">
                        <p class="game-description">
                            Mark the numbers as they're called! Complete patterns on your bingo card to win. It's a classic game of chance combined with strategy. Get BINGO to claim your prize!
                        </p>
                        <div class="game-features">
                            <h5>Game Features</h5>
                            <ul>
                                <li>5x5 bingo cards</li>
                                <li>Auto-marking option</li>
                                <li>Multiple patterns</li>
                                <li>Real-time number calling</li>
                            </ul>
                        </div>
                        <div class="game-min-bet">
                            <strong>Min Bet:</strong> 20 Credits | <strong>Max Bet:</strong> 500 Credits
                        </div>
                        <div class="game-footer">
                            <a href="../games/bingo.php" class="btn btn-primary">Play Now</a>
                            <a href="how-to-play.php#bingo" class="btn btn-secondary">How to Play</a>
                        </div>
                    </div>
                </div>

                <!-- Rummy -->
                <div class="game-full-card">
                    <div class="game-header">
                        <div class="game-icon-large">🃏</div>
                        <h3>Rummy</h3>
                        <span class="game-difficulty">Skill-Based</span>
                    </div>
                    <div class="game-body">
                        <p class="game-description">
                            Test your strategy and card skills! Form sets and sequences from your cards. Rummy is a game of skill where smart decisions lead to victory. Show your expertise and win big!
                        </p>
                        <div class="game-features">
                            <h5>Game Features</h5>
                            <ul>
                                <li>Strategic gameplay</li>
                                <li>Multiple rounds</li>
                                <li>Skill-based scoring</li>
                                <li>AI opponent</li>
                            </ul>
                        </div>
                        <div class="game-min-bet">
                            <strong>Min Bet:</strong> 50 Credits | <strong>Max Bet:</strong> 2,000 Credits
                        </div>
                        <div class="game-footer">
                            <a href="../games/rummy.php" class="btn btn-primary">Play Now</a>
                            <a href="how-to-play.php#rummy" class="btn btn-secondary">How to Play</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h5>IMAGINITIATE</h5>
                    <p>Your destination for free social casino entertainment.</p>
                </div>
                <div class="footer-section">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="games.php">Games</a></li>
                        <li><a href="how-to-play.php">How to Play</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="terms.php">Terms & Conditions</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="responsible-gaming.php">Responsible Gaming</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 IMAGINITIATE VENTURES PRIVATE LIMITED. All rights reserved. For Entertainment Purposes Only.</p>
            </div>
        </div>
    </footer>

    <script src="../js/credits.js"></script>
</body>
</html>
