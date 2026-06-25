// ── CHARGEMENT DU PANIER ─────────────────────────────────────
async function loadCart() {
    const res  = await fetch(BASE_URL + '/api/cart');
    const data = await res.json();

    if (data.error) {
        document.getElementById('cart-items').innerHTML =
            '<p style="color:#a0a0b0;">Login to see your cart.</p>';
        document.getElementById('cart-total').innerText = '0';
        return;
    }

    const container = document.getElementById('cart-items');
    container.innerHTML = '';
    let total = 0;

    data.items.forEach(item => {
        const subtotal = (item.price * item.quantity).toFixed(2);
        total += parseFloat(subtotal);

        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
            <h3>${esc(item.name)}</h3>
            <p>${esc(item.price)} € × ${esc(item.quantity)}</p>
            <p style="color:#6c5ce7;font-weight:bold;">Sous-total : ${subtotal} €</p>
            <button class="btn-danger" onclick="removeItem(${item.id_product})">
                🗑 Supprimer
            </button>
        `;
        container.appendChild(card);
    });

    document.getElementById('cart-total').innerText = total.toFixed(2);
    document.getElementById('cart-count').innerText  = data.items.length;
    cartCount = data.items.length;
}

// ── SUPPRESSION D'UN ARTICLE ─────────────────────────────────
async function removeItem(id) {
    await fetch(BASE_URL + '/api/cart/remove', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id_product: id }),
    });
    loadCart();
}

// ── VALIDATION COMMANDE ──────────────────────────────────────
async function checkout() {
    const res  = await fetch(BASE_URL + '/api/order/checkout', { method: 'POST' });
    const data = await res.json();

    if (data.error) {
        showToast(data.error);
        return;
    }

    showToast('🎉 Commande #' + data.order_id + ' validée !');
    document.dispatchEvent(new CustomEvent('app:checkout'));
    loadCart();
    loadOrders();
}

// ── HISTORIQUE ───────────────────────────────────────────────
async function loadOrders() {
    const res  = await fetch(BASE_URL + '/api/orders');
    const data = await res.json();

    const container = document.getElementById('orders-list');
    if (!container) return;

    if (data.error || !data.length) {
        container.innerHTML = '<p style="color:#a0a0b0;">Aucune commande pour l\'instant.</p>';
        return;
    }

    container.innerHTML = '';
    data.forEach(order => {
        const div = document.createElement('div');
        div.className = 'quest';
        div.innerHTML = `
            <strong>Commande #${order.id_order}</strong>
            <p style="margin:4px 0;color:#a0a0b0;">
                ${new Date(order.command_time).toLocaleDateString('fr-FR')}
                &nbsp;|&nbsp; Total : <strong>${order.total} €</strong>
            </p>
        `;
        container.appendChild(div);
    });
    document
.querySelector('.add-cart-btn')
.addEventListener('click', async e => {

    const productId =
    e.target.dataset.productId;

    const response =
    await fetch('/cart/add', {

        method: 'POST',

        headers: {
            'Content-Type':
            'application/json'
        },

        body: JSON.stringify({
            product_id: productId
        })
    });

    const result =
    await response.json();

    if(result.success)
    {
        showToast();
    }

});
}
