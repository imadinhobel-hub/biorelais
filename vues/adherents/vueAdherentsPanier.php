<section id="conteneurAdherent">

	<header>
		<nav>
			<?php  $menuAdherents->afficheMenu();?>
		</nav>
	</header>

	<section id="panier">
		<h2>Mon Panier</h2>

		<?php if(!empty($messageSucces)): ?>
			<div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px;">
				<?php echo $messageSucces; ?>
			</div>
		<?php endif; ?>

		<?php if(!empty($messageErreur)): ?>
			<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px;">
				<?php echo $messageErreur; ?>
			</div>
		<?php endif; ?>
		
		<?php if(!empty($contenuPanier)): ?>
		
		<table border="1" cellpadding="10">
			<thead>
				<tr>
					<th>Produit</th>
					<th>Prix Unitaire (€)</th>
					<th>Quantité</th>
					<th>Sous-Total (€)</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php 
				$montantTotal = 0;
				foreach($contenuPanier as $item): 
					$sousTotal = $item['quantite'] * $item['prix'];
					$montantTotal += $sousTotal;
				?>
				<tr>
					<td><?php echo $item['nomProduit']; ?></td>
					<td><?php echo number_format($item['prix'], 2); ?></td>
					<td>
						<form method="post" style="display:inline;">
							<input type="hidden" name="idProduit" value="<?php echo $item['idProduit']; ?>">
							<input type="number" name="quantite" value="<?php echo $item['quantite']; ?>" min="1" style="width:50px;">
							<input type="submit" name="modifierQuantite" value="Modifier">
						</form>
					</td>
					<td><?php echo number_format($sousTotal, 2); ?></td>
					<td><a href="?menuAdherents=adherentsPanier&supprimerPanier=<?php echo $item['idProduit']; ?>">Supprimer</a></td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		
		<div style="margin-top: 20px; text-align: right;">
			<h3>Montant Total: <?php echo number_format($montantTotal, 2); ?> €</h3>
			<form method="post">
				<input type="submit" name="validerCommande" value="Valider la Commande" style="padding: 10px 20px; font-size: 16px;">
			</form>
			<form method="post" style="margin-top: 10px;">
				<input type="submit" name="supprimerCommande" value="Supprimer la commande en cours" onclick="return confirm('Supprimer cette commande en cours ?');">
			</form>
		</div>
		
		<?php else: ?>
		
		<p>Votre panier est vide.</p>
		<a href="?menuAdherents=adherentsAchats">Continuer vos achats</a>
		
		<?php endif; ?>
		
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>
	
</section>
