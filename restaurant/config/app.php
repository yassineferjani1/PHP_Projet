<?php
/**
 * Configuration générale de l'application
 */

// Démarrer la session de manière sécurisée
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0); // Mettre à 1 en HTTPS
    session_start();
}

// Charger la config DB
require_once __DIR__ . '/database.php';

// Charger l'autoloader des modèles
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/../models/' . $class . '.php',
        __DIR__ . '/../controllers/' . $class . '.php',
        __DIR__ . '/../middleware/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// ============================================================
// FONCTIONS HELPERS GLOBALES
// ============================================================

/**
 * Nettoyer les entrées utilisateur (protection XSS)
 */
function clean(string $data): string {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirection
 */
function redirect(string $url): void {
    header("Location: " . APP_URL . $url);
    exit();
}

/**
 * Vérifier si l'utilisateur est connecté
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Vérifier le rôle
 */
function hasRole(string $role): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Obtenir l'URL d'une image ou l'image par défaut
 */
function getImageUrl(?string $photo, string $folder = ''): string {
    if ($photo && file_exists(UPLOAD_DIR . $folder . '/' . $photo)) {
        return UPLOAD_URL . $folder . '/' . $photo;
    }
    return DEFAULT_IMG;
}

/**
 * Afficher les étoiles selon le nombre de commandes
 */
function getStars(int $nbCommandes): string {
    if ($nbCommandes > 100) $stars = 5;
    elseif ($nbCommandes >= 50) $stars = 4;
    elseif ($nbCommandes >= 20) $stars = 3;
    elseif ($nbCommandes > 4) $stars = 2;
    else $stars = 1;

    $html = '<span class="stars-rating">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $stars) {
            $html .= '<i class="fas fa-star text-warning"></i>';
        } else {
            $html .= '<i class="far fa-star text-muted"></i>';
        }
    }
    $html .= ' <small class="text-muted">(' . $nbCommandes . ')</small></span>';
    return $html;
}

/**
 * Token CSRF
 */
function generateCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash messages
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}