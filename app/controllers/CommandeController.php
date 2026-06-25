<?php

class CommandeController {
    private $commandeModel;
    private $panierModel;

    public function __construct() {
        $this->commandeModel = new Commande();
        $this->panierModel   = new Panier();
    }

    public function checkout() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        $cart  = $this->panierModel->createIfNotExists($userId);
        $items = $this->panierModel->getItems($cart['id_cart']);

        if (empty($items)) {
            http_response_code(400);
            echo json_encode(['error' => 'Panier vide']);
            return;
        }

        $orderId = $this->commandeModel->create($userId, $items);
        $this->panierModel->clear($cart['id_cart']);

        echo json_encode(['message' => 'Commande validée', 'order_id' => $orderId]);
    }
}
