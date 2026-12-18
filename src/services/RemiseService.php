<?php

declare(strict_types=1);

namespace Bungalows\services;

class RemiseService
{
    /*
     * Détermine le taux de remise selon le nombre de nuits.
     * Moins de 7 nuits : 0 %
     * De 7 a 13 nuits : 10 %
     * 14 nuits ou plus : 15 %
     */
    public static function tauxLongSejour(int $nombreNuits): int
    {
        if ($nombreNuits < 0) {
            throw new \InvalidArgumentException(
                "Le nombre de nuits ne peut pas être négatif."
            );
        }

        if ($nombreNuits >= 14) {
            return 15;
        }

        if ($nombreNuits >= 7) {
            return 10;
        }

        return 0;
    }

    public static function calculerRemise(
        int $sousTotal,
        int $pourcentage
    ): int {
        if (
            $sousTotal < 0 ||
            $pourcentage < 0 ||
            $pourcentage > 100
        ) {
            throw new \InvalidArgumentException(
                "Le sous-total ou le pourcentage est invalide."
            );
        }

        return intdiv($sousTotal * $pourcentage + 50, 100);
    }
}
