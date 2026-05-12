<?php

$messageCategorie = '';
$erreurCategorie = '';

if(isset($_POST['ajouterCategorie'])){
    $nomCategorie = trim($_POST['nomCategorie']);

    if($nomCategorie != ''){
        $messageCategorie = CategorieDAO::ajouterCategorie($nomCategorie)
            ? 'Categorie ajoutee.'
            : 'Impossible d ajouter cette categorie.';
    } else {
        $erreurCategorie = 'Le nom de la categorie est obligatoire.';
    }
}

$categories = CategorieDAO::lesCategories();

include_once 'vues/bioRelai/vueBioRelaiCategories.php';
?>
