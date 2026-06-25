// ── ÉCHAPPEMENT HTML (protection XSS) ───────────────────────
function esc(str) {
    const d = document.createElement('div');
    d.textContent = String(str ?? '');
    return d.innerHTML;
}

// ── TOAST ────────────────────────────────────────────────────
function showToast(message) {
    const toast = document.getElementById('toast');
    toast.innerText = message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 2500);
}

// ── LEVEL UP POPUP ───────────────────────────────────────────
function triggerLevelUp(level) {
    const popup = document.getElementById('levelup');
    document.getElementById('levelup-text').innerText =
        'Tu es maintenant niveau ' + level + ' 🚀';
    popup.classList.add('show');
    setTimeout(() => popup.classList.remove('show'), 2500);
    launchConfetti();
}

// ── CONFETTI ─────────────────────────────────────────────────
const confettiCanvas = document.getElementById('confetti-canvas');
const ctx = confettiCanvas.getContext('2d');

function resizeCanvas() {
    confettiCanvas.width  = window.innerWidth;
    confettiCanvas.height = window.innerHeight;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

let confettiPieces = [];

function launchConfetti() {
    for (let i = 0; i < 120; i++) {
        confettiPieces.push({
            x:     Math.random() * confettiCanvas.width,
            y:     Math.random() * confettiCanvas.height - confettiCanvas.height,
            r:     Math.random() * 6 + 2,
            d:     Math.random() * 10 + 5,
            color: `hsl(${Math.random() * 360}, 70%, 60%)`,
        });
    }
    setTimeout(() => { confettiPieces = []; }, 4000);
}

(function animateConfetti() {
    ctx.clearRect(0, 0, confettiCanvas.width, confettiCanvas.height);
    confettiPieces.forEach(p => {
        ctx.fillStyle = p.color;
        ctx.fillRect(p.x, p.y, p.r, p.r);
        p.y += Math.cos(p.d) + 2;
        p.x += Math.sin(p.d);
        if (p.y > confettiCanvas.height) {
            p.y = -10;
            p.x = Math.random() * confettiCanvas.width;
        }
    });
    requestAnimationFrame(animateConfetti);
})();

// ── ÉCOUTE DES ÉVÉNEMENTS ────────────────────────────────────
document.addEventListener('app:xpGained',      e  => showToast('+' + e.detail.amount + ' XP 🎯'));
document.addEventListener('app:levelUp',       e  => triggerLevelUp(e.detail.level));
document.addEventListener('app:badgeUnlocked', e  => showToast('🏆 Badge débloqué : ' + e.detail.name));
document.addEventListener('app:checkout',      () => launchConfetti());
