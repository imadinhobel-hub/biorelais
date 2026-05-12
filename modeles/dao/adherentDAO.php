<?php
class AdherentDAO{
    public static function inscriptionAdherent(Adherent  $unAdherent){
        
      //  try{
            DBConnex::getInstance()->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            DBConnex::getInstance()->beginTransaction();
            $sql = "insert into utilisateurs (mail , mdp , statut , nomUtilisateur, prenomUtilisateur)
				values ( :mail , :mdp , :statut , :nom, :prenom)";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            
            $mail = $unAdherent->getMail();
            $mdp = md5($unAdherent->getMdp());
            $statut = 'adherent';
            $nom = $unAdherent->getNomUtilisateur();
            $prenom = $unAdherent->getPreomUtilisateur();
            
            $requetePrepa->bindParam(":mail", $mail);
            $requetePrepa->bindParam(":mdp", $mdp);
            $requetePrepa->bindParam(":statut", $statut );
            $requetePrepa->bindParam(":nom",$nom);
            $requetePrepa->bindParam(":prenom", $prenom);
            
            
            $requetePrepa->execute();
            $id = DBConnex::getInstance()->lastInsertId();
            
            $sql = "insert into adherents (idAdherent)
				values ( :id )";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(":id", $id);
          
            $requetePrepa->execute();
            DBConnex::getInstance()->commit();
            
            echo("ok");
            return 'ok';
            
    /*    }catch(Exception $e){
            DBConnex::getInstance()->rollBack();
            return 'erreur';
        }*/
        
        
    }

    public static function obtenirAdherent($idAdherent){
        $sql = "SELECT idUtilisateur, mail, nomUtilisateur, prenomUtilisateur
                FROM utilisateurs
                WHERE idUtilisateur = :idAdherent AND statut IN ('adherent', 'Adherents')";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);
        $requetePrepa->execute();
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function modifierAdherent($idAdherent, $nom, $prenom, $mail, $mdp = ''){
        if(!empty($mdp)){
            $sql = "UPDATE utilisateurs
                    SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail, mdp = :mdp
                    WHERE idUtilisateur = :idAdherent AND statut IN ('adherent', 'Adherents')";
        } else {
            $sql = "UPDATE utilisateurs
                    SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail
                    WHERE idUtilisateur = :idAdherent AND statut IN ('adherent', 'Adherents')";
        }

        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':nom', $nom);
        $requetePrepa->bindParam(':prenom', $prenom);
        $requetePrepa->bindParam(':mail', $mail);
        $requetePrepa->bindParam(':idAdherent', $idAdherent);

        if(!empty($mdp)){
            $mdpHash = md5($mdp);
            $requetePrepa->bindParam(':mdp', $mdpHash);
        }

        return $requetePrepa->execute();
    }

    public static function supprimerAdherent($idAdherent){
        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "SELECT idFacture FROM factures WHERE idAdherent = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();
            $factures = $requetePrepa->fetchAll(PDO::FETCH_COLUMN);

            foreach($factures as $idFacture){
                $sql = "DELETE FROM lignesfactures WHERE idFacture = :idFacture";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':idFacture', $idFacture);
                $requetePrepa->execute();
            }

            $sql = "DELETE FROM factures WHERE idAdherent = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();

            $sql = "SELECT idCommande FROM commandes WHERE idAdherent = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();
            $commandes = $requetePrepa->fetchAll(PDO::FETCH_COLUMN);

            foreach($commandes as $idCommande){
                $sql = "DELETE FROM lignescommandes WHERE idCommande = :idCommande";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':idCommande', $idCommande);
                $requetePrepa->execute();

                $sql = "DELETE FROM ventes WHERE idCommande = :idCommande";
                $requetePrepa = DBConnex::getInstance()->prepare($sql);
                $requetePrepa->bindParam(':idCommande', $idCommande);
                $requetePrepa->execute();
            }

            $sql = "DELETE FROM commandes WHERE idAdherent = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();

            $sql = "DELETE FROM adherents WHERE idAdherent = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();

            $sql = "DELETE FROM utilisateurs WHERE idUtilisateur = :idAdherent";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idAdherent', $idAdherent);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }
}
