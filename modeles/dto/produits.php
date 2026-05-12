<?php
class Produits{
    private $produits= array();
    
    public function __construct($array){
        if (is_array($array)) {
            $this->produits = $array;
        }
    }
    
    public function getProduits(){
        return $this->produits;
    }
    
    public function chercheProduit($unIdProduit){
        $i = 0;
        while ($unIdProduit != $this->producteurs[$i]->getIdProducteur() && $i < count($this->producteurs)-1){
            $i++;
        }
        if ($unIdProducteur == $this->producteurs[$i]->getIdProducteur()){
            return $this->producteurs[$i];
        }
    }
}