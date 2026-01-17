# IMAGINITIATE - Social Casino Entertainment Platform

A completely free-to-play social casino website with no real money involved. 100% entertainment-focused gaming experience.

## 🎮 Features

- **4 Exciting Games:**
  - 🎡 Roulette - Spin the wheel with realistic physics
  - 🎰 Classic Slots - Animated reels with exciting payouts
  - 🎲 Bingo - Mark numbers and complete patterns
  - 🃏 Rummy - Strategic card game with AI opponent

- **Free-to-Play System:**
  - 10,000 starting credits
  - 200 daily bonus credits
  - Reset to 5,000 credits when depleted
  - No real money involved
  - No registration required

- **Responsive Design:**
  - Works on desktop, tablet, and mobile
  - Beautiful gold and purple theme
  - Smooth animations and transitions
  - Professional UI/UX

- **Information Pages:**
  - How to Play - Detailed game explanations
  - About Us - Company information
  - FAQ - Common questions answered
  - Responsible Gaming - Safe play guidelines
  - Contact - Get in touch with us
  - Legal - Terms & Privacy

## 🛠️ Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript (ES6+)
- **Backend:** PHP 7.4+
- **Graphics:** Canvas/SVG for game graphics
- **Storage:** Browser LocalStorage (no database needed)
- **Deployment:** Railway, Heroku, or any PHP hosting

## 📁 Project Structure

```
imaginitiate-social-casino/
├── index.php              # Homepage
├── css/
│   ├── style.css         # Main stylesheet
│   └── responsive.css    # Mobile responsive styles
├── js/
│   ├── credits.js        # Credit system management
│   ├── roulette.js       # Roulette game logic
│   ├── slots.js          # Slots game logic
│   ├── bingo.js          # Bingo game logic
│   └── rummy.js          # Rummy game logic
├── pages/
│   ├── games.php         # Games listing
│   ├── about.php         # About Us
│   ├── how-to-play.php   # How to Play guide
│   ├── faq.php           # FAQ
│   ├── contact.php       # Contact form
│   ├── responsible-gaming.php
│   ├── terms.php         # Terms & Conditions
│   └── privacy.php       # Privacy Policy
├── games/
│   ├── roulette.php      # Roulette game page
│   ├── slots.php         # Slots game page
│   ├── bingo.php         # Bingo game page
│   └── rummy.php         # Rummy game page
├── .htaccess             # Apache configuration
├── Procfile              # Railway/Heroku deployment
├── composer.json         # PHP dependencies
└── README.md            # This file
```

## 🚀 Quick Start

### Local Development

1. **Clone the repository:**
   ```bash
   git clone https://github.com/imaginitiate/social-casino.git
   cd imaginitiate-social-casino
   ```

2. **Start PHP server:**
   ```bash
   php -S localhost:8000
   ```

3. **Open in browser:**
   ```
   http://localhost:8000
   ```

### Railway Deployment

1. **Create Railway account** at https://railway.app

2. **Connect GitHub repository:**
   - New Project → GitHub Repo
   - Select this repository

3. **Configure environment:**
   - No environment variables needed
   - Railway auto-detects PHP

4. **Deploy:**
   - Railway automatically deploys on push
   - Get your public URL from Railway dashboard

### Heroku Deployment

1. **Install Heroku CLI:**
   ```bash
   npm install -g heroku
   heroku login
   ```

2. **Create Heroku app:**
   ```bash
   heroku create your-app-name
   ```

3. **Deploy:**
   ```bash
   git push heroku main
   ```

## 🎮 Game Explanations

### Roulette
- Spin the wheel and bet on numbers or colors
- 1:1 payout for Red/Black or Odd/Even
- 35:1 payout for specific numbers
- Realistic wheel physics and animations

### Slots
- Spin three reels with different symbols
- Match three symbols to win
- Multiple payout levels:
  - 🍎 = 10x bet
  - 🍊 = 15x bet
  - 🍋 = 20x bet
  - 🍒 = 25x bet
  - 🍓 = 30x bet
  - 🎰 = 50x bet
  - 💎 = 100x bet (JACKPOT!)

### Bingo
- 5x5 card with random numbers
- Numbers called randomly
- Mark matching numbers
- Win by completing row, column, diagonal, or full card
- 5x payout on win

### Rummy
- Strategic card game with AI opponent
- Form sets (same rank) or sequences (consecutive same suit)
- First to declare valid combinations wins
- 2x payout on win

## 💳 Credit System

- **Starting Credits:** 10,000
- **Daily Bonus:** 200 credits (earned once per day)
- **Reset Option:** 5,000 credits (when depleted)
- **Storage:** Browser LocalStorage (persists across sessions)
- **No Real Value:** Virtual credits cannot be withdrawn or exchanged

## 🔒 Security & Privacy

- No registration required
- No personal data collected
- No database needed
- All data stored locally on user's device
- SSL/TLS encryption for data in transit
- GDPR compliant
- No third-party tracking

## 📱 Responsive Design

- **Desktop:** Full experience with all features
- **Tablet:** Optimized layout and touch controls
- **Mobile:** Fully responsive design
- **Breakpoints:** 320px, 768px, 1024px, 1440px

## 🎨 Design Features

- Gold and purple color scheme
- Smooth animations and transitions
- Professional UI components
- Accessible design (WCAG 2.1)
- Fast loading times
- Optimized images and assets

## 📊 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🤝 Contributing

This is a proprietary project. For inquiries, contact support@imaginitiate.com

## 📞 Support

**Email:** support@imaginitiate.com

**Address:**
IMAGINITIATE VENTURES PRIVATE LIMITED
A-96 GROUND FLOOR, SHANKAR GARDEN VIKASPURI
NEW DELHI, East Delhi, Delhi, 110018
India

## ⚖️ Legal

- **License:** Proprietary
- **Terms:** See terms.php
- **Privacy:** See privacy.php
- **Responsible Gaming:** See responsible-gaming.php

## 📝 License

© 2026 IMAGINITIATE VENTURES PRIVATE LIMITED. All rights reserved.

For Entertainment Purposes Only. No Real Money Gambling.

---

**Ready to play?** Visit [imaginitiate.com](https://imaginitiate.com) and start enjoying free social casino entertainment!
