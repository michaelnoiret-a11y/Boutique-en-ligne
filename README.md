# GameShop — Boutique en ligne de jeux vidéo

Application web MVC en PHP vanilla, sans framework, avec une API REST consommée par du JavaScript vanilla côté client.

---

## Stack technique

| Côté | Technologie |
|------|-------------|
| Backend | PHP 8+ (MVC maison, PDO, sessions) |
| Base de données | MySQL / MariaDB |
| Frontend | HTML, JavaScript vanilla (fetch, CustomEvents) |
| Style | SCSS → CSS compilé |
| Serveur | LAMPP (Apache + PHP + MySQL) |
| Routing | PATH_INFO (sans .htaccess) |

---

## Architecture MVC

```
boutique-en-ligne/
│
├── core/
│   ├── Database.php        Singleton PDO (connexion unique)
│   ├── Router.php          Routeur PATH_INFO (GET/POST)
│   └── boutique.sql        Schéma complet + données de base
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php       Inscription, connexion, session
│   │   ├── ProductController.php    Lecture catalogue
│   │   ├── PanierController.php     Panier (ajout, suppression)
│   │   ├── CommandeController.php   Validation commande
│   │   ├── HistoriqueController.php Historique commandes
│   │   └── AdminController.php      Back-office (produits, catégories, upload)
│   │
│   ├── models/
│   │   ├── User.php           CRUD utilisateur + XP
│   │   ├── Product.php        Lecture produits
│   │   ├── Panier.php         Gestion panier (cart / cart_product)
│   │   ├── Commande.php       Création commande + order_items
│   │   ├── Historique.php     Lecture commandes utilisateur
│   │   ├── AdminProduct.php   CRUD produits admin
│   │   └── AdminCategory.php  CRUD catégories admin
│   │
│   └── views/
│       └── home.php           SPA (Single Page Application) — 5 sections
│
├── public/
│   ├── index.php              Point d'entrée unique (bootstrap + routes)
│   └── assets/
│       ├── css/style.css      CSS compilé (ne pas modifier directement)
│       ├── scss/style.scss    Source SCSS (modifier ici)
│       ├── uploads/           Images uploadées par l'admin
│       └── js/
│           ├── animations.js  Toast, confetti, level-up popup + esc() XSS
│           ├── sound.js       Web Audio API (bips XP, level-up, achat)
│           ├── gamification.js XP, niveaux, badges, quêtes
│           ├── auth.js        Login, logout, localStorage, restauration session
│           ├── products.js    Catalogue + ajout au panier
│           ├── cart.js        Panier, commande, historique
│           └── admin.js       Back-office (ajout/suppression produits)
│
└── merise/
    ├── mcd.png / mcd.drawio   Modèle Conceptuel de Données
    ├── mld.png / mld.drawio   Modèle Logique de Données
    └── mpd.png / mpd.drawio   Modèle Physique de Données
```

---

## Base de données (Merise → SQL)

### Schéma

```
categories      id_categorie, name, id_parent (auto-référence)
users           id_user, pseudo, email, password (bcrypt), role, xp, level
products        id_product, name, description, price, image, stock, id_categorie
cart            id_cart, id_user (UNIQUE → 1 panier par user)
cart_product    id_cart, id_product, quantity
orders          id_order, id_user, command_time, total
order_items     id_order, id_product, quantity, buy_price (snapshot prix)
badge           id_badge, name, description
user_badge      id_user, id_badge, obtention_time
mission         id_mission, title, objectif, xp_reward
user_mission    id_user, id_mission, progression, end
```

### Import

```bash
# Dans phpMyAdmin : importer core/boutique.sql
# Ou en ligne de commande :
mysql -u root -p < core/boutique.sql
```

---

## Installation

### 1. Prérequis
- LAMPP installé (`/opt/lampp/`)
- Apache + MySQL démarrés

### 2. Cloner / placer le projet
```bash
# Le projet doit être dans le dossier web LAMPP :
/opt/lampp/htdocs/[ton-dossier]/boutique-en-ligne/
```

### 3. Importer la base de données
Dans phpMyAdmin (`http://localhost/phpmyadmin`) → importer `core/boutique.sql`.

### 4. Vérifier la connexion DB
Dans `core/Database.php` :
```php
"mysql:host=localhost;dbname=boutique;charset=utf8mb4", "root", ""
```
Adapter si ton mot de passe root est différent.

### 5. Créer le compte admin
Accéder une seule fois à :
```
http://localhost/[ton-dossier]/boutique-en-ligne/public/setup.php
```
Puis **supprimer ce fichier immédiatement**.

### 6. Accéder à l'application
```
http://localhost/[ton-dossier]/boutique-en-ligne/public/
```

### 7. Compiler le SCSS (si modifié)
```bash
sass public/assets/scss/style.scss public/assets/css/style.css
```

---

## Routing — sans .htaccess

Le routeur utilise le mécanisme `PATH_INFO` d'Apache.

```
URL navigateur : /public/index.php/api/products
                  └── SCRIPT_NAME       └── PATH_INFO

PHP lit $_SERVER['PATH_INFO'] = '/api/products'
et mappe vers le bon contrôleur.
```

