<?php
class Categorie{
    use Hydrate;
    private $idCategorie;
    private $nomCategorie;
    private $lesProduits = [];
    
    public function __construct($unIdCategorie = NULL ){
        $this->idCategorie = $unIdCategorie;
    }
     
    
    public function getIdCategorie(){
        return $this->idCategorie;
    }
    
    public function setIdCategorie($unIdCategorie){
        $this->idCategorie = $unIdCategorie;
    }
    
    
    public function getNomCategorie(){
        return $this->nomCategorie;
    }
    public function setNomCategorie($unNomCategorie){
        $this->nomCategorie = $unNomCategorie;
    }
    
    
    public function setLesProduits($desProduits){
        $this->lesProduits = $desProduits;
    }
    
    public function getLesProduits(){
        return $this->lesProduits;
    }
    
   
}    