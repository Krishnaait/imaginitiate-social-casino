<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - IMAGINITIATE Social Casino</title>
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

        .faq-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .faq-category {
            margin-bottom: 3rem;
        }

        .faq-category h2 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .faq-item {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: var(--primary-gold);
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.1);
        }

        .faq-question {
            padding: 1.5rem;
            background: rgba(139, 92, 246, 0.05);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            color: var(--primary-gold);
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: rgba(139, 92, 246, 0.1);
        }

        .faq-toggle {
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .faq-item.active .faq-toggle {
            transform: rotate(180deg);
        }

        .faq-answer {
            padding: 0;
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: var(--card-bg);
        }

        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .faq-answer p {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 0.5rem;
        }

        .faq-answer ul {
            color: var(--text-muted);
            margin-left: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .faq-answer li {
            margin-bottom: 0.3rem;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .faq-category h2 {
                font-size: 1.5rem;
            }

            .faq-question {
                padding: 1rem;
                font-size: 0.95rem;
            }

            .faq-answer {
                font-size: 0.9rem;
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
                <li><a href="faq.php" class="active">FAQ</a></li>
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
            <h1>Frequently Asked Questions</h1>
            <p>Find answers to common questions about IMAGINITIATE</p>
        </div>
    </section>

    <!-- FAQ Content -->
    <div class="container faq-container">
        <!-- General Questions -->
        <div class="faq-category">
            <h2>General Questions</h2>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Is IMAGINITIATE really free to play?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! IMAGINITIATE is 100% free to play. There are no hidden charges, no purchases required, and no real money involved. All games use virtual credits that have no real-world value. You start with 10,000 free credits and earn 200 more every day.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do I need to register or create an account?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>No! You can start playing immediately without any registration or login. Simply visit the website, and you're ready to play. Your credits are stored locally on your device using browser storage.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I withdraw my virtual credits as real money?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>No. Virtual credits cannot be withdrawn, exchanged, or converted to real money. They are purely for gameplay and entertainment purposes only. This is not a gambling platform and no real money is involved.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Is IMAGINITIATE legal?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes, IMAGINITIATE is completely legal. We are a social casino platform for entertainment purposes only. No real money gambling is involved. We comply with all applicable laws and regulations regarding free-to-play gaming.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What age do I need to be to play?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>You must be at least 18 years old to play on IMAGINITIATE. This is a requirement for all users, regardless of location. We take age restrictions seriously to ensure responsible gaming.</p>
                </div>
            </div>
        </div>

        <!-- Credits & Bonuses -->
        <div class="faq-category">
            <h2>Credits & Bonuses</h2>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How many credits do I start with?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>You start with 10,000 free credits when you first visit IMAGINITIATE. These credits are yours to use in any game.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How do I get daily bonuses?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>You automatically receive 200 free credits every day you visit the website. Simply log in (or visit if you don't need to log in) and you'll receive your daily bonus. The bonus resets at midnight each day.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What happens when I run out of credits?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>When you've used all your credits, you can click the "Reset" button to get 5,000 free credits. You can reset your credits as many times as you want. There's no limit to how many times you can reset.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I buy more credits?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>No, you cannot purchase credits. IMAGINITIATE is completely free. All credits are earned through daily bonuses or by resetting when depleted. There are no microtransactions or in-app purchases.</p>
                </div>
            </div>
        </div>

        <!-- Games -->
        <div class="faq-category">
            <h2>Games</h2>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What games are available?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>We currently offer four exciting games:</p>
                    <ul>
                        <li><strong>Roulette:</strong> Spin the wheel and bet on numbers or colors</li>
                        <li><strong>Slots:</strong> Classic slot machine with animated reels</li>
                        <li><strong>Bingo:</strong> Mark numbers and complete patterns</li>
                        <li><strong>Rummy:</strong> Strategic card game with skill elements</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Are the games fair?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! All our games use certified random number generators (RNG) to ensure fair and unbiased outcomes. Every player has an equal chance of winning. We never manipulate game results.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What are the minimum and maximum bets?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Bet limits vary by game:</p>
                    <ul>
                        <li><strong>Roulette:</strong> 10-1,000 credits</li>
                        <li><strong>Slots:</strong> 5-500 credits</li>
                        <li><strong>Bingo:</strong> 20-500 credits</li>
                        <li><strong>Rummy:</strong> 50-2,000 credits</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I play on mobile devices?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! IMAGINITIATE is fully responsive and works on all devices including smartphones, tablets, and computers. Simply visit the website on your mobile browser and start playing.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I play offline?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>No, you need an internet connection to play. All games require a live connection to function properly.</p>
                </div>
            </div>
        </section>

        <!-- Technical -->
        <div class="faq-category">
            <h2>Technical Questions</h2>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Will my credits be saved if I close the browser?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Yes! Your credits are stored in your browser's local storage. They will be saved even if you close the browser or turn off your device. However, if you clear your browser data or cookies, your credits may be lost.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What if I clear my browser data?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>If you clear your browser's local storage or cookies, your credits will be reset to 10,000. We recommend not clearing this data if you want to keep your progress. Always back up important information if possible.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Is my data secure?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Your data is stored locally on your device, not on our servers. Since no personal information is collected and no login is required, your privacy is protected. We use industry-standard security practices.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What browsers are supported?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>IMAGINITIATE works on all modern browsers including Chrome, Firefox, Safari, Edge, and Opera. We recommend using the latest version of your browser for the best experience.</p>
                </div>
            </div>
        </div>

        <!-- Responsible Gaming -->
        <div class="faq-category">
            <h2>Responsible Gaming</h2>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Is this real gambling?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>No. IMAGINITIATE is not gambling. No real money is involved, and virtual credits cannot be converted to cash. This is purely entertainment. We are not a gambling platform.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I play responsibly?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Here are some tips for responsible gaming:</p>
                    <ul>
                        <li>Set time limits for each gaming session</li>
                        <li>Take regular breaks</li>
                        <li>Don't play when stressed or emotional</li>
                        <li>Remember it's for entertainment, not income</li>
                        <li>Never chase losses</li>
                        <li>Play with friends for more fun</li>
                    </ul>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Where can I find more information about responsible gaming?</span>
                    <span class="faq-toggle">▼</span>
                </div>
                <div class="faq-answer">
                    <p>Visit our <a href="responsible-gaming.php" style="color: var(--primary-gold);">Responsible Gaming page</a> for detailed information about playing safely and responsibly. We also provide resources and guidelines for all players.</p>
                </div>
            </div>
        </div>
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
    <script>
        // FAQ Accordion
        document.querySelectorAll('.faq-item').forEach(item => {
            item.querySelector('.faq-question').addEventListener('click', () => {
                item.classList.toggle('active');
            });
        });
    </script>
</body>
</html>
