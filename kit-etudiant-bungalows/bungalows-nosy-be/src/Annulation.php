<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Annulation d'une réservation (R13, R14) - ETU004302. */
final class Annulation
{
    /**
     * Calcule la pénalité d'annulation.
     *
     * @return array{jours_avant:int, pourcentage:int, penalite:int, remboursement:int, reste_du:int}
     */
    public static function calculer(int $net, int $verse, string $arrivee, string $dateAnnulation): array
    {
        $joursAvant = Dates::ecartJours($dateAnnulation, $arrivee);
        $hauteSaisonArrivee = Tarif::estHauteSaison($arrivee);
        $pourcentage = self::pourcentagePenalite($joursAvant, $hauteSaisonArrivee);

        // R13 : pénalité arrondie à l'ariary le plus proche (0,5 vers le haut)
        $penalite = intdiv($net * $pourcentage + 50, 100);
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        return [
            'jours_avant' => $joursAvant,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }

    /** R13/R14 : pourcentage de pénalité selon délai et saison de la nuit d'arrivée. */
    public static function pourcentagePenalite(int $joursAvant, bool $hauteSaisonArrivee): int
    {
        // R14 : seuils doublés si la nuit d'arrivée est en haute saison.
        $seuilSansPenalite = $hauteSaisonArrivee ? 28 : 14;
        $seuil30 = $hauteSaisonArrivee ? 14 : 7;
        $seuil70 = $hauteSaisonArrivee ? 4 : 2;

        if ($joursAvant >= $seuilSansPenalite) {
            return 0;
        }
        if ($joursAvant >= $seuil30) {
            return 30;
        }
        if ($joursAvant >= $seuil70) {
            return 70;
        }
        // 0-1 (ou 0-3 en haute saison) ou arrivée dépassée
        return 100;
    }

    /**
     * Annule une réservation (suppression logique).
     *
     * @return array{ok:bool, message:string, details?:array<string,int|string>}
     */
    public static function annuler(PDO $db, int $idReservation, string $dateAnnulation): array
    {
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = :id');
        $stmt->execute([':id' => $idReservation]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ['ok' => false, 'message' => 'Réservation inconnue.'];
        }
        if ($reservation['statut'] === 'ANNULEE') {
            return ['ok' => false, 'message' => 'Réservation déjà annulée.'];
        }
        if ($dateAnnulation >= (string) $reservation['depart']) {
            return ['ok' => false, 'message' => "Annulation refusée : la date d'annulation ($dateAnnulation) est égale ou postérieure au départ ({$reservation['depart']}) (séjour terminé)."];
        }

        $calcul = self::calculer(
            (int) $reservation['net'],
            (int) $reservation['verse'],
            (string) $reservation['arrivee'],
            $dateAnnulation
        );

        $update = $db->prepare('
            UPDATE reservation
            SET statut = \'ANNULEE\',
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :annulee_le
            WHERE id = :id AND statut = \'CONFIRMEE\'
        ');
        $update->execute([
            ':penalite' => $calcul['penalite'],
            ':remboursement' => $calcul['remboursement'],
            ':annulee_le' => $dateAnnulation,
            ':id' => $idReservation,
        ]);

        $message = sprintf(
            'Réservation #%d annulée. Pénalité : %d Ar (%d %%). Remboursement : %d Ar. Reste dû : %d Ar.',
            $idReservation,
            $calcul['penalite'],
            $calcul['pourcentage'],
            $calcul['remboursement'],
            $calcul['reste_du']
        );

        return ['ok' => true, 'message' => $message, 'details' => $calcul];
    }
}
