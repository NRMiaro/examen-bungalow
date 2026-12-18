<?php

declare(strict_types=1);

namespace Bungalows\services;

class TarifService
{
    public static function calculerPrixNuit(
        int $prixBase,
        string $date
    ): int {

        if ($prixBase < 0) {
            throw new \InvalidArgumentException(
                "Le prix de base ne peut pas être négatif."
            );
        }
        $coefSaison = SaisonService::coefficientSaison($date);

        $coefWeekend = WeekendService::coefficientWeekend($date);

        $numerateur = $prixBase * $coefSaison * $coefWeekend;

        $prix = intdiv($numerateur + 5000, 10000);

        return $prix;
    }
}