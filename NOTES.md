# Notes du binôme

**Binôme :** HERINANDRIANINA Izaia et NY RADO Andry Miaro
**Groupe / classe :** B / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | HERINANDRIANINA Izaia : validations (R1, R3, R4) | NY RADO Andry Miaro : disponibilité (R2) |
| 2 | HERINANDRIANINA Izaia : saisons, tarifs et séjour minimal (R5 à R7) | NY RADO Andry Miaro : remises, taxe et acompte (R8 à R12) |
| 3 | HERINANDRIANINA Izaia : annulation (R13, R14) | NY RADO Andry Miaro : réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune :

- `Base` : ouvre la base SQLite, charge le schéma et les données de départ.
- `Dates` : valide, compare et manipule les dates; énumère les nuits d'un séjour.
- `DateService` : vérifie les dates de la demande et les limites de durée.
- `CapaciteService` : vérifie que le nombre d'adultes et d'enfants respecte la capacité.
- `DisponibiliteService` : compte les réservations qui chevauchent la période demandée.
- `SaisonService` : retourne le coefficient de saison pour une nuit.
- `WeekendService` : retourne le coefficient appliqué aux nuits du vendredi et du samedi.
- `SejourService` : détermine et vérifie le nombre minimal de nuits.
- `TarifService` : calcule le prix de chaque nuit et le sous-total du séjour.
- `RemiseService` : calcule les remises, la taxe de séjour et l'acompte.
- `AnnulationService` : calcule le délai, le pourcentage de pénalité, le remboursement et le reste dû.
- `ReservationModel` : ébauche de modèle recevant une connexion PDO; les opérations métier restent à compléter.
- `DevisController` : ébauche de contrôleur pour le devis; la méthode `calculer()` reste à compléter.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | Date impossible, par exemple le 30 février | Refuser la demande; ne pas laisser PHP normaliser la date | Essai manuel avec `2027-02-30`, qui doit être refusé |
| 2 | R2 | Une réservation se termine le jour où la suivante commence | Accepter : aucune nuit n'est commune | Comparer les périodes `10–12` et `12–14 janvier`; vérifier aussi un vrai chevauchement |
| 3 | R3 | Capacité atteinte exactement, puis dépassée d'une place | Accepter la limite exacte; refuser dès qu'elle est dépassée; deux enfants comptent pour une place | Essais manuels à la capacité maximale et avec un adulte ou enfant supplémentaire |
| 4 | R5–R6 | Nuit du vendredi en haute saison | Multiplier les coefficients : Vanille à 180 000 Ar donne 324 000 Ar le vendredi 16 juillet | Jeu d'essai des prix par nuit dans l'énoncé |
| 5 | R7 | Séjour qui touche la période du 24 décembre au 1er janvier | Exiger 5 nuits; 4 nuits sont refusées, 5 acceptées | Tester Vanille du 24 au 28 décembre (refus), puis du 24 au 29 (accepté) |
| 6 | R9–R10 | Client fidèle en haute saison, ou deux remises possibles | En haute saison, la fidélité n'est pas applicable; sinon, retenir le taux le plus élevé sans cumuler | Comparer les exemples C et E du jeu d'essai du niveau 2 |
| 7 | R11–R12 | Séjour de plus de 7 nuits et arrivée à moins de 7 jours | Taxer au plus 7 nuits; exiger le net entier si l'arrivée est dans moins de 7 jours | Exemple F pour la taxe; exemple G pour l'acompte |
| 8 | R13–R14 | Annulation près d'un seuil, avec arrivée en haute saison | Appliquer les seuils doublés selon la saison de la nuit d'arrivée; calculer les montants à partir du net | Tester 14 puis 13 jours hors haute saison, et 13 jours pour une arrivée le 15 juillet |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | 28 ou plus : 0 % |
| 7 à 13 | 30 % | 14 à 27 : 30 % |
| 2 à 6 | 70 % | 4 à 13 : 70 % |
| 0 ou 1, ou arrivée dépassée | 100 % | 0 à 3, ou arrivée dépassée : 100 % |

La pénalité est calculée sur le net et arrondie à l'ariary le plus proche (0,5 vers le haut). Le remboursement vaut `max(0, montant versé - pénalité)` et le reste dû vaut `max(0, pénalité - montant versé)`. Pour R14, seule la nuit d'arrivée détermine si les seuils sont doublés.

## Réponses aux questions

1. Il y a chevauchement si les deux conditions sont vraies : l'arrivée existante est avant le départ demandé **et** le départ existant est après l'arrivée demandée. Formellement : `arrivee_existante < depart_demande && depart_existant > arrivee_demandee`.
2. Le jour du départ n'est pas une nuit réservée. Par exemple, un client quitte le bungalow le 12 janvier au matin et le suivant arrive le 12 janvier plus tard dans la journée : ils ne partagent aucune nuit.
3. Dans l'exemple C, la remise de fidélité existe, mais elle n'est pas cumulable avec la remise de longue durée; on retient donc la plus forte, 10 %. Dans l'exemple E, la fidélité est non applicable, car le séjour comprend une nuit de haute saison.
4. La taxe est plafonnée aux 7 premières nuits : `2 adultes × 7 nuits × 2 000 Ar = 28 000 Ar`. Les enfants ne sont pas taxés.
5. Pour une arrivée le 14 juillet, les seuils normaux s'appliquent : 13 jours avant donne 30 %. Pour une arrivée le 15 juillet, la nuit d'arrivée est en haute saison; les seuils sont doublés et 13 jours avant correspond au palier de 70 %.
6. Supprimer la réservation ferait perdre son historique, notamment le fait qu'elle a été annulée et les montants associés. La gérante perdrait aussi la trace du montant versé et du remboursement ou du reste dû.
7. Sans verrou, les deux clients peuvent vérifier à tour de rôle que le bungalow est libre avant que l'un ou l'autre n'insère : les deux voient alors une disponibilité et créent un doublon. `BEGIN IMMEDIATE` prend le verrou d'écriture avant la vérification; la seconde transaction ne peut pas faire son contrôle sur l'ancien état et, une fois la première terminée, doit constater que le bungalow est occupé.

## Bogue le plus instructif

Le contrôle de disponibilité provoquait une erreur lors de la requête SQL.
La fonction recevait des dates sous forme d'objets, alors que la requête attendait des chaînes.
J'ai corrigé le problème en formatant les dates en `Y-m-d` avant de les transmettre à PDO.
Pour contrôler le résultat, il faut tester un vrai chevauchement et une arrivée le jour d'un départ.
Cela rappelle de vérifier le format des valeurs à chaque frontière entre PHP et la base.
