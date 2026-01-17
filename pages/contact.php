<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - IMAGINITIATE Social Casino</title>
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

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .contact-info {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .contact-info h2 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .info-item {
            margin-bottom: 2rem;
        }

        .info-item h3 {
            color: var(--accent-gold);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .info-item p {
            color: var(--text-muted);
            line-height: 1.8;
        }

        .info-item a {
            color: var(--primary-gold);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-item a:hover {
            color: var(--accent-gold);
        }

        .contact-form {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 12px;
            border: 2px solid var(--border-color);
        }

        .contact-form h2 {
            font-size: 1.8rem;
            color: var(--primary-gold);
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            background: rgba(139, 92, 246, 0.1);
            border: 2px solid var(--primary-purple);
            color: var(--primary-gold);
            border-radius: 6px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: var(--text-muted);
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            font-size: 1.1rem;
            margin-top: 1rem;
        }

        .company-info {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid var(--primary-gold);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 3rem;
        }

        .company-info h2 {
            color: var(--primary-gold);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .company-info p {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 0.5rem;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: rgba(139, 92, 246, 0.2);
            border: 2px solid var(--primary-purple);
            color: var(--primary-gold);
            border-radius: 50%;
            font-size: 1.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--primary-purple);
            color: white;
            transform: translateY(-3px);
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.8rem;
            }

            .contact-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .social-links {
                justify-content: center;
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
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
            <div class="credits-display">
                <span id="credits-amount">10,000</span> Credits
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with the IMAGINITIATE team</p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Company Info -->
        <section class="company-info">
            <h2>IMAGINITIATE VENTURES PRIVATE LIMITED</h2>
            <p><strong>Address:</strong> A-96 GROUND FLOOR, SHANKAR GARDEN VIKASPURI, NEW DELHI, East Delhi, Delhi, 110018</p>
            <p><strong>Domain:</strong> imaginitiate.com</p>
            <p><strong>Type:</strong> Social Casino Entertainment Platform</p>
            <p><strong>Operating Since:</strong> 2026</p>
            <p style="margin-top: 1rem; color: var(--accent-gold);">
                We're here to provide you with the best free social casino entertainment experience. Feel free to reach out with any questions, feedback, or concerns.
            </p>
        </section>

        <!-- Contact Content -->
        <div class="contact-content">
            <!-- Contact Information -->
            <div class="contact-info">
                <h2>Contact Information</h2>

                <div class="info-item">
                    <h3>📧 Email</h3>
                    <p>
                        For general inquiries and support:<br>
                        <a href="mailto:support@imaginitiate.com">support@imaginitiate.com</a>
                    </p>
                </div>

                <div class="info-item">
                    <h3>🏢 Office Address</h3>
                    <p>
                        A-96 GROUND FLOOR<br>
                        SHANKAR GARDEN VIKASPURI<br>
                        NEW DELHI, East Delhi<br>
                        Delhi, 110018<br>
                        India
                    </p>
                </div>

                <div class="info-item">
                    <h3>🌐 Website</h3>
                    <p>
                        <a href="https://imaginitiate.com">imaginitiate.com</a>
                    </p>
                </div>

                <div class="info-item">
                    <h3>⏰ Response Time</h3>
                    <p>
                        We typically respond to all inquiries within 24-48 hours during business days.
                    </p>
                </div>

                <div class="info-item">
                    <h3>🆘 Support</h3>
                    <p>
                        For technical support and account issues, please email us with a detailed description of your problem. Our support team will assist you promptly.
                    </p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send us a Message</h2>
                <form onsubmit="handleSubmit(event)">
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="What is this about?" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Tell us your message..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary submit-btn">Send Message</button>
                </form>
            </div>
        </div>

        <!-- FAQ Link -->
        <section style="background: rgba(139, 92, 246, 0.05); padding: 2rem; border-radius: 12px; border: 1px solid var(--border-color); text-align: center; margin-bottom: 3rem;">
            <h3 style="color: var(--primary-gold); margin-bottom: 1rem;">Have a Question?</h3>
            <p style="color: var(--text-muted); margin-bottom: 1rem;">
                Check our <a href="faq.php" style="color: var(--primary-gold); text-decoration: none;">FAQ page</a> for quick answers to common questions.
            </p>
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
    <script>
        function handleSubmit(event) {
            event.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value;

            // In a real application, this would send to a server
            // For now, we'll just show a confirmation message
            alert(`Thank you, ${name}! Your message has been received. We'll get back to you at ${email} soon.`);

            // Reset form
            event.target.reset();
        }
    </script>
</body>
</html>
