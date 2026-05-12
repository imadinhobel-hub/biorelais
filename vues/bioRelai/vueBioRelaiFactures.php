<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuBioRelai->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Factures</h2>

		<?php if(!empty($factures)): ?>
			<h3>Factures clients</h3>
			<table border="1" cellpadding="10">
				<thead>
					<tr>
						<th>Facture</th>
						<th>Commande</th>
						<th>Adherent</th>
						<th>Date</th>
						<th>Montant</th>
						<th>Statut</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($factures as $facture): ?>
					<tr>
						<td><?php echo $facture['idFacture']; ?></td>
						<td><?php echo $facture['idCommande']; ?></td>
						<td><?php echo htmlspecialchars((string) ($facture['prenomUtilisateur'] . ' ' . $facture['nomUtilisateur'])); ?></td>
						<td><?php echo $facture['dateFacture']; ?></td>
						<td><?php echo number_format($facture['montantTotal'], 2); ?> EUR</td>
						<td><?php echo htmlspecialchars((string) $facture['statut']); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucune facture pour le moment.</p>
		<?php endif; ?>

		<h3>Factures producteurs</h3>
		<?php if(!empty($lignesProducteurs)): ?>
			<table border="1" cellpadding="10">
				<thead>
					<tr>
						<th>Facture</th>
						<th>Date</th>
						<th>Producteur</th>
						<th>Client</th>
						<th>Produit</th>
						<th>Quantite</th>
						<th>Prix</th>
						<th>Sous-total</th>
						<th>Statut</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($lignesProducteurs as $ligne): ?>
					<tr>
						<td><?php echo $ligne['idFacture']; ?></td>
						<td><?php echo $ligne['dateFacture']; ?></td>
						<td><?php echo htmlspecialchars((string) ($ligne['prenomProducteur'] . ' ' . $ligne['nomProducteur'])); ?></td>
						<td><?php echo htmlspecialchars((string) ($ligne['prenomClient'] . ' ' . $ligne['nomClient'])); ?></td>
						<td><?php echo htmlspecialchars((string) $ligne['nomProduit']); ?></td>
						<td><?php echo $ligne['quantite']; ?></td>
						<td><?php echo number_format($ligne['prixUnitaire'], 2); ?> EUR</td>
						<td><?php echo number_format($ligne['sousTotal'], 2); ?> EUR</td>
						<td><?php echo htmlspecialchars((string) $ligne['statut']); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucune ligne de facture producteur pour le moment.</p>
		<?php endif; ?>
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>

</section>
