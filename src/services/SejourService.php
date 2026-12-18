<?php

declare(strict_types=1);

namespace Bungalows\services;

use Bungalows\Dates;

class SejourService
{
    public static function minimumNuits(
        string $arrivee,
        string $depart
    ): int {

        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        if (
            $dateArrivee === null ||
            $dateDepart === null ||
            $dateDepart <= $dateArrivee
        ) {
            throw new \InvalidArgumentException(
                "Les dates du séjour sont invalides."
            );
        }

        $listeNuits = Dates::nuits($arrivee, $depart);

        $minimum = 1;

        foreach ($listeNuits as $date) {

            $moisJour = substr($date, 5);

            // Période spéciale : 24 décembre au 1er janvier
            if (
                $moisJour >= '12-24' ||
                $moisJour <= '01-01'
            ) {
                return 5;
            }

            // Haute saison
            if (
                SaisonService::coefficientSaison($date) === 150
            ) {
                $minimum = 3;
            }
        }

        return $minimum;
    }

    public static function verifierMinimum(
        string $arrivee,
        string $depart
    ): array {

        $minimum = self::minimumNuits($arrivee, $depart);

        $nombreNuits = count(Dates::nuits($arrivee, $depart));

        if ($nombreNuits < $minimum) {
            return [
                'valide' => false,
                'minimum_nuits' => $minimum,
                'nombre_nuits' => $nombreNuits,
                'erreur' => "Ce séjour nécessite au minimum $minimum nuits."
            ];
        }

        return [
            'valide' => true,
            'minimum_nuits' => $minimum,
            'nombre_nuits' => $nombreNuits,
            'erreur' => null
        ];
    }
}