<?php

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($search = null) {
        if ($search) {
            $stmt = $this->db->prepare(
                "SELECT * FROM products WHERE name LIKE ? OR description LIKE ?"
            );
            $like = '%' . $search . '%';
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll();
        }
        return $this->db->query("SELECT * FROM products ORDER by name")->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.id_categorie = c.id_categorie
             WHERE p.id_product = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}