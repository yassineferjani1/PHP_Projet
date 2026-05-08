<?php 
// Check if $categorie exists, if not, set default or redirect
if (!isset($categorie) || empty($categorie)) {
    // Redirect to menu page if category not found
    header('Location: ' . (APP_URL ?? '/') . '/menu');
    exit;
}

$pageTitle = $categorie['titre'] ?? 'Détail Catégorie'; 
require_once __DIR__ . '/../layouts/header.php'; 
?>

<!-- Bannière catégorie -->
<div class="categorie-banner position-relative">
    <?php if (!empty($categorie['photo'])): ?>
        <img src="<?= getImageUrl($categorie['photo'] ?? '', 'categories') ?>"
             alt="<?= htmlspecialchars($categorie['titre'] ?? 'Catégorie') ?>"
             class="w-100" style="max-height:350px; object-fit:cover; filter:brightness(0.6)">
    <?php else: ?>
        <div class="w-100 bg-secondary d-flex align-items-center justify-content-center" style="max-height:350px; height:350px;">
            <i class="fas fa-image fa-4x text-white-50"></i>
        </div>
    <?php endif; ?>
    <div class="position-absolute top-50 start-50 translate-middle text-white text-center">
        <h1 class="display-4 fw-bold"><?= htmlspecialchars($categorie['titre'] ?? 'Catégorie') ?></h1>
        <span class="badge bg-danger fs-6 px-3 py-2">
            <i class="fas fa-utensils me-1"></i>
            <?= (int)($categorie['nb_plats'] ?? 0) ?> plats disponibles
        </span>
    </div>
</div>

<div class="container py-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?? '/' ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= APP_URL ?? '/' ?>/menu">Menu</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($categorie['titre'] ?? 'Catégorie') ?></li>
        </ol>
    </nav>

    <!-- Liste des plats -->
    <?php if (!isset($plats) || empty($plats)): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Aucun plat dans cette catégorie.
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($plats as $plat): ?>
            <div class="col-12">
                <div class="card plat-card border-0 shadow-sm">
                    <div class="row g-0">
                        <!-- Image -->
                        <div class="col-md-3">
                            <?php if (!empty($plat['photo'])): ?>
                                <img src="<?= getImageUrl($plat['photo'] ?? '', 'plats') ?>"
                                     alt="<?= htmlspecialchars($plat['intitule'] ?? 'Plat') ?>"
                                     class="img-fluid rounded-start h-100"
                                     style="object-fit:cover; max-height:200px; width:100%">
                            <?php else: ?>
                                <div class="bg-light d-flex align-items-center justify-content-center rounded-start" style="max-height:200px; height:200px;">
                                    <i class="fas fa-utensils fa-3x text-secondary"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <!-- Contenu -->
                        <div class="col-md-9">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h4 class="card-title fw-bold mb-0"><?= htmlspecialchars($plat['intitule'] ?? 'Sans nom') ?></h4>
                                    <!-- Étoiles selon nombre de commandes -->
                                    <?= getStars((int)($plat['nb_commandes'] ?? 0)) ?>
                                </div>

                                <p class="fs-5 fw-bold text-danger mb-2"><?= number_format($plat['prix'] ?? 0, 2) ?> Dhs</p>

                                <?php if (!empty($plat['description'])): ?>
                                <p class="card-text text-muted mb-2">
                                    <strong>Description :</strong> <?= htmlspecialchars($plat['description']) ?>
                                </p>
                                <?php endif; ?>

                                <?php if (!empty($plat['composants_list'])): ?>
                                <p class="card-text mb-0">
                                    <strong><i class="fas fa-list-ul me-1 text-muted"></i>Compositions :</strong>
                                    <span class="text-muted"><?= htmlspecialchars($plat['composants_list']) ?></span>
                                </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="<?= APP_URL ?? '/' ?>/menu" class="btn btn-outline-danger">
            <i class="fas fa-arrow-left me-2"></i>Retour au menu
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>