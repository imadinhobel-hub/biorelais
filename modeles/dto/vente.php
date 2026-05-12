<?php
class Vente{
    use Hydrate;
    private $idVente;
    private $dateVente;
    private $dateDebutProd;
    private $dateFinProd;
    private $dateDebutCli;
    private $dateFinCli;
    
    
    
    public function __construct($unIdVente = NULL , $uneDateVente = NULL , $uneDateDebutProd = NULL ,  $uneDateFinProd = NULL, $uneDateDebutCli = NULL , $uneDateFinCli = NULL){
        $this->idVente = $unIdVente;
        $this->dateVente = $uneDateVente ;
        $this->dateDebutProd = $uneDateDebutProd;
        $this->dateFinProd = $uneDateFinProd;
        $this->dateDebutCli = $uneDateDebutCli;
        $this->dateFinCli = $uneDateFinCli;
    }
    
    
    public function getIdVente(){
        return $this->idVente;
    }
    
    public function setIdVente($unIdVente){
        $this->idVente = $unIdVente;
    }
    
    public function getDateVente(){
        return $this->dateVente;
    }
    
    public function setDateVente($uneDateVente){
        $this->dateVente = $uneDateVente;
    }
    
  
    
} 