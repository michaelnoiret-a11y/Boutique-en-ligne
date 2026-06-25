<?php

class Panier {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM cart WHERE id_user = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function createIfNotExists($userId) {
        $cart = $this->getByUser($userId);
        if ($cart) return $cart;

        $this->db->prepare("INSERT INTO cart (id_user) VALUES (?)")->execute([$userId]);
        return $this->getByUser($userId);
    }

    public function addProduct($cartId, $productId, $quantity) {
        $stmt = $this->db->prepare(
            "SELECT * FROM cart_product WHERE id_cart = ? AND id_product = ?"
        );
        $stmt->execute([$cartId, $productId]);

        if ($stmt->fetch()) {
            $stmt = $this->db->prepare(
                "UPDATE cart_product SET quantity = quantity + ? WHERE id_cart = ? AND id_product = ?"
            );
            return $stmt->execute([$quantity, $cartId, $productId]);
        }

        $stmt = $this->db->prepare(
            "INSERT INTO cart_product (id_cart, id_product, quantity) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$cartId, $productId, $quantity]);
    }

    public function getItems($cartId) {
        $stmt = $this->db->prepare(
            "SELECT cp.id_product, cp.quantity, p.name, p.price, p.image
             FROM cart_product cp
             JOIN products p ON cp.id_product = p.id_product
             WHERE cp.id_cart = ?"
        );
        $stmt->execute([$cartId]);
        return $stmt->fetchAll();
    }

    public function removeProduct($cartId, $productId) {
        $stmt = $this->db->prepare(
            "DELETE FROM cart_product WHERE id_cart = ? AND id_product = ?"
        );
        return $stmt->execute([$cartId, $productId]);
    }

    public function clear($cartId) {
        $stmt = $this->db->prepare("DELETE FROM cart_product WHERE id_cart = ?");
        return $stmt->execute([$cartId]);
    }
}
