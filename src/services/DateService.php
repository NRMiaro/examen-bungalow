<?php
 namespace Bungalows\Services;

 use Bungalows\Dates;

 class DateService{
    public static function checkDate(string $arriver, string $dateJour, string $depart):bool{
       $date_arriver = Dates::lire($arriver);
       $date_depart = Dates::lire($depart);
       $date_du_jour = Dates::lire($dateJour);
               if (
            $date_arriver === null ||
            $date_depart === null ||
            $date_du_jour === null
        ) {
            echo "Une ou plusieurs dates sont invalides.";
            return false;
        }
       if ($date_arriver < $date_du_jour) {
            echo 'La date d arriver doit etre today ou dans le futur';
            return false;
       }
       if ($date_depart <= $date_arriver) {
            echo 'la date de depart doit etre strictement apres la date d arriver';
            return false;
       }
       return true;
    }
    public static function checkSejour(string $arriver,string $depart,int $adulte):bool{
        $nombre_sejour = (int) Dates::ecartJours($depart,$arriver);

        if ($nombre_sejour >= 30 && $adulte == 0) {
            echo 'Un sejour plus de 30 jours necessite au moins un adulte';
            return false;
        }
        return true;
    }
 }
?>