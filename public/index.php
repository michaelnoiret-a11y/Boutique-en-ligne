<?php

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
ini_set('display_errors', 0);

// ── Core ─────────────────────────────────────────────────────
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Router.php';

// ── Modèles ──────────────────────────────────────────────────
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Product.php';
require_once __DIR__ . '/../app/models/Panier.php';
require_once __DIR__ . '/../app/models/Commande.php';
require_once __DIR__ . '/../app/models/Historique.php';
require_once __DIR__ . '/../app/models/AdminProduct.php';
require_once __DIR__ . '/../app/models/AdminCategory.php';

// ── Contrôleurs ───────────────────────────────────────────────
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/PanierController.php';
require_once __DIR__ . '/../app/controllers/CommandeController.php';
require_once __DIR__ . '/../app/controllers/HistoriqueController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$router = new Router();

// ── Page principale ───────────────────────────────────────────
$router->get('/', function () {
    $assetsBase = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    $apiBase    = $_SERVER['SCRIPT_NAME'];
    require __DIR__ . '/../app/views/home.php';
});

// ── API Produits ──────────────────────────────────────────────
$router->get('/api/products', function () {
    (new ProductController())->index();
});

$router->get('/api/products/featured', function () {
    (new ProductController())->featured();
});

$router->get('/api/products/latest', function () {
    (new ProductController())->latest();
});

$router->get('/api/product', function () {
    (new ProductController())->show();
});

// ── API Catégories ────────────────────────────────────────────
$router->get('/api/categories', function () {
    (new AdminController())->getCategories();
});

// ── API Auth ──────────────────────────────────────────────────
$router->post('/api/auth/register', function () {
    (new AuthController())->register();
});

$router->post('/api/auth/login', function () {
    (new AuthController())->login();
});

$router->get('/api/auth/me', function () {
    (new AuthController())->me();
});

$router->post('/api/auth/update', function () {
    (new AuthController())->updateProfile();
});

$router->post('/api/auth/logout', function () {
    (new AuthController())->logout();
});

// ── API Panier ────────────────────────────────────────────────
$router->get('/api/cart', function () {
    (new PanierController())->getCart();
});

$router->post('/api/cart/add', function () {
    (new PanierController())->add();
});

$router->post('/api/cart/remove', function () {
    (new PanierController())->remove();
});

// ── API Commandes ─────────────────────────────────────────────
$router->post('/api/order/checkout', function () {
    (new CommandeController())->checkout();
});

// ── API Historique ────────────────────────────────────────────
$router->get('/api/orders', function () {
    (new HistoriqueController())->getOrders();
});

$router->get('/api/order', function () {
    (new HistoriqueController())->getOrder();
});

// ── API Admin ─────────────────────────────────────────────────
$router->post('/api/admin/product/upload', function () {
    (new AdminController())->uploadImage();
});

$router->post('/api/admin/product/add', function () {
    (new AdminController())->addProduct();
});

$router->post('/api/admin/product/update', function () {
    (new AdminController())->updateProduct();
});

$router->post('/api/admin/product/delete', function () {
    (new AdminController())->deleteProduct();
});

$router->post('/api/admin/category/add', function () {
    (new AdminController())->addCategory();
});

$router->post('/api/admin/category/delete', function () {
    (new AdminController())->deleteCategory();
});

$router->get(
    '/product/{id}',
    [ProductController::class, 'show']
);

// $router->get(
//     '/products/filter',
//     [ProductController::class, 'filter']
// );

$router->run();
