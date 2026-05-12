<?php

$messageVente = '';
$erreurVente = '';

if(isset($_POST['creerVente'])){
    $dateVente = $_POST['dateVente'];
    $dateDebutProd = $_POST['dateDebutProd'];
    $dateFinProd = $_POST['dateFinProd'];
    $dateDebutCli = $_POST['dateDebutCli'];
    $dateFinCli = $_POST['dateFinCli'];

    if($dateVente != '' && $dateDebutProd != '' && $dateFinProd != '' && $dateDebutCli != '' && $dateFinCli != ''){
        $messageVente = VenteDAO::creerVente($dateVente, $dateDebutProd, $dateFinProd, $dateDebutCli, $dateFinCli)
            ? 'Vente creee.'
            : 'Impossible de creer la vente.';
    } else {
        $erreurVente = 'Toutes les dates sont obligatoires.';
    }
}

if(isset($_POST['modifierVente'])){
    $idVente = intval($_POST['idVente']);
    $dateVente = $_POST['dateVente'];
    $dateDebutProd = $_POST['dateDebutProd'];
    $dateFinProd = $_POST['dateFinProd'];
    $dateDebutCli = $_POST['dateDebutCli'];
    $dateFinCli = $_POST['dateFinCli'];

    if($idVente > 0 && $dateVente != '' && $dateDebutProd != '' && $dateFinProd != '' && $dateDebutCli != '' && $dateFinCli != ''){
        $messageVente = VenteDAO::modifierVente($idVente, $dateVente, $dateDebutProd, $dateFinProd, $dateDebutCli, $dateFinCli)
            ? 'Vente modifiee.'
            : 'Impossible de modifier la vente.';
    } else {
        $erreurVente = 'Toutes les dates sont obligatoires.';
    }
}

if(isset($_POST['supprimerVente'])){
    $idVente = intval($_POST['idVente']);
    $messageVente = VenteDAO::supprimerVente($idVente)
        ? 'Vente supprimee.'
        : 'Impossible de supprimer cette vente.';
}

$ventes = VenteDAO::toutesLesVentes();

include_once 'vues/bioRelai/vueBioRelaiVentes.php';
?>
