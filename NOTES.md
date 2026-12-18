# Notes du binôme

**Binôme :** HERINANDRIANINA Izaia et NY RADO Andry Miaro
**Groupe / classe :** B / P18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 14 ou plus | 0 % | 28 ou plus : 0 % |
| 7 à 13 | 30 % | 14 à 27 : 30 % |
| 2 à 6 | 70 % | 4 à 13 : 70 % |
| 0 ou 1, ou arrivée dépassée | 100 % | 0 à 3, ou arrivée dépassée : 100 % |

## Réponses aux questions

1. Il faut que les deux conditions soient vraies :
    La réservation existante commence avant le départ demandé.
    La réservation existante se termine après l'arrivée demandée.
2. Parce que le jour du départ n'est pas une nuit réservée. Le client part le jour donne, donc il est libre ce jour.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
