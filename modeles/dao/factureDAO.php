<?php

class FactureDAO{

    /**
     * Valider le panier de l'adherent : creer directement une facture validee.
     */
    public static function validerCommande($idAdherent, $idVente = null){
        $idCommande = PanierDAO::obtenirCommandeEnCours($idAdherent);

        if(!$idCommande){
            return false;
        }

        if($idVente === null){
            $venteActive = VenteDAO::venteActive();
            $idVente = $venteActive ? $venteActive['idVentes'] : 0;
        }

        $sql = "SELECT lc.idProduit, lc.quantite, pr.prix
                FROM lignescommandes lc
                JOIN produits p ON lc.idProduit = p.idProduit
                JOIN proposer pr ON pr.idProduit = lc.idProduit
                    AND pr.idVentes = :idVente
                WHERE lc.idCommande = :idCommande";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idCommande', $idCommande);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->execute();
        $lignes = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);

        if(empty($lignes)){
            return false;
        }

        $montantTotal = 0;
        foreach($lignes as $ligne){
            $montantTotal += $ligne['quantite'] * $ligne['prix'];
        }

        DBConnex::getInstance()->beginTransaction();

        try {
            $statutFacture = 'Validee';
            $sql = "INSERT INTO factures (idAdherent, idCommande, dateFacture, montantTotal, statut)
                    VALUES (:idAdherent, :idCommande, CURDATE(), :montantTotal, :statut)";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->bindParam(':montantTotal', $montantTotal);
            $requetePrepa->bindParam(':statut', $statutFacture);
            $requetePrepa->execute();
            $idFacture = DBConnex::getInstance()->lastInsertId();

            foreach($lignes as $ligne){
                $sousTotal = $ligne['quantite'] * $ligne['prix'];
                $sql = "INSERT INTO lignesfactures (idFacture, idProduit, quantite, prixUnitaire, sousTotal)
                        VALUES (:idFacture, :idProduit, :quantite, :prixUnitaire, :sousTotal)";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':idFacture', $idFacture);
                $requetePrepa->bindParam(':idProduit', $ligne['idProduit']);
                $requetePrepa->bindParam(':quantite', $ligne['quantite']);
                $requetePrepa->bindParam(':prixUnitaire', $ligne['prix']);
                $requetePrepa->bindParam(':sousTotal', $sousTotal);
                $requetePrepa->execute();
            }

            $sql = "UPDATE commandes SET Statuts = 'Valider' WHERE idCommande = :idCommande";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return $idFacture;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }

    public static function obtenirFactures($idAdherent){
        $sql = "SELECT * FROM factures WHERE idAdherent = :idAdherent ORDER BY dateFacture DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirAnciennesCommandes($idAdherent){
        $sql = "SELECT c.idCommande, c.dateCommande, c.Statuts,
                       f.idFacture, f.dateFacture, f.montantTotal, f.statut AS statutFacture
                FROM commandes c
                LEFT JOIN factures f ON f.idCommande = c.idCommande
                WHERE c.idAdherent = :idAdherent
                  AND c.Statuts = 'Valider'
                ORDER BY c.dateCommande DESC, c.idCommande DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirToutesLesFactures(){
        $sql = "SELECT f.*, u.nomUtilisateur, u.prenomUtilisateur, u.mail
                FROM factures f
                JOIN utilisateurs u ON f.idAdherent = u.idUtilisateur
                ORDER BY f.dateFacture DESC, f.idFacture DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirToutesLesLignesProducteurs(){
        $sql = "SELECT f.idFacture, f.dateFacture, f.statut,
                       client.nomUtilisateur AS nomClient,
                       client.prenomUtilisateur AS prenomClient,
                       producteur.nomUtilisateur AS nomProducteur,
                       producteur.prenomUtilisateur AS prenomProducteur,
                       p.nomProduit, lf.quantite, lf.prixUnitaire, lf.sousTotal
                FROM lignesfactures lf
                JOIN factures f ON lf.idFacture = f.idFacture
                JOIN utilisateurs client ON f.idAdherent = client.idUtilisateur
                JOIN produits p ON lf.idProduit = p.idProduit
                JOIN utilisateurs producteur ON p.idProducteur = producteur.idUtilisateur
                ORDER BY f.dateFacture DESC, f.idFacture DESC, producteur.nomUtilisateur";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirLignesFacture($idFacture){
        $sql = "SELECT lignesfactures.*, produits.nomProduit
                FROM lignesfactures
                JOIN produits ON lignesfactures.idProduit = produits.idProduit
                WHERE idFacture = :idFacture";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idFacture', $idFacture);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirLignesFactureAdherent($idFacture, $idAdherent){
        $sql = "SELECT lignesfactures.*, produits.nomProduit
                FROM lignesfactures
                JOIN produits ON lignesfactures.idProduit = produits.idProduit
                JOIN factures ON lignesfactures.idFacture = factures.idFacture
                WHERE lignesfactures.idFacture = :idFacture
                AND factures.idAdherent = :idAdherent";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idFacture', $idFacture);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirFacture($idFacture){
        $sql = "SELECT * FROM factures WHERE idFacture = :idFacture";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idFacture', $idFacture);
        $requetePrepa->execute();
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function obtenirVentesValidees(){
        $sql = "SELECT v.idVentes, v.dateVente, f.idFacture, f.montantTotal,
                       c.idCommande, u.nomUtilisateur, u.prenomUtilisateur, u.mail
                FROM ventes v
                JOIN commandes c ON v.idCommande = c.idCommande
                JOIN factures f ON f.idCommande = c.idCommande
                JOIN utilisateurs u ON f.idAdherent = u.idUtilisateur
                WHERE f.statut = 'Validee'
                ORDER BY v.dateVente DESC, v.idVentes DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirFacturesProducteur($idProducteur){
        $sql = "SELECT f.idFacture, f.dateFacture, f.statut,
                       u.nomUtilisateur, u.prenomUtilisateur,
                       p.nomProduit, lf.quantite, lf.prixUnitaire, lf.sousTotal
                FROM lignesfactures lf
                JOIN factures f ON lf.idFacture = f.idFacture
                JOIN produits p ON lf.idProduit = p.idProduit
                JOIN utilisateurs u ON f.idAdherent = u.idUtilisateur
                WHERE p.idProducteur = :idProducteur
                ORDER BY f.dateFacture DESC, f.idFacture DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function obtenirVentesProducteur($idProducteur){
        $sql = "SELECT v.idVentes, v.dateVente, f.idFacture,
                       u.nomUtilisateur, u.prenomUtilisateur,
                       p.nomProduit, lf.quantite, lf.prixUnitaire, lf.sousTotal
                FROM ventes v
                JOIN commandes c ON v.idCommande = c.idCommande
                JOIN factures f ON f.idCommande = c.idCommande
                JOIN lignesfactures lf ON f.idFacture = lf.idFacture
                JOIN produits p ON lf.idProduit = p.idProduit
                JOIN utilisateurs u ON f.idAdherent = u.idUtilisateur
                WHERE f.statut = 'Validee'
                  AND p.idProducteur = :idProducteur
                ORDER BY v.dateVente DESC, v.idVentes DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

