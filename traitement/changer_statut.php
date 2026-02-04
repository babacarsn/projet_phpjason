<?php
if (!isset($_GET['id'])) {
    die("ID de tâche manquant !");
}

$id = (int) $_GET['id'];
$fichier = "../data/taches.json";
if (file_exists($fichier)) {
    $contenu = file_get_contents($fichier);
    $taches = json_decode($contenu, true);
} else {
    die("Fichier JSON introuvable !");
}

$trouve = false;
foreach ($taches as &$tache) { // & pour modifier le tableau
    if ($tache['id'] === $id) {
        $trouve = true;
        switch ($tache['statut']) {
            case 'à faire':
                $taches['statut'] = 'en cours';
                break;
            case 'en cours':
                $taches['statut'] = 'terminée';
                break;
            case 'terminée':
                break;
        }
        break;
    }
}
unset($tache);
if (!$trouve) {
    die("Tâche introuvable !");
}
// 7. Sauvegarder le JSON
file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
  header("Location: ../?page=acceuil");
    exit;
?>
