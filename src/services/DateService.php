<?php
 namespace Bungalows\Services;

 use Bungalows\Dates;

 class DateService{
    public static function checkDate(string $arriver, string $dateJour, string $depart):bool{
       $date_arriver = Dates::lire($arriver);
       $date_depart = Dates::lire($depart);
       $date_du_jour = Dates::lire($dateJour);
       if ($date_arriver < $date_du_jour) {
            echo 'La date d arriver doit etre ajourd hui ou dans le futur';
            return false;
       }
       if ($date_depart <= $date_arriver) {
            echo 'la date de depart doit etre strictement apres la date d arriver';
            return false;
       }
       return true;
    }
 }
?>