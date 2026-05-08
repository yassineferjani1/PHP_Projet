<?php
/**
 * Modèle Composant
 */
class ComposantModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->query("SELECT * FROM composants ORDER BY libelle")->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM composants WHERE idCO = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $libelle): bool {
        $stmt = $this->db->prepare("INSERT INTO composants (libelle) VALUES (?)");
        return $stmt->execute([$libelle]);
    }

    public function update(int $id, string $libelle): bool {
        $stmt = $this->db->prepare("UPDATE composants SET libelle=?, updated_at=NOW() WHERE idCO=?");
        return $stmt->execute([$libelle, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM composants WHERE idCO = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM composants")->fetchColumn();
    }
}