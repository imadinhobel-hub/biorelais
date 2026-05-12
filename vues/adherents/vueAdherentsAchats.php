<section id="conteneurAdherent">

	<header>
		<nav>
			<?php  $menuAdherents->afficheMenu();?>
		</nav>
		
		
	</header>
	<aside id='gaucheAchats'>
		<nav>
			<?php  $menuCategories->afficheMenu();?>
		</nav>
		
	
	</aside>
		
	<section id='droiteAchats'>
		<?php 
		$listeProduits->afficherListe();
		
		
		
		?>

	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>
	
</section>
