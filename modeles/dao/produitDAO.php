<?php

class ProduitDAO{
    
    public static function lesProduits(){
        $result = [];
        $sql = "select * from produits order by nomProduits " ;
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $liste =  $requetePrepa->fetchAll(PDO::FETCH_ASSOC);        
        if(!empty($liste)){
            foreach($liste as $produit){
                $unProduuit = new Produit();
                $unProduuit->hydrate($produit);
                $result[] = $unProduuit;
            }
        }
        return $result;
    }
    
    
    public static function lesProduitsProposeUneCategorie(Categorie $uneCategorie ,Vente $uneVente){
        $result = [];
        $sql = "select produits.* , proposer.prix , proposer.unite from produits  join proposer on produits.idProduit = proposer.idProduit where idCategorie = :idCategorie and proposer.idVentes = :idVente order by nomProduit ";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
       
        $idCategorie = $uneCategorie->getIdCategorie();
        $idVente = $uneVente->getIdVente();
     
        $requetePrepa->bindParam('idCategorie',$idCategorie);
        $requetePrepa->bindParam('idVente',$idVente);
        $requetePrepa->execute();
        $liste =  $requetePrepa->fetchAll(PDO::FETCH_ASSOC);     
        if(!empty($liste)){
            foreach($liste as $produit){
                $unProduuit = new Produit();
                $unProduuit->hydrate($produit);
                $result[] = $unProduuit;
            }
        }
        return $result;
    }

    public static function produitProposeDansVente($idProduit, $idVente){
        $sql = "SELECT idProduit
                FROM proposer
                WHERE idProduit = :idProduit
                  AND idVentes = :idVente";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->execute();
        return (bool) $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function lesProduitsProducteurArray($idProducteur){
        $sql = "SELECT p.*, c.nomCategorie
                FROM produits p
                JOIN categories c ON p.idCategorie = c.idCategorie
                WHERE p.idProducteur = :idProducteur
                ORDER BY c.nomCategorie, p.nomProduit";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function creerProduit($idProducteur, $nom, $descriptif, $photo, $idCategorie){
        $sql = "INSERT INTO produits (nomProduit, descriptifProduit, photoProduit, idCategorie, idProducteur)
                VALUES (:nom, :descriptif, :photo, :idCategorie, :idProducteur)";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':nom', $nom);
        $requetePrepa->bindParam(':descriptif', $descriptif);
        $requetePrepa->bindParam(':photo', $photo);
        $requetePrepa->bindParam(':idCategorie', $idCategorie);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        return $requetePrepa->execute();
    }

    public static function modifierProduit($idProducteur, $idProduit, $nom, $descriptif, $photo, $idCategorie){
        $sql = "UPDATE produits
                SET nomProduit = :nom,
                    descriptifProduit = :descriptif,
                    photoProduit = :photo,
                    idCategorie = :idCategorie
                WHERE idProduit = :idProduit AND idProducteur = :idProducteur";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':nom', $nom);
        $requetePrepa->bindParam(':descriptif', $descriptif);
        $requetePrepa->bindParam(':photo', $photo);
        $requetePrepa->bindParam(':idCategorie', $idCategorie);
        $requetePrepa->bindParam(':idProduit', $idProduit);
        $requetePrepa->bindParam(':idProducteur', $idProducteur);
        return $requetePrepa->execute();
    }

    public static function supprimerProduit($idProducteur, $idProduit){
        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "DELETE FROM proposer WHERE idProduit = :idProduit";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProduit', $idProduit);
            $requetePrepa->execute();

            $sql = "DELETE FROM produits WHERE idProduit = :idProduit AND idProducteur = :idProducteur";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idProduit', $idProduit);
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
