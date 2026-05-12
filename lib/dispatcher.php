<?php

class dispatcher{

	public static function dispatch($unMenuP){
		$controleurs = array(
			'1' => 'adherent',
			'2' => 'producteur',
			'3' => 'bioRelai',
			'Adherents' => 'adherent',
			'Producteurs' => 'producteur',
			'adherents' => 'adherent',
			'producteurs' => 'producteur',
			'adherent' => 'adherent',
			'producteur' => 'producteur',
			'bioRelai' => 'bioRelai',
			'visiteurs' => 'visiteurs',
			'connexion' => 'connexion',
			'inscription' => 'inscription'
		);

		if (isset($controleurs[$unMenuP])) {
			$unMenuP = $controleurs[$unMenuP];
		}

		$unMenuP = "controleur" . ucfirst($unMenuP) ;
		$unMenuP .= ".php";
		$unMenuP = "controleurs/" . $unMenuP;
		if (!is_file($unMenuP)) {
			$unMenuP = "controleurs/controleurVisiteurs.php";
		}
		return $unMenuP ;
	}
}

