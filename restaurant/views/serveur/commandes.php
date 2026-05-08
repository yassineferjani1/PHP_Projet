<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes commandes - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= APP_URL ?>/serveur/dashboard">
            <i class="fas fa-utensils text-danger me-2"></i><?= APP_NAME ?>
        </a>
        <div class="navbar-text text-white-50 me-auto ms-3">
            <small>Serveur : <strong class="text-white"><?= clean($_SESSION['user_name']) ?></strong></small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= APP_URL ?>/serveur/dashboard" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="<?= APP_URL ?>/serveur/commandes" class="btn btn-light btn-sm">Commandes</a>
            <a href="<?= APP_URL ?>/logout" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</nav>

<?php $flash = getFlash(); if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show py-2">
        <?= clean($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container py-4">
    <h4 class="fw-bold mb-4">
        <i class="fas fa-list me-2 text-danger"></i>Mes commandes
    </h4>

    <?php if (empty($commandes)): ?>
        <div class="alert alert-info">Aucune commande pour le moment.</div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Plats</th>
                            <th>Total</th>
                            <th>État</th>
                            <th>Payé</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td class="fw-bold"><?= $cmd['idCMD'] ?></td>
                            <td>
                                <small class="text-muted"><?= clean($cmd['plats_list'] ?? 'Aucun plat') ?></small>
                            </td>
                            <td class="fw-bold text-danger"><?= number_format($cmd['total'], 2) ?> Dhs</td>
                            <td>
                                <?php
                                $badges = [
                                    'en_cours'  => 'warning',
                                    'terminee'  => 'success',
                                    'servi'     => 'info',
                                    'emporte'   => 'primary',
                                ];
                                $etatLabels = [
                                    'en_cours'  => 'En cours',
                                    'terminee'  => 'Terminée',
                                    'servi'     => 'Servi',
                                    'emporte'   => 'Emporté',
                                ];
                                $b = $badges[$cmd['etat']] ?? 'secondary';
                                $l = $etatLabels[$cmd['etat']] ?? $cmd['etat'];
                                ?>
                                <span class="badge bg-<?= $b ?>"><?= $l ?></span>
                            </td>
                            <td>
                                <?php if ($cmd['paye']): ?>
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Oui</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non</span>
                                <?php endif; ?>
                            </td>
                            <td><small><?= date('d/m/Y H:i', strtotime($cmd['created_at'])) ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>