<?php
// Variables injectées par le router (index.php)
$assetsBase = $assetsBase ?? '';
$apiBase    = $apiBase    ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮</title>
    <link rel="stylesheet" href="<?= $assetsBase ?>/assets/css/style.css">
</head>
<body>

<header>
    <a href="#" onclick="showSection('products'); return false;">
        <img class="img-logo" src="<?= $assetsBase ?>/assets/images/logo.png" alt="GameVerse Shop" />
    </a>
    <nav>
        <button onclick="showSection('products')">Marchand</button>
        <button onclick="showSection('cart')">🛒 <span id="cart-count">0</span></button>
        <button onclick="showSection('auth')"    id="btn-auth">Sauvegarde</button>
        <button onclick="showSection('profile')" id="btn-profile" style="display:none;">Personnage</button>
        <button onclick="showSection('admin')"   id="btn-admin"   style="display:none;" class="btn-danger">⚙️Sage</button>
        <button onclick="logout()"               id="btn-logout"  style="display:none;" class="btn-danger">Dormir</button>
    </nav>
</header>

<main>

    <!-- ── PRODUITS ─────────────────────────────────────── -->
    <section class="page active" id="section-products">

        <!-- Produits phares -->
        <div class="featured-section" id="featured-section">
            <div class="container">
                <h2 class="section-title">⭐ Produits phares</h2>
                <div class="grid" id="featured-products"></div>
            </div>
        </div>

        <!-- Derniers produits -->
        <div class="latest-section">
            <div class="container">
                <h2 class="section-title">🆕 Nouveautés</h2>
                <div class="latest-grid" id="latest-products"></div>
            </div>
        </div>

        <!-- Catalogue complet -->
        <div class="container">
            <div class="search-bar">
                <input type="text" id="search-input" placeholder="🔍 Rechercher un produit…" oninput="onSearch(this.value)" />
            </div>

            <!-- Filtre par catégorie -->
            <div class="category-filter" id="category-filter"></div>
            <div class="subcategory-filter" id="subcategory-filter"></div>

            <p id="search-status" class="search-status"></p>
            <h2 class="section-title">📦 Inventaire</h2>
            <div class="grid" id="products"></div>
        </div>

    </section>

    <!-- ── PANIER ─────────────────────────────────────────── -->
    <section class="page" id="section-cart">
        <div class="container">
            <h2>🛒 Bourse</h2>
            <div class="grid" id="cart-items"></div>
            <div class="cart-summary">
                <h3>Total : <span id="cart-total">0</span> €</h3>
                <button class="btn-success" onclick="checkout()">Valider la transaction ⚡</button>
            </div>
        </div>
    </section>

    <!-- ── CONNEXION ──────────────────────────────────────── -->
    <section class="page" id="section-auth">
        <div class="container">
            <div class="auth-box">
                <h2>🔐 Chargement</h2>
                <input id="pseudo"   type="text"     placeholder="Pseudo (inscription uniquement)" />
                <input id="email"    type="email"    placeholder="Email" />
                <input id="password" type="password" placeholder="Mot de passe" />
                <button class="btn-primary" onclick="login()">Charger la partie</button>
                <button class="btn-success" onclick="register()">Créer une nouvelle partie</button>
                <p id="auth-msg"></p>
            </div>
        </div>
    </section>

    <!-- ── PROFIL JOUEUR ──────────────────────────────────── -->
    <section class="page" id="section-profile">
        <div class="container">

            <div class="card">
                <h2>🎮 Caractéristiques</h2>
                <p>Pseudo : <strong id="user-pseudo">—</strong></p>
                <p>XP : <span id="xp">0</span> &nbsp;|&nbsp; Niveau : <span id="level">1</span></p>
                <div class="xp-bar-bg"><div id="xp-bar" class="xp-bar"></div></div>

                <h3>🏆 Succès</h3>
                <div id="badges"></div>
            </div>

            <div class="card" style="margin-top:20px;">
                <h2>📜 Quêtes</h2>
                <div id="quests"></div>
            </div>

            <div class="card" style="margin-top:20px;">
                <h2>📦 Butin</h2>
                <div id="orders-list"></div>
            </div>

            <!-- Modifier le profil -->
            <div class="card" style="margin-top:20px;">
                <h2>✏️ Modifier mon profil</h2>
                <input id="edit-pseudo"    type="text"     placeholder="Pseudo" />
                <input id="edit-email"     type="email"    placeholder="Email" />
                <input id="edit-password"  type="password" placeholder="Nouveau mot de passe (laisser vide pour ne pas changer)" />
                <input id="edit-password2" type="password" placeholder="Confirmer le mot de passe" />
                <button class="btn-primary" onclick="updateProfile()">💾 Sauvegarder</button>
                <p id="profile-msg"></p>
            </div>

        </div>
    </section>

    <!-- ── ADMIN ──────────────────────────────────────────── -->
    <section class="page" id="section-admin">
        <div class="container">
            <h2>⚙️ Recettes</h2>

            <!-- Formulaire ajout produit -->
            <div class="card">
                <h3>➕ Ingrédients</h3>
                <form id="admin-form" onsubmit="addProduct(event)">

                    <div class="form-row">
                        <input type="text"   id="p-name"  placeholder="Nom du produit" required />
                        <input type="number" id="p-price" placeholder="Prix (€)" step="0.01" min="0" required />
                    </div>

                    <textarea id="p-desc" placeholder="Description" rows="3"></textarea>

                    <div class="form-row">
                        <input type="number" id="p-stock" placeholder="Stock" min="0" value="0" required />
                        <select id="p-category">
                            <option value="">— Catégories —</option>
                        </select>
                    </div>

                    <label class="featured-toggle">
                        <input type="checkbox" id="p-featured" />
                        ⭐ Produit phare (affiché en tête de page)
                    </label>

                    <div class="image-input">
                        <p class="image-label">Image — URL ou fichier</p>
                        <input type="url"  id="p-image-url"  placeholder="https://… (URL directe)" />
                        <div class="or-separator">— ou —</div>
                        <input type="file" id="p-image-file" accept="image/*" onchange="previewImage(this)" />
                        <img   id="p-image-preview" class="image-preview" style="display:none;" />
                    </div>

                    <button class="btn-success" type="submit">➕ Créer</button>
                </form>
            </div>

            <!-- Liste des produits -->
            <div class="card" style="margin-top:20px;">
                <h3>📦 Etal</h3>
                <div id="admin-products"></div>
            </div>

        </div>
    </section>

