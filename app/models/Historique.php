<?php

class Historique {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getUserOrders($userId) {
        $stmt = $this->db->prepare(
            "SELECT * FROM orders WHERE id_user = ? ORDER BY command_time DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getOrderDetails($orderId) {
        $stmt = $this->db->prepare(
            "SELECT oi.*, p.name,
             FROM order_items oi
             JOIN products p ON oi.id_product = p.id_product
             WHERE oi.id_order = ?"
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
}
