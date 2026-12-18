    # Journal de bord individuel

**Nom et prénom :** NY RADO Andry Miaro
**Numéro étudiant :** ETU003913
**Binôme avec :** HERINANDRIANINA Izaia (ETU004044)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 13h08 | 1 | Création de la requête SQL pour compter les réservations chevauchantes | `1da81c1` | | Formater les dates avec `$date->format('Y-m-d')` |
| 2 | 18/12 13h41 | 1 | Message d'erreur si les dates choisies chevauchent des réservations confirmées | `7234885` | Oui | |
| 3 | 18/12 15h04 | 2 | Remise de longue durée (R8) et création de `RemiseService` | `a9cfadc` | Oui | |
| 4 | 18/12 15h15 | 2 | Comptage des séjours terminés et remise de fidélité (R9) | `1fa70fa` | Oui | |
| 5 | 18/12 15h18 | 2 | Choix de la remise la plus avantageuse, sans cumul (R10) | `3da77fb` | Oui | |
| 6 | 18/12 16h05 | 2 | Calcul de la taxe de séjour et du total (R11) | `d2462be` | Oui — cas de plus de 7 nuits coché dans B8 de `TODO-2.md` | |
| 7 | 18/12 16h05 | 2 | Calcul de l'acompte (R12) et intégration des calculs dans le devis | `d2462be` | Oui — cas d'arrivée à moins de 7 jours coché dans B8 de `TODO-2.md` | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | Relecture de la partie B par A cochée dans B8 de `TODO-2.md`; hash relu et remarque non consignés | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
