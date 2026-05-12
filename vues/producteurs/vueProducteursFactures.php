<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuProducteurs->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Mes lignes de factures</h2>

		<?php if(!empty($facturesProducteur)): ?>
			<table border="1" cellpadding="10">
				<thead>
					<tr>
						<th>Facture</th>
						<th>Date</th>
						<th>Client</th>
						<th>Produit</th>
						<th>Quantité</th>
						<th>Prix</th>
						<th>Sous-total</th>
						<th>Statut</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($facturesProducteur as $ligne): ?>
					<tr>
						<td><?php echo $ligne['idFacture']; ?></td>
						<td><?php echo $ligne['dateFacture']; ?></td>
						<td><?php echo $ligne['prenomUtilisateur'] . ' ' . $ligne['nomUtilisateur']; ?></td>
						<td><?php echo $ligne['nomProduit']; ?></td>
						<td><?php echo $ligne['quantite']; ?></td>
						<td><?php echo number_format($ligne['prixUnitaire'], 2); ?> €</td>
						<td><?php echo number_format($ligne['sousTotal'], 2); ?> €</td>
						<td><?php echo $ligne['statut']; ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucune facture ne contient vos produits pour le moment.</p>
		<?php endif; ?>
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>
	
</section>
