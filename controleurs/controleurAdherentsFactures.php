<?php

$idAdherent = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;

if(!$idAdherent){
    header('Location: index.php?demandeConnexion');
    exit;
}

$commandes = FactureDAO::obtenirAnciennesCommandes($idAdherent);

$idFactureSelectionnee = null;
$lignesFacture = [];

if(isset($_GET['idFacture'])){
    $idFactureSelectionnee = intval($_GET['idFacture']);
    $lignesFacture = FactureDAO::obtenirLignesFactureAdherent($idFactureSelectionnee, $idAdherent);
}

include_once 'vues/adherents/vueAdherentsFactures.php';
?>
