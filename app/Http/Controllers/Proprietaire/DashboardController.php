<?php

namespace App\Http\Controllers\Proprietaire;

use App\Http\Controllers\Controller;
use App\Models\Bien;
use App\Models\Reversement;
use App\Models\Transaction;
use App\Models\Visite;
use App\Services\ReportingService;
use App\Support\PeriodeFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request, ReportingService $reporting)
    {
        $user = Auth::user();

        $periode = PeriodeFilter::resoudre(
            $request->get('periode', 'mois'),
            $request->get('date_debut'),
            $request->get('date_fin')
        );

        $biens = Bien::with('images')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $bienIds = $biens->pluck('id');

        // Isolation appliquée AVANT le calcul : $bienIds/$user->id passés au service,
        // jamais un scope ajouté après coup sur le résultat.
        $series = $reporting->getFinancialSeries($periode['debut'], $periode['fin'], $bienIds, $user->id);

        // Isolation : toujours scopé aux biens de ce propriétaire, quels que soient les
        // paramètres de période envoyés dans l'URL.
        $transactions = Transaction::whereIn('bien_id', $bienIds)
            ->where('statut', '!=', 'annulee')
            ->get();

        // Cumul : solde global, jamais affecté par la période (même logique que /proprietaire/reversements).
        $totalEncaisseCumul = 0;
        $commissionCumul    = 0;
        foreach ($transactions as $transaction) {
            $calcul = $transaction->calculReversement();
            $totalEncaisseCumul += $calcul['total_encaisse'];
            $commissionCumul    += $calcul['commission'];
        }
        $netCumul = $totalEncaisseCumul - $commissionCumul;

        $dejaReverse = (float) Reversement::where('proprietaire_id', $user->id)
            ->where('statut', 'effectue')
            ->sum('montant');

        // Sur la période : toujours via calculReversement(), jamais un recalcul indépendant.
        $totalEncaissePeriode = 0;
        $commissionPeriode    = 0;
        foreach ($transactions as $transaction) {
            $calcul = $transaction->calculReversement($periode['debut'], $periode['fin']);
            $totalEncaissePeriode += $calcul['total_encaisse'];
            $commissionPeriode    += $calcul['commission'];
        }

        $reversementsEffectuesPeriode = (float) Reversement::where('proprietaire_id', $user->id)
            ->where('statut', 'effectue')
            ->whereBetween('date_execution', [$periode['debut'], $periode['fin']])
            ->sum('montant');

        $stats = [
            'biens_total'      => $biens->count(),
            'biens_libres'     => $biens->where('statut', 'libre')->count(),
            'biens_occupes'    => $biens->whereIn('statut', ['occupe', 'vendu_loue'])->count(),
            'visites_attente'  => Visite::whereIn('bien_id', $bienIds)->where('statut', 'en_attente')->count(),

            // Cumul — solde global, indépendant de la période.
            'deja_reverse'     => $dejaReverse,
            'reste_a_reverser' => $netCumul - $dejaReverse,
        ];

        $statsPeriode = [
            'encaisse_reversable'    => $totalEncaissePeriode,
            'commission'             => $commissionPeriode,
            'net'                    => $totalEncaissePeriode - $commissionPeriode,
            'reversements_effectues' => $reversementsEffectuesPeriode,
        ];

        return view('proprietaire.dashboard', compact('biens', 'stats', 'statsPeriode', 'periode', 'series'));
    }
}
