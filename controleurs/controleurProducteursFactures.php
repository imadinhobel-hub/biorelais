<?php

$idProducteur = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;
$facturesProducteur = [];

if($idProducteur){
    $facturesProducteur = FactureDAO::obtenirFacturesProducteur($idProducteur);
}

include_once 'vues/producteurs/vueProducteursFactures.php';
?>
