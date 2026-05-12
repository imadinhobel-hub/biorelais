<?php

// Placer dans une variable de session le nom du menu selectionne.
if(isset($_GET['menuAdherents']))
{
    $_SESSION['menuAdherents'] = $_GET['menuAdherents'];
}

// Si aucun item du menu n'est selectionne, choisir l'item par defaut.
if (!isset($_SESSION['menuAdherents'])){
    $_SESSION['menuAdherents'] = 'adherentsAchats';
}

// Creer le menu des adherents.
$menuAdherents = new Menu('menuBioRelai');
$menuAdherents->ajouterComposant($menuAdherents->creerItemLien('Achats', 'adherentsAchats'));
$menuAdherents->ajouterComposant($menuAdherents->creerItemLien('Panier', 'adherentsPanier'));
$menuAdherents->ajouterComposant($menuAdherents->creerItemLien('Commandes', 'adherentsFactures'));
$menuAdherents->ajouterComposant($menuAdherents->creerItemLien('Mon compte', 'adherentsMonCompte'));
$menuAdherents->ajouterComposant($menuAdherents->creerItemLien('Deconnexion', 'deconnexion'));
$menuAdherents->creerMenu($_SESSION['menuAdherents'], 'menuAdherents');

include_once dispatcher::dispatch($_SESSION['menuAdherents']);
?>
