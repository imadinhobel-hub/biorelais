<?php

$idProducteur = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;

if(!$idProducteur){
    header('Location: index.php?demandeConnexion');
    exit;
}

$messageCompte = '';
$erreurCompte = '';

if(isset($_POST['modifierCompte'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $mdp = isset($_POST['mdp']) ? trim($_POST['mdp']) : '';
    $adresse = trim($_POST['adresseProducteur']);
    $commune = trim($_POST['communeProducteur']);
    $codePostal = trim($_POST['codePostalProducteur']);
    $descriptif = trim($_POST['descriptifProducteur']);

    if($nom != '' && $prenom != '' && $mail != ''){
        if(ProducteurDAO::modifierCompteProducteur($idProducteur, $nom, $prenom, $mail, $mdp, $adresse, $commune, $codePostal, $descriptif)){
            $_SESSION['identification']['nomUtilisateur'] = $nom;
            $_SESSION['identification']['prenomUtilisateur'] = $prenom;
            $_SESSION['identification']['mail'] = $mail;
            $messageCompte = 'Votre compte a ete modifie.';
        } else {
            $erreurCompte = 'Impossible de modifier le compte.';
        }
    } else {
        $erreurCompte = 'Nom, prenom et e-mail sont obligatoires.';
    }
}

$producteur = ProducteurDAO::obtenirProducteur($idProducteur);

include_once 'vues/producteurs/vueProducteursCompte.php';
?>
