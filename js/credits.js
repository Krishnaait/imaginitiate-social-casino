/* ===========================
   CREDITS SYSTEM
   Manages virtual coins using localStorage
   =========================== */

class CreditsSystem {
    constructor() {
        this.INITIAL_CREDITS = 10000;
        this.DAILY_BONUS = 200;
        this.RESET_CREDITS = 5000;
        this.STORAGE_KEY = 'imaginitiate_credits';
        this.LAST_BONUS_KEY = 'imaginitiate_last_bonus';
        this.init();
    }

    init() {
        // Initialize credits if not exists
        if (!this.getCredits()) {
            this.setCredits(this.INITIAL_CREDITS);
        }
        this.updateDisplay();
        this.checkDailyBonus();
    }

    getCredits() {
        const credits = localStorage.getItem(this.STORAGE_KEY);
        return credits ? parseInt(credits) : 0;
    }

    setCredits(amount) {
        localStorage.setItem(this.STORAGE_KEY, Math.max(0, amount));
        this.updateDisplay();
    }

    addCredits(amount) {
        const current = this.getCredits();
        this.setCredits(current + amount);
    }

    deductCredits(amount) {
        const current = this.getCredits();
        if (current >= amount) {
            this.setCredits(current - amount);
            return true;
        }
        return false;
    }

    updateDisplay() {
        const creditsElements = document.querySelectorAll('#credits-amount');
        const credits = this.getCredits();
        creditsElements.forEach(el => {
            el.textContent = this.formatNumber(credits);
        });
    }

    formatNumber(num) {
        return num.toLocaleString('en-US');
    }

    checkDailyBonus() {
        const lastBonus = localStorage.getItem(this.LAST_BONUS_KEY);
        const today = new Date().toDateString();

        if (lastBonus !== today) {
            this.addCredits(this.DAILY_BONUS);
            localStorage.setItem(this.LAST_BONUS_KEY, today);
            this.showBonusNotification();
        }
    }

    showBonusNotification() {
        const notification = document.createElement('div');
        notification.className = 'bonus-notification';
        notification.innerHTML = `
            <div class="bonus-content">
                <span class="bonus-icon">🎁</span>
                <p>Daily Bonus Received!</p>
                <p class="bonus-amount">+${this.formatNumber(this.DAILY_BONUS)} Credits</p>
            </div>
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    resetCredits() {
        this.setCredits(this.RESET_CREDITS);
        this.showResetNotification();
    }

    showResetNotification() {
        const notification = document.createElement('div');
        notification.className = 'reset-notification';
        notification.innerHTML = `
            <div class="reset-content">
                <span class="reset-icon">🔄</span>
                <p>Credits Reset!</p>
                <p class="reset-amount">${this.formatNumber(this.RESET_CREDITS)} Credits Available</p>
            </div>
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    getCreditsStatus() {
        const credits = this.getCredits();
        if (credits === 0) {
            return 'depleted';
        } else if (credits < 100) {
            return 'low';
        } else if (credits < 1000) {
            return 'medium';
        } else {
            return 'healthy';
        }
    }
}

// Initialize credits system
const creditsSystem = new CreditsSystem();

// Add CSS for notifications
const style = document.createElement('style');
style.textContent = `
    .bonus-notification,
    .reset-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        color: white;
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        z-index: 10000;
        opacity: 0;
        transform: translateX(400px);
        transition: all 0.3s ease;
        max-width: 300px;
    }

    .bonus-notification.show,
    .reset-notification.show {
        opacity: 1;
        transform: translateX(0);
    }

    .reset-notification {
        background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
    }

    .bonus-content,
    .reset-content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .bonus-icon,
    .reset-icon {
        font-size: 2rem;
    }

    .bonus-content p,
    .reset-content p {
        margin: 0;
        font-weight: 600;
    }

    .bonus-amount,
    .reset-amount {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    @media (max-width: 480px) {
        .bonus-notification,
        .reset-notification {
            top: 10px;
            right: 10px;
            left: 10px;
            max-width: none;
        }
    }
`;
document.head.appendChild(style);

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CreditsSystem;
}
