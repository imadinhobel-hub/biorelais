<?php

class VenteDAO{

    public static function toutesLesVentes(){
        $sql = "SELECT v.*, c.idAdherent, u.nomUtilisateur, u.prenomUtilisateur
                FROM ventes v
                LEFT JOIN commandes c ON v.idCommande = c.idCommande
                LEFT JOIN utilisateurs u ON c.idAdherent = u.idUtilisateur
                ORDER BY v.dateVente DESC, v.idVentes DESC";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        return $requetePrepa->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function venteActive(){
        $aujourdhui = date('Y-m-d');
        $sql = "SELECT *
                FROM ventes
                WHERE (
                    dateDebutProd <= :aujourdhuiProd
                    AND dateFinProd >= :aujourdhuiProd
                )
                OR (
                    dateDebutCli <= :aujourdhuiCli
                    AND dateFinCli >= :aujourdhuiCli
                )
                ORDER BY dateVente DESC, idVentes DESC
                LIMIT 1";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':aujourdhuiProd', $aujourdhui);
        $requetePrepa->bindParam(':aujourdhuiCli', $aujourdhui);
        $requetePrepa->execute();
        $vente = $requetePrepa->fetch(PDO::FETCH_ASSOC);

        if($vente){
            return $vente;
        }

        $sql = "SELECT *
                FROM ventes
                ORDER BY dateVente DESC, idVentes DESC
                LIMIT 1";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        return $requetePrepa->fetch(PDO::FETCH_ASSOC);
    }

    public static function venteActiveCommandes(){
        return self::venteActive();
    }

    public static function saisieProducteursOuverte($idVente){
        return self::periodeOuverte($idVente, 'dateDebutProd', 'dateFinProd');
    }

    public static function saisieCommandesOuverte($idVente){
        return self::periodeOuverte($idVente, 'dateDebutCli', 'dateFinCli');
    }

    private static function periodeOuverte($idVente, $colonneDebut, $colonneFin){
        $sql = "SELECT $colonneDebut AS debut, $colonneFin AS fin
                FROM ventes
                WHERE idVentes = :idVente";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':idVente', $idVente);
        $requetePrepa->execute();
        $vente = $requetePrepa->fetch(PDO::FETCH_ASSOC);

        if(!$vente || empty($vente['debut']) || empty($vente['fin'])){
            return false;
        }

        $aujourdhui = date('Y-m-d');
        return $vente['debut'] <= $aujourdhui && $vente['fin'] >= $aujourdhui;
    }

    public static function creerVente($dateVente, $dateDebutProd, $dateFinProd, $dateDebutCli, $dateFinCli){
        $idCommande = self::premiereCommandeDisponible();
        $sql = "INSERT INTO ventes (dateVente, dateDebutProd, dateFinProd, dateDebutCli, dateFinCli, idCommande)
                VALUES (:dateVente, :dateDebutProd, :dateFinProd, :dateDebutCli, :dateFinCli, :idCommande)";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':dateVente', $dateVente);
        $requetePrepa->bindParam(':dateDebutProd', $dateDebutProd);
        $requetePrepa->bindParam(':dateFinProd', $dateFinProd);
        $requetePrepa->bindParam(':dateDebutCli', $dateDebutCli);
        $requetePrepa->bindParam(':dateFinCli', $dateFinCli);
        $requetePrepa->bindParam(':idCommande', $idCommande);
        return $requetePrepa->execute();
    }

    public static function modifierVente($idVente, $dateVente, $dateDebutProd, $dateFinProd, $dateDebutCli, $dateFinCli){
        $sql = "UPDATE ventes
                SET dateVente = :dateVente,
                    dateDebutProd = :dateDebutProd,
                    dateFinProd = :dateFinProd,
                    dateDebutCli = :dateDebutCli,
                    dateFinCli = :dateFinCli
                WHERE idVentes = :idVente";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->bindParam(':dateVente', $dateVente);
        $requetePrepa->bindParam(':dateDebutProd', $dateDebutProd);
        $requetePrepa->bindParam(':dateFinProd', $dateFinProd);
        $requetePrepa->bindParam(':dateDebutCli', $dateDebutCli);
        $requetePrepa->bindParam(':dateFinCli', $dateFinCli);
        $requetePrepa->bindParam(':idVente', $idVente);
        return $requetePrepa->execute();
    }

    public static function supprimerVente($idVente){
        DBConnex::getInstance()->beginTransaction();

        try {
            $sql = "DELETE FROM proposer WHERE idVentes = :idVente";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idVente', $idVente);
            $requetePrepa->execute();

            $sql = "DELETE FROM ventes WHERE idVentes = :idVente";
            $requetePrepa = DBConnex::getInstance()->prepare($sql);
            $requetePrepa->bindParam(':idVente', $idVente);
            $requetePrepa->execute();

            DBConnex::getInstance()->commit();
            return true;
        } catch(Exception $e) {
            DBConnex::getInstance()->rollBack();
            return false;
        }
    }

    private static function premiereCommandeDisponible(){
        $sql = "SELECT MIN(idCommande) AS idCommande FROM commandes";
        $requetePrepa = DBConnex::getInstance()->prepare($sql);
        $requetePrepa->execute();
        $ligne = $requetePrepa->fetch(PDO::FETCH_ASSOC);
        return !empty($ligne['idCommande']) ? $ligne['idCommande'] : null;
    }
}
?>
