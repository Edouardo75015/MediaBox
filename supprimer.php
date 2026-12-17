<?php
require_once __DIR__ . '/includes/fonctions.php';

if (isset($_GET['id'])) {
    $idSuppr = (int)$_GET['id'];
    $jeux = chargerJeux();
    $nouvelleListe = [];

    foreach ($jeux as $jeu) {
        if ((int)$jeu['id'] !== $idSuppr) {
            $nouvelleListe[] = $jeu;
        }
    }

    sauvegarderJeux($nouvelleListe);
}

header('Location: index.php?msg=supprime');
exit;