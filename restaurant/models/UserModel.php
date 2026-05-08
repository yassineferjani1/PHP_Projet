<?php
/**
 * Modèle User
 */
class UserModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE idU = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array {
        return $this->db->query("SELECT u.*, s.idS, s.date_embauche FROM users u LEFT JOIN serveurs s ON s.user_id = u.idU ORDER BY u.created_at DESC")->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO users (name, role, email, password, email_verified_at) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([
            $data['name'],
            $data['role'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    public function getLastId(): int {
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        if (!empty($data['password'])) {
            $stmt = $this->db->prepare("UPDATE users SET name=?, role=?, email=?, password=?, updated_at=NOW() WHERE idU=?");
            return $stmt->execute([$data['name'], $data['role'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT), $id]);
        }
        $stmt = $this->db->prepare("UPDATE users SET name=?, role=?, email=?, updated_at=NOW() WHERE idU=?");
        return $stmt->execute([$data['name'], $data['role'], $data['email'], $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM users WHERE idU = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    }
}