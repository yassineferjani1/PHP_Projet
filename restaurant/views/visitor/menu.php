<?php $pageTitle = 'Menu'; require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif;">Notre Menu</h1>
        <p class="text-muted lead">Découvrez nos délicieuses catégories de plats</p>
        <div class="divider-red mx-auto"></div>
    </div>

    <!-- Catégories Grid -->
    <?php if (empty($categories)): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>Aucune catégorie disponible pour le moment.
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($categories as $cat): ?>
        <div class="col-sm-6 col-lg-4 col-xl-3">
            <div class="card category-card border-0 shadow-sm h-100 overflow-hidden">
                <!-- Photo -->
                <div class="category-img-wrapper">
                    <img src="<?= getImageUrl($cat['photo'], 'categories') ?>"
                         alt="<?= clean($cat['titre']) ?>"
                         class="card-img-top category-img">
                    <div class="category-img-overlay">
                        <i class="fas fa-eye fa-2x text-white"></i>
                    </div>
                </div>
                <!-- Body -->
                <div class="card-body text-center p-3">
                    <h5 class="card-title fw-bold mb-2"><?= clean($cat['titre']) ?></h5>
                    <a href="<?= APP_URL ?>/menu/categorie/<?= $cat['idC'] ?>"
                       class="btn btn-danger btn-sm px-3">
                        <i class="fas fa-utensils me-1"></i>
                        Découvrir les <?= (int)$cat['nb_plats'] ?> plats
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>