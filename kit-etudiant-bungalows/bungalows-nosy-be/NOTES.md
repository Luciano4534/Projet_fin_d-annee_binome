# Notes du binôme

**Binôme :** ANDRIANOMENJANAHARY Fitia Manambina Luciano (ETU003881, B) et RALAIVAO Tiavina Ismael (ETU004302, A)
**Groupe / classe :** B / P18

## Répartition du travail

| Niveau | Personne A (ETU004302) | Personne B (ETU003881) |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

- `Bungalows\Base` : connexion SQLite (fichier/mémoire), chargement schéma/seed.
- `Bungalows\Dates` : utilitaires dates (`lire`, `ecartJours`, `ajouter`, `nuits`).
- `Bungalows\ValidationDemande` : contrôles R1/R3/R4 + bungalow inexistant, retourne les refus.
- `Bungalows\Disponibilite` : R2, une requête SQL de comptage conflits (réservations `CONFIRMEE` + fermetures), option `ignorerReservationId`.
- `Bungalows\Tarif` : R5-R7 (saison, week-end, prix nuit, détail/sous-total, séjour minimal).
- `Bungalows\Devis` : R8-R12 (remises, fidélité SQL, taxe, acompte, lignes du devis).
- `Bungalows\Annulation` : R13-R14 (pénalité/remboursement/reste dû, seuils doublés si arrivée en haute saison), annulation logique.
- `Bungalows\Reservation` : R15 réservation sûre (`BEGIN IMMEDIATE`, revalidation + devis + contrôle dispo + INSERT, `COMMIT/ROLLBACK` en `try/finally`).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ précédent (14→16 après 10→14) | Pas de conflit : le départ n'est pas une nuit (`arrivee < fin_autre AND depart > debut_autre` faux) | Ylang 16→18/01/2027 accepté |
| 2 | R2 | Départ le jour du début de fermeture | Pas de conflit : la fermeture commence le jour du départ | Vanille 27/02→01/03/2027 accepté |
| 3 | R2 | Arrivée le jour de fin de fermeture (`fin` exclu) | Pas de conflit : `fin` = premier jour de réouverture | Vanille 08→10/03/2027 accepté |
| 4 | R1 | Date invalide (ex. 30 février) | Seul le refus « Date invalide » est affiché | `curl` POST /devis avec `arrivee=2027-02-30` |
| 5 | R3 | Capacité avec enfants (2 enfants = 1 place, arrondi supérieur) | Places = `adultes + intdiv(enfants + 1, 2)` | Cas 2+1=3>2 refus, 2+2=4 ok, 2+3=5>4 refus |
| 6 | R9/R14 | Fidélité testée sur toutes les nuits, pénalité haute saison sur la nuit d'arrivée seule | `contientHauteSaison()` pour R9 ; `Tarif::estHauteSaison($arrivee)` pour R14 | Cas E (haute saison => fidélité non applicable) ; annulations haute saison |

## Table de décision de l'annulation

| Jours avant l'arrivée (`j`) | Hors haute saison (arrivée non haute) | Haute saison (nuit d'arrivée coeff. 150) |
|---|---|---|
| `j >= 14` / `j >= 28` | 0 % | 0 % |
| `7 <= j <= 13` / `14 <= j <= 27` | 30 % | 30 % |
| `2 <= j <= 6` / `4 <= j <= 13` | 70 % | 70 % |
| `j <= 1` (ou arrivée dépassée) / `j <= 3` | 100 % | 100 % |

Règles : pénalité = `intdiv(net * pourcentage + 50, 100)` (arrondi au plus proche). `remboursement = max(0, verse - penalite)`. `reste_du = max(0, penalite - verse)`. R14 ne regarde que la nuit d'arrivée.

## Réponses aux questions

