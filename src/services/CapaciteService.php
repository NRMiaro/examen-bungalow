<?php

namespace Bungalows\Services;

use Bungalows\Base;
use PDO;

class CapaciteService
{
    public static function checkCapacite(
        int $nb_enfant,
        int $nb_adulte,
        int $id_bungalow
    ): array {

        $erreurs = [];

        // Calcul du nombre de personnes
        $nombre_personne = ceil($nb_adulte + ($nb_enfant / 2));

        $db = Base::ouvrir();

        $stmt = $db->prepare(
            'SELECT capacite FROM bungalow WHERE id = :id'
        );

        $stmt->execute(['id' => $id_bungalow]);

        $capacite = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifier si le bungalow existe
        if ($capacite === false) {
            $erreurs[] = "Le bungalow sélectionné n'existe pas.";
            return $erreurs;
        }

        // Vérifier la capacité
        if ($nombre_personne > $capacite['capacite']) {
            $erreurs[] = "Le nombre de personnes dépasse la capacité du bungalow.";
        }

        return $erreurs;
    }
}