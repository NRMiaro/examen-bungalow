# TODO — Niveau 2 : Tarification

## Phase 0 — Préparation commune

- [x] Relire les exigences R5 à R12.
- [x] Se mettre d'accord sur les noms des méthodes.
- [x] Se mettre d'accord sur le format des données échangées entre A et B.
- [x] Décider où seront placées les classes métier dans `src/`.
- [x] Vérifier que les deux personnes comprennent l'ordre des calculs.

### Contrat entre A et B

La personne A doit fournir :

- La liste des nuits du séjour.
- Le prix calculé pour chaque nuit.
- Le coefficient de saison de chaque nuit.
- Le nombre total de nuits.
- Une indication permettant de savoir si au moins une nuit est en haute saison.
- La durée minimale exigée pour le séjour.

La personne B doit pouvoir utiliser ces informations sans refaire les calculs de saison et de week-end.

---

# PARTIE A — Saisons, week-end et séjour minimal

## A1 — Déterminer la saison d'une nuit (R5)

- [x] Créer une méthode qui reçoit une date au format `AAAA-MM-JJ`.
- [x] Déterminer si cette date appartient à la basse, moyenne ou haute saison.
- [x] Retourner le coefficient correspondant.

Coefficients :

| Saison | Coefficient |
|---|---:|
| Basse | 100 |
| Moyenne | 120 |
| Haute | 150 |

Attention aux changements d'année :

- Haute saison : 15 juillet → 15 septembre.
- Haute saison : 15 décembre → 5 janvier.
- Moyenne saison : 1er mai → 14 juillet.
- Moyenne saison : 16 septembre → 30 novembre.
- Basse saison : toutes les autres dates.

**Tests à réaliser :**

- [x] 2027-01-05 : haute saison.
- [x] 2027-01-06 : basse saison.
- [x] 2027-05-01 : moyenne saison.
- [x] 2027-07-14 : moyenne saison.
- [x] 2027-07-15 : haute saison.
- [x] 2027-09-15 : haute saison.
- [x] 2027-09-16 : moyenne saison.
- [x] 2027-12-15 : haute saison.
- [x] 2027-12-24 : haute saison.

## A2 — Déterminer la majoration du week-end (R6)

- [ ] Créer une méthode qui reçoit une date.
- [ ] Déterminer si elle correspond à un vendredi ou un samedi.
- [ ] Retourner le coefficient 120 pour ces deux jours.
- [ ] Retourner 100 pour les autres jours.

**Tests à réaliser :**

- [ ] Jeudi : coefficient 100.
- [ ] Vendredi : coefficient 120.
- [ ] Samedi : coefficient 120.
- [ ] Dimanche : coefficient 100.

## A3 — Calculer le prix d'une nuit (R6)

- [ ] Récupérer le prix de base du bungalow.
- [ ] Récupérer le coefficient de saison.
- [ ] Récupérer le coefficient du week-end.
- [ ] Calculer le prix de la nuit.
- [ ] Effectuer l'arrondi à l'ariary le plus proche, avec 0,5 vers le haut.
- [ ] Ne pas utiliser de `float`.

Formule :

```text
prix = base × saison × week-end / 10 000
```

**Tests à réaliser avec Vanille (180 000 Ar) :**

| Nuit | Calcul | Résultat |
|---|---|---:|
| Jeudi 4 février 2027 | 180 000 × 100 × 100 / 10 000 | 180 000 Ar |
| Vendredi 5 février 2027 | 180 000 × 100 × 120 / 10 000 | 216 000 Ar |
| Vendredi 16 juillet 2027 | 180 000 × 150 × 120 / 10 000 | 324 000 Ar |

## A4 — Calculer le prix de toutes les nuits

- [ ] Utiliser `Dates::nuits()` pour obtenir les nuits du séjour.
- [ ] Parcourir les nuits.
- [ ] Calculer le prix de chaque nuit avec A3.
- [ ] Construire un détail nuit par nuit.
- [ ] Additionner les prix pour obtenir le sous-total.
- [ ] Déterminer si au moins une nuit est en haute saison.

Exemple de structure de résultat à convenir avec B :

```php
[
    'nuits' => 3,
    'detail' => [
        ['date' => '2027-02-04', 'prix' => 180000],
        ['date' => '2027-02-05', 'prix' => 216000],
        ['date' => '2027-02-06', 'prix' => 216000],
    ],
    'sous_total' => 612000,
    'haute_saison' => false
]
```

Cette structure est une proposition de contrat entre A et B.

## A5 — Déterminer le séjour minimal (R7)

- [ ] Vérifier si au moins une nuit est comprise entre le 24 décembre et le 1er janvier inclus.
- [ ] Si oui, imposer 5 nuits minimum.
- [ ] Sinon, vérifier si au moins une nuit est en haute saison.
- [ ] Si oui, imposer 3 nuits minimum.
- [ ] Sinon, imposer 1 nuit minimum.
- [ ] Comparer le nombre réel de nuits au minimum exigé.
- [ ] Retourner un refus compréhensible si le séjour est trop court.

Attention : il faut examiner les nuits, pas simplement les dates d'arrivée et de départ.

**Tests à réaliser :**

- [ ] 24 → 27 décembre : refus, 3 nuits au lieu de 5.
- [ ] 14 → 16 juillet : refus, 2 nuits au lieu de 3.
- [ ] 20 → 23 décembre : accepté, 3 nuits et aucune nuit entre le 24 décembre et le 1er janvier.

