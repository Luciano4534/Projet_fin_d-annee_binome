# Todo list du binôme : TP Flight PHP, Bungalows de Nosy Be

**Répartition** (suit le tableau 1.4 du sujet) :
- **ETU004302** : validation (N1), saisons, week-end et séjour minimal (N2), annulation (N3).
- **ETU003881** : disponibilité (N1), remises, taxe et acompte (N2), réservation sûre (N3).

## 0. Mise en place (ensemble, avant tout)

- [x] **ETU003881** : créer le dépôt **public** vide (sans README) et ajouter ETU003881 comme collaborateur avec droit d'écriture
- [x] **ETU003881** : `git init`, `git add .`, commit `Projet de départ`, `git remote add origin ...`, `git push -u origin main`
- [x] **ETU004302** : `git clone`, puis travailler avec son propre compte
- [x] `composer install` et `php -S localhost:8000 -t public` : vérifier que la page s'affiche
- [x] Ouvrir le dépôt en navigation privée pour vérifier qu'il est bien public
- [x] Chacun copie `journal/modele-journal.md` vers `journal/journal-ETU004302.md` / `journal/journal-ETU003881.md`
- [x] Chacun copie `journal/modele-journal-ia.md` vers `journal/journal-ia-ETU004302.md` / `journal/journal-ia-ETU003881.md`
- [x] Remplir la répartition dans `NOTES.md`
- [x] **Convenir des noms de classes et méthodes** (surtout pour le niveau 2)

**Rappels permanents :** 1 commit par tâche avec un message en français, `git push` après chaque commit, notation du hash (7 caractères) dans son journal, et déclaration dans son journal IA de tout usage d'IA. Date du jour passée en paramètre, aucun `float`, aucun `date()` dans les règles.

---

## Niveau 1 : disponibilité et validation

- [x] **Ensemble** : compléter à la main le tableau des chevauchements et répondre à la **Q1** dans `NOTES.md`
- [x] **ETU004302** : validation de la demande, avec les classes dans `src/`
  - [x] R1 : vraies dates `AAAA-MM-JJ`, arrivée pas dans le passé (le jour même est permis), départ strictement après l'arrivée
  - [x] R3 : capacité (`adultes + ceil(enfants/2)`)
  - [x] R4 : 30 nuits maximum, au moins 1 adulte
  - [x] Bungalow inexistant refusé
  - [x] Date invalide : seul ce refus s'affiche. Refus durée, adulte et capacité : cumulables
- [x] **ETU003881** : disponibilité (R2)
  - [x] Une seule requête SQL de comptage des conflits, paramètres liés, sans boucle PHP
  - [x] Uniquement les réservations `CONFIRMEE`, et les fermetures bloquent comme des réservations
  - [x] Paramètre optionnel « ignorer la réservation X »
  - [x] Condition : `debut < fin_autre AND fin > debut_autre`
- [x] **Ensemble** : route `POST /devis` (niveau 1) qui affiche les refus ou « demande acceptable »
- [x] Tester les **15 jeux d'essai** (date du jour = 2026-12-18), la date invalide avec `curl`
- [x] **Q2** dans `NOTES.md`
- [x] Relecture croisée, puis étiquette `niveau-1` et `git push --tags`

## Niveau 2 : tarification 

- [x] **Ensemble** : écrire sur papier l'ordre de calcul et fixer les signatures des méthodes
- [x] **ETU004302** : saisons, week-end, séjour minimal
  - [x] R5 : saison de chaque nuit (haute 150 %, moyenne 120 %, basse 100 %, bornes incluses)
  - [x] R6 : prix d'une nuit = `base × saison × week-end / 10 000`, arrondi 0,5 vers le haut (vendredi et samedi +20 %)
  - [x] Vérifier : 180 000 / 216 000 / 324 000
  - [x] R7 : séjour minimal (5 nuits entre le 24/12 et le 1/01, sinon 3 nuits si haute saison, sinon 1)
