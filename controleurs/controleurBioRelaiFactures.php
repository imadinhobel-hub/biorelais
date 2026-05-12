<?php

$factures = FactureDAO::obtenirToutesLesFactures();
$lignesProducteurs = FactureDAO::obtenirToutesLesLignesProducteurs();

include_once 'vues/bioRelai/vueBioRelaiFactures.php';
?>
