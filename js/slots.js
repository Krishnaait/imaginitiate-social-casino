/* ===========================
   SLOTS GAME
   Classic slot machine with animated reels
   =========================== */

class SlotsGame {
    constructor() {
        this.symbols = ['🍎', '🍊', '🍋', '🍒', '🍓', '🎰', '💎', '⭐'];
        this.isSpinning = false;
        this.totalSpins = 0;
        this.totalWins = 0;
        this.lastWinAmount = 0;

        this.payouts = {
            '🍎🍎🍎': 10,
            '🍊🍊🍊': 15,
            '🍋🍋🍋': 20,
            '🍒🍒🍒': 25,
            '🍓🍓🍓': 30,
            '🎰🎰🎰': 50,
            '💎💎💎': 100,
            '⭐⭐⭐': 75,
        };

        this.init();
    }

    init() {
        document.getElementById('spin-button').addEventListener('click', () => this.spin());
    }

    spin() {
        if (this.isSpinning) return;

        const betAmount = parseInt(document.getElementById('bet-amount').value);
        if (!betAmount || betAmount < 5 || betAmount > 500) {
            alert('Bet must be between 5 and 500 credits');
            return;
        }

        // Deduct credits
        if (!creditsSystem.deductCredits(betAmount)) {
            alert('Insufficient credits!');
            return;
        }

        this.isSpinning = true;
        document.getElementById('spin-button').disabled = true;
        document.getElementById('result-message').style.display = 'none';
        this.totalSpins++;

        // Animate reels
        this.animateReels(betAmount);
    }

    animateReels(betAmount) {
        const reels = [
            document.getElementById('reel-1'),
            document.getElementById('reel-2'),
            document.getElementById('reel-3'),
        ];

        let spinCount = 0;
        const maxSpins = 20;
        const spinInterval = setInterval(() => {
            reels.forEach(reel => {
                const randomSymbol = this.symbols[Math.floor(Math.random() * this.symbols.length)];
                reel.textContent = randomSymbol;
            });
            spinCount++;

            if (spinCount >= maxSpins) {
                clearInterval(spinInterval);
                this.stopReels(reels, betAmount);
            }
        }, 100);
    }

    stopReels(reels, betAmount) {
        // Generate final symbols
        const finalSymbols = [
            this.symbols[Math.floor(Math.random() * this.symbols.length)],
            this.symbols[Math.floor(Math.random() * this.symbols.length)],
            this.symbols[Math.floor(Math.random() * this.symbols.length)],
        ];

        reels.forEach((reel, index) => {
            reel.textContent = finalSymbols[index];
        });

        // Check for win
        const combination = finalSymbols.join('');
        const payout = this.payouts[combination];

        if (payout) {
            const winAmount = betAmount * payout;
            creditsSystem.addCredits(winAmount);
            this.totalWins++;
            this.lastWinAmount = winAmount;
            this.showResult(true, combination, winAmount);
        } else {
            this.showResult(false, combination, 0);
        }

        this.updateStats();
        this.isSpinning = false;
        document.getElementById('spin-button').disabled = false;
    }

    showResult(won, combination, winAmount) {
        const message = document.getElementById('result-message');
        if (won) {
            message.className = 'result-message';
            message.innerHTML = `🎉 JACKPOT! ${combination} - You Won +${creditsSystem.formatNumber(winAmount)} Credits!`;
        } else {
            message.className = 'result-message loss';
            message.innerHTML = `❌ No Match! ${combination} - Try again!`;
        }
        message.style.display = 'flex';
    }

    updateStats() {
        document.getElementById('total-spins').textContent = this.totalSpins;
        document.getElementById('total-wins').textContent = this.totalWins;

        const winRate = this.totalSpins > 0 
            ? Math.round((this.totalWins / this.totalSpins) * 100) 
            : 0;
        document.getElementById('win-rate').textContent = winRate + '%';

        if (this.lastWinAmount > 0) {
            document.getElementById('last-win').textContent = creditsSystem.formatNumber(this.lastWinAmount);
        }
    }
}

// Global functions
function setBet(amount) {
    document.getElementById('bet-amount').value = amount;
}

// Initialize game
document.addEventListener('DOMContentLoaded', () => {
    window.slotsGame = new SlotsGame();
});
