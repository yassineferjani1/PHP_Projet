<?php
/**
 * Contrôleur d'authentification
 */
class AuthController {
    private UserModel $userModel;
    private ServeurModel $serveurModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->serveurModel = new ServeurModel();
    }

    /**
     * Afficher le formulaire de connexion
     */
    public function showLogin(): void {
        AuthMiddleware::redirectIfAuth();
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Traiter la connexion
     */
    public function login(): void {
        AuthMiddleware::redirectIfAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/login');
        }

        $email    = clean($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($email) || empty($password)) {
            setFlash('danger', 'Veuillez remplir tous les champs.');
            redirect('/login');
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('danger', 'Email ou mot de passe incorrect.');
            redirect('/login');
        }

        // Créer la session
        $_SESSION['user_id']   = $user['idU'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email']= $user['email'];

        // Si serveur, stocker idS
        if ($user['role'] === 'serveur') {
            $serveur = $this->serveurModel->findByUserId($user['idU']);
            if ($serveur) {
                $_SESSION['serveur_id'] = $serveur['idS'];
            }
        }

        // Régénérer l'ID de session pour prévenir la fixation
        session_regenerate_id(true);

        setFlash('success', 'Bienvenue, ' . $user['name'] . ' !');

        if ($user['role'] === 'admin') {
            redirect('/admin/dashboard');
        } else {
            redirect('/serveur/dashboard');
        }
    }

    /**
     * Déconnexion
     */
    public function logout(): void {
        // Supprimer toutes les variables de session
        $_SESSION = [];

        // Supprimer le cookie de session
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy();
        redirect('/login');
    }
}