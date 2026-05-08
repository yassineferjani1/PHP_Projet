<?php
/**
 * Contrôleur Serveur
 */
class ServeurController {
    private CategorieModel $categorieModel;
    private PlatModel $platModel;
    private CommandeModel $commandeModel;
    private ServeurModel $serveurModel;

    public function __construct() {
        AuthMiddleware::requireServeur();
        $this->categorieModel = new CategorieModel();
        $this->platModel      = new PlatModel();
        $this->commandeModel  = new CommandeModel();
        $this->serveurModel   = new ServeurModel();
    }

    /**
     * Dashboard serveur
     */
    public function dashboard(): void {
        $categories = $this->categorieModel->getAll();
        $commande   = null;
        $nbPlats    = 0;

        if (isset($_SESSION['commande_id'])) {
            $commande = $this->commandeModel->findById($_SESSION['commande_id']);
            if ($commande) {
                $nbPlats = $this->commandeModel->getNbPlats($commande['idCMD']);
            }
        }

        // Catégorie sélectionnée (pour afficher les plats)
        $selectedCatId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
        $plats = [];
        $platsInCommande = [];

        if ($selectedCatId) {
            $plats = $this->platModel->getByCategorie($selectedCatId);
            // Quels plats sont déjà dans la commande
            if ($commande) {
                foreach ($plats as $p) {
                    if ($this->commandeModel->isPlatInCommande($commande['idCMD'], $p['idP'])) {
                        $platsInCommande[] = $p['idP'];
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/serveur/dashboard.php';
    }

    /**
     * Créer une nouvelle commande
     */
    public function nouvelleCommande(): void {
        $serveurId = $_SESSION['serveur_id'];
        $commandeId = $this->commandeModel->create($serveurId);
        $_SESSION['commande_id'] = $commandeId;
        setFlash('success', 'Nouvelle commande créée avec succès !');
        redirect('/serveur/dashboard');
    }

    /**
     * Ajouter un plat à la commande
     */
    public function ajouterPlat(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/serveur/dashboard');
        }

        if (!isset($_SESSION['commande_id'])) {
            setFlash('warning', 'Veuillez créer une commande d\'abord.');
            redirect('/serveur/dashboard');
        }

        $commandeId = (int)$_SESSION['commande_id'];
        $platId     = (int)($_POST['plat_id'] ?? 0);
        $nombre     = max(1, (int)($_POST['nombre'] ?? 1));
        $catId      = (int)($_POST['cat_id'] ?? 0);

        if ($platId <= 0) {
            setFlash('danger', 'Plat invalide.');
            redirect('/serveur/dashboard' . ($catId ? '?categorie=' . $catId : ''));
        }

        $this->commandeModel->addPlat($commandeId, $platId, $nombre);
        setFlash('success', 'Plat ajouté à la commande !');
        redirect('/serveur/dashboard' . ($catId ? '?categorie=' . $catId : ''));
    }

    /**
     * Page d'édition de la commande
     */
    public function editerCommande(): void {
        if (!isset($_SESSION['commande_id'])) {
            redirect('/serveur/dashboard');
        }
        $commandeId = (int)$_SESSION['commande_id'];
        $commande   = $this->commandeModel->findById($commandeId);
        if (!$commande) {
            unset($_SESSION['commande_id']);
            redirect('/serveur/dashboard');
        }
        $plats = $this->commandeModel->getPlats($commandeId);
        $total = $this->commandeModel->getTotal($commandeId);
        require_once __DIR__ . '/../views/serveur/editer_commande.php';
    }

    /**
     * Mettre à jour les quantités
     */
    public function mettreAJour(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['commande_id'])) {
            redirect('/serveur/dashboard');
        }

        $commandeId = (int)$_SESSION['commande_id'];

        // Suppression
        if (isset($_POST['action']) && $_POST['action'] === 'supprimer') {
            $toDelete = array_map('intval', $_POST['plat_ids'] ?? []);
            if (!empty($toDelete)) {
                $this->commandeModel->removePlats($commandeId, $toDelete);
                setFlash('success', 'Plats supprimés avec succès.');
            } else {
                setFlash('warning', 'Sélectionnez au moins un plat à supprimer.');
            }
        }
        // Mise à jour
        elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
            $nombres = $_POST['nombres'] ?? [];
            foreach ($nombres as $platId => $nombre) {
                $nombre = max(1, (int)$nombre);
                $this->commandeModel->updatePlat($commandeId, (int)$platId, $nombre);
            }
            setFlash('success', 'Commande mise à jour avec succès.');
        }

        redirect('/serveur/commande/editer');
    }

    /**
     * Terminer la commande
     */
    public function terminerCommande(): void {
        if (!isset($_SESSION['commande_id'])) {
            redirect('/serveur/dashboard');
        }

        $commandeId = (int)$_SESSION['commande_id'];
        $this->commandeModel->terminer($commandeId);
        unset($_SESSION['commande_id']);
        setFlash('success', 'Commande terminée avec succès !');
        redirect('/serveur/dashboard');
    }

    /**
     * Liste des commandes du serveur
     */
    public function mesCommandes(): void {
        $serveurId = $_SESSION['serveur_id'];
        $commandes = $this->commandeModel->getByServeur($serveurId);
        require_once __DIR__ . '/../views/serveur/commandes.php';
    }
}