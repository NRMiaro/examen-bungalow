<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../php-error.log');

error_reporting(E_ALL);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\services\CapaciteService;
use Bungalows\services\DateService;
use Bungalows\Dates;
use Bungalows\Service\DisponibiliteService;
use Bungalows\services\TarifService;
use Bungalows\services\RemiseService;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'jour' => (string) $d->jour,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn() => page());
Flight::route('POST /devis', function () {
    try {
        $data = demande();

        // Affichage centralisé des erreurs
        $refuser = fn(array $erreurs) => page([
            'saisie' => $data,
            'resultat' => ['erreurs' => $erreurs]
        ]);

        // 1. Validations
        $erreurs = [
            ...DateService::checkDate($data['arrivee'], $data['jour'], $data['depart']),
            ...CapaciteService::checkCapacite(
                $data['enfants'],
                $data['adultes'],
                $data['id_bungalow']
            )
        ];

        if (empty($erreurs)) {
            $erreurs = DateService::checkSejour(
                $data['arrivee'],
                $data['depart'],
                $data['adultes']
            );
        }

        if (!empty($erreurs)) {
            $refuser($erreurs);
            return;
        }

        // 2. Vérifier la disponibilité
        $conflits = DisponibiliteService::reservationsChevaucheesPourDelai(
            $data['id_bungalow'],
            $data['arrivee'],
            $data['depart']
        );

        if ($conflits > 0) {
            $refuser(['Le bungalow est indisponible pour la durée demandée.']);
            return;
        }

        // 3. Récupérer le prix de base
        $db = Base::ouvrir();
        $stmt = $db->prepare('SELECT prix_base FROM bungalow WHERE id = ?');
        $stmt->execute([$data['id_bungalow']]);
        $prixBase = $stmt->fetchColumn();

        if ($prixBase === false) {
            $refuser(['Bungalow introuvable.']);
            return;
        }

        // 4. Calculer le tarif et vérifier la durée minimale
        $tarif = TarifService::calculerSejour(
            $data['arrivee'],
            $data['depart'],
            (int) $prixBase
        );

        if (!$tarif['reservable']) {
            $refuser(["Séjour trop court : minimum {$tarif['minimum_nuits']} nuits."]);
            return;
        }

        // 5. Calculer les remises R8, R9 et R10
        $remise = RemiseService::calculerRemiseChoisie(
            $tarif['sous_total'],
            RemiseService::tauxLongSejour($tarif['nuits']),
            RemiseService::tauxFidelite(
                RemiseService::compterSejoursTermines($data['email'], $data['jour']),
                $tarif['haute_saison']
            )
        );

        // 6. Calculer taxe et acompte R11 et R12
        $taxe = RemiseService::calculerTaxe($data['adultes'], $tarif['nuits']);
        $total = $remise['net'] + $taxe;

        $acompte = RemiseService::calculerAcompte(
            $remise['net'],
            $data['arrivee'],
            $data['jour']
        );

        // 7. Préparer l'affichage
        $lignes = [
            ['Nombre de nuits', $tarif['nuits']],
            ['Sous-total', $tarif['sous_total']],
            ['Remise retenue', $remise['type_remise']],
            ['Taux de remise', $remise['taux'] . ' %'],
            ['Montant de la remise', $remise['montant_remise']],
            ['Net après remise', $remise['net']],
            ['Taxe touristique', $taxe],
            ['Total du séjour', $total],
            ['Acompte à verser', $acompte]
        ];

        $detail = array_map(
            fn($nuit) => [$nuit['date'], $nuit['prix']],
            $tarif['detail']
        );

        page([
            'saisie' => $data,
            'resultat' => [
                'lignes' => $lignes,
                'detail' => $detail,
                'reservable' => true
            ]
        ]);
    } catch (\Throwable $e) {
        echo '<pre>';
        echo get_class($e) . "\n";
        echo $e->getMessage() . "\n";
        echo $e->getFile() . ':' . $e->getLine() . "\n";
        echo $e->getTraceAsString();
        echo '</pre>';
    }
});
// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
