<?php

class CategorieDAO{
    
    public static function lesCategories(){
      
        $result = [];
        $sql = "select * from categories order by nomCategorie " ;
        
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($liste)){
            foreach($liste as $categorie){
                $uneCategorie = new Categorie();
                $uneCategorie->hydrate($categorie);
                $result[] = $uneCategorie;
            }
        }
        
        return $result;
    }
    
    
    public static function lesCategoriesAvecProduitsVente(Vente $uneVente){
        
        $result = [];
        $sql = "select * from categories order by idCategorie " ;
        
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $liste = $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($liste)){
            foreach($liste as $categorie){
                $uneCategorie = new Categorie();
                $uneCategorie->hydrate($categorie);
                $uneCategorie->setLesProduits(ProduitDAO::lesProduitsProposeUneCategorie($uneCategorie, $uneVente));
                $result[] = $uneCategorie;
            }
        }
        
        return $result;
    }

    public static function ajouterCategorie($nomCategorie){
        $sql = "SELECT COALESCE(MAX(idCategorie), 0) + 1 AS prochainId FROM categories";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $prochainId = $requetePrepa->fetch(PDO::FETCH_ASSOC)['prochainId'];

        $sql = "INSERT INTO categories (idCategorie, nomCategorie)
                VALUES (:idCategorie, :nomCategorie)";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idCategorie', $prochainId);
        $requetePrepa->bindParam(':nomCategorie', $nomCategorie);
        return $requetePrepa->execute();
    }
    
}
