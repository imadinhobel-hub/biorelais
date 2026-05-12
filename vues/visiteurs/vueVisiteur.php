<section id="conteneurVisiteurs">

	<header>
		<?php //include 'entete.php' ;?>
		<nav>
			<?php $menuConnexion->afficheMenu(); ?>
		</nav>
	</header>

	<section id="presentationBioRelais">
		<h1>Bio Relais</h1>
		<h2>Mode de fonctionnement</h2>
		<p>Bio Relais met en relation les adherents avec des producteurs locaux. Les adherents consultent les produits disponibles, preparent leur commande, puis la valident depuis leur panier.</p>

		<h2>Nos engagements</h2>
		<ul>
			<li>Favoriser les producteurs locaux.</li>
			<li>Proposer des produits issus de pratiques biologiques ou responsables.</li>
			<li>Donner une information claire sur les producteurs et leurs produits.</li>
			<li>Centraliser les commandes pour simplifier l'organisation des ventes.</li>
		</ul>
	</section>

	<section>
		<?php echo $laListeProducteurs;?>
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>

</section>
