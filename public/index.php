<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

declare(strict_types=1);
// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\services\CapaciteService;
use Bungalows\services\DateService;
use Bungalows\Dates;
use Bungalows\Service\DisponibiliteService;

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

Flight::route('GET /', fn () => page());
Flight::route('POST /devis', function () {

    $data = demande();
    $erreurs = [];

    $erreurs = array_merge(
        $erreurs,
        DateService::checkDate(
            $data['arrivee'],
            $data['jour'],
            $data['depart']
        )
    );

    $erreurs = array_merge(
        $erreurs,
        CapaciteService::checkCapacite(
            $data['enfants'],
            $data['adultes'],
            $data['id_bungalow']
        )
    );

    if (empty($erreurs)) {
        $erreurs = array_merge(
            $erreurs,
            DateService::checkSejour(
                $data['arrivee'],
                $data['depart'],
                $data['adultes']
            )
        );
    }

    if (!empty($erreurs)) {
        page([
            'saisie' => $data,
            'resultat' => [
                'erreurs' => $erreurs
            ]
        ]);
        return;
    }

    $arrivee = Dates::lire($data['arrivee']);
    $depart = Dates::lire($data['depart']);

    $nombreConflits = DisponibiliteService::reservationsChevaucheesPourDelai(
        $data['id_bungalow'],
        $arrivee->format('Y-m-d'),
        $depart->format('Y-m-d')
    );

    if ($nombreConflits !== 0) {
        $erreurs[] = 'Le bungalow est indisponible pour la durée demandée.';
    }

    if (!empty($erreurs)) {
        page([
            'saisie' => $data,
            'resultat' => [
                'erreurs' => $erreurs
            ]
        ]);
        return;
    }

    page([
        'saisie' => $data,
        'message' => [
            'type' => 'ok',
            'texte' => 'Toutes les vérifications sont réussies !'
        ]
    ]);

});
// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /devis          calcule et affiche le devis, ou les refus
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

Flight::start();
