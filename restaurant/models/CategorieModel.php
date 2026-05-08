<?php
/**
 * Modèle Catégorie
 */
class CategorieModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->query("SELECT c.*, COUNT(p.idP) as nb_plats FROM categories c LEFT JOIN plats p ON p.categorie_id = c.idC GROUP BY c.idC ORDER BY c.titre")->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT c.*, COUNT(p.idP) as nb_plats FROM categories c LEFT JOIN plats p ON p.categorie_id = c.idC WHERE c.idC = ? GROUP BY c.idC");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO categories (titre, photo) VALUES (?, ?)");
        return $stmt->execute([$data['titre'], $data['photo'] ?? null]);
    }

    public function getLastId(): int {
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE categories SET titre=?, photo=?, updated_at=NOW() WHERE idC=?");
        return $stmt->execute([$data['titre'], $data['photo'] ?? null, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE idC = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}