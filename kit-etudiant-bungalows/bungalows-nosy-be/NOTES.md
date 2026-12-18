# Notes du binôme

**Binôme :** ANDRIANOMENJANAHARY Fitia Manambina Luciano (ETU003881, A) et RALAIVAO Tiavina Ismael (ETU004302, B)
**Groupe / classe :** B / P18

## Répartition du travail

| Niveau | Personne A (ETU004302) | Personne B (ETU003881) |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Bungalows\Base` : ouvre la connexion SQLite (fichier ou mémoire) et initialise le schéma/seed.
- `Bungalows\Dates` : utilitaires de dates (lecture/validation `AAAA-MM-JJ`, écart en jours, ajout, liste des nuits).
- `Bungalows\ValidationDemande` : contrôle la validité d'une demande (R1 dates, R3 capacité, R4 durée/adulte, bungalow existant) et retourne la liste des refus.
- `Bungalows\Disponibilite` : vérifie la disponibilité d'un bungalow (R2) avec une seule requête SQL de comptage des conflits (réservations CONFIRMEE + fermetures), avec option d'ignorer une réservation.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Arrivée le jour du départ précédent (14→16 après 10→14) | Pas de conflit : le départ n'est pas une nuit (`arrivee < fin_autre AND depart > debut_autre` est faux) | Cas 12 : Ylang 16→18/01/2027 accepté |
| 2 | R2 | Départ le jour du début de fermeture | Pas de conflit : la fermeture commence le jour du départ | Cas 14 : Vanille 27/02→01/03/2027 accepté |
| 3 | R2 | Arrivée le jour de fin de fermeture (`fin` exclu) | Pas de conflit : `fin` est le premier jour de réouverture | Cas 15 : Vanille 08→10/03/2027 accepté |
| 4 | R1 | Date invalide (ex. 30 février) | Seul le refus « Date invalide » est affiché, les autres contrôles ne sont pas faits | Cas 5 testé avec `curl` |
| 5 | R3 | Capacité avec enfants (2 enfants = 1 place, arrondi supérieur) | Places = `adultes + intdiv(enfants + 1, 2)` comparé à la capacité | Cas 1 (2+1=3>2 refus), cas 2 (2+2=4 ok), cas 3 (2+3=5>4 refus) |

## Table de décision de l'annulation

Règle : nombre de jours = `arrivee - date_annulation` (jours calendaires). R14 : si la **nuit d'arrivée** est en haute saison (coeff. 150), les seuils sont doublés (seule la nuit d'arrivée compte).

| Jours avant l'arrivée (hors haute saison) | Jours avant l'arrivée (haute saison, arrivée) | Pénalité (% du net) | Remboursement | Reste dû |
|---|---:|---:|---|---|
| >= 14 jours | >= 28 jours | 0 % | `max(0, versé - pénalité)` = versé | `max(0, pénalité - versé)` = 0 |
| 7 à 13 jours | 14 à 27 jours | 30 % | `max(0, versé - pénalité)` | `max(0, pénalité - versé)` |
| 2 à 6 jours | 4 à 13 jours | 70 % | `max(0, versé - pénalité)` | `max(0, pénalité - versé)` |
| 0 à 1 jour, ou arrivée dépassée | 0 à 3 jours, ou arrivée dépassée | 100 % | `max(0, versé - pénalité)` | `max(0, pénalité - versé)` |

*Pénalité arrondie à l'ariary le plus proche (0,5 vers le haut). Date d'annulation >= départ : refus (séjour terminé).*

## Réponses aux questions

1. **Tableau des chevauchements (Q1)**

   | Période 1 | Période 2 | Chevauchement ? |
   |---|---|---|
   | 10 → 14 janvier | 14 → 16 janvier | Non (le départ du 1er est le jour d'arrivée du 2e, aucune nuit commune) |
   | 10 → 14 janvier | 13 → 15 janvier | Oui (la nuit du 13 est en commun) |
   | 10 → 20 janvier | 12 → 13 janvier | Oui (la nuit du 12 est en commun, le 2e séjour est inclus) |
   | 10 → 12 janvier | 10 → 12 janvier | Oui (mêmes nuits : 10 et 11) |

   **Condition unique (deux comparaisons)** : deux séjours se chevauchent si `debut1 < fin2 AND fin1 > debut2` (avec `debut` = arrivée incluse, `fin` = départ exclu). En SQL pour une demande `[arrivee, depart)` : `arrivee < fin_autre AND depart > debut_autre`.

2. **Pourquoi accepter une arrivée le jour d'un départ ? (Q2)**

   Le jour du départ n'est pas une nuit occupée : le client libère le bungalow le matin. Le nouveau client peut donc arriver le même jour et occuper la nuit suivante. Exemple réel : un séjour du 10 au 14 occupe les nuits du 10, 11, 12, 13 ; un séjour du 14 au 16 occupe les nuits du 14 et 15. Il n'y a aucune nuit en commun, donc le bungalow est bien libre.

3. **Différence entre « non cumulable » (R10) et « non applicable » (R9) ? (Q3)**

   - Cas C (faly@exemple.mg, 7 nuits, février) : la remise fidélité (8 %) est **applicable** (pas de nuit en haute saison) mais aussi la remise longue durée (10 %). R10 interdit de cumuler : on garde la plus forte, donc la longue durée 10 % ; la fidélité est écartée au choix.
   - Cas E (faly@exemple.mg, juillet, haute saison) : la remise fidélité est **non applicable** selon R9 car au moins une nuit est en haute saison. Elle n'entre même pas en comparaison.
   Donc « non cumulable » = deux remises possibles mais une seule retenue ; « non applicable » = la remise fidélité est interdite par la condition de saison.

4. **Pourquoi la taxe est de 28 000 Ar pour 14 nuits dans l'exemple F ? (Q4)**

   R11 : la taxe est de 2 000 Ar par adulte et par nuit, comptée sur les **7 premières nuits seulement** (les enfants sont exonérés). Cas F : 2 adultes × 7 nuits taxées × 2 000 Ar = 28 000 Ar, même si le séjour dure 14 nuits.

## Bogue le plus instructif

(à compléter)
