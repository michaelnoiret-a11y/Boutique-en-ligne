<?php

class AdminCategory {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $parentId = null) {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (name, id_parent) VALUES (?, ?)"
        );
        return $stmt->execute([$name, $parentId]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id_categorie=?");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM categories")->fetchAll();
    }
}
