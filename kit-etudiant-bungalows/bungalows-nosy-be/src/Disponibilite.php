<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Vérification de disponibilité (R2) - ETU003881. */
final class Disponibilite
{
    /**
     * Indique si le bungalow est disponible pour la période demandée.
     *
     * Conflit si au moins une nuit est en commun :
     *   debut < fin_autre AND fin > debut_autre
     *
     * Seules les réservations CONFIRMEE comptent. Les fermetures bloquent aussi.
     *
     * @param int|null $ignorerReservationId Réservation à ignorer (utile pour une modification)
     */
    public static function estDisponible(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): bool {
        return self::nombreConflits($db, $idBungalow, $arrivee, $depart, $ignorerReservationId) === 0;
    }

    public static function nombreConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservationId = null
    ): int {
        $sql = "
            SELECT (
                SELECT COUNT(*)
                FROM reservation
                WHERE id_bungalow = :id_bungalow_res
                  AND statut = 'CONFIRMEE'
                  AND arrivee < :depart_res
                  AND depart > :arrivee_res
                  AND (:ignorer1 IS NULL OR id != :ignorer2)
            ) + (
                SELECT COUNT(*)
                FROM fermeture
                WHERE id_bungalow = :id_bungalow_ferm
                  AND debut < :depart_ferm
                  AND fin > :arrivee_ferm
            ) AS conflits
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':id_bungalow_res' => $idBungalow,
            ':arrivee_res' => $arrivee,
            ':depart_res' => $depart,
            ':ignorer1' => $ignorerReservationId,
            ':ignorer2' => $ignorerReservationId,
            ':id_bungalow_ferm' => $idBungalow,
            ':arrivee_ferm' => $arrivee,
            ':depart_ferm' => $depart,
        ]);

        return (int) $stmt->fetchColumn();
    }
}
