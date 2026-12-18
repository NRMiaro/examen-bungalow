<?php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\services\AnnulationService;

$tests = [
    ['2026-12-27', '2027-01-10', 14],
    ['2027-01-03', '2027-01-10', 7],
    ['2027-01-05', '2027-01-10', 5],
    ['2027-01-10', '2027-01-10', 0],
    ['2027-01-11', '2027-01-10', -1],
];

foreach ($tests as [$annulation, $arrivee, $attendu]) {

    $resultat = AnnulationService::joursAvantArrivee(
        $annulation,
        $arrivee
    );

    echo "$annulation → $arrivee : ";
    echo "$resultat jours";

    echo $resultat === $attendu ? " : OK\n" : " : ERREUR\n";
}