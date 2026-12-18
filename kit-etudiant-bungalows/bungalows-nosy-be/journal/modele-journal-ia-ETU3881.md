# Journal d'usage de l'IA individuel

**Nom et prénom :** ANDRIANOMENJANAHARY Fitia Manambina Luciano
**Numéro étudiant :** ETU003881
**Binôme avec :** RALAIVAO Tiavina Ismael (ETU004302)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 14h00 | Claude | Comprendre la condition de chevauchement de deux périodes (R2) | Gardée | Aucune | Vérifiée avec le tableau des 4 cas du TP | `55b268b` |
| 2 | 14h10 | Codex | Écrire la requête SQL de disponibilité (CONFIRMEE + fermetures, paramètre ignorer) en une seule requête | Gardée | Ajustement des noms de paramètres | Script PHP en mémoire : chevauchements, bornes fermeture, ignore réservation, ANNULEE non bloquante | `55b268b` |
| 3 | 14h20 | Claude | Vérifier les cas limites (arrivée = jour de départ, réouverture, date invalide) | Gardée | Aucune | Tests manuels via formulaire + cas du TP | `55b268b` |
| 4 | 14h35 | Claude | Expliquer comment calculer la remise longue durée R8 | Gardée | Aucune | Test : 7 nuits => 10%, 14 nuits => 15% |  |
| 5 | 14h50 | Codex | Aider pour la requête SQL fidélité R9 (email normalisé, séjours terminés) | Gardée | Petite correction sur la condition de date | Test : rakoto=2 séjours, faly=5, fidélité désactivée en haute saison |  |
| 6 | 15h00 | Claude | Vérifier la règle R10, R11, R12 (meilleure remise, taxe, acompte) | Gardée | Aucune | Tests cas B, C, D, G : résultats corrects |  |
| 7 | 16h10 | Codex (opencode/iceman-free) | Vérifier l'implémentation R15 (BEGIN IMMEDIATE, try/finally, enregistrement net/taxe/acompte, route /reserver) | Gardée | Aucune | Relecture code + test double réservation refusée |  |
| 8 | 16h25 | Codex (opencode/iceman-free) | Générer le script `concurrence.php` avec deux connexions SQLite (sans verrou puis BEGIN IMMEDIATE) | Modifiée | Ajout `busy_timeout=50` pour éviter l'attente bloquante et rendre la preuve lisible | Exécution `php concurrence.php` : 2 réservations sans verrou, 1 seule avec verrou |  |
| 9 | 16h45 | Codex (opencode/iceman-free) | Exécuter les jeux d'essai du niveau 3 (annulations Rakoto/haute saison, refus, recréation, R9) | Gardée | Aucune | Script PHP de test sur base réinitialisée : tous résultats conformes à l'énoncé |  |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : pas d’erreur repérée, j’ai vérifié avec des tests.
2. Une chose comprise grâce à elle : le chevauchement se teste avec `debut < fin_autre AND fin > debut_autre`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R10 (on prend la remise la plus forte, et si égalité on garde la remise longue durée).

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
