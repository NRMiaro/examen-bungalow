<?php
 namespace Bungalows\services;

 use Bungalows\Base;
 use PDO;
 class CapaciteService{
    public static function checkCapacite(int $nb_enfant ,int $nb_adulte,int $id_bungalow): bool{
        $nombre_personne = ceil( $nb_adulte +( $nb_enfant/2)) ;
        $db = Base::ouvrir();

        $stmt = $db->prepare('SELECT capacite FROM bungalow WHERE id = :id');
        $stmt->execute(['id'=> $id_bungalow]);

        $capacite = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($nombre_personne > $capacite['capacite']) {
            echo 'Le nombre de personne depasse la capacite du bungalow';
            return false;
        }

        return true;
    }

    
 }
?>