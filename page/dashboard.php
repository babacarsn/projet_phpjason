<?php
// Lire le fichier JSON
$fichier = "data/taches.json";
if (file_exists($fichier)) {
    $taches = json_decode(file_get_contents($fichier), true);
} else {
    $taches = [];
}
$total = count($taches);
$terminees = 0;
$retard = 0;
foreach ($taches as $t) {
    if ($t['statut'] === 'terminée') {
        $terminees++;
    }
    if (
        $t['statut'] !== 'terminée' &&
        strtotime($t['date_limite']) < strtotime(date('Y-m-d'))
    ) {
        $retard++;
    }
}
$pourcentage = ($total > 0) ? round(($terminees / $total) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h1 class="mb-4">📊 Tableau de bord</h1>

<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h6 class="card-title text-muted">Total tâches</h6>
                <h2 class="fw-bold"><?= $total ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center border-success">
            <div class="card-body">
                <h6 class="card-title text-muted">Tâches terminées</h6>
                <h2 class="fw-bold text-success"><?= $terminees ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center border-primary">
            <div class="card-body">
                <h6 class="card-title text-muted">% terminées</h6>
                <h2 class="fw-bold text-primary"><?= $pourcentage ?>%</h2>

                <!-- Barre de progression -->
                <div class="progress mt-2" style="height: 8px;">
                    <div class="progress-bar bg-primary"
                         role="progressbar"
                         style="width: <?= $pourcentage ?>%">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm text-center border-danger">
            <div class="card-body">
                <h6 class="card-title text-muted">Tâches en retard</h6>
                <h2 class="fw-bold text-danger"><?= $retard ?></h2>
            </div>
        </div>
    </div>

</div>

<?php if ($retard > 0): ?>
    <div class="alert alert-danger d-flex align-items-center">
        <span class="me-2">⚠️</span>
        <strong>Attention :</strong>&nbsp; certaines tâches sont en retard !
    </div>
<?php endif; ?>

</body>
</html>
