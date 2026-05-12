<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuBioRelai->afficheMenu();?>
		</nav>
	</header>

	<section id="monCompte">
		<h2>Mon compte BioRelai</h2>

		<?php if(!empty($messageCompte)): ?>
			<p><?php echo htmlspecialchars($messageCompte); ?></p>
		<?php endif; ?>
		<?php if(!empty($erreurCompte)): ?>
			<p><?php echo htmlspecialchars($erreurCompte); ?></p>
		<?php endif; ?>

		<?php if(!empty($compte)): ?>
			<form method="post" action="index.php?menuBioRelai=bioRelaiCompte">
				<div class="ligne">
					<label for="prenom">Prenom :</label>
					<input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($compte['prenomUtilisateur']); ?>" required>
				</div>
				<div class="ligne">
					<label for="nom">Nom :</label>
					<input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($compte['nomUtilisateur']); ?>" required>
				</div>
				<div class="ligne">
					<label for="mail">E-mail :</label>
					<input type="email" id="mail" name="mail" value="<?php echo htmlspecialchars($compte['mail']); ?>" required>
				</div>
				<div class="ligne">
					<label for="identifiant">Login :</label>
					<input type="text" id="identifiant" name="identifiant" value="<?php echo htmlspecialchars($compte['identifiant']); ?>" required>
				</div>
				<div class="ligne">
					<label for="mdp">Nouveau mot de passe :</label>
					<input type="password" id="mdp" name="mdp" placeholder="Laisser vide pour conserver le mot de passe actuel">
				</div>
				<div class="ligne">
					<input type="submit" name="modifierCompte" value="Modifier mon compte">
				</div>
			</form>
		<?php else: ?>
			<p>Compte BioRelai introuvable.</p>
		<?php endif; ?>
	</section>

</section>
