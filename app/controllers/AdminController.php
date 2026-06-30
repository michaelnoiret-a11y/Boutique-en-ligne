<?php

class AdminController {
    private $productModel;
    private $categoryModel;

    public function __construct() {
        $this->productModel  = new AdminProduct();
        $this->categoryModel = new AdminCategory();
    }

    private function checkAdmin() {
        if (($_SESSION['role'] ?? '') !== 'admin') {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Accès refusé']);
            exit;
        }
    }

    // ── LECTURE ──────────────────────────────────────────────

    public function getCategories() {
        header('Content-Type: application/json');
        echo json_encode($this->categoryModel->getAll());
    }

    // ── UPLOAD IMAGE ─────────────────────────────────────────

    public function uploadImage() {
        header('Content-Type: application/json');
        $this->checkAdmin();

        if (empty($_FILES['image'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Aucun fichier reçu']);
            return;
        }

        $file    = $_FILES['image'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (!in_array($ext, $allowed)) {
            http_response_code(400);
            echo json_encode(['error' => 'Format non autorisé (jpg, png, webp, gif)']);
            return;
        }

        if (!@getimagesize($file['tmp_name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Le fichier n\'est pas une image valide']);
            return;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            http_response_code(400);
            echo json_encode(['error' => 'Fichier trop lourd (max 5 Mo)']);
            return;
        }

        $filename  = uniqid('img_') . '.' . $ext;
        $uploadDir = __DIR__ . '/../../public/assets/uploads/';

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de l\'enregistrement']);
            return;
        }

        $assetsBase = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        echo json_encode(['url' => $assetsBase . '/assets/uploads/' . $filename]);
    }

    // ── PRODUITS ─────────────────────────────────────────────

    public function addProduct() {
        header('Content-Type: application/json');
        $this->checkAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $this->productModel->create(
            $data['name'],
            $data['description']  ?? null,
            $data['price'],
            $data['stock']        ?? 0,
            $data['image']        ?? null,
            $data['id_categorie'] ?? null,
            $data['featured']     ?? 0
        );
        echo json_encode(['message' => 'Produit ajouté']);
    }

    public function updateProduct() {
        header('Content-Type: application/json');
        $this->checkAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $this->productModel->update(
            $data['id_product'],
            $data['name'],
            $data['description'] ?? null,
            $data['price'],
            $data['stock'] ?? 0
        );
        echo json_encode(['message' => 'Produit modifié']);
    }

    public function deleteProduct() {
        header('Content-Type: application/json');
        $this->checkAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $this->productModel->delete($data['id_product']);
        echo json_encode(['message' => 'Produit supprimé']);
    }

    // ── CATÉGORIES ───────────────────────────────────────────

    public function addCategory() {
        header('Content-Type: application/json');
        $this->checkAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $this->categoryModel->create($data['name'], $data['id_parent'] ?? null);
        echo json_encode(['message' => 'Catégorie ajoutée']);
    }

    public function deleteCategory() {
        header('Content-Type: application/json');
        $this->checkAdmin();
        $data = json_decode(file_get_contents('php://input'), true);

        $this->categoryModel->delete($data['id_categorie']);
        echo json_encode(['message' => 'Catégorie supprimée']);
    }
}
