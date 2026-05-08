<?php $pageTitle = 'Accueil'; require_once __DIR__ . '/../layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay">
        <div class="container h-100 d-flex align-items-center">
            <div class="text-white">
                <h1 class="display-4 fw-bold hero-title"><?= APP_NAME ?></h1>
                <p class="lead mb-4">Une expérience culinaire authentique et raffinée</p>
                <a href="<?= APP_URL ?>/menu" class="btn btn-danger btn-lg me-3">
                    <i class="fas fa-utensils me-2"></i>Voir notre menu
                </a>
                <a href="#about" class="btn btn-outline-light btn-lg">En savoir plus</a>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5 bg-light" id="about">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="text-danger mb-3"><i class="fas fa-leaf fa-3x"></i></div>
                    <h5 class="fw-bold">Produits frais</h5>
                    <p class="text-muted">Nous sélectionnons chaque jour les meilleurs ingrédients locaux pour vous offrir des plats savoureux.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="text-danger mb-3"><i class="fas fa-chef-hat fa-3x"></i></div>
                    <h5 class="fw-bold">Cuisine authentique</h5>
                    <p class="text-muted">Nos chefs expérimentés préparent chaque plat avec passion et authenticité.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="text-danger mb-3"><i class="fas fa-heart fa-3x"></i></div>
                    <h5 class="fw-bold">Service attentionné</h5>
                    <p class="text-muted">Notre équipe vous accueille avec chaleur et professionnalisme pour une expérience mémorable.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-danger text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Découvrez notre carte</h2>
        <p class="lead mb-4">Entrées, pizzas, tajines, desserts... Une cuisine pour tous les goûts.</p>
        <a href="<?= APP_URL ?>/menu" class="btn btn-light btn-lg fw-bold text-danger">
            <i class="fas fa-utensils me-2"></i>Voir le menu complet
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>