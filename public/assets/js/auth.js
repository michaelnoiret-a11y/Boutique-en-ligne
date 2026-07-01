let currentUser = null;

// ── NAVIGATION ───────────────────────────────────────────────
function showSection(name) {
    document.querySelectorAll('.page').forEach(s => s.classList.remove('active'));
    const section = document.getElementById('section-' + name);
    if (section) section.classList.add('active');

    if (name === 'cart')    loadCart();
    if (name === 'profile') { loadOrders(); populateProfileForm(); }
    if (name === 'admin')   loadAdminSection();
}

// ── APPLIQUER L'ÉTAT CONNECTÉ ────────────────────────────────
function applyLogin(user) {
    currentUser = user;
    document.getElementById('user-pseudo').innerText          = user.pseudo;
    document.getElementById('auth-msg').innerText             = '';
    document.getElementById('btn-auth').style.display         = 'none';
    document.getElementById('btn-profile').style.display      = 'inline-block';
    document.getElementById('btn-logout').style.display       = 'inline-block';
    document.getElementById('btn-admin').style.display        = user.role === 'admin' ? 'inline-block' : 'none';
    document.dispatchEvent(new CustomEvent('app:login', { detail: user }));
}

// ── LOGIN ────────────────────────────────────────────────────
async function login() {
    const email    = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    let res, data;
    try {
        res  = await fetch(BASE_URL + '/api/auth/login', {
            method:  'POST',
            headers: { 'Content-Type': 'application/json' },
            body:    JSON.stringify({ email, password }),
        });
        data = await res.json();
    } catch (e) {
        document.getElementById('auth-msg').innerText = 'Erreur serveur — ouvre F12 › Réseau pour voir la réponse brute.';
        console.error('Login fetch error:', e);
        return;
    }

    if (data.error) {
        document.getElementById('auth-msg').innerText = data.error;
        return;
    }

    localStorage.setItem('user', JSON.stringify(data.user));
    applyLogin(data.user);
    showSection('products');
}

// ── REGISTER ─────────────────────────────────────────────────
async function register() {
    const pseudo   = document.getElementById('pseudo').value;
    const email    = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    const res  = await fetch(BASE_URL + '/api/auth/register', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ pseudo, email, password }),
    });
    const data = await res.json();

    document.getElementById('auth-msg').innerText = data.success
        ? '✅ Compte créé ! Tu peux te connecter.'
        : (data.error || 'Erreur lors de l\'inscription');
}

// ── LOGOUT ───────────────────────────────────────────────────
async function logout() {
    await fetch(BASE_URL + '/api/auth/logout', { method: 'POST' });

    currentUser = null;
    localStorage.removeItem('user');

    document.getElementById('btn-auth').style.display    = 'inline-block';
    document.getElementById('btn-profile').style.display = 'none';
    document.getElementById('btn-admin').style.display   = 'none';
    document.getElementById('btn-logout').style.display  = 'none';

    showSection('products');
}

// ── RESTAURATION SESSION AU CHARGEMENT ───────────────────────
async function restoreSession() {
    const stored = localStorage.getItem('user');
    if (!stored) return;

    try {
        const res  = await fetch(BASE_URL + '/api/auth/me');
        const data = await res.json();

        if (data.error) {
            // Session PHP expirée → nettoyer le localStorage
            localStorage.removeItem('user');
            return;
        }

        // Mettre à jour le localStorage avec les données fraîches du serveur
        localStorage.setItem('user', JSON.stringify(data.user));
        applyLogin(data.user);
    } catch (e) {
        localStorage.removeItem('user');
    }
}

// ── MODIFIER LE PROFIL ───────────────────────────────────────
function populateProfileForm() {
    if (!currentUser) return;
    document.getElementById('edit-pseudo').value    = currentUser.pseudo || '';
    document.getElementById('edit-email').value     = currentUser.email  || '';
    document.getElementById('edit-password').value  = '';
    document.getElementById('edit-password2').value = '';
    document.getElementById('profile-msg').textContent = '';
}

async function updateProfile() {
    const pseudo  = document.getElementById('edit-pseudo').value.trim();
    const email   = document.getElementById('edit-email').value.trim();
    const pwd     = document.getElementById('edit-password').value;
    const pwd2    = document.getElementById('edit-password2').value;
    const msg     = document.getElementById('profile-msg');

    msg.textContent = '';
    msg.className   = '';

    if (!pseudo || !email) { msg.textContent = 'Pseudo et email requis.'; return; }
    if (pwd && pwd !== pwd2) { msg.textContent = 'Les mots de passe ne correspondent pas.'; return; }

    const res  = await fetch(BASE_URL + '/api/auth/update', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ pseudo, email, password: pwd || null }),
    });
    const data = await res.json();

    if (data.error) {
        msg.textContent = '❌ ' + data.error;
        return;
    }

    currentUser.pseudo = pseudo;
    currentUser.email  = email;
    localStorage.setItem('user', JSON.stringify(currentUser));
    document.getElementById('user-pseudo').innerText = pseudo;

    document.getElementById('edit-password').value  = '';
    document.getElementById('edit-password2').value = '';
    msg.textContent = '✅ Profil mis à jour !';
}

// Init — restaure la session dès le chargement de la page
restoreSession();
