<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;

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

        return intdiv($numerateur + 5000, 10000);
    }

    public static function calculerSejour(
        string $arrivee,
        string $depart,
        int $prixBase
    ): array {

        if ($prixBase < 0) {
            throw new \InvalidArgumentException(
                "Le prix de base ne peut pas être négatif."
            );
        }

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

        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;

        foreach ($listeNuits as $date) {

            $coefSaison = SaisonService::coefficientSaison($date);

            $coefWeekend = WeekendService::coefficientWeekend($date);

            $prix = self::calculerPrixNuit($prixBase, $date);

            $detail[] = [
                'date' => $date,
                'prix' => $prix,
                'coefficient_saison' => $coefSaison,
                'coefficient_weekend' => $coefWeekend
            ];

            $sousTotal += $prix;

            if ($coefSaison === 150) {
                $hauteSaison = true;
            }
        }

        $minimumNuits = SejourService::minimumNuits(
            $arrivee,
            $depart
        );

        $reservable = count($listeNuits) >= $minimumNuits;

        return [
            'nuits' => count($listeNuits),
            'detail' => $detail,
            'sous_total' => $sousTotal,
            'haute_saison' => $hauteSaison,
            'minimum_nuits' => $minimumNuits,
            'reservable' => $reservable
        ];
    }
}