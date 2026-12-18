<?php
declare(strict_types=1);

namespace Bungalows;

/** Validation d'une demande de séjour (R1, R3, R4) - ETU004302. */
final class ValidationDemande
{
    /**
     * Retourne la liste des refus. Vide si la demande est valide.
     *
     * @param array $demande   Champs de la demande (arrivee, depart, adultes, enfants, id_bungalow...)
     * @param array|null $bungalow Ligne du bungalow, ou null s'il n'existe pas
     * @param string $jour     Date du jour (simulation), AAAA-MM-JJ
     * @return string[]
     */
    public static function erreurs(array $demande, ?array $bungalow, string $jour): array
    {
        $erreurs = [];

        if ($bungalow === null) {
            $erreurs[] = 'Bungalow inexistant.';
        }

        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);

        // R1 : date invalide => seul ce refus s'affiche.
        if ($dateArrivee === null || $dateDepart === null) {
            $erreurs[] = 'Date invalide : les dates doivent être de vraies dates au format AAAA-MM-JJ.';
            return $erreurs;
        }

        // R1 : règles de cohérence des dates.
        $erreursDates = [];
        if ($arrivee < $jour) {
            $erreursDates[] = "Arrivée dans le passé (arrivée le $arrivee, date du jour $jour).";
        }
        if ($depart <= $arrivee) {
            $erreursDates[] = "Le départ doit être strictement après l'arrivée.";
        }
        if ($erreursDates !== []) {
            return array_merge($erreurs, $erreursDates);
        }

        // R4 : durée et adultes. R3 : capacité. Ces refus sont cumulables.
        $nbNuits = count(Dates::nuits($arrivee, $depart));
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($nbNuits > 30) {
            $erreurs[] = "Séjour trop long : $nbNuits nuits (30 nuits maximum).";
        }

        // R3 : capacité (adultes + ceil(enfants/2)).
        if ($bungalow !== null) {
            $places = $adultes + intdiv($enfants + 1, 2);
            $capacite = (int) $bungalow['capacite'];
            if ($places > $capacite) {
                $erreurs[] = "Capacité dépassée : $places place(s) demandée(s) pour $capacite place(s) disponible(s).";
            }
        }

        return $erreurs;
    }
}
