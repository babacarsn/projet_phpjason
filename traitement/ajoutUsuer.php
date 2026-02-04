<?php
session_start();

// 🔒 Sécurité : seulement admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès interdit");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); // sécurité

    $fichier = "../data/utilisateurs.json";
    $utilisateurs = file_exists($fichier) ? json_decode(file_get_contents($fichier), true) : [];

    // ID unique
    $id = !empty($utilisateurs) ? max(array_column($utilisateurs, 'id')) + 1 : 1;

    $nouvelUtilisateur = [
        "id" => $id,
        "nom" => $nom,
        "email" => $email,
        "role" => $role,
        "mot_de_passe" => $mot_de_passe
    ];

    $utilisateurs[] = $nouvelUtilisateur;

    file_put_contents($fichier, json_encode($utilisateurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header("Location: ../?page=utilisateurs");
    exit;
}
?>
