<?php



// Placer dans une variable de session le nom du menu sï¿½lectionnÃ©

if(isset($_GET['menuBioRelai']))
{
    $_SESSION['menuBioRelai'] =   $_GET['menuBioRelai'];
}

// si aucun ï¿½lï¿½ment du menu sï¿½lectionnÃ© choisir l'item par dï¿½faut
if (!isset($_SESSION['menuBioRelai'])){
    $_SESSION['menuBioRelai'] =  'bioRelaiProducteurs';
}




//CrÃ©er le menu BioRelaiAdmin
$menuBioRelai = new Menu('menuBioRelai');
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Producteurs', 'bioRelaiProducteurs'));
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Ventes', 'bioRelaiVentes'));
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Categories', 'bioRelaiCategories'));
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Mon compte', 'bioRelaiCompte'));
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Factures', 'bioRelaiFactures'));
$menuBioRelai->ajouterComposant($menuBioRelai->creerItemLien('Deconnexion', 'deconnexion'));
$menuBioRelai->creerMenu( $_SESSION['menuBioRelai'],'menuBioRelai');


/***********************************************************************
 * Appel du controleur sï¿½lectionnï¿½
 ***********************************************************************/
include_once dispatcher::dispatch($_SESSION['menuBioRelai']);


