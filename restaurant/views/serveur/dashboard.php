<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Serveur - <?= APP_NAME ?? 'Restaurant' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?? '/' ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR SERVEUR -->
<nav class="navbar navbar-expand-lg bg-dark navbar-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= APP_URL ?? '/' ?>/serveur/dashboard">
            <i class="fas fa-utensils text-danger me-2"></i><?= APP_NAME ?? 'Restaurant' ?>
        </a>
        <div class="navbar-text text-white-50 me-auto ms-3">
            <small><i class="fas fa-user me-1"></i>Serveur : <strong class="text-white"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Serveur') ?></strong></small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/serveur/dashboard">Dashboard</a>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/serveur/commandes">Commandes</a>

            <?php if (isset($commande) && $commande): ?>
                <!-- Commande en cours -->
                <span class="text-white-50 me-1">Commande créée</span>
                <a href="<?= APP_URL ?? '/' ?>/serveur/commande/editer" class="btn btn-warning btn-sm fw-bold">
                    <i class="fas fa-edit me-1"></i>Éditer
                </a>
                <a href="<?= APP_URL ?? '/' ?>/serveur/commande/terminer"
                   class="btn btn-success btn-sm fw-bold"
                   onclick="return confirm('Confirmer la fin de cette commande ?')">
                    <i class="fas fa-check me-1"></i>Terminer (<?= $nbPlats ?? 0 ?>)
                </a>
            <?php else: ?>
                <!-- Pas de commande -->
                <a href="<?= APP_URL ?? '/' ?>/serveur/nouvelle-commande" class="btn btn-danger btn-sm fw-bold">
                    <i class="fas fa-plus me-1"></i>Nouvelle commande
                </a>
            <?php endif; ?>

            <a class="btn btn-outline-danger btn-sm" href="<?= APP_URL ?? '/' ?>/logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<!-- Flash -->
<?php 
$flash = [];
if (function_exists('getFlash')) {
    $flash = getFlash(); 
}
if (isset($flash) && !empty($flash)): ?>
<div class="container-fluid px-4 mt-3">
    <div class="alert alert-<?= $flash['type'] ?? 'info' ?> alert-dismissible fade show py-2">
        <?= htmlspecialchars($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container-fluid px-4 py-4">

    <!-- Catégories (onglets) -->
    <div class="row mb-4">
        <div class="col">
            <h5 class="fw-bold mb-3"><i class="fas fa-th-large me-2 text-danger"></i>Catégories</h5>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php if (isset($categories) && !empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                    <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard?categorie=<?= $cat['idC'] ?? $cat['id'] ?? 0 ?>"
                       class="btn <?= (isset($selectedCatId) && $selectedCatId == ($cat['idC'] ?? $cat['id'] ?? 0)) ? 'btn-danger' : 'btn-outline-secondary' ?> btn-sm">
                        <?= htmlspecialchars($cat['titre'] ?? $cat['nom'] ?? 'Catégorie') ?>
                        <span class="badge bg-white text-dark ms-1"><?= (int)($cat['nb_plats'] ?? 0) ?></span>
                    </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-warning">Aucune catégorie disponible</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Plats de la catégorie sélectionnée -->
    <?php if (isset($selectedCatId) && $selectedCatId && isset($plats) && !empty($plats)): ?>
    <div class="row g-3">
        <?php foreach ($plats as $plat): ?>
        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
            <div class="card border-0 shadow-sm h-100 plat-card-serveur <?= (isset($commande) && $commande && isset($platsInCommande) && in_array($plat['idP'] ?? $plat['id'] ?? 0, $platsInCommande)) ? 'border-success border-2' : '' ?>">
                <img src="<?= function_exists('getImageUrl') ? getImageUrl($plat['photo'] ?? '', 'plats') : ($plat['photo'] ?? '/assets/images/placeholder.jpg') ?>"
                     alt="<?= htmlspecialchars($plat['intitule'] ?? $plat['nom'] ?? 'Plat') ?>"
                     class="card-img-top" style="height:120px; object-fit:cover">
                <div class="card-body p-2 text-center">
                    <p class="card-title fw-bold small mb-1"><?= htmlspecialchars($plat['intitule'] ?? $plat['nom'] ?? 'Sans nom') ?></p>
                    <p class="text-danger fw-bold small mb-2"><?= number_format($plat['prix'] ?? 0, 2) ?> Dhs</p>

                    <?php if (isset($commande) && $commande && isset($platsInCommande) && in_array($plat['idP'] ?? $plat['id'] ?? 0, $platsInCommande)): ?>
                        <!-- Déjà dans la commande -->
                        <span class="badge bg-success w-100">
                            <i class="fas fa-check me-1"></i>Ajouté
                        </span>
                    <?php elseif (isset($commande) && $commande): ?>
                        <!-- Formulaire ajout -->
                        <form method="POST" action="<?= APP_URL ?? '/' ?>/serveur/ajouter-plat" class="d-flex gap-1 justify-content-center">
                            <input type="hidden" name="plat_id" value="<?= $plat['idP'] ?? $plat['id'] ?? 0 ?>">
                            <input type="hidden" name="cat_id" value="<?= $selectedCatId ?>">
                            <input type="number" name="nombre" value="1" min="1" max="99"
                                   class="form-control form-control-sm text-center" style="width:50px">
                            <button type="submit" class="btn btn-danger btn-sm px-2" title="Ajouter">
                                <i class="fas fa-plus"></i>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="text-muted small">Créez une commande</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php elseif (isset($selectedCatId) && $selectedCatId): ?>
        <div class="alert alert-info">Aucun plat dans cette catégorie.</div>
    <?php elseif (isset($categories) && !empty($categories)): ?>
        <!-- Toutes les catégories en grille -->
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard?categorie=<?= $cat['idC'] ?? $cat['id'] ?? 0 ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm text-center p-3 category-card-sm">
                        <img src="<?= function_exists('getImageUrl') ? getImageUrl($cat['photo'] ?? '', 'categories') : ($cat['photo'] ?? '/assets/images/placeholder.jpg') ?>"
                             class="rounded-circle mx-auto mb-2"
                             style="width:70px;height:70px;object-fit:cover"
                             alt="<?= htmlspecialchars($cat['titre'] ?? $cat['nom'] ?? 'Catégorie') ?>">
                        <p class="fw-bold small mb-0 text-dark"><?= htmlspecialchars($cat['titre'] ?? $cat['nom'] ?? 'Catégorie') ?></p>
                        <small class="text-muted"><?= (int)($cat['nb_plats'] ?? 0) ?> plats</small>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">Veuillez créer des catégories et des plats dans l'administration.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>