<?php

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new Product();
    }

    public function index() {
        header('Content-Type: application/json');
        $search = isset($_GET['q']) ? trim($_GET['q']) : null;
        echo json_encode($this->model->getAll($search ?: null));
    }

    public function show() {
        header('Content-Type: application/json');
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant']);
            return;
        }

        echo json_encode($this->model->getById($id));
    }
}