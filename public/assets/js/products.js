let cartCount      = 0;
let activeCategory = null;

// ── CHARGEMENT DES PRODUITS ──────────────────────────────────
async function loadProducts(query = '') {
    const params = [];
    if (query)          params.push('q=' + encodeURIComponent(query));
    if (activeCategory) params.push('category=' + activeCategory);
    const url = BASE_URL + '/api/products' + (params.length ? '?' + params.join('&') : '');
    const res  = await fetch(url);
    const products = await res.json();

    const container = document.getElementById('products');
    const status    = document.getElementById('search-status');
    container.innerHTML = '';

    if (query) {
        status.textContent = products.length
            ? `${products.length} résultat(s) pour "${query}"`
            : `Aucun résultat pour "${query}"`;
    } else {
        status.textContent = '';
    }

    products.forEach(product => {
        const card = document.createElement('div');
        card.className = 'card';
        card.style.cursor = 'pointer';
        card.onclick = () => openProductModal(product.id_product);

        const imgHtml = product.image
            ? `<img src="${esc(product.image)}" alt="${esc(product.name)}" />`
            : `<div class="img-placeholder">🎮</div>`;

        card.innerHTML = `
            ${imgHtml}
            <h3>${esc(product.name)}</h3>
            <p class="product-desc">${product.description ? esc(product.description.substring(0, 80)) + '…' : ''}</p>
            <p class="product-price">${esc(product.price)} €</p>
            <button class="btn-primary" onclick="event.stopPropagation(); addToCart(${product.id_product})">
                🛒 Ajouter au panier
            </button>
        `;
        container.appendChild(card);
    });
}

// ── FILTRE PAR CATÉGORIE ─────────────────────────────────────
async function loadCategoryFilter() {
    const res  = await fetch(BASE_URL + '/api/categories');
    const cats = await res.json();
    if (!cats.length) return;

    const parents  = cats.filter(c => !c.id_parent);
    const children = cats.filter(c =>  c.id_parent);

    const filterEl = document.getElementById('category-filter');
    filterEl.innerHTML = '';
    filterEl.dataset.children = JSON.stringify(children);

    // Pill "Tous"
    const allPill = _pill('Tous', true);
    allPill.onclick = () => _selectCategory(null, null, allPill);
    filterEl.appendChild(allPill);

    // Pills catégories parentes
    parents.forEach(cat => {
        const pill = _pill(cat.name);
        pill.dataset.id = cat.id_categorie;
        pill.onclick = () => _selectCategory(cat.id_categorie, null, pill);
        filterEl.appendChild(pill);
    });
}

function _pill(label, active = false) {
    const btn = document.createElement('button');
    btn.className = 'filter-pill' + (active ? ' active' : '');
    btn.textContent = label;
    return btn;
}

function _selectCategory(parentId, subId, clickedPill) {
    // Réinitialise l'état actif
    document.querySelectorAll('#category-filter .filter-pill').forEach(p => p.classList.remove('active'));
    if (clickedPill) clickedPill.classList.add('active');

    activeCategory = subId ?? parentId;

    // Sous-catégories
    const subEl    = document.getElementById('subcategory-filter');
    const children = JSON.parse(document.getElementById('category-filter').dataset.children || '[]');
    const subs     = children.filter(c => String(c.id_parent) === String(parentId));

    subEl.innerHTML = '';
    if (parentId && subs.length) {
        // "Tous" dans cette catégorie
        const allSub = _pill('Tous', true);
        allSub.classList.add('filter-pill--sub');
        allSub.onclick = () => {
            activeCategory = parentId;
            subEl.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
            allSub.classList.add('active');
            loadProducts(document.getElementById('search-input').value.trim());
        };
        subEl.appendChild(allSub);

        subs.forEach(sub => {
            const pill = _pill(sub.name);
            pill.classList.add('filter-pill--sub');
            pill.onclick = () => {
                activeCategory = sub.id_categorie;
                subEl.querySelectorAll('.filter-pill').forEach(p => p.classList.remove('active'));
                pill.classList.add('active');
                loadProducts(document.getElementById('search-input').value.trim());
            };
            subEl.appendChild(pill);
        });

        subEl.style.display = '';
    } else {
        subEl.style.display = 'none';
    }

    loadProducts(document.getElementById('search-input').value.trim());
}

// ── RECHERCHE AVEC DEBOUNCE ───────────────────────────────────
let searchTimer = null;
function onSearch(value) {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => loadProducts(value.trim()), 300);
}

