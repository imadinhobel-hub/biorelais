<?php

$idProducteur = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;
$messageProduit = '';
$erreurProduit = '';

if(!$idProducteur){
    header('Location: index.php?demandeConnexion');
    exit;
}

$venteActive = VenteDAO::venteActive();
$idVenteActive = $venteActive ? $venteActive['idVentes'] : null;
$saisieProducteursOuverte = $idVenteActive ? VenteDAO::saisieProducteursOuverte($idVenteActive) : false;

if(isset($_POST['creerProduit'])){
    $nom = trim($_POST['nomProduit']);
    $descriptif = trim($_POST['descriptifProduit']);
    $photo = trim($_POST['photoProduit']);
    $idCategorie = intval($_POST['idCategorie']);

    if($nom != '' && $idCategorie > 0){
        $messageProduit = ProduitDAO::creerProduit($idProducteur, $nom, $descriptif, $photo, $idCategorie)
            ? 'Produit cree.'
            : 'Impossible de creer le produit.';
    } else {
        $erreurProduit = 'Le nom et la categorie sont obligatoires.';
    }
}

if(isset($_POST['modifierProduit'])){
    $idProduit = intval($_POST['idProduit']);
    $nom = trim($_POST['nomProduit']);
    $descriptif = trim($_POST['descriptifProduit']);
    $photo = trim($_POST['photoProduit']);
    $idCategorie = intval($_POST['idCategorie']);

    if($idProduit > 0 && $nom != '' && $idCategorie > 0){
        $messageProduit = ProduitDAO::modifierProduit($idProducteur, $idProduit, $nom, $descriptif, $photo, $idCategorie)
            ? 'Produit modifie.'
            : 'Impossible de modifier le produit.';
    } else {
        $erreurProduit = 'Le nom et la categorie sont obligatoires.';
    }
}

if(isset($_POST['supprimerProduit'])){
    $idProduit = intval($_POST['idProduit']);
    $messageProduit = ProduitDAO::supprimerProduit($idProducteur, $idProduit)
        ? 'Produit supprime.'
        : 'Impossible de supprimer ce produit. Il est peut-etre deja present dans une commande ou une facture.';
}

if(isset($_POST['enregistrerProposition'])){
    if(!$saisieProducteursOuverte){
        $erreurProduit = 'La saisie des producteurs est fermee pour la vente active.';
    } else {
        $idProduit = intval($_POST['idProduit']);
        $unite = trim($_POST['unite']);
        $quantite = intval($_POST['quantite']);
        $prix = floatval($_POST['prix']);

        if($idProduit > 0 && $unite != '' && $quantite >= 0 && $prix >= 0){
            $messageProduit = ProducteurDAO::enregistrerProposition($idProducteur, $idVenteActive, $idProduit, $unite, $quantite, $prix)
                ? 'Proposition enregistree.'
                : 'Impossible d enregistrer ce produit.';
        } else {
            $erreurProduit = 'Veuillez saisir une unite, une quantite et un prix valides.';
        }
    }
}

if(isset($_POST['supprimerProposition'])){
    if(!$saisieProducteursOuverte){
        $erreurProduit = 'La saisie des producteurs est fermee pour la vente active.';
    } else {
        $idProduit = intval($_POST['idProduit']);
        $messageProduit = ProducteurDAO::supprimerProposition($idProducteur, $idVenteActive, $idProduit)
            ? 'Proposition supprimee.'
            : 'Impossible de supprimer cette proposition.';
    }
}

$categories = CategorieDAO::lesCategories();
$produitsCatalogue = ProduitDAO::lesProduitsProducteurArray($idProducteur);
$produitsProducteur = $idVenteActive ? ProducteurDAO::lesProduitsProposesProducteur($idProducteur, $idVenteActive) : [];

include_once 'vues/producteurs/vueProducteursProduits.php';
?>
