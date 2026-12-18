# Journal de bord individuel

**Nom et prénom :** RALAIVAO Tiavina Ismael
**Numéro étudiant :** ETU004302
**Binôme avec :** ANDRIANOMENJANAHARY Fitia Manambina Luciano (ETU003881)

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
| 1 | 18/12 __:__ | 1 | Ajout de la validation de la demande R1/R3/R4 (`src/ValidationDemande.php`) |  | Cas 5 date invalide ; cas 6 départ = arrivée ; cas 7 > 30 nuits ; cas 8 arrivée passée | Date invalide renvoyée seule |
| 2 | 18/12 __:__ | 1 | Ajout des contrôles adulte/capacité/bungalow inexistant dans la validation |  | Cas 1 capacité 3>2 ; cas 3 capacité 5>4 ; cas 4 adulte manquant | Durée/adulte/capacité cumulables |
| 3 | 18/12 __:__ | 1 | Ajout de la route `POST /devis` dans `public/index.php` (validation + appel disponibilité) |  | Cas 2,12,14,15 : demande acceptable ; cas 9-11,13 : indisponible | Disponibilité vérifiée seulement si demande valide |
| 4 | 18/12 __:__ | 2 | Ajout des saisons et du prix nuit (R5, R6) dans `src/Tarif.php` |  | Vanille 180000 (04/02), 216000 (05/02 ven.), 324000 (16/07 ven.) | Arrondi entier `+5000/10000` |
| 5 | 18/12 __:__ | 2 | Ajout du séjour minimal R7 dans `src/Tarif.php` |  | 24→27/12 refus (5 nuits) ; 14→16/07 refus (3 nuits) ; 20→23/12 accepté | Règle Noël prioritaire sur haute saison |
| 6 | 18/12 __:__ | 2 | Intégration R7 dans `POST /devis` (refus R2/R7 cumulables) |  | Cas min séjour + indisponibilité vérifiés manuellement | R7 contrôlé seulement si demande valide |
| 7 | 18/12 __:__ | 3 | Ajout table de décision annulation dans `NOTES.md` (R13/R14) |  | 4 paliers vérifiés (normal / haute saison) | Seuils doublés si nuit d’arrivée en haute saison |
| 8 | 18/12 __:__ | 3 | Ajout de l’annulation (`src/Annulation.php`) : pénalité, remboursement, reste dû |  | Rakoto 27/12, 03/01, 05/01 : résultats conformes | Arrondi pénalité au plus proche (0,5 vers le haut) |
| 9 | 18/12 __:__ | 3 | Ajout route `POST /annuler/@id` + suppression logique (statut ANNULEE) |  | Haute saison 13/07, 28/07, 06/08, 07/08 + refus inconnue/déjà annulée/départ | Date annulation = date du jour du formulaire |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 |  | Vérifier la requête SQL unique (conflits réservation CONFIRMEE + fermeture) et le paramètre `ignorerReservationId` |  |
| 2 |  | Vérifier R9 (email normalisé, départ <= jour) et R12 (millier supérieur / net entier si < 7 jours) |  |
| 3 |  | Vérifier la réservation sûre (BEGIN IMMEDIATE / COMMIT / ROLLBACK) et la gestion des erreurs |  |

## Étiquettes de fin de niveau posées par moi


| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |0d89b63|
| 2 | `niveau-2` |4165ab7|
| 3 | `niveau-3` ||
