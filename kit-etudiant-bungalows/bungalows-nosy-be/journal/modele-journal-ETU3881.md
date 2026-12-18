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
| 1 | 18/12 13h00 | 1 | R2 : disponibilité (1 seule requête SQL, CONFIRMEE + fermetures, option ignorer réservation) | `55b268b` | Ylang 14->16/01 refus ; 16->18/01 accepté ; Vanille fermeture 02->04/03 refus | Pas de boucle PHP |
| 2 | 18/12 13h50 | 2 | R8 : remise longue durée (10% dès 7 nuits, 15% dès 14 nuits) |  | Cas B (7 nuits) => remise 10% (106 560 Ar) | Calcul avec entiers |
| 3 | 18/12 14h00 | 2 | R9 : remise fidélité en SQL (email normalisé, séjours terminés CONFIRMEE), pas en haute saison |  | rakoto = 2 séjours, faly = 5 ; cas D haute saison => pas de fidélité | LOWER(TRIM(email)) |
| 4 | 18/12 14h10 | 2 | R10 : prendre la remise la plus forte (si égalité, longue durée) |  | Cas G : 15% garde la priorité sur 8% | Comparaison simple |
| 5 | 18/12 14h20 | 2 | R11 : taxe séjour (2 000 Ar / adulte / nuit, sur les 7 premières nuits) |  | Cas B : 2 adultes x 7 nuits = 28 000 Ar | Enfants non comptés |
| 6 | 18/12 14h30 | 2 | R12 : acompte (30% du net arrondi au millier supérieur, max = net ; net entier si arrivée < 7 jours) |  | Cas B : acompte 288 000 Ar | Arrondi au millier supérieur |
| 7 | 18/12 16h00 | 3 | R15 : réservation sûre (BEGIN IMMEDIATE, vérif dispo + insertion, COMMIT/ROLLBACK en try/finally), net/taxe/acompte enregistrés, route POST /reserver |  | Double réservation même séjour refusée (Ylang 2027-04-10→12) | Contrôles et devis refaits avant insertion |
| 8 | 18/12 16h20 | 3 | Script `concurrence.php` : 2 connexions SQLite, (a) sans verrou => double réservation, (b) avec BEGIN IMMEDIATE => seconde refusée |  | `php concurrence.php` : 2 réservations puis 1 seule | `busy_timeout` pour rendre la preuve observable |
| 9 | 18/12 16h40 | 3 | Tests niveau 3 (réservation/annulation) |  | Rakoto (27/12,03/01,05/01) et Vanille HS 10→15/08/2027 (13/07,28/07,06/08,07/08) conformes ; double annulation, annulation au départ, recréation après annulation, R9 annulé/futur non compté | Base réinitialisée entre cas |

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
| 1 | `niveau-1` |0d89b63|
| 2 | `niveau-2` |4165ab7|
| 3 | `niveau-3` ||
