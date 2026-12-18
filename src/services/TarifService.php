<?php

declare(strict_types=1);

namespace Bungalows\Services;

use Bungalows\Dates;

class TarifService
{
    /**
     * Calculer le prix d'une seule nuit.
     */
    public static function calculerPrixNuit(
        int $prixBase,
        string $date
    ): int {

        if ($prixBase < 0) {
            throw new \InvalidArgumentException(
                "Le prix de base ne peut pas être négatif."
            );
        }

        // Récupérer les coefficients
        $coefSaison = SaisonService::coefficientSaison($date);

        $coefWeekend = WeekendService::coefficientWeekend($date);

        // Calculer le prix
        $numerateur = $prixBase * $coefSaison * $coefWeekend;

        // Arrondir au plus proche ariary
        return intdiv($numerateur + 5000, 10000);
    }

    /**
     * Calculer le tarif de toutes les nuits d'un séjour.
     */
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

        // Vérifier les dates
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

        // Récupérer toutes les nuits du séjour
        $listeNuits = Dates::nuits($arrivee, $depart);

        $detail = [];
        $sousTotal = 0;
        $hauteSaison = false;

        foreach ($listeNuits as $date) {

            // Récupérer les coefficients
            $coefSaison = SaisonService::coefficientSaison($date);

            $coefWeekend = WeekendService::coefficientWeekend($date);

            // Calculer le prix de la nuit
            $prix = self::calculerPrixNuit($prixBase, $date);

            // Ajouter les informations de la nuit
            $detail[] = [
                'date' => $date,
                'prix' => $prix,
                'coefficient_saison' => $coefSaison,
                'coefficient_weekend' => $coefWeekend
            ];

            // Ajouter au sous-total
            $sousTotal += $prix;

            // Vérifier la haute saison
            if ($coefSaison === 150) {
                $hauteSaison = true;
            }
        }

        // Déterminer la durée minimale du séjour
        $minimumNuits = SejourService::minimumNuits(
            $arrivee,
            $depart
        );

        // Vérifier si le séjour respecte le minimum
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