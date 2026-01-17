<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Play - IMAGINITIATE Social Casino</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <style>
        .page-header {
            padding: 3rem 0;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
            border-bottom: 2px solid var(--primary-gold);
            margin-bottom: 3rem;
        }

        .page-header h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-gold) 0%, var(--accent-purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .game-guide {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
            margin-bottom: 3rem;
        }

        .game-guide h2 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .game-icon {
            font-size: 2.5rem;
        }

        .game-guide h3 {
            color: var(--accent-gold);
            margin-top: 1.5rem;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .game-guide p {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .game-guide ul, .game-guide ol {
            color: var(--text-muted);
            margin-left: 2rem;
            margin-bottom: 1rem;
        }

        .game-guide li {
            margin-bottom: 0.5rem;
            line-height: 1.6;
        }

        .highlight-box {
            background: rgba(255, 215, 0, 0.1);
            border-left: 4px solid var(--primary-gold);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .highlight-box h4 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }

        .highlight-box p {
            color: var(--text-muted);
        }

        .credit-system {
            background: rgba(139, 92, 246, 0.1);
            border: 2px solid var(--primary-purple);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 3rem;
        }

        .credit-system h2 {
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .credit-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .credit-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .credit-card h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .credit-card .amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--accent-gold);
            margin: 0.5rem 0;
        }

        .credit-card p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .getting-started {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            border: 2px solid var(--success);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 3rem;
        }

        .getting-started h2 {
            color: var(--success);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
        }

        .step {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid var(--success);
            text-align: center;
        }

        .step-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--success);
            color: white;
            border-radius: 50%;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .step h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }

        .step p {
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .game-guide h2 {
                font-size: 1.5rem;
            }

            .credit-cards {
                grid-template-columns: 1fr;
            }

            .steps {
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
                <li><a href="games.php">Games</a></li>
                <li><a href="how-to-play.php" class="active">How to Play</a></li>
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
    <section class="page-header">
        <div class="container">
            <h1>How to Play</h1>
            <p>Learn how to play our exciting casino games</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Getting Started -->
        <section class="getting-started">
            <h2>Getting Started</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>No Registration</h3>
                    <p>Start playing instantly without creating an account</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Get Free Credits</h3>
                    <p>Receive 10,000 free credits to start playing</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Choose a Game</h3>
                    <p>Pick from Roulette, Slots, Bingo, or Rummy</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Place Your Bet</h3>
                    <p>Select your bet amount and play</p>
                </div>
            </div>
        </section>

        <!-- Credit System -->
        <section class="credit-system">
            <h2>Credit System</h2>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Our credit system gives you plenty of opportunities to play. Here's how it works:
            </p>
            <div class="credit-cards">
                <div class="credit-card">
                    <h3>Starting Credits</h3>
                    <div class="amount">10,000</div>
                    <p>When you first visit, you get 10,000 free credits</p>
                </div>
                <div class="credit-card">
                    <h3>Daily Bonus</h3>
                    <div class="amount">+200</div>
                    <p>Earn 200 free credits every day you play</p>
                </div>
                <div class="credit-card">
                    <h3>Reset Option</h3>
                    <div class="amount">5,000</div>
                    <p>When depleted, reset to 5,000 credits</p>
                </div>
            </div>
        </section>

        <!-- Game Guides -->

        <!-- Roulette -->
        <section class="game-guide" id="roulette">
            <h2><span class="game-icon">🎡</span> Roulette</h2>
            <h3>What is Roulette?</h3>
            <p>
                Roulette is a classic casino game where a spinning wheel determines the winning number. Players place bets on where they think the ball will land. It's a game of pure chance with exciting payouts.
            </p>

            <h3>How to Play</h3>
            <ol>
                <li>Choose your bet amount (10-1,000 credits)</li>
                <li>Select a betting option:
                    <ul>
                        <li><strong>Red or Black:</strong> Bet on the color (1:1 payout)</li>
                        <li><strong>Odd or Even:</strong> Bet on the number type (1:1 payout)</li>
                        <li><strong>Specific Number:</strong> Bet on a number 1-36 (35:1 payout)</li>
                    </ul>
                </li>
                <li>Click "SPIN THE WHEEL"</li>
                <li>Watch the wheel spin and see if you win!</li>
            </ol>

            <div class="highlight-box">
                <h4>💡 Roulette Tips</h4>
                <p>
                    • The house edge in roulette is about 2.7% (for European roulette)<br>
                    • Spread your bets across multiple options for better chances<br>
                    • Remember: this is pure luck, no strategy can guarantee wins<br>
                    • Set a budget and stick to it
                </p>
            </div>
        </section>

        <!-- Slots -->
        <section class="game-guide" id="slots">
            <h2><span class="game-icon">🎰</span> Classic Slots</h2>
            <h3>What is Slots?</h3>
            <p>
                Slots is a simple yet exciting game where you spin three reels filled with symbols. Match three identical symbols to win! The more valuable the combination, the bigger your payout.
            </p>

            <h3>How to Play</h3>
            <ol>
                <li>Choose your bet amount (5-500 credits)</li>
                <li>Click "SPIN" to start the reels</li>
                <li>Watch the reels spin and stop</li>
                <li>If three symbols match, you win!</li>
            </ol>

            <h3>Winning Combinations</h3>
            <ul>
                <li>🍎🍎🍎 = 10x your bet</li>
                <li>🍊🍊🍊 = 15x your bet</li>
                <li>🍋🍋🍋 = 20x your bet</li>
                <li>🍒🍒🍒 = 25x your bet</li>
                <li>🍓🍓🍓 = 30x your bet</li>
                <li>🎰🎰🎰 = 50x your bet</li>
                <li>💎💎💎 = 100x your bet (JACKPOT!)</li>
            </ul>

            <div class="highlight-box">
                <h4>💡 Slots Tips</h4>
                <p>
                    • Each spin is independent and random<br>
                    • Higher bets mean higher potential wins<br>
                    • The 💎 symbol is the rarest and most valuable<br>
                    • Play for fun, not to make money
                </p>
            </div>
        </section>

        <!-- Bingo -->
        <section class="game-guide" id="bingo">
            <h2><span class="game-icon">🎲</span> Bingo</h2>
            <h3>What is Bingo?</h3>
            <p>
                Bingo is a classic game of chance where numbers are called randomly. Players mark matching numbers on their card. The first to complete a pattern (row, column, diagonal, or full card) wins!
            </p>

            <h3>How to Play</h3>
            <ol>
                <li>Choose your bet amount (20-500 credits)</li>
                <li>Click "Start Game" to begin</li>
                <li>Your 5x5 bingo card is generated with random numbers</li>
                <li>Click "CALL NUMBER" to draw numbers</li>
                <li>Click cards to mark them (or auto-mark enabled)</li>
                <li>Complete a pattern to win (row, column, diagonal, or full card)</li>
            </ol>

            <h3>Winning Patterns</h3>
            <ul>
                <li><strong>Line:</strong> Any complete row, column, or diagonal</li>
                <li><strong>Full Card:</strong> All 25 numbers marked (BINGO!)</li>
                <li><strong>Free Space:</strong> The center square is always free</li>
            </ul>

            <div class="highlight-box">
                <h4>💡 Bingo Tips</h4>
                <p>
                    • The center square is free, so you start with one marked<br>
                    • Watch the called numbers carefully<br>
                    • Numbers are called randomly, so stay alert<br>
                    • Multiple patterns can win in one game
                </p>
            </div>
        </section>

        <!-- Rummy -->
        <section class="game-guide" id="rummy">
            <h2><span class="game-icon">🃏</span> Rummy</h2>
            <h3>What is Rummy?</h3>
            <p>
                Rummy is a strategic card game where players form sets and sequences from their cards. It combines luck with skill, making it more challenging than pure chance games. Beat your opponent by forming valid combinations first!
            </p>

            <h3>How to Play</h3>
            <ol>
                <li>Choose your bet amount (50-2,000 credits)</li>
                <li>Click "Start Game" to begin</li>
                <li>You and your opponent each get 7 cards</li>
                <li>On your turn, you can:
                    <ul>
                        <li>Draw a card from the deck</li>
                        <li>Pick from the discard pile</li>
                        <li>Form sets and sequences</li>
                    </ul>
                </li>
                <li>Click a card to discard it</li>
                <li>First player to form valid combinations wins!</li>
            </ol>

            <h3>Valid Combinations</h3>
            <ul>
                <li><strong>Set:</strong> Three or more cards of the same rank (e.g., 5♠, 5♥, 5♦)</li>
                <li><strong>Sequence:</strong> Three or more consecutive cards of the same suit (e.g., 5♠, 6♠, 7♠)</li>
            </ul>

            <div class="highlight-box">
                <h4>💡 Rummy Tips</h4>
                <p>
                    • Watch what your opponent discards<br>
                    • Plan your combinations ahead<br>
                    • High cards are riskier to keep<br>
                    • Declare when you have valid combinations<br>
                    • This is a skill-based game - strategy matters!
                </p>
            </div>
        </section>

        <!-- General Tips -->
        <section class="game-guide">
            <h2>General Gaming Tips</h2>
            <h3>Play Responsibly</h3>
            <ul>
                <li>Set a time limit for each gaming session</li>
                <li>Take regular breaks</li>
                <li>Never play when stressed or upset</li>
                <li>Remember: these are games of entertainment, not income</li>
                <li>All credits are virtual and have no real value</li>
            </ul>

            <h3>Maximize Your Fun</h3>
            <ul>
                <li>Try all four games to find your favorite</li>
                <li>Start with smaller bets to learn the games</li>
                <li>Use daily bonuses to extend your playtime</li>
                <li>Play with friends for more enjoyment</li>
                <li>Celebrate wins but don't chase losses</li>
            </ul>
        </section>
    </div>

    <!-- Footer -->
    <footer class="footer" style="margin-top: 4rem;">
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
