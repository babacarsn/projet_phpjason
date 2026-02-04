<?php
$dossierPublic="http://localhost/phpnew/Mini_projet/Mini_projet/public/";
include_once "includes/header.php";
include_once "includes/navbar.php";
include_once "includes/sidebar.php";

$view= isset($_GET['page'])?$_GET['page']:'acceuil';

if(file_exists("page/$view.php")){
    include_once "page/$view.php";
}else{
    include_once "page/erreur404.php";
}

// include_once "includes/footer.php";
?>