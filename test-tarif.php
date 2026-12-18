<?php

require_once __DIR__ . '/vendor/autoload.php';

use Bungalows\services\TarifService;

$resultat = TarifService::calculerSejour(
    '2027-02-04',
    '2027-02-07',
    180000
);

echo "Nombre de nuits : " . $resultat['nuits'] . "\n";

echo "Détail des nuits :\n";

foreach ($resultat['detail'] as $nuit) {

    echo $nuit['date'] . " : "
        . $nuit['prix'] . " Ar"
        . " | Saison : " . $nuit['coefficient_saison']
        . " | Week-end : " . $nuit['coefficient_weekend']
        . "\n";
}

echo "Sous-total : " . $resultat['sous_total'] . " Ar\n";

echo "Haute saison : "
    . ($resultat['haute_saison'] ? 'Oui' : 'Non')
    . "\n";