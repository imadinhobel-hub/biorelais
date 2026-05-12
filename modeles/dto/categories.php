<?php
class Categories{
    private $categories= [];
    
    public function __construct($array){
        if (is_array($array)) {
            $this->categories = $array;
        }
    }
    
    public function geCategories(){
        return $this->categories;
    }
    
    public function chercheCategorie($unIdCategorie){
        if(empty($this->categories)){
            return null;
        }

        $i = 0;
        while ($unIdCategorie != $this->categories[$i]->getIdCategorie() && $i < count($this->categories)-1){
            $i++;
        }
        if ($unIdCategorie == $this->categories[$i]->getIdCategorie()){
            return $this->categories[$i];
        }
    }
}