- [ ] **ETU003881** : remises, taxe, acompte
  - [x] R8 : remise de longue durée (10 % à partir de 7 nuits, 15 % à partir de 14)
  - [ ] R9 : fidélité en SQL (courriel normalisé, séjours `CONFIRMEE` terminés), désactivée si une nuit est de haute saison
  - [ ] R10 : la plus forte remise, longue durée prioritaire en cas d'égalité
  - [ ] R11 : taxe de 2 000 Ar par adulte et par nuit, sur les 7 premières nuits
  - [ ] R12 : acompte de 30 % du net, arrondi au millier supérieur, plafonné au net ; net entier si arrivée dans moins de 7 jours
- [ ] **Ensemble** : compléter `POST /devis` (nuits, sous-total, remise, net, taxe, total, acompte, détail par nuit)
- [ ] Tester les cas **A, B, C, D, D2, E, F, G, H** et les 3 cas de séjour minimal
- [ ] **Q3 et Q4** dans `NOTES.md`
- [ ] Relecture croisée, puis étiquette `niveau-2` et push

## Niveau 3 : annulation et réservation sûre

- [ ] **ETU004302** : annulation
  - [ ] Table de décision dans `NOTES.md` (un palier par ligne, 2 saisons)
  - [ ] R13 : pénalité en % du net, remboursement = `max(0, versé − pénalité)`, reste dû = `max(0, pénalité − versé)`
  - [ ] R14 : seuils doublés si la nuit d'**arrivée** est de haute saison
  - [ ] Suppression logique : statut `ANNULEE`, enregistrement de la pénalité, du remboursement et de la date
  - [ ] Refus : réservation inconnue, déjà annulée, date d'annulation ≥ départ
  - [ ] Route `POST /annuler/@id`
- [ ] **ETU003881** : réservation sûre
  - [ ] R15 : `BEGIN IMMEDIATE`, vérification de disponibilité et insertion, puis `COMMIT` ou `ROLLBACK` dans **tous** les cas (`try/finally`)
  - [ ] Enregistrer net, taxe et acompte (considéré comme versé)
  - [ ] Route `POST /reserver` (refait tous les contrôles et le devis)
  - [ ] Script `concurrence.php` avec deux connexions : (a) double réservation sans verrou, (b) seconde demande refusée avec la méthode protégée
- [ ] Tester les 3 annulations de Rakoto et les 4 de haute saison (Vanille 10 → 15 août 2027)
- [ ] Tester : double annulation, annulation à la date de départ, recréation après annulation, double réservation, séjours annulés ou futurs non comptés (R9)
- [ ] **Q5, Q6 et Q7** dans `NOTES.md`
- [ ] Relecture croisée, puis étiquette `niveau-3` et push

## Bonus (optionnel)

- [ ] **ETU004302** : prochaine arrivée libre (horizon d'un an), affichée sur la page
- [ ] **ETU003881** : `bonus-declencheur.sql` (TRIGGER `CHEVAUCHEMENT`) et démonstration avec 2 `INSERT` directs
- [ ] Question bonus : le déclencheur rend-il `BEGIN IMMEDIATE` inutile ?

## Livraison finale

- [ ] `NOTES.md` complet : répartition, architecture, **5 cas limites minimum** (exigence, cas, décision, vérification), table de décision, Q1 à Q7, **un bogue instructif**
- [ ] 4 captures d'écran : un devis, un refus, une réservation, une annulation
- [ ] Chaque journal de bord est complet (hash, relectures croisées, étiquettes)
- [ ] Chaque journal IA est complet (déclaration et bilan personnel)
- [ ] Les hash de chaque journal correspondent à des commits de son auteur, visibles en ligne
- [ ] Tout est **poussé** avant la clôture (`git push` et `git push --tags`)
- [ ] Vérifier le dépôt en navigation privée, puis envoyer son adresse à l'enseignant
- [ ] Chacun peut expliquer et modifier **tout** le code en séance
