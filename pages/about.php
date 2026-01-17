<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - IMAGINITIATE Social Casino</title>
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

        .page-header p {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .content-section {
            margin-bottom: 4rem;
        }

        .content-section h2 {
            font-size: 2rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .content-section p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .value-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .value-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .value-card h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .value-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .highlight-box {
            background: rgba(255, 215, 0, 0.1);
            border-left: 4px solid var(--primary-gold);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
        }

        .highlight-box h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }

        .highlight-box p {
            color: var(--text-muted);
        }

        .dos-donts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .dos, .donts {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .dos {
            border-color: var(--success);
            border-left: 4px solid var(--success);
        }

        .donts {
            border-color: var(--danger);
            border-left: 4px solid var(--danger);
        }

        .dos h3, .donts h3 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .dos h3 {
            color: var(--success);
        }

        .donts h3 {
            color: var(--danger);
        }

        .dos ul, .donts ul {
            list-style: none;
        }

        .dos li, .donts li {
            padding: 0.5rem 0;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dos li:before {
            content: '✓';
            color: var(--success);
            font-weight: bold;
            font-size: 1.2rem;
        }

        .donts li:before {
            content: '✗';
            color: var(--danger);
            font-weight: bold;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .content-section h2 {
                font-size: 1.5rem;
            }

            .dos-donts {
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
                <li><a href="how-to-play.php">How to Play</a></li>
                <li><a href="about.php" class="active">About Us</a></li>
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
            <h1>About IMAGINITIATE</h1>
            <p>Your trusted destination for free social casino entertainment</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Our Story -->
        <section class="content-section">
            <h2>Our Story</h2>
            <p>
                IMAGINITIATE was founded with a simple mission: to provide entertainment-focused gaming experiences that are completely free and accessible to everyone. We believe that gaming should be fun, engaging, and risk-free. Our platform brings the excitement of casino games to players worldwide without any financial stakes or real money involvement.
            </p>
            <p>
                Based in New Delhi, India, IMAGINITIATE VENTURES PRIVATE LIMITED has developed a comprehensive social casino platform that prioritizes player enjoyment and responsible entertainment. We're committed to creating a safe, legal, and engaging environment where players can enjoy their favorite games purely for fun.
            </p>
        </section>

        <!-- Mission & Vision -->
        <section class="content-section">
            <h2>Mission & Vision</h2>
            <div class="highlight-box">
                <h3>Our Mission</h3>
                <p>
                    To provide a world-class, free-to-play social casino platform that delivers entertainment, excitement, and engagement to players of all backgrounds. We're dedicated to maintaining the highest standards of fairness, security, and responsible gaming.
                </p>
            </div>
            <div class="highlight-box">
                <h3>Our Vision</h3>
                <p>
                    To become the leading global destination for free social casino entertainment, where millions of players can enjoy their favorite games safely, fairly, and responsibly without any financial risk.
                </p>
            </div>
        </section>

        <!-- Our Values -->
        <section class="content-section">
            <h2>Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🎯</div>
                    <h3>Integrity</h3>
                    <p>We operate with complete transparency and honesty in all our dealings.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🛡️</div>
                    <h3>Security</h3>
                    <p>Your data and privacy are protected with industry-leading security measures.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🎮</div>
                    <h3>Entertainment</h3>
                    <p>We focus on creating engaging, fun gaming experiences for all players.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">⚖️</div>
                    <h3>Fairness</h3>
                    <p>All games use fair algorithms to ensure equal chances for all players.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Responsibility</h3>
                    <p>We promote responsible gaming and player well-being above all else.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>We continuously improve and innovate to deliver better experiences.</p>
                </div>
            </div>
        </section>

        <!-- Why We're Free -->
        <section class="content-section">
            <h2>Why We're 100% Free</h2>
            <p>
                At IMAGINITIATE, we believe entertainment should be accessible to everyone without financial barriers. Our free-to-play model is built on the principle that gaming should be about fun, not profit. Here's why we've chosen to keep everything completely free:
            </p>
            <ul style="color: var(--text-muted); margin-left: 2rem;">
                <li style="margin-bottom: 0.5rem;">✓ <strong>No Real Money:</strong> All gameplay uses virtual coins with no real-world value</li>
                <li style="margin-bottom: 0.5rem;">✓ <strong>No Purchases Required:</strong> Everything is accessible without spending any money</li>
                <li style="margin-bottom: 0.5rem;">✓ <strong>No Withdrawals:</strong> Virtual coins cannot be converted to cash</li>
                <li style="margin-bottom: 0.5rem;">✓ <strong>Pure Entertainment:</strong> Games are designed purely for enjoyment</li>
                <li style="margin-bottom: 0.5rem;">✓ <strong>Daily Bonuses:</strong> Players receive free credits daily to keep playing</li>
            </ul>
        </section>

        <!-- Fair Play Gaming -->
        <section class="content-section">
            <h2>Fair Play Gaming</h2>
            <p>
                We are committed to providing a fair and transparent gaming experience. All our games use certified random number generators (RNG) to ensure that outcomes are completely random and unbiased. Every player has an equal chance of winning, regardless of their experience level or playing history.
            </p>
            <div class="highlight-box">
                <h3>Our Commitment to Fairness</h3>
                <p>
                    All games are independently tested for fairness. We maintain detailed records of game statistics and outcomes. Our algorithms are transparent and follow industry standards. We never manipulate game results in favor of or against any player.
                </p>
            </div>
        </section>

        <!-- Do's and Don'ts -->
        <section class="content-section">
            <h2>Do's and Don'ts</h2>
            <div class="dos-donts">
                <div class="dos">
                    <h3>✓ Do's</h3>
                    <ul>
                        <li>Play for entertainment and fun</li>
                        <li>Set time limits for gaming</li>
                        <li>Take regular breaks</li>
                        <li>Play responsibly</li>
                        <li>Enjoy the games with friends</li>
                        <li>Report any issues to support</li>
                    </ul>
                </div>
                <div class="donts">
                    <h3>✗ Don'ts</h3>
                    <ul>
                        <li>Don't play with real money</li>
                        <li>Don't chase losses</li>
                        <li>Don't play when stressed</li>
                        <li>Don't share your account</li>
                        <li>Don't neglect responsibilities</li>
                        <li>Don't play underage</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Company Info -->
        <section class="content-section">
            <h2>Company Information</h2>
            <div class="highlight-box">
                <h3>IMAGINITIATE VENTURES PRIVATE LIMITED</h3>
                <p>
                    <strong>Address:</strong> A-96 GROUND FLOOR, SHANKAR GARDEN VIKASPURI, NEW DELHI, East Delhi, Delhi, 110018<br>
                    <strong>Domain:</strong> imaginitiate.com<br>
                    <strong>Type:</strong> Social Casino Entertainment Platform<br>
                    <strong>License:</strong> For Entertainment Purposes Only - No Real Money Gambling
                </p>
            </div>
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
