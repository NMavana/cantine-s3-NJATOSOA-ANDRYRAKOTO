<?php

declare(strict_types=1);

namespace App;

final class ReservationPrix
{
    public static function calculer(int $couvertsParJour, int $nombreJours, int $prixCouvert, int $ecart): int
    {
        $nombreRepas = $couvertsParJour * $nombreJours;
        $montant = $nombreRepas * $prixCouvert;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        if ($nombreRepas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        return intdiv($montant + 99, 100) * 100;
    }
}