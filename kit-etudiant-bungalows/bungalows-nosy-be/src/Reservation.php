<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/** Réservation sûre (R15) - ETU003881. */
final class Reservation
{
    /**
     * Enregistre une réservation après revalidation complète.
     *
     * @return array{ok:bool,message:string,id?:int}
     */
    public static function enregistrer(PDO $db, array $bungalow, array $demande, string $jour): array
    {
        $erreurs = ValidationDemande::erreurs($demande, $bungalow, $jour);
        if ($erreurs === [] && $bungalow !== null) {
            $errMin = Tarif::erreurSejourMinimal((string) $demande['arrivee'], (string) $demande['depart']);
            if ($errMin !== null) {
                $erreurs[] = $errMin;
            }
        }
        if ($erreurs !== []) {
            return ['ok' => false, 'message' => implode(' ', $erreurs)];
        }

        $devis = Devis::calculer($db, $bungalow, $demande, $jour);

        $db->exec('BEGIN IMMEDIATE');
        $committed = false;
        try {
            // R15/R2 : vérification de disponibilité dans la même transaction.
            if (!Disponibilite::estDisponible($db, (int) $bungalow['id'], (string) $demande['arrivee'], (string) $demande['depart'])) {
                return ['ok' => false, 'message' => 'Bungalow indisponible pour cette période (réservation confirmée ou fermeture).'];
            }

            $stmt = $db->prepare('
                INSERT INTO reservation (
                    id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                    statut, net, taxe, verse, cree_le
                ) VALUES (
                    :id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                    \'CONFIRMEE\', :net, :taxe, :verse, :cree_le
                )
            ');
            $stmt->execute([
                ':id_bungalow' => (int) $bungalow['id'],
                ':nom_client' => trim((string) ($demande['nom_client'] ?? '')),
                ':email' => trim((string) ($demande['email'] ?? '')),
                ':arrivee' => (string) $demande['arrivee'],
                ':depart' => (string) $demande['depart'],
                ':adultes' => (int) $demande['adultes'],
                ':enfants' => (int) $demande['enfants'],
                ':net' => (int) $devis['net'],
                ':taxe' => (int) $devis['taxe'],
                ':verse' => (int) $devis['acompte'],
                ':cree_le' => $jour,
            ]);

            $db->exec('COMMIT');
            $committed = true;

            return [
                'ok' => true,
                'message' => 'Réservation enregistrée (acompte versé : ' . number_format((int) $devis['acompte'], 0, ',', ' ') . ' Ar).',
                'id' => (int) $db->lastInsertId(),
            ];
        } finally {
            if (!$committed) {
                try {
                    $db->exec('ROLLBACK');
                } catch (Throwable $e) {
                    // La transaction a peut-être déjà été fermée.
                }
            }
        }
    }
}
