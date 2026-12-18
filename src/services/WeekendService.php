<?php

declare(strict_types=1);

namespace Bungalows\Services;

class WeekendService
{
    public static function coefficientWeekend(string $date): int
    {
        $dateObj = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if (
            $dateObj === false ||
            $dateObj->format('Y-m-d') !== $date
        ) {
            throw new \InvalidArgumentException("Date invalide : $date");
        }

        $jour = (int) $dateObj->format('N');

        if ($jour === 5 || $jour === 6) {
            return 120;
        }

        return 100;
    }
}