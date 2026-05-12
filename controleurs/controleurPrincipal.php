<?php

// Initialiser le message d'erreur
$messageErreurConnexion = '';

/***********************************************************************
 * V�rification de la connexion (login + mdp)
 * indentification de l'utilisateur connect� (nom + pr�nom) statut conserv�s dans une variable de session.
 * par d�faut le statut est visiteur.
 * Appel du controleur correspondant au statut.
*********************************************************************** */
if(isset($_POST['login'])){
    $unUtilisateur = new Utilisateur(null , $_POST['login'] , $_POST['mdp']);
    $_SESSION['identification'] = utilisateurDAO::verification($unUtilisateur);
   /******************************************************************
    * Erreur de connexion
    * Affichage du message d'erreur
    ******************************************************************/
    if(!$_SESSION['identification'] || !is_array($_SESSION['identification'])){
        $_SESSION['identification'] = array(
            'statut' => 'connexion',
            'nom' => null,
            'prenom' => null,
            'login' => null
        );
        $_SESSION['controleurP2']= "connexion";
        $messageErreurConnexion = 'Login ou mot de passe incorrect  !';
    }
    else {
        $_SESSION['controleurP2'] = $_SESSION['identification']['statut'];
    }

}
else if(!isset( $_SESSION['identification'])){
    $_SESSION['identification'] = array(
        'statut' => 'visiteurs',
        'nom' => null,
        'prenom' => null,
        'login' => null
    );
    $_SESSION['controleurP2'] = $_SESSION['identification']['statut'];
}


/*****************************************************************
 * Appel des controleurs de connexion et d'insciption.
 *****************************************************************/
//Demande de connexion
else if(isset($_GET['demandeConnexion'])){
    $messageErreurConnexion = '';
    $_SESSION['controleurP2']= "connexion";
}

//Demande d'inscription
else if(isset($_GET['demandeInscription'])){
    $_SESSION['controleurP2']= "inscription";
}



/**************************************************************************
 * Gestion des demandes de d�connexion.
 * Retour au statut visiteur - controleur visiteurs
 **************************************************************************/
else if(isset($_GET['demandeDeconnexion'])  
|| (isset($_GET['menuProducteurs']) && $_GET['menuProducteurs']=='deconnexion')
|| (isset($_GET['menuAdherents']) && $_GET['menuAdherents']=='deconnexion')
|| (isset($_GET['menuBioRelai']) && $_GET['menuBioRelai']=='deconnexion')
){
    $_SESSION['identification']['statut']= "visiteurs";
    $_SESSION['identification']['nom']= null;
    $_SESSION['identification']['prenom']= null;
    $_SESSION['identification']['login']= null;
    $_SESSION['controleurP2'] =   $_SESSION['identification']['statut'];
}
else {
    // Cas par défaut : s'assurer que controleurP2 est défini
    if(!isset($_SESSION['controleurP2']) && isset($_SESSION['identification']) && is_array($_SESSION['identification'])){
        $_SESSION['controleurP2'] = $_SESSION['identification']['statut'];
    }
    // Fallback si rien n'est défini
    if(!isset($_SESSION['controleurP2'])){
        $_SESSION['controleurP2'] = 'visiteurs';
    }
}



/***********************************************************************
 * Appel du controleur s�lectionn�
 ***********************************************************************/

include_once dispatcher::dispatch($_SESSION['controleurP2']);




    