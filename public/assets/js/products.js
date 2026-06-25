let cartCount = 0;

// ── CHARGEMENT DES PRODUITS ──────────────────────────────────
async function loadProducts(query = '') {
    const url = BASE_URL + '/api/products' + (query ? '?q=' + encodeURIComponent(query) : '');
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
loadProducts();