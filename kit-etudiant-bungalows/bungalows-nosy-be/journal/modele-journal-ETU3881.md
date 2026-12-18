# Journal de bord individuel

**Nom et prénom :** ANDRIANOMENJANAHARY Fitia Manambina Luciano
**Numéro étudiant :** ETU003881
**Binôme avec :** RALAIVAO Tiavina Ismael (ETU004302)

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
| 1 | 18/12 13h00 | 1 | Disponibilité (R2) : requête SQL de conflit + paramètre ignorer réservation | `55b268b` | Ylang 14→16/01/2027 refus ; Ylang 16→18/01/2027 accepté ; Vanille fermeture 02→04/03 refus, arrivée 08/03 accepté | 1 seule requête (COUNT réservations CONFIRMEE + fermetures), sans boucle PHP |
| 2 | 18/12 13:15 | 1 | Ajout des contrôles adulte/capacité/bungalow inexistant dans la validation |  | Cas 1 capacité 3>2 ; cas 3 capacité 5>4 ; cas 4 adulte manquant | Durée/adulte/capacité cumulables |
| 3 | 18/12 13:40 | 1 | Ajout de la route `POST /devis` dans `public/index.php` (validation + appel disponibilité) |  | Cas 2,12,14,15 : demande acceptable ; cas 9-11,13 : indisponible | Disponibilité vérifiée seulement si demande valide |
| 4 | 18/12 13:50 | 2 | Ajout des saisons et du prix nuit (R5, R6) dans `src/Tarif.php` |  | Vanille 180000 (04/02), 216000 (05/02 ven.), 324000 (16/07 ven.) | Arrondi entier `+5000/10000` |
| 5 | 18/12 14:00 | 2 | Ajout du séjour minimal R7 dans `src/Tarif.php` |  | 24→27/12 refus (5 nuits) ; 14→16/07 refus (3 nuits) ; 20→23/12 accepté | Règle Noël prioritaire sur haute saison |
| 6 | 18/12 14:10 | 2 | Intégration R7 dans `POST /devis` (refus R2/R7 cumulables) |  | Cas min séjour + indisponibilité vérifiés manuellement | R7 contrôlé seulement si demande valide |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
