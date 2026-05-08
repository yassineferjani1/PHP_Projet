<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des commandes - <?= APP_NAME ?? 'Restaurant' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?? '/' ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR ADMIN -->
<nav class="navbar navbar-expand-lg bg-dark navbar-dark shadow">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= APP_URL ?? '/' ?>/admin/dashboard">
            <i class="fas fa-utensils text-danger me-2"></i><?= APP_NAME ?? 'Restaurant' ?> - Admin
        </a>
        <div class="navbar-text text-white-50 me-auto ms-3">
            <small><i class="fas fa-user-shield me-1"></i>Admin : <strong class="text-white"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong></small>
        </div>

        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/dashboard">Dashboard</a>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/utilisateurs">Utilisateurs</a>
            <a class="btn btn-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/commandes">Commandes</a>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/plats">Plats</a>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/categories">Catégories</a>
            <a class="btn btn-outline-light btn-sm" href="<?= APP_URL ?? '/' ?>/admin/rapports">Rapports</a>
            <a class="btn btn-outline-danger btn-sm" href="<?= APP_URL ?? '/' ?>/logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <i class="fas fa-shopping-cart me-2 text-danger"></i>Gestion des commandes
        </h4>
        
        <!-- Filter Form -->
        <form method="GET" action="<?= APP_URL ?? '/' ?>/admin/commandes" class="d-flex gap-2">
            <select name="etat" class="form-select form-select-sm w-auto">
                <option value="">Tous les états</option>
                <option value="en_cours" <?= isset($_GET['etat']) && $_GET['etat'] == 'en_cours' ? 'selected' : '' ?>>En cours</option>
                <option value="terminee" <?= isset($_GET['etat']) && $_GET['etat'] == 'terminee' ? 'selected' : '' ?>>Terminée</option>
                <option value="servi" <?= isset($_GET['etat']) && $_GET['etat'] == 'servi' ? 'selected' : '' ?>>Servi</option>
                <option value="emporte" <?= isset($_GET['etat']) && $_GET['etat'] == 'emporte' ? 'selected' : '' ?>>Emporté</option>
            </select>
            <select name="paye" class="form-select form-select-sm w-auto">
                <option value="">Tous</option>
                <option value="1" <?= isset($_GET['paye']) && $_GET['paye'] == '1' ? 'selected' : '' ?>>Payé</option>
                <option value="0" <?= isset($_GET['paye']) && $_GET['paye'] == '0' ? 'selected' : '' ?>>Non payé</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
            <a href="<?= APP_URL ?? '/' ?>/admin/commandes" class="btn btn-secondary btn-sm">Réinitialiser</a>
        </form>
    </div>

    <?php if (!isset($commandes) || empty($commandes)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>Aucune commande trouvée.
        </div>
    <?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Serveur</th>
                            <th>Plats</th>
                            <th>Total</th>
                            <th>État</th>
                            <th>Payé</th>
                            <th>Date</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($cmd['idCMD'] ?? $cmd['id'] ?? 'N/A') ?></td>
                            <td>
                                <i class="fas fa-user me-1 text-muted"></i>
                                <?= htmlspecialchars($cmd['serveur_name'] ?? $cmd['nom_serveur'] ?? 'Inconnu') ?>
                            </td>
                            <td>
                                <small class="text-muted"><?= htmlspecialchars($cmd['plats_list'] ?? 'Aucun plat') ?></small>
                            </td>
                            <td class="fw-bold text-danger"><?= number_format($cmd['total'] ?? 0, 2) ?> Dhs</td>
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
                                $b = $badges[$cmd['etat'] ?? 'en_cours'] ?? 'secondary';
                                $l = $etatLabels[$cmd['etat'] ?? 'en_cours'] ?? $cmd['etat'] ?? 'Inconnu';
                                ?>
                                <span class="badge bg-<?= $b ?>"><?= $l ?></span>
                            </td>
                            <td>
                                <?php if (($cmd['paye'] ?? 0) == 1): ?>
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i>Oui</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small><?= date('d/m/Y H:i', strtotime($cmd['created_at'] ?? $cmd['date_commande'] ?? 'now')) ?></small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= APP_URL ?? '/' ?>/admin/commande/voir/<?= $cmd['idCMD'] ?? $cmd['id'] ?? 0 ?>" 
                                       class="btn btn-outline-primary" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= APP_URL ?? '/' ?>/admin/commande/editer/<?= $cmd['idCMD'] ?? $cmd['id'] ?? 0 ?>" 
                                       class="btn btn-outline-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" 
                                            onclick="togglePaye(<?= $cmd['idCMD'] ?? $cmd['id'] ?? 0 ?>, <?= ($cmd['paye'] ?? 0) == 1 ? '0' : '1' ?>)" 
                                            class="btn btn-outline-success" 
                                            title="<?= ($cmd['paye'] ?? 0) == 1 ? 'Marquer non payé' : 'Marquer payé' ?>">
                                        <i class="fas fa-money-bill"></i>
                                    </button>
                                    <button type="button" 
                                            onclick="updateStatus(<?= $cmd['idCMD'] ?? $cmd['id'] ?? 0 ?>)" 
                                            class="btn btn-outline-info" 
                                            title="Changer statut">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <button type="button" 
                                            onclick="deleteCommande(<?= $cmd['idCMD'] ?? $cmd['id'] ?? 0 ?>)" 
                                            class="btn btn-outline-danger" 
                                            title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <?php if (isset($totalPages) && $totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= ($currentPage ?? 1) == $i ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['etat']) ? '&etat=' . $_GET['etat'] : '' ?><?= isset($_GET['paye']) ? '&paye=' . $_GET['paye'] : '' ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<!-- Change Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Changer le statut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <select id="newStatus" class="form-select">
                    <option value="en_cours">En cours</option>
                    <option value="terminee">Terminée</option>
                    <option value="servi">Servi</option>
                    <option value="emporte">Emporté</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" onclick="confirmStatusChange()">Confirmer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentCommandeId = null;
let statusModal;

function togglePaye(id, paye) {
    if (confirm('Confirmer le changement de statut de paiement ?')) {
        window.location.href = '<?= APP_URL ?? '/' ?>/admin/commande/paye/' + id + '/' + paye;
    }
}

function updateStatus(id) {
    currentCommandeId = id;
    statusModal = new bootstrap.Modal(document.getElementById('statusModal'));
    statusModal.show();
}

function confirmStatusChange() {
    const newStatus = document.getElementById('newStatus').value;
    if (currentCommandeId) {
        window.location.href = '<?= APP_URL ?? '/' ?>/admin/commande/statut/' + currentCommandeId + '/' + newStatus;
    }
}

function deleteCommande(id) {
    if (confirm('Supprimer définitivement cette commande ? Cette action est irréversible.')) {
        window.location.href = '<?= APP_URL ?? '/' ?>/admin/commande/supprimer/' + id;
    }
}
</script>
</body>
</html>