<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\services\TarifService;

$prixBase = 180000;

$dates = [
    '2027-02-04',
    '2027-02-05',
    '2027-07-16',
];

foreach ($dates as $date) {

    $prix = TarifService::calculerPrixNuit(
        $prixBase,
        $date
    );

    echo "$date : $prix Ar\n";
}