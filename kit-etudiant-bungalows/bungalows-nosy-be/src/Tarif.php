<?php
declare(strict_types=1);

namespace Bungalows;

/** Tarification : saisons, week-end, séjour minimal (R5, R6, R7) - ETU004302. */
final class Tarif
{
    public const HAUTE = 150;
    public const MOYENNE = 120;
    public const BASSE = 100;

    /** Coefficient de saison pour une nuit (R5). */
    public static function saisonPourNuit(string $nuit): int
    {
        $md = substr($nuit, 5, 5); // MM-DD

        // Haute : 15/07-15/09 et 15/12-05/01 (bornes incluses)
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }

        // Moyenne : 01/05-14/07 et 16/09-30/11
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }

        // Basse : le reste
        return self::BASSE;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::saisonPourNuit($nuit) === self::HAUTE;
    }

    /** Nuit de week-end : vendredi ou samedi (R6). */
    public static function estWeekend(string $nuit): bool
    {
        $jour = (int) Dates::lire($nuit)->format('N'); // 1=lundi ... 7=dimanche
        return $jour === 5 || $jour === 6;
    }

    public static function coefficientWeekend(string $nuit): int
    {
        return self::estWeekend($nuit) ? 120 : 100;
    }

    /**
     * Prix d'une nuit (R6).
     * prix = base * saison% * week-end% / 10 000, arrondi à l'ariary le plus proche (0,5 vers le haut).
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $saison = self::saisonPourNuit($nuit);
        $weekend = self::coefficientWeekend($nuit);
        return intdiv($prixBase * $saison * $weekend + 5000, 10000);
    }

    /** Détail nuit par nuit : [[nuit, prix], ...]. */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    public static function sousTotal(int $prixBase, string $arrivee, string $depart): int
    {
        $total = 0;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $total += self::prixNuit($prixBase, $nuit);
        }
        return $total;
    }

    /** Nombre minimum de nuits exigé (R7). */
    public static function minimumNuits(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);

        $aNuitNoel = false;
        $aHauteSaison = false;
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5, 5);
            if ($md >= '12-24' || $md === '01-01') {
                $aNuitNoel = true;
            }
            if (self::estHauteSaison($nuit)) {
                $aHauteSaison = true;
            }
        }

        if ($aNuitNoel) {
            return 5;
        }
        if ($aHauteSaison) {
            return 3;
        }
        return 1;
    }

    /** Erreur de séjour minimal, ou null si OK (R7). */
    public static function erreurSejourMinimal(string $arrivee, string $depart): ?string
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $nb = count($nuits);
        $min = self::minimumNuits($arrivee, $depart);
        if ($nb >= $min) {
            return null;
        }

        if ($min === 5) {
            return "Séjour trop court : $nb nuit(s) pour $min minimum (période du 24 décembre au 1er janvier).";
        }
        return "Séjour trop court : $nb nuit(s) pour $min minimum (haute saison).";
    }

    /** Indique si au moins une nuit du séjour est en haute saison. */
    public static function contientHauteSaison(string $arrivee, string $depart): bool
    {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            if (self::estHauteSaison($nuit)) {
                return true;
            }
        }
        return false;
    }
}
