<?php
$fichier = "data/taches.json";
if (file_exists($fichier)) {
    $contenu = file_get_contents($fichier);
    $taches = json_decode($contenu, true);
} else {
    $taches = [];
}
$statutFiltre = $_GET['statut'] ?? '';
$retardFiltre = isset($_GET['retard']) && $_GET['retard'] === '1';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des tâches</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
       
        .à\ faire td { background-color: #ffe8e8; text-align: center; }
        .en\ cours td { background-color: #fff4b2; text-align: center; }
        .terminée td { background-color: #c8f7c5; text-align: center; }
        .retard td { border-left: 5px solid red; }
        form { margin-bottom: 20px; }
        label { margin-right: 10px; }
        select { margin-right: 20px; }
        /* ===== Tableau général ===== */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

th, td {
    padding: 14px 16px;
    vertical-align: middle;
}

/* ===== En-tête ===== */
th {
    background: linear-gradient(135deg, #1f2d3d, #2c3e50);
    color: #ffffff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    font-size: 0.85rem;
}

/* ===== Lignes ===== */
tbody tr {
    border-bottom: 1px solid #edf0f4;
    transition: all 0.25s ease;
}

tbody tr:hover {
    background: #f8fafc;
    transform: scale(1.002);
}

/* ===== Statuts (barre latérale) ===== */
tr.à\ faire {
    border-left: 6px solid #f59e0b;
}

tr.en\ cours {
    border-left: 6px solid #3b82f6;
}

tr.terminée {
    border-left: 6px solid #22c55e;
    background: #f0fdf4;
}

/* ===== Retard ===== */
tr.retard {
    background: linear-gradient(90deg, #fff1f2, #ffffff);
}

tr.retard td {
    color: #b91c1c;
    font-weight: 600;
}

/* ===== Cellules ===== */
td {
    font-size: 0.95rem;
    color: #1f2937;
}

/* ===== Liens / Actions ===== */
td a {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 6px 10px;
    margin-right: 6px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
}

/* Action : changer statut */
td a[href*="changer_statut"] {
    color: #2563eb;
    background: #eff6ff;
}

td a[href*="changer_statut"]:hover {
    background: #2563eb;
    color: #ffffff;
}

/* Action : modifier */
td a[href*="modifier"] {
    color: #d97706;
    background: #fff7ed;
}

td a[href*="modifier"]:hover {
    background: #d97706;
    color: #ffffff;
}

/* Action : supprimer */
td a[href*="supprimer"] {
    color: #dc2626;
    background: #fef2f2;
}

td a[href*="supprimer"]:hover {
    background: #dc2626;
    color: #ffffff;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    th {
        font-size: 0.75rem;
    }

    td {
        font-size: 0.85rem;
    }

    td a {
        margin-bottom: 4px;
    }
}

    </style>
</head>
<body>

<h1>Liste des tâches</h1>
<form method="get" class="row g-3 mb-4 align-items-end">

    <div class="col-md-4">
        <label class="form-label fw-semibold">Filtrer par statut</label>
        <select name="statut" class="form-select">
            <option value="">-- Tous --</option>
            <option value="à faire" <?= $statutFiltre === 'à faire' ? 'selected' : '' ?>>À faire</option>
            <option value="en cours" <?= $statutFiltre === 'en cours' ? 'selected' : '' ?>>En cours</option>
            <option value="terminée" <?= $statutFiltre === 'terminée' ? 'selected' : '' ?>>Terminée</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Tâches en retard</label>
        <select name="retard" class="form-select">
            <option value="">-- Tous --</option>
            <option value="1" <?= $retardFiltre ? 'selected' : '' ?>>
                En retard seulement 
            </option>
        </select>
    </div>

    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary">
             Filtrer
        </button>

        <a href="?" class="btn btn-outline-secondary">
            Réinitialiser
        </a>
    </div>

</form>




<?php if (empty($taches)) : ?>
    <div class="alert alert-info">
        📭 Aucune tâche enregistrée.
    </div>
<?php else : ?>

<div class="table-responsive">
<table class="table table-hover align-middle shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Date limite</th>
            <th>Responsable</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach ($taches as $tache) :
        $retard = ($tache['statut'] != 'terminée' && $tache['date_limite'] < date('Y-m-d'));
        if ($statutFiltre !== '' && $tache['statut'] !== $statutFiltre) continue;
        if ($retardFiltre && !$retard) continue;
    ?>

        <tr class="<?= $retard ? 'table-danger' : '' ?>">
            <td><?= htmlspecialchars($tache['titre']); ?></td>

            <td>
                <span class="badge bg-secondary">
                    <?= ucfirst($tache['priorite']); ?>
                </span>
            </td>

            <td>
                <?php
                switch ($tache['statut']) {
                    case 'à faire':
                        echo '<span class="badge bg-warning text-dark">À faire ⏳</span>';
                        break;
                    case 'en cours':
                        echo '<span class="badge bg-primary">En cours 🔄</span>';
                        break;
                    case 'terminée':
                        echo '<span class="badge bg-success">Terminée ✅</span>';
                        break;
                }
                ?>
            </td>

            <td>
                <?= $tache['date_limite']; ?>
                <?php if ($retard): ?>
                    <span class="badge bg-danger ms-1">Retard</span>
                <?php endif; ?>
            </td>

            <td><?= htmlspecialchars($tache['responsable']); ?></td>

            <td class="d-flex flex-wrap gap-1">
                <a href="traitement/changer_statut.php?id=<?= $tache['id']; ?>"
                   class="btn btn-sm btn-outline-primary">
                    🔄 Statut
                </a>

                <?php if ($tache['statut'] != 'terminée') : ?>
                    <a href="page/modifier.php?id=<?= $tache['id']; ?>"
                       class="btn btn-sm btn-outline-warning">
                        ✏️ Modifier
                    </a>
                <?php endif; ?>

                <a href="traitement/supprimer_tache.php?id=<?= $tache['id']; ?>"
                   class="btn btn-sm btn-outline-danger"
                   onclick="return confirm('Supprimer cette tâche ?');">
                    🗑 Supprimer
                </a>
            </td>
        </tr>

    <?php endforeach; ?>

    </tbody>
</table>
</div>

<?php endif; ?>

</body>
</html>
