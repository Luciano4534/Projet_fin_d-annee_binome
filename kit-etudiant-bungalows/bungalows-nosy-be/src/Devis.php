<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/** Calcul du devis (R8-R12) - ETU003881, avec utilisation de Tarif (ETU004302). */
final class Devis
{
    /**
     * Calcule le devis complet d'une demande valide.
     *
     * @param array $bungalow Ligne bungalow (prix_base, ...)
     * @param array $demande  Données de la demande
     * @param string $jour    Date du jour (simulation)
     */
    public static function calculer(PDO $db, array $bungalow, array $demande, string $jour): array
    {
        $arrivee = (string) $demande['arrivee'];
        $depart = (string) $demande['depart'];
        $adultes = (int) $demande['adultes'];
        $email = (string) ($demande['email'] ?? '');
        $prixBase = (int) $bungalow['prix_base'];

        $nuits = Dates::nuits($arrivee, $depart);
        $nbNuits = count($nuits);
        $detail = Tarif::detailNuits($prixBase, $arrivee, $depart);
        $sousTotal = Tarif::sousTotal($prixBase, $arrivee, $depart);

        // R8 : remise longue durée
        $remiseDureePct = self::pourcentageRemiseDuree($nbNuits);
        $remiseDureeMontant = self::montantRemise($sousTotal, $remiseDureePct);

        // R9 : remise fidélité (non applicable si haute saison)
        $sejoursTermines = self::nombreSejoursTermines($db, $email, $jour);
        $remiseFideliteApplicable = !Tarif::contientHauteSaison($arrivee, $depart);
        $remiseFidelitePct = $remiseFideliteApplicable ? self::pourcentageRemiseFidelite($sejoursTermines) : 0;
        $remiseFideliteMontant = self::montantRemise($sousTotal, $remiseFidelitePct);

        // R10 : la plus forte remise ; en cas d'égalité, longue durée prioritaire
        $remisePct = 0;
        $remiseMontant = 0;
        $remiseLibelle = 'Aucune';
        if ($remiseDureePct === 0 && $remiseFidelitePct === 0) {
            $remiseLibelle = Tarif::contientHauteSaison($arrivee, $depart) && $sejoursTermines >= 2
                ? 'Aucune (fidélité non applicable en haute saison)'
                : 'Aucune';
        } elseif ($remiseFidelitePct > $remiseDureePct) {
            $remisePct = $remiseFidelitePct;
            $remiseMontant = $remiseFideliteMontant;
            $remiseLibelle = "Fidélité $remisePct % ($sejoursTermines séjour(s) terminé(s))";
        } else {
            // durée gagne si supérieure ou égale
            $remisePct = $remiseDureePct;
            $remiseMontant = $remiseDureeMontant;
            $remiseLibelle = "Longue durée $remisePct %";
            if ($remiseFidelitePct === $remiseDureePct && $remiseFidelitePct > 0) {
                $remiseLibelle = "Longue durée $remisePct % (prioritaire à égalité)";
            }
        }

        $net = $sousTotal - $remiseMontant;

        // R11 : taxe de séjour (2 000 Ar / adulte / nuit, 7 premières nuits)
        $nuitsTaxees = min($nbNuits, 7);
        $taxe = 2000 * $adultes * $nuitsTaxees;

        $total = $net + $taxe;

        // R12 : acompte
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($joursAvantArrivee < 7) {
            $acompte = $net;
            $acompteLibelle = 'Net entier (arrivée dans moins de 7 jours)';
        } else {
            // 30 % du net, arrondi au millier d'ariary supérieur, plafonné au net
            $acompte = intdiv($net * 30 + 99999, 100000) * 1000;
            if ($acompte > $net) {
                $acompte = $net;
            }
            $acompteLibelle = (string) $acompte;
        }

        $lignes = [
            ['Nombre de nuits', (string) $nbNuits],
            ['Sous-total (nuits)', $sousTotal],
            ['Remise', $remiseMontant > 0 ? $remiseLibelle . ' : -' . number_format($remiseMontant, 0, ',', ' ') . ' Ar' : $remiseLibelle],
            ['Net (après remise)', $net],
            ['Taxe de séjour (' . $nuitsTaxees . ' nuit(s) × ' . $adultes . ' adulte(s))', $taxe],
            ['Total (net + taxe)', $total],
            ['Acompte à verser en ligne', $joursAvantArrivee < 7 ? $acompteLibelle . ' : ' . number_format($acompte, 0, ',', ' ') . ' Ar' : $acompte],
        ];

        return [
            'erreurs' => [],
            'lignes' => $lignes,
            'detail' => $detail,
            'reservable' => true,
            'net' => $net,
            'taxe' => $taxe,
            'acompte' => $acompte,
            'sous_total' => $sousTotal,
            'remise_montant' => $remiseMontant,
            'remise_pourcentage' => $remisePct,
            'remise_libelle' => $remiseLibelle,
        ];
    }

    public static function pourcentageRemiseDuree(int $nbNuits): int
    {
        if ($nbNuits >= 14) {
            return 15;
        }
        if ($nbNuits >= 7) {
            return 10;
        }
        return 0;
    }

    public static function nombreSejoursTermines(PDO $db, string $email, string $jour): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'
              AND LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND depart <= :jour
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':jour' => $jour,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function pourcentageRemiseFidelite(int $sejoursTermines): int
    {
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    /** R10 : remise = sous_total * pourcentage / 100, arrondie au plus proche (0,5 vers le haut). */
    public static function montantRemise(int $sousTotal, int $pourcentage): int
    {
        if ($pourcentage <= 0) {
            return 0;
        }
        return intdiv($sousTotal * $pourcentage + 50, 100);
    }

    /** Arrondi au millier d'ariary supérieur. */
    public static function arrondirMillierSuperieur(int $montant): int
    {
        if ($montant <= 0) {
            return 0;
        }
        return intdiv($montant + 999, 1000) * 1000;
    }
}
