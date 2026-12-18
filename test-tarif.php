<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\services\SejourService;

$tests = [
    ['2027-12-24', '2027-12-27'],
    ['2027-07-14', '2027-07-16'],
    ['2027-12-20', '2027-12-23'],
];

foreach ($tests as [$arrivee, $depart]) {

    $resultat = SejourService::verifierMinimum(
        $arrivee,
        $depart
    );

    echo "Séjour : $arrivee → $depart\n";
    echo "Nuits : " . $resultat['nombre_nuits'] . "\n";
    echo "Minimum : " . $resultat['minimum_nuits'] . "\n";
    echo "Valide : " . ($resultat['valide'] ? 'Oui' : 'Non') . "\n";

    if ($resultat['erreur'] !== null) {
        echo $resultat['erreur'] . "\n";
    }

    echo "----------------------\n";
}