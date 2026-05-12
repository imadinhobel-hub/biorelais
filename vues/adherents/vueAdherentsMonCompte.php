<section id="conteneurAdherent">

	<header>
		<nav>
			<?php  $menuAdherents->afficheMenu();?>
		</nav>
	</header>

	<section id="monCompte">
		<h2>Mon compte</h2>

		<?php if(!empty($messageCompte)): ?>
			<div style="background-color:#d4edda;color:#155724;padding:10px;margin-bottom:10px;">
				<?php echo $messageCompte; ?>
			</div>
		<?php endif; ?>

		<?php if(!empty($erreurCompte)): ?>
			<div style="background-color:#f8d7da;color:#721c24;padding:10px;margin-bottom:10px;">
				<?php echo $erreurCompte; ?>
			</div>
		<?php endif; ?>

		<?php if(!empty($adherent)): ?>
			<form method="post" action="index.php?menuAdherents=adherentsMonCompte">
				<div class="ligne">
					<label for="prenom">Prenom :</label>
					<input type="text" id="prenom" name="prenom" value="<?php echo htmlspecialchars($adherent['prenomUtilisateur']); ?>" required>
				</div>

				<div class="ligne">
					<label for="nom">Nom :</label>
					<input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($adherent['nomUtilisateur']); ?>" required>
				</div>

				<div class="ligne">
					<label for="mail">E-mail :</label>
					<input type="email" id="mail" name="mail" value="<?php echo htmlspecialchars($adherent['mail']); ?>" required>
				</div>

				<div class="ligne">
					<label for="mdp">Nouveau mot de passe :</label>
					<input type="password" id="mdp" name="mdp" placeholder="Laisser vide pour conserver le mot de passe actuel">
				</div>

				<div class="ligne">
					<input type="submit" name="modifierCompte" value="Modifier mon compte">
				</div>
			</form>

			<hr>

			<h3>Supprimer mon compte</h3>
			<p>Cette action supprime votre compte, vos commandes et vos factures.</p>
			<form method="post" action="index.php?menuAdherents=adherentsMonCompte">
				<div class="ligne">
					<label for="confirmationSuppression">Tapez SUPPRIMER pour confirmer :</label>
					<input type="text" id="confirmationSuppression" name="confirmationSuppression">
				</div>
				<div class="ligne">
					<input type="submit" name="supprimerCompte" value="Supprimer mon compte">
				</div>
			</form>
		<?php else: ?>
			<p>Compte introuvable.</p>
		<?php endif; ?>
	</section>

	<footer>
		<?php //include 'pied.php' ;?>
	</footer>

</section>
