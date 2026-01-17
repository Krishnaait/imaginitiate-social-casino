/* ===========================
   ROULETTE GAME
   Complete roulette game with Canvas wheel
   =========================== */

class RouletteGame {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        this.ctx = this.canvas.getContext('2d');
        this.width = this.canvas.width;
        this.height = this.canvas.height;
        this.centerX = this.width / 2;
        this.centerY = this.height / 2;
        this.wheelRadius = 120;

        // Game state
        this.isSpinning = false;
        this.currentBet = null;
        this.betAmount = 0;
        this.lastWinningNumber = null;
        this.spinsCount = 0;
        this.wheelRotation = 0;
        this.spinVelocity = 0;
        this.friction = 0.98;

        // Roulette numbers and colors
        this.numbers = Array.from({length: 37}, (_, i) => i); // 0-36
        this.redNumbers = [1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36];

        this.init();
    }

    init() {
        this.draw();
        this.setupEventListeners();
        this.generateNumberButtons();
    }

    setupEventListeners() {
        document.getElementById('spin-button').addEventListener('click', () => this.handleSpin());
    }

    generateNumberButtons() {
        const container = document.getElementById('number-buttons');
        for (let i = 1; i <= 36; i++) {
            const btn = document.createElement('button');
            btn.className = 'bet-btn';
            btn.textContent = i;
            btn.onclick = () => this.selectBet(`number-${i}`);
            btn.setAttribute('data-bet', `number-${i}`);
            container.appendChild(btn);
        }
    }

    draw() {
        // Clear canvas
        this.ctx.fillStyle = 'rgba(15, 23, 42, 0.5)';
        this.ctx.fillRect(0, 0, this.width, this.height);

        // Draw wheel
        this.drawWheel();

        // Draw pointer
        this.drawPointer();

        // Continue animation
        requestAnimationFrame(() => this.draw());
    }

    drawWheel() {
        this.ctx.save();
        this.ctx.translate(this.centerX, this.centerY);
        this.ctx.rotate(this.wheelRotation);

        const segmentAngle = (Math.PI * 2) / 37;

        // Draw segments
        for (let i = 0; i < 37; i++) {
            const startAngle = i * segmentAngle;
            const endAngle = (i + 1) * segmentAngle;

            // Determine color
            let color;
            if (i === 0) {
                color = '#00AA00'; // Green for 0
            } else if (this.redNumbers.includes(i)) {
                color = '#FF0000'; // Red
            } else {
                color = '#000000'; // Black
            }

            // Draw segment
            this.ctx.beginPath();
            this.ctx.moveTo(0, 0);
            this.ctx.arc(0, 0, this.wheelRadius, startAngle, endAngle);
            this.ctx.lineTo(0, 0);
            this.ctx.fillStyle = color;
            this.ctx.fill();

            // Draw border
            this.ctx.strokeStyle = '#FFD700';
            this.ctx.lineWidth = 2;
            this.ctx.stroke();

            // Draw number
            this.ctx.save();
            this.ctx.rotate(startAngle + segmentAngle / 2);
            this.ctx.textAlign = 'right';
            this.ctx.fillStyle = '#FFFFFF';
            this.ctx.font = 'bold 12px Arial';
            this.ctx.fillText(i.toString(), this.wheelRadius - 15, 5);
            this.ctx.restore();
        }

        // Draw center circle
        this.ctx.fillStyle = '#FFD700';
        this.ctx.beginPath();
        this.ctx.arc(0, 0, 15, 0, Math.PI * 2);
        this.ctx.fill();

        this.ctx.restore();
    }

    drawPointer() {
        const pointerX = this.centerX;
        const pointerY = 20;
        const pointerSize = 15;

        this.ctx.fillStyle = '#FFD700';
        this.ctx.beginPath();
        this.ctx.moveTo(pointerX, pointerY);
        this.ctx.lineTo(pointerX - pointerSize, pointerY + pointerSize);
        this.ctx.lineTo(pointerX + pointerSize, pointerY + pointerSize);
        this.ctx.closePath();
        this.ctx.fill();

        // Glow effect
        this.ctx.strokeStyle = 'rgba(255, 215, 0, 0.5)';
        this.ctx.lineWidth = 2;
        this.ctx.stroke();
    }

    handleSpin() {
        if (this.isSpinning) return;
        if (!this.currentBet) {
            alert('Please select a bet first!');
            return;
        }

        const betAmount = parseInt(document.getElementById('bet-amount').value);
        if (!betAmount || betAmount < 10) {
            alert('Minimum bet is 10 credits');
            return;
        }

        // Deduct credits
        if (!creditsSystem.deductCredits(betAmount)) {
            alert('Insufficient credits!');
            return;
        }

        this.betAmount = betAmount;
        this.isSpinning = true;
        document.getElementById('spin-button').disabled = true;
        document.getElementById('result-message').style.display = 'none';

        // Random spin velocity
        this.spinVelocity = 0.3 + Math.random() * 0.4;

        // Spin animation
        this.animateSpin();
    }

    animateSpin() {
        this.wheelRotation += this.spinVelocity;
        this.spinVelocity *= this.friction;

        if (this.spinVelocity > 0.01) {
            requestAnimationFrame(() => this.animateSpin());
        } else {
            this.finalizeSpin();
        }
    }

    finalizeSpin() {
        // Get winning number
        const normalizedRotation = this.wheelRotation % (Math.PI * 2);
        const segmentAngle = (Math.PI * 2) / 37;
        const winningNumber = Math.floor((Math.PI * 2 - normalizedRotation) / segmentAngle) % 37;

        this.lastWinningNumber = winningNumber;
        this.spinsCount++;
        document.getElementById('last-number').textContent = winningNumber;
        document.getElementById('spins-count').textContent = this.spinsCount;

        // Check if bet won
        const won = this.checkWin(winningNumber);

        // Calculate winnings
        let winnings = 0;
        if (won) {
            if (this.currentBet.startsWith('number-')) {
                winnings = this.betAmount * 35; // 35:1 payout
            } else if (this.currentBet === 'red' || this.currentBet === 'black') {
                winnings = this.betAmount * 2; // 1:1 payout
            } else if (this.currentBet === 'odd' || this.currentBet === 'even') {
                winnings = this.betAmount * 2; // 1:1 payout
            }
            creditsSystem.addCredits(winnings);
            this.showResult(true, winningNumber, winnings);
        } else {
            this.showResult(false, winningNumber, 0);
        }

        this.isSpinning = false;
        document.getElementById('spin-button').disabled = false;
    }

    checkWin(number) {
        if (this.currentBet.startsWith('number-')) {
            const selectedNumber = parseInt(this.currentBet.split('-')[1]);
            return number === selectedNumber;
        } else if (this.currentBet === 'red') {
            return this.redNumbers.includes(number);
        } else if (this.currentBet === 'black') {
            return !this.redNumbers.includes(number) && number !== 0;
        } else if (this.currentBet === 'odd') {
            return number !== 0 && number % 2 === 1;
        } else if (this.currentBet === 'even') {
            return number !== 0 && number % 2 === 0;
        }
        return false;
    }

    showResult(won, number, winnings) {
        const message = document.getElementById('result-message');
        if (won) {
            message.className = 'result-message';
            message.innerHTML = `🎉 You Won! Number ${number} - +${creditsSystem.formatNumber(winnings)} Credits!`;
        } else {
            message.className = 'result-message loss';
            message.innerHTML = `❌ You Lost! Number ${number} came up. Better luck next time!`;
        }
        message.style.display = 'flex';
    }
}

