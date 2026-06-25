<?php

class PanierController {
    private $model;

    public function __construct() {
        $this->model = new Panier();
    }

    public function getCart() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $cart  = $this->model->createIfNotExists($userId);
        $items = $this->model->getItems($cart['id_cart']);

        echo json_encode(['cart' => $cart, 'items' => $items]);
    }

    public function add() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $cart = $this->model->createIfNotExists($userId);
        $this->model->addProduct($cart['id_cart'], $data['id_product'], $data['quantity'] ?? 1);

        echo json_encode(['message' => 'Produit ajouté au panier']);
    }

    public function remove() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $cart = $this->model->getByUser($userId);
        $this->model->removeProduct($cart['id_cart'], $data['id_product']);

        echo json_encode(['message' => 'Produit supprimé du panier']);
    }
}
