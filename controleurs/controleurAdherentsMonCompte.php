<?php

$idAdherent = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;

if(!$idAdherent){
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

    if($nom != '' && $prenom != '' && $mail != ''){
        if(AdherentDAO::modifierAdherent($idAdherent, $nom, $prenom, $mail, $mdp)){
            $_SESSION['identification']['nomUtilisateur'] = $nom;
            $_SESSION['identification']['prenomUtilisateur'] = $prenom;
            $_SESSION['identification']['mail'] = $mail;
            $messageCompte = "Votre compte a ete modifie.";
        } else {
            $erreurCompte = "Impossible de modifier le compte.";
        }
    } else {
        $erreurCompte = "Nom, prenom et e-mail sont obligatoires.";
    }
}

if(isset($_POST['supprimerCompte'])){
    if(isset($_POST['confirmationSuppression']) && $_POST['confirmationSuppression'] == 'SUPPRIMER'){
        if(AdherentDAO::supprimerAdherent($idAdherent)){
            $_SESSION['identification'] = array(
                'statut' => 'visiteurs',
                'nom' => null,
                'prenom' => null,
                'login' => null
            );
            $_SESSION['controleurP2'] = 'visiteurs';
            header('Location: index.php');
            exit;
        }

        $erreurCompte = "Impossible de supprimer le compte.";
    } else {
        $erreurCompte = "Tapez SUPPRIMER pour confirmer la suppression du compte.";
    }
}

$adherent = AdherentDAO::obtenirAdherent($idAdherent);

include_once 'vues/adherents/vueAdherentsMonCompte.php';
?>
