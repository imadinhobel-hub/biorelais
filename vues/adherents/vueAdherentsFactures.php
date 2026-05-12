<section id="conteneurAdherent">

	<header>
		<nav>
			<?php  $menuAdherents->afficheMenu();?>
		</nav>
	</header>

	<section id="commandes">
		<h2>Mes anciennes commandes</h2>

		<?php if(!empty($commandes)): ?>

		<table border="1" cellpadding="10" style="margin-bottom: 20px;">
			<thead>
				<tr>
					<th>Commande</th>
					<th>Date commande</th>
					<th>Statut commande</th>
					<th>Facture</th>
					<th>Montant (EUR)</th>
					<th>Statut facture</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($commandes as $commande): ?>
				<tr>
					<td><?php echo $commande['idCommande']; ?></td>
					<td><?php echo $commande['dateCommande']; ?></td>
					<td><?php echo $commande['Statuts']; ?></td>
					<td><?php echo $commande['idFacture']; ?></td>
					<td><?php echo $commande['montantTotal'] !== null ? number_format($commande['montantTotal'], 2) : ''; ?></td>
					<td><?php echo $commande['statutFacture']; ?></td>
					<td>
						<?php if(!empty($commande['idFacture'])): ?>
							<a href="?menuAdherents=adherentsFactures&idFacture=<?php echo $commande['idFacture']; ?>">Voir details</a>
						<?php endif; ?>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if(!empty($lignesFacture)): ?>

		<h3>Details de la commande facturee #<?php echo $idFactureSelectionnee; ?></h3>

		<table border="1" cellpadding="10">
			<thead>
				<tr>
					<th>Produit</th>
					<th>Quantite</th>
					<th>Prix Unitaire (EUR)</th>
					<th>Sous-Total (EUR)</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$totalFacture = 0;
				foreach($lignesFacture as $ligne):
					$totalFacture += $ligne['sousTotal'];
				?>
				<tr>
					<td><?php echo $ligne['nomProduit']; ?></td>
					<td><?php echo $ligne['quantite']; ?></td>
					<td><?php echo number_format($ligne['prixUnitaire'], 2); ?></td>
					<td><?php echo number_format($ligne['sousTotal'], 2); ?></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<div style="margin-top: 20px; text-align: right;">
			<h3>Total : <?php echo number_format($totalFacture, 2); ?> EUR</h3>
		</div>

		<?php endif; ?>

		<?php else: ?>

		<p>Vous n'avez pas encore d'ancienne commande.</p>
		<a href="?menuAdherents=adherentsAchats">Faire des achats</a>

		<?php endif; ?>

	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>

</section>
