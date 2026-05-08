<?php
/**
 * Modèle Plat
 */
class PlatModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByCategorieWithStats(int $catId): array {
        $stmt = $this->db->prepare("
            SELECT p.*,
                   COALESCE(SUM(cp.nombre), 0) as nb_commandes,
                   GROUP_CONCAT(co.libelle ORDER BY co.libelle SEPARATOR ', ') as composants_list
            FROM plats p
            LEFT JOIN commande_plat cp ON cp.plat_id = p.idP
            LEFT JOIN commandes cmd ON cmd.idCMD = cp.commande_id AND cmd.etat = 'terminee'
            LEFT JOIN composant_plat coplat ON coplat.plat_id = p.idP
            LEFT JOIN composants co ON co.idCO = coplat.composant_id
            WHERE p.categorie_id = ?
            GROUP BY p.idP
            ORDER BY p.intitule
        ");
        $stmt->execute([$catId]);
        return $stmt->fetchAll();
    }

    public function getByCategorie(int $catId): array {
        $stmt = $this->db->prepare("SELECT * FROM plats WHERE categorie_id = ? ORDER BY intitule");
        $stmt->execute([$catId]);
        return $stmt->fetchAll();
    }

    public function getAll(): array {
        return $this->db->query("SELECT p.*, c.titre as categorie_titre FROM plats p JOIN categories c ON c.idC = p.categorie_id ORDER BY c.titre, p.intitule")->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT p.*, c.titre as categorie_titre FROM plats p JOIN categories c ON c.idC = p.categorie_id WHERE p.idP = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO plats (categorie_id, intitule, description, prix, photo) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$data['categorie_id'], $data['intitule'], $data['description'] ?? null, $data['prix'], $data['photo'] ?? null]);
    }

    public function getLastId(): int {
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE plats SET categorie_id=?, intitule=?, description=?, prix=?, photo=?, updated_at=NOW() WHERE idP=?");
        return $stmt->execute([$data['categorie_id'], $data['intitule'], $data['description'] ?? null, $data['prix'], $data['photo'] ?? null, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM plats WHERE idP = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM plats")->fetchColumn();
    }

    public function getMostOrdered(): ?array {
        return $this->db->query("SELECT p.intitule, COALESCE(SUM(cp.nombre),0) as total FROM plats p LEFT JOIN commande_plat cp ON cp.plat_id = p.idP GROUP BY p.idP ORDER BY total DESC LIMIT 1")->fetch() ?: null;
    }

    public function getComposants(int $platId): array {
        $stmt = $this->db->prepare("SELECT co.*, cpl.quantite, cpl.unite FROM composants co JOIN composant_plat cpl ON cpl.composant_id = co.idCO WHERE cpl.plat_id = ?");
        $stmt->execute([$platId]);
        return $stmt->fetchAll();
    }

    public function syncComposants(int $platId, array $composants): void {
        $this->db->prepare("DELETE FROM composant_plat WHERE plat_id = ?")->execute([$platId]);
        if (!empty($composants)) {
            $stmt = $this->db->prepare("INSERT INTO composant_plat (plat_id, composant_id, quantite, unite) VALUES (?, ?, ?, ?)");
            foreach ($composants as $c) {
                $stmt->execute([$platId, $c['composant_id'], $c['quantite'], $c['unite']]);
            }
        }
    }
}