<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuBioRelai->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Gestion des ventes</h2>

		<?php if(!empty($messageVente)): ?>
			<p><?php echo htmlspecialchars((string) $messageVente); ?></p>
		<?php endif; ?>
		<?php if(!empty($erreurVente)): ?>
			<p><?php echo htmlspecialchars((string) $erreurVente); ?></p>
		<?php endif; ?>

		<h3>Creer une vente</h3>
		<form method="post" class="formulaireGestion">
			<label>Date vente <input type="date" name="dateVente" required></label>
			<label>Debut saisie producteurs <input type="date" name="dateDebutProd" required></label>
			<label>Fin saisie producteurs <input type="date" name="dateFinProd" required></label>
			<label>Debut commandes clients <input type="date" name="dateDebutCli" required></label>
			<label>Fin commandes clients <input type="date" name="dateFinCli" required></label>
			<input type="submit" name="creerVente" value="Creer la vente">
		</form>

		<h3>Ventes</h3>
		<?php if(!empty($ventes)): ?>
			<table>
				<thead>
					<tr>
						<th>Vente</th>
						<th>Date</th>
						<th>Saisie producteurs</th>
						<th>Saisie commandes</th>
						<th>Commande liee</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($ventes as $vente): ?>
					<tr>
						<form method="post">
							<td>#<?php echo $vente['idVentes']; ?></td>
							<td><input type="date" name="dateVente" value="<?php echo htmlspecialchars((string) $vente['dateVente']); ?>" required></td>
							<td>
								<input type="date" name="dateDebutProd" value="<?php echo htmlspecialchars((string) $vente['dateDebutProd']); ?>" required>
								<input type="date" name="dateFinProd" value="<?php echo htmlspecialchars((string) $vente['dateFinProd']); ?>" required>
								<br><?php echo VenteDAO::saisieProducteursOuverte($vente['idVentes']) ? 'Ouverte' : 'Fermee'; ?>
							</td>
							<td>
								<input type="date" name="dateDebutCli" value="<?php echo htmlspecialchars((string) $vente['dateDebutCli']); ?>" required>
								<input type="date" name="dateFinCli" value="<?php echo htmlspecialchars((string) $vente['dateFinCli']); ?>" required>
								<br><?php echo VenteDAO::saisieCommandesOuverte($vente['idVentes']) ? 'Ouverte' : 'Fermee'; ?>
							</td>
							<td><?php echo !empty($vente['idCommande']) ? '#' . $vente['idCommande'] : 'Aucune'; ?></td>
							<td>
								<input type="hidden" name="idVente" value="<?php echo $vente['idVentes']; ?>">
								<input type="submit" name="modifierVente" value="Modifier">
								<input type="submit" name="supprimerVente" value="Supprimer">
							</td>
						</form>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucune vente pour le moment.</p>
		<?php endif; ?>
	</section>

</section>
