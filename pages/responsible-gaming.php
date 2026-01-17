<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsible Gaming - IMAGINITIATE Social Casino</title>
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

        .content-section {
            margin-bottom: 3rem;
        }

        .content-section h2 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .content-section p {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 1rem;
        }

        .highlight-box {
            background: rgba(255, 215, 0, 0.1);
            border-left: 4px solid var(--primary-gold);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .highlight-box h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
        }

        .highlight-box p {
            color: var(--text-muted);
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .tip-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid var(--primary-purple);
        }

        .tip-card h3 {
            color: var(--primary-gold);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .tip-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .warning-box {
            background: rgba(239, 68, 68, 0.1);
            border: 2px solid var(--danger);
            border-left: 4px solid var(--danger);
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
        }

        .warning-box h3 {
            color: var(--danger);
            margin-bottom: 0.5rem;
        }

        .warning-box p {
            color: #FCA5A5;
        }

        .dos-donts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 2rem 0;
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

        .resources {
            background: rgba(139, 92, 246, 0.05);
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .resources h3 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
        }

        .resources ul {
            list-style: none;
        }

        .resources li {
            padding: 0.5rem 0;
            color: var(--text-muted);
        }

        .resources a {
            color: var(--primary-gold);
            text-decoration: none;
        }

        .resources a:hover {
            text-decoration: underline;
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

            .tips-grid {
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
            <h1>Responsible Gaming</h1>
            <p>Play safely and responsibly with IMAGINITIATE</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Important Notice -->
        <section class="content-section">
            <div class="warning-box">
                <h3>⚠️ Important Notice</h3>
                <p>
                    IMAGINITIATE is a social casino platform for entertainment purposes only. No real money gambling is involved. Virtual credits have no real-world value and cannot be withdrawn or exchanged. This is not a gambling platform. If you experience any issues with gaming behavior, please seek help from appropriate resources.
                </p>
            </div>
        </section>

        <!-- What is Responsible Gaming -->
        <section class="content-section">
            <h2>What is Responsible Gaming?</h2>
            <p>
                Responsible gaming means playing in a way that is safe, controlled, and enjoyable. It involves understanding the games you play, setting limits, and recognizing when gaming might be becoming a problem. While IMAGINITIATE is completely free and no real money is involved, we still encourage all players to adopt responsible gaming practices.
            </p>
            <div class="highlight-box">
                <h3>Our Commitment</h3>
                <p>
                    IMAGINITIATE is committed to providing a safe, fair, and entertaining gaming environment. We believe that gaming should be fun and never harmful. We encourage all players to play responsibly and to seek help if they need it.
                </p>
            </div>
        </section>

        <!-- Tips for Responsible Gaming -->
        <section class="content-section">
            <h2>Tips for Responsible Gaming</h2>
            <div class="tips-grid">
                <div class="tip-card">
                    <h3>⏰ Set Time Limits</h3>
                    <p>Decide how long you'll play before you start. Take regular breaks and stick to your time limit. Gaming should fit into your life, not take over it.</p>
                </div>
                <div class="tip-card">
                    <h3>💰 Set Spending Limits</h3>
                    <p>Even though IMAGINITIATE is free, set a limit on how many credits you're willing to "spend" per session. This helps you maintain control.</p>
                </div>
                <div class="tip-card">
                    <h3>🎯 Play for Fun</h3>
                    <p>Remember that gaming is entertainment. Never play to make money or recover losses. Enjoy the games for what they are - fun activities.</p>
                </div>
                <div class="tip-card">
                    <h3>😌 Manage Emotions</h3>
                    <p>Don't play when you're stressed, angry, or upset. Gaming should be a positive experience. Take a break if you're feeling frustrated.</p>
                </div>
                <div class="tip-card">
                    <h3>👥 Play with Friends</h3>
                    <p>Gaming is more fun with friends. Play together, share experiences, and enjoy the social aspect of gaming.</p>
                </div>
                <div class="tip-card">
                    <h3>🚫 Never Chase Losses</h3>
                    <p>If you lose credits, don't try to win them back immediately. Accept the loss and move on. Chasing losses can lead to unhealthy gaming habits.</p>
                </div>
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
                        <li>Set time and credit limits</li>
                        <li>Take regular breaks</li>
                        <li>Play with friends</li>
                        <li>Enjoy the games responsibly</li>
                        <li>Seek help if needed</li>
                        <li>Remember it's just for fun</li>
                    </ul>
                </div>
                <div class="donts">
                    <h3>✗ Don'ts</h3>
                    <ul>
                        <li>Don't play to make money</li>
                        <li>Don't chase losses</li>
                        <li>Don't play when stressed</li>
                        <li>Don't neglect responsibilities</li>
                        <li>Don't play if underage</li>
                        <li>Don't hide your gaming</li>
                        <li>Don't play with borrowed money</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Warning Signs -->
        <section class="content-section">
            <h2>Warning Signs of Problem Gaming</h2>
            <p>If you or someone you know exhibits any of these signs, it may be time to seek help:</p>
            <div class="warning-box">
                <h3>Potential Problem Indicators</h3>
                <ul style="color: #FCA5A5; margin-left: 1.5rem;">
                    <li>Spending more time gaming than intended</li>
                    <li>Thinking about gaming constantly</li>
                    <li>Gaming to escape problems or negative feelings</li>
                    <li>Lying about gaming habits to friends or family</li>
                    <li>Neglecting work, school, or personal relationships</li>
                    <li>Feeling irritable when unable to play</li>
                    <li>Unsuccessful attempts to cut back on gaming</li>
                    <li>Gaming interfering with sleep or daily activities</li>
                </ul>
            </div>
        </section>

        <!-- Getting Help -->
        <section class="content-section">
            <h2>Getting Help</h2>
            <p>
                If you're concerned about your gaming habits or those of someone you know, help is available. While IMAGINITIATE is completely free and no real money is involved, we still encourage anyone struggling with gaming behavior to seek professional support.
            </p>
            <div class="resources">
                <h3>Resources and Support</h3>
                <ul>
                    <li><strong>Talk to someone:</strong> Reach out to a trusted friend, family member, or counselor</li>
                    <li><strong>Seek professional help:</strong> Consider speaking with a therapist or counselor who specializes in gaming behavior</li>
                    <li><strong>Contact support services:</strong> Many countries have helplines and support services for gaming concerns</li>
                    <li><strong>Join support groups:</strong> Online and offline support groups can provide community and guidance</li>
                    <li><strong>Use self-exclusion tools:</strong> Some platforms offer self-exclusion features (though IMAGINITIATE doesn't require this)</li>
                </ul>
            </div>
        </section>

        <!-- For Parents and Guardians -->
        <section class="content-section">
            <h2>For Parents and Guardians</h2>
            <p>
                IMAGINITIATE is designed for adults (18+). If you're a parent or guardian concerned about a young person's gaming habits:
            </p>
            <div class="highlight-box">
                <h3>Recommendations</h3>
                <p>
                    • Talk openly about gaming and its role in their life<br>
                    • Set clear boundaries and time limits<br>
                    • Encourage a balance of activities<br>
                    • Monitor their online activities<br>
                    • Be aware of the games they're playing<br>
                    • Seek professional help if you're concerned<br>
                    • Remember that gaming is not inherently bad - moderation is key
                </p>
            </div>
        </section>

        <!-- Our Commitment -->
        <section class="content-section">
            <h2>Our Commitment to You</h2>
            <p>
                At IMAGINITIATE, we're committed to providing a safe, fair, and entertaining gaming environment. We believe that responsible gaming is essential to ensuring that everyone can enjoy our platform safely. Here's what we do:
            </p>
            <div class="highlight-box">
                <h3>IMAGINITIATE's Responsible Gaming Practices</h3>
                <p>
                    ✓ No real money gambling - all games use virtual credits<br>
                    ✓ No registration required - privacy protected<br>
                    ✓ Fair games with certified random number generators<br>
                    ✓ Clear information about game odds and mechanics<br>
                    ✓ Age verification (18+ only)<br>
                    ✓ Transparent terms and conditions<br>
                    ✓ Regular updates and improvements<br>
                    ✓ Responsive customer support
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
