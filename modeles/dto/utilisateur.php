<?php
class Utilisateur{
    use Hydrate;
	private $idUtilisateur;
	private $mail;
	private $mdp;
    private $nomUtilisateur;
    private $prenomUtilisateur;
	private $statut;
	

	public function __construct($unIdUtilisateur = null , $unMail = null , $unMdp = null, $unStatut = null){
	    $this->idUtilisateur = $unIdUtilisateur;
	    $this->mail = $unMail;
	    $this->mdp = $unMdp;
	    $this->statut = $unStatut;
	}

    public function getNomUtilisateur(){
        return $this->nomUtilisateur;
    }
    public function setNomUtilisateur($unNomUtilisateur){
        $this->nomUtilisateur = $unNomUtilisateur;
    }

    public function getPreomUtilisateur(){
        return $this->prenomUtilisateur;
    }
    public function setPreomUtilisateur($unPrenomUtilisateur){
        $this->prenomUtilisateur = $unPrenomUtilisateur;
    }

	public function getMail(){
		return $this->mail;
	}

	public function setMail($unMail){
	    $this->mail = $unMail;
	}
	
	public function getMdp(){
		return $this->mdp;
	}
	public function setMdp($unMdp){
		$this->mdp = $unMdp;
	}
	
	public function getStatut(){
	    return $this->statut;
	}
	public function setStatut($unStatut){
	    $this->statut = $unStatut;
	}
	
}