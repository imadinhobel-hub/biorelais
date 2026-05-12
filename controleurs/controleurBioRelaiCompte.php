<?php

$idBioRelai = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;

if(!$idBioRelai){
    header('Location: index.php?demandeConnexion');
    exit;
}

$messageCompte = '';
$erreurCompte = '';

if(isset($_POST['modifierCompte'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $mail = trim($_POST['mail']);
    $identifiant = trim($_POST['identifiant']);
    $mdp = isset($_POST['mdp']) ? trim($_POST['mdp']) : '';

    if($nom != '' && $prenom != '' && $mail != '' && $identifiant != ''){
        if(UtilisateurDAO::modifierCompteBioRelai($idBioRelai, $nom, $prenom, $mail, $identifiant, $mdp)){
            $_SESSION['identification']['nomUtilisateur'] = $nom;
            $_SESSION['identification']['prenomUtilisateur'] = $prenom;
            $_SESSION['identification']['mail'] = $mail;
            $messageCompte = 'Compte BioRelai modifie.';
        } else {
            $erreurCompte = 'Impossible de modifier le compte.';
        }
    } else {
        $erreurCompte = 'Nom, prenom, e-mail et login sont obligatoires.';
    }
}

$compte = UtilisateurDAO::obtenirUtilisateur($idBioRelai);

include_once 'vues/bioRelai/vueBioRelaiCompte.php';
?>
