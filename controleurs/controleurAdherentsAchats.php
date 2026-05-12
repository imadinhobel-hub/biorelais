<?php

$venteActive = VenteDAO::venteActive();
$venteOuverteClients = $venteActive ? VenteDAO::saisieCommandesOuverte($venteActive['idVentes']) : false;
$messageAchats = '';

if($venteActive && $venteOuverteClients){
    $vente = new Vente($venteActive['idVentes']);
    $_SESSION['lesCategoriesAvecProduits'] = new Categories(CategorieDAO::lesCategoriesAvecProduitsVente($vente));
} else if($venteActive) {
    $_SESSION['lesCategoriesAvecProduits'] = new Categories([]);
    $messageAchats = 'La saisie des commandes est fermee pour la vente active #' . $venteActive['idVentes'] . '.';
} else {
    $_SESSION['lesCategoriesAvecProduits'] = new Categories([]);
    $messageAchats = 'Aucun produit disponible pour le moment.';
}

if(isset($_GET['categorie'])){
    $_SESSION['idCategorieActive']=$_GET['categorie'];
}
else if (!isset($_SESSION['idCategorieActive'])){
    $_SESSION['idCategorieActive'] = '1';
}

$menuCategories = new menu('menuCategories');

foreach($_SESSION['lesCategoriesAvecProduits']->geCategories()  as $categorie){
    $menuCategories->ajouterComposant($menuCategories->creerItemLien($categorie->getNomCategorie(),$categorie->getIdCategorie()));
}

$menuCategories->creerMenu($_SESSION['idCategorieActive'],'categorie');

$listeProduits = new Liste('listeProduits');

$categorieActive = $_SESSION['lesCategoriesAvecProduits']->chercheCategorie($_SESSION['idCategorieActive']);

if($categorieActive){
    $listeProduits->ajouterTitreListe($categorieActive->getNomCategorie());

    $produitsCategorie = $categorieActive->getLesProduits();

    if(empty($produitsCategorie)){
        $listeProduits->ajouterComposant("<p>Aucun produit propose dans cette categorie pour la vente active #" . $venteActive['idVentes'] . ".</p>");
    }

    foreach($produitsCategorie as $produit){
        $listeProduits->ajouterComposant($listeProduits->unProduitAchat($produit));
    }

    $listeProduits->creerListe();
} else {
    $listeProduits->ajouterTitreListe($messageAchats != '' ? $messageAchats : 'Categorie non trouvee');
    $listeProduits->creerListe();
}

include_once 'vues/adherents/vueAdherentsAchats.php';
?>
