<?php

namespace Bungalows\Service;

use Bungalows\Base;
use PDO;

class DisponibiliteService
{
    public static function reservationsChevaucheesPourDelai(
        int $idBungalow,
        string $arrivee,
        string $depart
    ) {
        $db = Base::ouvrir();
        $sql = "gi
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id_bungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart > :arrivee
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            ':id_bungalow' => $idBungalow,
            ':arrivee' => $arrivee,
            ':depart' => $depart
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
