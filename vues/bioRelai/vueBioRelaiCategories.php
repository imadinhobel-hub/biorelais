<section id="conteneurVisiteurs">

	<header>
		<nav>
			<?php  $menuBioRelai->afficheMenu();?>
		</nav>
	</header>

	<section>
		<h2>Categories de produits</h2>

		<?php if(!empty($messageCategorie)): ?>
			<p><?php echo htmlspecialchars($messageCategorie); ?></p>
		<?php endif; ?>
		<?php if(!empty($erreurCategorie)): ?>
			<p><?php echo htmlspecialchars($erreurCategorie); ?></p>
		<?php endif; ?>

		<form method="post" class="formulaireGestion">
			<input type="text" name="nomCategorie" placeholder="Nom de la categorie" required>
			<input type="submit" name="ajouterCategorie" value="Ajouter">
		</form>

		<?php if(!empty($categories)): ?>
			<table>
				<thead>
					<tr>
						<th>Identifiant</th>
						<th>Categorie</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach($categories as $categorie): ?>
					<tr>
						<td><?php echo $categorie->getIdCategorie(); ?></td>
						<td><?php echo htmlspecialchars($categorie->getNomCategorie()); ?></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</section>

</section>
