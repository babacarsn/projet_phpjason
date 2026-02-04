<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès interdit");
}

if (!isset($_GET['id'])) die("ID manquant !");
$id = (int)$_GET['id'];

$fichier = "../data/utilisateurs.json";
if (!file_exists($fichier)) die("Fichier introuvable !");
$utilisateurs = json_decode(file_get_contents($fichier), true);

$trouve = false;
foreach ($utilisateurs as &$user) {
    if ($user['id'] === $id) {
        $trouve = true;
        // Modifier avec POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user['nom'] = trim($_POST['nom']);
            $user['email'] = trim($_POST['email']);
            $user['role'] = $_POST['role'];
            if (!empty($_POST['mot_de_passe'])) {
                $user['mot_de_passe'] = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
            }

            file_put_contents($fichier, json_encode($utilisateurs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            header("Location: ../?page=utilisateurs");
            exit;
        }
        break;
    }
}
unset($user);

if (!$trouve) die("Utilisateur introuvable !");
?>