## A6 — Intégration et validation de la partie A

- [ ] Faire relire les méthodes par B.
- [ ] Vérifier les dates qui traversent un changement d'année.
- [ ] Vérifier les prix de nuitée fournis dans le sujet.
- [ ] Fournir à B le résultat détaillé du calcul.
- [ ] Faire un commit : `Calcul des tarifs saisonniers et du week-end`.

---

# PARTIE B — Remises, taxe et acompte

## B1 — Remise de longue durée (R8)

- [ ] Récupérer le nombre de nuits.
- [ ] Déterminer le pourcentage de remise.

| Nombre de nuits | Remise |
|---|---:|
| Moins de 7 | 0 % |
| De 7 à 13 | 10 % |
| 14 ou plus | 15 % |

- [ ] Calculer la remise en ariary.
- [ ] Appliquer l'arrondi à l'ariary le plus proche.

Formule :

```text
remise = sous_total × pourcentage / 100
```

## B2 — Compter les séjours terminés d'un client (R9)

- [ ] Créer une méthode qui reçoit le courriel et la date du jour.
- [ ] Rechercher les réservations du client dans SQLite.
- [ ] Ignorer les espaces autour du courriel.
- [ ] Ignorer les différences de majuscules et minuscules.
- [ ] Compter uniquement les réservations `CONFIRMEE`.
- [ ] Compter uniquement celles dont le départ est inférieur ou égal à la date du jour.
- [ ] Ne pas compter les séjours futurs.
- [ ] Ne pas compter les séjours annulés.

Le nombre obtenu détermine la remise :

| Séjours terminés | Remise |
|---|---:|
| 0 ou 1 | 0 % |
| 2 à 4 | 5 % |
| 5 ou plus | 8 % |

## B3 — Déterminer si la fidélité est applicable (R9)

- [ ] Récupérer l'indication de haute saison fournie par A.
- [ ] Si au moins une nuit est en haute saison, désactiver la remise de fidélité.
- [ ] Sinon, appliquer le pourcentage correspondant au nombre de séjours terminés.

Attention : une remise peut être connue, mais ne pas être applicable au séjour demandé.

## B4 — Choisir la remise finale (R10)

- [ ] Comparer la remise de longue durée et la remise de fidélité.
- [ ] Ne jamais additionner les deux pourcentages.
- [ ] Retenir le pourcentage le plus élevé.
- [ ] En cas d'égalité, choisir la remise de longue durée.
- [ ] Calculer le montant de la remise.
- [ ] Calculer le net.

Formule :

```text
net = sous_total - remise
```

## B5 — Calculer la taxe de séjour (R11)

- [ ] Récupérer le nombre d'adultes.
- [ ] Déterminer le nombre de nuits taxables.
- [ ] Limiter ce nombre à 7 nuits maximum.
- [ ] Calculer 2 000 Ar par adulte et par nuit.
- [ ] Ne pas compter les enfants.
- [ ] Ne pas appliquer de remise sur la taxe.

Formule :

```text
taxe = adultes × min(nombre_de_nuits, 7) × 2000
```

## B6 — Calculer le total (R11)

- [ ] Additionner le net et la taxe.

Formule :

```text
total = net + taxe
```

Attention : la taxe est payée sur place. Elle ne doit pas être intégrée au calcul de l'acompte.

## B7 — Calculer l'acompte (R12)

- [ ] Calculer le nombre de jours entre la date du jour et l'arrivée.
- [ ] Si l'arrivée est dans moins de 7 jours, exiger le net entier.
- [ ] Sinon, calculer 30 % du net.
- [ ] Arrondir au millier d'ariary supérieur.
- [ ] Ne jamais dépasser le net.

Formule de départ :

```text
acompte = 30 % du net
```

L'arrondi se fait ensuite au millier supérieur.

Exemple :

```text
30 % de 1 198 800 = 359 640
Acompte arrondi = 360 000 Ar
```

## B8 — Intégration et validation de la partie B

- [ ] Vérifier les calculs de remise.
- [ ] Vérifier les clients inconnus.
- [ ] Vérifier les clients fidèles.
- [ ] Vérifier les séjours en haute saison.
- [ ] Vérifier la taxe sur les séjours de plus de 7 nuits.
- [ ] Vérifier les acomptes lorsque l'arrivée est dans moins de 7 jours.
- [ ] Faire relire le code par A.
- [ ] Faire un commit : `Ajout des remises, taxes et acomptes`.

---

# PHASE FINALE — Intégration commune

- [ ] Réunir les méthodes de A et B.
- [ ] Intégrer les calculs dans la route `POST /devis`.
- [ ] Vérifier que les refus du niveau 1 empêchent le calcul du devis.
- [ ] Afficher le nombre de nuits.
- [ ] Afficher le détail nuit par nuit.
- [ ] Afficher le sous-total.
- [ ] Afficher le type et le pourcentage de remise.
- [ ] Afficher le net.
- [ ] Afficher la taxe.
- [ ] Afficher le total.
- [ ] Afficher l'acompte.
- [ ] Conserver les données saisies dans le formulaire après le devis.
- [ ] Exécuter tous les jeux d'essai du sujet.
- [ ] Vérifier les arrondis et les cas limites.
- [ ] Mettre à jour `NOTES.md`.
- [ ] Effectuer une relecture croisée.
- [ ] Poser l'étiquette Git `niveau-2`.
- [ ] Pousser les commits et l'étiquette sur le dépôt distant.