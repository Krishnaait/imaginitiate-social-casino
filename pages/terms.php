<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - IMAGINITIATE Social Casino</title>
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

        .legal-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .legal-section {
            margin-bottom: 2.5rem;
        }

        .legal-section h2 {
            font-size: 1.5rem;
            color: var(--primary-gold);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .legal-section h3 {
            color: var(--accent-gold);
            font-size: 1.1rem;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .legal-section p {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 0.8rem;
            text-align: justify;
        }

        .legal-section ul, .legal-section ol {
            color: var(--text-muted);
            margin-left: 1.5rem;
            margin-bottom: 1rem;
        }

        .legal-section li {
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

        .highlight-box p {
            color: var(--text-muted);
        }

        .last-updated {
            background: rgba(139, 92, 246, 0.1);
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
            text-align: center;
            color: var(--text-muted);
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .legal-section h2 {
                font-size: 1.3rem;
            }

            .legal-section p {
                text-align: left;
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
            <h1>Terms & Conditions</h1>
            <p>Please read these terms carefully before using IMAGINITIATE</p>
        </div>
    </section>

    <!-- Legal Content -->
    <div class="container legal-content">
        <div class="last-updated">
            <strong>Last Updated:</strong> January 2026 | These terms may be updated at any time
        </div>

        <!-- Introduction -->
        <div class="legal-section">
            <h2>1. Introduction</h2>
            <p>
                Welcome to IMAGINITIATE, a social casino entertainment platform operated by IMAGINITIATE VENTURES PRIVATE LIMITED. These Terms & Conditions ("Terms") govern your use of our website and services. By accessing and using IMAGINITIATE, you agree to be bound by these Terms.
            </p>
            <div class="highlight-box">
                <p>
                    <strong>Important:</strong> IMAGINITIATE is a free-to-play social casino platform for entertainment purposes only. No real money gambling is involved. Virtual credits have no real-world value and cannot be withdrawn or exchanged.
                </p>
            </div>
        </div>

        <!-- User Eligibility -->
        <div class="legal-section">
            <h2>2. User Eligibility</h2>
            <h3>Age Requirement</h3>
            <p>
                You must be at least 18 years old to use IMAGINITIATE. By using this platform, you confirm that you are of legal age and have the right to enter into these Terms. We do not knowingly permit users under 18 to access our services.
            </p>
            <h3>Jurisdiction</h3>
            <p>
                IMAGINITIATE is available worldwide, but you are responsible for ensuring that your use complies with local laws and regulations in your jurisdiction.
            </p>
        </div>

        <!-- Virtual Credits -->
        <div class="legal-section">
            <h2>3. Virtual Credits</h2>
            <h3>No Real Value</h3>
            <p>
                All credits on IMAGINITIATE are virtual and have no real-world monetary value. They cannot be:
            </p>
            <ul>
                <li>Withdrawn as cash or real money</li>
                <li>Exchanged for goods or services</li>
                <li>Transferred to other users</li>
                <li>Sold or traded for real currency</li>
            </ul>
            <h3>Credit Allocation</h3>
            <p>
                Users receive 10,000 free credits upon first visit. Additional credits are awarded through daily bonuses (200 credits per day) and reset options (5,000 credits when depleted). All credits are provided for entertainment purposes only.
            </p>
        </div>

        <!-- Games and Gameplay -->
        <div class="legal-section">
            <h2>4. Games and Gameplay</h2>
            <h3>Fair Play</h3>
            <p>
                All games on IMAGINITIATE use certified random number generators (RNG) to ensure fair and unbiased outcomes. Every player has an equal chance of winning regardless of experience level or playing history.
            </p>
            <h3>Game Rules</h3>
            <p>
                Each game has specific rules and mechanics. Players are responsible for understanding these rules before playing. Detailed explanations are available on our "How to Play" page.
            </p>
            <h3>Prohibited Activities</h3>
            <p>
                Users must not:
            </p>
            <ul>
                <li>Attempt to cheat or manipulate games</li>
                <li>Use bots or automated tools</li>
                <li>Exploit bugs or glitches</li>
                <li>Attempt to hack or access unauthorized areas</li>
                <li>Engage in fraudulent activity</li>
            </ul>
        </div>

        <!-- User Conduct -->
        <div class="legal-section">
            <h2>5. User Conduct</h2>
            <p>
                Users agree to use IMAGINITIATE responsibly and in accordance with all applicable laws. Prohibited conduct includes:
            </p>
            <ul>
                <li>Harassment, abuse, or threatening behavior</li>
                <li>Posting offensive, defamatory, or illegal content</li>
                <li>Spamming or unsolicited commercial activity</li>
                <li>Violating others' privacy or intellectual property rights</li>
                <li>Any illegal activity</li>
            </ul>
            <p>
                IMAGINITIATE reserves the right to suspend or terminate accounts that violate these conduct standards.
            </p>
        </div>

        <!-- Intellectual Property -->
        <div class="legal-section">
            <h2>6. Intellectual Property</h2>
            <p>
                All content on IMAGINITIATE, including graphics, logos, game designs, and software, is the intellectual property of IMAGINITIATE VENTURES PRIVATE LIMITED or its licensors. Users may not reproduce, distribute, or modify any content without explicit permission.
            </p>
        </div>

        <!-- Limitation of Liability -->
        <div class="legal-section">
            <h2>7. Limitation of Liability</h2>
            <p>
                IMAGINITIATE is provided "as is" without warranties of any kind. To the maximum extent permitted by law, IMAGINITIATE shall not be liable for:
            </p>
            <ul>
                <li>Any indirect, incidental, or consequential damages</li>
                <li>Loss of data or credits</li>
                <li>Service interruptions or downtime</li>
                <li>Technical issues or bugs</li>
                <li>Any damages arising from use or inability to use the platform</li>
            </ul>
        </div>

        <!-- Disclaimer -->
        <div class="legal-section">
            <h2>8. Disclaimer</h2>
            <div class="highlight-box">
                <p>
                    <strong>IMAGINITIATE is a social casino platform for entertainment purposes only.</strong> This is not a gambling platform. No real money is involved. Virtual credits have no real-world value. By using IMAGINITIATE, you acknowledge that you understand this distinction and are using the platform purely for entertainment.
                </p>
            </div>
        </div>

        <!-- Modifications to Terms -->
        <div class="legal-section">
            <h2>9. Modifications to Terms</h2>
            <p>
                IMAGINITIATE reserves the right to modify these Terms at any time. Changes will be effective immediately upon posting. Continued use of the platform constitutes acceptance of modified Terms.
            </p>
        </div>

        <!-- Termination -->
        <div class="legal-section">
            <h2>10. Termination</h2>
            <p>
                IMAGINITIATE may terminate or suspend your access to the platform at any time, with or without cause, at our sole discretion. Upon termination, all virtual credits are forfeited.
            </p>
        </div>

        <!-- Governing Law -->
        <div class="legal-section">
            <h2>11. Governing Law</h2>
            <p>
                These Terms are governed by and construed in accordance with the laws of India. Any legal action or proceeding arising from these Terms shall be subject to the exclusive jurisdiction of courts in New Delhi, India.
            </p>
        </div>

        <!-- Contact Information -->
        <div class="legal-section">
            <h2>12. Contact Information</h2>
            <p>
                For questions about these Terms & Conditions, please contact us at:
            </p>
            <p>
                <strong>IMAGINITIATE VENTURES PRIVATE LIMITED</strong><br>
                A-96 GROUND FLOOR, SHANKAR GARDEN VIKASPURI<br>
                NEW DELHI, East Delhi, Delhi, 110018<br>
                India<br>
                Email: <a href="mailto:support@imaginitiate.com" style="color: var(--primary-gold);">support@imaginitiate.com</a>
            </p>
        </div>

        <!-- Acknowledgment -->
        <div class="legal-section">
            <div class="highlight-box">
                <p>
                    <strong>By using IMAGINITIATE, you acknowledge that you have read, understood, and agree to be bound by these Terms & Conditions.</strong>
                </p>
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
</body>
</html>
