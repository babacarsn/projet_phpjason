<?php
if (!isset($_GET['id'])) die("ID manquant");
$id = (int) $_GET['id'];


$fichier = "../data/taches.json";
if (file_exists($fichier)) {
    $taches = json_decode(file_get_contents($fichier), true);
} else die("Fichier JSON introuvable");

$taches = array_filter($taches, function($t) use ($id) {
    return $t['id'] !== $id;
});

$taches = array_values($taches);
file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
header("Location: ../?page=acceuil");
    exit;
?>
