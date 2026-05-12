<?php
class Adherent extends Utilisateur{
    private $idAdherent;

    
    public function __construct($unIdAdherent = NULL ){
        parent::__construct($unIdAdherent);
    }


    public function getIdAdherent(){
        return $this->idAdherent;
    }
    public function setIdAdherent($unidAdherent){
        $this->idAdherent = $unidAdherent;
    }

    
  
    
    
    
    
}    