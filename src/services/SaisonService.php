<?php

declare(strict_types=1);

namespace Bungalows\Services;

class SaisonService
{
    public static function coefficientSaison(string $date): int
    {
        $dateObj = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (
            $dateObj === false ||
            $dateObj->format('Y-m-d') !== $date
        ) {
            throw new \InvalidArgumentException("Date invalide : $date");
        }

        $moisJour = $dateObj->format('m-d');

        if (
            ($moisJour >= '07-15' && $moisJour <= '09-15') ||
            ($moisJour >= '12-15' || $moisJour <= '01-05')
        ) {
            return 150;
        }

        if (
            ($moisJour >= '05-01' && $moisJour <= '07-14') ||
            ($moisJour >= '09-16' && $moisJour <= '11-30')
        ) {
            return 120;
        }

        return 100;
    }
}