<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuProducteurs->afficheMenu();?>
		</nav>
	</header>

	<section id="monCompte">
		<h2>Mon compte producteur</h2>

		<?php if(!empty($messageCompte)): ?>
			<p><?php echo htmlspecialchars((string) $messageCompte); ?></p>
		<?php endif; ?>

		<?php if(!empty($erreurCompte)): ?>
			<p><?php echo htmlspecialchars((string) $erreurCompte); ?></p>
		<?php endif; ?>

		<?php if(!empty($producteur)): ?>
			<form method="post" action="index.php?menuProducteurs=producteursCompte">
				<div class="ligne">
					<label for="prenom">Prenom :</label>
					<input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars((string) $producteur['prenomUtilisateur']); ?>" required>
				</div>
				<div class="ligne">
					<label for="nom">Nom :</label>
					<input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars((string) $producteur['nomUtilisateur']); ?>" required>
				</div>
				<div class="ligne">
					<label for="mail">E-mail :</label>
					<input type="email" id="mail" name="mail" value="<?php echo htmlspecialchars((string) $producteur['mail']); ?>" required>
				</div>
				<div class="ligne">
					<label for="mdp">Nouveau mot de passe :</label>
					<input type="password" id="mdp" name="mdp" placeholder="Laisser vide pour conserver le mot de passe actuel">
				</div>
				<div class="ligne">
					<label for="adresseProducteur">Adresse :</label>
					<input type="text" id="adresseProducteur" name="adresseProducteur" value="<?php echo htmlspecialchars((string) $producteur['adresseProducteur']); ?>">
				</div>
				<div class="ligne">
					<label for="communeProducteur">Commune :</label>
					<input type="text" id="communeProducteur" name="communeProducteur" value="<?php echo htmlspecialchars((string) $producteur['communeProducteur']); ?>">
				</div>
				<div class="ligne">
					<label for="codePostalProducteur">Code postal :</label>
					<input type="text" id="codePostalProducteur" name="codePostalProducteur" value="<?php echo htmlspecialchars((string) $producteur['codePostalProducteur']); ?>">
				</div>
				<div class="ligne">
					<label for="descriptifProducteur">Presentation :</label>
					<textarea id="descriptifProducteur" name="descriptifProducteur" rows="6"><?php echo htmlspecialchars((string) $producteur['descriptifProducteur']); ?></textarea>
				</div>
				<div class="ligne">
					<input type="submit" name="modifierCompte" value="Modifier mon compte">
				</div>
			</form>
		<?php else: ?>
			<p>Compte producteur introuvable.</p>
		<?php endif; ?>
	</section>

</section>
