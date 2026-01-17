/* ===========================
   HERO CANVAS ANIMATION
   Draws animated casino elements
   =========================== */

class HeroAnimation {
    constructor(canvasId) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;

        this.ctx = this.canvas.getContext('2d');
        this.width = this.canvas.width;
        this.height = this.canvas.height;
        this.animationId = null;
        this.particles = [];
        this.coins = [];
        this.diceAngle = 0;
        this.rouletteRotation = 0;

        this.init();
    }

    init() {
        this.createParticles();
        this.animate();
    }

    createParticles() {
        for (let i = 0; i < 20; i++) {
            this.particles.push({
                x: Math.random() * this.width,
                y: Math.random() * this.height,
                size: Math.random() * 2 + 1,
                opacity: Math.random() * 0.5 + 0.3,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
            });
        }

        for (let i = 0; i < 5; i++) {
            this.coins.push({
                x: Math.random() * this.width,
                y: Math.random() * this.height,
                size: Math.random() * 15 + 10,
                rotation: Math.random() * Math.PI * 2,
                vx: (Math.random() - 0.5) * 1,
                vy: (Math.random() - 0.5) * 1,
                rotationSpeed: (Math.random() - 0.5) * 0.1,
            });
        }
    }

    animate() {
        this.clear();
        this.drawBackground();
        this.updateAndDrawParticles();
        this.updateAndDrawCoins();
        this.drawDice();
        this.drawRoulette();
        this.animationId = requestAnimationFrame(() => this.animate());
    }

    clear() {
        this.ctx.fillStyle = 'rgba(15, 23, 42, 0.1)';
        this.ctx.fillRect(0, 0, this.width, this.height);
    }

    drawBackground() {
        const gradient = this.ctx.createLinearGradient(0, 0, this.width, this.height);
        gradient.addColorStop(0, 'rgba(139, 92, 246, 0.05)');
        gradient.addColorStop(1, 'rgba(255, 215, 0, 0.02)');
        this.ctx.fillStyle = gradient;
        this.ctx.fillRect(0, 0, this.width, this.height);
    }

    updateAndDrawParticles() {
        this.particles.forEach(particle => {
            particle.x += particle.vx;
            particle.y += particle.vy;

            // Bounce off edges
            if (particle.x < 0 || particle.x > this.width) particle.vx *= -1;
            if (particle.y < 0 || particle.y > this.height) particle.vy *= -1;

            // Keep in bounds
            particle.x = Math.max(0, Math.min(this.width, particle.x));
            particle.y = Math.max(0, Math.min(this.height, particle.y));

            // Draw particle
            this.ctx.fillStyle = `rgba(255, 215, 0, ${particle.opacity})`;
            this.ctx.beginPath();
            this.ctx.arc(particle.x, particle.y, particle.size, 0, Math.PI * 2);
            this.ctx.fill();
        });
    }

    updateAndDrawCoins() {
        this.coins.forEach(coin => {
            coin.x += coin.vx;
            coin.y += coin.vy;
            coin.rotation += coin.rotationSpeed;

            // Bounce off edges
            if (coin.x - coin.size < 0 || coin.x + coin.size > this.width) coin.vx *= -1;
            if (coin.y - coin.size < 0 || coin.y + coin.size > this.height) coin.vy *= -1;

            // Keep in bounds
            coin.x = Math.max(coin.size, Math.min(this.width - coin.size, coin.x));
            coin.y = Math.max(coin.size, Math.min(this.height - coin.size, coin.y));

            // Draw coin
            this.ctx.save();
            this.ctx.translate(coin.x, coin.y);
            this.ctx.rotate(coin.rotation);

            // Coin circle
            const gradient = this.ctx.createRadialGradient(-5, -5, 0, 0, 0, coin.size);
            gradient.addColorStop(0, '#FFE55C');
            gradient.addColorStop(0.5, '#FFD700');
            gradient.addColorStop(1, '#FFA500');
            this.ctx.fillStyle = gradient;
            this.ctx.beginPath();
            this.ctx.arc(0, 0, coin.size, 0, Math.PI * 2);
            this.ctx.fill();

            // Coin border
            this.ctx.strokeStyle = '#FF8C00';
            this.ctx.lineWidth = 2;
            this.ctx.stroke();

            // Coin shine
            this.ctx.fillStyle = 'rgba(255, 255, 255, 0.3)';
            this.ctx.beginPath();
            this.ctx.arc(-coin.size / 3, -coin.size / 3, coin.size / 3, 0, Math.PI * 2);
            this.ctx.fill();

            this.ctx.restore();
        });
    }

    drawDice() {
        const diceX = this.width * 0.25;
        const diceY = this.height * 0.7;
        const diceSize = 30;

        this.ctx.save();
        this.ctx.translate(diceX, diceY);
        this.diceAngle += 0.02;
        this.ctx.rotate(this.diceAngle);

        // Dice body
        const gradient = this.ctx.createLinearGradient(-diceSize, -diceSize, diceSize, diceSize);
        gradient.addColorStop(0, '#FFFFFF');
        gradient.addColorStop(1, '#E0E0E0');
        this.ctx.fillStyle = gradient;
        this.ctx.fillRect(-diceSize, -diceSize, diceSize * 2, diceSize * 2);

        // Dice border
        this.ctx.strokeStyle = '#333333';
        this.ctx.lineWidth = 2;
        this.ctx.strokeRect(-diceSize, -diceSize, diceSize * 2, diceSize * 2);

        // Dice dots
        this.ctx.fillStyle = '#FF0000';
        const dotRadius = 3;
        // Top left
        this.ctx.beginPath();
        this.ctx.arc(-diceSize / 2, -diceSize / 2, dotRadius, 0, Math.PI * 2);
        this.ctx.fill();
        // Bottom right
        this.ctx.beginPath();
        this.ctx.arc(diceSize / 2, diceSize / 2, dotRadius, 0, Math.PI * 2);
        this.ctx.fill();

        this.ctx.restore();
    }

    drawRoulette() {
        const rouletteX = this.width * 0.75;
        const rouletteY = this.height * 0.35;
        const wheelRadius = 40;

        this.ctx.save();
        this.ctx.translate(rouletteX, rouletteY);
        this.rouletteRotation += 0.01;
        this.ctx.rotate(this.rouletteRotation);

        // Wheel segments
        const segments = 8;
        const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#FFA07A', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E2'];

        for (let i = 0; i < segments; i++) {
            this.ctx.beginPath();
            this.ctx.moveTo(0, 0);
            this.ctx.arc(0, 0, wheelRadius, (i * Math.PI * 2) / segments, ((i + 1) * Math.PI * 2) / segments);
            this.ctx.lineTo(0, 0);
            this.ctx.fillStyle = colors[i];
            this.ctx.fill();
            this.ctx.strokeStyle = '#FFFFFF';
            this.ctx.lineWidth = 2;
            this.ctx.stroke();
        }

        // Center circle
        this.ctx.fillStyle = '#FFD700';
        this.ctx.beginPath();
        this.ctx.arc(0, 0, 8, 0, Math.PI * 2);
        this.ctx.fill();

        this.ctx.restore();

        // Pointer
        this.ctx.fillStyle = '#FFD700';
        this.ctx.beginPath();
        this.ctx.moveTo(rouletteX, rouletteY - wheelRadius - 10);
        this.ctx.lineTo(rouletteX - 8, rouletteY - wheelRadius);
        this.ctx.lineTo(rouletteX + 8, rouletteY - wheelRadius);
        this.ctx.fill();
    }

    destroy() {
        if (this.animationId) {
            cancelAnimationFrame(this.animationId);
        }
    }
}

// Initialize hero animation when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new HeroAnimation('hero-canvas');
    });
} else {
    new HeroAnimation('hero-canvas');
}
