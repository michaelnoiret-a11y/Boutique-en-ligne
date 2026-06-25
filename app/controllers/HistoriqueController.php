<?php

class HistoriqueController {
    private $model;

    public function __construct() {
        $this->model = new Historique();
    }

    public function getOrders() {
        header('Content-Type: application/json');
        $userId = $_SESSION['id_user'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'Non connecté']);
            return;
        }

        echo json_encode($this->model->getUserOrders($userId));
    }

    public function getOrder() {
        header('Content-Type: application/json');
        $userId  = $_SESSION['id_user'] ?? null;
        $orderId = $_GET['id'] ?? null;

        if (!$userId) {
            http_response_code(401);
            echo json_encode(['error' => 'No sign in']);
            return;
        }

        if (!$orderId) {
            http_response_code(400);
            echo json_encode(['error' => 'No order ID']);
            return;
        }

        echo json_encode($this->model->getOrderDetails($orderId));
    }
}
