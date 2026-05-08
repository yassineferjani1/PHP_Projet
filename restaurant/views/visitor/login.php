<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; }
        .login-card { backdrop-filter: blur(10px); background: rgba(255,255,255,0.95); }
        .login-brand { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <!-- Brand -->
            <div class="text-center mb-4">
                <div class="bg-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:70px;height:70px">
                    <i class="fas fa-utensils fa-2x text-white"></i>
                </div>
                <h2 class="text-white login-brand fw-bold"><?= APP_NAME ?></h2>
                <p class="text-white-50">Espace de gestion</p>
            </div>

            <!-- Card -->
            <div class="card login-card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="card-title text-center mb-4 fw-bold">Connexion</h4>

                    <!-- Flash -->
                    <?php $flash = getFlash(); if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show py-2" role="alert">
                        <small><?= clean($flash['message']) ?></small>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= APP_URL ?>/login">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrf() ?>">

                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control"
                                       placeholder="votre@email.com"
                                       value="<?= clean($_POST['email'] ?? '') ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePass()">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 fw-medium py-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </button>
                    </form>

                    <hr class="my-3">
                    <div class="text-center">
                        <small class="text-muted">
                            <strong>Comptes de test :</strong><br>
                            Admin: admin@restaurant.com<br>
                            Serveur: hicham@restaurant.com<br>
                            Mot de passe: <code>password</code>
                        </small>
                    </div>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="<?= APP_URL ?>/" class="text-white-50 text-decoration-none">
                    <i class="fas fa-arrow-left me-1"></i>Retour au site
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const p = document.getElementById('password');
    const i = document.getElementById('eyeIcon');
    p.type = p.type === 'password' ? 'text' : 'password';
    i.classList.toggle('fa-eye'); i.classList.toggle('fa-eye-slash');
}
</script>
</body>
</html>