<?php

/***************************************************************************************************************
 *
 * Gestion du panier (commandes en cours)
 *
 * **************************************************************************************************************/

$idAdherent = isset($_SESSION['identification']['idUtilisateur']) ? $_SESSION['identification']['idUtilisateur'] : null;

if(!$idAdherent){
    header('Location: index.php?demandeConnexion');
    exit;
}

$messageSucces = '';
$messageErreur = '';
$venteActive = VenteDAO::venteActive();
$venteOuverteClients = $venteActive ? VenteDAO::saisieCommandesOuverte($venteActive['idVentes']) : false;

// Ajouter un produit au panier.
if(isset($_POST['ajouterPanier'])){
    $idProduit = intval($_POST['idProduit']);
    $quantite = intval($_POST['quantite']);
    if(!$venteOuverteClients){
        $messageErreur = "La saisie des commandes est fermee pour le moment.";
    } else if(!ProduitDAO::produitProposeDansVente($idProduit, $venteActive['idVentes'])){
        $messageErreur = "Ce produit n'est pas propose dans la vente active.";
    } else if($quantite > 0 && $idProduit > 0){
        PanierDAO::ajouterAuPanier($idAdherent, $idProduit, $quantite);
    }
}

// Supprimer un produit du panier.
if(isset($_GET['supprimerPanier'])){
    $idProduit = intval($_GET['supprimerPanier']);
    PanierDAO::supprimerDuPanier($idAdherent, $idProduit);
}

// Modifier la quantite.
if(isset($_POST['modifierQuantite'])){
    $idProduit = intval($_POST['idProduit']);
    $quantite = intval($_POST['quantite']);
    PanierDAO::modifierQuantite($idAdherent, $idProduit, $quantite);
}

// Supprimer la commande en cours. Les commandes validees ne sont pas supprimables.
if(isset($_POST['supprimerCommande'])){
    if(PanierDAO::supprimerCommandeEnCours($idAdherent)){
        $messageSucces = "Commande en cours supprimee.";
    } else {
        $messageErreur = "Aucune commande en cours a supprimer.";
    }
}

// Valider la commande et creer la facture.
if(isset($_POST['validerCommande'])){
    if(!$venteOuverteClients){
        $messageErreur = "La saisie des commandes est fermee pour le moment.";
    } else {
        $idFacture = FactureDAO::validerCommande($idAdherent, $venteActive['idVentes']);
        if($idFacture){
            $messageSucces = "Commande validee ! Facture #" . $idFacture . " creee avec succes.";
        } else {
            $messageErreur = "Impossible de valider une commande vide.";
        }
    }
}

$contenuPanier = PanierDAO::obtenirPanier($idAdherent, $venteActive ? $venteActive['idVentes'] : null);

include_once 'vues/adherents/vueAdherentsPanier.php';
?>
