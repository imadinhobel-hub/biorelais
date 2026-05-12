<?php
class UtilisateurDAO{
    
    public static function verification(Utilisateur $utilisateur){
        $sql = "select idUtilisateur, mail, statut, nomUtilisateur, prenomUtilisateur from utilisateurs where mail = :mail and  mdp = :mdp";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $mail = $utilisateur->getMail();
        $mdp = md5($utilisateur->getMdp());
        $requetePrepa->bindParam("mail", $mail);
        $requetePrepa->bindParam("mdp",$mdp);
        $requetePrepa->execute();
        return  $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function obtenirUtilisateur($idUtilisateur){
        $sql = "SELECT idUtilisateur, mail, statut, nomUtilisateur, prenomUtilisateur, identifiant
                FROM utilisateurs
                WHERE idUtilisateur = :idUtilisateur";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idUtilisateur', $idUtilisateur);
        $requetePrepa->execute();
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function modifierCompteBioRelai($idUtilisateur, $nom, $prenom, $mail, $identifiant, $mdp = ''){
        if(!empty($mdp)){
            $sql = "UPDATE utilisateurs
                    SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail, identifiant = :identifiant, mdp = :mdp
                    WHERE idUtilisateur = :idUtilisateur AND statut = 'bioRelai'";
        } else {
            $sql = "UPDATE utilisateurs
                    SET nomUtilisateur = :nom, prenomUtilisateur = :prenom, mail = :mail, identifiant = :identifiant
                    WHERE idUtilisateur = :idUtilisateur AND statut = 'bioRelai'";
        }

        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':nom', $nom);
        $requetePrepa->bindParam(':prenom', $prenom);
        $requetePrepa->bindParam(':mail', $mail);
        $requetePrepa->bindParam(':identifiant', $identifiant);
        $requetePrepa->bindParam(':idUtilisateur', $idUtilisateur);

        if(!empty($mdp)){
            $mdpHash = md5($mdp);
            $requetePrepa->bindParam(':mdp', $mdpHash);
        }

        return $requetePrepa->execute();
    }
}
