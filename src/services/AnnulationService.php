<?php

declare(strict_types=1);

namespace Bungalows\services;

use Bungalows\Dates;

class AnnulationService
{
 
    public static function joursAvantArrivee(
        string $dateAnnulation,
        string $dateArrivee
    ): int {

        if (
            Dates::lire($dateAnnulation) === null ||
            Dates::lire($dateArrivee) === null
        ) {
            throw new \InvalidArgumentException(
                "Une date fournie est invalide."
            );
        }

        return Dates::ecartJours(
            $dateAnnulation,
            $dateArrivee
        );
    }
}