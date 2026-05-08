<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Éditer commande - <?= APP_NAME ?? 'Restaurant' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?? '/' ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="<?= APP_URL ?? '/' ?>/serveur/dashboard">
            <i class="fas fa-utensils text-danger me-2"></i><?= APP_NAME ?? 'Restaurant' ?>
        </a>
        <div class="navbar-text text-white-50 me-auto ms-3">
            <small>Serveur : <strong class="text-white"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Serveur') ?></strong></small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="<?= APP_URL ?? '/' ?>/serveur/commandes" class="btn btn-outline-light btn-sm">Commandes</a>
            <span class="text-white-50 align-self-center">Commande créée</span>
            <a href="<?= APP_URL ?? '/' ?>/serveur/commande/editer" class="btn btn-warning btn-sm">Éditer</a>
            <a href="<?= APP_URL ?? '/' ?>/serveur/commande/terminer"
               class="btn btn-success btn-sm"
               onclick="return confirm('Terminer cette commande ?')">
                Terminer (<?= isset($plats) ? count($plats) : 0 ?>)
            </a>
            <a href="<?= APP_URL ?? '/' ?>/logout" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i></a>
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
<div class="container mt-3">
    <div class="alert alert-<?= $flash['type'] ?? 'info' ?> alert-dismissible fade show py-2">
        <?= htmlspecialchars($flash['message'] ?? '') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<div class="container py-4" style="max-width:800px">
    <h4 class="fw-bold mb-4">
        <i class="fas fa-edit me-2 text-danger"></i>
        Éditer commande #<?= htmlspecialchars($commande['idCMD'] ?? $commande['id'] ?? 'N/A') ?>
    </h4>

    <?php if (!isset($commande) || empty($commande)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Commande non trouvée.
            <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard" class="btn btn-danger btn-sm ms-2">Retour au dashboard</a>
        </div>
    <?php elseif (!isset($plats) || empty($plats)): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Aucun plat dans cette commande.
            <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard" class="btn btn-danger btn-sm ms-2">Ajouter des plats</a>
        </div>
    <?php else: ?>

    <form method="POST" action="<?= APP_URL ?? '/' ?>/serveur/commande/update" id="commandeForm">
        <input type="hidden" name="commande_id" value="<?= $commande['idCMD'] ?? $commande['id'] ?? 0 ?>">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                            <th>Plat</th>
                            <th width="120">Quantité</th>
                            <th width="120" class="text-end">Sous-total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($plats as $plat): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="plat_ids[]"
                                       value="<?= $plat['idP'] ?? $plat['id'] ?? 0 ?>"
                                       class="form-check-input plat-check">
                            </td>
                            <td class="fw-medium"><?= htmlspecialchars($plat['intitule'] ?? $plat['nom'] ?? 'Plat') ?></td>
                            <td>
                                <input type="number"
                                       name="nombres[<?= $plat['idP'] ?? $plat['id'] ?? 0 ?>]"
                                       value="<?= (int)($plat['nombre'] ?? $plat['quantite'] ?? 1) ?>"
                                       min="1" max="99"
                                       class="form-control form-control-sm text-center qty-input"
                                       data-price="<?= $plat['prix'] ?? 0 ?>"
                                       data-id="<?= $plat['idP'] ?? $plat['id'] ?? 0 ?>">
                            </td>
                            <td class="text-end fw-bold text-danger" id="st-<?= $plat['idP'] ?? $plat['id'] ?? 0 ?>">
                                <?= number_format($plat['sous_total'] ?? ($plat['prix'] * ($plat['nombre'] ?? 1)), 2) ?> Dhs
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-5">Total :</td>
                            <td class="text-end fw-bold fs-5 text-danger" id="totalDisplay">
                                <?= number_format($total ?? 0, 2) ?> Dhs
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Actions -->
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" name="action" value="supprimer"
                    class="btn btn-outline-danger"
                    onclick="return confirmDelete()">
                <i class="fas fa-trash me-2"></i>Supprimer
            </button>
            <button type="submit" name="action" value="update" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Mettre à jour
            </button>
            <a href="<?= APP_URL ?? '/' ?>/serveur/dashboard" class="btn btn-outline-secondary">
                <i class="fas fa-plus me-2"></i>Ajouter un autre plat
            </a>
        </div>
    </form>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Select all checkboxes
const selectAll = document.getElementById('selectAll');
if (selectAll) {
    selectAll.addEventListener('change', function() {
        document.querySelectorAll('.plat-check').forEach(cb => cb.checked = this.checked);
    });
}

// Mise à jour totaux dynamiques
let total = <?= $total ?? 0 ?>;

document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('input', function() {
        const id = this.dataset.id;
        const price = parseFloat(this.dataset.price) || 0;
        const qty = parseInt(this.value) || 1;
        const st = price * qty;
        const stElement = document.getElementById('st-' + id);
        if (stElement) {
            stElement.textContent = st.toFixed(2) + ' Dhs';
        }

        // Recalculer total
        let newTotal = 0;
        document.querySelectorAll('.qty-input').forEach(i => {
            newTotal += (parseFloat(i.dataset.price) || 0) * (parseInt(i.value) || 1);
        });
        const totalDisplay = document.getElementById('totalDisplay');
        if (totalDisplay) {
            totalDisplay.textContent = newTotal.toFixed(2) + ' Dhs';
        }
    });
});

function confirmDelete() {
    const checked = document.querySelectorAll('.plat-check:checked');
    if (checked.length === 0) {
        alert('Sélectionnez au moins un plat à supprimer.');
        return false;
    }
    return confirm('Supprimer les plats sélectionnés ?');
}
</script>
</body>
</html>