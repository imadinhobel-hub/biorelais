<?php

$messageProducteur = '';
$erreurProducteur = '';

if(isset($_POST['creerProducteur'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $mdp = trim($_POST['mdp']);
    $adresse = trim($_POST['adresseProducteur']);
    $commune = trim($_POST['communeProducteur']);
    $codePostal = trim($_POST['codePostalProducteur']);
    $descriptif = trim($_POST['descriptifProducteur']);

    if($nom != '' && $prenom != '' && $mail != '' && $mdp != ''){
        $messageProducteur = ProducteurDAO::creerProducteur($nom, $prenom, $mail, $mdp, $adresse, $commune, $codePostal, $descriptif)
            ? 'Producteur cree.'
            : 'Impossible de creer ce producteur.';
    } else {
        $erreurProducteur = 'Nom, prenom, e-mail et mot de passe sont obligatoires.';
    }
}

if(isset($_POST['modifierProducteur'])){
    $idProducteur = intval($_POST['idProducteur']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $mdp = isset($_POST['mdp']) ? trim($_POST['mdp']) : '';
    $adresse = trim($_POST['adresseProducteur']);
    $commune = trim($_POST['communeProducteur']);
    $codePostal = trim($_POST['codePostalProducteur']);
    $descriptif = trim($_POST['descriptifProducteur']);

    if($idProducteur > 0 && $nom != '' && $prenom != '' && $mail != ''){
        $messageProducteur = ProducteurDAO::modifierCompteProducteur($idProducteur, $nom, $prenom, $mail, $mdp, $adresse, $commune, $codePostal, $descriptif)
            ? 'Producteur modifie.'
            : 'Impossible de modifier ce producteur.';
    } else {
        $erreurProducteur = 'Nom, prenom et e-mail sont obligatoires.';
    }
}

if(isset($_POST['supprimerProducteur'])){
    $idProducteur = intval($_POST['idProducteur']);
    $messageProducteur = ProducteurDAO::supprimerProducteur($idProducteur)
        ? 'Producteur supprime.'
        : 'Impossible de supprimer ce producteur. Il possede peut-etre des produits deja commandes ou factures.';
}

$producteurs = ProducteurDAO::lesProducteurs();

include_once 'vues/bioRelai/vueBioRelaiProducteurs.php';
?>
