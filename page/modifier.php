<?php
if (!isset($_GET['id'])) die("ID manquant");
$id = (int) $_GET['id'];

$fichier = "../data/taches.json";
if (file_exists($fichier)) {
    $taches = json_decode(file_get_contents($fichier), true);
} else die("Fichier JSON introuvable");


$index = null;
foreach ($taches as $i => $t) {
    if ($t['id'] === $id) {
        $index = $i;
        break;
    }
}
if ($index === null) die("Tâche introuvable");
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taches[$index]['titre'] = $_POST['titre'];
    $taches[$index]['description'] = $_POST['description'];
    $taches[$index]['priorite'] = $_POST['priorite'];
    $taches[$index]['date_limite'] = $_POST['date_limite'];
    $taches[$index]['responsable'] = $_POST['responsable'];

    file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    $message = "Tâche modifiée avec succès ✅";
}
$tache = $taches[$index];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier tâche</title>
</head>
<body>
    <style>
        /* Container du formulaire */
.container {
    max-width: 600px;
    margin: 50px auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    font-family: 'Segoe UI', sans-serif;
}

/* Titres */
h1 {
    text-align: center;
    margin-bottom: 25px;
    color: #2c3e50;
}

/* Champs du formulaire */
form div {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #34495e;
}

input[type="text"],
input[type="date"],
select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

input[type="text"]:focus,
input[type="date"]:focus,
select:focus {
    border-color: #3498db;
    box-shadow: 0 0 5px rgba(52,152,219,0.3);
    outline: none;
}

/* Boutons */
button {
    background-color: #3498db;
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s ease;
}

button:hover {
    background-color: #2980b9;
}

a {
    display: inline-block;
    margin-left: 10px;
    text-decoration: none;
    color: #7f8c8d;
    font-weight: 500;
    transition: color 0.2s ease;
}

a:hover {
    color: #34495e;
}

/* Message de succès */
.alert {
    padding: 10px 15px;
    background-color: #dff0d8;
    color: #3c763d;
    border-radius: 6px;
    margin-bottom: 20px;
    border: 1px solid #d6e9c6;
    text-align: center;
}

    </style>
<div class="container mt-5">
    <h1 class="mb-4">✏️ Modifier tâche</h1>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="traitement/modifier_statut.php">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($tache['titre']); ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" id="description" name="description" value="<?= htmlspecialchars($tache['description']); ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="priorite" class="form-label">Priorité</label>
            <select id="priorite" name="priorite" class="form-select">
                <option value="basse" <?= $tache['priorite']=='basse'?'selected':'' ?>>Basse</option>
                <option value="moyenne" <?= $tache['priorite']=='moyenne'?'selected':'' ?>>Moyenne</option>
                <option value="haute" <?= $tache['priorite']=='haute'?'selected':'' ?>>Haute</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="date_limite" class="form-label">Date limite</label>
            <input type="date" id="date_limite" name="date_limite" value="<?= $tache['date_limite']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="responsable" class="form-label">Responsable</label>
            <input type="text" id="responsable" name="responsable" value="<?= htmlspecialchars($tache['responsable']); ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Modifier</button>
        <a href="index.php" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>

</body>
</html>
