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
| 2 | 14h10 | Codex | Écrire la requête SQL de disponibilité (CONFIRMEE + fermetures, paramètre ignorer) en une seule requête | Gardée | Ajustement des noms de paramètres | Script PHP en mémoire : bornes fermeture, ignore réservation, ANNULEE non bloquante | `55b268b` |
| 3 | 14h20 | Claude | Vérifier les cas limites (arrivée = jour de départ, réouverture, date invalide) | Gardée | Aucune | Tests manuels via formulaire + cas du TP | `55b268b` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : pas d’erreur repérée ; vérifié avec des cas de test.
2. Une chose comprise grâce à elle : le chevauchement se teste avec `debut < fin_autre AND fin > debut_autre`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R2 (disponibilité : une nuit en commun = conflit, arrivée le jour du départ = OK).

## Déclaration

- [ ] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
