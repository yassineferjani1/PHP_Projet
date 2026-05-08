<?php
/**
 * Modèle Commande
 */
class CommandeModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(int $serveurId): int {
        $stmt = $this->db->prepare("INSERT INTO commandes (serveur_id, etat, paye) VALUES (?, 'en_cours', 0)");
        $stmt->execute([$serveurId]);
        return (int)$this->db->lastInsertId();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM commandes WHERE idCMD = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getByServeur(int $serveurId): array {
        $stmt = $this->db->prepare("
            SELECT c.*,
                   COALESCE(SUM(cp.nombre * p.prix), 0) as total,
                   GROUP_CONCAT(CONCAT(p.intitule, ' (', cp.nombre, ')') SEPARATOR ', ') as plats_list
            FROM commandes c
            LEFT JOIN commande_plat cp ON cp.commande_id = c.idCMD
            LEFT JOIN plats p ON p.idP = cp.plat_id
            WHERE c.serveur_id = ?
            GROUP BY c.idCMD
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$serveurId]);
        return $stmt->fetchAll();
    }

    public function getPlats(int $commandeId): array {
        $stmt = $this->db->prepare("
            SELECT p.*, cp.nombre, (p.prix * cp.nombre) as sous_total
            FROM commande_plat cp
            JOIN plats p ON p.idP = cp.plat_id
            WHERE cp.commande_id = ?
        ");
        $stmt->execute([$commandeId]);
        return $stmt->fetchAll();
    }

    public function addPlat(int $commandeId, int $platId, int $nombre): bool {
        // Vérifier si déjà présent
        $stmt = $this->db->prepare("SELECT nombre FROM commande_plat WHERE commande_id = ? AND plat_id = ?");
        $stmt->execute([$commandeId, $platId]);
        $existing = $stmt->fetch();
        if ($existing) {
            $stmt = $this->db->prepare("UPDATE commande_plat SET nombre = nombre + ? WHERE commande_id = ? AND plat_id = ?");
            return $stmt->execute([$nombre, $commandeId, $platId]);
        }
        $stmt = $this->db->prepare("INSERT INTO commande_plat (commande_id, plat_id, nombre) VALUES (?, ?, ?)");
        return $stmt->execute([$commandeId, $platId, $nombre]);
    }

    public function removePlats(int $commandeId, array $platIds): bool {
        if (empty($platIds)) return false;
        $placeholders = implode(',', array_fill(0, count($platIds), '?'));
        $stmt = $this->db->prepare("DELETE FROM commande_plat WHERE commande_id = ? AND plat_id IN ($placeholders)");
        return $stmt->execute(array_merge([$commandeId], $platIds));
    }

    public function updatePlat(int $commandeId, int $platId, int $nombre): bool {
        $stmt = $this->db->prepare("UPDATE commande_plat SET nombre = ? WHERE commande_id = ? AND plat_id = ?");
        return $stmt->execute([$nombre, $commandeId, $platId]);
    }

    public function terminer(int $id): bool {
        $stmt = $this->db->prepare("UPDATE commandes SET etat = 'terminee', updated_at = NOW() WHERE idCMD = ?");
        return $stmt->execute([$id]);
    }

    public function updateEtat(int $id, string $etat): bool {
        $stmt = $this->db->prepare("UPDATE commandes SET etat = ?, updated_at = NOW() WHERE idCMD = ?");
        return $stmt->execute([$etat, $id]);
    }

    public function updatePaye(int $id, int $paye): bool {
        $stmt = $this->db->prepare("UPDATE commandes SET paye = ?, updated_at = NOW() WHERE idCMD = ?");
        return $stmt->execute([$paye, $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM commandes WHERE idCMD = ?");
        return $stmt->execute([$id]);
    }

    public function getTotal(int $id): float {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(cp.nombre * p.prix), 0) as total FROM commande_plat cp JOIN plats p ON p.idP = cp.plat_id WHERE cp.commande_id = ?");
        $stmt->execute([$id]);
        return (float)$stmt->fetchColumn();
    }

    public function getNbPlats(int $id): int {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(nombre), 0) FROM commande_plat WHERE commande_id = ?");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn();
    }

    public function getAll(): array {
        return $this->db->query("
            SELECT c.*, u.name as serveur_name,
                   COALESCE(SUM(cp.nombre * p.prix), 0) as total,
                   COUNT(DISTINCT cp.plat_id) as nb_plats
            FROM commandes c
            JOIN serveurs s ON s.idS = c.serveur_id
            JOIN users u ON u.idU = s.user_id
            LEFT JOIN commande_plat cp ON cp.commande_id = c.idCMD
            LEFT JOIN plats p ON p.idP = cp.plat_id
            GROUP BY c.idCMD
            ORDER BY c.created_at DESC
        ")->fetchAll();
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM commandes")->fetchColumn();
    }

    public function getTotalRevenue(): float {
        return (float)$this->db->query("SELECT COALESCE(SUM(cp.nombre * p.prix), 0) FROM commande_plat cp JOIN plats p ON p.idP = cp.plat_id JOIN commandes c ON c.idCMD = cp.commande_id WHERE c.etat = 'terminee'")->fetchColumn();
    }

    public function getStatsByMonth(): array {
        return $this->db->query("
            SELECT DATE_FORMAT(c.created_at, '%Y-%m') as mois,
                   COUNT(c.idCMD) as nb,
                   COALESCE(SUM(cp.nombre * p.prix), 0) as ca
            FROM commandes c
            LEFT JOIN commande_plat cp ON cp.commande_id = c.idCMD
            LEFT JOIN plats p ON p.idP = cp.plat_id
            WHERE c.etat = 'terminee'
            GROUP BY mois ORDER BY mois DESC LIMIT 12
        ")->fetchAll();
    }

    public function isPlatInCommande(int $commandeId, int $platId): bool {
        $stmt = $this->db->prepare("SELECT 1 FROM commande_plat WHERE commande_id = ? AND plat_id = ?");
        $stmt->execute([$commandeId, $platId]);
        return (bool)$stmt->fetch();
    }
}