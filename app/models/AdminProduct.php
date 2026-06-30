<?php

class AdminProduct {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $description, $price, $stock, $image, $categorieId, $featured = 0) {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, description, price, stock, image, id_categorie, featured)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$name, $description, $price, $stock, $image, $categorieId, $featured ? 1 : 0]);
    }

    public function update($id, $name, $description, $price, $stock) {
        $stmt = $this->db->prepare(
            "UPDATE products SET name=?, description=?, price=?, stock=? WHERE id_product=?"
        );
        return $stmt->execute([$name, $description, $price, $stock, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id_product=?");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM products")->fetchAll();
    }
}
