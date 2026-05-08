<?php 
$pageTitle = 'Dashboard'; 
require_once __DIR__ . '/layout_top.php'; 

// Initialize stats with default values if not set
if (!isset($stats) || empty($stats)) {
    $stats = [
        'nb_users' => 0,
        'nb_commandes' => 0,
        'nb_plats' => 0,
        'nb_categories' => 0,
        'ca_total' => 0,
        'plat_top' => null,
        'serveur_top' => null,
        'stats_month' => []
    ];
}
?>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:linear-gradient(135deg,#667eea,#764ba2)">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="fs-1 opacity-75"><i class="fas fa-users"></i></div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int)($stats['nb_users'] ?? 0) ?></div>
                    <div class="opacity-75 small">Utilisateurs</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:linear-gradient(135deg,#f093fb,#f5576c)">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="fs-1 opacity-75"><i class="fas fa-receipt"></i></div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int)($stats['nb_commandes'] ?? 0) ?></div>
                    <div class="opacity-75 small">Commandes</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="fs-1 opacity-75"><i class="fas fa-hamburger"></i></div>
                <div>
                    <div class="fs-2 fw-bold"><?= (int)($stats['nb_plats'] ?? 0) ?></div>
                    <div class="opacity-75 small">Plats</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card shadow-sm text-white" style="background:linear-gradient(135deg,#43e97b,#38f9d7)">
            <div class="card-body d-flex align-items-center gap-3 p-3">
                <div class="fs-1 opacity-75"><i class="fas fa-money-bill"></i></div>
                <div>
                    <div class="fs-2 fw-bold"><?= number_format($stats['ca_total'] ?? 0, 0) ?></div>
                    <div class="opacity-75 small">CA Total (Dhs)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Graphique CA mensuel -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-chart-line me-2 text-danger"></i>Chiffre d'affaires mensuel</h6>
            </div>
            <div class="card-body">
                <canvas id="caChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Infos rapides -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-trophy me-2 text-warning"></i>Tops</h6>
            </div>
            <div class="card-body">
                <?php if (isset($stats['plat_top']) && !empty($stats['plat_top'])): ?>
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-3">
                    <div class="text-danger fs-4"><i class="fas fa-star"></i></div>
                    <div>
                        <div class="fw-bold small">Plat le plus commandé</div>
                        <div class="text-muted small"><?= htmlspecialchars($stats['plat_top']['intitule'] ?? $stats['plat_top']['nom'] ?? 'N/A') ?></div>
                        <div class="badge bg-danger"><?= (int)($stats['plat_top']['total'] ?? $stats['plat_top']['nb_commandes'] ?? 0) ?> commandes</div>
                    </div>
                </div>
                <?php else: ?>
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-3">
                    <div class="text-danger fs-4"><i class="fas fa-star"></i></div>
                    <div>
                        <div class="fw-bold small">Plat le plus commandé</div>
                        <div class="text-muted small">Aucune donnée</div>
                        <div class="badge bg-danger">0 commandes</div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (isset($stats['serveur_top']) && !empty($stats['serveur_top'])): ?>
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-3">
                    <div class="text-primary fs-4"><i class="fas fa-user-check"></i></div>
                    <div>
                        <div class="fw-bold small">Serveur le plus actif</div>
                        <div class="text-muted small"><?= htmlspecialchars($stats['serveur_top']['name'] ?? $stats['serveur_top']['nom'] ?? 'N/A') ?></div>
                        <div class="badge bg-primary"><?= (int)($stats['serveur_top']['nb_commandes'] ?? 0) ?> commandes</div>
                    </div>
                </div>
                <?php else: ?>
                <div class="d-flex align-items-center gap-3 mb-3 p-3 bg-light rounded-3">
                    <div class="text-primary fs-4"><i class="fas fa-user-check"></i></div>
                    <div>
                        <div class="fw-bold small">Serveur le plus actif</div>
                        <div class="text-muted small">Aucune donnée</div>
                        <div class="badge bg-primary">0 commandes</div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3">
                    <div class="text-success fs-4"><i class="fas fa-th-large"></i></div>
                    <div>
                        <div class="fw-bold small">Catégories</div>
                        <div class="badge bg-success"><?= (int)($stats['nb_categories'] ?? 0) ?> catégories</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Accès rapides</h6>
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="<?= APP_URL ?? '/' ?>/admin/users/create" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user-plus me-1"></i>Nouvel utilisateur
                </a>
                <a href="<?= APP_URL ?? '/' ?>/admin/categories/create" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-plus me-1"></i>Nouvelle catégorie
                </a>
                <a href="<?= APP_URL ?? '/' ?>/admin/plats/create" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-plus me-1"></i>Nouveau plat
                </a>
                <a href="<?= APP_URL ?? '/' ?>/admin/composants" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-list me-1"></i>Gérer composants
                </a>
                <a href="<?= APP_URL ?? '/' ?>/admin/commandes" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-receipt me-1"></i>Voir commandes
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// Préparer données pour le graphique
$months = [];
$caData = [];
$nbData = [];

if (isset($stats['stats_month']) && !empty($stats['stats_month'])) {
    $reversed = array_reverse($stats['stats_month']);
    foreach ($reversed as $row) {
        $months[] = $row['mois'] ?? $row['month'] ?? 'N/A';
        $caData[]  = round((float)($row['ca'] ?? $row['total'] ?? 0), 2);
        $nbData[]  = (int)($row['nb'] ?? $row['count'] ?? 0);
    }
}

$extraScripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const canvas = document.getElementById("caChart");
    if (canvas) {
        const ctx = canvas.getContext("2d");
        new Chart(ctx, {
            type: "bar",
            data: {
                labels: ' . json_encode($months) . ',
                datasets: [{
                    label: "CA (Dhs)",
                    data: ' . json_encode($caData) . ',
                    backgroundColor: "rgba(220, 53, 69, 0.7)",
                    borderColor: "#dc3545",
                    borderWidth: 1,
                    borderRadius: 4,
                    yAxisID: "y"
                }, {
                    label: "Nb commandes",
                    data: ' . json_encode($nbData) . ',
                    type: "line",
                    borderColor: "#0d6efd",
                    backgroundColor: "rgba(13,110,253,0.1)",
                    fill: true,
                    tension: 0.4,
                    yAxisID: "y1"
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                interaction: { mode: "index", intersect: false },
                plugins: { legend: { position: "top" } },
                scales: {
                    y: { type: "linear", display: true, position: "left", title: { display: true, text: "CA (Dhs)" } },
                    y1: { type: "linear", display: true, position: "right", grid: { drawOnChartArea: false }, title: { display: true, text: "Commandes" } }
                }
            }
        });
    }
});
</script>';
?>

<?php require_once __DIR__ . '/layout_bottom.php'; ?>