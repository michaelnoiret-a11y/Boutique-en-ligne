<?php

class Commande {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($userId, $cartItems) {
        $total = array_reduce($cartItems, fn($sum, $item) => $sum + $item['price'] * $item['quantity'], 0);

        $stmt = $this->db->prepare("INSERT INTO orders (id_user, total) VALUES (?, ?)");
        $stmt->execute([$userId, $total]);
        $orderId = $this->db->lastInsertId();

        $stmt = $this->db->prepare(
            "INSERT INTO order_items (id_order, id_product, quantity, buy_price) VALUES (?, ?, ?, ?)"
        );
        foreach ($cartItems as $item) {
            $stmt->execute([$orderId, $item['id_product'], $item['quantity'], $item['price']]);
        }

        return $orderId;
    }
}
