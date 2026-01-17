/* ===========================
   BINGO GAME
   Complete bingo game with card generation
   =========================== */

class BingoGame {
    constructor() {
        this.card = [];
        this.calledNumbers = [];
        this.currentNumber = null;
        this.isGameActive = false;
        this.gamesPlayed = 0;
        this.gamesWon = 0;
        this.betAmount = 0;

        this.init();
    }

    init() {
        this.generateCard();
        this.setupEventListeners();
    }

    setupEventListeners() {
        document.getElementById('call-button').addEventListener('click', () => this.callNumber());
        document.getElementById('start-button').addEventListener('click', () => this.startGame());
        document.getElementById('reset-button').addEventListener('click', () => this.resetCard());
    }

    generateCard() {
        this.card = [];
        const columns = {
            B: Array.from({length: 15}, (_, i) => i + 1),
            I: Array.from({length: 15}, (_, i) => i + 16),
            N: Array.from({length: 15}, (_, i) => i + 31),
            G: Array.from({length: 15}, (_, i) => i + 46),
            O: Array.from({length: 15}, (_, i) => i + 61),
        };

        const columnNames = ['B', 'I', 'N', 'G', 'O'];
        for (let col = 0; col < 5; col++) {
            this.card[col] = [];
            const shuffled = columns[columnNames[col]].sort(() => Math.random() - 0.5);
            for (let row = 0; row < 5; row++) {
                this.card[col][row] = {
                    number: shuffled[row],
                    marked: false,
                    isFree: col === 2 && row === 2, // Center is free
                };
                if (this.card[col][row].isFree) {
                    this.card[col][row].marked = true;
                }
            }
        }

        this.renderCard();
    }

    renderCard() {
        const grid = document.getElementById('bingo-grid');
        grid.innerHTML = '';

        for (let col = 0; col < 5; col++) {
            for (let row = 0; row < 5; row++) {
                const cell = this.card[col][row];
                const cellDiv = document.createElement('div');
                cellDiv.className = 'bingo-cell';
                if (cell.isFree) cellDiv.classList.add('free');
                if (cell.marked) cellDiv.classList.add('marked');

                cellDiv.textContent = cell.isFree ? 'FREE' : cell.number;
                cellDiv.onclick = () => this.toggleCell(col, row);
                grid.appendChild(cellDiv);
            }
        }

        this.updateStats();
    }

    toggleCell(col, row) {
        if (!this.isGameActive) {
            alert('Please start the game first!');
            return;
        }

        if (this.card[col][row].isFree) return; // Can't toggle free space

        this.card[col][row].marked = !this.card[col][row].marked;
        this.renderCard();

        // Check for win
        if (this.checkWin()) {
            this.endGame(true);
        }
    }

    callNumber() {
        if (!this.isGameActive) {
            alert('Please start the game first!');
            return;
        }

        let number;
        do {
            number = Math.floor(Math.random() * 75) + 1;
        } while (this.calledNumbers.includes(number));

        this.calledNumbers.push(number);
        this.currentNumber = number;

        // Auto-mark if number exists on card
        for (let col = 0; col < 5; col++) {
            for (let row = 0; row < 5; row++) {
                if (this.card[col][row].number === number && !this.card[col][row].marked) {
                    this.card[col][row].marked = true;
                }
            }
        }

        this.renderCard();
        this.updateCalledNumbers();

        // Check for win
        if (this.checkWin()) {
            this.endGame(true);
        }
    }

    updateCalledNumbers() {
        const container = document.getElementById('called-numbers');
        container.innerHTML = '';
        this.calledNumbers.forEach(num => {
            const badge = document.createElement('div');
            badge.className = 'called-number';
            badge.textContent = num;
            container.appendChild(badge);
        });

        document.getElementById('current-number').textContent = this.currentNumber || '-';
    }

    checkWin() {
        // Check rows
        for (let row = 0; row < 5; row++) {
            let rowWin = true;
            for (let col = 0; col < 5; col++) {
                if (!this.card[col][row].marked) {
                    rowWin = false;
                    break;
                }
            }
            if (rowWin) return true;
        }

        // Check columns
        for (let col = 0; col < 5; col++) {
            let colWin = true;
            for (let row = 0; row < 5; row++) {
                if (!this.card[col][row].marked) {
                    colWin = false;
                    break;
                }
            }
            if (colWin) return true;
        }

        // Check diagonals
        let diag1 = true, diag2 = true;
        for (let i = 0; i < 5; i++) {
            if (!this.card[i][i].marked) diag1 = false;
            if (!this.card[4 - i][i].marked) diag2 = false;
        }

        return diag1 || diag2;
    }

    startGame() {
        const betAmount = parseInt(document.getElementById('bet-amount').value);
        if (!betAmount || betAmount < 20 || betAmount > 500) {
            alert('Bet must be between 20 and 500 credits');
            return;
        }

        // Deduct credits
        if (!creditsSystem.deductCredits(betAmount)) {
            alert('Insufficient credits!');
            return;
        }

        this.betAmount = betAmount;
        this.isGameActive = true;
        this.gamesPlayed++;
        this.calledNumbers = [];
        this.currentNumber = null;
        this.generateCard();
        this.updateCalledNumbers();
        document.getElementById('result-message').style.display = 'none';
        document.getElementById('start-button').textContent = 'Game Started';
        document.getElementById('start-button').disabled = true;
        document.getElementById('call-button').disabled = false;
    }

    resetCard() {
        this.isGameActive = false;
        this.calledNumbers = [];
        this.currentNumber = null;
        this.generateCard();
        this.updateCalledNumbers();
        document.getElementById('start-button').textContent = 'Start Game';
        document.getElementById('start-button').disabled = false;
        document.getElementById('call-button').disabled = true;
        document.getElementById('result-message').style.display = 'none';
    }

    endGame(won) {
        this.isGameActive = false;
        document.getElementById('call-button').disabled = true;
        document.getElementById('start-button').disabled = false;
        document.getElementById('start-button').textContent = 'Start Game';

        const message = document.getElementById('result-message');
        if (won) {
            const winAmount = this.betAmount * 5; // 5x payout
            creditsSystem.addCredits(winAmount);
            this.gamesWon++;
            message.className = 'result-message';
            message.innerHTML = `🎉 BINGO! You Won! +${creditsSystem.formatNumber(winAmount)} Credits!`;
        } else {
            message.className = 'result-message loss';
            message.innerHTML = `❌ Game Over! Better luck next time!`;
        }
        message.style.display = 'flex';

        this.updateStats();
    }

    updateStats() {
        let markedCount = 0;
        for (let col = 0; col < 5; col++) {
            for (let row = 0; row < 5; row++) {
                if (this.card[col][row].marked) markedCount++;
            }
        }

        document.getElementById('marked-count').textContent = `${markedCount}/25`;
        document.getElementById('games-played').textContent = this.gamesPlayed;
        document.getElementById('games-won').textContent = this.gamesWon;

        let status = 'Playing';
        if (!this.isGameActive) {
            status = 'Waiting';
        }
        document.getElementById('card-status').textContent = status;
    }
}

// Initialize game
document.addEventListener('DOMContentLoaded', () => {
    window.bingoGame = new BingoGame();
});
