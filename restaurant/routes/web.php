<?php
/**
 * Routeur de l'application
 * Gère toutes les routes HTTP
 */

require_once __DIR__ . '/../config/app.php';

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Supprimer le préfixe du sous-dossier si besoin
$base = parse_url(APP_URL, PHP_URL_PATH) ?: '';
if ($base && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
$uri = '/' . trim($uri, '/');
if ($uri === '') $uri = '/';

// ============================================================
// ROUTES PUBLIQUES (Visiteurs)
// ============================================================

if ($uri === '/' || $uri === '/home') {
    $ctrl = new VisitorController();
    $ctrl->home();
    exit;
}

if ($uri === '/menu') {
    $ctrl = new VisitorController();
    $ctrl->menu();
    exit;
}

if (preg_match('#^/menu/categorie/(\d+)$#', $uri, $m)) {
    $ctrl = new VisitorController();
    $ctrl->categorieDetail((int)$m[1]);
    exit;
}

// ============================================================
// ROUTES AUTHENTIFICATION
// ============================================================

if ($uri === '/login') {
    $ctrl = new AuthController();
    if ($method === 'POST') {
        $ctrl->login();
    } else {
        $ctrl->showLogin();
    }
    exit;
}

if ($uri === '/logout') {
    $ctrl = new AuthController();
    $ctrl->logout();
    exit;
}

// ============================================================
// ROUTES SERVEUR
// ============================================================

if ($uri === '/serveur/dashboard') {
    $ctrl = new ServeurController();
    $ctrl->dashboard();
    exit;
}

if ($uri === '/serveur/nouvelle-commande') {
    $ctrl = new ServeurController();
    $ctrl->nouvelleCommande();
    exit;
}

if ($uri === '/serveur/ajouter-plat') {
    $ctrl = new ServeurController();
    $ctrl->ajouterPlat();
    exit;
}

if ($uri === '/serveur/commande/editer') {
    $ctrl = new ServeurController();
    $ctrl->editerCommande();
    exit;
}

if ($uri === '/serveur/commande/update') {
    $ctrl = new ServeurController();
    $ctrl->mettreAJour();
    exit;
}

if ($uri === '/serveur/commande/terminer') {
    $ctrl = new ServeurController();
    $ctrl->terminerCommande();
    exit;
}

if ($uri === '/serveur/commandes') {
    $ctrl = new ServeurController();
    $ctrl->mesCommandes();
    exit;
}

// ============================================================
// ROUTES ADMIN
// ============================================================

if ($uri === '/admin/dashboard') {
    $ctrl = new AdminController();
    $ctrl->dashboard();
    exit;
}

// Users
if ($uri === '/admin/users') {
    $ctrl = new AdminController();
    $ctrl->users();
    exit;
}
if ($uri === '/admin/users/create') {
    $ctrl = new AdminController();
    $ctrl->createUser();
    exit;
}
if (preg_match('#^/admin/users/(\d+)/edit$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->editUser((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/users/(\d+)/delete$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->deleteUser((int)$m[1]);
    exit;
}

// Categories
if ($uri === '/admin/categories') {
    $ctrl = new AdminController();
    $ctrl->categories();
    exit;
}
if ($uri === '/admin/categories/create') {
    $ctrl = new AdminController();
    $ctrl->createCategorie();
    exit;
}
if (preg_match('#^/admin/categories/(\d+)/edit$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->editCategorie((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/categories/(\d+)/delete$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->deleteCategorie((int)$m[1]);
    exit;
}

// Plats
if ($uri === '/admin/plats') {
    $ctrl = new AdminController();
    $ctrl->plats();
    exit;
}
if ($uri === '/admin/plats/create') {
    $ctrl = new AdminController();
    $ctrl->createPlat();
    exit;
}
if (preg_match('#^/admin/plats/(\d+)/edit$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->editPlat((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/plats/(\d+)/delete$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->deletePlat((int)$m[1]);
    exit;
}

// Composants
if ($uri === '/admin/composants') {
    $ctrl = new AdminController();
    $ctrl->composants();
    exit;
}
if ($uri === '/admin/composants/create') {
    $ctrl = new AdminController();
    $ctrl->createComposant();
    exit;
}
if (preg_match('#^/admin/composants/(\d+)/edit$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->editComposant((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/composants/(\d+)/delete$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->deleteComposant((int)$m[1]);
    exit;
}

// Commandes admin
if ($uri === '/admin/commandes') {
    $ctrl = new AdminController();
    $ctrl->commandes();
    exit;
}
if (preg_match('#^/admin/commandes/(\d+)$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->viewCommande((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/commandes/(\d+)/update$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->updateCommandeEtat((int)$m[1]);
    exit;
}
if (preg_match('#^/admin/commandes/(\d+)/delete$#', $uri, $m)) {
    $ctrl = new AdminController();
    $ctrl->deleteCommande((int)$m[1]);
    exit;
}

// ============================================================
// 404
// ============================================================
http_response_code(404);
require_once __DIR__ . '/../views/layouts/404.php';