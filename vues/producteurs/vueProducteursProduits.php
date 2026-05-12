<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuProducteurs->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Mes produits</h2>

		<?php if(!empty($messageProduit)): ?>
			<p><?php echo htmlspecialchars((string) $messageProduit); ?></p>
		<?php endif; ?>

		<?php if(!empty($erreurProduit)): ?>
			<p><?php echo htmlspecialchars((string) $erreurProduit); ?></p>
		<?php endif; ?>

		<h3>Ajouter un produit</h3>
		<form method="post" class="formulaireGestion">
			<input type="text" name="nomProduit" placeholder="Nom du produit" required>
			<select name="idCategorie" required>
				<option value="">Categorie</option>
				<?php foreach($categories as $categorie): ?>
					<option value="<?php echo $categorie->getIdCategorie(); ?>"><?php echo htmlspecialchars((string) $categorie->getNomCategorie()); ?></option>
				<?php endforeach; ?>
			</select>
			<input type="text" name="photoProduit" placeholder="Image, ex: pommes.jpg">
			<textarea name="descriptifProduit" placeholder="Descriptif"></textarea>
			<input type="submit" name="creerProduit" value="Creer le produit">
		</form>

		<h3>Catalogue</h3>
		<?php if(!empty($produitsCatalogue)): ?>
			<table>
				<thead>
					<tr>
						<th>Produit</th>
						<th>Categorie</th>
						<th>Photo</th>
						<th>Descriptif</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($produitsCatalogue as $produit): ?>
					<tr>
						<form method="post">
							<td><input type="text" name="nomProduit" value="<?php echo htmlspecialchars((string) $produit['nomProduit']); ?>" required></td>
							<td>
								<select name="idCategorie" required>
									<?php foreach($categories as $categorie): ?>
										<option value="<?php echo $categorie->getIdCategorie(); ?>" <?php echo $categorie->getIdCategorie() == $produit['idCategorie'] ? 'selected' : ''; ?>>
											<?php echo htmlspecialchars((string) $categorie->getNomCategorie()); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</td>
							<td><input type="text" name="photoProduit" value="<?php echo htmlspecialchars((string) $produit['photoProduit']); ?>"></td>
							<td><textarea name="descriptifProduit"><?php echo htmlspecialchars((string) $produit['descriptifProduit']); ?></textarea></td>
							<td>
								<input type="hidden" name="idProduit" value="<?php echo $produit['idProduit']; ?>">
								<input type="submit" name="modifierProduit" value="Modifier">
								<input type="submit" name="supprimerProduit" value="Supprimer">
							</td>
						</form>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucun produit rattache a votre compte producteur.</p>
		<?php endif; ?>

		<h3>Propositions pour la prochaine vente</h3>
		<?php if($venteActive): ?>
			<p>Vente active : #<?php echo $venteActive['idVentes']; ?> du <?php echo htmlspecialchars((string) $venteActive['dateVente']); ?>.
				Saisie producteurs : <?php echo $saisieProducteursOuverte ? 'ouverte' : 'fermee'; ?>.
			</p>
		<?php else: ?>
			<p>Aucune vente active.</p>
		<?php endif; ?>

		<?php if(!empty($produitsProducteur)): ?>
			<table>
				<thead>
					<tr>
						<th>Produit</th>
						<th>Categorie</th>
						<th>Unite</th>
						<th>Quantite disponible</th>
						<th>Prix</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($produitsProducteur as $produit): ?>
					<tr>
						<form method="post">
							<td><?php echo htmlspecialchars((string) $produit['nomProduit']); ?></td>
							<td><?php echo htmlspecialchars((string) $produit['nomCategorie']); ?></td>
							<td><input type="text" name="unite" value="<?php echo htmlspecialchars((string) $produit['unite']); ?>"></td>
							<td><input type="number" name="quantite" value="<?php echo $produit['quantite'] !== null ? $produit['quantite'] : 0; ?>" min="0"></td>
							<td><input type="number" name="prix" value="<?php echo $produit['prix'] !== null ? $produit['prix'] : 0; ?>" min="0" step="0.01"></td>
							<td>
								<input type="hidden" name="idProduit" value="<?php echo $produit['idProduit']; ?>">
								<input type="submit" name="enregistrerProposition" value="Enregistrer">
								<input type="submit" name="supprimerProposition" value="Supprimer">
							</td>
						</form>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</section>

</section>