</main>

<!-- ── MODAL DÉTAIL PRODUIT ──────────────────────────────── -->
<div id="product-modal" class="modal-overlay">
    <div class="modal-box">
        <button class="modal-close" onclick="closeProductModal()">✕</button>
        <div class="modal-gallery">
            <img id="modal-img" src="" alt="" style="display:none;" />
            <div id="modal-img-placeholder" class="modal-placeholder">🎮</div>
        </div>
        <div class="modal-content">
            <span id="modal-badge" class="badge"></span>
            <h1 id="modal-name"></h1>
            <p class="price" id="modal-price"></p>
            <p class="description" id="modal-desc"></p>
            <div class="modal-stock" id="modal-stock"></div>
            <button class="add-cart-btn" id="modal-cart-btn">🛒 Ajouter au panier</button>
        </div>
    </div>
</div>

<!-- ── OVERLAYS ───────────────────────────────────────────── -->
<div id="toast" class="toast"></div>
<div id="levelup" class="levelup">
    <h2>🎉 LEVEL UP !</h2>
    <p id="levelup-text"></p>
</div>
<canvas id="confetti-canvas"></canvas>

<!-- BASE_URL → index.php (PATH_INFO routing sans .htaccess) -->
<script>
    const BASE_URL    = '<?= htmlspecialchars($apiBase,    ENT_QUOTES) ?>';
    const ASSETS_BASE = '<?= htmlspecialchars($assetsBase, ENT_QUOTES) ?>';
</script>
<script src="<?= $assetsBase ?>/assets/js/animations.js"></script>
<script src="<?= $assetsBase ?>/assets/js/sound.js"></script>
<script src="<?= $assetsBase ?>/assets/js/gamification.js"></script>
<script src="<?= $assetsBase ?>/assets/js/auth.js"></script>
<script src="<?= $assetsBase ?>/assets/js/products.js"></script>
<script src="<?= $assetsBase ?>/assets/js/cart.js"></script>
<script src="<?= $assetsBase ?>/assets/js/admin.js"></script>

</body>
</html>
