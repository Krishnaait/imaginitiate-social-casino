/* ===========================
   RUMMY GAME
   Strategic card game with AI opponent
   =========================== */

class RummyGame {
    constructor() {
        this.suits = ['♠', '♥', '♦', '♣'];
        this.ranks = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'];
        this.deck = [];
        this.playerHand = [];
        this.opponentHand = [];
        this.tableMelds = [];
        this.discardPile = [];
        this.isGameActive = false;
        this.isPlayerTurn = true;
        this.playerScore = 0;
        this.opponentScore = 0;
        this.round = 1;
        this.betAmount = 0;

        this.init();
    }

    init() {
        this.createDeck();
        this.setupEventListeners();
    }

    setupEventListeners() {
        document.getElementById('start-button').addEventListener('click', () => this.startGame());
        document.getElementById('reset-button').addEventListener('click', () => this.resetGame());
    }

    createDeck() {
        this.deck = [];
        for (let suit of this.suits) {
            for (let rank of this.ranks) {
                this.deck.push(rank + suit);
            }
        }
        // Shuffle deck
        for (let i = this.deck.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [this.deck[i], this.deck[j]] = [this.deck[j], this.deck[i]];
        }
    }

    startGame() {
        const betAmount = parseInt(document.getElementById('bet-amount').value);
        if (!betAmount || betAmount < 50 || betAmount > 2000) {
            alert('Bet must be between 50 and 2000 credits');
            return;
        }

        if (!creditsSystem.deductCredits(betAmount)) {
            alert('Insufficient credits!');
            return;
        }

        this.betAmount = betAmount;
        this.isGameActive = true;
        this.createDeck();
        this.playerHand = [];
        this.opponentHand = [];
        this.tableMelds = [];
        this.discardPile = [];
        this.isPlayerTurn = true;

        // Deal cards
        for (let i = 0; i < 7; i++) {
            this.playerHand.push(this.deck.pop());
            this.opponentHand.push(this.deck.pop());
        }

        this.discardPile.push(this.deck.pop());

        this.render();
        document.getElementById('start-button').disabled = true;
        document.getElementById('game-status').textContent = 'Playing';
        document.getElementById('result-message').style.display = 'none';
    }

    render() {
        this.renderPlayerHand();
        this.renderOpponentHand();
        this.renderTableMelds();
        this.updateStats();
    }

    renderPlayerHand() {
        const container = document.getElementById('player-hand');
        container.innerHTML = '';
        this.playerHand.forEach((card, index) => {
            const cardDiv = document.createElement('div');
            cardDiv.className = 'card';
            if (card.includes('♥') || card.includes('♦')) {
                cardDiv.classList.add('red');
            } else {
                cardDiv.classList.add('black');
            }
            cardDiv.textContent = card;
            cardDiv.onclick = () => this.selectCard(index);
            container.appendChild(cardDiv);
        });
    }

    renderOpponentHand() {
        const container = document.getElementById('opponent-hand');
        container.innerHTML = '';
        for (let i = 0; i < this.opponentHand.length; i++) {
            const cardDiv = document.createElement('div');
            cardDiv.className = 'card';
            cardDiv.textContent = '?';
            cardDiv.style.background = 'linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%)';
            cardDiv.style.color = 'white';
            container.appendChild(cardDiv);
        }
    }

    renderTableMelds() {
        const container = document.getElementById('table-melds');
        container.innerHTML = '';
        if (this.tableMelds.length === 0) {
            container.innerHTML = '<p style="color: var(--text-muted);">No melds yet</p>';
            return;
        }
        this.tableMelds.forEach(meld => {
            meld.forEach(card => {
                const cardDiv = document.createElement('div');
                cardDiv.className = 'card';
                if (card.includes('♥') || card.includes('♦')) {
                    cardDiv.classList.add('red');
                } else {
                    cardDiv.classList.add('black');
                }
                cardDiv.textContent = card;
                container.appendChild(cardDiv);
            });
        });
    }

    selectCard(index) {
        if (!this.isGameActive || !this.isPlayerTurn) {
            alert('Not your turn!');
            return;
        }

        const card = this.playerHand[index];
        this.playerHand.splice(index, 1);
        this.discardPile.push(card);

        if (this.playerHand.length === 0) {
            this.endGame(true);
        } else {
            this.isPlayerTurn = false;
            this.render();
            setTimeout(() => this.opponentTurn(), 1000);
        }
    }

    opponentTurn() {
        if (!this.isGameActive) return;

        // Opponent draws a card
        if (this.deck.length > 0) {
            this.opponentHand.push(this.deck.pop());
        } else {
            this.opponentHand.push(this.discardPile.pop());
        }

        // Opponent discards a random card
        const randomIndex = Math.floor(Math.random() * this.opponentHand.length);
        const card = this.opponentHand[randomIndex];
        this.opponentHand.splice(randomIndex, 1);
        this.discardPile.push(card);

        if (this.opponentHand.length === 0) {
            this.endGame(false);
        } else {
            this.isPlayerTurn = true;
            this.render();
        }
    }

    endGame(playerWon) {
        this.isGameActive = false;
        const message = document.getElementById('result-message');

        if (playerWon) {
            const winAmount = this.betAmount * 2;
            creditsSystem.addCredits(winAmount);
            this.playerScore += 10;
            message.className = 'result-message';
            message.innerHTML = `🎉 You Won! +${creditsSystem.formatNumber(winAmount)} Credits!`;
        } else {
            this.opponentScore += 10;
            message.className = 'result-message loss';
            message.innerHTML = `❌ Opponent Won! Better luck next time!`;
        }

        message.style.display = 'flex';
        document.getElementById('start-button').disabled = false;
        document.getElementById('game-status').textContent = 'Finished';
        this.render();
    }

    resetGame() {
        this.isGameActive = false;
        this.playerHand = [];
        this.opponentHand = [];
        this.tableMelds = [];
        this.discardPile = [];
        this.round = 1;
        this.playerScore = 0;
        this.opponentScore = 0;
        this.render();
        document.getElementById('start-button').disabled = false;
        document.getElementById('game-status').textContent = 'Waiting';
        document.getElementById('result-message').style.display = 'none';
    }

    updateStats() {
        document.getElementById('player-score').textContent = this.playerScore;
        document.getElementById('opponent-score').textContent = this.opponentScore;
        document.getElementById('round-number').textContent = this.round;
    }
}

// Initialize game
document.addEventListener('DOMContentLoaded', () => {
    window.rummyGame = new RummyGame();
});
