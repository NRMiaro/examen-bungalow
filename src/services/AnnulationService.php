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
    public static function calculerPourcentagePenalite(
        int $joursAvant,
        bool $hauteSaison
    ): int {

        if ($hauteSaison) {
            if ($joursAvant >= 28) {
                return 0;
            }

            if ($joursAvant >= 14) {
                return 30;
            }

            if ($joursAvant >= 4) {
                return 70;
            }

            return 100;
        }

        if ($joursAvant >= 14) {
            return 0;
        }

        if ($joursAvant >= 7) {
            return 30;
        }

        if ($joursAvant >= 2) {
            return 70;
        }

        return 100;
    }

    public static function calculerMontants(
        int $montantNet,
        int $montantVerse,
        int $pourcentage
    ): array {

        if ($montantNet < 0 || $montantVerse < 0) {
            throw new \InvalidArgumentException(
                "Les montants ne peuvent pas être négatifs."
            );
        }

        if ($pourcentage < 0 || $pourcentage > 100) {
            throw new \InvalidArgumentException(
                "Le pourcentage doit être compris entre 0 et 100."
            );
        }

        $penalite = intdiv(
            ($montantNet * $pourcentage) + 50,
            100
        );

        $remboursement = max(
            0,
            $montantVerse - $penalite
        );

        $resteDu = max(
            0,
            $penalite - $montantVerse
        );

        return [
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu
        ];
    }
    public static function calculerAnnulation(
        string $dateAnnulation,
        string $dateArrivee,
        int $montantNet,
        int $montantVerse,
        bool $hauteSaison
    ): array {

        $joursAvant = self::joursAvantArrivee(
            $dateAnnulation,
            $dateArrivee
        );

        $pourcentage = self::calculerPourcentagePenalite(
            $joursAvant,
            $hauteSaison
        );

        $montants = self::calculerMontants(
            $montantNet,
            $montantVerse,
            $pourcentage
        );

        return [
            'jours_avant' => $joursAvant,
            'haute_saison' => $hauteSaison,
            'pourcentage_penalite' => $pourcentage,
            'penalite' => $montants['penalite'],
            'remboursement' => $montants['remboursement'],
            'reste_du' => $montants['reste_du']
        ];
    }
}