// ── INITIALISATION ───────────────────────────────────────────
async function loadAdminSection() {
    await loadAdminCategories();
    await loadAdminProducts();
}

// ── CATÉGORIES (select du formulaire) ────────────────────────
async function loadAdminCategories() {
    const res  = await fetch(BASE_URL + '/api/categories');
    const cats = await res.json();

    const select = document.getElementById('p-category');
    select.innerHTML = '<option value="">— Catégorie —</option>';

    cats.forEach(c => {
        const opt = document.createElement('option');
        opt.value     = c.id_categorie;
        opt.innerText = c.name;
        select.appendChild(opt);
    });
}

// ── LISTE DES PRODUITS ───────────────────────────────────────
async function loadAdminProducts() {
    const res      = await fetch(BASE_URL + '/api/products');
    const products = await res.json();

    const container = document.getElementById('admin-products');
    container.innerHTML = '';

    if (!products.length) {
        container.innerHTML = '<p style="color:#a0a0b0;">Aucun produit.</p>';
        return;
    }

    products.forEach(p => {
        const row = document.createElement('div');
        row.className = 'admin-row';
        row.innerHTML = `
            ${p.image ? `<img src="${esc(p.image)}" alt="${esc(p.name)}" />` : '<div class="admin-img-placeholder">🎮</div>'}
            <div class="admin-row-info">
                <strong>${esc(p.name)}</strong>
                <span>${esc(p.price)} € &nbsp;|&nbsp; Stock : ${esc(p.stock)}</span>
            </div>
            <button class="btn-danger" onclick="deleteProduct(${p.id_product})">🗑</button>
        `;
        container.appendChild(row);
    });
}

// ── AJOUT PRODUIT ────────────────────────────────────────────
async function addProduct(e) {
    e.preventDefault();

    let imageUrl = document.getElementById('p-image-url').value.trim();
    const fileInput = document.getElementById('p-image-file');

    // Upload du fichier si présent (priorité sur l'URL)
    if (fileInput.files && fileInput.files[0]) {
        const formData = new FormData();
        formData.append('image', fileInput.files[0]);

        const uploadRes  = await fetch(BASE_URL + '/api/admin/product/upload', {
            method: 'POST',
            body:   formData,
        });
        const uploadData = await uploadRes.json();

        if (uploadData.error) {
            showToast('❌ ' + uploadData.error);
            return;
        }
        imageUrl = uploadData.url;
    }

    const res  = await fetch(BASE_URL + '/api/admin/product/add', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({
            name:         document.getElementById('p-name').value,
            description:  document.getElementById('p-desc').value,
            price:        parseFloat(document.getElementById('p-price').value),
            stock:        parseInt(document.getElementById('p-stock').value),
            id_categorie: document.getElementById('p-category').value || null,
            image:        imageUrl || null,
            featured:     document.getElementById('p-featured').checked ? 1 : 0,
        }),
    });
    const data = await res.json();

    showToast(data.message ? '✅ ' + data.message : '❌ ' + data.error);

    if (data.message) {
        document.getElementById('admin-form').reset();
        document.getElementById('p-image-preview').style.display = 'none';
        loadAdminProducts();
        loadProducts();
        loadFeaturedProducts();
        loadLatestProducts();
    }
}

// ── SUPPRESSION ──────────────────────────────────────────────
async function deleteProduct(id) {
    if (!confirm('Supprimer ce produit ?')) return;

    const res  = await fetch(BASE_URL + '/api/admin/product/delete', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id_product: id }),
    });
    const data = await res.json();

    showToast(data.message ? '✅ ' + data.message : '❌ ' + data.error);
    if (data.message) {
        loadAdminProducts();
        loadProducts();
    }
}

// ── PREVIEW IMAGE LOCALE ─────────────────────────────────────
function previewImage(input) {
    const preview = document.getElementById('p-image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src          = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
