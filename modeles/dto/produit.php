<?php
class Produit{
    use Hydrate;
    private $idProduit;
    private $nomProduit;
    private $descriptifProduit;
    private $photoProduit;
    private $idProducteur;
    private $prix;
    private $unite;
    private $idCategorie;
    
    public function __construct($unIdProduit = NULL ){
        $this->idProduit = $unIdProduit;
    }
     
    public function getIdProduit(){
        return $this->idProduit;
    }
    public function setIdProduit($unIdProduit){
        $this->idProduit = $unIdProduit;
    }
    
    
    public function getNomProduit(){
        return $this->nomProduit;
    }
    public function setNomProduit($unNomProduit){
        $this->nomProduit = $unNomProduit;
    }
    
    
    public function getDescriptifProduit(){
        return $this->descriptifProduit;
    }
    public function setDescriptifProduit($unDescriptifProduit){
        $this->descriptifProduit = $unDescriptifProduit;
    }
    
    public function getPhotoProduit(){
        return $this->photoProduit;
    }
    public function setPhotoProduit($unePhotoProduit){
        $this->photoProduit = $unePhotoProduit;
    }
    
    
    public function getIdProducteur(){
        return $this->idProducteur;
    }
    public function setIdProducteur($unIdProducteur){
        $this->idProducteur = $unIdProducteur;
    }
    
    public function getIdCategorie(){
        return $this->idCategorie;
    }
    
    public function setIdCategorie($unIdCategorie){
        $this->idCategorie = $unIdCategorie;
    }
  
    public function getPrix(){
        return $this->prix;
    }
    
    public function setPrix($unPrix){
        $this->prix = $unPrix;
    }
    
    public function getUnite(){
        return $this->unite;
    }
    
    public function setUnite($uneUnite){
        $this->unite = $uneUnite;
    }
    
}    