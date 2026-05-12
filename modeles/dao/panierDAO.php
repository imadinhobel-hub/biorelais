<?php

class PanierDAO{
    
    /**
     * Récupérer ou créer la commande en cours de l'adhérent
     */
    public static function obtenirOuCreerCommande($idAdherent){
        // Chercher une commande "En cours" pour cet adhérent
        $sql = "SELECT idCommande FROM commandes 
                WHERE idAdherent = :idAdherent AND Statuts = 'En cours'
                LIMIT 1";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetch(PDO::FETCH_ASSOC);
        
        if($resultat){
            return $resultat['idCommande'];
        }
        
        // Si aucune commande "En cours", créer une nouvelle
        $sql = "INSERT INTO commandes (dateCommande, Statuts, idAdherent) 
                VALUES (CURDATE(), 'En cours', :idAdherent)";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        
        return DBConnex::getInstance()->lastInsertId();
    }
    
    /**
     * Ajouter un produit au panier (lignescommandes)
     */
    public static function ajouterAuPanier($idAdherent, $idProduit, $quantite){
        $idCommande = self::obtenirOuCreerCommande($idAdherent);
        
        // Vérifier si le produit existe déjà dans cette commande
        $sql = "SELECT quantite FROM lignescommandes 
                WHERE idCommande = :idCommande AND idProduit = :idProduit";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idCommande', $idCommande);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetch(PDO::FETCH_ASSOC);
        
        if($resultat){
            // Le produit existe, on met à jour la quantité
            $sql = "UPDATE lignescommandes SET quantite = quantite + :quantite 
                    WHERE idCommande = :idCommande AND idProduit = :idProduit";
        } else {
            // Le produit n'existe pas, on l'ajoute
            $sql = "INSERT INTO lignescommandes (idCommande, idProduit, quantite) 
                    VALUES (:idCommande, :idProduit, :quantite)";
        }
        
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idCommande', $idCommande);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->bindParam(':quantite', $quantite);
        $requetePrepa->execute();
    }
    
    /**
     * Récupérer le contenu du panier (commande en cours)
     */
    public static function obtenirPanier($idAdherent, $idVente = null){
        if($idVente === null){
            $venteActive = VenteDAO::venteActive();
            $idVente = $venteActive ? $venteActive['idVentes'] : 0;
        }

        $sql = "SELECT lc.idCommande, lc.idProduit, lc.quantite, 
                       p.nomProduit, p.photoProduit, 
                       pr.prix, pr.unite
                FROM commandes c
                JOIN lignescommandes lc ON c.idCommande = lc.idCommande
                JOIN produits p ON lc.idProduit = p.idProduit
                LEFT JOIN proposer pr ON p.idProduit = pr.idProduit
                    AND pr.idVentes = :idVente
                WHERE c.idAdherent = :idAdherent AND c.Statuts = 'En cours'
                ORDER BY p.nomProduit";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Supprimer un produit du panier
     */
    public static function supprimerDuPanier($idAdherent, $idProduit){
        $idCommande = self::obtenirCommandeEnCours($idAdherent);
        
        if($idCommande){
            $sql = "DELETE FROM lignescommandes 
                    WHERE idCommande = :idCommande AND idProduit = :idProduit";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->bindParam(':idProduit', $idProduit);
            $requetePrepa->execute();
        }
    }
    
    /**
     * Modifier la quantité d'un article
     */
    public static function modifierQuantite($idAdherent, $idProduit, $quantite){
        $idCommande = self::obtenirCommandeEnCours($idAdherent);
        
        if($idCommande){
            if($quantite <= 0){
                self::supprimerDuPanier($idAdherent, $idProduit);
            } else {
                $sql = "UPDATE lignescommandes SET quantite = :quantite 
                        WHERE idCommande = :idCommande AND idProduit = :idProduit";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':quantite', $quantite);
                $requetePrepa->bindParam(':idCommande', $idCommande);
                $requetePrepa->bindParam(':idProduit', $idProduit);
                $requetePrepa->execute();
            }
        }
    }
    
    /**
     * Vider le panier
     */
    public static function viderPanier($idAdherent){
        $idCommande = self::obtenirCommandeEnCours($idAdherent);
        
        if($idCommande){
            $sql = "DELETE FROM lignescommandes WHERE idCommande = :idCommande";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->execute();
        }
    }

    /**
     * Supprimer la commande en cours. Une commande validee n'est jamais supprimee ici.
     */
    public static function supprimerCommandeEnCours($idAdherent){
        $idCommande = self::obtenirCommandeEnCours($idAdherent);

        if(!$idCommande){
            return false;
        }

        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "DELETE FROM lignescommandes WHERE idCommande = :idCommande";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->execute();

            $sql = "DELETE FROM commandes
                    WHERE idCommande = :idCommande
                    AND idAdherent = :idAdherent
                    AND Statuts = 'En cours'";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idCommande', $idCommande);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }
    
    /**
     * Récupérer la commande en cours
     */
    public static function obtenirCommandeEnCours($idAdherent){
        $sql = "SELECT idCommande FROM commandes 
                WHERE idAdherent = :idAdherent AND Statuts = 'En cours'
                LIMIT 1";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        $resultat = $requetePrepa->fetch(PDO::FETCH_ASSOC);
        return $resultat ? $resultat['idCommande'] : null;
    }
}
?>
