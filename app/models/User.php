<?php

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(string $pseudo, string $email, string $password): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO users (pseudo, email, password) VALUES (?, ?, ?)"
        );
        return $stmt->execute([$pseudo, $email, password_hash($password, PASSWORD_BCRYPT)]);
    }

    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id_user = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function addXP(int $userId, int $amount): bool {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET xp = xp + ?, level = FLOOR((xp + ?) / 100) + 1
             WHERE id_user = ?"
        );
        return $stmt->execute([$amount, $amount, $userId]);
    }
    public function update(int $id, string $pseudo, string $email, ?string $password): bool {
        if ($password) {
            $stmt = $this->db->prepare(
                "UPDATE users SET pseudo=?, email=?, password=? WHERE id_user=?"
            );
            return $stmt->execute([$pseudo, $email, password_hash($password, PASSWORD_BCRYPT), $id]);
        }
        $stmt = $this->db->prepare(
            "UPDATE users SET pseudo=?, email=? WHERE id_user=?"
        );
        return $stmt->execute([$pseudo, $email, $id]);
    }
}
