<?php
/**
 * Modèle Serveur
 */
class ServeurModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUserId(int $userId): ?array {
        $stmt = $this->db->prepare("SELECT s.*, u.name, u.email FROM serveurs s JOIN users u ON u.idU = s.user_id WHERE s.user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT s.*, u.name, u.email, u.role FROM serveurs s JOIN users u ON u.idU = s.user_id WHERE s.idS = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getAll(): array {
        return $this->db->query("SELECT s.*, u.name, u.email FROM serveurs s JOIN users u ON u.idU = s.user_id ORDER BY s.idS DESC")->fetchAll();
    }

    public function create(int $userId, string $dateEmbauche): bool {
        $stmt = $this->db->prepare("INSERT INTO serveurs (user_id, date_embauche) VALUES (?, ?)");
        return $stmt->execute([$userId, $dateEmbauche]);
    }

    public function update(int $id, string $dateEmbauche): bool {
        $stmt = $this->db->prepare("UPDATE serveurs SET date_embauche = ? WHERE idS = ?");
        return $stmt->execute([$dateEmbauche, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM serveurs WHERE idS = ?");
        return $stmt->execute([$id]);
    }

    public function getMostActive(): ?array {
        return $this->db->query("SELECT u.name, COUNT(c.idCMD) as nb_commandes FROM serveurs s JOIN users u ON u.idU = s.user_id LEFT JOIN commandes c ON c.serveur_id = s.idS GROUP BY s.idS ORDER BY nb_commandes DESC LIMIT 1")->fetch() ?: null;
    }
}