Le `BASE_URL` en JS est injecté par PHP dans le HTML :
```php
const BASE_URL = '<?= htmlspecialchars($apiBase, ENT_QUOTES) ?>';
// Exemple : /noiret-micha-l-fullstack/boutique-en-ligne/public/index.php
```

Toutes les requêtes JS font donc :
```js
fetch(BASE_URL + '/api/products')
// → /public/index.php/api/products → PATH_INFO = /api/products
```

---

## API — Routes disponibles

### Authentification
| Méthode | Route | Description |
|---------|-------|-------------|
| GET | `/api/auth/me` | Vérifie la session active, retourne l'utilisateur |
| POST | `/api/auth/register` | Inscription |
| POST | `/api/auth/login` | Connexion (bcrypt + session + localStorage) |
| POST | `/api/auth/logout` | Déconnexion |

### Catalogue
| Méthode | Route | Description |
|---------|-------|-------------|
| GET | `/api/products` | Liste tous les produits |
| GET | `/api/product?id=X` | Détail d'un produit |
| GET | `/api/categories` | Liste des catégories |

### Panier
| Méthode | Route | Description |
|---------|-------|-------------|
| GET | `/api/cart` | Contenu du panier (session requise) |
| POST | `/api/cart/add` | Ajouter un produit |
| POST | `/api/cart/remove` | Retirer un produit |

### Commandes
| Méthode | Route | Description |
|---------|-------|-------------|
| POST | `/api/order/checkout` | Valider le panier → créer commande |
| GET | `/api/orders` | Historique des commandes |
| GET | `/api/order?id=X` | Détail d'une commande |

### Admin (rôle admin requis)
| Méthode | Route | Description |
|---------|-------|-------------|
| POST | `/api/admin/product/upload` | Upload image (jpg/png/webp/gif, max 5 Mo) |
| POST | `/api/admin/product/add` | Ajouter un produit |
| POST | `/api/admin/product/update` | Modifier un produit |
| POST | `/api/admin/product/delete` | Supprimer un produit |
| POST | `/api/admin/category/add` | Ajouter une catégorie |
| POST | `/api/admin/category/delete` | Supprimer une catégorie |

---

## Authentification & Sessions

```
Login
  ├── PHP vérifie email + password_verify() (bcrypt)
  ├── session_regenerate_id(true)          ← protection session fixation
  ├── $_SESSION['id_user'] et ['role']     ← stockés côté serveur
  ├── Cookie PHPSESSID httponly + SameSite ← inaccessible au JS
  └── JS stocke { pseudo, role, xp, level } dans localStorage

Rafraîchissement page
  ├── JS lit localStorage
  ├── appelle /api/auth/me (vérifie session PHP)
  ├── session valide → restaure l'UI
  └── session expirée → vide localStorage, affiche "Connexion"

Logout
  ├── PHP session_destroy()
  └── JS localStorage.removeItem('user')
```

**Ce qui n'est jamais dans le localStorage** : mot de passe, hash, email.

---

## Système de gamification

Le système tourne entièrement côté client via des `CustomEvent` JavaScript.

### Flux d'événements

```
addToCart()  →  dispatche  app:addToCart
checkout()   →  dispatche  app:checkout
login()      →  dispatche  app:login

gamification.js écoute :
  app:addToCart  → +10 XP, progression quête "Collectionneur" / "Acheteur actif"
  app:checkout   → +50 XP, progression quête "Premier achat"
  app:login      → synchronise XP/niveau depuis le serveur

gamification.js dispatche :
  app:xpGained      → animations.js (toast "+10 XP") + sound.js (bip)
  app:levelUp       → animations.js (popup level-up + confetti) + sound.js (fanfare)
  app:badgeUnlocked → animations.js (toast badge) + sound.js
```

### Badges
| Badge | Seuil XP |
|-------|----------|
| Rookie | 50 XP |
| Gamer | 200 XP |
| Pro Player | 500 XP |

### Quêtes
| Quête | Objectif | Récompense |
|-------|----------|------------|
| Premier achat | 1 commande | 100 XP |
| Collectionneur | 5 ajouts panier | 50 XP |
| Acheteur actif | 10 ajouts panier | 150 XP |

---

## Sécurité

| Mesure | Détail |
|--------|--------|
| Injections SQL | PDO prepared statements avec `?` sur toutes les requêtes |
| Mots de passe | `password_hash()` bcrypt, jamais exposés dans les réponses JSON |
| XSS | Fonction `esc()` dans `animations.js` appliquée sur toutes les données serveur injectées dans `innerHTML` |
| Session fixation | `session_regenerate_id(true)` après chaque login |
| Cookie session | `httponly = true`, `samesite = Lax` |
| Upload fichiers | Whitelist d'extensions + `getimagesize()` pour vérifier le contenu réel |
| Autorisation admin | `$_SESSION['role']` vérifié côté serveur à chaque route admin |
| Erreurs PHP | `display_errors = 0` → les erreurs ne fuient pas dans le JSON |

---

## Compte admin par défaut

Créé via `public/setup.php` (à supprimer après utilisation) :

```
Email    : admin@gameshop.fr
Password : Admin123!
```
