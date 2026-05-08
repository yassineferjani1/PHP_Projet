<?php
/**
 * Contrôleur Visiteur
 */
class VisitorController {
    private CategorieModel $categorieModel;
    private PlatModel $platModel;

    public function __construct() {
        $this->categorieModel = new CategorieModel();
        $this->platModel      = new PlatModel();
    }

    /**
     * Page d'accueil
     */
    public function home(): void {
        require_once __DIR__ . '/../views/visitor/home.php';
    }

    /**
     * Page menu - liste des catégories
     */
    public function menu(): void {
        $categories = $this->categorieModel->getAll();
        require_once __DIR__ . '/../views/visitor/menu.php';
    }

    /**
     * Détail d'une catégorie avec ses plats
     */
    public function categorieDetail(int $id): void {
        $categorie = $this->categorieModel->findById($id);
        if (!$categorie) {
            setFlash('danger', 'Catégorie introuvable.');
            redirect('/menu');
        }
        $plats = $this->platModel->getByCategorieWithStats($id);
        require_once __DIR__ . '/../views/visitor/categorie_detail.php';
    }
}