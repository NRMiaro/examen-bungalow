<?php

declare(strict_types=1);

namespace Bungalows\services;

use Bungalows\Base;
use Bungalows\Dates;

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

    /**
     * Compte les séjours terminés d'un client.
     *
     * Conditions :
     * - Email identique, sans tenir compte des majuscules.
     * - Espaces autour de l'email ignorés.
     * - Statut CONFIRMEE uniquement.
     * - Date de départ <= date du jour.
     */
    public static function compterSejoursTermines(
        string $email,
        string $dateJour
    ): int {

        $email = trim($email);

        if ($email === '') {
            throw new \InvalidArgumentException(
                "L'adresse email est obligatoire."
            );
        }

        if (Dates::lire($dateJour) === null) {
            throw new \InvalidArgumentException(
                "La date du jour est invalide."
            );
        }

        $db = Base::ouvrir();

        $sql = "SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(:email)
            AND statut = 'CONFIRMEE'
            AND depart <= :date_jour
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'email' => $email,
            'date_jour' => $dateJour
        ]);

        return (int) $stmt->fetchColumn();
    }

    public static function tauxFidelite(
        int $nombreSejours,
        bool $hauteSaison
    ): int {

        if ($nombreSejours < 0) {
            throw new \InvalidArgumentException(
                "Le nombre de séjours ne peut pas être négatif."
            );
        }

        // Aucune remise de fidélité en haute saison.
        if ($hauteSaison) {
            return 0;
        }

        if ($nombreSejours >= 5) {
            return 8;
        }

        if ($nombreSejours >= 2) {
            return 5;
        }

        return 0;
    }

    public static function calculerRemiseChoisie(
        int $sousTotal,
        int $tauxLongSejour,
        int $tauxFidelite
    ): array {

        if ($sousTotal < 0) {
            throw new \InvalidArgumentException(
                "Le sous-total ne peut pas être négatif."
            );
        }

        if (
            $tauxLongSejour < 0 || $tauxLongSejour > 100 ||
            $tauxFidelite < 0 || $tauxFidelite > 100
        ) {
            throw new \InvalidArgumentException(
                "Un taux de remise est invalide."
            );
        }

        if ($tauxLongSejour >= $tauxFidelite) {
            $type = 'LONG_SEJOUR';
            $taux = $tauxLongSejour;
        } else {
            $type = 'FIDELITE';
            $taux = $tauxFidelite;
        }

        $montantRemise = self::calculerRemise($sousTotal, $taux);
        $net = $sousTotal - $montantRemise;

        return [
            'type_remise' => $type,
            'taux' => $taux,
            'montant_remise' => $montantRemise,
            'sous_total' => $sousTotal,
            'net' => $net
        ];
    }
}
