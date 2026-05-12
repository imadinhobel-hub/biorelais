<?php

$idProducteur = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;
$ventesProducteur = [];

if($idProducteur){
    $ventesProducteur = FactureDAO::obtenirVentesProducteur($idProducteur);
}

include_once 'vues/producteurs/vueProducteursVentes.php';
?>
