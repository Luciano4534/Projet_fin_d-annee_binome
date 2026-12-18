# Journal d'usage de l'IA individuel

**Nom et prénom :** RALAIVAO Tiavina Ismael
**Numéro étudiant :** ETU004302
**Binôme avec :** ANDRIANOMENJANAHARY Fitia Manambina Luciano (ETU003881)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | __:__ | codex | Aide pour structurer la validation R1/R3/R4 et la route POST /devis | Modifiée | Messages adaptés, ordre des contrôles vérifié (date invalide seule, puis contrôles cumulables), noms ajustés | `php -l` + tests `curl` des 15 cas (date du jour 2026-12-18) | f41db33 |
| 2 | __:__ | codex | Aide pour coder les règles R5/R6/R7 (saison, week-end, séjour minimal) | Modifiée | Vérification des bornes de saison et du calcul entier (arrondi 0,5 vers le haut), ajustement du message R7 | Vérification 180000/216000/324000 + 3 cas séjour minimal |  |
| 3 | __:__ | codex | Aide pour l'annulation R13/R14 (table de décision, pénalité, route POST /annuler) | Modifiée | Vérification des seuils doublés (nuit d'arrivée haute saison), arrondi pénalité, contrôles de refus | 3 cas Rakoto + 4 cas haute saison + refus inconnue/déjà annulée/départ |  |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : proposition d'ordre de contrôles à ajuster ; repéré en comparant avec la règle « date invalide seule » et les jeux d'essai.
2. Une chose comprise grâce à elle : la condition de chevauchement `arrivee < fin_autre AND depart > debut_autre`.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R13/R14, la pénalité dépend du nombre de jours avant l'arrivée et les seuils sont doublés si la nuit d'arrivée est en haute saison.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
