<?php
class Producteur extends Utilisateur{
    private $idProducteur;
    private $adresseProducteur;
    private $communeProducteur;
    private $codePostalProducteur;
    private $descriptifProducteur;
    private $photoProducteur;
    private $lesProduits = [];
    
    public function __construct($unIdProducteur = NULL ){
        $this->idProducteur = $unIdProducteur;
    }
    
    public function getIdProducteur(){
        return $this->idProducteur;
    }
    public function setIdProducteur($unIdProducteur){
        $this->idProducteur = $unIdProducteur;
    }
    
    

    
    public function getAdresseProducteur(){
        return $this->adresseProducteur;
    }
    public function setAdresseProducteur($uneAdresseProducteur){
        $this->adresseProducteur = $uneAdresseProducteur;
    }
    
    public function getCommuneProducteur(){
        return $this->communeProducteur;
    }
    public function setCommuneProducteur($uneCommuneProducteur){
        $this->communeProducteur = $uneCommuneProducteur;
    }
    
    public function getCodePostalProducteur(){
        return $this->codePostalProducteur;
    }
    public function setCodePostalProducteur($unCodePostalProducteur){
        $this->codePostalProducteur = $unCodePostalProducteur;
    }
    
    public function getDescriptifProducteur(){
        return $this->descriptifProducteur;
    }
    public function setDescriptifProducteur($unDescriptifProducteur){
        $this->descriptifProducteur = $unDescriptifProducteur;
    }
    
    
    public function getPhotoProducteur(){
        return $this->photoProducteur;
    }
    public function setPhotoProducteur($unePhotoProducteur){
        $this->photoProducteur = $unePhotoProducteur;
    }
    
    
    public function getLesProduits(){
        return $this->lesProduits;
    }
    public function setLesProduits($lesProduits){
        $this->lesProduits = $lesProduits;
    }
    
    
    
    
    
}    