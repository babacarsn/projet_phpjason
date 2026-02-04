<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $priorite = $_POST['priorite'];
    $date_limite = $_POST['date_limite'];
    $responsable = trim($_POST['responsable']);

    $fichier = "../data/taches.json";

    if (file_exists($fichier)) {
        $contenu = file_get_contents($fichier);
        $taches = json_decode($contenu, true);
    } else {
        $taches = [];
    }

    $id = 1;
    if (!empty($taches)) {
        $ids = array_column($taches, 'id');
        $id = max($ids) + 1;
    }

    $nouvelleTache = [
        "id" => $id,
        "titre" => $titre,
        "description" => $description,
        "priorite" => $priorite,
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $date_limite,
        "responsable" => $responsable
    ];

    $taches[] = $nouvelleTache;
    file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header("Location: ../?page=acceuil");
    exit;
}
?>