// ── AJOUT AU PANIER ──────────────────────────────────────────
async function addToCart(id) {
    const res  = await fetch(BASE_URL + '/api/cart/add', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id_product: id, quantity: 1 }),
    });
    const data = await res.json();

    if (data.error) {
        showToast(data.error === 'Non connecté'
            ? 'Connecte-toi pour ajouter au panier !'
            : data.error);
        return;
    }

    cartCount++;
    document.getElementById('cart-count').innerText = cartCount;
    showToast('Produit ajouté au panier !');
    document.dispatchEvent(new CustomEvent('app:addToCart', { detail: { id } }));
}

// ── PRODUITS PHARES ──────────────────────────────────────────
async function loadFeaturedProducts() {
    const res      = await fetch(BASE_URL + '/api/products/featured');
    const products = await res.json();

    const section   = document.getElementById('featured-section');
    const container = document.getElementById('featured-products');

    if (!products.length) { section.style.display = 'none'; return; }

    section.style.display = '';
    container.innerHTML   = '';

    products.forEach(product => {
        const card = document.createElement('div');
        card.className = 'card featured-card';
        card.style.cursor = 'pointer';
        card.onclick = () => openProductModal(product.id_product);

        const imgHtml = product.image
            ? `<img src="${esc(product.image)}" alt="${esc(product.name)}" />`
            : `<div class="img-placeholder">🎮</div>`;

        card.innerHTML = `
            <span class="badge-featured">⭐ Phare</span>
            ${imgHtml}
            <h3>${esc(product.name)}</h3>
            <p class="product-desc">${product.description ? esc(product.description.substring(0, 80)) + '…' : ''}</p>
            <p class="product-price">${esc(product.price)} €</p>
            <button class="btn-primary" onclick="event.stopPropagation(); addToCart(${product.id_product})">
                🛒 Ajouter au panier
            </button>
        `;
        container.appendChild(card);
    });
}

// ── DERNIERS PRODUITS ────────────────────────────────────────
async function loadLatestProducts() {
    const res      = await fetch(BASE_URL + '/api/products/latest');
    const products = await res.json();

    const container = document.getElementById('latest-products');
    container.innerHTML = '';

    products.forEach(product => {
        const card = document.createElement('div');
        card.className = 'card latest-card';
        card.style.cursor = 'pointer';
        card.onclick = () => openProductModal(product.id_product);

        const imgHtml = product.image
            ? `<img src="${esc(product.image)}" alt="${esc(product.name)}" />`
            : `<div class="img-placeholder">🎮</div>`;

        card.innerHTML = `
            <span class="badge-new">🆕 Nouveau</span>
            ${imgHtml}
            <h3>${esc(product.name)}</h3>
            <p class="product-price">${esc(product.price)} €</p>
            <button class="btn-primary" onclick="event.stopPropagation(); addToCart(${product.id_product})">
                🛒 Ajouter au panier
            </button>
        `;
        container.appendChild(card);
    });
}

// ── MODAL DÉTAIL PRODUIT ─────────────────────────────────────
async function openProductModal(id) {
    const res     = await fetch(BASE_URL + '/api/product?id=' + id);
    const product = await res.json();
    if (!product || product.error) return;

    const img         = document.getElementById('modal-img');
    const placeholder = document.getElementById('modal-img-placeholder');

    if (product.image) {
        img.src              = esc(product.image);
        img.alt              = esc(product.name);
        img.style.display    = '';
        placeholder.style.display = 'none';
    } else {
        img.style.display         = 'none';
        placeholder.style.display = '';
    }

    document.getElementById('modal-badge').textContent  = product.category_name || 'Jeu';
    document.getElementById('modal-name').textContent   = product.name;
    document.getElementById('modal-price').textContent  = product.price + ' €';
    document.getElementById('modal-desc').textContent   = product.description || '';
    document.getElementById('modal-stock').textContent  = product.stock + ' en stock';

    const btn = document.getElementById('modal-cart-btn');
    btn.onclick = () => { addToCart(product.id_product); closeProductModal(); };

    document.getElementById('product-modal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeProductModal() {
    document.getElementById('product-modal').classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('product-modal').addEventListener('click', function (e) {
        if (e.target === this) closeProductModal();
    });
});

// Init
loadCategoryFilter();
loadFeaturedProducts();
loadLatestProducts();
loadProducts();