<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMAGINITIATE - Free Social Casino Games</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <h1>IMAGINITIATE</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="pages/games.php">Games</a></li>
                <li><a href="pages/how-to-play.php">How to Play</a></li>
                <li><a href="pages/about.php">About Us</a></li>
                <li><a href="pages/faq.php">FAQ</a></li>
                <li><a href="pages/contact.php">Contact</a></li>
            </ul>
            <div class="credits-display">
                <span id="credits-amount">10,000</span> Credits
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Play Free Social Casino Games</h2>
            <p>100% Free • No Real Money • Pure Entertainment</p>
            <div class="hero-buttons">
                <a href="pages/games.php" class="btn btn-primary">Play Now</a>
                <a href="pages/responsible-gaming.php" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-visual">
            <canvas id="hero-canvas" width="400" height="300"></canvas>
        </div>
    </section>

    <!-- Disclaimer Banner -->
    <section class="disclaimer-banner">
        <div class="container">
            <p>⚠️ <strong>For Entertainment Purposes Only:</strong> This is a social casino platform. No real money gambling is involved. Virtual coins have no real-world value and cannot be withdrawn or exchanged.</p>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h3>Why Play With Us?</h3>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🎮</div>
                    <h4>100% Free</h4>
                    <p>No real money involved. Play purely for entertainment and fun.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎁</div>
                    <h4>Daily Bonuses</h4>
                    <p>Earn 200 free credits every day to keep playing.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h4>Multiple Games</h4>
                    <p>Enjoy Roulette, Slots, Bingo, Rummy and more.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h4>Mobile Ready</h4>
                    <p>Play on any device - laptop, tablet, or mobile phone.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h4>No Registration</h4>
                    <p>Start playing instantly without creating an account.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h4>Great Graphics</h4>
                    <p>Enjoy smooth animations and realistic game visuals.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Games Preview Section -->
    <section class="games-preview">
        <div class="container">
            <h3>Our Games</h3>
            <div class="games-grid">
                <div class="game-card">
                    <div class="game-icon">🎡</div>
                    <h4>Roulette</h4>
                    <p>Spin the wheel and test your luck with classic roulette.</p>
                    <a href="games/roulette.php" class="btn btn-small">Play</a>
                </div>
                <div class="game-card">
                    <div class="game-icon">🎰</div>
                    <h4>Slots</h4>
                    <p>Classic slot machine with animated reels and big wins.</p>
                    <a href="games/slots.php" class="btn btn-small">Play</a>
                </div>
                <div class="game-card">
                    <div class="game-icon">🎲</div>
                    <h4>Bingo</h4>
                    <p>Mark numbers and complete patterns to win.</p>
                    <a href="games/bingo.php" class="btn btn-small">Play</a>
                </div>
                <div class="game-card">
                    <div class="game-icon">🃏</div>
                    <h4>Rummy</h4>
                    <p>Strategic card game with exciting gameplay.</p>
                    <a href="games/rummy.php" class="btn btn-small">Play</a>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <div class="container">
            <h3>How It Works</h3>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h4>Start Playing</h4>
                    <p>No registration needed. Start with 10,000 free credits.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h4>Choose a Game</h4>
                    <p>Pick from Roulette, Slots, Bingo, or Rummy.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h4>Play & Enjoy</h4>
                    <p>Win or lose virtual coins in pure entertainment.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h4>Daily Bonuses</h4>
                    <p>Get 200 free credits daily to keep the fun going.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h3>Ready to Play?</h3>
            <p>Join thousands of players enjoying free social casino games</p>
            <a href="pages/games.php" class="btn btn-primary btn-large">Start Playing Now</a>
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
                        <li><a href="pages/games.php">Games</a></li>
                        <li><a href="pages/how-to-play.php">How to Play</a></li>
                        <li><a href="pages/faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="pages/terms.php">Terms & Conditions</a></li>
                        <li><a href="pages/privacy.php">Privacy Policy</a></li>
                        <li><a href="pages/responsible-gaming.php">Responsible Gaming</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 IMAGINITIATE VENTURES PRIVATE LIMITED. All rights reserved. For Entertainment Purposes Only.</p>
            </div>
        </div>
    </footer>

    <script src="js/credits.js"></script>
    <script src="js/hero-animation.js"></script>
</body>
</html>
