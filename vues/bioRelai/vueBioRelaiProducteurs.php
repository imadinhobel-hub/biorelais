<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuBioRelai->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Gestion des producteurs</h2>

		<?php if(!empty($messageProducteur)): ?>
			<p><?php echo htmlspecialchars((string) $messageProducteur); ?></p>
		<?php endif; ?>
		<?php if(!empty($erreurProducteur)): ?>
			<p><?php echo htmlspecialchars((string) $erreurProducteur); ?></p>
		<?php endif; ?>

		<h3>Ajouter un producteur</h3>
		<form method="post" class="formulaireGestion">
			<input type="text" name="prenom" placeholder="Prenom" required>
			<input type="text" name="nom" placeholder="Nom" required>
			<input type="email" name="mail" placeholder="E-mail" required>
			<input type="password" name="mdp" placeholder="Mot de passe" required>
			<input type="text" name="adresseProducteur" placeholder="Adresse">
			<input type="text" name="communeProducteur" placeholder="Commune">
			<input type="text" name="codePostalProducteur" placeholder="Code postal">
			<textarea name="descriptifProducteur" placeholder="Presentation"></textarea>
			<input type="submit" name="creerProducteur" value="Enregistrer le producteur">
		</form>

		<h3>Producteurs existants</h3>
		<?php if(!empty($producteurs)): ?>
			<table>
				<thead>
					<tr>
						<th>Nom</th>
						<th>E-mail</th>
						<th>Adresse</th>
						<th>Presentation</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach($producteurs as $producteur): ?>
					<tr>
						<form method="post">
							<td>
								<input type="text" name="prenom" value="<?php echo htmlspecialchars((string) $producteur->getPreomUtilisateur()); ?>" required>
								<input type="text" name="nom" value="<?php echo htmlspecialchars((string) $producteur->getNomUtilisateur()); ?>" required>
							</td>
							<td>
								<input type="email" name="mail" value="<?php echo htmlspecialchars((string) $producteur->getMail()); ?>" required>
								<input type="password" name="mdp" placeholder="Nouveau mot de passe">
							</td>
							<td>
								<input type="text" name="adresseProducteur" value="<?php echo htmlspecialchars((string) $producteur->getAdresseProducteur()); ?>">
								<input type="text" name="communeProducteur" value="<?php echo htmlspecialchars((string) $producteur->getCommuneProducteur()); ?>">
								<input type="text" name="codePostalProducteur" value="<?php echo htmlspecialchars((string) $producteur->getCodePostalProducteur()); ?>">
							</td>
							<td><textarea name="descriptifProducteur"><?php echo htmlspecialchars((string) $producteur->getDescriptifProducteur()); ?></textarea></td>
							<td>
								<input type="hidden" name="idProducteur" value="<?php echo $producteur->getIdProducteur(); ?>">
								<input type="submit" name="modifierProducteur" value="Modifier">
								<input type="submit" name="supprimerProducteur" value="Supprimer">
							</td>
						</form>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php else: ?>
			<p>Aucun producteur enregistre.</p>
		<?php endif; ?>
	</section>

</section>