1. **Q1 - Chevauchements**

   | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non (départ du 1er = arrivée du 2e, aucune nuit commune) |
   | 10 → 14 janvier | 13 → 15 janvier | Oui (nuit du 13 commune) |
   | 10 → 20 janvier | 12 → 13 janvier | Oui (nuit du 12 commune) |
   | 10 → 12 janvier | 10 → 12 janvier | Oui (mêmes nuits 10 et 11) |

   Condition unique : `debut1 < fin2 AND fin1 > debut2` (fin = départ exclu).

2. **Q2 - Arrivée le jour d'un départ ?** Le départ n'est pas une nuit occupée : le client libère le bungalow le matin. Exemple : 10→14 occupe les nuits 10,11,12,13 ; 14→16 occupe 14,15 ; aucune nuit commune.

3. **Q3 - « non cumulable » (R10) vs « non applicable » (R9).** En C (basse/moyenne, pas haute saison), la fidélité 8 % est *calculable/applicable* mais on ne l'applique pas car la remise longue durée 10 % est plus forte : R10 interdit le cumul et choisit la plus forte. En E, au moins une nuit est en haute saison, donc la remise fidélité n'est *pas applicable* du tout (R9) : on ne la calcule même pas comme option.

4. **Q4 - Taxe de l'exemple F (28 000 Ar pour 14 nuits).** R11 taxe 2 000 Ar par adulte et par nuit sur les **7 premières nuits** seulement. Baobab cas F : 2 adultes × 7 nuits × 2 000 = 28 000 Ar (les 7 nuits restantes ne sont pas taxées).

5. **Q5 - 14/07/2027 vs 15/07/2027, annulation 13 jours avant.** R14 dépend de la nuit d'arrivée : le 15/07 est en haute saison (bornes incluses 15/07-15/09), le 14/07 est en moyenne saison. Pour une arrivée en haute saison les seuils sont doublés : 13 jours avant donne le palier 14-27 => 70 %. Pour une arrivée hors haute saison : 13 jours donne le palier 7-13 => 30 %.

6. **Q6 - Pourquoi pas `DELETE` ?** Un `DELETE` perd l'historique. Deux informations perdues : (1) la trace comptable/financière (net, taxe, acompte versé, pénalité, remboursement) nécessaire à la gérante ; (2) le fait qu'une annulation a eu lieu (date d'annulation, statut) utile pour litiges, statistiques et pour ne pas compter le séjour comme « terminé » de façon ambiguë. (On perd aussi le lien client/séjour.)

7. **Q7 - Concurrence et `BEGIN IMMEDIATE`.** Séquence dangereuse sans verrou :
   - T1 (client A) lit : « Ylang libre 10-12 avril » (OK)
   - T2 (client B) lit : « Ylang libre 10-12 avril » (OK) — avant insertion de A
   - T1 insère la réservation
   - T2 insère la réservation => double réservation.
   Avec `BEGIN IMMEDIATE`, T1 prend le verrou d'écriture dès le début de la transaction ; T2 ne peut pas obtenir `BEGIN IMMEDIATE` (SQLite renvoie « database is locked » / attend selon busy_timeout) tant que T1 n'a pas `COMMIT` ou `ROLLBACK`. Quand T2 peut enfin continuer, la réservation de T1 est visible, donc la vérification de disponibilité échoue et T2 est refusée. La vérification + insertion sont atomiques.

## Bogue le plus instructif

Lors du test de concurrence, une première version du script sans `busy_timeout` faisait attendre indéfiniment la deuxième connexion sur `BEGIN IMMEDIATE` (les deux connexions étaient ouvertes dans le même processus). Correction : `PRAGMA busy_timeout = 50` côté script de démo pour faire échouer vite la seconde tentative, ce qui rend la preuve observable. Côté application, le `BEGIN IMMEDIATE` + `try/finally` garantit qu'on ne laisse jamais une transaction ouverte (donc pas de verrou bloqué).

## Preuve de concurrence

`concurrence.php` (racine du projet) : (a) 2 connexions sans verrou => 2 réservations insérées ; (b) avec `BEGIN IMMEDIATE` => la seconde est bloquée/refusée, 1 seule réservation.
