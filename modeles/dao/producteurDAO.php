<?php

class ProducteurDAO{

    public static function obtenirProducteur($idProducteur){
        $sql = "SELECT u.idUtilisateur, u.mail, u.nomUtilisateur, u.prenomUtilisateur,
                       p.adresseProducteur, p.communeProducteur, p.codePostalProducteur,
                       p.descriptifProducteur, p.photoProducteur
                FROM producteurs p
                JOIN utilisateurs u ON p.idProducteur = u.idUtilisateur
                WHERE p.idProducteur = :idProducteur";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->execute();
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function modifierCompteProducteur($idProducteur, $nom, $prenom, $mail, $mdp, $adresse, $commune, $codePostal, $descriptif){
        DBConnex::getInstance()->beginTransaction();

        try {
            if(!empty($mdp)){
                $sql = "UPDATE utilisateurs
                        SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail, mdp = :mdp
                        WHERE idUtilisateur = :idProducteur AND statut IN ('producteur', 'Producteurs')";
            } else {
                $sql = "UPDATE utilisateurs
                        SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail
                        WHERE idUtilisateur = :idProducteur AND statut IN ('producteur', 'Producteurs')";
            }

            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':nom', $nom);
            $requetePrepa->bindParam(':prenom', $prenom);
            $requetePrepa->bindParam(':mail', $mail);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            if(!empty($mdp)){
                $mdpHash = md5($mdp);
                $requetePrepa->bindParam(':mdp', $mdpHash);
            }
            $requetePrepa->execute();

            $sql = "UPDATE producteurs
                    SET adresseProducteur = :adresse,
                        communeProducteur = :commune,
                        codePostalProducteur = :codePostal,
                        descriptifProducteur = :descriptif
                    WHERE idProducteur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':adresse', $adresse);
            $requetePrepa->bindParam(':commune', $commune);
            $requetePrepa->bindParam(':codePostal', $codePostal);
            $requetePrepa->bindParam(':descriptif', $descriptif);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }
    
    public static function lesProduitsProducteurs(Producteur $unProducteur){
        $result = [];
        $sql = "select * from produits where idProducteur = :idProducteur order by nomProduit " ;
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $idProduit = $unProducteur->getIdProducteur();
        $requetePrepa->bindParam(":idProducteur", $idProduit);
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
        
        
        if(!empty($liste)){
            foreach($liste as $produit){
                $unProduit = new Produit();
                $unProduit->hydrate($produit);
                $result[] = $unProduit;
            }
        }
        
        return $result;
    }
    
    public static function lesProducteurs(){
        $result = [];
        $sql = "select * from producteurs join utilisateurs on producteurs.idProducteur = utilisateurs.idUtilisateur order by nomUtilisateur " ;
        
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($liste)){
            foreach($liste as $producteur){
                $unProducteur = new Producteur();
                $unProducteur->hydrate($producteur);
                $unProducteur->setLesProduits(self::lesProduitsProducteurs($unProducteur));
                $result[] = $unProducteur;
            }
        }
        
        return $result;
    }

    public static function lesProduitsProposesProducteur($idProducteur, $idVente){
        $sql = "SELECT p.idProduit, p.nomProduit, p.descriptifProduit, p.photoProduit,
                       c.nomCategorie,
                       pr.idVentes, pr.unite, pr.quantite, pr.prix
                FROM produits p
                JOIN categories c ON p.idCategorie = c.idCategorie
                LEFT JOIN proposer pr
                  ON pr.idProduit = p.idProduit
                 AND pr.idVentes = :idVente
                WHERE p.idProducteur = :idProducteur
                ORDER BY c.nomCategorie, p.nomProduit";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function produitAppartientAuProducteur($idProducteur, $idProduit){
        $sql = "SELECT idProduit
                FROM produits
                WHERE idProduit = :idProduit
                  AND idProducteur = :idProducteur";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->execute();
        return (bool) $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function enregistrerProposition($idProducteur, $idVente, $idProduit, $unite, $quantite, $prix){
        if(!self::produitAppartientAuProducteur($idProducteur, $idProduit)){
            return false;
        }

        $sql = "INSERT INTO proposer (idVentes, idProduit, unite, quantite, prix)
                VALUES (:idVente, :idProduit, :unite, :quantite, :prix)
                ON DUPLICATE KEY UPDATE
                    unite = VALUES(unite),
                    quantite = VALUES(quantite),
                    prix = VALUES(prix)";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->bindParam(':unite', $unite);
        $requetePrepa->bindParam(':quantite', $quantite);
        $requetePrepa->bindParam(':prix', $prix);
        return $requetePrepa->execute();
    }

    public static function supprimerProposition($idProducteur, $idVente, $idProduit){
        if(!self::produitAppartientAuProducteur($idProducteur, $idProduit)){
            return false;
        }

        $sql = "DELETE FROM proposer
                WHERE idVentes = :idVente AND idProduit = :idProduit";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        return $requetePrepa->execute();
    }

    public static function creerProducteur($nom, $prenom, $mail, $mdp, $adresse, $commune, $codePostal, $descriptif){
        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "INSERT INTO utilisateurs (mail, mdp, statut, nomUtilisateur, prenomUtilisateur)
                    VALUES (:mail, :mdp, 'producteur', :nom, :prenom)";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $mdpHash = md5($mdp);
            $requetePrepa->bindParam(':mail', $mail);
            $requetePrepa->bindParam(':mdp', $mdpHash);
            $requetePrepa->bindParam(':nom', $nom);
            $requetePrepa->bindParam(':prenom', $prenom);
            $requetePrepa->execute();

            $idProducteur = DBConnex::getInstance()->lastInsertId();
            $sql = "INSERT INTO producteurs (idProducteur, adresseProducteur, communeProducteur, codePostalProducteur, descriptifProducteur, photoProducteur)
                    VALUES (:idProducteur, :adresse, :commune, :codePostal, :descriptif, '')";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->bindParam(':adresse', $adresse);
            $requetePrepa->bindParam(':commune', $commune);
            $requetePrepa->bindParam(':codePostal', $codePostal);
            $requetePrepa->bindParam(':descriptif', $descriptif);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }

    public static function supprimerProducteur($idProducteur){
        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "SELECT idProduit FROM produits WHERE idProducteur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->execute();
            $produits = $requetePrepa->fetchAll(PDO::FETCH_COLUMN);

            foreach($produits as $idProduit){
                $sql = "DELETE FROM proposer WHERE idProduit = :idProduit";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':idProduit', $idProduit);
                $requetePrepa->execute();
            }

            $sql = "DELETE FROM produits WHERE idProducteur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->execute();

            $sql = "DELETE FROM producteurs WHERE idProducteur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->execute();

            $sql = "DELETE FROM utilisateurs WHERE idUtilisateur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProducteur', $idProducteur);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }
}
