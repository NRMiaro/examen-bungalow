<?php

namespace Bungalows\Services;

use Bungalows\Dates;

class DateService
{
    public static function checkDate(
        string $arriver,
        string $dateJour,
        string $depart
    ): array {

        $erreurs = [];

        $date_arriver = Dates::lire($arriver);
        $date_depart = Dates::lire($depart);
        $date_du_jour = Dates::lire($dateJour);

        if (
            $date_arriver === null ||
            $date_depart === null ||
            $date_du_jour === null
        ) {
            $erreurs[] = "Une ou plusieurs dates sont invalides.";
            return $erreurs;
        }

        if ($date_arriver < $date_du_jour) {
            $erreurs[] = "La date d'arrivée doit être aujourd'hui ou dans le futur.";
        }

        if ($date_depart <= $date_arriver) {
            $erreurs[] = "La date de départ doit être strictement après la date d'arrivée.";
        }

        return $erreurs;
    }

    public static function checkSejour(
        string $arriver,
        string $depart,
        int $adulte
    ): array {

        $erreurs = [];

        $nombre_sejour = Dates::ecartJours($arriver, $depart);

        if ($nombre_sejour >= 30 && $adulte == 0) {
            $erreurs[] = "Un séjour de 30 jours ou plus nécessite au moins un adulte.";
        }

        return $erreurs;
    }
}