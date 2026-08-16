<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Composant commun de sélection de période pour le reporting.
 * Ne touche à aucune donnée : résout uniquement un mode en un couple [début, fin],
 * en journées complètes, dans le fuseau horaire de l'application.
 */
class PeriodeFilter
{
    public const MODES = ['aujourdhui', 'semaine', 'mois', 'mois_precedent', 'annee', 'personnalisee'];

    /**
     * @return array{debut: Carbon, fin: Carbon, mode: string, label: string, erreur: ?string}
     */
    public static function resoudre(string $mode, ?string $dateDebut = null, ?string $dateFin = null): array
    {
        $tz          = config('app.timezone');
        $maintenant  = Carbon::now($tz);
        $erreur      = null;

        switch ($mode) {
            case 'semaine':
                $debut = $maintenant->copy()->startOfWeek();
                $fin   = $maintenant->copy()->endOfWeek();
                $label = 'Cette semaine';
                break;

            case 'mois':
                $debut = $maintenant->copy()->startOfMonth();
                $fin   = $maintenant->copy()->endOfMonth();
                $label = 'Ce mois';
                break;

            case 'mois_precedent':
                $moisPrecedent = $maintenant->copy()->subMonthNoOverflow();
                $debut = $moisPrecedent->copy()->startOfMonth();
                $fin   = $moisPrecedent->copy()->endOfMonth();
                $label = 'Mois précédent';
                break;

            case 'annee':
                $debut = $maintenant->copy()->startOfYear();
                $fin   = $maintenant->copy()->endOfYear();
                $label = 'Cette année';
                break;

            case 'personnalisee':
                $label = 'Période personnalisée';

                if (!$dateDebut || !$dateFin) {
                    $erreur = 'Merci de préciser une date de début et une date de fin.';
                    $debut  = $maintenant->copy()->startOfDay();
                    $fin    = $maintenant->copy()->endOfDay();
                    break;
                }

                try {
                    $debut = Carbon::parse($dateDebut, $tz)->startOfDay();
                    $fin   = Carbon::parse($dateFin, $tz)->endOfDay();
                } catch (\Throwable $e) {
                    $erreur = 'Dates invalides.';
                    $debut  = $maintenant->copy()->startOfDay();
                    $fin    = $maintenant->copy()->endOfDay();
                    break;
                }

                if ($debut->gt($fin)) {
                    // Rejet propre : on ne devine pas une plage à la place de l'utilisateur,
                    // on retombe sur une période sûre (aujourd'hui) et on signale l'erreur.
                    $erreur = 'La date de début doit être antérieure ou égale à la date de fin.';
                    $debut  = $maintenant->copy()->startOfDay();
                    $fin    = $maintenant->copy()->endOfDay();
                }
                break;

            case 'aujourdhui':
            default:
                $mode  = 'aujourdhui';
                $debut = $maintenant->copy()->startOfDay();
                $fin   = $maintenant->copy()->endOfDay();
                $label = "Aujourd'hui";
                break;
        }

        return [
            'debut'  => $debut,
            'fin'    => $fin,
            'mode'   => $mode,
            'label'  => $label,
            'erreur' => $erreur,
        ];
    }

    /**
     * Options affichables dans un sélecteur de période.
     */
    public static function options(): array
    {
        return [
            'aujourdhui'     => "Aujourd'hui",
            'semaine'        => 'Cette semaine',
            'mois'           => 'Ce mois',
            'mois_precedent' => 'Mois précédent',
            'annee'          => 'Cette année',
            'personnalisee'  => 'Période personnalisée',
        ];
    }
}
