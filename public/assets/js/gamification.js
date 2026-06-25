let userXP    = 0;
let userLevel = 1;
let userBadges = [];

const BADGE_THRESHOLDS = [
    { xp: 50,  name: '🔥 Rookie'     },
    { xp: 200, name: '🎮 Gamer'      },
    { xp: 500, name: '🏆 Pro Player' },
];

const quests = [
    { id: 1, title: '🛒 Premier achat',   description: 'Effectuer une commande',          target: 1,  reward: 100, progress: 0, done: false, action: 'checkout'  },
    { id: 2, title: '🎮 Collectionneur',  description: 'Ajouter 5 produits au panier',    target: 5,  reward: 50,  progress: 0, done: false, action: 'addToCart' },
    { id: 3, title: '🔥 Acheteur actif',  description: 'Ajouter 10 produits au panier',   target: 10, reward: 150, progress: 0, done: false, action: 'addToCart' },
];

// ── XP ───────────────────────────────────────────────────────
function updateXP(amount) {
    const prevLevel = userLevel;
    userXP   += amount;
    userLevel = Math.floor(userXP / 100) + 1;

    document.getElementById('xp').innerText    = userXP;
    document.getElementById('level').innerText = userLevel;
    document.getElementById('xp-bar').style.width = (userXP % 100) + '%';

    document.dispatchEvent(new CustomEvent('app:xpGained', { detail: { amount } }));

    if (userLevel > prevLevel) {
        document.dispatchEvent(new CustomEvent('app:levelUp', { detail: { level: userLevel } }));
    }

    checkBadges();
}

// ── BADGES ───────────────────────────────────────────────────
function checkBadges() {
    BADGE_THRESHOLDS.forEach(({ xp, name }) => {
        if (userXP >= xp && !userBadges.includes(name)) {
            userBadges.push(name);
            renderBadges();
            document.dispatchEvent(new CustomEvent('app:badgeUnlocked', { detail: { name } }));
        }
    });
}

function renderBadges() {
    const container = document.getElementById('badges');
    container.innerHTML = '';
    userBadges.forEach(name => {
        const el = document.createElement('span');
        el.className  = 'badge';
        el.innerText  = name;
        container.appendChild(el);
    });
}

// ── QUÊTES ───────────────────────────────────────────────────
function updateQuestProgress(action) {
    quests.forEach(q => {
        if (q.done || q.action !== action) return;
        q.progress = Math.min(q.progress + 1, q.target);
        if (q.progress >= q.target) {
            q.done = true;
            updateXP(q.reward);
        }
    });
    renderQuests();
}

function renderQuests() {
    const container = document.getElementById('quests');
    if (!container) return;
    container.innerHTML = '';
    quests.forEach(q => {
        const pct = Math.round((q.progress / q.target) * 100);
        const div = document.createElement('div');
        div.className = 'quest';
        div.innerHTML = `
            <strong>${q.title}</strong>
            <p style="margin:4px 0;color:#a0a0b0;">${q.description}</p>
            <div class="quest-bar-bg">
                <div class="quest-bar" style="width:${pct}%"></div>
            </div>
            <small>${q.progress}/${q.target} &nbsp;|&nbsp; 🎁 ${q.reward} XP &nbsp;|&nbsp; ${q.done ? '✅ Terminée' : '⏳ En cours'}</small>
        `;
        container.appendChild(div);
    });
}

// ── SYNC DEPUIS LE SERVEUR (après login) ─────────────────────
document.addEventListener('app:login', e => {
    const user = e.detail;
    userXP    = user.xp    || 0;
    userLevel = user.level || 1;
    document.getElementById('xp').innerText    = userXP;
    document.getElementById('level').innerText = userLevel;
    document.getElementById('xp-bar').style.width = (userXP % 100) + '%';
    checkBadges();
    renderQuests();
});

// ── ÉCOUTE DES ÉVÉNEMENTS APP ────────────────────────────────
document.addEventListener('app:addToCart', () => {
    updateXP(10);
    updateQuestProgress('addToCart');
});

document.addEventListener('app:checkout', () => {
    updateXP(50);
    updateQuestProgress('checkout');
});

// Init
renderQuests();
