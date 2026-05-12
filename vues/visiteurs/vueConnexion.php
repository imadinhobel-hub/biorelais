<section id="conteneurVisiteurs">

<header>
		<?php //include 'entete.php' ;?>
		<nav>
		
		</nav>
	</header>

	<section>
			<div class='formulaireConnexion'>
				<?php 
				    $formulaireConnexion->afficherFormulaire();
				    echo "<h1>Première visite</h1>";
				    $menuInscription->afficheMenu();
				    $menuFermerConnexion->afficheMenu();
				?>
			</div>
			
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>
	
</section>