// Global functions
function selectBet(bet) {
    const roulette = window.rouletteGame;
    roulette.currentBet = bet;

    // Update UI
    document.querySelectorAll('.bet-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelector(`[data-bet="${bet}"]`).classList.add('active');

    // Update potential win
    updatePotentialWin();
}

function setBetAmount(amount) {
    const input = document.getElementById('bet-amount');
    input.value = parseInt(input.value || 0) + amount;
    updatePotentialWin();
}

function clearBet() {
    document.getElementById('bet-amount').value = '';
    document.getElementById('current-bet').textContent = '0';
    document.getElementById('potential-win').textContent = '0';
}

function updatePotentialWin() {
    const betAmount = parseInt(document.getElementById('bet-amount').value) || 0;
    document.getElementById('current-bet').textContent = creditsSystem.formatNumber(betAmount);

    const roulette = window.rouletteGame;
    let multiplier = 0;

    if (roulette.currentBet) {
        if (roulette.currentBet.startsWith('number-')) {
            multiplier = 35;
        } else if (roulette.currentBet === 'red' || roulette.currentBet === 'black' || 
                   roulette.currentBet === 'odd' || roulette.currentBet === 'even') {
            multiplier = 1;
        }
    }

    const potential = betAmount * multiplier;
    document.getElementById('potential-win').textContent = creditsSystem.formatNumber(potential);
}

// Initialize game
document.addEventListener('DOMContentLoaded', () => {
    window.rouletteGame = new RouletteGame('roulette-canvas');
});
