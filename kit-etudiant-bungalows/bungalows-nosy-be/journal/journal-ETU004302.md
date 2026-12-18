# Journal de bord individuel

**Nom et prénom :** ANDRIANOMENJANAHARY Fitia Manambina Luciano
**Numéro étudiant :** ETU004302
**Binôme avec :** RALAIVAO Tiavina Ismael (ETU003881)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 14:30 | 1 | Ajout de la validation de la demande R1/R3/R4 (`src/ValidationDemande.php`) |  | Cas 5 date invalide ; cas 6 départ = arrivée ; cas 7 > 30 nuits ; cas 8 arrivée passée | Date invalide renvoyée seule |
| 2 | 18/12 14:45 | 1 | Ajout des contrôles adulte/capacité/bungalow inexistant dans la validation |  | Cas 1 capacité 3>2 ; cas 3 capacité 5>4 ; cas 4 adulte manquant | Durée/adulte/capacité cumulables |
| 3 | 18/12 15:00 | 1 | Ajout de la route `POST /devis` dans `public/index.php` (validation + appel disponibilité) |  | Cas 2,12,14,15 : demande acceptable ; cas 9-11,13 : indisponible | Disponibilité vérifiée seulement si demande valide |
| 4 | 18/12 16:00 | 2 | Ajout des saisons et du prix nuit (R5, R6) dans `src/Tarif.php` |  | Vanille 180000 (04/02), 216000 (05/02 ven.), 324000 (16/07 ven.) | Arrondi entier `+5000/10000` |
| 5 | 18/12 16:20 | 2 | Ajout du séjour minimal R7 dans `src/Tarif.php` |  | 24→27/12 refus (5 nuits) ; 14→16/07 refus (3 nuits) ; 20→23/12 accepté | Règle Noël prioritaire sur haute saison |
| 6 | 18/12 16:40 | 2 | Intégration R7 dans `POST /devis` (refus R2/R7 cumulables) |  | Cas min séjour + indisponibilité vérifiés manuellement | R7 contrôlé seulement si demande valide |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |  | Vérifier la requête SQL unique (conflits réservation CONFIRMEE + fermeture) et le paramètre `ignorerReservationId` |  |
| 2 |  | Vérifier R9 (email normalisé, départ <= jour) et R12 (millier supérieur / net entier si < 7 jours) |  |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |  |
| 2 | `niveau-2` |  |
| 3 | `niveau-3` | |
