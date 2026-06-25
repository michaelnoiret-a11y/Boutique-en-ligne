let audioCtx = null;

function initAudio() {
    if (!audioCtx) {
        audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
}

function playBeep(freq = 440, duration = 150, type = 'sine') {
    try {
        initAudio();
        const osc  = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type            = type;
        osc.frequency.value = freq;
        gain.gain.value     = 0.08;
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        setTimeout(() => osc.stop(), duration);
    } catch (e) { /* autoplay bloqué, silence */ }
}

function soundXP() {
    playBeep(600, 120);
    setTimeout(() => playBeep(800, 120), 80);
}

function soundLevelUp() {
    playBeep(523, 150);
    setTimeout(() => playBeep(659, 150), 150);
    setTimeout(() => playBeep(784, 200), 300);
}

function soundPurchase() {
    playBeep(300, 200, 'square');
    setTimeout(() => playBeep(500, 200, 'square'), 150);
}

// ── ÉCOUTE DES ÉVÉNEMENTS ────────────────────────────────────
document.addEventListener('app:xpGained', soundXP);
document.addEventListener('app:levelUp',  soundLevelUp);
document.addEventListener('app:checkout', soundPurchase);
