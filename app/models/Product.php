<?php

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($search = null, $categoryId = null) {
        $conditions = [];
        $params     = [];

        if ($search) {
            $conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
            $like         = '%' . $search . '%';
            $params[]     = $like;
            $params[]     = $like;
        }

        if ($categoryId) {
            $conditions[] = "(p.id_categorie = ? OR p.id_categorie IN (SELECT id_categorie FROM categories WHERE id_parent = ?))";
            $params[]     = (int) $categoryId;
            $params[]     = (int) $categoryId;
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.id_categorie = c.id_categorie
             {$where}
             ORDER BY p.name"
        );
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getFeatured() {
        return $this->db->query(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.id_categorie = c.id_categorie
             WHERE p.featured = 1
             ORDER BY p.name
             LIMIT 6"
        )->fetchAll();
    }

    public function getLatest($limit = 4) {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.name AS category_name
             FROM products p
             LEFT JOIN categories c ON p.id_categorie = c.id_categorie
             ORDER BY p.created_at DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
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