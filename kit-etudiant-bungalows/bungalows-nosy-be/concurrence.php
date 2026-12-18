<?php
declare(strict_types=1);

/**
 * Preuve de concurrence (R15).
 * Montre (a) une double réservation sans verrou, (b) le refus avec BEGIN IMMEDIATE.
 *
 * Lancer : php concurrence.php
 */

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;

function nouvelleBase(string $fichier): void
{
    if (file_exists($fichier)) {
        unlink($fichier);
    }
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
}

function ouvrir(string $fichier): PDO
{
    $db = new PDO('sqlite:' . $fichier);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 50'); // échec rapide si verrouillé
    return $db;
}

function conflit(PDO $db, int $idBungalow, string $arrivee, string $depart): int
{
    $stmt = $db->prepare("
        SELECT (
            SELECT COUNT(*) FROM reservation
            WHERE id_bungalow = :id1 AND statut = 'CONFIRMEE'
              AND arrivee < :depart1 AND depart > :arrivee1
        ) + (
            SELECT COUNT(*) FROM fermeture
            WHERE id_bungalow = :id2 AND debut < :depart2 AND fin > :arrivee2
        ) AS conflits
    ");
    $stmt->execute([
        ':id1' => $idBungalow, ':depart1' => $depart, ':arrivee1' => $arrivee,
        ':id2' => $idBungalow, ':depart2' => $depart, ':arrivee2' => $arrivee,
    ]);
    return (int) $stmt->fetchColumn();
}

function inserer(PDO $db, int $idBungalow, string $nom, string $arrivee, string $depart): void
{
    $stmt = $db->prepare("
        INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (:id, :nom, :email, :arrivee, :depart, 2, 0, 'CONFIRMEE', 1000, 0, 300, '2026-12-18')
    ");
    $stmt->execute([
        ':id' => $idBungalow, ':nom' => $nom, ':email' => strtolower(str_replace(' ', '.', $nom)) . '@exemple.mg',
        ':arrivee' => $arrivee, ':depart' => $depart,
    ]);
}

function compter(PDO $db, int $idBungalow, string $arrivee, string $depart): int
{
    $stmt = $db->prepare("SELECT COUNT(*) FROM reservation WHERE id_bungalow = :id AND statut='CONFIRMEE' AND arrivee=:a AND depart=:d");
    $stmt->execute([':id' => $idBungalow, ':a' => $arrivee, ':d' => $depart]);
    return (int) $stmt->fetchColumn();
}

$fichier = __DIR__ . '/data/concurrence-test.sqlite';
@mkdir(__DIR__ . '/data', 0777, true);
$arrivee = '2027-04-10';
$depart = '2027-04-12';
$idBungalow = 1; // Ylang, libre sur cette période

echo "=== (a) SANS verrou : double réservation possible ===\n";
nouvelleBase($fichier);
$c1 = ouvrir($fichier);
$c2 = ouvrir($fichier);

// Les deux vérifient AVANT toute insertion : les deux voient "libre".
$libre1 = conflit($c1, $idBungalow, $arrivee, $depart) === 0;
$libre2 = conflit($c2, $idBungalow, $arrivee, $depart) === 0;
echo "Connexion 1 voit libre : " . ($libre1 ? 'oui' : 'non') . "\n";
echo "Connexion 2 voit libre : " . ($libre2 ? 'oui' : 'non') . "\n";
if ($libre1) {
    inserer($c1, $idBungalow, 'Client A', $arrivee, $depart);
    echo "Connexion 1 insère la réservation.\n";
}
if ($libre2) {
    inserer($c2, $idBungalow, 'Client B', $arrivee, $depart);
    echo "Connexion 2 insère la réservation (PROBLÈME : double réservation).\n";
}
$verif = ouvrir($fichier);
echo "Réservations CONFIRMEE pour la même période : " . compter($verif, $idBungalow, $arrivee, $depart) . "\n\n";

echo "=== (b) AVEC BEGIN IMMEDIATE (méthode protégée) : la seconde est refusée ===\n";
nouvelleBase($fichier);
$c1 = ouvrir($fichier);
$c2 = ouvrir($fichier);

$c1->exec('BEGIN IMMEDIATE'); // verrou d'écriture pris par la connexion 1
echo "Connexion 1 : BEGIN IMMEDIATE + vérification.\n";
if (conflit($c1, $idBungalow, $arrivee, $depart) === 0) {
    inserer($c1, $idBungalow, 'Client A', $arrivee, $depart);
    echo "Connexion 1 : créneau libre, insertion faite (pas encore commit).\n";
}

try {
    echo "Connexion 2 : tente BEGIN IMMEDIATE...\n";
    $c2->exec('BEGIN IMMEDIATE');
    // Si on arrive ici (cas rare selon timing), la vérification doit voir le conflit après commit de c1.
    $ok = conflit($c2, $idBungalow, $arrivee, $depart) === 0;
    if ($ok) {
        inserer($c2, $idBungalow, 'Client B', $arrivee, $depart);
        $c2->exec('COMMIT');
        echo "Connexion 2 : insertion (inattendu).\n";
    } else {
        $c2->exec('ROLLBACK');
        echo "Connexion 2 : refusée (créneau déjà pris).\n";
    }
} catch (Throwable $e) {
    echo "Connexion 2 : refusée/bloquée par le verrou SQLite (" . $e->getMessage() . ")\n";
}

$c1->exec('COMMIT');
echo "Connexion 1 : COMMIT.\n";

$verif = ouvrir($fichier);
echo "Réservations CONFIRMEE pour la même période : " . compter($verif, $idBungalow, $arrivee, $depart) . "\n";
echo "\nConclusion : sans verrou, 2 réservations passent. Avec BEGIN IMMEDIATE, une seule passe.\n";
