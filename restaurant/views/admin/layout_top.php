<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin' ?> - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            position: fixed; top: 0; left: 0; z-index: 1000;
            transition: transform 0.3s;
        }
        .sidebar .brand { padding: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 0.6rem 1.5rem; border-radius: 0; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(220,53,69,0.2); border-left: 3px solid #dc3545; }
        .sidebar .nav-section { padding: 0.75rem 1.5rem 0.25rem; font-size:0.7rem; text-transform:uppercase; color: rgba(255,255,255,0.3); letter-spacing:1px; }
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; }
        .topbar { background:#fff; border-bottom:1px solid #e5e7eb; padding:0.75rem 1.5rem; position:sticky; top:0; z-index:100; }
        .stat-card { border-radius:12px; border:none; transition:transform 0.2s; }
        .stat-card:hover { transform:translateY(-3px); }
        @media(max-width:768px) { .sidebar { transform: translateX(-100%); } .sidebar.show { transform:translateX(0); } .main-content { margin-left:0; } }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <div class="brand">
        <a href="<?= APP_URL ?>/admin/dashboard" class="text-decoration-none">
            <h5 class="text-white fw-bold mb-0"><i class="fas fa-utensils text-danger me-2"></i><?= APP_NAME ?></h5>
            <small class="text-white-50">Administration</small>
        </a>
    </div>

    <nav class="mt-2">
        <div class="nav-section">Principal</div>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/dashboard">
            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
        </a>

        <div class="nav-section">Gestion</div>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/users') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/users">
            <i class="fas fa-users me-2"></i>Utilisateurs
        </a>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/categories">
            <i class="fas fa-th-large me-2"></i>Catégories
        </a>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/plats') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/plats">
            <i class="fas fa-hamburger me-2"></i>Plats
        </a>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/composants') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/composants">
            <i class="fas fa-list-ul me-2"></i>Composants
        </a>
        <a class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/admin/commandes') !== false) ? 'active' : '' ?>"
           href="<?= APP_URL ?>/admin/commandes">
            <i class="fas fa-receipt me-2"></i>Commandes
        </a>

        <div class="nav-section mt-3">Compte</div>
        <div class="px-3 py-2">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center" style="width:36px;height:36px">
                    <i class="fas fa-user text-white small"></i>
                </div>
                <div>
                    <div class="text-white small fw-medium"><?= clean($_SESSION['user_name']) ?></div>
                    <div class="text-white-50" style="font-size:0.7rem">Administrateur</div>
                </div>
            </div>
        </div>
        <a class="nav-link text-danger" href="<?= APP_URL ?>/logout">
            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
        </a>
    </nav>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="fas fa-bars"></i>
            </button>
            <h6 class="mb-0 fw-bold"><?= $pageTitle ?? 'Dashboard' ?></h6>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= APP_URL ?>/" class="btn btn-sm btn-outline-secondary" target="_blank">
                <i class="fas fa-external-link-alt me-1"></i>Voir le site
            </a>
        </div>
    </div>

    <div class="p-4">

    <!-- Flash -->
    <?php $flash = getFlash(); if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show py-2 mb-4">
        <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?> me-2"></i>
        <?= clean($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>