<?php
/**
 * Contrôleur Administrateur
 */
class AdminController {
    private UserModel $userModel;
    private ServeurModel $serveurModel;
    private CategorieModel $categorieModel;
    private PlatModel $platModel;
    private ComposantModel $composantModel;
    private CommandeModel $commandeModel;

    public function __construct() {
        AuthMiddleware::requireAdmin();
        $this->userModel      = new UserModel();
        $this->serveurModel   = new ServeurModel();
        $this->categorieModel = new CategorieModel();
        $this->platModel      = new PlatModel();
        $this->composantModel = new ComposantModel();
        $this->commandeModel  = new CommandeModel();
    }

    // ============================================================
    // DASHBOARD & STATISTIQUES
    // ============================================================

    public function dashboard(): void {
        $stats = [
            'nb_users'      => $this->userModel->count(),
            'nb_categories' => $this->categorieModel->count(),
            'nb_plats'      => $this->platModel->count(),
            'nb_commandes'  => $this->commandeModel->count(),
            'ca_total'      => $this->commandeModel->getTotalRevenue(),
            'plat_top'      => $this->platModel->getMostOrdered(),
            'serveur_top'   => $this->serveurModel->getMostActive(),
            'stats_month'   => $this->commandeModel->getStatsByMonth(),
        ];
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    // ============================================================
    // CRUD USERS
    // ============================================================

    public function users(): void {
        $users = $this->userModel->getAll();
        require_once __DIR__ . '/../views/admin/users/index.php';
    }

    public function createUser(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'     => clean($_POST['name'] ?? ''),
                'role'     => clean($_POST['role'] ?? 'serveur'),
                'email'    => clean($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
            ];
            if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
                setFlash('danger', 'Tous les champs sont obligatoires.');
            } else {
                if ($this->userModel->create($data)) {
                    $userId = $this->userModel->getLastId();
                    if ($data['role'] === 'serveur') {
                        $dateEmbauche = clean($_POST['date_embauche'] ?? date('Y-m-d'));
                        $this->serveurModel->create($userId, $dateEmbauche);
                    }
                    setFlash('success', 'Utilisateur créé avec succès.');
                } else {
                    setFlash('danger', 'Erreur lors de la création.');
                }
            }
            redirect('/admin/users');
        }
        require_once __DIR__ . '/../views/admin/users/create.php';
    }

    public function editUser(int $id): void {
        $user = $this->userModel->findById($id);
        if (!$user) { redirect('/admin/users'); }
        $serveur = $this->serveurModel->findByUserId($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'     => clean($_POST['name'] ?? ''),
                'role'     => clean($_POST['role'] ?? 'serveur'),
                'email'    => clean($_POST['email'] ?? ''),
                'password' => $_POST['password'] ?? '',
            ];
            if ($this->userModel->update($id, $data)) {
                if ($data['role'] === 'serveur') {
                    $dateEmbauche = clean($_POST['date_embauche'] ?? date('Y-m-d'));
                    if ($serveur) {
                        $this->serveurModel->update($serveur['idS'], $dateEmbauche);
                    } else {
                        $this->serveurModel->create($id, $dateEmbauche);
                    }
                }
                setFlash('success', 'Utilisateur modifié avec succès.');
            } else {
                setFlash('danger', 'Erreur lors de la modification.');
            }
            redirect('/admin/users');
        }
        require_once __DIR__ . '/../views/admin/users/edit.php';
    }

    public function deleteUser(int $id): void {
        if ($id === $_SESSION['user_id']) {
            setFlash('danger', 'Vous ne pouvez pas supprimer votre propre compte.');
        } else {
            $this->userModel->delete($id);
            setFlash('success', 'Utilisateur supprimé.');
        }
        redirect('/admin/users');
    }

    // ============================================================
    // CRUD CATÉGORIES
    // ============================================================

    public function categories(): void {
        $categories = $this->categorieModel->getAll();
        require_once __DIR__ . '/../views/admin/categories/index.php';
    }

    public function createCategorie(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = clean($_POST['titre'] ?? '');
            $photo = $this->handleUpload('photo', 'categories');
            if (empty($titre)) {
                setFlash('danger', 'Le titre est obligatoire.');
            } else {
                $this->categorieModel->create(['titre' => $titre, 'photo' => $photo]);
                setFlash('success', 'Catégorie créée avec succès.');
            }
            redirect('/admin/categories');
        }
        require_once __DIR__ . '/../views/admin/categories/create.php';
    }

    public function editCategorie(int $id): void {
        $categorie = $this->categorieModel->findById($id);
        if (!$categorie) { redirect('/admin/categories'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = clean($_POST['titre'] ?? '');
            $photo = $this->handleUpload('photo', 'categories') ?? $categorie['photo'];
            if (empty($titre)) {
                setFlash('danger', 'Le titre est obligatoire.');
            } else {
                $this->categorieModel->update($id, ['titre' => $titre, 'photo' => $photo]);
                setFlash('success', 'Catégorie modifiée.');
            }
            redirect('/admin/categories');
        }
        require_once __DIR__ . '/../views/admin/categories/edit.php';
    }

    public function deleteCategorie(int $id): void {
        $this->categorieModel->delete($id);
        setFlash('success', 'Catégorie supprimée.');
        redirect('/admin/categories');
    }

    // ============================================================
    // CRUD PLATS
    // ============================================================

    public function plats(): void {
        $plats = $this->platModel->getAll();
        require_once __DIR__ . '/../views/admin/plats/index.php';
    }

    public function createPlat(): void {
        $categories  = $this->categorieModel->getAll();
        $composants  = $this->composantModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
                'intitule'     => clean($_POST['intitule'] ?? ''),
                'description'  => clean($_POST['description'] ?? ''),
                'prix'         => (float)($_POST['prix'] ?? 0),
                'photo'        => $this->handleUpload('photo', 'plats'),
            ];
            if (empty($data['intitule']) || $data['prix'] <= 0) {
                setFlash('danger', 'Champs obligatoires manquants.');
            } else {
                $this->platModel->create($data);
                $platId = $this->platModel->getLastId();
                // Sync composants
                $compIds    = $_POST['composant_ids'] ?? [];
                $compQts    = $_POST['quantites'] ?? [];
                $compUnites = $_POST['unites'] ?? [];
                $comps = [];
                foreach ($compIds as $i => $cId) {
                    if (!empty($cId)) {
                        $comps[] = ['composant_id' => (int)$cId, 'quantite' => (float)($compQts[$i] ?? 1), 'unite' => clean($compUnites[$i] ?? '')];
                    }
                }
                $this->platModel->syncComposants($platId, $comps);
                setFlash('success', 'Plat créé avec succès.');
            }
            redirect('/admin/plats');
        }
        require_once __DIR__ . '/../views/admin/plats/create.php';
    }

    public function editPlat(int $id): void {
        $plat       = $this->platModel->findById($id);
        if (!$plat) { redirect('/admin/plats'); }
        $categories = $this->categorieModel->getAll();
        $composants = $this->composantModel->getAll();
        $platComps  = $this->platModel->getComposants($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'categorie_id' => (int)($_POST['categorie_id'] ?? 0),
                'intitule'     => clean($_POST['intitule'] ?? ''),
                'description'  => clean($_POST['description'] ?? ''),
                'prix'         => (float)($_POST['prix'] ?? 0),
                'photo'        => $this->handleUpload('photo', 'plats') ?? $plat['photo'],
            ];
            $this->platModel->update($id, $data);
            $compIds    = $_POST['composant_ids'] ?? [];
            $compQts    = $_POST['quantites'] ?? [];
            $compUnites = $_POST['unites'] ?? [];
            $comps = [];
            foreach ($compIds as $i => $cId) {
                if (!empty($cId)) {
                    $comps[] = ['composant_id' => (int)$cId, 'quantite' => (float)($compQts[$i] ?? 1), 'unite' => clean($compUnites[$i] ?? '')];
                }
            }
            $this->platModel->syncComposants($id, $comps);
            setFlash('success', 'Plat modifié avec succès.');
            redirect('/admin/plats');
        }
        require_once __DIR__ . '/../views/admin/plats/edit.php';
    }

    public function deletePlat(int $id): void {
        $this->platModel->delete($id);
        setFlash('success', 'Plat supprimé.');
        redirect('/admin/plats');
    }

    // ============================================================
    // CRUD COMPOSANTS
    // ============================================================

    public function composants(): void {
        $composants = $this->composantModel->getAll();
        require_once __DIR__ . '/../views/admin/composants/index.php';
    }

    public function createComposant(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelle = clean($_POST['libelle'] ?? '');
            if (empty($libelle)) {
                setFlash('danger', 'Le libellé est obligatoire.');
            } else {
                $this->composantModel->create($libelle);
                setFlash('success', 'Composant créé.');
            }
            redirect('/admin/composants');
        }
        require_once __DIR__ . '/../views/admin/composants/index.php';
    }

    public function editComposant(int $id): void {
        $composant = $this->composantModel->findById($id);
        if (!$composant) { redirect('/admin/composants'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelle = clean($_POST['libelle'] ?? '');
            $this->composantModel->update($id, $libelle);
            setFlash('success', 'Composant modifié.');
            redirect('/admin/composants');
        }
        require_once __DIR__ . '/../views/admin/composants/edit.php';
    }

    public function deleteComposant(int $id): void {
        $this->composantModel->delete($id);
        setFlash('success', 'Composant supprimé.');
        redirect('/admin/composants');
    }

    // ============================================================
    // CRUD COMMANDES
    // ============================================================

    public function commandes(): void {
        $commandes = $this->commandeModel->getAll();
        require_once __DIR__ . '/../views/admin/commandes/index.php';
    }

    public function viewCommande(int $id): void {
        $commande = $this->commandeModel->findById($id);
        if (!$commande) { redirect('/admin/commandes'); }
        $plats = $this->commandeModel->getPlats($id);
        $total = $this->commandeModel->getTotal($id);
        require_once __DIR__ . '/../views/admin/commandes/view.php';
    }

    public function updateCommandeEtat(int $id): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $etat = clean($_POST['etat'] ?? '');
            $paye = isset($_POST['paye']) ? 1 : 0;
            $this->commandeModel->updateEtat($id, $etat);
            $this->commandeModel->updatePaye($id, $paye);
            setFlash('success', 'Commande mise à jour.');
        }
        redirect('/admin/commandes');
    }

    public function deleteCommande(int $id): void {
        $this->commandeModel->delete($id);
        setFlash('success', 'Commande supprimée.');
        redirect('/admin/commandes');
    }

    // ============================================================
    // HELPER : Upload d'images
    // ============================================================

    private function handleUpload(string $field, string $folder): ?string {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $file     = $_FILES[$field];
        $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize  = 5 * 1024 * 1024; // 5MB

        // Vérifier le type MIME réel
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed)) {
            setFlash('warning', 'Format d\'image non autorisé (JPG, PNG, GIF, WEBP uniquement).');
            return null;
        }

        if ($file['size'] > $maxSize) {
            setFlash('warning', 'Image trop grande (max 5MB).');
            return null;
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('img_', true) . '.' . strtolower($ext);
        $destDir  = UPLOAD_DIR . $folder . '/';

        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destDir . $filename)) {
            return $filename;
        }
        return null;
    }
}